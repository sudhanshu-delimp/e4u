<?php


namespace App\Http\Controllers;

use Carbon\Carbon;
use Google\Client as GoogleClient;
use Google\Service\PeopleService as Google_Service_PeopleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    public function index(Request $request)
    {
        if ($request->filled('redirect')) {
            $request->session()->put('age_return_url', $request->query('redirect'));
            $request->session()->save();
        }

        if ($this->isVerified()) {
            $returnUrl = $this->resolveSafeReturnUrl(
                $request,
                $request->session()->pull('age_return_url')
            );

            return redirect()->to($returnUrl);
        }

        return view('age.verification');
    }

    public function googleRedirect(Request $request)
    {
        $client = $this->googleClient();
        if ($request->filled('redirect')) {

            $returnUrl = $this->resolveSafeReturnUrl(
                $request,
                $request->query('redirect')
            );

            $request->session()->put('age_return_url', $returnUrl);
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);
        $request->session()->save();

        $client->setState($state);

        $client->addScope('openid');
        $client->addScope('email');
        $client->addScope('profile');
        $client->addScope('https://www.googleapis.com/auth/user.birthday.read');

        $client->setIncludeGrantedScopes(true);
        $client->setPrompt('select_account consent');

        return redirect()->away($client->createAuthUrl());
    }

    public function googleCallback(Request $request)
    {
        $expectedState = $request->session()->pull('google_oauth_state');
        $returnUrl = $request->session()->get('age_return_url', url('/'));

        if (
            !$expectedState ||
            !hash_equals($expectedState, (string) $request->query('state'))
        ) {
            Log::warning('Google OAuth state validation failed.', [
                'has_expected_state' => !is_null($expectedState),
                'has_query_state' => $request->filled('state'),
                'session_id' => $request->session()->getId(),
                'host' => $request->getHost(),
            ]);

            return redirect()->to($returnUrl)
                ->with('error_verification', 'Invalid Google authentication request.');
        }

        if (!$request->filled('code')) {
            return redirect()->to($returnUrl)
                ->with('error_verification', 'Google login was cancelled.');
        }

        try {
            $client = $this->googleClient();
            $token = $client->fetchAccessTokenWithAuthCode($request->code);

            if (isset($token['error']) || empty($token['id_token'])) {
                throw new \Exception('Google token verification failed.');
            }

            $payload = $client->verifyIdToken($token['id_token']);

            if (!$payload) {
                throw new \Exception('Invalid Google ID token.');
            }

            if (
                !filter_var(
                    $payload['email_verified'] ?? false,
                    FILTER_VALIDATE_BOOLEAN
                )
            ) {
                throw new \Exception('Google email is not verified.');
            }

            
            $client->setAccessToken($token);
            $peopleService = new Google_Service_PeopleService($client);

            $isAdult = false;

            try {
                $person = $peopleService->people->get('people/me', [
                    'personFields' => 'birthdays'
                ]);

                $birthdays = $person->getBirthdays();
                if (!empty($birthdays)) {
                    foreach ($birthdays as $birthday) {
                        $date = $birthday->getDate();
                        if ($date && $date->getYear() && $date->getMonth() && $date->getDay()) {
                            $dob = Carbon::createFromDate($date->getYear(), $date->getMonth(), $date->getDay());

                            if ($dob->age >= 18) {
                                $isAdult = true;
                                break;
                            }
                        }
                    }
                }
            } catch (\Throwable $apiEx) {
                Log::info('Google People API birthday fetch skipped or unavailable.', ['message' => $apiEx->getMessage()]);
            }

          
            if ($isAdult) {
                $finalReturnUrl = $this->resolveSafeReturnUrl(
                    $request,
                    $request->session()->pull('age_return_url')
                );

                $this->markVerified($request, 'google_api_dob');

                return redirect()->to($finalReturnUrl);
            }

           
            $request->session()->forget(['age_google_identity', 'google_oauth_state']);

            return redirect()->to($returnUrl)
                ->with('error_verification', 'Error : Access denied. You must be 18 or older, or your Google account age information was not found.');
        } catch (\Throwable $e) {
            Log::error('Google OAuth callback error.', [
                'message' => $e->getMessage(),
            ]);

            report($e);

            return redirect()->to($returnUrl)
                ->with('error_verification', 'Google verification failed. Please try again.');
        }
    }

    public function verifyDob(Request $request)
    {
        $returnUrl = $request->session()->get('age_return_url', url('/'));
        return redirect()->to($returnUrl)
            ->with('error_verification', 'Please use Google Sign-In to verify your age.');
    }

    private function resolveSafeReturnUrl(Request $request, ?string $url): string
    {
        $fallback = url('/');

        if (!is_string($url) || $url === '') {
            return $fallback;
        }

        if (strpos($url, '/') === 0 && strpos($url, '//') !== 0) {
            return $url;
        }

        $targetHost = parse_url($url, PHP_URL_HOST);
        $currentHost = $request->getHost();
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);

        if (
            $targetHost &&
            (
                hash_equals((string) $currentHost, (string) $targetHost) ||
                ($appHost && hash_equals((string) $appHost, (string) $targetHost))
            )
        ) {
            return $url;
        }

        return $fallback;
    }

    private function markVerified(Request $request, string $method)
    {
        $hours = (int) config('services.hours', 12);

        $request->session()->regenerate();

        $request->session()->put([
            'age_verified' => true,
            'age_verification_method' => $method,
            'age_verified_at' => now()->timestamp,
            'age_verified_until' => now()->addHours($hours)->timestamp,
        ]);

        $request->session()->forget([
            'age_google_identity',
            'google_oauth_state',
        ]);

        $request->session()->save();
    }

    private function isVerified(): bool
    {
        return session('age_verified') === true
            && session('age_verified_until', 0) > now()->timestamp;
    }

    private function googleClient(): GoogleClient
    {
        $client = new GoogleClient();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));

        return $client;
    }

    public function reset(Request $request)
    {
        $request->session()->forget([
            'age_verified',
            'age_verification_method',
            'age_verified_at',
            'age_verified_until',
            'age_google_identity',
            'google_oauth_state',
        ]);

        $request->session()->regenerate();

        $returnUrl = $request->session()->get('age_return_url', route('age.verification'));
        return redirect()->to($returnUrl);
    }



    public function show()
    {
        return view('verify');
    }

    public function store(Request $request)
    {
        $age = $request->input('age');
        if ($age >= 18) {
            session(['age_verified' => true]);

            return response()->json([
                'success' => true,
                'redirect_url' => route('dashboard') 
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Verification failed.'
        ], 403);
    }




}

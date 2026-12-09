<?php
namespace App\Http\Controllers;

use Carbon\Carbon;
use Google\Client as GoogleClient;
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

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);
        $request->session()->save();

        $client->setState($state);
        $client->addScope('openid');
        $client->addScope('email');
        $client->addScope('profile');
        $client->setPrompt('select_account');

        return redirect()->away($client->createAuthUrl());
    }

    public function googleCallback(Request $request)
    {
        $expectedState = $request->session()->pull('google_oauth_state');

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

            return redirect()
                ->route('age.verification')
                ->with('error', 'Invalid Google authentication request.');
        }

        if (!$request->filled('code')) {
            return redirect()
                ->route('age.verification')
                ->with('error', 'Google login was cancelled.');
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

            $request->session()->put('age_google_identity', [
                'sub' => $payload['sub'],
                'email' => $payload['email'],
                'name' => $payload['name'] ?? null,
                'authenticated_at' => now()->timestamp,
            ]);
            $request->session()->save();

            return redirect()
                ->route('age.verification')
                ->with('success', 'Google account verified. Enter your date of birth.');
        } catch (\Throwable $e) {
            Log::error('Google OAuth callback error.', [
                'message' => $e->getMessage(),
            ]);

            report($e);

            return redirect()
                ->route('age.verification')
                ->with('error', 'Google verification failed. Please try again.');
        }
    }

    public function verifyDob(Request $request)
    {
        if (!$request->session()->has('age_google_identity')) {
            return redirect()
                ->route('age.verification')
                ->with('error', 'Please complete Google login first.');
        }

        $googleIdentity = $request->session()->get('age_google_identity');

        if (now()->timestamp - $googleIdentity['authenticated_at'] > 600) {
            $request->session()->forget('age_google_identity');

            return redirect()
                ->route('age.verification')
                ->with('error', 'Google verification expired. Please login again.');
        }

        $request->validate([
            'date_of_birth' => [
                'required',
                'date',
                'before_or_equal:' . now()->subYears(18)->toDateString(),
            ],
        ], [
            'date_of_birth.before_or_equal' => 'You must be at least 18 years old.',
        ]);

        $dob = Carbon::parse($request->date_of_birth);

        if ($dob->age < 18) {
            return back()->with('error', 'Access denied. You must be 18 or older.');
        }

        // Pull before markVerified() regenerates the session
        $returnUrl = $this->resolveSafeReturnUrl(
            $request,
            $request->session()->pull('age_return_url')
        );

        $this->markVerified($request, 'google_dob');

        return redirect()->to($returnUrl);
    }



    private function resolveSafeReturnUrl(Request $request, ?string $url): string
    {
        $fallback = url('/');

        if (!is_string($url) || $url === '') {
            return $fallback;
        }

        // Allow relative paths starting with a single slash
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

        return redirect()->route('age.verification');
    }
}

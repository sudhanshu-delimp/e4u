<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Repositories\AttemptLogin\AttemptLoginRepository;
use App\Repositories\Escort\AvailabilityInterface;
use App\Repositories\Service\ServiceInterface;
use App\Repositories\User\UserInterface;
use Exception;
use Illuminate\Support\Facades\Auth;
use App\Models\AttemptLogin;
use App\Models\City;

class ImpersonateController extends Controller
{
    protected $availability;
    protected $service;
    protected $user;
    protected $attemptlogin;
    protected $account;

    public function __construct(AttemptLoginRepository $attemptlogin, UserInterface $user, AvailabilityInterface $availability, ServiceInterface $service)
    {
        $this->availability = $availability;
        $this->service = $service;
        $this->user = $user;
        $this->attemptlogin = $attemptlogin;
    }

    /**
     * Back from child to parent account
     */
    public function backToParent()
    {
        try {
            if (!session()->has('parent_operator_id')) {
                //abort(403, 'No parent session found');
                return redirect()->back()->with('error', 'No parent session found.');
            }

            $parentUser = User::find(session('parent_operator_id'));

            if (!$parentUser) {
                Auth::logout();
                session()->flush();
                return redirect('/operator-login');
            }
            Auth::logout();
            Auth::login($parentUser);

            session()->forget([
                'parent_operator_id',
                'is_impersonated',
                'switch_for'
            ]);

            // store impersonation data AFTER login
            if (session()->has('impersonatedId')) {
                session([
                    'parent_user_id' => session('impersonatedId'),
                    'switch_for' => 'admin_to_any',
                    'is_impersonated' => true,
                    'success2' =>  'Successfully switched back to your account.',
                ]);
            }

            return redirect('/operator-dashboard')->with('success', 'Successfully switched back to your account.');
        } catch (Exception $e) {
            // abort(403, 'No parent session found');
            return redirect()->back()->with('error', 'Something went wrong while backt to the agent account.');
        }
    }

    /**
     * Switch from Agent to Escort or Massage Center account
     */
    public function switchLogin($id)
    {
        try {
            $loggedInUser = Auth::user();

            if ($loggedInUser->type != 9) {
                //abort(403, 'Unauthorized');
                return redirect()->back()->with('error', 'Unauthorized access not allowed.');
            }

         
            $user = User::where('id', $id)->first();

            if (!$user) {
                //abort(404, 'Child account not found');
                return redirect()->back()->with('error', 'Unauthorized access not allowed.');
            }

            Auth::logout();

            // regenerate csrf token
            request()->session()->regenerateToken();

            // login new user
            Auth::login($user);

            // $this->guard()->user();
            $user->update_last_login($user);

            // regenerate new authenticated session
            request()->session()->regenerate();


            $state = $user->state_id;
            $cityId = null;
            $countryId = null;



            // store impersonation data AFTER login
            session([
                'parent_operator_id' => $loggedInUser->id,
                'switch_for' => 'operato_to_agent',
                'is_impersonated' => true,
                'impersonatedId' => (session()->has('parent_user_id') && session('parent_user_id') > 0) ? session('parent_user_id') : 0,
            ]);


            if (($user->type == 5)) {
                return redirect('/agent-dashboard')->with('success', "Successfully switched to the Agent account.");
            }
        } catch (Exception $e) {
            //abort(403, 'No parent session found');
            return redirect()->back()->with('error', 'Something went wrong while switching account.');
        }
    }

    public function getUserIp()
    {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            // IP from shared internet
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            // IP passed from proxy
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
            // Sometimes multiple IPs are returned, get the first one
            $ip = explode(',', $ip)[0];
        } else {
            // Remote IP
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }

    public function getBrowser()
    {
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $browser = "Unknown Browser";

        if (preg_match('/MSIE (\\d+\\.\\d+)/i', $userAgent, $matches)) {
            $browser = "Internet Explorer";
        } elseif (preg_match('/Trident.*rv:(\\d+\\.\\d+)/i', $userAgent, $matches)) {
            $browser = "Internet Explorer";
        } elseif (preg_match('/Edg\\/([0-9\\.]+)/i', $userAgent, $matches)) {
            $browser = "Microsoft Edge";
        } elseif (preg_match('/OPR\\/([0-9\\.]+)/i', $userAgent, $matches)) {
            $browser = "Opera";
        } elseif (preg_match('/Chrome\\/([0-9\\.]+)/i', $userAgent, $matches)) {
            $browser = "Google Chrome";
        } elseif (preg_match('/Safari\\/([0-9\\.]+)/i', $userAgent, $matches)) {
            $browser = "Apple Safari";
        } elseif (preg_match('/Firefox\\/([0-9\\.]+)/i', $userAgent, $matches)) {
            $browser = "Mozilla Firefox";
        }

        return $browser;
    }
}

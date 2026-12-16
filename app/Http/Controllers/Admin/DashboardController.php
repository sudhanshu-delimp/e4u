<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Service;
use App\Models\Duration;
use App\Traits\ResizeImage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Repositories\Tour\TourInterface;
use App\Repositories\User\UserInterface;
use App\Http\Requests\Escort\StoreRequest;
use App\Http\Requests\UpdateEscortRequest;
use App\Repositories\Escort\EscortInterface;
use App\Http\Requests\Escort\StoreRateRequest;
use App\Http\Requests\Escort\StoreTourRequest;
use App\Http\Requests\StoreAvatarMediaRequest;
use App\Repositories\Service\ServiceInterface;
use App\Http\Requests\Escort\UpdateRequestAbout;
use App\Repositories\Duration\DurationInterface;
use App\Http\Requests\Escort\StoreServiceRequest;
use App\Http\Requests\Escort\UpdateRequestPolicy;
use App\Repositories\Escort\EscortMediaInterface;
use App\Http\Requests\Escort\UpdateRequestAboutMe;
use App\Repositories\Escort\AvailabilityInterface;
use App\Http\Requests\Escort\UpdateRequestReadMore;
use App\Http\Requests\Escort\StoreAvailabilityRequest;
use App\Http\Requests\Admin\UpdateStaff;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\Admin\AddNewStaff;
use App\Models\Feedback;
use App\Repositories\Admin\AdminInterface;

class DashboardController extends BaseController
{
    protected $escort;
    protected $agentEscort;
    protected $availability;
    protected $service;
    protected $duration;
    protected $user;
    protected $media;
    protected $tour;
    protected $current_date_time;
    protected $staffRepo;
    protected $viewAccessEnabled;
    protected $editAccessEnabled;
    protected $addAccessEnabled;

    public function __construct(TourInterface $tour, UserInterface $user, DurationInterface $duration, EscortInterface $escort, AvailabilityInterface $availability, ServiceInterface $service, EscortMediaInterface $media, AdminInterface $staffRepo)
    {
        $this->escort = $escort;
        $this->availability = $availability;
        $this->service = $service;
        $this->duration = $duration;
        $this->user = $user;
        $this->media = $media;
        $this->tour = $tour;
        $this->current_date_time = date('Y-m-d H:i:s');
        $this->staffRepo = $staffRepo;
        $this->middleware(function ($request, $next) {

            $user = auth()->user();   // works here

            // Now do everything that needs user data
            $securityLevel = isset($user->staff_detail->security_level) ? $user->staff_detail->security_level : 0;

            $viewAccess = staffPageAccessPermission($securityLevel, 'view');
            $editAccess = staffPageAccessPermission($securityLevel, 'edit');
            $addAccess = staffPageAccessPermission($securityLevel, 'add');

            $this->viewAccessEnabled  = isset($viewAccess['yesNo']) && $viewAccess['yesNo'] == 'yes';
            $this->editAccessEnabled  = isset($editAccess['yesNo']) && $editAccess['yesNo'] == 'yes';
            $this->addAccessEnabled  = isset($addAccess['yesNo']) && $addAccess['yesNo'] == 'yes';

            return $next($request);
        });
    }

    /**
     * Staff Dashboard
     */
    public function index()
    {
        $escorts = $this->escort->all();
        $userEscort = $this->user->all();
        $types = ['0', '2', '3', '4', '5', '8', '9'];
        $today = Carbon::parse(convert_aus_date_time_format(Carbon::now('UTC')));

        $countUsers = function ($start, $end) use ($types) {
            return User::whereBetween('created_at', [
                $start->copy()->setTimezone('UTC'),
                $end->copy()->setTimezone('UTC')
            ])->whereIn('type', $types)->count();
        };

        $allTimeCount = User::whereIn('type', $types)->count();

        return view('admin.dashboard', compact('escorts', 'userEscort','allTimeCount'));
    }
    public function edit()
    {
        $staff = $this->user->find(auth()->user()->id);
        return view('admin.my-account.edit-my-account', compact('staff'));
    }
    public function editPassword()
    {
        $user = $this->user->find(auth()->user()->id);
        return view('admin.my-account.change-password', compact('user'));
    }

    /**
     * Update the staff.
     *
     * @param  \App\Http\Requests\Staff\UpdateStaff  $request
     * 
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateStaff $request)
    {
        $data = [];
        $data = [
            //'name' => $request->name,
            //'gender' => $request->gender,
            'phone' =>  $request->phone,
            //'city_id' =>  $request->location,
            //'gender' =>  $request->gender,
        ];

        $error = true;
        if ($this->user->store($data, auth()->user()->id)) {
            $data = $request->all();
            $user = User::where('id', $data['user_id'])->first();
            $staff = $user->staff_detail;
            $staff->update([
                //'name' => $data['name'] ?? $staff->name,
                'address' => $data['address'] ?? $staff->address,
                'kin_name' => $data['kin_name'] ?? "",
                'kin_relationship' => $data['kin_relationship'] ?? "",
                'kin_mobile' => $data['kin_mobile'] ?? "",
                'kin_email' => $data['kin_email'] ?? "",
                //'location' => $data['location'] ?? $staff->location,
                //'security_level' => $data['security_level'] ?? 3,
                //'position' => $data['security_level'] ?? 3,
                //'commenced_date' => $data['commenced_date'] ?? $staff->commenced_date,
                //'employment_status' => $data['employment_status'] ?? $staff->employment_status,
                //'employment_agreement' => $data['employment_agreement'] ?? $staff->employment_agreement,
                //'building_access_code' => $data['building_access_code'] ?? $staff->building_access_code,
                //'keys_issued' => $data['keys_issued'] ?? $staff->keys_issued,
                //'car_parking' => $data['car_parking'] ?? $staff->car_parking,
            ]);
            $staffSetting = \App\Models\StaffSetting::firstOrNew(['user_id' => $user->id]);
            $staffSetting->idle_preference_time = $data['idle_preference_time'] ?? null;
            $staffSetting->twofa = $data['twofa'] ?? '2';
            $staffSetting->save();
            $error = false;
        }
        return response()->json(compact('error'));
    }

    public function updatePassword(Request $request)
    {
        $error = true;
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|same:new_password_confirmation',
            'new_password_confirmation' => 'required|min:8',
        ], [
            'current_password.required' => 'Please enter your current password.',
            'new_password.required' => 'Please enter a new password.',
            'new_password.min' => 'New password must be at least 8 characters.',
            'new_password.same' => 'New password and confirmation do not match.',
            'new_password_confirmation.required' => 'Please confirm your new password.',
            'new_password_confirmation.min' => 'Password confirmation must be at least 8 characters.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(["status" => false, "message" => 'Your current password is incorrect.']);
        }
        //$user->password = Hash::make($request->new_password);
        //$user->save();
        $data = $request->all();
        $this->user->changeUserPassword($data);
        return response()->json(["status" => true, "message" => 'Your password has been updated successfully!']);
    }

    /**
     * Upload avtar for logged in user
     */
    public function uploadAvatar()
    {
        return view('admin.my-account.upload-avatar');
    }
    public function storeMyAvatar(StoreAvatarMediaRequest $request, $id)
    {
        try {
            if ((int) Auth::id() !== (int) $id) {
                return response()->json(['type' => 1, 'message' => 'Unauthorized'], 403);
            }

            $src = $request->input('src');

            $semicolonPos = strpos($src, ';');
            $mime = substr($src, 5, $semicolonPos - 5); // image/jpeg
            $extension = explode('/', $mime)[1] ?? 'png';
            $extension = strtolower($extension) === 'jpeg' ? 'jpg' : strtolower($extension);

            $commaPos = strpos($src, ',');
            $base64 = substr($src, $commaPos + 1);
            $binary = base64_decode($base64, true);

            $dir = public_path('avatars');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }

            $avatarOwner = Auth::id();
            $avatarName = time() . '-' . $avatarOwner . '.' . $extension;
            $fullPath = $dir . DIRECTORY_SEPARATOR . $avatarName;
            if (File::put($fullPath, $binary) === false) {
                throw new \RuntimeException('Failed to save avatar file');
            }

            $user = $this->user->find($id);
            if (!$user) {
                return response()->json(['type' => 1, 'message' => 'User not found'], 404);
            }

            if (!empty($user->avatar_img)) {
                $oldPath = $dir . DIRECTORY_SEPARATOR . $user->avatar_img;
                if (File::exists($oldPath)) {
                    @File::delete($oldPath);
                }
            }

            $user->avatar_img = $avatarName;
            $user->save();

            $type = 0;
            return response()->json(compact('type', 'avatarName'));
        } catch (\Throwable $e) {
            \Log::error('Error saving avatar for user ' . $id . ': ' . $e->getMessage());
            return response()->json(['type' => 1, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove saved avtar
     */
    public function removeMyAvatar()
    {
        try {
            $user = $this->user->find(auth()->user()->id);

            if (!$user) {
                return response()->json(['type' => 1, 'message' => 'User not found'], 404);
            }
            $path =  public_path('/avatars/' . $user->avatar_img);
            if (File::exists($path)) {
                File::delete($path);
                $user->avatar_img = null;
                $user->save();
            } else {
                return response()->json(['type' => 1, 'message' => 'Image not found!']);
            }
            $defaultImg = asset(config('constants.staff_default_icon'));
            return response()->json(['type' => 0, 'message' => 'Avatar removed successfully', 'img' => $defaultImg]);
        } catch (\Exception $e) {
            \Log::error('Error removing avatar: ' . $e->getMessage());
            return response()->json(['type' => 1, 'message' => 'An error occurred while removing avatar. Please try again.'], 500);
        }
    }

    /**
     * Change password
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        $data = $request->all();
        $resposne = $this->user->changeUserPassword($data);

        if ($resposne['status'])
            return $this->successResponse($resposne['message']);
        else
            return $this->validationError($resposne['message']);
    }

    /**
     * Add staff
     * 
     * @param \Illuminate\Http\Request $request
     */
    public function add_sfaff(AddNewStaff $request)
    {
        $data = $request->all();
        $resposne = $this->staffRepo->addUpdateStaff($data);
        if ($resposne['status'])
            return $this->successResponse($resposne['message']);
        else
            return $this->validationError($resposne['message']);
    }

    /**
     * Edit staff
     * 
     * @param integer $id
     */
    public function editStaff($id)
    {
        $staff = User::with('staff_detail')->where("id", $id)->first();
        if ($staff) {
            return view('admin.management.staff.staff-edit', compact('staff'));
        } else {
            return "";
        }
    }

    /**
     * Store staff
     * 
     * @param \Illuminate\Http\Request $request
     */
    public function update_staff(Request $request)
    {
        $data = $request->all();
        $resposne = $this->staffRepo->addUpdateStaff($data);
        if (isset($resposne['status']) && $resposne['status'])
            return $this->successResponse($resposne['message']);
        else
            return $this->validationError($resposne['message']);
    }
    /**
     * View staff
     * 
     * @param integer $id
     */
    public function viewStaff($id)
    {
        $staff = User::with('staff_detail')->where("id", $id)->first();
        if ($staff) {
            return view('admin.management.staff.staff-view', compact('staff'));
        } else {
            return "";
        }
    }
    /**
     * View staff list
     */
    public function staff_list()
    {
        if (!$this->viewAccessEnabled) {
            //return response()->redirectTo('/dashboard')->with('error', __(accessDeniedMsg()));
        }
        return view('admin.management.staff.staff');
    }

    /**
     * Get all staff list
     */
    public function staff_data_list()
    {
        list($result, $count) = $this->staff_data_pagination(
            request()->get('start'),
            request()->get('length'),
            (request()->get('order')[0]['column']),
            request()->get('order')[0]['dir']
        );
        $data = array(
            "draw"            => intval(request()->input('draw')),
            "recordsTotal"    => intval($count),
            "recordsFiltered" => intval($count),
            "data"            => $result
        );
        return response()->json($data);
    }

    /**
     *  Get all staff list with filter
     * 
     * @param integer $start
     * @param integer $limit
     * @param string $order_key
     * @param string $dir
     */
    public function staff_data_pagination($start, $limit, $order_key, $dir)
    {
        $loggedInUserId = auth()->user()->id;
        $staff = User::with('state', 'staff_detail', 'account_setting', 'LoginStatus')
            ->where('type', config('staff.staff_role_type')) //Type = 6 
            ->where('id', '!=', $loggedInUserId);

        $search = request()->input('search.value');

        if (!empty($search)) {
            $staff->where(function ($query) use ($search) {
                $query->where('member_id', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('state', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        switch ($order_key) {
            case 1:
                $staff->orderBy('id', $dir);
                break;
            case 2:
                $staff->orderBy('name', $dir);
                break;
            default:
                $staff->orderBy('id', 'DESC')->orderBy('id', 'ASC');
                break;
        }

        $total_staffs = $staff->count();
        $staffs = $staff->offset($start)->limit($limit)->get();
        $i = 1;
        foreach ($staffs as $key => $item) {
            //$item->no_of_client = (isset($item->referrals_count) && $item->referrals_count > 0) ? $item->referrals_count : '0';
            $logAndStatus = $item->LoginStatus;
            $item->last_login = ((isset($item->account_setting) && ($item->account_setting->last_login != NULL)) ? convert_aus_date_time_format($item->account_setting->last_login) : 'NA');
            $item->login_count = (isset($logAndStatus->login_count) && $logAndStatus->login_count > 0) ? $logAndStatus->login_count : 0;
            $item->sfaff_id = $item->id;
            $item->territory = isset($item->state->name) ? $item->state->name : 'NA';
            $item->security_level = isset($item->staff_detail->security_level) ? $item->staff_detail->securityLevel($item->staff_detail->security_level) : 'NA';
            $item->position = isset($item->staff_detail->position) ? $item->staff_detail->position($item->staff_detail->position) : 'NA';
            $suspend_html = "";
            $activate_html = "";
            if ($item->status != 'Suspended')
                $suspend_html = '<a class="dropdown-item d-flex justify-content-start gap-10 align-items-center account-suspend-btn" href="javascript:void(0)" data-id=' . $item->id . '>   <i class="fa fa-ban"></i> Suspend</a><div class="dropdown-divider"></div>';
            if ($item->status == 'Suspended')
                $activate_html = '<a class="dropdown-item d-flex justify-content-start gap-10 align-items-center active-account-btn" href="javascript:void(0)" data-id=' . $item->id . '>   <i class="fa fa-check"></i> Activate</a><div class="dropdown-divider"></div>';

            $dropdown = '<div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis fa-ellipsis-v fa-sm fa-fw text-gray-400"></i></a><div class="dot-dropdown dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink" style=""><a class="dropdown-item view-account-btn view-staff-btn d-flex justify-content-start gap-10 align-items-center" href="javascript:void(0)" data-id=' . $item->id . '>  
                <i class="fa fa-eye "></i> View Account</a>';

            if ($this->editAccessEnabled) {
                $dropdown .= '<div class="dropdown-divider"></div>' . $activate_html . $suspend_html;
                $dropdown .= '<a class="dropdown-item d-flex justify-content-start gap-10 align-items-center edit-staff-btn" href="javascript:void(0)" data-id=' . $item->id . '  data-toggle="modal"> <i class="fa fa-pen"></i> Edit </a>';
            }
            $dropdown .= '</div></div>';

            $item->action = $dropdown;
            $i++;
        }
        return [$staffs, $total_staffs];
    }
    /**
     *  Suspent the access of staff dashboard
     * 
     * @param \Illuminate\Http\Request $request
     */
    public function suspend_staff(Request $request)
    {
        if ($request->id && $request->request_type && $request->request_type == 'suspend') {

            $user = User::where('id', $request->id)->first();
            if ($user->status && $user->status == 'Suspended') {
                return $this->successResponse('This Account Already Suspended');
            }

            $user->status = '3';
            $response = $user->save();

            if ($response)
                return $this->successResponse('Account Suspended Successfully');
            else
                return $this->successResponse('Error Occurred while Account Suspending');
        } else {
            return $this->successResponse('Unknown Input Found');
        }
    }

    /**
     * Check email
     * 
     * @param \Illuminate\Http\Request $request
     */
    public function check_staff_email(Request $request)
    {
        $data = $request->all();
        $errors = $this->staffRepo->check_staff_email($data);

        if (!empty($errors))
            return $this->validationError('Email Validation', $errors);
        else
            return $this->successResponse('Email(s) are available');
    }

    /**
     * get data if feedback
     * 
     * @param \Illuminate\Http\Request $request
     */
    public function feedbackList(Request $request)
    {
        try {
            $order_key = request()->input('order.0.column');
            $dir       = request()->input('order.0.dir');
            $dir = $dir === 'asc' ? 'asc' : 'desc';

            list($result, $count) = $this->feedback_data_pagination(
                request()->get('start'),
                request()->get('length'),
                ($order_key),
                $dir
            );
            $data = array(
                "draw"            => intval(request()->input('draw')),
                "recordsTotal"    => intval($count),
                "recordsFiltered" => intval($count),
                "data"            => $result
            );
            return response()->json($data);
        } catch (\Exception $e) {
            \Log::error('Feedback DataTable Error: ' . $e->getMessage());
            return response()->json([
                'draw' => intval($request->get('draw')),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => 'Something went wrong while loading feedback data.'
            ], 500);
        }
    }



    public function feedback_data_pagination($start, $limit, $order_key, $dir)
    {
        $subjects = config('common.feedback_subject');
        $matchedSubjectIds = [];
        $feedback = Feedback::query()->with('option');
        $search = trim(request()->input('search.value'));
        $feedback->with('option');
        $statusSearch = null;
        if (stripos($search, 'pending') !== false) {
            $statusSearch = 1;
        } elseif (stripos($search, 'completed') !== false) {
            $statusSearch = 2;
        }

        if ($search !== '') {
            foreach ($subjects as $id => $label) {
                if (stripos($label, $search) !== false) {
                    $matchedSubjectIds[] = $id;
                }
            }
        }

        if ($search !== '') {
            $feedback->where(function ($query) use ($search, $statusSearch, $matchedSubjectIds) {

                $query->where('ref_number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");

                if (!is_null($statusSearch)) {
                    $query->orWhere('status', $statusSearch);
                }
                if (!empty($matchedSubjectIds)) {
                    $query->orWhereIn('subject_id', $matchedSubjectIds);
                }
            });
        }

        $columns = [
            0 => 'ref_number',
            1 => 'created_at',
            2 => 'subject_id',
            3 => 'email',
            4 => 'status',
        ];

        $dir = strtolower($dir) === 'asc' ? 'asc' : 'desc';

        if ($order_key !== null && is_numeric($order_key) && isset($columns[$order_key])) {
            $feedback->orderBy($columns[$order_key], $dir);
        } else {
            // Default sorting
            $feedback->orderBy('status', 'asc')
                    ->orderBy('created_at', 'desc');
        }

        $total_feedback = $feedback->count();
        $feedbacks = $feedback->offset($start)->limit($limit)->get();

        foreach ($feedbacks as $key => $item) {

            $completedHtml = '';
            $item->ref_number = $item->ref_number;
            $item->date =   isset($item->created_at) ? showDateWithFormat($item->created_at) : 'NA';
            $item->subject = isset($subjects[$item->subject_id]) ? $subjects[$item->subject_id] : 'NA';
            $item->email = isset($item->email) ? $item->email : 'NA';
            $statusText = $item->status_text ?? 'NA';
            $badgeClass = getStatusBadgeClass($statusText);
            if ($item->status ===  "1") {
                $completedHtml =  '<a class="dropdown-item completed_btn d-flex justify-content-start gap-10 align-items-center" href="javascript:void(0)" data-id=' . $item->id . '>  
                <i class="fa fa-check "></i> Completed</a><div class="dropdown-divider"></div>';
            }

            $dropdown = '<div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis fa-ellipsis-v fa-sm fa-fw text-gray-400"></i></a><div class="dot-dropdown dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink" style="">
                ' . $completedHtml . '<a class="dropdown-item d-flex justify-content-start gap-10 align-items-center view-feedback-btn" href="javascript:void(0)" data-id=' . $item->id . '>   <i class="fa fa-eye"></i> View</a>
                </div></div>';

            $item->action = $dropdown;
            $item->status = "<span class='custom_badge {$badgeClass}'>{$statusText}</span>";
        }
        return [$feedbacks, $total_feedback];
    }

    public function feedbackStatusChange(Request $request)
    {
        $feedback = Feedback::findOrFail($request->id);
        $feedback->status = $request->status;
        $feedback->save();
        return response()->json([
            'success'   => true,
            'message'  => $request->status == 2
                ? 'Feedback marked as Completed.'
                : 'Feedback marked as Pending.'
        ]);
    }

    public function feedback(Request $request)
    {

        $yearCount = Feedback::whereYear('created_at', Carbon::now()->year)
            ->count();

        $thisMonthCount = Feedback::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        $todayCount     = Feedback::whereDate('created_at', today())->count();
        $totalCount     = Feedback::count();

        return view('admin.feedback.feedback-list', compact(
            'yearCount',
            'thisMonthCount',
            'todayCount',
            'totalCount'
        ));
    }


    public function getSingleFeedbacktReport(Request $request)
    {
        $subjects = config('common.feedback_subject');
        $feedback = Feedback::with('option')
            ->where('id', $request->feedback_id)
            ->first();

        if ($feedback) {
            $feedback->formatted_created_at = $feedback->created_at
                ? $feedback->created_at->format('d-m-Y')
                : 'NA';

            $feedback->subject_text = $subjects[$feedback->subject_id] ?? 'NA';
        }
        $feedback->feedback_created_at = basicDateFormat($feedback->created_at);
        $feedback->status_text = $feedback->status_text;
        $data = [
            "status"  => 200,
            "error"   => false,
            "message" => "Feedback report successfully fetched.",
            "data"    => $feedback,
        ];

        return response()->json($data);
    }

    public function printSingleFeedbackReport(Request $request)
    {
        $report_id = $request->report_id;

        $subjects = config('common.feedback_subject');
        $feedback = Feedback::with('option')
            ->where('id', $report_id)
            ->first();

        if ($feedback) {
            $feedback->formatted_created_at = $feedback->created_at
                ? $feedback->created_at->format('d-m-Y')
                : 'NA';

            $feedback->subject_text = $subjects[$feedback->subject_id] ?? 'NA';
        }
        $feedback->feedback_created_at = basicDateFormat($feedback->created_at);
        $feedback->status_text = $feedback->status_text;

        return view('admin.prints_file.feedback_print', ['feedback' => $feedback]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Agent\AddNewAgent;
use App\Models\User;
use App\Models\VariablAgentOperator;
use App\Repositories\Agent\AgentInterface;
use Illuminate\Http\Request;
use Laravel\Ui\Presets\React;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class AgentController extends BaseController
{
    protected $current_date_time;
    protected $agentRepo;
    protected $viewAccessEnabled;
    protected $editAccessEnabled;
    protected $addAccessEnabled;
    protected $sidebar;

    public function __construct(AgentInterface $agentRepo)
    {
        $this->current_date_time = date('Y-m-d H:i:s');
        $this->agentRepo = $agentRepo;
        $this->middleware(function ($request, $next) {

            $user = auth()->user();   // works here

            // Now do everything that needs user data
            $securityLevel = isset($user->staff_detail->security_level) ? $user->staff_detail->security_level : 0;

            $viewAccess = staffPageAccessPermission($securityLevel, 'view');
            $editAccess = staffPageAccessPermission($securityLevel, 'edit');
            $addAccess = staffPageAccessPermission($securityLevel, 'add');
            $this->sidebar = staffPageAccessPermission($securityLevel, 'sidebar');

            $this->viewAccessEnabled  = isset($viewAccess['yesNo']) && $viewAccess['yesNo'] == 'yes';
            $this->editAccessEnabled  = isset($editAccess['yesNo']) && $editAccess['yesNo'] == 'yes';
            $this->addAccessEnabled  = isset($addAccess['yesNo']) && $addAccess['yesNo'] == 'yes';

            if (isset($this->sidebar['management']['yesNo']) && $this->sidebar['management']['yesNo'] == 'no') {
                return response()->redirectTo('/admin-dashboard/dashboard')->with('error', __(accessDeniedMsg()));
            }

            return $next($request);
        });
    }


    public function agent_list(Request $request)
    {
        
        //$lists = User::where('type','5')->get();
        //dd($lists);
        
        $commissionfee = VariablAgentOperator::all()->toArray();
        return view('admin.management.agent',compact('commissionfee'));

    }


    public function agent_data_list()
    {
        list($result, $count) = $this->agent_data_pagination(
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


    public function agent_data_pagination($start, $limit, $order_key, $dir)
    {
        $agent = User::with('state','agent_detail','account_setting')
                    ->withCount('referrals') 
                    ->where('type','5');

      
        
        $search = request()->input('search.value');

           if (!empty($search)) {
            $agent->where(function ($query) use ($search) {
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
                    $agent->orderBy('id', $dir);
                    break;
                case 2:
                    $agent->orderBy('name', $dir);
                    break;
                    
                default:
                    $agent->orderBy('id', 'DESC')->orderBy('id', 'ASC');
                    break;
            }

      

        $total_agents = $agent->count();
        $agents = $agent->offset($start)->limit($limit)->get();

            
         


        $i = 1;
               
        foreach($agents as $key => $item) {

            $item->no_of_client = (isset($item->referrals_count) && $item->referrals_count>0) ? $item->referrals_count : '0';
            $item->last_login = ((isset($item->account_setting) && ($item->account_setting->last_login!=NULL)) ? convert_aus_date_time_format($item->account_setting->last_login) : 'NA');
            $item->agent_id = $item->id;
            	
            //$item->territory = isset($item->state->name) ? $item->state->name : 'NA';
            $item->territory = isset($item->state->iso2) ? $item->state->iso2 : 'NA';
            $statusText = $item->status ?? 'NA';
            $badgeClass = getStatusBadgeClass($statusText);
            
            $suspend_html = "";
            $activate_html ="";
            $updatePassword = "";

            if($item->status!='Suspended')
            $suspend_html = '<a class="dropdown-item d-flex justify-content-start gap-10 align-items-center account-suspend-btn" href="javascript:void(0)" data-id='.$item->id.'>   <i class="fa fa-ban"></i> Suspend</a>
                        <div class="dropdown-divider"></div>' ;  

            if($item->status=='Suspended')
            $activate_html = '<a class="dropdown-item d-flex justify-content-start gap-10 align-items-center active-account-btn" href="javascript:void(0)" data-id='.$item->id.'>   <i class="fa fa-check"></i> Activate</a>
                        <div class="dropdown-divider"></div>' ; 
                        
            $edit_html = '<a class="dropdown-item d-flex justify-content-start gap-10 align-items-center edit-agent-btn" href="javascript:void(0)" data-id='.$item->id.'  data-toggle="modal"> <i class="fa fa-pen"></i> Edit </a><div class="dropdown-divider"></div>';
            
            $view_html = '<a class="dropdown-item view-account-btn d-flex justify-content-start gap-10 align-items-center" href="javascript:void(0)" data-id='.$item->id.'>  <i class="fa fa-eye "></i> View Account</a>';

             if ($this->editAccessEnabled) {
             if($item->status=='Suspended' || $item->status=='Active') {
             $updatePassword = '<a class="dropdown-item d-flex justify-content-start gap-10 align-items-center update_password" href="javascript:void(0)" data-id=' . $item->id . '  data-toggle="modal"> <i class="fa fa-pen"></i>Reset Password</a><div class="dropdown-divider"></div>';
             }

            $dropdown = '<div class="dropdown no-arrow">
                                             <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                             <i class="fas fa-ellipsis fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                             </a>
                                             <div class="dot-dropdown dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink" style="">'.$activate_html.$edit_html.$updatePassword.$suspend_html.$view_html.'</div>
                                          </div>';
             } else {
                $dropdown = '<div class="dropdown no-arrow">
                                             <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                             <i class="fas fa-ellipsis fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                             </a>
                                             <div class="dot-dropdown dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink" style="">'.$view_html.'</div>
                                          </div>';
             }
            
                      $preferences = getUserNotificationPreferences($item);
                      $communication = [];

                      if ($preferences['text_enabled']) 
                          $communication[] = 'Text';
                      

                      if ($preferences['email_enabled']) 
                          $communication[] = 'Email';

                      $viewerContactType = (array)$item->viewer_contact_type ?? [];
                        $contact = [];
                        if( count($viewerContactType) > 0) {
                        if (in_array('1', $viewerContactType)) {
                            $contact[] = 'Text';
                        }
                        if (in_array('2', $viewerContactType)) {
                            $contact[] = 'Email';
                        }
                        if (in_array('3', $viewerContactType)) {
                            $contact[] = 'Call Me';
                        }
                    }
                        
                    
            $item->communication = (count($contact) > 0) ? implode(', ', $contact) : "NA";
            $item->status_text = "<span class='custom_badge {$badgeClass}'>{$statusText}</span>";
            $item->action = $dropdown;
            $i++;
        }

        return [$agents, $total_agents];
    }


    public function suspend_agent(Request $request)
    {
        if($request->id && $request->request_type && $request->request_type=='suspend')
        {

            $user = User::where('id',$request->id)->first();
            if($user->status && $user->status=='Suspended')
            {
                return $this->successResponse('This Account Already Suspended'); 
            }
            
            $user->status = '3';
            $response = $user->save();

            if($response)
            return $this->successResponse('Account Suspended Successfully'); 
            else
            return $this->successResponse('Error Occurred while Account Suspending');
        }
        else
        {
            return $this->successResponse('Unknown Input Found');
             
        }
         
    }


    public function check_agent_email(Request $request)
    {
        $data = $request->all();
        $errors = $this->agentRepo->check_agent_email($data);

        if (!empty($errors)) 
        return $this->validationError('Email Validation',$errors);
        else
        return $this->successResponse('Email(s) are available');
        
    }



    public function add_agent(AddNewAgent $request)
    {

        $data = $request->all();
        $resposne = $this->agentRepo->addUpdateAgent($data);
        if($resposne['status'])
        return $this->successResponse($resposne['message']);
        else
        return $this->validationError($resposne['message']);
    }

    public function update_agent(AddNewAgent $request)
    {

        $data = $request->all();
        $resposne = $this->agentRepo->addUpdateAgent($data);
        if(isset($resposne['status']) && $resposne['status'])
        return $this->successResponse($resposne['message']);
        else
        return $this->validationError($resposne['message']);
    }

    public function approve_agent_account(Request $request)
    {
        $data = $request->all();
        $resposne = $this->agentRepo->change_user_status($data);
        if($resposne['status'])
        return $this->successResponse($resposne['message']);
        else
        return $this->validationError($resposne['message']);
    }

     public function activate_user(Request $request)
    {

        $data = $request->all();
        $resposne = $this->agentRepo->activate_user($data);
        if($resposne['status'])
        return $this->successResponse($resposne['message']);
        else
        return $this->validationError($resposne['message']);
    }

    public function agent_monthly_report(Request $request)
    {  
        return view('admin.management.agents.agents-monthly-report');
    }

    /**
     * Delete Agreement or signature file
     */
    public function deleteAgentFile(Request $request)
    {
        $userId = $request->filled('userId') ? $request->userId: null;
        $type = $request->filled('type') ? $request->type: null;

        $user = User::where('id', $userId)->with('agent_detail')->first();
        $agent = $user->agent_detail ?? null;
        if ($agent) {
            $filePath = ($type == "agreement") ? $agent->agreement_file : $agent->signature_file;
            if ($filePath) {
                $res = $this->deleteFile(public_path('storage/'.$filePath));
                if ($res) {
                    if($type == "agreement") {
                        $agent->agreement_file = null;
                    } else {
                         $agent->signature_file = null;
                    }
                    $agent->save();
                    return response()->json(['status' => true, 'message' => 'File deleted successfully.'], 200);
                }
            }
        }

        return response()->json(['status' => false, 'message' => 'Something went wrong. Please try later.'], 422);
    }
    
}

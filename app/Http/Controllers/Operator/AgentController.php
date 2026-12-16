<?php

namespace App\Http\Controllers\Operator;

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
use PDF;

class AgentController extends BaseController
{
    protected $current_date_time;
    protected $agentRepo;

    public function __construct(AgentInterface $agentRepo)
    {
        $this->current_date_time = date('Y-m-d H:i:s');
        $this->agentRepo = $agentRepo;
    }


    public function agent_list(Request $request)
    {

        //$lists = User::where('type','5')->get();
        //dd($lists);

        $commissionfee = VariablAgentOperator::all()->toArray();
        return view('operator.management.agents.agent', compact('commissionfee'));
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
        $userId = auth()->user()->id;
        $user = auth()->user();
        $countryId = $user->operator->country_id;

        $agent = User::with('state', 'agent_detail', 'account_setting')
            ->withCount('referrals')
            ->where('type', '5')
            ->where(function ($query) use ($countryId) {
                $query->orWhereHas('state', function ($q) use ($countryId) {
                    $q->where('country_id',  $countryId);
                });
            });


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

        foreach ($agents as $key => $item) {

            $item->no_of_client = (isset($item->referrals_count) && $item->referrals_count > 0) ? $item->referrals_count : '0';
            $item->last_login = ((isset($item->account_setting) && ($item->account_setting->last_login != NULL)) ? convert_aus_date_time_format($item->account_setting->last_login) : 'NA');
            $item->agent_id = $item->id;

            //$item->territory = isset($item->state->name) ? $item->state->name : 'NA';
            $item->territory = isset($item->state->iso2) ? $item->state->iso2 : 'NA';
            $statusText = $item->status ?? 'NA';
            $badgeClass = getStatusBadgeClass($statusText);

            $suspend_html = "";
            $activate_html = "";
            $updatePassword = "";
            $switch_account_route =  "'" . route('operator.switch-to-child', $item->id) . "'";

            $switch_confirm_message =  "'" . "Are you sure you want to switch to the Agent account?" . "'";
            $switch = '<a class="dropdown-item d-flex align-items-center gap-10 toggle-report"   href="javascript:void(0)" onclick="return switchAccount(' . $switch_account_route . ', ' . $switch_confirm_message . ')" ><i class="fa fa-random"></i> Switch To</a><div class="dropdown-divider"></div>';

            $view = '<a class="dropdown-item view-account-btn view-agent-btn d-flex justify-content-start gap-10 align-items-center" href="javascript:void(0)" data-id=' . $item->id . '>  
                <i class="fa fa-eye "></i> View Account</a>';

            $dropdown = '<div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" data-boundary="window" aria-haspopup="true"  aria-expanded="false"><i class="fas fa-ellipsis fa-ellipsis-v fa-sm fa-fw text-gray-400"></i></a>
                <div class="dot-dropdown dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink" style="">';

            $dropdown .= $switch.$view;
            $dropdown .= '</div></div>';

            $item->status_text = "<span class='custom_badge {$badgeClass}'>{$statusText}</span>";
            $item->action = $dropdown;
            $i++;
        }

        return [$agents, $total_agents];
    }

    /**
     * View Agent
     * 
     * @param Illuminate\Http\Request $request
     * @return \Illuminate\Contracts\View\View|string
     */
    public function viewAgent(Request $request)
    {
        $userId = $request->user_id;
        $agent = User::with('state', 'agent_detail', 'account_setting')->where("id", $userId)->first();
        if ($agent) {
            $showAgentPrintForm = false;
            return view('operator.management.agents.partial-view-agent', compact('agent', 'showAgentPrintForm'));
        } else {
            return "";
        }
    }

    /**
     * Print the agent details as a PDF.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function printAgent(Request $request)
    {
        try {
            $userId  = $request->user_id;

            $agent = User::with('state', 'agent_detail', 'account_setting')->where("id", $userId)->first();
            if ($agent) {
                $memberId = $agent->member_id;
                $fileName = 'agent_detail_' . $memberId . '.pdf';
                $pdf = PDF::loadView(
                    'operator.management.agents.print_agent_detail',
                    ['agent' => $agent]
                )->setOption(['isRemoteEnabled' => true]);
                return $pdf->stream($fileName);
            } else {

                return redirect()->back()->with('error', 'Agent not found.');
            }
        } catch (Exception $e) {
            Log::info("Error in print agent detail: " . $e->getMessage());
            return redirect()->back()->with('error', 'Agent not found.');
        }
    }
}

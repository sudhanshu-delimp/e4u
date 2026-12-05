<?php

namespace App\Http\Controllers\Admin\Administration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\User\UserInterface;
use Carbon\Carbon;
use App\Models\User;
use App\Models\PaymentHistory;
use App\Models\FeesConciergeService;
use App\Models\FeesSupportService;
use App\Traits\DataTablePagination;
use DataTables;
use Exception;

class SupportServicController extends Controller
{
    protected $user;
    protected $account;
    protected $local_timezone;
    use DataTablePagination;

    public function __construct(UserInterface $user)
    {
        $this->user = $user;

        $this->middleware(function ($request, $next) {
            $this->account = auth()->user();
            $this->local_timezone = config('common.local_timezone');
            return $next($request);
        });
    }

    public function index() {}

    public function financialReport()
    {
        return view('admin.support-services.financial-report');
    }

    public function processPayment()
    {
        $fees_concierge_services = FeesConciergeService::all()
        ->map(function ($item) {
        $item->name = $item->service_type;
        $item->category = 'Concierge';

        return $item;
        });

        $fees_support_services = FeesSupportService::all()
        ->map(function ($item) {
        $item->name = $item->fee;

        return $item;
        });

        $categoryOrder = [
        'My Account',
        'Profile Management',
        'Concierge',
        'My Playbox',
        ];

        $services = $fees_concierge_services
        ->concat($fees_support_services)
        ->sortBy('name')
        ->groupBy('category')
        ->sortBy(function ($items, $category) use ($categoryOrder) {
        return array_search($category, $categoryOrder);
        });

       // print_this($services,1);
        return view('admin.support-services.process-payment', compact('services'));
    }

    public function summary()
    {
        return view('admin.support-services.summary');
    }

    public function summaryData(Request $request)
    {
        $query = PaymentHistory::where('service','Support Service');
        return DataTables::of($query)
            ->addColumn('ref_no', function ($row) {
                return $row->ref_no;
            })
            ->addColumn('service', function ($row) {
                return view('admin.support-services.partials.summary-service-cell', compact('row'))->render();
            })
            ->addColumn('transaction_at', function ($row) {
                return convert_aus_date_time_format($row->created_at);;
            })
            ->addColumn('total_payable_amount', function ($row) {
                return formatCurrency($row->total_payable_amount);
            })
            ->addColumn('card', function ($row) {
                return $row->card;
            })
            ->addColumn('completed_by_member_id', function ($row) {
                return isset($row->createdBy->member_id) ? $row->createdBy->member_id : $row->completedByUser->member_id;;
            })
            ->addColumn('action', function ($row) {
                $action = '<div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-ellipsis fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                </a>
                <div class="dot-dropdown dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink" style="">';
                $action .= '<a class="dropdown-item d-flex align-items-center justify-content-start gap-10" href="#" data-toggle="modal" data-item="' . encrypt($row->id) . '" data-target="#view-listing" > <i class="fa fa-eye"></i> View Summary </a>';
                $action .= '<a class="dropdown-item d-flex align-items-center justify-content-start gap-10" href="#" data-toggle="modal" data-item="' . encrypt($row->id) . '" data-target="#view-tax-invoice" > <i class="fa fa-eye"></i> View Invoice </a>';
                $action .= '</div></div>';
                return $action;
            })
            ->rawColumns(['service', 'action'])
            ->make(true);
    }
}

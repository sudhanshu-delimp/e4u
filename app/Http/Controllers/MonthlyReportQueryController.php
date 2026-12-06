<?php

namespace App\Http\Controllers;

use App\Http\Controllers\BaseController;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use App\Models\MonthlyReportQuery;
use App\Models\AgentMonthlyReport;
use App\Models\OperatorMonthlyReport;
use App\Models\Operator;
use Exception;
use PDF;
use App\Models\Notification;


class MonthlyReportQueryController extends BaseController
{
    /**
     * Update the status
     * 
     * @param \Illuminate\Http\Request $request
     */
    public function monthlyReportQuery(Request $request)
    {
        $report = true;
        //'pending','approved','rejected','paid','query','query_resolved'
        try {
            $data = $request->all();
            $userId = auth()->user()->id;
            $userType = auth()->user()->type;
            $feeReportType = "";
            if ($data) {
                $id = $data['id'];
                $status = $data['status'];
                $reportFor = $data['report_for'];
                $note = trim($data['note']) ?? "";
                if (empty($note)) {
                    return $this->errorResponse('Please enter your query.');
                }
                if ($reportFor == 'operator') {
                    $feeReportType = "operator";
                    $report = OperatorMonthlyReport::where('id', $id)->first();
                } else {
                    $report = AgentMonthlyReport::where('id', $id)->first();
                    $feeReportType = "agent";
                }

                if ($report) {
                    $sreportStatus = $report->status;
                    if (in_array($sreportStatus, ['pending', 'query_resolved', 'query'])) {
                       
                        if(in_array($userType, ['1', '9']) && $reportFor == 'agent' &&  $sreportStatus == 'pending'){
                            $report->status = 'query';
                        } else if(in_array($userType, ['1']) && $reportFor == 'operator' &&  $sreportStatus == 'pending'){
                            $report->status = 'query';
                        } else if(in_array($userType, ['1', '9']) && $reportFor == 'agent' &&  $sreportStatus == 'query_resolved'){
                            $report->status = 'query_resolved';
                        } else if(in_array($userType, ['1']) && $reportFor == 'operator' &&  $sreportStatus == 'query_resolved'){
                            $report->status = 'query_resolved';
                        } else {
                              $report->status = 'query';
                        }
                       
                    }

                    if ($report->save()) {

                        $userType = auth()->user()->type;
                        $reportQueryObj = (new MonthlyReportQuery);
                        $reportQueryObj->fee_report_id = $id;
                        $reportQueryObj->fee_report_type = $feeReportType;
                        $reportQueryObj->status = 'query';
                        $reportQueryObj->submitted_by = $userId;
                        $reportQueryObj->user_type = $userType;
                        $reportQueryObj->report_date = date('Y-m-d H:i:s');;
                        $reportQueryObj->notes = $note;
                        $reportQueryObj->save();

                        $msg = 'Query submitted successfully';
                        return $this->successResponse($msg);
                    }
                } else {
                    return $this->errorResponse('Monthly fee report data not found.');
                }
            }
        } catch (\Throwable $e) {
            \Log::error('Error saving monthly report query for user ' . $e->getMessage());
        }
        return $this->errorResponse('Error occurred while updating the status.');
    }

    /**
     * View the monthly fee queries
     * 
     * @param \Illuminate\Http\Request $request
     */
    public function viewQuery(Request $request)
    {
        try {
            $results = [];
            $userId = auth()->user()->id;
            $userType = auth()->user()->type;
            $data = $request->all();
            $msg = [
                'messages' => []
            ];
            if (isset($data['id']) && $data['id'] > 0) {
                $id = $data['id'];
                $feeReportType = isset($data['fee_report_type']) ? $data['fee_report_type'] : "";
                $queryObj = (new MonthlyReportQuery);

                $queryData = $queryObj->with('submittedBy')
                    ->where('fee_report_id', $id)
                    ->where('fee_report_type', $feeReportType)
                    ->where('status', 'query')
                    ->where('notes', '!=', "")
                    ->orderBy("created_at", "ASC")
                    ->get();
                // ->groupBy('user_type');

                if ($queryData->isNotEmpty()) {
                    $i = 0;
                    foreach ($queryData as $result) {

                        if (!$result->submittedBy) {
                            continue;
                        }

                        $msg['messages'][] = [
                            'member_id'  => $result->submittedBy->member_id,
                            'email' => $result->submittedBy->email,
                            'name' => ($result->user_type == '5') ? $result->submittedBy->business_name : $result->submittedBy->name,
                            'message' => $result->notes,
                            'user_type'=> (string) $result->user_type,
                            'report_date'=> $result->report_date,
                            'created_at' => $result->created_at,
                            'side' => ($userType == $result->user_type)? 'sender' : 'receiver',
                        ];
                    }

                    return response()->json([
                        'status' =>  true,
                        'conversations' => $msg,
                    ], 200);
                }
            }
        } catch (\Throwable $e) {
            \Log::error('Monthly report query not found. ' . $e->getMessage());
        }
        return response()->json([
            'status' =>  false,
            'conversations' => [],
        ], 200);
    }

    /**
     * View monthly fee invoice
     * 
     * @param \Illuminate\Http\Request $request
     */
    public function viewMonthlyTaxInvoice(Request $request)
    {
        try {
            $reportId  = $request->report_id;
            $reportFor  = $request->report_for;
            $console  = $request->console;
            if ($reportFor == 'operator') {
                $report = OperatorMonthlyReport::where('id', $reportId)->first();
            } else {
                $report = AgentMonthlyReport::where('id', $reportId)->first();
            }
            if ($report) {
                $html = view(
                    'modal.monthly_report.partial_monthly_tax_invoice',
                    compact('report', 'console', 'reportFor')
                )->render();

                return response()->json([
                    'status' =>  true,
                    'html' => $html,
                ], 200);
            }
        } catch (\Throwable $e) {
            \Log::error('Monthly report invoice not found for view. ' . $e->getMessage());
        }
        return response()->json([
            'status' =>  false,
            'html' => "",
            'message' => "Tax invoice data not found.",
        ], 200);
    }

    /**
     * Print the monthly tax invoice
     * 
     * @param \Illuminate\Http\Request $request
     */
    public function printMonthlyTaxInvoice(Request $request)
    {
        try {
            $reportId  = $request->invoice_monthly_report_id;
            $reportFor  = $request->invoice_report_for;
            $invoiceConsole  = $request->invoice_console;

           if ($reportFor == 'operator') {
                $report = OperatorMonthlyReport::with('operator')->where('id', $reportId)->first();
            } else {
                 $report = AgentMonthlyReport::with('state', 'agent')->where('id', $reportId)->first();
            }

            if ($report) {
                $pdfName = "monthly_'.$reportFor.'_tax_invoice.pdf";
                $pdf = PDF::loadView(
                    'operator.management.reports.print_monthly_tax_invoice',
                    ['report' => $report, 'console' => $invoiceConsole, 'reportFor' => $reportFor]
                )->setOption(['isRemoteEnabled' => true]);
                return $pdf->stream($pdfName);
            }
        } catch (\Throwable $e) {
            \Log::error('Monthly report invoice not found for print. ' . $e->getMessage());
        }
        return redirect()->back()->with('error', __('Monthly report tax invoice not found for print'));
    }

    /** 
     * For testing purpose
     */
        public function viewMonthlyTaxInvoiceTest()
    {
        try {
            $reportId  = 2;
            $reportFor  = 'agent';
            $console  = 'operator';
            if ($reportFor == 'operator') {
                $report = OperatorMonthlyReport::with('operator')->where('id', $reportId)->first();
            } else {
                $report = AgentMonthlyReport::with('state', 'agent')->where('id', $reportId)->first();
            }
            if ($report) {
               // dd( $report->toArray());
                return view(
                    'modal.monthly_report.partial_monthly_tax_invoice',
                    compact('report', 'console', 'reportFor')
                );
            }
        } catch (\Throwable $e) {
            \Log::error('Monthly report invoice not found for view. ' . $e->getMessage());
        }
       
    }
}

<?php

namespace App\Mail\monthlyReport;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use PDF;

class MonthlyTaxInvoiceEmail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
    public  $body;

    public function __construct($body, $reportFor, $console = "")
    {
        $this->data = $body;
        $this->reportFor = $reportFor;
        $this->console = $console;
    }


    public function build()
    {
        $report = $this->data;
        $invoiceNumber = $report->invoice_number;
        $periodEndDate = getAustraliaTime($report->billing_period_to, 'd-m-Y');
        $reportFor = $this->reportFor;
        $pdf = PDF::loadView(
            'operator.management.reports.print_monthly_tax_invoice',
            [
                'report' => $this->data,
                'console' => $this->console,
                'reportFor' => $this->reportFor,
                'print' => true,
            ]
        );
        $pdfName = $reportFor.'_tax_invoice_'.$invoiceNumber.".pdf";

        if ($reportFor == 'agent') {
            return $this->from(config('mail.from.address'))
                ->subject('Agent Tax Invoice For Period Ending: ' . $periodEnding)
                ->markdown('emails.monthlyReport.agent_tax_invoice')
                ->with('report',  $report)
                ->attachData(
                $pdf->output(),
                $pdfName,
                [
                    'mime' => 'application/pdf'
                ]
            ); 
        } else {
            return $this->from(config('mail.from.address'))
                ->subject('Agent Tax Invoice For Period Ending: ' . $periodEnding)
                ->markdown('emails.monthlyReport.operator_tax_invoice')
                ->with('report',  $report)
                ->attachData(
                $pdf->output(),
                $pdfName,
                [
                    'mime' => 'application/pdf'
                ]
            ); 
        }
    }
}

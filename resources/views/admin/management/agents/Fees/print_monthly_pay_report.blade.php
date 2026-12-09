<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent Montly Fee Report</title>
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link href="{{ asset('assets/dashboard/css/dk-style.css?v1.2') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900" rel="stylesheet">
        <style>
        @media print {
            body,
            table,
            table th,
            table td,
            table th *,
            table td * {
                font-family: "Poppins", sans-serif;
                border-top: 0px;
                border-bottom: 0px;
            }
        }

        table th,
        table td {
            font-family: "Poppins", sans-serif;
        }

        .heading {
            display: block;
            font-size: 1rem;
            font-weight: 500;
            line-height: 1px;
        }

        @page {
            size: A4;
        }

        h2 {
            font-size: 16px;
            font-weight: bold;
        }

        h6 {
            font-size: 16px;
        }

        .table td {
            vertical-align: middle;
        }

        table td {
            padding: .75rem;
            color: #333 !important;
            font-size: 12px;
        }

        table th {
            padding: .45rem .75rem .55rem !important;
            font-size: 12px;
            font-weight: 500;
            vertical-align: middle;
           font-family: "Poppins", sans-serif;
        }
        .font-weight-bold{color:#fff !important;}
    </style>
</head>
<body style="margin:0;width:100%">
    @php
        $path = public_path('/assets/dashboard/img/auth.png');
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);

        $payAgentId = $reportData['payAgentId'];
        $payMonthlyReportDate = $reportData['payMonthlyReportDate'];
        $payMonthlyReportMonth = $reportData['payMonthlyReportMonth'];
        $payAgenFee = number_format($reportData['payAgenFee'], 2);
        $payMonthlyGST = number_format($reportData['payMonthlyGST'], 2); 
        $agentPayAmount = number_format($reportData['agentPayAmount'], 2); 
    @endphp    
    <!-- Body -->

        <table class="table mb-0 common_accordian_table" style="background-color:#000;">
            <tr>
                <td style="text-align: left !important;"> <span>
                        <img src="{{ $base64 }}" style="width: 25px;">
                    </span><span
                        style="color:#fff; font-weight:bold;text-align: left !important;padding-top:-20px;font-size: 14px;">Payment
                        Authorisation</span> </td>
            </tr>
        </table>
        <table class="w-100 table common_modal_table" style="padding: 20px 0 0 0;">
            <tr>
                <td style="font-weight: bold; color: #000 !important;text-align:right;">Agent ID:</td>
                <td style="text-align:right;"><span id="payAgentId">{{$payAgentId}}</span></td>
                <td style="font-weight: bold; color: #000 !important;text-align:right;">Period Ending:</td>
                <td><span id="payMonthlyReportDate">{{$payMonthlyReportDate}}</span></td>
            </tr>
            <tr>
                <td style="font-weight: bold; color: #000 !important;text-align:right;">Fee Total:</td>
                <td style="text-align:right;"><span id="payAgenFee">${{number_format($payAgenFee,2)}}</span></td>
                <td style="font-weight: bold; color: #000 !important;text-align:right;">Month:</td>
                <td><span id="payMonthlyReportMonth">{{$payMonthlyReportMonth}}</span></td>
            </tr>
            <tr>
                <td style="font-weight: bold; color: #000;text-align:right;" colspan="3">GST:</td>
                <td><span id="payMonthlyGST"></span>${{$payMonthlyGST}}</td>
            </tr>
            <tr>
                <td style="font-weight: bold; color: #000;text-align:right;"  colspan="3">Balance Due:</td>
                <td><span id="agentPayAmount"></span>${{$agentPayAmount}}</td>
            </tr>
        </table>
        <p style="font-size: 14px;">
            
            @if(config('constants.bbt_pay_enabled'))
            The Fee for the month is authorised for payment into the Operator’s nominated Bank Account for the Agent.
            @else
            The Fee for the month is authorised for payment into the Agent’s nominated Bank Account for the Agent.
            @endif
        </p>
        <p style="margin-top: 25px;font-size: 14px;">
        Managing Director: <span style="display: inline-block; border-bottom: 1px solid #000; width: 250px;"></span>
    </p>

    <div style="margin-top: 0px; font-size: 14px;">
        <hr style="margin-top: 20px; margin-bottom:30px;">
        <p style="font-weight: bold; color: #000; margin-bottom: 20px;font-size: 14px;">Office Use Only:</p>

        <table style="width: 100%; border:0 !important;font-size: 14px;">
            <tr>
                <td style="padding: 5px 0;font-size: 14px;width:50%;border:0 !important;">EFT Date: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                <td style="padding: 5px 0;font-size: 14px;width:50%;border:0 !important;">General Ledger: ______________________________</td>
            </tr>
            <tr>
                <td colspan="2" style="width:100%;padding: 50px 0;font-size: 14px; border:0 !important;text-align:left;">Processed by: ______________________________________</td>
            </tr>
        </table>
    </div>
</body>
</html>

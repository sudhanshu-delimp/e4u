@php
    $logoImg = asset('assets/images/escorts4u-logo.png');
    $countryCurrencySymbol = config('constans.country_currency_symbol');


    if ($console == 'operator' && $reportFor == 'agent') {
        $logoImg = asset('assets/images/escorts4uReversed.png');
        $bgColor = '#003c3e;';
        $divTitleColor = '#003c3e;';
        $tdTitleColor = '#53657d;';
        $tdValueColor = '#003c3e;';
    } elseif ($console == 'operator' && $reportFor == 'operator') {
        $bgColor = '#003c3e;';
        $divTitleColor = '#003c3e;';
        $tdTitleColor = '#53657d;';
        $tdValueColor = '#003c3e;';
    } elseif ($console == 'agent' && $reportFor == 'agent') {
        $logoImg = asset('assets/images/escorts4uReversed.png');
        $bgColor = '#0080ff;';
        $divTitleColor = '#000000;';
        $tdTitleColor = '#000000;';
        $tdValueColor = '#000000;';
    } elseif ($console == 'admin' && $reportFor == 'agent') {
        $bgColor = '#0080ff;';
        $logoImg = asset('assets/images/escorts4uReversed.png');
        $divTitleColor = '#000000;';
        $tdTitleColor = '#000000;';
        $tdValueColor = '#000000;';
    } elseif ($console == 'admin' && $reportFor == 'operator') {
        $bgColor = '#003c3e;';
        $divTitleColor = '#003c3e;';
        $tdTitleColor = '#000000;';
        $tdValueColor = '#000000;';
    } else {
        $bgColor = '#0080ff;';
        $divTitleColor = '#003c3e;';
        $tdTitleColor = '#000000;';
        $tdValueColor = '#000000;';
    }
    $website = "";
    $commisionAmount = 0.00;
    if ($reportFor == 'operator') {
        $businessName = $report->operator->name;
        $abn = $report->operator->abn;
        $businessAddress = $report->operator->business_address;;
        $phone = $report->operator->phone;
        $email = $report->operator->email;
        $invoiceNumber = $report->invoice_number;
        $reportApproved = $report->report_approved;
        $countryId = $report->country_id;
        $territory = config("operator.countryAbr.$countryId");
        $memberId = $report->operator->member_id;
        $userName = $report->operator->name;
        $commisonPerCent = 2;
        $spend = $report->spend;
        $fees = $report->fees;
    
    } else {
        $businessName = $report->agent->business_name;
        $businessAddress = $report->agent->business_address;
        $abn = $report->agent->abn;
        $phone = $report->agent->phone;
        $email = $report->agent->email;
        $invoiceNumber = $report->invoice_number;
        $reportApproved = $report->report_approved;
        //$countryCode = $report->agent->state->country->id;
        $territory = $report->agent->state->iso2;
        $memberId =  $report->agent->member_id;
        $userName = "";
        $commisonPerCent = 5;
        $spend = $report->spend;
        $fees = $report->fees;
    }
    $reportApproved = (empty($reportApproved)) ? $reportApproved : $report->updated_at;
    $reportApproved = getAustraliaTime($reportApproved, 'd-m-Y');
    $periodEndDate = getAustraliaTime($report->billing_period_to, 'd-m-Y');
    $gst = number_format((($fees*10)/100),2);
    $spend = number_format($spend,2);
    $fees = number_format($fees,2);
    $currency = 'AUD';
    $symbol = '$';
    $total =  number_format(($fees+$gst),2);
    $reportStatus = $report->status;
    /* if (isset($countryCurrencySymbol[$countryCode])) {
        $currency = $countryCurrencySymbol[$countryCode]['currency'];
        $symbol = $countryCurrencySymbol[$countryCode]['symbol'];
    } */
   

@endphp
<div id="invoiceModalContent">
    <style type="text/css">
        .e4u-invoice-wrap,
        .e4u-invoice-wrap table,
        .e4u-invoice-wrap td,
        .e4u-invoice-wrap th,
        .e4u-invoice-wrap div,
        .e4u-invoice-wrap span,
        .e4u-invoice-wrap p,
        .e4u-invoice-wrap strong,
        .e4u-invoice-wrap b,
        .e4u-invoice-wrap sup,
        .e4u-invoice-wrap a {
            font-family: Helvetica, Arial, sans-serif !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }

        .basic-modal h5 {
            font-size: 18px;
            color: #fff;
        }
    </style>

    <div class="e4u-invoice-wrap" style="font-family: Helvetica, Arial, sans-serif; width: 100%; margin: 0 auto;">
        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%"
            style="font-family: Helvetica, Arial, sans-serif; border-collapse: collapse;">
            <tr>
                <td align="center" style="border: 0px; padding: 0;">

                    <!-- Main Invoice Container -->
                    <table class="e4u-invoice-container" role="presentation" cellpadding="0" cellspacing="0"
                        width="100%"
                        style="background-color: #ffffff; border: 1px solid #cbd5e1; border-collapse: collapse; font-family: Helvetica, Arial, sans-serif; margin: 0 auto;">

                        <!-- Top Blue Header -->
                        <tr>
                            <td style="background-color: {{ $bgColor }} padding: 8px 18px; border: 0px;">
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                    width="100%">
                                    <tr>
                                        <td align="left" valign="middle" style="border: 0px; padding: 0;">
                                            <img src="{{ $logoImg }}" alt="E4U Logo" width="95"
                                                style="display: block; border: 0; outline: none; text-decoration: none; max-width: 95px; height: auto;" />
                                        </td>
                                        <td align="right" valign="middle"
                                            style="font-size: 18px; font-weight: 700; color: #ffffff; letter-spacing: 0.5px; text-transform: uppercase; border: 0px; padding: 0; text-align: right;">
                                            TAX INVOICE
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>

                        <!-- Main Header (Company Details + Stamp + Meta) -->
                    <tr>
                     <td style="padding: 18px 18px 14px 18px; border-top: 0px; border-left: 0px; border-right: 0px; border-bottom: 2px solid #e2e8f0;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                            <tr>
                                 <!-- Company Details -->
                                <td width="46%" valign="middle" align="left" style="border: 0px; padding: 0; font-size: 11px; line-height: 1.5; color: {{ $tdTitleColor }}">
                                        <div
                                            style="font-size: 13.5px; font-weight: 700; color:{{ $divTitleColor }} margin-bottom: 3px;">
                                            {{ $businessName }}
                                        </div>
                                        <div style="margin-bottom: 1px;"><strong
                                                style="color: {{ $divTitleColor }}">B:</strong>
                                            {{ $businessAddress }}</div>
                                        @if ($reportFor == 'operator')
                                            {{-- <div style="margin-bottom: 1px;"><strong
                                                    style="color: {{ $divTitleColor }}">P:</strong> GPO Box T1756
                                                Perth WA 6845</div>
                                            <div> --}}
                                        @endif
                                        <div>
                                        <strong style="color:{{ $divTitleColor }}">T:</strong> {{ $phone }}
                                        @if ($reportFor == 'operator')
                                            &nbsp;|&nbsp;
                                        @else
                                            <br />
                                        @endif
                                        <strong style="color: {{ $divTitleColor }}">E:</strong> <a
                                            href="mailto:{{ $email }}"
                                            style="color: #1a5ea9; text-decoration: none;">{{ $email }}</a>
                                        @if ($reportFor == 'operator' && !empty($website))
                                            <br />
                                            <strong style="color: {{ $divTitleColor }}">W:</strong> 
                                            <a href="{{$website}}" target="_blank style="color: #1a5ea9; text-decoration: none;">{{$website}}</a>
                                        @endif
                                </div>
                        </td>
                            <!-- Paid Stamp -->
                        @if($reportStatus == "paid")
                        <td width="20%" valign="middle" align="center" style="border: 0px; padding: 0;">
                            <div style="width: 82px; height: 82px; border: 2px dashed #1aa34d; border-radius: 50%; background-color: #f0fdf4; margin: 0 auto; padding: 0;">
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="width: 100%; height: 82px; border-collapse: collapse;">
                                    <tr>
                                        <td align="center" valign="middle" style="border: 0px; padding: 0; height: 82px; text-align: center; vertical-align: middle; color: #1aa34d; font-size: 14px; font-weight: 700; letter-spacing: 1px; line-height: 1.2;">
                                            <span style="display: block; font-size: 8px; font-weight: 700; letter-spacing: 0.5px; line-height: 11px;">THANK YOU</span>
                                            PAID
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                        @endif

                <!-- Invoice Meta -->
                  <td width="34%" valign="middle" align="right"
                    style="border: 0px; padding: 0; font-size: 11.5px; line-height: 1.5;">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0" align="right">
                        <tr>
                            <td align="right"
                                style="color:#53657d; border: 0px; font-weight: 700; padding: 2px 6px; white-space: nowrap;">
                                Invoice Date:</td>
                            <td align="right"
                                style="color: {{ $tdValueColor }} border: 0px; font-weight: 700; padding: 2px 0; white-space: nowrap;">
                                {{ $reportApproved }}</td>
                        </tr>
                        <tr>
                            <td align="right"
                                style="color: #53657d; border: 0px; font-weight: 700; padding: 2px 6px; white-space: nowrap;">
                                Invoice No:</td>
                            <td align="right"
                                style="color:{{ $tdValueColor }} border: 0px; font-weight: 700; padding: 2px 0; white-space: nowrap;">
                                {{ $invoiceNumber }}</td>
                        </tr>
                        <tr>
                            <td align="right"
                                style="color: {{ $tdTitleColor }} border: 0px; font-weight: 700; padding: 2px 6px; white-space: nowrap;">
                                ABN:</td>
                            <td align="right"
                                style="color: {{ $tdValueColor }} border: 0px; font-weight: 700; padding: 2px 0; white-space: nowrap;">
                                {{ $abn }}</td>
                        </tr>
                </table>
           </td>
        </tr>
    </table>
    </td>
    </tr>

    <!-- Invoice Body Container -->
    <tr>
        <td style="padding: 16px 18px 20px 18px; border: 0px;">

            <!-- Metadata Table Section -->
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%"
                style="margin-bottom: 14px;">
                <tr>
                    <td width="40%" valign="bottom" align="left"
                        style="border: 0px; padding: 0 0 2px 0; font-size: 12px; line-height: 1.6; color: {{ $tdValueColor }}">
                        <div><strong>Blackbox Tech Pty Ltd</strong></div>
                        <div>GPO Box T1756 <br/>Perth WA 6845</div>
                    </td>
                    <td width="60%" valign="bottom" align="right" style="border: 0px; padding: 0;">
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%"
                            style="border-collapse: collapse; border: 1px solid #cbd5e1; text-align: center;">
                            <thead>
                                <tr style="background-color: {{ $bgColor }}">

                                    <th
                                        style="padding: 5px; text-align: center; font-size: 10px; font-weight: 700; color: #ffffff; border: 1px solid {{ $bgColor }}">
                                        Currency</th>
                                    <th
                                        style="padding: 5px; text-align: center; font-size: 10px; font-weight: 700; color: #ffffff; border: 1px solid {{ $bgColor }}">
                                        Territory</th>
                                    <th
                                        style="padding: 5px; text-align: center; font-size: 10px; font-weight: 700; color: #ffffff; border: 1px solid {{ $bgColor }}">
                                        Member ID</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="background-color: #fafbfc;">
                                    <td
                                        style="padding: 5px; text-align: center; font-size: 11px; color: #132238; border: 1px solid #cbd5e1;">
                                        {{$currency}}</td>
                                    <td
                                        style="padding: 5px; text-align: center; font-size: 11px; color: #132238; border: 1px solid #cbd5e1;">
                                         {{$territory}}</td>
                                    <td
                                        style="padding: 5px; text-align: center; font-size: 11px; color: #132238; border: 1px solid #cbd5e1;">
                                         {{$memberId}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </table>

            <!-- Line Items Table (Total Width = 100%) -->
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%"
                style="border-collapse: collapse; border: 1px solid #cbd5e1; width: 100%;">
                <thead>
                    <tr style="background-color:{{ $bgColor }}">
                        <th
                            style="padding: 8px 4px; font-size: 10.5px; font-weight: 700; color: #ffffff; border: 1px solid {{ $bgColor }} text-align: center; width: 11%;">
                            Period Ending</th>
                        <th
                            style="padding: 8px 6px; font-size: 10.5px; font-weight: 700; color: #ffffff; border: 1px solid {{ $bgColor }} text-align: left; width: 33%;">
                            Description</th>
                        <th
                            style="padding: 8px 4px; font-size: 10.5px; font-weight: 700; color: #ffffff; border: 1px solid {{ $bgColor }} text-align: center; width: 18%;">
                            {{$reportFor == 'agent' ? "Advertising Volume": "Agent Volume"}}  </th>
                        <th
                            style="padding: 8px 4px; font-size: 10.5px; font-weight: 700; color: #ffffff; border: 1px solid {{ $bgColor }} text-align: center; width: 7%;">
                            Rate<sup>(1)</sup></th>
                        <th
                            style="padding: 8px 4px; font-size: 10.5px; font-weight: 700; color: #ffffff; border: 1px solid {{ $bgColor }} text-align: center; width: 9%;">
                            GST</th>
                        <th
                            style="padding: 8px 6px; font-size: 10.5px; font-weight: 700; color: #ffffff; border: 1px solid {{ $bgColor }} text-align: right; width: 12%;">
                            Amount<sup>(2)</sup></th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Static Line Item Row -->
                    <tr style="background-color: #ffffff;">
                        <td align="center" valign="top"
                            style="padding: 10px 4px; border: 1px solid #cbd5e1; font-size: 11px; text-align:center;">
                            {{ $periodEndDate }}</td>
                        <td align="left" valign="top"
                            style="padding: 10px 6px; border: 1px solid #cbd5e1; font-size: 11px; line-height: 1.4; text-align:left;">
                            <strong>{{$reportFor == 'agent' ? "Agent Fees": "Operator Fees"}} <br />
                            {{-- span style="color: {{ $tdTitleColor }}">({{$userName}})</span> --}}
                        </td>
                    

                        <td align="right" valign="top"
                            style="padding: 10px 4px; border: 1px solid #cbd5e1; font-size: 11px; white-space: nowrap; text-align:center;">
                            {{$symbol}}{{ $spend }}</td>
                        <td align="center" valign="top"
                            style="padding: 10px 4px; border: 1px solid #cbd5e1; font-size: 11px; white-space: nowrap; text-align:center;">
                            {{ $commisonPerCent }}%</td>
                        <td align="right" valign="top"
                            style="padding: 10px 4px; border: 1px solid #cbd5e1; font-size: 11px; white-space: nowrap; text-align:center;">
                            {{$symbol}}{{ $gst }}</td>
                        <td align="right" valign="top"
                            style="padding: 10px 6px; border: 1px solid #cbd5e1; font-size: 11px; white-space: nowrap; text-align:right;">
                            {{$symbol}}{{$fees}}</td>
                    </tr>

                    <!-- Subtotal Row -->
                    <tr>
                        <td colspan="3" rowspan="3" valign="top"
                            style="border: 1px solid #cbd5e1; padding: 12px; background-color: #ffffff;">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                width="100%">
                                <tr>
                                    <td valign="top" style="border:0; padding:0px;">
                                        <div
                                            style="max-width:300px; border: 1px dashed #22c55e; border-radius: 4px; padding: 6px 10px; font-size: 10px; color: #15803d; line-height: 1.4; background-color: #ffffff;">
                                            <strong
                                                style="display: block; font-size: 11px; margin-bottom: 2px;">Notes:</strong>
                                            @if($reportFor == 'agent')
                                            1. Fee Rate pursuant to the Agent Agreement.
                                           </br>
                                            2. That portion of the Advertising Volume pursuant to the Rate.
                                            @else
                                             1. Fee Rate pursuant to the Agent Management Agreement.
                                           </br>
                                            2. That portion of the Agent Volume pursuant to the Rate.

                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td colspan="2" align="center"
                            style="padding: 8px 6px; border: 1px solid #cbd5e1; font-size: 11px; font-weight: 700; color: {{ $tdValueColor }} background-color: #ffffff; text-align:center;">
                            Subtotal:</td>
                        <td align="right"
                            style="padding: 8px 6px; border: 1px solid #cbd5e1; font-size: 11px; color: #132238; background-color: #ffffff; white-space: nowrap; text-align:right;">
                            {{$symbol}}{{$fees}}</td>
                    </tr>

                    <!-- GST Row -->
                    <tr>
                        <td colspan="2" align="center"
                            style="padding: 8px 6px; border: 1px solid #cbd5e1; font-size: 11px; font-weight: 700; color:{{ $tdValueColor }} background-color: #ffffff; text-align:center;">
                            GST:</td>
                        <td align="right"
                            style="padding: 8px 6px; border: 1px solid #cbd5e1; font-size: 11px; color: #132238; background-color: #ffffff; white-space: nowrap; text-align:right;">
                            {{$symbol}}{{$gst}}</td>
                    </tr>

                    <!-- Balance Due Row -->
                    <tr style="background-color: #fafbfc;">
                        <td colspan="2" align="left"
                            style="padding: 9px 8px; border: 2px solid #003c3e; font-size: 12px; font-weight: 700; color: {{ $tdValueColor }} text-align:left;">
                            Balance Due:</td>
                        <td align="right"
                            style="padding: 9px 6px; border: 2px solid #003c3e; font-size: 12px; font-weight: 700; color: {{ $tdValueColor }} white-space: nowrap; text-align:right;">
                            {{$symbol}}{{$total}}</td>
                    </tr>
                </tbody>
            </table>
        </td>
    </tr>
    </table>
    </td>
    </tr>
    </table>
</div>
</div>



@php
use Illuminate\Support\Carbon;
 $businessName = $report->agent->business_name;
 $memberId = $report->agent->member_id;
 $stateId = $report->agent->state_id;
 $territory = $report->agent->state->iso2;
 $perionEndDate = Carbon::parse($report->billing_period_to)->format('d-m-Y');

@endphp

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Agent - Monthly Tax Invoice</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f4; padding: 20px 0;">
    <tr>
      <td align="center">
        <!-- Main container -->
        <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border:1px solid #dddddd; font-family:Arial, sans-serif; color:#2b3d50;">
          <!-- Header with background and logo -->
          <tr>
            <td style="background-color:#0c223d; padding: 20px;">
              <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="text-align: left;">
                    <img src="{{ asset('assets/images/escorts4uReversed.png') }}" alt="E4U Logo" style="height: 50px;">
                  </td>
                  <td style="text-align: right; color: #ffffff; font-size: 16px; font-weight: bold;">
                     <h1 style="margin: 0; font-size: 16px; font-weight: bold; color:#ffffff; text-align: right;">Agent Invoice - {{$territory}}</h1>
                    <span style="font-size: 13px; color: #cccccc;">
                      Agent ID:{{$memberId  ?? ''}}</span>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <!-- Content Padding -->
          <tr>
            <td style="padding: 30px;">
              <p style="font-size: 16px; margin: 0 0 15px 0;"><b>Dear E4U Accounts,</b></p>
                <p style="font-size: 16px; margin: 20px 0 15px 0;">The Agent’s Fee Report for the period ending {{$perionEndDate}} has been approved and an invoice raised for payment.</p>
              <p>Please attend to payment to our nominated bank account.</p>
              <p style="font-size: 16px; margin-top: 20px;">
                Kind regards,<br>
              <b>{{$businessName  ?? ''}}</b>
              </p>
              <p>Sent: {{ \Carbon\Carbon::now('Australia/Perth')->format('d-m-Y \a\t h:i A') }}.</p>
            </td>
          </tr>
        </table>
        <!-- Footer -->
        <table width="600" cellpadding="0" cellspacing="0" style="background-color:#0c223d; line-height: 20px; font-family:Arial, sans-serif; color:#ffffff; font-size:14px; text-align:center;">
          <tr>
             <td>
                <x-email-footer/>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>

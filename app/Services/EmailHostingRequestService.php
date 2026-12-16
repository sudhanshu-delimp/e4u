<?php

namespace App\Services;

use App\Mail\EmailHostingRequestMail;
use App\Mail\EmailHostingRequestMailToE4U;
use App\Models\EmailHostingRequest;
use App\Models\EmailHostingSubscriptionPayment;
use App\Models\FeesConciergeService;
use App\Models\PaymentHistory;
use App\Models\User;
use App\Models\Wallet;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class EmailHostingRequestService
{
  protected PinPaymentService $pinPayments;

  public function __construct(PinPaymentService $pinPayments)
  {
    $this->pinPayments = $pinPayments;
  }

  // public function createRequest(array $data): array
  // {
  //   // Fetch price from server-side database, not from submitted form.
  //   $monthlyFee = (float) FeesConciergeService::where('service_type', 'Email Account')->value('amount');

  //   if ($monthlyFee <= 0) {
  //     throw new \RuntimeException('Email hosting price is not configured.');
  //   }

  //   $duration = (int) $data['period_required'];
  //   $gstRate = config('app.payment.gst_percentage'); // Replace with your actual GST configuration if required.

  //   $monthlyGst = round($monthlyFee * $gstRate / 100, 2);
  //   $monthlyTotal = round($monthlyFee + $monthlyGst, 2);
  //   $hostingRequest = "";
  //   $request = DB::transaction(function () use ($data, $monthlyFee, $duration, $gstRate, $monthlyGst, $monthlyTotal,$hostingRequest) {
  //     $hostingRequest = EmailHostingRequest::create([
  //       'user_id'                 => $data['user_id'] ?? null,
  //       'user_type'               => $data['user_type'],
  //       'email'                    => $data['email'],
  //       'first_name'               => $data['first_name'],
  //       'last_name'                => $data['last_name'],
  //       'mobile'                   => $data['mobile'] ?? null,
  //       'contact_preference'        => $data['contact_preference'] ?? [],
  //       'term_condition'            => $data['term_condition'],
  //       'auth'                     => $data['auth'] ?? false,
  //       'period_required'           => $duration,
  //       'request_status'             => 'pending',
  //       'monthly_fee'               => $monthlyFee,
  //       'total_subscription_cost'   => round($monthlyFee * $duration, 2),
  //       'gst_rate'                  => $gstRate,
  //       'total_gst'                 => round($monthlyGst * $duration, 2),
  //       'currency'                  => 'AUD',
  //       'start_date'                => Carbon::today(),
  //       'end_date'                  => Carbon::today()->addMonths($duration),
  //       'next_payment_date'         => Carbon::today()->addMonth(),
  //       'payment_gateway'            => 'pinpayments',
  //       'pin_customer_token'        => $data['pin_customer_token'],
  //       'pin_card_token'            => $data['pin_card_token'] ?? null,
  //       'subscription_status'        => 'pending',
  //       'auto_renew'                => true,
  //       'comments'                   => $data['comments'] ?? null,
  //     ]);

  //     for ($month = 1; $month <= $duration; $month++) {
  //       EmailHostingSubscriptionPayment::create([
  //         'email_hosting_request_id' => $hostingRequest->id,
  //         'installment_number'        => $month,
  //         'due_date'                  => Carbon::today()->addMonths($month - 1),
  //         'amount'                    => $monthlyFee,
  //         'gst_amount'                => $monthlyGst,
  //         'total_amount'               => $monthlyTotal,
  //         'paid_amount'                => 0,
  //         'payment_status'             => $month === 1 ? 'processing' : 'scheduled',
  //         'idempotency_key'            => (string) Str::uuid(),
  //       ]);
  //     }
  //     return $hostingRequest;
  //   });

  //   // Request and schedule are already persisted at this point.
  //   // Even if Pin Payments fails, we will retain the request.
  //   try {
  //     $firstPayment = EmailHostingSubscriptionPayment::where('user_id', auth()->user()->id)
  //     ->where(['email_hosting_request_id'=> $hostingRequest->id,])->first();
  //     $description = "Product Purchase";
  //     if ($firstPayment->total_amount > 0) {
  //       $metadata['metadata'] = [
  //         'email_hosting_request_id' => (string) $request->id,
  //         'payment_id' => (string) $firstPayment->id,
  //         'installment_number' => '1',
  //       ];
  //       // make payment using charge method
  //       $response = $this->pinPayments->charge($data['pin_token'], $firstPayment->total_amount, $data['email'], $description, $metadata);
  //       if ($response['status'] === false) {
  //         DB::rollBack();

  //         // return response()->json(['status' => false, 'message' => $response['error'], 'errors' => $response['errors']], 400);
  //       } else if ($response['status'] === true) {
  //         // store payment history 
  //         DB::commit();
  //         $this->pinPayments->handlePaymentHistory($response['data']['response']);
  //         // return response()->json(['status' => true, 'message' => "Order Placed Successfully."]);
  //       }
  //     }


  //     return [
  //       'success' => true,
  //       'request' => $request->fresh(),
  //       'subscription' => $subscription ?? "",
  //       'message' => 'Request created and subscription payment initiated. Awaiting payment confirmation.',
  //     ];
  //   } catch (Throwable $e) {
  //     $request->subscriptionPayments()
  //       ->where('installment_number', 1)
  //       ->update([
  //         'payment_status' => 'failed',
  //         'failure_reason' => $e->getMessage(),
  //       ]);

  //     Log::error('Email hosting Pin Payments subscription error', [
  //       'request_id' => $request->id,
  //       'error' => $e->getMessage(),
  //     ]);

  //     return [
  //       'success' => false,
  //       'request' => $request->fresh(),
  //       'message' => 'Request was saved but payment initiation failed.',
  //       'error' => $e->getMessage(),
  //     ];
  //   }
  // }

  public function createRequest(array $data): array
  {
    // Fetch monthly email hosting price
    $monthlyFee = (float) FeesConciergeService::where('fee_type', 'email_account')->value('amount');

    if ($monthlyFee <= 0)
      return ['status' => false, 'message' => 'Email hosting price is not configured.'];


    // Pricing calculations
    $duration = max(1, (int) $data['period_required']);
    $gstRate = (float) config('app.payment.gst_percentage', 0);

    $totalBaseAmount = round($monthlyFee * $duration, 2);
    $totalGst = round(($totalBaseAmount * $gstRate) / 100, 2);
    $totalAmount = round($totalBaseAmount + $totalGst, 2);

    // Wallet deduction
    $walletUsedAmount = min((float) ($data['wallet_used_amount'] ?? 0), $totalAmount);

    $payableAmount = round($totalAmount - $walletUsedAmount, 2);

    $frontendAmount = (float) ($data['total_amount'] ?? 0);
    $frontendGstAmount = (float) ($data['total_gst_amount'] ?? 0);

    if ($frontendAmount === null || $frontendAmount <= 0) {
      return ['status' => false, 'message' =>  'Invalid payment amount. Please refresh and try again.'];
    }


    $amountMismatch = abs($frontendAmount - $payableAmount) > 0.009;
    $gstMismatch = abs($frontendGstAmount - $totalGst) > 0.009;

    if ($amountMismatch || $gstMismatch) {
      return ['status' => false, 'message' => "Payment amount verification failed. Please refresh the page and try again.",];
    }

    try {

      $stateId = auth()->user()->current_state_id ? auth()->user()->current_state_id : auth()->user()->state_id;

      $currentLocationId = "";
      $locationPrefix = "";
      if ($stateId) {
        $stateName  = config("escorts.profile.states.$stateId.stateName");
        $currentLocationId  = config("escorts.profile.statesName.$stateName");
      }

      $nextNumber = sprintf('%04d', EmailHostingRequest::max('id') + 1);

      if (!empty($currentLocationId))
        $locationPrefix = sprintf('%02d', $currentLocationId);

      $orderId = auth()->user()->member_id . " " . date('dmY') . " " . $locationPrefix . " " . $nextNumber;


      $request = EmailHostingRequest::create([
        'user_id'              => auth()->user()->id ?? null,
        'order_id'              => $orderId ?? null,
        'email'                 => $data['email'],
        'business_name'            => $data['business_name'] ?? null,
        'p_contact'            => $data['p_contact'] ?? null,
        'first_name'            => $data['first_name'] ?? null,
        'last_name'             => $data['last_name'] ?? null,
        'mobile'                => $data['mobile'] ?? null,
        'contact_preference'     => $data['contact_pref'] ?? [],
        'term_condition' => filter_var($data['term_condition'] ?? false, FILTER_VALIDATE_BOOLEAN),
        'auth'          => filter_var($data['auth'] ?? false, FILTER_VALIDATE_BOOLEAN),
        'period_required'        => $duration,

        // Request status
        'request_status'         => 'pending',
        // Payment / pricing details
        'payment_status'         => 'pending',
        'monthly_fee'            => $monthlyFee,
        'gst_rate'                => $gstRate,
        'amount_paid'              => 0,
        'currency'                  => 'AUD',
        // Service dates - set once payment succeeds
        'start_date'              => null,
        'end_date'                => null,
        // Gateway
        'payment_gateway'          => 'pinpayments',

        // Optional gateway customer/card references
        'gateway_customer_id'      => $data['pin_customer_token'] ?? null,
        'payment_method_id'         => $data['card_token'] ?? null,
        'comments'                  => $data['comments'] ?? null,
      ]);
    } catch (\Throwable $e) {

      // Request creation failed - payment should NOT start
      Log::error('Email hosting request creation failed', [
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
      ]);

      return [
        'status'  => false,
        'message' => 'Unable to create your request. Please try again.',
      ];
    }


    try {

      $description = 'Email Hosting - One-Time Payment';


      $completedBy =  $request->isImpersonated ? $request->impersonatedId : auth()->user()->id;

      $metadata = [
        'user_id'              => auth()->user()->id,
        'completed_by'         => $completedBy,
        'ref_no'               => generateReferenceNo(PaymentHistory::class),
        // Pricing details
        'amount'               => $totalBaseAmount,
        'gst_amount'           => $totalGst,
        'paid_amount'          => $payableAmount,
        'wallet_amount'        => $walletUsedAmount,
        'net_amount'           => $payableAmount,
        'total_payable_amount' => $totalAmount,
        'currency'             => 'AUD',
        // Transaction details
        'service'              => 'Email Hosting',
        'email_hosting_request_id' => (string) $request->id,
        'period_required'            => (string) $duration,
        'payment_type'               => 'one_time',
        'type' => 'email-hosting',
        'console' => $data['console'],
      ];


      $response = $this->pinPayments->charge($data['card_token'], $totalAmount, $data['email'], $description, $metadata);

      if ($response['status'] == false) {
        $errorMessage = $response['error'] ?? $response['message'] ?? 'Pin Payments charge failed.';
        $request->update(['payment_status' => 'failed', 'payment_error_message' => $errorMessage,]);

        return ['status' => false,  'request' => $request->fresh(), 'message' => $errorMessage,];
      }


      $chargeData = $response['data']['response'] ?? null;

      if (empty($chargeData)) {
        // Keep it in processing for reconciliation.
        $request->update(['payment_status' => 'processing', 'payment_error_message' =>  'Payment reported successful but transaction details are missing. Reconciliation required.',]);
        return ['status' => false,  'request' => $request->fresh(),  'message' => 'Payment requires verification. The request has been saved.',];
      }

      // $this->handleSuccessfulEmailHostingPayment($chargeData);

      return [
        'status' => true,
        'request' => $request->fresh(),
        'message' => 'Email hosting request created and full payment successfully processed.',
      ];
    } catch (\Throwable $e) {
      $request->update([
        'payment_status'         => 'failed',
        'payment_error_message'  => $e->getMessage(),
      ]);

      return [
        'status' => false,
        'request' => $request->fresh(),
        'message' => $e->getMessage(),
        'error' => $e->getMessage(),
      ];
    }
  }


  public function handleSuccessfulEmailHostingPayment(array $chargeData): void
  {
    $metadata = $chargeData['metadata'] ?? [];

    DB::transaction(function () use ($chargeData, $metadata) {

      $today = now();
      $duration = (int) ($metadata['period_required'] ?? 1);
      $requestId = (int) ($metadata['email_hosting_request_id'] ?? 1);

      $transactionId = $chargeData['token'] ?? $chargeData['id']  ?? $chargeData['transaction_id']  ?? null;
      $user = User::where('id', $metadata['user_id'])->first();
      $emailHostingRequest = EmailHostingRequest::where('id', $requestId)->first();
      $emailHostingRequest->update([
        'request_status'         => 'active',
        'payment_status'         => 'paid',
        'amount_paid'            => (float) ($metadata['paid_amount'] ?? 0),
        'payment_transaction_id' => $transactionId ?? null,
        'payment_reference'      => $transactionId ?? null,
        'payment_date'           => $today,
        'payment_error_message'  => null,
        'start_date'             => $today,
        'end_date'               => $today->copy()->addMonths($duration),
      ]);

      $paymentHistory = PaymentHistory::create([
        'user_id'        => $metadata['user_id'],
        'completed_by'   => $metadata['completed_by'] ?? null,
        'created_by'   => $metadata['user_id'] ?? null,
        'updated_by'   => $metadata['user_id'] ?? null,
        'ref_no'         => $metadata['ref_no'] ?? null,
        'amount'         => (float) ($metadata['amount'] ?? 0),
        'gst_amount'     => (float) ($metadata['gst_amount'] ?? 0),
        'paid_amount'    => (float) ($metadata['paid_amount'] ?? 0),
        'wallet_amount'  => (float) ($metadata['wallet_amount'] ?? 0),
        'total_payable_amount'  => (float) ($metadata['total_payable_amount'] ?? 0),
        'net_amount'     => (float) ($metadata['net_amount'] ?? 0),
        'currency'       => $metadata['currency'] ?? 'AUD',
        'service'        => $metadata['service'] ?? 'Email Hosting',
        'transaction_id' => $transactionId,
        'status'         => 'success',
        'paid_at'        => $today,
        'card'           => $chargeData['card']['display_number'] ?? null,
        'meta'           => json_encode($metadata),
      ]);

      // Deduct wallet amount
      $walletUsedAmount = (float) ($metadata['wallet_amount'] ?? 0);

      if ($walletUsedAmount > 0) {
        $wallet = Wallet::where('user_id', $metadata['user_id'])->first();
        $wallet->decrement('balance', $walletUsedAmount);
      }


      // Create payment item
      $emailHostingRequest->paymentItems()->create([
        'payment_history_id' => $paymentHistory->id,
        'amount'             => $paymentHistory->amount,
      ]);

      // Send confirmation email
      $mailData = [
        'ref'         => $emailHostingRequest->ref_number,
        'member_id'   => $user->member_id,
        'member_name' => $user->name,
        'payment' => $paymentHistory,
        'console'     => $metadata['console'] ?? 'EC',
      ];

   

      $invoicePdf = PDF::loadView(
        'partials.common.tax-invoice',
        [
          'payment' => $paymentHistory,
          'print' => true
        ]
      )->output();


      $this->sendEmailHostingMail($emailHostingRequest, $mailData, $invoicePdf);
    });
  }


  public function sendEmailHostingMail(object $emailHosting, array $mailData, $invoicePdf)
  {
    try {
      
      $agent = null;

      if ($emailHosting->user->is_agent_assign == 1)
        $agent = User::where('id', $emailHosting->user->assigned_agent_id)->first();

      if ($emailHosting->createdBy &&  $emailHosting->createdBy->email &&  $emailHosting->user_id != $emailHosting->createdBy->id) {

        $agentMail = $emailHosting->createdBy->email;
        Mail::to($agentMail)->cc($emailHosting->email)->send(new EmailHostingRequestMail($mailData, $invoicePdf));
      } else {
        $mail =  Mail::to($emailHosting->email);
        if ($agent && !empty($agent) && !empty($agent->email))
          $mail->cc($agent->email);

        $mail->send(new EmailHostingRequestMail($mailData, $invoicePdf));
      }


      $contactPreferences = $emailHosting->contact_preference;
      $preferredContactMethod = collect($contactPreferences)->map(fn($method) => ucfirst($method))->implode(' and ');

      $mailData['preferred_contact_method'] = $preferredContactMethod;
      $mailData['email'] = $emailHosting->email;

      $mailData['mobile'] =   preg_replace('/\s+/', '', $emailHosting->mobile);;
      $mailData['comments'] = $emailHosting->comments;
      $mailData['period_required'] = $emailHosting->period_required;
      $mailData['auth'] = $emailHosting->auth;

      if ($mailData['console'] == 'EC') {
        $mailData['first_name'] = $emailHosting->first_name;
        $mailData['last_name'] = $emailHosting->last_name;
      }else{
         $mailData['first_name'] = $emailHosting->business_name;

      }

      $e4uEmail = config('app.e4u_mail') ? [config('app.e4u_mail')] : [];
      // $e4uEmail = "ashish.kumar@delimp.com";

      Mail::to($e4uEmail)->send(new EmailHostingRequestMailToE4U($mailData));
      return true;
    } catch (Exception $e) {
      Log::info("visa migration service " . $e->getMessage());
      return false;
    }
  }
}

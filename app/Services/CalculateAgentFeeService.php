<?php

namespace App\Services;

use App\Models\AgentCommission;
use App\Models\AgentMonthlyReport;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CalculateAgentFeeService
{
    /**
     * Prepare the agent monthly fee data for view detail
     * 
     * @param integer $reportId
     * @param return object
     */
    public function calculateFee($reportId = 0)
    {
        $result = collect();
        $agentMemberId = "";
        $billingEndDate = "";
        try {
            $report = AgentMonthlyReport::where('id', $reportId)->first();
            if ($report) {

                $billingStartDate = $report->billing_period_from;
                $billingEndDate = $report->billing_period_to;
                $agentMemberId = $report->agent?->member_id ?? '';

                $billingStartDate = Carbon::parse($billingStartDate)->format('Y-m-d');
                $billingEndDate = Carbon::parse($billingEndDate)->format('Y-m-d');
                $agentId = $report->agent_id;
                $commissions = AgentCommission::select(['id', 'agent_id', 'user_id', 'user_type', 'commissionable_id', 'purchase_amount', 'total_commission_amount', 'commission_date', 'commission_amount'])
                    ->with([

                        'user' => function ($query) {
                            $query->select(
                                'id',
                                'member_id',
                                'name',
                                'business_name',
                                'email',
                                'phone',
                                'state_id'
                            );
                        },
                        'agent' => function ($query) {
                            $query->select(
                                'id',
                                'member_id',
                                'name',
                                'business_name',
                                'email',
                                'phone',
                                'state_id'
                            );
                        },
                        'paymentHistory' => function ($query) {
                            $query->select(
                                'id',
                                'service'
                            );
                        },
                        'items.item',
                        'itemsMany.item',
                    ])
                    ->where('agent_id', $agentId)
                    ->whereBetween('commission_date', [$billingStartDate . " 00:00:00", $billingEndDate . " 23:59:59"])
                    ->get();

                if ($commissions->isNotEmpty()) {
                    // echo "<pre/>";
                    //print_r($commissions->toArray());die;

                    $result = $commissions->groupBy('user_id')->map(function ($records) {

                        $first = $records->first();

                        return [
                            'user_id' => $first->user_id,
                            'user_type' => $first->user_type,
                            'user_name' => filled($first->user->name)
                                ? $first->user->name
                                : $first->user->business_name,
                            'user_member_id' => filled($first->user->member_id)
                                ? $first->user->member_id
                                : '',
                            'user_state_name' => filled($first->user->state_id)
                                ? $first->user->state->iso2
                                : '',


                            'agent_name' => filled($first->agent->name)
                                ? $first->agent->name
                                : $first->agent->business_name,

                            'total_purchase_amount' => number_format($records->sum('purchase_amount'), 2, '.', ''),
                            'total_commission_amount' => number_format($records->sum('total_commission_amount'), 2, '.', ''),
                            'total_days' => $records->sum(function ($record) {

                                $totalDays = 0;

                                if ($record->itemsMany && $record->itemsMany->isNotEmpty()) {
                                    foreach ($record->itemsMany as $manyItem) {

                                        if (in_array($manyItem->item_type, [
                                            \App\Models\MassageBumpup::class,
                                            \App\Models\EscortBumpup::class,
                                        ])) {
                                            continue;
                                        }
                                        $item = $manyItem->item;

                                        if (!$item || empty($item->start_date) || empty($item->end_date)) {
                                            continue;
                                        }
                                        $format = preg_match('/^\d{2}-\d{2}-\d{4}$/', $item->start_date)
                                            ? 'd-m-Y'
                                            : 'Y-m-d';
                                        $start = Carbon::createFromFormat($format, $item->start_date);
                                        $end   = Carbon::createFromFormat($format, $item->end_date);
                                        $totalDays += $start->diffInDays($end) + 1;
                                    }
                                    return $totalDays;
                                }
                            }),
                            /* 'total_days' => $records->sum(function ($record) {

                                if (in_array($record->items->item_type, [
                                    \App\Models\MassageBumpup::class,
                                    \App\Models\EscortBumpup::class,
                                ])) {
                                    return 0;
                                }

                                $item = $record->items->item ?? null;

                                if (!$item || empty($item->start_date) || empty($item->end_date)) {
                                    return 0;
                                }

                                $format = preg_match('/^\d{2}-\d{2}-\d{4}$/', $item->start_date)
                                    ? 'd-m-Y'
                                    : 'Y-m-d';

                                $start = Carbon::createFromFormat($format, $item->start_date);
                                $end   = Carbon::createFromFormat($format, $item->end_date);

                                return $start->diffInDays($end) + 1;
                            }), */
                        ];
                    })->values();
                }
            }
        } catch (Exception $e) {
            Log::info("Faile to calculate agent fee from service: " . $e->getMessage());
        }
        if ($result->isNotEmpty()) {

            $result = $result->groupBy('user_type');
            //$feeDetails = $this->calculateFeeDetails($commissions);
            $feeDetails = $this->calculateFeeDetailsMany($commissions);
            foreach ($result as $userType => $rows) {
                foreach ($rows as $index => $row) {
                    if (isset($row['user_id'])) {
                        $userId = $row['user_id'];
                        if (isset($feeDetails[$userId])) {
                            $details = $feeDetails->get($userId);

                            unset($details['user_id']);
                            unset($details['user_type']);
                            unset($details['user_name']);

                            $feeDetails->put($userId, $details);

                            $row['details'] = $feeDetails[$userId] ?? [];
                        } else {
                            $row['details'] = [];
                        }
                        $rows->put($index, $row);
                    }
                }
                $result->put($userType, $rows);
            }
            $result['report_end_date'] = Carbon::parse($billingEndDate)->format('d-m-Y');
            $result['agent_member_id'] = $agentMemberId;
        }

        return $result;
    }

    private function calculateFeeDetails($reports, $commissionPercent = 5)
    {
        //dd($reports->toArray());
        $result = $reports->groupBy('user_id')->map(function ($rows) use ($commissionPercent) {

            $summary = [
                'P' => ['days' => 0, 'purchase' => 0, 'commission' => 0],
                'G' => ['days' => 0, 'purchase' => 0, 'commission' => 0],
                'S' => ['days' => 0, 'purchase' => 0, 'commission' => 0],
                'PU' => ['days' => 0, 'purchase' => 0, 'commission' => 0],
                'EBU' => ['days' => 0, 'purchase' => 0, 'commission' => 0],
                'MBU' => ['days' => 0, 'purchase' => 0, 'commission' => 0],
            ];

            foreach ($rows as $row) {

                $itemType = $row->items['item_type'] ?? null;
                $item     = $row->items['item'] ?? null;

                if (!$item) {
                    continue;
                }

                $purchase   = (float)$row->purchase_amount;
                $commission = (float)$row->total_commission_amount;

                // Calculate days
                $days = 0;

                if (!empty($item['start_date']) && !empty($item['end_date'])) {

                    $start = str_contains($item['start_date'], '-')
                        && strlen(explode('-', $item['start_date'])[0]) == 2
                        ? Carbon::createFromFormat('d-m-Y', $item['start_date'])
                        : Carbon::parse($item['start_date']);

                    $end = str_contains($item['end_date'], '-')
                        && strlen(explode('-', $item['end_date'])[0]) == 2
                        ? Carbon::createFromFormat('d-m-Y', $item['end_date'])
                        : Carbon::parse($item['end_date']);

                    $days = $start->diffInDays($end) + 1;
                }

                /* Escort Membership */

                if ($row->user_type == 3 && $itemType == "App\Models\Purchase") {

                    switch ($item['membership']) {

                        case 1:
                            $key = 'P';
                            break;

                        case 2:
                            $key = 'G';
                            break;

                        case 3:
                            $key = 'S';
                            break;

                        default:
                            $key = null;
                    }

                    if ($key) {
                        $summary[$key]['days'] += $days;
                        $summary[$key]['purchase'] += number_format($purchase, 2, '.', '');
                        $summary[$key]['commission'] +=  number_format($commission, 2, '.', '');
                    }

                    /* Escort Pinup */
                } elseif ($row->user_type == 3 && $itemType == "App\Models\EscortPinup") {

                    $summary['PU']['days'] += $days;
                    $summary['PU']['purchase'] +=  number_format($purchase, 2, '.', '');
                    $summary['PU']['commission'] +=  number_format($commission, 2, '.', '');

                    /* Escort Bumpup */
                } elseif ($row->user_type == 3 && $itemType == "App\Models\EscortBumpup") {
                    $summary['EBU']['days'] = 0;
                    $summary['EBU']['purchase'] +=  number_format($purchase, 2, '.', '');
                    $summary['EBU']['commission'] +=  number_format($commission, 2, '.', '');

                    /* Massage Pinup */
                } elseif ($row->user_type == 4 && $itemType == "App\Models\MassagePinup") {

                    $summary['PU']['days'] += $days;
                    $summary['PU']['purchase'] +=  number_format($purchase, 2, '.', '');
                    $summary['PU']['commission'] +=  number_format($commission, 2, '.', '');

                    /* Massage Bumpup */
                } elseif (
                    $row->user_type == 4 && $itemType == "App\Models\MassageBumpup"
                ) {
                    $summary['PU']['days'] = 0;
                    $summary['MBU']['purchase'] +=  number_format($purchase, 2, '.', '');
                    $summary['MBU']['commission'] +=  number_format($commission, 2, '.', '');
                }
            }
            //dd( $summary);
            return [
                'user_id' => $rows->first()->user_id,
                'user_type' => $rows->first()->user_type,
                'user_name' => $rows->first()->user['name'] ?: $rows->first()->user['business_name'],

                'P'   => $summary['P'],
                'G'   => $summary['G'],
                'S'   => $summary['S'],
                'PU'  => $summary['PU'],
                'EBU' => $summary['EBU'],
                'MBU' => $summary['MBU'],
            ];
        });
        return  $result;
    }


private function calculateFeeDetailsMany($reports)
{
    $result = $reports->groupBy('user_id')->map(function ($rows) {

        $summary = [
            'P'   => ['days' => 0, 'purchase' => 0, 'commission' => 0],
            'G'   => ['days' => 0, 'purchase' => 0, 'commission' => 0],
            'S'   => ['days' => 0, 'purchase' => 0, 'commission' => 0],
            'PU'  => ['days' => 0, 'purchase' => 0, 'commission' => 0],
            'EBU' => ['days' => 0, 'purchase' => 0, 'commission' => 0],
            'MBU' => ['days' => 0, 'purchase' => 0, 'commission' => 0],
        ];

        foreach ($rows as $row) {

            $commissionPercent = (float) $row->commission_amount;

            // Get multiple items, otherwise fallback to single item
            $items = collect($row->itemsMany ?? []);

            if ($items->isEmpty() && $row->items) {
                $items = collect([$row->items]);
            }

            if ($items->isEmpty()) {
                continue;
            }

            // Total item amount for proportional commission calculation
            $totalItemsAmount = (float) $items->sum(function ($paymentItem) {
                return (float) data_get($paymentItem, 'amount', 0);
            });

            foreach ($items as $paymentItem) {

                $itemType = data_get($paymentItem, 'item_type');
                $item = data_get($paymentItem, 'item');

                if (!$item) {
                    continue;
                }

                /*
                 * Calculate purchase amount.
                 * Use payment item amount, not report purchase_amount,
                 * because a report can contain multiple items.
                 */
                $purchase = (float) data_get($paymentItem, 'amount', 0);

                /*
                 * Calculate proportional commission.
                 */
                if ($totalItemsAmount > 0) {
                    $commission = round(
                        ((float) $row->total_commission_amount * $purchase) / $totalItemsAmount,
                        2
                    );
                } else {
                    $commission = 0;
                }

                /*
                 * Calculate days
                 */
                $days = 0;

                $startDate = data_get($item, 'start_date');
                $endDate = data_get($item, 'end_date');

                if ($startDate && $endDate) {

                    $format = preg_match('/^\d{2}-\d{2}-\d{4}$/', $startDate)
                        ? 'd-m-Y'
                        : 'Y-m-d';

                    $start = Carbon::createFromFormat($format, $startDate);
                    $end = Carbon::createFromFormat($format, $endDate);

                    $days = $start->diffInDays($end) + 1;
                }

                /*
                 * Escort Membership
                 */
                if ($row->user_type == 3 && $itemType == \App\Models\Purchase::class) {

                    $membership = (int) data_get($item, 'membership');

                    $key = match ($membership) {
                        1 => 'P',
                        2 => 'G',
                        3 => 'S',
                        default => null,
                    };

                    if ($key) {
                        $summary[$key]['days'] += $days;
                        $summary[$key]['purchase'] += $purchase;
                        $summary[$key]['commission'] += $commission;
                    }

                /*
                 * Escort Pinup
                 */
                } elseif ($row->user_type == 3 && $itemType == \App\Models\EscortPinup::class) {

                    $summary['PU']['days'] += $days;
                    $summary['PU']['purchase'] += $purchase;
                    $summary['PU']['commission'] += $commission;

                /*
                 * Escort Bumpup
                 */
                } elseif ($row->user_type == 3 && $itemType == \App\Models\EscortBumpup::class) {

                    $summary['EBU']['purchase'] += $purchase;
                    $summary['EBU']['commission'] += $commission;

                /*
                 * Massage Pinup
                 */
                } elseif ($row->user_type == 4 && $itemType == \App\Models\MassagePinup::class) {

                    $summary['PU']['days'] += $days;
                    $summary['PU']['purchase'] += $purchase;
                    $summary['PU']['commission'] += $commission;

                /*
                 * Massage Bumpup
                 */
                } elseif ($row->user_type == 4 && $itemType == \App\Models\MassageBumpup::class) {

                    $summary['MBU']['purchase'] += $purchase;
                    $summary['MBU']['commission'] += $commission;
                }
            }
        }

        $firstRow = $rows->first();

        return [
            'user_id'   => $firstRow->user_id,
            'user_type' => $firstRow->user_type,
            'user_name' => $firstRow->user['name'] ?: $firstRow->user['business_name'],

            'P'   => $summary['P'],
            'G'   => $summary['G'],
            'S'   => $summary['S'],
            'PU'  => $summary['PU'],
            'EBU' => $summary['EBU'],
            'MBU' => $summary['MBU'],
        ];
    });

    return $result;
}



    private function calculateFeeDetailsMany2($reports)
    {

        $result = $reports->groupBy('user_id')->map(function ($rows) {

            $summary = [
                'P'   => ['days' => 0, 'purchase' => 0, 'commission' => 0],
                'G'   => ['days' => 0, 'purchase' => 0, 'commission' => 0],
                'S'   => ['days' => 0, 'purchase' => 0, 'commission' => 0],
                'PU'  => ['days' => 0, 'purchase' => 0, 'commission' => 0],
                'EBU' => ['days' => 0, 'purchase' => 0, 'commission' => 0],
                'MBU' => ['days' => 0, 'purchase' => 0, 'commission' => 0],
            ];
             //echo "<pre/>";
            //print_r($rows->toArray());die;

            foreach ($rows as $row) {
               
                
                $commissionPercent = $row->commission_amount;
                //Get multiple items, otherwise use the single item
                $items = collect($row->itemsMany ?? []);

                if ($items->isEmpty() && $row->items) {
                    $items = collect([$row->items]);
                }
               
                foreach ($items as $paymentItem) {
                $purchase = 0;
                $commission = 0;
                    $itemType = data_get($paymentItem, 'item_type');
                    $item = data_get($paymentItem, 'item');

                    if (!$item) {
                        continue;
                    }
                    $tour_location_id = $item->tour_location_id;
                    if($tour_location_id > 0) {
                        $purchase = (float) data_get($item, 'paid_rate', 0);
                        $commission = round(($purchase * $commissionPercent) / 100,2);
                    } else {
                        $purchase = 0;
                        $commission = 0;
                        $purchase = (float)$row->purchase_amount;
                        $commission = (float)$row->total_commission_amount;
                    }


                    // Calculate days
                    $days = 0;

                    $startDate = data_get($item, 'start_date');
                    $endDate = data_get($item, 'end_date');

                    if (!empty($startDate) && !empty($endDate)) {

                        $format = preg_match('/^\d{2}-\d{2}-\d{4}$/', $startDate)
                            ? 'd-m-Y'
                            : 'Y-m-d';

                        $start = Carbon::createFromFormat($format, $startDate);
                        $end = Carbon::createFromFormat($format, $endDate);

                        $days = $start->diffInDays($end) + 1;
                    }

                    /*
                 * Escort Membership
                 */
                    if ($row->user_type == 3 && $itemType == "App\Models\Purchase") {

                        switch ($item['membership']) {

                            case 1:
                                $key = 'P';
                                break;

                            case 2:
                                $key = 'G';
                                break;

                            case 3:
                                $key = 'S';
                                break;

                            default:
                                $key = null;
                        }

                        if ($key) {
                            $summary[$key]['days'] += $days;
                            $summary[$key]['purchase'] += $purchase;
                            $summary[$key]['commission'] += $commission;
                        }

                /*
                 * Escort Pinup
                 */
                    } elseif ($row->user_type == 3 && $itemType == \App\Models\EscortPinup::class) {

                        //echo "<pre/>";
                        //print_r($item->toArray());die;
                        $summary['PU']['days'] += $days;
                        $summary['PU']['purchase'] += $purchase;
                        $summary['PU']['commission'] += $commission;

                /*
                 * Escort Bumpup
                 */
                    } elseif ($row->user_type == 3 && $itemType == \App\Models\EscortBumpup::class) {

                        $summary['EBU']['days'] = 0;
                        $summary['EBU']['purchase'] += $purchase;
                        $summary['EBU']['commission'] += $commission;

                        /*
                 * Massage Pinup
                 */
                    } elseif ($row->user_type == 4 && $itemType == \App\Models\MassagePinup::class) {

                        $summary['PU']['days'] += $days;
                        $summary['PU']['purchase'] += $purchase;
                        $summary['PU']['commission'] += $commission;

                        /*
                 * Massage Bumpup
                 */
                    } elseif ($row->user_type == 4 && $itemType == \App\Models\MassageBumpup::class) {

                        $summary['PU']['days'] = 0;
                        $summary['MBU']['purchase'] += $purchase;
                        $summary['MBU']['commission'] += $commission;
                    }
                }
            }

            // Format amounts after all calculations
           /*  foreach ($summary as &$value) {
                $value['purchase'] = number_format($value['purchase'], 2, '.', '');
                $value['commission'] = number_format($value['commission'], 2, '.', '');
            }
            unset($value); */

            $firstRow = $rows->first();

            return [
                'user_id'   => $firstRow->user_id,
                'user_type' => $firstRow->user_type,
                'user_name' => $firstRow->user['name'] ?: $firstRow->user['business_name'],

                'P'   => $summary['P'],
                'G'   => $summary['G'],
                'S'   => $summary['S'],
                'PU'  => $summary['PU'],
                'EBU' => $summary['EBU'],
                'MBU' => $summary['MBU'],
            ];
        });

        return $result;
    }
}

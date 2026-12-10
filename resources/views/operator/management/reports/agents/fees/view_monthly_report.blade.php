@php
    $reportEndDate = $reportEndDateTitle = isset($feeData['report_end_date']) ? $feeData['report_end_date'] : '';
    $esortReports = isset($feeData[3]) ? $feeData[3] : collect();
    //echo "<pre/>";
    //print_r($feeData);die;

    $massgeReports = isset($feeData[4]) ? $feeData[4] : collect();

    $totalMassageDays = 0;
    $totalMassageSpent = 0;
    $totalMassageAgenFee = 0;
    $totalEscortDays = 0;
    $totalEscortSpent = 0;
    $totalEscortAgenFee = 0;
    $cnt = 0;
@endphp
@if ($esortReports->isNotEmpty() || $massgeReports->isNotEmpty())
    <table class="table table-bordered mb-0 opr_accordian_table">
        <thead class="opr-table-bg modal-thaed">
            <tr>
                <th>Member ID</th>
                <th class="text-center">Name</th>
                <th class="text-center">Territory</th>
                <th class="text-center">Type</th>
                <th class="text-center">Days</th>
                <th class="text-center">Spend</th>
                <th class="text-center">Fee</th>
            </tr>
        </thead>
        <tbody id="accordionParent">
            {{-- Start escort listing --}}
            @if ($esortReports->isNotEmpty())

                @foreach ($esortReports as $esortReport)
                    @php
                        $totalEscortDays = $totalEscortDays + $esortReport['total_days'];
                        $totalEscortSpent = $totalEscortSpent + $esortReport['total_purchase_amount'];
                        $totalEscortAgenFee = $totalEscortAgenFee + $esortReport['total_commission_amount'];
                        $reportEndDate = isset($esortReport['report_end_date']) ? $esortReport['report_end_date'] : '';
                        $agentMemberId = isset($esortReport['user_member_id']) ? $esortReport['user_member_id'] : '';
                        $cnt++;
                    @endphp

                    <tr class="accordion-toggle" data-toggle="collapse" data-target="#details{{$cnt}}" aria-expanded="false"
                        aria-controls="details{{$cnt}}">
                        <td class="text-left">{{  $agentMemberId }}</td>
                        <td class="opr_expand_arrow">{{ $esortReport['user_name'] }}<i class="fa fa-chevron-down"></i>
                        </td>
                        <td>{{ $esortReport['user_state_name'] }}</td>
                        <td></td>
                        <td class="text-center">{{ $esortReport['total_days'] }}</td>
                        <td class="text-right">
                            <div class="num_value">$<span>{{ number_format($esortReport['total_purchase_amount'],2) }}</span></div>
                        </td>
                        <td class="text-right">
                            <div class="num_value">$<span>{{ number_format($esortReport['total_commission_amount'],2) }}</span></div>
                        </td>
                    </tr>
                    <!-- Detail rows -->
                    <tr class="detail-row" data-group="details{{$cnt}}">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td title="Platinum">P</td>
                        <td>{{ $esortReport['details']['P']['days']?? 0}}</td>
                        <td class="text-left">
                            <div class="num_value">$<span>{{ number_format($esortReport['details']['P']['purchase'], 2)?? 0.00}}</span></div>
                        </td>
                        <td class="text-left">
                            <div class="num_value">$<span>{{ number_format($esortReport['details']['P']['commission'], 2)?? 0}}</span></div>
                        </td>
                    </tr>
                    <tr class="detail-row" data-group="details{{$cnt}}">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td title="Gold">G</td>
                         <td class="text-center">{{ $esortReport['details']['G']['days']?? 0}}</td>
                        <td class="text-left">
                            <div class="num_value">$<span>{{ number_format($esortReport['details']['G']['purchase'], 2)?? 0}}</span></div>
                        </td>
                        <td class="text-left">
                            <div class="num_value">$<span>{{ number_format($esortReport['details']['G']['commission'], 2)?? 0}}</span></div>
                        </td>
                    </tr>
                    <tr class="detail-row" data-group="details{{$cnt}}">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td title="Silver">S</td>
                         <td class="text-center">{{ $esortReport['details']['S']['days']?? 0}}</td>
                        <td class="text-left">
                            <div class="num_value">$<span>{{ number_format($esortReport['details']['S']['purchase'], 2)?? 0}}</span></div>
                        </td>
                        <td class="text-left">
                            <div class="num_value">$<span>{{ number_format($esortReport['details']['S']['commission'], 2)?? 0}}</span></div>
                        </td>
                    </tr>
                    <tr class="detail-row" data-group="details{{$cnt}}">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td title="Pin Up">PU</td>
                         <td class="text-center">{{ $esortReport['details']['PU']['days']?? 0}}</td>
                        <td class="text-left">
                            <div class="num_value">$<span>{{ number_format($esortReport['details']['PU']['purchase'], 2)?? 0}}</span></div>
                        </td>
                        <td class="text-left">
                            <div class="num_value">$<span>{{ number_format($esortReport['details']['PU']['commission'], 2)?? 0}}</span></div>
                        </td>
                    </tr>
                    <!-- Bump UP -->
                    <tr class="detail-row" data-group="details{{$cnt}}">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td title="Bump Up">BU</td>
                         <td class="text-center">{{ $esortReport['details']['EBU']['days']?? 0}}</td>
                        <td class="text-left">
                            <div class="num_value">$<span>{{ number_format($esortReport['details']['EBU']['purchase'], 2)?? 0}}</span></div>
                        </td>
                        <td class="text-left">
                            <div class="num_value">$<span>{{ number_format($esortReport['details']['EBU']['commission'], 2)?? 0}}</span></div>
                        </td>
                    </tr>
                    {{-- Start escort sub-total --}}
                    <tr class="detail-row" data-group="details{{$cnt}}">
                        <td colspan="4" class="text-right"><strong>Totals:</strong></td>
                        <td style="border-top: 1px solid #444; border-bottom:3px double #444; font-weight:bold;text-align:center">
                            {{ $esortReport['total_days'] }}
                        </td>
                        <td
                            style="border-top: 1px solid #444; border-bottom:3px double #444; font-weight:bold; text-align:left;">
                            <div class="num_value">$<span>{{ number_format($esortReport['total_purchase_amount'], 2) }}</span></div>
                        </td>
                        <td
                            style="border-top: 1px solid #444; border-bottom:3px double #444; font-weight:bold; text-align:left;">
                            <div class="num_value">$<span>{{ number_format($esortReport['total_commission_amount'], 2) }}</span></div>
                        </td>
                    </tr>
                    <tr>

                        <td colspan="7" style="padding:10px"></td>
                    </tr>
                    {{-- End escort sub-total --}}
                    @php 
                        $agentMemberId = "";
                        @endphp
                @endforeach

                {{-- Start Escort Total --}}
               {{--  <tr>
                    <td colspan="4" class="text-right"><strong>Total Escorts:</strong></td>
                    <td style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold">
                        {{ $totalEscortDays }}
                    </td>
                    <td
                        style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold; text-align:left;">
                        <div class="num_value">$<span>{{ number_format($totalEscortSpent, 2) }}</span></div>
                    </td>
                    <td
                        style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold; text-align:left;">
                        <div class="num_value">$<span>{{ number_format($totalEscortAgenFee, 2) }}</span></div>
                    </td>
                </tr>

                <tr>
                    <td colspan="7" style="padding:10px"></td>
                </tr> --}}
            @endif
            {{-- End Escort Total --}}

            {{-- end escort listing --}}

            {{-- Start massage listing --}}
            @if ($massgeReports->isNotEmpty())

                @foreach ($massgeReports as $massgeReport)
                    @php
                        $totalMassageDays = $totalMassageDays + $massgeReport['total_days'];
                        $totalMassageSpent = $totalMassageSpent + $massgeReport['total_purchase_amount'];
                        $totalMassageAgenFee = $totalMassageAgenFee + $massgeReport['total_commission_amount'];
                    @endphp

                    <tr class="accordion-toggle" data-toggle="collapse" data-target="#details3" aria-expanded="false"
                        aria-controls="details3">
                        <td class="text-left">{{ $massgeReport['user_member_id'] }}</td>
                        <td class="opr_expand_arrow">{{ $massgeReport['user_name'] }}</td>
                        <td class="text-center">{{ $massgeReport['user_state_name'] }}</td>
                        <td></td>
                        <td class="text-center">{{ $massgeReport['total_days'] }}</td>
                        <td class="text-center">
                            <div class="num_value">$<span>{{ number_format($massgeReport['total_purchase_amount'], 2) }}
                            </span></div>
                        </td>
                        <td class="text-center">
                            <div class="num_value">$<span>{{ number_format($massgeReport['total_commission_amount'], 2) }}</span></div>
                        </td>
                    </tr>
                    {{-- space --}}
                    <tr>
                        <td colspan="7" style="padding:10px"></td>
                    </tr>
                    {{-- end --}}
                @endforeach
                {{-- <tr>
                    <td colspan="4" class="text-right"><strong>Total Massage Centres:</strong></td>
                    <td style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold">
                        {{ $totalMassageDays }}
                    </td>
                    <td
                        style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold; text-align:center;">
                        <div class="num_value">$<span>{{ number_format($totalMassageSpent, 2) }}</span></div>
                    </td>
                    <td
                        style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold; text-align:center;">
                        <div class="num_value">$<span>{{ number_format($totalMassageAgenFee, 2) }}</span></div>
                    </td>
                </tr> --}}
                {{-- End massage listing --}}
            @endif

              {{-- Start Escort Total --}}
                    <tr>
                        <td colspan="4" class="text-right"><strong>Total Escorts:</strong></td>
                        <td style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold;text-align:center;">
                            {{ $totalEscortDays }}
                        </td>
                        <td
                            style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold; text-align:right;">
                            <div class="num_value">$<span>{{ number_format($totalEscortSpent, 2) }}</span>
                            </div>
                        </td>
                        <td
                            style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold; text-align:right;">
                            <div class="num_value">$<span>{{ number_format($totalEscortAgenFee, 2) }}</span>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="7" style="padding:10px"></td>
                    </tr>
                {{-- End Escort Total --}}
                    @if( $totalMassageDays > 0)
                     <tr>
                        <td colspan="4" class="text-right"><strong>Total Massage Centres:</strong></td>
                        <td style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold;text-align:center;">
                            {{ $totalMassageDays }}
                        </td>
                        <td
                            style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold; text-align:center;">
                            <div class="num_value">$<span>{{ number_format($totalMassageSpent, 2) }}</span>
                            </div>
                        </td>
                        <td
                            style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold; text-align:center;">
                            <div class="num_value">$<span>{{ number_format($totalMassageAgenFee, 2) }}</span>
                            </div>
                        </td>
                    </tr>
                      <tr>
                        <td colspan="7" style="padding:10px"></td>
                    </tr>
                    @endif
        </tbody>

        <tfoot>
            @php
                $totalDays = $totalMassageDays + $totalEscortDays;
                $totalSpent = $totalMassageSpent + $totalEscortSpent;
                $totalAgenFee = $totalMassageAgenFee + $totalEscortAgenFee;
            @endphp

            {{-- Start Total Advertisers --}}

            <tr>
                <td colspan="7" style="padding:10px"></td>
            </tr>

            <tr>
                <td colspan="4" class="text-right"><strong>Total Advertisers:</strong></td>
                <td style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold">
                    {{ $totalDays }}</td>
                <td
                    style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold; text-align:center;">
                    <div class="num_value">$<span>{{ number_format($totalSpent, 2) }}</span></div>
                </td>
                <td
                    style="border-top: 2px solid #444; border-bottom:6px double #444; font-weight:bold; text-align:center;">
                    <div class="num_value">$<span>{{ number_format($totalAgenFee, 2)}}</span></div>
                </td>
            </tr>
            {{-- Start Total Advertisers --}}

        </tfoot>
    </table>
@endif

<!-- opr_accordian_table JS -->
<script>
    $(document).ready(function() {
        $("#reportendDate").html('Fee Report (Period Ending: {{ $reportEndDateTitle }})');
    });
    document.querySelectorAll('.accordion-toggle').forEach(toggle => {
        toggle.addEventListener('click', () => {
            const target = toggle.getAttribute('data-target').replace('#', '');
            const openGroup = document.querySelectorAll(`.detail-row[data-group="${target}"]`);
            const isOpen = openGroup[0]?.classList.contains('show');

            // Close all open groups
            document.querySelectorAll('.detail-row.show').forEach(r => {
                r.classList.remove('show');
            });

            // Open current group if not already open
            if (!isOpen) {
                openGroup.forEach(r => r.classList.add('show'));
            }

            // Rotate arrow
            document.querySelectorAll('.accordion-toggle i').forEach(i => i.classList.remove(
                'rotated'));
            if (!isOpen) toggle.querySelector('i').classList.add('rotated');
        });
    });
</script>

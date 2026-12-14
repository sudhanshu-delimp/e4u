@extends('layouts.admin')
@section('style')
<style>
    td,
    th {
        vertical-align: middle !important;
        text-align: center;
    }

    .num_value {
        display: flex;
        justify-content: space-between;
        align-items: center;
        line-height: 0px;
        gap: 15px;
    }
    /* Initially hide summary rows */
#hideAlltr ~ tr {
    display: none;
}

/* Initially hide state detail rows */
.collapse-row {
    display: none;
}
</style>
@endsection
@section('content')
<div class="container-fluid pl-3 pl-lg-4 pr-3 pr-lg-4">
    <!--middle content-->
    <div class="row">
        <div class="custom-heading-wrapper col-md-12">
            <h1 class="h1"> Reports - Revenue </h1>
            <span class="helpNoteLink" data-toggle="collapse" data-target="#notes"><b>Help?</b> </span>
        </div>
        <div class="col-md-12 ">
            <div class="card collapse" id="notes">
                <div class="card-body">
                    <h3 class="NotesHeader"><b>Notes:</b> </h3>
                    <ol>
                        <li>Year to year values are determined by the number of days into the financial year.</li>
                        <li>Total Last Year compared to Current Year.</li>
                        <li>Revenue is broken down to Locations.</li>
                        <li>Revenue is inclusive of all service / product types.</li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="row my-3">
                <div class="col-lg-4 col-md-12 col-sm-12"></div>
                <div class="col-lg-8 col-md-12 col-sm-12 d-flex justify-content-end" style="gap: 20px;">
                    <a href="" class="text-white btn-cancel-modal">Refresh</a>
                    <div class="total_listing">
                        <div><span>Total Sales (CFY): </span></div>
                        <div><span>{{formatCurrency(getStateTransaction($currentStart, $currentTodayEnd))}}</span></div>
                    </div>
                </div>
            </div>
            <div class="table-responsive common-card membership--inner">
                <table class="table table-bordered text-center mb-0">
                    <colgroup>
                        <col style="width: 7%;">
                        <col style="width: 7%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">
                        <col style="width: 6%;">
                    </colgroup>

                    <thead style="background-color: #0c223d; color: white; text-align: center;">
                        <tr style="border: 1px solid white;">
                            <th colspan="7" style="border: 1px solid white;">Year to Year Variation <br>(Days: {{$daysTillToday}})</th>
                            <th colspan="4" style="border: 1px solid white;">Total Credits<br> (Last FY)</th>
                            <th colspan="4" style="border: 1px solid white;">Actual Sales<br> (Overall)</th>
                        </tr>   
                        <tr style="border: 1px solid white;">
                            <th colspan="3" style="border: 1px solid white;">Current Year</th>
                            <th colspan="4" style="border: 1px solid white;">Variation</th>
                            <th colspan="2" style="border: 1px solid white;" rowspan="2">Total Units<br> (Advertisers)</th>
                            <th colspan="2" style="border: 1px solid white;">Variation</th>
                            <th colspan="2" style="border: 1px solid white;" rowspan="2">Total Units<br> (Advertisers)</th>
                            <th colspan="2" style="border: 1px solid white;">Distribution</th>
                        </tr>
                        <tr style="border: 1px solid white;">
                            <th style="border: 1px solid white;" colspan="1">Location</th>
                            <th style="border: 1px solid white;" colspan="1">Member</th>
                            <th style="border: 1px solid white;" colspan="1">Total</th>
                            
                            <th colspan="2" style="border: 1px solid white;">Total Last FY</th>
                            <th style="border: 1px solid white;" colspan="1">Units ($)</th>
                            <th style="border: 1px solid white;" colspan="1">%</th>
                            <th style="border: 1px solid white;" colspan="1">Units ($)</th>
                            <th style="border: 1px solid white;" colspan="1">%</th>
                            <th style="border: 1px solid white;" colspan="1">Units ($)</th>
                            <th style="border: 1px solid white; width:8%" colspan="1">%</th>
                        </tr>
                    </thead>
                    <tbody id="collapse-accordion">
                        <tr id="hideAlltr">
                            <td colspan="15" style="text-align: left; font-weight: bold; cursor:pointer;">
                                <div class="d-flex align-items-center justify-content-between"><span style="font-weight: 700;">Total Summary</span> <i class="fa fa-chevron-down"></i></div>
                            </td>
                        </tr>
                        @php
                        $CFY_Till_Date_Credit_Total = 0.00;
                        $LFY_Till_Date_Credit_Total = 0.00;
                        $variation_Total = 0.00;
                        $LFY_Credit_Total = 0.00;
                        $LFY_variation_Total = 0.00;
                        $PFY_Credit_Total = 0.00;
                        $actual_variation_Total = 0.00;
                        @endphp
                        @foreach($states as $key=>$state)
                        <!-- GROUP start -->
                        @php
                        $CFY_Till_Date_Credit = getStateTransaction($currentStart, $currentTodayEnd, $key);
                        $LFY_Till_Date_Credit = getStateTransaction($lastStart, $lastTodayEnd, $key);

                        $variation = $CFY_Till_Date_Credit-$LFY_Till_Date_Credit;
                        $variation_percentage = $LFY_Till_Date_Credit != 0 ? (($CFY_Till_Date_Credit - $LFY_Till_Date_Credit) / $LFY_Till_Date_Credit) * 100 : 0;

                        $LFY_Credit = getStateTransaction($lastStart, $lastEnd, $key);
                        $PFY_Credit = getStateTransaction($previousStart, $previousEnd, $key);

                        $LFY_variation = $LFY_Credit-$PFY_Credit;
                        $LFY_variation_percentage = $PFY_Credit != 0 ? (($LFY_Credit - $PFY_Credit) / $PFY_Credit) * 100 : 0;

                        $actual_variation = $CFY_Till_Date_Credit-$LFY_Credit;
                        $actual_variation_percentage = $LFY_Credit != 0 ? (($CFY_Till_Date_Credit - $LFY_Credit) / $LFY_Credit) * 100 : 0;

                        /* Total Section */
                        $CFY_Till_Date_Credit_Total = $CFY_Till_Date_Credit_Total + $CFY_Till_Date_Credit;
                        $LFY_Till_Date_Credit_Total = $LFY_Till_Date_Credit_Total + $LFY_Till_Date_Credit;
                        $variation_Total = $variation_Total + $variation;
                        $variation_percentage_Total = $LFY_Till_Date_Credit_Total != 0 ? (($CFY_Till_Date_Credit_Total - $LFY_Till_Date_Credit_Total) / $LFY_Till_Date_Credit_Total) * 100 : 0;
                        $LFY_Credit_Total = $LFY_Credit_Total + $LFY_Credit;
                        $PFY_Credit_Total = $PFY_Credit_Total + $PFY_Credit;
                        $LFY_variation_Total = $LFY_variation_Total + $LFY_variation;
                        $LFY_variation_percentage_Total = $PFY_Credit != 0 ? (($LFY_Credit_Total - $PFY_Credit_Total) / $PFY_Credit_Total) * 100 : 0;
                        $actual_variation_Total = $CFY_Till_Date_Credit_Total - $LFY_Credit_Total;
                        $actual_variation_percentage_Total = $LFY_Credit_Total != 0 ? (($CFY_Till_Date_Credit_Total - $LFY_Credit_Total) / $LFY_Credit_Total) * 100 : 0;
                        @endphp
                        <tr data-toggle="toggle-row" data-target=".group-{{$key}}" data-parent="#collapse-accordion" style="cursor: pointer;">
                            <td>
                                <div class="d-flex align-items-center justify-content-between font-weight-bold"><span>{{$state['stateAbbr']}}</span>
                                    <i class="fa fa-chevron-down icon-custom"></i>
                                </div>
                            </td>
                            <td>All</td>
                            <td>
                                <div class="num_value">$<span>{{formatAmount($CFY_Till_Date_Credit)}}</span></div>
                            </td>
                            <td colspan="2">
                                <div class="num_value">$<span>{{formatAmount($LFY_Till_Date_Credit)}}</span></div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($variation, '$') !!} {{formatAmount($variation)}}</div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($variation_percentage) !!} {{formatAmount($variation_percentage)}}</div>
                            </td>

                            <td colspan="2">
                                <div class="num_value">$<span>{{formatAmount($LFY_Credit)}}</span></div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($LFY_variation, '$') !!} {{formatAmount($LFY_variation)}}</div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($LFY_variation_percentage) !!} {{formatAmount($LFY_variation_percentage)}}</div>
                            </td>

                            <td colspan="2">
                                <div class="num_value">$<span>{{formatAmount($CFY_Till_Date_Credit)}}</span></div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($actual_variation, '$') !!} {{formatAmount($actual_variation)}}</div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($actual_variation_percentage) !!} {{formatAmount($actual_variation_percentage)}}</div>
                            </td>
                        </tr>
                        <!-- middle Content -->
                        @foreach(['3','4'] as $advertiser)
                        @include('admin.management.reporting.include.revenue-listing-detail', compact('key', 'states', 'currentStart', 'currentEnd', 'lastStart', 'lastEnd', 'previousStart', 'previousEnd', 'currentTodayEnd','lastTodayEnd'))
                        @endforeach
                        <!-- total -->
                        <tr class="collapse-row group-{{$key}} table-primary font-weight-bold">
                            <td></td>
                            <td>Total</td>
                            <td>
                                <div class="num_value">$<span>{{formatAmount($CFY_Till_Date_Credit)}}</span></div>
                            </td>
                            <td colspan="2">
                                <div class="num_value">$<span>{{formatAmount($LFY_Till_Date_Credit)}}</span></div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($variation, '$') !!} {{formatAmount($variation)}}</div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($variation_percentage) !!} {{formatAmount($variation_percentage)}}</div>
                            </td>

                            <td colspan="2">
                                <div class="num_value">$<span>{{formatAmount($LFY_Credit)}}</span></div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($LFY_variation, '$') !!} {{formatAmount($LFY_variation)}}</div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($LFY_variation_percentage) !!} {{formatAmount($LFY_variation_percentage)}}</div>
                            </td>

                            <td colspan="2">
                                <div class="num_value">$<span>{{formatAmount($CFY_Till_Date_Credit)}}</span></div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($actual_variation, '$') !!} {{formatAmount($actual_variation)}}</div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($actual_variation_percentage) !!} {{formatAmount($actual_variation_percentage)}}</div>
                            </td>
                        </tr>
                        <!-- end  -->
                        @endforeach
                        <!-- Total Summary -->
                        <tr class="font-weight-bold">
                            <td>
                            </td>
                            <td>Total</td>
                            <td>
                                <div class="num_value">$<span>{{formatAmount($CFY_Till_Date_Credit_Total)}}</span></div>
                            </td>
                            <td colspan="2">
                                <div class="num_value">$<span>{{formatAmount($LFY_Till_Date_Credit_Total)}}</span></div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($variation_Total, '$') !!} {{formatAmount($variation_Total)}}</div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($variation_percentage_Total) !!} {{formatAmount($variation_percentage_Total)}}</div>
                            </td>

                            <td colspan="2">
                                <div class="num_value">$<span>{{formatAmount($LFY_Credit_Total)}}</span></div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($LFY_variation_Total, '$') !!} {{formatAmount($LFY_variation_Total)}}</div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($LFY_variation_percentage_Total) !!} {{formatAmount($LFY_variation_percentage_Total)}}</div>
                            </td>

                            <td colspan="2">
                                <div class="num_value">$<span>{{formatAmount($CFY_Till_Date_Credit_Total)}}</span></div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($actual_variation_Total, '$') !!} {{formatAmount($actual_variation_Total)}}</div>
                            </td>
                            <td>
                                <div class="num_value">{!! getReportIcon($actual_variation_percentage_Total) !!} {{formatAmount($actual_variation_percentage_Total)}}</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-12">
            @include('partials.common.table-footer-timer',['refresh'=>false])
        </div>
    </div>


    <!--right side bar end-->
</div>
@endsection
@push('script')
<script type="text/javascript" src="{{ asset('assets/plugins/parsley/parsley.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/plugins/select2/select2.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/plugins/toast-plugin/jquery.toast.min.js') }}"></script>
<script type="text/javascript" charset="utf8" src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script>
    console.log('parent');
  
$(document).ready(function () {

    let isHidden = true;

    const $summaryHeader = $('#hideAlltr');
    const $summaryRows = $summaryHeader.nextAll('tr');
    const $grandTotal = $summaryRows.last();

    const $stateRows = $summaryRows.filter(
        '[data-toggle="toggle-row"]'
    );

    const $stateToggles = $('[data-toggle="toggle-row"]');

    // ------------------------------------
    // Initial state: Hide everything
    // ------------------------------------

    $summaryRows.hide();
    $('.collapse-row').hide();

    // Reset Total Summary icon
    $summaryHeader.find('i')
        .removeClass('fa-chevron-up')
        .addClass('fa-chevron-down');

    // Reset State icons
    $stateToggles.find('i.icon-custom')
        .removeClass('fa-chevron-up')
        .addClass('fa-chevron-down');


    // ------------------------------------
    // Total Summary Toggle
    // ------------------------------------

    $summaryHeader.off('click').on('click', function (e) {

        e.preventDefault();

        const $icon = $(this).find('i');

        if (isHidden) {

            // Open summary rows and Grand Total
            $stateRows.show();
            $grandTotal.show();

            $icon.removeClass('fa-chevron-down')
                 .addClass('fa-chevron-up');

            isHidden = false;

        } else {

            // Close all summary and detail rows
            $summaryRows.hide();
            $('.collapse-row').hide();

            // Reset state icons
            $stateToggles.find('i.icon-custom')
                .removeClass('fa-chevron-up')
                .addClass('fa-chevron-down');

            // Reset summary icon
            $icon.removeClass('fa-chevron-up')
                 .addClass('fa-chevron-down');

            isHidden = true;
        }

    });


    // ------------------------------------
    // State Details Toggle
    // ------------------------------------

    $stateToggles.off('click').on('click', function (e) {

        e.preventDefault();

        // Summary must be open first
        if (isHidden) {
            return;
        }

        const targetClass = $(this).data('target');
        const $target = $(targetClass);
        const $icon = $(this).find('i.icon-custom');

        // Invalid target protection
        if (!$target.length) {
            return;
        }

        const isVisible = $target.is(':visible');

        // Close other state details
        $('.collapse-row').not(targetClass).hide();

        // Reset all state icons
        $stateToggles.find('i.icon-custom')
            .removeClass('fa-chevron-up')
            .addClass('fa-chevron-down');

        if (!isVisible) {

            // Open selected state details
            $target.show();

            $icon.removeClass('fa-chevron-down')
                 .addClass('fa-chevron-up');

        } else {

            // Close selected state details
            $target.hide();

            $icon.removeClass('fa-chevron-up')
                 .addClass('fa-chevron-down');
        }

    });

});


</script>

@endpush
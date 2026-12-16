@extends('layouts.web')
@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/toast-plugin/jquery.toast.min.css') }}">
    <style>
        .loader {
            border: 16px solid #f3f3f3;
            border-radius: 50%;
            border-top: 16px solid #3498db;
            width: 120px;
            height: 120px;
            -webkit-animation: spin 2s linear infinite;
            /* Safari */
            animation: spin 2s linear infinite;
        }

        /* Safari */
        @-webkit-keyframes spin {
            0% {
                -webkit-transform: rotate(0deg);
            }

            100% {
                -webkit-transform: rotate(360deg);
            }
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .fiter_btns select {
            text-transform: capitalize;
        }
        .swal2-popup{
            width: auto !important;
        }
    </style>
@endsection
@section('content')
    <section class="">
        <div class="container filter-contain mt-3">

            <div class="accordion custom_accordian" id="accordionExample">
                <div class="card">
                    
                    <div class="card-header public_filter_accordian" id="headingOne">
                        <div class="pub_heading btn-search" data-toggle="collapse" data-target="#collapseSearch" aria-expanded="true"
                            aria-controls="collapseSearch" bis_skin_checked="1">
                            <h2>
                                <span class="pub_filter_icon">
                                    <svg width="20px" height="20px" viewBox="0 0 24 24" version="1.1"
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                            fill="#000000">
                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                            <g id="SVGRepo_iconCarrier">
                                <title>filter_line</title>
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <g id="Business" transform="translate(-720.000000, 0.000000)">
                                        <g id="filter_line" transform="translate(720.000000, 0.000000)">
                                            <path
                                                d="M24,0 L24,24 L0,24 L0,0 L24,0 Z M12.5934901,23.257841 L12.5819402,23.2595131 L12.5108777,23.2950439 L12.4918791,23.2987469 L12.4918791,23.2987469 L12.4767152,23.2950439 L12.4056548,23.2595131 C12.3958229,23.2563662 12.3870493,23.2590235 12.3821421,23.2649074 L12.3780323,23.275831 L12.360941,23.7031097 L12.3658947,23.7234994 L12.3769048,23.7357139 L12.4804777,23.8096931 L12.4953491,23.8136134 L12.4953491,23.8136134 L12.5071152,23.8096931 L12.6106902,23.7357139 L12.6232938,23.7196733 L12.6232938,23.7196733 L12.6266527,23.7031097 L12.609561,23.275831 C12.6075724,23.2657013 12.6010112,23.2592993 12.5934901,23.257841 L12.5934901,23.257841 Z M12.8583906,23.1452862 L12.8445485,23.1473072 L12.6598443,23.2396597 L12.6498822,23.2499052 L12.6498822,23.2499052 L12.6471943,23.2611114 L12.6650943,23.6906389 L12.6699349,23.7034178 L12.6699349,23.7034178 L12.678386,23.7104931 L12.8793402,23.8032389 C12.8914285,23.8068999 12.9022333,23.8029875 12.9078286,23.7952264 L12.9118235,23.7811639 L12.8776777,23.1665331 C12.8752882,23.1545897 12.8674102,23.1470016 12.8583906,23.1452862 L12.8583906,23.1452862 Z M12.1430473,23.1473072 C12.1332178,23.1423925 12.1221763,23.1452606 12.1156365,23.1525954 L12.1099173,23.1665331 L12.0757714,23.7811639 C12.0751323,23.7926639 12.0828099,23.8018602 12.0926481,23.8045676 L12.108256,23.8032389 L12.3092106,23.7104931 L12.3186497,23.7024347 L12.3186497,23.7024347 L12.3225043,23.6906389 L12.340401,23.2611114 L12.337245,23.2485176 L12.337245,23.2485176 L12.3277531,23.2396597 L12.1430473,23.1473072 Z"
                                                id="MingCute" fill-rule="nonzero"> </path>
                                            <path
                                                d="M3,4.5 C3,3.67157 3.67157,3 4.5,3 L19.5,3 C20.3284,3 21,3.67157 21,4.5 L21,6.58579 C21,7.11622 20.7893,7.62493 20.4142,8 L15,13.4142 L15,20.8382 C15,21.6559 14.1395,22.1878 13.4081,21.8221 L9.69098,19.9635 C9.2675,19.7518 9,19.319 9,18.8455 L9,13.4142 L3.58579,8 C3.21071,7.62493 3,7.11622 3,6.58579 L3,4.5 Z M5,5 L5,6.58579 L10.5607,12.1464 C10.842,12.4278 11,12.8093 11,13.2071 L11,18.382 L13,19.382 L13,13.2071 C13,12.8093 13.158,12.4278 13.4393,12.1464 L19,6.58579 L19,5 L5,5 Z"
                                                fill="#ff3c5f"> </path>
                                        </g>
                                    </g>
                                </g>
                            </g>
                        </svg>
                                </span> Find Escorts
                            </h2>
                            <i class="fa fa-angle-down"></i>
                        </div>
                    </div>


                    <div id="collapseSearch" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">
                        <div class="card-body">
                            <div class="search_filters">
                                <div class="search_filters_inside">
                                    <form id="allfilters" method="" action="">
                                        <div class="row">
                                            <div class="col-lg-12 mb-2 d-flex align-items-center justify-content-between flex-wrap ">
                                                <div class="custom-search-help mb-2">
                                                    <h5 class="normal_heading mb-0">Filters</h5>
                                                    <div class="display_inline_block helpquation">
                                                        <a href="#" data-toggle="modal" data-target="#forhelp">
                                                            Help <i class="fa fa-question-circle-o" aria-hidden="true"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                                <span class="reshuffle_tag">Listings reshuffle every 30 minutes.</span>
                                            </div>
                                            <div class="col-lg-12">

                                                <div class="row align-items-center">
                                                    
                                                



                                                    <div class="col-lg-2 location_items mb-1">
                                                        <div class="location_radio_filter">
                                                            <div class="d-flex align-items-start" style=" padding-top: 2px;">
                                                                <input type="radio" name="locationByRadio"
                                                                    {{ $radio_location_filter != null ? 'checked' : '' }} id="yourLocation">
                                                                <label for="yourLocation"
                                                                    style="margin-left: 8px; font-size: 12px; margin-top: -3px; color: #90a0b7; margin-bottom: 7px;">
                                                                    Your Location
                                                                </label>
                                                            </div>

                                                            <div class="d-flex align-items-start">
                                                                <input type="radio" name="locationByRadio" id="australia"
                                                                    {{ $radio_location_filter == null ? 'checked' : '' }}>
                                                                <label for="australia"
                                                                    style="margin-left: 8px; font-size: 12px; margin-top: -3px; color: #90a0b7;">
                                                                    Australia
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="col-lg-5 search_items mb-1">
                                                        <div
                                                            class="input-group custome_form_control managefilter_search_btn_style rounded  search_btn_profile custom_search_btn_profile">

                                                            <input type="search" name="name" class="form-control remove_border_btm rounded "
                                                                placeholder="Search by Member ID or Name" aria-label="Search"
                                                                aria-describedby="search-addon" value="{{ request()->get('name') }}">

                                                            <button
                                                                class="input-group-text border-0 remove_bg_color_of_search_btn custom-profile-search-btn"
                                                                id="search-addon" type="submit">
                                                                <i class="fa fa-search" aria-hidden="true"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-5 display_items mb-1">
                                                        <div class="item_dis">
                                                            <span class="item-head">Display item</span>
                                                            <select class="custome_form_control_border_radus padding_five_px" name="limit">
                                                                <option value="25">25</option>
                                                                <option value="50">50</option>
                                                                <option value="75">75</option>
                                                                <option value="100">100</option>
                                                            </select>
                                                        </div>
                                                    
                                                        {{-- <div class="custom-refreshbuton">
                                                            <div>
                                                                <a type="reset" class="btn reset_filter filter-tooltip-wrap"
                                                                    href="{{ route('find.all') }}" data-toggle="tooltip" title="">
                                                                    <span class="filter-tooltip">Refresh page</span>
                                                                    <i class="fa fa-repeat" aria-hidden="true"></i>
                                                                </a>
                                                            </div>
                                                        </div> --}}

                                                        <div class="">
                                                            <button type="button" class="btn reset_filter filter-tooltip-wrap" id="v_wishlist">
                                                                {{-- auth()->user() ? route('web.show.shortlist') : --}}
                                                                <a href="{{ route('web.show.showAddList') }}" data-toggle="tooltip"
                                                                    class="text-decoration-none">
                                                                    <div class="d-flex align-items-center justify-content-center gap-5">
                                                                        <i class="fa fa-list" aria-hidden="true" style="line-height: 23px;"></i>

                                                                        <span class="badge badge-pill badge-danger"
                                                                            id="session_count">{{ count((array) session('cart')) }}</span>
                                                                    </div>
                                                                    <span class="filter-tooltip">View Shortlist</span>
                                                                </a>
                                                            </button>
                                                        </div>


                                                        <div>
                                                            @php
                                                                $query = Arr::except(request()->query(), ['ipinfo']);
                                                            @endphp
                                                            <a type="button" href="javascript:void(0)"
                                                                class="btn reset_filter clear_shortlist_class " id="clear_all_escort_list" data-toggle="tooltip"
                                                                title="">
                                                                Clear Shortlist
                                                            </a>
                                                        </div>

                                                    </div>
                                                
                                                
                                                </div>
                                            </div>
                                        </div>




                                        <div class="fiter_btns slect__btn_tab">
                                            <div class="display_inline_block mb-1 mr-2">
                                                <select class="custome_form_control_border_radus padding_five_px" id=""
                                                    name="city">
                                                    <option value="" selected>All Cities</option>
                                                    @foreach (@config('escorts.profile.cities') as $key => $city)
                                                        <option value="{{ $key }}"
                                                            {{ request()->get('city') == $key ? 'selected' : '' }}>{{ $city }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="display_inline_block mb-1 mr-2">
                                                <select class="custome_form_control_border_radus padding_five_px" id="select2-dropdown"
                                                    name="gender">
                                                    <option value="" selected>Gender</option>
                                                    <option value="1" {{ request()->get('gender') == 1 ? 'selected' : '' }}>Male
                                                    </option>
                                                    <option value="6" {{ request()->get('gender') == 6 ? 'selected' : '' }}>Female
                                                    </option>
                                                    <option value="2" {{ request()->get('gender') == 2 ? 'selected' : '' }}>Couples
                                                    </option>
                                                    <option value="3" {{ request()->get('gender') == 3 ? 'selected' : '' }}>
                                                        Transgender</option>
                                                    <option value="4" {{ request()->get('gender') == 4 ? 'selected' : '' }}>Cross
                                                        Dresser</option>
                                                    <option value="5" {{ request()->get('gender') == 5 ? 'selected' : '' }}>Massage
                                                        Centres</option>
                                                </select>
                                            </div>
                                            <div class="display_inline_block mb-1 mr-2">
                                                <select class="custome_form_control_border_radus padding_five_px" id="select2-dropdown"
                                                    name="age">
                                                    <option value="" selected>All Ages</option>
                                                    <option value="18-25" {{ request()->get('age') == '18-25' ? 'selected' : '' }}>18 -
                                                        25</option>
                                                    <option value="26-35" {{ request()->get('age') == '26-35' ? 'selected' : '' }}>26 -
                                                        35</option>
                                                    <option value="36-45" {{ request()->get('age') == '36-45' ? 'selected' : '' }}>36 -
                                                        45</option>
                                                    <option value="46-80" {{ request()->get('age') == '46-80' ? 'selected' : '' }}>Over
                                                        45</option>
                                                </select>
                                            </div>
                                            <div class="display_inline_block mb-1 mr-2">
                                                <select class="custome_form_control_border_radus padding_five_px" id="select2-dropdown"
                                                    name="price" value="{{ request()->get('price') }}">
                                                    <option value="" selected>Any Price</option>
                                                    <option value="200" {{ request()->get('price') == '200' ? 'selected' : '' }}>Up
                                                        to $ 200</option>
                                                    <option value="350" {{ request()->get('price') == '350' ? 'selected' : '' }}>Up
                                                        to $ 350</option>
                                                    <option value="500" {{ request()->get('price') == '500' ? 'selected' : '' }}>Up
                                                        to $ 500</option>
                                                    <option value="501" {{ request()->get('price') == '501' ? 'selected' : '' }}>Over
                                                        $ 500</option>
                                                </select>
                                            </div>

                                            <div class="display_inline_block mb-1 mr-2">
                                                <select class="custome_form_control_border_radus padding_five_px with_eight_em"
                                                    id="">
                                                    <option>All services</option>
                                                    <option value="">In-calls</option>
                                                    <option value="">Out-calls</option>
                                                    <option value="">Massage</option>
                                                    {{-- @foreach ($services as $key => $service)
                                                <option value="{{$service->id}}">{{$service->name}}</option>
                                                @endforeach --}}
                                                </select>
                                            </div>
                                            <div class="display_inline_block mb-1 mr-2">
                                                <select class="custome_form_control_border_radus with_eight_em" id="playmate_status"
                                                    name="playmate_status">
                                                    <option value="">Playmates</option>
                                                    <option value="with_playmates"
                                                        {{ request()->get('playmate_status') == 'with_playmates' ? 'selected' : '' }}>With
                                                    </option>
                                                    <option value="without_playmates"
                                                        {{ request()->get('playmate_status') == 'without_playmates' ? 'selected' : '' }}>
                                                        Without</option>
                                                </select>
                                            </div>
                                            <div class="display_inline_block mb-1 mr-2">
                                                <select class="custome_form_control_border_radus padding_five_px with_eight_em"
                                                    id=""name="verify_list">
                                                    <option value="all" {{ request()->get('verify_list') == 'all' ? 'selected' : '' }}>Verification</option>
                                                    <option value="unverified" {{ request()->get('verify_list') == 'unverified' ? 'selected' : '' }}>Unverified</option>
                                                    <option value="verified" {{ request()->get('verify_list') == 'verified' ? 'selected' : '' }}>Verified</option>
                                                </select>
                                            </div>
                                            <div class="display_inline_block mb-1 mr-2">
                                                <button type="submit" class="btn reset_filter" data-toggle="tooltip" title="">
                                                    Search
                                                </button>
                                            </div>
                                            
                                            <div class="display_inline_block mb-1 ">
                                                <input type="hidden" name="apply_pagination_rule" id="apply_pagination_rule"
                                                    value="0">
                                                <button type="submit"
                                                    class="btn reset_filter apply_pagination_button   reset_form_filter"
                                                    id="applayChange">
                                                    Reset
                                                </button>
                                            </div>
                                        </div>
                                        @php

                                            $viewType = 'list';
                                            if (request()->get('view') === 'list') {
                                                $viewType = 'list';
                                            }
                                            if (request()->get('view') === 'grid') {
                                                $viewType = 'grid';
                                            }

                                        @endphp
                                        <div class="service_tagss">
                                            <div class="row serve-row-one">
                                                <div class="col-md-12 custom--service-tag">
                                                    <!-- accordien start here -->
                                                    <div class="accordion-container-new mb-0">
                                                        <div class="set mb-0">
                                                            <a class=" py-lg-0 py-2 custom-accordion-title px-2">
                                                                Service Tags
                                                                <i class="fa fa-angle-down"></i>
                                                            </a>
                                                            <div class="content">
                                                                <div class="accodien_manage_padding_content">
                                                                    <div class="display_inline_block mb-1 mr-1">
                                                                        <select class="custome_form_control_border_radus padding_five_px"
                                                                            id="service_id_one">
                                                                            <option value="">Fun Stuff - On Viewer</option>
                                                                            @foreach ($service_one as $key => $service)
                                                                                <option id="{{ $service->name }}"
                                                                                    value="{{ $service->id }}"
                                                                                    {{ request()->get('services') == $service->id ? 'selected' : '' }}>
                                                                                    {{ $service->name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="display_inline_block mb-1 mr-1">
                                                                        <select class="custome_form_control_border_radus padding_five_px"
                                                                            id="service_id_two">
                                                                            <option value="">Kinky Stuff - On Viewer</option>
                                                                            @foreach ($service_two as $key => $service)
                                                                                <option id="{{ $service->name }}"
                                                                                    value="{{ $service->id }}"
                                                                                    {{ request()->get('services') == $service->id ? 'selected' : '' }}>
                                                                                    {{ $service->name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="display_inline_block mb-1 mr-1">
                                                                        <select class="custome_form_control_border_radus padding_five_px"
                                                                            id="service_id_three">
                                                                            <option value="">Fun Stuff - On Escort</option>
                                                                            @foreach ($service_three as $key => $service)
                                                                                <option id="{{ $service->name }}"
                                                                                    value="{{ $service->id }}"
                                                                                    {{ request()->get('services') == $service->id ? 'selected' : '' }}>
                                                                                    {{ $service->name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <input type="reset" id="resetAll" class="btn reset_filter"
                                                                        value="Clear Tags">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- accordien end here -->
                                                    <!-- Grid View -->

                                                    <div class="row grid_list_part" id="prosud" style="display: block;">
                                                         {{-- @php
                                                        $memberTitle = 'Total Listings';
                                                        $memberTotalCountSum = array_sum($memberTotalCount);
                                                        $memberTitleClass = '';
                                                        
                                                        if(request('membership_type') == '1'){
                                                            $memberTotalCountSum = $memberTotalCount[1];
                                                            $memberTitle = 'View Platinum Listings';
                                                            $memberTitleClass = 'selected-item';
                                                        } elseif(request('membership_type') == '2'){
                                                            $memberTotalCountSum = $memberTotalCount[2];
                                                            $memberTitle = 'View Gold Listings';
                                                            $memberTitleClass = 'selected-item';
                                                        } elseif(request('membership_type') == '3'){
                                                            $memberTotalCountSum = $memberTotalCount[3];    
                                                            $memberTitle = 'View Silver Listings';    
                                                            $memberTitleClass = 'selected-item';    
                                                        }
                                                        @endphp --}}
                                                       
                                                        <div class="col-12 align-items-center">
                                                        <div class="dropdown custom_total_list">
                                                            <span class="js-link  {{-- {{ $memberTitleClass }} --}}">
                                                                <div id="selectedListing" class="d-flex justify-content-between align-items-center" style="width: calc(100% - 20px); gap: 5px;">
                                                                    <span id="">
                                                                        {{--  {{ $memberTitle }} : --}}
                                                                        Total Listings :
                                                                         
                                                                    </span>
                                                                    <span >
                                                                        {{ array_sum($memberTotalCount) }}
                                                                        
                                                                    </span>
                                                                </div>
                                                                
                                                                <i class="fa fa-angle-down"></i>
                                                            </span>

                                                            <ul class="js-dropdown-list">

                                                                <!-- All Listings -->
                                                                <li class="{{ !request()->has('membership_type') || request('membership_type') == '' ? 'active' : '' }}">
                                                                    <a  class="membership_list" href="{{ request()->fullUrlWithQuery(['membership_type' => null]) }}">
                                                                        <span class="firts-text">Total Listings :</span>
                                                                        <span class="firts-text"> {{ array_sum($memberTotalCount) }} </span>
                                                                        
                                                                    </a>
                                                                </li>

                                                                <!-- Platinum -->
                                                                <li class="{{ request('membership_type') == '1' ? 'active' : '' }}">
                                                                    <a class="membership_list" href="{{ request()->fullUrlWithQuery(['membership_type' => '1']) }}">
                                                                        <span>View Platinum Listings :</span>
                                                                        <span> {{ $memberTotalCount[1] }}</span>
                                                                         
                                                                    </a>
                                                                </li>

                                                                <!-- Gold -->
                                                                <li class="{{ request('membership_type') == '2' ? 'active' : '' }}">
                                                                    <a class="membership_list" class="membership_list" href="{{ request()->fullUrlWithQuery(['membership_type' => '2']) }}">
                                                                        <span>View Gold Listings :</span>
                                                                        <span>{{ $memberTotalCount[2] }}</span>
                                                                        
                                                                    </a>
                                                                </li>

                                                                <!-- Silver -->
                                                                <li class="{{ request('membership_type') == '3' ? 'active' : '' }}">
                                                                    <a class="membership_list" href="{{ request()->fullUrlWithQuery(['membership_type' => '3']) }}">
                                                                        <span>View Silver Listings :</span>
                                                                        <span>{{ $memberTotalCount[3] }}</span>
                                                                    </a>
                                                                </li>

                                                            </ul>
                                                        </div>

                                                            <div class="grd_lst_filter_btn">
                                                                <div class="grid_list_icon_box display_inline_block grid--btn view-toggle" class="{{ $viewType == 'grid' ? 'active' : '' }}"
                                                                        id="grid-modal">
                                                                
                                                                        <span class="custom-toltip">Grid View</span>
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="25"
                                                                            height="25" viewBox="0 0 30 30" fill="none">
                                                                            <path
                                                                                d="M25.625 2.11719H20.625C19.2443 2.11719 18.125 3.23648 18.125 4.61719V9.61719C18.125 10.9979 19.2443 12.1172 20.625 12.1172H25.625C27.0057 12.1172 28.125 10.9979 28.125 9.61719V4.61719C28.125 3.23648 27.0057 2.11719 25.625 2.11719Z"
                                                                                stroke="#0C223D" stroke-width="3"
                                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                                            <path
                                                                                d="M9.375 18.3672H4.375C2.99429 18.3672 1.875 19.4865 1.875 20.8672V25.8672C1.875 27.2479 2.99429 28.3672 4.375 28.3672H9.375C10.7557 28.3672 11.875 27.2479 11.875 25.8672V20.8672C11.875 19.4865 10.7557 18.3672 9.375 18.3672Z"
                                                                                stroke="#0C223D" stroke-width="3"
                                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                                            <path
                                                                                d="M25.625 18.3672H20.625C19.2443 18.3672 18.125 19.4865 18.125 20.8672V25.8672C18.125 27.2479 19.2443 28.3672 20.625 28.3672H25.625C27.0057 28.3672 28.125 27.2479 28.125 25.8672V20.8672C28.125 19.4865 27.0057 18.3672 25.625 18.3672Z"
                                                                                stroke="#0C223D" stroke-width="3"
                                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                                            <path
                                                                                d="M9.375 2.11719H4.375C2.99429 2.11719 1.875 3.23648 1.875 4.61719V9.61719C1.875 10.9979 2.99429 12.1172 4.375 12.1172H9.375C10.7557 12.1172 11.875 10.9979 11.875 9.61719V4.61719C11.875 3.23648 10.7557 2.11719 9.375 2.11719Z"
                                                                                stroke="#0C223D" stroke-width="3"
                                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                                        </svg>
                                                                    
                                                                </div>
                                                                <div class="grid_list_icon_box display_inline_block list-btn view-toggle" class="{{ $viewType == 'list' ? 'active' : '' }}" id="grid-list">
                                                                    
                                                                        <span class="custom-toltip">List View</span>
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="25"
                                                                            height="25" viewBox="0 0 27 24" fill="none">
                                                                            <path
                                                                                d="M1.83301 1.53516H25.1663M1.83301 11.7435H25.1663M1.83301 21.9518H25.1663"
                                                                                stroke="#0C223D" stroke-width="3"
                                                                                stroke-linecap="round" stroke-linejoin="round" />
                                                                        </svg>
                                                                    
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <!-- Grid view end -->
                                                </div>
                                            </div>
                                            @php
                                                $services = request()->input('services', []);
                                            @endphp
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="selected_service_tag">
                                                        <ul id="selectedService">
                                                            @foreach ($all_services_tag as $key => $service_tag)
                                                                @if (in_array($service_tag->id, $services))
                                                                    @php $prev_services[] = $service_tag->id; @endphp
                                                                    <li class='seleceted_service_text_and_icon'
                                                                        id='hideenclassOne_{{ $service_tag->id }}'>
                                                                        <p>{{ $service_tag->name }}</p><i
                                                                            class='fa fa-times-circle-o akh1'
                                                                            data-sname='{{ $service_tag->name }}'
                                                                            data-val="{{ $service_tag->id }}" aria-hidden='true'
                                                                            id='id_{{ $service_tag->id }}'></i> <input type='hidden'
                                                                            name='services[]' value='{{ $service_tag->id }}'>
                                                                    </li>
                                                                @endif
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>  
                    </div>  
                </div>        
            </div>    


            <!-- ================     service provider start here     ========================= -->

            {{-- dd(count($escorts)) --}}
            <div class="row grid_list_part grid_wishlist_part" id="v_li_wishlist" style="display: block;">
                {{-- @if (count($escorts) > 0) --}}
                <div class="col-12 align-items-left">
                    <div class="my-shortlist">
                        <h3>My Shortlist</h3>
                        {{-- @php

                            if (str_contains($backToListing, 'view=')) {
                                $finalUrl = preg_replace('/view=[^&]*/', 'view=' . $viewType, $backToListing);
                            } else {
                                // If view param not present, append it properly
                                $separator = str_contains($backToListing, '?') ? '&' : '?';
                                $finalUrl = $backToListing . $separator . 'view=' . $viewType;
                            }

                        @endphp --}}
                        <button class="back_to_list_btn">
                            
                            <a type="submit" href="{{route('public.web.escort.listing')}}" data-toggle="tooltip">
                               <svg width="25px" height="25px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#ffffff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> <g opacity="0.4"> <path d="M9.00039 15.3802H13.9204C15.6204 15.3802 17.0004 14.0002 17.0004 12.3002C17.0004 10.6002 15.6204 9.22021 13.9204 9.22021H7.15039" stroke="#ffffff" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path> <path d="M8.57 10.7701L7 9.19012L8.57 7.62012" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path> </g> </g></svg>
                
                                <span class="hide-on-sm"> Back To Listings</span>
                            </a>
                        </button>
                    </div>
                </div>
            </div>
            @if (count($escorts) <= 0)
                <div class="no--listing">
                    <div class="no-listing-icon">
                        <img src="{{ asset('assets/app/img/no-results.png') }}" alt="">
                    </div>

                    <div class="no-listing-content">
                        <h3>No Listings Found</h3>
                        <p>
                            We couldn't find any listings matching your search criteria.
                            Try adjusting your filters or search options.
                        </p>                            
                    </div>
                </div>
            @endif

            <div class="modal defult-modal" id="forhelp">
                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                    <div class="modal-content rounded-0">
                        <!-- Modal body -->
                        <div class="modal-body p-0">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <img src="{{ asset('assets/app/img/newcross.png') }}" class=" ">
                            </button>
                            <h3><img src="{{ asset('assets/app/img/help.png') }}" class="custompopicon">Help</h3>
                            <div class="modal-sec help--filter">
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active show" data-toggle="tab" href="#tabs-1" role="tab"
                                            aria-selected="true">Search Filters</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#tabs-2" role="tab"
                                            aria-selected="false">Search Field</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#tabs-3" role="tab"
                                            aria-selected="false">Shortlist</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#tabs-4" role="tab"
                                            aria-selected="false">Service Tags</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#tabs-5" role="tab"
                                            aria-selected="false">Verification</a>
                                    </li>
                                </ul>
                                <!-- Tab panes -->
                                <div class="tab-content">
                                    <div class="tab-pane p-3 active show" id="tabs-1" role="tabpanel">
                                        <p>Your Geolocation will automatically determine your Location and list Profiles
                                            according to that Location. You can:</p>
                                        <ol class="pl-3">
                                            <li>Filter the search criteria by selecting your preferred filter and then
                                                selecting the refresh button ‘Apply Filters’.</li>
                                            <li>Change your Location by selecting your preferred city.</li>
                                            <li>Change the number of listings displayed by changing the ‘Displayed item’
                                                filter to your
                                                preferred value.</li>
                                        </ol>
                                    </div>
                                    <div class="tab-pane p-3" id="tabs-2" role="tabpanel">
                                        <ol class="pl-3">
                                            <li>You can undertake a search for an Escort within your Location, which is the
                                                default, or Australia wide
                                                by selecting ‘Australia’.</li>
                                            <li>Searching by the Member ID is the most efficient way to find the Escort you
                                                are looking for. </li>
                                        </ol>
                                    </div>
                                    <div class="tab-pane p-3" id="tabs-3" role="tabpanel">
                                        <p>The Shortlist feature will only remain current for the session. You can:</p>
                                        <ol class="pl-3">
                                            <li>Add or remove Profiles by clicking the Short List button displayed on the
                                                Profile.</li>
                                            <li>To view your Shortlist, click the List tally that is located in the Search
                                                Filters panel.</li>
                                            <li>To clear the Shortlist, click the ‘Clear Shortlist’ button in the Search
                                                Filters panel.</li>
                                        </ol>
                                    </div>
                                    <div class="tab-pane p-3" id="tabs-4" role="tabpanel">
                                        <ol class="pl-3">
                                            <li>Your selected Service Tags will be listed below the Service Tag selection
                                                list in the panel.</li>
                                            <li>You can remove any Service Tag you selected by clicking the ‘X’ located on
                                                the tag, or all of
                                                the Service Tags you selected by clicking the ‘Clear Tags’ link in the
                                                panel.</li>
                                        </ol>
                                    </div>
                                    <div class="tab-pane p-3" id="tabs-5" role="tabpanel">
                                        <ol class="pl-3">
                                            <li class="help_icons"> <div><span><img src="{{ asset('assets/app/img/verify/verified_icon_dark.png') }}"  alt="verified icon" /></span>  Media has been verified by E4U. </div></li>
                                            <li class="help_icons"> <div><span><img src="{{ asset('assets/app/img/verify/e4u_pending-icon.png') }}"  alt="verified icon" /> </span> Media has been submitted for verification and is pending. </div></li>
                                            <li class="help_icons"> <div><span><img src="{{ asset('assets/app/img/verify/unverified_icon_dark.png') }}"  alt="verified icon" /> </span> Media have not been submitted for verification, or has been rejected.  </div></li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        <div id="grid-template" class="text-center"></div>
        <!--5 items column start here -->
        <div class="wislist-filster" style="display: none;">
            <div class="my-wishlist px-0 px-lg-4 mx-0 mx-lg-2" style="display: block;">
                <div class="ec_card_conatiner">

                </div>
            </div>

        </div>

        <div class="otherliste" style="display: none;">

            <div class="space_between_row" style="display:{{ $viewType == 'grid' ? 'block' : 'none' }}">

                <div class="ec_card_conatiner">
                    @foreach ($escorts as $escort)
                        <?php $pName[] = explode(' ', $escort->name); ?>

                        @include('web.myShortlist.grid')
                    @endforeach
                </div>
            </div>
        </div>
        
        <div class="grid list-view" style="display: none;">

            @foreach ($escorts as $escort)
                <?php $pName[] = explode(' ', $escort->name); ?>
                @include('web.myShortlist.gridlist')
            @endforeach

            {{-- @foreach ($escorts as $plan_type => $members)
            @switch($plan_type)
            @case(1)
            <div class="platinum-sec">
            <div class="text">5 Listings</div> 
                @foreach ($members as $escort)
                @include('web.partials.list.platinum')
                @endforeach
            </div>
                @break
                @case(2)
                <div class="platinum-sec">
            <div class="text gold">5 Listings</div> 
                @foreach ($members as $escort)
                @include('web.partials.list.gold')
                @endforeach
            </div>
            @break
            @case(3)
            <div class="listview_each_section_border_btm silver_card">
                <div class="row  mx-md-n2">
                    @foreach ($members as $escort)
                    @include('web.partials.list.silver')
                    @endforeach
                </div>
            </div>
            @break
            @case(4)
            <div class="manage_listview_margin_siliver_section free_card">
                <div class="row">
                    @foreach ($members as $escort)
                    @include('web.partials.list.free')
                    @endforeach
                </div>
            </div>
            @default
            @endswitch
            @endforeach --}}
        </div>
        </div>
        </div>
        {{--
    <div>{!! $escorts->links() !!}</div>
    --}}
        </div>
        </div>
    </section>
    <!-- ================       service provider end here        ========================= -->
    <!-- ==============        pagination start here            ====================-->
    <!-- <section class="padding_ninty_btm_ninty_px">
        <div class="container">
            <div class="space_between_row">
                <nav aria-label="Page navigation example">
                    <ul class="pagination justify-content-center">
                        <li class="page-item change_pagination_style">
                            <a class="page-link" href="#" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                            <span class="sr-only">Previous</span>
                            </a>
                        </li>
                        <li class="page-item change_pagination_style"><a class="page-link" href="#">1</a></li>
                        <li class="page-item change_pagination_style"><a class="page-link" href="#">2</a></li>
                        <li class="page-item change_pagination_style"><a class="page-link" href="#">3</a></li>
                        <li class="page-item change_pagination_style">
                            <a class="page-link" href="#" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                            <span class="sr-only">Next</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </section> -->
    <!-- <div class="modal show sds" id="add_wishlist" style="display: block;"> -->
    <div class="modal fade upload-modal hh" id="my_legbox" style="display: none">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"> <img
                            src="{{ asset('assets/app/img/my-legbox.png') }}" class="custompopicon"> <span
                            class=" popup_modal_title_new">My Legbox</span></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('assets/app/img/newcross.png') }}"
                                class="img-fluid img_resize_in_smscreen">
                        </span>
                    </button>
                </div>
                <div class="modal-body pb-0">
                    <h1 class="custom_modal_text">
                        <span id="Lname">Please log in or Register to access your Legbox</span>
                    </h1>
                </div>
                <div class="modal-footer pt-0" style="justify-content: center;">
                    <a href="{{ route('viewer.login') }}" type="button" class="btn-cancel-modal"
                        id="loginUrl">Login</a>
                    <a href="{{ route('register') }}" type="button" class="btn-success-modal"
                        id="regUrl" style="width: 26%;">Register</a>
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade upload-modal hh" id="add_wishlist" style="display: none">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        <img src="{{ asset('assets/app/img/my-legbox.png') }}" class="custompopicon"> <span
                            class="model_hd_title">Add To Shortlist</span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                            <img src="{{ asset('assets/app/img/newcross.png') }}"
                                class="img-fluid img_resize_in_smscreen">
                        </span>
                    </button>
                </div>
                <div class="modal-body pb-0">
                    <h1 class="custom_modal_text">
                        <span id="Lname"></span>
                        <span class="class_msg"></span>
                    </h1>
                </div>
                <div class="modal-footer" style="justify-content: center;">
                    <button type="submit" class="btn-success-modal" data-dismiss="modal"
                        id="close">Ok</button>
                </div>
            </div>

        </div>
    </div>





    <div class="modal" id="add_wishlist1" style="display: none">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0">
                <div class="modal-body text-center">
                    <img src="{{ asset('assets/app/img/check-box.png') }}">

                    <form id="modalFORM" action="{{ route('web.show.showAddList') }}">
                        <h3 class="mb-4 mt-5"><span id="Lname"></span> </h3>
                        <button type="submit" class="btn btn-danger" id="close">Close</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="withoutLogin" style="display: none">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-0">
                <div class="modal-body text-center">
                    <img src="{{ asset('assets/app/img/check-box.png') }}">
                    <h3 class="mb-4 mt-5"><span id="string"></span> </h3>
                    <form id="modalFORM1" action="{{ route('advertiser.login') }}">
                        <button type="submit">Login</button>
                        <button type="button" data-dismiss="modal">Close</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- =============       pagination end here            ====================-->
@endsection
@push('scripts')
    <script type="text/javascript" src="{{ asset('assets/plugins/toast-plugin/jquery.toast.min.js') }}"></script>
    <script>

    window.authUser = {
        isLoggedIn: {{ auth()->check() ? 'true' : 'false' }},
        auth_user_type: {{ auth()->check() ? auth()->user()->type : 'false' }},
        myLegboxDisabled: {{ auth()->check() && auth()->user()->viewer_settings?->features_enable_my_legbox == 0 ? 'true' : 'false'}},
    };


        $(function() {
            var list = $('.js-dropdown-list');
            var link = $('.js-link');

            link.click(function(e) {
                e.preventDefault();
                list.slideToggle(200);
            });

            list.find('li').click(function() {

                list.find('li').removeClass('active');
                $(this).addClass('active');

                var text = $(this).html();
                var icon = '<i class="fa fa-angle-down"></i>';

                // Add class to the parent A
                link.addClass('selected-item');

                // Put selected text inside the A
                link.html(text + icon);

                list.slideToggle(200);

                if (text === '* Reset') {
                    link.removeClass('selected-item');
                    link.html('Select one option' + icon);
                }
            });
        });
    </script>

    <script>
        /////////////click event ///////////////
        $(document).ready(function() {
            $('body').on('click', '.akh1', function() {
                var id = $(this).attr('id');
                var val = $(this).data('val');
                var name = $(this).data('sname');
                $('#hideenclassOne_' + val).remove();

                $("#service_id_one").append("<option id='" + name + "' value='" + val + "'>" + name +
                    "</option>");
                console.log("click " + name);
            });
        });
        $(document).ready(function() {
            $('body').on('click', '.akh2', function() {
                var id = $(this).attr('id');
                var val = $(this).data('val');
                var name = $(this).data('sname');
                $('#hideenclassTwo_' + val).remove();

                $("#service_id_two").append("<option id='" + name + "' value='" + val + "'>" + name +
                    "</option>");
                console.log("click " + name);
            });
        });
        $(document).ready(function() {
            $('body').on('click', '.akh3', function() {
                var id = $(this).attr('id');
                var val = $(this).data('val');
                var name = $(this).data('sname');
                $('#hideenclassThree_' + val).remove();

                $("#service_id_three").append("<option id='" + name + "' value='" + val + "'>" + name +
                    "</option>");
                console.log("click " + name);
            });
        });
        ///////////////clear reset ////////////////////  
        $('#resetAll').click(function() {
            $("#selectedService li").remove();
            $("ul input").remove();
        });

        /////////////Change event///////////////////  

        $('body').on('change', '#service_id_one', function() {
            var selectedIdOne = $('#service_id_one').val();
            var getNameOne = $(this).children(":selected").attr("id");
            if (selectedIdOne) {
                $("#selectedService").append(" <li class='seleceted_service_text_and_icon' id='hideenclassOne_" +
                    selectedIdOne + "'><p>" + getNameOne +
                    "</p><i class='fa fa-times-circle-o akh1' data-sname='" + getNameOne + "' data-val=" +
                    selectedIdOne + " aria-hidden='true' id='id_" + selectedIdOne +
                    "'></i> <input type='hidden' name='services[]' value='" + selectedIdOne + "'></li> ");
                $("#service_id_one option[value=" + selectedIdOne + "]").attr('disabled', 'disabled');
                $("#service_id_one option[value=" + selectedIdOne + "]").remove();

                console.log('serviceOne=' + getNameOne);
            }
        });
        $('body').on('change', '#service_id_two', function() {
            $("#selectedService").show();
            var selectedIdOne = $('#service_id_two').val();
            var getNameOne = $(this).children(":selected").attr("id");
            if (selectedIdOne) {
                $("#selectedService").append(" <li class='seleceted_service_text_and_icon' id='hideenclassTwo_" +
                    selectedIdOne + "'><p>" + getNameOne +
                    "</p><i class='fa fa-times-circle-o akh2' data-sname='" + getNameOne + "' data-val=" +
                    selectedIdOne + " aria-hidden='true' id='id_" + selectedIdOne +
                    "'></i><input type='hidden' name='services[]' value='" + selectedIdOne + "'> </li> ");
                $("#service_id_two option[value=" + selectedIdOne + "]").attr('disabled', 'disabled');
                $("#service_id_two option[value=" + selectedIdOne + "]").remove();

                console.log('service_two=' + getNameOne);
            }
        });
        $('body').on('change', '#service_id_three', function() {
            var selectedIdOne = $('#service_id_three').val();
            var getNameOne = $(this).children(":selected").attr("id");
            if (selectedIdOne) {
                $("#selectedService").append(" <li class='seleceted_service_text_and_icon' id='hideenclassThree_" +
                    selectedIdOne + "'><p>" + getNameOne +
                    "</p><i class='fa fa-times-circle-o akh3' data-sname='" + getNameOne + "' data-val=" +
                    selectedIdOne + " aria-hidden='true' id='id_" + selectedIdOne +
                    "'></i><input type='hidden' name='services[]' value='" + selectedIdOne + "'> </li> ");
                $("#service_id_three option[value=" + selectedIdOne + "]").attr('disabled', 'disabled');
                $("#service_id_three option[value=" + selectedIdOne + "]").remove();

                console.log('service_three=' + getNameOne);
            }
        });
        ///////////////end event change //////////////////  
        $('body').on('change', '#service_id_two', function() {
            var selectedIdTwo = $('#service_id_two').val();
            var getNameTwo = $(this).children(":selected").attr("id");
            if (selectedIdTwo) {
                $("#selected_service_two").append(" <li id=" + selectedIdTwo +
                    "><div class='my_service_anal hideenclassTwo" + selectedIdTwo +
                    "'><span class='dollar-sign'>" + getNameTwo +
                    "</span><input type='number' class='dollar-before input_border' name='price[]' placeholder='' min='0' oninput='this.value = Math.abs(this.value)'><input type='hidden' name='service_id[]' value=" +
                    selectedIdTwo + " placeholder=''><span><i class='fas fa-times-circle' id='id_" +
                    selectedIdTwo + "' value=" + selectedIdTwo + "></i></span></div></li> ");
                $("#service_id_two option[value=" + selectedIdTwo + "]").attr('disabled', 'disabled');
                console.log('change=' + selectedIdTwo);
            }
        });

        $('body').on('change', '#service_id_three', function() {
            var selectedIdThree = $('#service_id_three').val();
            var getNameThree = $(this).children(":selected").attr("id");
            if (selectedIdThree) {
                $("#selected_service_three").append(" <li id=" + selectedIdThree +
                    "><div class='my_service_anal hideenclassThree" + selectedIdThree +
                    "'><span class='dollar-sign'>" + getNameThree +
                    "</span><input type='number' class='dollar-before  input_border' name='price[]' placeholder='' min='0' oninput='this.value = Math.abs(this.value)'><input type='hidden' name='service_id[]' value=" +
                    selectedIdThree + " placeholder=''><span><i class='fas fa-times-circle' id='id_" +
                    selectedIdThree + "' value=" + selectedIdThree + "></i></span></div></li> ");
                $("#service_id_three option[value=" + selectedIdThree + "]").attr('disabled', 'disabled');
                console.log('change=' + selectedIdThree);
            }
        });

        $(document).on('click', '.shortlist', function() {
            var name = $(this).attr('data-name');
            var Eid = $(this).attr('data-escortId');
            var Uid = $(this).attr('data-userId');
            var url = "{{ route('web.save.addtocart', ':id') }}";
            url = url.replace(':id', Eid);

            console.log(Uid);
            // if(Uid != "NA") {
            $.ajax({
                method: "POST",
                // url: "{{ route('web.save.shortlist') }}",
                url: url,
                data: {
                    escortId: Eid,
                    userId: Uid
                },
                headers: {
                    'X-CSRF-TOKEN': $('input[name="_token"]').val()
                },
                //headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                success: function(data) {
                    console.log("count = " + data.count_session);
                    console.log(data);
                    if (data.error == 1) {

                        //$('#Lname').text(name + ' has been added to your Shortlist');
                        $('.class_msg').text(name + ' has been added to your Shortlist');
                        $('#add_wishlist').modal('show');
                        $('.myescort_' + Eid).html(
                            `<img class="listiconprofilelistview" src="{{ asset('assets/app/img/filter_btn.svg') }}"> Remove from Shortlist`
                            );
                        $('#session_count').text(data.count_session);

                    } else {

                        $.ajax({
                            method: "POST",
                            url: "{{ route('web.remove.shortlist') }}",
                            data: {
                                escortId: Eid,
                                userId: Uid
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('input[name="_token"]').val()
                            },
                            //headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                            success: function(data) {
                                console.log(data);
                                if (data.error == 1) {
                                    //$('#Lname').text(name +' has been removed from your Shortlist');
                                    $('.class_msg').text(name +
                                        ' has been remove from your Shortlist');
                                    $('#add_wishlist').modal('show');
                                    $('.myescort_' + Eid).html(
                                        `<img class="listiconprofilelistview" src="{{ asset('assets/app/img/filter_btn.svg') }}"> Add to Shortlist`
                                        )
                                    $('#session_count').text(data.count_session);
                                    //location.reload();
                                }

                            }
                        });

                    }
                }
            });



        });
        $(document).on('click', '.removeshortlist', function() {
            var name = $(this).attr('data-name');
            var Eid = $(this).attr('data-escortId');
            var Uid = $(this).attr('data-userId');
            console.log(name);
            $.ajax({
                method: "POST",
                url: "{{ route('web.remove.shortlist') }}",
                data: {
                    escortId: Eid,
                    userId: Uid
                },
                headers: {
                    'X-CSRF-TOKEN': $('input[name="_token"]').val()
                },
                //headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                success: function(data) {
                    console.log(data);
                    if (data.error == 1) {

                        $('#add_wishlist').modal('show');
                        $('.model_hd_title').html('Remove from Shortlist');
                        $('.class_msg').text(name + ' has been remove from your Shortlist');
                        $('.myescort_' + Eid).text('Add to Shortlist');
                        $('#session_count').text(data.count_session);
                        $("#close").click(function() {
                            location.reload();
                        });
                        //location.reload();
                    }


                }
            });
        });
        $(document).on('click', '.add_to_favrate', function() {


            if (window.authUser.myLegboxDisabled && window.authUser.auth_user_type=='0') {
                swal_error_warning('My Legbox','Please note you have disabled this feature. <br> To access this feature, go to your setting in My Account.');
                return false;
            }


            var Eid = $(this).attr('data-escortId');
            var Uid = $(this).attr('data-userId');
            var cidcl = $(this).attr('class');
            var cid = cidcl.split(' ');
            if (cid[1] == 'fill') {
                $(this).removeClass('fill');
                $(this).addClass('null');
                $('#legboxId_' + Eid).html(
                    "<i class='fa fa-heart' style='color: #ff3c5f;' title='Remove from legbox' aria-hidden='true'></i>"
                    );
                var url = "{{ route('user.save.legbox', ':id') }} ";
                url = url.replace(':id', Eid);
                $('.class_msg').text(name + 'Added to your Legbox');
                $('#add_wishlist').modal('show');
                $.ajax({
                    type: "post",
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        console.log(data);

                    }
                });
                console.log("fill");
            } else if (cid[1] == 'null') {
                $(this).removeClass('null');
                $(this).addClass('fill');
                $('#legboxId_' + Eid).html(
                "<i class='fa fa-heart-o' title='Add to legbox' aria-hidden='true'></i>");
                var url = "{{ route('user.delete.legbox', ':id') }} ";
                url = url.replace(':id', Eid);
                $('.class_msg').text(name + ' Remove from Legbox ');
                $('#add_wishlist').modal('show');
                $.ajax({
                    type: "post",
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        console.log(data);

                    }
                });
                console.log("null");
            } else {
                $('#my_legbox').modal('show');
                var loginurl = "{{ route('viewer.login', ':id') }}";
                var regurl = "{{ route('register', ':id') }}";
                loginurl = loginurl.replace(':id', 'legboxId=' + Eid)
                regurl = regurl.replace(':id', 'legboxId=' + Eid)
                $('#loginUrl').attr('href', loginurl)
                $('#regUrl').attr('href', regurl)
            }



            console.log(cid[1] + "-" + Eid);
            console.log(cidcl);

        });

        navigator.geolocation.getCurrentPosition(async function(position) {
            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;

            let currentHref = document.querySelector(".clear_shortlist_class");
            const url = new URL(currentHref.href);
            url.searchParams.set("lat", latitude);
            url.searchParams.set("lng", longitude);

            console.log(url.toString(), ' hello shortlist url');
            document.querySelector(".clear_shortlist_class").setAttribute("href", url.toString());
        });

        $(document).ready(function() {
            $('input[name="locationByRadio"]').on('change', function() {
                let selectedLocation = {};
                selectedLocation.location = $(this).attr('id'); // "yourLocation" or "australia"

                //console.log(selectedLocation.location, ' out if')
                if (selectedLocation.location == 'yourLocation') {

                    navigator.geolocation.getCurrentPosition(async function(position) {
                        const latitude = position.coords.latitude;
                        const longitude = position.coords.longitude;
                        selectedLocation.lat = latitude;
                        selectedLocation.lng = longitude;

                        console.log(longitude, latitude, ' jitendera')
                        sendLocationData(selectedLocation);

                    });

                } else {
                    selectedLocation.lat = '';
                    selectedLocation.lng = '';
                    sendLocationData(selectedLocation);
                }


            });

            function sendLocationData(data) {
                $.ajax({
                    url: '{{ route('location.filter') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        data: data
                    },
                    success: function(response) {
                        if (response.status) {
                            window.location.href = response.location;
                        }
                        console.log('Location filter updated:', response);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error in location filter:', error);
                    }
                });
            }
        });
    </script>

    <script>
        let viewType = localStorage.getItem('profileViewType') || 'grid';

        // Update click handlers to use the new functions
        $('#grid-modal').on('click', function() {
            showGridView();
        });
        $('#grid-list').on('click', function() {
            showListView();
        });

        if (viewType === 'grid') {
            showGridView();
        } else {
            showListView();
        }

        function showGridView() {
            localStorage.setItem('profileViewType', 'grid');
            $('.preChanges').html('<h3>Escorts Grid View</h3>');
            var val = $('#grid-modal').attr('class');
            $('.otherliste').css('display', 'block');
            $('.list-view').css('display', 'none');
            if (val != "active") {
                $('.grid').hide();
                $('.my-wishlist').hide();
                $('#grid-template').html(
                    '<div class="spinner-border text-secondary" style="width: 6rem; height: 6rem;" role="status"><span class="sr-only">Loading...</span></div>'
                    );

                setTimeout(function() {
                    $('.spinner-border').css('display', 'none');
                    $('.my-wishlist').css('display', 'none');
                    $('.space_between_row').show();
                    $('#grid-modal').addClass('active');
                    $('#grid-list').removeClass('active');
                    $(".otherliste").show();
                }, 1000);
            }
        }

        function showListView() {
            localStorage.setItem('profileViewType', 'list');
            $('.preChanges').html('<h3>Escorts List View</h3>');
            var grid = $('#grid-list').attr('class');
            $('.otherliste').css('display', 'none');
            $('.list-view').css('display', 'block');
            if (grid != "active") {
                console.log(grid);
                $('.space_between_row').hide();
                $('.my-wishlist').hide();
                $('#grid-template').html(
                    '<div class="spinner-border text-secondary" style="width: 6rem; height: 6rem;" role="status"><span class="sr-only">Loading...</span></div>'
                    );

                setTimeout(function() {
                    $('.spinner-border').css('display', 'none');
                    $('.my-wishlist').css('display', 'none');
                    $('#grid-list').addClass('active');
                    $('#grid-modal').removeClass('active');
                    $('.grid').show();
                }, 1000);
            }
        }
    </script>



    <script>
      document.addEventListener("DOMContentLoaded", function () {

            // Restore after refresh
            let opened = sessionStorage.getItem("accordionOpen");
            if (opened === "collapseSearch") {
                document.getElementById("collapseSearch").classList.add("show");
            }

            // When user clicks the accordion
            document.querySelector('[data-target="#collapseSearch"]').addEventListener("click", function () {

                let isOpen = document.getElementById("collapseSearch").classList.contains("show");

                if (!isOpen) {
                    sessionStorage.setItem("accordionOpen", "collapseSearch");
                } else {
                    sessionStorage.removeItem("accordionOpen");
                }
            });

        });

        
        $('.btn-search').on('click', function(){
            $('.btn-search i').toggleClass('rotate-180');
        })


        $(document).on('click', '.log_social_media', function () {

            let profile_id = "{{ $escort->id ?? ''}}";  
            let social_link = $(this).attr('href');   
            console.log('profile_id', profile_id);
            console.log('visitorUuid', visitorUuid);
            console.log('href=======>',$(this).attr('href'));

            $.ajax({
                url: "{{ route('web.make-social-media-log') }}",
                type: "POST",
                data: {
                    profile_id: profile_id,
                    type:'escort',
                    social_link:social_link,
                    visitorUuid: visitorUuid,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    // console.log('Log generated successfully:', response);
                },
                error: function (xhr) {
                    console.log('Error generating log:', xhr.responseText);
                }
            });



        });


        let visitorUuid = localStorage.getItem('visitor_uuid');

        if (!visitorUuid) {
            visitorUuid = crypto.randomUUID();
            localStorage.setItem('visitor_uuid', visitorUuid);
        }



        $(document).on('click', '#clear_all_escort_list', function() {
            $.ajax({
                method: 'GET',
                url: "{{ route('web.public.shortlist.clear') }}",
                beforeSend: function() {
                    $('#page_loader').show();
                },
                success: function(response) {
                    if (response.status === true) {
                        response.data.forEach(function(val) {
                            $(`#escort_${val}`).html('Add to Shortlist');
                        });

                        $('#session_count').html(0);
                        window.location.href = "{{ route('public.web.escort.listing') }}";
                    }
                },
                error: function(xhr, status) {
                    if (status === 'abort') {
                        return;
                    }
                },
                complete: function() {
                    $('#page_loader').hide();
                }
            });
        });

    </script>
@endpush

<!-- Topbar -->
                <nav class="db-custom-topbar navbar justify-navbar navbar-expand navbar-light bg-white topbar mb-4 shadow-sm pl-3 pl-lg-4 pr-3 pr-lg-4 ">

                    
                    {{-- logged in user data --}}
                    <div class="topbar-logged-in-user-data d-flex">
                       <!-- Sidebar Toggle (Topbar) -->
                        <button id="sidebarToggleTop">
                            <i class="fa fa-bars"></i>
                        </button>
                        <div class="d-user-info">
                            <div class="common_top_menu">
                                <span>
                                    <b>Welcome back :  </b><span class="user-values">{{auth()->user()->business_name}}</span>  
                                </span>
                                
                                <span>
                                    <span class="separator">|</span>
                                    <b>Membership ID :  </b><span class="user-values">{{auth()->user()->member_id}}</span>
                                </span>

                                <span>
                                    <b>Home State :  </b>
                                    <span class="user-values">{{auth()->user()->home_state  }} </span>
                                </span>
                                
                                <span>
                                    <span class="separator">|</span>
                                    <b>Total Advertisers :  </b><span class="user-values">{{getAgentTotalAdvertisers()}} </span>
                                </span>

                            </div>
                        </div>
                    
                    </div>
                    {{-- end --}}
                    <!-- Topbar Search -->
                    {{-- <form
                        class="d-none d-sm-inline-block form-inline mr-auto my-2 my-md-0 mw-100 navbar-search custom-nav-search">
                        <div class="input-group dk-border-radius">
                            <div class="input-group-append">
                                <button class="btn" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                            <input type="text" class="form-control border-0 small" placeholder="Enter keywords..."
                                aria-label="Search" aria-describedby="basic-addon2">

                        </div>
                    </form> --}}

                    <!-- Topbar Navbar -->
                    <div class="navbar-nav">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->

                        <form  class="form-inline form-inline-custom navbar-search custom-nav-search d-none" style="width: 23rem;">
                            <div class="input-group dk-border-radius">
                                <div class="input-group-append">
                                    <button class="btn" type="button">
                                        <i class="fas fa-search fa-sm"></i>
                                    </button>
                                </div>
                                <input type="text" class="form-control border-0 small" placeholder="Enter keywords..."
                                    aria-label="Search" aria-describedby="basic-addon2">

                            </div>
                        </form>

                              
                

                        <li class="nav-item dropdown no-arrow d-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>
                        

                        <!-- Messages btn -->
                        <li class="nav-item messages_btn">
                            <a class="nav-link" href="{{ route('agent.agent-messages') }}" role="button">
                                <span>
                                    <svg width="22px" height="22px" viewBox="0 0 24 24" id="Layer_1" data-name="Layer 1"
                                        xmlns="http://www.w3.org/2000/svg" fill="#fff" stroke="#fff">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <defs>
                                                <style>
                                                    .cls-1 {
                                                        fill: none;
                                                        stroke: #fff;
                                                        stroke-miterlimit: 10;
                                                        stroke-width: 1.91px;
                                                    }
                                                </style>
                                            </defs>
                                            <path class="cls-1"
                                                d="M18.68,8.16V15.8a2.86,2.86,0,0,1-2.86,2.86H13.91v2.86L8.18,18.66H4.36A2.86,2.86,0,0,1,1.5,15.8V8.16A2.86,2.86,0,0,1,4.36,5.3H15.82A2.86,2.86,0,0,1,18.68,8.16Z">
                                            </path>
                                            <path class="cls-1"
                                                d="M18.68,14.84h1A2.86,2.86,0,0,0,22.5,12V4.34a2.86,2.86,0,0,0-2.86-2.86H8.18A2.86,2.86,0,0,0,5.32,4.34v1">
                                            </path>
                                            <line class="cls-1" x1="5.32" y1="11.98" x2="7.23" y2="11.98"></line>
                                            <line class="cls-1" x1="9.14" y1="11.98" x2="11.05" y2="11.98"></line>
                                            <line class="cls-1" x1="12.95" y1="11.98" x2="14.86" y2="11.98"></line>
                                        </g>
                                    </svg> <p>Messages</p>
                                </span>
                            </a>
                        </li>
                        <!--- End --->
                        @php
                        $backToOpc = false;
                        if(session()->has('parent_operator_id') && session('parent_operator_id') > 0){
                            $backToOpc = true;
                        }
                        @endphp
                                      
                    @if(session()->has('parent_user_id') && session('switch_for') == 'admin_to_any' && session('is_impersonated') === true && (!$backToOpc))
                     <li class="nav-item dropdown no-arrow esc-tooltip-wrap">  
                        <span class="esc-tooltip esc-tooltip-support">Switch back to your account</span>   
                        <a class="nav-link" href="{{ route('admin.back-to-parent') }}" title="">
                            <span class="switch-profile">
                                <img src="{{ asset('assets/dashboard/img/switch.png') }}" alt="Switch back to your account"/>
                            </span>
                        </a>
                    </li>
                    @elseif($backToOpc)

                    <li class="nav-item dropdown no-arrow esc-tooltip-wrap">  
                        <span class="esc-tooltip esc-tooltip-support">Switch back to your account</span>   
                        <a class="nav-link" href="{{ route('back.agent.to.operator') }}" title="">
                            <span class="switch-profile">
                                <img src="{{ asset('assets/dashboard/img/switch.png') }}" alt="Switch back to your account"/>
                            </span>
                        </a>
                    </li>

                    @endif

                    {{-- @if(session()->has('parent_operator_id') && session('switch_for') == 'operato_to_agent' && session('is_impersonated') === true)
                     <li class="nav-item dropdown no-arrow esc-tooltip-wrap">  
                        <span class="esc-tooltip esc-tooltip-support">Switch back to your account</span>   
                        <a class="nav-link" href="{{ route('back.agent.to.operator') }}" title="">
                            <span class="switch-profile">
                                <img src="{{ asset('assets/dashboard/img/switch.png') }}" alt="Switch back to your account"/>
                            </span>
                        </a>
                    </li>
                    @endif --}}
                         <!-- Nav Item - support tickets -->
                         <li class="nav-item dropdown no-arrow esc-tooltip-wrap">                          
                                <span class="esc-tooltip esc-tooltip-support">Support Tickets</span>
                            <a class="nav-link dropdown-toggle support_notify_bell" href="#" id="ticketNotificationDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="top-icon-bg fas fa-ticket-alt fa-fw"></i>
                            </a>
                            
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                    aria-labelledby="ticketNotificationDropdown">
                                    <h6 class="dropdown-header">Support Ticket Alert</h6>
                                    <div class="support_notify_html">

                                       <div class="text-center">No new notification</div>

                                    </div>
                            </div>

                        </li>

                        <li class="nav-item dropdown no-arrow esc-tooltip-wrap">
                             <span class="esc-tooltip esc-tooltip-support">Alert Centre</span>
                            <a class="nav-link dropdown-toggle alert_notify_bell" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="top-icon-bg fas fa-bell fa-fw"></i>
                            </a>
                          

                                <div class="dropdown-list  dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                    aria-labelledby="alertsDropdown">
                                    <h6 class="dropdown-header">Alerts Center</h6>
                                    <div class="alert_notify_html">

                                       <div class="text-center">No new notification</div>

                                    </div>
                                </div>
                        </li>



                        <!--- Latest Notification -->
                        
                  {{--       <li class="nav-item dropdown no-arrow esc-tooltip-wrap">
    <span class="esc-tooltip esc-tooltip-support">Alert Centre</span>
    <a class="nav-link dropdown-toggle alert_notify_bell" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="top-icon-bg fas fa-bell fa-fw"></i>
        <span class="badge badge-danger badge-counter">2</span>
    </a>

    <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
        <!-- HEADER + CLEAR LIST BUTTON -->
        <div class="dropdown-header d-flex justify-content-between align-items-center">
            <span>Alert Centre - Notifications</span>
            <a href="javascript:void(0)" class="text-white small font-weight-bold clear_list_btn">Clear List</a>
        </div>

        <!-- CURRENT NOTIFICATIONS (By default sirf yahi dikhenge) -->
        <div class="alert_notify_html">
            <span class="dropdown-item d-flex align-items-center alert_notify_li" id="123">
                <div class="mr-3">
                    <div class="icon-circle bg-success">
                        <i class="fas fa-exclamation-triangle text-white"></i>
                    </div>
                </div>
                <div>
                    <div class="small text-gray-800">January 19, 2026</div>
                    A request to appoint an Agent in your Territory remains outstanding. Please visit
                    <a href="http://e4udev2.perth-cake1.powerwebhosting.com.au/agent-dashboard/Advertisers/new-requests">New Requests</a> to acknowledge.
                </div>
            </span>

            <span class="dropdown-item d-flex align-items-center alert_notify_li" id="119">
                <div class="mr-3">
                    <div class="icon-circle bg-success">
                        <i class="fas fa-exclamation-triangle text-white"></i>
                    </div>
                </div>
                <div>
                    <div class="small text-gray-800">January 14, 2026</div>
                    A request to appoint an Agent in your Territory remains outstanding. Please visit
                    <a href="http://e4udev2.perth-cake1.powerwebhosting.com.au/agent-dashboard/Advertisers/new-requests">New Requests</a> to acknowledge.
                </div>
            </span>
        </div>

        <!-- EMPTY STATE MESSAGE (Jab koi current notification na ho tab dikhayein) -->
        <div class="d-none text-center py-4 px-3 small text-gray-600 empty_alerts_msg">
            You have no current Notifications.
        </div>

        <!-- CURRENT LIST PAGINATION (Sirf jab current count > 5 ho tab show karein) -->
        <div class="d-none justify-content-between align-items-center px-3 py-1 small border-top bg-white current_pagination">
            <a href="javascript:void(0)" class="text-primary curr-prev">Previous</a>
            <a href="javascript:void(0)" class="text-primary curr-next">Next</a>
        </div>

        <!-- SHOW ALL ALERTS LINK -->
        <a class="dropdown-item text-center small text-gray-800 border-top show_all_alerts" href="javascript:void(0)">
            Show All Alerts
        </a>

        <!-- HISTORICAL SECTION (By default hidden - sirf "Show All Alerts" click par khulega) -->
        <div id="historicalSection" class="historical_section d-none">
            <hr class="my-0 border-secondary">
            <div class="small font-weight-bold text-gray-700 px-3 py-1 bg-gray-200">
                Historical Notifications
            </div>

            <div class="historical_alerts_html bg-light">
                <span class="dropdown-item d-flex align-items-center bg-light">
                    <div class="mr-3">
                        <div class="icon-circle bg-secondary">
                            <i class="fas fa-info-circle text-white"></i>
                        </div>
                    </div>
                    <div>
                        <div class="small text-gray-600">January 10, 2026</div>
                        Your Monthly Report for December is ready for your checking.
                    </div>
                </span>

                <span class="dropdown-item d-flex align-items-center bg-light">
                    <div class="mr-3">
                        <div class="icon-circle bg-secondary">
                            <i class="fas fa-key text-white"></i>
                        </div>
                    </div>
                    <div>
                        <div class="small text-gray-600">January 05, 2026</div>
                        Your Password is about to expire. Click here to renew your Password.
                    </div>
                </span>

                <span class="dropdown-item d-flex align-items-center bg-light">
                    <div class="mr-3">
                        <div class="icon-circle bg-secondary">
                            <i class="fas fa-database text-white"></i>
                        </div>
                    </div>
                    <div>
                        <div class="small text-gray-600">January 02, 2026</div>
                        Your Massage Centre database has been updated.
                    </div>
                </span>
            </div>

            <!-- NAVIGATION BAR (Previous | Close | Next) -->
            <div class="d-flex justify-content-between align-items-center px-3 py-2 small border-top bg-gray-100 historical_nav">
                <a href="javascript:void(0)" class="font-weight-bold text-primary hist-prev">Previous</a>
                <a href="javascript:void(0)" class="font-weight-bold text-danger hist-close">Close</a>
                <a href="javascript:void(0)" class="font-weight-bold text-primary hist-next">Next</a>
            </div>
        </div>
    </div>
</li>  --}}

                        <!---- End Lates Notification --->



                        <div class=" d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <!-- <span class="mr-2 d-none d-lg-inline text-gray-600 small">Douglas McGee</span> -->
                                <img src="{{ asset(auth()->user()->avatar_url)}}" class="img-profile rounded-circle avatarName">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in custom-nav-dropdown"
                                aria-labelledby="userDropdown">
                                <div class="highlight-menu">
                                <a class="dropdown-item menu-profile" href="javascript:void(0);">
                                    <span>{{auth()->user()->business_name }}</span> <br> Member ID : {{auth()->user()->member_id }}
                                    
                                </a>
                                {{-- <a class="dropdown-item" href="#">
                                     <img class="profile_icons" src="{{ asset('assets/dashboard/img/profile-icons/user.png') }}">
                                    User Name : {{auth()->user()->business_name }}
                                </a> --}}
                                </div>  
                                
                                
                                <div class="dropdown-item account-toggle d-flex justify-content-between align-items-center">
                                    <span>
                                        My account
                                    </span>
                                    <i class="fas fa-chevron-down chevron-icon"></i>
                                </div>

                                <div class="collapse" id="accountMenu">          
                                    <a class="dropdown-item" href="{{ route('agent.account.edit') }}">
                                        <img class="profile_icons" src="{{ asset('assets/dashboard/img/profile-icons/edit-account.png') }}">
                                        Edit My Account
                                    </a>
                                    <a class="dropdown-item" href="{{ route('agent.change.password') }}">
                                        <img class="profile_icons" src="{{ asset('assets/dashboard/img/profile-icons/reset-password.png') }}">
                                        Change Password
                                    </a>

                                    
                                    <a class="dropdown-item" href="{{ route('agent.advertiser-list') }}">
                                        <img class="profile_icons" src="{{ asset('assets/dashboard/img/profile-icons/list.png') }}">
                                        List Advertisers
                                    </a>
                                    <a class="dropdown-item" href="{{ route('Fees.monthly-report') }}">
                                    <img class="profile_icons" src="{{ asset('assets/dashboard/img/profile-icons/report.png') }}">
                                        Monthly Report
                                    </a>
                                </div>
                               
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                  <img class="profile_icons" src="{{ asset('assets/dashboard/img/profile-icons/logout.png') }}">
                                    Logout
                                </a>
                            </div>
                        </li>

                        </ul>

                </nav>
                <!-- End of Topbar -->

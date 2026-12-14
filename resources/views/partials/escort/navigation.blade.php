<!-- Topbar -->
<nav
    class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow-sm pl-3 pl-lg-4 pr-3 pr-lg-4 justify-navbar custom-navbar db-custom-topbar">

    {{-- logged in user data --}}
    <div class="topbar-logged-in-user-data d-flex">

        <button id="sidebarToggleTop">
            <i class="fa fa-bars"></i>
        </button>
        
        <div class="d-user-info">
            <div class="escort_header_top_menu">
                <span>
                    <b>Welcome back : </b><span
                        class="user-values">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 12, '..') }}</span>
                </span>
                <span>
                    <span class="separator">|</span> <b>Membership ID : </b><span class="user-values">
                        {{ auth()->user()->member_id }}
                    </span>
                </span>
                <span>
                    <span class="separator">|</span> <b>My Agent : </b>
                    @if (auth()->user()->my_agent)
                        <span class="user-values" title="My Agent ID : {{ auth()->user()->my_agent->member_id }}">
                            {{ \Illuminate\Support\Str::limit(
                                \Illuminate\Support\Str::title(
                                    auth()->user()?->my_agent?->business_name ?? (auth()->user()?->my_agent?->name ?? ''),
                                ),
                                12,
                                '..',
                            ) }}
                        </span>
                    @else
                        <span class="user-values" title="">
                            <a href="{{ url('/escort-dashboard/escort-agency-request') }}" class="request-active">
                                Request one</a>
                        </span>
                    @endif

                </span>

                <span>
                    <b>Home State : </b><span class="user-values resident_home_state">--</span>
                </span>
                <span>
                    <span class="separator">|</span> <b>Current Location : </b><span
                        class="user-values live_current_location">--</span>
                </span>
                <span>
                    <span class="separator">|</span> <b>Location time : </b><span
                        class="user-values live_current_time">00:00 AM</span>
                </span>


            </div>
        </div>

    </div>
    {{-- end --}}

    <!-- Topbar Navbar -->
    <div class="navbar-nav ">
        {{-- Nav Item - Search visible all screen not only xs --}}
        <form class="form-inline navbar-search form-inline-custom d-none" style="width: 14rem;">
            <div class="input-group " style="border: 1px solid #D6D7E3; border-radius: 7px;">
                <div class="input-group-append">
                    <button class="btn" type="button">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                </div>
                <input type="text" class="form-control border-0 small" placeholder="Enter keywords..."
                    aria-label="Search" aria-describedby="basic-addon2">

            </div>
        </form>

        <!-- Messages btn -->
        <li class="nav-item messages_btn">
            <a class="nav-link" href="{{ route('escort.dashboard.agent-messages') }}" role="button">
                <span>
                    <svg width="18px" height="18px" viewBox="0 0 24 24" id="Layer_1" data-name="Layer 1"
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
                    </svg><p>Messages</p>
                </span>
            </a>
        </li>
        <!--- End --->

        <!-- my-wallet btn -->
        <li class="nav-item wallet_btn">
            <a class="nav-link" href="{{ route('escort.my_wallet') }}" role="button">
                <span>
                <svg width="18px" height="18px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path d="M3 6V17C3 18.6569 4.34315 20 6 20H20C20.5523 20 21 19.5523 21 19V16M19 8H5C3.89543 8 3 7.10457 3 6V6C3 4.89543 3.89543 4 5 4H18C18.5523 4 19 4.44772 19 5V8ZM19 8H20C20.5523 8 21 8.44772 21 9V12M21 12H18C16.8954 12 16 12.8954 16 14V14C16 15.1046 16.8954 16 18 16H21M21 12V16" stroke="#28a745" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        </path>
                    </g>
                </svg>   
                        Wallet Bal:  {{ formatCurrency(auth()->user()->wallet->balance) }}
                </span>
            </a>
        </li>
        <!--- End --->

        
            @if (session()->has('parent_user_id') && session('switch_for') == 'admin_to_any' && session('is_impersonated') === true)
            <li class="nav-item dropdown no-arrow esc-tooltip-wrap">
                <span class="esc-tooltip esc-tooltip-support">Switch back to your account</span>
                <a class="nav-link" href="{{ route('admin.back-to-parent') }}" title="">
                    <span class="switch-profile">
                        <img src="{{ asset('assets/dashboard/img/switch.png') }}" alt="Switch back to your account" />
                    </span>
                </a>
            </li>
            @endif
        
        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
        <li class="nav-item dropdown no-arrow d-none">
            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-search fa-fw"></i>
            </a>
            <!-- Dropdown - Messages -->
            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                aria-labelledby="searchDropdown">
                <form class="form-inline mr-auto w-100 navbar-search">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                            aria-label="Search" aria-describedby="basic-addon2">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>

       



        <!-- //////// Notification ///////////// -->
        <li class="nav-item dropdown no-arrow esc-tooltip-wrap">

            @if (session()->has('parent_massage_id') &&
                    session('switch_for') == 'massage_to_massage' &&
                    session('is_impersonated') === true)
                <span class="esc-tooltip esc-tooltip-support">Switch to Parent Account</span>
                <a class="nav-link" href="{{ route('center.back-to-parent') }}">
                    <span class="switch-profile"><img src="{{ asset('assets/dashboard/img/switch.png') }}"
                            alt="switch-profile" /></span>
                </a>
            @endif

            @if (session()->has('parent_agent_id') &&
                    session('switch_for') == 'agent_to_massage' &&
                    session('is_impersonated') === true)
                <span class="esc-tooltip esc-tooltip-support">Switch back to your account</span>
                <a class="nav-link" href="{{ route('agent.back-to-parent') }}" title="">
                    <span class="switch-profile">
                        <img src="{{ asset('assets/dashboard/img/switch.png') }}"
                            alt="Switch back to your account" />

                    </span>
                </a>
            @endif
        </li>

        <li class="nav-item dropdown no-arrow esc-tooltip-wrap">
            <span class="esc-tooltip esc-tooltip-support">Support Tickets</span>
            <a class="nav-link dropdown-toggle support_notify_bell" href="#" id="ticketNotificationDropdown"
                role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                data-toggle="tooltip" title="">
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
            <a class="nav-link dropdown-toggle alert_notify_bell common-tooltip" href="#" id="alertsDropdown"
                role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="top-icon-bg fas fa-bell fa-fw"></i>
                <span class="tooltip-text">Alerts Center</span>
            </a>


            <div class="dropdown-list  dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="alertsDropdown">
                <h6 class="dropdown-header">Alerts Center</h6>
                <div class="alert_notify_html">

                    <div class="text-center">No new notification</div>

                </div>
            </div>
        </li>


        <!-- //////// End Notification ///////////// -->


        <div class=" d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <!-- <span class="mr-2 d-none d-lg-inline text-gray-600 small">Douglas McGee</span> -->
                <img src="{{ asset(auth()->user()->avatar_url) }}" class="img-profile rounded-circle avatarName">

            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in custom-nav-dropdown"
                aria-labelledby="userDropdown">
                <div class="highlight-menu">
                    <a class="dropdown-item menu-profile"
                        href="javascript:void(0)"><span>{{ auth()->user()->name }}</span> <br> Member ID :
                        {{ auth()->user()->member_id }}</a>

                    @if (!auth()->user()->my_agent)
                        <a class="dropdown-item" href="{{ url('/escort-dashboard/escort-agency-request') }}">
                        @else
                            <a class="dropdown-item" href="#">
                    @endif


                    @if (auth()->user()->my_agent)
                        <span class="user-values"
                            title="My Agent : {{ auth()->user()?->my_agent?->business_name ?? (auth()->user()?->my_agent?->name ?? '') }}">
                            My Agent ID : {{ auth()->user()->my_agent->member_id }}</span>
                    @else
                        My Agent : <span class="request-active req"> Request one</span>
                    @endif

                    </a>
                </div>
                <div class="dropdown-item account-toggle d-flex justify-content-between align-items-center">
                    <span>My account
                    </span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </div>

                <div class="collapse" id="accountMenu">
                    <a class="dropdown-item" href="{{ route('escort.account.edit') }}">
                        <img class="profile_icons" src="{{ asset('assets/dashboard/img/profile-icons/user.png') }}">
                        My account
                    </a>
                    <a class="dropdown-item" href="{{ route('escort.change.password') }}">
                        <img class="profile_icons"
                            src="{{ asset('assets/dashboard/img/profile-icons/reset-password.png') }}">
                        Change password
                    </a>
                    <a class="dropdown-item" href="{{ route('escort.profile') }}">
                        <img class="profile_icons"
                            src="{{ asset('assets/dashboard/img/profile-icons/add-user.png') }}">
                        New Profile
                    </a>
                    <a class="dropdown-item" href="{{ url('escort-dashboard/create-tour') }}">
                        <img class="profile_icons" src="{{ asset('assets/dashboard/img/profile-icons/tour.png') }}">
                        New Tour
                    </a>

                    <a class="dropdown-item" href="{{ route('support-ticket.list') }}">
                        <img class="profile_icons"
                            src="{{ asset('assets/dashboard/img/profile-icons/support-ticket.png') }}">
                        Support Ticket
                    </a>
                </div>

                {{-- <div class="dropdown-divider"></div> --}}
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                    <img class="profile_icons" src="{{ asset('assets/dashboard/img/profile-icons/logout.png') }}">
                    Logout
                </a>
            </div>
        </li>

        </ul>

</nav>
<!-- End of Topbar -->

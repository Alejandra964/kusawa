<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->

<head>
    <base href="">
    <meta charset="utf-8" />
    <title>{{ __('messages.page_title_user') }}</title>
    <meta name="description" content="Geoliftec | Dashboard" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Page Vendors Styles(used by this page)-->
    <link href="{{ asset('/assets/plugins/custom/fullcalendar/fullcalendar.bundle.css?v=7.0.5') }}" rel="stylesheet"
        type="text/css" />
    <!--end::Page Vendors Styles-->
    <!--begin::Global Theme Styles(used by all pages)-->
    <link href="{{ asset('/assets/plugins/global/plugins.bundle.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/plugins/custom/prismjs/prismjs.bundle.css?v=7.0.5') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('/assets/css/style.bundle.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
    <!--end::Global Theme Styles-->
    <!--begin::Layout Themes(used by all pages)-->
    <link href="{{ asset('/assets/css/themes/layout/header/base/light.css?v=7.0.5') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('/assets/css/themes/layout/header/menu/light.css?v=7.0.5') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('/assets/css/themes/layout/brand/dark.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/css/themes/layout/aside/dark.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />

    <!--end::Layout Themes-->
    <link rel="shortcut icon" href="{{ asset('/assets/media/logos/geoliftec-title-logo.png') }}" />

    <style>
        .aside {
            background-color: white;
        }

        .aside-menu .menu-nav>.menu-item:not(.menu-item-parent):not(.menu-item-open):not(.menu-item-here):not(.menu-item-active):hover>.menu-heading,
        .aside-menu .menu-nav>.menu-item:not(.menu-item-parent):not(.menu-item-open):not(.menu-item-here):not(.menu-item-active):hover>.menu-link {
            background-color: #8db1cc !important;
        }

        span svg path {
            fill: #6b869b !important;
        }

        .aside-menu .menu-nav>.menu-item .menu-submenu .menu-item:not(.menu-item-parent):not(.menu-item-open):not(.menu-item-here):not(.menu-item-active):hover {
            background-color: #8db1cc !important;
        }

        .aside-menu .menu-nav>.menu-item .menu-submenu .menu-item:not(.menu-item-parent):not(.menu-item-open):not(.menu-item-here):not(.menu-item-active):hover>.menu-heading,
        .aside-menu .menu-nav>.menu-item .menu-submenu .menu-item:not(.menu-item-parent):not(.menu-item-open):not(.menu-item-here):not(.menu-item-active):hover>.menu-link {
            background-color: #8db1cc !important;
        }

        .aside-menu .menu-nav>.menu-item.menu-item-here>.menu-heading,
        .aside-menu .menu-nav>.menu-item.menu-item-here>.menu-link {
            background-color: #8db1cc !important;
        }

        .aside-menu .menu-nav>.menu-item.menu-item-active>.menu-heading .menu-text,
        .aside-menu .menu-nav>.menu-item.menu-item-active>.menu-link .menu-text {
            color: white !important;
        }

        .aside-menu .menu-nav>.menu-item.menu-item-active>.menu-heading .menu-text,
        .aside-menu .menu-nav>.menu-item.menu-item-active>.menu-link .menu-icon {
            color: white !important;
        }

        .aside-menu .menu-nav>.menu-item.menu-item-active>.menu-heading,
        .aside-menu .menu-nav>.menu-item.menu-item-active>.menu-link {
            background-color: #6b869b !important;
            color: white !important;
        }

        .aside-menu .menu-nav>.menu-item.menu-item-open>.menu-link {
            background-color: #3e4e5b !important;
        }

        .aside-menu .menu-nav>.menu-item .menu-submenu .menu-item.menu-item-active>.menu-heading,
        .aside-menu .menu-nav>.menu-item .menu-submenu .menu-item.menu-item-active>.menu-link {
            background-color: #6b869b !important;
        }

        .aside-minimize .brand .brand-logo span {
            display: none;
        }

        .dt-buttons.btn-group.flex-wrap {
            float: right;
            margin-top: 25px;
        }

        #order_datatable_filter {
            display: inline-block;
        }

        .rating-checked {
            color: orange;
        }

        #kt_aside_menu {
            background-image: linear-gradient(rgb(255, 255, 255), rgb(255, 255, 255));
        }


        #kt_brand {
            background-image: linear-gradient(rgb(255, 255, 255), rgb(255, 255, 255));
        }

        .info-table-header.active {
            background-color: #ccc;
        }

        .sec-header {
            background-color: #ffffff;
            box-shadow: 0px 0px 40px 0px rgba(82, 63, 105, 0.1);
            display: flex;
            -webkit-box-pack: justify;
            -ms-flex-pack: justify;
            justify-content: space-between;
            /* height: 65px; */
            padding: 10px;
            position: relative;
            z-index: 2;
        }

        .subsection-active-menu {
            background-color: #8db1cc;
        }

        .subsection-active-menu>a>span,
        .subsection-active-menu a .menu-text {
            color: #ffffff !important;
        }

        .sub-subsection-active-menu {
            background-color: #c8d4d2;
        }

        .sub-subsection-active-menu>a>span,
        .sub-subsection-active-menu a .menu-text {
            color: #ffffff !important;
        }
    </style>
    <script type="text/javascript">
        var url = "{{ route('User.LangChange') }}";

        window.languageChange = function(e) {
            window.location.href = url + "?lang=" + e.value;
        }
    </script>

</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body"
    class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
    <!--begin::Main-->
    <!--begin::Header Mobile-->
    <div id="kt_header_mobile" class="header-mobile align-items-center header-mobile-fixed">
        <!--begin::Logo-->
        <a href="{{ url('/dashboard') }}">
            <img alt="Logo" class="mw-100" style="width: 100px;"
                src="{{ asset('/assets/media/logos/geoliftec-logo.png') }}" />
        </a>
        <!--end::Logo-->
        <!--begin::Toolbar-->
        <div class="d-flex align-items-center">
            <!--begin::Aside Mobile Toggle-->
            <button class="btn p-0 burger-icon burger-icon-left" id="kt_aside_mobile_toggle">
                <span></span>
            </button>
            <!--end::Aside Mobile Toggle-->

            <!--begin::Topbar Mobile Toggle-->
            <button class="btn btn-hover-text-primary p-0 ml-2" id="kt_header_mobile_topbar_toggle">
                <span class="svg-icon svg-icon-xl">
                    <!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                        height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <polygon points="0 0 24 0 24 24 0 24" />
                            <path
                                d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z"
                                fill="#000000" fill-rule="nonzero" opacity="0.3" />
                            <path
                                d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z"
                                fill="#000000" fill-rule="nonzero" />
                        </g>
                    </svg>
                    <!--end::Svg Icon-->
                </span>
            </button>
            <!--end::Topbar Mobile Toggle-->
        </div>
        <!--end::Toolbar-->
    </div>
    <!--end::Header Mobile-->
    <div class="d-flex flex-column flex-root">
        <!--begin::Page-->
        <div class="d-flex flex-row flex-column-fluid page">
            <!--begin::Aside-->
            <div class="aside aside-left aside-fixed d-flex flex-column flex-row-auto" id="kt_aside">
                <!--begin::Brand-->
                <div class="brand flex-column-auto mt-5" id="kt_brand">
                    <!--begin::Logo-->
                    <a href="{{ url('/dashboard') }}" class="brand-logo">
                        {{-- <h3 class=" font-weigth-bold">Wito X-LPG<h3> --}}
                        <img class="w-100 p-8" alt="Logo"
                            src="{{ asset('/assets/media/logos/geoliftec-logo.png') }}" />

                    </a>
                    <button class="brand-toggle btn btn-sm px-0" id="kt_aside_toggle">
                        <span class="svg-icon svg-icon svg-icon-xl">
                            <!--begin::Svg Icon | path:assets/media/svg/icons/Navigation/Angle-double-left.svg-->
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <polygon points="0 0 24 0 24 24 0 24" />
                                    <path
                                        d="M5.29288961,6.70710318 C4.90236532,6.31657888 4.90236532,5.68341391 5.29288961,5.29288961 C5.68341391,4.90236532 6.31657888,4.90236532 6.70710318,5.29288961 L12.7071032,11.2928896 C13.0856821,11.6714686 13.0989277,12.281055 12.7371505,12.675721 L7.23715054,18.675721 C6.86395813,19.08284 6.23139076,19.1103429 5.82427177,18.7371505 C5.41715278,18.3639581 5.38964985,17.7313908 5.76284226,17.3242718 L10.6158586,12.0300721 L5.29288961,6.70710318 Z"
                                        fill="#000000" fill-rule="nonzero"
                                        transform="translate(8.999997, 11.999999) scale(-1, 1) translate(-8.999997, -11.999999)" />
                                    <path
                                        d="M10.7071009,15.7071068 C10.3165766,16.0976311 9.68341162,16.0976311 9.29288733,15.7071068 C8.90236304,15.3165825 8.90236304,14.6834175 9.29288733,14.2928932 L15.2928873,8.29289322 C15.6714663,7.91431428 16.2810527,7.90106866 16.6757187,8.26284586 L22.6757187,13.7628459 C23.0828377,14.1360383 23.1103407,14.7686056 22.7371482,15.1757246 C22.3639558,15.5828436 21.7313885,15.6103465 21.3242695,15.2371541 L16.0300699,10.3841378 L10.7071009,15.7071068 Z"
                                        fill="#000000" fill-rule="nonzero" opacity="0.3"
                                        transform="translate(15.999997, 11.999999) scale(-1, 1) rotate(-270.000000) translate(-15.999997, -11.999999)" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                    </button>
                    <!--end::Toolbar-->
                </div>
                <!--end::Brand-->
                <!--begin::Aside Menu-->
                <div class="aside-menu-wrapper flex-column-fluid" id="kt_aside_menu_wrapper">
                    <!--begin::Menu Container-->
                    <div id="kt_aside_menu" class="aside-menu my-4" data-menu-vertical="1" data-menu-scroll="1"
                        data-menu-dropdown-timeout="500">
                        <!--begin::Menu Nav-->
                        <ul class="menu-nav">
                            <li class="menu-item " id="dashboard_menu" aria-haspopup="true">
                                <a href="{{ url('dashboard') }}" class="menu-link">
                                    <span class="svg-icon menu-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Layers.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="#FFFFFF" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24">
                                                </rect>
                                                <path
                                                    d="M12.9336061,16.072447 L19.36,10.9564761 L19.5181585,10.8312381 C20.1676248,10.3169571 20.2772143,9.3735535 19.7629333,8.72408713 C19.6917232,8.63415859 19.6104327,8.55269514 19.5206557,8.48129411 L12.9336854,3.24257445 C12.3871201,2.80788259 11.6128799,2.80788259 11.0663146,3.24257445 L4.47482784,8.48488609 C3.82645598,9.00054628 3.71887192,9.94418071 4.23453211,10.5925526 C4.30500305,10.6811601 4.38527899,10.7615046 4.47382636,10.8320511 L4.63,10.9564761 L11.0659024,16.0730648 C11.6126744,16.5077525 12.3871218,16.5074963 12.9336061,16.072447 Z"
                                                    fill="#000000" fill-rule="nonzero" />
                                                <path
                                                    d="M11.0563554,18.6706981 L5.33593024,14.122919 C4.94553994,13.8125559 4.37746707,13.8774308 4.06710397,14.2678211 C4.06471678,14.2708238 4.06234874,14.2738418 4.06,14.2768747 L4.06,14.2768747 C3.75257288,14.6738539 3.82516916,15.244888 4.22214834,15.5523151 C4.22358765,15.5534297 4.2250303,15.55454 4.22647627,15.555646 L11.0872776,20.8031356 C11.6250734,21.2144692 12.371757,21.2145375 12.909628,20.8033023 L19.7677785,15.559828 C20.1693192,15.2528257 20.2459576,14.6784381 19.9389553,14.2768974 C19.9376429,14.2751809 19.9363245,14.2734691 19.935,14.2717619 L19.935,14.2717619 C19.6266937,13.8743807 19.0546209,13.8021712 18.6572397,14.1104775 C18.654352,14.112718 18.6514778,14.1149757 18.6486172,14.1172508 L12.9235044,18.6705218 C12.377022,19.1051477 11.6029199,19.1052208 11.0563554,18.6706981 Z"
                                                    fill="#000000" opacity="0.3" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <span class="menu-text ">{{ __('messages.home') }}</span>
                                </a>
                            </li>
                            <li class="menu-section">
                                <h4 class="menu-text ">{{ __('messages.options') }}</h4>
                                <i class="menu-icon ki ki-bold-more-hor icon-md"></i>
                            </li>
                            @if (auth()->user()->type == 'admin' || auth()->user()->type == 'Admin')
                                <li class="menu-item menu-item-submenu" id="users_main_menu"
                                    data-menu-toggle="hover">
                                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                                        <span class="svg-icon menu-icon">
                                            <!--begin::Svg Icon | path:/metronic/theme/html/demo1/dist/assets/media/svg/icons/Design/Bucket.svg-->
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="#FFFFFF"
                                                    fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24">
                                                    </rect>

                                                    <path
                                                        d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z"
                                                        fill="#000000" fill-rule="nonzero" opacity="0.3" />
                                                    <path
                                                        d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z"
                                                        fill="#000000" fill-rule="nonzero" />
                                                </g>
                                            </svg>
                                        </span>
                                        <span class="menu-text">&nbsp;&nbsp;{{ __('messages.record') }}</span>
                                    </a>




                                    <div class="menu-submenu">
                                        <ul class="menu-subnav">
                                            <li class="menu-item menu-item-submenu" id="operational_menu"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="javascript:;" class="menu-link menu-toggle">
                                                    <span class="menu-text">&nbsp;{{ __('messages.users') }}</span>
                                                    <i class="menu-arrow"></i>
                                                </a>
                                                <div class="menu-submenu">
                                                    <ul class="menu-subnav">
                                                        <li class="menu-item" id="user_control_menu">
                                                            <a href="{{ url('users') }}" class="menu-link">
                                                                <span
                                                                    class="menu-text">&nbsp;{{ __('messages.user_managment') }}</span>
                                                            </a>
                                                        </li>
                                                        <li class="menu-item" id="operational_maintenance_menu">
                                                            <a href="{{ url('operators') }}" class="menu-link">
                                                                <span
                                                                    class="menu-text">&nbsp;{{ __('messages.operator') }}</span>
                                                            </a>
                                                        </li>
                                                        <li class="menu-item" id="productivity_menu">
                                                            <a href="{{ url('maintenance/technician') }}"
                                                                class="menu-link">
                                                                <span
                                                                    class="menu-text">&nbsp;{{ __('messages.maintenance_technician') }}</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>

                                            <li class="menu-item" id="shifts_menu">
                                                <a href="{{ url('/shifts') }}" class=" menu-link">
                                                    <span class="menu-text">&nbsp;{{ __('messages.shifts') }}</span>
                                                </a>
                                            </li>

                                            <li class="menu-item" id="warehouse_menu">
                                                <a href="{{ url('/warehouses') }}" class=" menu-link">
                                                    <span class="menu-text">&nbsp;{!! __('messages.warehouse') !!}</span>
                                                </a>
                                            </li>
                                            <li class="menu-item" id="forklifts_menu">
                                                <a href="{{ url('/forklifts') }}" class=" menu-link">
                                                    <span
                                                        class="menu-text">&nbsp;{{ __('messages.forklifts') }}</span>
                                                </a>
                                            </li>
                                            <li class="menu-item" id="maintenance_menu">
                                                <a href="{{ url('/maintenance') }}" class=" menu-link">
                                                    <span
                                                        class="menu-text">&nbsp;{{ __('messages.maintenance') }}</span>
                                                </a>
                                            </li>
                                              <li class="menu-item" id="post_quest_menu">
                                                <a href="{{ url('/post/query') }}" class=" menu-link">
                                                    <span
                                                        class="menu-text">&nbsp;{{ __('messages.post_query') }}</span>
                                                </a>
                                            </li>
                                            <li class="menu-item menu-item-submenu" id="inspections_menu"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                                    <span
                                                        class="menu-text">&nbsp;{{ __('messages.inspections') }}</span>
                                                    <i class="menu-arrow"></i>
                                                </a>
                                                <div class="menu-submenu">
                                                    <ul class="menu-subnav">
                                                        <li class="menu-item" id="inspections_groups_menu">
                                                            <a href="{{ url('inspections/groups') }}"
                                                                class="menu-link">
                                                                <span class="menu-text">&nbsp;{{ __("messages.inspection_groups")}}</span>
                                                            </a>
                                                        </li>
                                                        <li class="menu-item" id="custom_inspection_menu">
                                                            <a href="{{ url('custom/inspections') }}"
                                                                class="menu-link">
                                                                <span
                                                                    class="menu-text">&nbsp;{{ __('messages.custom_inspections') }}</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>
                                            <li class="menu-item menu-item-submenu" id="scoring_menu"
                                                aria-haspopup="true" data-menu-toggle="hover">
                                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                                    <span class="menu-text">&nbsp;{{ __('messages.scoring') }}</span>
                                                    <i class="menu-arrow"></i>
                                                </a>
                                                <div class="menu-submenu">
                                                    <ul class="menu-subnav">
                                                        <li class="menu-item" id="performance_equipment_menu">
                                                            <a href="{{ url('weights') }}" class="menu-link">
                                                                <span
                                                                    class="menu-text">&nbsp;{{ __('messages.weights') }}</span>
                                                            </a>
                                                        </li>
                                                        <li class="menu-item" id="performance_operator_menu">
                                                            <a href="{{ url('/limits') }}" class="menu-link">
                                                                <span
                                                                    class="menu-text">&nbsp;{{ __('messages.limits') }}</span>
                                                            </a>
                                                        </li>
                                                        <li class="menu-item" id="performance_warehouse_menu">
                                                            <a href="{{ url('parameters') }}" class="menu-link">
                                                                <span
                                                                    class="menu-text">&nbsp;{!! __('messages.parameters') !!}</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>
                                          

                                        </ul>
                                    </div>


                                </li>
                            @endif
                            <li class="menu-item menu-item-submenu" id="real_time_main_menu" aria-haspopup="true"
                                data-menu-toggle="hover">
                                <a href="javascript:;" class="menu-link menu-toggle">
                                    <span class="svg-icon menu-icon">
                                        <!-- Svg Icon for Real Time -->
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="#fff" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24" />
                                                <path
                                                    d="M12,3 C16.9705627,3 21,7.02943725 21,12 C21,16.9705627 16.9705627,21 12,21 C7.02943725,21 3,16.9705627 3,12 C3,7.02943725 7.02943725,3 12,3 Z M12,5 C8.6862915,5 6,7.6862915 6,11 C6,14.3137085 8.6862915,17 12,17 C15.3137085,17 18,14.3137085 18,11 C18,7.6862915 15.3137085,5 12,5 Z"
                                                    fill="#000000" fill-rule="nonzero" />
                                                <path
                                                    d="M12,8 C13.6568542,8 15,9.34314575 15,11 C15,12.6568542 13.6568542,14 12,14 C10.3431458,14 9,12.6568542 9,11 C9,9.34314575 10.3431458,8 12,8 Z"
                                                    fill="#000000" opacity="0.3" />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="menu-text">{{ __('messages.real_time') }}</span>
                                    <i class="menu-arrow"></i>
                                </a>
                                <div class="menu-submenu">
                                    <ul class="menu-subnav">
                                        <li class="menu-item menu-item-submenu" id="dashboard_toggle_menu"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="javascript:;" class="menu-link menu-toggle">
                                                <span class="menu-text">{{ __('messages.dashboard') }}</span>
                                                <i class="menu-arrow"></i>
                                            </a>
                                            <div class="menu-submenu">
                                                <ul class="menu-subnav">
                                                    <li class="menu-item menu-item-submenu" id="operational_menu_div"
                                                        aria-haspopup="true" data-menu-toggle="hover">
                                                        <a href="javascript:;" class="menu-link menu-toggle">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.operational') }}</span>
                                                            <i class="menu-arrow"></i>
                                                        </a>
                                                        <div class="menu-submenu">
                                                            <ul class="menu-subnav">
                                                                <li class="menu-item" id="control_menu">
                                                                    <a href="{{ url('operational/control') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.control') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item"
                                                                    id="operational_maintenance_menu_div">
                                                                    <a href="{{ url('operational/maintenance') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.maintenance') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item" id="productivity_menu_div">
                                                                    <a href="{{ url('operational/productivity') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.productivity') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item" id="security_menu">
                                                                    <a href="{{ url('operational/security') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.security') }}</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <li class="menu-item menu-item-submenu" id="documents_menu"
                                                        aria-haspopup="true" data-menu-toggle="hover">
                                                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.documents') }}</span>
                                                            <i class="menu-arrow"></i>
                                                        </a>
                                                        <div class="menu-submenu">
                                                            <ul class="menu-subnav">
                                                                <li class="menu-item" id="document_forklift_menu">
                                                                    <a href="{{ url('documents/forklifts') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.forklifts') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item" id="document_operator_menu">
                                                                    <a href="{{ url('documents/operator') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.operator') }}</span>
                                                                    </a>
                                                                </li>
                                                                <!-- <li class="menu-item" id="document_warehouse_menu">
                                                                    <a href="{{ url('documents/warehouse') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{!! __('messages.warehouse') !!}</span>
                                                                    </a>
                                                                </li> -->
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <li class="menu-item menu-item-submenu" id="performance_menu"
                                                        aria-haspopup="true" data-menu-toggle="hover">
                                                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.performance') }}</span>
                                                            <i class="menu-arrow"></i>
                                                        </a>
                                                        <div class="menu-submenu">
                                                            <ul class="menu-subnav">
                                                                <li class="menu-item" id="performance_equipment_menu_div">
                                                                    <a href="{{ url('performance/forklifts') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.forklifts') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item" id="performance_operator_menu_div">
                                                                    <a href="{{ url('/performance/operator') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.operator') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item" id="performance_warehouse_menu_div">
                                                                    <a href="{{ url('performance/warehouse') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{!! __('messages.warehouse') !!}</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <li class="menu-item menu-item-submenu" id="scoring_menu_div"
                                                        aria-haspopup="true" data-menu-toggle="hover">
                                                        <a href="javascript:;" class="menu-link menu-toggle">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.scoring') }}</span>
                                                            <i class="menu-arrow"></i>
                                                        </a>
                                                        <div class="menu-submenu">
                                                            <ul class="menu-subnav">
                                                                <li class="menu-item" id="scoring_equipment_menu">
                                                                    <a href="{{ url('/scoring/forklifts') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.forklifts') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item" id="scoring_operator_menu">
                                                                    <a href="{{ url('/scoring/operator') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.operator') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item" id="scoring_warehouse_menu">
                                                                    <a href="{{ url('scoring/warehouse') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.by_warehouse') }}</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <li class="menu-item menu-item-submenu" aria-haspopup="true"
                                                        data-menu-toggle="hover" id="geolift_menu">
                                                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                                                            <span
                                                                class="menu-text">{{ __('messages.checklist') }}</span>
                                                            <i class="menu-arrow"></i>
                                                        </a>
                                                        <div class="menu-submenu">
                                                            <ul class="menu-subnav">
                                                                <li class="menu-item" id="type1_menu">
                                                                    <a href="{{ url('/inspections/fuel') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">{{ __('messages.type') }}
                                                                            1</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item" id="type2_menu">
                                                                    <a href="{{ url('/inspections/electric') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">{{ __('messages.type') }}
                                                                            2</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <li class="menu-item" id="GeoliftCare_menu">
                                                        <a href="{{ url('/real/time/maintenance/performed') }}"
                                                            class=" menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.GeoliftCare') }}</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>

                                        <li class="menu-item menu-item-submenu" id="stats_main_menu"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="#" class="menu-link menu-toggle">
                                                <span class="menu-text">&nbsp;{{ __('messages.reports') }}</span>
                                                <i class="menu-arrow"></i>
                                            </a>
                                            <div class="menu-submenu">
                                                <ul class="menu-subnav">

                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="stats_control_menu">
                                                        <a href="{{ url('stats/control') }}" class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.control') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="stats_maintenance_menu">
                                                        <a href="{{ url('stats/maintenance') }}" class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.maintenance') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="stats_productivity_menu">
                                                        <a href="{{ url('stats/productivity') }}" class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.productivity') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="stats_security_menu">
                                                        <a href="{{ url('stats/security') }}" class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.security') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="stats_document_menu">
                                                        <a href="{{ url('stats/documents') }}" class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.documents') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="stats_scoring_menu">
                                                        <a href="{{ url('stats/scoring') }}" class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.scoring') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="stats_checklists_menu">
                                                        <a href="{{ url('stats/checklists') }}" class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.checklist') }}</span>
                                                        </a>
                                                    </li>

                                                </ul>
                                            </div>
                                        </li>

                                        <!-- <li class="menu-item menu-item-submenu" id="maintenance_performed_menu"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="{{ url('real/time/maintenance/performed') }}" class="menu-link">
                                                <span
                                                    class="menu-text">&nbsp;{{ __('messages.maintenance_performed') }}</span>
                                            </a>
                                        </li> -->
                                    </ul>
                                </div>
                            </li>


                            <li class="menu-item menu-item-submenu" id="historical_main_menu" aria-haspopup="true"
                                data-menu-toggle="hover">
                                <a href="javascript:void(0);" class="menu-link menu-toggle">
                                    <span class="svg-icon menu-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="#FFFFFF" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M13,3 C18.5228475,3 23,7.4771525 23,13 C23,18.5228475 18.5228475,23 13,23 C7.4771525,23 3,18.5228475 3,13 C3,12.4477153 3.44771525,12 4,12 C4.55228475,12 5,12.4477153 5,13 C5,17.418278 8.581722,21 13,21 C17.418278,21 21,17.418278 21,13 C21,8.581722 17.418278,5 13,5 C11.0670034,5 9.31472081,5.68653056 8.05025253,6.81818182 L9,7.81818182 C9.39052429,8.20870611 9.39052429,8.84139389 9,9.23191818 C8.60947571,9.62244247 7.97678793,9.62244247 7.58626364,9.23191818 L4.41473636,6.06039091 C4.02421207,5.66986662 4.02421207,5.03717884 4.41473636,4.64665455 L7.58626364,1.47512727 C7.97678793,1.08460298 8.60947571,1.08460298 9,1.47512727 C9.39052429,1.86565156 9.39052429,2.49833934 9,2.88886364 L8.06497525,3.79271081 C9.66192342,2.41004145 11.726567,1.54545455 14,1.54545455 C19.5228475,1.54545455 24,6.02260704 24,11.5454545 C24,17.068302 19.5228475,21.5454545 14,21.5454545 C8.4771525,21.5454545 4,17.068302 4,11.5454545 C4,11.0659932 3.71012298,10.6363636 3.28125,10.5454545 C2.85237702,10.4545455 2.4771525,10.7720201 2.4771525,11.1818182 C2.4771525,17.2904762 6.70952381,22.4545455 13,22.4545455 C19.2904762,22.4545455 23.5228475,17.2904762 23.5228475,11.1818182 C23.5228475,5.07316022 19.2904762,0 13,0 C6.70952381,0 2.4771525,5.07316022 2.4771525,11.1818182 C2.4771525,11.5906364 2.14898944,12 1.71871605,12 C1.28844266,12 1,11.7125593 1,11.2822159 C1,4.6742558 6.69428571,0 13,0 C19.3057143,0 24,4.6742558 24,11.2822159 C24,17.890176 19.3057143,22.7272727 13,22.7272727 C6.69428571,22.7272727 2,17.890176 2,11.2822159 C2,10.8528622 1.71012298,10.5454545 1.28125,10.5454545 C0.852377023,10.5454545 0.4771525,10.7720201 0.4771525,11.1818182"
                                                    fill="#000000" opacity="0.3" />
                                            </g>
                                        </svg>
                                    </span>
                                    <span class="menu-text">{{ __('messages.historical') }}</span>
                                    <i class="menu-arrow"></i>
                                </a>
                                <div class="menu-submenu">
                                    <ul class="menu-subnav">
                                        <li class="menu-item menu-item-submenu" id="historical_dashboard_toggle_menu"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="javascript:;" class="menu-link menu-toggle">
                                                <span class="menu-text">{{ __('messages.dashboard') }}</span>
                                                <i class="menu-arrow"></i>
                                            </a>
                                            <div class="menu-submenu">
                                                <ul class="menu-subnav">
                                                    <li class="menu-item menu-item-submenu"
                                                        id="historical_performance_menu" aria-haspopup="true"
                                                        data-menu-toggle="hover">
                                                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.performance') }}</span>
                                                            <i class="menu-arrow"></i>
                                                        </a>
                                                        <div class="menu-submenu">
                                                            <ul class="menu-subnav">
                                                                <li class="menu-item"
                                                                    id="historical_performance_equipment_menu">
                                                                    <a href="{{ url('historical/performance/forklifts') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.forklifts') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item"
                                                                    id="historical_performance_operator_menu">
                                                                    <a href="{{ url('historical/performance/operator') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.operator') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item"
                                                                    id="historical_performance_warehouse_menu">
                                                                    <a href="{{ url('historical/performance/warehouse') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{!! __('messages.warehouse') !!}</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>

                                                    <li class="menu-item menu-item-submenu"
                                                        id="historical_productivity_menu" aria-haspopup="true"
                                                        data-menu-toggle="hover">
                                                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.productivity') }}</span>
                                                            <i class="menu-arrow"></i>
                                                        </a>
                                                        <div class="menu-submenu">
                                                            <ul class="menu-subnav">
                                                                <li class="menu-item"
                                                                    id="historical_productivity_forklift_menu">
                                                                    <a href="{{ url('historical/productivity/forklifts') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.forklifts') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item"
                                                                    id="historical_productivity_operator_menu">
                                                                    <a href="{{ url('historical/productivity/operator') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.operator') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item"
                                                                    id="historical_productivity_warehouse_menu">
                                                                    <a href="{{ url('historical/productivity/warehouse') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{!! __('messages.warehouse') !!}</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>

                                                    <li class="menu-item menu-item-submenu"
                                                        id="historical_maintenance_menu" aria-haspopup="true"
                                                        data-menu-toggle="hover">
                                                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.maintenance') }}</span>
                                                            <i class="menu-arrow"></i>
                                                        </a>
                                                        <div class="menu-submenu">
                                                            <ul class="menu-subnav">
                                                                <li class="menu-item"
                                                                    id="historical_maintenance_forklift_menu">
                                                                    <a href="{{ url('historical/maintenance/forklifts') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.forklifts') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item"
                                                                    id="historical_maintenance_warehouse_menu">
                                                                    <a href="{{ url('historical/maintenance/warehouse') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{!! __('messages.warehouse') !!}</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>

                                                    <li class="menu-item menu-item-submenu"
                                                        id="historical_scoring_menu" aria-haspopup="true"
                                                        data-menu-toggle="hover">
                                                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.scoring') }}</span>
                                                            <i class="menu-arrow"></i>
                                                        </a>
                                                        <div class="menu-submenu">
                                                            <ul class="menu-subnav">
                                                                <li class="menu-item"
                                                                    id="historical_scoring_equipment_menu">
                                                                    <a href="{{ url('historical/scoring/forklifts') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.forklifts') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item"
                                                                    id="historical_scoring_operator_menu">
                                                                    <a href="{{ url('historical/scoring/operator') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.operator') }}</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item"
                                                                    id="historical_scoring_warehouse_menu">
                                                                    <a href="{{ url('historical/scoring/warehouse') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">&nbsp;{{ __('messages.by_warehouse') }}</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <li class="menu-item menu-item-submenu" aria-haspopup="true"
                                                        data-menu-toggle="hover" id="historical_geolift_menu">
                                                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                                                            <span
                                                                class="menu-text">{{ __('messages.checklist') }}</span>
                                                            <i class="menu-arrow"></i>
                                                        </a>
                                                        <div class="menu-submenu">
                                                            <ul class="menu-subnav">
                                                                <li class="menu-item" id="historical_type1_menu">
                                                                    <a href="{{ url('/historical/inspections/fuel') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">{{ __('messages.type') }}
                                                                            1</span>
                                                                    </a>
                                                                </li>
                                                                <li class="menu-item" id="historical_type2_menu">
                                                                    <a href="{{ url('historical/inspections/electric') }}"
                                                                        class="menu-link">
                                                                        <span
                                                                            class="menu-text">{{ __('messages.type') }}
                                                                            2</span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <li class="menu-item" id="historical_geoliftCare_menu">
                                                        <a href="{{ url('historical/maintenance/performed') }}"
                                                            class="menu-link">
                                                            <span
                                                                class="menu-text">{{ __('messages.GeoliftCare') }}</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>

                                        <li class="menu-item menu-item-submenu" id="historical_stats_main_menu"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="#" class="menu-link menu-toggle">
                                                <span class="menu-text">&nbsp;{{ __('messages.reports') }}</span>
                                                <i class="menu-arrow"></i>
                                            </a>
                                            <div class="menu-submenu">
                                                <ul class="menu-subnav">

                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="historical_stats_control_menu">
                                                        <a href="{{ url('historical/stats/control') }}"
                                                            class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.control') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="historical_stats_maintenance_menu">
                                                        <a href="{{ url('historical/stats/maintenance') }}"
                                                            class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.maintenance') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="historical_stats_productivity_menu">
                                                        <a href="{{ url('historical/stats/productivity') }}"
                                                            class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.productivity') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="historical_stats_security_menu">
                                                        <a href="{{ url('historical/stats/security') }}"
                                                            class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.security') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="historical_stats_document_menu">
                                                        <a href="{{ url('historical/stats/documents') }}"
                                                            class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.documents') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="historical_stats_scoring_menu">
                                                        <a href="{{ url('historical/stats/scoring') }}"
                                                            class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.scoring') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="historical_stats_checklists_menu">
                                                        <a href="{{ url('historical/stats/checklists') }}"
                                                            class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.checklist') }}</span>
                                                        </a>
                                                    </li>

                                                </ul>
                                            </div>
                                        </li>

                                        <li class="menu-item menu-item-submenu" id="historical_trends_main_menu"
                                            aria-haspopup="true" data-menu-toggle="hover">
                                            <a href="#" class="menu-link menu-toggle">
                                                <span class="menu-text">&nbsp;{{ __('messages.trends') }}</span>
                                                <i class="menu-arrow"></i>
                                            </a>
                                            <div class="menu-submenu">
                                                <ul class="menu-subnav">
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="historical_geoliftcheck_menu">
                                                        <a href="{{ url('historical/trends/checklists') }}"
                                                            class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.checklist') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="historical_trends_maintenance_menu">
                                                        <a href="{{ url('historical/trends/maintenance') }}"
                                                            class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.maintenance') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="historical_trends_productivity_menu">
                                                        <a href="{{ url('historical/trends/productivity') }}"
                                                            class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.productivity') }}</span>
                                                        </a>
                                                    </li>

                                                    <li class="menu-item" aria-haspopup="true"
                                                        id="historical_trends_warehouse_menu">
                                                        <a href="{{ url('historical/trends/control') }}"
                                                            class="menu-link">
                                                            <span
                                                                class="menu-text">&nbsp;{{ __('messages.by_warehouse') }}</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                        <!--end::Menu Nav-->
                    </div>
                    <!--end::Menu Container-->
                </div>
                <!--end::Aside Menu-->
            </div>

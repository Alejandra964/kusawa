@include('admin.includes.sidebar')
@include('admin.includes.header')

<head>
    <base href="">
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Geoliftec | Dashboard" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!--begin::Fonts-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.37.1/apexcharts.min.css">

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
    <link href="{{ asset('/assets/css/style.css') }}" rel="stylesheet" type="text/css" />

    <!--end::Global Theme Styles-->
    <!--begin::Layout Themes(used by all pages)-->
    <link href="{{ asset('/assets/css/themes/layout/header/base/light.css?v=7.0.5') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('/assets/css/themes/layout/header/menu/light.css?v=7.0.5') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('/assets/css/themes/layout/brand/light.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/css/themes/layout/aside/light.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
    <!--end::Layout Themes-->
    <link rel="shortcut icon" href="{{ asset('/assets/media/logos/geoliftec-title-logo.png') }}" />

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />


    <style>
        .multiselect-container.dropdown-menu {
            height: 450px;
            overflow-y: scroll;
        }

        th:nth-child(2),
        td:nth-child(2) {
            position: sticky;
            left: 0;
            background-color: white;
            z-index: 1;
        }

        .dataTables_wrapper {
            overflow-x: scroll;
        }
    </style>

</head>
<div class="sec-header">
    <!--begin::Container-->
    <div class="container-fluid row d-flex align-items-stretch justify-content-between">
        <!--begin::Header Menu Wrapper-->
        <div class="col-md-9" id="kt_header_menu_wrapper">
            <!--begin::Header Menu-->
            <div id="kt_header_menu" class="d-flex h-100 align-items-center">
                <!--begin::Header Nav-->
                <ul class="nav">

                    <li class="nav-item dropdown">
                        <a class="nav-link h-100 dropdown-toggle active bg-primary text-white" data-toggle="dropdown"
                            href="#" role="button" aria-haspopup="true" aria-expanded="false">
                            {{ __('messages.operational') }}
                        </a>
                        <span class="text-muted position-absolute my-1" style="top:90%; "><svg
                                xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="#000000" stroke-width="0" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M5 12h13M12 5l7 7-7 7" />
                            </svg>{{ __('messages.control') }}</span>

                        <div class="dropdown-menu">
                            <a class="dropdown-item active" href="{{ url('admin/operational/control') }}">
                                {{ __('messages.control') }}</a>
                            <a class="dropdown-item" href="{{ url('admin/operational/maintenance') }}">
                                {{ __('messages.maintainance') }}</a>
                            <a class="dropdown-item"
                                href="{{ url('admin/operational/productivity') }}">{{ __('messages.productivity') }}</a>
                            {{-- <div class="dropdown-divider"></div> --}}
                            <a class="dropdown-item"
                                href="{{ url('admin/operational/security') }}">{{ __('messages.security') }}</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            {{ __('messages.documents') }}
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item"
                                href="{{ url('admin/documents/forklifts') }}">{{ __('messages.forklifts') }}</a>
                            <a class="dropdown-item"
                                href="{{ url('admin/documents/operator') }}">{{ __('messages.operator') }}</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            {{ __('messages.performance') }}
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item"
                                href="{{ url('admin/scoring/forklifts') }}">{{ __('messages.forklifts') }}</a>
                            <a class="dropdown-item"
                                href="{{ url('admin/scoring/operator') }}">{{ __('messages.operator') }}</a>
                        </div>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link h-100 " href="{{ url('admin/scoring/scoring') }}" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            {{ __('messages.scoring') }}
                        </a>
                    </li>
                </ul>
                <!--end::Header Nav-->
            </div>
            <!--end::Header Menu-->
        </div>
        <!--end::Header Menu Wrapper-->
        <!--begin::Topbar-->
        <div class="nav col-md-3 align-items-center">
            <!-- Right navbar links -->
            {{-- <ul class="navbar-nav ml-auto">
              <!-- Navbar Search -->
              <li class="nav-item"> --}}
            <div class="pagination-links text-center">
                <span>
                    {{ __('messages.showing_entries', ['from' => $forklift->firstItem(), 'to' => $forklift->lastItem(), 'total' => $forklift->total()]) }}
                </span>

                <!-- Custom "Show Records" Form -->
                <form method="GET" action="{{ request()->url() }}" id="recordsPerPageForm"
                    class="d-inline-block">
                    <label for="recordsPerPage">Show:</label>
                    <select id="recordsPerPage" name="perPage" class="form-control d-inline-block w-auto"
                        onchange="this.form.submit()">
                        <!-- Options for records per page -->
                        <option value="10" {{ request()->input('perPage') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request()->input('perPage') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request()->input('perPage') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request()->input('perPage') == 100 ? 'selected' : '' }}>100</option>
                    </select>

                    <!-- Ensure other parameters like current page or filters are passed through -->
                    <input type="hidden" name="page" value="1">
                    <input type="hidden" name="from" value="{{ $from }}">
                    <input type="hidden" name="to" value="{{ $to }}">
                </form>

                <ul class="pagination justify-content-center mt-3">
                    {{-- Previous Page Link --}}
                    @if ($forklift->onFirstPage())
                        <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                            <span class="page-link" aria-hidden="true">&lsaquo;</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link"
                                href="{{ $forklift->previousPageUrl() . '&perPage=' . request()->input('perPage') }}"
                                rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                        </li>
                    @endif

                    @foreach ($forklift->getUrlRange(1, $forklift->lastPage()) as $page => $url)
                        @if ($page == $forklift->currentPage())
                            <li class="page-item active" aria-current="page"><span
                                    class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item">
                                <a class="page-link"
                                    href="{{ $url . '&perPage=' . request()->input('perPage') }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($forklift->hasMorePages())
                        <li class="page-item">
                            <a class="page-link"
                                href="{{ $forklift->nextPageUrl() . '&perPage=' . request()->input('perPage') }}"
                                rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                        </li>
                    @else
                        <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                            <span class="page-link" aria-hidden="true">&rsaquo;</span>
                        </li>
                    @endif
                </ul>

                <span>
                    {{ __('messages.page_no', ['current' => $forklift->currentPage(), 'total' => $forklift->lastPage()]) }}
                </span>
            </div>



            {{-- </li>
          </ul> --}}

        </div>
        <!--end::Topbar-->
    </div>
    <!--end::Container-->
</div>


<div id="kt_app_content " class="app-content  flex-column-fluid pt-12">
    <!--begin::Content container-->
    <div id="kt_app_content_container" class="app-container  mx-5">

        <div class="row mb-2">
            <div class="col-md-4">
            </div>
            <div class="col-md-8">
                <form action="{{ url('admin/operational/control') }}" method="GET">
                    <div class="row">
                        @csrf
                        <label class="col-md-1" style="    margin-top: 10px;"
                            for="">{{ __('messages.from') }}:</label>
                        <input class="col-md-4 form-control " name="from" type="date"
                            value="{{ $from }}">
                        {{-- </div> 
                    <div class="row"> --}}
                        <label class="col-md-1" style="    margin-top: 10px;"
                            for="">{{ __('messages.to') }}:</label>
                        <input class="col-md-4 form-control" name="to" value="{{ $to }}"
                            type="date">
                        <div class="col-md-1">
                            <button type="submit"
                                class="btn btn-sm btn-primary">{{ __('messages.search') }}</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
        {{-- <div class="container-fluid"> --}}
        <div class="row" id="table-responsive">
            <div class="col-lg-4 mb-5">
                <div class="card">
                    <div class="card-header pb-0">
                        <h4 class="card-title">{{ __('messages.equipment') }} ID: <span id="fork_id"> -
                            </span></h4>
                    </div>
                    <div class="card-body p-0">
                        <div id="kt_card_widget_13_chart"
                            class="row d-flex justify-content-center align-items-center min-h-auto p-6 mb-3"
                            style="">
                            <div class="col-md-9 p-0">
                                <span><b>{{ __('messages.location') }}: </b> <span id="fork_loc"
                                        style="cursor: pointer;">-</span> </span><br>
                                <span><b>{{ __('messages.brand') }}: </b> <span id="fork_brand">-</span>
                                </span><br>
                                <span><b>{{ __('messages.model') }}: </b> <span id="fork_model">-</span>
                                </span><br>
                                <span><b>Serie: </b> <span id="fork_serie">-</span> </span><br>
                                <span><b>{{ __('messages.type') }}: </b> <span id="fork_type">-</span> </span><br>
                            </div>
                            <div class="col-md-3 p-0 d-flex">
                                <img src="{{ asset('assets/media/icons/Forklift icon.png') }}"
                                    style="width: 100px; max-width: 100%;" alt="Forklift icon">

                            </div>
                        </div>
                        <input type="hidden" id="tc_device_id" value="0">
                        <div id="kt_card_widget_13_chart" class="row table-responsive p-0 m-0 mb-3">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="info-table-header  cursor-pointer" time="Today" scope="col">
                                            {{ __('messages.today') }}</th>
                                        <th class="info-table-header  cursor-pointer" time="Yesterday"
                                            scope="col">{{ __('messages.yesterday') }}</th>
                                        <th class="info-table-header  cursor-pointer" time="Week" scope="col">
                                            {{ __('messages.week') }}</th>
                                        <th class="info-table-header  cursor-pointer" time="Month" scope="col">
                                            {{ __('messages.month') }}</th>
                                        <th class="info-table-header  cursor-pointer" time="Custom" scope="col">
                                            {{ __('messages.custom') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="5" width="40%" class="text-center" id="date_report">
                                            @if ($from != date('Y-m-d'))
                                                {{ $from . ' - ' . $to }}
                                            @else
                                                {{ date('Y-m-d') }}
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div id="kt_card_widget_13_chart" class="row p-6 mb-3">
                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.last_reading') }}</p>
                                <span class="text-muted"><svg width="19" height="19" viewBox="0 0 19 19"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <mask id="mask0_35_57" style="mask-type:luminance" maskUnits="userSpaceOnUse"
                                            x="0" y="0" width="19" height="19">
                                            <path d="M0 0H19V19H0V0Z" fill="white" />
                                        </mask>
                                        <g mask="url(#mask0_35_57)">
                                            <path
                                                d="M9.5 19C4.26162 19 0 14.7384 0 9.5C0 6.68335 1.27019 4.0282 3.4837 2.21465C3.61404 2.10699 3.80692 2.12715 3.91458 2.25772C4.02224 2.38829 4.00186 2.58093 3.87152 2.6886C1.77048 4.4112 0.612992 6.82927 0.612992 9.5C0.612992 14.3996 4.60042 18.3872 9.5 18.3872C14.3998 18.3872 18.3872 14.3996 18.3872 9.5C18.3872 4.60042 14.3998 0.612992 9.5 0.612992C9.3314 0.612992 9.19373 0.475321 9.19373 0.306496C9.19373 0.137671 9.3314 0 9.5 0C14.7386 0 19 4.26162 19 9.5C19 14.7384 14.7386 19 9.5 19Z"
                                                fill="#626262" />
                                        </g>
                                        <path
                                            d="M3.6775 5.20975C3.50868 5.20975 3.371 5.07207 3.371 4.90325V2.75801H1.22599C1.05717 2.75801 0.919495 2.62034 0.919495 2.45174C0.919495 2.28292 1.05717 2.14524 1.22599 2.14524H3.6775C3.84632 2.14524 3.984 2.28292 3.984 2.45174V4.90325C3.984 5.07207 3.84632 5.20975 3.6775 5.20975Z"
                                            fill="#626262" />
                                        <path
                                            d="M5.8227 12.871C5.7352 12.871 5.64792 12.8339 5.58676 12.7608C5.4791 12.6305 5.49582 12.4376 5.62639 12.3288L9.1937 9.35638V4.29026C9.1937 4.12166 9.33137 3.98399 9.49997 3.98399C9.66879 3.98399 9.80646 4.12166 9.80646 4.29026V9.5C9.80646 9.59095 9.76592 9.6773 9.69651 9.73595L6.01902 12.8004C5.96152 12.8472 5.89211 12.871 5.8227 12.871Z"
                                            fill="#626262" />
                                        <path
                                            d="M9.49999 2.75801C9.3314 2.75801 9.19373 2.62034 9.19373 2.45174V1.53225C9.19373 1.36343 9.3314 1.22576 9.49999 1.22576C9.66882 1.22576 9.80649 1.36343 9.80649 1.53225V2.45174C9.80649 2.62034 9.66882 2.75801 9.49999 2.75801Z"
                                            fill="#626262" />
                                        <path
                                            d="M9.49999 2.14525C9.3314 2.14525 9.19373 2.00757 9.19373 1.83875V1.53225C9.19373 1.36343 9.3314 1.22576 9.49999 1.22576C9.66882 1.22576 9.80649 1.36343 9.80649 1.53225V1.83875C9.80649 2.00757 9.66882 2.14525 9.49999 2.14525Z"
                                            fill="#626262" />
                                        <path
                                            d="M2.60016 13.7903C2.49364 13.7903 2.39056 13.7353 2.33444 13.6372C2.24945 13.4911 2.29962 13.3033 2.44691 13.2183L2.71263 13.065C2.85741 12.98 3.04547 13.0314 3.13046 13.1775C3.21544 13.3234 3.16528 13.5115 3.01913 13.5965L2.75341 13.7497C2.70439 13.7772 2.65285 13.7903 2.60016 13.7903Z"
                                            fill="#626262" />
                                        <path
                                            d="M5.51618 16.7066C5.4635 16.7066 5.41081 16.6933 5.36293 16.6658C5.21702 16.5808 5.16548 16.3941 5.25046 16.2468L5.40371 15.9811C5.48869 15.8349 5.67653 15.7848 5.82268 15.8698C5.9686 15.9547 6.02014 16.1414 5.93515 16.2874L5.7819 16.5533C5.72441 16.6513 5.62155 16.7066 5.51618 16.7066Z"
                                            fill="#626262" />
                                        <path
                                            d="M13.4841 16.7066C13.3787 16.7066 13.2758 16.6513 13.2183 16.5533L13.0651 16.2874C12.9801 16.1414 13.0317 15.9547 13.1776 15.8698C13.3237 15.7848 13.5116 15.8349 13.5965 15.9811L13.7498 16.2468C13.8348 16.3941 13.7832 16.5808 13.6373 16.6658C13.5894 16.6933 13.5368 16.7066 13.4841 16.7066Z"
                                            fill="#626262" />
                                        <path
                                            d="M16.4001 13.7903C16.3474 13.7903 16.2947 13.7772 16.2468 13.7497L15.9823 13.5965C15.835 13.5115 15.7848 13.3234 15.8698 13.1775C15.9536 13.0314 16.1415 12.98 16.2887 13.065L16.5533 13.2183C16.7006 13.3033 16.7508 13.4911 16.6658 13.6372C16.6097 13.7353 16.5054 13.7903 16.4001 13.7903Z"
                                            fill="#626262" />
                                        <path
                                            d="M16.1355 5.97575C16.029 5.97575 15.9261 5.92078 15.8698 5.82251C15.7848 5.67659 15.835 5.48852 15.9823 5.40354L16.2468 5.25052C16.393 5.16553 16.5808 5.21684 16.6658 5.36299C16.7508 5.50891 16.7006 5.69698 16.5533 5.78196L16.2887 5.93521C16.2397 5.9627 16.187 5.97575 16.1355 5.97575Z"
                                            fill="#626262" />
                                        <path
                                            d="M13.3308 3.17103C13.2781 3.17103 13.2254 3.15797 13.1776 3.13048C13.0317 3.04664 12.9801 2.85857 13.0651 2.71151L13.2183 2.44693C13.3033 2.29964 13.4912 2.24925 13.6373 2.33423C13.7832 2.41945 13.8348 2.60614 13.7498 2.75343L13.5965 3.01778C13.539 3.11605 13.4362 3.17103 13.3308 3.17103Z"
                                            fill="#626262" />
                                        <path
                                            d="M2.45171 9.8065H1.53245C1.36362 9.8065 1.22595 9.66883 1.22595 9.5C1.22595 9.33118 1.36362 9.1935 1.53245 9.1935H2.45171C2.62053 9.1935 2.7582 9.33118 2.7582 9.5C2.7582 9.66883 2.62053 9.8065 2.45171 9.8065Z"
                                            fill="#626262" />
                                        <path
                                            d="M9.49999 17.7742C9.3314 17.7742 9.19373 17.6366 9.19373 17.4677V16.5485C9.19373 16.3797 9.3314 16.242 9.49999 16.242C9.66882 16.242 9.80649 16.3797 9.80649 16.5485V17.4677C9.80649 17.6366 9.66882 17.7742 9.49999 17.7742Z"
                                            fill="#626262" />
                                        <path
                                            d="M17.4678 9.8065H16.5485C16.3797 9.8065 16.242 9.66883 16.242 9.5C16.242 9.33118 16.3797 9.1935 16.5485 9.1935H17.4678C17.6366 9.1935 17.7743 9.33118 17.7743 9.5C17.7743 9.66883 17.6366 9.8065 17.4678 9.8065Z"
                                            fill="#626262" />
                                    </svg>
                                    <span id="fork_last_time"> 10 Mar 2023 9:03</span></span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0" id='activities_div' style="cursor: pointer">
                                <p class="fw-600">{{ __('messages.activities') }}</p> <span class="text-muted">
                                    <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <mask id="mask0_35_55" style="mask-type:luminance" maskUnits="userSpaceOnUse"
                                            x="0" y="0" width="18" height="16">
                                            <path d="M0 0H18V15.75H0V0Z" fill="white" />
                                        </mask>
                                        <g mask="url(#mask0_35_55)">
                                            <path
                                                d="M17.4408 14.6245H1.12522V0.559413C1.12522 0.522304 1.12153 0.485846 1.11437 0.449604C1.1072 0.413363 1.09657 0.378207 1.08225 0.343919C1.06814 0.309848 1.05078 0.277512 1.03038 0.246696C1.00977 0.216098 0.986545 0.187669 0.960287 0.16141C0.934245 0.135368 0.905816 0.112148 0.875217 0.0915315C0.844401 0.0709152 0.812066 0.0537712 0.777778 0.0394482C0.743707 0.0253423 0.70855 0.0147086 0.672309 0.00754717C0.636068 0.000385667 0.599392 -0.00330353 0.5625 -0.00330353C0.525608 -0.00330353 0.488932 0.000385667 0.452691 0.00754717C0.416667 0.0147086 0.381293 0.0253423 0.347222 0.0394482C0.313151 0.0537712 0.280599 0.0709152 0.25 0.0915315C0.219184 0.112148 0.190755 0.135368 0.164714 0.16141C0.138672 0.187669 0.115234 0.216098 0.0948351 0.246696C0.0742187 0.277512 0.0568576 0.309848 0.0427517 0.343919C0.0286458 0.378207 0.0180121 0.413363 0.0108507 0.449604C0.00347225 0.485846 0 0.522304 0 0.559413V15.1872C0 15.2241 0.00347224 15.2608 0.0106337 15.297C0.0177951 15.3333 0.0286458 15.3684 0.0427517 15.4025C0.0568576 15.4366 0.0742188 15.4691 0.0946181 15.4997C0.115234 15.5306 0.138455 15.559 0.164714 15.585C0.190755 15.6113 0.219184 15.6345 0.25 15.6551C0.280599 15.6755 0.313151 15.6929 0.347222 15.707C0.381293 15.7211 0.41645 15.7319 0.452691 15.7391C0.488932 15.7463 0.525608 15.7497 0.5625 15.7497H17.4408C17.4779 15.7497 17.5143 15.7463 17.5506 15.7389C17.5868 15.7317 17.622 15.7211 17.6563 15.707C17.6903 15.6929 17.7227 15.6755 17.7535 15.6549C17.7841 15.6345 17.8125 15.6111 17.8388 15.585C17.8648 15.559 17.888 15.5306 17.9086 15.4997C17.9293 15.4691 17.9464 15.4366 17.9607 15.4025C17.9748 15.3684 17.9855 15.3331 17.9926 15.297C17.9998 15.2608 18.0035 15.2241 18.0035 15.1872C18.0035 15.1503 17.9998 15.1137 17.9926 15.0774C17.9855 15.0412 17.9748 15.006 17.9607 14.972C17.9464 14.9377 17.9293 14.9053 17.9086 14.8745C17.888 14.8439 17.8648 14.8155 17.8388 14.7894C17.8125 14.7632 17.7841 14.74 17.7535 14.7194C17.7227 14.699 17.6903 14.6816 17.6563 14.6675C17.622 14.6532 17.5868 14.6425 17.5506 14.6354C17.5143 14.6282 17.4779 14.6245 17.4408 14.6245Z"
                                                fill="#989898" />
                                        </g>
                                        <path
                                            d="M2.81253 12.9369C2.85615 12.9369 2.89933 12.9321 2.94187 12.9221C2.98462 12.9121 3.02542 12.8974 3.06448 12.8778C3.10354 12.8583 3.14 12.8344 3.17342 12.8064C3.20706 12.7784 3.23701 12.7467 3.26305 12.7118L7.86548 6.57574L10.232 9.88824C10.2576 9.92405 10.2871 9.9566 10.3206 9.98568C10.354 10.0145 10.3902 10.0393 10.4295 10.0599C10.4686 10.0803 10.5096 10.0959 10.5525 10.1068C10.5953 10.1176 10.6389 10.1233 10.6832 10.1237C10.7275 10.1246 10.7711 10.1202 10.8145 10.1107C10.8577 10.1011 10.8991 10.0864 10.9388 10.0668C10.9785 10.0473 11.0154 10.0232 11.0493 9.99479C11.0834 9.96637 11.1133 9.93446 11.1396 9.89866L15.3368 4.30209L15.4744 5.67904C15.4779 5.71333 15.4844 5.74718 15.4942 5.78038C15.5039 5.81359 15.5165 5.84549 15.5319 5.8763C15.5476 5.90712 15.5658 5.93642 15.5868 5.96398C15.6077 5.99132 15.6311 6.01671 15.6567 6.03993C15.6823 6.06315 15.7099 6.08377 15.7392 6.10178C15.7687 6.12001 15.7995 6.1352 15.8316 6.14779C15.864 6.16016 15.8969 6.16949 15.931 6.176C15.9649 6.18229 15.9992 6.18555 16.0339 6.18555C16.0525 6.18555 16.0712 6.18446 16.0903 6.18273C16.1272 6.17904 16.1632 6.17188 16.1986 6.16103C16.234 6.15018 16.2678 6.13607 16.3004 6.11871C16.3329 6.10113 16.3635 6.08073 16.392 6.05729C16.4206 6.03386 16.4464 6.00781 16.4699 5.97917C16.4933 5.95052 16.5137 5.91992 16.5311 5.88737C16.5484 5.8546 16.5623 5.82075 16.5732 5.78538C16.5838 5.75 16.5907 5.71398 16.5944 5.67709C16.5979 5.64041 16.5979 5.60352 16.5942 5.56684L16.313 2.75369C16.3106 2.75434 16.2767 2.58551 16.2288 2.50977C16.1986 2.46137 16.1619 2.41884 16.1187 2.38151C16.0753 2.3444 16.0276 2.31467 15.9751 2.2921C15.9228 2.26975 15.8681 2.25564 15.8114 2.24978C15.7548 2.24393 15.6984 2.24675 15.6426 2.25825L12.8295 2.82075C12.7936 2.82834 12.7589 2.83941 12.7253 2.85395C12.6914 2.86827 12.6595 2.88585 12.6291 2.90647C12.599 2.9273 12.571 2.95074 12.5454 2.97678C12.5196 3.00304 12.4968 3.03125 12.4766 3.06185C12.4564 3.09267 12.4395 3.12478 12.4256 3.15886C12.4117 3.19271 12.4013 3.22765 12.3943 3.26367C12.3874 3.2997 12.3839 3.33594 12.3839 3.37261C12.3841 3.40929 12.3878 3.44553 12.395 3.48156C12.4022 3.51758 12.4128 3.55252 12.4267 3.58637C12.4408 3.62023 12.4579 3.65235 12.4783 3.68294C12.4985 3.71333 12.5217 3.74176 12.5476 3.76758C12.5734 3.79362 12.6014 3.81684 12.6318 3.83746C12.6621 3.85786 12.6943 3.87522 12.7281 3.88954C12.7617 3.90386 12.7967 3.91472 12.8325 3.92209C12.8685 3.92947 12.9048 3.93338 12.9414 3.93381C12.9781 3.93403 13.0143 3.93077 13.0504 3.92405L14.4195 3.65039L10.7005 8.60851L8.33401 5.29601C8.3084 5.25998 8.27889 5.22765 8.24547 5.19857C8.21205 5.16949 8.17581 5.14475 8.13674 5.12435C8.09747 5.10395 8.05645 5.08833 8.0137 5.07748C7.97073 5.06663 7.92711 5.06098 7.88306 5.06055H7.87655C7.83293 5.06055 7.78974 5.06554 7.74721 5.07552C7.70467 5.08551 7.66387 5.10048 7.62481 5.12001C7.58575 5.13954 7.54951 5.1632 7.51609 5.19119C7.48245 5.21919 7.4525 5.25065 7.42646 5.28581L2.36287 12.0371C2.33162 12.0788 2.30667 12.1241 2.288 12.1727C2.26934 12.2216 2.25762 12.2719 2.25306 12.3238C2.24829 12.3759 2.25089 12.4275 2.26044 12.4787C2.27021 12.53 2.2867 12.579 2.31014 12.6257C2.33336 12.6723 2.36266 12.7148 2.39781 12.7535C2.43297 12.7921 2.47268 12.8251 2.51717 12.8524C2.56144 12.88 2.60875 12.9008 2.65888 12.9151C2.70901 12.9295 2.76023 12.9366 2.81253 12.9369Z"
                                            fill="#989898" />
                                    </svg> <span id="fork_activities">0</span> </span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0" id="alarms_div" style="cursor: pointer">
                                <p class="fw-600">{{ __('messages.alarms') }}</p> <span class="text-muted">
                                    <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M13.5267 17.5419L10.6533 18.0981L5.22573 19.1475C5.89561 17.4146 6.06277 15.5474 5.70852 13.7102L5.17713 10.9552C4.60275 7.98409 6.55139 5.09733 9.52174 4.5227C9.87186 4.4554 10.2247 4.42259 10.5748 4.42259C11.6577 4.42259 12.7178 4.74429 13.635 5.36484C14.8496 6.18682 15.6711 7.4323 15.9496 8.87192L16.5811 12.1389C16.8926 13.7588 17.6098 15.2786 18.6558 16.5496L13.5267 17.5419ZM7.94581 4.08365C7.87171 3.69902 7.95164 3.30881 8.17032 2.98419C8.38875 2.65958 8.72041 2.44091 9.10188 2.36801C9.92045 2.21227 10.6691 2.74973 10.8192 3.52602L10.8535 3.70485C10.3704 3.68201 9.87769 3.70923 9.38324 3.80496C8.88758 3.90069 8.42034 4.05935 7.97886 4.26102L7.94581 4.08365ZM12.4364 19.6164C11.8436 19.7309 11.2663 19.3421 11.1521 18.7473L13.3065 18.3296C13.4207 18.9244 13.0308 19.5022 12.4364 19.6164ZM19.3444 16.2308C18.3072 15.0257 17.5999 13.5615 17.2983 12.0002L16.6683 8.73318C16.1639 6.12389 14.0882 4.2168 11.6135 3.78771L11.5362 3.38874C11.3134 2.22369 10.1819 1.41872 8.96606 1.64881C8.39021 1.75888 7.89309 2.08787 7.56434 2.57527C7.23584 3.06146 7.11582 3.6463 7.22734 4.22238L7.30436 4.6228C5.16984 5.94239 3.95401 8.48583 4.45842 11.0937L4.9898 13.849C5.35426 15.7332 5.12417 17.652 4.32551 19.3963L4.28542 19.4864C4.22832 19.6108 4.24558 19.7566 4.33134 19.8638C4.40132 19.9539 4.50701 20.004 4.6183 20.004C4.64138 20.004 4.66422 20.0011 4.68706 19.9969L10.4334 18.8858C10.602 19.7595 11.3691 20.3687 12.2277 20.3687C12.3422 20.3687 12.4593 20.357 12.5764 20.3356C13.5665 20.1442 14.2152 19.182 14.0238 18.1911L19.4115 17.1488C19.5388 17.1245 19.6445 17.0329 19.6872 16.91C19.73 16.787 19.7045 16.6497 19.6187 16.5511L19.3444 16.2308Z"
                                            fill="#898989" />
                                        <path
                                            d="M18.47 5.88797C18.5171 5.64937 18.5399 5.40907 18.5399 5.17022C18.5399 3.1516 16.8999 1.51008 14.8825 1.51008C14.821 1.51008 14.7595 1.51445 14.6995 1.51883L14.6553 1.5215L14.701 2.25212L14.7495 2.24945C14.7938 2.24507 14.8382 2.24216 14.8825 2.24216C16.497 2.24216 17.8086 3.55615 17.8086 5.17022C17.8086 5.36047 17.7899 5.55339 17.7512 5.7451L18.47 5.88797Z"
                                            fill="#898989" />
                                        <mask id="mask0_35_56" style="mask-type:luminance" maskUnits="userSpaceOnUse"
                                            x="14" y="0" width="7" height="7">
                                            <path d="M14.5021 0H20.0001V6.22011H14.5021V0Z" fill="white" />
                                        </mask>
                                        <g mask="url(#mask0_35_56)">
                                            <path
                                                d="M14.8826 0.0461617C14.7983 0.0461617 14.7155 0.05175 14.6326 0.0575814L14.5641 0.0617119L14.6098 0.792332L14.6841 0.788201C14.7497 0.783828 14.8156 0.778239 14.8826 0.778239C17.3029 0.778239 19.2717 2.74827 19.2717 5.17022C19.2717 5.4562 19.243 5.74655 19.1859 6.03107L19.9046 6.17394C19.9702 5.84228 20.0033 5.50334 20.0033 5.17022C20.0033 2.34517 17.7072 0.0461617 14.8826 0.0461617Z"
                                                fill="#898989" />
                                        </g>
                                        <path
                                            d="M17.0342 5.60077C17.0626 5.4562 17.0769 5.31187 17.0769 5.17022C17.0769 3.95924 16.0924 2.97423 14.8824 2.97423C14.8438 2.97423 14.8051 2.9786 14.7451 2.98565L14.7937 3.71773C14.818 3.71481 14.8423 3.71189 14.8824 3.70631C15.6896 3.70631 16.3453 4.36258 16.3453 5.17022C16.3453 5.26473 16.3354 5.36047 16.3169 5.45766L17.0342 5.60077Z"
                                            fill="#898989" />
                                        <path
                                            d="M4.19417 3.8606C4.23839 3.84626 4.2814 3.83485 4.32416 3.82343L4.36984 3.81201L4.18129 3.10423L4.1412 3.11589C4.08119 3.12998 4.02142 3.14577 3.9614 3.16716C2.04969 3.80788 1.0139 5.88529 1.65535 7.79968C1.7297 8.02419 1.82956 8.24578 1.94959 8.45595L2.58545 8.09416C2.48826 7.92408 2.40832 7.74671 2.34831 7.56667C1.83539 6.03521 2.66393 4.374 4.19417 3.8606Z"
                                            fill="#898989" />
                                        <path
                                            d="M1.1951 4.67844C1.71676 3.62758 2.61819 2.84545 3.72979 2.47249C3.79539 2.45087 3.86124 2.43386 3.9283 2.41515L3.99269 2.39936L3.8056 1.69182L3.74413 1.70737C3.66127 1.72899 3.57988 1.75037 3.49678 1.77759C2.19955 2.21227 1.14942 3.1273 0.539313 4.35262C-0.070549 5.57647 -0.16628 6.96603 0.267913 8.26424C0.373606 8.58035 0.512343 8.89062 0.680967 9.18511L1.31513 8.82186C1.1708 8.56893 1.05101 8.30287 0.960872 8.03123C0.589366 6.9189 0.67222 5.72784 1.1951 4.67844Z"
                                            fill="#898989" />
                                        <path
                                            d="M4.67432 5.24603C4.69862 5.2419 4.72438 5.23607 4.74867 5.23048L4.5385 4.52683C4.50133 4.53412 4.4627 4.54263 4.42576 4.5555C3.27844 4.93867 2.65838 6.18682 3.0413 7.33366C3.08698 7.46948 3.147 7.60239 3.21989 7.72825L3.85429 7.365C3.8057 7.27923 3.76561 7.19055 3.73548 7.10186C3.47987 6.33698 3.89414 5.5048 4.67432 5.24603Z"
                                            fill="#898989" />
                                        <path
                                            d="M7.63019 14.6153L6.91293 14.7582L7.02008 15.2944C7.16732 16.0336 7.01863 16.7856 6.60144 17.4119L7.21009 17.8179C7.73588 17.0288 7.92297 16.0807 7.73734 15.1513L7.63019 14.6153Z"
                                            fill="#898989" />
                                    </svg> <span id="fork_alarms">0 </span>
                                </span>
                            </div>
                        </div>
                        <div id="kt_card_widget_13_chart" class="row p-6">
                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.contact') }}</p>
                                <span class="text-muted justify-content-start"><svg width="17" height="17"
                                        viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M17 8.5C17 10.7703 16.1157 12.9049 14.5104 14.5102C12.9049 16.1157 10.7703 17 8.5 17C6.22939 17 4.09505 16.1157 2.48957 14.5102C0.884083 12.9049 0 10.7703 0 8.5C0 5.14955 1.97752 2.1018 5.03781 0.735269C5.30583 0.615525 5.62 0.735803 5.73947 1.00356C5.85922 1.27159 5.73894 1.58575 5.47118 1.70523C2.7928 2.90107 1.0625 5.56826 1.0625 8.5C1.0625 12.6009 4.39881 15.9375 8.5 15.9375C12.6009 15.9375 15.9375 12.6009 15.9375 8.5C15.9375 5.56826 14.2069 2.90107 11.5288 1.70549C11.2608 1.58575 11.1408 1.27159 11.2603 1.00383C11.38 0.735803 11.6942 0.615525 11.9619 0.735269C15.0225 2.1018 17 5.14955 17 8.5ZM9.03125 6.46781V0.53125C9.03125 0.237622 8.79336 0 8.5 0C8.20664 0 7.96875 0.237622 7.96875 0.53125V6.46781C7.96875 6.76117 8.20664 6.99906 8.5 6.99906C8.79336 6.99906 9.03125 6.76117 9.03125 6.46781Z"
                                            fill="#898989" />
                                    </svg> <span id="contact"> {{ __('messages.on') }}</span></span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx  p-0">
                                <p class="fw-600">{{ __('messages.speed') }}</p> <span class="text-muted">
                                    <svg width="24" height="19" viewBox="0 0 24 19" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <mask id="mask0_35_49" style="mask-type:luminance" maskUnits="userSpaceOnUse"
                                            x="0" y="0" width="24" height="19">
                                            <path d="M0 0H24V18.2626H0V0Z" fill="white" />
                                        </mask>
                                        <g mask="url(#mask0_35_49)">
                                            <path
                                                d="M11.9894 -0.00788879C11.957 -0.00581201 11.9267 -0.0037351 11.8939 0.00415669C9.71363 0.0224326 7.67088 0.625953 5.91473 1.66685C5.87236 1.68512 5.83166 1.70963 5.79303 1.73788C4.00822 2.82529 2.53244 4.3721 1.52145 6.20924C1.49487 6.24579 1.47244 6.28442 1.45624 6.3272C0.571106 7.97951 0.063534 9.86359 0.0473348 11.8615C0.0332126 11.9304 0.0332126 11.9998 0.0473348 12.0667C0.063534 14.2656 0.611811 16.1966 1.67763 17.9669C1.80141 18.1721 2.05104 18.2655 2.28073 18.1924C2.51001 18.1193 2.66037 17.8979 2.6421 17.6578L2.6666 17.9768L4.61756 16.845C4.78412 16.7557 4.88754 16.5829 4.88754 16.3939C4.88962 16.2049 4.78785 16.03 4.62379 15.9366C4.4593 15.8431 4.25827 15.8469 4.09586 15.9445L2.36173 16.9505C1.6228 15.5806 1.17629 14.1439 1.09903 12.4874H3.16171C3.34863 12.4895 3.52308 12.3919 3.61861 12.2295C3.71207 12.0667 3.71207 11.8677 3.61861 11.7049C3.52308 11.5425 3.34863 11.4449 3.16171 11.4469H1.09903C1.17006 9.93877 1.55177 8.51616 2.17108 7.22937C2.46349 7.38804 2.93036 7.64016 3.97998 8.21128C4.14446 8.30474 4.3455 8.30266 4.5079 8.20505C4.66823 8.10744 4.76584 7.92884 4.75753 7.74151C4.7513 7.55252 4.64372 7.38181 4.4755 7.29458C3.42588 6.72554 2.96068 6.47341 2.6666 6.31474C3.49899 4.94322 4.61133 3.76442 5.94131 2.87597L7.01128 4.6587C7.10474 4.81903 7.27919 4.91871 7.46611 4.91664C7.65468 4.91248 7.82539 4.81113 7.91677 4.64624C8.00608 4.48175 7.99985 4.2803 7.90265 4.12205L6.83268 2.33932C8.22746 1.58959 9.80293 1.13643 11.4777 1.0571V3.12186C11.4756 3.30877 11.5732 3.48364 11.7356 3.57917C11.898 3.67263 12.097 3.67263 12.2594 3.57917C12.4218 3.48364 12.5194 3.30877 12.5173 3.12186V1.0571C14.0238 1.12812 15.4489 1.50195 16.7341 2.12208L15.7497 3.94095C15.6562 4.10585 15.6583 4.30689 15.7555 4.46929C15.8531 4.63004 16.0317 4.72765 16.2186 4.71934C16.4072 4.71352 16.5779 4.60553 16.6651 4.43689L17.6479 2.6201C19.0181 3.45124 20.1915 4.57313 21.0792 5.90437L19.2985 6.97558C19.1382 7.06904 19.0385 7.24391 19.0406 7.43082C19.0447 7.61981 19.1461 7.79052 19.3106 7.8819C19.475 7.9712 19.6761 7.96539 19.8343 7.86778L21.615 6.79656C22.3643 8.19301 22.817 9.77013 22.896 11.4469H20.8333C20.6464 11.4449 20.4719 11.5425 20.3764 11.7049C20.2829 11.8677 20.2829 12.0667 20.3764 12.2295C20.4719 12.3919 20.6464 12.4895 20.8333 12.4874H22.896C22.8187 14.1439 22.3722 15.5806 21.6353 16.9505L19.8995 15.9445C19.7371 15.8469 19.5361 15.8431 19.3716 15.9366C19.2071 16.03 19.1054 16.2049 19.1074 16.3939C19.1074 16.5829 19.2113 16.7557 19.3774 16.845L21.3288 17.9768L21.3529 17.6578C21.3346 17.8979 21.485 18.1193 21.7142 18.1924C21.9439 18.2655 22.1936 18.1721 22.3174 17.9669C23.3832 16.1987 23.9314 14.2677 23.9497 12.0729C23.9618 12.0035 23.9618 11.9325 23.9497 11.8656C23.9294 9.67875 23.3246 7.62978 22.2808 5.87197C22.2667 5.83334 22.2463 5.79886 22.2218 5.76397C22.2202 5.76397 22.2202 5.76397 22.2202 5.76397C22.2202 5.76231 22.2181 5.76231 22.216 5.76024C21.1319 3.97543 19.5909 2.50006 17.7596 1.48783C17.7147 1.45335 17.6661 1.42885 17.6155 1.41057C15.9669 0.528758 14.0907 0.0203558 12.097 0.00415669C12.0625 -0.0037351 12.0259 -0.00788879 11.9894 -0.00788879ZM18.0051 7.8981C17.9058 7.89602 17.8082 7.92261 17.723 7.97536L12.9883 10.7761C12.7184 10.5485 12.3753 10.4061 11.9977 10.4061C11.1429 10.4061 10.4384 11.1113 10.4384 11.967C10.4384 12.8226 11.1429 13.5279 11.9977 13.5279C12.8521 13.5279 13.557 12.8226 13.557 11.967C13.557 11.8656 13.5445 11.7639 13.5262 11.6663L18.251 8.86963C18.4537 8.75375 18.5533 8.51616 18.4964 8.29062C18.4395 8.06466 18.2385 7.90433 18.0051 7.8981ZM11.9977 11.4469C12.1622 11.4469 12.3001 11.5221 12.3935 11.6359C12.4139 11.6908 12.4442 11.7394 12.4828 11.7842C12.5032 11.8411 12.5173 11.9022 12.5173 11.967C12.5173 12.2598 12.2897 12.4874 11.9977 12.4874C11.7053 12.4874 11.4777 12.2598 11.4777 11.967C11.4777 11.6746 11.7053 11.4469 11.9977 11.4469ZM8.87916 16.1297C8.69225 16.1277 8.5178 16.2253 8.42227 16.3877C8.32881 16.5501 8.32881 16.7495 8.42227 16.9119C8.5178 17.0747 8.69225 17.1723 8.87916 17.1702H15.1162C15.3027 17.1723 15.4776 17.0747 15.5727 16.9119C15.6662 16.7495 15.6662 16.5501 15.5727 16.3877C15.4776 16.2253 15.3027 16.1277 15.1162 16.1297H8.87916Z"
                                                fill="#868686" />
                                        </g>
                                    </svg> <span id="fork_speed">0Kph</span> </span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0">
                                <p class="fw-600">{{ __('messages.machine_state') }}</p> <span class="text-muted">
                                    <svg width="23" height="21" viewBox="0 0 23 21" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <mask id="mask0_35_54" style="mask-type:luminance" maskUnits="userSpaceOnUse"
                                            x="0" y="0" width="23" height="21">
                                            <path d="M0 0H23V20.4279H0V0Z" fill="white" />
                                        </mask>
                                        <g mask="url(#mask0_35_54)">
                                            <path
                                                d="M11.4922 8.37105C9.52286 8.37105 7.92097 9.97377 7.92097 11.9437C7.92097 13.9135 9.52286 15.516 11.4922 15.516C13.4612 15.516 15.0631 13.9135 15.0631 11.9437C15.0631 9.97377 13.4612 8.37105 11.4922 8.37105ZM11.4922 16.4879C10.8791 16.4879 10.2842 16.3677 9.72369 16.1307C9.18268 15.9018 8.69702 15.5741 8.28007 15.1569C7.86284 14.7397 7.53545 14.2537 7.30653 13.7127C7.06955 13.152 6.94938 12.557 6.94938 11.9437C6.94938 11.3303 7.06955 10.7354 7.30653 10.1746C7.53545 9.63331 7.86284 9.14737 8.28007 8.73014C8.69702 8.31319 9.18268 7.98552 9.72369 7.7566C10.2842 7.51962 10.8791 7.39917 11.4922 7.39917C12.105 7.39917 12.6999 7.51962 13.2604 7.7566C13.8014 7.98552 14.2871 8.31319 14.7043 8.73014C15.1213 9.14737 15.4489 9.63331 15.6776 10.1746C15.9146 10.7354 16.0347 11.3303 16.0347 11.9437C16.0347 12.557 15.9146 13.152 15.6776 13.7127C15.4489 14.2537 15.1213 14.7397 14.7043 15.1569C14.2871 15.5741 13.8014 15.9018 13.2604 16.1307C12.6999 16.3677 12.105 16.4879 11.4922 16.4879ZM1.07866 15.7641C1.54374 17.0611 2.26026 18.2783 3.1715 19.32L6.41282 17.6586C6.58333 17.5715 6.78917 17.5924 6.93853 17.7123C8.24224 18.7601 9.81687 19.3142 11.4922 19.3142C13.1672 19.3142 14.7419 18.7601 16.0459 17.7123C16.1949 17.5924 16.4008 17.5713 16.5713 17.6586L19.8129 19.32C20.7238 18.2783 21.4404 17.0611 21.9057 15.7641L18.8722 13.8034C18.7081 13.6971 18.6235 13.5033 18.6574 13.3105C18.7314 12.8919 18.769 12.4624 18.769 12.0343C18.769 9.01441 16.8697 6.27376 14.0431 5.21511C13.8618 5.14724 13.7383 4.97784 13.7286 4.78453L13.5472 1.16296C12.8713 1.03612 12.1817 0.97187 11.4922 0.97187C10.8024 0.97187 10.1128 1.03612 9.43691 1.16296L9.25556 4.78453C9.24582 4.97784 9.12204 5.14724 8.94069 5.21511C6.11436 6.27376 4.21513 9.01441 4.21513 12.0343C4.21513 12.4627 4.25268 12.8919 4.32667 13.3105C4.3606 13.503 4.27604 13.6971 4.11193 13.8034L1.07866 15.7641ZM3.06162 20.4084C2.93034 20.4084 2.80099 20.3553 2.7067 20.2546C2.10505 19.6112 1.57322 18.9011 1.12651 18.144C0.673116 17.3763 0.305674 16.5571 0.0344742 15.7099C-0.0325609 15.5007 0.0489382 15.2726 0.233354 15.1536L3.31975 13.1584C3.26913 12.787 3.24354 12.4101 3.24354 12.0343C3.24354 10.3206 3.76424 8.67701 4.74891 7.28152C5.22288 6.60977 5.79282 6.01341 6.44286 5.5094C7.01419 5.06658 7.63809 4.70219 8.30093 4.42376L8.48563 0.738499C8.49648 0.520148 8.65196 0.336288 8.86503 0.288724C9.72453 0.0970758 10.6082 0 11.4922 0C12.3759 0 13.2596 0.0970758 14.1191 0.288724C14.3321 0.336288 14.4876 0.520148 14.4985 0.738499L14.6832 4.42376C15.346 4.70219 15.9699 5.06658 16.5412 5.5094C17.1913 6.01341 17.7612 6.60977 18.2355 7.28152C19.2201 8.67701 19.7406 10.3206 19.7406 12.0343C19.7406 12.4101 19.715 12.7867 19.6644 13.1584L22.7508 15.1533C22.9352 15.2726 23.0167 15.5007 22.9499 15.7099C22.6784 16.5571 22.311 17.376 21.8576 18.144C21.4112 18.9011 20.8793 19.6112 20.2774 20.2546C20.1294 20.4129 19.8944 20.4538 19.7014 20.355L16.4027 18.6644C15.7518 19.1478 15.0378 19.5306 14.2757 19.8037C13.3839 20.1236 12.4474 20.2861 11.4922 20.2861C10.5367 20.2861 9.60019 20.1236 8.70843 19.8037C7.94629 19.5306 7.23227 19.1478 6.58139 18.6644L3.28304 20.355C3.21266 20.3909 3.13673 20.4084 3.06162 20.4084Z"
                                                fill="#868686" />
                                        </g>
                                    </svg> <span id="fork_state">{{ __('messages.machine_stop') }}</span> </span>
                            </div>
                        </div>
                        <div id="kt_card_widget_13_chart" class="row p-6">
                            <div class="col-12 p-1">
                                <a href="javascript:void(0);" id="show-route"><svg width="18" height="18"
                                        viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <mask id="mask0_35_74" style="mask-type:luminance" maskUnits="userSpaceOnUse"
                                            x="13" y="0" width="5" height="6">
                                            <path d="M13.5288 0H17.5134V5.79645H13.5288V0Z" fill="white" />
                                        </mask>
                                        <g mask="url(#mask0_35_74)">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M15.539 1.01668C15.0903 1.01668 14.7267 1.38007 14.7267 1.82855C14.7267 2.27703 15.0903 2.64062 15.539 2.64062C15.9876 2.64062 16.3512 2.27703 16.3512 1.82855C16.3512 1.38007 15.9876 1.01668 15.539 1.01668ZM15.539 0C16.627 0 17.5092 0.881545 17.5092 1.96938C17.5092 3.05701 16.0229 5.06735 15.539 5.76731C15.1245 5.19278 13.5687 3.05701 13.5687 1.96938C13.5687 0.881545 14.4509 0 15.539 0Z"
                                                fill="#389CFF" />
                                        </g>
                                        <mask id="mask1_35_74" style="mask-type:luminance" maskUnits="userSpaceOnUse"
                                            x="2" y="5" width="14" height="13">
                                            <path d="M2.55566 5.58034H15.3124V18.0001H2.55566V5.58034Z"
                                                fill="white" />
                                        </mask>
                                        <g mask="url(#mask1_35_74)">
                                            <path
                                                d="M12.2394 5.6703C12.0331 5.65299 11.8794 5.85189 11.9485 6.0472C11.9869 6.15088 12.0785 6.22245 12.189 6.23259C12.3634 6.24758 12.5384 6.27207 12.7094 6.31008C12.9364 6.36139 13.1248 6.13187 13.0295 5.91882C12.9922 5.83711 12.9227 5.78031 12.8351 5.75983C12.7943 5.75054 12.7534 5.7423 12.7122 5.73449C12.5559 5.70514 12.398 5.68403 12.2394 5.6703ZM9.86168 6.10801C9.78166 6.16819 9.74006 6.26363 9.74977 6.36308C9.77321 6.5812 10.0238 6.69099 10.1997 6.56029C10.3239 6.46654 10.4723 6.40383 10.6197 6.35696C10.8623 6.27925 10.8887 5.94944 10.6607 5.83457C10.5944 5.80227 10.5219 5.79615 10.4516 5.8181C10.2434 5.88335 10.0365 5.97626 9.86168 6.10801ZM8.98267 8.19226C8.83719 8.36709 8.9453 8.63039 9.17122 8.65446C9.26561 8.66291 9.35366 8.62723 9.4151 8.5548L9.41721 8.55248L9.42735 8.54065L9.44677 8.51658L9.45606 8.50476L9.46535 8.49251L9.47465 8.48048L9.48372 8.46844L9.49259 8.45662L9.50991 8.43212L9.51835 8.4203L9.53482 8.39581L9.54285 8.38377L9.55087 8.37152L9.55847 8.35928L9.56607 8.34724L9.57346 8.335L9.58106 8.32254L9.58824 8.31029L9.59521 8.29826L9.60218 8.28601L9.60894 8.27355L9.61569 8.2613L9.62224 8.24906L9.63491 8.22457L9.64715 8.20007L9.65307 8.18783L9.65877 8.17579L9.66468 8.16333L9.67017 8.15109L9.67545 8.13905L9.68094 8.12659L9.68622 8.11435L9.69128 8.10231L9.69614 8.09027L9.70121 8.07803L9.70585 8.06578L9.71071 8.05353L9.71958 8.02946L9.72401 8.01722L9.72823 8.00518L9.73246 7.99336L9.73647 7.98111L9.73985 7.97098C9.80784 7.75877 9.61928 7.55691 9.40243 7.6097C9.30805 7.63419 9.23372 7.70261 9.20311 7.79551L9.201 7.80227L9.19804 7.8105L9.19508 7.81916L9.18917 7.83584L9.18601 7.8445L9.18284 7.85273L9.1765 7.86962L9.16975 7.88609L9.16616 7.89454L9.15898 7.91101L9.15518 7.91946L9.15159 7.92748L9.14779 7.93571L9.14378 7.94416L9.13997 7.95239L9.13575 7.96042L9.13174 7.96865L9.12752 7.97689L9.12308 7.98512L9.11443 8.00138L9.10978 8.0094L9.10513 8.01764L9.09542 8.03411L9.09078 8.04213L9.08064 8.0586L9.07536 8.06684L9.07008 8.07486L9.06459 8.0831L9.05932 8.09112L9.05361 8.09957L9.04791 8.1078L9.04221 8.11582L9.0363 8.12406L9.03018 8.13208L9.02405 8.14053L9.01772 8.14855L9.01138 8.15679L8.99829 8.17326L8.98478 8.18973L8.98267 8.19226ZM7.23373 8.52989C7.10514 8.49209 6.96958 8.54804 6.90497 8.66544C6.81945 8.82359 6.90032 9.01891 7.07241 9.07085L7.0912 9.07634L7.11231 9.08267L7.13364 9.08901L7.15476 9.09513L7.17587 9.10146L7.21852 9.11329L7.23964 9.1192L7.26096 9.1249L7.28208 9.13081L7.30319 9.13652L7.32452 9.14222L7.36675 9.1532L7.40898 9.16375L7.4303 9.16882L7.45142 9.1741L7.49365 9.18381L7.51455 9.18867L7.53567 9.1931L7.55678 9.19775L7.5779 9.20197L7.6197 9.21042L7.64082 9.21443L7.65011 9.21633C7.75273 9.23449 7.85492 9.19606 7.92059 9.11498C8.05383 8.9469 7.96134 8.70007 7.75062 8.6608L7.7447 8.65974L7.72718 8.65636L7.70944 8.65277L7.67355 8.6456L7.63723 8.63757L7.61865 8.63335L7.60049 8.62913L7.5817 8.6249L7.56312 8.62026L7.54432 8.61582L7.52553 8.61097L7.48731 8.60147L7.46831 8.5964L7.4491 8.59133L7.42967 8.58605L7.41046 8.58077L7.39082 8.57549L7.35155 8.56451L7.33191 8.55881L7.31206 8.55311L7.29221 8.5472L7.27237 8.5415L7.25252 8.53559L7.23373 8.52989ZM4.82114 8.26173C4.62013 8.39348 4.66278 8.69754 4.89251 8.76891C4.97338 8.79298 5.05699 8.78115 5.12794 8.73576L5.13069 8.73386L5.13744 8.72963L5.14441 8.72541L5.15159 8.72119L5.15898 8.7176L5.16658 8.71359L5.17418 8.71L5.18199 8.70641L5.19023 8.70282L5.19846 8.69944L5.2067 8.69627L5.21515 8.69331L5.22422 8.69015L5.2333 8.6874L5.24259 8.68466L5.2521 8.68212L5.26181 8.67959L5.27194 8.67727L5.28187 8.67494L5.29243 8.67304L5.30319 8.67093L5.32515 8.66755L5.33656 8.66608L5.34817 8.6646L5.3602 8.66333L5.37224 8.66249L5.38449 8.66164L5.39694 8.6608L5.40982 8.66016L5.42292 8.65974L5.43601 8.65953H5.46303L5.47676 8.65974L5.49091 8.65995L5.50484 8.66059C5.74492 8.66967 5.88618 8.3975 5.74027 8.20598C5.68854 8.13968 5.61316 8.10062 5.52891 8.09661L5.50906 8.09598L5.48879 8.09534L5.46852 8.09513H5.44846L5.42798 8.09534L5.40771 8.09555L5.38765 8.09619L5.36759 8.09724L5.34732 8.0983L5.32727 8.09978L5.28715 8.10358L5.26709 8.1059L5.24703 8.10843L5.22697 8.1116L5.20712 8.11477L5.18727 8.11836L5.16743 8.12237L5.14737 8.12659L5.12773 8.13124L5.10809 8.1363L5.08824 8.14179L5.06882 8.1475L5.04918 8.15362L5.02997 8.15995L4.99112 8.17431L4.9719 8.18234L4.9529 8.19036L4.93411 8.19902L4.91531 8.2081L4.89673 8.2176L4.87815 8.22752L4.85999 8.23787L4.84183 8.24864L4.82389 8.26025L4.82114 8.26173ZM4.40349 10.6768C4.42334 10.8297 4.55763 10.9372 4.71113 10.9228C4.86928 10.9072 4.98309 10.7651 4.96388 10.6072L4.9624 10.5956L4.95987 10.5757L4.9529 10.5162L4.95058 10.4967L4.94825 10.4769L4.94614 10.4573L4.94382 10.4376L4.94171 10.418L4.93981 10.3983L4.9377 10.3787L4.93558 10.3593L4.92988 10.301L4.92819 10.2818L4.92629 10.2626L4.92439 10.2431L4.92102 10.2049L4.91954 10.1857L4.91785 10.1667L4.91637 10.1479L4.91468 10.1289L4.9132 10.1099L4.91172 10.0911L4.91046 10.0723L4.9094 10.0599C4.90138 9.95408 4.83677 9.86329 4.73922 9.82106C4.54411 9.73808 4.3317 9.88968 4.34627 10.101L4.34732 10.1143L4.3488 10.134L4.35028 10.1538L4.35176 10.1739L4.35345 10.1937L4.35852 10.2539L4.36042 10.274L4.3621 10.2942L4.36781 10.3551L4.36992 10.3755L4.37182 10.396L4.37393 10.4163L4.37604 10.437L4.37815 10.4575L4.38026 10.4782L4.38259 10.4988L4.38491 10.5193L4.38723 10.54L4.38955 10.5609L4.39188 10.5816L4.39441 10.6023L4.39673 10.6232L4.39948 10.6443L4.40201 10.6652L4.40349 10.6768ZM4.97676 12.9351C5.06312 13.1363 5.33613 13.1661 5.46493 12.9889C5.52321 12.9068 5.53482 12.8052 5.49555 12.7123L5.48943 12.698L5.47422 12.6625L5.46683 12.645L5.45944 12.627L5.45205 12.6089L5.44487 12.5911L5.4377 12.573L5.43031 12.5548L5.42334 12.5369L5.41616 12.5185L5.38829 12.445L5.37477 12.4078L5.36823 12.3893L5.36147 12.3703L5.35471 12.3517L5.34817 12.3329L5.34162 12.3139L5.33529 12.2949L5.32895 12.2761L5.32241 12.2569L5.31629 12.2379L5.30995 12.2187L5.30657 12.2087C5.24196 12.0113 4.99766 11.9484 4.84458 12.0894C4.76519 12.1654 4.73563 12.2767 4.7692 12.3819L4.773 12.3935L4.77976 12.4142L4.78672 12.4351L4.79348 12.4558L4.80045 12.4765L4.81481 12.5178L4.82199 12.5383L4.82917 12.559L4.83656 12.5793L4.84373 12.5998L4.85134 12.6203L4.85873 12.6405L4.86633 12.661L4.87393 12.6813L4.88174 12.7015L4.88934 12.7216L4.89716 12.7419L4.90518 12.7619L4.91299 12.782L4.92102 12.8018L4.92925 12.8219L4.93727 12.8418L4.95374 12.8814L4.96219 12.9011L4.97042 12.9207L4.97676 12.9351ZM6.62604 14.6659C6.80742 14.755 7.01835 14.6323 7.03313 14.4313C7.03947 14.3164 6.97992 14.2115 6.87646 14.16L6.85746 14.1504L6.84458 14.1441L6.83149 14.1376L6.81861 14.131L6.79242 14.1179L6.76624 14.1044L6.75294 14.0977L6.73985 14.0907L6.72655 14.0839L6.68664 14.063L6.67313 14.0559L6.6594 14.0487L6.6461 14.0415L6.63259 14.0343L6.61886 14.0269L6.60535 14.0195L6.59162 14.0121L6.5779 14.0045L6.56417 13.9972L6.55024 13.9893L6.53651 13.9817L6.52279 13.9739L6.50864 13.9661L6.49471 13.9581L6.48077 13.9503L6.46683 13.9423L6.45269 13.9342L6.43854 13.926L6.4265 13.919L6.41468 13.9119L6.40307 13.9049C6.24555 13.8078 6.04052 13.8848 5.98478 14.0609C5.94677 14.1847 5.99618 14.3162 6.10577 14.3848L6.12203 14.3945L6.13892 14.4047L6.1556 14.4146L6.17101 14.4235L6.18601 14.4321L6.21641 14.4494L6.23161 14.4579L6.24639 14.4663L6.26139 14.4746L6.27638 14.483L6.29116 14.491L6.30615 14.4993L6.32093 14.5075L6.33571 14.5155L6.35028 14.5233L6.36485 14.5314L6.39399 14.547L6.40856 14.5546L6.42291 14.5622L6.43748 14.5698L6.45163 14.5774L6.48035 14.5922L6.49428 14.5994L6.50864 14.6067L6.52279 14.6139L6.55066 14.6283L6.5646 14.635L6.57853 14.6422L6.59247 14.649L6.60598 14.6559L6.62013 14.6627L6.62604 14.6659ZM8.28989 15.779C8.38512 16.005 8.69952 16.0128 8.80615 15.7915C8.84014 15.7182 8.84247 15.638 8.81164 15.563C8.80847 15.5548 8.80467 15.5466 8.80129 15.5383C8.71324 15.335 8.59606 15.1553 8.43601 15.001C8.34162 14.9106 8.19804 14.8962 8.08782 14.967C7.93432 15.0668 7.91299 15.2805 8.04454 15.4078C8.15518 15.5159 8.23035 15.6361 8.28968 15.7782L8.28989 15.779ZM7.26645 16.9203C7.04369 16.9915 6.99682 17.2847 7.18812 17.4203C7.26075 17.4712 7.35028 17.4851 7.43516 17.4589L7.45036 17.4541L7.46789 17.4486L7.4852 17.4433L7.50252 17.4376L7.51962 17.4319L7.53693 17.4262L7.57114 17.4148L7.58803 17.4091L7.60514 17.4032L7.62182 17.3975L7.6385 17.3916L7.65539 17.3855L7.67186 17.3795L7.68854 17.3734L7.70501 17.3673L7.72148 17.3614L7.754 17.3487L7.77025 17.3426L7.80235 17.3299L7.8184 17.3234L7.83444 17.317L7.85028 17.3105L7.8659 17.304L7.89715 17.2907L7.91278 17.2839L7.94361 17.2704L7.95881 17.2636L7.98921 17.2497L7.99851 17.2455C8.20691 17.1473 8.2162 16.8538 8.01434 16.7425C7.93474 16.6986 7.84078 16.6965 7.75843 16.7345L7.75167 16.7377L7.73921 16.7434L7.72655 16.7491L7.71345 16.755L7.70057 16.7607L7.67439 16.7721L7.66109 16.7776L7.64779 16.7835L7.63427 16.789L7.60682 16.8002L7.57938 16.8111L7.53693 16.8276L7.52279 16.8329L7.50822 16.8384L7.49386 16.8436L7.46451 16.8542L7.44994 16.8595L7.43495 16.8648L7.42017 16.8698L7.38998 16.8804L7.37456 16.8855L7.35936 16.8905L7.31312 16.9057L7.29728 16.9106L7.28166 16.9157L7.26645 16.9203ZM5.10999 17.2936C4.85746 17.3128 4.75484 17.6253 4.9472 17.7904C5.00421 17.8384 5.07494 17.8618 5.14948 17.8567C5.26413 17.8487 5.37984 17.8415 5.49407 17.8303L5.50484 17.8293L5.52574 17.827L5.54644 17.8244L5.56734 17.8221L5.60873 17.8173L5.62963 17.8147L5.67101 17.8097L5.71282 17.8046L5.7276 17.8025C5.85788 17.7856 5.95818 17.6832 5.97275 17.5527C5.99154 17.3709 5.83761 17.2203 5.65623 17.2427L5.64209 17.2444L5.60197 17.2495L5.58191 17.2518L5.56185 17.2543L5.54179 17.2567L5.52152 17.2592L5.46134 17.2662L5.44107 17.2685C5.34521 17.278 5.24745 17.2839 5.15117 17.2907L5.10999 17.2936ZM2.86105 17.4279C2.73352 17.4347 2.62815 17.5235 2.59944 17.6477C2.55911 17.8306 2.70227 18.0001 2.88913 17.9915L2.89357 17.9912L2.90877 17.9906L2.92397 17.9898L2.93939 17.9889L2.9548 17.9883L2.97 17.9874L2.98521 17.9868L3.01603 17.9851L3.03145 17.9845L3.04665 17.9836L3.07748 17.982L3.09289 17.9813L3.10852 17.9805L3.12372 17.9796L3.13913 17.9788L3.15476 17.9779L3.16996 17.9771L3.18559 17.9765L3.20121 17.9756L3.24745 17.9731L3.26308 17.9722L3.27828 17.9714L3.2939 17.9705L3.30932 17.9697L3.32494 17.9689L3.34036 17.968L3.35598 17.9672L3.40222 17.9646L3.41785 17.9638L3.44868 17.9621L3.45459 17.9619C3.67629 17.9484 3.79665 17.7003 3.66996 17.5178C3.61316 17.4378 3.52152 17.3931 3.42334 17.3983L3.41764 17.3985L3.40201 17.3994L3.38681 17.4002L3.2635 17.407L3.2483 17.4078L3.23267 17.4087L3.21726 17.4095L3.20205 17.4104L3.18664 17.411L3.17102 17.4118L3.14061 17.4135L3.12499 17.4144L3.10978 17.4152L3.09437 17.4159L3.06354 17.4176L3.04834 17.4184L3.03292 17.4192L3.01772 17.4199L3.00252 17.4207L2.98711 17.4216L2.9719 17.4222L2.9567 17.423L2.9415 17.4237L2.92608 17.4245L2.91109 17.4254L2.89589 17.426L2.86548 17.4277L2.86105 17.4279ZM15.0504 6.18677C15.2962 6.13293 15.3556 5.81198 15.1453 5.67389C15.0817 5.63272 15.0067 5.61899 14.9326 5.63462C14.7964 5.66376 14.6607 5.70387 14.5255 5.73892C14.4768 5.75138 14.4278 5.76363 14.379 5.77545C14.2466 5.80734 14.1569 5.92642 14.1624 6.06219C14.1708 6.23998 14.3368 6.36498 14.5099 6.32444C14.6636 6.28812 14.815 6.24462 14.9683 6.20577C14.9958 6.19923 15.0228 6.19268 15.0504 6.18677Z"
                                                fill="#389CFF" />
                                        </g>
                                        <mask id="mask2_35_74" style="mask-type:luminance" maskUnits="userSpaceOnUse"
                                            x="0" y="11" width="4" height="7">
                                            <path d="M0 11.7425H3.96136V17.5262H0V11.7425Z" fill="white" />
                                        </mask>
                                        <g mask="url(#mask2_35_74)">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M1.97429 12.771C1.52581 12.771 1.162 13.1344 1.162 13.5828C1.162 14.0313 1.52581 14.3949 1.97429 14.3949C2.42298 14.3949 2.78679 14.0313 2.78679 13.5828C2.78679 13.1344 2.42298 12.771 1.97429 12.771ZM1.97429 11.7543C3.06255 11.7543 3.94473 12.6358 3.94473 13.7235C3.94473 14.8111 2.45845 16.8216 1.97429 17.5216C1.56002 16.9469 0.00427246 14.8111 0.00427246 13.7235C0.00427246 12.6358 0.88624 11.7543 1.97429 11.7543Z"
                                                fill="#389CFF" />
                                        </g>
                                    </svg> {{ __('messages.route') }}</a>
                            </div>
                            <div class="col-12 p-1">
                                <a href="javascript:void(0)" id="show-date-selectors-btn"><svg width="16"
                                        height="16" viewBox="0 0 16 16" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <mask id="mask0_35_95" style="mask-type:luminance" maskUnits="userSpaceOnUse"
                                            x="0" y="0" width="16" height="16">
                                            <path d="M0 0H16V16H0V0Z" fill="white" />
                                        </mask>
                                        <g mask="url(#mask0_35_95)">
                                            <path
                                                d="M14.88 1.91995H13.44V0.31983C13.44 0.143326 13.2969 0 13.12 0C12.9431 0 12.8 0.143326 12.8 0.31983V1.91995H3.20004V0.31983C3.20004 0.143326 3.05671 0 2.88002 0C2.70332 0 2.55999 0.143326 2.55999 0.31983V1.91995H1.11998C0.502315 1.91995 0 2.42226 0 3.03993V14.8798C0 15.4975 0.502315 16 1.11998 16H14.88C15.4977 16 16 15.4975 16 14.8798V3.03993C16 2.42226 15.4977 1.91995 14.88 1.91995ZM1.11998 2.55999H2.55999V3.51987C2.55999 3.69657 2.70332 3.83989 2.88002 3.83989C3.05671 3.83989 3.20004 3.69657 3.20004 3.51987V2.55999H12.8V3.51987C12.8 3.69657 12.9431 3.83989 13.12 3.83989C13.2969 3.83989 13.44 3.69657 13.44 3.51987V2.55999H14.88C15.1447 2.55999 15.36 2.77527 15.36 3.03993V5.11998H0.640046V3.03993C0.640046 2.77527 0.855324 2.55999 1.11998 2.55999ZM14.88 15.36H1.11998C0.855324 15.36 0.640046 15.1445 0.640046 14.8798V5.75984H15.36V14.8798C15.36 15.1445 15.1447 15.36 14.88 15.36Z"
                                                fill="#389CFF" />
                                        </g>
                                    </svg> {{ __('messages.navigate_date') }}</a>

                                <!-- Date selectors -->
                                <div class="row mt-3 d-none" id="date-selectors">
                                    <div class="col-5">
                                        <div class="mb-3">
                                            <label for="start-date" class="form-label">From Date</label>
                                            <input type="date" class="form-control" id="start-date"
                                                value="{{ $from }}" name="start_date">
                                        </div>
                                    </div>
                                    <div class="col-5">
                                        <div class="mb-3">
                                            <label for="end-date" class="form-label">To Date</label>
                                            <input type="date" class="form-control" id="end-date"
                                                value="{{ $to }}" name="end_date">
                                        </div>
                                    </div>
                                    <button id="date_navigate" class="btn btn-primary"
                                        style="margin-top:25px; height:40px; width:45px;  ">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 mb-5">
                <div class="card">
                    {{-- <div class="card-header">
                  <h4 class="card-title">Always responsive</h4>
                </div> --}}
                    <div class="card-content">
                        <!-- table responsive -->
                        <div class="table-responsive scroll-inner p-5">
                            <table id="forklift_table" class="table mb-0">
                                <thead class="text-white">
                                    <tr>
                                        {{-- <th class="th-lg" scope="col">#</th> --}}
                                        {{-- <th class="th-lg" scope="col">
                                            <div><svg width="32" height="22" viewBox="0 0 32 22"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1041" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0"
                                                        width="27" height="19">
                                                        <path d="M0 0H26.6164V18.9268H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1041)">
                                                        <path
                                                            d="M3.0775 16.4642C4.43678 16.4642 5.54733 17.5257 5.62409 18.8629H11.2174C11.2941 17.5257 12.4047 16.4642 13.764 16.4642C15.1229 16.4642 16.2335 17.5257 16.3102 18.8629H17.6227V18.0143H18.1034V17.3768L26.6083 16.8256V16.2718H18.5287V12.6259H18.1034V1.51643H16.8831V15.7625H15.8009V11.1493L11.9659 0.584432H8.97914V0H3.77361V0.584432H3.15689V11.4814H1.059V12.5775H6.78966V12.9903H1.059V13.4749H0.0235596V18.2357H0.647195C0.97565 17.2085 1.93927 16.4642 3.0775 16.4642ZM4.2658 10.5372V1.69169H11.1881L14.0183 9.48861H13.0471L11.7076 8.19259L12.5523 7.32286L12.1909 6.97332L10.1813 9.04255L10.543 9.39209L11.3571 8.55366L12.89 10.0368V12.8842H12.4847L11.138 10.5376H4.2658V10.5372Z"
                                                            fill="white" />
                                                    </g>
                                                    <mask id="mask1_2_1041" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="1" y="16"
                                                        width="5" height="5">
                                                        <path d="M1.06226 16.9868H5.11045V20.9998H1.06226V16.9868Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_2_1041)">
                                                        <path
                                                            d="M3.07772 17.0177C1.97705 17.0177 1.0813 17.9121 1.0813 19.0108C1.0813 20.1099 1.97672 21.004 3.07772 21.004C4.17872 21.004 5.07415 20.1099 5.07415 19.0108C5.07415 17.9121 4.17872 17.0177 3.07772 17.0177ZM4.18696 19.0108C4.18696 19.6216 3.68917 20.1181 3.07772 20.1181C2.46595 20.1181 1.96849 19.6216 1.96849 19.0108C1.96849 18.4004 2.46595 17.9036 3.07772 17.9036C3.6895 17.9036 4.18696 18.4004 4.18696 19.0108Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M3.45645 19.0108C3.45645 19.0355 3.45414 19.0602 3.4492 19.0846C3.44426 19.1089 3.43734 19.1323 3.42779 19.1554C3.41823 19.1785 3.40637 19.2002 3.39254 19.221C3.3787 19.2414 3.36322 19.2605 3.34543 19.2783C3.32797 19.2957 3.30886 19.3112 3.2881 19.3251C3.26735 19.3389 3.24561 19.3508 3.22254 19.36C3.19948 19.3695 3.17609 19.3768 3.15139 19.3817C3.12701 19.3867 3.10263 19.389 3.07759 19.389C3.05288 19.389 3.02817 19.3867 3.00379 19.3817C2.97942 19.3768 2.9557 19.3695 2.93263 19.36C2.90957 19.3508 2.88783 19.3389 2.86708 19.3251C2.84632 19.3112 2.82721 19.2957 2.80975 19.2783C2.79196 19.2605 2.77648 19.2414 2.76264 19.221C2.74881 19.2002 2.73695 19.1785 2.72772 19.1554C2.71817 19.1323 2.71092 19.1089 2.70598 19.0846C2.70104 19.0602 2.69873 19.0355 2.69873 19.0108C2.69873 18.9857 2.70104 18.9614 2.70598 18.937C2.71092 18.9126 2.71817 18.8889 2.72772 18.8658C2.73695 18.8431 2.74881 18.8213 2.76264 18.8006C2.77648 18.7798 2.79196 18.7607 2.80975 18.7433C2.82721 18.7258 2.84632 18.71 2.86708 18.6962C2.88783 18.6823 2.90957 18.6708 2.93263 18.6612C2.9557 18.6517 2.97942 18.6448 3.00379 18.6398C3.02817 18.6349 3.05288 18.6326 3.07759 18.6326C3.10263 18.6326 3.12701 18.6349 3.15139 18.6398C3.17609 18.6448 3.19948 18.6517 3.22254 18.6612C3.24561 18.6708 3.26735 18.6823 3.2881 18.6962C3.30886 18.71 3.32797 18.7258 3.34543 18.7433C3.36322 18.7607 3.3787 18.7798 3.39254 18.8006C3.40637 18.8213 3.41823 18.8431 3.42779 18.8658C3.43734 18.8889 3.44426 18.9126 3.4492 18.937C3.45414 18.9614 3.45645 18.9857 3.45645 19.0108Z"
                                                        fill="white" />
                                                    <path
                                                        d="M13.7641 17.0176C12.6631 17.0176 11.7673 17.912 11.7673 19.0107C11.7673 20.1097 12.6631 21.0038 13.7641 21.0038C14.8648 21.0038 15.7605 20.1097 15.7605 19.0107C15.7605 17.912 14.8648 17.0176 13.7641 17.0176ZM14.873 19.0107C14.873 19.6215 14.3755 20.118 13.7641 20.118C13.1523 20.118 12.6549 19.6215 12.6549 19.0107C12.6549 18.4003 13.1523 17.9035 13.7641 17.9035C14.3755 17.9035 14.873 18.4003 14.873 19.0107Z"
                                                        fill="white" />
                                                    <path
                                                        d="M14.1431 19.0108C14.1431 19.0355 14.1404 19.0602 14.1358 19.0846C14.1309 19.1089 14.1236 19.1323 14.1141 19.1554C14.1045 19.1785 14.093 19.2002 14.0791 19.221C14.0653 19.2414 14.0495 19.2605 14.032 19.2783C14.0142 19.2957 13.9951 19.3112 13.9744 19.3251C13.954 19.3389 13.9319 19.3508 13.9092 19.36C13.8861 19.3695 13.8624 19.3768 13.838 19.3817C13.8136 19.3867 13.7889 19.389 13.7642 19.389C13.7392 19.389 13.7145 19.3867 13.6901 19.3817C13.6657 19.3768 13.642 19.3695 13.6189 19.36C13.5962 19.3508 13.5741 19.3389 13.5537 19.3251C13.5329 19.3112 13.5138 19.2957 13.496 19.2783C13.4786 19.2605 13.4628 19.2414 13.4489 19.221C13.4351 19.2002 13.4236 19.1785 13.414 19.1554C13.4044 19.1323 13.3972 19.1089 13.3926 19.0846C13.3876 19.0602 13.385 19.0355 13.385 19.0108C13.385 18.9857 13.3876 18.9614 13.3926 18.937C13.3972 18.9126 13.4044 18.8889 13.414 18.8658C13.4236 18.8431 13.4351 18.8213 13.4489 18.8006C13.4628 18.7798 13.4786 18.7607 13.496 18.7433C13.5138 18.7258 13.5329 18.71 13.5537 18.6962C13.5741 18.6823 13.5962 18.6708 13.6189 18.6612C13.642 18.6517 13.6657 18.6448 13.6901 18.6398C13.7145 18.6349 13.7392 18.6326 13.7642 18.6326C13.7889 18.6326 13.8136 18.6349 13.838 18.6398C13.8624 18.6448 13.8861 18.6517 13.9092 18.6612C13.9319 18.6708 13.954 18.6823 13.9744 18.6962C13.9951 18.71 14.0142 18.7258 14.032 18.7433C14.0495 18.7607 14.0653 18.7798 14.0791 18.8006C14.093 18.8213 14.1045 18.8431 14.1141 18.8658C14.1236 18.8889 14.1309 18.9126 14.1358 18.937C14.1404 18.9614 14.1431 18.9857 14.1431 19.0108Z"
                                                        fill="white" />
                                                    <path
                                                        d="M25.4692 2.65186C25.1948 2.65153 24.9217 2.66932 24.6496 2.70523C24.3775 2.74081 24.109 2.79451 23.8441 2.866C23.5792 2.93716 23.3203 3.02578 23.0669 3.1312C22.8136 3.23695 22.5685 3.35884 22.3316 3.49688C22.0944 3.63492 21.8674 3.78811 21.6507 3.95612C21.4339 4.12447 21.229 4.30599 21.0363 4.50135C20.8435 4.69638 20.6646 4.9036 20.4993 5.12235C20.3339 5.34143 20.1837 5.57007 20.0486 5.80891C19.9135 6.04776 19.7946 6.29451 19.6921 6.54884C19.5897 6.8035 19.5047 7.06376 19.4365 7.32962C19.3686 7.59515 19.3185 7.86431 19.2859 8.13676C19.2536 8.4092 19.2395 8.68264 19.2431 8.95707C19.2471 9.23116 19.2688 9.50427 19.3087 9.77573C19.3489 10.0472 19.4065 10.3147 19.4816 10.5786C19.5571 10.8421 19.6496 11.1001 19.759 11.3515C19.8684 11.6032 19.9939 11.8463 20.1356 12.0815L19.2576 14.7144C19.2504 14.7368 19.2454 14.7595 19.2434 14.7829C19.2415 14.8067 19.2424 14.8297 19.2461 14.8531C19.2494 14.8762 19.2556 14.8986 19.2645 14.9203C19.2734 14.9421 19.2849 14.9625 19.2984 14.9816C19.3123 15.0007 19.3281 15.0178 19.3459 15.0333C19.3637 15.0485 19.3831 15.0616 19.4039 15.0722C19.425 15.0831 19.4467 15.091 19.4698 15.0966C19.4925 15.1022 19.5156 15.1048 19.5393 15.1048C19.5712 15.1048 19.6025 15.0999 19.6328 15.0896L22.2661 14.212C22.3685 14.2733 22.4726 14.3319 22.5784 14.3873C22.6841 14.443 22.7912 14.4953 22.8999 14.5447C23.0086 14.5938 23.119 14.6403 23.2304 14.6831C23.3417 14.7263 23.4544 14.7658 23.568 14.8024C23.6817 14.8389 23.7963 14.8722 23.912 14.9022C24.0276 14.9318 24.1439 14.9585 24.2612 14.9819C24.3781 15.005 24.4961 15.0247 24.6143 15.0412C24.7326 15.0577 24.8512 15.0709 24.9701 15.0804C25.0894 15.09 25.2087 15.0962 25.3279 15.0989C25.4472 15.1015 25.5668 15.1008 25.686 15.0969C25.8053 15.0926 25.9245 15.085 26.0435 15.0742C26.1624 15.0633 26.281 15.0488 26.3989 15.031C26.5172 15.0132 26.6345 14.9921 26.7514 14.9674C26.8684 14.943 26.9844 14.915 27.0997 14.8837C27.215 14.8524 27.3293 14.8179 27.4423 14.7803C27.5556 14.7424 27.6679 14.7012 27.7786 14.6571C27.8897 14.6126 27.999 14.5652 28.1074 14.5148C28.2155 14.464 28.3222 14.4107 28.4273 14.3537C28.5324 14.297 28.6358 14.2374 28.7373 14.1748C28.8391 14.1122 28.9389 14.0466 29.0368 13.9781C29.1346 13.9096 29.2305 13.8384 29.3244 13.7646C29.4179 13.6908 29.5095 13.6141 29.5991 13.535C29.6884 13.4556 29.7754 13.3739 29.8601 13.2899C29.9447 13.2056 30.0271 13.1189 30.1068 13.03C30.1865 12.941 30.2636 12.8501 30.3381 12.7565C30.4125 12.6633 30.484 12.5678 30.5532 12.4702C30.6221 12.3727 30.6883 12.2732 30.7515 12.1721C30.8145 12.0706 30.8747 11.9678 30.9321 11.8631C30.9894 11.758 31.0437 11.6519 31.0948 11.5439C31.1462 11.4361 31.1943 11.3268 31.2391 11.2161C31.2839 11.1054 31.3258 10.9934 31.364 10.8804C31.4025 10.7674 31.4378 10.6534 31.4697 10.5381C31.5013 10.4231 31.53 10.3071 31.5554 10.1905C31.5804 10.0739 31.6022 9.95627 31.6206 9.83833C31.6394 9.72039 31.6542 9.60212 31.6661 9.48319C31.6776 9.36426 31.6858 9.24533 31.6904 9.12574C31.6954 9.00648 31.6967 8.88723 31.6947 8.76764C31.6924 8.64838 31.6872 8.52912 31.6783 8.40986C31.669 8.29093 31.6568 8.17234 31.641 8.05374C31.6252 7.93547 31.6061 7.81753 31.5834 7.70024C31.561 7.58296 31.5349 7.46667 31.5056 7.3507C31.4766 7.23507 31.444 7.12009 31.4081 7.00611C31.3722 6.89212 31.333 6.77945 31.2905 6.66777C31.2483 6.55609 31.2029 6.44572 31.1541 6.33668C31.1054 6.22763 31.0533 6.12024 30.9986 6.01415C30.9436 5.90807 30.8856 5.80364 30.8247 5.70118C30.7637 5.5984 30.7001 5.49726 30.6333 5.39843C30.5667 5.29926 30.4972 5.20241 30.4247 5.1072C30.3526 5.01232 30.2775 4.91942 30.1997 4.82849C30.122 4.73789 30.0419 4.6496 29.9592 4.56329C29.8765 4.4773 29.7912 4.39362 29.7036 4.31225C29.6163 4.23121 29.5263 4.15247 29.4341 4.07637C29.3422 4.0006 29.248 3.92713 29.1514 3.85663C29.0552 3.7858 28.9571 3.71827 28.8569 3.65304C28.7564 3.58814 28.6546 3.5262 28.5509 3.46723C28.4471 3.40793 28.3417 3.35193 28.2346 3.29889C28.1275 3.24585 28.0191 3.1961 27.9091 3.14932C27.7994 3.10254 27.6884 3.05872 27.5757 3.01853C27.4634 2.97801 27.35 2.94111 27.2354 2.90718C27.1211 2.87325 27.0054 2.84294 26.8891 2.81559C26.7729 2.78825 26.6559 2.76453 26.5383 2.7441C26.4207 2.72368 26.3024 2.70655 26.1838 2.69271C26.0652 2.6792 25.9463 2.66899 25.827 2.66207C25.7078 2.65515 25.5885 2.65186 25.4692 2.65186ZM25.4692 14.5118C24.9365 14.5115 24.4147 14.4367 23.9034 14.2881C23.3921 14.1392 22.9118 13.9218 22.4624 13.6361C22.414 13.6055 22.361 13.5904 22.3036 13.5904C22.2717 13.59 22.2404 13.5953 22.2101 13.6055L20.0077 14.3395L20.7417 12.1375C20.7559 12.0953 20.7602 12.0522 20.7549 12.0077C20.7493 11.9636 20.7348 11.9227 20.7111 11.8852C20.6561 11.7979 20.6037 11.7092 20.5533 11.619C20.5032 11.5287 20.4558 11.4374 20.4106 11.3445C20.3655 11.252 20.323 11.1581 20.2828 11.0629C20.243 10.9677 20.2057 10.8715 20.1711 10.7746C20.1362 10.6774 20.1043 10.5792 20.0749 10.4804C20.046 10.3816 20.0193 10.2818 19.9956 10.1816C19.9718 10.0811 19.9507 9.98032 19.9323 9.87852C19.9142 9.77705 19.8987 9.67525 19.8862 9.5728C19.8733 9.47034 19.8634 9.36788 19.8565 9.26477C19.8496 9.16198 19.8453 9.05887 19.844 8.95575C19.8427 8.85263 19.844 8.74952 19.8486 8.6464C19.8529 8.54329 19.8598 8.4405 19.87 8.33805C19.8799 8.23526 19.8928 8.1328 19.9082 8.031C19.9237 7.92888 19.9422 7.82741 19.9636 7.7266C19.9847 7.62579 20.0084 7.52531 20.0351 7.42582C20.0618 7.326 20.0914 7.22716 20.1234 7.12932C20.1557 7.03114 20.1903 6.93429 20.2278 6.83809C20.2654 6.74189 20.3052 6.64701 20.3481 6.55312C20.3906 6.45923 20.436 6.36633 20.4838 6.27507C20.5316 6.18349 20.5816 6.09355 20.6343 6.00493C20.6871 5.91631 20.7424 5.82901 20.7997 5.74335C20.8574 5.65803 20.917 5.57402 20.9793 5.49166C21.0415 5.4093 21.1058 5.32858 21.1723 5.24985C21.2389 5.17111 21.3074 5.09402 21.3782 5.01924C21.4491 4.94412 21.5219 4.87099 21.5966 4.80016C21.6714 4.729 21.7482 4.66014 21.8269 4.59327C21.9053 4.52639 21.9857 4.46182 22.0677 4.39955C22.1501 4.33696 22.2338 4.277 22.3191 4.21902C22.4048 4.16137 22.4917 4.10602 22.58 4.05298C22.6687 3.99994 22.7586 3.94954 22.8498 3.90144C22.9411 3.85334 23.0337 3.80788 23.1272 3.76472C23.2211 3.72189 23.316 3.68137 23.4119 3.64381C23.5081 3.60593 23.6049 3.57068 23.7028 3.53839C23.8006 3.50611 23.8994 3.47613 23.9989 3.44911C24.0984 3.4221 24.1989 3.39805 24.2997 3.3763C24.4005 3.35489 24.502 3.33611 24.6038 3.3203C24.7059 3.30449 24.8081 3.29131 24.9108 3.2811C25.0133 3.27055 25.1161 3.26331 25.2192 3.25869C25.3223 3.25375 25.4254 3.2521 25.5285 3.25309C25.6317 3.25408 25.7348 3.25803 25.8376 3.26462C25.9407 3.27121 26.0431 3.28077 26.1456 3.29329C26.248 3.30547 26.3502 3.32063 26.4516 3.33842C26.5531 3.35654 26.6543 3.37729 26.7547 3.40068C26.8552 3.42407 26.9547 3.45043 27.0539 3.47942C27.1527 3.50841 27.2509 3.54004 27.3481 3.5743C27.4456 3.60856 27.5418 3.64579 27.637 3.68532C27.7322 3.72486 27.8261 3.76735 27.919 3.81216C28.0119 3.85696 28.1035 3.90407 28.1941 3.95415C28.2843 4.00389 28.373 4.05628 28.4606 4.11096C28.5479 4.16565 28.6339 4.22264 28.7182 4.28227C28.8022 4.34157 28.8849 4.40351 28.966 4.46742C29.0467 4.53133 29.1257 4.59755 29.2032 4.66607C29.2802 4.73427 29.3557 4.80477 29.4291 4.87725C29.5023 4.94972 29.5738 5.02418 29.643 5.10061C29.7125 5.17704 29.7793 5.25512 29.8446 5.33517C29.9095 5.41523 29.9721 5.49726 30.0327 5.58061C30.0933 5.66429 30.1513 5.74928 30.2073 5.83626C30.263 5.9229 30.3163 6.01119 30.3674 6.1008C30.4185 6.19041 30.4669 6.28133 30.5127 6.37391C30.5588 6.46615 30.602 6.55971 30.6428 6.65459C30.6837 6.74914 30.7219 6.84501 30.7575 6.94187C30.793 7.03872 30.826 7.13624 30.856 7.23507C30.8863 7.33357 30.9136 7.43307 30.9383 7.53322C30.963 7.63337 30.9851 7.73418 31.0042 7.83532C31.0237 7.93678 31.0398 8.03858 31.0536 8.14071C31.0671 8.24317 31.078 8.34562 31.0859 8.44841C31.0938 8.55119 31.0988 8.65431 31.1011 8.75743C31.1034 8.86054 31.103 8.96366 31.0994 9.06677C31.0961 9.16989 31.0899 9.27267 31.081 9.37546C31.0718 9.47825 31.0599 9.5807 31.0454 9.68283C31.0306 9.78496 31.0131 9.88643 30.993 9.98757C30.9726 10.0887 30.9499 10.1892 30.9238 10.289C30.8981 10.3892 30.8698 10.488 30.8385 10.5865C30.8072 10.6847 30.7733 10.7822 30.7367 10.8787C30.7001 10.9749 30.6609 11.0704 30.6191 11.1647C30.5773 11.2589 30.5328 11.3521 30.486 11.444C30.4392 11.5356 30.3898 11.6262 30.3378 11.7155C30.2857 11.8044 30.2317 11.8921 30.1747 11.9784C30.118 12.0644 30.059 12.149 29.9978 12.2317C29.9362 12.3148 29.8726 12.3958 29.8067 12.4752C29.7411 12.5546 29.6729 12.6323 29.6028 12.7081C29.5329 12.7835 29.4608 12.8573 29.3867 12.9292C29.3125 13.0007 29.2364 13.0705 29.1583 13.138C29.0803 13.2056 29.0005 13.2708 28.9192 13.3337C28.8375 13.397 28.7541 13.4579 28.6695 13.5166C28.5845 13.5749 28.4981 13.6312 28.4099 13.6849C28.3219 13.7389 28.2326 13.7903 28.1417 13.8391C28.0511 13.8878 27.9588 13.9343 27.8656 13.9781C27.7721 14.0219 27.6775 14.0631 27.582 14.102C27.4864 14.1405 27.3896 14.1764 27.2921 14.2097C27.1945 14.2433 27.096 14.2739 26.9965 14.3016C26.8974 14.3296 26.7976 14.3547 26.6967 14.3774C26.5959 14.3998 26.4948 14.4192 26.393 14.436C26.2912 14.4532 26.1891 14.467 26.0866 14.4782C25.9842 14.4894 25.8814 14.498 25.7783 14.5036C25.6755 14.5092 25.5724 14.5118 25.4692 14.5118ZM25.7657 12.1398C25.7657 12.179 25.7582 12.2169 25.743 12.2535C25.7279 12.2897 25.7064 12.3217 25.6788 12.3497C25.6511 12.3773 25.6188 12.3988 25.5826 12.4139C25.5463 12.4287 25.5084 12.4363 25.4692 12.4363C25.4297 12.4363 25.3918 12.4287 25.3556 12.4139C25.3193 12.3988 25.2874 12.3773 25.2594 12.3497C25.2317 12.3217 25.2103 12.2897 25.1951 12.2535C25.18 12.2169 25.1727 12.179 25.1727 12.1398C25.1727 12.1006 25.18 12.0627 25.1951 12.0265C25.2103 11.9899 25.2317 11.958 25.2594 11.9303C25.2874 11.9023 25.3193 11.8809 25.3556 11.866C25.3918 11.8509 25.4297 11.8433 25.4692 11.8433C25.5084 11.8433 25.5463 11.8509 25.5826 11.866C25.6188 11.8809 25.6511 11.9023 25.6788 11.9303C25.7064 11.958 25.7279 11.9899 25.743 12.0265C25.7582 12.0627 25.7657 12.1006 25.7657 12.1398ZM27.5115 7.31842C27.5306 7.42516 27.5411 7.53223 27.5434 7.64029C27.5457 7.74867 27.5398 7.85607 27.5253 7.96347C27.5111 8.07054 27.4884 8.17596 27.4578 8.27973C27.4268 8.38318 27.3883 8.48399 27.3418 8.5815C27.2953 8.67935 27.2416 8.77291 27.1807 8.86219C27.1198 8.95147 27.0525 9.03548 26.9784 9.11454C26.9043 9.19328 26.8249 9.26609 26.7396 9.33263C26.6543 9.39885 26.5643 9.45848 26.4698 9.51119C26.367 9.56193 26.2731 9.62551 26.1878 9.70194C26.1021 9.77837 26.0286 9.86501 25.9667 9.96121C25.9044 10.0577 25.8567 10.1605 25.8224 10.2699C25.7881 10.3793 25.7694 10.4913 25.7657 10.6059C25.7661 10.6465 25.7592 10.686 25.7443 10.7239C25.7298 10.7618 25.7087 10.7957 25.6814 10.8257C25.6537 10.8556 25.6214 10.8794 25.5849 10.8972C25.5483 10.9149 25.5098 10.9252 25.4692 10.9281C25.431 10.9311 25.3941 10.9261 25.3582 10.914C25.3223 10.9014 25.2904 10.8827 25.2624 10.857C25.2344 10.8313 25.2123 10.801 25.1968 10.7664C25.1813 10.7318 25.1731 10.6955 25.1727 10.6573V10.6059C25.1744 10.5223 25.1816 10.4392 25.1945 10.3569C25.2073 10.2745 25.2255 10.1931 25.2495 10.1131C25.2732 10.033 25.3022 9.95528 25.3368 9.87918C25.3711 9.80308 25.4106 9.72961 25.4547 9.65878C25.4992 9.58795 25.548 9.52075 25.6014 9.4565C25.6547 9.39226 25.7124 9.33197 25.774 9.27564C25.8356 9.21931 25.9005 9.16725 25.9693 9.11981C26.0379 9.07237 26.1094 9.02955 26.1838 8.99166C26.2599 8.94982 26.3317 8.90139 26.3996 8.84703C26.4671 8.79235 26.5294 8.73239 26.5867 8.66683C26.6437 8.6016 26.6948 8.53143 26.7396 8.45697C26.7844 8.38252 26.8223 8.30477 26.8536 8.22373C26.8845 8.14236 26.9083 8.05934 26.9251 7.97401C26.9415 7.88868 26.9504 7.80237 26.9517 7.71573C26.9531 7.62875 26.9468 7.54244 26.933 7.45646C26.9191 7.3708 26.898 7.28679 26.8694 7.20476C26.8407 7.12273 26.8051 7.04366 26.7626 6.96789C26.7201 6.89212 26.6714 6.82063 26.6164 6.75342C26.5613 6.68622 26.5011 6.62428 26.4352 6.56762C26.369 6.51095 26.2988 6.46055 26.224 6.4164C26.1492 6.37193 26.0711 6.3347 25.9898 6.30406C25.9084 6.27376 25.8247 6.25037 25.7394 6.23455C25.6541 6.21874 25.5677 6.2105 25.4808 6.20984C25.3938 6.20918 25.3075 6.2161 25.2218 6.2306C25.1362 6.24509 25.0525 6.26684 24.9708 6.29616C24.8888 6.32548 24.81 6.36139 24.7346 6.40454C24.6591 6.4477 24.588 6.49712 24.5211 6.55246C24.4542 6.60814 24.393 6.66909 24.3369 6.73531C24.2806 6.80185 24.2309 6.87268 24.1871 6.9478C24.1436 7.02291 24.1067 7.10132 24.077 7.18302C24.047 7.26439 24.0246 7.34807 24.0095 7.43372C23.9943 7.51938 23.9868 7.60536 23.9868 7.69234C23.9868 7.73154 23.9792 7.76943 23.964 7.80599C23.9489 7.84223 23.9275 7.87419 23.8998 7.90219C23.8721 7.92987 23.8398 7.95128 23.8036 7.96643C23.7673 7.98126 23.7295 7.98884 23.6903 7.98884C23.6507 7.98884 23.6128 7.98126 23.5766 7.96643C23.5404 7.95128 23.5084 7.92987 23.4804 7.90219C23.4527 7.87419 23.4313 7.84223 23.4162 7.80599C23.401 7.76943 23.3938 7.73154 23.3938 7.69234C23.3934 7.62843 23.3964 7.56451 23.4023 7.5006C23.4083 7.43669 23.4171 7.37344 23.429 7.31051C23.4405 7.24726 23.4554 7.18499 23.4728 7.12339C23.4903 7.06178 23.5107 7.00117 23.5338 6.94121C23.5572 6.88158 23.5829 6.82294 23.6115 6.76561C23.6402 6.70829 23.6711 6.65229 23.7051 6.59793C23.7387 6.54357 23.7749 6.49086 23.8138 6.43947C23.8523 6.3884 23.8932 6.33931 23.9363 6.29187C23.9795 6.24476 24.025 6.1993 24.0724 6.15614C24.1198 6.11299 24.1689 6.07214 24.2203 6.03359C24.2714 5.99505 24.3241 5.95914 24.3788 5.9252C24.4331 5.8916 24.4892 5.86063 24.5465 5.83197C24.6041 5.80364 24.6628 5.77794 24.7224 5.75488C24.782 5.73182 24.843 5.7114 24.9046 5.69394C24.9662 5.67648 25.0285 5.66198 25.0917 5.65045C25.1546 5.63859 25.2179 5.63002 25.2818 5.62409C25.3457 5.61849 25.4096 5.61553 25.4735 5.61586C25.5378 5.61586 25.6017 5.61882 25.6656 5.62508C25.7292 5.63101 25.7928 5.63991 25.8557 5.6521C25.9186 5.66396 25.9809 5.67878 26.0425 5.69624C26.1041 5.71403 26.1647 5.73446 26.2243 5.75785C26.284 5.78124 26.3426 5.80726 26.3999 5.83593C26.4572 5.86459 26.5129 5.89588 26.5673 5.92982C26.6216 5.96375 26.6743 5.99999 26.7254 6.03886C26.7765 6.07741 26.8256 6.11859 26.8727 6.16175C26.9201 6.20523 26.9652 6.25069 27.0081 6.29813C27.0512 6.34557 27.0918 6.39499 27.1303 6.44638C27.1688 6.49745 27.2048 6.55049 27.2384 6.60518C27.272 6.65953 27.3029 6.71587 27.3313 6.77319C27.3596 6.83051 27.3853 6.88915 27.408 6.94911C27.4311 7.00907 27.4512 7.06969 27.4683 7.13163C27.4858 7.19323 27.4999 7.2555 27.5115 7.31842Z"
                                                        fill="white" />
                                                </svg><span>{{ __('messages.device_status') }}</span></div>
                                        </th> --}}
                                        <th class="th-lg" scope="col">
                                            <div><svg width="32" height="22" viewBox="0 0 32 22"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1041" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="27"
                                                        height="19">
                                                        <path d="M0 0H26.6164V18.9268H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1041)">
                                                        <path
                                                            d="M3.0775 16.4642C4.43678 16.4642 5.54733 17.5257 5.62409 18.8629H11.2174C11.2941 17.5257 12.4047 16.4642 13.764 16.4642C15.1229 16.4642 16.2335 17.5257 16.3102 18.8629H17.6227V18.0143H18.1034V17.3768L26.6083 16.8256V16.2718H18.5287V12.6259H18.1034V1.51643H16.8831V15.7625H15.8009V11.1493L11.9659 0.584432H8.97914V0H3.77361V0.584432H3.15689V11.4814H1.059V12.5775H6.78966V12.9903H1.059V13.4749H0.0235596V18.2357H0.647195C0.97565 17.2085 1.93927 16.4642 3.0775 16.4642ZM4.2658 10.5372V1.69169H11.1881L14.0183 9.48861H13.0471L11.7076 8.19259L12.5523 7.32286L12.1909 6.97332L10.1813 9.04255L10.543 9.39209L11.3571 8.55366L12.89 10.0368V12.8842H12.4847L11.138 10.5376H4.2658V10.5372Z"
                                                            fill="white" />
                                                    </g>
                                                    <mask id="mask1_2_1041" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="1" y="16" width="5"
                                                        height="5">
                                                        <path d="M1.06226 16.9868H5.11045V20.9998H1.06226V16.9868Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_2_1041)">
                                                        <path
                                                            d="M3.07772 17.0177C1.97705 17.0177 1.0813 17.9121 1.0813 19.0108C1.0813 20.1099 1.97672 21.004 3.07772 21.004C4.17872 21.004 5.07415 20.1099 5.07415 19.0108C5.07415 17.9121 4.17872 17.0177 3.07772 17.0177ZM4.18696 19.0108C4.18696 19.6216 3.68917 20.1181 3.07772 20.1181C2.46595 20.1181 1.96849 19.6216 1.96849 19.0108C1.96849 18.4004 2.46595 17.9036 3.07772 17.9036C3.6895 17.9036 4.18696 18.4004 4.18696 19.0108Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M3.45645 19.0108C3.45645 19.0355 3.45414 19.0602 3.4492 19.0846C3.44426 19.1089 3.43734 19.1323 3.42779 19.1554C3.41823 19.1785 3.40637 19.2002 3.39254 19.221C3.3787 19.2414 3.36322 19.2605 3.34543 19.2783C3.32797 19.2957 3.30886 19.3112 3.2881 19.3251C3.26735 19.3389 3.24561 19.3508 3.22254 19.36C3.19948 19.3695 3.17609 19.3768 3.15139 19.3817C3.12701 19.3867 3.10263 19.389 3.07759 19.389C3.05288 19.389 3.02817 19.3867 3.00379 19.3817C2.97942 19.3768 2.9557 19.3695 2.93263 19.36C2.90957 19.3508 2.88783 19.3389 2.86708 19.3251C2.84632 19.3112 2.82721 19.2957 2.80975 19.2783C2.79196 19.2605 2.77648 19.2414 2.76264 19.221C2.74881 19.2002 2.73695 19.1785 2.72772 19.1554C2.71817 19.1323 2.71092 19.1089 2.70598 19.0846C2.70104 19.0602 2.69873 19.0355 2.69873 19.0108C2.69873 18.9857 2.70104 18.9614 2.70598 18.937C2.71092 18.9126 2.71817 18.8889 2.72772 18.8658C2.73695 18.8431 2.74881 18.8213 2.76264 18.8006C2.77648 18.7798 2.79196 18.7607 2.80975 18.7433C2.82721 18.7258 2.84632 18.71 2.86708 18.6962C2.88783 18.6823 2.90957 18.6708 2.93263 18.6612C2.9557 18.6517 2.97942 18.6448 3.00379 18.6398C3.02817 18.6349 3.05288 18.6326 3.07759 18.6326C3.10263 18.6326 3.12701 18.6349 3.15139 18.6398C3.17609 18.6448 3.19948 18.6517 3.22254 18.6612C3.24561 18.6708 3.26735 18.6823 3.2881 18.6962C3.30886 18.71 3.32797 18.7258 3.34543 18.7433C3.36322 18.7607 3.3787 18.7798 3.39254 18.8006C3.40637 18.8213 3.41823 18.8431 3.42779 18.8658C3.43734 18.8889 3.44426 18.9126 3.4492 18.937C3.45414 18.9614 3.45645 18.9857 3.45645 19.0108Z"
                                                        fill="white" />
                                                    <path
                                                        d="M13.7641 17.0176C12.6631 17.0176 11.7673 17.912 11.7673 19.0107C11.7673 20.1097 12.6631 21.0038 13.7641 21.0038C14.8648 21.0038 15.7605 20.1097 15.7605 19.0107C15.7605 17.912 14.8648 17.0176 13.7641 17.0176ZM14.873 19.0107C14.873 19.6215 14.3755 20.118 13.7641 20.118C13.1523 20.118 12.6549 19.6215 12.6549 19.0107C12.6549 18.4003 13.1523 17.9035 13.7641 17.9035C14.3755 17.9035 14.873 18.4003 14.873 19.0107Z"
                                                        fill="white" />
                                                    <path
                                                        d="M14.1431 19.0108C14.1431 19.0355 14.1404 19.0602 14.1358 19.0846C14.1309 19.1089 14.1236 19.1323 14.1141 19.1554C14.1045 19.1785 14.093 19.2002 14.0791 19.221C14.0653 19.2414 14.0495 19.2605 14.032 19.2783C14.0142 19.2957 13.9951 19.3112 13.9744 19.3251C13.954 19.3389 13.9319 19.3508 13.9092 19.36C13.8861 19.3695 13.8624 19.3768 13.838 19.3817C13.8136 19.3867 13.7889 19.389 13.7642 19.389C13.7392 19.389 13.7145 19.3867 13.6901 19.3817C13.6657 19.3768 13.642 19.3695 13.6189 19.36C13.5962 19.3508 13.5741 19.3389 13.5537 19.3251C13.5329 19.3112 13.5138 19.2957 13.496 19.2783C13.4786 19.2605 13.4628 19.2414 13.4489 19.221C13.4351 19.2002 13.4236 19.1785 13.414 19.1554C13.4044 19.1323 13.3972 19.1089 13.3926 19.0846C13.3876 19.0602 13.385 19.0355 13.385 19.0108C13.385 18.9857 13.3876 18.9614 13.3926 18.937C13.3972 18.9126 13.4044 18.8889 13.414 18.8658C13.4236 18.8431 13.4351 18.8213 13.4489 18.8006C13.4628 18.7798 13.4786 18.7607 13.496 18.7433C13.5138 18.7258 13.5329 18.71 13.5537 18.6962C13.5741 18.6823 13.5962 18.6708 13.6189 18.6612C13.642 18.6517 13.6657 18.6448 13.6901 18.6398C13.7145 18.6349 13.7392 18.6326 13.7642 18.6326C13.7889 18.6326 13.8136 18.6349 13.838 18.6398C13.8624 18.6448 13.8861 18.6517 13.9092 18.6612C13.9319 18.6708 13.954 18.6823 13.9744 18.6962C13.9951 18.71 14.0142 18.7258 14.032 18.7433C14.0495 18.7607 14.0653 18.7798 14.0791 18.8006C14.093 18.8213 14.1045 18.8431 14.1141 18.8658C14.1236 18.8889 14.1309 18.9126 14.1358 18.937C14.1404 18.9614 14.1431 18.9857 14.1431 19.0108Z"
                                                        fill="white" />
                                                    <path
                                                        d="M25.4692 2.65186C25.1948 2.65153 24.9217 2.66932 24.6496 2.70523C24.3775 2.74081 24.109 2.79451 23.8441 2.866C23.5792 2.93716 23.3203 3.02578 23.0669 3.1312C22.8136 3.23695 22.5685 3.35884 22.3316 3.49688C22.0944 3.63492 21.8674 3.78811 21.6507 3.95612C21.4339 4.12447 21.229 4.30599 21.0363 4.50135C20.8435 4.69638 20.6646 4.9036 20.4993 5.12235C20.3339 5.34143 20.1837 5.57007 20.0486 5.80891C19.9135 6.04776 19.7946 6.29451 19.6921 6.54884C19.5897 6.8035 19.5047 7.06376 19.4365 7.32962C19.3686 7.59515 19.3185 7.86431 19.2859 8.13676C19.2536 8.4092 19.2395 8.68264 19.2431 8.95707C19.2471 9.23116 19.2688 9.50427 19.3087 9.77573C19.3489 10.0472 19.4065 10.3147 19.4816 10.5786C19.5571 10.8421 19.6496 11.1001 19.759 11.3515C19.8684 11.6032 19.9939 11.8463 20.1356 12.0815L19.2576 14.7144C19.2504 14.7368 19.2454 14.7595 19.2434 14.7829C19.2415 14.8067 19.2424 14.8297 19.2461 14.8531C19.2494 14.8762 19.2556 14.8986 19.2645 14.9203C19.2734 14.9421 19.2849 14.9625 19.2984 14.9816C19.3123 15.0007 19.3281 15.0178 19.3459 15.0333C19.3637 15.0485 19.3831 15.0616 19.4039 15.0722C19.425 15.0831 19.4467 15.091 19.4698 15.0966C19.4925 15.1022 19.5156 15.1048 19.5393 15.1048C19.5712 15.1048 19.6025 15.0999 19.6328 15.0896L22.2661 14.212C22.3685 14.2733 22.4726 14.3319 22.5784 14.3873C22.6841 14.443 22.7912 14.4953 22.8999 14.5447C23.0086 14.5938 23.119 14.6403 23.2304 14.6831C23.3417 14.7263 23.4544 14.7658 23.568 14.8024C23.6817 14.8389 23.7963 14.8722 23.912 14.9022C24.0276 14.9318 24.1439 14.9585 24.2612 14.9819C24.3781 15.005 24.4961 15.0247 24.6143 15.0412C24.7326 15.0577 24.8512 15.0709 24.9701 15.0804C25.0894 15.09 25.2087 15.0962 25.3279 15.0989C25.4472 15.1015 25.5668 15.1008 25.686 15.0969C25.8053 15.0926 25.9245 15.085 26.0435 15.0742C26.1624 15.0633 26.281 15.0488 26.3989 15.031C26.5172 15.0132 26.6345 14.9921 26.7514 14.9674C26.8684 14.943 26.9844 14.915 27.0997 14.8837C27.215 14.8524 27.3293 14.8179 27.4423 14.7803C27.5556 14.7424 27.6679 14.7012 27.7786 14.6571C27.8897 14.6126 27.999 14.5652 28.1074 14.5148C28.2155 14.464 28.3222 14.4107 28.4273 14.3537C28.5324 14.297 28.6358 14.2374 28.7373 14.1748C28.8391 14.1122 28.9389 14.0466 29.0368 13.9781C29.1346 13.9096 29.2305 13.8384 29.3244 13.7646C29.4179 13.6908 29.5095 13.6141 29.5991 13.535C29.6884 13.4556 29.7754 13.3739 29.8601 13.2899C29.9447 13.2056 30.0271 13.1189 30.1068 13.03C30.1865 12.941 30.2636 12.8501 30.3381 12.7565C30.4125 12.6633 30.484 12.5678 30.5532 12.4702C30.6221 12.3727 30.6883 12.2732 30.7515 12.1721C30.8145 12.0706 30.8747 11.9678 30.9321 11.8631C30.9894 11.758 31.0437 11.6519 31.0948 11.5439C31.1462 11.4361 31.1943 11.3268 31.2391 11.2161C31.2839 11.1054 31.3258 10.9934 31.364 10.8804C31.4025 10.7674 31.4378 10.6534 31.4697 10.5381C31.5013 10.4231 31.53 10.3071 31.5554 10.1905C31.5804 10.0739 31.6022 9.95627 31.6206 9.83833C31.6394 9.72039 31.6542 9.60212 31.6661 9.48319C31.6776 9.36426 31.6858 9.24533 31.6904 9.12574C31.6954 9.00648 31.6967 8.88723 31.6947 8.76764C31.6924 8.64838 31.6872 8.52912 31.6783 8.40986C31.669 8.29093 31.6568 8.17234 31.641 8.05374C31.6252 7.93547 31.6061 7.81753 31.5834 7.70024C31.561 7.58296 31.5349 7.46667 31.5056 7.3507C31.4766 7.23507 31.444 7.12009 31.4081 7.00611C31.3722 6.89212 31.333 6.77945 31.2905 6.66777C31.2483 6.55609 31.2029 6.44572 31.1541 6.33668C31.1054 6.22763 31.0533 6.12024 30.9986 6.01415C30.9436 5.90807 30.8856 5.80364 30.8247 5.70118C30.7637 5.5984 30.7001 5.49726 30.6333 5.39843C30.5667 5.29926 30.4972 5.20241 30.4247 5.1072C30.3526 5.01232 30.2775 4.91942 30.1997 4.82849C30.122 4.73789 30.0419 4.6496 29.9592 4.56329C29.8765 4.4773 29.7912 4.39362 29.7036 4.31225C29.6163 4.23121 29.5263 4.15247 29.4341 4.07637C29.3422 4.0006 29.248 3.92713 29.1514 3.85663C29.0552 3.7858 28.9571 3.71827 28.8569 3.65304C28.7564 3.58814 28.6546 3.5262 28.5509 3.46723C28.4471 3.40793 28.3417 3.35193 28.2346 3.29889C28.1275 3.24585 28.0191 3.1961 27.9091 3.14932C27.7994 3.10254 27.6884 3.05872 27.5757 3.01853C27.4634 2.97801 27.35 2.94111 27.2354 2.90718C27.1211 2.87325 27.0054 2.84294 26.8891 2.81559C26.7729 2.78825 26.6559 2.76453 26.5383 2.7441C26.4207 2.72368 26.3024 2.70655 26.1838 2.69271C26.0652 2.6792 25.9463 2.66899 25.827 2.66207C25.7078 2.65515 25.5885 2.65186 25.4692 2.65186ZM25.4692 14.5118C24.9365 14.5115 24.4147 14.4367 23.9034 14.2881C23.3921 14.1392 22.9118 13.9218 22.4624 13.6361C22.414 13.6055 22.361 13.5904 22.3036 13.5904C22.2717 13.59 22.2404 13.5953 22.2101 13.6055L20.0077 14.3395L20.7417 12.1375C20.7559 12.0953 20.7602 12.0522 20.7549 12.0077C20.7493 11.9636 20.7348 11.9227 20.7111 11.8852C20.6561 11.7979 20.6037 11.7092 20.5533 11.619C20.5032 11.5287 20.4558 11.4374 20.4106 11.3445C20.3655 11.252 20.323 11.1581 20.2828 11.0629C20.243 10.9677 20.2057 10.8715 20.1711 10.7746C20.1362 10.6774 20.1043 10.5792 20.0749 10.4804C20.046 10.3816 20.0193 10.2818 19.9956 10.1816C19.9718 10.0811 19.9507 9.98032 19.9323 9.87852C19.9142 9.77705 19.8987 9.67525 19.8862 9.5728C19.8733 9.47034 19.8634 9.36788 19.8565 9.26477C19.8496 9.16198 19.8453 9.05887 19.844 8.95575C19.8427 8.85263 19.844 8.74952 19.8486 8.6464C19.8529 8.54329 19.8598 8.4405 19.87 8.33805C19.8799 8.23526 19.8928 8.1328 19.9082 8.031C19.9237 7.92888 19.9422 7.82741 19.9636 7.7266C19.9847 7.62579 20.0084 7.52531 20.0351 7.42582C20.0618 7.326 20.0914 7.22716 20.1234 7.12932C20.1557 7.03114 20.1903 6.93429 20.2278 6.83809C20.2654 6.74189 20.3052 6.64701 20.3481 6.55312C20.3906 6.45923 20.436 6.36633 20.4838 6.27507C20.5316 6.18349 20.5816 6.09355 20.6343 6.00493C20.6871 5.91631 20.7424 5.82901 20.7997 5.74335C20.8574 5.65803 20.917 5.57402 20.9793 5.49166C21.0415 5.4093 21.1058 5.32858 21.1723 5.24985C21.2389 5.17111 21.3074 5.09402 21.3782 5.01924C21.4491 4.94412 21.5219 4.87099 21.5966 4.80016C21.6714 4.729 21.7482 4.66014 21.8269 4.59327C21.9053 4.52639 21.9857 4.46182 22.0677 4.39955C22.1501 4.33696 22.2338 4.277 22.3191 4.21902C22.4048 4.16137 22.4917 4.10602 22.58 4.05298C22.6687 3.99994 22.7586 3.94954 22.8498 3.90144C22.9411 3.85334 23.0337 3.80788 23.1272 3.76472C23.2211 3.72189 23.316 3.68137 23.4119 3.64381C23.5081 3.60593 23.6049 3.57068 23.7028 3.53839C23.8006 3.50611 23.8994 3.47613 23.9989 3.44911C24.0984 3.4221 24.1989 3.39805 24.2997 3.3763C24.4005 3.35489 24.502 3.33611 24.6038 3.3203C24.7059 3.30449 24.8081 3.29131 24.9108 3.2811C25.0133 3.27055 25.1161 3.26331 25.2192 3.25869C25.3223 3.25375 25.4254 3.2521 25.5285 3.25309C25.6317 3.25408 25.7348 3.25803 25.8376 3.26462C25.9407 3.27121 26.0431 3.28077 26.1456 3.29329C26.248 3.30547 26.3502 3.32063 26.4516 3.33842C26.5531 3.35654 26.6543 3.37729 26.7547 3.40068C26.8552 3.42407 26.9547 3.45043 27.0539 3.47942C27.1527 3.50841 27.2509 3.54004 27.3481 3.5743C27.4456 3.60856 27.5418 3.64579 27.637 3.68532C27.7322 3.72486 27.8261 3.76735 27.919 3.81216C28.0119 3.85696 28.1035 3.90407 28.1941 3.95415C28.2843 4.00389 28.373 4.05628 28.4606 4.11096C28.5479 4.16565 28.6339 4.22264 28.7182 4.28227C28.8022 4.34157 28.8849 4.40351 28.966 4.46742C29.0467 4.53133 29.1257 4.59755 29.2032 4.66607C29.2802 4.73427 29.3557 4.80477 29.4291 4.87725C29.5023 4.94972 29.5738 5.02418 29.643 5.10061C29.7125 5.17704 29.7793 5.25512 29.8446 5.33517C29.9095 5.41523 29.9721 5.49726 30.0327 5.58061C30.0933 5.66429 30.1513 5.74928 30.2073 5.83626C30.263 5.9229 30.3163 6.01119 30.3674 6.1008C30.4185 6.19041 30.4669 6.28133 30.5127 6.37391C30.5588 6.46615 30.602 6.55971 30.6428 6.65459C30.6837 6.74914 30.7219 6.84501 30.7575 6.94187C30.793 7.03872 30.826 7.13624 30.856 7.23507C30.8863 7.33357 30.9136 7.43307 30.9383 7.53322C30.963 7.63337 30.9851 7.73418 31.0042 7.83532C31.0237 7.93678 31.0398 8.03858 31.0536 8.14071C31.0671 8.24317 31.078 8.34562 31.0859 8.44841C31.0938 8.55119 31.0988 8.65431 31.1011 8.75743C31.1034 8.86054 31.103 8.96366 31.0994 9.06677C31.0961 9.16989 31.0899 9.27267 31.081 9.37546C31.0718 9.47825 31.0599 9.5807 31.0454 9.68283C31.0306 9.78496 31.0131 9.88643 30.993 9.98757C30.9726 10.0887 30.9499 10.1892 30.9238 10.289C30.8981 10.3892 30.8698 10.488 30.8385 10.5865C30.8072 10.6847 30.7733 10.7822 30.7367 10.8787C30.7001 10.9749 30.6609 11.0704 30.6191 11.1647C30.5773 11.2589 30.5328 11.3521 30.486 11.444C30.4392 11.5356 30.3898 11.6262 30.3378 11.7155C30.2857 11.8044 30.2317 11.8921 30.1747 11.9784C30.118 12.0644 30.059 12.149 29.9978 12.2317C29.9362 12.3148 29.8726 12.3958 29.8067 12.4752C29.7411 12.5546 29.6729 12.6323 29.6028 12.7081C29.5329 12.7835 29.4608 12.8573 29.3867 12.9292C29.3125 13.0007 29.2364 13.0705 29.1583 13.138C29.0803 13.2056 29.0005 13.2708 28.9192 13.3337C28.8375 13.397 28.7541 13.4579 28.6695 13.5166C28.5845 13.5749 28.4981 13.6312 28.4099 13.6849C28.3219 13.7389 28.2326 13.7903 28.1417 13.8391C28.0511 13.8878 27.9588 13.9343 27.8656 13.9781C27.7721 14.0219 27.6775 14.0631 27.582 14.102C27.4864 14.1405 27.3896 14.1764 27.2921 14.2097C27.1945 14.2433 27.096 14.2739 26.9965 14.3016C26.8974 14.3296 26.7976 14.3547 26.6967 14.3774C26.5959 14.3998 26.4948 14.4192 26.393 14.436C26.2912 14.4532 26.1891 14.467 26.0866 14.4782C25.9842 14.4894 25.8814 14.498 25.7783 14.5036C25.6755 14.5092 25.5724 14.5118 25.4692 14.5118ZM25.7657 12.1398C25.7657 12.179 25.7582 12.2169 25.743 12.2535C25.7279 12.2897 25.7064 12.3217 25.6788 12.3497C25.6511 12.3773 25.6188 12.3988 25.5826 12.4139C25.5463 12.4287 25.5084 12.4363 25.4692 12.4363C25.4297 12.4363 25.3918 12.4287 25.3556 12.4139C25.3193 12.3988 25.2874 12.3773 25.2594 12.3497C25.2317 12.3217 25.2103 12.2897 25.1951 12.2535C25.18 12.2169 25.1727 12.179 25.1727 12.1398C25.1727 12.1006 25.18 12.0627 25.1951 12.0265C25.2103 11.9899 25.2317 11.958 25.2594 11.9303C25.2874 11.9023 25.3193 11.8809 25.3556 11.866C25.3918 11.8509 25.4297 11.8433 25.4692 11.8433C25.5084 11.8433 25.5463 11.8509 25.5826 11.866C25.6188 11.8809 25.6511 11.9023 25.6788 11.9303C25.7064 11.958 25.7279 11.9899 25.743 12.0265C25.7582 12.0627 25.7657 12.1006 25.7657 12.1398ZM27.5115 7.31842C27.5306 7.42516 27.5411 7.53223 27.5434 7.64029C27.5457 7.74867 27.5398 7.85607 27.5253 7.96347C27.5111 8.07054 27.4884 8.17596 27.4578 8.27973C27.4268 8.38318 27.3883 8.48399 27.3418 8.5815C27.2953 8.67935 27.2416 8.77291 27.1807 8.86219C27.1198 8.95147 27.0525 9.03548 26.9784 9.11454C26.9043 9.19328 26.8249 9.26609 26.7396 9.33263C26.6543 9.39885 26.5643 9.45848 26.4698 9.51119C26.367 9.56193 26.2731 9.62551 26.1878 9.70194C26.1021 9.77837 26.0286 9.86501 25.9667 9.96121C25.9044 10.0577 25.8567 10.1605 25.8224 10.2699C25.7881 10.3793 25.7694 10.4913 25.7657 10.6059C25.7661 10.6465 25.7592 10.686 25.7443 10.7239C25.7298 10.7618 25.7087 10.7957 25.6814 10.8257C25.6537 10.8556 25.6214 10.8794 25.5849 10.8972C25.5483 10.9149 25.5098 10.9252 25.4692 10.9281C25.431 10.9311 25.3941 10.9261 25.3582 10.914C25.3223 10.9014 25.2904 10.8827 25.2624 10.857C25.2344 10.8313 25.2123 10.801 25.1968 10.7664C25.1813 10.7318 25.1731 10.6955 25.1727 10.6573V10.6059C25.1744 10.5223 25.1816 10.4392 25.1945 10.3569C25.2073 10.2745 25.2255 10.1931 25.2495 10.1131C25.2732 10.033 25.3022 9.95528 25.3368 9.87918C25.3711 9.80308 25.4106 9.72961 25.4547 9.65878C25.4992 9.58795 25.548 9.52075 25.6014 9.4565C25.6547 9.39226 25.7124 9.33197 25.774 9.27564C25.8356 9.21931 25.9005 9.16725 25.9693 9.11981C26.0379 9.07237 26.1094 9.02955 26.1838 8.99166C26.2599 8.94982 26.3317 8.90139 26.3996 8.84703C26.4671 8.79235 26.5294 8.73239 26.5867 8.66683C26.6437 8.6016 26.6948 8.53143 26.7396 8.45697C26.7844 8.38252 26.8223 8.30477 26.8536 8.22373C26.8845 8.14236 26.9083 8.05934 26.9251 7.97401C26.9415 7.88868 26.9504 7.80237 26.9517 7.71573C26.9531 7.62875 26.9468 7.54244 26.933 7.45646C26.9191 7.3708 26.898 7.28679 26.8694 7.20476C26.8407 7.12273 26.8051 7.04366 26.7626 6.96789C26.7201 6.89212 26.6714 6.82063 26.6164 6.75342C26.5613 6.68622 26.5011 6.62428 26.4352 6.56762C26.369 6.51095 26.2988 6.46055 26.224 6.4164C26.1492 6.37193 26.0711 6.3347 25.9898 6.30406C25.9084 6.27376 25.8247 6.25037 25.7394 6.23455C25.6541 6.21874 25.5677 6.2105 25.4808 6.20984C25.3938 6.20918 25.3075 6.2161 25.2218 6.2306C25.1362 6.24509 25.0525 6.26684 24.9708 6.29616C24.8888 6.32548 24.81 6.36139 24.7346 6.40454C24.6591 6.4477 24.588 6.49712 24.5211 6.55246C24.4542 6.60814 24.393 6.66909 24.3369 6.73531C24.2806 6.80185 24.2309 6.87268 24.1871 6.9478C24.1436 7.02291 24.1067 7.10132 24.077 7.18302C24.047 7.26439 24.0246 7.34807 24.0095 7.43372C23.9943 7.51938 23.9868 7.60536 23.9868 7.69234C23.9868 7.73154 23.9792 7.76943 23.964 7.80599C23.9489 7.84223 23.9275 7.87419 23.8998 7.90219C23.8721 7.92987 23.8398 7.95128 23.8036 7.96643C23.7673 7.98126 23.7295 7.98884 23.6903 7.98884C23.6507 7.98884 23.6128 7.98126 23.5766 7.96643C23.5404 7.95128 23.5084 7.92987 23.4804 7.90219C23.4527 7.87419 23.4313 7.84223 23.4162 7.80599C23.401 7.76943 23.3938 7.73154 23.3938 7.69234C23.3934 7.62843 23.3964 7.56451 23.4023 7.5006C23.4083 7.43669 23.4171 7.37344 23.429 7.31051C23.4405 7.24726 23.4554 7.18499 23.4728 7.12339C23.4903 7.06178 23.5107 7.00117 23.5338 6.94121C23.5572 6.88158 23.5829 6.82294 23.6115 6.76561C23.6402 6.70829 23.6711 6.65229 23.7051 6.59793C23.7387 6.54357 23.7749 6.49086 23.8138 6.43947C23.8523 6.3884 23.8932 6.33931 23.9363 6.29187C23.9795 6.24476 24.025 6.1993 24.0724 6.15614C24.1198 6.11299 24.1689 6.07214 24.2203 6.03359C24.2714 5.99505 24.3241 5.95914 24.3788 5.9252C24.4331 5.8916 24.4892 5.86063 24.5465 5.83197C24.6041 5.80364 24.6628 5.77794 24.7224 5.75488C24.782 5.73182 24.843 5.7114 24.9046 5.69394C24.9662 5.67648 25.0285 5.66198 25.0917 5.65045C25.1546 5.63859 25.2179 5.63002 25.2818 5.62409C25.3457 5.61849 25.4096 5.61553 25.4735 5.61586C25.5378 5.61586 25.6017 5.61882 25.6656 5.62508C25.7292 5.63101 25.7928 5.63991 25.8557 5.6521C25.9186 5.66396 25.9809 5.67878 26.0425 5.69624C26.1041 5.71403 26.1647 5.73446 26.2243 5.75785C26.284 5.78124 26.3426 5.80726 26.3999 5.83593C26.4572 5.86459 26.5129 5.89588 26.5673 5.92982C26.6216 5.96375 26.6743 5.99999 26.7254 6.03886C26.7765 6.07741 26.8256 6.11859 26.8727 6.16175C26.9201 6.20523 26.9652 6.25069 27.0081 6.29813C27.0512 6.34557 27.0918 6.39499 27.1303 6.44638C27.1688 6.49745 27.2048 6.55049 27.2384 6.60518C27.272 6.65953 27.3029 6.71587 27.3313 6.77319C27.3596 6.83051 27.3853 6.88915 27.408 6.94911C27.4311 7.00907 27.4512 7.06969 27.4683 7.13163C27.4858 7.19323 27.4999 7.2555 27.5115 7.31842Z"
                                                        fill="white" />
                                                </svg><span style="color:white">{{ __('messages.status') }}</span>
                                            </div>
                                        </th>

                                        <th class="th-lg" scope="col">
                                            <div><svg width="29" height="18" viewBox="0 0 29 18"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1061" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="29"
                                                        height="18">
                                                        <path d="M0 0H29V17.4H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1061)">
                                                        <path
                                                            d="M1.16022 0C0.526222 0 0 0.525849 0 1.15985V16.2401C0 16.8738 0.526222 17.4 1.16022 17.4H27.8401C28.4742 17.4 29 16.8738 29 16.2401V1.15985C29 0.525849 28.4742 0 27.8401 0H1.16022ZM1.16022 1.15985H27.8401V16.2401H1.16022V1.15985ZM4.64015 2.32007C4.60211 2.32007 4.56407 2.3238 4.52677 2.33126C4.48948 2.33872 4.45331 2.34954 4.41825 2.36408C4.38282 2.37863 4.34963 2.39653 4.31793 2.41779C4.28623 2.43904 4.25676 2.46291 4.22991 2.48976C4.20306 2.51662 4.17882 2.54608 4.15793 2.57778C4.13668 2.60948 4.11878 2.64267 4.10423 2.6781C4.08969 2.71316 4.0785 2.74933 4.07104 2.787C4.06358 2.82429 4.06022 2.86196 4.06022 2.9C4.06022 2.93804 4.06358 2.97571 4.07104 3.013C4.0785 3.0503 4.08969 3.08684 4.10423 3.1219C4.11878 3.15696 4.13668 3.19052 4.15793 3.22222C4.17882 3.25392 4.20306 3.28301 4.22991 3.31024C4.25676 3.33709 4.28623 3.36096 4.31793 3.38221C4.34963 3.40347 4.38282 3.42137 4.41825 3.43592C4.45331 3.45046 4.48948 3.46128 4.52677 3.46874C4.56407 3.4762 4.60211 3.47993 4.64015 3.47993C4.67819 3.47993 4.71586 3.4762 4.75315 3.46874C4.79044 3.46128 4.82699 3.45046 4.86205 3.43592C4.89711 3.42137 4.93067 3.40347 4.96237 3.38221C4.99407 3.36096 5.02316 3.33709 5.05001 3.31024C5.07724 3.28301 5.10111 3.25392 5.12236 3.22222C5.14362 3.19052 5.16115 3.15696 5.17607 3.1219C5.19061 3.08684 5.20143 3.0503 5.20889 3.013C5.21635 2.97571 5.22007 2.93804 5.22007 2.9C5.22007 2.86196 5.21635 2.82429 5.20889 2.787C5.20143 2.74933 5.19061 2.71316 5.17607 2.6781C5.16115 2.64267 5.14362 2.60948 5.12236 2.57778C5.10111 2.54608 5.07724 2.51662 5.05001 2.48976C5.02316 2.46291 4.99407 2.43904 4.96237 2.41779C4.93067 2.39653 4.89711 2.37863 4.86205 2.36408C4.82699 2.34954 4.79044 2.33872 4.75315 2.33126C4.71586 2.3238 4.67819 2.32007 4.64015 2.32007ZM24.3602 2.32007C24.3218 2.32007 24.2841 2.3238 24.2468 2.33126C24.2096 2.33872 24.1734 2.34954 24.138 2.36408C24.1029 2.37863 24.0693 2.39653 24.0376 2.41779C24.0063 2.43904 23.9768 2.46291 23.95 2.48976C23.9231 2.51662 23.8989 2.54608 23.8776 2.57778C23.8568 2.60948 23.8389 2.64267 23.8243 2.6781C23.8098 2.71316 23.7986 2.74933 23.7911 2.787C23.7837 2.82429 23.7799 2.86196 23.7799 2.9C23.7799 2.93804 23.7837 2.97571 23.7911 3.013C23.7986 3.0503 23.8098 3.08684 23.8243 3.1219C23.8389 3.15696 23.8568 3.19052 23.8776 3.22222C23.8989 3.25392 23.9231 3.28301 23.95 3.31024C23.9768 3.33709 24.0063 3.36096 24.0376 3.38221C24.0693 3.40347 24.1029 3.42137 24.138 3.43592C24.1734 3.45046 24.2096 3.46128 24.2468 3.46874C24.2841 3.4762 24.3218 3.47993 24.3602 3.47993C24.3983 3.47993 24.4359 3.4762 24.4732 3.46874C24.5105 3.46128 24.5467 3.45046 24.5821 3.43592C24.6172 3.42137 24.6507 3.40347 24.6824 3.38221C24.7138 3.36096 24.7432 3.33709 24.7701 3.31024C24.7969 3.28301 24.8212 3.25392 24.8424 3.22222C24.8633 3.19052 24.8812 3.15696 24.8958 3.1219C24.9103 3.08684 24.9215 3.0503 24.929 3.013C24.9364 2.97571 24.9401 2.93804 24.9401 2.9C24.9401 2.86196 24.9364 2.82429 24.929 2.787C24.9215 2.74933 24.9103 2.71316 24.8958 2.6781C24.8812 2.64267 24.8633 2.60948 24.8424 2.57778C24.8212 2.54608 24.7969 2.51662 24.7701 2.48976C24.7432 2.46291 24.7138 2.43904 24.6824 2.41779C24.6507 2.39653 24.6172 2.37863 24.5821 2.36408C24.5467 2.34954 24.5105 2.33872 24.4732 2.33126C24.4359 2.3238 24.3983 2.32007 24.3602 2.32007ZM7.6759 5.8C7.18026 5.8 6.72788 5.83431 6.37993 5.91114V11.54C6.64099 11.5743 7.00647 11.6 7.44132 11.6C8.42477 11.6 9.01588 11.3964 9.36384 11.0223C9.64243 10.7422 9.79869 10.3756 9.79869 9.89976C9.79869 9.27023 9.43432 8.71753 8.75557 8.52994V8.496C9.33848 8.24949 9.60737 7.75571 9.60737 7.24552C9.60737 6.84573 9.47758 6.46309 9.16431 6.20763C8.75557 5.8675 8.22413 5.8 7.6759 5.8ZM12.8065 5.8C11.6668 5.8 10.4401 6.63726 10.4401 8.78503C10.4401 10.3995 11.1536 11.6 12.6502 11.6C13.0504 11.6 13.3718 11.5411 13.5371 11.465L13.4237 10.533C13.2846 10.5752 13.0672 10.6177 12.8755 10.6177C12.1796 10.6177 11.65 10.0862 11.65 8.72499C11.65 7.31303 12.2318 6.77189 12.8755 6.77189C13.1279 6.77189 13.2764 6.82261 13.4069 6.88191L13.5982 5.95179C13.4852 5.87571 13.2066 5.8 12.8065 5.8ZM21.4748 5.8C20.9579 5.8 20.4675 5.98535 20.2049 6.15355L20.4067 7.05159C20.617 6.91957 20.9049 6.7607 21.2641 6.7607C21.7369 6.7607 21.9913 7.0874 21.9913 7.54574C21.9913 8.3651 21.3868 9.15014 20.6513 10.0933L20.0826 10.8239V11.6H23.2V10.586H21.4565V10.5692L21.7989 10.1634C22.456 9.39628 23.1206 8.53255 23.1206 7.45736C23.1206 6.63763 22.7182 5.8 21.4748 5.8ZM25.3545 5.8C24.885 5.8 24.424 5.9488 24.189 6.09686L24.3375 6.95761C24.5463 6.82708 24.7977 6.73236 25.0498 6.73236C25.45 6.73236 25.7114 6.97514 25.7114 7.38463C25.7114 7.9336 25.1717 8.10777 24.7544 8.11672H24.6411V8.95248H24.7984C25.3813 8.95248 25.8598 9.22287 25.8598 9.84978C25.8598 10.3283 25.5551 10.6676 25.0069 10.6676C24.7022 10.6676 24.3893 10.5807 24.1629 10.4502L23.9977 11.3475C24.2498 11.4866 24.65 11.5989 25.111 11.5989C26.3379 11.5989 26.9995 10.7545 26.9995 9.89267C26.9995 9.12665 26.5815 8.63809 26.0332 8.45535V8.43819C26.5293 8.20324 26.8422 7.73333 26.8422 7.16721C26.8422 6.44444 26.3465 5.8 25.3545 5.8ZM18.1295 5.87235L16.8201 6.55111L17.0125 7.45848L17.9799 6.95649H17.9971V11.6H19.1402V5.87235H18.1295ZM3.07677 5.89958L1.80691 11.5978H2.91119L3.17188 10.2962H4.22544L4.47792 11.5978H5.58257L4.44286 5.89958H3.07677ZM7.81538 6.63241C8.28529 6.63241 8.48593 6.95687 8.48593 7.37344C8.48593 7.84074 8.17229 8.18124 7.76317 8.18124H7.51964V6.66672C7.58938 6.64099 7.69343 6.63241 7.81538 6.63241ZM3.71115 6.94754H3.73726C3.78984 7.32795 3.86816 7.89556 3.92858 8.2424L4.11989 9.43395H3.28525L3.50268 8.25023C3.56309 7.92092 3.65073 7.32795 3.71115 6.94754ZM13.9201 8.12007V9.27993H16.2401V8.12007H13.9201ZM7.51964 9.00581H7.76317C8.21555 9.01402 8.61609 9.312 8.61609 9.88148C8.61609 10.4685 8.23345 10.74 7.77212 10.74C7.6677 10.74 7.58938 10.74 7.51964 10.7232V9.00581ZM4.64015 13.9201C4.60211 13.9201 4.56407 13.9238 4.52677 13.9313C4.48948 13.9387 4.45331 13.9495 4.41825 13.9641C4.38282 13.9786 4.34963 13.9965 4.31793 14.0178C4.28623 14.039 4.25676 14.0629 4.22991 14.0898C4.20306 14.1166 4.17882 14.1461 4.15793 14.1778C4.13668 14.2095 4.11878 14.2427 4.10423 14.2781C4.08969 14.3132 4.0785 14.3493 4.07104 14.387C4.06358 14.4243 4.06022 14.462 4.06022 14.5C4.06022 14.538 4.06358 14.5757 4.07104 14.613C4.0785 14.6503 4.08969 14.6868 4.10423 14.7219C4.11878 14.757 4.13668 14.7905 4.15793 14.8222C4.17882 14.8539 4.20306 14.883 4.22991 14.9102C4.25676 14.9371 4.28623 14.961 4.31793 14.9822C4.34963 15.0035 4.38282 15.0214 4.41825 15.0359C4.45331 15.0505 4.48948 15.0613 4.52677 15.0687C4.56407 15.0762 4.60211 15.0799 4.64015 15.0799C4.67819 15.0799 4.71586 15.0762 4.75315 15.0687C4.79044 15.0613 4.82699 15.0505 4.86205 15.0359C4.89711 15.0214 4.93067 15.0035 4.96237 14.9822C4.99407 14.961 5.02316 14.9371 5.05001 14.9102C5.07724 14.883 5.10111 14.8539 5.12236 14.8222C5.14362 14.7905 5.16115 14.757 5.17607 14.7219C5.19061 14.6868 5.20143 14.6503 5.20889 14.613C5.21635 14.5757 5.22007 14.538 5.22007 14.5C5.22007 14.462 5.21635 14.4243 5.20889 14.387C5.20143 14.3493 5.19061 14.3132 5.17607 14.2781C5.16115 14.2427 5.14362 14.2095 5.12236 14.1778C5.10111 14.1461 5.07724 14.1166 5.05001 14.0898C5.02316 14.0629 4.99407 14.039 4.96237 14.0178C4.93067 13.9965 4.89711 13.9786 4.86205 13.9641C4.82699 13.9495 4.79044 13.9387 4.75315 13.9313C4.71586 13.9238 4.67819 13.9201 4.64015 13.9201ZM24.3602 13.9201C24.3218 13.9201 24.2841 13.9238 24.2468 13.9313C24.2096 13.9387 24.1734 13.9495 24.138 13.9641C24.1029 13.9786 24.0693 13.9965 24.0376 14.0178C24.0063 14.039 23.9768 14.0629 23.95 14.0898C23.9231 14.1166 23.8989 14.1461 23.8776 14.1778C23.8568 14.2095 23.8389 14.2427 23.8243 14.2781C23.8098 14.3132 23.7986 14.3493 23.7911 14.387C23.7837 14.4243 23.7799 14.462 23.7799 14.5C23.7799 14.538 23.7837 14.5757 23.7911 14.613C23.7986 14.6503 23.8098 14.6868 23.8243 14.7219C23.8389 14.757 23.8568 14.7905 23.8776 14.8222C23.8989 14.8539 23.9231 14.883 23.95 14.9102C23.9768 14.9371 24.0063 14.961 24.0376 14.9822C24.0693 15.0035 24.1029 15.0214 24.138 15.0359C24.1734 15.0505 24.2096 15.0613 24.2468 15.0687C24.2841 15.0762 24.3218 15.0799 24.3602 15.0799C24.3983 15.0799 24.4359 15.0762 24.4732 15.0687C24.5105 15.0613 24.5467 15.0505 24.5821 15.0359C24.6172 15.0214 24.6507 15.0035 24.6824 14.9822C24.7138 14.961 24.7432 14.9371 24.7701 14.9102C24.7969 14.883 24.8212 14.8539 24.8424 14.8222C24.8633 14.7905 24.8812 14.757 24.8958 14.7219C24.9103 14.6868 24.9215 14.6503 24.929 14.613C24.9364 14.5757 24.9401 14.538 24.9401 14.5C24.9401 14.462 24.9364 14.4243 24.929 14.387C24.9215 14.3493 24.9103 14.3132 24.8958 14.2781C24.8812 14.2427 24.8633 14.2095 24.8424 14.1778C24.8212 14.1461 24.7969 14.1166 24.7701 14.0898C24.7432 14.0629 24.7138 14.039 24.6824 14.0178C24.6507 13.9965 24.6172 13.9786 24.5821 13.9641C24.5467 13.9495 24.5105 13.9387 24.4732 13.9313C24.4359 13.9238 24.3983 13.9201 24.3602 13.9201Z"
                                                            fill="white" />
                                                    </g>
                                                </svg> <span style="color:white">{{ __('messages.forklifts') }}
                                                    ID</span></div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="16" height="25" viewBox="0 0 16 25"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M8.17715 18.1262L8.89174 24.0835H6.44636L7.26081 18.1462C7.53588 18.3836 7.91767 18.3859 8.17715 18.1262ZM7.11863 14.8036H8.28369L8.77852 15.7202L7.70014 17.3006L6.6238 15.7202L7.11863 14.8036ZM1.17156 14.6549C1.02066 14.899 0.856396 15.1344 0.754312 15.4028C0.856396 15.1299 1.01843 14.9012 1.17156 14.6549ZM14.2198 14.6371C14.3774 14.8901 14.5459 15.1255 14.6502 15.4094C14.5459 15.1299 14.3774 14.8879 14.2198 14.6371ZM6.8547 14.3574L6.79029 14.4729L6.10243 15.7469L7.51379 17.8199C7.50934 17.811 7.49152 17.8288 7.48484 17.8199L6.96123 17.0452L5.93371 24.5317H9.39103L8.48786 16.981L8.15061 17.4669L7.91099 17.8199C7.90431 17.8288 7.8954 17.811 7.89095 17.8199L9.30008 15.7469L8.55004 14.3574H6.8547ZM2.18349 13.5318C1.95501 13.707 1.7308 13.8869 1.54445 14.1022C1.73302 13.8824 1.95278 13.7093 2.18349 13.5318ZM13.2123 13.5251C13.4475 13.707 13.6695 13.8824 13.8647 14.1089C13.6739 13.8869 13.443 13.7048 13.2123 13.5251ZM11.599 13.1944C13.2877 13.6428 14.4839 15.1498 14.4839 16.9077V24.0835H9.81273L8.96951 17.063L11.599 13.1944ZM3.80348 13.1944L6.47735 17.1297L5.52092 24.0835H0.918575V16.9077C0.918575 15.1498 2.11241 13.6428 3.80348 13.1944ZM9.84818 13.0479H10.5938L9.35558 14.8658L9.0781 14.353L9.84818 13.0479ZM6.61712 13.0479H8.78521L8.2926 13.8891H7.10768L6.61712 13.0479ZM4.80651 13.0479H5.55655L6.322 14.3552L6.04693 14.868L4.80651 13.0479ZM11.8654 12.8304C12.1516 12.9169 12.4157 13.019 12.6709 13.1612C12.4179 13.0234 12.1494 12.9147 11.8654 12.8304ZM3.53491 12.8304C3.25538 12.9147 2.98681 13.0234 2.73605 13.1589C2.99126 13.019 3.25315 12.9147 3.53491 12.8304ZM5.8383 12.5995L6.03357 12.937L6.85247 14.3353H8.54781L9.56643 12.5995H5.8383ZM6.27541 11.794C7.20531 12.1047 8.19497 12.1047 9.12691 11.794V12.1312H6.27541V11.794ZM5.8294 11.1924V12.5797H9.57311V11.1924L9.26463 11.319C8.26383 11.7363 7.13868 11.7363 6.13565 11.319L5.8294 11.1924ZM11.4038 9.17932C11.0576 9.97168 10.4895 10.662 9.71065 11.1037L9.59743 11.1679V12.5797H10.625C10.6738 12.5797 10.7137 12.6062 10.7647 12.6084C10.7181 12.6084 10.6693 12.5995 10.6227 12.5995H9.59074L9.52634 12.7105L8.56786 14.3441L9.31122 15.7246L11.3527 12.7261C11.3572 12.7261 11.3705 12.7306 11.375 12.7306L11.3305 12.7994L8.50568 16.9498L9.41553 24.5317H14.93V16.9099C14.93 16.6346 14.8433 16.3817 14.7922 16.1198C14.8433 16.3861 14.952 16.6302 14.952 16.9099V24.554H0.450471V16.9099C0.450471 16.6569 0.552556 16.4349 0.592461 16.1951C0.554597 16.4327 0.470331 16.6614 0.470331 16.9099V24.5317H5.91162L6.94119 17.0209L4.02306 12.7328C4.02974 12.7328 4.04088 12.7283 4.04756 12.7283L6.08906 15.7268L6.83242 14.3463L5.80954 12.6017H4.66879C4.70888 12.6017 4.73988 12.5797 4.77755 12.5797H5.80508V11.1702L5.69409 11.1059C4.91509 10.6664 4.34936 9.97836 4.00097 9.18823C4.63334 10.6087 6.0447 11.6119 7.69791 11.6119C9.35558 11.6119 10.7736 10.6065 11.4015 9.17932H11.4038ZM7.62237 5.84561C7.67787 5.84561 7.72668 5.84561 7.77995 5.84561C8.80748 5.89443 9.81273 6.13627 10.7469 6.55798C10.9245 6.63797 11.1198 6.60252 11.3084 6.59138V7.55469C11.3084 9.54998 9.69728 11.1635 7.70014 11.1635C5.70522 11.1635 4.09415 9.54998 4.09415 7.55469V6.59138C4.28495 6.60252 4.48021 6.6402 4.65784 6.55798C5.592 6.13627 6.59726 5.89443 7.62237 5.84561ZM7.60028 5.37732C7.66692 5.37287 7.73336 5.37287 7.8 5.37732C8.88506 5.42836 9.95027 5.6858 10.9399 6.13182C11.3438 6.3139 11.8297 6.083 11.9407 5.65035C11.9563 5.59485 11.9563 5.53713 11.9608 5.48163C11.9496 5.53936 11.9786 5.59708 11.9608 5.65462C11.934 5.75689 11.8875 5.85007 11.821 5.9321L11.7722 5.99206V7.55469C11.7722 8.08943 11.6345 8.59558 11.4414 9.07501C11.6322 8.60449 11.7477 8.09388 11.7477 7.55469V6.08969L11.457 6.18286C11.2816 6.23836 11.0931 6.22741 10.9245 6.15186C9.9369 5.70566 8.87615 5.45045 7.79554 5.39941C7.72891 5.39273 7.66246 5.39273 7.5936 5.39941C6.51522 5.45045 5.45447 5.70566 4.46685 6.15186C4.29831 6.22741 4.10751 6.23836 3.92988 6.18286L3.63922 6.08969V7.55469C3.63922 8.08943 3.7569 8.59781 3.9477 9.0661C3.75244 8.5889 3.6214 8.08516 3.6214 7.55469V5.99428L3.56813 5.93433C3.50391 5.85229 3.45955 5.75689 3.43505 5.65685C3.42391 5.61249 3.44396 5.5659 3.43505 5.51931C3.44396 5.56367 3.43951 5.60803 3.45064 5.65239C3.56145 6.08523 4.04756 6.31613 4.45144 6.13405C5.44333 5.68803 6.50854 5.43059 7.59137 5.37955L7.60028 5.37732ZM7.41839 4.53169C8.82511 4.50274 10.2233 4.71804 11.5658 5.14197C11.5502 5.27524 11.5368 5.40832 11.5081 5.53936C11.4615 5.71012 11.2839 5.7968 11.122 5.72348C10.0811 5.25296 8.96283 4.98439 7.82209 4.93112C7.74227 4.92444 7.66023 4.92444 7.58024 4.93112C6.43745 4.98439 5.31897 5.25296 4.27827 5.72348C4.11401 5.7968 3.93656 5.71012 3.8922 5.53936C3.85898 5.40832 3.84784 5.27524 3.83225 5.14197C4.99509 4.77354 6.20006 4.56046 7.41839 4.53169ZM7.70014 4.06117C9.06269 4.06117 10.4208 4.2698 11.7343 4.68927L11.9652 4.7624C11.9652 4.77131 11.9652 4.78022 11.9652 4.78913L11.8875 4.76463C10.4451 4.28298 8.92942 4.05226 7.40948 4.08549C6.08461 4.11444 4.76865 4.34515 3.51041 4.76463L3.43951 4.7869C3.43951 4.77799 3.43951 4.77131 3.43951 4.7624L3.66799 4.68927C4.97727 4.2698 6.33982 4.06117 7.70014 4.06117ZM3.45064 3.94573C3.45064 3.96113 3.47273 3.96781 3.46827 3.9834C3.45732 4.03222 3.45064 4.08103 3.43951 4.13208C3.45064 4.08549 3.4306 4.0389 3.43951 3.99231L3.45064 3.94573ZM11.9496 3.93904L11.9608 3.99454C11.9786 4.04558 11.9496 4.10108 11.9608 4.15435C11.9496 4.09885 11.9452 4.0389 11.9276 3.9834C11.9276 3.96559 11.9452 3.95668 11.9452 3.93904H11.9496ZM11.3594 1.33775C11.6877 1.48642 12.045 1.56864 12.3535 1.75945C13.0369 2.18115 13.0369 3.15336 12.3535 3.57507C12.2603 3.63279 12.1649 3.68829 12.0695 3.74378L12.0207 3.77033C12.0317 3.76142 12.0207 3.73933 12.0384 3.73265C12.136 3.67492 12.2336 3.6172 12.3335 3.55725C12.9881 3.15336 12.9881 2.18338 12.3335 1.77949C12.0274 1.59073 11.6833 1.48642 11.3594 1.33775ZM8.10625 0.924953C9.51984 0.991401 10.8933 1.41756 12.0983 2.15888C12.4844 2.39645 12.4844 2.93806 12.0983 3.17768C12.0074 3.23318 11.912 3.28867 11.8166 3.34417C11.5524 3.49284 11.4216 3.80578 11.4992 4.09885C11.5059 4.12539 11.5125 4.15435 11.517 4.18089C9.0226 3.45516 6.37972 3.45516 3.88329 4.18089C3.88775 4.15435 3.89443 4.12539 3.89889 4.09885C3.98092 3.80578 3.85007 3.49284 3.58372 3.34417C3.48832 3.28867 3.39514 3.23318 3.30197 3.17768C2.91572 2.93806 2.91572 2.39645 3.30197 2.15888C4.7421 1.27111 6.4174 0.842729 8.10848 0.924953H8.10625ZM5.40342 0.785005C4.58675 1.00699 3.7968 1.33106 3.06662 1.77949C2.41198 2.18115 2.41198 3.15336 3.06662 3.55725C3.16648 3.6172 3.26188 3.67492 3.36396 3.73265C3.3751 3.73933 3.36396 3.75696 3.37955 3.7681L3.33519 3.74156C3.23979 3.68829 3.14662 3.63279 3.05344 3.57507C2.3743 3.15782 2.3743 2.20565 3.03562 1.77727L3.06439 1.75945C3.79235 1.31102 4.58675 1.00699 5.40788 0.785005H5.40342ZM8.9916 0.629651C9.39771 0.689602 9.79714 0.725053 10.1921 0.840501C9.8016 0.72728 9.39326 0.689602 8.9916 0.629651ZM7.27844 0.454437C7.45829 0.445527 7.62905 0.507706 7.80891 0.509933C7.13422 0.503251 6.46844 0.569699 5.81603 0.711875C6.29991 0.605336 6.77915 0.478751 7.27621 0.454437H7.27844ZM7.25635 0.00823459C5.71413 0.0837771 4.22277 0.549839 2.90254 1.34665H2.86913L2.81363 1.37988C1.86165 1.96584 1.86165 3.36867 2.81363 3.95464C2.87581 3.99454 2.94022 4.02999 3.00685 4.06767C2.88918 4.63155 2.86022 5.21083 3.00685 5.76784C3.04008 5.89443 3.10448 6.00542 3.17316 6.11419V7.55469C3.17316 9.13719 4.01192 10.5886 5.35684 11.4055V12.1312H4.77533C2.14136 12.1312 0 14.2731 0 16.9077V25H15.3958V16.9077C15.3958 14.2731 13.2545 12.1312 10.6205 12.1312H10.039V11.4055C11.3837 10.5864 12.2227 9.13719 12.2227 7.55469V6.11419C12.2936 6.00542 12.3602 5.89443 12.3934 5.76784C12.5376 5.21083 12.5089 4.63155 12.3934 4.06767C12.4578 4.02999 12.52 3.99454 12.5842 3.95464C13.534 3.36867 13.534 1.96584 12.5842 1.37988C10.9887 0.39894 9.13582 -0.0782588 7.26526 0.0104619C7.26526 0.0104619 7.26081 0.0104619 7.25635 0.0104619V0.00823459Z"
                                                        fill="white" />
                                                </svg>
                                                <span style="color:white"> {{ __('messages.operator') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="14" height="24" viewBox="0 0 14 24"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1096" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="1" y="18" width="12"
                                                        height="6">
                                                        <path d="M1.2959 18.0378H12.5775V24H1.2959V18.0378Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1096)">
                                                        <path
                                                            d="M4.37123 18.7501C4.25863 18.5251 4.12726 18.3001 3.99606 18.0752C2.38261 18.6377 1.31323 19.6313 1.31323 20.8127C1.31323 22.5938 3.78963 24.0002 6.94146 24.0002C10.0933 24.0002 12.5697 22.5938 12.5697 20.8127C12.5697 19.6313 11.5003 18.6377 9.88686 18.0752C9.7555 18.3001 9.64289 18.5251 9.51169 18.7501C10.8812 19.1814 11.8192 19.9502 11.8192 20.8127C11.8192 22.1252 9.58676 23.2502 6.94146 23.2502C4.29617 23.2502 2.06357 22.1252 2.06357 20.8127C2.06357 19.9502 3.00158 19.2002 4.37123 18.7501Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M6.94158 0C3.1706 0 0 3.18753 0 6.93756C0 10.6313 6.35997 20.7751 6.62254 21.1877C6.69761 21.3001 6.81021 21.3564 6.94158 21.3564C7.07295 21.3564 7.18538 21.2813 7.26045 21.1877C7.52319 20.7564 13.883 10.6125 13.883 6.93756C13.883 3.18753 10.7124 0 6.94158 0ZM6.94158 9.93758C5.08416 9.93758 3.56454 8.41881 3.56454 6.56256C3.56454 4.70631 5.08416 3.18753 6.94158 3.18753C8.79883 3.18753 10.3185 4.70631 10.3185 6.56256C10.3185 8.41881 8.79883 9.93758 6.94158 9.93758Z"
                                                        fill="white" />
                                                    <path
                                                        d="M8.06716 6.56254C8.06716 6.5994 8.06531 6.6361 8.06163 6.6728C8.05811 6.70949 8.05258 6.74585 8.04537 6.78205C8.03834 6.81807 8.02929 6.85376 8.01856 6.88912C8.00784 6.92431 7.99544 6.95899 7.98136 6.99301C7.96729 7.02702 7.95154 7.06037 7.93411 7.09287C7.91685 7.12538 7.89792 7.15688 7.87731 7.18755C7.85687 7.21821 7.83492 7.2477 7.81162 7.27619C7.78817 7.30467 7.76353 7.33198 7.73739 7.35796C7.71125 7.3841 7.68411 7.40873 7.65546 7.43219C7.62697 7.45548 7.59748 7.47743 7.56682 7.49787C7.53615 7.51848 7.50465 7.53725 7.47214 7.55467C7.43964 7.5721 7.40629 7.58785 7.37228 7.60193C7.33809 7.616 7.30341 7.6284 7.26822 7.63912C7.23287 7.64985 7.19718 7.65873 7.16098 7.66593C7.12496 7.67314 7.08843 7.6785 7.05173 7.68219C7.01504 7.68571 6.97834 7.68755 6.94148 7.68755C6.90461 7.68755 6.86775 7.68571 6.83105 7.68219C6.79436 7.6785 6.758 7.67314 6.7218 7.66593C6.68561 7.65873 6.64992 7.64985 6.61473 7.63912C6.57937 7.6284 6.54469 7.616 6.51067 7.60193C6.47666 7.58785 6.44331 7.5721 6.41081 7.55467C6.3783 7.53725 6.3468 7.51848 6.31614 7.49787C6.28547 7.47743 6.25581 7.45548 6.22733 7.43219C6.19884 7.40873 6.17153 7.3841 6.14556 7.35796C6.11942 7.33198 6.09462 7.30467 6.07133 7.27619C6.04787 7.2477 6.02592 7.21821 6.00548 7.18755C5.98503 7.15688 5.9661 7.12538 5.94867 7.09287C5.93125 7.06037 5.91566 7.02702 5.90142 6.99301C5.88734 6.95899 5.87495 6.92431 5.86422 6.88912C5.8535 6.85376 5.84462 6.81807 5.83741 6.78205C5.83021 6.74585 5.82484 6.70949 5.82116 6.6728C5.81764 6.6361 5.8158 6.5994 5.8158 6.56254C5.8158 6.52568 5.81764 6.48898 5.82116 6.45228C5.82484 6.41559 5.83021 6.37923 5.83741 6.34303C5.84462 6.30684 5.8535 6.27115 5.86422 6.23596C5.87495 6.20077 5.88734 6.16609 5.90142 6.13207C5.91566 6.09789 5.93125 6.06471 5.94867 6.03221C5.9661 5.9997 5.98503 5.9682 6.00548 5.93753C6.02592 5.90687 6.04787 5.87738 6.07133 5.84889C6.09462 5.82041 6.11942 5.7931 6.14556 5.76696C6.17153 5.74098 6.19884 5.71619 6.22733 5.69289C6.25581 5.66944 6.28547 5.64765 6.31614 5.62704C6.3468 5.6066 6.3783 5.58767 6.41081 5.57041C6.44331 5.55298 6.47666 5.53723 6.51067 5.52315C6.54469 5.50908 6.57937 5.49668 6.61473 5.48596C6.64992 5.47523 6.68561 5.46635 6.7218 5.45915C6.758 5.45194 6.79436 5.44658 6.83105 5.44289C6.86775 5.43937 6.90461 5.43753 6.94148 5.43753C6.97834 5.43753 7.01504 5.43937 7.05173 5.44289C7.08843 5.44658 7.12496 5.45194 7.16098 5.45915C7.19718 5.46635 7.23287 5.47523 7.26822 5.48596C7.30341 5.49668 7.33809 5.50908 7.37228 5.52315C7.40629 5.53723 7.43964 5.55298 7.47214 5.57041C7.50465 5.58767 7.53615 5.6066 7.56682 5.62704C7.59748 5.64765 7.62697 5.66944 7.65562 5.69289C7.68411 5.71619 7.71125 5.74098 7.73739 5.76696C7.76353 5.7931 7.78817 5.82041 7.81162 5.84889C7.83492 5.87738 7.85687 5.90687 7.87731 5.93753C7.89792 5.9682 7.91685 5.9997 7.93411 6.03221C7.95154 6.06471 7.96729 6.09789 7.98136 6.13207C7.99544 6.16609 8.00784 6.20077 8.01856 6.23596C8.02929 6.27115 8.03834 6.30684 8.04537 6.34303C8.05258 6.37923 8.05811 6.41559 8.06163 6.45228C8.06531 6.48898 8.06716 6.52568 8.06716 6.56254Z"
                                                        fill="white" />
                                                </svg>
                                                <span style="color:white">{{ __('messages.location') }}</span>
                                            </div>
                                        </th>
                                        <th width="20%" class="th-lg" scope="col">
                                            <div>
                                                <svg width="24" height="23" viewBox="0 0 24 23"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1105" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="12" y="0" width="2"
                                                        height="1">
                                                        <path d="M12.3821 0H13.3468V0.925265H12.3821V0Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1105)">
                                                        <path
                                                            d="M13.2859 0.878615H12.4236V0.021759H13.2807L13.2859 0.878615Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M10.4081 1.14797L10.2675 0.303002L11.1029 0.164154L11.2684 0.983906L10.4081 1.14797ZM8.4929 1.81235L8.20332 1.00565L9.00018 0.721284L9.30976 1.49611L8.8964 1.66829L8.4929 1.81235ZM6.83369 2.85792L6.29801 2.18861L6.69136 1.8825L7.06153 1.66684L7.49343 2.4063L7.1453 2.60863L6.83369 2.85792ZM5.3455 4.19161L4.6759 3.65622L4.99736 3.2646L5.31709 2.9785L5.88958 3.61593L5.59333 3.88203L5.3455 4.19161ZM4.11848 5.79111L3.3651 5.38123L3.60454 4.95107L3.8573 4.60496L4.54864 5.11021L4.31095 5.43805L4.11848 5.79111ZM3.23959 7.59497L2.42071 7.34394L2.57666 6.86044L2.76739 6.47723L3.5341 6.86044L3.3567 7.21669L3.23959 7.59497ZM2.63173 9.60261L1.8114 9.35158L1.92851 8.96866L1.99054 8.57212L2.83783 8.70256L2.75725 9.19447L2.63173 9.60261Z"
                                                        fill="white" />
                                                    <path d="M2.5715 11.587H1.71436V10.7304L2.5715 10.7255V11.587Z"
                                                        fill="white" />
                                                    <mask id="mask1_2_1105" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="1" y="0" width="23"
                                                        height="23">
                                                        <path d="M1.69592 0H24V22.2968H1.69592V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_2_1105)">
                                                        <path
                                                            d="M12.8574 22.2957C6.71357 22.2957 1.71448 17.2995 1.71448 11.1589C1.71448 10.9229 1.90695 10.7304 2.1432 10.7304C2.37915 10.7304 2.57162 10.9229 2.57162 11.1589C2.57162 16.8275 7.18548 21.4388 12.8574 21.4388C18.5293 21.4388 23.1431 16.8275 23.1431 11.1589C23.1431 5.48987 18.5293 0.878615 12.8574 0.878615C12.6214 0.878615 12.4289 0.686141 12.4289 0.450187C12.4289 0.214233 12.6214 0.021759 12.8574 0.021759C19.0015 0.021759 24.0003 5.01796 24.0003 11.1589C24.0003 17.2995 19.0015 22.2957 12.8574 22.2957Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M3.85723 13.3004C3.74679 13.3004 3.6378 13.2587 3.55402 13.1749L2.14294 11.7644L0.731559 13.1749C0.564304 13.3422 0.292986 13.3422 0.125441 13.1749C-0.0418138 13.0076 -0.0418138 12.7366 0.125441 12.5694L1.83973 10.8559C2.00728 10.6887 2.2786 10.6887 2.44585 10.8559L4.16014 12.5694C4.32769 12.7366 4.32769 13.0076 4.16014 13.1749C4.07637 13.2587 3.96767 13.3004 3.85723 13.3004Z"
                                                        fill="white" />
                                                    <path d="M13.2856 4.73359H12.4285V2.1636H13.2856V4.73359Z"
                                                        fill="white" />
                                                    <path d="M13.2856 20.1537H12.4285V17.5837H13.2856V20.1537Z"
                                                        fill="white" />
                                                    <path
                                                        d="M16.9855 19.1632L15.7 16.9379L16.4432 16.5095L17.729 18.7348L16.9855 19.1632Z"
                                                        fill="white" />
                                                    <path
                                                        d="M20.4372 16.0277L18.2107 14.7427L18.6394 13.9998L20.8659 15.2848L20.4372 16.0277Z"
                                                        fill="white" />
                                                    <path d="M6.42886 11.5871H3.85742V10.7305H6.42886V11.5871Z"
                                                        fill="white" />
                                                    <path d="M19.2856 11.5871V10.7305H21.8571V11.5871H19.2856Z"
                                                        fill="white" />
                                                    <path
                                                        d="M5.27816 16.026L4.84973 15.2848L7.07622 13.9998L7.50465 14.7427L5.27816 16.026Z"
                                                        fill="white" />
                                                    <path
                                                        d="M18.6394 8.3158L18.2107 7.57461L20.4372 6.28961L20.8659 7.03081L18.6394 8.3158Z"
                                                        fill="white" />
                                                    <path
                                                        d="M8.72891 19.1615L7.98743 18.7334L9.273 16.5078L10.0148 16.9362L8.72891 19.1615Z"
                                                        fill="white" />
                                                    <path
                                                        d="M16.4431 5.80787L15.7017 5.37945L16.9872 3.15411L17.729 3.58254L16.4431 5.80787Z"
                                                        fill="white" />
                                                    <path
                                                        d="M10.1601 14.46L9.55396 13.8544L12.4286 10.9815V6.01868H13.2857V11.1589C13.2857 11.2726 13.2405 11.3813 13.1602 11.4616L10.1601 14.46Z"
                                                        fill="white" />
                                                </svg>
                                                <span style="color:white"> {{ __('messages.last_reading') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="22" height="23" viewBox="0 0 22 23"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1080" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="16" y="0" width="6"
                                                        height="8">
                                                        <path d="M16.9946 0H22V7.28134H16.9946V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1080)">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M19.5196 1.27713C18.956 1.27713 18.4992 1.7336 18.4992 2.29697C18.4992 2.86034 18.956 3.31708 19.5196 3.31708C20.0833 3.31708 20.54 2.86034 20.54 2.29697C20.54 1.7336 20.0833 1.27713 19.5196 1.27713ZM19.5196 0C20.8864 0 21.9946 1.10737 21.9946 2.47388C21.9946 3.84013 20.1276 6.36547 19.5196 7.24474C18.999 6.52302 17.0447 3.84013 17.0447 2.47388C17.0447 1.10737 18.1528 0 19.5196 0Z"
                                                            fill="#FFFFFD" />
                                                    </g>
                                                    <mask id="mask1_2_1080" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="3" y="7" width="17"
                                                        height="16">
                                                        <path d="M3.21045 7.00986H19.2351V22.6112H3.21045V7.00986Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_2_1080)">
                                                        <path
                                                            d="M15.3749 7.1229C15.1158 7.10115 14.9227 7.351 15.0094 7.59635C15.0577 7.72658 15.1728 7.8165 15.3115 7.82923C15.5306 7.84806 15.7505 7.87883 15.9653 7.92657C16.2505 7.99103 16.4871 7.70271 16.3674 7.43508C16.3205 7.33244 16.2332 7.26109 16.1232 7.23536C16.072 7.22369 16.0205 7.21334 15.9688 7.20353C15.7725 7.16666 15.5741 7.14014 15.3749 7.1229ZM12.3881 7.67274C12.2875 7.74833 12.2353 7.86822 12.2475 7.99315C12.2769 8.26714 12.5918 8.40506 12.8127 8.24088C12.9687 8.12311 13.1551 8.04434 13.3403 7.98546C13.645 7.88785 13.6782 7.47354 13.3917 7.32925C13.3084 7.28867 13.2175 7.28098 13.1291 7.30857C12.8676 7.39052 12.6077 7.50723 12.3881 7.67274ZM11.2839 10.2909C11.1011 10.5105 11.2369 10.8413 11.5207 10.8715C11.6393 10.8821 11.7499 10.8373 11.8271 10.7463L11.8297 10.7434L11.8425 10.7286L11.8669 10.6983L11.8785 10.6835L11.8902 10.6681L11.9019 10.653L11.9133 10.6378L11.9244 10.623L11.9462 10.5922L11.9568 10.5774L11.9775 10.5466L11.9876 10.5315L11.9976 10.5161L12.0072 10.5007L12.0167 10.4856L12.026 10.4702L12.0356 10.4546L12.0446 10.4392L12.0533 10.4241L12.0621 10.4087L12.0706 10.393L12.0791 10.3776L12.0873 10.3623L12.1032 10.3315L12.1186 10.3007L12.126 10.2853L12.1332 10.2702L12.1406 10.2546L12.1475 10.2392L12.1541 10.2241L12.161 10.2084L12.1677 10.193L12.174 10.1779L12.1801 10.1628L12.1865 10.1474L12.1923 10.132L12.1984 10.1167L12.2096 10.0864L12.2151 10.071L12.2204 10.0559L12.2257 10.0411L12.2308 10.0257L12.235 10.0129C12.3204 9.74638 12.0836 9.49281 11.8112 9.55912C11.6926 9.58989 11.5992 9.67582 11.5608 9.79253L11.5581 9.80102L11.5544 9.81136L11.5507 9.82224L11.5433 9.84319L11.5393 9.85406L11.5353 9.86441L11.5274 9.88563L11.5189 9.90632L11.5144 9.91693L11.5054 9.93761L11.5006 9.94822L11.4961 9.9583L11.4913 9.96865L11.4863 9.97926L11.4815 9.9896L11.4762 9.99968L11.4711 10.01L11.4658 10.0204L11.4603 10.0307L11.4494 10.0511L11.4436 10.0612L11.4377 10.0716L11.4255 10.0922L11.4197 10.1023L11.4069 10.123L11.4003 10.1334L11.3937 10.1434L11.3868 10.1538L11.3802 10.1639L11.373 10.1745L11.3658 10.1848L11.3587 10.1949L11.3512 10.2052L11.3436 10.2153L11.3359 10.2259L11.3279 10.236L11.3199 10.2464L11.3035 10.267L11.2865 10.2877L11.2839 10.2909ZM9.0869 10.715C8.92537 10.6676 8.75509 10.7378 8.67392 10.8853C8.5665 11.084 8.66809 11.3293 8.88426 11.3946L8.90787 11.4015L8.93439 11.4094L8.96118 11.4174L8.9877 11.4251L9.01423 11.433L9.0678 11.4479L9.09433 11.4553L9.12112 11.4625L9.14764 11.4699L9.17417 11.4771L9.20095 11.4842L9.254 11.498L9.30705 11.5113L9.33384 11.5176L9.36036 11.5243L9.41341 11.5365L9.43967 11.5426L9.46619 11.5481L9.49272 11.554L9.51924 11.5593L9.57176 11.5699L9.59828 11.5749L9.60995 11.5773C9.73886 11.6001 9.86724 11.5519 9.94972 11.45C10.1171 11.2389 10.0009 10.9288 9.73621 10.8795L9.72878 10.8782L9.70677 10.8739L9.68449 10.8694L9.63939 10.8604L9.59377 10.8503L9.57043 10.845L9.54762 10.8397L9.52402 10.8344L9.50067 10.8286L9.47707 10.823L9.45346 10.8169L9.40545 10.8049L9.38158 10.7986L9.35745 10.7922L9.33304 10.7856L9.30891 10.779L9.28424 10.7723L9.23491 10.7585L9.21024 10.7514L9.18531 10.7442L9.16037 10.7368L9.13544 10.7296L9.11051 10.7222L9.0869 10.715ZM6.05628 10.3782C5.80377 10.5437 5.85735 10.9256 6.14593 11.0153C6.24752 11.0455 6.35255 11.0307 6.44167 10.9736L6.44512 10.9713L6.45361 10.9659L6.46236 10.9606L6.47138 10.9553L6.48066 10.9508L6.49021 10.9458L6.49976 10.9413L6.50957 10.9368L6.51992 10.9323L6.53026 10.928L6.54061 10.924L6.55122 10.9203L6.56262 10.9163L6.57403 10.9129L6.5857 10.9095L6.59763 10.9063L6.60983 10.9031L6.62257 10.9002L6.63503 10.8972L6.64829 10.8949L6.66182 10.8922L6.68941 10.888L6.70373 10.8861L6.71832 10.8843L6.73344 10.8827L6.74855 10.8816L6.76394 10.8805L6.77959 10.8795L6.79577 10.8787L6.81221 10.8782L6.82866 10.8779H6.86261L6.87985 10.8782L6.89762 10.8784L6.91512 10.8792C7.2167 10.8906 7.39415 10.5487 7.21087 10.3082C7.14588 10.2249 7.05119 10.1758 6.94536 10.1708L6.92043 10.17L6.89497 10.1692L6.8695 10.1689H6.84431L6.81858 10.1692L6.79311 10.1694L6.76792 10.1702L6.74272 10.1716L6.71726 10.1729L6.69206 10.1747L6.64166 10.1795L6.61647 10.1824L6.59127 10.1856L6.56607 10.1896L6.54114 10.1936L6.51621 10.1981L6.49127 10.2031L6.46608 10.2084L6.44141 10.2143L6.41674 10.2206L6.39181 10.2275L6.36741 10.2347L6.34274 10.2424L6.3186 10.2503L6.2698 10.2684L6.24566 10.2784L6.22179 10.2885L6.19818 10.2994L6.17458 10.3108L6.15124 10.3227L6.1279 10.3352L6.10508 10.3482L6.08227 10.3617L6.05973 10.3763L6.05628 10.3782ZM5.53164 13.412C5.55657 13.604 5.72526 13.739 5.91809 13.721C6.11676 13.7014 6.25972 13.5229 6.23558 13.3245L6.23373 13.3099L6.23054 13.2849L6.22179 13.2101L6.21887 13.1857L6.21595 13.1608L6.2133 13.1361L6.21038 13.1115L6.20773 13.0868L6.20535 13.0621L6.20269 13.0375L6.20004 13.0131L6.19288 12.9399L6.19076 12.9157L6.18837 12.8916L6.18598 12.8672L6.18174 12.8192L6.17988 12.795L6.17776 12.7712L6.1759 12.7476L6.17378 12.7237L6.17193 12.6998L6.17007 12.6762L6.16848 12.6526L6.16715 12.637C6.15707 12.5041 6.07591 12.39 5.95337 12.337C5.70829 12.2327 5.44146 12.4232 5.45976 12.6887L5.46108 12.7054L5.46294 12.7301L5.4648 12.755L5.46665 12.7802L5.46878 12.8051L5.47514 12.8807L5.47753 12.9059L5.47965 12.9314L5.48681 13.0078L5.48946 13.0335L5.49185 13.0592L5.4945 13.0847L5.49716 13.1107L5.49981 13.1364L5.50246 13.1624L5.50538 13.1884L5.5083 13.2141L5.51121 13.2401L5.51413 13.2664L5.51705 13.2924L5.52023 13.3184L5.52315 13.3446L5.5266 13.3711L5.52978 13.3974L5.53164 13.412ZM6.25176 16.2487C6.36024 16.5015 6.7032 16.5389 6.86499 16.3163C6.9382 16.2132 6.95279 16.0856 6.90345 15.9689L6.89576 15.9508L6.87667 15.9063L6.86738 15.8843L6.8581 15.8617L6.84881 15.8389L6.8398 15.8166L6.83078 15.7938L6.8215 15.771L6.81274 15.7485L6.80372 15.7254L6.76871 15.6331L6.75174 15.5864L6.74352 15.5631L6.73503 15.5392L6.72654 15.5159L6.71832 15.4923L6.71009 15.4684L6.70214 15.4445L6.69418 15.4209L6.68596 15.3968L6.67827 15.3729L6.67031 15.3488L6.66607 15.3363C6.5849 15.0883 6.27802 15.0092 6.08572 15.1864C5.98599 15.2819 5.94886 15.4217 5.99103 15.5538L5.99581 15.5684L6.00429 15.5944L6.01305 15.6206L6.02153 15.6466L6.03029 15.6726L6.04832 15.7246L6.05734 15.7503L6.06636 15.7763L6.07564 15.8018L6.08466 15.8275L6.09421 15.8532L6.10349 15.8787L6.11304 15.9044L6.12259 15.9299L6.1324 15.9554L6.14195 15.9806L6.15177 16.006L6.16185 16.0312L6.17166 16.0564L6.18174 16.0813L6.19208 16.1065L6.20216 16.1315L6.22285 16.1813L6.23346 16.206L6.2438 16.2307L6.25176 16.2487ZM8.32354 18.4229C8.55138 18.5348 8.81636 18.3807 8.83492 18.1282C8.84288 17.9839 8.76808 17.8521 8.63812 17.7874L8.61425 17.7754L8.59807 17.7675L8.58162 17.7592L8.56544 17.751L8.53255 17.7346L8.49966 17.7176L8.48295 17.7091L8.46651 17.7004L8.4498 17.6919L8.39967 17.6656L8.38269 17.6566L8.36545 17.6476L8.34874 17.6386L8.33177 17.6295L8.31453 17.6203L8.29755 17.611L8.28031 17.6017L8.26307 17.5921L8.24583 17.5829L8.22832 17.5731L8.21108 17.5635L8.19384 17.5537L8.17607 17.5439L8.15857 17.5338L8.14106 17.524L8.12355 17.5139L8.10578 17.5038L8.08801 17.4935L8.07289 17.4847L8.05804 17.4757L8.04345 17.467C7.84558 17.3449 7.58804 17.4418 7.51801 17.663C7.47027 17.8184 7.53234 17.9836 7.66999 18.0698L7.69042 18.082L7.71164 18.0948L7.73259 18.1072L7.75195 18.1184L7.77079 18.1293L7.80898 18.151L7.82808 18.1616L7.84664 18.1722L7.86548 18.1826L7.88431 18.1932L7.90287 18.2033L7.92171 18.2136L7.94027 18.2239L7.95884 18.234L7.97714 18.2438L7.99544 18.2539L8.03205 18.2735L8.05035 18.2831L8.06838 18.2926L8.08669 18.3022L8.10446 18.3117L8.14053 18.3303L8.15803 18.3393L8.17607 18.3486L8.19384 18.3576L8.22885 18.3757L8.24636 18.3842L8.26386 18.3932L8.28137 18.4017L8.29835 18.4104L8.31612 18.4189L8.32354 18.4229ZM10.4136 19.8212C10.5333 20.105 10.9282 20.1148 11.0621 19.8369C11.1048 19.7448 11.1078 19.644 11.069 19.5499C11.0651 19.5395 11.0603 19.5292 11.056 19.5188C10.9454 19.2634 10.7982 19.0377 10.5972 18.8438C10.4786 18.7303 10.2982 18.7123 10.1598 18.8011C9.96696 18.9266 9.94018 19.195 10.1054 19.3549C10.2444 19.4907 10.3388 19.6416 10.4134 19.8202L10.4136 19.8212ZM9.12801 21.2548C8.84819 21.3442 8.7893 21.7126 9.02961 21.8829C9.12085 21.9468 9.23331 21.9643 9.33994 21.9315L9.35904 21.9254L9.38105 21.9185L9.4028 21.9118L9.42455 21.9047L9.44604 21.8975L9.46778 21.8903L9.51075 21.876L9.53197 21.8689L9.55346 21.8614L9.57441 21.8543L9.59537 21.8468L9.61658 21.8392L9.63727 21.8317L9.65823 21.824L9.67892 21.8163L9.6996 21.8089L9.74045 21.793L9.76087 21.7853L9.80119 21.7694L9.82135 21.7612L9.84151 21.7532L9.8614 21.745L9.88103 21.7368L9.92028 21.7201L9.93991 21.7116L9.97864 21.6946L9.99773 21.6861L10.0359 21.6686L10.0476 21.6633C10.3094 21.54 10.3211 21.1713 10.0675 21.0315C9.9675 20.9763 9.84946 20.9737 9.74602 21.0214L9.73753 21.0254L9.72188 21.0326L9.70597 21.0397L9.68952 21.0472L9.67335 21.0543L9.64046 21.0686L9.62375 21.0755L9.60704 21.083L9.59006 21.0899L9.55558 21.1039L9.5211 21.1177L9.46778 21.1384L9.45001 21.145L9.43171 21.1519L9.41368 21.1586L9.37681 21.1718L9.35851 21.1784L9.33967 21.1851L9.32111 21.1914L9.28318 21.2047L9.26382 21.2111L9.24472 21.2174L9.18663 21.2365L9.16674 21.2426L9.14711 21.249L9.12801 21.2548ZM6.41913 21.7238C6.1019 21.7479 5.973 22.1405 6.21463 22.3479C6.28624 22.4081 6.3751 22.4375 6.46873 22.4312C6.61275 22.4211 6.7581 22.4121 6.9016 22.398L6.91512 22.3967L6.94138 22.3938L6.96738 22.3906L6.99364 22.3877L7.04562 22.3816L7.07188 22.3784L7.12387 22.372L7.17639 22.3657L7.19495 22.363C7.3586 22.3418 7.48459 22.2131 7.50289 22.0492C7.5265 21.8209 7.33314 21.6317 7.1053 21.6599L7.08753 21.662L7.03713 21.6683L7.01194 21.6713L6.98674 21.6744L6.96154 21.6774L6.93608 21.6805L6.86049 21.6893L6.83502 21.6922C6.7146 21.7041 6.5918 21.7116 6.47085 21.7201L6.41913 21.7238ZM3.59407 21.8925C3.43386 21.901 3.30151 22.0126 3.26544 22.1686C3.21478 22.3983 3.39461 22.6113 3.62934 22.6004L3.63491 22.6001L3.65401 22.5993L3.67311 22.5983L3.69247 22.5972L3.71183 22.5964L3.73093 22.5954L3.75003 22.5946L3.78875 22.5924L3.80812 22.5916L3.82721 22.5906L3.86594 22.5885L3.8853 22.5877L3.90493 22.5866L3.92402 22.5855L3.94339 22.5845L3.96301 22.5834L3.98211 22.5824L4.00174 22.5816L4.02137 22.5805L4.07945 22.5773L4.09908 22.5763L4.11818 22.5752L4.13781 22.5741L4.15717 22.5731L4.1768 22.572L4.19616 22.5709L4.21579 22.5699L4.27387 22.5667L4.2935 22.5656L4.33223 22.5635L4.33965 22.5633C4.61816 22.5463 4.76934 22.2346 4.6102 22.0055C4.53885 21.9049 4.42373 21.8487 4.3004 21.8553L4.29324 21.8556L4.27361 21.8567L4.25451 21.8577L4.09961 21.8662L4.08052 21.8673L4.06089 21.8683L4.04153 21.8694L4.02243 21.8705L4.00307 21.8712L3.98344 21.8723L3.94524 21.8744L3.92562 21.8755L3.90652 21.8766L3.88716 21.8773L3.84843 21.8795L3.82933 21.8805L3.80997 21.8816L3.79087 21.8824L3.77178 21.8834L3.75241 21.8845L3.73332 21.8853L3.71422 21.8864L3.69512 21.8872L3.67576 21.8882L3.65693 21.8893L3.63783 21.8901L3.59964 21.8922L3.59407 21.8925ZM18.9061 7.77167C19.2148 7.70404 19.2893 7.30087 19.0251 7.12741C18.9453 7.07569 18.8511 7.05845 18.758 7.07807C18.587 7.11468 18.4164 7.16507 18.2467 7.2091C18.1854 7.22475 18.1239 7.24013 18.0626 7.25499C17.8963 7.29504 17.7836 7.44463 17.7905 7.61518C17.8011 7.83851 18.0095 7.99553 18.227 7.94461C18.4201 7.89899 18.6103 7.84435 18.8029 7.79554C18.8374 7.78732 18.8713 7.7791 18.9061 7.77167Z"
                                                            fill="#FFFFFD" />
                                                    </g>
                                                    <mask id="mask2_2_1080" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="14" width="5"
                                                        height="9">
                                                        <path d="M0 14.7505H4.97615V22.016H0V14.7505Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask2_2_1080)">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M2.48005 16.0425C1.91668 16.0425 1.45968 16.499 1.45968 17.0624C1.45968 17.6257 1.91668 18.0825 2.48005 18.0825C3.04368 18.0825 3.50069 17.6257 3.50069 17.0624C3.50069 16.499 3.04368 16.0425 2.48005 16.0425ZM2.48005 14.7654C3.84709 14.7654 4.95526 15.8728 4.95526 17.239C4.95526 18.6052 3.08824 21.1309 2.48005 22.0101C1.95965 21.2881 0.00537109 18.6052 0.00537109 17.239C0.00537109 15.8728 1.11327 14.7654 2.48005 14.7654Z"
                                                            fill="#FFFFFD" />
                                                    </g>
                                                </svg>
                                                <span style="color:white">{{ __('messages.last_location') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="43" height="27" viewBox="0 0 43 27"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1066" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="10" width="43"
                                                        height="17">
                                                        <path d="M0 10.1787H43V26.0787H0V10.1787Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1066)">
                                                        <path
                                                            d="M40.6567 22.9694C40.272 23.1311 39.8697 23.2768 39.4503 23.4049C39.0299 23.5339 38.5902 23.6464 38.1325 23.7413C37.6726 23.8372 37.1936 23.916 36.6949 23.9777C35.9395 24.0721 35.1687 24.1255 34.3832 24.1478C33.5947 24.1711 32.7932 24.1633 31.9778 24.1332C31.1607 24.1042 30.3302 24.0539 29.4868 23.9927C28.6422 23.9316 27.7848 23.8585 26.9143 23.7849C26.0548 23.7123 25.187 23.6392 24.316 23.5765C23.444 23.5132 22.5679 23.4608 21.6944 23.4292C20.8187 23.3992 19.9447 23.3893 19.0753 23.4126C18.2043 23.4375 17.3375 23.493 16.4801 23.5941C15.9404 23.6578 15.4163 23.7377 14.9056 23.8336C14.3934 23.9305 13.8952 24.043 13.4089 24.1732C12.9211 24.3038 12.4452 24.4515 11.9796 24.618C11.5125 24.7833 11.0558 24.9684 10.6074 25.1711L1.21513 12.6694C1.64023 12.4993 2.07104 12.3454 2.51066 12.208C2.94873 12.0727 3.39561 11.9519 3.85234 11.8466C4.30803 11.743 4.77358 11.6538 5.25156 11.5791C5.72747 11.506 6.21686 11.448 6.71869 11.4034C7.47404 11.3365 8.23041 11.3044 8.99146 11.2987C9.75043 11.2919 10.5146 11.3116 11.285 11.3484C12.0548 11.3868 12.8314 11.4412 13.6168 11.5045C14.4007 11.5677 15.1944 11.6403 15.9974 11.7139C16.7896 11.7865 17.5879 11.8596 18.3879 11.9244C19.1862 11.9876 19.9862 12.0436 20.7824 12.0815C21.5782 12.1193 22.3688 12.138 23.1511 12.1302C23.9303 12.124 24.7002 12.0893 25.455 12.0177C25.9267 11.9747 26.3819 11.9177 26.8215 11.8477C27.2596 11.7772 27.6816 11.6937 28.0896 11.5978C28.4955 11.5024 28.8869 11.393 29.2654 11.2707C29.6418 11.1483 30.0052 11.0135 30.3551 10.8642L41.7588 22.4328C41.4079 22.6288 41.0408 22.8071 40.6567 22.9694ZM42.9818 22.5764C42.9683 22.55 42.9481 22.522 42.9201 22.494L30.8979 10.3935C30.8772 10.3733 30.8507 10.3531 30.8212 10.3344C30.7921 10.3152 30.7584 10.2976 30.7216 10.2805C30.6848 10.2654 30.6454 10.2504 30.6034 10.2375C30.562 10.225 30.5179 10.2152 30.4728 10.2074C30.4489 10.2027 30.4241 10.1991 30.4002 10.196C30.3769 10.1939 30.353 10.1913 30.3297 10.1908C30.3059 10.1892 30.283 10.1892 30.2613 10.1892C30.2379 10.1892 30.2162 10.1908 30.1949 10.1929C30.1778 10.1939 30.1607 10.196 30.1441 10.1991C30.1275 10.2017 30.1115 10.2053 30.0964 10.2084C30.0803 10.2121 30.0663 10.2162 30.0523 10.2209C30.0384 10.225 30.0249 10.2307 30.0129 10.2359C29.6573 10.4044 29.2887 10.5568 28.9051 10.6937C28.5194 10.8305 28.1197 10.9534 27.7029 11.0592C27.2845 11.1659 26.8506 11.2572 26.398 11.3329C25.9439 11.4086 25.4721 11.4692 24.9817 11.5148C24.273 11.5802 23.5539 11.6113 22.824 11.618C22.092 11.6248 21.3496 11.6061 20.5963 11.5703C19.8425 11.5335 19.0784 11.4801 18.3023 11.4169C17.5262 11.3541 16.7393 11.2821 15.9399 11.2085C15.1498 11.1348 14.3525 11.0612 13.5515 10.9969C12.7495 10.9311 11.9439 10.8751 11.1382 10.8362C10.3316 10.7979 9.52388 10.7766 8.71929 10.7818C7.9121 10.7875 7.10803 10.8207 6.3081 10.8912C5.74302 10.9399 5.19453 11.0058 4.66108 11.0892C4.12503 11.1727 3.60453 11.2743 3.09544 11.393C2.5848 11.5123 2.08659 11.6502 1.59824 11.8062C1.10833 11.9633 0.628273 12.1395 0.156509 12.3355C0.119701 12.35 0.0891143 12.3676 0.065267 12.3873C0.0414195 12.4076 0.0243118 12.4288 0.0134248 12.4511C0.00357487 12.4734 -5.42135e-05 12.4978 0.00357477 12.5221C0.00772215 12.5465 0.018609 12.5714 0.0372722 12.5968L9.851 25.8103C9.87226 25.8394 9.89869 25.8658 9.93032 25.8902C9.96246 25.9151 9.99875 25.9384 10.0392 25.9586C10.0796 25.9793 10.1242 25.9985 10.1714 26.0141C10.2191 26.0296 10.2694 26.0431 10.3217 26.053C10.3508 26.0587 10.3803 26.0618 10.4083 26.0654C10.4373 26.0685 10.4664 26.0695 10.4949 26.0706C10.5234 26.0721 10.5509 26.0721 10.5783 26.0706C10.6058 26.0695 10.6323 26.0675 10.6587 26.0638C10.68 26.0618 10.7012 26.0587 10.7214 26.054C10.7422 26.0509 10.7613 26.0452 10.7805 26.041C10.7992 26.0353 10.8179 26.0286 10.835 26.0218C10.8531 26.0151 10.8692 26.0084 10.8847 26.0006C11.3472 25.7647 11.8194 25.5516 12.3021 25.3603C12.7832 25.1701 13.2752 25.0006 13.7812 24.8528C14.2845 24.7056 14.8019 24.5786 15.3343 24.4728C15.8647 24.366 16.4111 24.2794 16.9746 24.2126C17.7849 24.1156 18.5999 24.0607 19.4221 24.0373C20.2417 24.014 21.0691 24.0228 21.9053 24.0518C22.74 24.0819 23.5845 24.1332 24.4399 24.1944C25.2938 24.2566 26.158 24.3292 27.0336 24.4039C27.8962 24.4759 28.7656 24.5485 29.635 24.6107C30.5039 24.6734 31.3728 24.7248 32.2359 24.7548C33.097 24.7833 33.9519 24.7916 34.7938 24.7667C35.6332 24.7413 36.4585 24.6833 37.2626 24.5817C37.8276 24.5106 38.3673 24.4204 38.8837 24.3105C39.399 24.2001 39.8899 24.071 40.3596 23.9217C40.8278 23.7724 41.2731 23.6029 41.6982 23.4147C42.1217 23.227 42.5245 23.0186 42.9082 22.7916C42.9372 22.7739 42.96 22.7522 42.9756 22.7304C42.9906 22.7081 42.9994 22.6832 42.9999 22.6578C43.001 22.6308 42.9948 22.6044 42.9818 22.5764Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M33.1562 17.1203C32.9058 17.1944 32.6491 17.2623 32.3853 17.3225C32.1203 17.3831 31.8482 17.436 31.5682 17.4816C31.2878 17.5288 30.9985 17.5677 30.7004 17.5998C30.4277 17.6289 30.1498 17.6522 29.8678 17.6698C29.5853 17.688 29.2986 17.7004 29.0077 17.7066C28.7174 17.7149 28.4219 17.717 28.1233 17.7149C27.8242 17.7123 27.5214 17.7066 27.215 17.6968L24.6022 13.2891C24.7645 13.284 24.9257 13.2783 25.0869 13.2705C25.2487 13.2627 25.4099 13.2539 25.5711 13.2435C25.7318 13.2337 25.8936 13.2223 26.0538 13.2093C26.2145 13.1969 26.3742 13.1824 26.5349 13.1668C26.8304 13.1393 27.1186 13.1067 27.4006 13.0699C27.6816 13.033 27.9564 12.9921 28.2254 12.9475C28.494 12.9019 28.7573 12.8526 29.015 12.7992C29.2726 12.7458 29.5246 12.6883 29.7724 12.6245L33.8856 16.874C33.6492 16.9627 33.4055 17.0451 33.1562 17.1203ZM37.9381 22.0966C37.6835 22.1796 37.4222 22.2547 37.1532 22.3216C36.8831 22.389 36.6062 22.4481 36.3196 22.5005C36.0329 22.5528 35.7374 22.5974 35.432 22.6342C35.0308 22.6819 34.6197 22.7177 34.1992 22.74C33.7783 22.7633 33.3469 22.7758 32.9083 22.7768C32.4687 22.7789 32.0203 22.7711 31.5651 22.7566C31.1084 22.741 30.6454 22.7177 30.1752 22.6897L27.3835 17.9809C27.6961 17.9907 28.0056 17.9964 28.311 17.9975C28.6163 17.9985 28.9191 17.9964 29.2172 17.9886C29.5153 17.9798 29.8097 17.9674 30.1006 17.9482C30.3909 17.9295 30.6771 17.9062 30.9591 17.8751C31.2592 17.843 31.549 17.8036 31.8316 17.7579C32.1141 17.7113 32.3878 17.6589 32.6538 17.5998C32.9198 17.5412 33.1784 17.4744 33.4299 17.4018C33.6813 17.3282 33.9265 17.2483 34.1645 17.1612L38.6799 21.825C38.4394 21.9235 38.1921 22.0142 37.9381 22.0966ZM28.8678 22.5995C28.6257 22.5819 28.382 22.5616 28.1368 22.5419C27.8911 22.5228 27.6443 22.502 27.3965 22.4808C27.1482 22.4595 26.8983 22.4383 26.6479 22.417C26.1393 22.374 25.6281 22.3304 25.1144 22.289C24.6011 22.2464 24.0848 22.2076 23.5669 22.1708C23.0485 22.1355 22.5275 22.1028 22.0049 22.0774C21.4828 22.0515 20.9582 22.0318 20.4315 22.0199L17.4391 17.2623C17.844 17.2826 18.2469 17.3059 18.6497 17.3328C19.0514 17.3582 19.4522 17.3883 19.8524 17.4194C20.2516 17.4505 20.6497 17.4832 21.0463 17.5174C21.4429 17.5511 21.838 17.5853 22.2304 17.62C22.628 17.6553 23.0226 17.69 23.4134 17.7237C23.8043 17.7569 24.1916 17.7891 24.5757 17.8191C24.9589 17.8492 25.3389 17.8761 25.7158 17.9005C26.0916 17.9238 26.4633 17.9441 26.8314 17.9606L29.5904 22.6519C29.3514 22.6363 29.1104 22.6187 28.8678 22.5995ZM18.7456 22.0132C18.3749 22.0183 18.0032 22.0297 17.6304 22.0463C17.2577 22.0629 16.8834 22.0852 16.5096 22.1142C16.1338 22.1433 15.7579 22.1791 15.3815 22.2221C15.0487 22.2599 14.7221 22.3035 14.4012 22.3517C14.0798 22.3994 13.7646 22.4528 13.454 22.5108C13.1425 22.5689 12.8361 22.6332 12.5338 22.7021C12.2306 22.7711 11.9325 22.8457 11.6359 22.9271L10.6012 21.5829L18.3749 19.6424L19.8545 22.0106C19.4859 22.0075 19.1162 22.0075 18.7456 22.0132ZM8.7224 17.7994C9.01686 17.7357 9.31547 17.6781 9.61875 17.6242C9.92099 17.5724 10.2279 17.5241 10.5405 17.4806C10.8521 17.4386 11.1699 17.4008 11.4939 17.3671C11.9465 17.3204 12.3985 17.2846 12.8496 17.2582C13.3001 17.2323 13.7495 17.2157 14.198 17.2069C14.6459 17.1981 15.0928 17.197 15.5391 17.2027C15.9839 17.2079 16.4293 17.2203 16.8725 17.2369L18.1815 19.3324L10.3642 21.276L7.84575 18.0063C8.13503 17.9316 8.4269 17.8627 8.7224 17.7994ZM5.01257 13.0154C5.292 12.9444 5.57506 12.8806 5.86278 12.8252C6.15103 12.7681 6.44342 12.7194 6.74203 12.6769C7.0396 12.6359 7.3434 12.6002 7.65497 12.5722C7.94269 12.5457 8.23353 12.5255 8.52696 12.511C8.82038 12.4965 9.11692 12.4877 9.41605 12.483C9.71518 12.4789 10.0164 12.4789 10.3202 12.483C10.6245 12.4877 10.9314 12.4965 11.2409 12.5079L12.552 16.9819C12.4457 16.9886 12.3394 16.9953 12.2326 17.0031C12.1253 17.0109 12.019 17.0187 11.9123 17.0275C11.8049 17.0363 11.6976 17.0451 11.5908 17.0555C11.4835 17.0653 11.3762 17.0752 11.2689 17.0866C10.9449 17.1187 10.6271 17.1566 10.315 17.1991C10.0024 17.2411 9.69548 17.2883 9.39324 17.3406C9.08996 17.393 8.79135 17.45 8.49689 17.5112C8.20087 17.5729 7.909 17.6397 7.61972 17.7123L4.18258 13.2503C4.45579 13.1647 4.73211 13.087 5.01257 13.0154ZM12.848 12.5965C13.2052 12.6214 13.565 12.6484 13.9279 12.6784C14.2903 12.707 14.6563 12.7381 15.0243 12.7718C15.3924 12.8039 15.7631 12.8376 16.1364 12.8708C16.409 12.8967 16.6833 12.9211 16.9575 12.9454C17.2323 12.9698 17.5071 12.9942 17.7829 13.0175C18.0576 13.0413 18.3339 13.0647 18.6103 13.087C18.8866 13.1082 19.1629 13.129 19.4403 13.1492L19.8866 17.1467C19.3324 17.1021 18.7746 17.0622 18.2152 17.0275C17.6543 16.9933 17.0923 16.9642 16.5272 16.9451C15.9622 16.9254 15.394 16.914 14.8242 16.914C14.2529 16.915 13.6796 16.9264 13.1041 16.9528L11.7852 12.5323C12.1362 12.5499 12.4903 12.5722 12.848 12.5965ZM21.0106 13.2451C21.3527 13.2627 21.6954 13.2762 22.0381 13.2871C22.3813 13.2974 22.7234 13.3042 23.0661 13.3073C23.4083 13.3094 23.7499 13.3083 24.0921 13.3016L26.6639 17.6755C26.3062 17.66 25.9444 17.6387 25.5789 17.6154C25.2129 17.5921 24.8433 17.5656 24.4705 17.5366C24.0962 17.5075 23.7193 17.4764 23.3388 17.4443C22.9578 17.4106 22.5741 17.3774 22.1879 17.3427C22.0433 17.3308 21.8991 17.3183 21.755 17.3048C21.6109 17.2924 21.4657 17.2794 21.3211 17.267C21.1754 17.2535 21.0308 17.2411 20.8856 17.2292C20.7399 17.2167 20.5948 17.2048 20.4486 17.1923L19.983 13.186C20.3252 13.2083 20.6674 13.228 21.0106 13.2451ZM30.0555 12.3918C30.0425 12.384 30.028 12.3752 30.0114 12.3674C29.9953 12.3596 29.9772 12.3529 29.9585 12.3461C29.9404 12.3394 29.9202 12.3337 29.8989 12.3295C29.8844 12.3249 29.8699 12.3228 29.8559 12.3207C29.8408 12.3187 29.8274 12.3161 29.8123 12.315C29.7988 12.314 29.7849 12.314 29.7709 12.314C29.7574 12.314 29.7439 12.315 29.732 12.3161C29.7268 12.3161 29.7221 12.3176 29.7175 12.3176C29.7123 12.3187 29.7081 12.3187 29.7035 12.3197C29.6988 12.3207 29.6946 12.3218 29.69 12.3218C29.6853 12.3228 29.6812 12.3238 29.677 12.3249C29.4188 12.3944 29.156 12.4576 28.8875 12.5151C28.6184 12.5742 28.3436 12.6282 28.0637 12.6759C27.7822 12.7251 27.495 12.7681 27.2005 12.807C26.9061 12.8464 26.6033 12.8806 26.2933 12.9107C25.4571 12.9911 24.6131 13.0315 23.7649 13.0424C22.9147 13.0533 22.0614 13.0341 21.2076 12.9962C20.3522 12.9589 19.4983 12.9009 18.6476 12.8329C17.7953 12.765 16.9472 12.6883 16.1058 12.6116C15.3411 12.5421 14.5858 12.4732 13.8418 12.413C13.0974 12.3529 12.3638 12.3005 11.6427 12.2647C10.9195 12.2305 10.2092 12.2103 9.5104 12.216C8.81001 12.2207 8.12155 12.2492 7.44553 12.3104C7.10544 12.3415 6.77417 12.3798 6.44912 12.4265C6.12303 12.4721 5.80368 12.5265 5.49056 12.5893C5.17639 12.6515 4.86741 12.7225 4.56362 12.8013C4.25879 12.8806 3.95862 12.9688 3.66208 13.0657C3.64083 13.0724 3.62268 13.0813 3.60869 13.0911C3.59469 13.101 3.5838 13.1134 3.57706 13.1258C3.57032 13.1378 3.56773 13.1512 3.56929 13.1647C3.57084 13.1782 3.57706 13.1912 3.58795 13.2062L11.2321 23.1843C11.2414 23.1967 11.2539 23.2086 11.2673 23.22C11.2808 23.2299 11.2964 23.2413 11.3135 23.2501C11.3301 23.2589 11.3492 23.2677 11.3684 23.2755C11.3881 23.2823 11.4089 23.289 11.4301 23.2937C11.4467 23.2978 11.4633 23.3009 11.4799 23.3035C11.4965 23.3066 11.5136 23.3092 11.5297 23.3102C11.5457 23.3113 11.5618 23.3113 11.5774 23.3113C11.5929 23.3113 11.6079 23.3102 11.623 23.3082C11.6292 23.3082 11.6349 23.3066 11.6411 23.3056C11.6463 23.3045 11.6525 23.3035 11.6582 23.3025C11.6639 23.3009 11.6691 23.3004 11.6748 23.2988C11.6805 23.2978 11.6862 23.2957 11.6909 23.2947C12.0019 23.2045 12.3156 23.1221 12.6329 23.0448C12.9501 22.9691 13.2716 22.8991 13.5982 22.8359C13.9237 22.7711 14.255 22.7146 14.5925 22.6622C14.9295 22.6109 15.2732 22.5653 15.6231 22.5254C16.5641 22.416 17.5024 22.3548 18.4381 22.3289C19.3708 22.3035 20.3008 22.3133 21.2267 22.346C22.1511 22.3771 23.0713 22.4326 23.9863 22.4984C24.8998 22.5653 25.8075 22.642 26.7065 22.7187C27.5214 22.7882 28.3245 22.8571 29.1125 22.9147C29.8999 22.9728 30.6729 23.0215 31.4277 23.0505C32.182 23.0806 32.9187 23.0904 33.6341 23.0744C34.348 23.0562 35.0406 23.0116 35.7099 22.9302C36.0453 22.8893 36.3688 22.84 36.6835 22.7825C36.9961 22.7244 37.2989 22.6576 37.5918 22.5819C37.8847 22.5072 38.1677 22.4227 38.4425 22.3304C38.7167 22.2366 38.9832 22.1355 39.2419 22.024C39.2611 22.0163 39.2766 22.0064 39.288 21.994C39.2989 21.9831 39.3062 21.9696 39.3088 21.9561C39.3119 21.9426 39.3098 21.9281 39.3046 21.9126C39.2984 21.8981 39.288 21.8825 39.274 21.868L30.0897 12.4198C30.0798 12.4109 30.0684 12.4006 30.0555 12.3918Z"
                                                        fill="white" />
                                                    <mask id="mask1_2_1066" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="12" y="0" width="11"
                                                        height="17">
                                                        <path d="M12.4753 0H22.9599V16.1509H12.4753V0Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_2_1066)">
                                                        <path
                                                            d="M17.6706 8.59706C15.7861 8.59706 14.2583 7.06927 14.2583 5.18636C14.2583 3.3019 15.7861 1.77566 17.6706 1.77566C19.5545 1.77566 21.0823 3.3019 21.0823 5.18636C21.0823 7.06927 19.5545 8.59706 17.6706 8.59706ZM17.6706 0.00680542C14.8094 0.00680542 12.49 2.32571 12.49 5.18636C12.49 11.0865 17.6706 16.0654 17.6706 16.0654C17.6706 16.0654 22.8507 11.0865 22.8507 5.18636C22.8507 2.32571 20.5318 0.00680542 17.6706 0.00680542Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>
                                                <span style="color:white">{{ __('messages.geofence_sector') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="31" height="21" viewBox="0 0 31 21"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1131" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="31"
                                                        height="21">
                                                        <path d="M0 0H30.0397V21H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1131)">
                                                        <path
                                                            d="M29.0381 16.5001C29.0381 16.7753 28.8132 16.9998 28.5376 16.9998H28.0367V15.4997C28.0367 15.2245 27.8118 14.9999 27.5362 14.9999H25.5334C25.2578 14.9999 25.0329 15.2245 25.0329 15.4997V18.2598L22.8544 20.0001H12.6829L8.81097 17.0994C8.72477 17.035 8.62119 16.9998 8.51146 16.9998H5.00711V6.49985H8.51146C8.5723 6.49985 8.63097 6.48826 8.68747 6.4687L12.6069 4.99974H25.0329V7.99995C25.0329 8.2752 25.2578 8.49974 25.5334 8.49974H27.5362C27.8118 8.49974 28.0367 8.2752 28.0367 7.99995V6.49985H28.5376C28.8132 6.49985 29.0381 6.72439 29.0381 7V16.5001ZM20.0266 2.99984V3.99979H17.5233V2.99984H20.0266ZM15.02 1.9999V0.999948H22.5296V1.9999H15.02ZM4.00571 12.4999H3.00432V10.9998H4.00571V12.4999ZM2.00328 10.5V16.9998H1.00189V6.49985H2.00328V10.5ZM28.5376 5.4999H27.5362C27.2606 5.4999 27.0357 5.72444 27.0357 6.00005V7.49979H26.0343V4.49995C26.0343 4.22434 25.8094 3.99979 25.5334 3.99979H21.0277V2.99984H23.0304C23.3061 2.99984 23.531 2.7753 23.531 2.50005V0.499793C23.531 0.224545 23.3061 0 23.0304 0H14.5195C14.2435 0 14.0186 0.224545 14.0186 0.499793V2.50005C14.0186 2.7753 14.2435 2.99984 14.5195 2.99984H16.5219V3.99979H12.5167C12.4562 3.99979 12.3975 4.01174 12.3407 4.0313L8.42164 5.4999H4.50659C4.23062 5.4999 4.00571 5.72444 4.00571 6.00005V9.99984H3.00432V6.00005C3.00432 5.72444 2.77941 5.4999 2.5038 5.4999H0.501368C0.225395 5.4999 0.000488281 5.72444 0.000488281 6.00005V17.5C0.000488281 17.7752 0.225395 17.9998 0.501368 17.9998H2.5038C2.77941 17.9998 3.00432 17.7752 3.00432 17.5V13.4998H4.00571V17.5C4.00571 17.7752 4.23062 17.9998 4.50659 17.9998H8.34522L12.2175 20.9004C12.3037 20.9649 12.4073 21 12.5167 21H23.0304C23.1438 21 23.2554 20.9609 23.3434 20.8906L25.8463 18.8904C25.9658 18.7948 26.0343 18.6521 26.0343 18.4999V15.9999H27.0357V17.5C27.0357 17.7752 27.2606 17.9998 27.5362 17.9998H28.5376C29.3666 17.9998 30.0395 17.328 30.0395 16.5001V7C30.0395 6.17172 29.3666 5.4999 28.5376 5.4999Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M15.7516 14.9022L16.9776 12.207C17.0482 12.0527 17.0344 11.873 16.9424 11.7285C16.8504 11.5858 16.6922 11.5 16.5219 11.5H15.1921L16.393 7.49986H19.164L17.5896 10.252C17.5016 10.4063 17.5016 10.5975 17.5918 10.7518C17.6816 10.9042 17.846 10.9999 18.0239 10.9999H19.3791L15.7516 14.9022ZM20.5272 9.99991H18.8862L20.4605 7.24815C20.5485 7.09387 20.5485 6.90228 20.4587 6.74799C20.3689 6.59552 20.2045 6.49991 20.0267 6.49991H16.0214C15.8005 6.49991 15.6049 6.64441 15.5423 6.85737L14.0404 11.8575C13.9951 12.0078 14.0226 12.1718 14.1186 12.299C14.2124 12.4257 14.3609 12.5 14.5195 12.5H15.7455L13.563 17.2929C13.4613 17.5156 13.5359 17.7793 13.7412 17.9158C13.8252 17.9727 13.923 17.9999 14.0186 17.9999C14.1537 17.9999 14.2866 17.9452 14.3844 17.8398L20.893 10.8398C21.0299 10.6953 21.065 10.4823 20.9868 10.3009C20.9064 10.1173 20.7267 9.99991 20.5272 9.99991Z"
                                                        fill="white" />
                                                </svg>
                                                <span style="color:white">{{ __('messages.engine') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="40" height="26" viewBox="0 0 40 26"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M15.6115 12.3353C15.6131 10.9764 15.6159 9.61993 15.6184 8.2637C15.623 6.04743 15.6274 3.83116 15.6282 1.60463C15.6286 1.39695 15.6171 1.21041 15.6079 1.06281C15.5876 0.729097 15.5755 0.534603 15.7176 0.322104C15.9328 0.000947532 16.2037 0.000947494 16.8551 0.000947494H26.4481C26.688 0.000947494 26.6342 0.00115685 26.6505 0.00115685C27.032 -0.00323966 27.2097 -0.00491455 27.4105 0.18937C27.5813 0.354763 27.6016 0.512201 27.6399 0.807397C27.65 0.885697 27.6628 0.982839 27.691 1.1474L30.0806 15.0057L29.157 15.1631L26.7676 1.30504C26.7454 1.17691 26.7271 1.03727 26.7129 0.924428C26.7123 0.920869 26.7123 0.917729 26.7123 0.914798C26.7027 0.926731 26.6865 0.935315 26.6581 0.935524C26.5203 0.93678 26.5335 0.938665 26.4481 0.938665H16.8551C16.555 0.938665 16.5592 0.746264 16.4945 0.84236C16.46 0.894281 16.5343 0.870623 16.5427 1.00775C16.5515 1.15556 16.563 1.34231 16.563 1.60463C16.5617 3.83116 16.5576 6.04743 16.5532 8.2637C16.5506 9.61993 16.5477 10.9764 16.5458 12.3353H15.6115ZM26.7579 0.859946C26.7117 0.814934 26.7297 0.852828 26.723 0.889465C26.7481 0.871879 26.805 0.905377 26.7579 0.859946Z"
                                                        fill="white" />
                                                    <mask id="mask0_2_1138" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="31" y="0" width="9"
                                                        height="20">
                                                        <path d="M31.9641 0.119293H39.0038V19.7939H31.9641V0.119293Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1138)">
                                                        <path
                                                            d="M32.9035 0.118927V18.9921H39.0038V19.783H31.9653V0.118927H32.9035Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M30.345 20.3666V15.5535H20.8059V14.1681C20.8059 13.7938 20.6523 13.4528 20.4048 13.2055C20.1569 12.958 19.8163 12.8042 19.4418 12.8042H13.0454C12.6707 12.8042 12.3296 12.958 12.0822 13.2055C11.8347 13.4528 11.6811 13.7938 11.6811 14.1681V21.8901C11.6811 22.2146 11.8144 22.51 12.0288 22.7244C12.2432 22.9388 12.5384 23.0717 12.8629 23.0717H13.51V24.0095H12.8629C12.2794 24.0095 11.7491 23.7712 11.3656 23.3875C10.9812 23.0035 10.7429 22.4734 10.7429 21.8901V14.1681C10.7429 13.5346 11.0019 12.9593 11.4189 12.5421C11.836 12.1252 12.4117 11.8662 13.0454 11.8662H19.4418C20.0753 11.8662 20.6506 12.1252 21.0681 12.5425C21.4851 12.9593 21.7445 13.5348 21.7445 14.1681V14.6155H31.2831V20.3666H30.345ZM17.4922 23.0717V24.0095H23.4964V23.0717H17.4922Z"
                                                        fill="white" />
                                                    <mask id="mask1_2_1138" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="22" y="17" width="10"
                                                        height="9">
                                                        <path d="M22.4783 17.007H31.4824V26H22.4783V17.007Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_2_1138)">
                                                        <path
                                                            d="M26.9653 17.9703C25.9857 17.9703 25.0988 18.3672 24.4572 19.0089C23.8151 19.6504 23.4181 20.537 23.4181 21.5162C23.4181 22.4954 23.8151 23.382 24.4572 24.0235C25.0988 24.6651 25.9857 25.0621 26.9653 25.0621C27.9447 25.0621 28.8317 24.6651 29.4734 24.0235C30.1153 23.382 30.5124 22.4954 30.5124 21.5162C30.5124 20.537 30.1153 19.6504 29.4734 19.0089C28.8317 18.3672 27.9447 17.9703 26.9653 17.9703ZM23.7935 18.3454C24.6054 17.5342 25.7267 17.0323 26.9653 17.0323C28.2036 17.0323 29.3252 17.5342 30.1371 18.3454C30.9485 19.1571 31.4506 20.2782 31.4506 21.5162C31.4506 22.7545 30.9485 23.8752 30.1371 24.6869C29.3252 25.4982 28.2036 26 26.9653 26C25.7267 26 24.6054 25.4982 23.7935 24.6869C22.982 23.8752 22.48 22.7543 22.48 21.5162C22.48 20.2782 22.982 19.1571 23.7935 18.3454Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M26.9651 21.0321C26.8315 21.0321 26.7103 21.0865 26.6228 21.1741C26.5353 21.2614 26.4809 21.3826 26.4809 21.5161C26.4809 21.6501 26.5353 21.7709 26.6228 21.8582C26.7103 21.9457 26.8315 22.0002 26.9651 22.0002C27.0987 22.0002 27.2199 21.9457 27.3074 21.8582C27.3949 21.7709 27.4491 21.6501 27.4491 21.5161C27.4491 21.3826 27.3949 21.2614 27.3074 21.1741C27.2199 21.0865 27.0987 21.0321 26.9651 21.0321ZM25.9593 20.5108C26.2169 20.2537 26.5726 20.0944 26.9651 20.0944C27.3577 20.0944 27.7134 20.2537 27.9707 20.5108C28.228 20.7681 28.3875 21.1238 28.3875 21.5161C28.3875 21.9087 28.228 22.2642 27.9707 22.5215C27.7134 22.7788 27.3577 22.9381 26.9651 22.9381C26.5721 22.9381 26.2169 22.7788 25.9593 22.5215C25.702 22.2642 25.5427 21.9087 25.5427 21.5161C25.5427 21.1238 25.702 20.7681 25.9593 20.5108Z"
                                                        fill="white" />
                                                    <mask id="mask2_2_1138" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="13" y="21" width="5"
                                                        height="5">
                                                        <path d="M13.0229 21.0802H17.9753V25.9999H13.0229V21.0802Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask2_2_1138)">
                                                        <path
                                                            d="M15.5012 22.0189C15.0808 22.0189 14.7004 22.1893 14.4249 22.4646C14.1494 22.7397 13.9792 23.1203 13.9792 23.5405C13.9792 23.9607 14.1494 24.3409 14.4249 24.6164C14.7004 24.8917 15.0808 25.0619 15.5012 25.0619C15.9214 25.0619 16.3022 24.8917 16.5773 24.6164C16.8528 24.3409 17.023 23.9607 17.023 23.5405C17.023 23.1203 16.8528 22.7397 16.5773 22.4646C16.3022 22.1893 15.9214 22.0189 15.5012 22.0189ZM13.7616 21.8013C14.2067 21.3562 14.8218 21.0809 15.5012 21.0809C16.1803 21.0809 16.7957 21.3562 17.2407 21.8013C17.6861 22.2464 17.9616 22.8615 17.9616 23.5405C17.9616 24.2194 17.6861 24.8345 17.2407 25.2794C16.7957 25.7243 16.1803 25.9998 15.5012 25.9998C14.8218 25.9998 14.2067 25.7243 13.7616 25.2794C13.3161 24.8345 13.041 24.2194 13.041 23.5405C13.041 22.8615 13.3161 22.2464 13.7616 21.8013Z"
                                                            fill="white" />
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M15.501 22.9281C15.1624 22.9281 14.8882 23.2024 14.8882 23.5407C14.8882 23.879 15.1624 24.1533 15.501 24.1533C15.8393 24.1533 16.1136 23.879 16.1136 23.5407C16.1136 23.2024 15.8393 22.9281 15.501 22.9281Z"
                                                        fill="white" />
                                                    <path
                                                        d="M21.894 7.9946C21.8995 8.00255 23.7582 10.5025 23.4678 12.9773H26.6096V13.915H22.2927L22.4507 13.3251C23.0443 11.1113 21.1445 8.55526 21.1387 8.54793L21.894 7.9946Z"
                                                        fill="white" />
                                                    <path
                                                        d="M11.3519 7.73479C11.3351 7.72073 11.3197 7.70628 11.3055 7.69143M11.3519 7.73479C11.3686 7.74872 11.3865 7.76224 11.4058 7.77537M11.3519 7.73479L11.4059 7.67009C11.4059 7.67008 11.4059 7.67006 11.4059 7.67005M11.3519 7.73479L11.4059 7.67005M11.3055 7.69143L11.8502 7.94114M11.3055 7.69143C11.2912 7.67657 11.2783 7.66146 11.2668 7.64581M11.3055 7.69143L11.2668 7.64581M11.4058 7.77537C11.4249 7.78837 11.4452 7.80083 11.4664 7.81277M11.4058 7.77537L11.4532 7.7057C11.47 7.71714 11.4881 7.7283 11.5074 7.73916M11.4058 7.77537L11.4533 7.70577L11.6353 7.7977M11.4664 7.81277C11.4877 7.82457 11.51 7.83584 11.5333 7.84658C11.5567 7.85732 11.5808 7.86727 11.6059 7.87669M11.4664 7.81277L11.5077 7.73931C11.5076 7.73926 11.5075 7.73921 11.5074 7.73916M11.4664 7.81277L11.5071 7.73901C11.5072 7.73906 11.5073 7.73911 11.5074 7.73916M11.6059 7.87669C11.6311 7.88597 11.6568 7.89472 11.6835 7.90255C11.71 7.9105 11.7373 7.91766 11.7652 7.92416C11.793 7.93066 11.8214 7.93623 11.8502 7.94114M11.6059 7.87669L11.6355 7.79779C11.6354 7.79776 11.6354 7.79773 11.6353 7.7977M11.6059 7.87669L11.635 7.79761C11.6351 7.79764 11.6352 7.79767 11.6353 7.7977M11.8502 7.94114L11.8643 7.85806C11.8643 7.85806 11.8643 7.85805 11.8643 7.85805L11.8502 7.94114ZM11.6353 7.7977C11.6119 7.78892 11.5897 7.77977 11.5686 7.77003C11.5472 7.76018 11.5268 7.74989 11.5074 7.73916M11.4059 7.67005C11.3915 7.65806 11.3785 7.64578 11.3665 7.63321L11.3665 7.63321L11.3662 7.63293C11.3542 7.62051 11.3438 7.60821 11.3346 7.5958L11.3346 7.5958L11.3344 7.59552C11.3252 7.58313 11.3173 7.57074 11.3106 7.55823L11.3106 7.55823L11.3104 7.55798C11.3035 7.5454 11.2981 7.53322 11.2939 7.52142C11.2894 7.50861 11.2862 7.49656 11.2842 7.48504L11.2012 7.49954C11.1982 7.4827 11.1968 7.46599 11.1968 7.44914C11.1968 7.4323 11.1982 7.41546 11.2012 7.39862L11.2842 7.41312C11.2862 7.4016 11.2894 7.38955 11.2939 7.37674C11.2981 7.36494 11.3035 7.35276 11.3104 7.34018L11.3104 7.34018L11.3106 7.33992C11.3173 7.32741 11.3252 7.31503 11.3344 7.30264L11.3344 7.30264L11.3346 7.30236C11.3438 7.28995 11.3542 7.27765 11.3662 7.26523L11.3662 7.26523L11.3665 7.26495L11.4059 7.67005ZM11.4059 7.22807C11.4205 7.21593 11.4361 7.20412 11.453 7.19274L11.453 7.19275L11.4535 7.19237C11.4702 7.1809 11.4882 7.16982 11.5073 7.15917L11.5075 7.15908C11.5268 7.14831 11.5471 7.13803 11.5686 7.12813C11.5898 7.11839 11.6119 7.10924 11.6353 7.10046C11.6588 7.0918 11.6828 7.08377 11.7076 7.07637C11.7325 7.06894 11.758 7.06221 11.7843 7.05607C11.8102 7.05003 11.8369 7.04478 11.8643 7.04011C11.8916 7.03547 11.9192 7.03158 11.9472 7.02844L11.4059 7.22807ZM11.4059 7.22807C11.4059 7.22808 11.4059 7.22809 11.4059 7.22811L11.3519 7.16337L11.4059 7.22807ZM12.9245 7.55823L12.9246 7.55798C12.9315 7.54539 12.9369 7.53321 12.9411 7.52142C12.9456 7.50861 12.9488 7.49656 12.9508 7.48504L13.0339 7.49954L12.9508 7.48515C12.9529 7.47295 12.954 7.46105 12.954 7.44914C12.954 7.4372 12.9529 7.42517 12.9508 7.413L13.0339 7.39862L12.9508 7.41312C12.9488 7.4016 12.9456 7.38955 12.9411 7.37674C12.9369 7.36494 12.9315 7.35276 12.9246 7.34018L12.9245 7.33992C12.9177 7.32741 12.9098 7.31503 12.9006 7.30264L12.9004 7.30236C12.8912 7.28993 12.8807 7.27754 12.8687 7.26495L12.9245 7.55823ZM12.9245 7.55823C12.9177 7.57074 12.9098 7.58313 12.9006 7.59552L12.9004 7.5958M12.9245 7.55823L12.9004 7.5958M12.9004 7.5958C12.8912 7.60822 12.8807 7.62062 12.8687 7.63321M12.9004 7.5958L12.8687 7.63321M12.5278 7.82168L12.5278 7.82168C12.5521 7.81454 12.576 7.80646 12.5997 7.7977C12.6231 7.78892 12.6453 7.77977 12.6664 7.77003C12.6879 7.76013 12.7084 7.74979 12.7279 7.73901L12.7686 7.81277M12.5278 7.82168L12.8291 7.67005C12.8291 7.67006 12.8291 7.67008 12.8291 7.67009C12.8145 7.68223 12.7988 7.69412 12.7817 7.70577L12.8292 7.77537M12.5278 7.82168L12.5273 7.82182M12.5278 7.82168L12.5273 7.82182M12.7686 7.81277L12.7275 7.73921C12.7468 7.72844 12.7648 7.71727 12.7818 7.7057L12.8292 7.77537M12.7686 7.81277C12.79 7.80083 12.8101 7.78837 12.8292 7.77537M12.7686 7.81277C12.7473 7.82457 12.725 7.83584 12.7017 7.84658C12.6783 7.85732 12.6542 7.86727 12.6291 7.87669L12.8292 7.77537M12.5273 7.82182C12.5027 7.82921 12.4771 7.83593 12.4507 7.84209M12.5273 7.82182L12.4507 7.84209M12.2078 6.9374C12.2378 6.93899 12.2676 6.94151 12.2972 6.94469L12.2878 7.02844C12.3158 7.03158 12.3434 7.03547 12.3707 7.04011L12.3848 6.95702C12.4136 6.96193 12.442 6.9675 12.4699 6.974C12.4977 6.98049 12.525 6.98766 12.5515 6.99561C12.5782 7.00357 12.6039 7.01219 12.6291 7.02147M12.2078 6.9374L12.3707 7.0401C12.3981 7.04477 12.4248 7.05002 12.4507 7.05607C12.4771 7.06223 12.5027 7.06895 12.5273 7.07633L12.5274 7.07637C12.5522 7.08377 12.5762 7.0918 12.5997 7.10046M12.2078 6.9374C12.1777 6.93567 12.1476 6.93488 12.1175 6.93488M12.2078 6.9374L12.1175 6.93488M12.6291 7.02147L12.5995 7.10036C12.5996 7.10039 12.5997 7.10043 12.5997 7.10046M12.6291 7.02147C12.6542 7.03089 12.6783 7.04083 12.7017 7.05157C12.725 7.06232 12.7473 7.07359 12.7686 7.08552M12.6291 7.02147L12.6 7.10055C12.5999 7.10052 12.5998 7.10049 12.5997 7.10046M12.5997 7.10046L12.7686 7.08552M12.7686 7.08552C12.79 7.09733 12.8101 7.10979 12.8292 7.12292L12.7686 7.08552ZM12.8687 7.63321L12.9296 7.69143L12.8687 7.63321ZM12.4507 7.84209C12.4248 7.84814 12.3981 7.85338 12.3707 7.85806L12.4507 7.84209ZM11.2668 7.64581C11.2553 7.63029 11.2452 7.61451 11.2364 7.59833L11.2668 7.64581ZM12.1175 6.93488C12.0874 6.93488 12.0573 6.93567 12.0272 6.9374L12.1175 6.93488ZM12.8291 7.22807C12.8291 7.22808 12.8291 7.22809 12.8291 7.22811L12.8831 7.16337L12.8291 7.22807Z"
                                                        stroke="white" stroke-width="0.168549" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <mask id="mask3_2_1138" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="14"
                                                        height="8">
                                                        <path d="M0 0.244049H13.917V7.47511H0V0.244049Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask3_2_1138)">
                                                        <mask id="path-14-inside-1_2_1138" fill="white">
                                                            <path
                                                                d="M13.789 3.85087C13.789 3.90842 13.7863 3.96597 13.7807 4.02353C13.7753 4.08095 13.7671 4.13837 13.7561 4.19566C13.7451 4.25294 13.7314 4.3101 13.715 4.36699C13.6987 4.42401 13.6794 4.48064 13.6577 4.53713C13.6358 4.59363 13.6113 4.64972 13.5841 4.70555C13.5569 4.76138 13.5272 4.81694 13.4947 4.87198C13.4622 4.92701 13.4271 4.98165 13.3894 5.03589C13.3517 5.09012 13.3114 5.14383 13.2686 5.19701C13.2259 5.25019 13.1805 5.30283 13.1327 5.35482C13.0848 5.4068 13.0345 5.45826 12.9818 5.50905C12.9291 5.55984 12.8739 5.60983 12.8164 5.6593C12.759 5.70863 12.699 5.7573 12.637 5.80517C12.5748 5.85304 12.5103 5.89999 12.4438 5.94627C12.377 5.99255 12.3082 6.0379 12.2373 6.08233C12.1663 6.12688 12.0933 6.17051 12.0182 6.21308C11.943 6.25578 11.8658 6.29742 11.7868 6.33814C11.7076 6.37885 11.6267 6.4185 11.5438 6.45722C11.4608 6.49581 11.3762 6.53347 11.2898 6.56994C11.2033 6.60654 11.1151 6.64182 11.0252 6.67616C10.9353 6.71051 10.8439 6.74366 10.7508 6.77562C10.6579 6.80758 10.5633 6.83835 10.4674 6.86792C10.3714 6.89749 10.2741 6.92587 10.1754 6.95306C10.0768 6.98024 9.9769 7.0061 9.87572 7.03064C9.77467 7.0553 9.67243 7.07864 9.56899 7.10065C9.46568 7.12267 9.36132 7.14335 9.25603 7.16272C9.1506 7.18221 9.04438 7.20025 8.93736 7.21696C8.83034 7.23366 8.72253 7.24905 8.61405 7.26297C8.50544 7.27703 8.3963 7.28963 8.28663 7.30077C8.17696 7.31204 8.06676 7.32185 7.95603 7.33034C7.84543 7.33883 7.73444 7.34585 7.62304 7.35142C7.51165 7.35713 7.40012 7.36137 7.28846 7.36415C7.17667 7.36694 7.06488 7.3684 6.95295 7.3684C6.84116 7.3684 6.72937 7.36694 6.61758 7.36415C6.50579 7.36137 6.39426 7.35713 6.283 7.35142C6.17161 7.34585 6.06061 7.33883 5.94988 7.33034C5.83928 7.32185 5.72908 7.31204 5.61941 7.30077C5.50961 7.28963 5.40047 7.2769 5.29199 7.26297C5.18351 7.24905 5.0757 7.23366 4.96855 7.21696C4.86153 7.20025 4.75531 7.18221 4.65002 7.16272C4.54472 7.14335 4.44036 7.12267 4.33692 7.10065C4.23361 7.07864 4.13137 7.0553 4.03019 7.03064C3.92914 7.0061 3.82915 6.98024 3.73048 6.95306C3.63182 6.92587 3.53448 6.89749 3.43861 6.86792C3.3426 6.83835 3.24818 6.80758 3.15508 6.77562C3.06212 6.74366 2.97062 6.71051 2.88084 6.67616C2.79093 6.64182 2.70274 6.60654 2.61628 6.56994C2.52982 6.53347 2.44508 6.49581 2.3622 6.45722C2.27931 6.4185 2.19829 6.37885 2.11925 6.33814C2.04008 6.29742 1.96303 6.25578 1.88784 6.21308C1.81265 6.17051 1.73971 6.12688 1.66864 6.08233C1.59769 6.0379 1.52886 5.99255 1.46229 5.94627C1.39559 5.89999 1.33127 5.85304 1.26908 5.80517C1.20688 5.7573 1.14707 5.70863 1.08952 5.6593C1.03197 5.60983 0.976931 5.55984 0.924152 5.50905C0.871372 5.45826 0.821113 5.4068 0.773373 5.35482C0.7255 5.30283 0.680146 5.25019 0.637313 5.19701C0.594479 5.14383 0.554298 5.09012 0.516636 5.03589C0.478841 4.98165 0.443832 4.92701 0.411342 4.87198C0.378852 4.81694 0.349014 4.76138 0.321829 4.70555C0.294644 4.64972 0.27011 4.59363 0.248362 4.53713C0.226481 4.48064 0.207385 4.42401 0.190941 4.36699C0.174497 4.3101 0.160838 4.25294 0.149831 4.19566C0.138957 4.13837 0.130735 4.08095 0.125165 4.02353C0.119728 3.96597 0.116943 3.90842 0.116943 3.85087C0.116943 3.79331 0.119728 3.73576 0.125165 3.67834C0.130735 3.62078 0.138957 3.56336 0.149831 3.50607C0.160838 3.44879 0.174497 3.39176 0.190941 3.33474C0.207385 3.27785 0.226481 3.22109 0.248362 3.16473C0.27011 3.10824 0.294644 3.05201 0.321829 2.99618C0.349014 2.94035 0.378852 2.88492 0.411342 2.82989C0.443832 2.77472 0.478841 2.72008 0.516636 2.66585C0.554298 2.61174 0.594479 2.55803 0.637313 2.50485C0.680146 2.45168 0.7255 2.39903 0.773373 2.34705C0.821113 2.29493 0.871372 2.24348 0.924152 2.19282C0.976931 2.14203 1.03197 2.0919 1.08952 2.04257C1.14707 1.99324 1.20688 1.94457 1.26908 1.8967C1.33127 1.84882 1.39559 1.80175 1.46229 1.7556C1.52886 1.70931 1.59769 1.66396 1.66864 1.6194C1.73971 1.57498 1.81265 1.53135 1.88784 1.48865C1.96303 1.44608 2.04008 1.40431 2.11925 1.3636C2.19829 1.32302 2.27931 1.28323 2.3622 1.24464C2.44508 1.20592 2.52982 1.16839 2.61628 1.13179C2.70274 1.09532 2.79093 1.05991 2.88084 1.02557C2.97062 0.991354 3.06212 0.958201 3.15508 0.926241C3.24818 0.894282 3.3426 0.863383 3.43861 0.833811C3.53448 0.804238 3.63182 0.775859 3.73048 0.748806C3.82915 0.721621 3.92914 0.695761 4.03019 0.671096C4.13137 0.646562 4.23361 0.623223 4.33692 0.601209C4.44036 0.579196 4.54472 0.558376 4.65002 0.539014C4.75531 0.519653 4.86153 0.501618 4.96855 0.484908C5.0757 0.468199 5.18351 0.452816 5.29199 0.438892C5.40047 0.424835 5.50961 0.412237 5.61941 0.400965C5.72908 0.389826 5.83928 0.37988 5.94988 0.371525C6.06061 0.363038 6.17161 0.35601 6.283 0.350307C6.39426 0.344738 6.50579 0.340494 6.61758 0.337709C6.72937 0.334792 6.84116 0.333466 6.95295 0.333466C7.06488 0.333466 7.17667 0.334792 7.28846 0.337709C7.40012 0.340494 7.51165 0.344738 7.62304 0.350307C7.73444 0.35601 7.84543 0.363038 7.95603 0.371525C8.06676 0.37988 8.17696 0.389826 8.28663 0.400965C8.3963 0.412237 8.50544 0.424835 8.61405 0.438892C8.72253 0.452816 8.83034 0.468199 8.93736 0.484908C9.04438 0.501618 9.1506 0.519653 9.25603 0.539014C9.36132 0.558376 9.46568 0.579196 9.56899 0.601209C9.67243 0.623223 9.77467 0.646562 9.87572 0.671096C9.9769 0.695761 10.0768 0.721621 10.1754 0.748806C10.2741 0.775859 10.3714 0.804238 10.4674 0.833811C10.5633 0.863383 10.6579 0.894282 10.7508 0.926241C10.8439 0.958201 10.9353 0.991354 11.0252 1.02557C11.1151 1.05991 11.2033 1.09532 11.2898 1.13179C11.3762 1.16839 11.4608 1.20592 11.5438 1.24464C11.6267 1.28323 11.7076 1.32302 11.7868 1.3636C11.8658 1.40431 11.943 1.44608 12.0182 1.48865C12.0933 1.53135 12.1663 1.57498 12.2373 1.6194C12.3082 1.66396 12.377 1.70931 12.4438 1.7556C12.5103 1.80175 12.5748 1.84882 12.637 1.8967C12.699 1.94457 12.759 1.99324 12.8164 2.04257C12.8739 2.0919 12.9291 2.14203 12.9818 2.19282C13.0345 2.24348 13.0848 2.29493 13.1327 2.34705C13.1805 2.39903 13.2259 2.45168 13.2686 2.50485C13.3114 2.55803 13.3517 2.61174 13.3894 2.66585C13.4271 2.72008 13.4622 2.77472 13.4947 2.82989C13.5272 2.88492 13.5569 2.94035 13.5841 2.99618C13.6113 3.05201 13.6358 3.10824 13.6577 3.16473C13.6794 3.22109 13.6987 3.27785 13.715 3.33474C13.7314 3.39176 13.7451 3.44879 13.7561 3.50607C13.7671 3.56336 13.7753 3.62078 13.7807 3.67834C13.7863 3.73576 13.789 3.79331 13.789 3.85087Z" />
                                                        </mask>
                                                        <path
                                                            d="M13.789 3.85087C13.789 3.90842 13.7863 3.96597 13.7807 4.02353C13.7753 4.08095 13.7671 4.13837 13.7561 4.19566C13.7451 4.25294 13.7314 4.3101 13.715 4.36699C13.6987 4.42401 13.6794 4.48064 13.6577 4.53713C13.6358 4.59363 13.6113 4.64972 13.5841 4.70555C13.5569 4.76138 13.5272 4.81694 13.4947 4.87198C13.4622 4.92701 13.4271 4.98165 13.3894 5.03589C13.3517 5.09012 13.3114 5.14383 13.2686 5.19701C13.2259 5.25019 13.1805 5.30283 13.1327 5.35482C13.0848 5.4068 13.0345 5.45826 12.9818 5.50905C12.9291 5.55984 12.8739 5.60983 12.8164 5.6593C12.759 5.70863 12.699 5.7573 12.637 5.80517C12.5748 5.85304 12.5103 5.89999 12.4438 5.94627C12.377 5.99255 12.3082 6.0379 12.2373 6.08233C12.1663 6.12688 12.0933 6.17051 12.0182 6.21308C11.943 6.25578 11.8658 6.29742 11.7868 6.33814C11.7076 6.37885 11.6267 6.4185 11.5438 6.45722C11.4608 6.49581 11.3762 6.53347 11.2898 6.56994C11.2033 6.60654 11.1151 6.64182 11.0252 6.67616C10.9353 6.71051 10.8439 6.74366 10.7508 6.77562C10.6579 6.80758 10.5633 6.83835 10.4674 6.86792C10.3714 6.89749 10.2741 6.92587 10.1754 6.95306C10.0768 6.98024 9.9769 7.0061 9.87572 7.03064C9.77467 7.0553 9.67243 7.07864 9.56899 7.10065C9.46568 7.12267 9.36132 7.14335 9.25603 7.16272C9.1506 7.18221 9.04438 7.20025 8.93736 7.21696C8.83034 7.23366 8.72253 7.24905 8.61405 7.26297C8.50544 7.27703 8.3963 7.28963 8.28663 7.30077C8.17696 7.31204 8.06676 7.32185 7.95603 7.33034C7.84543 7.33883 7.73444 7.34585 7.62304 7.35142C7.51165 7.35713 7.40012 7.36137 7.28846 7.36415C7.17667 7.36694 7.06488 7.3684 6.95295 7.3684C6.84116 7.3684 6.72937 7.36694 6.61758 7.36415C6.50579 7.36137 6.39426 7.35713 6.283 7.35142C6.17161 7.34585 6.06061 7.33883 5.94988 7.33034C5.83928 7.32185 5.72908 7.31204 5.61941 7.30077C5.50961 7.28963 5.40047 7.2769 5.29199 7.26297C5.18351 7.24905 5.0757 7.23366 4.96855 7.21696C4.86153 7.20025 4.75531 7.18221 4.65002 7.16272C4.54472 7.14335 4.44036 7.12267 4.33692 7.10065C4.23361 7.07864 4.13137 7.0553 4.03019 7.03064C3.92914 7.0061 3.82915 6.98024 3.73048 6.95306C3.63182 6.92587 3.53448 6.89749 3.43861 6.86792C3.3426 6.83835 3.24818 6.80758 3.15508 6.77562C3.06212 6.74366 2.97062 6.71051 2.88084 6.67616C2.79093 6.64182 2.70274 6.60654 2.61628 6.56994C2.52982 6.53347 2.44508 6.49581 2.3622 6.45722C2.27931 6.4185 2.19829 6.37885 2.11925 6.33814C2.04008 6.29742 1.96303 6.25578 1.88784 6.21308C1.81265 6.17051 1.73971 6.12688 1.66864 6.08233C1.59769 6.0379 1.52886 5.99255 1.46229 5.94627C1.39559 5.89999 1.33127 5.85304 1.26908 5.80517C1.20688 5.7573 1.14707 5.70863 1.08952 5.6593C1.03197 5.60983 0.976931 5.55984 0.924152 5.50905C0.871372 5.45826 0.821113 5.4068 0.773373 5.35482C0.7255 5.30283 0.680146 5.25019 0.637313 5.19701C0.594479 5.14383 0.554298 5.09012 0.516636 5.03589C0.478841 4.98165 0.443832 4.92701 0.411342 4.87198C0.378852 4.81694 0.349014 4.76138 0.321829 4.70555C0.294644 4.64972 0.27011 4.59363 0.248362 4.53713C0.226481 4.48064 0.207385 4.42401 0.190941 4.36699C0.174497 4.3101 0.160838 4.25294 0.149831 4.19566C0.138957 4.13837 0.130735 4.08095 0.125165 4.02353C0.119728 3.96597 0.116943 3.90842 0.116943 3.85087C0.116943 3.79331 0.119728 3.73576 0.125165 3.67834C0.130735 3.62078 0.138957 3.56336 0.149831 3.50607C0.160838 3.44879 0.174497 3.39176 0.190941 3.33474C0.207385 3.27785 0.226481 3.22109 0.248362 3.16473C0.27011 3.10824 0.294644 3.05201 0.321829 2.99618C0.349014 2.94035 0.378852 2.88492 0.411342 2.82989C0.443832 2.77472 0.478841 2.72008 0.516636 2.66585C0.554298 2.61174 0.594479 2.55803 0.637313 2.50485C0.680146 2.45168 0.7255 2.39903 0.773373 2.34705C0.821113 2.29493 0.871372 2.24348 0.924152 2.19282C0.976931 2.14203 1.03197 2.0919 1.08952 2.04257C1.14707 1.99324 1.20688 1.94457 1.26908 1.8967C1.33127 1.84882 1.39559 1.80175 1.46229 1.7556C1.52886 1.70931 1.59769 1.66396 1.66864 1.6194C1.73971 1.57498 1.81265 1.53135 1.88784 1.48865C1.96303 1.44608 2.04008 1.40431 2.11925 1.3636C2.19829 1.32302 2.27931 1.28323 2.3622 1.24464C2.44508 1.20592 2.52982 1.16839 2.61628 1.13179C2.70274 1.09532 2.79093 1.05991 2.88084 1.02557C2.97062 0.991354 3.06212 0.958201 3.15508 0.926241C3.24818 0.894282 3.3426 0.863383 3.43861 0.833811C3.53448 0.804238 3.63182 0.775859 3.73048 0.748806C3.82915 0.721621 3.92914 0.695761 4.03019 0.671096C4.13137 0.646562 4.23361 0.623223 4.33692 0.601209C4.44036 0.579196 4.54472 0.558376 4.65002 0.539014C4.75531 0.519653 4.86153 0.501618 4.96855 0.484908C5.0757 0.468199 5.18351 0.452816 5.29199 0.438892C5.40047 0.424835 5.50961 0.412237 5.61941 0.400965C5.72908 0.389826 5.83928 0.37988 5.94988 0.371525C6.06061 0.363038 6.17161 0.35601 6.283 0.350307C6.39426 0.344738 6.50579 0.340494 6.61758 0.337709C6.72937 0.334792 6.84116 0.333466 6.95295 0.333466C7.06488 0.333466 7.17667 0.334792 7.28846 0.337709C7.40012 0.340494 7.51165 0.344738 7.62304 0.350307C7.73444 0.35601 7.84543 0.363038 7.95603 0.371525C8.06676 0.37988 8.17696 0.389826 8.28663 0.400965C8.3963 0.412237 8.50544 0.424835 8.61405 0.438892C8.72253 0.452816 8.83034 0.468199 8.93736 0.484908C9.04438 0.501618 9.1506 0.519653 9.25603 0.539014C9.36132 0.558376 9.46568 0.579196 9.56899 0.601209C9.67243 0.623223 9.77467 0.646562 9.87572 0.671096C9.9769 0.695761 10.0768 0.721621 10.1754 0.748806C10.2741 0.775859 10.3714 0.804238 10.4674 0.833811C10.5633 0.863383 10.6579 0.894282 10.7508 0.926241C10.8439 0.958201 10.9353 0.991354 11.0252 1.02557C11.1151 1.05991 11.2033 1.09532 11.2898 1.13179C11.3762 1.16839 11.4608 1.20592 11.5438 1.24464C11.6267 1.28323 11.7076 1.32302 11.7868 1.3636C11.8658 1.40431 11.943 1.44608 12.0182 1.48865C12.0933 1.53135 12.1663 1.57498 12.2373 1.6194C12.3082 1.66396 12.377 1.70931 12.4438 1.7556C12.5103 1.80175 12.5748 1.84882 12.637 1.8967C12.699 1.94457 12.759 1.99324 12.8164 2.04257C12.8739 2.0919 12.9291 2.14203 12.9818 2.19282C13.0345 2.24348 13.0848 2.29493 13.1327 2.34705C13.1805 2.39903 13.2259 2.45168 13.2686 2.50485C13.3114 2.55803 13.3517 2.61174 13.3894 2.66585C13.4271 2.72008 13.4622 2.77472 13.4947 2.82989C13.5272 2.88492 13.5569 2.94035 13.5841 2.99618C13.6113 3.05201 13.6358 3.10824 13.6577 3.16473C13.6794 3.22109 13.6987 3.27785 13.715 3.33474C13.7314 3.39176 13.7451 3.44879 13.7561 3.50607C13.7671 3.56336 13.7753 3.62078 13.7807 3.67834C13.7863 3.73576 13.789 3.79331 13.789 3.85087Z"
                                                            stroke="white" stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            mask="url(#path-14-inside-1_2_1138)" />
                                                    </g>
                                                    <path
                                                        d="M12.9405 9.08978C12.9199 9.09655 12.8991 9.10251 12.8776 9.10795C12.8563 9.11339 12.8344 9.11816 12.8122 9.12227M12.9405 9.08978L12.7999 9.05557L12.8122 9.12227M12.9405 9.08978C12.9609 9.08315 12.9808 9.07586 13 9.0679C13.0193 9.06008 13.038 9.05159 13.0559 9.04257C13.0738 9.03356 13.0909 9.02414 13.1073 9.01406C13.1238 9.00398 13.1393 8.99351 13.154 8.9825C13.1687 8.97163 13.1825 8.96022 13.1954 8.94842L12.9405 9.08978ZM12.8122 9.12227C12.79 9.12639 12.7676 9.12983 12.7449 9.13262M12.8122 9.12227L12.7999 9.05558C12.8206 9.05172 12.8411 9.04726 12.8609 9.04222L12.861 9.04219C12.8811 9.0371 12.9004 9.03156 12.9193 9.02535L12.9195 9.02527C12.9384 9.01915 12.9566 9.01246 12.9741 9.00522L12.9745 9.00507L12.9745 9.00507C12.9921 8.99791 13.0091 8.99017 13.0253 8.98199C13.0418 8.9737 13.0572 8.96519 13.0719 8.95623C13.0867 8.94716 13.1004 8.93785 13.1134 8.92818L13.1137 8.92794L13.1137 8.92794C13.1265 8.9185 13.1384 8.90863 13.1495 8.89844C13.1606 8.88824 13.1708 8.87783 13.1799 8.86736L13.18 8.86732C13.1894 8.85651 13.1975 8.84611 13.2043 8.83587L13.2046 8.83548C13.2118 8.82477 13.2181 8.81394 13.2235 8.80311C13.2287 8.79276 13.233 8.78213 13.2365 8.77131L13.2996 8.79173L13.2365 8.77131C13.24 8.76046 13.2426 8.7498 13.2443 8.73942L13.3113 8.75016L13.2443 8.73952C13.246 8.72856 13.2469 8.71807 13.2469 8.70773C13.2469 8.69736 13.246 8.68673 13.2443 8.6758L12.7449 9.13262M12.7449 9.13262L12.7367 9.06528L12.7449 9.13262ZM12.7449 9.13262C12.7221 9.1354 12.6991 9.13752 12.6761 9.13885C12.653 9.14031 12.6299 9.14097 12.6067 9.14097C12.5835 9.14097 12.5604 9.14031 12.5373 9.13885C12.5143 9.13752 12.4913 9.1354 12.4685 9.13262M12.7449 9.13262L12.7366 9.06529C12.7151 9.06791 12.6937 9.06989 12.6722 9.07113L12.6722 9.07113L12.6718 9.07115C12.6503 9.07251 12.6286 9.07314 12.6067 9.07314C12.5848 9.07314 12.5631 9.07251 12.5416 9.07115L12.5416 9.07115L12.5412 9.07113C12.5197 9.06989 12.4983 9.06791 12.4768 9.06529M12.4685 9.13262L12.4768 9.06529M12.4685 9.13262C12.4458 9.12983 12.4233 9.12639 12.4011 9.12227C12.379 9.11816 12.3571 9.11339 12.3358 9.10795M12.4685 9.13262L12.4767 9.06528L12.3358 9.10795M12.4768 9.06529C12.4554 9.06267 12.4343 9.05943 12.4135 9.05558C12.3928 9.05172 12.3723 9.04726 12.3525 9.04222L12.3524 9.04219C12.3322 9.03707 12.3128 9.03155 12.2942 9.02539L12.2942 9.02539L12.2939 9.02527C12.275 9.01915 12.2568 9.01246 12.2393 9.00522L12.2393 9.00522L12.2388 9.00501C12.2213 8.99793 12.2044 8.99022 12.1881 8.98199C12.1714 8.97362 12.156 8.96515 12.1417 8.95636L12.1415 8.95623C12.1267 8.94716 12.113 8.93785 12.1 8.92818L12.0997 8.92794C12.0869 8.9185 12.075 8.90863 12.0639 8.89844C12.0529 8.88834 12.0427 8.87793 12.0333 8.86734C12.0239 8.85645 12.0158 8.84592 12.0087 8.83548L11.9525 8.87349C11.9438 8.86037 11.9359 8.84697 11.9292 8.83344C11.9224 8.81992 11.9168 8.80613 11.9123 8.7922L12.4768 9.06529ZM12.3358 9.10795C12.3143 9.10251 12.2933 9.09655 12.2729 9.08978L12.3358 9.10795ZM11.9021 8.66516L11.9691 8.6759C11.9708 8.66553 11.9734 8.65487 11.9769 8.64402C11.9803 8.63335 11.9846 8.62276 11.99 8.61198L11.9292 8.58188M11.9021 8.66516L12.1575 8.37275C12.1396 8.38177 12.1224 8.39132 12.1061 8.40126M11.9021 8.66516C11.9044 8.6511 11.9078 8.63705 11.9123 8.62312C11.9168 8.6092 11.9224 8.59554 11.9292 8.58188M11.9021 8.66516L12.2729 8.32554M11.9292 8.58188C11.9359 8.56835 11.9438 8.55496 11.9525 8.54183M11.9292 8.58188L11.9899 8.61222C11.9953 8.60137 12.0017 8.5904 12.009 8.57946L11.9525 8.54183M11.9525 8.54183L12.0087 8.57985C12.0158 8.56941 12.0239 8.55888 12.0333 8.54799C12.0427 8.53739 12.0529 8.52699 12.0639 8.51689C12.0748 8.50686 12.0868 8.49703 12.1 8.48715C12.113 8.47748 12.1267 8.46816 12.1415 8.4591L12.1061 8.40126M11.9525 8.54183C11.9614 8.5287 11.9714 8.51597 11.9822 8.50337C11.9932 8.49091 12.0052 8.47871 12.018 8.46691C12.0309 8.4551 12.0447 8.44383 12.0594 8.43282C12.0741 8.42182 12.0896 8.41134 12.1061 8.40126M12.1061 8.40126L12.1414 8.45918C12.1561 8.45024 12.1717 8.44157 12.1881 8.43333C12.2044 8.4251 12.2213 8.41739 12.2388 8.41031L12.2388 8.41032L12.2393 8.4101C12.2566 8.40295 12.2749 8.39635 12.2942 8.38994L12.2729 8.32554M12.2729 8.32554C12.2933 8.31891 12.3143 8.31281 12.3358 8.30737C12.3571 8.30194 12.379 8.29716 12.4011 8.29305C12.4233 8.28894 12.4458 8.28549 12.4685 8.28271M12.2729 8.32554L13.1954 8.46691C13.1825 8.4551 13.1687 8.44383 13.154 8.43282C13.1393 8.42182 13.1238 8.41134 13.1073 8.40126M12.2729 8.32554L12.2939 8.39006C12.3129 8.38386 12.3325 8.37818 12.3524 8.37313L12.3525 8.37311C12.3723 8.36806 12.3928 8.3636 12.4135 8.35975C12.4343 8.3559 12.4554 8.35266 12.4768 8.35003L12.4685 8.28271M12.2729 8.32554L12.6761 8.27647M12.4685 8.28271L12.4767 8.35004C12.498 8.34745 12.5196 8.34557 12.5416 8.34417L12.5373 8.27647M12.4685 8.28271C12.4913 8.27992 12.5143 8.27793 12.5373 8.27647M12.5373 8.27647C12.5604 8.27515 12.5835 8.27435 12.6067 8.27435C12.6299 8.27435 12.653 8.27515 12.6761 8.27647M12.5373 8.27647L12.5412 8.3442C12.5633 8.34293 12.585 8.34219 12.6067 8.34219C12.6284 8.34219 12.6501 8.34293 12.6722 8.3442L12.6761 8.27647M12.6761 8.27647L12.6718 8.34417C12.6938 8.34557 12.7154 8.34745 12.7367 8.35004L12.7449 8.28271C12.7676 8.28549 12.79 8.28894 12.8122 8.29305L12.7999 8.35975C12.8206 8.3636 12.8411 8.36806 12.8609 8.37311L12.861 8.37313C12.8808 8.37814 12.9001 8.3838 12.9194 8.39002C12.9387 8.39641 12.9569 8.40298 12.9741 8.4101L12.9741 8.4101L12.9745 8.41025C12.9921 8.41741 13.0091 8.42515 13.0253 8.43333C13.0416 8.44151 13.0571 8.45019 13.0722 8.4593L13.1073 8.40126M13.1073 8.40126C13.0909 8.39132 13.0738 8.38177 13.0559 8.37275L13.2235 8.61222C13.2181 8.60138 13.2118 8.59055 13.2046 8.57985L13.2043 8.57946L13.2043 8.57946C13.1975 8.56921 13.1894 8.55882 13.18 8.548L13.1799 8.54797C13.1708 8.5375 13.1606 8.52709 13.1495 8.51689C13.1386 8.50686 13.1266 8.49703 13.1134 8.48715C13.1004 8.47748 13.0867 8.46816 13.0719 8.4591L13.1073 8.40126Z"
                                                        stroke="white" stroke-width="0.135666" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path
                                                        d="M13.0359 9.42367L13.0407 9.46991C13.0726 9.46661 13.1048 9.46485 13.1372 9.46485C13.1696 9.46485 13.2017 9.46661 13.2336 9.46991L13.2384 9.42367L13.2334 9.46989C13.2652 9.47329 13.2959 9.47832 13.3256 9.48495L13.3256 9.48495L13.3258 9.48499C13.3554 9.49147 13.3834 9.49955 13.4099 9.50898L13.4255 9.46518L13.4099 9.50896C13.4362 9.51833 13.4603 9.52896 13.4823 9.54068L13.5041 9.49966L13.4823 9.54068C13.5041 9.55231 13.5232 9.56484 13.5398 9.57804L13.5687 9.54169L13.5395 9.57782C13.5561 9.59128 13.5694 9.60467 13.5798 9.6181C13.5904 9.63179 13.5978 9.64509 13.6026 9.65796C13.6074 9.67096 13.6096 9.68354 13.6096 9.69592C13.6096 9.70846 13.6074 9.72103 13.6026 9.73402L13.6462 9.75016L13.6026 9.73391C13.5978 9.74671 13.5904 9.76004 13.5798 9.77375C13.5694 9.78727 13.556 9.80074 13.5396 9.8139L13.5687 9.85015L13.5398 9.8138C13.5232 9.82701 13.5041 9.83953 13.4823 9.85117C13.4603 9.86288 13.4361 9.87355 13.4097 9.88309L13.4255 9.9268L13.4099 9.883C13.3835 9.89239 13.3555 9.90037 13.3256 9.90702L13.3256 9.90703C13.2961 9.91363 13.2653 9.91854 13.2334 9.92196C13.2017 9.92535 13.1697 9.927 13.1372 9.927C13.1047 9.927 13.0725 9.92535 13.0408 9.92196C13.009 9.91854 12.9782 9.91363 12.9487 9.90703C12.9189 9.90037 12.8907 9.89238 12.8643 9.883L12.8488 9.9268L12.8646 9.88309C12.8382 9.87355 12.814 9.86288 12.792 9.85117L12.7701 9.89219M13.0359 9.42367L13.0408 9.46989C13.0091 9.47329 12.9783 9.47832 12.9487 9.48495L12.9485 9.48499L12.9485 9.48499C12.919 9.49147 12.8909 9.49956 12.8643 9.50898L12.8488 9.46518M13.0359 9.42367C13.0025 9.42725 12.97 9.43256 12.9386 9.43958C12.9071 9.44648 12.8772 9.4551 12.8488 9.46518M13.0359 9.42367L12.6281 9.75016M12.8488 9.46518L12.8644 9.50896C12.8381 9.51833 12.814 9.52896 12.792 9.54068L12.7701 9.49966M12.8488 9.46518C12.8205 9.47526 12.7943 9.48679 12.7701 9.49966M12.7701 9.49966L12.7921 9.54063C12.7702 9.55234 12.7511 9.56486 12.7348 9.57794L12.7057 9.54169M12.7701 9.49966C12.7461 9.51252 12.7245 9.52658 12.7057 9.54169M12.7057 9.54169L12.7348 9.57792C12.7181 9.59132 12.7048 9.60468 12.6945 9.6181C12.6839 9.63179 12.6765 9.64509 12.6717 9.65796C12.6669 9.67096 12.6646 9.68354 12.6646 9.69592C12.6646 9.70846 12.6669 9.72104 12.6717 9.73402L12.6281 9.75016M12.7057 9.54169C12.6867 9.55695 12.6707 9.57286 12.6577 9.5897C12.6447 9.60654 12.6347 9.62391 12.6281 9.64182C12.6215 9.65972 12.6182 9.67775 12.6182 9.69592C12.6182 9.71422 12.6215 9.73226 12.6281 9.75016M12.6281 9.75016L12.6717 9.73391C12.6764 9.74671 12.6839 9.76004 12.6945 9.77375C12.7049 9.78726 12.7182 9.80069 12.7347 9.8138L12.7348 9.8139C12.7511 9.82698 12.7702 9.83951 12.7921 9.85122L12.7701 9.89219M12.7701 9.89219C12.7461 9.87933 12.7245 9.86527 12.7057 9.85015L13.3357 9.95239C13.3043 9.95942 13.2718 9.96459 13.2384 9.96818C13.205 9.97176 13.1713 9.97348 13.1372 9.97348C13.1031 9.97348 13.0693 9.97176 13.0359 9.96818C13.0025 9.96459 12.97 9.95942 12.9386 9.95239C12.9071 9.94537 12.8772 9.93688 12.8488 9.9268C12.8205 9.91659 12.7943 9.90505 12.7701 9.89219Z"
                                                        stroke="white" stroke-width="0.0929646"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <span style="color:white">{{ __('messages.excessive_idling') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="39" height="34" viewBox="0 0 39 34"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M12.5262 13.5085C12.9473 12.2164 13.3686 10.9271 13.7897 9.63789C14.4782 7.53128 15.1666 5.42461 15.8547 3.30708C15.9192 3.10967 15.9658 2.92869 16.0026 2.78546C16.0863 2.46177 16.1348 2.27302 16.3356 2.11479C16.6395 1.87575 16.8971 1.95938 17.5166 2.16044L26.6411 5.12176C26.8694 5.19583 26.8181 5.17942 26.8336 5.18446C27.1978 5.29803 27.3674 5.3513 27.4984 5.59808C27.6098 5.80813 27.5806 5.96415 27.5259 6.25675C27.5113 6.33433 27.4934 6.43067 27.4695 6.59591L25.4644 20.515L24.5372 20.3796L26.5425 6.46079C26.5609 6.33207 26.5867 6.19362 26.608 6.0819C26.6085 6.07832 26.6094 6.07533 26.6104 6.07254C26.5975 6.08092 26.5795 6.08411 26.5524 6.07552C26.421 6.03419 26.4329 6.04005 26.3517 6.01368L17.2272 3.05236C16.9418 2.95975 17.0052 2.77804 16.914 2.84947C16.8651 2.88819 16.9431 2.88863 16.9087 3.02165C16.8715 3.16495 16.8248 3.34613 16.7438 3.59565C16.0553 5.71305 15.3671 7.81978 14.6788 9.92646C14.2578 11.2157 13.8363 12.5049 13.415 13.7969L12.5262 13.5085ZM26.6707 6.03446C26.6406 5.97736 26.646 6.01896 26.6283 6.05174C26.6577 6.04277 26.7015 6.09221 26.6707 6.03446Z"
                                                        fill="white" />
                                                    <mask id="mask0_78_1614" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="25" y="6" width="14"
                                                        height="22">
                                                        <path
                                                            d="M31.8513 6.93713L38.5472 9.11025L32.4737 27.824L25.7778 25.6509L31.8513 6.93713Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_78_1614)">
                                                        <path
                                                            d="M32.7449 7.22679L26.9188 25.1782L32.7212 27.0613L32.477 27.8136L25.7823 25.6409L31.8525 6.93719L32.7449 7.22679Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M24.0609 25.6958L25.5467 21.1177L16.4736 18.173L16.9013 16.8554C17.0168 16.4993 16.9759 16.1275 16.8169 15.8159C16.6575 15.504 16.381 15.2525 16.0248 15.1369L9.94082 13.1624C9.58437 13.0467 9.21248 13.0878 8.90072 13.2468C8.58901 13.4055 8.33757 13.6825 8.22202 14.0386L5.83827 21.3834C5.7381 21.6921 5.77376 22.0142 5.91149 22.2843C6.04923 22.5544 6.28896 22.772 6.59762 22.8721L7.21314 23.0719L6.92368 23.9638L6.30815 23.7641C5.75317 23.5839 5.32231 23.1936 5.07596 22.7102C4.82888 22.2263 4.7659 21.6486 4.94596 21.0938L7.3297 13.749C7.52526 13.1464 7.94919 12.6791 8.47467 12.411C9.00002 12.1432 9.62758 12.0746 10.2304 12.2703L16.3143 14.2448C16.9169 14.4403 17.3841 14.8643 17.6524 15.39C17.9204 15.9152 17.9895 16.5427 17.794 17.1451L17.6559 17.5706L26.7286 20.5152L24.9533 25.9854L24.0609 25.6958ZM11.0009 24.3012L10.7114 25.1931L16.4224 27.0466L16.7118 26.1547L11.0009 24.3012Z"
                                                        fill="white" />
                                                    <mask id="mask1_78_1614" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="14" y="20" width="13"
                                                        height="12">
                                                        <path
                                                            d="M17.6155 20.0718L26.1798 22.8513L23.4037 31.4051L14.8394 28.6256L17.6155 20.0718Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_78_1614)">
                                                        <path
                                                            d="M21.5861 22.3731C20.6543 22.0708 19.6883 22.1745 18.8798 22.5868C18.0711 22.9987 17.4198 23.7195 17.1176 24.6509C16.8153 25.5822 16.9191 26.5481 17.3319 27.3565C17.7441 28.1649 18.4651 28.8162 19.3969 29.1186C20.3284 29.4209 21.2947 29.3172 22.1031 28.9049C22.9117 28.4929 23.5631 27.7722 23.8654 26.8409C24.1677 25.9095 24.0636 24.9436 23.6511 24.1353C23.2388 23.3269 22.5176 22.6755 21.5861 22.3731ZM18.4534 21.7509C19.4761 21.2299 20.6975 21.0987 21.8756 21.481C23.0535 21.8633 23.9653 22.6868 24.4871 23.7091C25.0084 24.7316 25.1399 25.953 24.7577 27.1305C24.3754 28.3083 23.552 29.2193 22.5296 29.7409C21.5069 30.2619 20.2852 30.393 19.1073 30.0107C17.9293 29.6284 17.0176 28.8049 16.4958 27.7826C15.9745 26.7601 15.843 25.539 16.2252 24.3613C16.6074 23.1838 17.431 22.2724 18.4534 21.7509Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M20.6408 25.2854C20.5138 25.2442 20.3817 25.2586 20.2714 25.3148C20.1612 25.3708 20.0721 25.4693 20.0308 25.5964C19.9895 25.7238 20.0039 25.8555 20.0602 25.9656C20.1165 26.0758 20.2149 26.165 20.342 26.2062C20.469 26.2475 20.6011 26.2331 20.7114 26.1769C20.8216 26.1209 20.9105 26.0227 20.9518 25.8953C20.993 25.7682 20.9789 25.6362 20.9226 25.5261C20.8664 25.4159 20.7679 25.3267 20.6408 25.2854ZM19.8451 24.4791C20.1694 24.3141 20.5569 24.2723 20.9303 24.3935C21.3037 24.5147 21.5928 24.776 21.7582 25.1C21.9235 25.4242 21.9654 25.8117 21.8443 26.1849C21.7232 26.5583 21.4617 26.8472 21.1375 27.0125C20.8133 27.1778 20.4258 27.2195 20.0525 27.0984C19.6787 26.977 19.3899 26.7158 19.2244 26.3916C19.0591 26.0674 19.0173 25.6801 19.1385 25.3068C19.2596 24.9336 19.521 24.6444 19.8451 24.4791Z"
                                                        fill="white" />
                                                    <mask id="mask2_78_1614" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="5" y="21" width="8"
                                                        height="7">
                                                        <path
                                                            d="M7.36475 21.0273L12.0753 22.5561L10.5566 27.2355L5.84605 25.7068L7.36475 21.0273Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask2_78_1614)">
                                                        <path
                                                            d="M9.43208 22.6851C9.03222 22.5553 8.61778 22.6 8.27074 22.7768C7.92376 22.9534 7.64437 23.2629 7.51466 23.6626C7.38495 24.0622 7.42948 24.4764 7.60649 24.8235C7.78357 25.1704 8.09285 25.4497 8.49271 25.5795C8.89237 25.7092 9.30714 25.6649 9.65378 25.4879C10.0009 25.3109 10.2802 25.0018 10.4099 24.6022C10.5396 24.2025 10.4952 23.788 10.318 23.4412C10.1414 23.0945 9.83174 22.8148 9.43208 22.6851ZM7.84462 21.9412C8.40538 21.6552 9.07542 21.5833 9.72161 21.793C10.3676 22.0026 10.8679 22.4544 11.1538 23.0152C11.44 23.576 11.5122 24.2461 11.3026 24.8919C11.093 25.5377 10.6411 26.0377 10.0802 26.3234C9.51947 26.6092 8.84916 26.6813 8.20317 26.4716C7.55699 26.2619 7.05698 25.81 6.77096 25.2494C6.48454 24.6887 6.41275 24.0188 6.62234 23.373C6.83193 22.7272 7.28347 22.227 7.84462 21.9412Z"
                                                            fill="white" />
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M9.15122 23.5499C8.82922 23.4454 8.4837 23.6216 8.37926 23.9434C8.27482 24.2652 8.45102 24.6107 8.77302 24.7152C9.09482 24.8197 9.44035 24.6435 9.54479 24.3217C9.64923 23.9999 9.47302 23.6544 9.15122 23.5499Z"
                                                        fill="white" />
                                                    <path
                                                        d="M19.842 11.3192C19.8447 11.3285 20.8409 14.2801 19.8007 16.5444L22.7891 17.5143L22.4997 18.4062L18.3935 17.0736L18.726 16.5612C19.9739 14.6388 18.956 11.6211 18.9527 11.6124L19.842 11.3192Z"
                                                        fill="white" />
                                                    <path
                                                        d="M6.15507 26.2655L2.90423 28.2656L4.0862 28.2801L1.79359 29.8847L2.70249 29.9089L-2.53499e-05 32.3316L3.93557 29.5985L2.7987 29.5479L5.18298 27.9118L4.07564 27.9063L6.15507 26.2655Z"
                                                        fill="white" />
                                                </svg>
                                                <span style="color:white">{{ __('messages.sudden') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="50" height="27" viewBox="0 0 50 27"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M24.8685 13.3352C24.8702 11.9763 24.8729 10.6199 24.8755 9.26364C24.8801 7.04737 24.8845 4.8311 24.8853 2.60457C24.8857 2.39689 24.8742 2.21035 24.865 2.06275C24.8447 1.72904 24.8325 1.53454 24.9747 1.32204C25.1899 1.00089 25.4608 1.00089 26.1121 1.00089H35.7052C35.9451 1.00089 35.8913 1.0011 35.9076 1.0011C36.2891 0.996699 36.4668 0.995024 36.6676 1.18931C36.8384 1.3547 36.8587 1.51214 36.897 1.80734C36.9071 1.88564 36.9198 1.98278 36.9481 2.14733L39.3377 16.0056L38.414 16.1631L36.0246 2.30498C36.0024 2.17685 35.9842 2.03721 35.97 1.92437C35.9694 1.92081 35.9694 1.91767 35.9694 1.91474C35.9597 1.92667 35.9436 1.93525 35.9151 1.93546C35.7774 1.93672 35.7906 1.9386 35.7052 1.9386H26.1121C25.8121 1.9386 25.8163 1.7462 25.7516 1.8423C25.7171 1.89422 25.7914 1.87056 25.7998 2.00769C25.8086 2.1555 25.8201 2.34225 25.8201 2.60457C25.8188 4.8311 25.8146 7.04737 25.8102 9.26364C25.8077 10.6199 25.8048 11.9763 25.8029 13.3352H24.8685ZM36.015 1.85988C35.9687 1.81487 35.9867 1.85277 35.98 1.8894C36.0052 1.87182 36.0621 1.90532 36.015 1.85988Z"
                                                        fill="white" />
                                                    <mask id="mask0_78_1671" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="40" y="0" width="10"
                                                        height="22">
                                                        <path
                                                            d="M40.0386 1.62668L47.0249 0.761238L49.4436 20.2866L42.4573 21.1521L40.0386 1.62668Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_78_1671)">
                                                        <path
                                                            d="M40.9708 1.51083L43.291 20.2408L46.318 19.8658L49.345 19.4908L49.4423 20.2758L42.4572 21.141L40.0398 1.62616L40.9708 1.51083Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M39.602 21.3666V16.5534H30.063V15.1681C30.063 14.7937 29.9094 14.4527 29.6619 14.2054C29.414 13.958 29.0734 13.8041 28.6988 13.8041H22.3025C21.9278 13.8041 21.5867 13.958 21.3393 14.2054C21.0918 14.4527 20.9381 14.7937 20.9381 15.1681V22.8901C20.9381 23.2146 21.0715 23.51 21.2859 23.7244C21.5003 23.9387 21.7955 24.0717 22.12 24.0717H22.7671V25.0094H22.12C21.5365 25.0094 21.0062 24.7711 20.6226 24.3874C20.2383 24.0034 20 23.4733 20 22.8901V15.1681C20 14.5346 20.259 13.9592 20.676 13.542C21.0931 13.1252 21.6688 12.8662 22.3025 12.8662H28.6988C29.3324 12.8662 29.9077 13.1252 30.3251 13.5424C30.7422 13.9592 31.0016 14.5348 31.0016 15.1681V15.6155H40.5402V21.3666H39.602ZM26.7493 24.0717V25.0094H32.7535V24.0717H26.7493Z"
                                                        fill="white" />
                                                    <mask id="mask1_78_1671" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="31" y="18" width="10"
                                                        height="9">
                                                        <path d="M31.7354 18.007H40.7394V27H31.7354V18.007Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_78_1671)">
                                                        <path
                                                            d="M36.2224 18.9702C35.2428 18.9702 34.3559 19.3672 33.7142 20.0088C33.0721 20.6503 32.6752 21.5369 32.6752 22.5161C32.6752 23.4953 33.0721 24.3819 33.7142 25.0234C34.3559 25.6651 35.2428 26.062 36.2224 26.062C37.2017 26.062 38.0888 25.6651 38.7305 25.0234C39.3724 24.3819 39.7695 23.4953 39.7695 22.5161C39.7695 21.5369 39.3724 20.6503 38.7305 20.0088C38.0888 19.3672 37.2017 18.9702 36.2224 18.9702ZM33.0506 19.3454C33.8625 18.5341 34.9838 18.0323 36.2224 18.0323C37.4607 18.0323 38.5822 18.5341 39.3941 19.3454C40.2056 20.1571 40.7077 21.2782 40.7077 22.5161C40.7077 23.7545 40.2056 24.8752 39.3941 25.6869C38.5822 26.4981 37.4607 27 36.2224 27C34.9838 27 33.8625 26.4981 33.0506 25.6869C32.2391 24.8752 31.7371 23.7543 31.7371 22.5161C31.7371 21.2782 32.2391 20.1571 33.0506 19.3454Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M36.2224 22.032C36.0889 22.032 35.9676 22.0865 35.8801 22.174C35.7926 22.2613 35.7382 22.3825 35.7382 22.5161C35.7382 22.6501 35.7926 22.7709 35.8801 22.8582C35.9676 22.9457 36.0889 23.0001 36.2224 23.0001C36.356 23.0001 36.4772 22.9457 36.5647 22.8582C36.6522 22.7709 36.7065 22.6501 36.7065 22.5161C36.7065 22.3825 36.6522 22.2613 36.5647 22.174C36.4772 22.0865 36.356 22.032 36.2224 22.032ZM35.2167 21.5107C35.4742 21.2537 35.8299 21.0943 36.2224 21.0943C36.615 21.0943 36.9707 21.2537 37.228 21.5107C37.4853 21.768 37.6448 22.1237 37.6448 22.5161C37.6448 22.9086 37.4853 23.2641 37.228 23.5214C36.9707 23.7787 36.615 23.938 36.2224 23.938C35.8295 23.938 35.4742 23.7787 35.2167 23.5214C34.9594 23.2641 34.8 22.9086 34.8 22.5161C34.8 22.1237 34.9594 21.768 35.2167 21.5107Z"
                                                        fill="white" />
                                                    <mask id="mask2_78_1671" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="22" y="22" width="6"
                                                        height="5">
                                                        <path d="M22.28 22.0802H27.2324V26.9999H22.28V22.0802Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask2_78_1671)">
                                                        <path
                                                            d="M24.7583 23.0188C24.3379 23.0188 23.9575 23.1892 23.682 23.4645C23.4064 23.7396 23.2362 24.1202 23.2362 24.5404C23.2362 24.9606 23.4064 25.3408 23.682 25.6163C23.9575 25.8916 24.3379 26.0618 24.7583 26.0618C25.1785 26.0618 25.5593 25.8916 25.8344 25.6163C26.1099 25.3408 26.2801 24.9606 26.2801 24.5404C26.2801 24.1202 26.1099 23.7396 25.8344 23.4645C25.5593 23.1892 25.1785 23.0188 24.7583 23.0188ZM23.0187 22.8013C23.4638 22.3562 24.0789 22.0809 24.7583 22.0809C25.4374 22.0809 26.0527 22.3562 26.4978 22.8013C26.9431 23.2464 27.2186 23.8615 27.2186 24.5404C27.2186 25.2194 26.9431 25.8345 26.4978 26.2793C26.0527 26.7242 25.4374 26.9998 24.7583 26.9998C24.0789 26.9998 23.4638 26.7242 23.0187 26.2793C22.5732 25.8345 22.2981 25.2194 22.2981 24.5404C22.2981 23.8615 22.5732 23.2464 23.0187 22.8013Z"
                                                            fill="white" />
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M24.7583 23.928C24.4198 23.928 24.1455 24.2023 24.1455 24.5406C24.1455 24.8789 24.4198 25.1532 24.7583 25.1532C25.0966 25.1532 25.3709 24.8789 25.3709 24.5406C25.3709 24.2023 25.0966 23.928 24.7583 23.928Z"
                                                        fill="white" />
                                                    <path
                                                        d="M31.1511 8.99454C31.1566 9.00249 33.0152 11.5024 32.7249 13.9773H35.8667V14.915H31.5497L31.7078 14.325C32.3013 12.1113 30.4016 9.5552 30.3958 9.54787L31.1511 8.99454Z"
                                                        fill="white" />
                                                    <line x1="7" y1="8.5" x2="22"
                                                        y2="8.5" stroke="white" />
                                                    <line x1="4.37114e-08" y1="15.5" x2="16"
                                                        y2="15.5" stroke="white" />
                                                    <line x1="4" y1="20.5" x2="18"
                                                        y2="20.5" stroke="white" />
                                                </svg>
                                                <span style="color:white">{{ __('messages.excelaration') }} </span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="50" height="27" viewBox="0 0 50 27"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M24.8685 13.3352C24.8702 11.9763 24.8729 10.6199 24.8755 9.26364C24.8801 7.04737 24.8845 4.8311 24.8853 2.60457C24.8857 2.39689 24.8742 2.21035 24.865 2.06275C24.8447 1.72904 24.8325 1.53454 24.9747 1.32204C25.1899 1.00089 25.4608 1.00089 26.1121 1.00089H35.7052C35.9451 1.00089 35.8913 1.0011 35.9076 1.0011C36.2891 0.996699 36.4668 0.995024 36.6676 1.18931C36.8384 1.3547 36.8587 1.51214 36.897 1.80734C36.9071 1.88564 36.9198 1.98278 36.9481 2.14733L39.3377 16.0056L38.414 16.1631L36.0246 2.30498C36.0024 2.17685 35.9842 2.03721 35.97 1.92437C35.9694 1.92081 35.9694 1.91767 35.9694 1.91474C35.9597 1.92667 35.9436 1.93525 35.9151 1.93546C35.7774 1.93672 35.7906 1.9386 35.7052 1.9386H26.1121C25.8121 1.9386 25.8163 1.7462 25.7516 1.8423C25.7171 1.89422 25.7914 1.87056 25.7998 2.00769C25.8086 2.1555 25.8201 2.34225 25.8201 2.60457C25.8188 4.8311 25.8146 7.04737 25.8102 9.26364C25.8077 10.6199 25.8048 11.9763 25.8029 13.3352H24.8685ZM36.015 1.85988C35.9687 1.81487 35.9867 1.85277 35.98 1.8894C36.0052 1.87182 36.0621 1.90532 36.015 1.85988Z"
                                                        fill="white" />
                                                    <mask id="mask0_78_1671" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="40" y="0" width="10"
                                                        height="22">
                                                        <path
                                                            d="M40.0386 1.62668L47.0249 0.761238L49.4436 20.2866L42.4573 21.1521L40.0386 1.62668Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_78_1671)">
                                                        <path
                                                            d="M40.9708 1.51083L43.291 20.2408L46.318 19.8658L49.345 19.4908L49.4423 20.2758L42.4572 21.141L40.0398 1.62616L40.9708 1.51083Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M39.602 21.3666V16.5534H30.063V15.1681C30.063 14.7937 29.9094 14.4527 29.6619 14.2054C29.414 13.958 29.0734 13.8041 28.6988 13.8041H22.3025C21.9278 13.8041 21.5867 13.958 21.3393 14.2054C21.0918 14.4527 20.9381 14.7937 20.9381 15.1681V22.8901C20.9381 23.2146 21.0715 23.51 21.2859 23.7244C21.5003 23.9387 21.7955 24.0717 22.12 24.0717H22.7671V25.0094H22.12C21.5365 25.0094 21.0062 24.7711 20.6226 24.3874C20.2383 24.0034 20 23.4733 20 22.8901V15.1681C20 14.5346 20.259 13.9592 20.676 13.542C21.0931 13.1252 21.6688 12.8662 22.3025 12.8662H28.6988C29.3324 12.8662 29.9077 13.1252 30.3251 13.5424C30.7422 13.9592 31.0016 14.5348 31.0016 15.1681V15.6155H40.5402V21.3666H39.602ZM26.7493 24.0717V25.0094H32.7535V24.0717H26.7493Z"
                                                        fill="white" />
                                                    <mask id="mask1_78_1671" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="31" y="18" width="10"
                                                        height="9">
                                                        <path d="M31.7354 18.007H40.7394V27H31.7354V18.007Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_78_1671)">
                                                        <path
                                                            d="M36.2224 18.9702C35.2428 18.9702 34.3559 19.3672 33.7142 20.0088C33.0721 20.6503 32.6752 21.5369 32.6752 22.5161C32.6752 23.4953 33.0721 24.3819 33.7142 25.0234C34.3559 25.6651 35.2428 26.062 36.2224 26.062C37.2017 26.062 38.0888 25.6651 38.7305 25.0234C39.3724 24.3819 39.7695 23.4953 39.7695 22.5161C39.7695 21.5369 39.3724 20.6503 38.7305 20.0088C38.0888 19.3672 37.2017 18.9702 36.2224 18.9702ZM33.0506 19.3454C33.8625 18.5341 34.9838 18.0323 36.2224 18.0323C37.4607 18.0323 38.5822 18.5341 39.3941 19.3454C40.2056 20.1571 40.7077 21.2782 40.7077 22.5161C40.7077 23.7545 40.2056 24.8752 39.3941 25.6869C38.5822 26.4981 37.4607 27 36.2224 27C34.9838 27 33.8625 26.4981 33.0506 25.6869C32.2391 24.8752 31.7371 23.7543 31.7371 22.5161C31.7371 21.2782 32.2391 20.1571 33.0506 19.3454Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M36.2224 22.032C36.0889 22.032 35.9676 22.0865 35.8801 22.174C35.7926 22.2613 35.7382 22.3825 35.7382 22.5161C35.7382 22.6501 35.7926 22.7709 35.8801 22.8582C35.9676 22.9457 36.0889 23.0001 36.2224 23.0001C36.356 23.0001 36.4772 22.9457 36.5647 22.8582C36.6522 22.7709 36.7065 22.6501 36.7065 22.5161C36.7065 22.3825 36.6522 22.2613 36.5647 22.174C36.4772 22.0865 36.356 22.032 36.2224 22.032ZM35.2167 21.5107C35.4742 21.2537 35.8299 21.0943 36.2224 21.0943C36.615 21.0943 36.9707 21.2537 37.228 21.5107C37.4853 21.768 37.6448 22.1237 37.6448 22.5161C37.6448 22.9086 37.4853 23.2641 37.228 23.5214C36.9707 23.7787 36.615 23.938 36.2224 23.938C35.8295 23.938 35.4742 23.7787 35.2167 23.5214C34.9594 23.2641 34.8 22.9086 34.8 22.5161C34.8 22.1237 34.9594 21.768 35.2167 21.5107Z"
                                                        fill="white" />
                                                    <mask id="mask2_78_1671" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="22" y="22" width="6"
                                                        height="5">
                                                        <path d="M22.28 22.0802H27.2324V26.9999H22.28V22.0802Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask2_78_1671)">
                                                        <path
                                                            d="M24.7583 23.0188C24.3379 23.0188 23.9575 23.1892 23.682 23.4645C23.4064 23.7396 23.2362 24.1202 23.2362 24.5404C23.2362 24.9606 23.4064 25.3408 23.682 25.6163C23.9575 25.8916 24.3379 26.0618 24.7583 26.0618C25.1785 26.0618 25.5593 25.8916 25.8344 25.6163C26.1099 25.3408 26.2801 24.9606 26.2801 24.5404C26.2801 24.1202 26.1099 23.7396 25.8344 23.4645C25.5593 23.1892 25.1785 23.0188 24.7583 23.0188ZM23.0187 22.8013C23.4638 22.3562 24.0789 22.0809 24.7583 22.0809C25.4374 22.0809 26.0527 22.3562 26.4978 22.8013C26.9431 23.2464 27.2186 23.8615 27.2186 24.5404C27.2186 25.2194 26.9431 25.8345 26.4978 26.2793C26.0527 26.7242 25.4374 26.9998 24.7583 26.9998C24.0789 26.9998 23.4638 26.7242 23.0187 26.2793C22.5732 25.8345 22.2981 25.2194 22.2981 24.5404C22.2981 23.8615 22.5732 23.2464 23.0187 22.8013Z"
                                                            fill="white" />
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M24.7583 23.928C24.4198 23.928 24.1455 24.2023 24.1455 24.5406C24.1455 24.8789 24.4198 25.1532 24.7583 25.1532C25.0966 25.1532 25.3709 24.8789 25.3709 24.5406C25.3709 24.2023 25.0966 23.928 24.7583 23.928Z"
                                                        fill="white" />
                                                    <path
                                                        d="M31.1511 8.99454C31.1566 9.00249 33.0152 11.5024 32.7249 13.9773H35.8667V14.915H31.5497L31.7078 14.325C32.3013 12.1113 30.4016 9.5552 30.3958 9.54787L31.1511 8.99454Z"
                                                        fill="white" />
                                                    <line x1="7" y1="8.5" x2="22"
                                                        y2="8.5" stroke="white" />
                                                    <line x1="4.37114e-08" y1="15.5" x2="16"
                                                        y2="15.5" stroke="white" />
                                                    <line x1="4" y1="20.5" x2="18"
                                                        y2="20.5" stroke="white" />
                                                </svg>
                                                <span style="color:white">{{ __('messages.overspeed') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="36" height="34" viewBox="0 0 36 34"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M8.84922 13.2358C9.27032 11.9437 9.69163 10.6544 10.1127 9.36519C10.8012 7.25858 11.4895 5.15191 12.1777 3.03438C12.2422 2.83697 12.2888 2.65598 12.3256 2.51275C12.4093 2.18906 12.4578 2.00032 12.6586 1.84208C12.9625 1.60305 13.2201 1.68668 13.8396 1.88773L22.9641 4.84906C23.1924 4.92312 23.1411 4.90671 23.1566 4.91175C23.5208 5.02532 23.6904 5.0786 23.8214 5.32537C23.9328 5.53542 23.9035 5.69144 23.8489 5.98405C23.8343 6.06163 23.8164 6.15797 23.7925 6.32321L21.7874 20.2423L20.8602 20.1069L22.8655 6.18808C22.8839 6.05936 22.9097 5.92092 22.931 5.80919C22.9315 5.80561 22.9324 5.80262 22.9333 5.79984C22.9205 5.80821 22.9025 5.8114 22.8754 5.80281C22.744 5.76148 22.7559 5.76735 22.6747 5.74098L13.5502 2.77965C13.2648 2.68704 13.3282 2.50533 13.237 2.57676C13.1881 2.61548 13.2661 2.61592 13.2317 2.74894C13.1945 2.89225 13.1478 3.07343 13.0668 3.32294C12.3783 5.44034 11.6901 7.54708 11.0018 9.65375C10.5808 10.943 10.1592 12.2322 9.73796 13.5242L8.84922 13.2358ZM22.9937 5.76175C22.9636 5.70466 22.969 5.74626 22.9513 5.77904C22.9806 5.77007 23.0245 5.81951 22.9937 5.76175Z"
                                                        fill="white" />
                                                    <mask id="mask0_2_1243" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="22" y="6" width="13"
                                                        height="22">
                                                        <path
                                                            d="M28.1743 6.66443L34.8702 8.83755L28.7967 27.5513L22.1008 25.3782L28.1743 6.66443Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1243)">
                                                        <path
                                                            d="M29.0679 6.95409L23.2418 24.9055L29.0442 26.7886L28.8 27.5409L22.1053 25.3682L28.1755 6.66449L29.0679 6.95409Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M20.3839 25.4231L21.8697 20.845L12.7966 17.9003L13.2243 16.5827C13.3398 16.2266 13.2989 15.8548 13.1399 15.5432C12.9805 15.2313 12.704 14.9798 12.3478 14.8642L6.26382 12.8897C5.90737 12.774 5.53548 12.8151 5.22371 12.9741C4.91201 13.1328 4.66057 13.4098 4.54501 13.7658L2.16127 21.1107C2.0611 21.4194 2.09676 21.7415 2.23449 22.0116C2.37222 22.2817 2.61196 22.4993 2.92062 22.5994L3.53614 22.7992L3.24667 23.6911L2.63115 23.4913C2.07617 23.3112 1.64531 22.9209 1.39896 22.4375C1.15188 21.9536 1.0889 21.3759 1.26895 20.8211L3.6527 13.4762C3.84826 12.8737 4.27219 12.4064 4.79766 12.1383C5.32301 11.8705 5.95058 11.8019 6.55335 11.9976L12.6373 13.9721C13.2399 14.1676 13.7071 14.5916 13.9754 15.1173C14.2434 15.6425 14.3125 16.27 14.117 16.8724L13.9789 17.2979L23.0516 20.2425L21.2763 25.7127L20.3839 25.4231ZM7.32386 24.0285L7.03439 24.9204L12.7453 26.7739L13.0348 25.882L7.32386 24.0285Z"
                                                        fill="white" />
                                                    <mask id="mask1_2_1243" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="11" y="19" width="12"
                                                        height="13">
                                                        <path
                                                            d="M13.9385 19.7991L22.5028 22.5786L19.7267 31.1324L11.1624 28.3529L13.9385 19.7991Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_2_1243)">
                                                        <path
                                                            d="M17.9091 22.1004C16.9773 21.798 16.0113 21.9018 15.2028 22.3141C14.3941 22.726 13.7428 23.4468 13.4406 24.3782C13.1383 25.3095 13.2421 26.2754 13.6549 27.0837C14.0671 27.8922 14.7881 28.5435 15.7199 28.8459C16.6514 29.1482 17.6177 29.0445 18.4261 28.6322C19.2347 28.2202 19.8861 27.4995 20.1884 26.5682C20.4907 25.6368 20.3866 24.6709 19.9741 23.8626C19.5618 23.0542 18.8406 22.4028 17.9091 22.1004ZM14.7764 21.4782C15.7991 20.9572 17.0205 20.826 18.1986 21.2083C19.3765 21.5906 20.2883 22.4141 20.8101 23.4364C21.3314 24.4589 21.4629 25.6803 21.0807 26.8578C20.6984 28.0356 19.875 28.9466 18.8526 29.4682C17.8299 29.9892 16.6082 30.1203 15.4303 29.738C14.2523 29.3557 13.3406 28.5322 12.8188 27.5099C12.2975 26.4874 12.166 25.2663 12.5482 24.0886C12.9304 22.9111 13.754 21.9997 14.7764 21.4782Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M16.9638 25.0127C16.8368 24.9715 16.7047 24.9859 16.5944 25.0421C16.4842 25.0981 16.3951 25.1966 16.3538 25.3236C16.3125 25.4511 16.3269 25.5828 16.3832 25.6928C16.4395 25.8031 16.5379 25.8923 16.665 25.9335C16.792 25.9748 16.9241 25.9604 17.0344 25.9042C17.1446 25.8482 17.2335 25.75 17.2748 25.6226C17.316 25.4955 17.3019 25.3635 17.2456 25.2534C17.1894 25.1432 17.0909 25.054 16.9638 25.0127ZM16.1681 24.2064C16.4924 24.0414 16.8799 23.9996 17.2533 24.1208C17.6267 24.242 17.9158 24.5033 18.0812 24.8273C18.2465 25.1515 18.2884 25.539 18.1673 25.9122C18.0462 26.2856 17.7847 26.5745 17.4605 26.7398C17.1363 26.9051 16.7488 26.9468 16.3755 26.8256C16.0017 26.7043 15.7129 26.4431 15.5474 26.1189C15.3821 25.7947 15.3403 25.4074 15.4615 25.034C15.5826 24.6609 15.844 24.3717 16.1681 24.2064Z"
                                                        fill="white" />
                                                    <mask id="mask2_2_1243" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="2" y="20" width="7"
                                                        height="7">
                                                        <path
                                                            d="M3.68774 20.7546L8.39825 22.2834L6.87956 26.9628L2.16905 25.4341L3.68774 20.7546Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask2_2_1243)">
                                                        <path
                                                            d="M5.75508 22.4124C5.35522 22.2826 4.94078 22.3273 4.59374 22.5041C4.24676 22.6807 3.96737 22.9902 3.83766 23.3899C3.70795 23.7895 3.75248 24.2037 3.92949 24.5508C4.10656 24.8977 4.41585 25.177 4.81571 25.3068C5.21537 25.4365 5.63013 25.3922 5.97678 25.2152C6.32389 25.0382 6.60315 24.7291 6.73286 24.3295C6.86257 23.9298 6.81817 23.5153 6.64103 23.1685C6.46435 22.8218 6.15474 22.5421 5.75508 22.4124ZM4.16762 21.6685C4.72838 21.3825 5.39842 21.3106 6.04461 21.5203C6.6906 21.7299 7.19087 22.1817 7.47683 22.7425C7.76298 23.3033 7.83517 23.9734 7.62558 24.6192C7.41599 25.265 6.96405 25.765 6.40316 26.0507C5.84247 26.3365 5.17216 26.4086 4.52617 26.1989C3.87998 25.9892 3.37998 25.5373 3.09396 24.9767C2.80753 24.416 2.73575 23.746 2.94534 23.1003C3.15493 22.4545 3.60647 21.9543 4.16762 21.6685Z"
                                                            fill="white" />
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M5.47422 23.2772C5.15222 23.1727 4.80669 23.3489 4.70226 23.6707C4.59782 23.9925 4.77402 24.338 5.09602 24.4425C5.41782 24.547 5.76335 24.3708 5.86778 24.049C5.97222 23.7272 5.79602 23.3816 5.47422 23.2772Z"
                                                        fill="white" />
                                                    <path
                                                        d="M16.165 11.0465C16.1677 11.0558 17.1639 14.0074 16.1237 16.2717L19.1121 17.2416L18.8227 18.1335L14.7165 16.8009L15.049 16.2885C16.2969 14.3661 15.279 11.3484 15.2757 11.3397L16.165 11.0465Z"
                                                        fill="white" />
                                                    <rect x="30" y="3" width="6" height="26"
                                                        fill="white" />
                                                </svg>
                                                <span style="color:white">{{ __('messages.impacts') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="46" height="32" viewBox="0 0 46 32"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1272" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="20" y="0" width="26"
                                                        height="25">
                                                        <path
                                                            d="M27.4155 0L45.9498 8.37966L38.5344 24.7812L20.0001 16.4016L27.4155 0Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1272)">
                                                        <path
                                                            d="M30.5948 16.8199C31.7749 17.3534 32.233 17.5776 32.2395 17.5809C32.3432 17.6315 32.4082 17.7383 32.4047 17.8537C32.4024 17.9297 32.3388 19.5513 30.8445 20.6037C33.1399 21.202 34.8349 19.0361 34.8528 19.0121C34.9359 18.9033 35.0837 18.8664 35.2085 18.9228C39.5667 20.8933 42.4062 14.7468 42.4344 14.6845C43.8248 11.6092 42.3721 8.35088 38.5494 5.96817C34.7545 3.60229 31.2585 2.66413 28.7038 3.32448C27.2796 3.6922 26.1839 4.5504 25.4466 5.87557C24.2864 7.96036 23.9938 10.1362 24.6216 12.0027C25.1757 13.6506 26.3976 14.94 28.1565 15.7352C28.1837 15.7475 28.2112 15.7596 28.2386 15.7716C29.2279 16.2063 30.0024 16.552 30.5948 16.8199ZM30.0318 20.9386C29.9279 20.8916 29.8601 20.7887 29.8586 20.6744C29.8567 20.5601 29.9211 20.4553 30.024 20.4051C31.4112 19.7265 31.725 18.4887 31.7956 18.0221C31.387 17.8283 30.2586 17.304 28.0012 16.3117C26.063 15.4523 24.6796 14.0261 24.0624 12.191C23.3809 10.1649 23.6892 7.82018 24.9313 5.58897C25.7503 4.1171 26.9699 3.16335 28.5562 2.75329C31.2679 2.0519 34.9289 3.01525 38.8617 5.46791C42.9587 8.02145 44.4954 11.5579 42.9719 14.9275C41.9319 17.2279 38.9832 21.0914 35.1698 19.548C34.6152 20.1613 32.5912 22.0957 30.0318 20.9386Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M4.86854 17.574C4.87022 16.2151 4.87294 14.8586 4.87545 13.5024C4.88006 11.2861 4.88445 9.06987 4.88529 6.84334C4.88571 6.63566 4.87419 6.44912 4.86498 6.30152C4.84467 5.96781 4.83253 5.77331 4.97469 5.56081C5.18991 5.23966 5.46082 5.23966 6.11213 5.23966H15.7052C15.9451 5.23966 15.8913 5.23987 15.9076 5.23987C16.2891 5.23547 16.4668 5.23379 16.6676 5.42808C16.8384 5.59347 16.8587 5.75091 16.897 6.04611C16.9071 6.12441 16.9198 6.22155 16.9481 6.3861L19.3377 20.2444L18.414 20.4018L16.0246 6.54375C16.0024 6.41562 15.9842 6.27598 15.97 6.16314C15.9694 6.15958 15.9694 6.15644 15.9694 6.15351C15.9597 6.16544 15.9436 6.17402 15.9151 6.17423C15.7774 6.17549 15.7906 6.17737 15.7052 6.17737H6.11213C5.81212 6.17737 5.81631 5.98497 5.75162 6.08107C5.71707 6.13299 5.79139 6.10933 5.79977 6.24646C5.80856 6.39427 5.82008 6.58102 5.82008 6.84334C5.81882 9.06987 5.81463 11.2861 5.81024 13.5024C5.80772 14.8586 5.80479 16.2151 5.80291 17.574H4.86854ZM16.015 6.09865C15.9687 6.05364 15.9867 6.09154 15.98 6.12817C16.0052 6.11059 16.0621 6.14409 16.015 6.09865Z"
                                                        fill="white" />
                                                    <mask id="mask1_2_1272" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="20" y="5" width="10"
                                                        height="21">
                                                        <path
                                                            d="M20.0386 5.86545L27.0249 5.00001L29.4436 24.5254L22.4573 25.3908L20.0386 5.86545Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_2_1272)">
                                                        <path
                                                            d="M20.9708 5.7496L23.291 24.4796L26.318 24.1046L29.345 23.7296L29.4423 24.5145L22.4572 25.3798L20.0398 5.86493L20.9708 5.7496Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M19.602 25.6053V20.7922H10.063V19.4068C10.063 19.0325 9.90936 18.6915 9.6619 18.4442C9.41402 18.1968 9.07339 18.0429 8.69885 18.0429H2.30253C1.92777 18.0429 1.58673 18.1968 1.33927 18.4442C1.0918 18.6915 0.938136 19.0325 0.938136 19.4068V27.1288C0.938136 27.4533 1.0715 27.7487 1.28588 27.9631C1.50026 28.1775 1.79546 28.3104 2.11996 28.3104H2.76709V29.2482H2.11996C1.53648 29.2482 1.00618 29.0099 0.622632 28.6262C0.23825 28.2422 0 27.7121 0 27.1288V19.4068C0 18.7733 0.258977 18.198 0.676019 17.7808C1.09306 17.3639 1.6688 17.1049 2.30253 17.1049H8.69885C9.33237 17.1049 9.90768 17.3639 10.3251 17.7812C10.7422 18.198 11.0016 18.7735 11.0016 19.4068V19.8542H20.5402V25.6053H19.602ZM6.7493 28.3104V29.2482H12.7535V28.3104H6.7493Z"
                                                        fill="white" />
                                                    <mask id="mask2_2_1272" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="11" y="22" width="10"
                                                        height="10">
                                                        <path d="M11.7354 22.2457H20.7394V31.2387H11.7354V22.2457Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask2_2_1272)">
                                                        <path
                                                            d="M16.2224 23.209C15.2428 23.209 14.3559 23.6059 13.7142 24.2476C13.0721 24.8891 12.6752 25.7757 12.6752 26.7549C12.6752 27.7341 13.0721 28.6207 13.7142 29.2622C14.3559 29.9039 15.2428 30.3008 16.2224 30.3008C17.2017 30.3008 18.0888 29.9039 18.7305 29.2622C19.3724 28.6207 19.7695 27.7341 19.7695 26.7549C19.7695 25.7757 19.3724 24.8891 18.7305 24.2476C18.0888 23.6059 17.2017 23.209 16.2224 23.209ZM13.0506 23.5842C13.8625 22.7729 14.9838 22.2711 16.2224 22.2711C17.4607 22.2711 18.5822 22.7729 19.3941 23.5842C20.2056 24.3958 20.7077 25.517 20.7077 26.7549C20.7077 27.9932 20.2056 29.1139 19.3941 29.9256C18.5822 30.7369 17.4607 31.2387 16.2224 31.2387C14.9838 31.2387 13.8625 30.7369 13.0506 29.9256C12.2391 29.1139 11.7371 27.993 11.7371 26.7549C11.7371 25.517 12.2391 24.3958 13.0506 23.5842Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M16.2224 26.2708C16.0889 26.2708 15.9676 26.3252 15.8801 26.4128C15.7926 26.5001 15.7382 26.6213 15.7382 26.7549C15.7382 26.8888 15.7926 27.0096 15.8801 27.0969C15.9676 27.1845 16.0889 27.2389 16.2224 27.2389C16.356 27.2389 16.4772 27.1845 16.5647 27.0969C16.6522 27.0096 16.7065 26.8888 16.7065 26.7549C16.7065 26.6213 16.6522 26.5001 16.5647 26.4128C16.4772 26.3252 16.356 26.2708 16.2224 26.2708ZM15.2167 25.7495C15.4742 25.4924 15.8299 25.3331 16.2224 25.3331C16.615 25.3331 16.9707 25.4924 17.228 25.7495C17.4853 26.0068 17.6448 26.3625 17.6448 26.7549C17.6448 27.1474 17.4853 27.5029 17.228 27.7602C16.9707 28.0175 16.615 28.1768 16.2224 28.1768C15.8295 28.1768 15.4742 28.0175 15.2167 27.7602C14.9594 27.5029 14.8 27.1474 14.8 26.7549C14.8 26.3625 14.9594 26.0068 15.2167 25.7495Z"
                                                        fill="white" />
                                                    <mask id="mask3_2_1272" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="2" y="26" width="6"
                                                        height="6">
                                                        <path d="M2.28003 26.3189H7.23241V31.2387H2.28003V26.3189Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask3_2_1272)">
                                                        <path
                                                            d="M4.75827 27.2576C4.33788 27.2576 3.95747 27.428 3.68196 27.7033C3.40644 27.9784 3.23623 28.359 3.23623 28.7792C3.23623 29.1994 3.40644 29.5796 3.68196 29.8551C3.95747 30.1304 4.33788 30.3006 4.75827 30.3006C5.17845 30.3006 5.55927 30.1304 5.83437 29.8551C6.10989 29.5796 6.2801 29.1994 6.2801 28.7792C6.2801 28.359 6.10989 27.9784 5.83437 27.7033C5.55927 27.428 5.17845 27.2576 4.75827 27.2576ZM3.01871 27.04C3.4638 26.5949 4.0789 26.3196 4.75827 26.3196C5.43743 26.3196 6.05273 26.5949 6.49783 27.04C6.94313 27.4851 7.21865 28.1002 7.21865 28.7792C7.21865 29.4581 6.94313 30.0732 6.49783 30.5181C6.05273 30.963 5.43743 31.2385 4.75827 31.2385C4.0789 31.2385 3.4638 30.963 3.01871 30.5181C2.57319 30.0732 2.2981 29.4581 2.2981 28.7792C2.2981 28.1002 2.57319 27.4851 3.01871 27.04Z"
                                                            fill="white" />
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M4.7583 28.1668C4.41977 28.1668 4.14551 28.4411 4.14551 28.7794C4.14551 29.1177 4.41977 29.392 4.7583 29.392C5.09662 29.392 5.37088 29.1177 5.37088 28.7794C5.37088 28.4411 5.09662 28.1668 4.7583 28.1668Z"
                                                        fill="white" />
                                                    <path
                                                        d="M11.1511 13.2333C11.1566 13.2413 13.0152 15.7412 12.7249 18.216H15.8667V19.1538H11.5497L11.7078 18.5638C12.3013 16.35 10.4016 13.794 10.3958 13.7866L11.1511 13.2333Z"
                                                        fill="white" />
                                                    <path
                                                        d="M28.6963 10.945H29.3201L30.4926 14.0726L31.6623 10.945H32.2861L30.7377 15H30.2419L28.6963 10.945ZM28.4122 10.945H29.0054L29.1084 13.6521V15H28.4122V10.945ZM31.977 10.945H32.573V15H31.874V13.6521L31.977 10.945ZM36.6363 12.8611V13.0839C36.6363 13.3903 36.5964 13.6651 36.5166 13.9083C36.4367 14.1515 36.3225 14.3585 36.174 14.5293C36.0273 14.7001 35.8509 14.831 35.6449 14.922C35.4388 15.0111 35.2104 15.0557 34.9597 15.0557C34.7109 15.0557 34.4835 15.0111 34.2774 14.922C34.0732 14.831 33.8959 14.7001 33.7455 14.5293C33.5951 14.3585 33.4781 14.1515 33.3946 13.9083C33.3129 13.6651 33.272 13.3903 33.272 13.0839V12.8611C33.272 12.5548 33.3129 12.2809 33.3946 12.0395C33.4763 11.7963 33.5914 11.5893 33.7399 11.4185C33.8903 11.2458 34.0676 11.1149 34.2718 11.0258C34.4779 10.9348 34.7054 10.8893 34.9542 10.8893C35.2048 10.8893 35.4332 10.9348 35.6393 11.0258C35.8454 11.1149 36.0227 11.2458 36.1712 11.4185C36.3198 11.5893 36.4339 11.7963 36.5138 12.0395C36.5955 12.2809 36.6363 12.5548 36.6363 12.8611ZM35.9373 13.0839V12.8555C35.9373 12.629 35.915 12.4294 35.8704 12.2568C35.8277 12.0822 35.7637 11.9365 35.6783 11.8195C35.5947 11.7007 35.4917 11.6116 35.3691 11.5522C35.2466 11.4909 35.1083 11.4603 34.9542 11.4603C34.8001 11.4603 34.6627 11.4909 34.542 11.5522C34.4213 11.6116 34.3183 11.7007 34.2329 11.8195C34.1493 11.9365 34.0853 12.0822 34.0407 12.2568C33.9961 12.4294 33.9738 12.629 33.9738 12.8555V13.0839C33.9738 13.3104 33.9961 13.5109 34.0407 13.6855C34.0853 13.86 34.1502 14.0076 34.2356 14.1283C34.3229 14.2471 34.4269 14.3372 34.5476 14.3984C34.6682 14.4579 34.8056 14.4876 34.9597 14.4876C35.1157 14.4876 35.254 14.4579 35.3747 14.3984C35.4954 14.3372 35.5975 14.2471 35.6811 14.1283C35.7646 14.0076 35.8277 13.86 35.8704 13.6855C35.915 13.5109 35.9373 13.3104 35.9373 13.0839ZM38.5134 15H37.6473L37.6529 14.4458H38.5134C38.7641 14.4458 38.9739 14.391 39.1428 14.2815C39.3136 14.1719 39.4418 14.015 39.5272 13.8108C39.6144 13.6066 39.6581 13.3633 39.6581 13.0811V12.8611C39.6581 12.642 39.633 12.448 39.5829 12.279C39.5346 12.1101 39.4622 11.9681 39.3656 11.8529C39.2709 11.7378 39.154 11.6506 39.0147 11.5911C38.8773 11.5317 38.7186 11.502 38.5385 11.502H37.6306V10.945H38.5385C38.8077 10.945 39.0537 10.9905 39.2765 11.0815C39.4993 11.1706 39.6915 11.2996 39.853 11.4686C40.0164 11.6376 40.1417 11.8399 40.229 12.0757C40.3163 12.3115 40.3599 12.5752 40.3599 12.8667V13.0811C40.3599 13.3726 40.3163 13.6363 40.229 13.8721C40.1417 14.1079 40.0164 14.3102 39.853 14.4792C39.6896 14.6463 39.4947 14.7753 39.2682 14.8663C39.0435 14.9554 38.7919 15 38.5134 15ZM38.0344 10.945V15H37.3354V10.945H38.0344Z"
                                                        fill="white" />
                                                </svg>
                                                <span style="color:white">{{ __('messages.brand') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="46" height="32" viewBox="0 0 46 32"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1272" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="20" y="0" width="26"
                                                        height="25">
                                                        <path
                                                            d="M27.4155 0L45.9498 8.37966L38.5344 24.7812L20.0001 16.4016L27.4155 0Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1272)">
                                                        <path
                                                            d="M30.5948 16.8199C31.7749 17.3534 32.233 17.5776 32.2395 17.5809C32.3432 17.6315 32.4082 17.7383 32.4047 17.8537C32.4024 17.9297 32.3388 19.5513 30.8445 20.6037C33.1399 21.202 34.8349 19.0361 34.8528 19.0121C34.9359 18.9033 35.0837 18.8664 35.2085 18.9228C39.5667 20.8933 42.4062 14.7468 42.4344 14.6845C43.8248 11.6092 42.3721 8.35088 38.5494 5.96817C34.7545 3.60229 31.2585 2.66413 28.7038 3.32448C27.2796 3.6922 26.1839 4.5504 25.4466 5.87557C24.2864 7.96036 23.9938 10.1362 24.6216 12.0027C25.1757 13.6506 26.3976 14.94 28.1565 15.7352C28.1837 15.7475 28.2112 15.7596 28.2386 15.7716C29.2279 16.2063 30.0024 16.552 30.5948 16.8199ZM30.0318 20.9386C29.9279 20.8916 29.8601 20.7887 29.8586 20.6744C29.8567 20.5601 29.9211 20.4553 30.024 20.4051C31.4112 19.7265 31.725 18.4887 31.7956 18.0221C31.387 17.8283 30.2586 17.304 28.0012 16.3117C26.063 15.4523 24.6796 14.0261 24.0624 12.191C23.3809 10.1649 23.6892 7.82018 24.9313 5.58897C25.7503 4.1171 26.9699 3.16335 28.5562 2.75329C31.2679 2.0519 34.9289 3.01525 38.8617 5.46791C42.9587 8.02145 44.4954 11.5579 42.9719 14.9275C41.9319 17.2279 38.9832 21.0914 35.1698 19.548C34.6152 20.1613 32.5912 22.0957 30.0318 20.9386Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M4.86854 17.574C4.87022 16.2151 4.87294 14.8586 4.87545 13.5024C4.88006 11.2861 4.88445 9.06987 4.88529 6.84334C4.88571 6.63566 4.87419 6.44912 4.86498 6.30152C4.84467 5.96781 4.83253 5.77331 4.97469 5.56081C5.18991 5.23966 5.46082 5.23966 6.11213 5.23966H15.7052C15.9451 5.23966 15.8913 5.23987 15.9076 5.23987C16.2891 5.23547 16.4668 5.23379 16.6676 5.42808C16.8384 5.59347 16.8587 5.75091 16.897 6.04611C16.9071 6.12441 16.9198 6.22155 16.9481 6.3861L19.3377 20.2444L18.414 20.4018L16.0246 6.54375C16.0024 6.41562 15.9842 6.27598 15.97 6.16314C15.9694 6.15958 15.9694 6.15644 15.9694 6.15351C15.9597 6.16544 15.9436 6.17402 15.9151 6.17423C15.7774 6.17549 15.7906 6.17737 15.7052 6.17737H6.11213C5.81212 6.17737 5.81631 5.98497 5.75162 6.08107C5.71707 6.13299 5.79139 6.10933 5.79977 6.24646C5.80856 6.39427 5.82008 6.58102 5.82008 6.84334C5.81882 9.06987 5.81463 11.2861 5.81024 13.5024C5.80772 14.8586 5.80479 16.2151 5.80291 17.574H4.86854ZM16.015 6.09865C15.9687 6.05364 15.9867 6.09154 15.98 6.12817C16.0052 6.11059 16.0621 6.14409 16.015 6.09865Z"
                                                        fill="white" />
                                                    <mask id="mask1_2_1272" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="20" y="5" width="10"
                                                        height="21">
                                                        <path
                                                            d="M20.0386 5.86545L27.0249 5.00001L29.4436 24.5254L22.4573 25.3908L20.0386 5.86545Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_2_1272)">
                                                        <path
                                                            d="M20.9708 5.7496L23.291 24.4796L26.318 24.1046L29.345 23.7296L29.4423 24.5145L22.4572 25.3798L20.0398 5.86493L20.9708 5.7496Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M19.602 25.6053V20.7922H10.063V19.4068C10.063 19.0325 9.90936 18.6915 9.6619 18.4442C9.41402 18.1968 9.07339 18.0429 8.69885 18.0429H2.30253C1.92777 18.0429 1.58673 18.1968 1.33927 18.4442C1.0918 18.6915 0.938136 19.0325 0.938136 19.4068V27.1288C0.938136 27.4533 1.0715 27.7487 1.28588 27.9631C1.50026 28.1775 1.79546 28.3104 2.11996 28.3104H2.76709V29.2482H2.11996C1.53648 29.2482 1.00618 29.0099 0.622632 28.6262C0.23825 28.2422 0 27.7121 0 27.1288V19.4068C0 18.7733 0.258977 18.198 0.676019 17.7808C1.09306 17.3639 1.6688 17.1049 2.30253 17.1049H8.69885C9.33237 17.1049 9.90768 17.3639 10.3251 17.7812C10.7422 18.198 11.0016 18.7735 11.0016 19.4068V19.8542H20.5402V25.6053H19.602ZM6.7493 28.3104V29.2482H12.7535V28.3104H6.7493Z"
                                                        fill="white" />
                                                    <mask id="mask2_2_1272" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="11" y="22" width="10"
                                                        height="10">
                                                        <path d="M11.7354 22.2457H20.7394V31.2387H11.7354V22.2457Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask2_2_1272)">
                                                        <path
                                                            d="M16.2224 23.209C15.2428 23.209 14.3559 23.6059 13.7142 24.2476C13.0721 24.8891 12.6752 25.7757 12.6752 26.7549C12.6752 27.7341 13.0721 28.6207 13.7142 29.2622C14.3559 29.9039 15.2428 30.3008 16.2224 30.3008C17.2017 30.3008 18.0888 29.9039 18.7305 29.2622C19.3724 28.6207 19.7695 27.7341 19.7695 26.7549C19.7695 25.7757 19.3724 24.8891 18.7305 24.2476C18.0888 23.6059 17.2017 23.209 16.2224 23.209ZM13.0506 23.5842C13.8625 22.7729 14.9838 22.2711 16.2224 22.2711C17.4607 22.2711 18.5822 22.7729 19.3941 23.5842C20.2056 24.3958 20.7077 25.517 20.7077 26.7549C20.7077 27.9932 20.2056 29.1139 19.3941 29.9256C18.5822 30.7369 17.4607 31.2387 16.2224 31.2387C14.9838 31.2387 13.8625 30.7369 13.0506 29.9256C12.2391 29.1139 11.7371 27.993 11.7371 26.7549C11.7371 25.517 12.2391 24.3958 13.0506 23.5842Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M16.2224 26.2708C16.0889 26.2708 15.9676 26.3252 15.8801 26.4128C15.7926 26.5001 15.7382 26.6213 15.7382 26.7549C15.7382 26.8888 15.7926 27.0096 15.8801 27.0969C15.9676 27.1845 16.0889 27.2389 16.2224 27.2389C16.356 27.2389 16.4772 27.1845 16.5647 27.0969C16.6522 27.0096 16.7065 26.8888 16.7065 26.7549C16.7065 26.6213 16.6522 26.5001 16.5647 26.4128C16.4772 26.3252 16.356 26.2708 16.2224 26.2708ZM15.2167 25.7495C15.4742 25.4924 15.8299 25.3331 16.2224 25.3331C16.615 25.3331 16.9707 25.4924 17.228 25.7495C17.4853 26.0068 17.6448 26.3625 17.6448 26.7549C17.6448 27.1474 17.4853 27.5029 17.228 27.7602C16.9707 28.0175 16.615 28.1768 16.2224 28.1768C15.8295 28.1768 15.4742 28.0175 15.2167 27.7602C14.9594 27.5029 14.8 27.1474 14.8 26.7549C14.8 26.3625 14.9594 26.0068 15.2167 25.7495Z"
                                                        fill="white" />
                                                    <mask id="mask3_2_1272" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="2" y="26" width="6"
                                                        height="6">
                                                        <path d="M2.28003 26.3189H7.23241V31.2387H2.28003V26.3189Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask3_2_1272)">
                                                        <path
                                                            d="M4.75827 27.2576C4.33788 27.2576 3.95747 27.428 3.68196 27.7033C3.40644 27.9784 3.23623 28.359 3.23623 28.7792C3.23623 29.1994 3.40644 29.5796 3.68196 29.8551C3.95747 30.1304 4.33788 30.3006 4.75827 30.3006C5.17845 30.3006 5.55927 30.1304 5.83437 29.8551C6.10989 29.5796 6.2801 29.1994 6.2801 28.7792C6.2801 28.359 6.10989 27.9784 5.83437 27.7033C5.55927 27.428 5.17845 27.2576 4.75827 27.2576ZM3.01871 27.04C3.4638 26.5949 4.0789 26.3196 4.75827 26.3196C5.43743 26.3196 6.05273 26.5949 6.49783 27.04C6.94313 27.4851 7.21865 28.1002 7.21865 28.7792C7.21865 29.4581 6.94313 30.0732 6.49783 30.5181C6.05273 30.963 5.43743 31.2385 4.75827 31.2385C4.0789 31.2385 3.4638 30.963 3.01871 30.5181C2.57319 30.0732 2.2981 29.4581 2.2981 28.7792C2.2981 28.1002 2.57319 27.4851 3.01871 27.04Z"
                                                            fill="white" />
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M4.7583 28.1668C4.41977 28.1668 4.14551 28.4411 4.14551 28.7794C4.14551 29.1177 4.41977 29.392 4.7583 29.392C5.09662 29.392 5.37088 29.1177 5.37088 28.7794C5.37088 28.4411 5.09662 28.1668 4.7583 28.1668Z"
                                                        fill="white" />
                                                    <path
                                                        d="M11.1511 13.2333C11.1566 13.2413 13.0152 15.7412 12.7249 18.216H15.8667V19.1538H11.5497L11.7078 18.5638C12.3013 16.35 10.4016 13.794 10.3958 13.7866L11.1511 13.2333Z"
                                                        fill="white" />
                                                    <path
                                                        d="M28.6963 10.945H29.3201L30.4926 14.0726L31.6623 10.945H32.2861L30.7377 15H30.2419L28.6963 10.945ZM28.4122 10.945H29.0054L29.1084 13.6521V15H28.4122V10.945ZM31.977 10.945H32.573V15H31.874V13.6521L31.977 10.945ZM36.6363 12.8611V13.0839C36.6363 13.3903 36.5964 13.6651 36.5166 13.9083C36.4367 14.1515 36.3225 14.3585 36.174 14.5293C36.0273 14.7001 35.8509 14.831 35.6449 14.922C35.4388 15.0111 35.2104 15.0557 34.9597 15.0557C34.7109 15.0557 34.4835 15.0111 34.2774 14.922C34.0732 14.831 33.8959 14.7001 33.7455 14.5293C33.5951 14.3585 33.4781 14.1515 33.3946 13.9083C33.3129 13.6651 33.272 13.3903 33.272 13.0839V12.8611C33.272 12.5548 33.3129 12.2809 33.3946 12.0395C33.4763 11.7963 33.5914 11.5893 33.7399 11.4185C33.8903 11.2458 34.0676 11.1149 34.2718 11.0258C34.4779 10.9348 34.7054 10.8893 34.9542 10.8893C35.2048 10.8893 35.4332 10.9348 35.6393 11.0258C35.8454 11.1149 36.0227 11.2458 36.1712 11.4185C36.3198 11.5893 36.4339 11.7963 36.5138 12.0395C36.5955 12.2809 36.6363 12.5548 36.6363 12.8611ZM35.9373 13.0839V12.8555C35.9373 12.629 35.915 12.4294 35.8704 12.2568C35.8277 12.0822 35.7637 11.9365 35.6783 11.8195C35.5947 11.7007 35.4917 11.6116 35.3691 11.5522C35.2466 11.4909 35.1083 11.4603 34.9542 11.4603C34.8001 11.4603 34.6627 11.4909 34.542 11.5522C34.4213 11.6116 34.3183 11.7007 34.2329 11.8195C34.1493 11.9365 34.0853 12.0822 34.0407 12.2568C33.9961 12.4294 33.9738 12.629 33.9738 12.8555V13.0839C33.9738 13.3104 33.9961 13.5109 34.0407 13.6855C34.0853 13.86 34.1502 14.0076 34.2356 14.1283C34.3229 14.2471 34.4269 14.3372 34.5476 14.3984C34.6682 14.4579 34.8056 14.4876 34.9597 14.4876C35.1157 14.4876 35.254 14.4579 35.3747 14.3984C35.4954 14.3372 35.5975 14.2471 35.6811 14.1283C35.7646 14.0076 35.8277 13.86 35.8704 13.6855C35.915 13.5109 35.9373 13.3104 35.9373 13.0839ZM38.5134 15H37.6473L37.6529 14.4458H38.5134C38.7641 14.4458 38.9739 14.391 39.1428 14.2815C39.3136 14.1719 39.4418 14.015 39.5272 13.8108C39.6144 13.6066 39.6581 13.3633 39.6581 13.0811V12.8611C39.6581 12.642 39.633 12.448 39.5829 12.279C39.5346 12.1101 39.4622 11.9681 39.3656 11.8529C39.2709 11.7378 39.154 11.6506 39.0147 11.5911C38.8773 11.5317 38.7186 11.502 38.5385 11.502H37.6306V10.945H38.5385C38.8077 10.945 39.0537 10.9905 39.2765 11.0815C39.4993 11.1706 39.6915 11.2996 39.853 11.4686C40.0164 11.6376 40.1417 11.8399 40.229 12.0757C40.3163 12.3115 40.3599 12.5752 40.3599 12.8667V13.0811C40.3599 13.3726 40.3163 13.6363 40.229 13.8721C40.1417 14.1079 40.0164 14.3102 39.853 14.4792C39.6896 14.6463 39.4947 14.7753 39.2682 14.8663C39.0435 14.9554 38.7919 15 38.5134 15ZM38.0344 10.945V15H37.3354V10.945H38.0344Z"
                                                        fill="white" />
                                                </svg>
                                                <span style="color:white">{{ __('messages.model') }}</span>
                                            </div>
                                        </th>

                                    </tr>
                                </thead>
                                <tbody class="text-left">
                                    {{-- @php(dd($response)) --}}
                                    @foreach ($response as $value)
                                        <tr class="forklifts" data="{{ json_encode($value) }}"
                                            style="cursor:pointer">
                                            <td>
                                                @if ($value->forklift->status == 'Transit')
                                                    {{ __('messages.in_transit') }}
                                                    <div
                                                        style="border-radius: 50%; width: 40px; margin-left: 10px; height: 40px; background:#98b6b0;">
                                                    </div>
                                                @elseif ($value->forklift->status == 'Maintenance')
                                                    {{ __('messages.status_maintenance') }}
                                                    <div
                                                        style="border-radius: 50%; width: 40px; margin-left: 10px; height: 40px; background:#d70504;">
                                                    </div>
                                                @elseif ($value->position != null)
                                                    @if ($value->position->status == 'in_active' || $value->position->status == 'stopped')
                                                        {{ __('messages.shutdown') }}
                                                        <div
                                                            style="border-radius: 50%; width: 40px; margin-left: 10px; height: 40px; background:#6b869b;">
                                                        </div>
                                                    @elseif($value->position->status == 'idle')
                                                        {{ __('messages.status_idling') }}
                                                        <div
                                                            style="border-radius: 50%; width: 40px; margin-left: 10px; height: 40px; background:#dddbdc;">
                                                        </div>
                                                    @elseif($value->position->status == 'moving')
                                                        {{ __('messages.working') }}
                                                        <div
                                                            style="border-radius: 50%; width: 40px; margin-left: 10px; height: 40px; background:#8c6d73;">
                                                        </div>
                                                    @endif
                                                @else
                                                    {{ __('messages.no_data') }}
                                                    <div
                                                        style="border-radius: 50%; width: 40px; margin-left: 10px; height: 40px; background:#d7d29f;">
                                                    </div>
                                                @endif
                                            </td>
                                            <td>{{ $value->forklift->reg_no }}</td>
                                            <td>{{ $value->forklift->current_operator != '' ? $value->forklift->current_operator : $value->forklift->operator_names }}
                                            </td>
                                            <td>
                                                {{ $value->forklift->warehouse != null ? $value->forklift->warehouse->name : '-' }}
                                            </td>
                                            <td>
                                                @if ($value->position != null)
                                                    {{ date('d-m-Y H:i:s', strtotime($value->position->serverTimeLocal)) }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            @if ($value->position != null)
                                                <td deviceId="{{ $value->position->deviceId }}" class="fork_loc">
                                                    <img src="{{ asset('assets/media/icons/path.png') }}"
                                                        height="30" width="40"
                                                        alt="Black and White Path Icon">
                                                </td>
                                            @else
                                                <td>-</td>
                                            @endif
                                            <td>
                                                @if ($value->position != null)
                                                    {{ $value->forklift->warehouse != null ? $value->forklift->warehouse->name : 'Not Assigned' }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if ($value->position != null)
                                                    {{ isset($value->position->attributes->ignition) && $value->position->attributes->ignition ? __('messages.on') : __('messages.off') }}
                                                @else
                                                    {{ __('messages.off') }}
                                                @endif
                                            </td>
                                            <td>{{ isset($value->idle) ? $value->idle : 0 }}</td>
                                            <td>{{ isset($value->braking) ? $value->braking : 0 }}</td>
                                            <td>{{ isset($value->accelerations) ? $value->accelerations : 0 }}</td>
                                            <td>{{ isset($value->overspeed) ? $value->overspeed : 0 }}</td>
                                            <td>{{ isset($value->impacts) ? $value->impacts : 0 }}</td>
                                            <td>{{ $value->forklift->make }}</td>
                                            <td>{{ $value->forklift->model }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- </div> --}}

    </div>
</div>
<div class="modal fade" id="mapModal" tabindex="-1" role="dialog" aria-labelledby="mapModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mapModalLabel">Path </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group row mt-3 col-sm-12 my-3 mx-auto" id="plabackControls"
                    style="display: none">
                    <div class="row">
                        <table class="table text-center">
                            <thead>
                                <tr>
                                    <th style="width: 20%;">{{ __('messages.speed') }}</th>
                                    <th style="width: 20%;">{{ __('messages.time') }}</th>
                                    <th style="width: 60%;">{{ __('messages.address') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="height: 60px;">
                                    <td style="text-align: center;">

                                        <span class="" id="speed"></span>
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="" id="lastUpdate"></span>

                                    </td>
                                    <td style="text-align: center;">

                                        <span class="" id="address"></span>
                                    </td>
                                </tr>

                                <!-- Add more rows as needed -->
                            </tbody>
                        </table>
                    </div>
                    <div class="input-group">
                        <div class="input-group-append history-player">
                            <span class=" track-play btn btn-sm btn-success rounded "><i class="fas fa-play"
                                    style="padding-top: 7px;"></i></span>
                            &nbsp;<span class=" track-pause btn btn-sm btn-danger rounded "><i class="fas fa-pause"
                                    style="padding-top: 7px;"></i></span>
                            &nbsp;<span class=" track-replay btn btn-sm btn-primary rounded "><i
                                    class="fas fa-sync-alt" style="padding-top: 7px;"></i></span>
                        </div>&nbsp;
                        <select class="form-control" id="play-speed">
                            <option value="10">1 X</option>
                            <option value="20">2 X</option>
                            <option value="40">3 X</option>
                            <option value="70">4 X</option>
                            <option value="100">5 X</option>
                            <option value="200">6 X</option>
                            <option value="350">7 X</option>
                            <option value="500">8 X</option>
                            <option value="700">9 X</option>
                            <option value="1000">10 X</option>
                        </select>

                    </div>

                </div>

                <div id="map" style="height: 470px;"></div>

            </div>
        </div>
    </div>
</div>


<div class="modal fade p-5" id="activitiesModal" tabindex="-1" role="dialog"
    aria-labelledby="activitiesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg " role="document">
        <div class="modal-content p-5">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true" style="    float: right;margin: 5px;">&times;</span>
            </button>
            <table id="activities_table" class="table table-striped text-center">
                <thead>
                    <tr>
                        <th>{{ __('messages.time') }}</th>
                        <th>{{ __('messages.alarm_type') }}</th>
                        <th>{{ __('messages.operator') }}</th>
                    </tr>
                </thead>
                <tbody id="activities_table_body">
                    <tr>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

@php($today = date('Y-m-d', strtotime('now')))
<script>
    var activity_table;
    $(document).ready(function() {

        activity_table = $("#activities_table").DataTable({
            "paging": false,
            "searching": false,
            language: {
                "sInfo": "@lang('messages.showing_entries', ['from' => '_START_', 'to' => '_END_', 'total' => '_TOTAL_'])"
            },
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'pdfHtml5',
                    text: '{{ __('messages.export') }} ',
                    title: $('h3').text(),
                    orientation: 'landscape',
                    pageSize: 'LEGAL',

                }, {
                    extend: 'print',
                    text: '{{ __('messages.print_pdf') }}',
                    title: $('h3').text(),
                }, {
                    extend: 'excel',
                    text: '{{ __('messages.Excel') }}',
                    title: $('h3').text(),
                },
                {
                    extend: 'copy',
                    text: '{{ __('messages.Copy') }}',
                    title: $('h3').text(),
                }

            ],
        });
        $("#forklift_table").DataTable({
             scrollX: true,
            scrollY: '500px',
            scrollCollapse: true,
            scrollX: true,
            fixedHeader: true,

            "ordering": false,
            "paging": false,
            language: {
                "sInfo": "@lang('messages.showing_entries', ['from' => '_START_', 'to' => '_END_', 'total' => '_TOTAL_'])"
            },
            "lengthMenu": [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'pdfHtml5',
                    text: '{{ __('messages.export') }} ',
                    title: $('h3').text(),
                    orientation: 'landscape',
                    pageSize: 'LEGAL',
                    exportOptions: {
                        columns: ':visible:not(:nth-child(6))'
                    },

                }, {
                    extend: 'print',
                    text: '{{ __('messages.print_pdf') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:nth-child(6))',
                    },
                }, {
                    extend: 'excel',
                    text: '{{ __('messages.Excel') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:nth-child(6))'
                    }
                },
                {
                    extend: 'copy',
                    text: '{{ __('messages.Copy') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:nth-child(6))'
                    }
                }

            ],
        });
    });
    var current_device,
        animatedMarker,
        line,
        data_response,
        polyline,
        check = true,
        latlng = [],
        speed_address_time_course = [],
        myTimeout;

    var today_navigate = {!! json_encode($today) !!}
    var from_navigate = {!! json_encode($from) !!}
    var to_navigate = {!! json_encode($to) !!}

    var leaflet = L.map('map', {
        center: [45.521743896993634, -74.18518066406251],
        zoom: 9,
        fullscreenControl: true,
    })

    var leafletTitleLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(leaflet);
    var Stadia_AlidadeSmoothDark = L.tileLayer(
        'https://tiles.stadiamaps.com/tiles/alidade_smooth_dark/{z}/{x}/{y}{r}.png?api_key=d289f31a-a71d-4025-9b8d-c4716090f011', {
            // 'Stadia-Auth':'d289f31a-a71d-4025-9b8d-c4716090f011',
            attribution: '© <a href="https://stadiamaps.com/">Stadia Maps</a>, © <a href="https://openmaptiles.org/">OpenMapTiles</a> © <a href="http://openstreetmap.org">OpenStreetMap</a> contributors'
        });
    var osm = L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"),
        mqi = L.tileLayer("https://{s}.mqcdn.com/tiles/1.0.0/sat/{z}/{x}/{y}.png", {
            subdomains: ['otile1', 'otile2', 'otile3', 'otile4']
        });



    var googleStreets = L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    });
    // set custom SVG icon marker
    var googleHybrid = L.tileLayer('https://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    });
    var googleSat = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    });
    var googleTerrain = L.tileLayer('https://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    });
    var baseMaps = {
        "Street View": googleStreets,
        "Open Hybrid View": googleHybrid,
        "Google View": googleSat,
        "Terrain View": googleTerrain,
        "Dark Mode": Stadia_AlidadeSmoothDark
    };
    L.control.layers(baseMaps).addTo(leaflet);

    var showDateSelectorsBtn = document.getElementById('show-date-selectors-btn');
    var dateSelectors = document.getElementById('date-selectors');

    showDateSelectorsBtn.addEventListener('click', function() {
        dateSelectors.classList.toggle('d-none');
    });

    $(document).on('ready', function() {

        $("#reports_menu").addClass("menu-item-active");

        const firstForklift = document.querySelector('.forklifts:first-child');
        if (firstForklift) {
            firstForklift.click();
        }

        const headerCells = document.querySelectorAll('info-table-header');
        headerCells.forEach((cell) => {
            cell.addEventListener('click', () => {
                // remove the "active" class from all cells
                headerCells.forEach((cell) => cell.classList.remove('active'));

                // add the "active" class to the clicked cell
                cell.classList.add('active');
            });
        });
    });


    function refreshMap() {
        setTimeout(function() {
            leaflet.eachLayer(function(layer) {
                leaflet.removeLayer(layer);
            });
            leafletTitleLayer.addTo(leaflet);
            leaflet.invalidateSize();
        }, 500);
    }

    function buttonFunction(event, id) {
        event.stopPropagation();
        clearTimeout(myTimeout);
        animatedMarker.stop();
        document.getElementById('plabackControls').style.display = 'none';
        if (typeof animatedMarker !== 'undefined' && map.hasLayer(animatedMarker)) {
            map.removeLayer(animatedMarker);
        }
        $("#mapModal").modal("show");
        refreshMap()
        getPathSinceIgnition(id)

    }

    function getPathSinceIgnition(device) {
        clearTimeout(myTimeout);
        $.ajax({
            url: '{{ url('/admin/get/device/path/ignition') }}',
            method: 'GET',
            data: {
                device
            },
            success: function(response) {
                data_response = response
                if (response.length == 0) {
                    toastr.error('{{ __('messages.no_data_found') }}');
                    $("#speed").html("{{ __('messages.no_data') }}");
                    $("#lastUpdate").html("{{ __('messages.no_data') }}");
                    $("#address").html("{{ __('messages.no_data') }}");

                } else {
                    $(".track-replay").hide()
                    document.getElementById("plabackControls").style.display = "block"
                    myTimeout = setTimeout(playback(response), 500);
                    toastr.success('{{ __('messages.data_found') }}');
                    playback(response);

                }
            },
            error: function(error) {
                console.error(error);
            }
        });
    }

    function getPath(device, from, to) {
        clearTimeout(myTimeout);
        $.ajax({
            url: "{{ url('/admin/get/path') }}",
            method: 'GET',
            data: {
                device,
                from,
                to
            },
            success: function(response) {
                data_response = response
                if (response.length == 0) {
                    toastr.error('{{ __('messages.no_data_found') }}');
                    $("#speed").html("{{ __('messages.no_data') }}");
                    $("#lastUpdate").html("{{ __('messages.no_data') }}");
                    $("#address").html("{{ __('messages.no_data') }}");
                } else {
                    $(".track-replay").hide()
                    document.getElementById("plabackControls").style.display = "block"
                    myTimeout = setTimeout(playback(data_response), 500);
                    toastr.success('{{ __('messages.data_found') }}');
                    playback(response);
                }
            },
            error: function(error) {
                console.error(error);
            }
        });
    }
    $("#show-route").on('click', function() {
        let device = $("#tc_device_id").val()
        $("#mapModal").modal("show");
        refreshMap()
        getPath(device, $("#start-date").val(), $("#end-date").val())
    });
    $(".info-table-header").on('click', function() {
        $(".info-table-header").not(this).removeClass("active");
        $(this).addClass('active');

        // Get the selected header label
        var selectedLabel = $(this).attr('time');

        // Set the date range in the time cell based on the selected header label
        var currentDate = new Date();
        var dateString;
        var type;
        let startDate, endDate, dateRange;
        switch (selectedLabel) {
            case "Today":
                type = 'Today';
                var today = new Date();
                var starting_date = today.toLocaleDateString();
                var ending_date = today.toLocaleDateString();
                $("#start-date").val(today.toISOString().slice(0, 10))
                $("#end-date").val(today.toISOString().slice(0, 10))
                break;
            case "Yesterday":
                type = 'Yesterday';
                var today = new Date();
                var yesterday = new Date(today);
                yesterday.setDate(today.getDate() - 1);
                var starting_date = yesterday.toLocaleDateString();
                var ending_date = yesterday.toLocaleDateString();
                $("#start-date").val(yesterday.toISOString().slice(0, 10))
                $("#end-date").val(yesterday.toISOString().slice(0, 10))
                break;
            case "Week":
                type = 'Week';
                var today = new Date();
                var week_ago = new Date(today);
                week_ago.setDate(today.getDate() - 7);
                var starting_date = week_ago.toLocaleDateString();
                var ending_date = today.toLocaleDateString();
                $("#start-date").val(week_ago.toISOString().slice(0, 10))
                $("#end-date").val(today.toISOString().slice(0, 10))
                break;
            case "Month":
                type = 'Month';
                var today = new Date();
                var month_ago = new Date(today);
                month_ago.setDate(today.getDate() - 30);
                var starting_date = month_ago.toLocaleDateString();
                var ending_date = today.toLocaleDateString();
                $("#start-date").val(month_ago.toISOString().slice(0, 10))
                $("#end-date").val(today.toISOString().slice(0, 10))
                break;
            case "Custom":
                type = 'Custom';
                var starting_date = from_navigate;
                var ending_date = to_navigate;
                $("#start-date").val(starting_date)
                $("#end-date").val(ending_date)
                break;
        }
        var date_range = starting_date + ' - ' + ending_date;

        ajaxCall(starting_date, ending_date)
        // Set the date range in the time cell
        $('td[colspan="5"]').text(date_range);
    });

    $("#date_navigate").on('click', function() {
        $(".info-table-header").removeClass("active");
        var date_range = $("#start-date").val() + ' - ' + $("#end-date").val();
        $('td[colspan="5"]').text(date_range);
        $(".info-table-header:eq(4)").addClass("active");


        ajaxCall($("#start-date").val(), $("#end-date").val());
        // ajaxCall( ) 
    });

    function ajaxCall(from, to) {

        var alarms = []
        var activities = []
        $.ajax({
            type: "POST",
            url: "{{ url('/admin/get/alarms') }}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                deviceId: $("#tc_device_id").val(),
                // type: type,
                from: from,
                to: to
            },
            success: function(response) {
                // Do something with the response
                alarms = response.alarms
                activities = response.activities
                $("#fork_activities").html(response.activities.length);
                $("#fork_alarms").html(response.alarms.length);
            },
            error: function() {
                // Handle errors
            }
        });

        $("#alarms_div").on('click', function() {
            $("#activitiesModal").modal("show");
            $("#activities_table_body").html("");

            if (alarms.length == 0) {
                $("#activities_table_body").html(
                    "<tr><td colspan='3'>{{ __('messages.no_data') }}</td></tr>"
                );
            } else {
                activity_table.clear();
                for (let i = 0; i < alarms.length; i++) {
                    if (alarms[i] && alarms[i].eventtime && alarms[i].attributes && alarms[i].attributes
                        .alarm) {
                        var formattedDate = (alarms[i].eventtime.slice(' ')[0]).trim();

                        let type = '';
                        switch (alarms[i].attributes.alarm) {
                            case "hardBraking":
                                type = "{{ __('messages.sudden') }}";
                                break;
                            case "hardAcceleration":
                                type = "{{ __('messages.excessiveAcceleration') }}";
                                break;
                            case "hardCornering":
                                type = "{{ __('messages.sharpTurn') }}";
                                break;
                            case "Idle":
                                type = "{{ __('messages.excessive_idling') }}";
                                break;
                            case "OverSpeed":
                                type = "{{ __('messages.overspeed') }}" + ": " + (alarms[i].speed * 1.85)
                                    .toFixed(1) + " kph";
                                break;
                            case "crash detection":
                                type = "{{ __('messages.impact') }}";
                                break;
                            default:
                                type = alarms[i].attributes.alarm;
                        }

                        let operator = alarms[i].operator != null ? alarms[i].operator.name : '-';

                        try {
                            activity_table.row.add([alarms[i].eventtime, type, operator]);
                        } catch (error) {
                            console.error("Error adding row: ", error, alarms[i]);
                        }
                    } else {
                        console.warn("Skipping invalid alarm: ", alarms[i]);
                    }
                }
                activity_table.draw();
            }
        });

        $("#activities_div").on('click', function() {
            $("#activitiesModal").modal("show");
            $("#activities_table_body").html("");

            if (activities.length == 0) {
                $("#activities_table_body").html(
                    "<tr><td colspan='3'>{{ __('messages.no_data') }}</td></tr>"
                );
            } else {
                activity_table.clear();
                for (let i = 0; i < activities.length; i++) {
                    if (activities[i] && activities[i].eventtime && activities[i].type) {
                        var formattedDate = (activities[i].eventtime.slice(' ')[0]).trim();

                        let type = '';
                        switch (activities[i].type) {
                            case "ignitionOn":
                                type = "{{ __('messages.engineOn') }}";
                                break;
                            case "ignitionOff":
                                type = "{{ __('messages.engineOff') }}";
                                break;
                            case "geofenceEnter":
                                type = "{{ __('messages.geofenceEnter') }}";
                                break;
                            case "geofenceExit":
                                type = "{{ __('messages.geofenceExit') }}";
                                break;
                            case "driverChanged":
                                type = "{{ __('messages.driverChanged') }}";
                                break;
                            default:
                                type = activities[i].type;
                        }

                        let operator = activities[i].operator != null ? activities[i].operator.name : '-';
                        try {
                            activity_table.row.add([activities[i].eventtime, type, operator]);
                        } catch (error) {
                            console.error("Error adding row: ", error, activities[i]);
                        }
                    } else {
                        console.warn("Skipping invalid activity: ", activities[i]);
                    }
                }
                activity_table.draw();
            }
        });

    }

    function addTableRow(data) {
        var table = document.getElementById("activities_table");
        var tbody = table.getElementsByTagName('tbody')[0];

        var row = tbody.insertRow();

        for (var i = 0; i < data.length; i++) {
            var cell = row.insertCell(i);
            cell.innerHTML = data[i];
        }
    }



    setInterval(() => {
        let device = $("#tc_device_id").val()
        if (device != 0) {
            $.ajax({
                url: "{{ url('admin/device/position') }}" + "/" + device,
                method: "GET",
                success: function(data) {
                    if (data.length > 0) {
                        data = data[0]
                        let serverTime = new Date(data.serverTime);

                        let last_time =
                            `${serverTime.getDate()}-${serverTime.getMonth()+1}-${serverTime.getFullYear()} ${serverTime.getHours()}:${serverTime.getMinutes()}:${serverTime.getSeconds()}`;
                        let speed = (data.speed * 1.852).toFixed(2)


                        if (typeof data.attributes.motion !== "undefined" && data
                            .attributes.motion ==
                            true) {
                            $("#fork_state").html('{{ __('messages.machine_in_motion') }}');
                        } else if (typeof data.attributes.motion !== "undefined" && data
                            .attributes
                            .motion == false) {
                            $("#fork_state").html('{{ __('messages.machine_stop') }}');
                        } else {
                            $("#fork_state").html('{{ __('messages.machine_stop') }}');
                        }


                        if (typeof data.attributes.ignition !== "undefined" && data
                            .attributes.ignition ==
                            true) {
                            $("#contact").html('{{ __('messages.on') }}');
                        } else if (typeof data.attributes.ignition !== "undefined" && data
                            .attributes
                            .ignition == false) {
                            $("#contact").html('{{ __('messages.off') }}');
                        } else {
                            $("#contact").html('{{ __('messages.off') }}');
                        }

                        $("#fork_last_time").html(last_time)
                        $("#fork_speed").html(speed + "  kph");
                    } else {
                        $("#fork_last_time").html("N/A")
                        $("#fork_speed").html("N/A");
                        $("#fork_state").html("N/A");
                        $("#contact").html("N/A");

                    }

                }

            })

        }
    }, 5000);


    var selected = null
    $(".forklifts").on('click', function() {

        $(".forklifts").css("background-color", "");
        $(this).css("background-color", "#cfe4fd");

        var data = JSON.parse($(this).attr('data'));
        // console.log(data);
        selected = data
        let address = "-"
        let last_time = "-"
        let speed = 0
        let overspeed = 0
        let impacts = 0
        let idle = 0
        let braking = 0
        let accelerations = 0
        let contact = "Off"
        let motion = "Machine Stopped"
        if (data.position != null) {
            let serverTime = new Date(data.position.serverTimeLocal);
            last_time =
                `${serverTime.getDate()}-${serverTime.getMonth()+1}-${serverTime.getFullYear()} ${serverTime.getHours()}:${serverTime.getMinutes()}:${serverTime.getSeconds()}`;
            overspeed = typeof data.overspeed !== 'undefined' ? data.overspeed : 0;
            impacts = typeof data.impacts !== 'undefined' ? data.impacts : 0;
            idle = typeof data.idle !== 'undefined' ? data.idle : 0;
            braking = typeof data.braking !== 'undefined' ? data.braking : 0;
            accelerations = typeof data.accelerations !== 'undefined' ? data.accelerations : 0;
            contact = typeof data.position.attributes.ignition !== 'undefined' ? data.position.attributes
                .ignition : "Off";
            speed = (data.position.speed * 1.852).toFixed(2)
            // motion = data.position.attributes.motion ? "Machine in Motion" : "Machine Stopped"
            if (typeof data.position.attributes.ignition !== "undefined" && data.position.attributes
                .ignition ==
                true) {
                $("#contact").html('{{ __('messages.on') }}');
            } else if (typeof data.position.attributes.ignition !== "undefined" && data.position.attributes
                .ignition == false) {
                $("#contact").html('{{ __('messages.off') }}');
            } else {
                $("#contact").html('{{ __('messages.off') }}');
            }
            if (typeof data.position.attributes.motion !== "undefined" && data.position.attributes.motion ==
                true) {
                $("#fork_state").html('{{ __('messages.machine_in_motion') }}');
            } else if (typeof data.position.attributes.motion !== "undefined" && data.position.attributes
                .motion == false) {
                $("#fork_state").html('{{ __('messages.machine_stop') }}');
            } else {
                $("#fork_state").html('{{ __('messages.machine_stop') }}');
            }
        } else {
            $("#fork_state").html('{{ __('messages.machine_stop') }}');
            $("#contact").html('{{ __('messages.off') }}');
        }
        if (data.forklift.device != null) {
            $("#tc_device_id").val(data.forklift.device.tc_device_id)
        } else {
            $("#tc_device_id").val(0)
        }
        if (data.forklift.warehouse != null) {
            address = data.forklift.warehouse.name
        }

        $("#fork_loc").html(address)
        $("#fork_speed").html(speed + " kph");
        $("#fork_serie").html(data.forklift.serie)
        $("#fork_id").html(data.forklift.reg_no)
        $("#fork_brand").html(data.forklift.make)
        $("#fork_model").html(data.forklift.model)
        // if (data.forklift.electric == 0) {
        //     $("#fork_type").html("{{ __('messages.internal_combustion') }}")
        // } else if (data.forklift.electric == 1) {
        //     $("#fork_type").html("{{ __('messages.electric') }}")
        // } else if (data.forklift.electric == 2) {
        //     $("#fork_type").html("{{ __('messages.diesel') }}")
        // } else if (data.forklift.electric == 3) {
        //     $("#fork_type").html("{{ __('messages.CNG') }}")
        // }
        if (data.forklift.electric == 0) {
            $("#fork_type").html("Type 1")
        } else {
            $("#fork_type").html("Type 2")
        } 
        $("#fork_last_time").html(last_time)
        $("#fork_alarms").html(braking + accelerations + overspeed + idle + impacts);
        if (today_navigate != from_navigate) {
            $(".info-table-header:last").trigger("click");
        } else {
            $(".info-table-header:first").trigger("click");
        }
    });

    $(".fork_loc").on('click', function() {
        document.getElementById("plabackControls").style.display = "none"
        $("#mapModal").modal("show");
        refreshMap()


        setTimeout(function() {
            if (selected != null && selected.position != null) {
                var startLatLng = [selected.position.latitude, selected.position.longitude];
                var startMarker = L.marker(startLatLng).addTo(leaflet);
                startMarker.bindPopup('Last Location').openPopup();
                leaflet.setView([selected.position.latitude, selected.position.longitude], 13);
                toastr.success('Updated Location!');
            } else {
                toastr.error('Location not found!');
            }
        }, 2000);
    });


    $(".track-replay").on('click', function() {
        // document.getElementByClassName("track-play").style.visibility = ""
        $(this).hide()
        myTimeout = setTimeout(playback(data_response), 500);
    });


    function playback(response) {

        leaflet.eachLayer(function(layer) {
            leaflet.removeLayer(layer);
        });
        leafletTitleLayer.addTo(leaflet);

        $(".track-pause").hide();
        $(".track-play").show();
        // document.getElementById("plabackControls").style.visibility = "visible"
        document.getElementById('plabackControls').style.display = 'block';

        var chunkedLatLngs = [];
        speed_address_time_course = [];
        latlng = [];
        var leafletIcon1 = "{{ asset('/images/admindriveractive3535.png') }}";
        for (var i in response) {
            // check++;
            var marker1,
                check = 0;
            // for (var k in response[i]) {
            if (check == 0) {
                marker1 = L.marker([response[i]['latitude'], response[i]['longitude']], {
                    icon: leafletIcon1
                });
                marker1.bindPopup("Trip# " + i + "<br>" + response[
                    i]['duration'] + response[i][
                    'stop_time'
                ] + response[i]['date_time'], {
                    closeButton: false
                });
                check++;
            }
            latlng.push([response[i]['latitude'], response[
                i]['longitude']]);
            speed_address_time_course.push([response[i]['speed'], response[
                i]['address'], response[i]['updatedTime'], response[i]['course']]);
            if (i == 0) {
                leaflet.setView([response[i]['latitude'], response[
                    i]['longitude']], 16);
            }
            // }
            var line = L.polyline(latlng, {});
        }
        var car_icon = L.icon({
            iconUrl: "{{ asset('/images/admindriveractive3535.png') }}",
            iconSize: [35, 35],
            shadowSize: [50, 64],
            iconAnchor: [15, 20],
            shadowAnchor: [4, 62],
            popupAnchor: [0, 0],


        });
        $("#speed").html((speed_address_time_course[0][0]).toFixed(2) + " kph");
        $("#lastUpdate").html(speed_address_time_course[0][2]);
        $("#address").html(speed_address_time_course[0][1] == null ? "N/A" :
            speed_address_time_course[0][1]);

        animatedMarker = L.AnimatedMarker = L.Marker.extend({
            options: {
                // meters
                distance: $("#play-speed").children('option:selected').val(),
                // ms
                interval: 100,
                // rotationAngle: 45,
                // rotationAngle: 30,
                draggable: false,
                // animate on add?
                autoStart: false
                    // callback onend
                    ,
                onEnd: function() {
                    $(".track-pause").hide();
                    $(".track-play").hide();
                    $(".track-replay").show();
                    this._i = 0;
                    // leaflet.removeLayer(this);
                },
                clickable: false
            },

            initialize: function(latlngs, options) {
                this.setLine(latlngs);
                L.Marker.prototype.initialize.call(this, latlngs[0], options);
            },

            // Breaks the line up into tiny chunks (see options) ONLY if CSS3 animations
            // are not supported.
            _chunk: function(latlngs) {
                var i,
                    len = latlngs.length,
                    chunkedLatLngs = [];

                for (i = 1; i < len; i++) {
                    // console.log('Next Option ' + i);
                    var cur = latlngs[i - 1],
                        next = latlngs[i],
                        dist = cur.distanceTo(next),
                        factor = this.options.distance / dist,
                        dLat = factor * (next.lat - cur.lat),
                        dLng = factor * (next.lng - cur.lng);

                    if (dist > this.options.distance) {
                        while (dist > this.options.distance) {
                            cur = new L.LatLng(cur.lat + dLat, cur.lng + dLng);
                            dist = cur.distanceTo(next);
                            chunkedLatLngs.push(cur);
                        }
                    } else {
                        chunkedLatLngs.push(cur);
                    }

                }
                chunkedLatLngs.push(latlngs[len - 1]);
                return chunkedLatLngs;
            },

            onAdd: function(map) {
                this.i = 0;

                L.Marker.prototype.onAdd.call(this, map);
                var that = this;
                $("body").on("click", ".track-play", function() {
                    that.start();
                    $(".track-pause").show();
                    $(".track-play").hide();
                    // console.log('Has started');
                });
                $("body").on("click", ".track-pause", function() {
                    that.stop();
                    $(".track-pause").hide();
                    $(".track-play").show();
                    // console.log('Has stoped');
                });
                // Start animating when added to the map
                if (this.options.autoStart) {
                    this.start();
                }
            },

            animate: function() {
                var getDistance = $("#play-speed").children('option:selected').val();
                this.options.distance = getDistance;
                var self = this,
                    len = this._latlngs.length,
                    speed = this.options.interval;

                // Normalize the transition speed from vertex to vertex
                if (this._i < len && this._i > 0) {
                    speed = this._latlngs[this._i - 1].distanceTo(this._latlngs[this._i]) / this.options
                        .distance * this.options.interval;
                }

                // Only if CSS3 transitions are supported
                if (L.DomUtil.TRANSITION) {
                    if (this._icon) {
                        this._icon.style[L.DomUtil.TRANSITION] = ('all ' + speed + 'ms linear');
                    }
                    if (this._shadow) {
                        this._shadow.style[L.DomUtil.TRANSITION] = 'all ' + speed + 'ms linear';
                    }
                }

                // Move to the next vertex
                this.setLatLng(this._latlngs[this._i]);
                this._i++;

                // Queue up the animation to the next next vertex
                this._tid = setTimeout(function() {
                    if (self._i === len) {
                        self.options.onEnd.apply(self, Array.prototype.slice.call(arguments));
                    } else {
                        self.animate();
                    }
                }, speed);
                var zoom;
                if (this.options.distance < 60)
                    zoom = 17;
                else if (this.options.distance > 60 && this.options.distance < 260)
                    zoom = 16;
                else if (this.options.distance > 260 && this.options.distance < 200)
                    zoom = 15;
                else if (this.options.distance > 200 && this.options.distance < 400)
                    zoom = 14;
                else
                    zoom = 13;
                $("#speed").html((speed_address_time_course[this._i][0]).toFixed(2) + " kph");
                $("#lastUpdate").html(speed_address_time_course[this._i][2]);
                $("#address").html(speed_address_time_course[this._i][1] == null ? "N/A" :
                    speed_address_time_course[this._i][1]);
                if (this._i > 1) {
                    polyline = L.polyline([
                        [latlng[this._i - 2][0], latlng[this._i - 2][1]],
                        [latlng[this._i - 1][0], latlng[this._i - 1][1]]
                    ], {
                        color: 'blue'
                    });
                    leaflet.addLayer(polyline);
                    leaflet.panTo([latlng[this._i - 1][0], latlng[this._i - 1][1]], {
                        duration: 0.5, // Panning duration in seconds
                        easeLinearity: 0.5, // Smoothness of the panning
                        zoom: 10
                    });
                }
            },
            start: function() {
                this.animate();
            },
            stop: function() {
                if (this._tid) {
                    clearTimeout(this._tid);
                }
            },
            setLine: function(latlngs) {
                if (L.DomUtil.TRANSITION) {
                    // No need to to check up the line if we can animate using CSS3
                    this._latlngs = latlngs;
                } else {
                    // Chunk up the lines into options.distance bits
                    this._latlngs = this._chunk(latlngs);
                    this.options.distance = 5;
                    this.options.interval = 100;
                }
                this._i = 0;
            }
        });
        L.animatedMarker = function(latlngs, options) {
            return new L.AnimatedMarker(latlngs, options);
        };
        animatedMarker = L.animatedMarker(line.getLatLngs(), {});
        leaflet.addLayer(animatedMarker);
    }
</script>
@include('admin.includes.footer')

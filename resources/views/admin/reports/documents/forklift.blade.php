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
                        <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            {{ __('messages.operational') }}
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item " href="{{ url('admin/operational/control') }}">
                                {{ __('messages.control') }}</a>
                            <a class="dropdown-item" href="{{ url('admin/operational/maintainence') }}">
                                {{ __('messages.maintainance') }}</a>
                            <a class="dropdown-item"
                                href="{{ url('admin/operational/productivity') }}">{{ __('messages.productivity') }}</a>
                            {{-- <div class="dropdown-divider"></div> --}}
                            <a class="dropdown-item "
                                href="{{ url('admin/operational/security') }}">{{ __('messages.security') }}</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link h-100 dropdown-toggle active bg-primary text-white" data-toggle="dropdown"
                            href="#" role="button" aria-haspopup="true" aria-expanded="false">
                            {{ __('messages.documents') }}

                        </a>
                        <span class=" position-absolute text-muted my-1" style="top:90%; "><svg
                                xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="#000000" stroke-width="0" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M5 12h13M12 5l7 7-7 7" />
                            </svg>{{ __('messages.forklifts') }}</span>
                        <div class="dropdown-menu">
                            <a class="dropdown-item active"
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
                            <option value="10" {{ request()->input('perPage') == 1 ? 'selected' : '' }}>10</option>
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
                                    href="{{ $forklift->previousPageUrl() . "&from=$from&to=$to&perPage=" . request()->input('perPage') }}"
                                    rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                            </li>
                        @endif
    
                        {{-- Pagination Elements --}}
                        @foreach ($forklift->getUrlRange(1, $forklift->lastPage()) as $page => $url)
                            @if ($page == $forklift->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link"
                                        href="{{ $url . "&from=$from&to=$to&perPage=" . request()->input('perPage') }}">
                                        {{ $page }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
    
                        {{-- Next Page Link --}}
                        @if ($forklift->hasMorePages())
                            <li class="page-item">
                                <a class="page-link"
                                    href="{{ $forklift->nextPageUrl() . "&from=$from&to=$to&perPage=" . request()->input('perPage') }}"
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
                <form action="{{ url('admin/documents/forklifts') }}" method="GET">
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
                            <button type="submit" class="btn btn-sm btn-primary">{{ __('messages.search') }}</button>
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
                        <div id="kt_card_widget_13_chart" class="row p-6 mb-3">
                            <div class="col-lg-6 three-tabs spanflx p-0 ">
                                <p class="fw-600">{!! __('messages.status_of_assets') !!}</p>
                                <span class="text-muted">

                                    <span id="fork_status">
                                        {{ __('messages.owned') }}</span>
                                </span>
                            </div>
                            <div class="col-lg-6 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.state_of_vehicle') }} </p>
                                <span class="text-muted">
                                    <span id="fork_state">
                                        {{ __('messages.active') }} </span>
                                </span>
                            </div>
                        </div>
                        <div id="kt_card_widget_13_chart" class="row p-6">
                            <div class="col-lg-6 three-tabs spanflx  p-0">
                                <p class="fw-600">{!! __('messages.gas_certificate') !!}</p> <span class="text-muted"
                                    id="fork_gas_certificate">
                                    <svg width="50" height="50">
                                        <circle cx="26" cy="26" r="22" stroke="#6f8e84"
                                            stroke-width="4" fill="#6f8e84" />
                                        <text fill="#ffffff"
                                            font-size="9
                                             "
                                            font-family="Verdana" x="5" y="32">{{ __('messages.current') }}</text>
                                    </svg></span>
                            </div>
                            <div class="col-lg-6 three-tabs spanflx  p-0">
                                <p class="fw-600">{!! __('messages.ability_certificate') !!}</p> <span class="text-muted"
                                    id="fork_ability_certificate">
                                    <svg width="50" height="50">
                                        <circle cx="26" cy="26" r="22" stroke="#d70504"
                                            stroke-width="4" fill="#d70504" />
                                        <text fill="#ffffff"
                                            font-size="9
                                             "
                                            font-family="Verdana" x="5" y="32">{{ __('messages.expired') }}</text>
                                    </svg></span>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <div class="col-lg-8 mb-5">
                <div class="card">
                    <div class="card-content">
                        <!-- table responsive -->
                        <div class="table-responsive scroll-inner p-5">
                            <table id="forklift_table" class="table mb-0">
                                <thead>
                                    <tr>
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
                                                </svg> <span style="color:white">ID
                                                    {{ __('messages.forklifts') }}</span></div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="17" height="27" viewBox="0 0 17 27"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_52_1647" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="17"
                                                        height="27">
                                                        <path d="M0 0H16.9661V27H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_52_1647)">
                                                        <path
                                                            d="M10.2453 15.2786C12.1364 15.2235 13.7135 16.7097 13.7688 18.6033C13.7688 18.6344 13.7688 18.6656 13.7688 18.6992C13.7856 20.5905 12.2659 22.1365 10.3748 22.1533C8.48348 22.1676 6.93764 20.6481 6.92315 18.7568C6.92315 18.7375 6.92315 18.7185 6.92315 18.6992C6.92315 16.8487 8.39484 15.3314 10.2453 15.2786ZM11.5996 0.534541L16.3958 4.8061H11.5996V0.534541ZM1.07716 0.529777H11.0673V5.33816H16.3958V19.8617C16.3958 20.1566 16.1584 20.3939 15.8637 20.3939H13.9198C14.857 18.421 14.0157 16.06 12.0405 15.1252C10.0656 14.1905 7.70704 15.0318 6.77217 17.0069C6.26393 18.0808 6.26393 19.3224 6.77217 20.3939H1.07716C0.78473 20.3939 0.547387 20.1566 0.547387 19.8617V1.06204C0.544901 0.769399 0.78473 0.529777 1.07716 0.529777ZM1.07716 0C0.492296 0 0.0153313 0.476965 0.0153313 1.06432V19.8617C0.0153313 20.449 0.492296 20.926 1.07716 20.926H7.07661C7.31872 21.2833 7.61819 21.5972 7.96344 21.8584L6.79847 25.3055L8.347 24.3323L8.98696 26.0461L10.1349 22.6518C10.3532 22.6638 10.5688 22.6566 10.7846 22.6328L12.5751 27L13.1096 25.2502L14.7155 26.1227L12.9083 21.7147C13.179 21.4846 13.4188 21.2209 13.6176 20.926H15.866C16.4533 20.926 16.9303 20.4513 16.9303 19.8617V4.57124L11.7984 0H1.07716Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M10.2979 17.2393C11.1034 17.2177 11.7769 17.8529 11.8009 18.6583C11.8009 18.6728 11.8009 18.6871 11.8009 18.6991C11.8129 19.5069 11.1705 20.1733 10.365 20.1876C9.55732 20.2021 8.89334 19.5597 8.87905 18.752C8.87905 18.7352 8.87905 18.7184 8.87905 18.6991C8.87905 17.9105 9.50699 17.2633 10.2979 17.2393ZM10.2979 16.7C9.21228 16.7265 8.34927 17.6158 8.35403 18.6991C8.33974 19.8018 9.22181 20.7031 10.322 20.7174C11.4246 20.7294 12.3257 19.8473 12.3402 18.747C12.3402 18.7302 12.3402 18.7159 12.3402 18.6991C12.3425 17.599 11.4557 16.7024 10.3532 16.7C10.3362 16.7 10.3147 16.7 10.2979 16.7Z"
                                                        fill="white" />
                                                    <path
                                                        d="M3.5148 12.7113H13.0951C13.2654 12.7113 13.402 12.5749 13.402 12.4046C13.402 12.2344 13.2654 12.0979 13.0951 12.0979H3.5148C3.34456 12.0979 3.20787 12.2344 3.20787 12.4046C3.20787 12.5749 3.34456 12.7113 3.5148 12.7113Z"
                                                        fill="white" />
                                                    <path
                                                        d="M3.51481 10.5398H13.0951C13.2654 10.5398 13.402 10.4006 13.402 10.2306C13.3996 10.0626 13.2631 9.92615 13.0951 9.92615H3.51481C3.34457 9.92615 3.20788 10.0651 3.21036 10.2329C3.21036 10.4031 3.34705 10.5398 3.51481 10.5398Z"
                                                        fill="white" />
                                                    <path
                                                        d="M3.5148 8.36817H13.0951C13.2654 8.36817 13.402 8.229 13.402 8.06124C13.402 7.891 13.2654 7.75452 13.0951 7.75452H3.5148C3.34456 7.75452 3.20787 7.891 3.20787 8.06124C3.20787 8.229 3.34456 8.36817 3.5148 8.36817Z"
                                                        fill="white" />
                                                </svg>



                                                <span style="color:white">{{ __('messages.certification') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="17" height="27" viewBox="0 0 17 27"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_52_1647" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="17"
                                                        height="27">
                                                        <path d="M0 0H16.9661V27H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_52_1647)">
                                                        <path
                                                            d="M10.2453 15.2786C12.1364 15.2235 13.7135 16.7097 13.7688 18.6033C13.7688 18.6344 13.7688 18.6656 13.7688 18.6992C13.7856 20.5905 12.2659 22.1365 10.3748 22.1533C8.48348 22.1676 6.93764 20.6481 6.92315 18.7568C6.92315 18.7375 6.92315 18.7185 6.92315 18.6992C6.92315 16.8487 8.39484 15.3314 10.2453 15.2786ZM11.5996 0.534541L16.3958 4.8061H11.5996V0.534541ZM1.07716 0.529777H11.0673V5.33816H16.3958V19.8617C16.3958 20.1566 16.1584 20.3939 15.8637 20.3939H13.9198C14.857 18.421 14.0157 16.06 12.0405 15.1252C10.0656 14.1905 7.70704 15.0318 6.77217 17.0069C6.26393 18.0808 6.26393 19.3224 6.77217 20.3939H1.07716C0.78473 20.3939 0.547387 20.1566 0.547387 19.8617V1.06204C0.544901 0.769399 0.78473 0.529777 1.07716 0.529777ZM1.07716 0C0.492296 0 0.0153313 0.476965 0.0153313 1.06432V19.8617C0.0153313 20.449 0.492296 20.926 1.07716 20.926H7.07661C7.31872 21.2833 7.61819 21.5972 7.96344 21.8584L6.79847 25.3055L8.347 24.3323L8.98696 26.0461L10.1349 22.6518C10.3532 22.6638 10.5688 22.6566 10.7846 22.6328L12.5751 27L13.1096 25.2502L14.7155 26.1227L12.9083 21.7147C13.179 21.4846 13.4188 21.2209 13.6176 20.926H15.866C16.4533 20.926 16.9303 20.4513 16.9303 19.8617V4.57124L11.7984 0H1.07716Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M10.2979 17.2393C11.1034 17.2177 11.7769 17.8529 11.8009 18.6583C11.8009 18.6728 11.8009 18.6871 11.8009 18.6991C11.8129 19.5069 11.1705 20.1733 10.365 20.1876C9.55732 20.2021 8.89334 19.5597 8.87905 18.752C8.87905 18.7352 8.87905 18.7184 8.87905 18.6991C8.87905 17.9105 9.50699 17.2633 10.2979 17.2393ZM10.2979 16.7C9.21228 16.7265 8.34927 17.6158 8.35403 18.6991C8.33974 19.8018 9.22181 20.7031 10.322 20.7174C11.4246 20.7294 12.3257 19.8473 12.3402 18.747C12.3402 18.7302 12.3402 18.7159 12.3402 18.6991C12.3425 17.599 11.4557 16.7024 10.3532 16.7C10.3362 16.7 10.3147 16.7 10.2979 16.7Z"
                                                        fill="white" />
                                                    <path
                                                        d="M3.5148 12.7113H13.0951C13.2654 12.7113 13.402 12.5749 13.402 12.4046C13.402 12.2344 13.2654 12.0979 13.0951 12.0979H3.5148C3.34456 12.0979 3.20787 12.2344 3.20787 12.4046C3.20787 12.5749 3.34456 12.7113 3.5148 12.7113Z"
                                                        fill="white" />
                                                    <path
                                                        d="M3.51481 10.5398H13.0951C13.2654 10.5398 13.402 10.4006 13.402 10.2306C13.3996 10.0626 13.2631 9.92615 13.0951 9.92615H3.51481C3.34457 9.92615 3.20788 10.0651 3.21036 10.2329C3.21036 10.4031 3.34705 10.5398 3.51481 10.5398Z"
                                                        fill="white" />
                                                    <path
                                                        d="M3.5148 8.36817H13.0951C13.2654 8.36817 13.402 8.229 13.402 8.06124C13.402 7.891 13.2654 7.75452 13.0951 7.75452H3.5148C3.34456 7.75452 3.20787 7.891 3.20787 8.06124C3.20787 8.229 3.34456 8.36817 3.5148 8.36817Z"
                                                        fill="white" />
                                                </svg>

                                                <span
                                                    style="color:white">{{ __('messages.certification') }}&nbsp;{{ __('messages.status') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="22" height="24" viewBox="0 0 22 24"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M1.00809 1.14365H3.33307V0.580714C3.33307 0.260777 3.59597 0 3.91643 0C4.23478 0 4.49768 0.260777 4.49768 0.580714V1.14365H10.4186V0.580714C10.4186 0.260777 10.6815 0 10.9999 0C11.3203 0 11.5832 0.260777 11.5832 0.580714V1.14365H17.5042V0.580714C17.5042 0.260777 17.7652 0 18.0854 0C18.4059 0 18.6667 0.260777 18.6667 0.580714V1.14365H20.9916C21.2705 1.14365 21.5214 1.2564 21.7053 1.44024C21.8873 1.62197 22 1.87478 22 2.15121V22.1719L21.9979 22.1857V22.1974L21.996 22.2112V22.2231L21.9939 22.235L21.992 22.2488L21.9902 22.2608V22.2746L21.9881 22.2862L21.9841 22.2982L21.9822 22.3101L21.9801 22.3239L21.9782 22.3359L21.9743 22.3475L21.9721 22.3595L21.9684 22.3714L21.9663 22.3831L21.9584 22.407L21.9544 22.4186L21.9507 22.4306L21.9485 22.4425L21.9427 22.4542L21.9347 22.4781L21.9308 22.4897L21.9268 22.5017L21.9209 22.5115L21.917 22.5234L21.9109 22.5354L21.9072 22.5452L21.901 22.5571L21.8952 22.5669L21.8894 22.5789L21.8854 22.5887L21.8793 22.6003L21.8735 22.6104L21.8676 22.6221L21.8597 22.6322L21.8536 22.642L21.8477 22.6539L21.8419 22.6638L21.8339 22.6736L21.8281 22.6834L21.822 22.6932L21.814 22.7033L21.8063 22.7131L21.8002 22.7229L21.7923 22.7327L21.7846 22.7428L21.7766 22.7526L21.7705 22.7606L21.7628 22.7704L21.7549 22.7802L21.7469 22.7882L21.739 22.798L21.7291 22.8059L21.7212 22.8158L21.7132 22.8237L21.7053 22.8335L21.6954 22.8415L21.6875 22.8495L21.6777 22.8574L21.6697 22.8651L21.6599 22.8752L21.6519 22.8829L21.6323 22.8988L21.6244 22.9046L21.6145 22.9126L21.6045 22.9205L21.5946 22.9285L21.5848 22.9343L21.575 22.9423L21.5649 22.9481V22.9503L21.5453 22.9619L21.5355 22.9699L21.5254 22.9757L21.5137 22.9818L21.5036 22.9877L21.4938 22.9956L21.4819 23.0015L21.4721 23.0076L21.4623 23.0134L21.4503 23.0174L21.4405 23.0232L21.4286 23.0291L21.4166 23.0352L21.4068 23.0391L21.3949 23.045L21.3832 23.0489L21.3731 23.0548L21.3615 23.0588L21.3376 23.0667L21.3259 23.0707L21.302 23.0787L21.2922 23.0826L21.2803 23.0864L21.2665 23.0903L21.2545 23.0943L21.2429 23.0964L21.2309 23.1004L21.219 23.1023L21.2071 23.1063L21.1954 23.1081L21.1816 23.1102L21.1697 23.1121L21.1577 23.1142L21.1458 23.1161L21.132 23.1182L21.1203 23.12L21.1084 23.1219L21.0946 23.124H21.0826L21.0688 23.1259H21.0569L21.0431 23.128H0.956891L0.944953 23.1259H0.931158L0.91922 23.124H0.905425L0.893487 23.1219L0.881549 23.12L0.867754 23.1182L0.856082 23.1161L0.844144 23.1142L0.830349 23.1121L0.818411 23.1102L0.806473 23.1081L0.7948 23.1063L0.78074 23.1023L0.769068 23.1004L0.75713 23.0964L0.745192 23.0943L0.733519 23.0903L0.721581 23.0864L0.709643 23.0826L0.697705 23.0787L0.686033 23.0747L0.662157 23.0667L0.650484 23.0627L0.640403 23.0588L0.628731 23.0548L0.616793 23.0489L0.604855 23.045L0.595039 23.0391L0.583101 23.0352L0.571163 23.0291L0.561348 23.0232L0.54941 23.0174L0.539594 23.0134L0.527921 23.0076L0.517841 23.0015L0.508025 22.9956L0.496087 22.9877L0.486271 22.9818L0.476456 22.9757L0.466375 22.9699L0.456559 22.9619L0.444887 22.9561L0.434806 22.9503V22.9481L0.42499 22.9423L0.415174 22.9343L0.405094 22.9285L0.3974 22.9205L0.387319 22.9126L0.377504 22.9046L0.367688 22.8988L0.357872 22.8908L0.349914 22.8829L0.340098 22.8752L0.33214 22.8651L0.322059 22.8574L0.314365 22.8495L0.304284 22.8415L0.296591 22.8335L0.288632 22.8237L0.278817 22.8158L0.270858 22.8059L0.2629 22.798L0.254941 22.7882L0.246982 22.7802L0.239024 22.7704L0.23133 22.7606L0.223372 22.7526L0.215413 22.7428L0.207455 22.7327L0.201618 22.7229L0.185701 22.7033L0.179865 22.6932L0.171906 22.6834L0.16607 22.6736L0.159968 22.6638L0.152275 22.6539L0.146173 22.642L0.140337 22.6322L0.134501 22.6221L0.128399 22.6104L0.122563 22.6003L0.116461 22.5887L0.110625 22.5789L0.104788 22.5669L0.0986868 22.5571L0.0947075 22.5452L0.0888712 22.5354L0.0848919 22.5234L0.0790556 22.5115L0.0750763 22.5017L0.071097 22.4897L0.0652606 22.4781L0.057302 22.4542L0.0533227 22.4425L0.0453641 22.4186L0.0413848 22.407L0.0374055 22.395L0.0355485 22.3831L0.0315692 22.3714L0.0297122 22.3595L0.0257329 22.3475L0.0236106 22.3359L0.0196313 22.3239L0.0177742 22.3101L0.0156519 22.2982L0.0137949 22.2862L0.0116726 22.2746L0.00981563 22.2608L0.00795862 22.2488L0.00583632 22.235V22.2231L0.00397931 22.2112L0.00185701 22.1974V22.1719L0 22.16V2.11381L0.00185701 2.10001V2.07428H0.00397931V2.06234L0.00583632 2.04855V2.03661L0.00795862 2.02494L0.00981563 2.01114L0.0116726 1.9992L0.0137949 1.98727L0.0156519 1.97347L0.0177742 1.9618L0.0196313 1.94986L0.0236106 1.93792L0.0257329 1.92413L0.0297122 1.91219L0.0315692 1.90052L0.0355485 1.88858L0.0374055 1.87664L0.0413848 1.86497L0.0493434 1.84109L0.0533227 1.82942L0.0612813 1.80554L0.0652606 1.79387L0.071097 1.78379L0.0750763 1.77212L0.0790556 1.76018L0.0848919 1.74824L0.0888712 1.73843L0.0947075 1.72649L0.0986868 1.71482H0.100809L0.104788 1.70474L0.110625 1.69306L0.116461 1.68298L0.122563 1.67131L0.128399 1.66149L0.134501 1.65141L0.140337 1.63974L0.146173 1.62966L0.152275 1.61984L0.159968 1.61003L0.16607 1.59809L0.171906 1.58827L0.179865 1.57846L0.185701 1.56864L0.19366 1.55856L0.201618 1.54875L0.207455 1.53893L0.215413 1.53097L0.23133 1.51134L0.239024 1.50126L0.246982 1.49357L0.254941 1.48349L0.2629 1.47579L0.270858 1.46571L0.278817 1.45802L0.288632 1.44794L0.296591 1.44024L0.304284 1.43016L0.314365 1.4222L0.322059 1.41451L0.33214 1.40655L0.340098 1.39859L0.349914 1.39064L0.357872 1.38294L0.387319 1.35907L0.3974 1.35111L0.405094 1.34527L0.415174 1.33731L0.42499 1.32935L0.434806 1.32352L0.444887 1.31556L0.456559 1.30972L0.466375 1.30389L0.476456 1.29593L0.486271 1.29009L0.496087 1.28399L0.508025 1.27815L0.517841 1.27232L0.527921 1.26622L0.539594 1.26038L0.54941 1.25454L0.561348 1.24844L0.571163 1.24261L0.583101 1.23863L0.595039 1.23279L0.604855 1.22881L0.616793 1.22271L0.628731 1.21873L0.640403 1.21502L0.650484 1.20891L0.662157 1.20493L0.674095 1.20096L0.686033 1.19724L0.697705 1.19326L0.733519 1.18132L0.745192 1.17947L0.75713 1.17549L0.769068 1.17337L0.78074 1.16939L0.7948 1.16753L0.806473 1.16355L0.818411 1.16143L0.830349 1.15957L0.844144 1.15771L0.856082 1.15559L0.867754 1.15373L0.881549 1.15161L0.893487 1.14975H0.905425L0.91922 1.14763L0.931158 1.14578H0.956891L0.970686 1.14365H1.00809ZM2.4494 16.9129H3.50126C3.81563 16.9129 4.07242 17.1697 4.07242 17.4819V18.5327C4.07242 18.8468 3.81563 19.1036 3.50126 19.1036H2.4494C2.13715 19.1036 1.88009 18.8468 1.88009 18.5327V17.4819C1.88009 17.1697 2.13715 16.9129 2.4494 16.9129ZM2.4494 12.9025H3.50126C3.81563 12.9025 4.07242 13.1593 4.07242 13.4734V14.5224C4.07242 14.8365 3.81563 15.0933 3.50126 15.0933H2.4494C2.13715 15.0933 1.88009 14.8365 1.88009 14.5224V13.4734C1.88009 13.1593 2.13715 12.9025 2.4494 12.9025ZM6.46266 16.9129H7.5124C7.82677 16.9129 8.08383 17.1697 8.08383 17.4819V18.5327C8.08383 18.8468 7.82677 19.1036 7.5124 19.1036H6.46266C6.1483 19.1036 5.8915 18.8468 5.8915 18.5327V17.4819C5.8915 17.1697 6.1483 16.9129 6.46266 16.9129ZM6.46266 12.9025H7.5124C7.82677 12.9025 8.08383 13.1593 8.08383 13.4734V14.5224C8.08383 14.8365 7.82677 15.0933 7.5124 15.0933H6.46266C6.1483 15.0933 5.8915 14.8365 5.8915 14.5224V13.4734C5.8915 13.1593 6.1483 12.9025 6.46266 12.9025ZM10.4759 16.9129H11.5259C11.84 16.9129 12.0971 17.1697 12.0971 17.4819V18.5327C12.0971 18.8468 11.84 19.1036 11.5259 19.1036H10.4759C10.1616 19.1036 9.90476 18.8468 9.90476 18.5327V17.4819C9.90476 17.1697 10.1616 16.9129 10.4759 16.9129ZM10.4759 12.9025H11.5259C11.84 12.9025 12.0971 13.1593 12.0971 13.4734V14.5224C12.0971 14.8365 11.84 15.0933 11.5259 15.0933H10.4759C10.1616 15.0933 9.90476 14.8365 9.90476 14.5224V13.4734C9.90476 13.1593 10.1616 12.9025 10.4759 12.9025ZM14.4873 16.9129H15.5371C15.8514 16.9129 16.1085 17.1697 16.1085 17.4819V18.5327C16.1085 18.8468 15.8514 19.1036 15.5371 19.1036H14.4873C14.173 19.1036 13.9159 18.8468 13.9159 18.5327V17.4819C13.9159 17.1697 14.173 16.9129 14.4873 16.9129ZM14.4873 12.9025H15.5371C15.8514 12.9025 16.1085 13.1593 16.1085 13.4734V14.5224C16.1085 14.8365 15.8514 15.0933 15.5371 15.0933H14.4873C14.173 15.0933 13.9159 14.8365 13.9159 14.5224V13.4734C13.9159 13.1593 14.173 12.9025 14.4873 12.9025ZM6.46266 8.89402H7.5124C7.82677 8.89402 8.08383 9.15082 8.08383 9.46279V10.5139C8.08383 10.8261 7.82677 11.0829 7.5124 11.0829H6.46266C6.1483 11.0829 5.8915 10.8261 5.8915 10.5139V9.46279C5.8915 9.15082 6.1483 8.89402 6.46266 8.89402ZM10.4759 8.89402H11.5259C11.84 8.89402 12.0971 9.15082 12.0971 9.46279V10.5139C12.0971 10.8261 11.84 11.0829 11.5259 11.0829H10.4759C10.1616 11.0829 9.90476 10.8261 9.90476 10.5139V9.46279C9.90476 9.15082 10.1616 8.89402 10.4759 8.89402ZM14.4873 8.89402H15.5371C15.8514 8.89402 16.1085 9.15082 16.1085 9.46279V10.5139C16.1085 10.8261 15.8514 11.0829 15.5371 11.0829H14.4873C14.173 11.0829 13.9159 10.8261 13.9159 10.5139V9.46279C13.9159 9.15082 14.173 8.89402 14.4873 8.89402ZM18.5006 8.89402H19.5503C19.8647 8.89402 20.1218 9.15082 20.1218 9.46279V10.5139C20.1218 10.8261 19.8647 11.0829 19.5503 11.0829H18.5006C18.1862 11.0829 17.9294 10.8261 17.9294 10.5139V9.46279C17.9294 9.15082 18.1862 8.89402 18.5006 8.89402ZM17.9294 14.5224V13.4734C17.9294 13.1593 18.1862 12.9025 18.5006 12.9025H19.5503C19.8647 12.9025 20.1218 13.1593 20.1218 13.4734V14.5224C20.1218 14.8365 19.8647 15.0933 19.5503 15.0933H18.5006C18.1862 15.0933 17.9294 14.8365 17.9294 14.5224ZM4.49768 1.53893V3.59942C4.66561 3.75541 4.77252 3.97878 4.77252 4.22762C4.77252 4.69983 4.38891 5.08317 3.91643 5.08317C3.44184 5.08317 3.05823 4.69983 3.05823 4.22762C3.05823 3.97878 3.16514 3.75541 3.33307 3.59942V1.53893H0.992439L0.984481 1.54079H0.962727L0.954769 1.54291H0.939117L0.931158 1.54477H0.923199L0.915241 1.54689L0.909404 1.54875H0.901446L0.893487 1.55087L0.885529 1.55273H0.877835L0.871734 1.55458L0.863775 1.55671L0.856082 1.55856L0.848123 1.56068L0.842022 1.56254L0.834328 1.56466L0.828227 1.56652L0.820268 1.56864L0.812575 1.57236L0.806473 1.57448L0.798514 1.57634L0.792678 1.58032L0.784719 1.58244L0.778883 1.5843L0.770925 1.58827L0.765088 1.59013L0.75713 1.59411L0.751293 1.59623L0.743335 1.60021L0.737233 1.60419L0.731397 1.60605L0.723438 1.61003L0.711765 1.61799L0.703807 1.62197L0.697705 1.62382L0.686033 1.63178L0.679931 1.63576L0.674095 1.63974L0.666136 1.64372L0.6603 1.64956L0.654198 1.65354L0.642526 1.66149L0.636424 1.66521L0.630588 1.67131L0.624751 1.67529L0.620772 1.67927L0.61467 1.6851L0.608834 1.68908L0.602998 1.69492L0.596896 1.6989L0.592917 1.70474L0.587081 1.70871L0.581244 1.71482L0.575143 1.7188L0.571163 1.72463L0.555511 1.74028L0.551532 1.74639L0.545696 1.75222L0.541716 1.75806L0.531636 1.76814L0.527656 1.77398L0.52182 1.77981L0.517841 1.78591L0.509882 1.79759L0.506168 1.80369L0.502189 1.80952L0.496087 1.81748L0.492108 1.82332L0.488128 1.82942L0.484414 1.83526L0.480435 1.84109L0.478313 1.84719L0.474333 1.85489L0.470354 1.86099L0.466375 1.86683L0.462661 1.87478L0.460539 1.88062L0.456559 1.88672L0.45258 1.89442L0.450723 1.90052L0.446744 1.90821L0.444621 1.91431L0.440907 1.92227L0.438785 1.92811L0.436928 1.93607L0.432949 1.9419L0.430826 1.94986L0.428969 1.9557L0.426847 1.96366L0.423133 1.96949L0.421011 1.97745L0.419154 1.98541L0.417031 1.99125L0.415174 1.9992L0.413052 2.00716L0.411195 2.01512L0.409073 2.02096V2.02892L0.407216 2.03661L0.405094 2.04457V2.05253L0.403237 2.05836L0.401379 2.06632V2.07428L0.399257 2.08224V2.09789L0.3974 2.10585V2.1276L0.395278 2.13556V7.61958H21.6045V2.15121C21.6045 1.98329 21.5355 1.83128 21.4246 1.7188C21.314 1.60817 21.1598 1.53893 20.9916 1.53893H18.6667V3.59942C18.8367 3.75541 18.9415 3.97878 18.9415 4.22762C18.9415 4.69983 18.5579 5.08317 18.0854 5.08317C17.6111 5.08317 17.2293 4.69983 17.2293 4.22762C17.2293 3.97878 17.3341 3.75541 17.5042 3.59942V1.53893H11.5832V3.59942C11.7512 3.75541 11.8581 3.97878 11.8581 4.22762C11.8581 4.69983 11.4723 5.08317 10.9999 5.08317C10.5274 5.08317 10.1438 4.69983 10.1438 4.22762C10.1438 3.97878 10.2486 3.75541 10.4186 3.59942V1.53893H4.49768ZM0.395278 19.9729H21.6045V8.01671H0.395278V19.9729ZM21.6045 20.368H0.395278V22.1361L0.3974 22.1441V22.1679L0.399257 22.1756V22.1897L0.401379 22.1974V22.2053L0.405094 22.2213V22.2289L0.407216 22.235L0.409073 22.243V22.2507L0.411195 22.2587L0.413052 22.2648L0.415174 22.2725L0.417031 22.2804L0.419154 22.2884L0.421011 22.2942L0.423133 22.3022L0.426847 22.3101L0.428969 22.316L0.430826 22.3239L0.432949 22.3298L0.436928 22.3377L0.438785 22.3435L0.440907 22.3515L0.444621 22.3576L0.446744 22.3653L0.450723 22.3714L0.45258 22.3791L0.456559 22.3852L0.460539 22.391L0.462661 22.399L0.466375 22.4048L0.470354 22.4109L0.474333 22.4186L0.478313 22.4247L0.480435 22.4306L0.484414 22.4364L0.488128 22.4444L0.492108 22.4505L0.496087 22.4563L0.502189 22.4621L0.506168 22.4682L0.509882 22.4741L0.513861 22.4799L0.517841 22.486L0.52182 22.4918L0.527656 22.4977L0.531636 22.5038L0.535615 22.5096L0.541716 22.5155L0.545696 22.5216L0.551532 22.5253L0.555511 22.5314L0.561348 22.5372L0.565327 22.5433L0.571163 22.547L0.575143 22.5531L0.581244 22.559L0.587081 22.5629L0.602998 22.5789L0.608834 22.5826L0.61467 22.5887L0.620772 22.5927L0.630588 22.6025L0.636424 22.6064L0.642526 22.6104L0.648362 22.6144L0.654198 22.6202L0.6603 22.6242L0.666136 22.6282L0.674095 22.6322L0.679931 22.6359L0.686033 22.6399L0.697705 22.6478L0.703807 22.6518L0.711765 22.6558L0.717602 22.6576L0.723438 22.6616L0.731397 22.6656L0.737233 22.6696L0.743335 22.6714L0.751293 22.6754L0.75713 22.6794L0.765088 22.6815L0.770925 22.6855L0.778883 22.6874L0.784719 22.6895L0.792678 22.6932L0.798514 22.6953L0.806473 22.6972L0.812575 22.7012L0.820268 22.7033L0.828227 22.7051L0.834328 22.7073L0.842022 22.7091L0.848123 22.711L0.856082 22.7131L0.863775 22.715L0.871734 22.7171L0.877835 22.7189L0.885529 22.7211H0.893487L0.901446 22.7229L0.909404 22.725H0.915241L0.931158 22.7287H0.94681L0.954769 22.7309H0.970686L0.976522 22.7327H21.0232L21.0312 22.7309H21.0471L21.055 22.7287H21.0688L21.0768 22.7269L21.0845 22.725H21.0925L21.1004 22.7229L21.1084 22.7211H21.1142L21.1222 22.7189L21.1301 22.7171L21.1381 22.715L21.1439 22.7131L21.1519 22.711L21.1598 22.7091L21.1657 22.7073L21.1736 22.7051L21.1816 22.7033L21.1874 22.7012L21.1954 22.6972L21.2012 22.6953L21.2092 22.6932L21.215 22.6895L21.223 22.6874L21.2288 22.6855L21.2368 22.6815L21.2429 22.6794L21.2506 22.6754L21.2567 22.6714L21.2625 22.6696L21.2705 22.6656L21.2763 22.6616L21.2824 22.6576L21.2901 22.6558L21.2962 22.6518L21.302 22.6478L21.3081 22.6439L21.3158 22.6399L21.3219 22.6359L21.3278 22.6322L21.3336 22.6282L21.3397 22.6242L21.3455 22.6202L21.3514 22.6144L21.3575 22.6104L21.3633 22.6064L21.3694 22.6025L21.3752 22.5966L21.3811 22.5927L21.3872 22.5887L21.393 22.5826L21.397 22.5789L21.4028 22.5728L21.4089 22.5688L21.4405 22.5372L21.4445 22.5314L21.4503 22.5253L21.4543 22.5216L21.4601 22.5155L21.4681 22.5038L21.4739 22.4977L21.4819 22.486L21.4859 22.4799L21.492 22.4741L21.4957 22.4682L21.4997 22.4621L21.5076 22.4505L21.5116 22.4444L21.5156 22.4364L21.5235 22.4247L21.5275 22.4186L21.5315 22.4109L21.5334 22.4048L21.5373 22.399L21.5413 22.391L21.5432 22.3852L21.5472 22.3791L21.5511 22.3714L21.5533 22.3653L21.557 22.3576L21.5591 22.3515L21.5609 22.3435L21.5649 22.3377L21.5671 22.3298L21.5689 22.3239L21.5729 22.316L21.575 22.3101L21.5787 22.2942L21.5808 22.2884L21.5827 22.2804L21.5848 22.2725L21.5867 22.2648L21.5888 22.2587L21.5907 22.2507L21.5928 22.243L21.5946 22.235V22.2289L21.5965 22.2213L21.5986 22.2133V22.2053L21.6005 22.1974V22.1836L21.6026 22.1756V22.16L21.6045 22.152V20.368Z"
                                                        fill="white" />
                                                </svg>


                                                <span style="color:white">{{ __('messages.issue') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="24" height="23" viewBox="0 0 24 23"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_52_1404" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="12" y="0" width="2"
                                                        height="1">
                                                        <path d="M12.382 0H13.3467V0.925265H12.382V0Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_52_1404)">
                                                        <path
                                                            d="M13.2859 0.878584H12.4236V0.0217285H13.2807L13.2859 0.878584Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M10.4081 1.148L10.2675 0.303032L11.103 0.164185L11.2685 0.983937L10.4081 1.148ZM8.49296 1.81239L8.20338 1.00568L9.00024 0.721315L9.30982 1.49614L8.89646 1.66832L8.49296 1.81239ZM6.83375 2.85795L6.29807 2.18864L6.69142 1.88253L7.06159 1.66687L7.49349 2.40633L7.14536 2.60866L6.83375 2.85795ZM5.34556 4.19164L4.67596 3.65625L4.99742 3.26463L5.31715 2.97853L5.88964 3.61596L5.5934 3.88206L5.34556 4.19164ZM4.11854 5.79114L3.36517 5.38126L3.6046 4.9511L3.85736 4.60499L4.5487 5.11024L4.31101 5.43808L4.11854 5.79114ZM3.23965 7.595L2.42077 7.34397L2.57672 6.86047L2.76745 6.47726L3.53416 6.86047L3.35676 7.21672L3.23965 7.595ZM2.63179 9.60264L1.81146 9.35161L1.92857 8.96869L1.9906 8.57215L2.83789 8.70259L2.75731 9.1945L2.63179 9.60264Z"
                                                        fill="white" />
                                                    <path d="M2.57144 11.587H1.71429V10.7304L2.57144 10.7255V11.587Z"
                                                        fill="white" />
                                                    <mask id="mask1_52_1404" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="1" y="0" width="23"
                                                        height="23">
                                                        <path d="M1.69586 0H23.9999V22.2968H1.69586V0Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_52_1404)">
                                                        <path
                                                            d="M12.8572 22.2956C6.71345 22.2956 1.71436 17.2994 1.71436 11.1588C1.71436 10.9229 1.90683 10.7304 2.14307 10.7304C2.37903 10.7304 2.5715 10.9229 2.5715 11.1588C2.5715 16.8275 7.18536 21.4388 12.8572 21.4388C18.5291 21.4388 23.143 16.8275 23.143 11.1588C23.143 5.48984 18.5291 0.878584 12.8572 0.878584C12.6213 0.878584 12.4288 0.68611 12.4288 0.450156C12.4288 0.214202 12.6213 0.0217285 12.8572 0.0217285C19.0013 0.0217285 24.0001 5.01793 24.0001 11.1588C24.0001 17.2994 19.0013 22.2956 12.8572 22.2956Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M3.85723 13.3004C3.74679 13.3004 3.6378 13.2586 3.55402 13.1749L2.14294 11.7644L0.731559 13.1749C0.564304 13.3421 0.292986 13.3421 0.125441 13.1749C-0.0418138 13.0076 -0.0418138 12.7366 0.125441 12.5693L1.83973 10.8559C2.00728 10.6887 2.2786 10.6887 2.44585 10.8559L4.16014 12.5693C4.32769 12.7366 4.32769 13.0076 4.16014 13.1749C4.07637 13.2586 3.96767 13.3004 3.85723 13.3004Z"
                                                        fill="white" />
                                                    <path d="M13.2856 4.73356H12.4285V2.16357H13.2856V4.73356Z"
                                                        fill="white" />
                                                    <path d="M13.2856 20.1537H12.4285V17.5837H13.2856V20.1537Z"
                                                        fill="white" />
                                                    <path
                                                        d="M16.9856 19.1633L15.7 16.9379L16.4433 16.5095L17.7291 18.7349L16.9856 19.1633Z"
                                                        fill="white" />
                                                    <path
                                                        d="M20.4373 16.0277L18.2108 14.7427L18.6395 13.9998L20.866 15.2847L20.4373 16.0277Z"
                                                        fill="white" />
                                                    <path d="M6.42883 11.587H3.85739V10.7305H6.42883V11.587Z"
                                                        fill="white" />
                                                    <path d="M19.2857 11.587V10.7305H21.8571V11.587H19.2857Z"
                                                        fill="white" />
                                                    <path
                                                        d="M5.27822 16.0259L4.84979 15.2847L7.07628 13.9998L7.50471 14.7427L5.27822 16.0259Z"
                                                        fill="white" />
                                                    <path
                                                        d="M18.6395 8.31574L18.2108 7.57454L20.4373 6.28955L20.866 7.03075L18.6395 8.31574Z"
                                                        fill="white" />
                                                    <path
                                                        d="M8.72885 19.1616L7.98737 18.7334L9.27294 16.5078L10.0147 16.9362L8.72885 19.1616Z"
                                                        fill="white" />
                                                    <path
                                                        d="M16.4432 5.80793L15.7017 5.37951L16.9873 3.15417L17.7291 3.5826L16.4432 5.80793Z"
                                                        fill="white" />
                                                    <path
                                                        d="M10.16 14.46L9.55386 13.8544L12.4285 10.9815V6.01868H13.2856V11.1589C13.2856 11.2726 13.2404 11.3813 13.1601 11.4616L10.16 14.46Z"
                                                        fill="white" />
                                                </svg>

                                                <span style="color:white">{{ __('messages.duration') }}</span>
                                            </div>
                                        </th>
                                        <th width="20%" class="th-lg" scope="col">
                                            <div>
                                                <svg width="22" height="24" viewBox="0 0 22 24"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M1.00809 1.14365H3.33307V0.580714C3.33307 0.260777 3.59597 0 3.91643 0C4.23478 0 4.49768 0.260777 4.49768 0.580714V1.14365H10.4186V0.580714C10.4186 0.260777 10.6815 0 10.9999 0C11.3203 0 11.5832 0.260777 11.5832 0.580714V1.14365H17.5042V0.580714C17.5042 0.260777 17.7652 0 18.0854 0C18.4059 0 18.6667 0.260777 18.6667 0.580714V1.14365H20.9916C21.2705 1.14365 21.5214 1.2564 21.7053 1.44024C21.8873 1.62197 22 1.87478 22 2.15121V22.1719L21.9979 22.1857V22.1974L21.996 22.2112V22.2231L21.9939 22.235L21.992 22.2488L21.9902 22.2608V22.2746L21.9881 22.2862L21.9841 22.2982L21.9822 22.3101L21.9801 22.3239L21.9782 22.3359L21.9743 22.3475L21.9721 22.3595L21.9684 22.3714L21.9663 22.3831L21.9584 22.407L21.9544 22.4186L21.9507 22.4306L21.9485 22.4425L21.9427 22.4542L21.9347 22.4781L21.9308 22.4897L21.9268 22.5017L21.9209 22.5115L21.917 22.5234L21.9109 22.5354L21.9072 22.5452L21.901 22.5571L21.8952 22.5669L21.8894 22.5789L21.8854 22.5887L21.8793 22.6003L21.8735 22.6104L21.8676 22.6221L21.8597 22.6322L21.8536 22.642L21.8477 22.6539L21.8419 22.6638L21.8339 22.6736L21.8281 22.6834L21.822 22.6932L21.814 22.7033L21.8063 22.7131L21.8002 22.7229L21.7923 22.7327L21.7846 22.7428L21.7766 22.7526L21.7705 22.7606L21.7628 22.7704L21.7549 22.7802L21.7469 22.7882L21.739 22.798L21.7291 22.8059L21.7212 22.8158L21.7132 22.8237L21.7053 22.8335L21.6954 22.8415L21.6875 22.8495L21.6777 22.8574L21.6697 22.8651L21.6599 22.8752L21.6519 22.8829L21.6323 22.8988L21.6244 22.9046L21.6145 22.9126L21.6045 22.9205L21.5946 22.9285L21.5848 22.9343L21.575 22.9423L21.5649 22.9481V22.9503L21.5453 22.9619L21.5355 22.9699L21.5254 22.9757L21.5137 22.9818L21.5036 22.9877L21.4938 22.9956L21.4819 23.0015L21.4721 23.0076L21.4623 23.0134L21.4503 23.0174L21.4405 23.0232L21.4286 23.0291L21.4166 23.0352L21.4068 23.0391L21.3949 23.045L21.3832 23.0489L21.3731 23.0548L21.3615 23.0588L21.3376 23.0667L21.3259 23.0707L21.302 23.0787L21.2922 23.0826L21.2803 23.0864L21.2665 23.0903L21.2545 23.0943L21.2429 23.0964L21.2309 23.1004L21.219 23.1023L21.2071 23.1063L21.1954 23.1081L21.1816 23.1102L21.1697 23.1121L21.1577 23.1142L21.1458 23.1161L21.132 23.1182L21.1203 23.12L21.1084 23.1219L21.0946 23.124H21.0826L21.0688 23.1259H21.0569L21.0431 23.128H0.956891L0.944953 23.1259H0.931158L0.91922 23.124H0.905425L0.893487 23.1219L0.881549 23.12L0.867754 23.1182L0.856082 23.1161L0.844144 23.1142L0.830349 23.1121L0.818411 23.1102L0.806473 23.1081L0.7948 23.1063L0.78074 23.1023L0.769068 23.1004L0.75713 23.0964L0.745192 23.0943L0.733519 23.0903L0.721581 23.0864L0.709643 23.0826L0.697705 23.0787L0.686033 23.0747L0.662157 23.0667L0.650484 23.0627L0.640403 23.0588L0.628731 23.0548L0.616793 23.0489L0.604855 23.045L0.595039 23.0391L0.583101 23.0352L0.571163 23.0291L0.561348 23.0232L0.54941 23.0174L0.539594 23.0134L0.527921 23.0076L0.517841 23.0015L0.508025 22.9956L0.496087 22.9877L0.486271 22.9818L0.476456 22.9757L0.466375 22.9699L0.456559 22.9619L0.444887 22.9561L0.434806 22.9503V22.9481L0.42499 22.9423L0.415174 22.9343L0.405094 22.9285L0.3974 22.9205L0.387319 22.9126L0.377504 22.9046L0.367688 22.8988L0.357872 22.8908L0.349914 22.8829L0.340098 22.8752L0.33214 22.8651L0.322059 22.8574L0.314365 22.8495L0.304284 22.8415L0.296591 22.8335L0.288632 22.8237L0.278817 22.8158L0.270858 22.8059L0.2629 22.798L0.254941 22.7882L0.246982 22.7802L0.239024 22.7704L0.23133 22.7606L0.223372 22.7526L0.215413 22.7428L0.207455 22.7327L0.201618 22.7229L0.185701 22.7033L0.179865 22.6932L0.171906 22.6834L0.16607 22.6736L0.159968 22.6638L0.152275 22.6539L0.146173 22.642L0.140337 22.6322L0.134501 22.6221L0.128399 22.6104L0.122563 22.6003L0.116461 22.5887L0.110625 22.5789L0.104788 22.5669L0.0986868 22.5571L0.0947075 22.5452L0.0888712 22.5354L0.0848919 22.5234L0.0790556 22.5115L0.0750763 22.5017L0.071097 22.4897L0.0652606 22.4781L0.057302 22.4542L0.0533227 22.4425L0.0453641 22.4186L0.0413848 22.407L0.0374055 22.395L0.0355485 22.3831L0.0315692 22.3714L0.0297122 22.3595L0.0257329 22.3475L0.0236106 22.3359L0.0196313 22.3239L0.0177742 22.3101L0.0156519 22.2982L0.0137949 22.2862L0.0116726 22.2746L0.00981563 22.2608L0.00795862 22.2488L0.00583632 22.235V22.2231L0.00397931 22.2112L0.00185701 22.1974V22.1719L0 22.16V2.11381L0.00185701 2.10001V2.07428H0.00397931V2.06234L0.00583632 2.04855V2.03661L0.00795862 2.02494L0.00981563 2.01114L0.0116726 1.9992L0.0137949 1.98727L0.0156519 1.97347L0.0177742 1.9618L0.0196313 1.94986L0.0236106 1.93792L0.0257329 1.92413L0.0297122 1.91219L0.0315692 1.90052L0.0355485 1.88858L0.0374055 1.87664L0.0413848 1.86497L0.0493434 1.84109L0.0533227 1.82942L0.0612813 1.80554L0.0652606 1.79387L0.071097 1.78379L0.0750763 1.77212L0.0790556 1.76018L0.0848919 1.74824L0.0888712 1.73843L0.0947075 1.72649L0.0986868 1.71482H0.100809L0.104788 1.70474L0.110625 1.69306L0.116461 1.68298L0.122563 1.67131L0.128399 1.66149L0.134501 1.65141L0.140337 1.63974L0.146173 1.62966L0.152275 1.61984L0.159968 1.61003L0.16607 1.59809L0.171906 1.58827L0.179865 1.57846L0.185701 1.56864L0.19366 1.55856L0.201618 1.54875L0.207455 1.53893L0.215413 1.53097L0.23133 1.51134L0.239024 1.50126L0.246982 1.49357L0.254941 1.48349L0.2629 1.47579L0.270858 1.46571L0.278817 1.45802L0.288632 1.44794L0.296591 1.44024L0.304284 1.43016L0.314365 1.4222L0.322059 1.41451L0.33214 1.40655L0.340098 1.39859L0.349914 1.39064L0.357872 1.38294L0.387319 1.35907L0.3974 1.35111L0.405094 1.34527L0.415174 1.33731L0.42499 1.32935L0.434806 1.32352L0.444887 1.31556L0.456559 1.30972L0.466375 1.30389L0.476456 1.29593L0.486271 1.29009L0.496087 1.28399L0.508025 1.27815L0.517841 1.27232L0.527921 1.26622L0.539594 1.26038L0.54941 1.25454L0.561348 1.24844L0.571163 1.24261L0.583101 1.23863L0.595039 1.23279L0.604855 1.22881L0.616793 1.22271L0.628731 1.21873L0.640403 1.21502L0.650484 1.20891L0.662157 1.20493L0.674095 1.20096L0.686033 1.19724L0.697705 1.19326L0.733519 1.18132L0.745192 1.17947L0.75713 1.17549L0.769068 1.17337L0.78074 1.16939L0.7948 1.16753L0.806473 1.16355L0.818411 1.16143L0.830349 1.15957L0.844144 1.15771L0.856082 1.15559L0.867754 1.15373L0.881549 1.15161L0.893487 1.14975H0.905425L0.91922 1.14763L0.931158 1.14578H0.956891L0.970686 1.14365H1.00809ZM2.4494 16.9129H3.50126C3.81563 16.9129 4.07242 17.1697 4.07242 17.4819V18.5327C4.07242 18.8468 3.81563 19.1036 3.50126 19.1036H2.4494C2.13715 19.1036 1.88009 18.8468 1.88009 18.5327V17.4819C1.88009 17.1697 2.13715 16.9129 2.4494 16.9129ZM2.4494 12.9025H3.50126C3.81563 12.9025 4.07242 13.1593 4.07242 13.4734V14.5224C4.07242 14.8365 3.81563 15.0933 3.50126 15.0933H2.4494C2.13715 15.0933 1.88009 14.8365 1.88009 14.5224V13.4734C1.88009 13.1593 2.13715 12.9025 2.4494 12.9025ZM6.46266 16.9129H7.5124C7.82677 16.9129 8.08383 17.1697 8.08383 17.4819V18.5327C8.08383 18.8468 7.82677 19.1036 7.5124 19.1036H6.46266C6.1483 19.1036 5.8915 18.8468 5.8915 18.5327V17.4819C5.8915 17.1697 6.1483 16.9129 6.46266 16.9129ZM6.46266 12.9025H7.5124C7.82677 12.9025 8.08383 13.1593 8.08383 13.4734V14.5224C8.08383 14.8365 7.82677 15.0933 7.5124 15.0933H6.46266C6.1483 15.0933 5.8915 14.8365 5.8915 14.5224V13.4734C5.8915 13.1593 6.1483 12.9025 6.46266 12.9025ZM10.4759 16.9129H11.5259C11.84 16.9129 12.0971 17.1697 12.0971 17.4819V18.5327C12.0971 18.8468 11.84 19.1036 11.5259 19.1036H10.4759C10.1616 19.1036 9.90476 18.8468 9.90476 18.5327V17.4819C9.90476 17.1697 10.1616 16.9129 10.4759 16.9129ZM10.4759 12.9025H11.5259C11.84 12.9025 12.0971 13.1593 12.0971 13.4734V14.5224C12.0971 14.8365 11.84 15.0933 11.5259 15.0933H10.4759C10.1616 15.0933 9.90476 14.8365 9.90476 14.5224V13.4734C9.90476 13.1593 10.1616 12.9025 10.4759 12.9025ZM14.4873 16.9129H15.5371C15.8514 16.9129 16.1085 17.1697 16.1085 17.4819V18.5327C16.1085 18.8468 15.8514 19.1036 15.5371 19.1036H14.4873C14.173 19.1036 13.9159 18.8468 13.9159 18.5327V17.4819C13.9159 17.1697 14.173 16.9129 14.4873 16.9129ZM14.4873 12.9025H15.5371C15.8514 12.9025 16.1085 13.1593 16.1085 13.4734V14.5224C16.1085 14.8365 15.8514 15.0933 15.5371 15.0933H14.4873C14.173 15.0933 13.9159 14.8365 13.9159 14.5224V13.4734C13.9159 13.1593 14.173 12.9025 14.4873 12.9025ZM6.46266 8.89402H7.5124C7.82677 8.89402 8.08383 9.15082 8.08383 9.46279V10.5139C8.08383 10.8261 7.82677 11.0829 7.5124 11.0829H6.46266C6.1483 11.0829 5.8915 10.8261 5.8915 10.5139V9.46279C5.8915 9.15082 6.1483 8.89402 6.46266 8.89402ZM10.4759 8.89402H11.5259C11.84 8.89402 12.0971 9.15082 12.0971 9.46279V10.5139C12.0971 10.8261 11.84 11.0829 11.5259 11.0829H10.4759C10.1616 11.0829 9.90476 10.8261 9.90476 10.5139V9.46279C9.90476 9.15082 10.1616 8.89402 10.4759 8.89402ZM14.4873 8.89402H15.5371C15.8514 8.89402 16.1085 9.15082 16.1085 9.46279V10.5139C16.1085 10.8261 15.8514 11.0829 15.5371 11.0829H14.4873C14.173 11.0829 13.9159 10.8261 13.9159 10.5139V9.46279C13.9159 9.15082 14.173 8.89402 14.4873 8.89402ZM18.5006 8.89402H19.5503C19.8647 8.89402 20.1218 9.15082 20.1218 9.46279V10.5139C20.1218 10.8261 19.8647 11.0829 19.5503 11.0829H18.5006C18.1862 11.0829 17.9294 10.8261 17.9294 10.5139V9.46279C17.9294 9.15082 18.1862 8.89402 18.5006 8.89402ZM17.9294 14.5224V13.4734C17.9294 13.1593 18.1862 12.9025 18.5006 12.9025H19.5503C19.8647 12.9025 20.1218 13.1593 20.1218 13.4734V14.5224C20.1218 14.8365 19.8647 15.0933 19.5503 15.0933H18.5006C18.1862 15.0933 17.9294 14.8365 17.9294 14.5224ZM4.49768 1.53893V3.59942C4.66561 3.75541 4.77252 3.97878 4.77252 4.22762C4.77252 4.69983 4.38891 5.08317 3.91643 5.08317C3.44184 5.08317 3.05823 4.69983 3.05823 4.22762C3.05823 3.97878 3.16514 3.75541 3.33307 3.59942V1.53893H0.992439L0.984481 1.54079H0.962727L0.954769 1.54291H0.939117L0.931158 1.54477H0.923199L0.915241 1.54689L0.909404 1.54875H0.901446L0.893487 1.55087L0.885529 1.55273H0.877835L0.871734 1.55458L0.863775 1.55671L0.856082 1.55856L0.848123 1.56068L0.842022 1.56254L0.834328 1.56466L0.828227 1.56652L0.820268 1.56864L0.812575 1.57236L0.806473 1.57448L0.798514 1.57634L0.792678 1.58032L0.784719 1.58244L0.778883 1.5843L0.770925 1.58827L0.765088 1.59013L0.75713 1.59411L0.751293 1.59623L0.743335 1.60021L0.737233 1.60419L0.731397 1.60605L0.723438 1.61003L0.711765 1.61799L0.703807 1.62197L0.697705 1.62382L0.686033 1.63178L0.679931 1.63576L0.674095 1.63974L0.666136 1.64372L0.6603 1.64956L0.654198 1.65354L0.642526 1.66149L0.636424 1.66521L0.630588 1.67131L0.624751 1.67529L0.620772 1.67927L0.61467 1.6851L0.608834 1.68908L0.602998 1.69492L0.596896 1.6989L0.592917 1.70474L0.587081 1.70871L0.581244 1.71482L0.575143 1.7188L0.571163 1.72463L0.555511 1.74028L0.551532 1.74639L0.545696 1.75222L0.541716 1.75806L0.531636 1.76814L0.527656 1.77398L0.52182 1.77981L0.517841 1.78591L0.509882 1.79759L0.506168 1.80369L0.502189 1.80952L0.496087 1.81748L0.492108 1.82332L0.488128 1.82942L0.484414 1.83526L0.480435 1.84109L0.478313 1.84719L0.474333 1.85489L0.470354 1.86099L0.466375 1.86683L0.462661 1.87478L0.460539 1.88062L0.456559 1.88672L0.45258 1.89442L0.450723 1.90052L0.446744 1.90821L0.444621 1.91431L0.440907 1.92227L0.438785 1.92811L0.436928 1.93607L0.432949 1.9419L0.430826 1.94986L0.428969 1.9557L0.426847 1.96366L0.423133 1.96949L0.421011 1.97745L0.419154 1.98541L0.417031 1.99125L0.415174 1.9992L0.413052 2.00716L0.411195 2.01512L0.409073 2.02096V2.02892L0.407216 2.03661L0.405094 2.04457V2.05253L0.403237 2.05836L0.401379 2.06632V2.07428L0.399257 2.08224V2.09789L0.3974 2.10585V2.1276L0.395278 2.13556V7.61958H21.6045V2.15121C21.6045 1.98329 21.5355 1.83128 21.4246 1.7188C21.314 1.60817 21.1598 1.53893 20.9916 1.53893H18.6667V3.59942C18.8367 3.75541 18.9415 3.97878 18.9415 4.22762C18.9415 4.69983 18.5579 5.08317 18.0854 5.08317C17.6111 5.08317 17.2293 4.69983 17.2293 4.22762C17.2293 3.97878 17.3341 3.75541 17.5042 3.59942V1.53893H11.5832V3.59942C11.7512 3.75541 11.8581 3.97878 11.8581 4.22762C11.8581 4.69983 11.4723 5.08317 10.9999 5.08317C10.5274 5.08317 10.1438 4.69983 10.1438 4.22762C10.1438 3.97878 10.2486 3.75541 10.4186 3.59942V1.53893H4.49768ZM0.395278 19.9729H21.6045V8.01671H0.395278V19.9729ZM21.6045 20.368H0.395278V22.1361L0.3974 22.1441V22.1679L0.399257 22.1756V22.1897L0.401379 22.1974V22.2053L0.405094 22.2213V22.2289L0.407216 22.235L0.409073 22.243V22.2507L0.411195 22.2587L0.413052 22.2648L0.415174 22.2725L0.417031 22.2804L0.419154 22.2884L0.421011 22.2942L0.423133 22.3022L0.426847 22.3101L0.428969 22.316L0.430826 22.3239L0.432949 22.3298L0.436928 22.3377L0.438785 22.3435L0.440907 22.3515L0.444621 22.3576L0.446744 22.3653L0.450723 22.3714L0.45258 22.3791L0.456559 22.3852L0.460539 22.391L0.462661 22.399L0.466375 22.4048L0.470354 22.4109L0.474333 22.4186L0.478313 22.4247L0.480435 22.4306L0.484414 22.4364L0.488128 22.4444L0.492108 22.4505L0.496087 22.4563L0.502189 22.4621L0.506168 22.4682L0.509882 22.4741L0.513861 22.4799L0.517841 22.486L0.52182 22.4918L0.527656 22.4977L0.531636 22.5038L0.535615 22.5096L0.541716 22.5155L0.545696 22.5216L0.551532 22.5253L0.555511 22.5314L0.561348 22.5372L0.565327 22.5433L0.571163 22.547L0.575143 22.5531L0.581244 22.559L0.587081 22.5629L0.602998 22.5789L0.608834 22.5826L0.61467 22.5887L0.620772 22.5927L0.630588 22.6025L0.636424 22.6064L0.642526 22.6104L0.648362 22.6144L0.654198 22.6202L0.6603 22.6242L0.666136 22.6282L0.674095 22.6322L0.679931 22.6359L0.686033 22.6399L0.697705 22.6478L0.703807 22.6518L0.711765 22.6558L0.717602 22.6576L0.723438 22.6616L0.731397 22.6656L0.737233 22.6696L0.743335 22.6714L0.751293 22.6754L0.75713 22.6794L0.765088 22.6815L0.770925 22.6855L0.778883 22.6874L0.784719 22.6895L0.792678 22.6932L0.798514 22.6953L0.806473 22.6972L0.812575 22.7012L0.820268 22.7033L0.828227 22.7051L0.834328 22.7073L0.842022 22.7091L0.848123 22.711L0.856082 22.7131L0.863775 22.715L0.871734 22.7171L0.877835 22.7189L0.885529 22.7211H0.893487L0.901446 22.7229L0.909404 22.725H0.915241L0.931158 22.7287H0.94681L0.954769 22.7309H0.970686L0.976522 22.7327H21.0232L21.0312 22.7309H21.0471L21.055 22.7287H21.0688L21.0768 22.7269L21.0845 22.725H21.0925L21.1004 22.7229L21.1084 22.7211H21.1142L21.1222 22.7189L21.1301 22.7171L21.1381 22.715L21.1439 22.7131L21.1519 22.711L21.1598 22.7091L21.1657 22.7073L21.1736 22.7051L21.1816 22.7033L21.1874 22.7012L21.1954 22.6972L21.2012 22.6953L21.2092 22.6932L21.215 22.6895L21.223 22.6874L21.2288 22.6855L21.2368 22.6815L21.2429 22.6794L21.2506 22.6754L21.2567 22.6714L21.2625 22.6696L21.2705 22.6656L21.2763 22.6616L21.2824 22.6576L21.2901 22.6558L21.2962 22.6518L21.302 22.6478L21.3081 22.6439L21.3158 22.6399L21.3219 22.6359L21.3278 22.6322L21.3336 22.6282L21.3397 22.6242L21.3455 22.6202L21.3514 22.6144L21.3575 22.6104L21.3633 22.6064L21.3694 22.6025L21.3752 22.5966L21.3811 22.5927L21.3872 22.5887L21.393 22.5826L21.397 22.5789L21.4028 22.5728L21.4089 22.5688L21.4405 22.5372L21.4445 22.5314L21.4503 22.5253L21.4543 22.5216L21.4601 22.5155L21.4681 22.5038L21.4739 22.4977L21.4819 22.486L21.4859 22.4799L21.492 22.4741L21.4957 22.4682L21.4997 22.4621L21.5076 22.4505L21.5116 22.4444L21.5156 22.4364L21.5235 22.4247L21.5275 22.4186L21.5315 22.4109L21.5334 22.4048L21.5373 22.399L21.5413 22.391L21.5432 22.3852L21.5472 22.3791L21.5511 22.3714L21.5533 22.3653L21.557 22.3576L21.5591 22.3515L21.5609 22.3435L21.5649 22.3377L21.5671 22.3298L21.5689 22.3239L21.5729 22.316L21.575 22.3101L21.5787 22.2942L21.5808 22.2884L21.5827 22.2804L21.5848 22.2725L21.5867 22.2648L21.5888 22.2587L21.5907 22.2507L21.5928 22.243L21.5946 22.235V22.2289L21.5965 22.2213L21.5986 22.2133V22.2053L21.6005 22.1974V22.1836L21.6026 22.1756V22.16L21.6045 22.152V20.368Z"
                                                        fill="white" />
                                                </svg>

                                                <span style="color:white">{{ __('messages.validity') }} </span>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="text-left">
                                    @foreach ($response as $value)
                                        <tr class="forklifts" data="{{ json_encode($value) }}"
                                            style="cursor:pointer">

                                            <td>{{ $value->forklift->make }}</td>
                                            <td>{{ $value->forklift->reg_no }}</td>
                                            <td>
                                                @if ($value->forklift->gas_certificate != null)
                                                    {!! __('messages.gas_certificate') !!}
                                                @else
                                                    -
                                                @endif
                                                <br>
                                                @if ($value->forklift->ability_certificate != null)
                                                    {!! __('messages.ability_certificate') !!}
                                                @else
                                                    -
                                                @endif
                                                {{-- @if ($value->forklift->equipment_certificate != null)
                                                    {!! __('messages.equipment_certificate') !!}
                                                @endif --}}
                                            </td>
                                            <td>

                                                @if ($value->forklift->gas_certificate_expiry == null || $value->forklift->gas_certificate == null)
                                                    {{ '-' }} <br>
                                                @elseif($value->forklift->gas_certificate_expiry < date('Y-m-d', strtotime('now')))
                                                    <span style='color:#d70504'>
                                                        {{ __('messages.expired') }}<span><br>
                                                        @elseif(date('Y-m-d', strtotime('now')) > date('Y-m-d', strtotime($value->forklift->gas_certificate_expiry . '-40 days')))
                                                            <span style='color:#f9c95b'>
                                                                {{ __('messages.alert') }}<span><br>
                                                                @else
                                                                    <span style='color:#6f8e84'>
                                                                        {{ __('messages.valid') }}<span><br>
                                                @endif


                                                @if ($value->forklift->ability_certificate_expiry == null || $value->forklift->ability_certificate == null)
                                                    {{ '-' }} <br>
                                                @elseif($value->forklift->ability_certificate_expiry < date('Y-m-d', strtotime('now')))
                                                    <span style='color:#d70504'>
                                                        {{ __('messages.expired') }}<span><br>
                                                        @elseif(date('Y-m-d', strtotime('now')) >
                                                                date('Y-m-d', strtotime($value->forklift->ability_certificate_expiry . '-40 days')))
                                                            <span style='color:#f9c95b'>
                                                                {{ __('messages.alert') }}<span><br>
                                                                @else
                                                                    <span style='color:#6f8e84'>
                                                                        {{ __('messages.valid') }}<span><br>
                                                @endif


                                                {{-- @if ($value->forklift->equipment_certificate_expiry == null)
                                                    {{ "-" }} <br>
                                                @elseif($value->forklift->equipment_certificate_expiry < date('Y-m-d', strtotime('now')))
                                                    <span style='color:#d70504'> {{ __('messages.expired') }}<span><br>
                                                @elseif( date('Y-m-d',strtotime('now')) > date('Y-m-d', strtotime($value->forklift->equipment_certificate_expiry . '-40 days')))
                                                    <span style='color:#f9c95b'> {{ __('messages.alert') }}<span><br>
                                                @else
                                                    <span style='color:#6f8e84'> {{ __('messages.valid') }}<span><br>
                                                @endif --}}
                                            </td>
                                            <td>
                                                @php
                                                    if ($value->forklift->gas_certificate_renew != null && $value->forklift->gas_certificate != null) {
                                                        echo date('d-M-Y', strtotime($value->forklift->gas_certificate_renew)) . '<br>';
                                                    } else {
                                                        echo '- <br>';
                                                    }
                                                    if ($value->forklift->ability_certificate_renew != null && $value->forklift->ability_certificate != null) {
                                                        echo date('d-M-Y', strtotime($value->forklift->ability_certificate_renew)) . '<br>';
                                                    } else {
                                                        echo '- <br>';
                                                    }
                                                    // if ($value->forklift->equipment_certificate_renew != null) {
                                                    //     echo date('d-M-Y', strtotime($value->forklift->equipment_certificate_renew)) . "<br>";
                                                    // } else {
                                                    //     echo '- <br>';
                                                    // }
                                                @endphp
                                            </td>
                                            <td>
                                                @php
                                                    $months1 = 0;
                                                    $expiry1 = '';

                                                    $months2 = 0;
                                                    $expiry2 = '';

                                                    $days3 = 0;
                                                    $expiry3 = '';

                                                    if ($value->forklift->gas_certificate_expiry != null && $value->forklift->gas_certificate != null) {
                                                        $expiry1 = date('d-M-Y', strtotime($value->forklift->gas_certificate_expiry));
                                                    }
                                                    if ($value->forklift->gas_certificate_expiry != null && $value->forklift->gas_certificate_expiry > date('Y-m-d')) {
                                                        $html = strtotime($value->forklift->gas_certificate_expiry) - strtotime('today');
                                                        $html = ceil($html / (30 * 24 * 60 * 60)); // Calculate days

                                                        if ($months1 == 0 || $months1 > $html) {
                                                            $months1 = $html;
                                                        }
                                                    }

                                                    if ($value->forklift->ability_certificate_expiry != null && $value->forklift->ability_certificate != null) {
                                                        $expiry2 = date('d-M-Y', strtotime($value->forklift->ability_certificate_expiry));
                                                    }
                                                    if ($value->forklift->ability_certificate_expiry != null && $value->forklift->ability_certificate_expiry > date('Y-m-d')) {
                                                        $html = strtotime($value->forklift->ability_certificate_expiry) - strtotime('today');
                                                        $html = ceil($html / (30 * 24 * 60 * 60)); // Calculate days

                                                        if ($months2 == 0 || $months2 > $html) {
                                                            $months2 = $html;
                                                        }
                                                    }

                                                    // if ($value->forklift->equipment_certificate_expiry != null)
                                                    // $expiry3 = date('d-M-Y', strtotime($value->forklift->equipment_certificate_expiry));
                                                    // if ($value->forklift->equipment_certificate_expiry != null && $value->forklift->equipment_certificate_expiry > date('Y-m-d')) {
                                                    //     $html = strtotime($value->forklift->equipment_certificate_expiry) - strtotime('today');
                                                    //     $html = ceil($html / (24 * 60 * 60)); // Calculate days

                                                    //     if ($days3 == 0 || $days3 > $html) {
                                                    //         $days3 = $html;
                                                    //     }
                                                    // }

                                                    if ($expiry1 == '') {
                                                        echo '- <br>';
                                                    } elseif ($months1 < 45) {
                                                        echo '<span class=" my-1">' . $months1 . ' ' . __('messages.months') . '  </span><br>';
                                                    } elseif ($months1 < 0) {
                                                        echo '<span class=" my-1">' . __('messages.passed') . '</span>';
                                                    } else {
                                                        echo $months1 . '<br>';
                                                    }

                                                    if ($expiry2 == '') {
                                                        echo '- <br>';
                                                    } elseif ($months2 < 45) {
                                                        echo '<span class=" my-1">' . $months2 . ' ' . __('messages.months') . '</span><br>';
                                                    } elseif ($months2 < 0) {
                                                        echo '<span class=" my-1">' . __('messages.passed') . '</span>';
                                                    } else {
                                                        echo $months2 . '<br>';
                                                    }

                                                    // if($expiry3 == ""){
                                                    //     echo '- <br>';
                                                    // }elseif ($days3 < 45) {
                                                    //     echo '<span class=" my-1">' . $days3 .'</span><br>';
                                                    // }else if( $days3 < 0 ){
                                                    //     echo '<span class=" my-1">{{ __('messages.passed') }}</span>';
                                                    // }else{
                                                    //     echo $days3 . "<br>";
                                                    // }

                                                @endphp
                                            </td>

                                            <td>
                                                {{ $expiry1 != '' ? $expiry1 : '-' }} <br>
                                                {{ $expiry2 != '' ? $expiry2 : '-' }} <br>
                                                {{-- {{ $expiry3 != "" ? $expiry3 : '-' }} <br> --}}
                                            </td>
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

                <div id="map" style="height: 470px;"></div>

            </div>
        </div>
    </div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

<script>
    $(document).ready(function() {

        $("#forklift_table").DataTable({
             scrollX: true,
            scrollY: '500px',
            scrollCollapse: true,
            scrollX: true,
            fixedHeader: true,

            "paging": false,
            "ordering": false,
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
    });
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

    $(document).on('ready', function() {

        $(".progress").each(function() {
            var $bar = $(this).find(".bar");
            var $val = $(this).find("span");
            var perc = parseInt($val.text(), 10);

            $({
                p: 0
            }).animate({
                p: perc
            }, {
                duration: 3000,
                easing: "swing",
                step: function(p) {
                    $bar.css({
                        transform: "rotate(" + (45 + (p * 1.8)) +
                            "deg)", // 100%=180° so: ° = % * 1.8
                        // 45 is to add the needed rotation to have the green borders at the bottom
                    });
                    $val.text(p | 0);
                }
            });
        });

        $("#reports_menu").addClass("menu-item-active");

        const firstForklift = document.querySelector('.forklifts:first-child');
        if (firstForklift) {
            firstForklift.click();
        }
        // 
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



    var selected = null
    var current_cert =
        ' <svg width="50" height="50"><circle cx="26" cy="26" r="22" stroke="#6f8e84"stroke-width="4" fill="#6f8e84" /><text fill="#ffffff"font-size="9"font-family="Verdana" x="5" y="32">' +
        "{{ __('messages.current') }}" + '</text></svg>'
    var expired_soon =
        ' <svg width="50" height="50"><circle cx="26" cy="26" r="22" stroke="#f9c95b"stroke-width="4" fill="#f9c95b" /><text fill="#ffffff"font-size="9"font-family="Verdana" x="5" y="32">' +
        "{{ __('messages.alert') }}" + '</text></svg>'
    var expired_cert =
        ' <svg width="50" height="50"><circle cx="26" cy="26" r="22" stroke="#d70504"stroke-width="4" fill="#d70504" /><text fill="#ffffff"font-size="9"font-family="Verdana" x="5" y="32">' +
        "{{ __('messages.expired') }}" + '</text></svg>'
    $(".forklifts").on('click', function() {
        $(".forklifts").css("background-color", "");
        $(this).css("background-color", "#cfe4fd");
        var data = JSON.parse($(this).attr('data'));
        selected = data

        if (data.forklift.device != null) {
            $("#tc_device_id").val(data.forklift.device.tc_device_id)
        }


        let address = "-"
        if (data.forklift.warehouse != null) {
            address = data.forklift.warehouse.name
        }

        $("#fork_loc").html(address)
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
        $("#fork_id").html(data.forklift.reg_no)
        $("#fork_brand").html(data.forklift.make)
        $("#fork_model").html(data.forklift.model)
        $("#fork_status").html(data.forklift.rented == 0 ? "{{ __('messages.owned') }}" :
            "{{ __('messages.rented') }}")

        const now = new Date();

        if (data.forklift.gas_certificate_expiry != null) {
            var certDate = new Date(data.forklift.gas_certificate_expiry);
            var fortyDaysBehind = new Date(certDate);
            fortyDaysBehind.setDate(fortyDaysBehind.getDate() - 40);

            console.log(certDate);
            console.log(fortyDaysBehind);

            if (certDate < now) {
                $("#fork_gas_certificate").html(expired_cert);
            } else if (fortyDaysBehind <= now) {
                $("#fork_gas_certificate").html(expired_soon);
            } else {
                $("#fork_gas_certificate").html(current_cert);
            }
        } else {
            $("#fork_gas_certificate").html(expired_cert);
        }

        if (data.forklift.ability_certificate_expiry != null) {
            var certDate = new Date(data.forklift.ability_certificate_expiry);
            var fortyDaysBehind = new Date(certDate);
            fortyDaysBehind.setDate(fortyDaysBehind.getDate() - 40);

            console.log(certDate);
            console.log(fortyDaysBehind);

            if (certDate < now) {
                $("#fork_ability_certificate").html(expired_cert);
            } else if (fortyDaysBehind <= now) {
                $("#fork_ability_certificate").html(expired_soon);
            } else {
                $("#fork_ability_certificate").html(current_cert);
            }
        } else {
            $("#fork_ability_certificate").html(expired_cert);
        }

        if (data.forklift.status == "Maintenance") {
            $("#fork_state").html("{{ __('messages.status_maintenance') }}")
        } else if (data.forklift.status == "Transit") {
            $("#fork_state").html("{{ __('messages.in_transit') }}")
        } else if (data.position == null) {
            $("#fork_state").html("{{ __('messages.no_data') }}")
        } else if (data.position.status == "in_active" || data.position.status == "stopped") {
            $("#fork_state").html("{{ __('messages.shutdown') }}")
        } else if (data.position.status == "moving") {
            $("#fork_state").html("{{ __('messages.working') }}")
        }
        $(".info-table-header:first").trigger("click");
    });

    $("#fork_loc").on('click', function() {
        $("#mapModal").modal("show");
        refreshMap()

        setTimeout(function() {
            if (selected != null && selected.position != null) {

                console.log(selected.position.latitude);
                var startLatLng = [selected.position.latitude, selected.position.longitude];
                var startMarker = L.marker(startLatLng).addTo(leaflet);
                startMarker.bindPopup('Last Location').openPopup();
                // leaflet.fitBounds(startMarker.getBounds());
                leaflet.setView([selected.position.latitude, selected.position.longitude], 13);
                toastr.success('Updated Location!');
            } else {

                toastr.error('Location not found!');
            }
        }, 2000);

    });
</script>

@include('admin.includes.footer')

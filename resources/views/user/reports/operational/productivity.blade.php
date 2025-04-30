@include('user.include.sidebar')
@include('user.include.header')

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
                            </svg>{{ __('messages.productivity') }}</span>

                        <div class="dropdown-menu">
                            <a class="dropdown-item " href="{{ url('operational/control') }}">
                                {{ __('messages.control') }}</a>
                            <a class="dropdown-item" href="{{ url('operational/maintenance') }}">
                                {{ __('messages.maintainance') }}</a>
                            <a class="dropdown-item active"
                                href="{{ url('operational/productivity') }}">{{ __('messages.productivity') }}</a>
                            {{-- <div class="dropdown-divider"></div> --}}

                            <a class="dropdown-item"
                                href="{{ url('operational/security') }}">{{ __('messages.security') }}</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            {{ __('messages.documents') }}
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item"
                                href="{{ url('documents/forklifts') }}">{{ __('messages.forklifts') }}</a>
                            <a class="dropdown-item"
                                href="{{ url('documents/operator') }}">{{ __('messages.operator') }}</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            {{ __('messages.performance') }}
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item"
                                href="{{ url('scoring/forklifts') }}">{{ __('messages.forklifts') }}</a>
                            <a class="dropdown-item"
                                href="{{ url('scoring/operator') }}">{{ __('messages.operator') }}</a>
                        </div>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link h-100 " href="{{ url('scoring/scoring') }}" role="button"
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
                <form action="{{ url('operational/productivity') }}" method="GET">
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
                        <input type="hidden" id="forklift_id" value="0">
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
                                <p class="fw-600">{{ __('messages.ignition_productivity') }}</p>
                                <span class="text-muted">
                                    <div class=" py-5" id="progress_one"
                                        style="position: relative; margin: 4px; height: 80px; background: none; width: 160px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 80px; height: 40px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 80px; height: 80px; border-radius: 50%; box-sizing: border-box; border: 10px solid #ccc; border-bottom-color: rgb(0, 255, 115); border-right-color: rgb(0, 255, 89); transform: rotate(45deg);">
                                            </div>
                                        </div>
                                        <span
                                            style="font-size: 15px; position: absolute; top: 80%; left: 40px; transform: translate(-50%, -50%);"><span
                                                id="heading_one">0</span><span>%</span></span>
                                    </div>

                                </span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.distance_travelled') }}</p>
                                <span class="text-muted">
                                    {{-- <div class=" py-5" id="progress_two"
                                        style="position: relative; margin: 4px; height: 80px; background: none; width: 160px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 80px; height: 40px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 80px; height: 80px; border-radius: 50%; box-sizing: border-box; border: 10px solid #ccc; border-bottom-color: rgb(170, 125, 11); border-right-color: rgb(205, 171, 22); transform: rotate(45deg);">
                                            </div>
                                        </div>
                                    </div> --}}
                                    <span
                                        style="color:#8c6d73;font-weight: bolder;font-size: 21px; position: absolute; top: 80%; left: 40px; transform: translate(-50%, -50%);"><span
                                            id="heading_two">0</span><span>KM</span></span>
                                </span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.availability') }}</p>
                                <span class="text-muted row">
                                    <div class="col-md-12">
                                        <div id="fork_availability_icon"
                                            style="border-radius:50%;width:40px;margin-left:10px; height:40px; background: #d70504">
                                        </div>
                                    </div>
                                    <div class="col-md-12" id="fork_availability"> -</div>
                                </span>
                            </div>


                        </div>
                        <div id="kt_card_widget_13_chart" class="row p-6">
                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.working_hours') }}</p>
                                <span class="text-muted justify-content-start">
                                    <i class="fa fa-clock"></i> &nbsp; <span id="engine_on"> 0</span>&nbsp; Hs</span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                {{-- <p class="fw-600">{{ __('messages.march') }}</p>
                                <span class="text-muted justify-content-start">
                                    <i class="fa fa-clock"></i> &nbsp; <span id="odometer"> 0</span>&nbsp; Hs</span> --}}
                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.loadcontrol') }} </p>
                                <span class="text-muted justify-content-start">
                                    <i class="fa fa-clock"></i> &nbsp; <span id="load_state"> 0</span>&nbsp; kg</span>

                            </div>

                        </div>
                        {{-- <div id="kt_card_widget_13_chart" class="row p-6">
                            <div class="form-group">
                                <label for="week-input">Select Week:</label>
                                <input type="week" id="week-input" onchange="weekChange()" name="week"
                                    class="form-control">
                            </div>

                            <div class="form-group">
                                <label for="month-input">Select Month:</label>
                                <input type="month" id="month-input" onchange="monthChange()" name="month"
                                    class="form-control">
                            </div>
                        </div> --}}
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
                                <thead>
                                    <tr>
                                        {{-- <th class="th-lg" scope="col">#</th> --}}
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
                                            <div>
                                                <svg width="32" height="22" viewBox="0 0 32 22"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_24_894" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="27"
                                                        height="19">
                                                        <path d="M0 0H26.6164V18.9268H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_24_894)">
                                                        <path
                                                            d="M3.07737 16.4642C4.43666 16.4642 5.54721 17.5257 5.62397 18.8629H11.2173C11.294 17.5257 12.4046 16.4642 13.7638 16.4642C15.1228 16.4642 16.2333 17.5257 16.3101 18.8629H17.6226V18.0143H18.1033V17.3768L26.6082 16.8256V16.2718H18.5286V12.6259H18.1033V1.51643H16.883V15.7625H15.8008V11.1493L11.9657 0.584432H8.97901V0H3.77349V0.584432H3.15677V11.4814H1.05888V12.5775H6.78954V12.9903H1.05888V13.4749H0.0234375V18.2357H0.647073C0.975528 17.2085 1.93915 16.4642 3.07737 16.4642ZM4.26567 10.5372V1.69169H11.1879L14.0182 9.48861H13.047L11.7075 8.19259L12.5522 7.32286L12.1908 6.97332L10.1812 9.04255L10.5429 9.39209L11.3569 8.55366L12.8898 10.0368V12.8842H12.4846L11.1379 10.5376H4.26567V10.5372Z"
                                                            fill="white" />
                                                    </g>
                                                    <mask id="mask1_24_894" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="1" y="16" width="5"
                                                        height="5">
                                                        <path d="M1.0625 16.9868H5.11069V20.9998H1.0625V16.9868Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_24_894)">
                                                        <path
                                                            d="M3.07797 17.0177C1.9773 17.0177 1.08154 17.9121 1.08154 19.0108C1.08154 20.1099 1.97697 21.004 3.07797 21.004C4.17897 21.004 5.07439 20.1099 5.07439 19.0108C5.07439 17.9121 4.17897 17.0177 3.07797 17.0177ZM4.1872 19.0108C4.1872 19.6216 3.68941 20.1181 3.07797 20.1181C2.46619 20.1181 1.96873 19.6216 1.96873 19.0108C1.96873 18.4004 2.46619 17.9036 3.07797 17.9036C3.68974 17.9036 4.1872 18.4004 4.1872 19.0108Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M3.45645 19.0108C3.45645 19.0355 3.45414 19.0602 3.4492 19.0846C3.44426 19.1089 3.43734 19.1323 3.42779 19.1554C3.41823 19.1785 3.40637 19.2002 3.39254 19.221C3.3787 19.2414 3.36322 19.2605 3.34543 19.2783C3.32797 19.2957 3.30886 19.3112 3.2881 19.3251C3.26735 19.3389 3.24561 19.3508 3.22254 19.36C3.19948 19.3695 3.17609 19.3768 3.15139 19.3817C3.12701 19.3867 3.10263 19.389 3.07759 19.389C3.05288 19.389 3.02817 19.3867 3.00379 19.3817C2.97942 19.3768 2.9557 19.3695 2.93263 19.36C2.90957 19.3508 2.88783 19.3389 2.86708 19.3251C2.84632 19.3112 2.82721 19.2957 2.80975 19.2783C2.79196 19.2605 2.77648 19.2414 2.76264 19.221C2.74881 19.2002 2.73695 19.1785 2.72772 19.1554C2.71817 19.1323 2.71092 19.1089 2.70598 19.0846C2.70104 19.0602 2.69873 19.0355 2.69873 19.0108C2.69873 18.9857 2.70104 18.9614 2.70598 18.937C2.71092 18.9126 2.71817 18.8889 2.72772 18.8658C2.73695 18.8431 2.74881 18.8213 2.76264 18.8006C2.77648 18.7798 2.79196 18.7607 2.80975 18.7433C2.82721 18.7258 2.84632 18.71 2.86708 18.6962C2.88783 18.6823 2.90957 18.6708 2.93263 18.6612C2.9557 18.6517 2.97942 18.6448 3.00379 18.6398C3.02817 18.6349 3.05288 18.6326 3.07759 18.6326C3.10263 18.6326 3.12701 18.6349 3.15139 18.6398C3.17609 18.6448 3.19948 18.6517 3.22254 18.6612C3.24561 18.6708 3.26735 18.6823 3.2881 18.6962C3.30886 18.71 3.32797 18.7258 3.34543 18.7433C3.36322 18.7607 3.3787 18.7798 3.39254 18.8006C3.40637 18.8213 3.41823 18.8431 3.42779 18.8658C3.43734 18.8889 3.44426 18.9126 3.4492 18.937C3.45414 18.9614 3.45645 18.9857 3.45645 19.0108Z"
                                                        fill="white" />
                                                    <path
                                                        d="M13.7643 17.0176C12.6633 17.0176 11.7676 17.912 11.7676 19.0107C11.7676 20.1097 12.6633 21.0038 13.7643 21.0038C14.865 21.0038 15.7608 20.1097 15.7608 19.0107C15.7608 17.912 14.865 17.0176 13.7643 17.0176ZM14.8732 19.0107C14.8732 19.6215 14.3758 20.118 13.7643 20.118C13.1526 20.118 12.6551 19.6215 12.6551 19.0107C12.6551 18.4003 13.1526 17.9035 13.7643 17.9035C14.3758 17.9035 14.8732 18.4003 14.8732 19.0107Z"
                                                        fill="white" />
                                                    <path
                                                        d="M14.1428 19.0108C14.1428 19.0355 14.1402 19.0602 14.1356 19.0846C14.1306 19.1089 14.1234 19.1323 14.1138 19.1554C14.1043 19.1785 14.0927 19.2002 14.0789 19.221C14.0651 19.2414 14.0493 19.2605 14.0318 19.2783C14.014 19.2957 13.9949 19.3112 13.9741 19.3251C13.9537 19.3389 13.9316 19.3508 13.9089 19.36C13.8858 19.3695 13.8621 19.3768 13.8377 19.3817C13.8134 19.3867 13.7887 19.389 13.764 19.389C13.7389 19.389 13.7142 19.3867 13.6898 19.3817C13.6655 19.3768 13.6417 19.3695 13.6187 19.36C13.5959 19.3508 13.5739 19.3389 13.5534 19.3251C13.5327 19.3112 13.5136 19.2957 13.4958 19.2783C13.4783 19.2605 13.4625 19.2414 13.4487 19.221C13.4348 19.2002 13.4233 19.1785 13.4138 19.1554C13.4042 19.1323 13.397 19.1089 13.3923 19.0846C13.3874 19.0602 13.3848 19.0355 13.3848 19.0108C13.3848 18.9857 13.3874 18.9614 13.3923 18.937C13.397 18.9126 13.4042 18.8889 13.4138 18.8658C13.4233 18.8431 13.4348 18.8213 13.4487 18.8006C13.4625 18.7798 13.4783 18.7607 13.4958 18.7433C13.5136 18.7258 13.5327 18.71 13.5534 18.6962C13.5739 18.6823 13.5959 18.6708 13.6187 18.6612C13.6417 18.6517 13.6655 18.6448 13.6898 18.6398C13.7142 18.6349 13.7389 18.6326 13.764 18.6326C13.7887 18.6326 13.8134 18.6349 13.8377 18.6398C13.8621 18.6448 13.8858 18.6517 13.9089 18.6612C13.9316 18.6708 13.9537 18.6823 13.9741 18.6962C13.9949 18.71 14.014 18.7258 14.0318 18.7433C14.0493 18.7607 14.0651 18.7798 14.0789 18.8006C14.0927 18.8213 14.1043 18.8431 14.1138 18.8658C14.1234 18.8889 14.1306 18.9126 14.1356 18.937C14.1402 18.9614 14.1428 18.9857 14.1428 19.0108Z"
                                                        fill="white" />
                                                    <path
                                                        d="M25.469 2.65186C25.1946 2.65153 24.9215 2.66932 24.6493 2.70523C24.3772 2.74081 24.1087 2.79451 23.8439 2.866C23.579 2.93716 23.32 3.02578 23.0667 3.1312C22.8134 3.23695 22.5683 3.35884 22.3314 3.49688C22.0942 3.63492 21.8672 3.78811 21.6504 3.95612C21.4337 4.12447 21.2287 4.30599 21.036 4.50135C20.8433 4.69638 20.6644 4.9036 20.499 5.12235C20.3336 5.34143 20.1834 5.57007 20.0483 5.80891C19.9133 6.04776 19.7943 6.29451 19.6919 6.54884C19.5894 6.8035 19.5044 7.06376 19.4362 7.32962C19.3684 7.59515 19.3183 7.86431 19.2857 8.13676C19.2534 8.4092 19.2392 8.68264 19.2429 8.95707C19.2468 9.23116 19.2686 9.50427 19.3084 9.77573C19.3486 10.0472 19.4063 10.3147 19.4814 10.5786C19.5568 10.8421 19.6494 11.1001 19.7588 11.3515C19.8681 11.6032 19.9937 11.8463 20.1353 12.0815L19.2574 14.7144C19.2501 14.7368 19.2452 14.7595 19.2432 14.7829C19.2412 14.8067 19.2422 14.8297 19.2458 14.8531C19.2491 14.8762 19.2554 14.8986 19.2643 14.9203C19.2732 14.9421 19.2847 14.9625 19.2982 14.9816C19.312 15.0007 19.3279 15.0178 19.3456 15.0333C19.3634 15.0485 19.3829 15.0616 19.4036 15.0722C19.4247 15.0831 19.4465 15.091 19.4695 15.0966C19.4922 15.1022 19.5153 15.1048 19.539 15.1048C19.571 15.1048 19.6023 15.0999 19.6326 15.0896L22.2658 14.212C22.3683 14.2733 22.4724 14.3319 22.5781 14.3873C22.6839 14.443 22.791 14.4953 22.8997 14.5447C23.0084 14.5938 23.1188 14.6403 23.2301 14.6831C23.3415 14.7263 23.4541 14.7658 23.5678 14.8024C23.6814 14.8389 23.7961 14.8722 23.9117 14.9022C24.0274 14.9318 24.1437 14.9585 24.2609 14.9819C24.3779 15.005 24.4958 15.0247 24.6141 15.0412C24.7324 15.0577 24.851 15.0709 24.9699 15.0804C25.0892 15.09 25.2084 15.0962 25.3277 15.0989C25.4469 15.1015 25.5665 15.1008 25.6858 15.0969C25.805 15.0926 25.9243 15.085 26.0432 15.0742C26.1621 15.0633 26.2807 15.0488 26.3987 15.031C26.517 15.0132 26.6342 14.9921 26.7512 14.9674C26.8681 14.943 26.9841 14.915 27.0994 14.8837C27.2147 14.8524 27.329 14.8179 27.442 14.7803C27.5554 14.7424 27.6677 14.7012 27.7784 14.6571C27.8894 14.6126 27.9988 14.5652 28.1072 14.5148C28.2152 14.464 28.322 14.4107 28.4271 14.3537C28.5322 14.297 28.6356 14.2374 28.7371 14.1748C28.8389 14.1122 28.9387 14.0466 29.0365 13.9781C29.1344 13.9096 29.2303 13.8384 29.3241 13.7646C29.4177 13.6908 29.5093 13.6141 29.5989 13.535C29.6882 13.4556 29.7751 13.3739 29.8598 13.2899C29.9445 13.2056 30.0268 13.1189 30.1066 13.03C30.1863 12.941 30.2634 12.8501 30.3378 12.7565C30.4123 12.6633 30.4838 12.5678 30.553 12.4702C30.6218 12.3727 30.688 12.2732 30.7513 12.1721C30.8142 12.0706 30.8745 11.9678 30.9318 11.8631C30.9891 11.758 31.0435 11.6519 31.0946 11.5439C31.146 11.4361 31.1941 11.3268 31.2389 11.2161C31.2837 11.1054 31.3255 10.9934 31.3637 10.8804C31.4023 10.7674 31.4375 10.6534 31.4695 10.5381C31.5011 10.4231 31.5298 10.3071 31.5551 10.1905C31.5802 10.0739 31.6019 9.95627 31.6204 9.83833C31.6391 9.72039 31.654 9.60212 31.6658 9.48319C31.6774 9.36426 31.6856 9.24533 31.6902 9.12574C31.6951 9.00648 31.6965 8.88723 31.6945 8.76764C31.6922 8.64838 31.6869 8.52912 31.678 8.40986C31.6688 8.29093 31.6566 8.17234 31.6408 8.05374C31.625 7.93547 31.6059 7.81753 31.5831 7.70024C31.5607 7.58296 31.5347 7.46667 31.5054 7.3507C31.4764 7.23507 31.4438 7.12009 31.4079 7.00611C31.372 6.89212 31.3328 6.77945 31.2903 6.66777C31.2481 6.55609 31.2026 6.44572 31.1539 6.33668C31.1051 6.22763 31.0531 6.12024 30.9984 6.01415C30.9434 5.90807 30.8854 5.80364 30.8244 5.70118C30.7635 5.5984 30.6999 5.49726 30.633 5.39843C30.5665 5.29926 30.497 5.20241 30.4245 5.1072C30.3523 5.01232 30.2772 4.91942 30.1995 4.82849C30.1217 4.73789 30.0417 4.6496 29.959 4.56329C29.8763 4.4773 29.791 4.39362 29.7033 4.31225C29.616 4.23121 29.5261 4.15247 29.4338 4.07637C29.3419 4.0006 29.2477 3.92713 29.1512 3.85663C29.055 3.7858 28.9568 3.71827 28.8567 3.65304C28.7562 3.58814 28.6544 3.5262 28.5506 3.46723C28.4468 3.40793 28.3414 3.35193 28.2343 3.29889C28.1273 3.24585 28.0189 3.1961 27.9089 3.14932C27.7992 3.10254 27.6881 3.05872 27.5755 3.01853C27.4631 2.97801 27.3498 2.94111 27.2351 2.90718C27.1208 2.87325 27.0052 2.84294 26.8889 2.81559C26.7726 2.78825 26.6557 2.76453 26.538 2.7441C26.4204 2.72368 26.3022 2.70655 26.1836 2.69271C26.065 2.6792 25.946 2.66899 25.8268 2.66207C25.7075 2.65515 25.5883 2.65186 25.469 2.65186ZM25.469 14.5118C24.9363 14.5115 24.4145 14.4367 23.9032 14.2881C23.3919 14.1392 22.9115 13.9218 22.4622 13.6361C22.4137 13.6055 22.3607 13.5904 22.3034 13.5904C22.2714 13.59 22.2401 13.5953 22.2098 13.6055L20.0075 14.3395L20.7415 12.1375C20.7557 12.0953 20.7599 12.0522 20.7547 12.0077C20.7491 11.9636 20.7346 11.9227 20.7109 11.8852C20.6558 11.7979 20.6035 11.7092 20.5531 11.619C20.503 11.5287 20.4555 11.4374 20.4104 11.3445C20.3653 11.252 20.3228 11.1581 20.2826 11.0629C20.2427 10.9677 20.2055 10.8715 20.1709 10.7746C20.136 10.6774 20.104 10.5792 20.0747 10.4804C20.0457 10.3816 20.019 10.2818 19.9953 10.1816C19.9716 10.0811 19.9505 9.98032 19.9321 9.87852C19.9139 9.77705 19.8985 9.67525 19.8859 9.5728C19.8731 9.47034 19.8632 9.36788 19.8563 9.26477C19.8494 9.16198 19.8451 9.05887 19.8438 8.95575C19.8424 8.85263 19.8438 8.74952 19.8484 8.6464C19.8527 8.54329 19.8596 8.4405 19.8698 8.33805C19.8797 8.23526 19.8925 8.1328 19.908 8.031C19.9235 7.92888 19.9419 7.82741 19.9634 7.7266C19.9844 7.62579 20.0082 7.52531 20.0348 7.42582C20.0615 7.326 20.0912 7.22716 20.1231 7.12932C20.1554 7.03114 20.19 6.93429 20.2276 6.83809C20.2651 6.74189 20.305 6.64701 20.3478 6.55312C20.3903 6.45923 20.4358 6.36633 20.4835 6.27507C20.5313 6.18349 20.5814 6.09355 20.6341 6.00493C20.6868 5.91631 20.7422 5.82901 20.7995 5.74335C20.8571 5.65803 20.9168 5.57402 20.979 5.49166C21.0413 5.4093 21.1055 5.32858 21.1721 5.24985C21.2386 5.17111 21.3071 5.09402 21.378 5.01924C21.4488 4.94412 21.5216 4.87099 21.5964 4.80016C21.6712 4.729 21.7479 4.66014 21.8267 4.59327C21.9051 4.52639 21.9855 4.46182 22.0675 4.39955C22.1499 4.33696 22.2335 4.277 22.3189 4.21902C22.4045 4.16137 22.4915 4.10602 22.5798 4.05298C22.6684 3.99994 22.7583 3.94954 22.8496 3.90144C22.9409 3.85334 23.0334 3.80788 23.127 3.76472C23.2209 3.72189 23.3158 3.68137 23.4116 3.64381C23.5078 3.60593 23.6047 3.57068 23.7025 3.53839C23.8004 3.50611 23.8992 3.47613 23.9987 3.44911C24.0982 3.4221 24.1987 3.39805 24.2995 3.3763C24.4003 3.35489 24.5018 3.33611 24.6036 3.3203C24.7057 3.30449 24.8078 3.29131 24.9106 3.2811C25.0131 3.27055 25.1158 3.26331 25.219 3.25869C25.3221 3.25375 25.4252 3.2521 25.5283 3.25309C25.6314 3.25408 25.7345 3.25803 25.8373 3.26462C25.9404 3.27121 26.0429 3.28077 26.1453 3.29329C26.2478 3.30547 26.3499 3.32063 26.4514 3.33842C26.5529 3.35654 26.654 3.37729 26.7545 3.40068C26.855 3.42407 26.9545 3.45043 27.0536 3.47942C27.1525 3.50841 27.2506 3.54004 27.3478 3.5743C27.4453 3.60856 27.5415 3.64579 27.6367 3.68532C27.7319 3.72486 27.8258 3.76735 27.9187 3.81216C28.0116 3.85696 28.1032 3.90407 28.1938 3.95415C28.2841 4.00389 28.3727 4.05628 28.4603 4.11096C28.5476 4.16565 28.6336 4.22264 28.718 4.28227C28.802 4.34157 28.8847 4.40351 28.9657 4.46742C29.0464 4.53133 29.1255 4.59755 29.2029 4.66607C29.28 4.73427 29.3554 4.80477 29.4289 4.87725C29.502 4.94972 29.5735 5.02418 29.6427 5.10061C29.7122 5.17704 29.7791 5.25512 29.8443 5.33517C29.9092 5.41523 29.9718 5.49726 30.0324 5.58061C30.0931 5.66429 30.151 5.74928 30.207 5.83626C30.2627 5.9229 30.3161 6.01119 30.3672 6.1008C30.4182 6.19041 30.4667 6.28133 30.5124 6.37391C30.5586 6.46615 30.6017 6.55971 30.6426 6.65459C30.6834 6.74914 30.7216 6.84501 30.7572 6.94187C30.7928 7.03872 30.8257 7.13624 30.8557 7.23507C30.886 7.33357 30.9134 7.43307 30.9381 7.53322C30.9628 7.63337 30.9849 7.73418 31.004 7.83532C31.0234 7.93678 31.0396 8.03858 31.0534 8.14071C31.0669 8.24317 31.0778 8.34562 31.0857 8.44841C31.0936 8.55119 31.0985 8.65431 31.1008 8.75743C31.1031 8.86054 31.1028 8.96366 31.0992 9.06677C31.0959 9.16989 31.0896 9.27267 31.0807 9.37546C31.0715 9.47825 31.0596 9.5807 31.0452 9.68283C31.0303 9.78496 31.0129 9.88643 30.9928 9.98757C30.9723 10.0887 30.9496 10.1892 30.9236 10.289C30.8979 10.3892 30.8696 10.488 30.8383 10.5865C30.807 10.6847 30.773 10.7822 30.7365 10.8787C30.6999 10.9749 30.6607 11.0704 30.6189 11.1647C30.577 11.2589 30.5325 11.3521 30.4858 11.444C30.439 11.5356 30.3896 11.6262 30.3375 11.7155C30.2855 11.8044 30.2314 11.8921 30.1744 11.9784C30.1178 12.0644 30.0588 12.149 29.9975 12.2317C29.9359 12.3148 29.8723 12.3958 29.8064 12.4752C29.7409 12.5546 29.6727 12.6323 29.6025 12.7081C29.5327 12.7835 29.4605 12.8573 29.3864 12.9292C29.3123 13.0007 29.2362 13.0705 29.1581 13.138C29.08 13.2056 29.0003 13.2708 28.9189 13.3337C28.8372 13.397 28.7539 13.4579 28.6692 13.5166C28.5842 13.5749 28.4979 13.6312 28.4096 13.6849C28.3216 13.7389 28.2324 13.7903 28.1414 13.8391C28.0508 13.8878 27.9586 13.9343 27.8654 13.9781C27.7718 14.0219 27.6773 14.0631 27.5817 14.102C27.4862 14.1405 27.3893 14.1764 27.2918 14.2097C27.1943 14.2433 27.0958 14.2739 26.9963 14.3016C26.8971 14.3296 26.7973 14.3547 26.6965 14.3774C26.5957 14.3998 26.4946 14.4192 26.3928 14.436C26.291 14.4532 26.1888 14.467 26.0864 14.4782C25.9839 14.4894 25.8811 14.498 25.778 14.5036C25.6752 14.5092 25.5721 14.5118 25.469 14.5118ZM25.7655 12.1398C25.7655 12.179 25.7579 12.2169 25.7428 12.2535C25.7276 12.2897 25.7062 12.3217 25.6785 12.3497C25.6509 12.3773 25.6186 12.3988 25.5823 12.4139C25.5461 12.4287 25.5082 12.4363 25.469 12.4363C25.4295 12.4363 25.3916 12.4287 25.3553 12.4139C25.3191 12.3988 25.2871 12.3773 25.2591 12.3497C25.2315 12.3217 25.2101 12.2897 25.1949 12.2535C25.1797 12.2169 25.1725 12.179 25.1725 12.1398C25.1725 12.1006 25.1797 12.0627 25.1949 12.0265C25.2101 11.9899 25.2315 11.958 25.2591 11.9303C25.2871 11.9023 25.3191 11.8809 25.3553 11.866C25.3916 11.8509 25.4295 11.8433 25.469 11.8433C25.5082 11.8433 25.5461 11.8509 25.5823 11.866C25.6186 11.8809 25.6509 11.9023 25.6785 11.9303C25.7062 11.958 25.7276 11.9899 25.7428 12.0265C25.7579 12.0627 25.7655 12.1006 25.7655 12.1398ZM27.5112 7.31842C27.5303 7.42516 27.5409 7.53223 27.5432 7.64028C27.5455 7.74867 27.5395 7.85607 27.5251 7.96347C27.5109 8.07054 27.4882 8.17596 27.4575 8.27973C27.4266 8.38318 27.388 8.48399 27.3416 8.5815C27.2951 8.67935 27.2414 8.77291 27.1805 8.86219C27.1195 8.95147 27.0523 9.03548 26.9782 9.11454C26.9041 9.19328 26.8247 9.26609 26.7393 9.33263C26.654 9.39885 26.5641 9.45848 26.4695 9.51119C26.3667 9.56193 26.2728 9.62551 26.1875 9.70194C26.1019 9.77837 26.0284 9.86501 25.9665 9.96121C25.9042 10.0577 25.8564 10.1605 25.8222 10.2699C25.7879 10.3793 25.7691 10.4913 25.7655 10.6059C25.7658 10.6465 25.7589 10.686 25.7441 10.7239C25.7296 10.7618 25.7085 10.7957 25.6812 10.8257C25.6535 10.8556 25.6212 10.8794 25.5846 10.8972C25.5481 10.9149 25.5095 10.9252 25.469 10.9281C25.4308 10.9311 25.3939 10.9261 25.358 10.914C25.3221 10.9014 25.2901 10.8827 25.2621 10.857C25.2341 10.8313 25.212 10.801 25.1966 10.7664C25.1811 10.7318 25.1728 10.6955 25.1725 10.6573V10.6059C25.1741 10.5223 25.1814 10.4392 25.1942 10.3569C25.2071 10.2745 25.2252 10.1931 25.2493 10.1131C25.273 10.033 25.302 9.95528 25.3366 9.87918C25.3708 9.80308 25.4104 9.72961 25.4545 9.65878C25.499 9.58795 25.5477 9.52075 25.6011 9.4565C25.6545 9.39226 25.7121 9.33197 25.7737 9.27564C25.8353 9.2193 25.9002 9.16725 25.9691 9.11981C26.0376 9.07237 26.1091 9.02955 26.1836 8.99166C26.2597 8.94982 26.3315 8.90139 26.3993 8.84703C26.4669 8.79235 26.5291 8.73239 26.5865 8.66683C26.6435 8.6016 26.6945 8.53143 26.7393 8.45697C26.7841 8.38252 26.822 8.30477 26.8533 8.22373C26.8843 8.14236 26.908 8.05934 26.9248 7.97401C26.9413 7.88868 26.9502 7.80237 26.9515 7.71573C26.9528 7.62875 26.9466 7.54244 26.9327 7.45646C26.9189 7.3708 26.8978 7.28679 26.8691 7.20476C26.8405 7.12273 26.8049 7.04366 26.7624 6.96789C26.7199 6.89212 26.6711 6.82063 26.6161 6.75342C26.5611 6.68622 26.5008 6.62428 26.4349 6.56762C26.3687 6.51095 26.2985 6.46055 26.2238 6.4164C26.149 6.37193 26.0709 6.3347 25.9895 6.30406C25.9081 6.27376 25.8245 6.25037 25.7391 6.23455C25.6538 6.21874 25.5675 6.2105 25.4805 6.20984C25.3936 6.20918 25.3072 6.2161 25.2216 6.2306C25.1359 6.24509 25.0523 6.26684 24.9706 6.29616C24.8885 6.32548 24.8098 6.36139 24.7343 6.40454C24.6589 6.4477 24.5877 6.49712 24.5209 6.55246C24.454 6.60814 24.3927 6.66909 24.3367 6.73531C24.2804 6.80185 24.2306 6.87268 24.1868 6.9478C24.1433 7.02291 24.1064 7.10132 24.0768 7.18302C24.0468 7.26439 24.0244 7.34807 24.0092 7.43372C23.9941 7.51938 23.9865 7.60536 23.9865 7.69234C23.9865 7.73154 23.9789 7.76943 23.9638 7.80599C23.9486 7.84223 23.9272 7.87419 23.8995 7.90219C23.8719 7.92987 23.8396 7.95128 23.8033 7.96643C23.7671 7.98126 23.7292 7.98884 23.69 7.98884C23.6505 7.98884 23.6126 7.98126 23.5764 7.96643C23.5401 7.95128 23.5082 7.92987 23.4802 7.90219C23.4525 7.87419 23.4311 7.84223 23.4159 7.80599C23.4008 7.76943 23.3935 7.73154 23.3935 7.69234C23.3932 7.62842 23.3961 7.56451 23.4021 7.5006C23.408 7.43669 23.4169 7.37344 23.4288 7.31051C23.4403 7.24726 23.4551 7.18499 23.4726 7.12339C23.49 7.06178 23.5105 7.00117 23.5335 6.94121C23.5569 6.88158 23.5826 6.82294 23.6113 6.76561C23.6399 6.70829 23.6709 6.65229 23.7048 6.59793C23.7384 6.54357 23.7747 6.49086 23.8136 6.43947C23.8521 6.3884 23.8929 6.33931 23.9361 6.29187C23.9793 6.24476 24.0247 6.1993 24.0722 6.15614C24.1196 6.11299 24.1687 6.07214 24.2201 6.03359C24.2711 5.99505 24.3239 5.95914 24.3785 5.9252C24.4329 5.8916 24.4889 5.86063 24.5462 5.83197C24.6039 5.80364 24.6625 5.77794 24.7222 5.75488C24.7818 5.73182 24.8427 5.7114 24.9043 5.69394C24.9659 5.67648 25.0282 5.66198 25.0915 5.65045C25.1544 5.63859 25.2176 5.63002 25.2815 5.62409C25.3455 5.61849 25.4094 5.61553 25.4733 5.61586C25.5375 5.61586 25.6014 5.61882 25.6653 5.62508C25.7289 5.63101 25.7925 5.63991 25.8554 5.6521C25.9184 5.66396 25.9806 5.67878 26.0422 5.69624C26.1038 5.71403 26.1645 5.73446 26.2241 5.75785C26.2837 5.78124 26.3424 5.80726 26.3997 5.83593C26.457 5.86459 26.5127 5.89588 26.567 5.92982C26.6214 5.96375 26.6741 5.99999 26.7252 6.03886C26.7762 6.07741 26.8253 6.11859 26.8724 6.16174C26.9199 6.20523 26.965 6.25069 27.0078 6.29813C27.051 6.34557 27.0915 6.39499 27.1301 6.44638C27.1686 6.49745 27.2045 6.55049 27.2381 6.60518C27.2717 6.65953 27.3027 6.71587 27.331 6.77319C27.3593 6.83051 27.385 6.88915 27.4078 6.94911C27.4308 7.00907 27.4509 7.06969 27.4681 7.13162C27.4855 7.19323 27.4997 7.2555 27.5112 7.31842Z"
                                                        fill="white" />
                                                </svg>

                                                <span style="color:white"> {{ __('messages.use') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="37" height="23" viewBox="0 0 37 23"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M16.609 10.7529C16.6104 9.56826 16.6128 8.38584 16.615 7.20359C16.619 5.27164 16.6228 3.33968 16.6236 1.39878C16.6239 1.21774 16.6139 1.05513 16.6058 0.926471C16.5881 0.635565 16.5776 0.466021 16.7015 0.280783C16.8891 0.000825978 17.1252 0.000825945 17.693 0.000825945H26.0554C26.2645 0.000825945 26.2176 0.00100845 26.2319 0.00100845C26.5644 -0.00282406 26.7193 -0.00428408 26.8943 0.165077C27.0433 0.309253 27.061 0.446493 27.0944 0.70382C27.1031 0.772075 27.1143 0.856756 27.1389 1.0002L29.222 13.0807L28.4168 13.2179L26.3339 1.13762C26.3145 1.02593 26.2987 0.904206 26.2862 0.805838C26.2857 0.802736 26.2857 0.799998 26.2857 0.797443C26.2773 0.807846 26.2633 0.815328 26.2384 0.815511C26.1183 0.816606 26.1298 0.818248 26.0554 0.818248H17.693C17.4315 0.818248 17.4351 0.65053 17.3787 0.734298C17.3486 0.779558 17.4134 0.758935 17.4207 0.878473C17.4284 1.00732 17.4384 1.17011 17.4384 1.39878C17.4373 3.33968 17.4337 5.27164 17.4298 7.20359C17.4277 8.38584 17.4251 9.56826 17.4235 10.7529H16.609ZM26.3255 0.749628C26.2852 0.71039 26.3008 0.743423 26.295 0.77536C26.3169 0.76003 26.3665 0.789231 26.3255 0.749628Z"
                                                        fill="white" />
                                                    <mask id="mask0_24_941" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="30" y="0" width="8"
                                                        height="18">
                                                        <path d="M30.8638 0.104004H37.0004V17.2547H30.8638V0.104004Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_24_941)">
                                                        <path
                                                            d="M31.683 0.103638V16.5556H37.0007V17.2451H30.8652V0.103638H31.683Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M29.4521 17.7538V13.5581H21.1368V12.3505C21.1368 12.0242 21.0029 11.7269 20.7872 11.5114C20.5711 11.2957 20.2742 11.1615 19.9477 11.1615H14.3719C14.0452 11.1615 13.7479 11.2957 13.5322 11.5114C13.3165 11.7269 13.1825 12.0242 13.1825 12.3505V19.0819C13.1825 19.3648 13.2988 19.6223 13.4857 19.8092C13.6725 19.996 13.9299 20.1119 14.2128 20.1119H14.7769V20.9294H14.2128C13.7041 20.9294 13.2418 20.7217 12.9075 20.3871C12.5724 20.0524 12.3647 19.5903 12.3647 19.0819V12.3505C12.3647 11.7983 12.5905 11.2968 12.954 10.933C13.3176 10.5697 13.8195 10.3439 14.3719 10.3439H19.9477C20.4999 10.3439 21.0014 10.5697 21.3653 10.9334C21.7289 11.2968 21.955 11.7985 21.955 12.3505V12.7405H30.2699V17.7538H29.4521ZM18.2482 20.1119V20.9294H23.4822V20.1119H18.2482Z"
                                                        fill="white" />
                                                    <mask id="mask1_24_941" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="22" y="14" width="9"
                                                        height="9">
                                                        <path d="M22.5947 14.8252H30.4437V22.6645H22.5947V14.8252Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_24_941)">
                                                        <path
                                                            d="M26.5061 15.6649C25.6522 15.6649 24.8791 16.0109 24.3197 16.5703C23.76 17.1295 23.414 17.9024 23.414 18.7559C23.414 19.6095 23.76 20.3824 24.3197 20.9416C24.8791 21.5009 25.6522 21.847 26.5061 21.847C27.3598 21.847 28.1331 21.5009 28.6925 20.9416C29.252 20.3824 29.5982 19.6095 29.5982 18.7559C29.5982 17.9024 29.252 17.1295 28.6925 16.5703C28.1331 16.0109 27.3598 15.6649 26.5061 15.6649ZM23.7412 15.992C24.4489 15.2848 25.4264 14.8473 26.5061 14.8473C27.5856 14.8473 28.5632 15.2848 29.271 15.992C29.9784 16.6995 30.416 17.6768 30.416 18.7559C30.416 19.8354 29.9784 20.8124 29.271 21.5199C28.5632 22.2271 27.5856 22.6646 26.5061 22.6646C25.4264 22.6646 24.4489 22.2271 23.7412 21.5199C23.0338 20.8124 22.5962 19.8353 22.5962 18.7559C22.5962 17.6768 23.0338 16.6995 23.7412 15.992Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M26.506 18.334C26.3896 18.334 26.2839 18.3815 26.2076 18.4578C26.1314 18.5339 26.0839 18.6395 26.0839 18.756C26.0839 18.8728 26.1314 18.9781 26.2076 19.0542C26.2839 19.1305 26.3896 19.1779 26.506 19.1779C26.6225 19.1779 26.7281 19.1305 26.8044 19.0542C26.8807 18.9781 26.928 18.8728 26.928 18.756C26.928 18.6395 26.8807 18.5339 26.8044 18.4578C26.7281 18.3815 26.6225 18.334 26.506 18.334ZM25.6293 17.8796C25.8538 17.6555 26.1638 17.5166 26.506 17.5166C26.8482 17.5166 27.1583 17.6555 27.3826 17.8796C27.6069 18.1039 27.7459 18.414 27.7459 18.756C27.7459 19.0982 27.6069 19.408 27.3826 19.6323C27.1583 19.8566 26.8482 19.9955 26.506 19.9955C26.1635 19.9955 25.8538 19.8566 25.6293 19.6323C25.405 19.408 25.2661 19.0982 25.2661 18.756C25.2661 18.414 25.405 18.1039 25.6293 17.8796Z"
                                                        fill="white" />
                                                    <mask id="mask2_24_941" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="14" y="18" width="5"
                                                        height="5">
                                                        <path d="M14.3521 18.376H18.6691V22.6646H14.3521V18.376Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask2_24_941)">
                                                        <path
                                                            d="M16.5122 19.1942C16.1458 19.1942 15.8142 19.3427 15.574 19.5827C15.3338 19.8225 15.1855 20.1543 15.1855 20.5206C15.1855 20.8869 15.3338 21.2183 15.574 21.4585C15.8142 21.6984 16.1458 21.8468 16.5122 21.8468C16.8785 21.8468 17.2105 21.6984 17.4503 21.4585C17.6905 21.2183 17.8388 20.8869 17.8388 20.5206C17.8388 20.1543 17.6905 19.8225 17.4503 19.5827C17.2105 19.3427 16.8785 19.1942 16.5122 19.1942ZM14.9958 19.0045C15.3838 18.6165 15.92 18.3766 16.5122 18.3766C17.1043 18.3766 17.6406 18.6165 18.0286 19.0045C18.4168 19.3925 18.657 19.9287 18.657 20.5206C18.657 21.1124 18.4168 21.6486 18.0286 22.0364C17.6406 22.4242 17.1043 22.6644 16.5122 22.6644C15.92 22.6644 15.3838 22.4242 14.9958 22.0364C14.6075 21.6486 14.3677 21.1124 14.3677 20.5206C14.3677 19.9287 14.6075 19.3925 14.9958 19.0045Z"
                                                            fill="white" />
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M16.5127 19.9868C16.2176 19.9868 15.9785 20.2259 15.9785 20.5208C15.9785 20.8157 16.2176 21.0548 16.5127 21.0548C16.8076 21.0548 17.0467 20.8157 17.0467 20.5208C17.0467 20.2259 16.8076 19.9868 16.5127 19.9868Z"
                                                        fill="white" />
                                                    <path
                                                        d="M22.0852 6.96909C22.09 6.97602 23.7102 9.15527 23.4571 11.3126H26.1959V12.13H22.4327L22.5705 11.6157C23.0879 9.68598 21.4319 7.45782 21.4268 7.45144L22.0852 6.96909Z"
                                                        fill="white" />
                                                    <mask id="mask3_24_941" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="13"
                                                        height="7">
                                                        <path d="M0 0.212646H12.1316V6.51608H0V0.212646Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask3_24_941)">
                                                        <mask id="path-13-inside-1_24_941" fill="white">
                                                            <path
                                                                d="M12.0202 3.35682C12.0202 3.40699 12.0178 3.45716 12.013 3.50733C12.0083 3.55739 12.0011 3.60744 11.9915 3.65738C11.9819 3.70732 11.97 3.75714 11.9557 3.80673C11.9414 3.85644 11.9247 3.9058 11.9057 3.95505C11.8866 4.00429 11.8653 4.05319 11.8416 4.10186C11.8179 4.15053 11.792 4.19897 11.7636 4.24694C11.7353 4.29491 11.7047 4.34254 11.6719 4.38982C11.639 4.4371 11.6039 4.48392 11.5665 4.53027C11.5293 4.57663 11.4898 4.62252 11.4481 4.66784C11.4063 4.71315 11.3625 4.75801 11.3165 4.80228C11.2706 4.84656 11.2225 4.89014 11.1723 4.93326C11.1223 4.97626 11.07 5.01868 11.0159 5.06041C10.9617 5.10215 10.9055 5.14307 10.8475 5.18341C10.7894 5.22376 10.7294 5.26329 10.6675 5.30202C10.6057 5.34086 10.542 5.37889 10.4766 5.416C10.411 5.45322 10.3437 5.48952 10.2748 5.52501C10.2058 5.5605 10.1353 5.59506 10.0631 5.62882C9.99069 5.66246 9.91693 5.69529 9.84156 5.72708C9.76619 5.75898 9.68932 5.78973 9.61094 5.81967C9.53257 5.84962 9.45292 5.87852 9.37177 5.90637C9.29073 5.93423 9.20831 5.96105 9.12473 5.98683C9.04104 6.01261 8.95619 6.03735 8.87018 6.06105C8.78417 6.08474 8.69713 6.10729 8.60892 6.12867C8.52084 6.15018 8.43171 6.17052 8.34154 6.18971C8.25149 6.2089 8.16051 6.22693 8.06873 6.24381C7.97682 6.2608 7.88423 6.27653 7.79094 6.29109C7.69765 6.30566 7.60367 6.31907 7.50911 6.3312C7.41443 6.34346 7.31929 6.35444 7.22369 6.36415C7.12809 6.37398 7.03203 6.38253 6.9355 6.38993C6.83909 6.39733 6.74233 6.40345 6.64523 6.40831C6.54813 6.41328 6.45091 6.41698 6.35357 6.41941C6.25612 6.42183 6.15867 6.42311 6.0611 6.42311C5.96365 6.42311 5.8662 6.42183 5.76875 6.41941C5.6713 6.41698 5.57408 6.41328 5.47709 6.40831C5.37999 6.40345 5.28323 6.39733 5.18671 6.38993C5.0903 6.38253 4.99423 6.37398 4.89863 6.36415C4.80292 6.35444 4.70778 6.34334 4.61322 6.3312C4.51866 6.31907 4.42467 6.30566 4.33127 6.29109C4.23798 6.27653 4.14538 6.2608 4.0536 6.24381C3.96181 6.22693 3.87084 6.2089 3.78067 6.18971C3.69061 6.17052 3.60149 6.15018 3.51328 6.12867C3.4252 6.10729 3.33804 6.08474 3.25203 6.06105C3.16602 6.03735 3.08117 6.01261 2.99759 5.98683C2.9139 5.96105 2.83159 5.93423 2.75044 5.90637C2.66941 5.87852 2.58964 5.84962 2.51138 5.81967C2.433 5.78973 2.35613 5.75898 2.28076 5.72708C2.20539 5.69529 2.13152 5.66246 2.05927 5.62882C1.98702 5.59506 1.91639 5.5605 1.84749 5.52501C1.77848 5.48952 1.71132 5.45322 1.64577 5.416C1.58023 5.37889 1.51665 5.34086 1.45468 5.30202C1.39284 5.26329 1.33284 5.22376 1.27481 5.18341C1.21666 5.14307 1.1606 5.10215 1.10638 5.06041C1.05217 5.01868 1.00003 4.97626 0.94986 4.93326C0.899689 4.89014 0.851715 4.84656 0.805707 4.80228C0.759698 4.75801 0.715886 4.71315 0.67427 4.66784C0.632538 4.62252 0.593003 4.57663 0.555665 4.53027C0.518326 4.48392 0.483299 4.4371 0.450469 4.38982C0.417523 4.34254 0.387004 4.29491 0.358683 4.24694C0.330361 4.19897 0.304351 4.15053 0.280653 4.10186C0.256955 4.05319 0.235569 4.00429 0.21661 3.95505C0.197536 3.9058 0.18089 3.85644 0.166556 3.80673C0.152221 3.75714 0.140314 3.70732 0.13072 3.65738C0.12124 3.60744 0.114073 3.55739 0.109218 3.50733C0.104478 3.45716 0.102051 3.40699 0.102051 3.35682C0.102051 3.30665 0.104478 3.25648 0.109218 3.20642C0.114073 3.15625 0.12124 3.1062 0.13072 3.05626C0.140314 3.00632 0.152221 2.95661 0.166556 2.90691C0.18089 2.85731 0.197536 2.80784 0.21661 2.75871C0.235569 2.70946 0.256955 2.66045 0.280653 2.61178C0.304351 2.56311 0.330361 2.51479 0.358683 2.46682C0.387004 2.41873 0.417523 2.3711 0.450469 2.32382C0.483299 2.27665 0.518326 2.22984 0.555665 2.18348C0.593003 2.13713 0.632538 2.09123 0.67427 2.04592C0.715886 2.00049 0.759698 1.95563 0.805707 1.91147C0.851715 1.8672 0.899689 1.8235 0.94986 1.7805C1.00003 1.7375 1.05217 1.69507 1.10638 1.65334C1.1606 1.61161 1.21666 1.57057 1.27481 1.53034C1.33284 1.49 1.39284 1.45046 1.45468 1.41162C1.51665 1.3729 1.58023 1.33486 1.64577 1.29764C1.71132 1.26053 1.77848 1.22412 1.84749 1.18863C1.91639 1.15326 1.98702 1.11858 2.05927 1.08494C2.13152 1.05118 2.20539 1.01847 2.28076 0.98656C2.35613 0.95477 2.433 0.923905 2.51138 0.893965C2.58964 0.86414 2.66941 0.83524 2.75044 0.807381C2.83159 0.779521 2.9139 0.752586 2.99759 0.726808C3.08117 0.701029 3.16602 0.67629 3.25203 0.652708C3.33804 0.62901 3.4252 0.606468 3.51328 0.584967C3.60149 0.563581 3.69061 0.543235 3.78067 0.524046C3.87084 0.504856 3.96181 0.486707 4.0536 0.469829C4.14538 0.452952 4.23798 0.43723 4.33127 0.422664C4.42467 0.408099 4.51866 0.394689 4.61322 0.382551C4.70778 0.370298 4.80292 0.359316 4.89863 0.34949C4.99423 0.339779 5.0903 0.331109 5.18671 0.323827C5.28323 0.316428 5.37999 0.310301 5.47709 0.305331C5.57408 0.300475 5.6713 0.296776 5.76875 0.294349C5.8662 0.291805 5.96365 0.290649 6.0611 0.290649C6.15867 0.290649 6.25612 0.291805 6.35357 0.294349C6.45091 0.296776 6.54813 0.300475 6.64523 0.305331C6.74233 0.310301 6.83909 0.316428 6.9355 0.323827C7.03203 0.331109 7.12809 0.339779 7.22369 0.34949C7.31929 0.359316 7.41443 0.370298 7.50911 0.382551C7.60367 0.394689 7.69765 0.408099 7.79094 0.422664C7.88423 0.43723 7.97682 0.452952 8.06873 0.469829C8.16051 0.486707 8.25149 0.504856 8.34154 0.524046C8.43171 0.543235 8.52084 0.563581 8.60892 0.584967C8.69713 0.606468 8.78417 0.62901 8.87018 0.652708C8.95619 0.67629 9.04104 0.701029 9.12473 0.726808C9.20831 0.752586 9.29073 0.779521 9.37177 0.807381C9.45292 0.83524 9.53257 0.86414 9.61094 0.893965C9.68932 0.923905 9.76619 0.95477 9.84156 0.98656C9.91693 1.01847 9.99069 1.05118 10.0631 1.08494C10.1353 1.11858 10.2058 1.15326 10.2748 1.18863C10.3437 1.22412 10.411 1.26053 10.4766 1.29764C10.542 1.33486 10.6057 1.3729 10.6675 1.41162C10.7294 1.45046 10.7894 1.49 10.8475 1.53034C10.9055 1.57057 10.9617 1.61161 11.0159 1.65334C11.07 1.69507 11.1223 1.7375 11.1723 1.7805C11.2225 1.8235 11.2706 1.8672 11.3165 1.91147C11.3625 1.95563 11.4063 2.00049 11.4481 2.04592C11.4898 2.09123 11.5293 2.13713 11.5665 2.18348C11.6039 2.22984 11.639 2.27665 11.6719 2.32382C11.7047 2.3711 11.7353 2.41873 11.7636 2.46682C11.792 2.51479 11.8179 2.56311 11.8416 2.61178C11.8653 2.66045 11.8866 2.70946 11.9057 2.75871C11.9247 2.80784 11.9414 2.85731 11.9557 2.90691C11.97 2.95661 11.9819 3.00632 11.9915 3.05626C12.0011 3.1062 12.0083 3.15625 12.013 3.20642C12.0178 3.25648 12.0202 3.30665 12.0202 3.35682Z" />
                                                        </mask>
                                                        <path
                                                            d="M12.0202 3.35682C12.0202 3.40699 12.0178 3.45716 12.013 3.50733C12.0083 3.55739 12.0011 3.60744 11.9915 3.65738C11.9819 3.70732 11.97 3.75714 11.9557 3.80673C11.9414 3.85644 11.9247 3.9058 11.9057 3.95505C11.8866 4.00429 11.8653 4.05319 11.8416 4.10186C11.8179 4.15053 11.792 4.19897 11.7636 4.24694C11.7353 4.29491 11.7047 4.34254 11.6719 4.38982C11.639 4.4371 11.6039 4.48392 11.5665 4.53027C11.5293 4.57663 11.4898 4.62252 11.4481 4.66784C11.4063 4.71315 11.3625 4.75801 11.3165 4.80228C11.2706 4.84656 11.2225 4.89014 11.1723 4.93326C11.1223 4.97626 11.07 5.01868 11.0159 5.06041C10.9617 5.10215 10.9055 5.14307 10.8475 5.18341C10.7894 5.22376 10.7294 5.26329 10.6675 5.30202C10.6057 5.34086 10.542 5.37889 10.4766 5.416C10.411 5.45322 10.3437 5.48952 10.2748 5.52501C10.2058 5.5605 10.1353 5.59506 10.0631 5.62882C9.99069 5.66246 9.91693 5.69529 9.84156 5.72708C9.76619 5.75898 9.68932 5.78973 9.61094 5.81967C9.53257 5.84962 9.45292 5.87852 9.37177 5.90637C9.29073 5.93423 9.20831 5.96105 9.12473 5.98683C9.04104 6.01261 8.95619 6.03735 8.87018 6.06105C8.78417 6.08474 8.69713 6.10729 8.60892 6.12867C8.52084 6.15018 8.43171 6.17052 8.34154 6.18971C8.25149 6.2089 8.16051 6.22693 8.06873 6.24381C7.97682 6.2608 7.88423 6.27653 7.79094 6.29109C7.69765 6.30566 7.60367 6.31907 7.50911 6.3312C7.41443 6.34346 7.31929 6.35444 7.22369 6.36415C7.12809 6.37398 7.03203 6.38253 6.9355 6.38993C6.83909 6.39733 6.74233 6.40345 6.64523 6.40831C6.54813 6.41328 6.45091 6.41698 6.35357 6.41941C6.25612 6.42183 6.15867 6.42311 6.0611 6.42311C5.96365 6.42311 5.8662 6.42183 5.76875 6.41941C5.6713 6.41698 5.57408 6.41328 5.47709 6.40831C5.37999 6.40345 5.28323 6.39733 5.18671 6.38993C5.0903 6.38253 4.99423 6.37398 4.89863 6.36415C4.80292 6.35444 4.70778 6.34334 4.61322 6.3312C4.51866 6.31907 4.42467 6.30566 4.33127 6.29109C4.23798 6.27653 4.14538 6.2608 4.0536 6.24381C3.96181 6.22693 3.87084 6.2089 3.78067 6.18971C3.69061 6.17052 3.60149 6.15018 3.51328 6.12867C3.4252 6.10729 3.33804 6.08474 3.25203 6.06105C3.16602 6.03735 3.08117 6.01261 2.99759 5.98683C2.9139 5.96105 2.83159 5.93423 2.75044 5.90637C2.66941 5.87852 2.58964 5.84962 2.51138 5.81967C2.433 5.78973 2.35613 5.75898 2.28076 5.72708C2.20539 5.69529 2.13152 5.66246 2.05927 5.62882C1.98702 5.59506 1.91639 5.5605 1.84749 5.52501C1.77848 5.48952 1.71132 5.45322 1.64577 5.416C1.58023 5.37889 1.51665 5.34086 1.45468 5.30202C1.39284 5.26329 1.33284 5.22376 1.27481 5.18341C1.21666 5.14307 1.1606 5.10215 1.10638 5.06041C1.05217 5.01868 1.00003 4.97626 0.94986 4.93326C0.899689 4.89014 0.851715 4.84656 0.805707 4.80228C0.759698 4.75801 0.715886 4.71315 0.67427 4.66784C0.632538 4.62252 0.593003 4.57663 0.555665 4.53027C0.518326 4.48392 0.483299 4.4371 0.450469 4.38982C0.417523 4.34254 0.387004 4.29491 0.358683 4.24694C0.330361 4.19897 0.304351 4.15053 0.280653 4.10186C0.256955 4.05319 0.235569 4.00429 0.21661 3.95505C0.197536 3.9058 0.18089 3.85644 0.166556 3.80673C0.152221 3.75714 0.140314 3.70732 0.13072 3.65738C0.12124 3.60744 0.114073 3.55739 0.109218 3.50733C0.104478 3.45716 0.102051 3.40699 0.102051 3.35682C0.102051 3.30665 0.104478 3.25648 0.109218 3.20642C0.114073 3.15625 0.12124 3.1062 0.13072 3.05626C0.140314 3.00632 0.152221 2.95661 0.166556 2.90691C0.18089 2.85731 0.197536 2.80784 0.21661 2.75871C0.235569 2.70946 0.256955 2.66045 0.280653 2.61178C0.304351 2.56311 0.330361 2.51479 0.358683 2.46682C0.387004 2.41873 0.417523 2.3711 0.450469 2.32382C0.483299 2.27665 0.518326 2.22984 0.555665 2.18348C0.593003 2.13713 0.632538 2.09123 0.67427 2.04592C0.715886 2.00049 0.759698 1.95563 0.805707 1.91147C0.851715 1.8672 0.899689 1.8235 0.94986 1.7805C1.00003 1.7375 1.05217 1.69507 1.10638 1.65334C1.1606 1.61161 1.21666 1.57057 1.27481 1.53034C1.33284 1.49 1.39284 1.45046 1.45468 1.41162C1.51665 1.3729 1.58023 1.33486 1.64577 1.29764C1.71132 1.26053 1.77848 1.22412 1.84749 1.18863C1.91639 1.15326 1.98702 1.11858 2.05927 1.08494C2.13152 1.05118 2.20539 1.01847 2.28076 0.98656C2.35613 0.95477 2.433 0.923905 2.51138 0.893965C2.58964 0.86414 2.66941 0.83524 2.75044 0.807381C2.83159 0.779521 2.9139 0.752586 2.99759 0.726808C3.08117 0.701029 3.16602 0.67629 3.25203 0.652708C3.33804 0.62901 3.4252 0.606468 3.51328 0.584967C3.60149 0.563581 3.69061 0.543235 3.78067 0.524046C3.87084 0.504856 3.96181 0.486707 4.0536 0.469829C4.14538 0.452952 4.23798 0.43723 4.33127 0.422664C4.42467 0.408099 4.51866 0.394689 4.61322 0.382551C4.70778 0.370298 4.80292 0.359316 4.89863 0.34949C4.99423 0.339779 5.0903 0.331109 5.18671 0.323827C5.28323 0.316428 5.37999 0.310301 5.47709 0.305331C5.57408 0.300475 5.6713 0.296776 5.76875 0.294349C5.8662 0.291805 5.96365 0.290649 6.0611 0.290649C6.15867 0.290649 6.25612 0.291805 6.35357 0.294349C6.45091 0.296776 6.54813 0.300475 6.64523 0.305331C6.74233 0.310301 6.83909 0.316428 6.9355 0.323827C7.03203 0.331109 7.12809 0.339779 7.22369 0.34949C7.31929 0.359316 7.41443 0.370298 7.50911 0.382551C7.60367 0.394689 7.69765 0.408099 7.79094 0.422664C7.88423 0.43723 7.97682 0.452952 8.06873 0.469829C8.16051 0.486707 8.25149 0.504856 8.34154 0.524046C8.43171 0.543235 8.52084 0.563581 8.60892 0.584967C8.69713 0.606468 8.78417 0.62901 8.87018 0.652708C8.95619 0.67629 9.04104 0.701029 9.12473 0.726808C9.20831 0.752586 9.29073 0.779521 9.37177 0.807381C9.45292 0.83524 9.53257 0.86414 9.61094 0.893965C9.68932 0.923905 9.76619 0.95477 9.84156 0.98656C9.91693 1.01847 9.99069 1.05118 10.0631 1.08494C10.1353 1.11858 10.2058 1.15326 10.2748 1.18863C10.3437 1.22412 10.411 1.26053 10.4766 1.29764C10.542 1.33486 10.6057 1.3729 10.6675 1.41162C10.7294 1.45046 10.7894 1.49 10.8475 1.53034C10.9055 1.57057 10.9617 1.61161 11.0159 1.65334C11.07 1.69507 11.1223 1.7375 11.1723 1.7805C11.2225 1.8235 11.2706 1.8672 11.3165 1.91147C11.3625 1.95563 11.4063 2.00049 11.4481 2.04592C11.4898 2.09123 11.5293 2.13713 11.5665 2.18348C11.6039 2.22984 11.639 2.27665 11.6719 2.32382C11.7047 2.3711 11.7353 2.41873 11.7636 2.46682C11.792 2.51479 11.8179 2.56311 11.8416 2.61178C11.8653 2.66045 11.8866 2.70946 11.9057 2.75871C11.9247 2.80784 11.9414 2.85731 11.9557 2.90691C11.97 2.95661 11.9819 3.00632 11.9915 3.05626C12.0011 3.1062 12.0083 3.15625 12.013 3.20642C12.0178 3.25648 12.0202 3.30665 12.0202 3.35682Z"
                                                            stroke="white" stroke-width="1.74343"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            mask="url(#path-13-inside-1_24_941)" />
                                                    </g>
                                                    <path
                                                        d="M10.6983 7.92362C10.6805 7.91784 10.6632 7.91148 10.6464 7.90455C10.6295 7.89773 10.6133 7.89033 10.5977 7.88247C10.5821 7.87461 10.5671 7.8664 10.5529 7.85762C10.5385 7.84883 10.525 7.8397 10.5122 7.8301C10.4993 7.82062 10.4873 7.81068 10.4761 7.80039C10.4649 7.7901 10.4545 7.77947 10.4449 7.7686L10.6983 7.92362ZM10.6983 7.92362C10.7161 7.92952 10.7344 7.93472 10.7531 7.93946L10.6983 7.92362ZM10.4894 7.72971C10.4976 7.73895 10.5065 7.74802 10.5161 7.75682C10.5258 7.76571 10.5362 7.77431 10.5473 7.78254L10.5476 7.78275C10.5589 7.79118 10.5709 7.7993 10.5838 7.8072L10.584 7.80731C10.5964 7.81498 10.6098 7.82236 10.6243 7.82966C10.6386 7.83683 10.6533 7.84355 10.6685 7.84972L10.669 7.84991L10.669 7.84991C10.6842 7.85622 10.7001 7.86205 10.7166 7.86738L10.7169 7.86749L10.7169 7.86749C10.7331 7.87286 10.75 7.87767 10.7676 7.88214L10.7677 7.88216C10.785 7.88656 10.8028 7.89045 10.8209 7.89381C10.8389 7.89716 10.8574 7.89998 10.876 7.90227C10.876 7.90227 10.876 7.90227 10.876 7.90227L10.4894 7.72971ZM10.4894 7.72971C10.4813 7.72022 10.4741 7.71104 10.468 7.70194L10.419 7.73508L10.4682 7.70228C10.4618 7.69274 10.4563 7.68318 10.4515 7.67372C10.447 7.6647 10.4433 7.65544 10.4402 7.646C10.4372 7.63654 10.4349 7.62725 10.4335 7.61821L10.3751 7.62757L10.4894 7.72971ZM11.5102 7.70228L11.5104 7.70194C11.5167 7.69261 11.5222 7.68317 11.527 7.67372C11.5315 7.6647 11.5352 7.65544 11.5383 7.646C11.5413 7.63655 11.5436 7.62725 11.5451 7.61821L11.6034 7.62757L11.545 7.61829C11.5466 7.60874 11.5473 7.59959 11.5473 7.59058L11.5102 7.70228ZM11.5102 7.70228C11.5042 7.71121 11.4972 7.72027 11.489 7.7297L11.4889 7.72973M11.5102 7.70228L11.4889 7.72973M11.4889 7.72973C11.481 7.73886 11.4721 7.74793 11.4624 7.75682C11.4527 7.76571 11.4423 7.77431 11.4312 7.78254L11.4312 7.78254M11.4889 7.72973L11.4312 7.78254M11.4312 7.78254L11.4309 7.78275M11.4312 7.78254L11.4309 7.78275M11.4309 7.78275C11.4197 7.79118 11.4076 7.7993 11.3947 7.8072C11.382 7.81501 11.3685 7.82243 11.3542 7.82966C11.34 7.83679 11.3252 7.84354 11.3098 7.84978L11.3098 7.84978M11.4309 7.78275L11.3098 7.84978M11.3098 7.84978L11.3095 7.84991M11.3098 7.84978L11.3095 7.84991M11.3095 7.84991C11.2943 7.85622 11.2784 7.86205 11.262 7.86738L11.262 7.86738M11.3095 7.84991L11.262 7.86738M11.262 7.86738L11.2617 7.86745M11.262 7.86738L11.2617 7.86745M11.2617 7.86745C11.2453 7.87287 11.2285 7.87769 11.2109 7.88214L11.2108 7.88216M11.2617 7.86745L11.2108 7.88216M11.2108 7.88216C11.1936 7.88656 11.1758 7.89045 11.1576 7.89381M11.2108 7.88216L11.1576 7.89381M10.7677 7.29889L10.7676 7.29891C10.7502 7.30331 10.7332 7.30826 10.7166 7.31366L10.6983 7.25742L10.7169 7.31355C10.7 7.31915 10.6841 7.3249 10.669 7.33113L10.7677 7.29889ZM10.7677 7.29889C10.785 7.29449 10.8028 7.2906 10.8209 7.28724M10.7677 7.29889L10.8209 7.28724M11.1025 7.27877C11.084 7.27651 11.0652 7.27488 11.046 7.27366L11.0497 7.21465L11.0463 7.27368C11.0271 7.27258 11.0081 7.27193 10.9893 7.27193C10.9704 7.27193 10.9514 7.27258 10.9322 7.27368L11.1025 7.27877ZM11.1025 7.27877C11.1211 7.28105 11.1394 7.28388 11.1577 7.28725L11.1684 7.2291M11.1025 7.27877L11.1684 7.2291M11.1684 7.2291L11.1576 7.28724C11.1758 7.2906 11.1936 7.29449 11.2108 7.29889L11.2109 7.29891M11.1684 7.2291L11.2109 7.29891M11.4256 7.32343C11.4113 7.31476 11.3964 7.30644 11.3808 7.29857C11.3652 7.29071 11.3489 7.28331 11.3321 7.27649L11.527 7.50732C11.5222 7.49788 11.5167 7.48844 11.5104 7.47911L11.5102 7.47876L11.5102 7.47876C11.5042 7.46983 11.4972 7.46077 11.489 7.45135L11.4889 7.45131C11.481 7.44218 11.4721 7.43311 11.4624 7.42422C11.4529 7.41548 11.4424 7.40691 11.4309 7.3983C11.4197 7.38986 11.4076 7.38175 11.3947 7.37384L11.4256 7.32343ZM11.4256 7.32343L11.395 7.37402M11.4256 7.32343L11.395 7.37402M11.2109 7.29891C11.2283 7.30329 11.2452 7.30825 11.2621 7.3137L11.2802 7.25742L11.2616 7.31355C11.2785 7.31915 11.2945 7.3249 11.3095 7.33113L11.3095 7.33113M11.2109 7.29891L11.3095 7.33113M11.3095 7.33113L11.3098 7.33126M11.3095 7.33113L11.3098 7.33126M11.3098 7.33126C11.3252 7.33751 11.34 7.34425 11.3542 7.35138M11.3098 7.33126L11.3542 7.35138M11.1576 7.89381C11.1577 7.8938 11.1577 7.8938 11.1577 7.8938L11.1684 7.95194L11.1576 7.89381ZM10.8209 7.28724C10.8389 7.28388 10.8574 7.28106 10.876 7.27877M10.8209 7.28724L10.876 7.27877M10.876 7.27877L10.8688 7.22008L10.876 7.27877ZM11.3542 7.35138C11.3683 7.35851 11.3819 7.36608 11.395 7.37402M11.3542 7.35138L11.395 7.37402M11.0497 7.96639C11.0296 7.96767 11.0095 7.96824 10.9893 7.96824C10.969 7.96824 10.9489 7.96767 10.9288 7.96639H11.0497Z"
                                                        stroke="white" stroke-width="0.118262" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path
                                                        d="M11.6162 8.63603L11.6162 8.63602C11.6423 8.63022 11.6667 8.62327 11.6897 8.61508L11.7033 8.65326L11.6895 8.61516C11.7125 8.60684 11.7336 8.59754 11.7528 8.58733C11.7718 8.57719 11.7884 8.56627 11.8029 8.55476L11.8281 8.58645L11.8028 8.55485C11.8171 8.54337 11.8287 8.53163 11.8378 8.51985C11.847 8.5079 11.8535 8.49628 11.8577 8.48512L11.8956 8.49928L11.8576 8.48521C11.8618 8.47389 11.8638 8.46293 11.8638 8.452C11.8638 8.44121 11.8618 8.43025 11.8576 8.41891C11.8535 8.40769 11.847 8.3961 11.8378 8.38416C11.8288 8.37245 11.8171 8.36078 11.8026 8.34905L11.8281 8.31756L11.8029 8.34924C11.7884 8.33773 11.7718 8.32682 11.7528 8.31667C11.7336 8.30646 11.7126 8.29719 11.6897 8.28902L11.7033 8.25086L11.6897 8.28904C11.6666 8.28082 11.6422 8.27378 11.6164 8.26813L11.6162 8.26809L11.6162 8.26809C11.5903 8.26231 11.5635 8.25793 11.5359 8.25497L11.5402 8.21468L11.536 8.25498C11.5082 8.25211 11.4802 8.25057 11.452 8.25057C11.4237 8.25057 11.3956 8.25211 11.3678 8.25498L11.3637 8.21468L11.368 8.25497C11.3403 8.25793 11.3135 8.26231 11.2876 8.26809L11.2875 8.26813L11.2875 8.26813C11.2617 8.27378 11.2372 8.28083 11.2141 8.28904L11.2005 8.25086M11.6162 8.63603L11.1511 8.31663L11.132 8.28092M11.6162 8.63603C11.5904 8.64179 11.5637 8.64606 11.5359 8.64904C11.5082 8.652 11.4803 8.65343 11.452 8.65343C11.4236 8.65343 11.3956 8.652 11.368 8.64904C11.3402 8.64606 11.3134 8.64179 11.2876 8.63603C11.2617 8.63022 11.2371 8.62326 11.2141 8.61508L11.2005 8.65326L11.2143 8.61516C11.1913 8.60684 11.1702 8.59754 11.151 8.58733L11.132 8.62309L11.1511 8.58738C11.1321 8.57717 11.1154 8.56625 11.1012 8.55485L11.1011 8.55476C11.0867 8.54333 11.0751 8.53162 11.066 8.51985C11.0568 8.5079 11.0503 8.49627 11.0461 8.48512L11.0082 8.49928L11.0462 8.48521C11.042 8.47389 11.04 8.46293 11.04 8.452C11.04 8.44121 11.042 8.43024 11.0462 8.41891C11.0503 8.40769 11.0568 8.3961 11.066 8.38416C11.0751 8.37247 11.0867 8.36084 11.1012 8.34916L11.6162 8.63603ZM11.2005 8.25086L11.2142 8.28902C11.1913 8.29719 11.1702 8.30646 11.151 8.31667L11.132 8.28092M11.2005 8.25086C11.1759 8.25964 11.153 8.2697 11.132 8.28092M11.2005 8.25086C11.2253 8.24207 11.2514 8.23456 11.2788 8.22855L11.0758 8.31756C11.0922 8.30438 11.1111 8.29213 11.132 8.28092"
                                                        stroke="white" stroke-width="0.0810387"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>

                                                <span style="color:white">{{ __('messages.idling') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="25" height="20" viewBox="0 0 25 20"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M22.6818 4.29273H18.642C17.9122 4.29273 17.3182 4.88692 17.3182 5.61775V18.6747C17.3182 19.4056 17.9122 20 18.642 20H22.6818C23.4119 20 24.0058 19.4056 24.0058 18.6747V5.61775C24.0058 4.88716 23.4119 4.29273 22.6818 4.29273ZM23.1497 18.6747C23.1497 18.9331 22.9399 19.1432 22.6818 19.1432H18.642C18.3841 19.1432 18.1743 18.9331 18.1743 18.6747V5.61775C18.1743 5.35959 18.3841 5.14954 18.642 5.14954H22.6818C22.9399 5.14954 23.1497 5.35959 23.1497 5.61775V18.6747ZM14.0227 7.99871H9.98289C9.25305 7.99871 8.65911 8.59315 8.65911 9.32373V18.6747C8.65911 19.4056 9.25305 20 9.98289 20H14.0227C14.7528 20 15.3467 19.4056 15.3467 18.6747V9.32373C15.3467 8.59315 14.7528 7.99871 14.0227 7.99871ZM14.4906 18.6747C14.4906 18.9331 14.2808 19.1432 14.0227 19.1432H9.98289C9.72498 19.1432 9.51518 18.9331 9.51518 18.6747V9.32373C9.51518 9.06557 9.72498 8.85552 9.98289 8.85552H14.0227C14.2808 8.85552 14.4906 9.06557 14.4906 9.32373V18.6747ZM5.36355 11.7047H1.32378C0.593939 11.7047 0 12.2991 0 13.0297V18.6747C0 19.4056 0.593939 20 1.32378 20H5.36355C6.09364 20 6.68758 19.4056 6.68758 18.6747V13.0297C6.68758 12.2991 6.09364 11.7047 5.36355 11.7047ZM5.83151 18.6747C5.83151 18.9331 5.62147 19.1432 5.36355 19.1432H1.32378C1.06587 19.1432 0.856066 18.9331 0.856066 18.6747V13.0297C0.856066 12.7716 1.06587 12.5615 1.32378 12.5615H5.36355C5.62171 12.5615 5.83151 12.7716 5.83151 13.0297V18.6747ZM16.4842 0H13.3801C13.1438 0 12.9521 0.191697 12.9521 0.428281C12.9521 0.665113 13.1438 0.85681 13.3801 0.85681H15.4769L10.9612 5.20261L8.17057 3.13883C7.99797 3.01111 7.75791 3.03095 7.60862 3.1852L0.829779 10.1932C0.665361 10.3633 0.669576 10.6344 0.83945 10.799C0.922776 10.8796 1.02991 10.9196 1.13729 10.9196C1.24913 10.9196 1.36073 10.8759 1.4448 10.7891L7.963 4.05069L10.7432 6.10678C10.9109 6.23078 11.1437 6.21565 11.294 6.07107L16.0562 1.4877V3.66531C16.0562 3.90189 16.2479 4.09384 16.4842 4.09384C16.7208 4.09384 16.9123 3.90189 16.9123 3.66531V0.428281C16.9123 0.191697 16.7208 0 16.4842 0Z"
                                                        fill="white" />
                                                </svg>

                                                <span
                                                    style="color:white">{{ __('messages.ignition_productivity') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div> <svg width="25" height="20" viewBox="0 0 25 20"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M22.6818 4.29273H18.642C17.9122 4.29273 17.3182 4.88692 17.3182 5.61775V18.6747C17.3182 19.4056 17.9122 20 18.642 20H22.6818C23.4119 20 24.0058 19.4056 24.0058 18.6747V5.61775C24.0058 4.88716 23.4119 4.29273 22.6818 4.29273ZM23.1497 18.6747C23.1497 18.9331 22.9399 19.1432 22.6818 19.1432H18.642C18.3841 19.1432 18.1743 18.9331 18.1743 18.6747V5.61775C18.1743 5.35959 18.3841 5.14954 18.642 5.14954H22.6818C22.9399 5.14954 23.1497 5.35959 23.1497 5.61775V18.6747ZM14.0227 7.99871H9.98289C9.25305 7.99871 8.65911 8.59315 8.65911 9.32373V18.6747C8.65911 19.4056 9.25305 20 9.98289 20H14.0227C14.7528 20 15.3467 19.4056 15.3467 18.6747V9.32373C15.3467 8.59315 14.7528 7.99871 14.0227 7.99871ZM14.4906 18.6747C14.4906 18.9331 14.2808 19.1432 14.0227 19.1432H9.98289C9.72498 19.1432 9.51518 18.9331 9.51518 18.6747V9.32373C9.51518 9.06557 9.72498 8.85552 9.98289 8.85552H14.0227C14.2808 8.85552 14.4906 9.06557 14.4906 9.32373V18.6747ZM5.36355 11.7047H1.32378C0.593939 11.7047 0 12.2991 0 13.0297V18.6747C0 19.4056 0.593939 20 1.32378 20H5.36355C6.09364 20 6.68758 19.4056 6.68758 18.6747V13.0297C6.68758 12.2991 6.09364 11.7047 5.36355 11.7047ZM5.83151 18.6747C5.83151 18.9331 5.62147 19.1432 5.36355 19.1432H1.32378C1.06587 19.1432 0.856066 18.9331 0.856066 18.6747V13.0297C0.856066 12.7716 1.06587 12.5615 1.32378 12.5615H5.36355C5.62171 12.5615 5.83151 12.7716 5.83151 13.0297V18.6747ZM16.4842 0H13.3801C13.1438 0 12.9521 0.191697 12.9521 0.428281C12.9521 0.665113 13.1438 0.85681 13.3801 0.85681H15.4769L10.9612 5.20261L8.17057 3.13883C7.99797 3.01111 7.75791 3.03095 7.60862 3.1852L0.829779 10.1932C0.665361 10.3633 0.669576 10.6344 0.83945 10.799C0.922776 10.8796 1.02991 10.9196 1.13729 10.9196C1.24913 10.9196 1.36073 10.8759 1.4448 10.7891L7.963 4.05069L10.7432 6.10678C10.9109 6.23078 11.1437 6.21565 11.294 6.07107L16.0562 1.4877V3.66531C16.0562 3.90189 16.2479 4.09384 16.4842 4.09384C16.7208 4.09384 16.9123 3.90189 16.9123 3.66531V0.428281C16.9123 0.191697 16.7208 0 16.4842 0Z"
                                                        fill="white" />
                                                </svg>
                                                <span
                                                    style="color:white">{{ __('messages.productivity_driving') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="25" height="20" viewBox="0 0 25 20"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M22.6818 4.29273H18.642C17.9122 4.29273 17.3182 4.88692 17.3182 5.61775V18.6747C17.3182 19.4056 17.9122 20 18.642 20H22.6818C23.4119 20 24.0058 19.4056 24.0058 18.6747V5.61775C24.0058 4.88716 23.4119 4.29273 22.6818 4.29273ZM23.1497 18.6747C23.1497 18.9331 22.9399 19.1432 22.6818 19.1432H18.642C18.3841 19.1432 18.1743 18.9331 18.1743 18.6747V5.61775C18.1743 5.35959 18.3841 5.14954 18.642 5.14954H22.6818C22.9399 5.14954 23.1497 5.35959 23.1497 5.61775V18.6747ZM14.0227 7.99871H9.98289C9.25305 7.99871 8.65911 8.59315 8.65911 9.32373V18.6747C8.65911 19.4056 9.25305 20 9.98289 20H14.0227C14.7528 20 15.3467 19.4056 15.3467 18.6747V9.32373C15.3467 8.59315 14.7528 7.99871 14.0227 7.99871ZM14.4906 18.6747C14.4906 18.9331 14.2808 19.1432 14.0227 19.1432H9.98289C9.72498 19.1432 9.51518 18.9331 9.51518 18.6747V9.32373C9.51518 9.06557 9.72498 8.85552 9.98289 8.85552H14.0227C14.2808 8.85552 14.4906 9.06557 14.4906 9.32373V18.6747ZM5.36355 11.7047H1.32378C0.593939 11.7047 0 12.2991 0 13.0297V18.6747C0 19.4056 0.593939 20 1.32378 20H5.36355C6.09364 20 6.68758 19.4056 6.68758 18.6747V13.0297C6.68758 12.2991 6.09364 11.7047 5.36355 11.7047ZM5.83151 18.6747C5.83151 18.9331 5.62147 19.1432 5.36355 19.1432H1.32378C1.06587 19.1432 0.856066 18.9331 0.856066 18.6747V13.0297C0.856066 12.7716 1.06587 12.5615 1.32378 12.5615H5.36355C5.62171 12.5615 5.83151 12.7716 5.83151 13.0297V18.6747ZM16.4842 0H13.3801C13.1438 0 12.9521 0.191697 12.9521 0.428281C12.9521 0.665113 13.1438 0.85681 13.3801 0.85681H15.4769L10.9612 5.20261L8.17057 3.13883C7.99797 3.01111 7.75791 3.03095 7.60862 3.1852L0.829779 10.1932C0.665361 10.3633 0.669576 10.6344 0.83945 10.799C0.922776 10.8796 1.02991 10.9196 1.13729 10.9196C1.24913 10.9196 1.36073 10.8759 1.4448 10.7891L7.963 4.05069L10.7432 6.10678C10.9109 6.23078 11.1437 6.21565 11.294 6.07107L16.0562 1.4877V3.66531C16.0562 3.90189 16.2479 4.09384 16.4842 4.09384C16.7208 4.09384 16.9123 3.90189 16.9123 3.66531V0.428281C16.9123 0.191697 16.7208 0 16.4842 0Z"
                                                        fill="white" />
                                                </svg>
                                                <span
                                                    style="color:white">{{ __('messages.productivity_load') }}</span>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="text-left">
                                    @php($total_utilization = 0)
                                    @php($total_idle = 0)
                                    @php($total_driving = 0)
                                    @php($total_ignition = 0)
                                    @php($counter = 0)
                                    @foreach ($response as $key => $value)
                                        @php($counter++)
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
                                            <td>
                                                {{ $value->forklift->warehouse != null ? $value->forklift->warehouse->name : '-' }}
                                            </td>
                                            <td>
                                                @if ($value->position != null)
                                                    {{ date('d-m-Y H:i:s', strtotime($value->position->serverTime)) }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $value->forklift->current_operator != '' ? $value->forklift->current_operator : 'Not Assigned' }}
                                            </td>
                                            <td>{{ $value->forklift->status == 'Maintenance' ? '0' : '100' }}%</td>
                                            <td>{{ (int) $value->idle }}</td>
                                            <td>{{ (int) $value->utilization }}%</td>
                                            <td>{{ number_format($value->drivingProductivity, 2) }} km</td>
                                            <td>0 kg</td>
                                        </tr>
                                        @php($total_utilization += $value->forklift->status == 'Maintenance' ? 0 : 100)
                                        @php($total_ignition += (int) $value->utilization)
                                        @php($total_driving += (float) $value->drivingProductivity)
                                        @php($total_idle += (int) $value->idle)
                                    @endforeach
                                    <tr class="font-weight-bold bg-secondary" style="font-size: large">
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th>TOTAL&nbsp;{{ $counter == 0 ? 1 : $counter }}&nbsp;EQUIPOS</th>
                                        <th class="text-left"> </th>
                                        <th>{{ number_format($total_utilization / ($counter == 0 ? 1 : $counter), 0) }}%
                                        </th>
                                        <th>{{ number_format($total_idle / ($counter == 0 ? 1 : $counter), 0) }}</th>
                                        <th>{{ number_format($total_ignition / ($counter == 0 ? 1 : $counter), 0) }}%
                                        </th>
                                        <th>{{ number_format($total_driving,1) }} km
                                        </th>
                                        <th>0 kg</th>
                                    </tr>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

@php($today = date('Y-m-d', strtotime('now')))
<script>
    $(document).ready(function() {

        var table = $("#forklift_table").DataTable({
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
                    exportOptions: {
                        columns: ':visible:not(:first-child)'
                    },
                }, {
                    extend: 'print',
                    text: '{{ __('messages.print_pdf') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:first-child)',
                    },
                }, {
                    extend: 'excel',
                    text: '{{ __('messages.Excel') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:first-child)'
                    }
                },
                {
                    extend: 'copy',
                    text: '{{ __('messages.Copy') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:first-child)'
                    }
                }

            ],
        });
    });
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
                break;
            case "Yesterday":
                type = 'Yesterday';
                var today = new Date();
                var yesterday = new Date(today);
                yesterday.setDate(today.getDate() - 1);
                var starting_date = yesterday.toLocaleDateString();
                var ending_date = yesterday.toLocaleDateString();
                break;
            case "Week":
                type = 'Week';
                var today = new Date();
                var week_ago = new Date(today);
                week_ago.setDate(today.getDate() - 7);
                var starting_date = week_ago.toLocaleDateString();
                var ending_date = today.toLocaleDateString();
                break;
            case "Month":
                type = 'Month';
                var today = new Date();
                var month_ago = new Date(today);
                month_ago.setDate(today.getDate() - 30);
                var starting_date = month_ago.toLocaleDateString();
                var ending_date = today.toLocaleDateString();
                break;
            case "Custom":
                type = 'Custom';
                var starting_date = from_navigate;
                var ending_date = to_navigate;
                // $("#start-date").val(starting_date)
                // $("#end-date").val(ending_date)
                break;
        }
        var date_range = starting_date + ' - ' + ending_date;

        ajaxCall(starting_date, ending_date)
        // Set the date range in the time cell
        $('td[colspan="5"]').text(date_range);
    });

    $("#date_navigate").on('click', function() {
        ajaxCall($("#start-date").val(), $("#end-date").val());
        // ajaxCall( ) 
    });


    function monthChange() {

        var monthInput = document.getElementById('month-input');

        // Get the "from" and "to" dates for month input
        var monthValue = monthInput.value;
        var fromMonthDate = moment(monthValue + '-01', 'YYYY-MM').format('DD/MM/YYYY');
        var toMonthDate = moment(monthValue + '-01', 'YYYY-MM').endOf('month').format('DD/MM/YYYY');

        // Display the dates
        ajaxCall(fromMonthDate, toMonthDate);
    };

    function weekChange() {

        var weekInput = document.getElementById('week-input');
        var weekValue = weekInput.value;
        var weekDate = moment(weekValue, 'YYYY-WW');
        var fromWeekDate = weekDate.startOf('isoWeek').format('DD/MM/YYYY');
        var toWeekDate = weekDate.endOf('isoWeek').format('DD/MM/YYYY');
        ajaxCall(fromWeekDate, toWeekDate);

    }

    function ajaxCall(from, to) {
        // Send the AJAX request
        $.ajax({
            type: "POST",
            url: "{{ url('/operational/productivity/utilization') }}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                forklift_id: $("#forklift_id").val(),
                // type: type,
                from: from,
                to: to
            },
            success: function(data) {
                // Do something with the response
                console.log(data);
                data = data.response[0]
                console.log(data);
                
                utilization = data.utilization
                drivingProductivity = data.drivingProductivity



                var progressData = [{
                        containerId: "progress_one",
                        headingId: "heading_one",
                        value: parseInt(utilization)
                    },
                    // {
                    //     containerId: "progress_two",
                    //     headingId: "heading_two",
                    //     value: parseInt(drivingProductivity)
                    // }
                ];

                $.each(progressData, function(index, data) {
                    var $container = $("#" + data.containerId);
                    var $bar = $container.find(".bar");
                    var $val = $container.find("#" + data.headingId);
                    // var perc = parseInt($val.text(), 10);
                    var perc = data.value

                    console.log();
                    $({
                        p: 0
                    }).animate({
                        p: perc
                    }, {
                        duration: 3000,
                        easing: "swing",
                        step: function(p) {
                            $bar.css({
                                transform: "rotate(" + (45 + p * 1.8) + "deg)",
                                // 100% = 180°, so: ° = % * 1.8
                                // 45 is to add the needed rotation to have the green borders at the bottom
                            });
                            $val.text(Math.round(p));
                        }
                    });
                });

                if (data.position != null) {
                    let serverTime = new Date(data.position.serverTimeLocal);
                    last_time =
                        `${serverTime.getDate()}-${serverTime.getMonth()+1}-${serverTime.getFullYear()} ${serverTime.getHours()}:${serverTime.getMinutes()}:${serverTime.getSeconds()}`;
                    braking = typeof data.braking !== 'undefined' ? data.braking : 0;
                    accelerations = typeof data.accelerations !== 'undefined' ? data.accelerations : 0;
                    // contact = typeof data.position.attributes.ignition !== 'undefined' ? data.position.attributes
                    //     .ignition : "Off";
                    speed = (data.position.speed * 1.852).toFixed(2)
                    motion = data.position.attributes.motion ? "Machine in Motion" : "Machine Stopped"
                }

                if (data.forklift.warehouse != null) {
                    address = data.forklift.warehouse.name
                }

                $("#forklift_id").val(data.forklift.id)

                $("#engine_on").html((data.ignitionTime).toFixed(1));
                $("#heading_two").html(data.drivingProductivity.toFixed(2));

            },
            error: function() {
                // Handle errors
            }
        });

    }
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


    let utilization = 0
    let drivingProductivity = 0
    $(".forklifts").on('click', function() {
        $(".forklifts").css("background-color", "");
        $(this).css("background-color", "#cfe4fd");
        var data = JSON.parse($(this).attr('data'));
        selected = data
        console.log(data);
        let address = "-"
        let last_time = "-"
        let speed = 0
        let braking = 0
        let accelerations = 0
        // let contact = "Off"
        let motion = "Machine Stopped"


        utilization = data.utilization
        drivingProductivity = data.drivingProductivity

        // var progressData = [{
        //         containerId: "progress_one",
        //         headingId: "heading_one",
        //         value: parseInt(utilization)
        //     },
        //     // {
        //     //     containerId: "progress_two",
        //     //     headingId: "heading_two",
        //     //     value: parseInt(drivingProductivity)
        //     // }
        // ];

        // $.each(progressData, function(index, data) {
        //     var $container = $("#" + data.containerId);
        //     var $bar = $container.find(".bar");
        //     var $val = $container.find("#" + data.headingId);
        //     // var perc = parseInt($val.text(), 10);
        //     var perc = data.value

        //     console.log();
        //     $({
        //         p: 0
        //     }).animate({
        //         p: perc
        //     }, {
        //         duration: 3000,
        //         easing: "swing",
        //         step: function(p) {
        //             $bar.css({
        //                 transform: "rotate(" + (45 + p * 1.8) + "deg)",
        //                 // 100% = 180°, so: ° = % * 1.8
        //                 // 45 is to add the needed rotation to have the green borders at the bottom
        //             });
        //             $val.text(Math.round(p));
        //         }
        //     });
        // });

        if (data.position != null) {
            let serverTime = new Date(data.position.serverTimeLocal);
            last_time =
                `${serverTime.getDate()}-${serverTime.getMonth()+1}-${serverTime.getFullYear()} ${serverTime.getHours()}:${serverTime.getMinutes()}:${serverTime.getSeconds()}`;
            braking = typeof data.braking !== 'undefined' ? data.braking : 0;
            accelerations = typeof data.accelerations !== 'undefined' ? data.accelerations : 0;
            // contact = typeof data.position.attributes.ignition !== 'undefined' ? data.position.attributes
            //     .ignition : "Off";
            speed = (data.position.speed * 1.852).toFixed(2)
            motion = data.position.attributes.motion ? "Machine in Motion" : "Machine Stopped"
        }

        if (data.forklift.warehouse != null) {
            address = data.forklift.warehouse.name
        }
        $("#forklift_id").val(data.forklift.id)
        if (data.forklift.device != null) {
            $("#tc_device_id").val(data.forklift.device.tc_device_id)
        }

        $("#fork_serie").html(data.forklift.serie)

        $("#fork_speed").html(speed);
        $("#fork_state").html(motion);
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

        if (data.forklift.status == "Maintenance") {
            document.getElementById("fork_availability_icon").style.background = "#d70504"
            $("#fork_availability").html("{{ __('messages.status_maintenance') }}")
        } else if (data.forklift.status == "Transit") {
            document.getElementById("fork_availability_icon").style.background = "#6f8e84"
            $("#fork_availability").html("{{ __('messages.in_transit') }}")
        } else if (data.position == null) {
            document.getElementById("fork_availability_icon").style.background = "#d7d29f"
            $("#fork_availability").html("{{ __('messages.no_data') }}")
        } else if (data.position.status == "in_active" || data.position.status == "stopped") {
            document.getElementById("fork_availability_icon").style.background = "#6b869b"
            $("#fork_availability").html("{{ __('messages.shutdown') }}")
        } else if (data.position.status == "moving") {
            document.getElementById("fork_availability_icon").style.background = "#8c6d73"
            $("#fork_availability").html("{{ __('messages.working') }}")
        }
        $("#fork_loc").html(address)
        $("#fork_brand").html(data.forklift.make)
        $("#fork_model").html(data.forklift.model)
        $("#fork_last_time").html(last_time)
        $("#fork_alarms").html(braking + accelerations);
        $("#engine_on").html((data.ignitionTime).toFixed(1));
        $("#heading_two").html(data.drivingProductivity.toFixed(2));
        if (today_navigate != from_navigate) {
            $(".info-table-header:last").trigger("click");
        } else {
            $(".info-table-header:first").trigger("click");
        }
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

@include('user.include.footer')

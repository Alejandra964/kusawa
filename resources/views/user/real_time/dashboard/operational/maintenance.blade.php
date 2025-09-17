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

        .toggle-switch {
            position: relative;
            width: 60px;
            height: 30px;
        }

        .toggle-input {
            display: none;
        }

        .toggle-label {
            display: block;
            position: relative;
            top: 0;
            left: 100%;
            width: 100%;
            height: 100%;
            background-color: #969696;
            border-radius: 15px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .toggle-input:checked+.toggle-label {
            background-color: #d70504;
        }

        .toggle-label:before {
            content: "";
            position: absolute;
            top: 3px;
            left: 3px;
            width: 24px;
            height: 24px;
            background-color: #ffffff;
            border-radius: 50%;
            transition: transform 0.3s ease;
        }

        .toggle-input:checked+.toggle-label:before {
            transform: translateX(30px);
        }

        #forklift_table_info {
            display: none;
        }
    </style>
</head>
<div id="kt_app_content " class="app-content  flex-column-fluid pt-0">
    <!--begin::Content container-->
    <div id="kt_app_content_container" class="app-container  mx-5 ">

        <div class="row" id="table-responsive">
            <div class="col-lg-4 mb-5">
                <div class="card">
                    <div class="card-header pb-0">
                        <input type="hidden" id="forklift_id">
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
                                        <th class="info-table-header cursor-pointer text-center" time="Today"
                                            scope="col">
                                            {{ __('messages.today') }}
                                        </th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <div id="kt_card_widget_13_chart" class="row p-6 mb-3">
                            <div class="col-lg-4 three-tabs spanflx p-0  cursor-pointer" id="temp_alarms_div">
                                <p class="fw-600">{{ __('messages.temp_alarm') }}</p>
                                <span class="text-muted">
                                    {{-- <div class="progress">
                                        <div class="barOverflow">
                                            <div class="bar"></div>
                                        </div>
                                        <span>56.5</span>%
                                    </div> --}}

                                    <span id="fork_temperature"> 0</span>
                                </span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0  cursor-pointer" id="oil_alarms_div">
                                <p class="fw-600">{{ __('messages.oil_reserved') }}</p>
                                <span class="text-muted">
                                    {{-- <div class="progress">
                                        <div class="barOverflow">
                                            <div class="bar"></div>
                                        </div>
                                        <span>56.5</span>%
                                    </div> --}}

                                    <span id="fork_oil"> 0</span>
                                </span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0  cursor-pointer" id="transmission_alarms_div">
                                <p class="fw-600">{{ __('messages.transmission_alarm') }}</p>
                                <span class="text-muted">

                                    <span id="fork_transmission"> 0</span>
                                </span>
                            </div>

                        </div>
                        <div id="kt_card_widget_13_chart" class="row p-6">
                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.hr_prev_main') }}</p>
                                <span class="text-muted justify-content-start">
                                    <span id="hrs_to_next_maintenance"> 0</span></span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.hr_gen_main') }}</p>
                                <span class="text-muted justify-content-start">
                                    <span id="corrective_hours"> 0</span></span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.observed_checklist') }}</p>
                                <span class="text-muted justify-content-start">
                                    <span id="checklists_forklift"> 0</span></span>
                            </div>
                        </div>
                        <hr>
                        <div id="kt_card_widget_13_chart" class="row p-6">
                            <div class="col-md-6 text-center" style="border-right: 3px solid #b7b6b6;">
                                <p class="fw-600">{{ __('messages.register_maintenance') }}</p>
                                <div class="row">

                                    <div class="col-lg-4 three-tabs spanflx p-0 ">
                                        <p class="fw-600">{{ __('messages.no_general_maintenance') }}</p>
                                        <span class="text-muted justify-content-center">
                                            <span id="general_maintenance"> 0</span></span>
                                    </div>
                                    <div class="col-lg-4 three-tabs spanflx p-0 ">
                                        <p class="fw-600">{{ __('messages.no_preventive_maintenance') }}</p>
                                        <span class="text-muted justify-content-center">
                                            <span id="preventive_maintenance"> 0</span></span>
                                    </div>
                                    <div class="col-lg-4 three-tabs spanflx p-0 ">
                                        <p class="fw-600">{{ __('messages.no_corrective_maintenance') }}</p>
                                        <span class="text-muted justify-content-center">
                                            <span id="corrective_maintenance"> 0</span></span>
                                    </div>
                                    <div class="col-lg-12 three-tabs spanflx p-0 ">
                                        <p class="fw-600">{{ __('messages.odometer') }}</p>
                                        <span class="text-muted justify-content-center">
                                            <span id="odometer"> 0</span></span>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6">
                                {{-- <div class="col-lg-12 three-tabs">
                                    <button class="btn btn-success my-1" type="button">{{
                                        __('messages.update_odometer') }}</button>

                                </div>
                                <div class="col-lg-12 three-tabs">
                                    <button class="btn btn-danger my-1" type="button">{{
                                        __('messages.disable_cutting') }}</button>

                                </div> --}}
                                <h5 style="text-align: center;">{{ __('messages.activate_cutting') }}</h5>
                                {{-- <a style="margin-left: 40%;" title="" class="switch switch-lg" href="javascript:;">
                                    <label> <input class="forklift-status" type="checkbox" name="status" />
                                        <span></span> </label> </a> --}}
                                <div class="toggle-switch">
                                    <input type="checkbox" id="toggle" class="toggle-input">
                                    <label for="toggle" class="toggle-label"></label>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 mb-5">
                <div class="card">
                    <div class="card-content">
                        <div class="table-responsive scroll-inner p-5">
                            <div class="row">
                                <div class="nav col-md-7 align-items-center">
                                    <div class="pagination-links text-center table-items" style="display:contents;">
                                        <span class="pr-5">
                                            {{ __('messages.showing_entries', ['from' => $forklift->firstItem(), 'to' => $forklift->lastItem(), 'total' => $forklift->total()]) }}
                                        </span>
                                        <form method="GET" action="{{ request()->url() }}" id="recordsPerPageForm"
                                            class="d-inline-block pr-2">
                                            <label for="recordsPerPage">{{ __("messages.view") }}:</label>
                                            <select id="recordsPerPage" name="perPage"
                                                class="form-control d-inline-block w-auto"
                                                onchange="this.form.submit()">
                                                <!-- Options for records per page -->
                                                <option value="10"
                                                    {{ request()->input('perPage') == 10 ? 'selected' : '' }}>
                                                    10</option>
                                                <option value="25"
                                                    {{ request()->input('perPage') == 25 ? 'selected' : '' }}>
                                                    25</option>
                                                <option value="50"
                                                    {{ request()->input('perPage') == 50 ? 'selected' : '' }}>
                                                    50</option>
                                                <option value="100"
                                                    {{ request()->input('perPage') == 100 ? 'selected' : '' }}>100
                                                </option>
                                            </select>
                                            <input type="hidden" name="page" value="1">
                                            <input type="hidden" name="warehouse_id" value="{{ $warehouse_id }}">
                                        </form>

                                        <ul class="pagination justify-content-center mt-3">
                                            @if ($forklift->onFirstPage())
                                                <li class="page-item disabled" aria-disabled="true"
                                                    aria-label="@lang('pagination.previous')">
                                                    <span class="page-link" aria-hidden="true">&lsaquo;</span>
                                                </li>
                                            @else
                                                <li class="page-item">
                                                    <a class="page-link"
                                                        href="{{ $forklift->previousPageUrl() . "&warehouse_id=$warehouse_id&perPage=" . request()->input('perPage') }}"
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
                                                            href="{{ $url . "&warehouse_id=$warehouse_id&perPage=" . request()->input('perPage') }}">{{ $page }}</a>
                                                    </li>
                                                @endif
                                            @endforeach

                                            @if ($forklift->hasMorePages())
                                                <li class="page-item">
                                                    <a class="page-link"
                                                        href="{{ $forklift->nextPageUrl() . "&warehouse_id=$warehouse_id&perPage=" . request()->input('perPage') }}"
                                                        rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                                                </li>
                                            @else
                                                <li class="page-item disabled" aria-disabled="true"
                                                    aria-label="@lang('pagination.next')">
                                                    <span class="page-link" aria-hidden="true">&rsaquo;</span>
                                                </li>
                                            @endif
                                        </ul>

                                        <span>
                                            {{ __('messages.page_no', ['current' => $forklift->currentPage(), 'total' => $forklift->lastPage()]) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <a href="{{ request()->fullUrlWithQuery(['by_warehouse' => true, 'page' => 1]) }}"
                                        class="btn text-light"
                                        style="background-color:#6B869B; border-radius: 20px;">{{ __('messages.by_warehouse') }}</a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{url('historical/maintenance/forklifts')}}" class="btn text-light"
                                        style="background-color:#6B869B; border-radius: 20px;">{{__('messages.previous_periods')}}</a>
                                </div>
                            </div>
                            <table id="forklift_table" class="table mb-0">
                                <thead>
                                    <tr>

                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="14" height="24" viewBox="0 0 14 24"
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
                                                <a style="color:white" class="text-white h-100 dropdown-toggle "
                                                    data-toggle="dropdown" href="#" role="button"
                                                    aria-haspopup="true"
                                                    aria-expanded="false">{{ __('messages.location') }}</a>

                                                <div class="dropdown-menu">
                                                    @php
                                                        $selectedWarehouse = request()->query('warehouse_id');
                                                    @endphp

                                                    <a class="dropdown-item {{ is_null($selectedWarehouse) ? 'active' : '' }}"
                                                        href="{{ url('operational/maintenance') }}">
                                                        {{__("messages.select_all")}}
                                                    </a>

                                                    @foreach ($warehouses as $item)
                                                        <a class="dropdown-item {{ $selectedWarehouse == $item->id ? 'active' : '' }}"
                                                            href="{{ url('operational/maintenance?warehouse_id=' . $item->id) }}">
                                                            {{ $item->name }}
                                                        </a>
                                                    @endforeach
                                                </div>

                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="29" height="18" viewBox="0 0 29 18"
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
                                                </svg> <span style="color:white">{{ __('messages.equipment') }}
                                                    ID</span>
                                            </div>
                                        </th>
                                        {{-- <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="32" height="22" viewBox="0 0 32 22" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1041" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="27" height="19">
                                                        <path d="M0 0H26.6164V18.9268H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1041)">
                                                        <path
                                                            d="M3.0775 16.4642C4.43678 16.4642 5.54733 17.5257 5.62409 18.8629H11.2174C11.2941 17.5257 12.4047 16.4642 13.764 16.4642C15.1229 16.4642 16.2335 17.5257 16.3102 18.8629H17.6227V18.0143H18.1034V17.3768L26.6083 16.8256V16.2718H18.5287V12.6259H18.1034V1.51643H16.8831V15.7625H15.8009V11.1493L11.9659 0.584432H8.97914V0H3.77361V0.584432H3.15689V11.4814H1.059V12.5775H6.78966V12.9903H1.059V13.4749H0.0235596V18.2357H0.647195C0.97565 17.2085 1.93927 16.4642 3.0775 16.4642ZM4.2658 10.5372V1.69169H11.1881L14.0183 9.48861H13.0471L11.7076 8.19259L12.5523 7.32286L12.1909 6.97332L10.1813 9.04255L10.543 9.39209L11.3571 8.55366L12.89 10.0368V12.8842H12.4847L11.138 10.5376H4.2658V10.5372Z"
                                                            fill="white" />
                                                    </g>
                                                    <mask id="mask1_2_1041" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="1" y="16" width="5" height="5">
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
                                        </th> --}}




                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="30" height="30" viewBox="0 0 30 30"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M15.9534 17.3721C15.9534 17.4745 15.9459 17.5769 15.9297 17.6756C15.8687 18.0801 15.6891 18.4429 15.4247 18.7302C15.0554 19.1322 14.5278 19.3829 13.9412 19.3829C12.8313 19.3829 11.9312 18.482 11.9312 17.3721C11.9312 16.4644 12.5321 15.6972 13.3564 15.4472C13.5411 15.3912 13.7379 15.3603 13.9412 15.3603C14.1445 15.3603 14.3406 15.3912 14.5253 15.4472C15.3525 15.6972 15.9534 16.4644 15.9534 17.3721Z"
                                                        fill="white" />
                                                    <path
                                                        d="M15.9297 17.6757C15.8687 18.0801 15.6891 18.4429 15.4247 18.7303L19.1891 20.5262L19.6941 19.4716L15.9297 17.6757ZM14.5253 9.32904V15.4472C14.3406 15.3912 14.1445 15.3603 13.9412 15.3603C13.7379 15.3603 13.5411 15.3912 13.3564 15.4472V9.32904H14.5253Z"
                                                        fill="white" />
                                                    <path
                                                        d="M22.1357 21.2816L20.1849 18.4404L18.7014 21.5525L22.1357 21.2816ZM15.6648 9.33084H12.2197L13.9424 6.34485L15.6648 9.33084Z"
                                                        fill="white" />
                                                    <mask id="mask0_24_126" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="30"
                                                        height="30">
                                                        <path d="M0 0H29.7698V30H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_24_126)">
                                                        <path
                                                            d="M29.7337 17.8118C28.4162 24.7435 22.312 30 15.0074 30C6.74161 30 0.0185547 23.2723 0.0185547 15.0018C0.0185547 6.73024 6.74161 0 15.0074 0C18.9029 0 22.4593 1.49425 25.1285 3.94289L26.4945 2.81573C26.5013 2.80999 26.511 2.8143 26.5124 2.8222L27.0559 6.08728C27.0656 6.09878 27.0746 6.10776 27.0818 6.11997H27.0631L27.2657 7.34052C27.2671 7.34878 27.2592 7.35524 27.251 7.35273L26.3034 6.99713L24.7046 6.4005L22.9636 5.74784C22.9553 5.74461 22.9539 5.7342 22.9604 5.72845L24.233 4.67924C21.7818 2.48384 18.5476 1.14583 15.0074 1.14583C7.37272 1.14583 1.16367 7.36171 1.16367 15.0018C1.16367 22.6408 7.37272 28.8567 15.0074 28.8567C21.6788 28.8567 27.2664 24.1096 28.5652 17.8118H29.7337Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>

                                                <span
                                                    style="color:white">{{ __('messages.accumulated_hours_preventive') }}</span>
                                            </div>
                                        </th>

                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="26" height="23" viewBox="0 0 26 23"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M22.3427 22.1601C21.5193 22.1601 20.7363 21.837 20.1551 21.2553C19.3477 20.4473 19.057 19.2519 19.3881 18.1693L8.48833 7.28751C8.19771 7.37639 7.89111 7.42483 7.57602 7.42483C6.7526 7.42483 5.97761 7.10175 5.38838 6.52001L4.72624 5.85788C4.41116 5.54279 4.23389 5.11485 4.23389 4.67043C4.23389 4.21802 4.41116 3.79807 4.72624 3.48298C4.83111 3.37762 5.00887 3.37762 5.11374 3.48298L6.77707 5.13882C6.98679 5.34904 7.27741 5.46988 7.57602 5.46988C7.87513 5.46988 8.16575 5.34904 8.37548 5.13882C8.58521 4.92859 8.70655 4.63797 8.70655 4.33886C8.70655 4.04025 8.58521 3.75762 8.37548 3.5394L6.71215 1.88307C6.66371 1.83463 6.63176 1.76222 6.63176 1.68932C6.63176 1.61691 6.66371 1.54401 6.71215 1.49557C7.02724 1.18048 7.45518 1.00272 7.90709 1.00272C8.3595 1.00272 8.77895 1.18048 9.10203 1.49557L9.76417 2.15771C10.5716 2.96565 10.8622 4.16159 10.5312 5.24368L21.4304 16.1255C21.7211 16.0366 22.0282 15.9882 22.3427 15.9882C23.1667 15.9882 23.9417 16.3112 24.5309 16.893C25.1121 17.4747 25.4352 18.2502 25.4352 19.0821C25.4352 19.906 25.1121 20.6815 24.5309 21.2713C23.9496 21.845 23.1747 22.1601 22.3427 22.1601ZM8.56124 6.69778C8.63364 6.69778 8.70655 6.72225 8.75498 6.77867L19.8964 17.9027C19.9773 17.9756 20.0013 18.0964 19.9614 18.1933C19.6138 19.1226 19.848 20.1727 20.5426 20.8673C21.019 21.3442 21.6646 21.6108 22.3427 21.6108C23.0209 21.6108 23.659 21.3442 24.1434 20.8673C24.6198 20.3909 24.8859 19.7527 24.8859 19.0741C24.8859 18.3955 24.6198 17.7573 24.1434 17.2805C23.667 16.8041 23.0293 16.5374 22.3512 16.5374C22.0441 16.5374 21.7455 16.5939 21.4629 16.6992C21.358 16.7392 21.2447 16.7152 21.1723 16.6343L10.0303 5.51033C9.94992 5.43793 9.92546 5.31658 9.9659 5.21971C10.3129 4.29042 10.0788 3.24029 9.38466 2.5457L8.72253 1.88307C8.3595 1.51954 7.76977 1.45513 7.34183 1.71379L8.77895 3.15141C9.09404 3.4665 9.27181 3.89494 9.27181 4.33886C9.27181 4.78328 9.09404 5.21172 8.77895 5.52681C8.46436 5.8419 8.03642 6.01917 7.58401 6.01917C7.1321 6.01917 6.71215 5.8419 6.38957 5.52681L4.94396 4.08869C4.8391 4.25847 4.78267 4.4602 4.78267 4.67043C4.78267 4.96904 4.90401 5.25217 5.11374 5.46988L5.77587 6.13252C6.25225 6.6089 6.88992 6.87555 7.56803 6.87555C7.87513 6.87555 8.17374 6.81912 8.45637 6.71426C8.49632 6.69778 8.52878 6.69778 8.56124 6.69778ZM22.3427 20.7544C21.8908 20.7544 21.4709 20.5767 21.1478 20.2616C20.8332 19.9465 20.6554 19.5185 20.6554 19.0741C20.6554 18.6217 20.8332 18.2018 21.1478 17.8867C21.4629 17.5716 21.8908 17.3938 22.3427 17.3938C22.7952 17.3938 23.2151 17.5716 23.5377 17.8867C23.8528 18.2018 24.0305 18.6297 24.0305 19.0741C24.0305 19.5265 23.8528 19.9465 23.5377 20.2616C23.2231 20.5767 22.7952 20.7544 22.3427 20.7544ZM22.3427 17.9431C22.0361 17.9431 21.7535 18.0644 21.5438 18.2742C21.3336 18.4844 21.2127 18.767 21.2127 19.0741C21.2127 19.3727 21.3336 19.6639 21.5438 19.8736C21.7535 20.0838 22.0441 20.2051 22.3427 20.2051C22.6419 20.2051 22.9325 20.0838 23.1422 19.8736C23.3519 19.6639 23.4733 19.3812 23.4733 19.0741C23.4733 18.775 23.3519 18.4924 23.1422 18.2742C22.9325 18.0644 22.6498 17.9431 22.3427 17.9431Z"
                                                        fill="white" />
                                                    <path
                                                        d="M11.5485 16.2064C11.2903 16.2064 11.0402 16.101 10.8544 15.9153L7.20518 12.272C7.01942 12.0863 6.91406 11.8441 6.91406 11.5774C6.91406 11.3188 7.01942 11.0686 7.20518 10.8823C7.5762 10.5108 8.22235 10.5108 8.59387 10.8823L12.2511 14.5341C12.4369 14.7198 12.5417 14.962 12.5417 15.2287C12.5417 15.4873 12.4369 15.7375 12.2511 15.9233C12.0573 16.1095 11.8152 16.2064 11.5485 16.2064ZM7.89928 11.149C7.78642 11.149 7.68106 11.1894 7.60067 11.2703C7.51977 11.3512 7.47932 11.4561 7.47932 11.5694C7.47932 11.6823 7.51977 11.7872 7.60067 11.868L11.2579 15.5198C11.4192 15.6811 11.7018 15.6811 11.8636 15.5198C11.944 15.4389 11.9924 15.3335 11.9924 15.2207C11.9924 15.1078 11.944 15.0025 11.8636 14.9216L8.19789 11.2783C8.11749 11.1974 8.01213 11.149 7.89928 11.149Z"
                                                        fill="white" />
                                                    <path
                                                        d="M14.5276 9.88063C14.4552 9.88063 14.3823 9.85666 14.3339 9.80024L13.3411 8.80653C13.2927 8.7581 13.2603 8.68519 13.2603 8.61279C13.2603 8.53988 13.2927 8.46698 13.3411 8.41854L19.1136 2.65057C19.1296 2.63459 19.1376 2.61861 19.1461 2.60213L19.7193 1.45513C19.7757 1.34178 19.8646 1.23692 19.9695 1.16451L21.5355 0.12237C21.8266 -0.0718763 22.23 -0.031429 22.4802 0.219244L22.9326 0.671653C23.1828 0.921826 23.2232 1.31781 23.0295 1.61692L21.9799 3.18387C21.907 3.28874 21.8101 3.37762 21.6892 3.43455L20.5427 4.0078C20.5263 4.01579 20.5103 4.03227 20.4943 4.04026L14.7213 9.80823C14.6649 9.85666 14.5925 9.88063 14.5276 9.88063ZM13.9224 8.61279L14.5276 9.2185L20.1068 3.64427C20.1632 3.58785 20.2277 3.53941 20.3006 3.50695L21.4471 2.9332C21.479 2.91722 21.5035 2.89325 21.5195 2.86878L22.5691 1.30183C22.6175 1.22893 22.6095 1.12406 22.5451 1.05915L22.0927 0.606738C22.0283 0.542322 21.9234 0.534332 21.8505 0.582769L20.2841 1.62491C20.2601 1.64089 20.2356 1.66536 20.2197 1.69731L19.6464 2.84482C19.614 2.91722 19.5655 2.98214 19.5091 3.03856L13.9224 8.61279Z"
                                                        fill="white" />
                                                    <path
                                                        d="M10.7171 13.6777C10.6442 13.6777 10.5718 13.6532 10.5233 13.5968L9.53011 12.6031C9.48168 12.5546 9.44922 12.4822 9.44922 12.4093C9.44922 12.3369 9.48168 12.264 9.53011 12.2156L11.6698 10.0749C11.7747 9.96951 11.9525 9.96951 12.0573 10.0749L13.05 11.0686C13.0985 11.117 13.1309 11.1894 13.1309 11.2623C13.1309 11.3347 13.0985 11.4076 13.05 11.4561L10.9108 13.5968C10.8624 13.6532 10.7895 13.6777 10.7171 13.6777ZM10.1193 12.4093L10.7251 13.015L12.4773 11.2703L11.8716 10.6646L10.1193 12.4093Z"
                                                        fill="white" />
                                                    <mask id="mask0_24_129" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="12" width="11"
                                                        height="11">
                                                        <path d="M0 12.4707H10.6101V23H0V12.4707Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_24_129)">
                                                        <path
                                                            d="M2.66593 22.986C1.97184 22.986 1.3097 22.7114 0. 817346 22.2185L0.792877 22.1946C0.30052 21.7017 0.0258789 21.0471 0.0258789 20.3525C0.0258789 19.6579 0.30052 19.0032 0.792877 18.5104L6.72713 12.5891C6.83199 12.4843 7.00976 12.4843 7.11462 12.5891L10.4328 15.9093C10.4812 15.9577 10.5137 16.0306 10.5137 16.103C10.5137 16.1759 10.4812 16.2488 10.4328 16.2973L4.49854 22.2185C4.01417 22.7114 3.36052 22.986 2.66593 22.986ZM6.92887 13.1788L1.18836 18.9064C0.800867 19.2944 0.583151 19.8112 0.583151 20.3605C0.583151 20.9098 0.792877 21.4271 1.18836 21.8146L1.21283 21.839C1.60032 22.2265 2.11715 22.4368 2.66593 22.4368C3.21521 22.4368 3.73154 22.2265 4.11953 21.839L9.85954 16.1115L6.92887 13.1788Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>

                                                <span
                                                    style="color:white">{{ __('messages.accumulated_hours_general') }}</span>
                                            </div>
                                        </th>

                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="26" height="23" viewBox="0 0 26 23"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M22.3427 22.1601C21.5193 22.1601 20.7363 21.837 20.1551 21.2553C19.3477 20.4473 19.057 19.2519 19.3881 18.1693L8.48833 7.28751C8.19771 7.37639 7.89111 7.42483 7.57602 7.42483C6.7526 7.42483 5.97761 7.10175 5.38838 6.52001L4.72624 5.85788C4.41116 5.54279 4.23389 5.11485 4.23389 4.67043C4.23389 4.21802 4.41116 3.79807 4.72624 3.48298C4.83111 3.37762 5.00887 3.37762 5.11374 3.48298L6.77707 5.13882C6.98679 5.34904 7.27741 5.46988 7.57602 5.46988C7.87513 5.46988 8.16575 5.34904 8.37548 5.13882C8.58521 4.92859 8.70655 4.63797 8.70655 4.33886C8.70655 4.04025 8.58521 3.75762 8.37548 3.5394L6.71215 1.88307C6.66371 1.83463 6.63176 1.76222 6.63176 1.68932C6.63176 1.61691 6.66371 1.54401 6.71215 1.49557C7.02724 1.18048 7.45518 1.00272 7.90709 1.00272C8.3595 1.00272 8.77895 1.18048 9.10203 1.49557L9.76417 2.15771C10.5716 2.96565 10.8622 4.16159 10.5312 5.24368L21.4304 16.1255C21.7211 16.0366 22.0282 15.9882 22.3427 15.9882C23.1667 15.9882 23.9417 16.3112 24.5309 16.893C25.1121 17.4747 25.4352 18.2502 25.4352 19.0821C25.4352 19.906 25.1121 20.6815 24.5309 21.2713C23.9496 21.845 23.1747 22.1601 22.3427 22.1601ZM8.56124 6.69778C8.63364 6.69778 8.70655 6.72225 8.75498 6.77867L19.8964 17.9027C19.9773 17.9756 20.0013 18.0964 19.9614 18.1933C19.6138 19.1226 19.848 20.1727 20.5426 20.8673C21.019 21.3442 21.6646 21.6108 22.3427 21.6108C23.0209 21.6108 23.659 21.3442 24.1434 20.8673C24.6198 20.3909 24.8859 19.7527 24.8859 19.0741C24.8859 18.3955 24.6198 17.7573 24.1434 17.2805C23.667 16.8041 23.0293 16.5374 22.3512 16.5374C22.0441 16.5374 21.7455 16.5939 21.4629 16.6992C21.358 16.7392 21.2447 16.7152 21.1723 16.6343L10.0303 5.51033C9.94992 5.43793 9.92546 5.31658 9.9659 5.21971C10.3129 4.29042 10.0788 3.24029 9.38466 2.5457L8.72253 1.88307C8.3595 1.51954 7.76977 1.45513 7.34183 1.71379L8.77895 3.15141C9.09404 3.4665 9.27181 3.89494 9.27181 4.33886C9.27181 4.78328 9.09404 5.21172 8.77895 5.52681C8.46436 5.8419 8.03642 6.01917 7.58401 6.01917C7.1321 6.01917 6.71215 5.8419 6.38957 5.52681L4.94396 4.08869C4.8391 4.25847 4.78267 4.4602 4.78267 4.67043C4.78267 4.96904 4.90401 5.25217 5.11374 5.46988L5.77587 6.13252C6.25225 6.6089 6.88992 6.87555 7.56803 6.87555C7.87513 6.87555 8.17374 6.81912 8.45637 6.71426C8.49632 6.69778 8.52878 6.69778 8.56124 6.69778ZM22.3427 20.7544C21.8908 20.7544 21.4709 20.5767 21.1478 20.2616C20.8332 19.9465 20.6554 19.5185 20.6554 19.0741C20.6554 18.6217 20.8332 18.2018 21.1478 17.8867C21.4629 17.5716 21.8908 17.3938 22.3427 17.3938C22.7952 17.3938 23.2151 17.5716 23.5377 17.8867C23.8528 18.2018 24.0305 18.6297 24.0305 19.0741C24.0305 19.5265 23.8528 19.9465 23.5377 20.2616C23.2231 20.5767 22.7952 20.7544 22.3427 20.7544ZM22.3427 17.9431C22.0361 17.9431 21.7535 18.0644 21.5438 18.2742C21.3336 18.4844 21.2127 18.767 21.2127 19.0741C21.2127 19.3727 21.3336 19.6639 21.5438 19.8736C21.7535 20.0838 22.0441 20.2051 22.3427 20.2051C22.6419 20.2051 22.9325 20.0838 23.1422 19.8736C23.3519 19.6639 23.4733 19.3812 23.4733 19.0741C23.4733 18.775 23.3519 18.4924 23.1422 18.2742C22.9325 18.0644 22.6498 17.9431 22.3427 17.9431Z"
                                                        fill="white" />
                                                    <path
                                                        d="M11.5485 16.2064C11.2903 16.2064 11.0402 16.101 10.8544 15.9153L7.20518 12.272C7.01942 12.0863 6.91406 11.8441 6.91406 11.5774C6.91406 11.3188 7.01942 11.0686 7.20518 10.8823C7.5762 10.5108 8.22235 10.5108 8.59387 10.8823L12.2511 14.5341C12.4369 14.7198 12.5417 14.962 12.5417 15.2287C12.5417 15.4873 12.4369 15.7375 12.2511 15.9233C12.0573 16.1095 11.8152 16.2064 11.5485 16.2064ZM7.89928 11.149C7.78642 11.149 7.68106 11.1894 7.60067 11.2703C7.51977 11.3512 7.47932 11.4561 7.47932 11.5694C7.47932 11.6823 7.51977 11.7872 7.60067 11.868L11.2579 15.5198C11.4192 15.6811 11.7018 15.6811 11.8636 15.5198C11.944 15.4389 11.9924 15.3335 11.9924 15.2207C11.9924 15.1078 11.944 15.0025 11.8636 14.9216L8.19789 11.2783C8.11749 11.1974 8.01213 11.149 7.89928 11.149Z"
                                                        fill="white" />
                                                    <path
                                                        d="M14.5276 9.88063C14.4552 9.88063 14.3823 9.85666 14.3339 9.80024L13.3411 8.80653C13.2927 8.7581 13.2603 8.68519 13.2603 8.61279C13.2603 8.53988 13.2927 8.46698 13.3411 8.41854L19.1136 2.65057C19.1296 2.63459 19.1376 2.61861 19.1461 2.60213L19.7193 1.45513C19.7757 1.34178 19.8646 1.23692 19.9695 1.16451L21.5355 0.12237C21.8266 -0.0718763 22.23 -0.031429 22.4802 0.219244L22.9326 0.671653C23.1828 0.921826 23.2232 1.31781 23.0295 1.61692L21.9799 3.18387C21.907 3.28874 21.8101 3.37762 21.6892 3.43455L20.5427 4.0078C20.5263 4.01579 20.5103 4.03227 20.4943 4.04026L14.7213 9.80823C14.6649 9.85666 14.5925 9.88063 14.5276 9.88063ZM13.9224 8.61279L14.5276 9.2185L20.1068 3.64427C20.1632 3.58785 20.2277 3.53941 20.3006 3.50695L21.4471 2.9332C21.479 2.91722 21.5035 2.89325 21.5195 2.86878L22.5691 1.30183C22.6175 1.22893 22.6095 1.12406 22.5451 1.05915L22.0927 0.606738C22.0283 0.542322 21.9234 0.534332 21.8505 0.582769L20.2841 1.62491C20.2601 1.64089 20.2356 1.66536 20.2197 1.69731L19.6464 2.84482C19.614 2.91722 19.5655 2.98214 19.5091 3.03856L13.9224 8.61279Z"
                                                        fill="white" />
                                                    <path
                                                        d="M10.7171 13.6777C10.6442 13.6777 10.5718 13.6532 10.5233 13.5968L9.53011 12.6031C9.48168 12.5546 9.44922 12.4822 9.44922 12.4093C9.44922 12.3369 9.48168 12.264 9.53011 12.2156L11.6698 10.0749C11.7747 9.96951 11.9525 9.96951 12.0573 10.0749L13.05 11.0686C13.0985 11.117 13.1309 11.1894 13.1309 11.2623C13.1309 11.3347 13.0985 11.4076 13.05 11.4561L10.9108 13.5968C10.8624 13.6532 10.7895 13.6777 10.7171 13.6777ZM10.1193 12.4093L10.7251 13.015L12.4773 11.2703L11.8716 10.6646L10.1193 12.4093Z"
                                                        fill="white" />
                                                    <mask id="mask0_24_129" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="12" width="11"
                                                        height="11">
                                                        <path d="M0 12.4707H10.6101V23H0V12.4707Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_24_129)">
                                                        <path
                                                            d="M2.66593 22.986C1.97184 22.986 1.3097 22.7114 0. 817346 22.2185L0.792877 22.1946C0.30052 21.7017 0.0258789 21.0471 0.0258789 20.3525C0.0258789 19.6579 0.30052 19.0032 0.792877 18.5104L6.72713 12.5891C6.83199 12.4843 7.00976 12.4843 7.11462 12.5891L10.4328 15.9093C10.4812 15.9577 10.5137 16.0306 10.5137 16.103C10.5137 16.1759 10.4812 16.2488 10.4328 16.2973L4.49854 22.2185C4.01417 22.7114 3.36052 22.986 2.66593 22.986ZM6.92887 13.1788L1.18836 18.9064C0.800867 19.2944 0.583151 19.8112 0.583151 20.3605C0.583151 20.9098 0.792877 21.4271 1.18836 21.8146L1.21283 21.839C1.60032 22.2265 2.11715 22.4368 2.66593 22.4368C3.21521 22.4368 3.73154 22.2265 4.11953 21.839L9.85954 16.1115L6.92887 13.1788Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>

                                                <span style="color:white">{{ __('messages.total_corrective') }}</span>
                                            </div>
                                        </th>

                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="19" height="31" viewBox="0 0 19 31"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_23_84" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="19"
                                                        height="31">
                                                        <path d="M0 0H19V30.0629H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_23_84)">
                                                        <path
                                                            d="M8.20963 2.99963C6.89407 2.99944 5.85312 4.07271 5.75755 5.39779H4.72532C4.25878 5.39779 3.88543 5.79533 3.88543 6.25711V6.81883H1.2198C0.544866 6.81883 0.00634766 7.39264 0.00634766 8.07055V27.7497C0.00634766 28.4276 0.544866 29 1.2198 29H15.2009C15.8758 29 16.4143 28.4276 16.4143 27.7497V8.07055C16.4143 7.39264 15.8758 6.81883 15.2009 6.81883H12.5354V6.25711C12.5354 5.79533 12.1621 5.39779 11.6953 5.39779H10.6633C10.5677 4.07271 9.52539 2.99944 8.20963 2.99963ZM8.20983 3.76577C9.157 3.76558 9.93404 4.56542 9.93384 5.58179C9.93325 5.63611 9.92928 5.69064 9.92453 5.74477C9.91441 5.85204 9.9501 5.95871 10.0227 6.03861C10.0952 6.11832 10.1979 6.16373 10.3058 6.16373H11.6953C11.7348 6.16373 11.7701 6.1901 11.7701 6.25711V8.77522C11.7701 8.84224 11.7348 8.86861 11.6953 8.86861H4.72532C4.72294 8.86861 4.72037 8.86861 4.71819 8.86822C4.71561 8.86802 4.71323 8.86782 4.71085 8.86742C4.70847 8.86703 4.70609 8.86643 4.70391 8.86564C4.67397 8.85731 4.65077 8.82955 4.65077 8.77522V6.25711C4.65077 6.1901 4.68587 6.16373 4.72552 6.16373H6.11484C6.2231 6.16373 6.32641 6.11792 6.39917 6.03762C6.47174 5.95732 6.50723 5.84986 6.49613 5.74199C6.49097 5.68846 6.4876 5.63572 6.48701 5.58179C6.48681 4.56542 7.26247 3.76558 8.20983 3.76577ZM8.20963 4.6023C7.61659 4.6023 7.14429 5.10572 7.14429 5.69798C7.14429 6.29023 7.61659 6.79484 8.20963 6.79484C8.80288 6.79484 9.27636 6.29023 9.27636 5.69798C9.27636 5.10572 8.80288 4.6023 8.20963 4.6023ZM8.20963 5.36844C8.37083 5.36844 8.50963 5.50248 8.50963 5.69798C8.50963 5.89348 8.37083 6.02751 8.20963 6.02751C8.04843 6.02751 7.90964 5.89348 7.90964 5.69798C7.90964 5.50248 8.04843 5.36844 8.20963 5.36844ZM1.2198 7.58616H3.88543V8.77522C3.88543 9.23681 4.25878 9.63455 4.72532 9.63455H11.6953C12.1621 9.63455 12.5354 9.23681 12.5354 8.77522V7.58616H15.2009C15.4473 7.58616 15.649 7.78642 15.649 8.07055V27.7497C15.649 28.0338 15.4473 28.2341 15.2009 28.2341H1.2198C0.973539 28.2341 0.771694 28.0338 0.771694 27.7497V8.07055C0.771694 7.78642 0.973539 7.58616 1.2198 7.58616ZM5.05169 11.8118C4.94819 11.8108 4.84865 11.8521 4.77608 11.9258L3.80929 12.868L3.36257 12.4342C3.26482 12.3359 3.12147 12.2982 2.98803 12.3353C2.85459 12.3727 2.75148 12.4794 2.71897 12.6141C2.68625 12.7491 2.72888 12.891 2.8304 12.9854L3.54399 13.6766C3.6128 13.7434 3.704 13.7819 3.79997 13.7847C3.90327 13.7874 4.0032 13.7486 4.07736 13.6766L5.30945 12.4757C5.42445 12.3688 5.46251 12.2024 5.40561 12.0561C5.3489 11.9098 5.20852 11.8128 5.05169 11.8118ZM6.26573 13.0185C6.12615 13.0156 5.99608 13.0885 5.92589 13.2091C5.8559 13.3298 5.85689 13.4791 5.92866 13.5989C6.00024 13.7185 6.1315 13.7898 6.27089 13.7847H13.3222C13.4622 13.7898 13.5936 13.7179 13.6652 13.5973C13.7366 13.4768 13.7366 13.3267 13.6652 13.2061C13.5936 13.0858 13.4622 13.0138 13.3222 13.0187H6.27089C6.2691 13.0187 6.26732 13.0185 6.26573 13.0185ZM5.05169 15.5414C4.94819 15.5406 4.84865 15.5819 4.77608 15.6556L3.80929 16.5978L3.36257 16.164C3.26482 16.0656 3.12147 16.0278 2.98803 16.0652C2.85459 16.1025 2.75148 16.2092 2.71897 16.344C2.68625 16.4789 2.72888 16.6208 2.8304 16.7152L3.54399 17.4064C3.6128 17.4732 3.704 17.5119 3.79997 17.5145C3.90327 17.5174 4.0032 17.4784 4.07736 17.4064L5.30945 16.2054C5.42445 16.0986 5.46251 15.9322 5.40561 15.7859C5.3489 15.6395 5.20852 15.5426 5.05169 15.5414ZM6.26573 16.7485C6.12634 16.7451 5.99627 16.8181 5.92608 16.9389C5.8559 17.0594 5.85689 17.2089 5.92866 17.3285C6.00024 17.4482 6.1315 17.5194 6.27089 17.5145H13.3222C13.4622 17.5196 13.5938 17.4478 13.6654 17.3271C13.737 17.2065 13.737 17.0564 13.6654 16.9359C13.5938 16.8153 13.4622 16.7434 13.3222 16.7485H6.27089C6.2691 16.7485 6.26752 16.7485 6.26573 16.7485ZM5.05169 19.2712C4.94819 19.2704 4.84865 19.3116 4.77608 19.3854L3.80929 20.3262L3.36257 19.8938C3.26482 19.7952 3.12147 19.7574 2.98783 19.7946C2.85419 19.8319 2.75128 19.9388 2.71857 20.0736C2.68605 20.2086 2.72868 20.3506 2.8304 20.445L3.54399 21.1362C3.6128 21.203 3.704 21.2416 3.79997 21.2442C3.90347 21.2468 4.0034 21.2073 4.07736 21.1348L5.30945 19.9352C5.42445 19.8283 5.46251 19.6622 5.40561 19.5157C5.3489 19.3693 5.20852 19.2724 5.05169 19.2712ZM6.26573 20.4781C6.12615 20.4751 5.99608 20.5481 5.92608 20.6688C5.8559 20.7894 5.85689 20.9387 5.92866 21.0584C6.00044 21.178 6.1315 21.2492 6.27089 21.2442H13.3222C13.4622 21.2492 13.5936 21.1774 13.6652 21.0569C13.7366 20.9363 13.7366 20.7864 13.6652 20.6657C13.5936 20.5451 13.4622 20.4733 13.3222 20.4783H6.27089C6.2691 20.4783 6.26732 20.4783 6.26573 20.4781ZM5.05169 23.0012C4.94819 23.0002 4.84865 23.0414 4.77608 23.1152L3.80929 24.056L3.36257 23.6235C3.26482 23.525 3.12147 23.4871 2.98783 23.5244C2.85419 23.5617 2.75128 23.6685 2.71857 23.8034C2.68605 23.9382 2.72868 24.0804 2.8304 24.1747L3.54399 24.8659C3.6128 24.9328 3.704 24.9714 3.79997 24.974C3.90347 24.9766 4.0034 24.9371 4.07736 24.8647L5.30945 23.665C5.42445 23.5581 5.46251 23.3918 5.40561 23.2454C5.3489 23.0991 5.20852 23.0021 5.05169 23.0012ZM6.27089 24.2067C6.05913 24.2067 5.88742 24.3786 5.88742 24.5905C5.88742 24.8023 6.05913 24.974 6.27089 24.974H13.3222C13.5337 24.974 13.7055 24.8023 13.7055 24.5905C13.7055 24.3786 13.5337 24.2067 13.3222 24.2067H6.27089Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>

                                                <span style="color:white">{{ __('messages.daily_inspection') }}</span>
                                            </div>
                                        </th>

                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="19" height="27" viewBox="0 0 19 27"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M8.15739 0C8.15716 0.000229016 8.1567 0.000229031 8.15647 0.000229031C6.8471 0.000458047 5.78509 1.06225 5.69393 2.38123H4.69536C4.45877 2.38123 4.23798 2.50606 4.10973 2.65722C3.98193 2.80815 3.91826 2.97465 3.87428 3.13383L3.69335 3.79321H1.2134C0.542799 3.79321 0.00732422 4.36258 0.00732422 5.0357V24.578C0.00732422 25.2514 0.542799 25.8205 1.2134 25.8205H11.9465C12.694 26.5502 13.7155 27.0005 14.8394 27.0005C17.1244 27.0005 18.9851 25.1398 18.9851 22.8548C18.9851 21.086 17.8706 19.5718 16.3075 18.9775V5.0357C16.3075 4.36258 15.772 3.79321 15.1014 3.79321H12.6214L12.4405 3.13383C12.3968 2.97443 12.3331 2.80815 12.2051 2.65722C12.077 2.50606 11.8562 2.38123 11.6194 2.38123H10.6208C10.5299 1.06637 9.47409 0.00755807 8.17022 0.000916124C8.16609 0.000458091 8.16174 0.000229016 8.15739 0ZM8.15739 0.76107C9.09802 0.760841 9.86871 1.55489 9.86894 2.56377C9.86848 2.61782 9.86573 2.6721 9.86069 2.72638C9.85085 2.83288 9.88612 2.9387 9.95849 3.01794C10.0304 3.09696 10.1323 3.14208 10.2395 3.14208H11.6194C11.6203 3.14391 11.6219 3.1462 11.6245 3.14918C11.6435 3.17139 11.681 3.24148 11.7069 3.33538H11.7067L11.9517 4.22791C11.9563 4.25906 11.9648 4.28975 11.9769 4.31884L12.378 5.78005C12.3452 5.80158 12.2772 5.82792 12.2266 5.82792H4.08843C4.03758 5.82792 3.96979 5.80158 3.93681 5.78005L4.33761 4.31998C4.34975 4.29067 4.35823 4.25998 4.36281 4.2286L4.6081 3.33538C4.63375 3.24148 4.67131 3.17139 4.69032 3.14918C4.69284 3.1462 4.69444 3.14391 4.69559 3.14208H6.07642C6.18383 3.14208 6.28621 3.09673 6.35835 3.01702C6.4305 2.93755 6.46554 2.83105 6.455 2.72409C6.44974 2.67004 6.44676 2.61622 6.44584 2.56309C6.44676 1.55443 7.21699 0.760841 8.15739 0.76107ZM8.15739 1.59108C7.56809 1.59108 7.09858 2.09174 7.09858 2.67989C7.09858 3.26781 7.56809 3.76848 8.15739 3.76848C8.74669 3.76848 9.2162 3.26781 9.2162 2.67989C9.2162 2.09174 8.74669 1.59108 8.15739 1.59108ZM8.15739 2.35192C8.31748 2.35192 8.45536 2.48567 8.45536 2.67989C8.45536 2.87411 8.31748 3.00763 8.15739 3.00763C7.99753 3.00763 7.85942 2.87411 7.85942 2.67989C7.85942 2.48567 7.99753 2.35192 8.15739 2.35192ZM1.2134 4.55428H3.48424L3.18765 5.63462C3.10772 5.92595 3.26025 6.21384 3.44348 6.3634C3.62693 6.51295 3.84817 6.58876 4.08843 6.58876H12.2266C12.4666 6.58876 12.6881 6.51295 12.8715 6.3634C13.0548 6.21384 13.2071 5.92595 13.1271 5.63462L12.8305 4.55428H15.1014C15.346 4.55428 15.5464 4.75331 15.5464 5.0357V18.7693C15.3167 18.7297 15.0805 18.7089 14.8394 18.7089C13.1965 18.7089 11.7731 19.6708 11.1027 21.0608H6.50883C6.37141 21.0585 6.24315 21.1304 6.17375 21.2493C6.10436 21.3679 6.10436 21.5147 6.17375 21.6336C6.24315 21.7522 6.37141 21.8241 6.50883 21.8218H10.8245C10.7393 22.1521 10.6941 22.4982 10.6941 22.8548C10.6941 23.6642 10.9275 24.4204 11.3308 25.0597H1.2134C0.968796 25.0597 0.768165 24.8604 0.768165 24.578V5.0357C0.768165 4.75331 0.968796 4.55428 1.2134 4.55428ZM5.00867 8.75333C4.90973 8.75494 4.81537 8.79502 4.74552 8.8651L3.78611 9.79955L3.34247 9.36989C3.24536 9.27278 3.10314 9.23544 2.97076 9.27232C2.8386 9.30919 2.73646 9.415 2.70371 9.5483C2.67095 9.68183 2.71287 9.82245 2.81295 9.91658L3.52226 10.6032C3.66999 10.7464 3.90497 10.7461 4.05224 10.6023L5.27641 9.4102C5.39047 9.30232 5.42643 9.13559 5.36711 8.99015C5.30779 8.84472 5.16556 8.75082 5.00867 8.75333ZM6.50883 9.94933C6.37209 9.94819 6.24498 10.0206 6.1765 10.1387C6.10779 10.2569 6.10779 10.403 6.1765 10.5212C6.24498 10.6392 6.37209 10.7115 6.50883 10.7104H13.2357C13.3724 10.7115 13.4993 10.6392 13.568 10.5212C13.6367 10.403 13.6367 10.2569 13.568 10.1387C13.4993 10.0206 13.3724 9.94819 13.2357 9.94933H6.50883ZM5.00867 12.4572C4.90973 12.4588 4.81537 12.4989 4.74552 12.5688L3.78611 13.5032L3.34247 13.0735C3.24536 12.9764 3.10314 12.9391 2.97076 12.976C2.8386 13.0131 2.73646 13.1187 2.70371 13.2522C2.67095 13.3855 2.71287 13.5263 2.81295 13.6202L3.52226 14.3071C3.66999 14.45 3.90474 14.4498 4.05224 14.3064L5.27641 13.1139C5.39047 13.006 5.42643 12.8392 5.36711 12.6938C5.30779 12.5486 5.16556 12.4545 5.00867 12.4572ZM6.50883 13.6532C6.37141 13.6509 6.24315 13.7228 6.17375 13.8417C6.10436 13.9601 6.10436 14.1072 6.17375 14.226C6.24315 14.3444 6.37141 14.4166 6.50883 14.4141H13.2357C13.3731 14.4166 13.5011 14.3444 13.5708 14.226C13.6402 14.1072 13.6402 13.9601 13.5708 13.8417C13.5011 13.7228 13.3731 13.6509 13.2357 13.6532H6.50883ZM5.00867 16.1609C4.90973 16.1627 4.81537 16.2028 4.74552 16.2726L3.78611 17.2071L3.34247 16.7774C3.24536 16.6803 3.10314 16.643 2.97076 16.6799C2.8386 16.717 2.73646 16.8226 2.70371 16.9558C2.67095 17.0896 2.71287 17.2302 2.81295 17.3241L3.52226 18.0108C3.66999 18.1541 3.90497 18.1537 4.05224 18.0101L5.27641 16.818C5.39047 16.7099 5.42643 16.5431 5.36711 16.3979C5.30779 16.2525 5.16556 16.1584 5.00867 16.1609ZM6.50883 17.3571C6.37209 17.3557 6.24498 17.4281 6.1765 17.5463C6.10779 17.6645 6.10779 17.8106 6.1765 17.9288C6.24498 18.047 6.37209 18.1191 6.50883 18.118H13.2357C13.3724 18.1191 13.4993 18.047 13.568 17.9288C13.6367 17.8106 13.6367 17.6645 13.568 17.5463C13.4993 17.4281 13.3724 17.3557 13.2357 17.3571H6.50883ZM14.8394 19.4697C15.1607 19.4697 15.4715 19.5144 15.7656 19.5973C15.799 19.6131 15.8347 19.6238 15.8714 19.6293C17.2382 20.0643 18.2242 21.3409 18.2242 22.8548C18.2242 24.7287 16.7133 26.2396 14.8394 26.2396C13.8884 26.2396 13.0312 25.8503 12.4174 25.2218C12.3958 25.1913 12.37 25.1643 12.3409 25.1412C11.7903 24.5395 11.455 23.7375 11.455 22.8548C11.455 22.4295 11.5328 22.0229 11.6751 21.6487C11.7019 21.6075 11.7204 21.5614 11.7298 21.5133C12.2477 20.3095 13.4427 19.4697 14.8394 19.4697ZM5.00867 19.8648C4.90973 19.8664 4.81537 19.9065 4.74552 19.9763L3.78611 20.911L3.34247 20.4813C3.24536 20.384 3.10314 20.3467 2.97076 20.3838C2.8386 20.4209 2.73646 20.5262 2.70371 20.6597C2.67095 20.7933 2.71287 20.9339 2.81295 21.0278L3.52226 21.7147C3.66999 21.8578 3.90474 21.8573 4.05224 21.714L5.27641 20.5216C5.39024 20.4138 5.4262 20.2468 5.36711 20.1016C5.30779 19.9564 5.16556 19.8623 5.00867 19.8648ZM16.9263 21.0759C16.8143 21.0718 16.7062 21.1171 16.6306 21.2L14.2876 23.6978L13.0477 22.3834C12.9549 22.2817 12.8147 22.238 12.6808 22.2689C12.5468 22.2998 12.4398 22.4006 12.4011 22.5325C12.3624 22.6647 12.3979 22.8074 12.4943 22.9056L14.0117 24.5141C14.0836 24.5906 14.1841 24.6339 14.289 24.6337C14.3939 24.6334 14.494 24.5899 14.5659 24.5134L17.1856 21.7206C17.2898 21.6125 17.3209 21.4536 17.2648 21.3143C17.2089 21.1751 17.0763 21.0818 16.9263 21.0759Z"
                                                        fill="white" />
                                                </svg>

                                                <span
                                                    style="color:white">{{ __('messages.number_of_inspections') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="18" height="26" viewBox="0 0 18 26"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_24_125" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="18"
                                                        height="26">
                                                        <path d="M0 0H18V25.5833H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_24_125)">
                                                        <path
                                                            d="M7.72928 0C7.72906 0.000217 7.72862 0.000217014 7.72841 0.000217014C6.48774 0.000434014 5.48145 1.00651 5.39507 2.25629H4.44889C4.22472 2.25629 4.01552 2.37457 3.89399 2.5178C3.7729 2.66081 3.71257 2.81858 3.6709 2.9694L3.49946 3.59418H1.14963C0.514214 3.59418 0.00683594 4.13368 0.00683594 4.77148V23.2884C0.00683594 23.9264 0.514214 24.4657 1.14963 24.4657H11.3196C12.0279 25.1571 12.9958 25.5838 14.0607 25.5838C16.2258 25.5838 17.9888 23.8207 17.9888 21.6556C17.9888 19.9796 16.9328 18.5449 15.4517 17.9818V4.77148C15.4517 4.13368 14.9443 3.59418 14.3089 3.59418H11.9591L11.7877 2.9694C11.7462 2.81836 11.6859 2.66081 11.5646 2.5178C11.4433 2.37457 11.2341 2.25629 11.0097 2.25629H10.0635C9.97732 1.01042 8.97689 0.0071615 7.74143 0.000868056C7.73752 0.000434056 7.7334 0.000217 7.72928 0ZM7.72928 0.721137C8.62055 0.72092 9.3508 1.47331 9.35102 2.42925C9.35059 2.48047 9.34798 2.5319 9.34321 2.58333C9.33388 2.68424 9.3673 2.78451 9.43587 2.85959C9.50402 2.93446 9.60059 2.97721 9.70215 2.97721H11.0097C11.0105 2.97895 11.012 2.98112 11.0144 2.98394C11.0324 3.00499 11.068 3.0714 11.0926 3.16037H11.0923L11.3245 4.00608C11.3289 4.03559 11.3369 4.06467 11.3484 4.09223L11.7284 5.47678C11.6974 5.49718 11.6329 5.52214 11.585 5.52214H3.87381C3.82563 5.52214 3.76139 5.49718 3.73014 5.47678L4.10992 4.09332C4.12142 4.06554 4.12945 4.03646 4.13379 4.00673L4.36621 3.16037C4.39052 3.0714 4.42611 3.00499 4.44412 2.98394C4.44651 2.98112 4.44803 2.97895 4.44911 2.97721H5.75749C5.85927 2.97721 5.95627 2.93424 6.02463 2.85872C6.09299 2.78342 6.12619 2.68251 6.11621 2.58116C6.11122 2.52995 6.1084 2.47895 6.10753 2.4286C6.1084 1.47287 6.83822 0.72092 7.72928 0.721137ZM7.72928 1.5076C7.1709 1.5076 6.72602 1.98199 6.72602 2.53928C6.72602 3.09635 7.1709 3.57075 7.72928 3.57075C8.28765 3.57075 8.73253 3.09635 8.73253 2.53928C8.73253 1.98199 8.28765 1.5076 7.72928 1.5076ZM7.72928 2.22852C7.88097 2.22852 8.01161 2.35525 8.01161 2.53928C8.01161 2.72331 7.88097 2.84983 7.72928 2.84983C7.5778 2.84983 7.44694 2.72331 7.44694 2.53928C7.44694 2.35525 7.5778 2.22852 7.72928 2.22852ZM1.14963 4.31532H3.30132L3.02029 5.33898C2.94455 5.61502 3.08908 5.8878 3.2627 6.02951C3.43652 6.17122 3.64616 6.24306 3.87381 6.24306H11.585C11.8124 6.24306 12.0222 6.17122 12.1961 6.02951C12.3697 5.8878 12.514 5.61502 12.4383 5.33898L12.1572 4.31532H14.3089C14.5407 4.31532 14.7306 4.50391 14.7306 4.77148V17.7845C14.5129 17.747 14.2892 17.7272 14.0607 17.7272C12.504 17.7272 11.1553 18.6387 10.5201 19.9557H6.16721C6.037 19.9536 5.91547 20.0217 5.84972 20.1343C5.78396 20.2467 5.78396 20.3859 5.84972 20.4985C5.91547 20.6109 6.037 20.679 6.16721 20.6769H10.2564C10.1757 20.9898 10.1329 21.3177 10.1329 21.6556C10.1329 22.4225 10.3541 23.1391 10.7362 23.7448H1.14963C0.91786 23.7448 0.727756 23.556 0.727756 23.2884V4.77148C0.727756 4.50391 0.91786 4.31532 1.14963 4.31532ZM4.74577 8.29405C4.65202 8.29557 4.56261 8.33355 4.49642 8.39996L3.58735 9.28537L3.16699 8.87825C3.07498 8.78624 2.94021 8.75087 2.81478 8.78581C2.68956 8.82075 2.59277 8.92101 2.56174 9.04731C2.53071 9.17383 2.57042 9.30707 2.66526 9.39627L3.33735 10.0469C3.47732 10.1825 3.69998 10.1823 3.83952 10.046L4.99946 8.91645C5.10753 8.81424 5.1416 8.65625 5.0854 8.51845C5.02919 8.38064 4.89442 8.29167 4.74577 8.29405ZM6.16721 9.4273C6.03765 9.42622 5.91721 9.49479 5.85232 9.60677C5.78722 9.71875 5.78722 9.8572 5.85232 9.96918C5.91721 10.0809 6.03765 10.1495 6.16721 10.1484H12.5411C12.6707 10.1495 12.7909 10.0809 12.856 9.96918C12.9211 9.8572 12.9211 9.71875 12.856 9.60677C12.7909 9.49479 12.6707 9.42622 12.5411 9.4273H6.16721ZM4.74577 11.8036C4.65202 11.8051 4.56261 11.8431 4.49642 11.9093L3.58735 12.7947L3.16699 12.3876C3.07498 12.2956 2.94021 12.2602 2.81478 12.2951C2.68956 12.3303 2.59277 12.4303 2.56174 12.5569C2.53071 12.6832 2.57042 12.8166 2.66526 12.9056L3.33735 13.5564C3.47732 13.6918 3.69976 13.6916 3.83952 13.5558L4.99946 12.4258C5.10753 12.3236 5.1416 12.1656 5.0854 12.0278C5.02919 11.8902 4.89442 11.801 4.74577 11.8036ZM6.16721 12.9368C6.037 12.9347 5.91547 13.0028 5.84972 13.1155C5.78396 13.2276 5.78396 13.367 5.84972 13.4796C5.91547 13.5918 6.037 13.6602 6.16721 13.6578H12.5411C12.6713 13.6602 12.7926 13.5918 12.8586 13.4796C12.9244 13.367 12.9244 13.2276 12.8586 13.1155C12.7926 13.0028 12.6713 12.9347 12.5411 12.9368H6.16721ZM4.74577 15.3129C4.65202 15.3147 4.56261 15.3526 4.49642 15.4188L3.58735 16.3043L3.16699 15.8971C3.07498 15.8051 2.94021 15.7697 2.81478 15.8047C2.68956 15.8398 2.59277 15.9399 2.56174 16.0662C2.53071 16.1929 2.57042 16.3262 2.66526 16.4151L3.33735 17.0658C3.47732 17.2016 3.69998 17.2012 3.83952 17.0651L4.99946 15.9355C5.10753 15.8331 5.1416 15.6751 5.0854 15.5375C5.02919 15.3997 4.89442 15.3105 4.74577 15.3129ZM6.16721 16.4464C6.03765 16.4451 5.91721 16.5137 5.85232 16.6257C5.78722 16.7376 5.78722 16.8761 5.85232 16.9881C5.91721 17.1 6.03765 17.1684 6.16721 17.1673H12.5411C12.6707 17.1684 12.7909 17.1 12.856 16.9881C12.9211 16.8761 12.9211 16.7376 12.856 16.6257C12.7909 16.5137 12.6707 16.4451 12.5411 16.4464H6.16721ZM14.0607 18.4481C14.3651 18.4481 14.6596 18.4905 14.9383 18.569C14.9699 18.584 15.0038 18.5942 15.0385 18.5994C16.3337 19.0115 17.2679 20.2211 17.2679 21.6556C17.2679 23.4312 15.8363 24.8628 14.0607 24.8628C13.1596 24.8628 12.3473 24.4939 11.7657 23.8984C11.7453 23.8696 11.7208 23.844 11.6933 23.822C11.1716 23.252 10.8538 22.492 10.8538 21.6556C10.8538 21.2526 10.9276 20.8674 11.0624 20.5128C11.0878 20.4737 11.1054 20.4301 11.1143 20.3845C11.6049 19.2439 12.7373 18.4481 14.0607 18.4481ZM4.74577 18.8225C4.65202 18.824 4.56261 18.862 4.49642 18.9282L3.58735 19.8138L3.16699 19.4067C3.07498 19.3145 2.94021 19.2791 2.81478 19.3142C2.68956 19.3494 2.59277 19.4492 2.56174 19.5757C2.53071 19.7023 2.57042 19.8355 2.66526 19.9245L3.33735 20.5753C3.47732 20.7109 3.69976 20.7105 3.83952 20.5747L4.99946 19.4449C5.10731 19.3427 5.14138 19.1845 5.0854 19.0469C5.02919 18.9093 4.89442 18.8201 4.74577 18.8225Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M15.375 20.5832L13 22.9582L15.375 20.5832ZM13 20.5832L15.375 22.9582L13 20.5832Z"
                                                        fill="white" />
                                                    <path d="M15.375 20.5832L13 22.9582M13 20.5832L15.375 22.9582"
                                                        stroke="white" stroke-width="0.548077" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>

                                                <span
                                                    style="color:white">{{ __('messages.observed_checklist') }}</span>
                                            </div>
                                        </th>


                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="19" height="31" viewBox="0 0 19 31"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_23_84" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="19"
                                                        height="31">
                                                        <path d="M0 0H19V30.0629H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_23_84)">
                                                        <path
                                                            d="M8.20963 2.99963C6.89407 2.99944 5.85312 4.07271 5.75755 5.39779H4.72532C4.25878 5.39779 3.88543 5.79533 3.88543 6.25711V6.81883H1.2198C0.544866 6.81883 0.00634766 7.39264 0.00634766 8.07055V27.7497C0.00634766 28.4276 0.544866 29 1.2198 29H15.2009C15.8758 29 16.4143 28.4276 16.4143 27.7497V8.07055C16.4143 7.39264 15.8758 6.81883 15.2009 6.81883H12.5354V6.25711C12.5354 5.79533 12.1621 5.39779 11.6953 5.39779H10.6633C10.5677 4.07271 9.52539 2.99944 8.20963 2.99963ZM8.20983 3.76577C9.157 3.76558 9.93404 4.56542 9.93384 5.58179C9.93325 5.63611 9.92928 5.69064 9.92453 5.74477C9.91441 5.85204 9.9501 5.95871 10.0227 6.03861C10.0952 6.11832 10.1979 6.16373 10.3058 6.16373H11.6953C11.7348 6.16373 11.7701 6.1901 11.7701 6.25711V8.77522C11.7701 8.84224 11.7348 8.86861 11.6953 8.86861H4.72532C4.72294 8.86861 4.72037 8.86861 4.71819 8.86822C4.71561 8.86802 4.71323 8.86782 4.71085 8.86742C4.70847 8.86703 4.70609 8.86643 4.70391 8.86564C4.67397 8.85731 4.65077 8.82955 4.65077 8.77522V6.25711C4.65077 6.1901 4.68587 6.16373 4.72552 6.16373H6.11484C6.2231 6.16373 6.32641 6.11792 6.39917 6.03762C6.47174 5.95732 6.50723 5.84986 6.49613 5.74199C6.49097 5.68846 6.4876 5.63572 6.48701 5.58179C6.48681 4.56542 7.26247 3.76558 8.20983 3.76577ZM8.20963 4.6023C7.61659 4.6023 7.14429 5.10572 7.14429 5.69798C7.14429 6.29023 7.61659 6.79484 8.20963 6.79484C8.80288 6.79484 9.27636 6.29023 9.27636 5.69798C9.27636 5.10572 8.80288 4.6023 8.20963 4.6023ZM8.20963 5.36844C8.37083 5.36844 8.50963 5.50248 8.50963 5.69798C8.50963 5.89348 8.37083 6.02751 8.20963 6.02751C8.04843 6.02751 7.90964 5.89348 7.90964 5.69798C7.90964 5.50248 8.04843 5.36844 8.20963 5.36844ZM1.2198 7.58616H3.88543V8.77522C3.88543 9.23681 4.25878 9.63455 4.72532 9.63455H11.6953C12.1621 9.63455 12.5354 9.23681 12.5354 8.77522V7.58616H15.2009C15.4473 7.58616 15.649 7.78642 15.649 8.07055V27.7497C15.649 28.0338 15.4473 28.2341 15.2009 28.2341H1.2198C0.973539 28.2341 0.771694 28.0338 0.771694 27.7497V8.07055C0.771694 7.78642 0.973539 7.58616 1.2198 7.58616ZM5.05169 11.8118C4.94819 11.8108 4.84865 11.8521 4.77608 11.9258L3.80929 12.868L3.36257 12.4342C3.26482 12.3359 3.12147 12.2982 2.98803 12.3353C2.85459 12.3727 2.75148 12.4794 2.71897 12.6141C2.68625 12.7491 2.72888 12.891 2.8304 12.9854L3.54399 13.6766C3.6128 13.7434 3.704 13.7819 3.79997 13.7847C3.90327 13.7874 4.0032 13.7486 4.07736 13.6766L5.30945 12.4757C5.42445 12.3688 5.46251 12.2024 5.40561 12.0561C5.3489 11.9098 5.20852 11.8128 5.05169 11.8118ZM6.26573 13.0185C6.12615 13.0156 5.99608 13.0885 5.92589 13.2091C5.8559 13.3298 5.85689 13.4791 5.92866 13.5989C6.00024 13.7185 6.1315 13.7898 6.27089 13.7847H13.3222C13.4622 13.7898 13.5936 13.7179 13.6652 13.5973C13.7366 13.4768 13.7366 13.3267 13.6652 13.2061C13.5936 13.0858 13.4622 13.0138 13.3222 13.0187H6.27089C6.2691 13.0187 6.26732 13.0185 6.26573 13.0185ZM5.05169 15.5414C4.94819 15.5406 4.84865 15.5819 4.77608 15.6556L3.80929 16.5978L3.36257 16.164C3.26482 16.0656 3.12147 16.0278 2.98803 16.0652C2.85459 16.1025 2.75148 16.2092 2.71897 16.344C2.68625 16.4789 2.72888 16.6208 2.8304 16.7152L3.54399 17.4064C3.6128 17.4732 3.704 17.5119 3.79997 17.5145C3.90327 17.5174 4.0032 17.4784 4.07736 17.4064L5.30945 16.2054C5.42445 16.0986 5.46251 15.9322 5.40561 15.7859C5.3489 15.6395 5.20852 15.5426 5.05169 15.5414ZM6.26573 16.7485C6.12634 16.7451 5.99627 16.8181 5.92608 16.9389C5.8559 17.0594 5.85689 17.2089 5.92866 17.3285C6.00024 17.4482 6.1315 17.5194 6.27089 17.5145H13.3222C13.4622 17.5196 13.5938 17.4478 13.6654 17.3271C13.737 17.2065 13.737 17.0564 13.6654 16.9359C13.5938 16.8153 13.4622 16.7434 13.3222 16.7485H6.27089C6.2691 16.7485 6.26752 16.7485 6.26573 16.7485ZM5.05169 19.2712C4.94819 19.2704 4.84865 19.3116 4.77608 19.3854L3.80929 20.3262L3.36257 19.8938C3.26482 19.7952 3.12147 19.7574 2.98783 19.7946C2.85419 19.8319 2.75128 19.9388 2.71857 20.0736C2.68605 20.2086 2.72868 20.3506 2.8304 20.445L3.54399 21.1362C3.6128 21.203 3.704 21.2416 3.79997 21.2442C3.90347 21.2468 4.0034 21.2073 4.07736 21.1348L5.30945 19.9352C5.42445 19.8283 5.46251 19.6622 5.40561 19.5157C5.3489 19.3693 5.20852 19.2724 5.05169 19.2712ZM6.26573 20.4781C6.12615 20.4751 5.99608 20.5481 5.92608 20.6688C5.8559 20.7894 5.85689 20.9387 5.92866 21.0584C6.00044 21.178 6.1315 21.2492 6.27089 21.2442H13.3222C13.4622 21.2492 13.5936 21.1774 13.6652 21.0569C13.7366 20.9363 13.7366 20.7864 13.6652 20.6657C13.5936 20.5451 13.4622 20.4733 13.3222 20.4783H6.27089C6.2691 20.4783 6.26732 20.4783 6.26573 20.4781ZM5.05169 23.0012C4.94819 23.0002 4.84865 23.0414 4.77608 23.1152L3.80929 24.056L3.36257 23.6235C3.26482 23.525 3.12147 23.4871 2.98783 23.5244C2.85419 23.5617 2.75128 23.6685 2.71857 23.8034C2.68605 23.9382 2.72868 24.0804 2.8304 24.1747L3.54399 24.8659C3.6128 24.9328 3.704 24.9714 3.79997 24.974C3.90347 24.9766 4.0034 24.9371 4.07736 24.8647L5.30945 23.665C5.42445 23.5581 5.46251 23.3918 5.40561 23.2454C5.3489 23.0991 5.20852 23.0021 5.05169 23.0012ZM6.27089 24.2067C6.05913 24.2067 5.88742 24.3786 5.88742 24.5905C5.88742 24.8023 6.05913 24.974 6.27089 24.974H13.3222C13.5337 24.974 13.7055 24.8023 13.7055 24.5905C13.7055 24.3786 13.5337 24.2067 13.3222 24.2067H6.27089Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>

                                                <span style="color:white">{{ __('messages.nr_of_ignition') }}</span>
                                            </div>
                                        </th>


                                        {{-- <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="14" height="24" viewBox="0 0 14 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_0_1" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="9" height="25">
                                                        <path d="M0 0H8.67744V25H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_0_1)">
                                                        <path
                                                            d="M2.38176 1.1237C2.19591 1.2483 2.02199 1.39089 1.86256 1.55032C1.20708 2.20557 0.845675 3.07823 0.84661 4.00722C0.84661 4.93668 1.20942 5.8105 1.86654 6.46738C2.26604 6.86642 2.75345 7.16214 3.27569 7.3218C3.44727 7.3744 3.56439 7.53243 3.56439 7.71173V17.292C3.56439 17.4713 3.44727 17.6295 3.27569 17.6821C2.75345 17.842 2.26604 18.1377 1.86654 18.5366C0.509284 19.8931 0.506946 22.0994 1.86256 23.4541C2.02199 23.6135 2.19591 23.7559 2.38176 23.8807V20.6783C2.38176 20.4532 2.56433 20.2709 2.78922 20.2706L5.86349 20.2664C5.86419 20.2664 5.86419 20.2664 5.86419 20.2664C5.97266 20.2664 6.07645 20.3094 6.15289 20.3856C6.22957 20.4626 6.27258 20.5661 6.27258 20.6746V23.8795C6.45445 23.7568 6.6265 23.6151 6.7878 23.4541C8.14342 22.0994 8.14108 19.8931 6.7836 18.5366C6.39694 18.1504 5.9439 17.8698 5.43756 17.7034C5.27019 17.648 5.15681 17.4916 5.15681 17.3156V7.68835C5.15681 7.51209 5.27019 7.3557 5.43756 7.30076C5.9439 7.13432 6.39694 6.8545 6.7836 6.46738C8.14178 5.11083 8.14342 2.905 6.7878 1.55032C6.6265 1.38926 6.45445 1.24736 6.27258 1.12463V4.32935C6.27258 4.43782 6.22957 4.54161 6.15289 4.61828C6.07645 4.69449 5.97266 4.73751 5.86419 4.73751C5.86419 4.73751 5.86419 4.73751 5.86349 4.73751L2.78922 4.7333C2.56433 4.73306 2.38176 4.55073 2.38176 4.32537V1.1237ZM2.78992 24.9724C2.73568 24.9724 2.68075 24.9619 2.62885 24.9394C2.12415 24.723 1.67204 24.4177 1.28516 24.031C-0.388849 22.3579 -0.387213 19.6341 1.28913 17.9596C1.70944 17.5405 2.20854 17.2132 2.74784 17.0023V8.00136C2.20784 7.79074 1.70874 7.4637 1.28913 7.04455C-0.387213 5.36938 -0.388849 2.64599 1.28516 0.973386C1.67204 0.586968 2.12415 0.281201 2.62885 0.0649662C2.75579 0.0100309 2.90002 0.0238231 3.0148 0.0990962C3.12981 0.174837 3.19831 0.302708 3.19831 0.439695V3.91792L5.45603 3.92096V0.443903C5.45603 0.307617 5.52382 0.17998 5.6379 0.104473C5.75105 0.0284985 5.89388 0.0154076 6.02128 0.0668363C6.51804 0.27372 6.97038 0.578553 7.36497 0.973386C8.17685 1.78456 8.62358 2.86293 8.62194 4.00955C8.62124 5.15501 8.17287 6.23315 7.361 7.04455C6.95518 7.45014 6.48952 7.76152 5.97359 7.97238V17.0316C6.49022 17.2431 6.95612 17.5543 7.361 17.9596C9.03734 19.6341 9.03898 22.3579 7.36497 24.031C6.96944 24.4258 6.51733 24.7311 6.02128 24.9373C5.89458 24.9892 5.75105 24.9761 5.6379 24.8999C5.52382 24.8244 5.45603 24.6968 5.45603 24.5605V21.083L3.19831 21.086V24.5645C3.19831 24.7017 3.12981 24.8296 3.0148 24.9051C2.94701 24.95 2.86893 24.9724 2.78992 24.9724Z"
                                                            fill="white" />
                                                    </g>
                                                    <mask id="mask1_0_1" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="6" y="3" width="14" height="19">
                                                        <path d="M6.46338 3.52985H19.0012V21.4832H6.46338V3.52985Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_0_1)">
                                                        <path
                                                            d="M9.87559 9.98098C8.44914 9.98098 7.28872 11.1138 7.28872 12.5059C7.28872 13.8994 8.44914 15.0329 9.87559 15.0329C11.3016 15.0329 12.462 13.8994 12.462 12.5059C12.462 11.1138 11.3016 9.98098 9.87559 9.98098ZM9.87559 15.849C7.99937 15.849 6.47217 14.3492 6.47217 12.5059C6.47217 10.664 7.99937 9.16513 9.87559 9.16513C11.7523 9.16513 13.2785 10.664 13.2785 12.5059C13.2785 14.3492 11.7523 15.849 9.87559 15.849ZM10.8389 21.4473H9.50483C9.27924 21.4473 9.09667 21.2647 9.09667 21.0391C9.09667 20.8135 9.27924 20.6312 9.50483 20.6312H10.8389C10.8948 20.5554 11.1157 19.9706 11.2929 19.5007C11.4021 19.2099 11.5232 18.8873 11.6651 18.546C11.7076 18.4455 11.7883 18.3653 11.8893 18.3246L12.6845 18.0034C12.7832 17.9639 12.8902 17.9634 12.9882 18.0022C13.3344 18.1402 13.6374 18.2643 13.9022 18.373C14.4923 18.6156 15.0538 18.8281 15.1933 18.8263L16.4381 17.5805C16.4262 17.4704 16.1151 16.8271 15.9086 16.4021C15.7763 16.1279 15.6368 15.8383 15.5098 15.5453C15.4661 15.4434 15.4652 15.3279 15.5082 15.2253L15.832 14.4572C15.8736 14.3592 15.9507 14.2814 16.0489 14.2398C16.5267 14.0368 16.9181 13.8807 17.2355 13.7538C17.6965 13.5698 18.1313 13.3966 18.207 13.3105L18.1853 11.6096C17.891 11.4175 16.6375 10.9705 16.1469 10.7954L16.0641 10.7664C15.9563 10.7279 15.8687 10.6453 15.8247 10.5397L15.5012 9.76708C15.4596 9.6682 15.4589 9.55716 15.4989 9.45781C15.6926 8.97344 15.8584 8.58609 15.9923 8.27308C16.1796 7.835 16.3558 7.42146 16.3495 7.31019C16.1104 7.10541 15.8991 6.88403 15.7235 6.70099C15.0977 6.04457 15.0968 6.04481 14.2826 6.42328C13.9588 6.57452 13.5392 6.76949 12.973 6.99998C12.8751 7.04019 12.7649 7.04019 12.667 7.00068L11.8694 6.67972C11.7705 6.63975 11.6917 6.56354 11.6485 6.46629C11.4236 5.95995 11.2546 5.55857 11.1213 5.24112C10.957 4.85096 10.8128 4.50802 10.7305 4.38857C10.0607 4.47459 9.61961 4.44701 9.30706 4.41241C9.08311 4.38716 8.92205 4.18566 8.94659 3.96194C8.97137 3.73729 9.16517 3.57553 9.398 3.60124C9.67478 3.63303 10.0773 3.65571 10.705 3.56851C10.7083 3.56851 10.7115 3.56851 10.7148 3.56851C11.3032 3.56851 11.4596 3.9402 11.8734 4.92483C11.9921 5.20629 12.1389 5.55436 12.3278 5.98473L12.8175 6.18156C13.2914 5.98473 13.6526 5.81642 13.938 5.68387C15.1812 5.10343 15.3607 5.13873 16.3145 6.13738C16.4851 6.31621 16.6918 6.53221 16.9508 6.78912C17.3473 7.18115 17.1574 7.62391 16.7427 8.59357C16.6254 8.86778 16.4837 9.20043 16.3184 9.60602L16.5083 10.0579C18.7428 10.8564 19.0012 11.0175 19.0012 11.5629V13.372C19.0012 13.9277 18.5427 14.1112 17.5387 14.5119C17.2596 14.6231 16.923 14.7573 16.5202 14.9266L16.3287 15.3801C16.4316 15.6078 16.5401 15.8322 16.6438 16.0468C17.1144 17.0185 17.4541 17.7205 17.0123 18.1612L15.6973 19.4462C15.3051 19.8343 14.8025 19.6262 13.5913 19.1278C13.3685 19.0362 13.1191 18.9333 12.8384 18.8214L12.3552 19.0168C12.2443 19.2903 12.1462 19.55 12.0569 19.7885C11.6803 20.7873 11.4315 21.4473 10.8389 21.4473Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>

                                                <span>{{ __('messages.no_preventive_maintenance') }}</span>
                                            </div>
                                        </th> --}}

                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="10" height="23" viewBox="0 0 10 23"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M4.31803 16.1278C4.31803 16.1146 4.31803 16.1057 4.31803 16.0925V2.48427C4.31803 2.26799 4.1418 2.09143 3.92576 2.09143C3.70982 2.09143 3.53348 2.26799 3.53348 2.48427V16.0925C3.53348 16.1057 3.53348 16.1146 3.53348 16.1278C2.46685 16.3132 1.65576 17.2445 1.65576 18.3657C1.65576 19.6192 2.66951 20.6389 3.92576 20.6389C5.17757 20.6389 6.19586 19.6237 6.19586 18.3657C6.19586 17.2445 5.38477 16.3132 4.31803 16.1278Z"
                                                        fill="white" />
                                                    <mask id="mask0_23_14" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="8"
                                                        height="23">
                                                        <path d="M0 0H7.88104V22.0697H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_23_14)">
                                                        <path
                                                            d="M6.1816 14.8882V2.24662C6.1816 1.00638 5.1767 0 3.93805 0C2.70393 0 1.69449 1.00638 1.69449 2.24662V14.8882C1.21405 15.2236 0.808507 15.6651 0.517567 16.1726C0.182599 16.7641 0.00195312 17.4394 0.00195312 18.1281C0.00195312 20.2997 1.76938 22.0697 3.93805 22.0697C6.10671 22.0697 7.87425 20.2997 7.87425 18.1281C7.87425 17.4394 7.69349 16.7641 7.35853 16.1726C7.06758 15.6606 6.66215 15.2236 6.1816 14.8882ZM3.93805 21.2796C2.20137 21.2796 0.786494 19.8627 0.786494 18.1236C0.786494 17.0157 1.35067 16.0138 2.29396 15.4311C2.40857 15.3605 2.48346 15.2325 2.48346 15.0957V2.24662C2.48346 1.44335 3.1358 0.790101 3.93805 0.790101C4.74029 0.790101 5.39263 1.44335 5.39263 2.24662V15.1001C5.39263 15.2369 5.46321 15.3649 5.58225 15.4355C6.52542 16.0138 7.08971 17.0201 7.08971 18.1281C7.08971 19.8671 5.67472 21.2796 3.93805 21.2796Z"
                                                            fill="white" />
                                                    </g>
                                                    <mask id="mask1_23_14" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="6" y="13" width="4"
                                                        height="2">
                                                        <path d="M6.74805 13.6161H9.99991V14.4294H6.74805V13.6161Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_23_14)">
                                                        <path
                                                            d="M9.60614 13.6349H7.16424C6.94831 13.6349 6.77197 13.8114 6.77197 14.0277C6.77197 14.244 6.94831 14.4205 7.16424 14.4205H9.60614C9.82219 14.4205 9.99842 14.244 9.99842 14.0277C9.99842 13.8114 9.82219 13.6349 9.60614 13.6349Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M7.16424 12.6018H8.61883C8.83477 12.6018 9.0111 12.4252 9.0111 12.209C9.0111 11.9927 8.83477 11.8161 8.61883 11.8161H7.16424C6.94831 11.8161 6.77197 11.9927 6.77197 12.209C6.77197 12.4252 6.94831 12.6018 7.16424 12.6018Z"
                                                        fill="white" />
                                                    <mask id="mask2_23_14" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="6" y="9" width="4"
                                                        height="2">
                                                        <path d="M6.74805 9.98502H9.99991V10.7984H6.74805V9.98502Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask2_23_14)">
                                                        <path
                                                            d="M9.60614 9.99329H7.16424C6.94831 9.99329 6.77197 10.1698 6.77197 10.3861C6.77197 10.6024 6.94831 10.779 7.16424 10.779H9.60614C9.82219 10.779 9.99842 10.6024 9.99842 10.3861C9.99842 10.1698 9.82219 9.99329 9.60614 9.99329Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M7.16424 8.9603H8.61883C8.83477 8.9603 9.0111 8.78374 9.0111 8.56746C9.0111 8.35118 8.83477 8.17462 8.61883 8.17462H7.16424C6.94831 8.17462 6.77197 8.35118 6.77197 8.56746C6.77197 8.78374 6.94831 8.9603 7.16424 8.9603Z"
                                                        fill="white" />
                                                    <mask id="mask3_23_14" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="6" y="6" width="4"
                                                        height="2">
                                                        <path d="M6.74805 6.3248H9.99991V7.13816H6.74805V6.3248Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask3_23_14)">
                                                        <path
                                                            d="M9.60614 6.35172H7.16424C6.94831 6.35172 6.77197 6.52828 6.77197 6.74455C6.77197 6.96083 6.94831 7.13739 7.16424 7.13739H9.60614C9.82219 7.13739 9.99842 6.96083 9.99842 6.74455C9.99842 6.52828 9.82219 6.35172 9.60614 6.35172Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M7.16424 5.31863H8.61883C8.83477 5.31863 9.0111 5.14207 9.0111 4.9258C9.0111 4.70952 8.83477 4.53296 8.61883 4.53296H7.16424C6.94831 4.53296 6.77197 4.70952 6.77197 4.9258C6.77197 5.14207 6.94831 5.31863 7.16424 5.31863Z"
                                                        fill="white" />
                                                    <mask id="mask4_23_14" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="6" y="2" width="4"
                                                        height="2">
                                                        <path d="M6.74805 2.69391H9.99991V3.50727H6.74805V2.69391Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask4_23_14)">
                                                        <path
                                                            d="M7.16424 3.50037H9.60614C9.82219 3.50037 9.99842 3.32381 9.99842 3.10753C9.99842 2.89125 9.82219 2.71469 9.60614 2.71469H7.16424C6.94831 2.71469 6.77197 2.89125 6.77197 3.10753C6.77197 3.32381 6.94831 3.50037 7.16424 3.50037Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>

                                                <span style="color:white">{{ __('messages.high_temperature') }}</span>
                                            </div>
                                        </th>

                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="51" height="18" viewBox="0 0 51 18"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_23_2" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="43"
                                                        height="18">
                                                        <path d="M0 0H42.8208V17.6566H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_23_2)">
                                                        <path
                                                            d="M1.5159 5.36207L1.97072 2.52832C2.08432 1.93078 2.54662 1.49677 3.06968 1.49677C3.23779 1.49677 3.40216 1.54171 3.55778 1.63117C3.57276 1.63908 3.58816 1.64699 3.60356 1.65406L7.9349 3.74296C7.9528 3.75336 7.97069 3.77084 7.98567 3.79289L9.46787 5.96793C9.85444 6.53551 10.479 6.87423 11.139 6.87423H24.2258C24.6186 6.87423 24.9948 7.0698 25.2582 7.4106L26.703 9.28395C27.2185 9.95265 28.211 10.0825 28.8651 9.56525C29.6378 8.95397 31.1333 7.83879 32.4637 7.24416C34.1656 6.48391 35.8708 6.09776 37.5315 6.09776C38.973 6.09776 40.1015 6.39403 40.8076 6.64911C39.4224 6.8193 36.8021 7.50298 33.846 10.1037C32.2127 11.5418 30.7385 14.0951 30.0048 15.4891C29.7839 15.9085 29.3998 16.1598 28.9779 16.1598H10.107C9.51032 16.1598 9.01098 15.6385 8.94606 14.946L8.44506 9.64639C8.37682 8.92277 7.9503 8.2807 7.33237 7.97028C7.2945 7.95114 7.25497 7.93532 7.21461 7.92284L1.99277 6.32995C1.64906 6.22467 1.43351 5.80023 1.5159 5.36207ZM1.55627 7.7618L6.70237 9.33222C6.84135 9.4221 6.93747 9.5923 6.95537 9.78745L7.45637 15.0871C7.5941 16.5522 8.73384 17.6566 10.107 17.6566H28.9779C29.9507 17.6566 30.8516 17.0932 31.3289 16.1856C32.0147 14.8836 33.3812 12.5072 34.8343 11.228C38.1399 8.31981 40.8513 8.09345 41.6036 8.09345C41.6785 8.09345 41.7239 8.09594 41.7318 8.09636C42.1067 8.1284 42.4446 7.88206 42.5278 7.51671L42.75 6.53759C42.8212 6.22259 42.6826 5.89719 42.4063 5.73033C42.3293 5.68414 40.4964 4.60099 37.5315 4.60099C35.6594 4.60099 33.7486 5.03042 31.8532 5.87722C30.3743 6.53801 28.7644 7.736 27.9367 8.39097C27.9363 8.39097 27.8872 8.36933 27.8868 8.36933L26.4425 6.4964C25.8945 5.78525 25.0864 5.37705 24.2258 5.37705H18.6203V3.1371H21.4017C21.8149 3.1371 22.1498 2.80129 22.1498 2.3885C22.1498 1.97488 21.8149 1.6395 21.4017 1.6395H14.3431C13.9299 1.6395 13.5949 1.97488 13.5949 2.3885C13.5949 2.80129 13.9295 3.1371 14.3431 3.1371H17.124V5.37746H11.1386C10.9721 5.37746 10.8136 5.28508 10.7037 5.12488L9.22195 2.94984C9.0788 2.7397 8.88906 2.56327 8.62857 2.41805L4.27475 0.316248C3.90191 0.108606 3.48538 0 3.06968 0C1.82882 0 0.748586 0.945415 0.497253 2.26949L0.0424384 5.10324C-0.178935 6.26753 0.486434 7.43515 1.55627 7.7618Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M29.0338 14.9859C29.0929 15.0084 29.1533 15.0192 29.2128 15.0192C29.4134 15.0192 29.6023 14.8972 29.6789 14.6992C29.9997 13.8636 30.42 13.0812 30.9277 12.3742C31.1012 12.1324 31.2872 11.8969 31.4799 11.6742C31.6601 11.4662 31.6372 11.1507 31.4296 10.9705C31.2211 10.7895 30.9061 10.8128 30.7255 11.0213C30.5132 11.2656 30.3089 11.5257 30.1175 11.7924C29.5598 12.5681 29.0988 13.4262 28.7471 14.3413C28.6485 14.598 28.7767 14.8873 29.0338 14.9859Z"
                                                        fill="white" />
                                                    <path
                                                        d="M32.2702 10.6722C32.398 10.6722 32.5257 10.6235 32.6235 10.5257C32.785 10.3634 32.9381 10.2219 33.0788 10.0991C33.2864 9.91771 33.3077 9.60269 33.1262 9.39462C32.9452 9.18863 32.6306 9.16657 32.423 9.34759C32.2665 9.48409 32.0963 9.64097 31.9173 9.82075C31.7226 10.0159 31.723 10.3322 31.9178 10.5265C32.0151 10.6235 32.1429 10.6722 32.2702 10.6722Z"
                                                        fill="white" />
                                                    <path
                                                        d="M4.24978 3.93611C4.55897 3.93611 4.81116 4.18787 4.81116 4.49748C4.81116 4.80709 4.55897 5.05927 4.24978 5.05927C3.94059 5.05927 3.68841 4.80709 3.68841 4.49748C3.68841 4.18787 3.94059 3.93611 4.24978 3.93611ZM4.24978 6.05718C5.10953 6.05718 5.80865 5.35723 5.80865 4.49748C5.80865 3.63773 5.10953 2.9382 4.24978 2.9382C3.39003 2.9382 2.69092 3.63773 2.69092 4.49748C2.69092 5.35723 3.39003 6.05718 4.24978 6.05718Z"
                                                        fill="white" />
                                                    <path
                                                        d="M48.5009 13.8473C47.808 13.8473 47.2445 13.2485 47.2445 12.5123C47.2445 12.0483 47.8871 10.9435 48.5013 10.0513C49.1151 10.9426 49.7572 12.0475 49.7572 12.5123C49.7572 13.2485 49.1937 13.8473 48.5009 13.8473ZM48.0265 8.66636C47.6956 9.09623 46.0469 11.3022 46.0469 12.5123C46.0469 13.9093 47.1476 15.0454 48.5009 15.0454C49.8541 15.0454 50.9548 13.9093 50.9548 12.5123C50.9548 11.3026 49.3057 9.09665 48.9753 8.66636C48.7489 8.3709 48.2528 8.3709 48.0265 8.66636Z"
                                                        fill="white" />
                                                </svg>

                                                <span style="color:white">{{ __('messages.Oil_pressure') }}</span>


                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="13" height="23" viewBox="0 0 13 23"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M1.97091 18.1964H0.74707V21.316H1.97091C2.12363 21.316 2.24703 21.4398 2.24703 21.5918V22.4342C2.24703 22.7465 2.50147 23 2.8141 23H9.70533C10.018 23 10.2716 22.7465 10.2716 22.4342V21.5918C10.2716 21.4398 10.3956 21.316 10.5477 21.316H11.7722V18.1972H10.5485C10.3964 18.1972 10.2722 18.0733 10.2722 17.9214V17.0789C10.2722 16.7666 10.0186 16.5131 9.70595 16.5131H9.28256C8.74576 16.5131 8.29507 16.1462 8.18649 15.6211C7.56826 12.6354 7.62847 9.04187 7.66139 8.00977H4.85866C4.89158 9.04109 4.95179 12.636 4.33356 15.6211C4.22498 16.1462 3.77429 16.5131 3.23749 16.5131H2.8141C2.50147 16.5131 2.24703 16.7666 2.24703 17.0789V17.9214C2.24703 18.0733 2.12363 18.1964 1.97091 18.1964ZM3.70908 19.7558C3.70908 18.3511 4.85367 17.2078 6.25971 17.2078C7.66638 17.2078 8.81019 18.3511 8.81019 19.7558C8.81019 21.1612 7.66638 22.3039 6.26034 22.3039C4.85367 22.3039 3.70908 21.1612 3.70908 19.7558ZM6.25971 16.2688C6.10761 16.2688 5.98359 16.1456 5.98359 15.9929V9.22253C5.98359 9.07058 6.10761 8.94656 6.25971 8.94656C6.41244 8.94656 6.53584 9.07058 6.53584 9.22253V15.9929C6.53584 16.1456 6.41182 16.2688 6.25971 16.2688Z"
                                                        fill="white" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M6.25981 17.7602C5.15859 17.7602 4.26221 18.6558 4.26221 19.7558C4.26221 20.8566 5.15859 21.7522 6.25981 21.7522C7.36165 21.7522 8.25726 20.8566 8.25726 19.7558C8.25726 18.6551 7.36165 17.7602 6.25981 17.7602Z"
                                                        fill="white" />
                                                    <mask id="mask0_24_130" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="10" y="3" width="3"
                                                        height="4">
                                                        <path d="M10.6782 3.63428H12.52V6.66945H10.6782V3.63428Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_24_130)">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M10.7129 3.64465V5.61995L12.5192 6.66189V4.66974C12.5072 4.55836 12.065 4.10673 10.7452 3.65651C10.7452 3.65511 10.7129 3.64465 10.7129 3.64465Z"
                                                            fill="white" />
                                                    </g>
                                                    <mask id="mask1_24_130" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="13"
                                                        height="3">
                                                        <path d="M0 0H12.5201V2.43613H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_24_130)">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M6.25993 0.926509C8.48312 0.926509 10.1667 1.39576 10.9728 1.67438C11.3526 1.80605 12.0367 2.07141 12.5203 2.41726V1.71916C12.5084 1.60715 12.0662 1.15614 10.747 0.705922C9.97886 0.443371 8.37516 0.00360107 6.26056 0.00360107C4.14595 0.00360107 2.54241 0.443371 1.7741 0.705922C0.457126 1.15552 0.0134567 1.60652 0.000976562 1.72056V2.41726C0.484583 2.07141 1.16865 1.80605 1.54852 1.67438C2.35317 1.39576 4.03659 0.926509 6.25993 0.926509Z"
                                                            fill="white" />
                                                    </g>
                                                    <mask id="mask2_24_130" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="1" width="13"
                                                        height="3">
                                                        <path d="M0 1.47766H12.5201V3.91379H0V1.47766Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask2_24_130)">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M6.25974 1.4783C4.14513 1.4783 2.54143 1.9187 1.77327 2.18062C0.454122 2.63162 0.0112321 3.08247 0 3.19588V3.89196C0.483606 3.54611 1.16767 3.28075 1.54754 3.14908C1.67437 3.10493 1.82304 3.05657 1.99199 3.00556C1.99901 3.00338 2.00603 3.00135 2.01445 2.99917C2.92067 2.72819 4.4016 2.40121 6.25974 2.40121C8.11772 2.40121 9.5974 2.72819 10.5044 2.99917C10.5127 3.00135 10.5205 3.00338 10.5289 3.00619C10.6971 3.05657 10.8457 3.10556 10.9726 3.14971C11.3524 3.28137 12.0365 3.54673 12.5201 3.89274V3.19448C12.5082 3.08247 12.066 2.63084 10.7468 2.18062C9.97726 1.9187 8.37434 1.4783 6.25974 1.4783Z"
                                                            fill="white" />
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M6.26001 4.31335C5.76798 4.31335 5.36768 4.71319 5.36768 5.20475C5.36768 5.69631 5.76798 6.09615 6.26001 6.09615C6.75266 6.09615 7.15296 5.69631 7.15296 5.20475C7.15218 4.71319 6.75204 4.31335 6.26001 4.31335Z"
                                                        fill="white" />
                                                    <mask id="mask3_24_130" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="3" width="2"
                                                        height="4">
                                                        <path d="M0 3.63428H1.81243V6.66945H0V3.63428Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask3_24_130)">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M0 4.67041V6.66178L1.80619 5.62V3.64392L1.7739 3.65515C0.454122 4.106 0.0118561 4.557 0 4.67041Z"
                                                            fill="white" />
                                                    </g>
                                                    <mask id="mask4_24_130" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="2" width="13"
                                                        height="9">
                                                        <path d="M0 2.91544H12.5201V10.5832H0V2.91544Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask4_24_130)">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M2.35844 3.47373V5.77819C2.35844 5.87694 2.30524 5.96789 2.22038 6.01703L0 7.29765V10.0012C0 10.3135 0.253659 10.5676 0.566287 10.5676H1.19357C1.5062 10.5676 1.76001 10.3135 1.76001 10.0012V8.57421C1.76001 7.958 2.2625 7.45583 2.87933 7.45583H9.63734C10.2542 7.45583 10.7559 7.958 10.7559 8.57421V10.0012C10.7559 10.3135 11.0103 10.5676 11.3229 10.5676H11.9496C12.2622 10.5676 12.5167 10.3135 12.5167 10.0012V7.29765L10.2961 6.01703C10.2106 5.96789 10.1581 5.87694 10.1581 5.77819V3.47373C9.28617 3.22865 7.9313 2.95206 6.25615 2.95206C4.58521 2.95284 3.23111 3.22865 2.35844 3.47373ZM4.81438 5.20473C4.81438 4.40927 5.46272 3.76155 6.25896 3.76155C7.05597 3.76155 7.70431 4.40927 7.70431 5.20473C7.70431 6.0008 7.05597 6.6479 6.25896 6.6479C5.46272 6.6479 4.81438 6.0008 4.81438 5.20473Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>

                                                <span style="color:white">{{ __('messages.transmission_oil') }}</span>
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
                                    </tr>
                                </thead>
                                <tbody class="text-left">
                                    @foreach ($response as $value)
                                        <tr class="forklifts" data="{{ json_encode($value) }}"
                                            style="cursor:pointer">

                                            <td>
                                                {{ $value->forklift->warehouse != null ? $value->forklift->warehouse->name : '-' }}
                                            </td>
                                            {{-- <td>
                                                @if ($value->forklift->status == 'Maintenance')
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
                                            </td> --}}
                                            <td>{{ $value->forklift->reg_no }}</td>

                                            @php
                                                $preventive = '-';
                                                $preventive_count = '0';
                                                $preventive_acc = '0';
                                                if (
                                                    $value->forklift->pending_maintenance != null &&
                                                    $value->position != null
                                                ) {
                                                    $preventive_acc =
                                                        $value->current_engine_hours -
                                                        $value->forklift->pending_maintenance->engine_hours;
                                                    $preventive_count =
                                                        $value->forklift->pending_maintenance->hours - $preventive_acc;
                                                    if ($preventive_count < 0) {
                                                        $preventive =
                                                            '<span class="badge badge-danger">' .
                                                            $preventive_acc .
                                                            '</span>';
                                                    } else {
                                                        $preventive = '<span class=""> ' . $preventive_acc . '</span>';
                                                    }
                                                }
                                            @endphp
                                            <td id="{{ 'remaining-hours-' . $value->forklift->id }}"
                                                data-preventive="{{ $preventive_count }}">
                                                {!! $preventive !!}
                                            </td>

                                            @php
                                                $general = '-';
                                                $general_count = '0';
                                                $general_acc = '0';
                                                if (
                                                    $value->forklift->general_hours != null &&
                                                    $value->position != null
                                                ) {
                                                    $general_acc =
                                                        $value->current_engine_hours -
                                                        $value->forklift->general_hours->engine_hours;
                                                    $general_count =
                                                        $value->forklift->general_hours->hours - $general_acc;
                                                    if ($general_count < 0) {
                                                        $general =
                                                            '<span class="badge badge-danger">' .
                                                            $general_acc .
                                                            '</span>';
                                                    } else {
                                                        $general = '<span class=""> ' . $general_acc . '</span>';
                                                    }
                                                }
                                            @endphp
                                            <td id="{{ 'remaining-hours-general-' . $value->forklift->id }}"
                                                data-general="{{ $general_count }}">
                                                {!! $general !!}
                                            </td>

                                            <td>{{ $value->forklift->completed_corrective_count }}</td>

                                            <td>{{ $value->forklift->daily_checklist != null ? __('messages.yes') : __('messages.no') }}
                                            </td>

                                            <td>{{ $value->forklift->last_time_checklist->COUNT() }}
                                            </td>

                                            <td>{{ isset($value->forklift->daily_observed) ? count($value->forklift->daily_observed->bad) : 0 }}

                                            </td>

                                            <td>{{ isset($value->ignitionCount) ? $value->ignitionCount : '-' }}</td>

                                            {{-- <td>{{ $value->forklift->preventive_count }}</td> --}}

                                            {{-- <td>{{ (count($value->forklift->latest_corrective) != 0 &&
                                                                                $value->forklift->latest_corrective != null ) ? explode('
                                                                                ',$value->forklift->latest_corrective[count($value->forklift->latest_corrective)
                                                                                -1]->maintenance_at)[0] : '-' }}</td> --}}
                                            {{-- <td>{{ $value->forklift->latest_corrective != null ??
                                                                                substr($value->forklift->latest_corrective[count($value->forklift->latest_corrective)
                                                                                -1]->maintenance_at, 0,
                                                                                strpos($value->forklift->latest_corrective[count($value->forklift->latest_corrective)
                                                                                -1]->maintenance_at, ' ') ?:
                                                                                strlen($value->forklift->latest_corrective[count($value->forklift->latest_corrective)
                                                                                -1]->maintenance_at)) }}</td> --}}

                                            <td>{{ $value->temperature }}</td>
                                            <td>{{ $value->oil }}</td>
                                            <td>{{ $value->transmission }}</td>



                                            <td>
                                                @if ($value->position != null)
                                                    {{ date('d-m-Y H:i:s', strtotime($value->position->serverTime . "-4 hours")) }}
                                                @else
                                                    -
                                                @endif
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
        {{--
    </div> --}}

    </div>
</div>

<div class="modal fade p-5" id="activitiesModal" tabindex="-1" role="dialog"
    aria-labelledby="activitiesModalLabel" aria-hidden="true">
    <div class="modal-dialog " role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true" style="    float: right;margin: 5px;">&times;</span>
            </button>
            <table id="activities_table" class="table table-striped text-center">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Alarm Type</th>
                    </tr>
                </thead>
                <tbody id="activities_table_body">
                    <tr>
                        <td colspan='2'>No data</td>
                    </tr>
                </tbody>
            </table>
        </div>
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

        $("#real_time_main_menu").addClass("menu-item-open");
        $("#dashboard_toggle_menu").addClass("menu-item-open");
        $("#dashboard_toggle_menu").addClass("menu-item-active");
        $("#operational_menu_div").addClass("menu-item-open");
        $("#operational_menu_div > a > .menu-text").addClass("text-light");
        $("#operational_maintenance_menu_div").addClass("sub-subsection-active-menu");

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

    function ajaxCall(from, to) {
        // Send the AJAX request
        $.ajax({
            type: "POST",
            url: "{{ url('get/maintenance/alarms') }}",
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
                $("#fork_temperature").html(response.temperature.length);
                $("#fork_oil").html(response.oil.length);
                $("#fork_transmission").html(response.transmission.length);
                // $("#preventive_maintenance").html(response.maintenance);

                $("#temp_alarms_div").on('click', function() {

                    $("#activitiesModal").modal("show");

                    $("#activities_table_body").html("")

                    if (response.temperature.length == 0) {
                        $("#activities_table_body").html("<tr ><td colspan='2'>No data</td></tr>")

                    } else {
                        for (let i = 0; i < response.temperature.length; i++) {
                            var formattedDate = (new Date(response.temperature[i].eventTime))
                                .toISOString()
                                .replace(/T|Z/g, ' ')
                                .trim();

                            addTableRow([formattedDate, response.temperature[i].type])
                        }
                    }


                });
                $("#oil_alarms_div").on('click', function() {

                    $("#activitiesModal").modal("show");

                    $("#activities_table_body").html("")

                    if (response.oil.length == 0) {
                        $("#activities_table_body").html("<tr ><td colspan='2'>No data</td></tr>")

                    } else {
                        for (let i = 0; i < response.oil.length; i++) {
                            var formattedDate = (new Date(response.oil[i].eventTime)).toISOString()
                                .replace(/T|Z/g, ' ')
                                .trim();

                            addTableRow([formattedDate, response.oil[i].type])
                        }
                    }


                });
                $("#transmission_alarms_div").on('click', function() {

                    $("#activitiesModal").modal("show");

                    $("#activities_table_body").html("")

                    if (response.transmission.length == 0) {
                        $("#activities_table_body").html("<tr ><td colspan='2'>No data</td></tr>")

                    } else {
                        for (let i = 0; i < response.transmission.length; i++) {
                            var formattedDate = (new Date(response.transmission[i].eventTime))
                                .toISOString()
                                .replace(/T|Z/g, ' ')
                                .trim();

                            addTableRow([formattedDate, response.transmission[i].type])
                        }
                    }


                });

            },
            error: function() {
                // Handle errors
            }
        });

        $.ajax({
            method: "POST",
            url: "{{ url('/get/maintenance/count') }}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                forklift_id: $("#forklift_id").val(),
                // type: type,
                from: from,
                to: to
            },
            success: function(response) {
                $("#preventive_maintenance").html(response.preventive);
                $("#general_maintenance").html(response.general);
                $("#corrective_maintenance").html(response.corrective);
            },
            error: function() {
                // Handle errors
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
    $(".forklifts").on('click', function() {

        let startDate, endDate, dateRange;
        var today = new Date();
        var starting_date = today.toLocaleDateString();
        var ending_date = today.toLocaleDateString();
        var date_range = starting_date + ' - ' + ending_date;
        ajaxCall(starting_date, ending_date)

        $(".forklifts").css("background-color", "");
        $(this).css("background-color", "#cfe4fd");
        var data = JSON.parse($(this).attr('data'));
        selected = data
        let address = "-"
        let last_time = "-"
        let speed = 0
        let braking = 0
        let acceleration = 0
        let contact = "Off"
        let motion = "Machine Stopped"
        if (data.position != null) {
            let serverTime = new Date(data.position.serverTimeLocal);
            last_time =
                `${serverTime.getDate()}-${serverTime.getMonth() + 1}-${serverTime.getFullYear()} ${serverTime.getHours()}:${serverTime.getMinutes()}:${serverTime.getSeconds()}`;
            braking = typeof data.braking !== 'undefined' ? data.braking : 0;
            accelerations = typeof data.accelerations !== 'undefined' ? data.accelerations : 0;
            contact = typeof data.position.attributes.ignition !== 'undefined' ? data.position.attributes
                .ignition : "Off";
            speed = (data.position.speed * 1.852).toFixed(2)
            motion = data.position.attributes.motion ? "Machine in Motion" : "Machine Stopped"
        }

        if (data.forklift.device != null) {
            $("#tc_device_id").val(data.forklift.device.tc_device_id)
        }
        if (data.forklift.warehouse != null) {
            address = data.forklift.warehouse.name
        }

        var diffInHrs = '-'
        if (data.forklift.pending_maintenance != null) {

            var date1 = new Date(data.forklift.pending_maintenance.maintenance_at);
            var date2 = new Date();

            var diffInMs = date1 - date2;
            diffInHrs = Math.floor(diffInMs / (1000 * 60 * 60));
        }

        if (data.engineKill !== "undefined") {
            if (data.engineKill) {
                if (!$("#toggle").is(":checked")) {
                    toggleSwitch()
                }
            } else {
                if ($("#toggle").is(":checked")) {
                    toggleSwitch()
                }
            }
        }

        $("#forklift_id").val(data.forklift.id);

        $("#fork_serie").html(data.forklift.serie)
        $("#fork_loc").html(address)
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
        $("#fork_brand").html(data.forklift.make)
        $("#fork_model").html(data.forklift.model)
        $("#fork_last_time").html(last_time)
        $("#fork_alarms").html(braking + accelerations);
        $("#contact").html(contact);
        $("#hrs_to_next_maintenance").html($("#remaining-hours-" + data.forklift.id).attr('data-preventive') +
            " hrs");
        $("#corrective_hours").html($("#remaining-hours-general-" + data.forklift.id).attr(
            'data-general') + " hrs");

        if (data.position && data.position.attributes.io449) {

            $("#odometer").html(((data.position.attributes.io449) / 3600).toFixed(2) + " hrs")
        } else {
            $("#odometer").html("0 hrs")

        }


        if (data.forklift.daily_observed != null) {
            let total = data.forklift.daily_observed.bad.length
            $("#checklists_forklift").html(total);
        } else {
            $("#checklists_forklift").html(0);
        }


        // if (today_navigate != from_navigate) {
        //     $(".info-table-header:last").trigger("click");
        // } else {
        //     $(".info-table-header:first").trigger("click");
        // }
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

    $('.toggle-input').change(function() {
        $(this).siblings('.toggle-label').toggleClass('checked');
    });

    $("#toggle").on('click', function() {
        var type = $(this).is(':checked')
        var id = $("#forklift_id").val()
        // console.log();
        $.ajax({
            url: "{{ url('immobilize/forklift') }}" + "/" + id + "/" + type,
            method: "GET",
            success: function(data, status, xhr) {
                if (data.result == "failed") {
                    toastr.error('Location not found!');
                    toggleSwitch();
                } else if (data.result == "success") {
                    if (type)
                        toastr.success('Engine cut off successfully!');
                    else
                        toastr.success('Engine restored successfully!');
                } else if (data.result == "device") {
                    toastr.error('No device attached!');
                    toggleSwitch();
                } else {
                    toastr.warning('Something went wrong.');

                }
            }
        });
    });
    // Toggle the switch on an event
    function toggleSwitch() {
        var checkbox = document.getElementById('toggle');
        checkbox.checked = !checkbox.checked;
        $(checkbox).trigger('change');
    }
</script>

@include('user.include.footer')

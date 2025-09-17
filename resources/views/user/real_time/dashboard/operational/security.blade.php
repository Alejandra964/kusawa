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

        th:nth-child(3),
        td:nth-child(3) {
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
<div id="kt_app_content " class="app-content  flex-column-fluid pt-0">
    <!--begin::Content container-->
    <div id="kt_app_content_container" class="app-container  mx-5">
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
                        <input type="hidden" id="forklift_id" value="0">
                        <input type="hidden" id="operator_id" value="0">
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
                            <h6 class="fw-600 text-center">{{ __('messages.security_elements') }}</h6>
                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.seat_belt') }}</p>
                                <span class="text-muted">

                                    <span id="fork_temperature">
                                        <svg width="50" height="50">
                                            <circle cx="25" cy="25" r="20" stroke="#d70504"
                                                stroke-width="4" fill="#d70504" />
                                            <text fill="#ffffff" font-size="20" font-family="Verdana" x="10"
                                                y="33">NO</text>
                                        </svg></span>
                                </span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.operator_identifier') }} </p>
                                <span class="text-muted">
                                    <span id="fork_operator">
                                        <svg width="50" height="50">
                                            <circle cx="25" cy="25" r="20" stroke="#d70504"
                                                stroke-width="4" fill="#d70504" />
                                            <text fill="#ffffff" font-size="20" font-family="Verdana" x="10"
                                                y="33">NO</text>
                                        </svg></span>
                                </span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.inspection_configured') }} </p>
                                <span class="text-muted">
                                    <span id="fork_checklist">
                                        <svg width="50" height="50">
                                            <circle cx="25" cy="25" r="20" stroke="#d70504"
                                                stroke-width="4" fill="#d70504" />
                                            <text fill="#ffffff" font-size="20" font-family="Verdana" x="10"
                                                y="33">NO</text>
                                        </svg></span>
                                </span>
                            </div>
                        </div>
                        <div id="kt_card_widget_13_chart" class="row p-6">
                            <h6 class="fw-600 text-center">{{ __('messages.daily_inspection') }} – Geoliftcheck</h6>

                            <div class="col-lg-4 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.inspection_registration') }}</p>
                                <span class="text-muted">

                                    <span id="good_percentage"> 0</span>
                                </span>


                            </div>
                            <div class="col-lg-4 three-tabs spanflx p-0">
                                <p class="fw-600">{{ __('messages.bad_items') }}</p>
                                <span class="text-muted">
                                    <span id="bad_items">
                                    </span>
                                </span>
                            </div>
                            <div class="col-lg-4 three-tabs spanflx  p-0">
                                <p class="fw-600">{{ __('messages.good_items') }}</p>
                                <span class="text-muted">
                                    <span id="good_items">
                                    </span>
                                </span>
                            </div>
                        </div>
                        <div id="kt_card_widget_13_chart" class="row p-6">
                            <div class="col-md-6 text-center" style="border-right: 3px solid #b7b6b6;">
                                <div class="col-lg-12 three-tabs spanflx p-0 ">
                                    <a href="{{ url('/inspections') }}">{{ __('messages.daily_inspection') }}</a>

                                </div>
                                <div class="col-lg-12 three-tabs spanflx p-0 ">
                                    <a href="javascript:void(0);" class="badge badge-danger my-1"
                                        id="disable_checklist">{{ __('messages.personalize_checklist') }}</a>

                                </div>

                            </div>
                            <div class="col-md-6" id="forklift_status">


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
                            <div class="row">
                                <div class="nav col-md-7 align-items-center">
                                    <div class="pagination-links text-center table-items" style="display:contents;">
                                        <span class="pr-5">
                                            {{ __('messages.showing_entries', ['from' => $forklift->firstItem(), 'to' => $forklift->lastItem(), 'total' => $forklift->total()]) }}
                                        </span>
                                        <form method="GET" action="{{ request()->url() }}" id="recordsPerPageForm"
                                            class="d-inline-block pr-2">
                                            <label for="recordsPerPage">{{ __('messages.view') }}:</label>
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
                            </div>
                            <table id="forklift_table" class="table mb-0">
                                <thead>
                                    <tr>
                                        {{-- <th class="th-lg" scope="col">#</th> --}}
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
                                                </svg> <span style="color:white">{{ __('messages.equipment') }}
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
                                                <a style="color:white" class="text-white h-100 dropdown-toggle "
                                                    data-toggle="dropdown" href="#" role="button"
                                                    aria-haspopup="true"
                                                    aria-expanded="false">{{ __('messages.location') }}</a>

                                                <div class="dropdown-menu">
                                                    @php
                                                        $selectedWarehouse = request()->query('warehouse_id');
                                                    @endphp

                                                    <a class="dropdown-item {{ is_null($selectedWarehouse) ? 'active' : '' }}"
                                                        href="{{ url('/operational/security') }}">
                                                        {{ __('messages.select_all') }}
                                                    </a>

                                                    @foreach ($warehouses as $item)
                                                        <a class="dropdown-item {{ $selectedWarehouse == $item->id ? 'active' : '' }}"
                                                            href="{{ url('/operational/security?warehouse_id=' . $item->id) }}">
                                                            {{ $item->name }}
                                                        </a>
                                                    @endforeach
                                                </div>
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
                                                <span style="color:white">{{ __('messages.exit_geofence') }}</span>
                                            </div>
                                        </th>

                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="27" height="31" viewBox="0 0 27 31"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_45_2310" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="3" y="0" width="15"
                                                        height="15">
                                                        <path d="M3.38477 0H17.522V14.0536H3.38477V0Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_45_2310)">
                                                        <path
                                                            d="M10.4522 1.42407C7.36721 1.42407 4.85764 3.93429 4.85764 7.01897C4.85764 10.1046 7.36721 12.6145 10.4522 12.6145C13.5369 12.6145 16.0468 10.1046 16.0468 7.01897C16.0468 3.93429 13.5369 1.42407 10.4522 1.42407ZM10.4522 14.0389C6.58232 14.0389 3.43359 10.8898 3.43359 7.01897C3.43359 3.14907 6.58232 -0.000305176 10.4522 -0.000305176C14.3224 -0.000305176 17.4708 3.14907 17.4708 7.01897C17.4708 10.8898 14.3224 14.0389 10.4522 14.0389Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M0.712264 20.8601C0.631552 20.8601 0.549534 20.8461 0.468822 20.817C0.0989225 20.6827 -0.0915825 20.2739 0.0433722 19.9046C1.62884 15.5439 5.81179 12.6145 10.4522 12.6145C13.6996 12.6145 16.7702 14.0333 18.8798 16.5063C19.1341 16.8056 19.0978 17.2549 18.7991 17.5101C18.5014 17.7653 18.0521 17.7297 17.795 17.43C15.9579 15.275 13.2823 14.0388 10.4522 14.0388C6.40813 14.0388 2.76338 16.5919 1.38116 20.3912C1.27626 20.6807 1.00276 20.8601 0.712264 20.8601Z"
                                                        fill="white" />
                                                    <mask id="mask1_45_2310" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="13" y="17" width="14"
                                                        height="14">
                                                        <path d="M13.6738 17.4834H27.0004V30.805H13.6738V17.4834Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_45_2310)">
                                                        <path
                                                            d="M20.3473 18.9459C17.4714 18.9459 15.1311 21.2862 15.1311 24.1634C15.1311 27.0409 17.4714 29.3809 20.3473 29.3809C23.2235 29.3809 25.5638 27.0409 25.5638 24.1634C25.5638 21.2862 23.2235 18.9459 20.3473 18.9459ZM20.3473 30.8053C16.6858 30.8053 13.707 27.8258 13.707 24.1634C13.707 20.5013 16.6858 17.5219 20.3473 17.5219C24.009 17.5219 26.9878 20.5013 26.9878 24.1634C26.9878 27.8258 24.009 30.8053 20.3473 30.8053Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M19.7587 26.4456H21.2233V24.982H19.7587V26.4456ZM21.9353 27.87H19.0467C18.6532 27.87 18.335 27.551 18.335 27.1573V24.27C18.335 23.8762 18.6532 23.558 19.0467 23.558H21.9353C22.3287 23.558 22.6473 23.8762 22.6473 24.27V27.1573C22.6473 27.551 22.3287 27.87 21.9353 27.87Z"
                                                        fill="white" />
                                                    <path
                                                        d="M21.8293 24.2934C21.4359 24.2934 21.1173 23.9752 21.1173 23.5814C21.1173 23.2357 20.8363 22.9547 20.4915 22.9547C20.1452 22.9547 19.8642 23.2357 19.8642 23.5814C19.8642 23.9752 19.5459 24.2934 19.1521 24.2934C18.7587 24.2934 18.4404 23.9752 18.4404 23.5814C18.4404 22.4508 19.3609 21.5303 20.4915 21.5303C21.6222 21.5303 22.5414 22.4508 22.5414 23.5814C22.5414 23.9752 22.2228 24.2934 21.8293 24.2934Z"
                                                        fill="white" />
                                                </svg>


                                                <span style="color:white">{{ __('messages.seat_belt') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="31" height="23" viewBox="0 0 31 23"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M27.3096 0.00384521H3.69037C3.56965 0.00384521 3.44893 0.0101989 3.32896 0.021785C3.20861 0.0337449 3.08939 0.0516847 2.97091 0.0756045C2.85206 0.0991505 2.73507 0.128676 2.61959 0.163809C2.5041 0.198941 2.39048 0.239679 2.27873 0.286024C2.16698 0.332368 2.05785 0.383945 1.95133 0.441128C1.84481 0.498311 1.74128 0.560353 1.64112 0.627627C1.54058 0.694902 1.44341 0.766661 1.35034 0.843653C1.25691 0.920271 1.16721 1.00137 1.082 1.08696C0.996407 1.17255 0.915304 1.26187 0.838686 1.35531C0.762068 1.44912 0.690309 1.54592 0.623035 1.64646C0.555761 1.747 0.493719 1.8509 0.436909 1.95742C0.379726 2.06393 0.328149 2.17344 0.281805 2.28519C0.23546 2.39657 0.194722 2.51056 0.15959 2.62605C0.124458 2.74191 0.0953053 2.85927 0.0713855 2.97774C0.0478395 3.09622 0.0298997 3.21582 0.0179398 3.33617C0.00597994 3.45651 0 3.57723 0 3.69833V18.4759C0 18.597 0.00597994 18.7173 0.0179398 18.838C0.0298997 18.9584 0.0478395 19.0776 0.0713855 19.1965C0.0953053 19.3149 0.124458 19.4323 0.15959 19.5478C0.194722 19.6636 0.23546 19.7773 0.281805 19.889C0.328149 20.0008 0.379726 20.1099 0.436909 20.2168C0.493719 20.3233 0.555761 20.4268 0.623035 20.5277C0.690309 20.6283 0.762068 20.7251 0.838686 20.8185C0.915304 20.9123 0.996407 21.0016 1.082 21.0872C1.16721 21.1728 1.25691 21.2539 1.35034 21.3305C1.44341 21.4075 1.54058 21.4793 1.64112 21.5466C1.74128 21.6138 1.84481 21.6759 1.95133 21.7331C2.05785 21.7903 2.16698 21.8418 2.27873 21.8882C2.39048 21.9345 2.5041 21.9753 2.61959 22.0104C2.73507 22.0455 2.85206 22.075 2.97091 22.0986C3.08939 22.1225 3.20861 22.1401 3.32896 22.152C3.44893 22.164 3.56965 22.17 3.69037 22.1704H27.3096C27.4304 22.17 27.5511 22.164 27.671 22.152C27.7914 22.1401 27.9106 22.1225 28.0291 22.0986C28.1476 22.075 28.2649 22.0455 28.3804 22.0104C28.4959 21.9753 28.6095 21.9345 28.7213 21.8882C28.833 21.8418 28.9418 21.7903 29.0487 21.7331C29.1552 21.6759 29.2587 21.6138 29.3589 21.5466C29.4594 21.4793 29.5566 21.4075 29.6497 21.3305C29.7431 21.2539 29.8328 21.1728 29.918 21.0872C30.0036 21.0016 30.0847 20.9123 30.1613 20.8185C30.2379 20.7251 30.3097 20.6283 30.377 20.5277C30.4442 20.4268 30.5063 20.3233 30.5631 20.2168C30.6203 20.1099 30.6719 20.0008 30.7182 19.889C30.7645 19.7773 30.8053 19.6636 30.8404 19.5478C30.8755 19.4323 30.9047 19.3149 30.9286 19.1965C30.9522 19.0776 30.9701 18.9584 30.9821 18.838C30.994 18.7173 31 18.597 31 18.4759V3.69833C31 3.57723 30.994 3.45651 30.9821 3.33617C30.9701 3.21582 30.9522 3.09622 30.9286 2.97774C30.9047 2.85927 30.8755 2.74191 30.8404 2.62605C30.8053 2.51056 30.7645 2.39657 30.7182 2.28519C30.6719 2.17344 30.6203 2.06393 30.5631 1.95742C30.5063 1.8509 30.4442 1.747 30.377 1.64646C30.3097 1.54592 30.2379 1.44912 30.1613 1.35531C30.0847 1.26187 30.0036 1.17255 29.918 1.08696C29.8328 1.00137 29.7431 0.920271 29.6497 0.843653C29.5566 0.766661 29.4594 0.694902 29.3589 0.627627C29.2587 0.560353 29.1552 0.498311 29.0487 0.441128C28.9418 0.383945 28.833 0.332368 28.7213 0.286024C28.6095 0.239679 28.4959 0.198941 28.3804 0.163809C28.2649 0.128676 28.1476 0.0991505 28.0291 0.0756045C27.9106 0.0516847 27.7914 0.0337449 27.671 0.021785C27.5511 0.0101989 27.4304 0.00384521 27.3096 0.00384521ZM29.5237 18.4759C29.5237 18.5484 29.52 18.6209 29.5129 18.693C29.5058 18.7652 29.4949 18.8369 29.4807 18.9083C29.4665 18.9793 29.449 19.0496 29.428 19.1191C29.4067 19.1886 29.3824 19.2566 29.3548 19.3239C29.3267 19.3908 29.2957 19.4562 29.2617 19.5201C29.2273 19.5844 29.1903 19.6464 29.15 19.7066C29.1096 19.7672 29.0666 19.8255 29.0203 19.8815C28.9743 19.9376 28.9257 19.9914 28.8745 20.0426C28.8233 20.0938 28.7695 20.1424 28.7134 20.1888C28.6577 20.2347 28.5994 20.2777 28.5393 20.3181C28.4787 20.3584 28.4167 20.3958 28.3528 20.4302C28.2888 20.4642 28.2234 20.4952 28.1565 20.5233C28.0896 20.5509 28.0212 20.5756 27.9521 20.5965C27.8826 20.6178 27.8123 20.6354 27.7413 20.6496C27.6703 20.6638 27.5985 20.6742 27.5264 20.6817C27.4543 20.6888 27.3821 20.6926 27.3096 20.6926H3.69037C3.61786 20.6926 3.54573 20.6888 3.4736 20.6817C3.40146 20.6742 3.3297 20.6638 3.25869 20.6496C3.18768 20.6354 3.11742 20.6178 3.0479 20.5965C2.97876 20.5756 2.91036 20.5509 2.84346 20.5233C2.77656 20.4952 2.71115 20.4642 2.64724 20.4302C2.58333 20.3958 2.52129 20.3584 2.46074 20.3181C2.40057 20.2777 2.34227 20.2347 2.28621 20.1888C2.23052 20.1424 2.1767 20.0938 2.12549 20.0426C2.07429 19.9914 2.0257 19.9376 1.97936 19.8815C1.93339 19.8255 1.89041 19.7672 1.85004 19.7066C1.80968 19.6464 1.77268 19.5844 1.73829 19.5201C1.70428 19.4562 1.67326 19.3908 1.64523 19.3239C1.61757 19.2566 1.59328 19.1886 1.57198 19.1191C1.55105 19.0496 1.53348 18.9793 1.51928 18.9083C1.50508 18.8369 1.49424 18.7652 1.48714 18.693C1.48003 18.6209 1.4763 18.5484 1.4763 18.4759V3.69833C1.4763 3.62582 1.48003 3.55331 1.48714 3.48118C1.49424 3.40867 1.50508 3.33729 1.51928 3.2659C1.53348 3.19489 1.55105 3.12463 1.57198 3.05511C1.59328 2.98559 1.61757 2.91757 1.64523 2.8503C1.67326 2.7834 1.70428 2.71799 1.73829 2.65371C1.77268 2.58979 1.80968 2.52775 1.85004 2.46721C1.89041 2.40703 1.93339 2.34873 1.97936 2.29267C2.0257 2.2366 2.07429 2.18279 2.12549 2.13158C2.1767 2.08038 2.23052 2.03142 2.28621 1.98545C2.34227 1.93948 2.40057 1.89612 2.46074 1.85576C2.52129 1.81577 2.58333 1.77839 2.64724 1.74401C2.71115 1.71 2.77656 1.67898 2.84346 1.65094C2.91036 1.62329 2.97876 1.59862 3.0479 1.57769C3.11742 1.55639 3.18768 1.53882 3.25869 1.52462C3.3297 1.51042 3.40146 1.49958 3.4736 1.49248C3.54573 1.48537 3.61786 1.48164 3.69037 1.48164H27.3096C27.3821 1.48164 27.4543 1.48537 27.5264 1.49248C27.5985 1.49958 27.6703 1.51042 27.7413 1.52462C27.8123 1.53882 27.8826 1.55639 27.9521 1.57769C28.0212 1.59862 28.0896 1.62329 28.1565 1.65094C28.2234 1.67898 28.2888 1.71 28.3528 1.74401C28.4167 1.77839 28.4787 1.81577 28.5393 1.85613C28.5994 1.89612 28.6577 1.93948 28.7134 1.98545C28.7695 2.03142 28.8233 2.08038 28.8745 2.13158C28.9257 2.18279 28.9743 2.2366 29.0203 2.29267C29.0666 2.34873 29.1096 2.40703 29.15 2.46721C29.1903 2.52775 29.2273 2.58979 29.2617 2.65371C29.2957 2.71799 29.3267 2.7834 29.3548 2.8503C29.3824 2.91757 29.4067 2.98559 29.428 3.05511C29.449 3.12463 29.4665 3.19489 29.4807 3.2659C29.4949 3.33729 29.5058 3.40867 29.5129 3.48118C29.52 3.55331 29.5237 3.62582 29.5237 3.69833V18.4759ZM9.59518 11.8258C9.7159 11.8258 9.83662 11.8198 9.95697 11.8082C10.0773 11.7963 10.1965 11.7787 10.315 11.7548C10.4339 11.7313 10.5509 11.7021 10.6663 11.667C10.7822 11.6318 10.8958 11.5911 11.0076 11.5448C11.1193 11.4984 11.2285 11.4468 11.335 11.3896C11.4415 11.3328 11.545 11.2704 11.6456 11.2031C11.7461 11.1362 11.8429 11.0641 11.9363 10.9875C12.0298 10.9105 12.1195 10.8294 12.2047 10.7438C12.2903 10.6582 12.3714 10.5689 12.448 10.4751C12.5246 10.3817 12.5967 10.2845 12.6636 10.1839C12.7309 10.0834 12.793 9.97988 12.8498 9.87299C12.9069 9.76647 12.9585 9.65696 13.0049 9.54521C13.0512 9.43346 13.0916 9.31984 13.1267 9.20398C13.1618 9.08812 13.1914 8.97114 13.2149 8.85228C13.2385 8.73343 13.256 8.61421 13.268 8.49349C13.2799 8.37314 13.2856 8.25242 13.2856 8.1317C13.2856 8.01061 13.2799 7.88989 13.268 7.76954C13.256 7.6492 13.2385 7.5296 13.2149 7.41075C13.1914 7.29227 13.1618 7.17491 13.1267 7.05905C13.0916 6.94319 13.0512 6.82957 13.0049 6.71782C12.9585 6.60607 12.9069 6.49656 12.8498 6.39005C12.793 6.28315 12.7309 6.17963 12.6636 6.07909C12.5967 5.97855 12.5246 5.88138 12.448 5.78794C12.3714 5.69413 12.2903 5.6048 12.2047 5.51922C12.1195 5.43363 12.0298 5.35253 11.9363 5.27591C11.8429 5.19892 11.7461 5.12716 11.6456 5.05988C11.545 4.99261 11.4415 4.93057 11.335 4.87338C11.2285 4.8162 11.1193 4.76462 11.0076 4.71828C10.8958 4.67193 10.7822 4.6312 10.6663 4.59606C10.5509 4.56093 10.4339 4.53178 10.315 4.50823C10.1965 4.48469 10.0773 4.46675 9.95697 4.45479C9.83662 4.4432 9.7159 4.43722 9.59518 4.43722C9.47446 4.43722 9.35374 4.4432 9.2334 4.45479C9.11305 4.46675 8.99383 4.48469 8.87535 4.50823C8.75687 4.53178 8.63952 4.56093 8.52403 4.59606C8.40817 4.6312 8.29455 4.67193 8.1828 4.71828C8.07142 4.76462 7.96229 4.8162 7.8554 4.87338C7.74888 4.93057 7.64535 4.99261 7.54481 5.05988C7.44428 5.12716 7.34748 5.19892 7.25404 5.27591C7.1606 5.35253 7.07128 5.43363 6.98569 5.51922C6.9001 5.6048 6.819 5.69413 6.74238 5.78794C6.66576 5.88138 6.594 5.97855 6.52673 6.07909C6.45945 6.17963 6.39741 6.28315 6.3406 6.39005C6.28342 6.49656 6.23184 6.60607 6.1855 6.71782C6.13953 6.82957 6.09879 6.94319 6.06366 7.05905C6.02853 7.17491 5.99937 7.29227 5.97583 7.41075C5.95191 7.5296 5.93434 7.6492 5.92238 7.76954C5.9108 7.88989 5.90482 8.01061 5.90482 8.1317C5.90482 8.25242 5.9108 8.37314 5.92276 8.49349C5.93472 8.61383 5.95265 8.73343 5.9762 8.85191C5.99975 8.97076 6.02927 9.08774 6.06441 9.20361C6.09954 9.31947 6.14028 9.43309 6.18662 9.54484C6.23296 9.65659 6.28454 9.76572 6.34135 9.87224C6.39853 9.97913 6.46058 10.0827 6.52785 10.1832C6.59475 10.2837 6.66688 10.3809 6.7435 10.4743C6.82012 10.5678 6.90122 10.6575 6.98681 10.7431C7.07202 10.8283 7.16135 10.9094 7.25479 10.9864C7.34822 11.063 7.4454 11.1351 7.54556 11.2024C7.6461 11.2697 7.74963 11.3317 7.85614 11.3885C7.96266 11.4457 8.0718 11.4977 8.18355 11.5436C8.29492 11.59 8.40854 11.6311 8.5244 11.6662C8.63989 11.7014 8.75687 11.7309 8.87535 11.7544C8.99383 11.778 9.11343 11.7959 9.23377 11.8079C9.35374 11.8198 9.47446 11.8258 9.59518 11.8258ZM9.59518 5.91501C9.66769 5.91501 9.7402 5.91838 9.81233 5.92548C9.88446 5.93258 9.95622 5.94342 10.0272 5.95762C10.0982 5.97182 10.1685 5.98939 10.238 6.01032C10.3075 6.03125 10.3756 6.05592 10.4425 6.08357C10.5097 6.1116 10.5751 6.14225 10.6391 6.17664C10.703 6.21102 10.765 6.24802 10.8256 6.28839C10.8857 6.32875 10.944 6.37211 11.0001 6.41808C11.0562 6.46405 11.1096 6.51263 11.1608 6.56421C11.2124 6.61541 11.261 6.66923 11.3069 6.7253C11.3529 6.78136 11.3959 6.83966 11.4363 6.90021C11.4766 6.96038 11.514 7.02242 11.548 7.08671C11.5824 7.15062 11.613 7.21602 11.6411 7.2833C11.6687 7.3502 11.693 7.41859 11.7143 7.48811C11.7353 7.55763 11.7528 7.62789 11.767 7.69928C11.7812 7.77029 11.7917 7.84205 11.7988 7.91418C11.8059 7.98669 11.8096 8.05882 11.8096 8.1317C11.8096 8.20421 11.8059 8.27672 11.7988 8.34885C11.7917 8.42098 11.7812 8.49274 11.767 8.56413C11.7528 8.63514 11.7353 8.7054 11.7143 8.77492C11.693 8.84444 11.6687 8.91283 11.6411 8.97973C11.613 9.04701 11.5824 9.11241 11.548 9.17632C11.514 9.24061 11.4766 9.30265 11.4363 9.3632C11.3959 9.42337 11.3529 9.48167 11.3069 9.53774C11.261 9.5938 11.2124 9.64762 11.1608 9.69882C11.1096 9.7504 11.0562 9.79898 11.0001 9.84495C10.944 9.89093 10.8857 9.93428 10.8256 9.97464C10.765 10.015 10.703 10.0524 10.6391 10.0864C10.5751 10.1208 10.5097 10.1518 10.4425 10.1795C10.3756 10.2071 10.3075 10.2318 10.238 10.2527C10.1685 10.2736 10.0982 10.2916 10.0272 10.3054C9.95622 10.3196 9.88446 10.3305 9.81233 10.3376C9.7402 10.3447 9.66769 10.348 9.59518 10.348C9.52268 10.348 9.45017 10.3447 9.37804 10.3376C9.30591 10.3305 9.23452 10.3196 9.16313 10.3054C9.09212 10.2916 9.02186 10.2736 8.95234 10.2527C8.8832 10.2318 8.8148 10.2071 8.7479 10.1795C8.681 10.1518 8.61522 10.1208 8.55131 10.0864C8.4874 10.0524 8.42536 10.015 8.36519 9.97464C8.30464 9.93428 8.24671 9.89093 8.19065 9.84495C8.13459 9.79898 8.08077 9.7504 8.02956 9.69882C7.97836 9.64762 7.9294 9.5938 7.88343 9.53774C7.83746 9.48167 7.79448 9.42337 7.75411 9.3632C7.71375 9.30265 7.67675 9.24061 7.64236 9.17632C7.60835 9.11241 7.57733 9.04701 7.54967 8.97973C7.52164 8.91283 7.49735 8.84444 7.47642 8.77492C7.45511 8.7054 7.43755 8.63514 7.42335 8.56413C7.40952 8.49274 7.39868 8.42098 7.39158 8.34885C7.38448 8.27672 7.38111 8.20421 7.38111 8.1317C7.38111 8.05882 7.38448 7.98669 7.39195 7.91418C7.39905 7.84205 7.40952 7.77029 7.42372 7.69928C7.43792 7.62827 7.45586 7.55763 7.47679 7.48849C7.4981 7.41897 7.52239 7.35057 7.55005 7.28367C7.57808 7.21677 7.60872 7.15099 7.64311 7.08708C7.67749 7.02317 7.71449 6.96113 7.75486 6.90058C7.79522 6.84041 7.8382 6.7821 7.88418 6.72604C7.93015 6.66998 7.97911 6.61616 8.03031 6.56496C8.08151 6.51338 8.13496 6.46479 8.19102 6.41882C8.24708 6.37285 8.30539 6.3295 8.36556 6.28913C8.42573 6.24877 8.48815 6.21177 8.55206 6.17738C8.61597 6.143 8.68138 6.11198 8.74828 6.08432C8.81518 6.05666 8.8832 6.032 8.95272 6.01107C9.02223 5.98976 9.0925 5.9722 9.16351 5.95799C9.23452 5.94379 9.30628 5.93295 9.37841 5.92585C9.45055 5.91875 9.52268 5.91501 9.59518 5.91501ZM14.7619 16.9981C14.7619 17.0467 14.757 17.0945 14.7476 17.1423C14.7383 17.1898 14.7241 17.2362 14.7058 17.281C14.6871 17.3259 14.6643 17.3681 14.6374 17.4085C14.6105 17.4488 14.5798 17.4862 14.5458 17.5206C14.5114 17.555 14.4741 17.5856 14.4337 17.6125C14.3937 17.6394 14.3511 17.6622 14.3063 17.6809C14.2614 17.6992 14.2154 17.7134 14.168 17.7228C14.1201 17.7321 14.0723 17.737 14.0237 17.737C13.9755 17.737 13.9273 17.7321 13.8798 17.7228C13.8323 17.7134 13.786 17.6992 13.7412 17.6809C13.6967 17.6622 13.6541 17.6394 13.6137 17.6125C13.5733 17.5856 13.5363 17.555 13.502 17.5206C13.4676 17.4862 13.4369 17.4488 13.41 17.4085C13.3831 17.3681 13.3603 17.3259 13.342 17.281C13.3233 17.2362 13.3095 17.1898 13.2998 17.1423C13.2904 17.0945 13.2856 17.0467 13.2856 16.9981C13.2856 16.9256 13.2818 16.8531 13.2747 16.7809C13.2676 16.7088 13.2568 16.637 13.2426 16.5657C13.2284 16.4946 13.2108 16.4244 13.1899 16.3549C13.1686 16.2853 13.1443 16.2173 13.1166 16.1501C13.0886 16.0832 13.0576 16.0177 13.0236 15.9538C12.9892 15.8896 12.9522 15.8275 12.9118 15.7673C12.8714 15.7068 12.8285 15.6485 12.7825 15.5924C12.7365 15.5364 12.6876 15.4829 12.6364 15.4313C12.5852 15.3801 12.5317 15.3315 12.4756 15.2852C12.4196 15.2392 12.3613 15.1963 12.3011 15.1559C12.2409 15.1155 12.1785 15.0781 12.1146 15.0438C12.0507 15.0098 11.9853 14.9787 11.9184 14.9507C11.8515 14.923 11.7831 14.8987 11.714 14.8774C11.6444 14.8565 11.5742 14.8386 11.5032 14.8244C11.4321 14.8102 11.3604 14.7997 11.2883 14.7922C11.2161 14.7851 11.144 14.7814 11.0715 14.7814H8.11889C8.04638 14.7814 7.97425 14.7851 7.90211 14.7922C7.82998 14.7997 7.75822 14.8102 7.68721 14.8244C7.6162 14.8386 7.54593 14.8565 7.47642 14.8774C7.40727 14.8987 7.33888 14.923 7.27198 14.9507C7.20508 14.9787 7.13967 15.0098 7.07576 15.0438C7.01185 15.0781 6.94981 15.1155 6.88926 15.1559C6.82909 15.1963 6.77116 15.2392 6.7151 15.2852C6.65904 15.3315 6.60522 15.3801 6.55401 15.4313C6.50281 15.4829 6.45422 15.5364 6.40825 15.5924C6.36228 15.6485 6.31893 15.7068 6.27856 15.7673C6.2382 15.8275 6.2012 15.8896 6.16681 15.9538C6.1328 16.0177 6.10178 16.0832 6.07412 16.1501C6.04609 16.2173 6.0218 16.2853 6.00049 16.3549C5.97956 16.4244 5.962 16.4946 5.9478 16.5657C5.93359 16.637 5.92276 16.7088 5.91565 16.7809C5.90855 16.8531 5.90482 16.9256 5.90482 16.9981C5.90482 17.0467 5.89996 17.0945 5.89061 17.1423C5.88127 17.1898 5.86707 17.2362 5.84838 17.281C5.83007 17.3259 5.80727 17.3681 5.78036 17.4085C5.75345 17.4488 5.7228 17.4862 5.68842 17.5206C5.65441 17.555 5.61703 17.5856 5.57667 17.6125C5.5363 17.6394 5.49407 17.6622 5.44922 17.6809C5.40437 17.6992 5.35802 17.7134 5.31056 17.7228C5.26309 17.7321 5.21525 17.737 5.16667 17.737C5.11808 17.737 5.07024 17.7321 5.02277 17.7228C4.97531 17.7134 4.92896 17.6992 4.88411 17.6809C4.83927 17.6622 4.79703 17.6394 4.75667 17.6125C4.7163 17.5856 4.67893 17.555 4.64492 17.5206C4.61053 17.4862 4.57989 17.4488 4.55298 17.4085C4.52607 17.3681 4.50327 17.3259 4.48458 17.281C4.46627 17.2362 4.45206 17.1898 4.44272 17.1423C4.43338 17.0945 4.42852 17.0467 4.42852 16.9981C4.42852 16.877 4.43487 16.7566 4.44646 16.6359C4.45842 16.5156 4.47636 16.3964 4.4999 16.2775C4.52382 16.159 4.55298 16.0417 4.58811 15.9262C4.62324 15.8103 4.66398 15.6967 4.71032 15.5849C4.75667 15.4732 4.80824 15.3641 4.86543 15.2572C4.92224 15.1507 4.98428 15.0471 5.05155 14.9466C5.11883 14.8457 5.19059 14.7489 5.2672 14.6554C5.34382 14.562 5.42493 14.4723 5.51051 14.3867C5.5961 14.3011 5.68543 14.22 5.77886 14.1434C5.8723 14.0664 5.9691 13.9947 6.06964 13.9274C6.1698 13.8601 6.27333 13.7981 6.37985 13.7409C6.48674 13.6837 6.5955 13.6321 6.70725 13.5858C6.819 13.5394 6.93262 13.4987 7.0481 13.4636C7.16359 13.4284 7.28095 13.3989 7.39943 13.3754C7.5179 13.3514 7.63713 13.3339 7.75748 13.3219C7.87782 13.31 7.99817 13.304 8.11889 13.3036H11.0715C11.1922 13.304 11.3129 13.31 11.4329 13.3219C11.5532 13.3339 11.6728 13.3514 11.7913 13.3754C11.9098 13.3989 12.0268 13.4284 12.1423 13.4636C12.2578 13.4987 12.3714 13.5394 12.4831 13.5858C12.5949 13.6321 12.704 13.6837 12.8105 13.7409C12.917 13.7981 13.0206 13.8601 13.1211 13.9274C13.2213 13.9947 13.3184 14.0664 13.4119 14.1434C13.5049 14.22 13.5946 14.3011 13.6799 14.3867C13.7654 14.4723 13.8465 14.562 13.9232 14.6554C13.9998 14.7489 14.0719 14.8457 14.1388 14.9466C14.2061 15.0471 14.2681 15.1507 14.3249 15.2572C14.3821 15.3641 14.4337 15.4732 14.48 15.5849C14.5264 15.6967 14.5671 15.8103 14.6023 15.9262C14.6374 16.0417 14.6669 16.159 14.6905 16.2775C14.714 16.3964 14.732 16.5156 14.7439 16.6359C14.7559 16.7566 14.7619 16.877 14.7619 16.9981ZM26.5715 8.8706C26.5715 8.91881 26.5666 8.96702 26.5573 9.01449C26.5479 9.06233 26.5337 9.1083 26.5154 9.15315C26.4967 9.198 26.4739 9.24061 26.447 9.28097C26.4201 9.32134 26.3895 9.35871 26.3555 9.3931C26.3211 9.42748 26.2837 9.45813 26.2433 9.48504C26.2033 9.51195 26.1607 9.53475 26.1159 9.55306C26.071 9.57175 26.0251 9.58557 25.9772 9.59529C25.9298 9.60464 25.8819 9.60949 25.8333 9.60912H19.9285C19.8799 9.60912 19.8321 9.60464 19.7846 9.59529C19.7372 9.58557 19.6908 9.57175 19.646 9.55306C19.6015 9.53437 19.5589 9.51157 19.5185 9.48466C19.4782 9.45775 19.4408 9.42711 19.4068 9.39272C19.3724 9.35871 19.3417 9.32134 19.3148 9.28097C19.2879 9.24061 19.2651 9.198 19.2468 9.15315C19.2281 9.1083 19.2139 9.06233 19.2046 9.01449C19.1952 8.96702 19.1904 8.91881 19.1904 8.8706C19.1904 8.82201 19.1952 8.7738 19.2046 8.72633C19.2139 8.67887 19.2281 8.63252 19.2468 8.58767C19.2651 8.54282 19.2879 8.50022 19.3148 8.45985C19.3417 8.41949 19.3724 8.38211 19.4068 8.3481C19.4408 8.31372 19.4782 8.28307 19.5185 8.25616C19.5589 8.22925 19.6015 8.20645 19.646 8.18776C19.6908 8.16908 19.7372 8.15525 19.7846 8.1459C19.8321 8.13619 19.8799 8.1317 19.9285 8.1317H25.8333C25.8819 8.1317 25.9298 8.13619 25.9772 8.14553C26.0251 8.15525 26.071 8.16908 26.1159 8.18776C26.1607 8.20608 26.2033 8.22888 26.2433 8.25579C26.2837 8.28307 26.3211 8.31334 26.3555 8.34773C26.3895 8.38211 26.4201 8.41949 26.447 8.45985C26.4739 8.50022 26.4967 8.54282 26.5154 8.58767C26.5337 8.63252 26.5479 8.67849 26.5573 8.72633C26.5666 8.7738 26.5715 8.82201 26.5715 8.8706ZM23.6189 13.3036C23.6189 13.3522 23.6144 13.4004 23.6051 13.4479C23.5953 13.4953 23.5815 13.5417 23.5628 13.5865C23.5445 13.6314 23.5217 13.674 23.4948 13.7143C23.4679 13.7547 23.4372 13.7921 23.4029 13.8265C23.3689 13.8605 23.3315 13.8911 23.2911 13.918C23.2507 13.9453 23.2081 13.9677 23.1633 13.9864C23.1188 14.0051 23.0725 14.019 23.025 14.0283C22.9775 14.038 22.9293 14.0425 22.8811 14.0425H19.9285C19.8799 14.0425 19.8321 14.038 19.7846 14.0283C19.7372 14.019 19.6908 14.0047 19.646 13.9864C19.6015 13.9677 19.5589 13.9449 19.5185 13.918C19.4782 13.8911 19.4408 13.8605 19.4068 13.8261C19.3724 13.7917 19.3417 13.7547 19.3148 13.7143C19.2879 13.674 19.2651 13.6314 19.2468 13.5865C19.2281 13.5417 19.2139 13.4953 19.2046 13.4479C19.1952 13.4004 19.1904 13.3522 19.1904 13.3036C19.1904 13.255 19.1952 13.2072 19.2046 13.1597C19.2139 13.1119 19.2281 13.0659 19.2468 13.021C19.2651 12.9762 19.2879 12.9336 19.3148 12.8932C19.3417 12.8529 19.3724 12.8155 19.4068 12.7811C19.4408 12.7471 19.4782 12.7164 19.5185 12.6892C19.5589 12.6623 19.6015 12.6395 19.646 12.6211C19.6908 12.6025 19.7372 12.5886 19.7846 12.5789C19.8321 12.5696 19.8799 12.5647 19.9285 12.5647H22.8811C22.9293 12.5647 22.9775 12.5696 23.025 12.5789C23.0725 12.5883 23.1188 12.6025 23.1633 12.6211C23.2081 12.6395 23.2507 12.6623 23.2911 12.6892C23.3315 12.7161 23.3689 12.7467 23.4029 12.7811C23.4372 12.8155 23.4679 12.8529 23.4948 12.8932C23.5217 12.9336 23.5445 12.9762 23.5628 13.021C23.5815 13.0659 23.5953 13.1119 23.6051 13.1597C23.6144 13.2072 23.6189 13.255 23.6189 13.3036Z"
                                                        fill="white" />
                                                </svg>

                                                <span style="color:white">{{ __('messages.id_operator') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="17" height="26" viewBox="0 0 17 26"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M8.20914 -0.000366183C6.89358 -0.000564447 5.85263 1.07271 5.75706 2.39779H4.72484C4.25829 2.39779 3.88494 2.79533 3.88494 3.25711V3.81883H1.21931C0.544378 3.81883 0.00585938 4.39264 0.00585938 5.07055V24.7497C0.00585938 25.4276 0.544378 26 1.21931 26H15.2004C15.8753 26 16.4138 25.4276 16.4138 24.7497V5.07055C16.4138 4.39264 15.8753 3.81883 15.2004 3.81883H12.5349V3.25711C12.5349 2.79533 12.1616 2.39779 11.6948 2.39779H10.6628C10.5672 1.07271 9.52491 -0.000564447 8.20914 -0.000366183ZM8.20934 0.765773C9.15651 0.765575 9.93355 1.56542 9.93336 2.58179C9.93276 2.63611 9.9288 2.69064 9.92404 2.74477C9.91393 2.85204 9.94961 2.95871 10.0222 3.03861C10.0948 3.11832 10.1975 3.16373 10.3053 3.16373H11.6948C11.7343 3.16373 11.7696 3.1901 11.7696 3.25711V5.77522C11.7696 5.84224 11.7343 5.86861 11.6948 5.86861H4.72484C4.72246 5.86861 4.71988 5.86861 4.7177 5.86822C4.71512 5.86802 4.71274 5.86782 4.71036 5.86742C4.70798 5.86703 4.7056 5.86643 4.70342 5.86564C4.67348 5.85731 4.65028 5.82955 4.65028 5.77522V3.25711C4.65028 3.1901 4.68538 3.16373 4.72503 3.16373H6.11436C6.22261 3.16373 6.32592 3.11792 6.39868 3.03762C6.47125 2.95732 6.50674 2.84986 6.49564 2.74199C6.49049 2.68846 6.48712 2.63572 6.48652 2.58179C6.48632 1.56542 7.26198 0.765575 8.20934 0.765773ZM8.20914 1.6023C7.6161 1.6023 7.14381 2.10572 7.14381 2.69798C7.14381 3.29023 7.6161 3.79484 8.20914 3.79484C8.80239 3.79484 9.27587 3.29023 9.27587 2.69798C9.27587 2.10572 8.80239 1.6023 8.20914 1.6023ZM8.20914 2.36844C8.37034 2.36844 8.50914 2.50248 8.50914 2.69798C8.50914 2.89348 8.37034 3.02751 8.20914 3.02751C8.04795 3.02751 7.90915 2.89348 7.90915 2.69798C7.90915 2.50248 8.04795 2.36844 8.20914 2.36844ZM1.21931 4.58616H3.88494V5.77522C3.88494 6.23681 4.25829 6.63455 4.72484 6.63455H11.6948C12.1616 6.63455 12.5349 6.23681 12.5349 5.77522V4.58616H15.2004C15.4468 4.58616 15.6485 4.78642 15.6485 5.07055V24.7497C15.6485 25.0338 15.4468 25.2341 15.2004 25.2341H1.21931C0.973051 25.2341 0.771206 25.0338 0.771206 24.7497V5.07055C0.771206 4.78642 0.973051 4.58616 1.21931 4.58616ZM5.0512 8.81183C4.9477 8.81083 4.84816 8.85208 4.77559 8.92583L3.8088 9.86804L3.36208 9.43421C3.26433 9.33587 3.12098 9.2982 2.98754 9.33527C2.8541 9.37275 2.75099 9.47942 2.71848 9.61405C2.68576 9.74908 2.72839 9.89104 2.82991 9.98542L3.54351 10.6766C3.61231 10.7434 3.70351 10.7819 3.79948 10.7847C3.90278 10.7874 4.00271 10.7486 4.07687 10.6766L5.30896 9.47565C5.42396 9.36878 5.46203 9.20243 5.40512 9.0561C5.34841 8.90977 5.20803 8.81282 5.0512 8.81183ZM6.26524 10.0185C6.12566 10.0156 5.99559 10.0885 5.9254 10.2091C5.85541 10.3298 5.8564 10.4791 5.92817 10.5989C5.99975 10.7185 6.13101 10.7898 6.2704 10.7847H13.3217C13.4617 10.7898 13.5931 10.7179 13.6647 10.5973C13.7361 10.4768 13.7361 10.3267 13.6647 10.2061C13.5931 10.0858 13.4617 10.0138 13.3217 10.0187H6.2704C6.26861 10.0187 6.26683 10.0185 6.26524 10.0185ZM5.0512 12.5414C4.9477 12.5406 4.84816 12.5819 4.77559 12.6556L3.8088 13.5978L3.36208 13.164C3.26433 13.0656 3.12098 13.0278 2.98754 13.0652C2.8541 13.1025 2.75099 13.2092 2.71848 13.344C2.68576 13.4789 2.72839 13.6208 2.82991 13.7152L3.54351 14.4064C3.61231 14.4732 3.70351 14.5119 3.79948 14.5145C3.90278 14.5174 4.00271 14.4784 4.07687 14.4064L5.30896 13.2054C5.42396 13.0986 5.46203 12.9322 5.40512 12.7859C5.34841 12.6395 5.20803 12.5426 5.0512 12.5414ZM6.26524 13.7485C6.12586 13.7451 5.99579 13.8181 5.9256 13.9389C5.85541 14.0594 5.8564 14.2089 5.92817 14.3285C5.99975 14.4482 6.13101 14.5194 6.2704 14.5145H13.3217C13.4617 14.5196 13.5933 14.4478 13.6649 14.3271C13.7365 14.2065 13.7365 14.0564 13.6649 13.9359C13.5933 13.8153 13.4617 13.7434 13.3217 13.7485H6.2704C6.26861 13.7485 6.26703 13.7485 6.26524 13.7485ZM5.0512 16.2712C4.9477 16.2704 4.84816 16.3116 4.77559 16.3854L3.8088 17.3262L3.36208 16.8938C3.26433 16.7952 3.12098 16.7574 2.98734 16.7946C2.8537 16.8319 2.7508 16.9388 2.71808 17.0736C2.68556 17.2086 2.72819 17.3506 2.82991 17.445L3.54351 18.1362C3.61231 18.203 3.70351 18.2416 3.79948 18.2442C3.90298 18.2468 4.00291 18.2073 4.07687 18.1348L5.30896 16.9352C5.42396 16.8283 5.46203 16.6622 5.40512 16.5157C5.34841 16.3693 5.20803 16.2724 5.0512 16.2712ZM6.26524 17.4781C6.12566 17.4751 5.99559 17.5481 5.9256 17.6688C5.85541 17.7894 5.8564 17.9387 5.92817 18.0584C5.99995 18.178 6.13101 18.2492 6.2704 18.2442H13.3217C13.4617 18.2492 13.5931 18.1774 13.6647 18.0569C13.7361 17.9363 13.7361 17.7864 13.6647 17.6657C13.5931 17.5451 13.4617 17.4733 13.3217 17.4783H6.2704C6.26861 17.4783 6.26683 17.4783 6.26524 17.4781ZM5.0512 20.0012C4.9477 20.0002 4.84816 20.0414 4.77559 20.1152L3.8088 21.056L3.36208 20.6235C3.26433 20.525 3.12098 20.4871 2.98734 20.5244C2.8537 20.5617 2.7508 20.6685 2.71808 20.8034C2.68556 20.9382 2.72819 21.0804 2.82991 21.1747L3.54351 21.8659C3.61231 21.9328 3.70351 21.9714 3.79948 21.974C3.90298 21.9766 4.00291 21.9371 4.07687 21.8647L5.30896 20.665C5.42396 20.5581 5.46203 20.3918 5.40512 20.2454C5.34841 20.0991 5.20803 20.0021 5.0512 20.0012ZM6.2704 21.2067C6.05864 21.2067 5.88693 21.3786 5.88693 21.5905C5.88693 21.8023 6.05864 21.974 6.2704 21.974H13.3217C13.5333 21.974 13.705 21.8023 13.705 21.5905C13.705 21.3786 13.5333 21.2067 13.3217 21.2067H6.2704Z"
                                                        fill="white" />
                                                </svg>

                                                <span style="color:white">{{ __('messages.daily_inspection') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="19" height="27" viewBox="0 0 19 27"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M8.1569 0C8.15667 0.000229016 8.15621 0.000229031 8.15599 0.000229031C6.84662 0.000458047 5.7846 1.06225 5.69345 2.38123H4.69487C4.45828 2.38123 4.2375 2.50606 4.10924 2.65722C3.98144 2.80815 3.91777 2.97465 3.87379 3.13383L3.69286 3.79321H1.21291C0.54231 3.79321 0.00683594 4.36258 0.00683594 5.0357V24.578C0.00683594 25.2514 0.54231 25.8205 1.21291 25.8205H11.946C12.6935 26.5502 13.715 27.0005 14.8389 27.0005C17.1239 27.0005 18.9846 25.1398 18.9846 22.8548C18.9846 21.086 17.8701 19.5718 16.307 18.9775V5.0357C16.307 4.36258 15.7715 3.79321 15.1009 3.79321H12.6209L12.44 3.13383C12.3963 2.97443 12.3326 2.80815 12.2046 2.65722C12.0765 2.50606 11.8558 2.38123 11.6189 2.38123H10.6204C10.5294 1.06637 9.4736 0.00755807 8.16973 0.000916124C8.16561 0.000458091 8.16125 0.000229016 8.1569 0ZM8.1569 0.76107C9.09753 0.760841 9.86822 1.55489 9.86845 2.56377C9.86799 2.61782 9.86524 2.6721 9.86021 2.72638C9.85036 2.83288 9.88563 2.9387 9.958 3.01794C10.0299 3.09696 10.1318 3.14208 10.239 3.14208H11.6189C11.6199 3.14391 11.6215 3.1462 11.624 3.14918C11.643 3.17139 11.6805 3.24148 11.7064 3.33538H11.7062L11.9513 4.22791C11.9558 4.25906 11.9643 4.28975 11.9765 4.31884L12.3775 5.78005C12.3447 5.80158 12.2767 5.82792 12.2261 5.82792H4.08794C4.03709 5.82792 3.9693 5.80158 3.93632 5.78005L4.33712 4.31998C4.34926 4.29067 4.35774 4.25998 4.36232 4.2286L4.60761 3.33538C4.63326 3.24148 4.67082 3.17139 4.68983 3.14918C4.69235 3.1462 4.69395 3.14391 4.6951 3.14208H6.07593C6.18334 3.14208 6.28572 3.09673 6.35786 3.01702C6.43001 2.93755 6.46505 2.83105 6.45452 2.72409C6.44925 2.67004 6.44627 2.61622 6.44535 2.56309C6.44627 1.55443 7.2165 0.760841 8.1569 0.76107ZM8.1569 1.59108C7.56761 1.59108 7.09809 2.09174 7.09809 2.67989C7.09809 3.26781 7.56761 3.76848 8.1569 3.76848C8.7462 3.76848 9.21571 3.26781 9.21571 2.67989C9.21571 2.09174 8.7462 1.59108 8.1569 1.59108ZM8.1569 2.35192C8.31699 2.35192 8.45487 2.48567 8.45487 2.67989C8.45487 2.87411 8.31699 3.00763 8.1569 3.00763C7.99704 3.00763 7.85893 2.87411 7.85893 2.67989C7.85893 2.48567 7.99704 2.35192 8.1569 2.35192ZM1.21291 4.55428H3.48375L3.18716 5.63462C3.10723 5.92595 3.25976 6.21384 3.44299 6.3634C3.62644 6.51295 3.84769 6.58876 4.08794 6.58876H12.2261C12.4661 6.58876 12.6876 6.51295 12.871 6.3634C13.0543 6.21384 13.2066 5.92595 13.1266 5.63462L12.83 4.55428H15.1009C15.3455 4.55428 15.5459 4.75331 15.5459 5.0357V18.7693C15.3162 18.7297 15.08 18.7089 14.8389 18.7089C13.196 18.7089 11.7726 19.6708 11.1022 21.0608H6.50834C6.37092 21.0585 6.24266 21.1304 6.17327 21.2493C6.10387 21.3679 6.10387 21.5147 6.17327 21.6336C6.24266 21.7522 6.37092 21.8241 6.50834 21.8218H10.824C10.7388 22.1521 10.6936 22.4982 10.6936 22.8548C10.6936 23.6642 10.927 24.4204 11.3304 25.0597H1.21291C0.968308 25.0597 0.767677 24.8604 0.767677 24.578V5.0357C0.767677 4.75331 0.968308 4.55428 1.21291 4.55428ZM5.00818 8.75333C4.90924 8.75494 4.81488 8.79502 4.74503 8.8651L3.78562 9.79955L3.34198 9.36989C3.24488 9.27278 3.10265 9.23544 2.97027 9.27232C2.83812 9.30919 2.73597 9.415 2.70322 9.5483C2.67047 9.68183 2.71238 9.82245 2.81246 9.91658L3.52177 10.6032C3.6695 10.7464 3.90448 10.7461 4.05175 10.6023L5.27592 9.4102C5.38998 9.30232 5.42594 9.13559 5.36662 8.99015C5.3073 8.84472 5.16507 8.75082 5.00818 8.75333ZM6.50834 9.94933C6.37161 9.94819 6.24449 10.0206 6.17601 10.1387C6.1073 10.2569 6.1073 10.403 6.17601 10.5212C6.24449 10.6392 6.37161 10.7115 6.50834 10.7104H13.2352C13.3719 10.7115 13.4988 10.6392 13.5675 10.5212C13.6362 10.403 13.6362 10.2569 13.5675 10.1387C13.4988 10.0206 13.3719 9.94819 13.2352 9.94933H6.50834ZM5.00818 12.4572C4.90924 12.4588 4.81488 12.4989 4.74503 12.5688L3.78562 13.5032L3.34198 13.0735C3.24488 12.9764 3.10265 12.9391 2.97027 12.976C2.83812 13.0131 2.73597 13.1187 2.70322 13.2522C2.67047 13.3855 2.71238 13.5263 2.81246 13.6202L3.52177 14.3071C3.6695 14.45 3.90426 14.4498 4.05175 14.3064L5.27592 13.1139C5.38998 13.006 5.42594 12.8392 5.36662 12.6938C5.3073 12.5486 5.16507 12.4545 5.00818 12.4572ZM6.50834 13.6532C6.37092 13.6509 6.24266 13.7228 6.17327 13.8417C6.10387 13.9601 6.10387 14.1072 6.17327 14.226C6.24266 14.3444 6.37092 14.4166 6.50834 14.4141H13.2352C13.3726 14.4166 13.5007 14.3444 13.5703 14.226C13.6397 14.1072 13.6397 13.9601 13.5703 13.8417C13.5007 13.7228 13.3726 13.6509 13.2352 13.6532H6.50834ZM5.00818 16.1609C4.90924 16.1627 4.81488 16.2028 4.74503 16.2726L3.78562 17.2071L3.34198 16.7774C3.24488 16.6803 3.10265 16.643 2.97027 16.6799C2.83812 16.717 2.73597 16.8226 2.70322 16.9558C2.67047 17.0896 2.71238 17.2302 2.81246 17.3241L3.52177 18.0108C3.6695 18.1541 3.90448 18.1537 4.05175 18.0101L5.27592 16.818C5.38998 16.7099 5.42594 16.5431 5.36662 16.3979C5.3073 16.2525 5.16507 16.1584 5.00818 16.1609ZM6.50834 17.3571C6.37161 17.3557 6.24449 17.4281 6.17601 17.5463C6.1073 17.6645 6.1073 17.8106 6.17601 17.9288C6.24449 18.047 6.37161 18.1191 6.50834 18.118H13.2352C13.3719 18.1191 13.4988 18.047 13.5675 17.9288C13.6362 17.8106 13.6362 17.6645 13.5675 17.5463C13.4988 17.4281 13.3719 17.3557 13.2352 17.3571H6.50834ZM14.8389 19.4697C15.1602 19.4697 15.471 19.5144 15.7651 19.5973C15.7985 19.6131 15.8342 19.6238 15.8709 19.6293C17.2378 20.0643 18.2237 21.3409 18.2237 22.8548C18.2237 24.7287 16.7128 26.2396 14.8389 26.2396C13.8879 26.2396 13.0307 25.8503 12.4169 25.2218C12.3953 25.1913 12.3695 25.1643 12.3404 25.1412C11.7898 24.5395 11.4545 23.7375 11.4545 22.8548C11.4545 22.4295 11.5324 22.0229 11.6746 21.6487C11.7014 21.6075 11.7199 21.5614 11.7293 21.5133C12.2472 20.3095 13.4422 19.4697 14.8389 19.4697ZM5.00818 19.8648C4.90924 19.8664 4.81488 19.9065 4.74503 19.9763L3.78562 20.911L3.34198 20.4813C3.24488 20.384 3.10265 20.3467 2.97027 20.3838C2.83812 20.4209 2.73597 20.5262 2.70322 20.6597C2.67047 20.7933 2.71238 20.9339 2.81246 21.0278L3.52177 21.7147C3.6695 21.8578 3.90426 21.8573 4.05175 21.714L5.27592 20.5216C5.38975 20.4138 5.42571 20.2468 5.36662 20.1016C5.3073 19.9564 5.16507 19.8623 5.00818 19.8648ZM16.9258 21.0759C16.8138 21.0718 16.7057 21.1171 16.6301 21.2L14.2871 23.6978L13.0472 22.3834C12.9544 22.2817 12.8142 22.238 12.6803 22.2689C12.5463 22.2998 12.4393 22.4006 12.4006 22.5325C12.3619 22.6647 12.3974 22.8074 12.4938 22.9056L14.0112 24.5141C14.0831 24.5906 14.1836 24.6339 14.2885 24.6337C14.3934 24.6334 14.4935 24.5899 14.5654 24.5134L17.1851 21.7206C17.2893 21.6125 17.3204 21.4536 17.2643 21.3143C17.2084 21.1751 17.0758 21.0818 16.9258 21.0759Z"
                                                        fill="white" />
                                                    <path
                                                        d="M15.375 21.5832L13 23.9582L15.375 21.5832ZM13 21.5832L15.375 23.9582L13 21.5832Z"
                                                        fill="white" />
                                                    <path d="M15.375 21.5832L13 23.9582M13 21.5832L15.375 23.9582"
                                                        stroke="white" stroke-width="0.548077" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>

                                                <span
                                                    style="color:white">{{ __('messages.items_without_problem') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="18" height="26" viewBox="0 0 18 26"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_43_1826" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="18"
                                                        height="26">
                                                        <path d="M0 0H18V25.5833H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_43_1826)">
                                                        <path
                                                            d="M7.72928 0C7.72906 0.000217 7.72862 0.000217014 7.72841 0.000217014C6.48774 0.000434014 5.48145 1.00651 5.39507 2.25629H4.44889C4.22472 2.25629 4.01552 2.37457 3.89399 2.5178C3.7729 2.66081 3.71257 2.81858 3.6709 2.9694L3.49946 3.59418H1.14963C0.514214 3.59418 0.00683594 4.13368 0.00683594 4.77148V23.2884C0.00683594 23.9264 0.514214 24.4657 1.14963 24.4657H11.3196C12.0279 25.1571 12.9958 25.5838 14.0607 25.5838C16.2258 25.5838 17.9888 23.8207 17.9888 21.6556C17.9888 19.9796 16.9328 18.5449 15.4517 17.9818V4.77148C15.4517 4.13368 14.9443 3.59418 14.3089 3.59418H11.9591L11.7877 2.9694C11.7462 2.81836 11.6859 2.66081 11.5646 2.5178C11.4433 2.37457 11.234 2.25629 11.0097 2.25629H10.0635C9.97732 1.01042 8.97689 0.0071615 7.74143 0.000868056C7.73752 0.000434056 7.7334 0.000217 7.72928 0ZM7.72928 0.721137C8.62055 0.72092 9.3508 1.47331 9.35102 2.42925C9.35059 2.48047 9.34798 2.5319 9.34321 2.58333C9.33388 2.68424 9.3673 2.78451 9.43587 2.85959C9.50401 2.93446 9.60059 2.97721 9.70215 2.97721H11.0097C11.0105 2.97895 11.012 2.98112 11.0144 2.98394C11.0324 3.00499 11.068 3.0714 11.0926 3.16037H11.0923L11.3245 4.00608C11.3289 4.03559 11.3369 4.06467 11.3484 4.09223L11.7284 5.47678C11.6974 5.49718 11.6329 5.52214 11.585 5.52214H3.87381C3.82563 5.52214 3.76139 5.49718 3.73014 5.47678L4.10992 4.09332C4.12142 4.06554 4.12945 4.03646 4.13379 4.00673L4.36621 3.16037C4.39052 3.0714 4.42611 3.00499 4.44412 2.98394C4.44651 2.98112 4.44803 2.97895 4.44911 2.97721H5.75749C5.85927 2.97721 5.95627 2.93424 6.02463 2.85872C6.09299 2.78342 6.12619 2.68251 6.11621 2.58116C6.11122 2.52995 6.1084 2.47895 6.10753 2.4286C6.1084 1.47287 6.83822 0.72092 7.72928 0.721137ZM7.72928 1.5076C7.1709 1.5076 6.72602 1.98199 6.72602 2.53928C6.72602 3.09635 7.1709 3.57075 7.72928 3.57075C8.28765 3.57075 8.73253 3.09635 8.73253 2.53928C8.73253 1.98199 8.28765 1.5076 7.72928 1.5076ZM7.72928 2.22852C7.88097 2.22852 8.01161 2.35525 8.01161 2.53928C8.01161 2.72331 7.88097 2.84983 7.72928 2.84983C7.5778 2.84983 7.44694 2.72331 7.44694 2.53928C7.44694 2.35525 7.5778 2.22852 7.72928 2.22852ZM1.14963 4.31532H3.30132L3.02029 5.33898C2.94455 5.61502 3.08908 5.8878 3.2627 6.02951C3.43652 6.17122 3.64616 6.24306 3.87381 6.24306H11.585C11.8124 6.24306 12.0222 6.17122 12.1961 6.02951C12.3697 5.8878 12.514 5.61502 12.4383 5.33898L12.1572 4.31532H14.3089C14.5407 4.31532 14.7306 4.50391 14.7306 4.77148V17.7845C14.5129 17.747 14.2892 17.7272 14.0607 17.7272C12.504 17.7272 11.1553 18.6387 10.5201 19.9557H6.16721C6.037 19.9536 5.91547 20.0217 5.84972 20.1343C5.78396 20.2467 5.78396 20.3859 5.84972 20.4985C5.91547 20.6109 6.037 20.679 6.16721 20.6769H10.2564C10.1757 20.9898 10.1329 21.3177 10.1329 21.6556C10.1329 22.4225 10.3541 23.1391 10.7362 23.7448H1.14963C0.91786 23.7448 0.727756 23.556 0.727756 23.2884V4.77148C0.727756 4.50391 0.91786 4.31532 1.14963 4.31532ZM4.74577 8.29405C4.65202 8.29557 4.56261 8.33355 4.49642 8.39996L3.58735 9.28537L3.16699 8.87825C3.07498 8.78624 2.94021 8.75087 2.81478 8.78581C2.68956 8.82075 2.59277 8.92101 2.56174 9.04731C2.53071 9.17383 2.57042 9.30707 2.66526 9.39627L3.33735 10.0469C3.47732 10.1825 3.69998 10.1823 3.83952 10.046L4.99946 8.91645C5.10753 8.81424 5.1416 8.65625 5.0854 8.51845C5.02919 8.38064 4.89442 8.29167 4.74577 8.29405ZM6.16721 9.4273C6.03765 9.42622 5.91721 9.49479 5.85232 9.60677C5.78722 9.71875 5.78722 9.8572 5.85232 9.96918C5.91721 10.0809 6.03765 10.1495 6.16721 10.1484H12.5411C12.6707 10.1495 12.7909 10.0809 12.856 9.96918C12.9211 9.8572 12.9211 9.71875 12.856 9.60677C12.7909 9.49479 12.6707 9.42622 12.5411 9.4273H6.16721ZM4.74577 11.8036C4.65202 11.8051 4.56261 11.8431 4.49642 11.9093L3.58735 12.7947L3.16699 12.3876C3.07498 12.2956 2.94021 12.2602 2.81478 12.2951C2.68956 12.3303 2.59277 12.4303 2.56174 12.5569C2.53071 12.6832 2.57042 12.8166 2.66526 12.9056L3.33735 13.5564C3.47732 13.6918 3.69976 13.6916 3.83952 13.5558L4.99946 12.4258C5.10753 12.3236 5.1416 12.1656 5.0854 12.0278C5.02919 11.8902 4.89442 11.801 4.74577 11.8036ZM6.16721 12.9368C6.037 12.9347 5.91547 13.0028 5.84972 13.1155C5.78396 13.2276 5.78396 13.367 5.84972 13.4796C5.91547 13.5918 6.037 13.6602 6.16721 13.6578H12.5411C12.6713 13.6602 12.7926 13.5918 12.8586 13.4796C12.9244 13.367 12.9244 13.2276 12.8586 13.1155C12.7926 13.0028 12.6713 12.9347 12.5411 12.9368H6.16721ZM4.74577 15.3129C4.65202 15.3147 4.56261 15.3526 4.49642 15.4188L3.58735 16.3043L3.16699 15.8971C3.07498 15.8051 2.94021 15.7697 2.81478 15.8047C2.68956 15.8398 2.59277 15.9399 2.56174 16.0662C2.53071 16.1929 2.57042 16.3262 2.66526 16.4151L3.33735 17.0658C3.47732 17.2016 3.69998 17.2012 3.83952 17.0651L4.99946 15.9355C5.10753 15.8331 5.1416 15.6751 5.0854 15.5375C5.02919 15.3997 4.89442 15.3105 4.74577 15.3129ZM6.16721 16.4464C6.03765 16.4451 5.91721 16.5137 5.85232 16.6257C5.78722 16.7376 5.78722 16.8761 5.85232 16.9881C5.91721 17.1 6.03765 17.1684 6.16721 17.1673H12.5411C12.6707 17.1684 12.7909 17.1 12.856 16.9881C12.9211 16.8761 12.9211 16.7376 12.856 16.6257C12.7909 16.5137 12.6707 16.4451 12.5411 16.4464H6.16721ZM14.0607 18.4481C14.3651 18.4481 14.6596 18.4904 14.9383 18.569C14.9699 18.584 15.0038 18.5942 15.0385 18.5994C16.3337 19.0115 17.2679 20.2211 17.2679 21.6556C17.2679 23.4312 15.8363 24.8628 14.0607 24.8628C13.1596 24.8628 12.3473 24.4939 11.7657 23.8984C11.7453 23.8696 11.7208 23.844 11.6933 23.822C11.1716 23.252 10.8538 22.492 10.8538 21.6556C10.8538 21.2526 10.9276 20.8674 11.0624 20.5128C11.0878 20.4737 11.1054 20.4301 11.1143 20.3845C11.6049 19.2439 12.7373 18.4481 14.0607 18.4481ZM4.74577 18.8225C4.65202 18.824 4.56261 18.862 4.49642 18.9282L3.58735 19.8138L3.16699 19.4067C3.07498 19.3145 2.94021 19.2791 2.81478 19.3142C2.68956 19.3494 2.59277 19.4492 2.56174 19.5757C2.53071 19.7023 2.57042 19.8355 2.66526 19.9245L3.33735 20.5753C3.47732 20.7109 3.69976 20.7105 3.83952 20.5747L4.99946 19.4449C5.10731 19.3427 5.14139 19.1845 5.0854 19.0469C5.02919 18.9093 4.89442 18.8201 4.74577 18.8225Z"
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
                                                    style="color:white">{{ __('messages.items_with_problem') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="26" height="23" viewBox="0 0 26 23"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M22.3432 22.1601C21.5198 22.1601 20.7368 21.837 20.1556 21.2553C19.3481 20.4473 19.0575 19.2519 19.3886 18.1693L8.48882 7.28751C8.1982 7.37639 7.8916 7.42483 7.57651 7.42483C6.75309 7.42483 5.9781 7.10175 5.38887 6.52001L4.72673 5.85788C4.41164 5.54279 4.23438 5.11485 4.23438 4.67043C4.23438 4.21802 4.41164 3.79807 4.72673 3.48298C4.8316 3.37762 5.00936 3.37762 5.11423 3.48298L6.77755 5.13882C6.98728 5.34904 7.2779 5.46988 7.57651 5.46988C7.87562 5.46988 8.16624 5.34904 8.37597 5.13882C8.58569 4.92859 8.70704 4.63797 8.70704 4.33886C8.70704 4.04025 8.58569 3.75762 8.37597 3.5394L6.71264 1.88307C6.6642 1.83463 6.63224 1.76222 6.63224 1.68932C6.63224 1.61691 6.6642 1.54401 6.71264 1.49557C7.02773 1.18048 7.45567 1.00272 7.90758 1.00272C8.35999 1.00272 8.77944 1.18048 9.10252 1.49557L9.76465 2.15771C10.5721 2.96565 10.8627 4.16159 10.5317 5.24368L21.4309 16.1255C21.7215 16.0366 22.0286 15.9882 22.3432 15.9882C23.1672 15.9882 23.9421 16.3112 24.5314 16.893C25.1126 17.4747 25.4357 18.2502 25.4357 19.0821C25.4357 19.906 25.1126 20.6815 24.5314 21.2713C23.9501 21.845 23.1751 22.1601 22.3432 22.1601ZM8.56173 6.69778C8.63413 6.69778 8.70704 6.72225 8.75547 6.77867L19.8969 17.9027C19.9778 17.9756 20.0018 18.0964 19.9618 18.1933C19.6143 19.1226 19.8485 20.1727 20.5431 20.8673C21.0195 21.3442 21.6651 21.6108 22.3432 21.6108C23.0213 21.6108 23.6595 21.3442 24.1439 20.8673C24.6203 20.3909 24.8864 19.7527 24.8864 19.0741C24.8864 18.3955 24.6203 17.7573 24.1439 17.2805C23.6675 16.8041 23.0298 16.5374 22.3517 16.5374C22.0446 16.5374 21.746 16.5939 21.4634 16.6992C21.3585 16.7392 21.2452 16.7152 21.1728 16.6343L10.0308 5.51033C9.95041 5.43793 9.92594 5.31658 9.96639 5.21971C10.3134 4.29042 10.0792 3.24029 9.38515 2.5457L8.72301 1.88307C8.35999 1.51954 7.77026 1.45513 7.34232 1.71379L8.77944 3.15141C9.09453 3.4665 9.2723 3.89494 9.2723 4.33886C9.2723 4.78328 9.09453 5.21172 8.77944 5.52681C8.46485 5.8419 8.03691 6.01917 7.5845 6.01917C7.13259 6.01917 6.71264 5.8419 6.39006 5.52681L4.94445 4.08869C4.83958 4.25847 4.78316 4.4602 4.78316 4.67043C4.78316 4.96904 4.9045 5.25217 5.11423 5.46988L5.77636 6.13252C6.25274 6.6089 6.89041 6.87555 7.56852 6.87555C7.87562 6.87555 8.17423 6.81912 8.45686 6.71426C8.49681 6.69778 8.52927 6.69778 8.56173 6.69778ZM22.3432 20.7544C21.8913 20.7544 21.4714 20.5767 21.1483 20.2616C20.8337 19.9465 20.6559 19.5185 20.6559 19.0741C20.6559 18.6217 20.8337 18.2018 21.1483 17.8867C21.4634 17.5716 21.8913 17.3938 22.3432 17.3938C22.7956 17.3938 23.2156 17.5716 23.5382 17.8867C23.8533 18.2018 24.031 18.6297 24.031 19.0741C24.031 19.5265 23.8533 19.9465 23.5382 20.2616C23.2236 20.5767 22.7956 20.7544 22.3432 20.7544ZM22.3432 17.9431C22.0366 17.9431 21.754 18.0644 21.5443 18.2742C21.334 18.4844 21.2132 18.767 21.2132 19.0741C21.2132 19.3727 21.334 19.6639 21.5443 19.8736C21.754 20.0838 22.0446 20.2051 22.3432 20.2051C22.6423 20.2051 22.933 20.0838 23.1427 19.8736C23.3524 19.6639 23.4738 19.3812 23.4738 19.0741C23.4738 18.775 23.3524 18.4924 23.1427 18.2742C22.933 18.0644 22.6503 17.9431 22.3432 17.9431Z"
                                                        fill="white" />
                                                    <path
                                                        d="M11.5485 16.2064C11.2903 16.2064 11.0402 16.101 10.8544 15.9153L7.20518 12.272C7.01942 12.0863 6.91406 11.8441 6.91406 11.5774C6.91406 11.3188 7.01942 11.0686 7.20518 10.8823C7.5762 10.5108 8.22235 10.5108 8.59387 10.8823L12.2511 14.5341C12.4369 14.7198 12.5417 14.962 12.5417 15.2287C12.5417 15.4873 12.4369 15.7375 12.2511 15.9233C12.0573 16.1095 11.8152 16.2064 11.5485 16.2064ZM7.89928 11.149C7.78642 11.149 7.68106 11.1894 7.60067 11.2703C7.51977 11.3512 7.47932 11.4561 7.47932 11.5694C7.47932 11.6823 7.51977 11.7872 7.60067 11.868L11.2579 15.5198C11.4192 15.6811 11.7018 15.6811 11.8636 15.5198C11.944 15.4389 11.9924 15.3335 11.9924 15.2207C11.9924 15.1078 11.944 15.0025 11.8636 14.9216L8.19789 11.2783C8.11749 11.1974 8.01213 11.149 7.89928 11.149Z"
                                                        fill="white" />
                                                    <path
                                                        d="M14.5271 9.88063C14.4547 9.88063 14.3818 9.85666 14.3334 9.80024L13.3407 8.80653C13.2922 8.7581 13.2598 8.68519 13.2598 8.61279C13.2598 8.53988 13.2922 8.46698 13.3407 8.41854L19.1131 2.65057C19.1291 2.63459 19.1371 2.61861 19.1456 2.60213L19.7188 1.45513C19.7753 1.34178 19.8641 1.23692 19.969 1.16451L21.535 0.12237C21.8261 -0.0718763 22.2296 -0.031429 22.4797 0.219244L22.9321 0.671653C23.1823 0.921826 23.2228 1.31781 23.029 1.61692L21.9794 3.18387C21.9065 3.28874 21.8096 3.37762 21.6888 3.43455L20.5423 4.0078C20.5258 4.01579 20.5098 4.03227 20.4938 4.04026L14.7209 9.80823C14.6644 9.85666 14.592 9.88063 14.5271 9.88063ZM13.9219 8.61279L14.5271 9.2185L20.1063 3.64427C20.1628 3.58785 20.2272 3.53941 20.3001 3.50695L21.4466 2.9332C21.4785 2.91722 21.503 2.89325 21.519 2.86878L22.5686 1.30183C22.6171 1.22893 22.6091 1.12406 22.5446 1.05915L22.0922 0.606738C22.0278 0.542322 21.923 0.534332 21.8501 0.582769L20.2836 1.62491C20.2596 1.64089 20.2352 1.66536 20.2192 1.69731L19.6459 2.84482C19.6135 2.91722 19.565 2.98214 19.5086 3.03856L13.9219 8.61279Z"
                                                        fill="white" />
                                                    <path
                                                        d="M10.7171 13.6777C10.6442 13.6777 10.5718 13.6532 10.5233 13.5968L9.53011 12.6031C9.48168 12.5546 9.44922 12.4822 9.44922 12.4093C9.44922 12.3369 9.48168 12.264 9.53011 12.2156L11.6698 10.0749C11.7747 9.96951 11.9525 9.96951 12.0573 10.0749L13.05 11.0686C13.0985 11.117 13.1309 11.1894 13.1309 11.2623C13.1309 11.3347 13.0985 11.4076 13.05 11.4561L10.9108 13.5968C10.8624 13.6532 10.7895 13.6777 10.7171 13.6777ZM10.1193 12.4093L10.7251 13.015L12.4773 11.2703L11.8716 10.6646L10.1193 12.4093Z"
                                                        fill="white" />
                                                    <mask id="mask0_43_1946" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="12" width="11"
                                                        height="11">
                                                        <path d="M0 12.4707H10.6101V23H0V12.4707Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_43_1946)">
                                                        <path
                                                            d="M2.66642 22.986C1.97233 22.986 1.31019 22.7114 0.817834 22.2185L0.793366 22.1946C0.301009 21.7017 0.0263672 21.0471 0.0263672 20.3525C0.0263672 19.6579 0.301009 19.0032 0.793366 18.5104L6.72762 12.5891C6.83248 12.4843 7.01025 12.4843 7.11511 12.5891L10.4333 15.9093C10.4817 15.9577 10.5142 16.0306 10.5142 16.103C10.5142 16.1759 10.4817 16.2488 10.4333 16.2973L4.49903 22.2185C4.01466 22.7114 3.36101 22.986 2.66642 22.986ZM6.92935 13.1788L1.18885 18.9064C0.801355 19.2944 0.58364 19.8112 0.58364 20.3605C0.58364 20.9098 0.793366 21.4271 1.18885 21.8146L1.21332 21.839C1.60081 22.2265 2.11764 22.4368 2.66642 22.4368C3.2157 22.4368 3.73203 22.2265 4.12002 21.839L9.86003 16.1115L6.92935 13.1788Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>

                                                <span
                                                    style="color:white">{{ __('messages.hrs_remaining_maintenance') }}</span>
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

                                            <td>{{ $value->forklift->make }}</td>
                                            <td>{{ $value->forklift->model }}</td>
                                            <td>{{ $value->forklift->reg_no }}</td>
                                            <td>{{ $value->forklift->current_operator != '' ? $value->forklift->current_operator->name : 'Not Assigned' }}
                                            </td>
                                            <td>
                                                {{ $value->forklift->warehouse != null ? $value->forklift->warehouse->name : '-' }}
                                            </td>
                                            <td>
                                                {{ $value->totalExitGeofence ?? $value->totalExitGeofence }}
                                            </td>
                                            <td> NO </td>
                                            <td>{{ $value->forklift->current_operator != '' ? 'YES' : 'NO' }}
                                            <td>{{ $value->forklift->daily_checklist != null ? 'Yes' : 'No' }}</td>

                                            <td>{{ isset($value->forklift->daily_observed) ? count($value->forklift->daily_observed->good) : 0 }}
                                            </td>
                                            <td>{{ isset($value->forklift->daily_observed) ? count($value->forklift->daily_observed->bad) : 0 }}
                                            </td>
                                            {{-- <td>{{ isset($value->position->attributes->ignition) &&
                                                                                $value->position->attributes->ignition ? 'On' : 'Off' }}
                                                                            </td> --}}
                                            {{-- <td>{{ isset($value->braking) ? $value->braking : 0 }}</td> --}}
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
                                            <td>
                                                @if ($value->position != null)
                                                    {{ date('d-m-Y H:i:s', strtotime($value->position->serverTimeLocal)) }}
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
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


    var
        htmlNo =
        ' <svg width="50" height="50"><circle cx="25" cy="25" r="20" stroke="#d70504"stroke-width="4" fill="#d70504" /><text fill="#ffffff" font-size="20" font-family="Verdana" x="10"y="33">NO</text></svg>'
    var htmlYes =
        ' <svg width="50" height="50"><circle cx="25" cy="25" r="20" stroke="#6f8e84"stroke-width="4" fill="#6f8e84" /><text fill="#ffffff" font-size="15" font-family="Verdana" x="11"y="32">YES</text></svg> '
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

        $("#real_time_main_menu").addClass("menu-item-open");
        $("#dashboard_toggle_menu").addClass("menu-item-open");
        $("#dashboard_toggle_menu").addClass("menu-item-active");
        $("#operational_menu_div").addClass("menu-item-open");
        $("#operational_menu_div > a > .menu-text").addClass("text-light");
        $("#security_menu").addClass("sub-subsection-active-menu");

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
            url: "{{ url('get/operator/checklists') }}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                operatorId: $("#operator_id").val(),
                forkId: $("#forklift_id").val(),
                from: from,
                to: to
            },
            success: function(response) {
                // Do something with the response

            },
            error: function() {
                // Handle errors
            }
        });

    }


    $("#disable_checklist").on('click', function() {
        $.ajax({
            type: "GET",
            url: "{{ url('checklist/disable') }}" + "/" + $("#forklift_id").val(),
            success: function(response) {
                if (response == false) {
                    toastr.error("Checklist not found")
                } else {
                    toastr.success('Disabled successfully!');
                }

            },
            error: function() {
                // Handle errors
                toastr.error('Something went wrong!');

            }
        });
    });

    $(document).on('click', "#enable_restriction", function() {
        updateRestriction(1)
    });
    $(document).on('click', "#disable_restriction", function() {
        updateRestriction(0);
    });

    function updateRestriction(status) {
        // $.ajax({
        //     type: "GET",
        //     url: "{{ url('update/forklift/restriction') }}" + "/" + $("#forklift_id").val() + "/" +
        //         status,
        //     success: function (response) {
        //         // Do something with the response
        //         // $("#operator_checklists").html(response);
        //         toastr.success('Restriction updated successfully!');
        //         // if (status == 1) {
        //         //     $("#fork_restricted").html(htmlYes)

        //         // } else {
        //         //     $("#fork_restricted").html(htmlNo)

        //         // }

        //     },
        //     error: function () {
        //         // Handle errors
        //         toastr.error('Something went wrong!');

        //     }
        // });
        $.ajax({
            type: "put",
            data: {
                _token: '{{ csrf_token() }}'
            },
            url: "{{ url('/forklift-status') }}" + "/" + $("#tc_device_id").val(),
            success: function(response) {
                if (response == "Device") {
                    // checkbox.prop('checked', false);
                    // toggleSwitch.removeClass('switch-danger')
                    // toggleSwitch.attr('title', 'Enabled')
                    toastr.error("Device not found")
                } else if (response == "Error") {
                    // checkbox.prop('checked', false);
                    // toggleSwitch.removeClass('switch-danger')
                    // toggleSwitch.attr('title', 'Enabled')
                    toastr.error("Something went wrong")
                } else {
                    toastr.success(response)
                    if (status == 0) {
                        $("#forklift_status").html(`
                          
    
                        <div class="col-lg-12 three-tabs">
                            <a href="javascript:void(0);" class="badge badge-success my-1"
                                id="enable_restriction">{{ __('messages.enable_machine') }}</a>
                        </div>
                        `)
                    } else {
                        $("#forklift_status").html(`
                         <div class="col-lg-12 three-tabs">
                            <a href="javascript:void(0);" class="badge badge-danger my-1"
                                id="disable_restriction">{{ __('messages.disable_machine') }}</a>
                        </div>
                        `)

                    }
                }




            },
            error: function(err) {
                console.log(err);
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
    $(".forklifts").on('click', function() {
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
        $("#forklift_id").val(data.forklift.id)
        $("#operator_id").val(data.forklift.operator != null ? data.forklift.operator.id : 0)
        $("#fork_id").html(data.forklift.reg_no)
        $("#fork_loc").html(address)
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

        if (data.forklift.current_operator != null && data.forklift.current_operator.ibutton_key != null) {
            $("#fork_operator").html(htmlYes)
        } else {
            $("#fork_operator").html(htmlNo)
        }

        if (data.forklift.daily_observed != null) {
            let total = data.forklift.daily_observed.bad.length + data.forklift.daily_observed.good.length
            // if (total != 0) {
            //     percent = (data.forklift.daily_observed.good.length * 100 / total).toFixed(0)
            // } else {
            //     percent = 0
            // }

            $("#fork_checklist").html(htmlYes)
            $("#good_items").html(data.forklift.daily_observed.good.length);
            $("#bad_items").html(data.forklift.daily_observed.bad.length);
        } else {
            $("#fork_checklist").html(htmlNo)
            $("#good_items").html(0);
            $("#bad_items").html(0);
        }

        $("#good_percentage").html(data.forklift.inspections_count);

        let forklift_status

        if (data.forklift.disabled == 1) {
            $("#forklift_status").html(`
                      

                    <div class="col-lg-12 three-tabs">
                        <a href="javascript:void(0);" class="badge badge-success my-1"
                            id="enable_restriction">{{ __('messages.enable_machine') }}</a>
                    </div>
            `)
        } else {
            $("#forklift_status").html(`
                     <div class="col-lg-12 three-tabs">
                        <a href="javascript:void(0);" class="badge badge-danger my-1"
                            id="disable_restriction">{{ __('messages.disable_machine') }}</a>
                    </div>

                   
            `)

        }


        $("#fork_serie").html(data.forklift.serie)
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

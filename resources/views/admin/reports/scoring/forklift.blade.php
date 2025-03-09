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
                        <a class="nav-link h-100 dropdown-toggle " data-toggle="dropdown" href="#" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            {{ __('messages.operational') }}
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item " href="{{ url('admin/operational/control') }}">
                                {{ __('messages.control') }}</a>
                            <a class="dropdown-item " href="{{ url('admin/operational/maintenance') }}">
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
                        <a class="nav-link h-100 dropdown-toggle active bg-primary text-white" data-toggle="dropdown"
                            href="#" role="button" aria-haspopup="true" aria-expanded="false">
                            {{ __('messages.performance') }}
                        </a>
                        <span class=" position-absolute text-muted my-1" style="top:90%; "><svg
                                xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="#000000" stroke-width="0" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M5 12h13M12 5l7 7-7 7" />
                            </svg>{{ __('messages.forklifts') }}</span>

                        <div class="dropdown-menu">
                            <a class="dropdown-item active"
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
    <div id="kt_app_content_container" class="app-container  mx-5 ">

        <div class="row mb-2">
            <div class="col-md-4">
            </div>
            <div class="col-md-8">
                <form action="{{ url('admin/scoring/forklifts') }}" method="GET">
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
                        <div id="kt_card_widget_13_chart" class="row p-6 mb-3">
                            <div class="col-lg-5 three-tabs spanflx p-0 ">
                                <h4 class="fw-600">{{ __('messages.number_of_faults') }}</h4>
                                <span class="text-muted">
                                    <span id="fork_faults">0</span>
                                </span>
                                <h4 class="fw-600">{{ __('messages.scoring') }}</h4>
                                <span class="text-muted">
                                    <span id="fork_score">
                                        <div style="border-radius:50%;width:20px;  height:20px; background: #6f8e84">
                                        </div>
                                    </span>
                                </span>
                            </div>
                            <div class="col-lg-7 three-tabs spanflx p-0 ">
                                <table style="font-size: 13px;font-weight: bold;height: 115px;">
                                    <tbody>
                                        <tr>
                                            <td class="text-center">{{ __('messages.optimum') }}</td>
                                            <td class="text-center">
                                                <div
                                                    style="border-radius:50%;width:20px;  height:20px; background: #6f8e84">
                                                </div>
                                            </td>
                                            <td class="text-center">&nbsp;0&nbsp;{{ __('messages.observations') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">{{ __('messages.half') }}</td>
                                            <td class="text-center">
                                                <div
                                                    style="border-radius:50%;width:20px;  height:20px; background: #f9c95b">
                                                </div>
                                            </td>
                                            <td class="text-center">&nbsp;1&nbsp; {{ __('messages.or') }} 2
                                                {{ __('messages.observations') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">{{ __('messages.deficient') }}</td>
                                            <td class="text-center">
                                                <div
                                                    style="border-radius:50%;width:20px;  height:20px; background: #d70504">
                                                </div>
                                            </td>
                                            <td class="text-center">&nbsp;3&nbsp;{{ __('messages.observations') }}
                                            </td>
                                        </tr>

                                        <!-- Add more rows as needed -->
                                    </tbody>
                                </table>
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
                                <thead>
                                    <tr>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg fill="#ffff" height="20px" width="20px" version="1.1"
                                                    id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512"
                                                    xml:space="preserve">
                                                    <g>
                                                        <path d="M474.045,173.813c-4.201,1.371-6.494,5.888-5.123,10.088c7.571,23.199,11.411,47.457,11.411,72.1
                                                c0,62.014-24.149,120.315-68,164.166s-102.153,68-164.167,68s-120.316-24.149-164.167-68S16,318.014,16,256
                                                S40.149,135.684,84,91.833s102.153-68,164.167-68c32.889,0,64.668,6.734,94.455,20.017c28.781,12.834,54.287,31.108,75.81,54.315
                                                c3.004,3.239,8.066,3.431,11.306,0.425c3.24-3.004,3.43-8.065,0.426-11.306c-23-24.799-50.26-44.328-81.024-58.047
                                                C317.287,15.035,283.316,7.833,248.167,7.833c-66.288,0-128.608,25.813-175.48,72.687C25.814,127.392,0,189.712,0,256
                                                c0,66.287,25.814,128.607,72.687,175.479c46.872,46.873,109.192,72.687,175.48,72.687s128.608-25.813,175.48-72.687
                                                c46.873-46.872,72.687-109.192,72.687-175.479c0-26.332-4.105-52.26-12.201-77.064
                                                C482.762,174.736,478.245,172.445,474.045,173.813z" />
                                                        <path d="M504.969,83.262c-4.532-4.538-10.563-7.037-16.98-7.037s-12.448,2.499-16.978,7.034l-7.161,7.161
                                                c-3.124,3.124-3.124,8.189,0,11.313c3.124,3.123,8.19,3.124,11.314-0.001l7.164-7.164c1.51-1.512,3.52-2.344,5.66-2.344
                                                s4.15,0.832,5.664,2.348c1.514,1.514,2.348,3.524,2.348,5.663s-0.834,4.149-2.348,5.663L217.802,381.75
                                                c-1.51,1.512-3.52,2.344-5.66,2.344s-4.15-0.832-5.664-2.348L98.747,274.015c-1.514-1.514-2.348-3.524-2.348-5.663
                                                c0-2.138,0.834-4.149,2.351-5.667c1.51-1.512,3.52-2.344,5.66-2.344s4.15,0.832,5.664,2.348l96.411,96.411
                                                c1.5,1.5,3.535,2.343,5.657,2.343s4.157-0.843,5.657-2.343l234.849-234.849c3.125-3.125,3.125-8.189,0-11.314
                                                c-3.124-3.123-8.189-3.123-11.313,0L212.142,342.129l-90.75-90.751c-4.533-4.538-10.563-7.037-16.98-7.037
                                                s-12.448,2.499-16.978,7.034c-4.536,4.536-7.034,10.565-7.034,16.977c0,6.412,2.498,12.441,7.034,16.978l107.728,107.728
                                                c4.532,4.538,10.563,7.037,16.98,7.037c6.417,0,12.448-2.499,16.977-7.033l275.847-275.848c4.536-4.536,7.034-10.565,7.034-16.978
                                                S509.502,87.794,504.969,83.262z" />
                                                    </g>
                                                </svg>

                                                <span style="color:white">{{ __('messages.scoring') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="29" height="18" viewBox="0 0 29 18"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M1.16022 0C0.526222 0 0 0.525849 0 1.15985V16.2401C0 16.8738 0.526222 17.4 1.16022 17.4H27.8401C28.4742 17.4 29 16.8738 29 16.2401V1.15985C29 0.525849 28.4742 0 27.8401 0H1.16022ZM1.16022 1.15985H27.8401V16.2401H1.16022V1.15985ZM4.64015 2.32007C4.60211 2.32007 4.56407 2.3238 4.52677 2.33126C4.48948 2.33872 4.45331 2.34954 4.41825 2.36408C4.38282 2.37863 4.34963 2.39653 4.31793 2.41779C4.28623 2.43904 4.25676 2.46291 4.22991 2.48976C4.20306 2.51662 4.17882 2.54608 4.15793 2.57778C4.13668 2.60948 4.11878 2.64267 4.10423 2.6781C4.08969 2.71316 4.0785 2.74933 4.07104 2.787C4.06358 2.82429 4.06022 2.86196 4.06022 2.9C4.06022 2.93804 4.06358 2.97571 4.07104 3.013C4.0785 3.0503 4.08969 3.08684 4.10423 3.1219C4.11878 3.15696 4.13668 3.19052 4.15793 3.22222C4.17882 3.25392 4.20306 3.28301 4.22991 3.31024C4.25676 3.33709 4.28623 3.36096 4.31793 3.38221C4.34963 3.40347 4.38282 3.42137 4.41825 3.43592C4.45331 3.45046 4.48948 3.46128 4.52677 3.46874C4.56407 3.4762 4.60211 3.47993 4.64015 3.47993C4.67819 3.47993 4.71586 3.4762 4.75315 3.46874C4.79044 3.46128 4.82699 3.45046 4.86205 3.43592C4.89711 3.42137 4.93067 3.40347 4.96237 3.38221C4.99407 3.36096 5.02316 3.33709 5.05001 3.31024C5.07724 3.28301 5.10111 3.25392 5.12236 3.22222C5.14362 3.19052 5.16115 3.15696 5.17607 3.1219C5.19061 3.08684 5.20143 3.0503 5.20889 3.013C5.21635 2.97571 5.22007 2.93804 5.22007 2.9C5.22007 2.86196 5.21635 2.82429 5.20889 2.787C5.20143 2.74933 5.19061 2.71316 5.17607 2.6781C5.16115 2.64267 5.14362 2.60948 5.12236 2.57778C5.10111 2.54608 5.07724 2.51662 5.05001 2.48976C5.02316 2.46291 4.99407 2.43904 4.96237 2.41779C4.93067 2.39653 4.89711 2.37863 4.86205 2.36408C4.82699 2.34954 4.79044 2.33872 4.75315 2.33126C4.71586 2.3238 4.67819 2.32007 4.64015 2.32007ZM24.3602 2.32007C24.3218 2.32007 24.2841 2.3238 24.2468 2.33126C24.2096 2.33872 24.1734 2.34954 24.138 2.36408C24.1029 2.37863 24.0693 2.39653 24.0376 2.41779C24.0063 2.43904 23.9768 2.46291 23.95 2.48976C23.9231 2.51662 23.8989 2.54608 23.8776 2.57778C23.8568 2.60948 23.8389 2.64267 23.8243 2.6781C23.8098 2.71316 23.7986 2.74933 23.7911 2.787C23.7837 2.82429 23.7799 2.86196 23.7799 2.9C23.7799 2.93804 23.7837 2.97571 23.7911 3.013C23.7986 3.0503 23.8098 3.08684 23.8243 3.1219C23.8389 3.15696 23.8568 3.19052 23.8776 3.22222C23.8989 3.25392 23.9231 3.28301 23.95 3.31024C23.9768 3.33709 24.0063 3.36096 24.0376 3.38221C24.0693 3.40347 24.1029 3.42137 24.138 3.43592C24.1734 3.45046 24.2096 3.46128 24.2468 3.46874C24.2841 3.4762 24.3218 3.47993 24.3602 3.47993C24.3983 3.47993 24.4359 3.4762 24.4732 3.46874C24.5105 3.46128 24.5467 3.45046 24.5821 3.43592C24.6172 3.42137 24.6507 3.40347 24.6824 3.38221C24.7138 3.36096 24.7432 3.33709 24.7701 3.31024C24.7969 3.28301 24.8212 3.25392 24.8424 3.22222C24.8633 3.19052 24.8812 3.15696 24.8958 3.1219C24.9103 3.08684 24.9215 3.0503 24.929 3.013C24.9364 2.97571 24.9401 2.93804 24.9401 2.9C24.9401 2.86196 24.9364 2.82429 24.929 2.787C24.9215 2.74933 24.9103 2.71316 24.8958 2.6781C24.8812 2.64267 24.8633 2.60948 24.8424 2.57778C24.8212 2.54608 24.7969 2.51662 24.7701 2.48976C24.7432 2.46291 24.7138 2.43904 24.6824 2.41779C24.6507 2.39653 24.6172 2.37863 24.5821 2.36408C24.5467 2.34954 24.5105 2.33872 24.4732 2.33126C24.4359 2.3238 24.3983 2.32007 24.3602 2.32007ZM7.6759 5.8C7.18026 5.8 6.72788 5.83431 6.37993 5.91114V11.54C6.64099 11.5743 7.00647 11.6 7.44132 11.6C8.42477 11.6 9.01588 11.3964 9.36384 11.0223C9.64243 10.7422 9.79869 10.3756 9.79869 9.89976C9.79869 9.27023 9.43432 8.71753 8.75557 8.52994V8.496C9.33848 8.24949 9.60737 7.75571 9.60737 7.24552C9.60737 6.84573 9.47758 6.46309 9.16431 6.20763C8.75557 5.8675 8.22413 5.8 7.6759 5.8ZM12.8065 5.8C11.6668 5.8 10.4401 6.63726 10.4401 8.78503C10.4401 10.3995 11.1536 11.6 12.6502 11.6C13.0504 11.6 13.3718 11.5411 13.5371 11.465L13.4237 10.533C13.2846 10.5752 13.0672 10.6177 12.8755 10.6177C12.1796 10.6177 11.65 10.0862 11.65 8.72499C11.65 7.31303 12.2318 6.77189 12.8755 6.77189C13.1279 6.77189 13.2764 6.82261 13.4069 6.88191L13.5982 5.95179C13.4852 5.87571 13.2066 5.8 12.8065 5.8ZM21.4748 5.8C20.9579 5.8 20.4675 5.98535 20.2049 6.15355L20.4067 7.05159C20.617 6.91957 20.9049 6.7607 21.2641 6.7607C21.7369 6.7607 21.9913 7.0874 21.9913 7.54574C21.9913 8.3651 21.3868 9.15014 20.6513 10.0933L20.0826 10.8239V11.6H23.2V10.586H21.4565V10.5692L21.7989 10.1634C22.456 9.39628 23.1206 8.53255 23.1206 7.45736C23.1206 6.63763 22.7182 5.8 21.4748 5.8ZM25.3545 5.8C24.885 5.8 24.424 5.9488 24.189 6.09686L24.3375 6.95761C24.5463 6.82708 24.7977 6.73236 25.0498 6.73236C25.45 6.73236 25.7114 6.97514 25.7114 7.38463C25.7114 7.9336 25.1717 8.10777 24.7544 8.11672H24.6411V8.95248H24.7984C25.3813 8.95248 25.8598 9.22287 25.8598 9.84978C25.8598 10.3283 25.5551 10.6676 25.0069 10.6676C24.7022 10.6676 24.3893 10.5807 24.1629 10.4502L23.9977 11.3475C24.2498 11.4866 24.65 11.5989 25.111 11.5989C26.3379 11.5989 26.9995 10.7545 26.9995 9.89267C26.9995 9.12665 26.5815 8.63809 26.0332 8.45535V8.43819C26.5293 8.20324 26.8422 7.73333 26.8422 7.16721C26.8422 6.44444 26.3465 5.8 25.3545 5.8ZM18.1295 5.87235L16.8201 6.55111L17.0125 7.45848L17.9799 6.95649H17.9971V11.6H19.1402V5.87235H18.1295ZM3.07677 5.89958L1.80691 11.5978H2.91119L3.17188 10.2962H4.22544L4.47792 11.5978H5.58257L4.44286 5.89958H3.07677ZM7.81538 6.63241C8.28529 6.63241 8.48593 6.95687 8.48593 7.37344C8.48593 7.84074 8.17229 8.18124 7.76317 8.18124H7.51964V6.66672C7.58938 6.64099 7.69343 6.63241 7.81538 6.63241ZM3.71115 6.94754H3.73726C3.78984 7.32795 3.86816 7.89556 3.92858 8.2424L4.11989 9.43395H3.28525L3.50268 8.25023C3.56309 7.92092 3.65073 7.32795 3.71115 6.94754ZM13.9201 8.12007V9.27993H16.2401V8.12007H13.9201ZM7.51964 9.00581H7.76317C8.21555 9.01402 8.61609 9.312 8.61609 9.88148C8.61609 10.4685 8.23345 10.74 7.77212 10.74C7.6677 10.74 7.58938 10.74 7.51964 10.7232V9.00581ZM4.64015 13.9201C4.60211 13.9201 4.56407 13.9238 4.52677 13.9313C4.48948 13.9387 4.45331 13.9495 4.41825 13.9641C4.38282 13.9786 4.34963 13.9965 4.31793 14.0178C4.28623 14.039 4.25676 14.0629 4.22991 14.0898C4.20306 14.1166 4.17882 14.1461 4.15793 14.1778C4.13668 14.2095 4.11878 14.2427 4.10423 14.2781C4.08969 14.3132 4.0785 14.3493 4.07104 14.387C4.06358 14.4243 4.06022 14.462 4.06022 14.5C4.06022 14.538 4.06358 14.5757 4.07104 14.613C4.0785 14.6503 4.08969 14.6868 4.10423 14.7219C4.11878 14.757 4.13668 14.7905 4.15793 14.8222C4.17882 14.8539 4.20306 14.883 4.22991 14.9102C4.25676 14.9371 4.28623 14.961 4.31793 14.9822C4.34963 15.0035 4.38282 15.0214 4.41825 15.0359C4.45331 15.0505 4.48948 15.0613 4.52677 15.0687C4.56407 15.0762 4.60211 15.0799 4.64015 15.0799C4.67819 15.0799 4.71586 15.0762 4.75315 15.0687C4.79044 15.0613 4.82699 15.0505 4.86205 15.0359C4.89711 15.0214 4.93067 15.0035 4.96237 14.9822C4.99407 14.961 5.02316 14.9371 5.05001 14.9102C5.07724 14.883 5.10111 14.8539 5.12236 14.8222C5.14362 14.7905 5.16115 14.757 5.17607 14.7219C5.19061 14.6868 5.20143 14.6503 5.20889 14.613C5.21635 14.5757 5.22007 14.538 5.22007 14.5C5.22007 14.462 5.21635 14.4243 5.20889 14.387C5.20143 14.3493 5.19061 14.3132 5.17607 14.2781C5.16115 14.2427 5.14362 14.2095 5.12236 14.1778C5.10111 14.1461 5.07724 14.1166 5.05001 14.0898C5.02316 14.0629 4.99407 14.039 4.96237 14.0178C4.93067 13.9965 4.89711 13.9786 4.86205 13.9641C4.82699 13.9495 4.79044 13.9387 4.75315 13.9313C4.71586 13.9238 4.67819 13.9201 4.64015 13.9201ZM24.3602 13.9201C24.3218 13.9201 24.2841 13.9238 24.2468 13.9313C24.2096 13.9387 24.1734 13.9495 24.138 13.9641C24.1029 13.9786 24.0693 13.9965 24.0376 14.0178C24.0063 14.039 23.9768 14.0629 23.95 14.0898C23.9231 14.1166 23.8989 14.1461 23.8776 14.1778C23.8568 14.2095 23.8389 14.2427 23.8243 14.2781C23.8098 14.3132 23.7986 14.3493 23.7911 14.387C23.7837 14.4243 23.7799 14.462 23.7799 14.5C23.7799 14.538 23.7837 14.5757 23.7911 14.613C23.7986 14.6503 23.8098 14.6868 23.8243 14.7219C23.8389 14.757 23.8568 14.7905 23.8776 14.8222C23.8989 14.8539 23.9231 14.883 23.95 14.9102C23.9768 14.9371 24.0063 14.961 24.0376 14.9822C24.0693 15.0035 24.1029 15.0214 24.138 15.0359C24.1734 15.0505 24.2096 15.0613 24.2468 15.0687C24.2841 15.0762 24.3218 15.0799 24.3602 15.0799C24.3983 15.0799 24.4359 15.0762 24.4732 15.0687C24.5105 15.0613 24.5467 15.0505 24.5821 15.0359C24.6172 15.0214 24.6507 15.0035 24.6824 14.9822C24.7138 14.961 24.7432 14.9371 24.7701 14.9102C24.7969 14.883 24.8212 14.8539 24.8424 14.8222C24.8633 14.7905 24.8812 14.757 24.8958 14.7219C24.9103 14.6868 24.9215 14.6503 24.929 14.613C24.9364 14.5757 24.9401 14.538 24.9401 14.5C24.9401 14.462 24.9364 14.4243 24.929 14.387C24.9215 14.3493 24.9103 14.3132 24.8958 14.2781C24.8812 14.2427 24.8633 14.2095 24.8424 14.1778C24.8212 14.1461 24.7969 14.1166 24.7701 14.0898C24.7432 14.0629 24.7138 14.039 24.6824 14.0178C24.6507 13.9965 24.6172 13.9786 24.5821 13.9641C24.5467 13.9495 24.5105 13.9387 24.4732 13.9313C24.4359 13.9238 24.3983 13.9201 24.3602 13.9201Z"
                                                        fill="white" />
                                                </svg>

                                                <span style="color:white">{{ __('messages.forklifts') }} ID</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="27" height="19" viewBox="0 0 27 19"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_107_128" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="27"
                                                        height="19">
                                                        <path d="M0 0H26.6164V18.9268H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_107_128)">
                                                        <path
                                                            d="M3.07737 16.4642C4.43666 16.4642 5.54721 17.5257 5.62397 18.8629H11.2173C11.294 17.5257 12.4046 16.4642 13.7638 16.4642C15.1228 16.4642 16.2333 17.5257 16.3101 18.8629H17.6226V18.0143H18.1033V17.3768L26.6082 16.8256V16.2718H18.5286V12.6259H18.1033V1.51643H16.883V15.7625H15.8008V11.1493L11.9657 0.584432H8.97902V0H3.77349V0.584432H3.15677V11.4814H1.05888V12.5775H6.78954V12.9903H1.05888V13.4749H0.0234375V18.2357H0.647073C0.975528 17.2085 1.93915 16.4642 3.07737 16.4642ZM4.26567 10.5372V1.69169H11.1879L14.0182 9.48861H13.047L11.7075 8.19259L12.5522 7.32286L12.1908 6.97332L10.1812 9.04255L10.5429 9.39209L11.3569 8.55366L12.8898 10.0368V12.8842H12.4846L11.1379 10.5376H4.26567V10.5372Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>

                                                <span style="color:white">{{ __('messages.brand') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="42" height="28" viewBox="0 0 42 28"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_107_166" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="17" y="0" width="25"
                                                        height="23">
                                                        <path
                                                            d="M24.5732 0L41.186 7.51088L34.5394 22.212L17.9266 14.7011L24.5732 0Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_107_166)">
                                                        <path
                                                            d="M27.4231 15.0759C28.4808 15.5541 28.8914 15.755 28.8973 15.758C28.9902 15.8034 29.0485 15.8991 29.0453 16.0025C29.0433 16.0707 28.9862 17.5241 27.6469 18.4674C29.7043 19.0037 31.2236 17.0624 31.2396 17.0408C31.3142 16.9433 31.4466 16.9102 31.5584 16.9608C35.4648 18.7269 38.01 13.2177 38.0352 13.1619C39.2815 10.4054 37.9793 7.48491 34.553 5.34924C31.1516 3.22864 28.0179 2.38774 25.7282 2.97963C24.4516 3.30923 23.4695 4.07846 22.8086 5.26624C21.7687 7.13488 21.5065 9.08517 22.0691 10.7582C22.5658 12.2352 23.6611 13.3909 25.2376 14.1037C25.262 14.1147 25.2866 14.1255 25.3111 14.1363C26.1979 14.5259 26.8921 14.8358 27.4231 15.0759ZM26.9185 18.7676C26.8253 18.7254 26.7646 18.6332 26.7633 18.5308C26.7615 18.4283 26.8193 18.3344 26.9114 18.2894C28.1549 17.6812 28.4362 16.5717 28.4994 16.1535C28.1331 15.9798 27.1218 15.5098 25.0984 14.6204C23.3611 13.8501 22.1212 12.5717 21.568 10.9269C20.9571 9.11087 21.2334 7.00924 22.3468 5.00935C23.0809 3.69008 24.174 2.83521 25.5959 2.46766C28.0264 1.83899 31.3078 2.70246 34.8329 4.90084C38.5051 7.18964 39.8825 10.3594 38.517 13.3797C37.5848 15.4416 34.9419 18.9045 31.5237 17.5211C31.0267 18.0709 29.2125 19.8047 26.9185 18.7676Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M4.36373 15.752C4.36523 14.5339 4.36767 13.3181 4.36993 12.1025C4.37405 10.116 4.378 8.12952 4.37875 6.13383C4.37912 5.94768 4.3688 5.78048 4.36054 5.64818C4.34234 5.34906 4.33146 5.17473 4.45887 4.98427C4.65178 4.69641 4.8946 4.69641 5.47839 4.69641H14.0768C14.2919 4.69641 14.2437 4.69659 14.2583 4.69659C14.6002 4.69265 14.7595 4.69115 14.9395 4.86529C15.0926 5.01354 15.1108 5.15465 15.1451 5.41925C15.1542 5.48943 15.1656 5.5765 15.1909 5.72399L17.3328 18.1455L16.5049 18.2866L14.3632 5.8653C14.3433 5.75045 14.327 5.62529 14.3142 5.52414C14.3137 5.52095 14.3137 5.51814 14.3137 5.51551C14.305 5.52621 14.2906 5.5339 14.2651 5.53409C14.1416 5.53521 14.1534 5.5369 14.0768 5.5369H5.47839C5.20949 5.5369 5.21324 5.36445 5.15525 5.45058C5.12429 5.49712 5.19091 5.47592 5.19841 5.59883C5.2063 5.73131 5.21662 5.8987 5.21662 6.13383C5.21549 8.12952 5.21174 10.116 5.2078 12.1025C5.20554 13.3181 5.20292 14.5339 5.20123 15.752H4.36373ZM14.3546 5.46635C14.3131 5.426 14.3292 5.45997 14.3232 5.49281C14.3457 5.47704 14.3968 5.50707 14.3546 5.46635Z"
                                                        fill="white" />
                                                    <mask id="mask1_107_166" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="17" y="4" width="10"
                                                        height="19">
                                                        <path
                                                            d="M17.9609 5.2572L24.2229 4.48149L26.3909 21.9826L20.1289 22.7583L17.9609 5.2572Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_107_166)">
                                                        <path
                                                            d="M18.7967 5.15334L20.8763 21.9414L23.5895 21.6053L26.3027 21.2692L26.3898 21.9728L20.129 22.7484L17.9622 5.25671L18.7967 5.15334Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M17.5698 22.9505V18.6364H9.01973V17.3947C9.01973 17.0591 8.88199 16.7535 8.66018 16.5318C8.438 16.31 8.13269 16.1721 7.79698 16.1721H2.06381C1.72791 16.1721 1.42222 16.31 1.20042 16.5318C0.97861 16.7535 0.840873 17.0591 0.840873 17.3947V24.3161C0.840873 24.6069 0.960408 24.8717 1.15256 25.0639C1.34472 25.256 1.60931 25.3752 1.90017 25.3752H2.48021V26.2157H1.90017C1.37719 26.2157 0.90186 26.0021 0.55808 25.6582C0.213549 25.314 0 24.8389 0 24.3161V17.3947C0 16.8268 0.232127 16.3112 0.605932 15.9372C0.979736 15.5635 1.49578 15.3314 2.06381 15.3314H7.79698C8.36482 15.3314 8.88049 15.5635 9.25467 15.9375C9.62847 16.3112 9.86098 16.827 9.86098 17.3947V17.7957H18.4106V22.9505H17.5698ZM6.04956 25.3752V26.2157H11.4313V25.3752H6.04956Z"
                                                        fill="white" />
                                                    <mask id="mask2_107_166" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="10" y="19" width="9"
                                                        height="9">
                                                        <path d="M10.5186 19.9391H18.5891V27.9997H10.5186V19.9391Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask2_107_166)">
                                                        <path
                                                            d="M14.5403 20.8026C13.6623 20.8026 12.8674 21.1584 12.2922 21.7335C11.7167 22.3085 11.3609 23.1032 11.3609 23.9809C11.3609 24.8585 11.7167 25.6532 12.2922 26.2282C12.8674 26.8034 13.6623 27.1592 14.5403 27.1592C15.4181 27.1592 16.2132 26.8034 16.7884 26.2282C17.3637 25.6532 17.7197 24.8585 17.7197 23.9809C17.7197 23.1032 17.3637 22.3085 16.7884 21.7335C16.2132 21.1584 15.4181 20.8026 14.5403 20.8026ZM11.6974 21.1389C12.4251 20.4117 13.4301 19.9619 14.5403 19.9619C15.6503 19.9619 16.6555 20.4117 17.3832 21.1389C18.1106 21.8664 18.5606 22.8713 18.5606 23.9809C18.5606 25.0908 18.1106 26.0954 17.3832 26.8229C16.6555 27.55 15.6503 27.9998 14.5403 27.9998C13.4301 27.9998 12.4251 27.55 11.6974 26.8229C10.97 26.0954 10.52 25.0907 10.52 23.9809C10.52 22.8713 10.97 21.8664 11.6974 21.1389Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M14.5405 23.5469C14.4208 23.5469 14.3122 23.5957 14.2337 23.6741C14.1553 23.7524 14.1065 23.861 14.1065 23.9808C14.1065 24.1009 14.1553 24.2091 14.2337 24.2874C14.3122 24.3658 14.4208 24.4146 14.5405 24.4146C14.6603 24.4146 14.7689 24.3658 14.8474 24.2874C14.9258 24.2091 14.9744 24.1009 14.9744 23.9808C14.9744 23.861 14.9258 23.7524 14.8474 23.6741C14.7689 23.5957 14.6603 23.5469 14.5405 23.5469ZM13.6391 23.0797C13.8699 22.8492 14.1887 22.7064 14.5405 22.7064C14.8924 22.7064 15.2112 22.8492 15.4418 23.0797C15.6725 23.3103 15.8155 23.6291 15.8155 23.9808C15.8155 24.3326 15.6725 24.6513 15.4418 24.8819C15.2112 25.1125 14.8924 25.2553 14.5405 25.2553C14.1883 25.2553 13.8699 25.1125 13.6391 24.8819C13.4084 24.6513 13.2656 24.3326 13.2656 23.9808C13.2656 23.6291 13.4084 23.3103 13.6391 23.0797Z"
                                                        fill="white" />
                                                    <mask id="mask3_107_166" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="2" y="23" width="5"
                                                        height="5">
                                                        <path d="M2.0437 23.5901H6.48263V27.9997H2.0437V23.5901Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask3_107_166)">
                                                        <path
                                                            d="M4.26492 24.4315C3.88812 24.4315 3.54715 24.5843 3.3002 24.831C3.05325 25.0776 2.90069 25.4187 2.90069 25.7954C2.90069 26.172 3.05325 26.5128 3.3002 26.7597C3.54715 27.0065 3.88812 27.159 4.26492 27.159C4.64154 27.159 4.98289 27.0065 5.22946 26.7597C5.47641 26.5128 5.62897 26.172 5.62897 25.7954C5.62897 25.4187 5.47641 25.0776 5.22946 24.831C4.98289 24.5843 4.64154 24.4315 4.26492 24.4315ZM2.70572 24.2365C3.10467 23.8376 3.65599 23.5908 4.26492 23.5908C4.87367 23.5908 5.42518 23.8376 5.82413 24.2365C6.22327 24.6355 6.47022 25.1868 6.47022 25.7954C6.47022 26.4039 6.22327 26.9553 5.82413 27.354C5.42518 27.7528 4.87367 27.9997 4.26492 27.9997C3.65599 27.9997 3.10467 27.7528 2.70572 27.354C2.30639 26.9553 2.05981 26.4039 2.05981 25.7954C2.05981 25.1868 2.30639 24.6355 2.70572 24.2365Z"
                                                            fill="white" />
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M4.26484 25.2463C3.9614 25.2463 3.71558 25.4922 3.71558 25.7954C3.71558 26.0987 3.9614 26.3445 4.26484 26.3445C4.56808 26.3445 4.81391 26.0987 4.81391 25.7954C4.81391 25.4922 4.56808 25.2463 4.26484 25.2463Z"
                                                        fill="white" />
                                                    <path
                                                        d="M9.99517 11.8613C10 11.8685 11.666 14.1092 11.4058 16.3275H14.2219V17.168H10.3525L10.4941 16.6392C11.0261 14.6549 9.32337 12.3639 9.31812 12.3573L9.99517 11.8613Z"
                                                        fill="white" />
                                                    <path
                                                        d="M25.7212 9.32856H26.2804L27.3313 12.1319L28.3798 9.32856H28.9389L27.551 12.9631H27.1067L25.7212 9.32856ZM25.4666 9.32856H25.9983L26.0907 11.7549V12.9631H25.4666V9.32856ZM28.6618 9.32856H29.196V12.9631H28.5695V11.7549L28.6618 9.32856ZM32.8381 11.046V11.2457C32.8381 11.5203 32.8023 11.7666 32.7308 11.9846C32.6592 12.2026 32.5569 12.3882 32.4237 12.5413C32.2923 12.6944 32.1342 12.8117 31.9494 12.8932C31.7647 12.9731 31.56 13.0131 31.3353 13.0131C31.1123 13.0131 30.9085 12.9731 30.7238 12.8932C30.5407 12.8117 30.3818 12.6944 30.247 12.5413C30.1122 12.3882 30.0073 12.2026 29.9324 11.9846C29.8592 11.7666 29.8226 11.5203 29.8226 11.2457V11.046C29.8226 10.7714 29.8592 10.5259 29.9324 10.3096C30.0057 10.0916 30.1088 9.90603 30.242 9.75293C30.3768 9.59816 30.5357 9.48084 30.7188 9.40096C30.9035 9.31941 31.1074 9.27864 31.3304 9.27864C31.555 9.27864 31.7597 9.31941 31.9444 9.40096C32.1292 9.48084 32.2881 9.59816 32.4212 9.75293C32.5544 9.90603 32.6567 10.0916 32.7283 10.3096C32.8015 10.5259 32.8381 10.7714 32.8381 11.046ZM32.2115 11.2457V11.041C32.2115 10.838 32.1916 10.6591 32.1516 10.5043C32.1134 10.3479 32.0559 10.2172 31.9794 10.1124C31.9045 10.0059 31.8121 9.926 31.7023 9.87275C31.5925 9.81783 31.4685 9.79037 31.3304 9.79037C31.1922 9.79037 31.0691 9.81783 30.9609 9.87275C30.8527 9.926 30.7604 10.0059 30.6838 10.1124C30.6089 10.2172 30.5515 10.3479 30.5116 10.5043C30.4716 10.6591 30.4517 10.838 30.4517 11.041V11.2457C30.4517 11.4487 30.4716 11.6285 30.5116 11.7849C30.5515 11.9413 30.6098 12.0736 30.6863 12.1818C30.7645 12.2883 30.8577 12.369 30.9659 12.4239C31.0741 12.4772 31.1972 12.5038 31.3353 12.5038C31.4751 12.5038 31.5991 12.4772 31.7073 12.4239C31.8155 12.369 31.907 12.2883 31.9819 12.1818C32.0568 12.0736 32.1134 11.9413 32.1516 11.7849C32.1916 11.6285 32.2115 11.4487 32.2115 11.2457ZM34.5206 12.9631H33.7443L33.7492 12.4664H34.5206C34.7453 12.4664 34.9333 12.4173 35.0847 12.3191C35.2379 12.2209 35.3527 12.0803 35.4292 11.8972C35.5075 11.7142 35.5466 11.4962 35.5466 11.2432V11.046C35.5466 10.8496 35.5241 10.6757 35.4792 10.5243C35.4359 10.3728 35.371 10.2455 35.2845 10.1423C35.1996 10.0392 35.0947 9.96095 34.9699 9.9077C34.8468 9.85445 34.7045 9.82782 34.5431 9.82782H33.7293V9.32856H34.5431C34.7844 9.32856 35.0049 9.36934 35.2046 9.45088C35.4043 9.53076 35.5765 9.64642 35.7213 9.79786C35.8677 9.9493 35.9801 10.1307 36.0583 10.3421C36.1365 10.5534 36.1756 10.7897 36.1756 11.051V11.2432C36.1756 11.5045 36.1365 11.7408 36.0583 11.9521C35.9801 12.1635 35.8677 12.3449 35.7213 12.4963C35.5749 12.6461 35.4001 12.7618 35.1971 12.8433C34.9957 12.9232 34.7702 12.9631 34.5206 12.9631ZM34.0912 9.32856V12.9631H33.4647V9.32856H34.0912Z"
                                                        fill="white" />
                                                </svg>

                                                <span style="color:white">{{ __('messages.model') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="20" height="25" viewBox="0 0 20 25"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_107_155" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="9"
                                                        height="25">
                                                        <path d="M0 0H8.67744V25H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_107_155)">
                                                        <path
                                                            d="M2.38176 1.12376C2.19591 1.24836 2.02199 1.39095 1.86256 1.55038C1.20708 2.20563 0.845675 3.07829 0.84661 4.00728C0.84661 4.93674 1.20942 5.81056 1.86654 6.46744C2.26604 6.86648 2.75345 7.1622 3.27569 7.32186C3.44727 7.37446 3.56439 7.53249 3.56439 7.71179V17.292C3.56439 17.4713 3.44727 17.6296 3.27569 17.6822C2.75345 17.8421 2.26604 18.1378 1.86654 18.5366C0.509284 19.8932 0.506946 22.0995 1.86256 23.4541C2.02199 23.6136 2.19591 23.7559 2.38176 23.8808V20.6784C2.38176 20.4533 2.56433 20.2709 2.78922 20.2707L5.86349 20.2665C5.86419 20.2665 5.86419 20.2665 5.86419 20.2665C5.97266 20.2665 6.07645 20.3095 6.15289 20.3857C6.22957 20.4626 6.27258 20.5662 6.27258 20.6746V23.8796C6.45445 23.7569 6.6265 23.6152 6.7878 23.4541C8.14342 22.0995 8.14108 19.8932 6.7836 18.5366C6.39694 18.1504 5.9439 17.8699 5.43756 17.7035C5.27019 17.6481 5.15681 17.4917 5.15681 17.3156V7.68841C5.15681 7.51215 5.27019 7.35576 5.43756 7.30082C5.9439 7.13438 6.39694 6.85456 6.7836 6.46744C8.14178 5.11089 8.14342 2.90507 6.7878 1.55038C6.6265 1.38932 6.45445 1.24742 6.27258 1.12469V4.32941C6.27258 4.43788 6.22957 4.54167 6.15289 4.61835C6.07645 4.69455 5.97266 4.73757 5.86419 4.73757C5.86419 4.73757 5.86419 4.73757 5.86349 4.73757L2.78922 4.73336C2.56433 4.73313 2.38176 4.55079 2.38176 4.32543V1.12376ZM2.78992 24.9725C2.73568 24.9725 2.68075 24.9619 2.62885 24.9395C2.12415 24.723 1.67204 24.4177 1.28516 24.0311C-0.388849 22.358 -0.387213 19.6341 1.28913 17.9597C1.70944 17.5405 2.20854 17.2133 2.74784 17.0024V8.00143C2.20784 7.7908 1.70874 7.46376 1.28913 7.04462C-0.387213 5.36944 -0.388849 2.64605 1.28516 0.973447C1.67204 0.587029 2.12415 0.281262 2.62885 0.0650272C2.75579 0.010092 2.90002 0.0238842 3.0148 0.0991572C3.12981 0.174898 3.19831 0.302769 3.19831 0.439756V3.91798L5.45603 3.92102V0.443964C5.45603 0.307678 5.52382 0.180041 5.6379 0.104534C5.75105 0.0285596 5.89388 0.0154686 6.02128 0.0668974C6.51804 0.273781 6.97038 0.578614 7.36497 0.973447C8.17685 1.78462 8.62358 2.86299 8.62194 4.00962C8.62124 5.15507 8.17287 6.23321 7.361 7.04462C6.95518 7.4502 6.48952 7.76158 5.97359 7.97244V17.0316C6.49022 17.2432 6.95612 17.5543 7.361 17.9597C9.03734 19.6341 9.03898 22.358 7.36497 24.0311C6.96944 24.4259 6.51733 24.7312 6.02128 24.9374C5.89458 24.9893 5.75105 24.9762 5.6379 24.9C5.52382 24.8245 5.45603 24.6968 5.45603 24.5606V21.083L3.19831 21.0861V24.5645C3.19831 24.7018 3.12981 24.8296 3.0148 24.9051C2.94701 24.95 2.86893 24.9725 2.78992 24.9725Z"
                                                            fill="white" />
                                                    </g>
                                                    <mask id="mask1_107_155" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="6" y="3" width="14"
                                                        height="19">
                                                        <path d="M6.46338 3.52979H19.0012V21.4831H6.46338V3.52979Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_107_155)">
                                                        <path
                                                            d="M9.87559 9.98095C8.44914 9.98095 7.28872 11.1138 7.28872 12.5059C7.28872 13.8994 8.44914 15.0329 9.87559 15.0329C11.3016 15.0329 12.462 13.8994 12.462 12.5059C12.462 11.1138 11.3016 9.98095 9.87559 9.98095ZM9.87559 15.849C7.99937 15.849 6.47217 14.3491 6.47217 12.5059C6.47217 10.664 7.99937 9.1651 9.87559 9.1651C11.7523 9.1651 13.2785 10.664 13.2785 12.5059C13.2785 14.3491 11.7523 15.849 9.87559 15.849ZM10.8389 21.4472H9.50483C9.27924 21.4472 9.09667 21.2647 9.09667 21.0391C9.09667 20.8135 9.27924 20.6312 9.50483 20.6312H10.8389C10.8948 20.5554 11.1157 19.9705 11.2929 19.5007C11.4021 19.2098 11.5232 18.8872 11.6651 18.5459C11.7076 18.4454 11.7883 18.3652 11.8893 18.3246L12.6845 18.0034C12.7832 17.9639 12.8902 17.9634 12.9882 18.0022C13.3344 18.1401 13.6374 18.2643 13.9022 18.373C14.4923 18.6156 15.0538 18.8281 15.1933 18.8262L16.4381 17.5805C16.4262 17.4704 16.1151 16.8271 15.9086 16.4021C15.7763 16.1279 15.6368 15.8382 15.5098 15.5453C15.4661 15.4434 15.4652 15.3279 15.5082 15.2253L15.832 14.4571C15.8736 14.3592 15.9507 14.2813 16.0489 14.2397C16.5267 14.0368 16.9181 13.8807 17.2355 13.7537C17.6965 13.5697 18.1313 13.3965 18.207 13.3105L18.1853 11.6096C17.891 11.4175 16.6375 10.9705 16.1469 10.7954L16.0641 10.7664C15.9563 10.7278 15.8687 10.6453 15.8247 10.5397L15.5012 9.76705C15.4596 9.66817 15.4589 9.55713 15.4989 9.45778C15.6926 8.97341 15.8584 8.58606 15.9923 8.27305C16.1796 7.83497 16.3558 7.42143 16.3495 7.31016C16.1104 7.10538 15.8991 6.884 15.7235 6.70096C15.0977 6.04454 15.0968 6.04478 14.2826 6.42325C13.9588 6.57449 13.5392 6.76946 12.973 6.99995C12.8751 7.04016 12.7649 7.04016 12.667 7.00065L11.8694 6.67969C11.7705 6.63972 11.6917 6.56351 11.6485 6.46626C11.4236 5.95992 11.2546 5.55854 11.1213 5.24109C10.957 4.85093 10.8128 4.50799 10.7305 4.38854C10.0607 4.47456 9.61961 4.44698 9.30706 4.41238C9.08311 4.38713 8.92205 4.18563 8.94659 3.96191C8.97137 3.73726 9.16517 3.57549 9.398 3.60121C9.67478 3.633 10.0773 3.65568 10.705 3.56848C10.7083 3.56848 10.7115 3.56848 10.7148 3.56848C11.3032 3.56848 11.4596 3.94017 11.8734 4.9248C11.9921 5.20625 12.1389 5.55433 12.3278 5.9847L12.8175 6.18153C13.2914 5.9847 13.6526 5.81639 13.938 5.68384C15.1812 5.1034 15.3607 5.1387 16.3145 6.13735C16.4851 6.31618 16.6918 6.53218 16.9508 6.78909C17.3473 7.18112 17.1574 7.62388 16.7427 8.59354C16.6254 8.86775 16.4837 9.2004 16.3184 9.60599L16.5083 10.0579C18.7428 10.8564 19.0012 11.0175 19.0012 11.5629V13.372C19.0012 13.9276 18.5427 14.1111 17.5387 14.5118C17.2596 14.6231 16.923 14.7573 16.5202 14.9265L16.3287 15.38C16.4316 15.6077 16.5401 15.8321 16.6438 16.0467C17.1144 17.0185 17.4541 17.7205 17.0123 18.1612L15.6973 19.4462C15.3051 19.8342 14.8025 19.6262 13.5913 19.1278C13.3685 19.0362 13.1191 18.9333 12.8384 18.8213L12.3552 19.0168C12.2443 19.2903 12.1462 19.55 12.0569 19.7884C11.6803 20.7873 11.4315 21.4472 10.8389 21.4472Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>


                                                <span style="color:white">{{ __('messages.preventive_maintenance') }}
                                                </span>

                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="20" height="25" viewBox="0 0 20 25"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_107_155" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="9"
                                                        height="25">
                                                        <path d="M0 0H8.67744V25H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_107_155)">
                                                        <path
                                                            d="M2.38176 1.12376C2.19591 1.24836 2.02199 1.39095 1.86256 1.55038C1.20708 2.20563 0.845675 3.07829 0.84661 4.00728C0.84661 4.93674 1.20942 5.81056 1.86654 6.46744C2.26604 6.86648 2.75345 7.1622 3.27569 7.32186C3.44727 7.37446 3.56439 7.53249 3.56439 7.71179V17.292C3.56439 17.4713 3.44727 17.6296 3.27569 17.6822C2.75345 17.8421 2.26604 18.1378 1.86654 18.5366C0.509284 19.8932 0.506946 22.0995 1.86256 23.4541C2.02199 23.6136 2.19591 23.7559 2.38176 23.8808V20.6784C2.38176 20.4533 2.56433 20.2709 2.78922 20.2707L5.86349 20.2665C5.86419 20.2665 5.86419 20.2665 5.86419 20.2665C5.97266 20.2665 6.07645 20.3095 6.15289 20.3857C6.22957 20.4626 6.27258 20.5662 6.27258 20.6746V23.8796C6.45445 23.7569 6.6265 23.6152 6.7878 23.4541C8.14342 22.0995 8.14108 19.8932 6.7836 18.5366C6.39694 18.1504 5.9439 17.8699 5.43756 17.7035C5.27019 17.6481 5.15681 17.4917 5.15681 17.3156V7.68841C5.15681 7.51215 5.27019 7.35576 5.43756 7.30082C5.9439 7.13438 6.39694 6.85456 6.7836 6.46744C8.14178 5.11089 8.14342 2.90507 6.7878 1.55038C6.6265 1.38932 6.45445 1.24742 6.27258 1.12469V4.32941C6.27258 4.43788 6.22957 4.54167 6.15289 4.61835C6.07645 4.69455 5.97266 4.73757 5.86419 4.73757C5.86419 4.73757 5.86419 4.73757 5.86349 4.73757L2.78922 4.73336C2.56433 4.73313 2.38176 4.55079 2.38176 4.32543V1.12376ZM2.78992 24.9725C2.73568 24.9725 2.68075 24.9619 2.62885 24.9395C2.12415 24.723 1.67204 24.4177 1.28516 24.0311C-0.388849 22.358 -0.387213 19.6341 1.28913 17.9597C1.70944 17.5405 2.20854 17.2133 2.74784 17.0024V8.00143C2.20784 7.7908 1.70874 7.46376 1.28913 7.04462C-0.387213 5.36944 -0.388849 2.64605 1.28516 0.973447C1.67204 0.587029 2.12415 0.281262 2.62885 0.0650272C2.75579 0.010092 2.90002 0.0238842 3.0148 0.0991572C3.12981 0.174898 3.19831 0.302769 3.19831 0.439756V3.91798L5.45603 3.92102V0.443964C5.45603 0.307678 5.52382 0.180041 5.6379 0.104534C5.75105 0.0285596 5.89388 0.0154686 6.02128 0.0668974C6.51804 0.273781 6.97038 0.578614 7.36497 0.973447C8.17685 1.78462 8.62358 2.86299 8.62194 4.00962C8.62124 5.15507 8.17287 6.23321 7.361 7.04462C6.95518 7.4502 6.48952 7.76158 5.97359 7.97244V17.0316C6.49022 17.2432 6.95612 17.5543 7.361 17.9597C9.03734 19.6341 9.03898 22.358 7.36497 24.0311C6.96944 24.4259 6.51733 24.7312 6.02128 24.9374C5.89458 24.9893 5.75105 24.9762 5.6379 24.9C5.52382 24.8245 5.45603 24.6968 5.45603 24.5606V21.083L3.19831 21.0861V24.5645C3.19831 24.7018 3.12981 24.8296 3.0148 24.9051C2.94701 24.95 2.86893 24.9725 2.78992 24.9725Z"
                                                            fill="white" />
                                                    </g>
                                                    <mask id="mask1_107_155" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="6" y="3" width="14"
                                                        height="19">
                                                        <path d="M6.46338 3.52979H19.0012V21.4831H6.46338V3.52979Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_107_155)">
                                                        <path
                                                            d="M9.87559 9.98095C8.44914 9.98095 7.28872 11.1138 7.28872 12.5059C7.28872 13.8994 8.44914 15.0329 9.87559 15.0329C11.3016 15.0329 12.462 13.8994 12.462 12.5059C12.462 11.1138 11.3016 9.98095 9.87559 9.98095ZM9.87559 15.849C7.99937 15.849 6.47217 14.3491 6.47217 12.5059C6.47217 10.664 7.99937 9.1651 9.87559 9.1651C11.7523 9.1651 13.2785 10.664 13.2785 12.5059C13.2785 14.3491 11.7523 15.849 9.87559 15.849ZM10.8389 21.4472H9.50483C9.27924 21.4472 9.09667 21.2647 9.09667 21.0391C9.09667 20.8135 9.27924 20.6312 9.50483 20.6312H10.8389C10.8948 20.5554 11.1157 19.9705 11.2929 19.5007C11.4021 19.2098 11.5232 18.8872 11.6651 18.5459C11.7076 18.4454 11.7883 18.3652 11.8893 18.3246L12.6845 18.0034C12.7832 17.9639 12.8902 17.9634 12.9882 18.0022C13.3344 18.1401 13.6374 18.2643 13.9022 18.373C14.4923 18.6156 15.0538 18.8281 15.1933 18.8262L16.4381 17.5805C16.4262 17.4704 16.1151 16.8271 15.9086 16.4021C15.7763 16.1279 15.6368 15.8382 15.5098 15.5453C15.4661 15.4434 15.4652 15.3279 15.5082 15.2253L15.832 14.4571C15.8736 14.3592 15.9507 14.2813 16.0489 14.2397C16.5267 14.0368 16.9181 13.8807 17.2355 13.7537C17.6965 13.5697 18.1313 13.3965 18.207 13.3105L18.1853 11.6096C17.891 11.4175 16.6375 10.9705 16.1469 10.7954L16.0641 10.7664C15.9563 10.7278 15.8687 10.6453 15.8247 10.5397L15.5012 9.76705C15.4596 9.66817 15.4589 9.55713 15.4989 9.45778C15.6926 8.97341 15.8584 8.58606 15.9923 8.27305C16.1796 7.83497 16.3558 7.42143 16.3495 7.31016C16.1104 7.10538 15.8991 6.884 15.7235 6.70096C15.0977 6.04454 15.0968 6.04478 14.2826 6.42325C13.9588 6.57449 13.5392 6.76946 12.973 6.99995C12.8751 7.04016 12.7649 7.04016 12.667 7.00065L11.8694 6.67969C11.7705 6.63972 11.6917 6.56351 11.6485 6.46626C11.4236 5.95992 11.2546 5.55854 11.1213 5.24109C10.957 4.85093 10.8128 4.50799 10.7305 4.38854C10.0607 4.47456 9.61961 4.44698 9.30706 4.41238C9.08311 4.38713 8.92205 4.18563 8.94659 3.96191C8.97137 3.73726 9.16517 3.57549 9.398 3.60121C9.67478 3.633 10.0773 3.65568 10.705 3.56848C10.7083 3.56848 10.7115 3.56848 10.7148 3.56848C11.3032 3.56848 11.4596 3.94017 11.8734 4.9248C11.9921 5.20625 12.1389 5.55433 12.3278 5.9847L12.8175 6.18153C13.2914 5.9847 13.6526 5.81639 13.938 5.68384C15.1812 5.1034 15.3607 5.1387 16.3145 6.13735C16.4851 6.31618 16.6918 6.53218 16.9508 6.78909C17.3473 7.18112 17.1574 7.62388 16.7427 8.59354C16.6254 8.86775 16.4837 9.2004 16.3184 9.60599L16.5083 10.0579C18.7428 10.8564 19.0012 11.0175 19.0012 11.5629V13.372C19.0012 13.9276 18.5427 14.1111 17.5387 14.5118C17.2596 14.6231 16.923 14.7573 16.5202 14.9265L16.3287 15.38C16.4316 15.6077 16.5401 15.8321 16.6438 16.0467C17.1144 17.0185 17.4541 17.7205 17.0123 18.1612L15.6973 19.4462C15.3051 19.8342 14.8025 19.6262 13.5913 19.1278C13.3685 19.0362 13.1191 18.9333 12.8384 18.8213L12.3552 19.0168C12.2443 19.2903 12.1462 19.55 12.0569 19.7884C11.6803 20.7873 11.4315 21.4472 10.8389 21.4472Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>

                                                <span style="color:white">{{ __('messages.general_maintenance') }}
                                                </span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="20" height="25" viewBox="0 0 20 25"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_107_155" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="9"
                                                        height="25">
                                                        <path d="M0 0H8.67744V25H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_107_155)">
                                                        <path
                                                            d="M2.38176 1.12376C2.19591 1.24836 2.02199 1.39095 1.86256 1.55038C1.20708 2.20563 0.845675 3.07829 0.84661 4.00728C0.84661 4.93674 1.20942 5.81056 1.86654 6.46744C2.26604 6.86648 2.75345 7.1622 3.27569 7.32186C3.44727 7.37446 3.56439 7.53249 3.56439 7.71179V17.292C3.56439 17.4713 3.44727 17.6296 3.27569 17.6822C2.75345 17.8421 2.26604 18.1378 1.86654 18.5366C0.509284 19.8932 0.506946 22.0995 1.86256 23.4541C2.02199 23.6136 2.19591 23.7559 2.38176 23.8808V20.6784C2.38176 20.4533 2.56433 20.2709 2.78922 20.2707L5.86349 20.2665C5.86419 20.2665 5.86419 20.2665 5.86419 20.2665C5.97266 20.2665 6.07645 20.3095 6.15289 20.3857C6.22957 20.4626 6.27258 20.5662 6.27258 20.6746V23.8796C6.45445 23.7569 6.6265 23.6152 6.7878 23.4541C8.14342 22.0995 8.14108 19.8932 6.7836 18.5366C6.39694 18.1504 5.9439 17.8699 5.43756 17.7035C5.27019 17.6481 5.15681 17.4917 5.15681 17.3156V7.68841C5.15681 7.51215 5.27019 7.35576 5.43756 7.30082C5.9439 7.13438 6.39694 6.85456 6.7836 6.46744C8.14178 5.11089 8.14342 2.90507 6.7878 1.55038C6.6265 1.38932 6.45445 1.24742 6.27258 1.12469V4.32941C6.27258 4.43788 6.22957 4.54167 6.15289 4.61835C6.07645 4.69455 5.97266 4.73757 5.86419 4.73757C5.86419 4.73757 5.86419 4.73757 5.86349 4.73757L2.78922 4.73336C2.56433 4.73313 2.38176 4.55079 2.38176 4.32543V1.12376ZM2.78992 24.9725C2.73568 24.9725 2.68075 24.9619 2.62885 24.9395C2.12415 24.723 1.67204 24.4177 1.28516 24.0311C-0.388849 22.358 -0.387213 19.6341 1.28913 17.9597C1.70944 17.5405 2.20854 17.2133 2.74784 17.0024V8.00143C2.20784 7.7908 1.70874 7.46376 1.28913 7.04462C-0.387213 5.36944 -0.388849 2.64605 1.28516 0.973447C1.67204 0.587029 2.12415 0.281262 2.62885 0.0650272C2.75579 0.010092 2.90002 0.0238842 3.0148 0.0991572C3.12981 0.174898 3.19831 0.302769 3.19831 0.439756V3.91798L5.45603 3.92102V0.443964C5.45603 0.307678 5.52382 0.180041 5.6379 0.104534C5.75105 0.0285596 5.89388 0.0154686 6.02128 0.0668974C6.51804 0.273781 6.97038 0.578614 7.36497 0.973447C8.17685 1.78462 8.62358 2.86299 8.62194 4.00962C8.62124 5.15507 8.17287 6.23321 7.361 7.04462C6.95518 7.4502 6.48952 7.76158 5.97359 7.97244V17.0316C6.49022 17.2432 6.95612 17.5543 7.361 17.9597C9.03734 19.6341 9.03898 22.358 7.36497 24.0311C6.96944 24.4259 6.51733 24.7312 6.02128 24.9374C5.89458 24.9893 5.75105 24.9762 5.6379 24.9C5.52382 24.8245 5.45603 24.6968 5.45603 24.5606V21.083L3.19831 21.0861V24.5645C3.19831 24.7018 3.12981 24.8296 3.0148 24.9051C2.94701 24.95 2.86893 24.9725 2.78992 24.9725Z"
                                                            fill="white" />
                                                    </g>
                                                    <mask id="mask1_107_155" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="6" y="3" width="14"
                                                        height="19">
                                                        <path d="M6.46338 3.52979H19.0012V21.4831H6.46338V3.52979Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_107_155)">
                                                        <path
                                                            d="M9.87559 9.98095C8.44914 9.98095 7.28872 11.1138 7.28872 12.5059C7.28872 13.8994 8.44914 15.0329 9.87559 15.0329C11.3016 15.0329 12.462 13.8994 12.462 12.5059C12.462 11.1138 11.3016 9.98095 9.87559 9.98095ZM9.87559 15.849C7.99937 15.849 6.47217 14.3491 6.47217 12.5059C6.47217 10.664 7.99937 9.1651 9.87559 9.1651C11.7523 9.1651 13.2785 10.664 13.2785 12.5059C13.2785 14.3491 11.7523 15.849 9.87559 15.849ZM10.8389 21.4472H9.50483C9.27924 21.4472 9.09667 21.2647 9.09667 21.0391C9.09667 20.8135 9.27924 20.6312 9.50483 20.6312H10.8389C10.8948 20.5554 11.1157 19.9705 11.2929 19.5007C11.4021 19.2098 11.5232 18.8872 11.6651 18.5459C11.7076 18.4454 11.7883 18.3652 11.8893 18.3246L12.6845 18.0034C12.7832 17.9639 12.8902 17.9634 12.9882 18.0022C13.3344 18.1401 13.6374 18.2643 13.9022 18.373C14.4923 18.6156 15.0538 18.8281 15.1933 18.8262L16.4381 17.5805C16.4262 17.4704 16.1151 16.8271 15.9086 16.4021C15.7763 16.1279 15.6368 15.8382 15.5098 15.5453C15.4661 15.4434 15.4652 15.3279 15.5082 15.2253L15.832 14.4571C15.8736 14.3592 15.9507 14.2813 16.0489 14.2397C16.5267 14.0368 16.9181 13.8807 17.2355 13.7537C17.6965 13.5697 18.1313 13.3965 18.207 13.3105L18.1853 11.6096C17.891 11.4175 16.6375 10.9705 16.1469 10.7954L16.0641 10.7664C15.9563 10.7278 15.8687 10.6453 15.8247 10.5397L15.5012 9.76705C15.4596 9.66817 15.4589 9.55713 15.4989 9.45778C15.6926 8.97341 15.8584 8.58606 15.9923 8.27305C16.1796 7.83497 16.3558 7.42143 16.3495 7.31016C16.1104 7.10538 15.8991 6.884 15.7235 6.70096C15.0977 6.04454 15.0968 6.04478 14.2826 6.42325C13.9588 6.57449 13.5392 6.76946 12.973 6.99995C12.8751 7.04016 12.7649 7.04016 12.667 7.00065L11.8694 6.67969C11.7705 6.63972 11.6917 6.56351 11.6485 6.46626C11.4236 5.95992 11.2546 5.55854 11.1213 5.24109C10.957 4.85093 10.8128 4.50799 10.7305 4.38854C10.0607 4.47456 9.61961 4.44698 9.30706 4.41238C9.08311 4.38713 8.92205 4.18563 8.94659 3.96191C8.97137 3.73726 9.16517 3.57549 9.398 3.60121C9.67478 3.633 10.0773 3.65568 10.705 3.56848C10.7083 3.56848 10.7115 3.56848 10.7148 3.56848C11.3032 3.56848 11.4596 3.94017 11.8734 4.9248C11.9921 5.20625 12.1389 5.55433 12.3278 5.9847L12.8175 6.18153C13.2914 5.9847 13.6526 5.81639 13.938 5.68384C15.1812 5.1034 15.3607 5.1387 16.3145 6.13735C16.4851 6.31618 16.6918 6.53218 16.9508 6.78909C17.3473 7.18112 17.1574 7.62388 16.7427 8.59354C16.6254 8.86775 16.4837 9.2004 16.3184 9.60599L16.5083 10.0579C18.7428 10.8564 19.0012 11.0175 19.0012 11.5629V13.372C19.0012 13.9276 18.5427 14.1111 17.5387 14.5118C17.2596 14.6231 16.923 14.7573 16.5202 14.9265L16.3287 15.38C16.4316 15.6077 16.5401 15.8321 16.6438 16.0467C17.1144 17.0185 17.4541 17.7205 17.0123 18.1612L15.6973 19.4462C15.3051 19.8342 14.8025 19.6262 13.5913 19.1278C13.3685 19.0362 13.1191 18.9333 12.8384 18.8213L12.3552 19.0168C12.2443 19.2903 12.1462 19.55 12.0569 19.7884C11.6803 20.7873 11.4315 21.4472 10.8389 21.4472Z"
                                                            fill="white" />
                                                    </g>
                                                </svg>

                                                <span style="color:white">{{ __('messages.corrective_maintenance') }}
                                                </span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="17" height="27" viewBox="0 0 17 27"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_107_324" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="17"
                                                        height="27">
                                                        <path d="M0 0H16.9661V27H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_107_324)">
                                                        <path
                                                            d="M10.2451 15.2786C12.1362 15.2235 13.7133 16.7097 13.7686 18.6033C13.7686 18.6344 13.7686 18.6656 13.7686 18.6992C13.7854 20.5905 12.2657 22.1365 10.3746 22.1533C8.48329 22.1676 6.93745 20.6481 6.92295 18.7568C6.92295 18.7375 6.92295 18.7185 6.92295 18.6992C6.92295 16.8487 8.39465 15.3314 10.2451 15.2786ZM11.5994 0.534541L16.3956 4.8061H11.5994V0.534541ZM1.07697 0.529777H11.0671V5.33816H16.3956V19.8617C16.3956 20.1566 16.1582 20.3939 15.8635 20.3939H13.9196C14.8568 18.421 14.0155 16.06 12.0403 15.1252C10.0654 14.1905 7.70685 15.0318 6.77197 17.0069C6.26373 18.0808 6.26373 19.3224 6.77197 20.3939H1.07697C0.784536 20.3939 0.547192 20.1566 0.547192 19.8617V1.06204C0.544707 0.769399 0.784536 0.529777 1.07697 0.529777ZM1.07697 0C0.492102 0 0.0151367 0.476965 0.0151367 1.06432V19.8617C0.0151367 20.449 0.492102 20.926 1.07697 20.926H7.07642C7.31852 21.2833 7.618 21.5972 7.96324 21.8584L6.79827 25.3055L8.34681 24.3323L8.98676 26.0461L10.1348 22.6518C10.353 22.6638 10.5686 22.6566 10.7844 22.6328L12.5749 27L13.1094 25.2502L14.7153 26.1227L12.9081 21.7147C13.1788 21.4846 13.4186 21.2209 13.6174 20.926H15.8658C16.4531 20.926 16.9301 20.4513 16.9301 19.8617V4.57124L11.7982 0H1.07697Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M10.2981 17.2393C11.1035 17.2177 11.777 17.8529 11.801 18.6583C11.801 18.6728 11.801 18.6871 11.801 18.6991C11.8131 19.5069 11.1706 20.1733 10.3652 20.1876C9.55746 20.2021 8.89348 19.5597 8.87919 18.752C8.87919 18.7352 8.87919 18.7184 8.87919 18.6991C8.87919 17.9105 9.50713 17.2633 10.2981 17.2393ZM10.2981 16.7C9.21242 16.7265 8.34941 17.6158 8.35418 18.6991C8.33988 19.8018 9.22195 20.7031 10.3221 20.7174C11.4247 20.7294 12.3258 19.8473 12.3403 18.747C12.3403 18.7302 12.3403 18.7159 12.3403 18.6991C12.3426 17.599 11.4558 16.7024 10.3534 16.7C10.3364 16.7 10.3148 16.7 10.2981 16.7Z"
                                                        fill="white" />
                                                    <path
                                                        d="M3.51494 12.7113H13.0952C13.2655 12.7113 13.4022 12.5749 13.4022 12.4046C13.4022 12.2344 13.2655 12.0979 13.0952 12.0979H3.51494C3.3447 12.0979 3.20801 12.2344 3.20801 12.4046C3.20801 12.5749 3.3447 12.7113 3.51494 12.7113Z"
                                                        fill="white" />
                                                    <path
                                                        d="M3.51493 10.5398H13.0952C13.2655 10.5398 13.4022 10.4006 13.4022 10.2306C13.3997 10.0626 13.2632 9.92615 13.0952 9.92615H3.51493C3.34469 9.92615 3.208 10.0651 3.21048 10.2329C3.21048 10.4031 3.34717 10.5398 3.51493 10.5398Z"
                                                        fill="white" />
                                                    <path
                                                        d="M3.51494 8.36817H13.0952C13.2655 8.36817 13.4022 8.229 13.4022 8.06124C13.4022 7.891 13.2655 7.75452 13.0952 7.75452H3.51494C3.3447 7.75452 3.20801 7.891 3.20801 8.06124C3.20801 8.229 3.3447 8.36817 3.51494 8.36817Z"
                                                        fill="white" />
                                                </svg>


                                                <span style="color:white">{!! __('messages.gas_certificate') !!}</span>
                                            </div>
                                        </th>

                                        <th class="th-lg" scope="col">
                                            <div>
                                                <svg width="17" height="27" viewBox="0 0 17 27"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_107_324" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="17"
                                                        height="27">
                                                        <path d="M0 0H16.9661V27H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_107_324)">
                                                        <path
                                                            d="M10.2451 15.2786C12.1362 15.2235 13.7133 16.7097 13.7686 18.6033C13.7686 18.6344 13.7686 18.6656 13.7686 18.6992C13.7854 20.5905 12.2657 22.1365 10.3746 22.1533C8.48329 22.1676 6.93745 20.6481 6.92295 18.7568C6.92295 18.7375 6.92295 18.7185 6.92295 18.6992C6.92295 16.8487 8.39465 15.3314 10.2451 15.2786ZM11.5994 0.534541L16.3956 4.8061H11.5994V0.534541ZM1.07697 0.529777H11.0671V5.33816H16.3956V19.8617C16.3956 20.1566 16.1582 20.3939 15.8635 20.3939H13.9196C14.8568 18.421 14.0155 16.06 12.0403 15.1252C10.0654 14.1905 7.70685 15.0318 6.77197 17.0069C6.26373 18.0808 6.26373 19.3224 6.77197 20.3939H1.07697C0.784536 20.3939 0.547192 20.1566 0.547192 19.8617V1.06204C0.544707 0.769399 0.784536 0.529777 1.07697 0.529777ZM1.07697 0C0.492102 0 0.0151367 0.476965 0.0151367 1.06432V19.8617C0.0151367 20.449 0.492102 20.926 1.07697 20.926H7.07642C7.31852 21.2833 7.618 21.5972 7.96324 21.8584L6.79827 25.3055L8.34681 24.3323L8.98676 26.0461L10.1348 22.6518C10.353 22.6638 10.5686 22.6566 10.7844 22.6328L12.5749 27L13.1094 25.2502L14.7153 26.1227L12.9081 21.7147C13.1788 21.4846 13.4186 21.2209 13.6174 20.926H15.8658C16.4531 20.926 16.9301 20.4513 16.9301 19.8617V4.57124L11.7982 0H1.07697Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M10.2981 17.2393C11.1035 17.2177 11.777 17.8529 11.801 18.6583C11.801 18.6728 11.801 18.6871 11.801 18.6991C11.8131 19.5069 11.1706 20.1733 10.3652 20.1876C9.55746 20.2021 8.89348 19.5597 8.87919 18.752C8.87919 18.7352 8.87919 18.7184 8.87919 18.6991C8.87919 17.9105 9.50713 17.2633 10.2981 17.2393ZM10.2981 16.7C9.21242 16.7265 8.34941 17.6158 8.35418 18.6991C8.33988 19.8018 9.22195 20.7031 10.3221 20.7174C11.4247 20.7294 12.3258 19.8473 12.3403 18.747C12.3403 18.7302 12.3403 18.7159 12.3403 18.6991C12.3426 17.599 11.4558 16.7024 10.3534 16.7C10.3364 16.7 10.3148 16.7 10.2981 16.7Z"
                                                        fill="white" />
                                                    <path
                                                        d="M3.51494 12.7113H13.0952C13.2655 12.7113 13.4022 12.5749 13.4022 12.4046C13.4022 12.2344 13.2655 12.0979 13.0952 12.0979H3.51494C3.3447 12.0979 3.20801 12.2344 3.20801 12.4046C3.20801 12.5749 3.3447 12.7113 3.51494 12.7113Z"
                                                        fill="white" />
                                                    <path
                                                        d="M3.51493 10.5398H13.0952C13.2655 10.5398 13.4022 10.4006 13.4022 10.2306C13.3997 10.0626 13.2632 9.92615 13.0952 9.92615H3.51493C3.34469 9.92615 3.208 10.0651 3.21048 10.2329C3.21048 10.4031 3.34717 10.5398 3.51493 10.5398Z"
                                                        fill="white" />
                                                    <path
                                                        d="M3.51494 8.36817H13.0952C13.2655 8.36817 13.4022 8.229 13.4022 8.06124C13.4022 7.891 13.2655 7.75452 13.0952 7.75452H3.51494C3.3447 7.75452 3.20801 7.891 3.20801 8.06124C3.20801 8.229 3.3447 8.36817 3.51494 8.36817Z"
                                                        fill="white" />
                                                </svg>



                                                <span style="color:white">{!! __('messages.ability_certificate') !!}</span>
                                            </div>
                                        </th>

                                    </tr>
                                </thead>
                                <tbody class="text-left">
                                    @foreach ($response as $value)
                                        @php
                                            $preventive = 0;
                                            $preventive_count = '0';
                                            if ($value->forklift->pending_maintenance != null && $value->position != null) {
                                                $preventive_count = $value->current_engine_hours - $value->forklift->pending_maintenance->engine_hours;
                                                $preventive_count = $value->forklift->pending_maintenance->hours - $preventive_count;
                                                if ($preventive_count < 0) {
                                                    $preventive = 1;
                                                } else {
                                                    $preventive = 0;
                                                }
                                            }
                                        @endphp
                                        @php
                                            $general = 0;
                                            $general_count = '0';
                                            if ($value->forklift->general_hours != null && $value->position != null) {
                                                $general_count = $value->current_engine_hours - $value->forklift->general_hours->engine_hours;
                                                $general_count = $value->forklift->general_hours->hours - $general_count;
                                                if ($general_count < 0) {
                                                    $general = 1;
                                                } else {
                                                    $general = 0;
                                                }
                                            }
                                        @endphp
                                        @php
                                            $gas = 0;
                                            $ability = 0;
                                            if ($value->forklift->gas_certificate_expiry != null && $value->forklift->gas_certificate_expiry < date('Y-m-d', strtotime('now'))) {
                                                $gas = 1;
                                            }
                                            if ($value->forklift->ability_certificate_expiry != null && $value->forklift->ability_certificate_expiry < date('Y-m-d', strtotime('now'))) {
                                                $ability = 1;
                                            }
                                            $score = $general + $preventive + $value->forklift->expired_corrective + $gas + $ability;
                                        @endphp
                                        <tr class="forklifts" data="{{ json_encode($value) }}"
                                            score={{ $score }} style="cursor:pointer">
                                            {{-- @php
                                            $latest_preventive = 0;
                                            if ($value->forklift->latest_preventive != null && isset($value->forklift->latest_preventive[0]) && $value->forklift->latest_preventive[0]->completed_at != null && isset($value->forklift->latest_preventive[0]) && $value->forklift->latest_preventive[0]->maintenance_at < date('Y-m-d', strtotime('now'))) {
                                                $latest_preventive = 1;
                                            }
                                        @endphp

                                        @php
                                            $latest_corrective = 0;
                                            if ($value->forklift->latest_corrective != null && isset($value->forklift->latest_corrective[0]) && $value->forklift->latest_corrective[0]->completed_at != null && isset($value->forklift->latest_corrective[0]) && $value->forklift->latest_corrective[0]->maintenance_at < date('Y-m-d', strtotime('now'))) {
                                                $latest_corrective = 1;
                                            }
                                        @endphp --}}
                                            <td>
                                                @if ($score == 0)
                                                    <div
                                                        style="border-radius:50%;width:20px;margin-left:10px;  height:20px; background: #6f8e84">
                                                    </div>
                                                @elseif($score < 3)
                                                    <div
                                                        style="border-radius:50%;width:20px;margin-left:10px;   height:20px; background: #f9c95b">
                                                    </div>
                                                @elseif($score > 2)
                                                    <div
                                                        style="border-radius:50%;width:20px;margin-left:10px;   height:20px; background: #d70504">
                                                    </div>
                                                @endif
                                            </td>
                                            <td>{{ $value->forklift->reg_no }}</td>
                                            <td>{{ $value->forklift->make }}</td>
                                            <td>{{ $value->forklift->model }}</td>

                                            <td id="latest_preventive_{{ $value->forklift->id }}"
                                                data="{{ $preventive }}">
                                                {{ $preventive }}
                                            </td>



                                            <td id="latest_corrective_{{ $value->forklift->id }}"
                                                data="{{ $general }}">
                                                {{ $general }}
                                            </td>
                                            <td>{{ $value->forklift->expired_corrective_count }}</td>
                                            <td>
                                                @php
                                                    echo $gas;
                                                @endphp
                                            </td>
                                            <td>
                                                @php
                                                    echo $ability;
                                                @endphp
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

        var selected = null
        $(".forklifts").on('click', function() {
            $(".forklifts").css("background-color", "");
            $(this).css("background-color", "#cfe4fd");
            var data = JSON.parse($(this).attr('data'));
            selected = data
            let address = "-"
            if (data.forklift.warehouse != null) {
                address = data.forklift.warehouse.name
            }

            $("#fork_loc").html(address)
            if (data.forklift.electric == 0) {
                $("#fork_type").html("{{ __('messages.internal_combustion') }}")
            } else if (data.forklift.electric == 1) {
                $("#fork_type").html("{{ __('messages.electric') }}")
            } else if (data.forklift.electric == 2) {
                $("#fork_type").html("{{ __('messages.diesel') }}")
            } else if (data.forklift.electric == 3) {
                $("#fork_type").html("{{ __('messages.CNG') }}")
            }
            $("#fork_id").html(data.forklift.reg_no)
            $("#fork_brand").html(data.forklift.make)
            $("#fork_model").html(data.forklift.model)
            $("#fork_serie").html(data.forklift.serie)


            let score = $(this).attr('score')

            $("#fork_faults").html(score)
            if (score == 0) {
                $("#fork_score").html(
                    '<div style="border-radius:50%;width:20px;  height:20px; background: #6f8e84"></div>')
            } else if (score < 3) {
                $("#fork_score").html(
                    '<div style="border-radius:50%;width:20px;  height:20px; background: #f9c95b"></div>')

            } else if (score > 2) {
                $("#fork_score").html(
                    '<div style="border-radius:50%;width:20px;  height:20px; background: #d70504"></div>')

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

    @include('admin.includes.footer')

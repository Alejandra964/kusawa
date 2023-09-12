@include('admin.includes.sidebar')
@include('admin.includes.header')
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">{{ __('messages.companies') }}</h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Subheader-->
    
    <div class="sec-header mb-5">
        <!--begin::Container-->
        <div class="container-fluid row d-flex align-items-stretch justify-content-between p-5">
            <!--begin::Header Menu Wrapper-->
            <div class="col-md-10" id="kt_header_menu_wrapper">
                <!--begin::Header Menu-->
                <div id="kt_header_menu" class="d-flex h-100 align-items-center">
                    <!--begin::Header Nav-->
                    <ul class="nav align-items-center">
    
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.users') }}
                            </a>
                            <span class="mx-2 text-muted"></span>

                            <div class="dropdown-menu">
                                <a class="dropdown-item " href="{{ url('admin/users') }}">
                                    {{ __('messages.user_managment') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/operators') }}">
                                    {{ __('messages.operator') }}</a>
                                {{-- <a class="dropdown-item" href="{{ url('operational/productivity') }}">{{__('messages.productivity')}}</a>
                                <a class="dropdown-item "
                                    href="{{ url('operational/security') }}">{{ __('messages.security') }}</a> --}}
                            </div>
                        </li>
                        <li class="nav-item  ">
                            <a class="nav-link" href="{{ url('admin/shifts') }}" role="button" aria-haspopup="true">
                                {{ __('messages.shifts') }}
                            </a>
                            <span class="mx-2 text-muted"></span>

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/companies') }}" role="button" aria-haspopup="true">
                                {!! __('messages.companies') !!}
                            </a>
                            <span class="mx-2 text-muted"></span>

                        </li>
                        {{-- text-white mx-2 bg-primary rounded-0 --}}
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/warehouses') }}" role="button" aria-haspopup="true">
                                {!! __('messages.warehouse') !!}
                            </a>
                            <span class="mx-2 text-muted"></span>
                            
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link  mx-2  rounded-0" href="{{ url('admin/forklifts') }}" role="button"
                                aria-haspopup="true">
                                {{ __('messages.forklifts') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/maintenance') }}" role="button" aria-haspopup="true">
                                {{ __('messages.maintenance') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
                            
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle active bg-primary text-white" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.inspections') }}
                            </a>
                            <span class="mx-2 text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="0" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>{{ __('messages.routine_inspections') }}</span>
                            <span class="mx-2 text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="0" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>{{ __('messages.view') }}</span>

                            <div class="dropdown-menu">
                                <a class="dropdown-item active " href="{{ url('/admin/inspections') }}">
                                    {{ __('messages.routine_inspections') }}</a>
                                <a class="dropdown-item " href="{{ url('admin/custom/inspections') }}">
                                    {{ __('messages.custom_inspections') }}</a>
                                {{-- <a class="dropdown-item" href="{{ url('admin/operational/productivity') }}">{{__('messages.productivity')}}</a>
                                <a class="dropdown-item "
                                    href="{{ url('admin/operational/security') }}">{{ __('messages.security') }}</a> --}}
                            </div>
                        </li>
                    </ul>
                    <!--end::Header Nav-->
                </div>
                <!--end::Header Menu-->
            </div>
            <a href="{{ URL::previous() }}" class="btn btn-secondary btn-pill p-5"> <i class="fa fa-reply"></i> Back</a>
            <!--end::Header Menu Wrapper-->
            <!--begin::Topbar-->
            
            <!--end::Topbar-->
        </div>
        <!--end::Container-->
    </div>
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Dashboard-->
            <div class="card card-custom">
                <!--begin::Header-->
                @if (session('success'))
                    <div class="alert alert-success m-2">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger m-2">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <div class="card-title">
                        <h3 class="card-label">Inspection Details
                            {{-- <span class="d-block text-muted pt-2 font-size-sm">Warehouse management made easy</span> --}}
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->


                        <!--end::Button-->
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">

                    <div class="row">

                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom  card-stretch gutter-b" style="background: #6b869b">
                                <!--begin::Body-->
                                <div class="card-body">
                       
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ __("messages.operator") }}</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ $detail['operator']->name }}
                                    </div>
                                </div>
                                <!--end::Body-->
                            </a>
                            <!--end::Stats Widget 13-->
                        </div>

                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom   card-stretch gutter-b"  style="background: #8db1cc">
                                <!--begin::Body-->
                                <div class="card-body">
                                  
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        Forklift Reg#</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ $detail['forklift']->reg_no }}
                                    </div>
                                </div>
                                <!--end::Body-->
                            </a>
                            <!--end::Stats Widget 13-->
                        </div>
                 

                        <!--end::Body-->

                        <!--end::Stats Widget 13-->


                    </div>

                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable">
                        <thead>
                            <tr>
                                <th>
                                    {{ __("messages.name") }}
                                </th>
                                <th>
                                    {{ __("messages.condition") }}
                                </th>
                                <th>
                                    {{ __("messages.remarks") }}
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ __("messages.radiator_level") }}</td>
                                <td>{{ $detail['radiator_level'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['radiator_level_remark']  }}</td>
                            </tr>
                            <tr>
                                <td>{{ __("messages.engine_oil") }}</td>
                                <td>{{ $detail['engine_oil'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['engine_oil_remark']  }}</td>
                            </tr>
                            <tr>
                                <td>{{ __("messages.hydraulic_oil") }}</td>
                                <td>{{ $detail['hydraulic_oil'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['hydraulic_oil_remark']  }}</td>
                            </tr>
                            <tr>
                                <td>{{ __("messages.brake_fluid") }}</td>
                                <td>{{ $detail['brake_fluid'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['brake_fluid_remark']  }}</td>
                            </tr>
                            <tr>
                                <td>{{ __("messages.battery_electrolyte") }}</td>
                                <td>{{ $detail['battery_electrolyte'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['battery_electrolyte_remark']  }}</td>
                            </tr>
                            <tr>
                                <td>{{ __("messages.fuel") }}</td>
                                <td>{{ $detail['fuel'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['fuel_remark']  }}</td>
                            </tr>
                            <tr>
                                <td>{{ __("messages.leaks") }}</td>
                                <td>{{ $detail['Leaks'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['Leaks_remark']  }}</td>
                            </tr>
                            <tr>
                                <td>{{ __("messages.mast_chains") }}</td>
                                <td>{{ $detail['mast_chains'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['mast_chains_remark']  }}</td>
                            </tr>
                            <tr>
                                <td>{{ __("messages.hydraulic_drive") }}</td>
                                <td>{{ $detail['hydraulic_drive'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['hydraulic_drive_remark']  }}</td>
                            </tr>
                            <tr>
                                <td>{{ __("messages.hydraulic_hoses") }}</td>
                                <td>{{ $detail['hydraulic_hoses'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['hydraulic_hoses_remark']  }}</td>
                            </tr>
                            <tr>
                                <td>{{ __("messages.mirrors") }}</td>
                                <td>{{ $detail['mirrors'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['mirrors_remark']  }}</td>
                            </tr>
                            <tr>
                                <td>{{ __("messages.pedals") }}</td>
                                <td>{{ $detail['pedals'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['pedals_remark']  }}</td>
                            </tr>
                            <tr>
                                <td>{{ __("messages.tires") }}</td>
                                <td>{{ $detail['tires'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['tires_remark']  }}</td>
                            </tr>
                            
                            <tr>
                                <td>{{ __("messages.forks") }}</td>
                                <td>{{ $detail['forks'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['forks_remark']  }}</td>
                            </tr>
                            
                            <tr>
                                <td>{{ __("messages.retro_horn") }}</td>
                                <td>{{ $detail['retro_horn'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['retro_horn_remark']  }}</td>
                            </tr>
                            
                            <tr>
                                <td>{{ __("messages.flasher_beacon") }}</td>
                                <td>{{ $detail['flasher_beacon'] == "Good" ? __("messages.good") : __("messages.bad") }}</td>
                                <td>{{ $detail['flasher_beacon_remark']  }}</td>
                            </tr>

 
                        </tbody>
                    </table>
                    <!--end: Datatable-->
                </div>
                <!--end::Body-->
            </div>


            <!--end::Dashboard-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>




<!--end::Content-->
@include('admin.includes.footer')

<script src="{{ asset('/assets/plugins/custom/datatables/datatables.bundle.js?v=7.0.5') }}"></script>
{{-- <script src="{{ asset('/assets/js/pages/crud/datatables/basic/paginations.js?v=7.0.5') }}"></script> --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.8.0/dist/leaflet.css"
    integrity="sha512-hoalWLoI8r4UszCkZ5kL8vayOGVae1oxXe/2A4AO6J9+580uKHDO3JdHb7NzwwzK5xr/Fs0W40kiNHxM9vyTtQ=="
    crossorigin="" />
<script src="https://unpkg.com/leaflet@1.8.0/dist/leaflet.js"
    integrity="sha512-BB3hKbKWOc9Ez/TAwyWxNXeoV9c1v6FIeYiBieIWkpLjauysF18NzgR1MBNBXf8/KABdlkX68nAhlwcDFLGPCQ=="
    crossorigin=""></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
<script>



$("#users_main_menu").addClass("menu-item-active");



    $(document).ready(function() {
        var table = $('#inspections_datatable').DataTable();

    });
</script>

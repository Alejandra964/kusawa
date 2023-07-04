@include('user.include.sidebar')
@include('user.include.header')
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">{{ __('messages.maintainance') }}</h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>

                <!--end::Actions-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Subheader-->
    <div class="sec-header mb-5">
        <!--begin::Container-->
        <div class="container-fluid row d-flex align-items-stretch justify-content-between p-5">
            <!--begin::Header Menu Wrapper-->
            <div class="col-md-9" id="kt_header_menu_wrapper">
                <!--begin::Header Menu-->
                <div id="kt_header_menu" class="d-flex h-100 align-items-center">
                    <!--begin::Header Nav-->
                    <ul class="nav align-items-center">
    
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.users') }}
                            </a>

                            <div class="dropdown-menu">
                                <a class="dropdown-item " href="{{ url('users') }}">
                                    {{ __('messages.user_managment') }}</a>
                                <a class="dropdown-item" href="{{ url('operators') }}">
                                    {{ __('messages.operator') }}</a>
                                {{-- <a class="dropdown-item" href="{{ url('operational/productivity') }}">{{__('messages.productivity')}}</a>
                                <a class="dropdown-item "
                                    href="{{ url('operational/security') }}">{{ __('messages.security') }}</a> --}}
                            </div>
                        </li>
                        {{-- text-white mx-2 bg-primary rounded-0 --}}
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('warehouses') }}" role="button" aria-haspopup="true">
                                {!! __('messages.warehouse') !!}
                            </a>
                            
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link mx-2  rounded-0" href="{{ url('forklifts') }}" role="button"
                                aria-haspopup="true">
                                {{ __('messages.forklifts') }}
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link text-white  bg-primary" href="{{ url('/maintenance') }}" role="button" aria-haspopup="true">
                                {{ __('messages.maintenance') }}
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle " data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.inspections') }}
                            </a>
                            {{-- <span class="mx-2 text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="0" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>{{ __('messages.operator') }}</span> --}}

                            <div class="dropdown-menu">
                                <a class="dropdown-item " href="{{ url('/inspections') }}">
                                    {{ __('messages.routine_inspections') }}</a>
                                <a class="dropdown-item " href="{{ url('custom/inspections') }}">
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
                        <h3 class="card-label">{{ __('messages.maintainance') }}
                            {{-- <span class="d-block text-muted pt-2 font-size-sm">maintenances made easy</span> --}}
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->

                        <button data-toggle="modal" data-target="#maintenanceAddModal"
                            class="btn btn-primary font-weight-bolder">
                            <span class="svg-icon svg-icon-md">
                                <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"></rect>
                                        <circle fill="#000000" cx="9" cy="15" r="6"></circle>
                                        <path
                                            d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                            fill="#000000" opacity="0.3"></path>
                                    </g>
                                </svg>
                                <!--end::Svg Icon-->
                            </span> {{__("messages.add_maintenance")}}
                        </button>

                        <!--end::Button-->
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">
                    <div class="row">

                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom  card-stretch gutter-b"
                                style="background: #6b869b">
                                <!--begin::Body-->
                                <div class="card-body">
                                    <span class="svg-icon svg-icon-2x svg-icon-white">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Group.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <path
                                                    d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z"
                                                    fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                                <path
                                                    d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z"
                                                    fill="#000000" fill-rule="nonzero"></path>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ 0 }}</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ __('messages.total_users') }}
                                    </div>
                                </div>
                                <!--end::Body-->
                            </a>
                            <!--end::Stats Widget 13-->
                        </div>

                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom   card-stretch gutter-b"
                                style="background: #8db1cc">
                                <!--begin::Body-->
                                <div class="card-body">
                                    <span class="svg-icon svg-icon-2x svg-icon-white">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Group.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <path
                                                    d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z"
                                                    fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                                <path
                                                    d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z"
                                                    fill="#000000" fill-rule="nonzero"></path>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ 0 }}</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ __('messages.total_admin') }}
                                    </div>
                                </div>
                                <!--end::Body-->
                            </a>
                            <!--end::Stats Widget 13-->
                        </div>
                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom  card-stretch gutter-b "
                                style="background: #2d6e66 ">
                                <!--begin::Body-->
                                <div class="card-body">
                                    <span class="svg-icon svg-icon-2x svg-icon-white">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Group.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <path
                                                    d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z"
                                                    fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                                <path
                                                    d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z"
                                                    fill="#000000" fill-rule="nonzero"></path>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ 0 }}</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ __('messages.total_manager') }}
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
                    <table class="table table-separate table-head-custom table-checkable" id="maintenance_datatable">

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

<!-- Modal-->
<div class="modal fade" id="maintenanceAddModal" tabindex="-1" role="dialog"
    aria-labelledby="maintenanceAddModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="maintenanceAddModalLabel">{{ __('messages.add_maintenance') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" action="{{ url('/create/maintenance') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">


                        <div class="form-group">
                            <label>{{ __('messages.select_forklift') }}:</label>
                            <select class="form-control form-control-solid" name="forklift_id" required>
                                <option value="" selected hidden>-- {{ __('messages.select_forklift') }} --</option>
                                @foreach ($forklifts as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->make . ' ' . $value->model }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>{{__('messages.select_type')}}:</label>
                            <select class="form-control form-control-solid" name="preventive" required>
                                <option value="0" selected>General</option>
                                <option value="1">Preventive</option>

                            </select>
                        </div>

                        <div class="form-group" style="display: none">
                            <label>Select Type:</label>
                            <select class="form-control form-control-solid type-maintenance" name="type" required>
                                <option value="Distance" >Distance</option>
                                <option value="Time" selected>Time</option>

                            </select>
                        </div>


                        <div class="form-group odometer" style="display:none;">
                            <label>Distance (km):</label>
                            <input type="number" name="odometer" placeholder="Enter distance..."
                                class=" form-control form-control-solid" />
                        </div>
                        <div class="form-group maintenance-duration" >

                            <label>{{ __('messages.hours') }}:</label>
                            <input type="number" name="hours" placeholder="{{ __('messages.insert_hours') }}..."
                                class="form-control form-control-solid" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.description') }}</label>
                            <textarea name="description" rows="4" class="form-control form-control-solid" cols="40"></textarea>

                        </div>
                        {{-- </div> --}}

                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">{{ __('messages.register') }}</button>
                        <button type="reset" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('messages.cancel') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="maintenanceEditModal" tabindex="-1" role="dialog"
    aria-labelledby="maintenanceEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="maintenanceEditModalLabel">{{__('messages.edit_maintenance')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="editForm" action="{{ url('/update/maintenance') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label>{{ __('messages.select_forklift') }}:</label>
                        <select class="form-control form-control-solid" name="forklift_id" id="forklifts" required>
                            <option value="" selected hidden>-- {{ __('messages.select_forklift') }} --</option>
                            @foreach ($forklifts as $key => $value)
                                <option value="{{ $value->id }}">{{ $value->make . ' ' . $value->model }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>{{__('messages.select_type')}}:</label>
                        <select class="form-control form-control-solid" name="preventive" id="preventive" required>
                            <option value="0" selected>General</option>
                            <option value="1">Preventive</option>

                        </select>
                    </div>

                    <div class="form-group" style="display:none">
                        <label>Select Type:</label>
                        <select class="form-control form-control-solid type-maintenance" name="type"
                            id="type" required>
                            <option value="Distance" >Distance</option>
                            <option value="Time" selected>Time</option>

                        </select>
                    </div>


                    <div class="form-group odometer"  style="display:none;">
                        <label>Distance (km):</label>
                        <input type="number" name="odometer" placeholder="Enter distance..." id="odometer"
                            class=" form-control form-control-solid" />
                    </div>
                    <div class="form-group maintenance-duration">
                        <label>{{ __('messages.hours') }}:</label>
                        <input type="number" name="hours" placeholder="{{ __('messages.insert_hours') }}..." id="hours"
                            class="form-control form-control-solid" />
                    </div>
                    <div class="form-group">
                        <label>{{ __('messages.description') }}</label>
                        <textarea name="description" id="description" rows="4" class="form-control form-control-solid"
                            cols="40"></textarea>

                    </div>
                    <div class="card-footer">
                        <input type="hidden" id="hidden_maintenance_id" name="maintenance_id" />

                        <button type="submit" class="btn btn-primary mr-2">{{ __('messages.update') }}</button>
                        <button type="reset" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('messages.cancel') }}</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>



<div class="modal fade" id="maintenanceStatusModal" tabindex="-1" role="dialog"
    aria-labelledby="maintenanceStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="maintenanceStatusModalLabel">Change Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <form action="{{ url('/update/maintenance/status') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label> Status:</label>
                        <select class="form-control form-control-solid" id="status" required name="status">
                            {{-- <option value="0">Cancelled</option> --}}
                            <option selected value="0">Pending</option>
                            <option value="1">Complete</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" id="maintenanceId" name="maintenance_id" />
                    <input type="submit" class="btn btn-primary font-weight-bold" value="Update" />
                    <button type="button" class="btn btn-light-primary font-weight-bold"
                        data-dismiss="modal">Close</button>
                </div>
            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="maintenanceDeleteModal" tabindex="-1" role="dialog"
    aria-labelledby="maintenanceDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="maintenanceDeleteModalLabel">Delete Maintenance</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure to delete this maintenance ? </p>
            </div>
            <div class="modal-footer">
                <a id="deleteUrl" class="btn btn-primary font-weight-bold">Yes</a>
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>



<!--end::Content-->
@include('user.include.footer')

<script src="{{ asset('/assets/plugins/custom/datatables/datatables.bundle.js?v=7.0.5') }}"></script>
{{-- <script src="{{ asset('/assets/js/pages/crud/datatables/basic/paginations.js?v=7.0.5') }}"></script> --}}

<script>
    "use strict";


    // Class definition
    var KTProfile = function() {
        // Elements
        var avatar;
        var offcanvas;
        var logo;
        // Private functions
        var _initAside = function() {
            // Mobile offcanvas for mobile mode
            offcanvas = new KTOffcanvas('kt_profile_aside', {
                overlay: true,
                baseClass: 'offcanvas-mobile',
                //closeBy: 'kt_user_profile_aside_close',
                toggleBy: 'kt_subheader_mobile_toggle'
            });
        }

        var _initForm = function() {
            avatar = new KTImageInput('kt_profile_avatar');
            logo = new KTImageInput('kt_profile_avatar1');
        }

        return {
            // public functions
            init: function() {
                _initAside();
                _initForm();
            }
        };
    }();

    jQuery(document).ready(function() {
        KTProfile.init();



    });
    $("#maintenance_menu").addClass("menu-item-active");
    $("#users_main_menu").addClass("menu-item-active");


    $(".type-maintenance").change(function() {
        if ($(this).val() == "Distance") {
            $(".odometer").css("display", "block");
            $(".maintenance-duration").css("display", "none");
        } else {
            $(".odometer").css("display", "none");
            $(".maintenance-duration").css("display", "block");
        }
    });

    $(document).on('click', '.edit-status', function() {
        let id = $(this).attr('maintenance_id')
        let status = $(this).attr('status')
        $("#maintenanceId").val(id)
        $("#status").val(status)
        $("#maintenanceStatusModal").modal('show');
    });


    $(document).on('click', '.edit-maintenance', function() {
        let maintenance_id = $(this).attr('maintenance_id');
        // $("input[type=checkbox]").removeAttr('checked')

        $.ajax({
            url: "{{ url('/get/maintenance') }}" + "/" + maintenance_id,
            method: "GET",
            beforeSend: function() {
                $("#maintenanceEditModal").modal('show');
            },
            success: function(data) {

                $("#editForm")[0].reset();

                $("#hidden_maintenance_id").val(data.id);
                $("#forklifts").val(data.forklift_id)
                $("#days").val(data.days)
                $("#hours").val(data.hours)
                $("#odometer").val(data.odometer)
                $("#description").val(data.description)
                $("#preventive").val(data.preventive)
                $("#type").val(data.type)

                if ($("#type").val() == "Distance") {
                    $(".odometer").css("display", "block");
                    $(".maintenance-duration").css("display", "none");
                } else {
                    $(".odometer").css("display", "none");
                    $(".maintenance-duration").css("display", "block");
                }

            }
        });

    });


    $(document).on('click', '.delete-maintenance', function() {
        let maintenance = $(this).attr('maintenance_id');
        $("#deleteUrl").attr('href', "{{ url('/delete/maintenance') }}" + "/" + maintenance);
        $("#maintenanceDeleteModal").modal('show');
    });



    $(document).ready(function() {
        var table = $('#maintenance_datatable').DataTable({
            paging: true,
            // pageLength : parseInt(vv),
            responsive: false,
            processing: false,
            serverSide: false,

            ajax: {
                url: "{{ url('/maintenance') }}"
            },

            columns: [{
                "data": "id",
                "title": "#",
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            }, {
                data: 'forklift',
                title: 'Forklift',
                render: function(data, type, row) {
                    return data.make + " " + data.model
                }
            }, {
                data: 'maintenance_at',
                title: 'Time',
                render: function(data, type, row) {
                    if (row.type == "Time") {
                        const dateString = data;
                        const dateObj = new Date(dateString);
                        const currentTime = new Date();
                        const timeDiffMs = dateObj - currentTime;
                        const remainingHours = Math.round(timeDiffMs / (1000 * 60 * 60));
                        if (remainingHours < 0 && row.status == 1) {
                            return "Completed"
                        }
                        if (remainingHours < 0 && row.status == 0) {
                            return "Expired"
                        }
                        return remainingHours + " Hrs"
                    } else {
                        return "-"
                    }
                }
            }, {
                data: 'preventive',
                title: 'Severity',
                render: function(data, type, row) {
                    if (data == 1) {
                        return "<span class=''>Preventive</span>"
                    } else {
                        return "<span class=''>General</span>"
                    }
                }
            }, {
                data: 'description',
                title: 'Description'


            }, {
                data: 'status',
                title: 'Status',
                render: function(data, type, row) {
                    
                    if (data == 1) {
                        return "<span class='badge badge-success'>Completed</span>"
                    } else if(row.type == "Time"){
                        if(Date.now() > new Date(row.maintenance_at).getTime()){
                            return "<span class='badge badge-danger'>Expired</span>"
                        }
                        return "<span class='badge badge-warning'>Pending</span>"
                    }else {
                        return "<span class='badge badge-warning'>Pending</span>"
                    }
                }

            }, {
                data: "id",
                title: '{{ __('messages.action') }}',
                width: 150,
                render: function(data, type, row) {
                    // let permission_icon =
                    //     "{{ asset('/assets/media/svg/icons/Communication/Shield-user.svg') }}"
                    let html = ''
                    if (row.status == 0) {
                        html += '<div class="row">'
                        html += '<a href="javascript:;" maintenance_id=' + data +
                            ' class="edit-maintenance btn btn-sm btn-clean btn-icon mr-2" title="Edit details">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "></path>	                                        <rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"></rect>	                                    </g>	                                </svg>	                            </span></a>'
                        // console.log(row.blocked);
                        html += '&nbsp;<a href="javascript:;" maintenance_id=' + data +
                            ' class="delete-maintenance btn btn-sm btn-clean btn-icon" title="Delete">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"></path>	                                        <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"></path>	                                    </g>	                                </svg>	                            </span>	                        </a>'
                        html += '&nbsp;<a href="javascript:;" maintenance_id=' + data +
                            '  status=' + row.status +
                            ' class="edit-status btn btn-sm btn-clean btn-icon" title="Update Status">	                           <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Settings.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">        <rect opacity="0.200000003" x="0" y="0" width="24" height="24"/>        <path d="M4.5,7 L9.5,7 C10.3284271,7 11,7.67157288 11,8.5 C11,9.32842712 10.3284271,10 9.5,10 L4.5,10 C3.67157288,10 3,9.32842712 3,8.5 C3,7.67157288 3.67157288,7 4.5,7 Z M13.5,15 L18.5,15 C19.3284271,15 20,15.6715729 20,16.5 C20,17.3284271 19.3284271,18 18.5,18 L13.5,18 C12.6715729,18 12,17.3284271 12,16.5 C12,15.6715729 12.6715729,15 13.5,15 Z" fill="#000000" opacity="0.3"/>        <path d="M17,11 C15.3431458,11 14,9.65685425 14,8 C14,6.34314575 15.3431458,5 17,5 C18.6568542,5 20,6.34314575 20,8 C20,9.65685425 18.6568542,11 17,11 Z M6,19 C4.34314575,19 3,17.6568542 3,16 C3,14.3431458 4.34314575,13 6,13 C7.65685425,13 9,14.3431458 9,16 C9,17.6568542 7.65685425,19 6,19 Z" fill="#000000"/>    </g></svg><!--end::Svg Icon--></span>	                        </a'


                        html += '</div>'

                    }
                    return html;
                }
            }],

            "autoWidth": false,

            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            language: {
                "sInfo": "@lang('messages.showing_entries', ['from' => '_START_', 'to' => '_END_', 'total' => '_TOTAL_'])"
            },
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'pdfHtml5',
                    text: '{{ __('messages.export') }}',
                    title: $('h3').text(),
                    orientation: 'landscape',
                    pageSize: 'LEGAL',
                    exportOptions: {
                        columns: ':visible:not(:last-child):not(:first-child)'
                    },
                    customize: function(doc) {
                        doc.content[1].table.widths = Array(doc.content[1].table.body[0]
                            .length + 1).join('*').split('');
                        doc.defaultStyle.alignment = 'center';
                        doc.styles.tableHeader.alignment = 'center';

                    },

                }, {
                    extend: 'print',
                    text: '{{ __('messages.print_pdf') }}',
                    title: $('h3').text(),
                    // pageSize: 'LEGAL',
                    exportOptions: {
                        columns: ':visible:not(:last-child):not(:first-child)',
                    },
                }, {
                    extend: 'excel',
                    text: '{{ __('messages.Excel') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:last-child):not(:first-child)'
                    }
                },
                {
                    extend: 'copy',
                    text: '{{ __('messages.Copy') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:last-child):not(:first-child)'
                    }
                }

            ],

        });
    });
</script>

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
                        <button data-toggle="modal" data-target="#maintenanceAddModal"
                            class="btn btn-primary font-weight-bolder">
                            <span class="svg-icon svg-icon-md">
                                <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"></rect>
                                        <circle fill="#000000" cx="9" cy="15" r="6">
                                        </circle>
                                        <path
                                            d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                            fill="#000000" opacity="0.3"></path>
                                    </g>
                                </svg>
                                <!--end::Svg Icon-->
                            </span> {{ __('messages.maintenance_performed') }}
                        </button>
                    </div>
                </div>

                <div class="card-body " style="overflow: auto;">
                    <div class="row">

                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom  card-stretch gutter-b"
                                style="background: #6b869b">
                                <!--begin::Body-->
                                <div class="card-body">
                                    <span class="svg-icon svg-icon-primary svg-icon-2x">
                                        <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Settings-2.svg--><svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="#ffffff" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M5,8.6862915 L5,5 L8.6862915,5 L11.5857864,2.10050506 L14.4852814,5 L19,5 L19,9.51471863 L21.4852814,12 L19,14.4852814 L19,19 L14.4852814,19 L11.5857864,21.8994949 L8.6862915,19 L5,19 L5,15.3137085 L1.6862915,12 L5,8.6862915 Z M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z"
                                                    fill="#000000" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ $performed }}
                                    </div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ __('messages.total_performed') }}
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
                                    <span class="svg-icon svg-icon-primary svg-icon-2x">
                                        <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Settings-2.svg--><svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="#ffffff" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M5,8.6862915 L5,5 L8.6862915,5 L11.5857864,2.10050506 L14.4852814,5 L19,5 L19,9.51471863 L21.4852814,12 L19,14.4852814 L19,19 L14.4852814,19 L11.5857864,21.8994949 L8.6862915,19 L5,19 L5,15.3137085 L1.6862915,12 L5,8.6862915 Z M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z"
                                                    fill="#000000" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ $pending }}
                                    </div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ __('messages.total_pending') }}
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
                <form class="form" action="{{ url('real/time/maintenance/performed/create') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label>{{ __('messages.select_forklift') }}:</label>
                                <select class="form-control form-control-solid" name="forklift_id" required>
                                    <option value="" selected hidden>-- {{ __('messages.select_forklift') }} --
                                    </option>
                                    @foreach ($forklifts as $key => $value)
                                        <option value="{{ $value->id }}">
                                            {{ $value->reg_no . ' -- ' . $value->make . ' ' . $value->model . ' - ' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label>{{ __('messages.technician') }}:</label>
                                <select class="form-control form-control-solid" name="technician" >
                                    <option value="" selected hidden>-- {{ __('messages.technician') }} --
                                    </option>
                                    @foreach ($technicians as $key => $value)
                                        <option value="{{ $value->id }}">
                                            {{ $value->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label>{{ __('messages.select_type') }}:</label>
                                <select class="form-control form-control-solid" name="preventive" required>
                                    <option value="0" selected>{{ __('messages.general') }}</option>
                                    <option value="1">{{ __('messages.preventive') }}</option>
                                    <option value="2">{{ __('messages.corrective') }}</option>

                                </select>
                            </div>
                            <div class="form-group col-md-12 ">
                                <label>{{ __('messages.duration') }}:</label>
                                <input type="number" name="duration" placeholder="Enter number of days..."
                                    class="form-control form-control-solid" />
                            </div>

                            <div class="form-group col-md-6 ">
                                <label>{{ __('messages.start_date') }}:</label>
                                <input type="datetime" name="start_date" class="form-control form-control-solid" />
                            </div>

                            <div class="form-group col-md-6 ">
                                <label>{{ __('messages.end_date') }}:</label>
                                <input type="datetime" name="end_date" class="form-control form-control-solid" />
                            </div>
                            <!-- <div class="form-group col-md-12 ">
                            <label>{{ __('messages.date') }}:</label>
                            <input type="date" name="date" required placeholder="Enter maintenance date..."
                                class="form-control form-control-solid" />
                        </div> -->
                            <div class="form-group col-md-12">
                                <label>{{ __('messages.description') }}</label>
                                <textarea name="description" rows="4" class="form-control form-control-solid" cols="40"></textarea>
                            </div>

                            <div class="form-group col-md-12 ">
                                <label>{{ __('messages.image') }}:</label>
                                <input type="file" name="image" class="form-control form-control-solid" />
                            </div>
                        </div>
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
                <h5 class="modal-title" id="maintenanceEditModalLabel">{{ __('messages.edit_maintenance') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="editForm" action="{{ url('real/time/maintenance/performed/update') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label>{{ __('messages.select_forklift') }}:</label>
                                <select class="form-control form-control-solid" name="forklift_id" id="forklift_id"
                                    required>
                                    <option value="" selected hidden>-- {{ __('messages.select_forklift') }} --
                                    </option>
                                    @foreach ($forklifts as $key => $value)
                                        <option value="{{ $value->id }}">
                                            {{ $value->reg_no . ' -- ' . $value->make . ' ' . $value->model . ' - ' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label>{{ __('messages.technician') }}:</label>
                                <select class="form-control form-control-solid" name="technician" id="technician_id">
                                    <option value="" selected hidden>-- {{ __('messages.technician') }} --
                                    </option>
                                    @foreach ($technicians as $key => $value)
                                        <option value="{{ $value->id }}">
                                            {{ $value->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-12">
                                <label>{{ __('messages.select_type') }}:</label>
                                <select class="form-control form-control-solid" name="preventive" id="preventive"
                                    required>
                                    <option value="0" selected>{{ __('messages.general') }}</option>
                                    <option value="1">{{ __('messages.preventive') }}</option>
                                    <option value="2">{{ __('messages.corrective') }}</option>
                                </select>
                            </div>
                            <div class="form-group col-md-12 ">

                                <label>{{ __('messages.duration') }}:</label>
                                <input type="number" name="duration" id="duration" required
                                    placeholder="Enter number of days..." class="form-control form-control-solid" />
                            </div>
                            <!-- <div class="form-group col-md-12 ">
                            <label>{{ __('messages.maintenance_date') }}:</label>
                            <input type="date" name="date" id="date" required placeholder="Enter maintenance date..."
                                class="form-control form-control-solid" />
                        </div> -->
                            <div class="form-group col-md-6 ">
                                <label>{{ __('messages.start_date') }}:</label>
                                <input type="datetime" name="start_date" id="start_date"
                                    class="form-control form-control-solid" />
                            </div>

                            <div class="form-group col-md-6 ">
                                <label>{{ __('messages.end_date') }}:</label>
                                <input type="datetime" name="end_date" id="end_date"
                                    class="form-control form-control-solid" />
                            </div>
                            <div class="form-group col-md-12">
                                <label>{{ __('messages.description') }}</label>
                                <textarea name="description" id="description" rows="4" class="form-control form-control-solid"
                                    cols="40"></textarea>

                            </div>
                            <div class="form-group col-md-12">
                                <label>{{ __('messages.image') }}:</label>
                                <input type="file" name="image" class="form-control form-control-solid" />
                            </div>
                        </div>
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
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="maintenanceStatusModalLabel">{{ __('messages.complete') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <form action="{{ url('/real/time/maintenance/performed/update/status') }}" method="POST">
                @csrf
                <div class="modal-body">

                    <h3>{{ __('messages.sure_complete_maintenance') }}</h3>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label>Start Date</label>
                            <input name="start_date" type="date" id="start_date_complete" class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>End Date</label>
                            <input name="end_date" type="date" id="end_date_complete" class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>Start Time</label>
                            <input name="start_time" type="time" id="start_time_complete" class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label> End Time </label>
                            <input name="end_time" type="time" id="end_time_complete" class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>{{ __('messages.effective_work_hours') }}</label>
                            <input name="effective_work_hour" type="text" id="effective_work_hour_complete"
                                class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>{{ __('messages.operational_equipment') }}</label>
                            <input name="operational_equipment" type="text" id="operational_equipment_complete"
                                class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>{{ __('messages.maintenance_company') }}</label>
                            <input name="maintenance_company" type="text" id="maintenance_company_complete"
                                class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>{{ __('messages.performed_repair') }}</label>
                            <input name="performed_repair" type="text" id="performed_repair_complete"
                                class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>{{ __('messages.spare_part') }}</label>
                            <input name="spare_part" type="text" id="spare_part_complete" class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>{{ __('messages.required_repair') }}</label>
                            <input name="required_repair" type="text" id="required_repair_complete"
                                class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>{{ __('messages.last_required_repair') }}</label>
                            <input name="last_required_repair" type="text" id="last_required_repair_complete"
                                class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>{{ __('messages.observation') }}</label>
                            <input name="observation" type="text" id="observation_complete" class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                            <label>{{ __('messages.image') }}</label>
                            <input name="image" type="file" id="image_complete" class="form-control" />
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <input type="hidden" name="status" value="1" />
                    <input type="hidden" id="maintenanceId" name="maintenance_id" />
                    <input type="submit" class="btn btn-primary font-weight-bold"
                        value="{{ __('messages.complete') }}" />
                    <button type="button" class="btn btn-light-primary font-weight-bold"
                        data-dismiss="modal">{{ __('messages.no') }}</button>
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
                <h5 class="modal-title" id="maintenanceDeleteModalLabel">{{ __('messages.delete_maintenance') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure to delete this maintenance ? </p>
            </div>
            <div class="modal-footer">
                <a id="deleteUrl" class="btn btn-primary font-weight-bold">{{ __('messages.yes') }}</a>
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">{{ __('messages.no') }}</button>
            </div>
        </div>
    </div>
</div>



<div class="modal fade" id="maintenanceParameter" tabindex="-1" role="dialog"
    aria-labelledby="maintenanceParameterLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="maintenanceParameterLabel">{{ __('messages.maintenance_parameters') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <form action="{{ url('admin/maintenance/parameters/update') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>{{ __('messages.select_forklift') }}:</label>
                        <select class="form-control form-control-solid" name="forklift_id" id="forklift_parameter"
                            required>
                            <option value="" selected hidden>-- {{ __('messages.select_forklift') }} --
                            </option>
                            @foreach ($forklifts as $key => $value)
                                <option value="{{ $value->id }}"
                                    parameter="{{ json_encode($value->parameter) }}">
                                    {{ $value->reg_no . ' -- ' . $value->make . ' ' . $value->model . ' - ' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>{{ __('messages.general_hours') }}</label>
                        <input name="general_hours" id="general_hours" type="number"
                            class="form-control form-control-solid" />
                    </div>
                    <div class="form-group">
                        <label>{{ __('messages.preventive_hours') }}</label>
                        <input name="preventive_hours" id="preventive_hours" type="number"
                            class="form-control form-control-solid" />
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary font-weight-bold"
                        type="submit">{{ __('messages.update') }}</button>
                    <button type="button" class="btn btn-light-primary font-weight-bold"
                        data-dismiss="modal">{{ __('messages.cancel') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!--end::Content-->
@include('user.include.footer')

<script src="{{ asset('/assets/plugins/custom/datatables/datatables.bundle.js?v=7.0.5') }}"></script>
{{--
<script src="{{ asset('/assets/js/pages/crud/datatables/basic/paginations.js?v=7.0.5') }}"></script> --}}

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
    $("#real_time_main_menu").addClass("menu-item-open");
    $("#dashboard_toggle_menu").addClass("menu-item-open");
    $("#dashboard_toggle_menu").addClass("menu-item-active");
    $("#GeoliftCare_menu").addClass("subsection-active-menu");
    
    $("#GeoliftCare_menu .menu-text").addClass("text-dark");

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
        $.ajax({
            url: "{{ url('/real/time/maintenance/performed/get/maintenance') }}" + "/" + id,
            method: "GET",
            beforeSend: function() {
                $("#maintenanceStatusModal").modal('show');
            },
            success: function(data) {
                console.log(data);
                data = data.maintenance
                var last_repair  = data.previous != null ? data.previous.last_required_repair : null;

                $("#start_date_complete").val(data.start_date)
                $("#end_date_complete").val(data.end_date)
                $("#start_time_complete").val(data.start_time)
                $("#end_time_complete").val(data.end_time)
                $("#effective_work_hour_complete").val(data.effective_work_hour)
                $("#operational_equipment_complete").val(data.operational_equipment)
                $("#maintenance_company_complete").val(data.maintenance_company)
                $("#performed_repair_complete").val(data.performed_repair)
                $("#spare_part_complete").val(data.spare_part)
                $("#last_required_repair_complete").val(last_repair ?? data.last_required_repair)
                $("#required_repair_complete").val(data.required_repair)
                $("#observation_complete").val(data.observation)
                $("#description_complete").val(data.description)

            }
        })
     
    });


    $(document).on('click', '.edit-maintenance', function() {
        let maintenance_id = $(this).attr('maintenance_id');
        // $("input[type=checkbox]").removeAttr('checked')

        $.ajax({
            url: "{{ url('/real/time/maintenance/performed/get/maintenance') }}" + "/" +
                maintenance_id,
            method: "GET",
            beforeSend: function() {
                $("#maintenanceEditModal").modal('show');
            },
            success: function(data) {

                data = data.maintenance
                $("#editForm")[0].reset();

                console.log(data);
                let date = data.maintenance_at != null ? data.maintenance_at.split(' ')[0] : '';

                $("#hidden_maintenance_id").val(data.id);
                $("#forklift_id").val(data.forklift_id)
                $("#duration").val(data.days)
                $("#date").val(date)
                $("#description").val(data.description)
                $("#technician_id").val(data.technician)
                $("#start_date").val(data.start_date)
                $("#end_date").val(data.end_date)
                $("#preventive").val(data.preventive)
            }
        });
    });

    $("#forklift_parameter").on('change', function() {
        let parameter = $("#forklift_parameter option:selected").attr('parameter')
        // console.log(parameter);
        if (parameter == 'null') {
            $("#preventive_hours").val('')
            $("#general_hours").val('')
        } else {
            parameter = JSON.parse(parameter)
            console.log(parameter);
            $("#preventive_hours").val(parameter.preventive_hours)
            $("#general_hours").val(parameter.general_hours)
        }
    });


    $(document).on('click', '.delete-maintenance', function() {
        let maintenance = $(this).attr('maintenance_id');
        $("#deleteUrl").attr('href', "{{ url('/real/time/maintenance/performed/delete') }}" + "/" +
            maintenance);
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
                url: "{{ url('real/time/maintenance/performed') }}"
            },

            columns: [{
                    "data": "id",
                    "title": "#",
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                }, {
                    data: 'forklift',
                    title: '{{ __('messages.equipment') }}',
                    render: function(data, type, row) {
                        console.log(row);

                        return data.make + " " + data.model + " - " + data.reg_no
                    }
                },
                {
                    data: 'hours',
                    title: '{{ __('messages.accumulated_hours') }}',
                    render: function(data, type, row) {
                        return data;
                    }
                },
                {
                    data: 'preventive',
                    title: '{{ __('messages.type') }}',
                    render: function(data, type, row) {
                        if (data == 1) {
                            return "<span class=''>{{ __('messages.preventive') }}</span>"
                        } else if (data == 2) {
                            return "<span class=''>{{ __('messages.corrective') }}</span>"
                        } else {
                            return "<span class=''>{{ __('messages.general') }}</span>"
                        }
                    }
                },
                {
                    data: 'workplace',
                    title: '{{ __('messages.workplace') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'start_date',
                    title: '{{ __('messages.start_date') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'start_time',
                    title: '{{ __('messages.start_hour') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'end_date',
                    title: '{{ __('messages.end_date') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'end_time',
                    title: '{{ __('messages.end_hour') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'effective_work_hour',
                    title: '{{ __('messages.effective_work_hours') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'operational_eq',
                    title: '{{ __('messages.operational_equipment') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'maintenance_company',
                    title: '{{ __('messages.maintenance_company') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'user',
                    title: '{{ __('messages.technician') }}',
                    render: function(data, type, row) {
                        return data ? data.name :
                            '<span class="text-danger">Not Assigned</span>';
                    }
                },
                {
                    data: 'performed_repair',
                    title: '{{ __('messages.performed_repair') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'spare_part',
                    title: '{{ __('messages.spare_part') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'last_required_repair',
                    title: '{{ __('messages.last_required_repair') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'required_repair',
                    title: '{{ __('messages.required_repair') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },

                {
                    data: 'observation',
                    title: '{{ __('messages.observations') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'reason',
                    title: '{{ __('messages.reason') }}',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'engine_hours',
                    title: '{{ __('messages.work_hours') }}',
                    render: function(data, type, row) {
                        return data;
                    }
                },
                // {
                //     data: 'maintenance_at',
                //     title: '{{ __('messages.maintenance_date') }}',
                //     render: function (data, type, row) {
                //         if (row.completed_at != null) {
                //             let date = row.completed_at != null ? row
                //                 .completed_at.split(' ')[0] : '';
                //             return date;
                //         } else if (row.maintenance_at) {
                //             let date = row.maintenance_at != null ? row
                //                 .maintenance_at.split(' ')[0] : '';

                //             return date;
                //         }
                //         return '-';
                //     }
                // },
                {
                    data: 'current_engine_hours',
                    title: '{{ __('messages.odometer') }}',
                    render: function(data, type, row) {
                        if (data != null) {
                            return data
                        }
                        return 0
                    }

                }, {
                    data: 'hours',
                    title: '{{ __('messages.parameter') }}',
                    render: function(data, type, row) {

                        // if(data.type == "")
                        if (row.status == 1) {
                            return "<span class='badge badge-success'>{{ __('messages.completed') }}</span>"
                        } else if (row.type == "Time" && row.preventive != 2) {
                            if (row.expiry_status == 'expired') {
                                return "<span class='badge badge-danger'>{{ __('messages.expire') }}</span>"
                            }
                            return "{{ __('messages.hrs_remaining') }}" +
                                ":<span class='badge badge-warning'>" + data +
                                "</span>"
                        } else {
                            return "-"
                        }
                    }

                }, {
                    data: 'description',
                    title: '{{ __('messages.description') }}',
                }, {
                    data: 'image',
                    title: '{{ __('messages.image') }}',
                    render: function(data) {
                        if (data == null) {
                            return '-'
                        }
                        var path = "{{ asset('/') }}" + data;
                        return "<img src='" + path + "' height='120' width='120'>";
                    }
                }, {
                    data: 'status',
                    title: '{{ __('messages.status') }}',
                    render: function(data, type, row) {

                        if (data == 1) {
                            return "<span class='badge badge-success'>{{ __('messages.completed') }}</span>"
                        } else if (row.expiry_status == 'expired') {
                            return "<span class='badge badge-danger'>{{ __('messages.expire') }}</span>"
                        } else {
                            return "<span class='badge badge-warning'>{{ __('messages.pending') }}</span>"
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
                                ' class="edit-maintenance btn btn-sm btn-clean btn-icon mr-2" title="{{ __('messages.edit_details') }}">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "></path>	                                        <rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"></rect>	                                    </g>	                                </svg>	                            </span></a>'
                            // console.log(row.blocked);
                            html += '&nbsp;<a href="javascript:;" maintenance_id=' + data +
                                ' class="delete-maintenance btn btn-sm btn-clean btn-icon" title={{ __('messages.delete') }}>	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"></path>	                                        <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"></path>	                                    </g>	                                </svg>	                            </span>	                        </a>'
                            html += '&nbsp;<a href="javascript:;" maintenance_id=' + data +
                                '  status=' + row.status +
                                ' class="edit-status btn btn-sm btn-clean btn-icon" title="{{ __('messages.update_status') }}">	                           <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Settings.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">        <rect opacity="0.200000003" x="0" y="0" width="24" height="24"/>        <path d="M4.5,7 L9.5,7 C10.3284271,7 11,7.67157288 11,8.5 C11,9.32842712 10.3284271,10 9.5,10 L4.5,10 C3.67157288,10 3,9.32842712 3,8.5 C3,7.67157288 3.67157288,7 4.5,7 Z M13.5,15 L18.5,15 C19.3284271,15 20,15.6715729 20,16.5 C20,17.3284271 19.3284271,18 18.5,18 L13.5,18 C12.6715729,18 12,17.3284271 12,16.5 C12,15.6715729 12.6715729,15 13.5,15 Z" fill="#000000" opacity="0.3"/>        <path d="M17,11 C15.3431458,11 14,9.65685425 14,8 C14,6.34314575 15.3431458,5 17,5 C18.6568542,5 20,6.34314575 20,8 C20,9.65685425 18.6568542,11 17,11 Z M6,19 C4.34314575,19 3,17.6568542 3,16 C3,14.3431458 4.34314575,13 6,13 C7.65685425,13 9,14.3431458 9,16 C9,17.6568542 7.65685425,19 6,19 Z" fill="#000000"/>    </g></svg><!--end::Svg Icon--></span>	                        </a'


                            html += '</div>'

                        }
                        return html;
                    }
                }
            ],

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

@include('admin.includes.sidebar')
@include('admin.includes.header')

<style>
    .multiselect-container.dropdown-menu {
        height: 450px;
        overflow-y: scroll;
    }
</style>
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Shifts</h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                {{-- <span class="text-muted font-weight-bold mr-4">#XRS-45670</span>
                <a href="#" class="btn btn-light-warning font-weight-bolder btn-sm">Add New</a> --}}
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
                            <a class="nav-link h-100 dropdown-toggle  " data-toggle="dropdown" href="#"
                                role="button" aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.users') }}
                            </a>
                            <span class="mx-2 text-muted"></span>

                            <div class="dropdown-menu">
                                <a class="dropdown-item " href="{{ url('admin/users') }}">
                                    {{ __('messages.user_managment') }}</a>
                                <a class="dropdown-item " href="{{ url('admin/operators') }}">
                                    {{ __('messages.operator') }}</a>
                                {{-- <a class="dropdown-item" href="{{ url('admin/operational/productivity') }}">{{__('messages.productivity')}}</a>
                                <a class="dropdown-item "
                                    href="{{ url('admin/operational/security') }}">{{ __('messages.security') }}</a> --}}
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white mx-2 bg-primary rounded-0" href="{{ url('admin/shifts') }}" role="button" aria-haspopup="true">
                                Shifts
                            </a>
                            <span class="mx-2 text-muted"></span>

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/companies') }}" role="button" aria-haspopup="true">
                                {!! __('messages.companies') !!}
                            </a>
                            <span class="mx-2 text-muted"></span>

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/warehouses') }}" role="button"
                                aria-haspopup="true">
                                {!! __('messages.warehouse') !!}
                            </a>
                            <span class="mx-2 text-muted"></span>

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/forklifts') }}" role="button" aria-haspopup="true">
                                {{ __('messages.forklifts') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/devices') }}" role="button" aria-haspopup="true">
                                {{ __('messages.devices') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/maintenance') }}" role="button"
                                aria-haspopup="true">
                                {{ __('messages.maintenance') }}
                            </a>
                            <span class="mx-2 text-muted"></span>

                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#"
                                role="button" aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.inspections') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
                            <div class="dropdown-menu">
                                <a class="dropdown-item " href="{{ url('/admin/inspections') }}">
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
                        <h3 class="card-label">Manage Shifts</h3>
                        {{-- <span class="d-block text-muted pt-2 font-size-sm">User management made easy</span></h3> --}}
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->

                        <button id="addUser" data-toggle="modal" data-target="#shiftAddModal"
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
                            </span>{{ __('messages.add') }}
                        </button>

                        <!--end::Button-->
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">
                    <!--begin: Datatable-->
                    <div class="row">

                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom card-stretch gutter-b"
                                style="background: #6b869b !important ">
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
                                        {{ $data['totalShifts'] }}</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                       Total Shifts
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!--end::Body-->
                        <!--end::Stats Widget 13-->
                    </div>
                    <table class="table table-separate table-head-custom table-checkable" id="shifts_datatable">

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
<div class="modal fade" id="shiftAddModal" tabindex="-1" role="dialog" aria-labelledby="shiftAddModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="shiftAddModalLabel">Add new shift</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" action="{{ url('admin/create/shift') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">

                        <div class="form-group">
                            <label>{{ __('messages.assign_company') }}:</label>
                            <select class="form-control " placeholder="ENtefsdg" name="company_id"
                                id="forklift_create">
                                {{-- <option value="" selected hidden>{{ __('messages.not_assigned') }}</option> --}}
                                @foreach ($data['companies'] as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Shift Name:</label>
                            <input type="text" name="name" class="form-control " value="{{ old('name') }}"
                                required />
                        </div>
                        <div class="form-group row">
                            <div class="col-md-6 pr-1">
                                <label for="hour1">Start Time</label>
                                <select id="hour1" name="start" class="form-control" required
                                    onchange="calculateHours()">
                                    {{-- <option value="" hidden selected>-- Select hour</option> --}}
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                    <option value="13">13</option>
                                    <option value="14">14</option>
                                    <option value="15">15</option>
                                    <option value="16">16</option>
                                    <option value="17">17</option>
                                    <option value="18">18</option>
                                    <option value="19">19</option>
                                    <option value="20">20</option>
                                    <option value="21">21</option>
                                    <option value="22">22</option>
                                    <option value="23">23</option>
                                </select>

                            </div>
                            <div class="col-md-6 pl-1">
                                <label for="hour2">End Time</label>
                                <select id="hour2" class="form-control" name="end" required
                                    onchange="calculateHours()">
                                    {{-- <option value="" hidden selected>-- Select hour</option> --}}
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                    <option value="13">13</option>
                                    <option value="14">14</option>
                                    <option value="15">15</option>
                                    <option value="16">16</option>
                                    <option value="17">17</option>
                                    <option value="18">18</option>
                                    <option value="19">19</option>
                                    <option value="20">20</option>
                                    <option value="21">21</option>
                                    <option value="22">22</option>
                                    <option value="23">23</option>
                                </select>
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="hours">Work Hours</label>
                            <input type="text" readonly class="form-control form-control-solid" name="hours"
                                id="result" />
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">{{ __('messages.submit') }}</button>
                        <button type="reset" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('messages.cancel') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="shiftEditModal" tabindex="-1" role="dialog" aria-labelledby="shiftEditModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="shiftEditModalLabel">Edit shift</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="editForm" action="{{ url('admin/update/shift') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">

                        <div class="form-group">
                            <label>{{ __('messages.assign_company') }}:</label>
                            <select class="form-control form-control-solid" id="company_id" name="company_id">
                                <option hidden value="">--{{ __('messages.assign_company') }}--</option>
                                @foreach ($data['companies'] as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Shift Name:</label>
                            <input type="text" name="name" id="name"
                                class="form-control form-control-solid" value="Loading..." required
                                placeholder="Loading..." />
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6 pr-1">
                                <label for="hour1edit">Start Time</label>
                                <select id="hour1edit" name="start" class="form-control" required
                                    onchange="calculateHoursEdit()">
                                    {{-- <option value="" hidden selected>-- Select hour</option> --}}
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                    <option value="13">13</option>
                                    <option value="14">14</option>
                                    <option value="15">15</option>
                                    <option value="16">16</option>
                                    <option value="17">17</option>
                                    <option value="18">18</option>
                                    <option value="19">19</option>
                                    <option value="20">20</option>
                                    <option value="21">21</option>
                                    <option value="22">22</option>
                                    <option value="23">23</option>
                                </select>

                            </div>
                            <div class="col-md-6 pl-1">
                                <label for="hour2edit">End Time</label>
                                <select id="hour2edit" class="form-control" name="end" required
                                    onchange="calculateHoursEdit()">
                                    {{-- <option value="" hidden selected>-- Select hour</option> --}}
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="12">12</option>
                                    <option value="13">13</option>
                                    <option value="14">14</option>
                                    <option value="15">15</option>
                                    <option value="16">16</option>
                                    <option value="17">17</option>
                                    <option value="18">18</option>
                                    <option value="19">19</option>
                                    <option value="20">20</option>
                                    <option value="21">21</option>
                                    <option value="22">22</option>
                                    <option value="23">23</option>
                                </select>
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="hours">Work Hours</label>
                            <input type="text" readonly class="form-control form-control-solid" name="hours"
                                id="hours" />
                        </div>

                    </div>
                    <div class="card-footer">
                        <input type="hidden" name="shift_id" id="shift_id" />
                        <button type="submit" class="btn btn-primary mr-2">{{ __('messages.submit') }}</button>
                        <button type="reset" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('messages.cancel') }}</button>
                    </div>
                </form>
            </div>
            {{-- <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary font-weight-bold">Save changes</button>
            </div> --}}
        </div>
    </div>
</div>

<div class="modal fade" id="shiftDeleteModal" tabindex="-1" role="dialog" aria-labelledby="shiftDeleteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="shiftDeleteModalLabel">Delete Shift</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this shift?</p>
            </div>
            <div class="modal-footer">
                <a id="deleteUrl" class="btn btn-primary font-weight-bold">{{ __('messages.yes') }}</a>
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">CLose</button>
            </div>
        </div>
    </div>
</div>
@include('admin.includes.footer')

<script src="{{ asset('/assets/plugins/custom/datatables/datatables.bundle.js?v=7.0.5') }}"></script>

<script>
    "use strict";



    function calculateHours() {
        document.getElementById("result").value = (parseInt(document.getElementById("hour2").value) - parseInt(document
            .getElementById("hour1").value) + 24) % 24;
    }
    function calculateHoursEdit() {
        document.getElementById("hours").value = (parseInt(document.getElementById("hour2edit").value) - parseInt(document
            .getElementById("hour1edit").value) + 24) % 24;
    }

    $("#users_main_menu").addClass("menu-item-active");

    $(document).on('click', '.edit-shift', function() {
        let shift = $(this).attr('shift_id');
        // $("input[type=checkbox]").removeAttr('checked')
        $.ajax({
            url: "{{ url('admin/get/shift') }}" + "/" + shift,
            method: "GET",
            beforeSend: function() {
                $("#shiftEditModal").modal('show');
            },
            success: function(data) {
                $("#shift_id").val(data.id)
                $("#name").val(data.name)
                $("#email").val(data.email)
                $("#company_id").val(data.company_id)
                $("#hour1edit").val(data.start)
                $("#hour2edit").val(data.end)
                $("#hours").val(data.hours)
             
            }
        });

    });
    $(document).on('click', '.delete-shift', function() {
        let shift = $(this).attr('shift_id');
        $("#deleteUrl").attr('href', "{{ url('admin/delete/shift') }}" + "/" + shift);
        $("#shiftDeleteModal").modal('show');
    });

    $(document).ready(function() {
        var table = $('#shifts_datatable').DataTable({
            paging: true,
            // pageLength : parseInt(vv),
            responsive: false,
            processing: false,
            serverSide: false,

            ajax: {
                url: "{{ url('admin/shifts') }}"
            },

            columns: [{
                "data": "id",
                "title": "#",
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            }, {
                data: 'name',
                title: '{{ __('messages.name') }}',
            }, {
                data: 'company',
                title: '{{ __('messages.companies') }}',
                render: function(data, type, row) {
                    if (data == null) {
                        return "<span class='text-danger'>Not Assigned</span>"
                    } else {
                        return data.name
                    }
                }

            },{
                data: 'hours',
                title: 'Hours'
            },{
                data: 'start',
                title: 'Start Hour'
            },{
                data: 'end',
                title: 'End Hours'
            },{
                data: "id",
                title: '{{ __('messages.action') }}',
                width: 150,
                render: function(data, type, row) {
                    let html = ''
                    html += '<div class="row">'
                    html += '<a href="javascript:;" shift_id=' + data +
                        ' class="edit-shift btn btn-sm btn-clean btn-icon mr-2" title="Edit details">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "></path>	                                        <rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"></rect>	                                    </g>	                                </svg>	                            </span>	                        </a>'
                    html += '&nbsp;<a href="javascript:;" shift_id=' + data +
                        ' class="delete-shift btn btn-sm btn-clean btn-icon" title="Delete">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"></path>	                                        <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"></path>	                                    </g>	                                </svg>	                            </span>	                        </a>'
                  
               
                    
                    html += '</div>'
                    return html;
                }
            }],

            "autoWidth": true,

            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            language: {
                "sInfo": "@lang('messages.showing_entries', ['from' => '_START_', 'to' => '_END_', 'total' => '_TOTAL_'])"
            },
            dom: 'Bfrtip',
            buttons: [
                // {
                //     extend: 'pdfHtml5',
                //     text: '{{ __('messages.export') }}',
                //     title: $('h3').text(),
                //     orientation: 'landscape',
                //     pageSize: 'LEGAL',
                //     exportOptions: {
                //         columns: ':visible:not(:nth-child(2)):not(:last-child):not(:first-child)'

                //     },
                //     customize: function(doc) {
                //         doc.content[1].table.widths = Array(doc.content[1].table.body[0]
                //             .length + 1).join('*').split('');
                //         doc.defaultStyle.alignment = 'center';
                //         doc.styles.tableHeader.alignment = 'center';

                //     },

                // },
                {
                    extend: 'print',
                    text: '{{ __('messages.print_pdf') }}',
                    title: $('h3').text(),
                    // pageSize: 'LEGAL',
                    exportOptions: {
                        columns: ':visible:not(:nth-child(2)):visible:not(:nth-child(13)):visible:not(:nth-child(14)):visible:not(:nth-child(15)):not(:last-child):not(:first-child)',
                    },
                }, {
                    extend: 'excel',
                    text: '{{ __('messages.Excel') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:nth-child(2)):visible:not(:nth-child(13)):visible:not(:nth-child(14)):visible:not(:nth-child(15)):not(:last-child):not(:first-child)',

                    }
                },
                {
                    extend: 'copy',
                    text: '{{ __('messages.Copy') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:nth-child(2)):visible:not(:nth-child(13)):visible:not(:nth-child(14)):visible:not(:nth-child(15)):not(:last-child):not(:first-child)',

                    }
                }

            ],

        });
    });
</script>

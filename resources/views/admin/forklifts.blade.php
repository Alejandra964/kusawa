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
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">{{ __('messages.forklifts') }}</h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>

                <!--end::Actions-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Subheader-->
    <div class="sec-header mb-5" style="display:none;">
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
                                <a class="dropdown-item " href="{{ url('admin/users') }}">
                                    {{ __('messages.user_managment') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/operators') }}">
                                    {{ __('messages.operator') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/maintenance/technician') }}">
                                    {{ __('messages.maintenance_technician') }}</a>
                                {{-- <a class="dropdown-item"
                                    href="{{ url('admin/operational/productivity') }}">{{__('messages.productivity')}}</a>
                                <a class="dropdown-item " href="{{ url('admin/operational/security') }}">{{
                                    __('messages.security') }}</a> --}}
                            </div>
                        </li>
                        <li class="nav-item  ">
                            <a class="nav-link" href="{{ url('admin/shifts') }}" role="button" aria-haspopup="true">
                                {{ __('messages.shifts') }}
                            </a>
                            {{-- <span class="mx-2 text-muted"></span> --}}

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/companies') }}" role="button" aria-haspopup="true">
                                {!! __('messages.companies') !!}
                            </a>
                            {{-- <span class="mx-2 text-muted"></span> --}}
                        </li>
                        {{-- text-white mx-2 bg-primary rounded-0 --}}
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/warehouses') }}" role="button" aria-haspopup="true">
                                {!! __('messages.warehouse') !!}
                            </a>

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link text-white mx-2 bg-primary rounded-0" href="{{ url('admin/forklifts') }}"
                                role="button" aria-haspopup="true">
                                {{ __('messages.forklifts') }}
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/devices') }}" role="button" aria-haspopup="true">
                                {{ __('messages.devices') }}
                            </a>
                            {{-- <span class="mx-2 text-muted"></span> --}}
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/maintenance') }}" role="button"
                                aria-haspopup="true">
                                {{ __('messages.maintenance') }}
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.inspections') }}
                            </a>
                            <div class="dropdown-menu">
                                <!-- Routine Inspections with Popover -->
                                <!-- <a class="dropdown-item" href="#" id="routinePopover" data-toggle="popover"
                                    data-html="true" 
                                    data-content="
                                       <a class='text-center text-dark my-2' href='{{ url('admin/inspections/fuel') }}'>{{ __('messages.type') }} 1</a><br>
                                       <a class='text-center text-dark my-2' href='{{ url('admin/inspections/electric') }}'>{{ __('messages.type') }} 2</a>
                                   ">
                                    {{ __('messages.routine_inspections') }}
                                </a> -->
                                <!-- Custom Inspections -->
                                <a class="dropdown-item" href="{{ url('admin/inspections/groups') }}">
                                    Inspection Groups
                                </a>
                                <a class="dropdown-item" href="{{ url('admin/custom/inspections') }}">
                                    {{ __('messages.custom_inspections') }}
                                </a>
                            </div>
                        </li>
                        <!-- <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle active " data-toggle="dropdown" href="#"
                                role="button" aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.scoring') }}
                            </a>

                            <div class="dropdown-menu">
                                <a class="dropdown-item  " href="{{ url('admin/weights') }}">
                                    {{ __('messages.weights') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/limits') }}">
                                    {{ __('messages.limits') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/parameters') }}">
                                    {{ __('messages.parameters') }}</a>
                            </div>
                        </li>
                        <li class="nav-item  ">
                            <a class="nav-link" href="{{ url('admin/post/query') }}" role="button" aria-haspopup="true">
                                {{ __('messages.post_query') }}
                            </a>
                        </li> -->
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

                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <div class="card-title">
                        <h3 class="card-label">{{ __('messages.all_forklift') }}
                    </div>

                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">
                    {{-- <div id="leaflet" style="height:500px; margin-bottom:30px;"> </div> --}}
                    <div id="map" style="height:500px;"> </div>
                </div>
                <!--end::Body-->
            </div>
            <br>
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
                        <h3 class="card-label">{{ __('messages.forklifts') }}
                            {{-- <span class="d-block text-muted pt-2 font-size-sm">Forklifts made easy</span> --}}
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->

                        <button id="print_qr" class="btn btn-primary font-weight-bolder">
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
                            </span>{{ __('messages.print_selected_qr') }}
                        </button>
                        &nbsp;&nbsp;&nbsp;
                        <button data-toggle="modal" data-target="#forkliftAddModal"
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
                            </span>{{ __('messages.add_forklift') }}
                        </button>

                        <!--end::Button-->
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable" id="forklift_datatable">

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
<div class="modal fade" id="forkliftAddModal" tabindex="-1" role="dialog" aria-labelledby="forkliftAddModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="forkliftAddModalLabel">{{ __('messages.add_forklift') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" action="{{ url('admin/create/forklift') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>{{ __('messages.make') }}:</label>
                            <input type="text" name="make" class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.model') }}:</label>
                            <input type="text" name="model" class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>Serie:</label>
                            <input type="Text" name="serie" class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.type') }}:</label>
                            <select name="electric" class="form-control form-control-solid">
                                <option value="0">Type 1</option>
                                <option value="1" selected>Type 2</option>
                                {{-- <option value="2">{{ __('messages.diesel') }}</option>
                                <option value="3">{{ __('messages.CNG') }}</option> --}}
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.Registration_date_forklift') }}:</label>
                            <input type="date" name="reg_date" class="form-control form-control-solid" required />
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.registration') }}#:</label>
                            <input type="Text" name="reg_no" class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>B-SISA:</label>
                            <input type="Text" name="b_sisa" class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>DUI (Declaración Única de Importación):</label>
                            <input type="Text" name="dui" class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>FRM (Formulario de Registro de Maquinaria):</label>
                            <input type="Text" name="frm" class="form-control form-control-solid" required />
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_company') }}:</label>
                            <select class="form-control form-control-solid" name="company_id" id="forklift_create">
                                <option value="" selected>{{ __('messages.not_assigned') }}</option>
                                @foreach ($companies as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_warehouse') }}:</label>
                            <select class="form-control form-control-solid" name="warehouse_id" id="warhouse_create">
                                <option value="">{{ __('messages.select_company_first') }}</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_device') }}:</label>

                            <select class="form-control form-control-solid" name="device_id">
                                <option value="">{{ __('messages.not_assigned') }}</option>
                                @foreach ($devices as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_driver') }}:</label>

                            <select class="form-control form-control-solid" id="operator_id_create" multiple
                                name="operator_id[]">
                                <option value="" disabled>-- {{ __('messages.select_company_first') }} ---
                                </option>
                                {{-- @foreach ($drivers as $key => $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach --}}
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{!! __('messages.select_status_asset') !!}:</label>

                            <select class="form-control form-control-solid" name="asset_status">
                                <option value="0">{{ __('messages.owned') }}</option>
                                <option value="1">{{ __('messages.rented') }}</option>
                            </select>
                        </div>

                        <div class="form-group row">
                            <label
                                class="col-xl-3 col-lg-3 col-form-label">{!! __('messages.gas_certificate') !!}</label>
                            <div class="form-group row">
                                {{-- <input class="form-control" type="file" style="height: auto;"
                                    name="gas_certificate"> --}}
                                <label class="custom-file-upload"
                                    style="border: 1px solid #ccc; padding: 6px 12px; cursor: pointer;    margin-left: 55px;">
                                    <input class="form-control" type="file" name="gas_certificate"
                                        style="display: none;"
                                        onchange="updateFileName(this, 'gas-certificate-create');">
                                    <span id="file-name-gas-certificate-create"
                                        style="display: inline-block;">{{ __('messages.no_file_chosen') }}</span>
                                    <span style="display: none;">{{ __('messages.choose_file') }}</span>
                                </label>

                            </div>
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.date_of_issue') }}:</label>
                            <input type="date" name="gas_issue" id="gas_issue_create"
                                class="form-control form-control-solid"
                                value="{{ old('gas_issue') ? old('gas_issue') : now()->format('Y-m-d') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.expiry') }}</label>
                            <input type="date" name="gas_expiry" readonly id="gas_expiry_create"
                                class="form-control form-control-solid" />
                        </div>
                        <div class="form-group row">
                            <label
                                class="col-xl-3 col-lg-3 col-form-label">{!! __('messages.ability_certificate') !!}</label>
                            <div class="form-group row">
                                {{-- <input class="form-control" type="file" style="height: auto;"
                                    name="ability_certificate"> --}}
                                <label class="custom-file-upload"
                                    style="border: 1px solid #ccc; padding: 6px 12px; cursor: pointer;">
                                    <input class="form-control" type="file" name="ability_certificate"
                                        style="display: none;"
                                        onchange="updateFileName(this, 'ability-certificate-create');">
                                    <span id="file-name-ability-certificate-create"
                                        style="display: inline-block;">{{ __('messages.no_file_chosen') }}</span>
                                    <span style="display: none;">{{ __('messages.choose_file') }}</span>
                                </label>


                            </div>
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.date_of_issue') }}:</label>
                            <input type="date" name="ability_issue" id="ability_issue_create"
                                class="form-control form-control-solid"
                                value="{{ old('ability_issue') ? old('ability_issue') : now()->format('Y-m-d') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.expiry') }}</label>
                            <input type="date" name="ability_expiry" readonly id="ability_expiry_create"
                                class="form-control form-control-solid" />
                        </div>
                        {{-- <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 col-form-label">{!! __('messages.equipment_certificate')
                                !!}</label>
                            <div class="form-group row">
                                <label class="custom-file-upload"
                                    style="border: 1px solid #ccc; padding: 6px 12px; cursor: pointer;">
                                    <input class="form-control" type="file" name="equipment_certificate"
                                        style="display: none;" onchange="updateFileName(this, 'equipment-create');">
                                    <span id="file-name-equipment-create" style="display: inline-block;">{{
                                        __('messages.no_file_chosen') }}</span>
                                    <span style="display: none;">{{ __('messages.choose_file') }}</span>
                                </label>

                            </div>
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.expiry') }}</label>
                            <input type="date" name="equipment_expiry" readonly id="equipment_expiry_create"
                                class="form-control form-control-solid" />
                        </div> --}}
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
<div class="modal fade" id="forkliftEditModal" tabindex="-1" role="dialog" aria-labelledby="forkliftEditModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="forkliftEditModalLabel">{{ __('messages.edit_forklift') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="editForm" action="{{ url('admin/update/forklift') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="hidden_id" id="hidden_forklift_id" />
                    <div class="card-body">
                        <div class="form-group">
                            <label>{{ __('messages.make') }}</label>
                            <input type="text" name="make" id="make" class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.model') }}</label>
                            <input type="model" name="model" id="model" class="form-control form-control-solid"
                                required />
                        </div>
                        <div class="form-group">
                            <label>Serie:</label>
                            <input type="Text" name="serie" id="serie" class="form-control form-control-solid"
                                required />
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.type') }}:</label>
                            <select name="electric" id="forklift_type" class="form-control form-control-solid">
                                <option value="0">Type 1</option>
                                <option value="1" selected>Type 2</option>
                                {{-- <option value="2">{{ __('messages.diesel') }}</option>
                                <option value="3">{{ __('messages.CNG') }}</option> --}}
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.registration_date') }}</label>
                            <input type="date" name="reg_date" id="reg_date" class="form-control form-control-solid"
                                required />
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.registration') }}#</label>
                            <input type="Text" name="reg_no" id="reg_no" class="form-control form-control-solid"
                                required />
                        </div>
                        <div class="form-group">
                            <label>B-SISA:</label>
                            <input type="Text" name="b_sisa" id="b_sisa" class="form-control form-control-solid"
                                required />
                        </div>
                        <div class="form-group">
                            <label>DUI (Declaración Única de Importación):</label>
                            <input type="Text" name="dui" id="dui" class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>FRM (Formulario de Registro de Maquinaria):</label>
                            <input type="Text" name="frm" id="frm" class="form-control form-control-solid" required />
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_company') }}:</label>
                            <select class="form-control form-control-solid" name="company_id" id="company_id">
                                <option value="">{{ __('messages.not_assigned') }}</option>
                                @foreach ($companies as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_warehouse') }}:</label>
                            <select class="form-control form-control-solid" name="warehouse_id" id="ware_house_id">
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_device') }}:</label>

                            <select class="form-control form-control-solid" id="device_id" name="device_id">
                                <option value="">{{ __('messages.not_assigned') }}</option>
                                @foreach ($devices as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.operator') }}:</label>
                            <select class="form-control form-control-solid" id="operator_id" name="operator_id[]"
                                multiple>
                                <option value="" disabled>{{ __('messages.not_assigned') }}</option>
                                {{-- @foreach ($drivers as $key => $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach --}}
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{!! __('messages.select_status_asset') !!}:</label>

                            <select class="form-control form-control-solid" name="asset_status" id="asset_status">
                                <option value="0">{{ __('messages.owned') }}</option>
                                <option value="1">{{ __('messages.rented') }}</option>
                            </select>
                        </div>

                        <div class="form-group row">
                            <label
                                class="col-xl-3 col-lg-3 col-form-label">{!! __('messages.gas_certificate') !!}</label>
                            {{-- <input class="form-control" type="file" name="gas_certificate"> --}}
                            <label class="custom-file-upload"
                                style="border: 1px solid #ccc; padding: 6px 12px; cursor: pointer;    margin-left: 50px;">
                                <input class="form-control" type="file" name="gas_certificate" style="display: none;"
                                    onchange="updateFileName(this, 'gas-certificate');">
                                <span id="file-name-gas-certificate"
                                    style="display: inline-block;">{{ __('messages.no_file_chosen') }}</span>
                                <span style="display: none;">{{ __('messages.choose_file') }}</span>
                            </label>


                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.date_of_issue') }}:</label>
                            <input type="date" name="gas_issue" id="gas_issue" required
                                class="form-control form-control-solid"
                                value="{{ old('gas_issue') ? old('gas_issue') : now()->format('Y-m-d') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.expiry') }}:</label>
                            <input type="date" name="gas_expiry" id="gas_expiry" readonly
                                class="form-control form-control-solid" />
                        </div>
                        <div class="form-group row">
                            <label
                                class="col-xl-3 col-lg-3 col-form-label">{!! __('messages.ability_certificate') !!}</label>
                            {{-- <input class="form-control" type="file" name="ability_certificate"> --}}
                            <label class="custom-file-upload"
                                style="border: 1px solid #ccc; padding: 6px 12px; cursor: pointer;">
                                <input class="form-control" type="file" name="ability_certificate"
                                    style="display: none;" onchange="updateFileName(this, 'ability-certificate');">
                                <span id="file-name-ability-certificate"
                                    style="display: inline-block;">{{ __('messages.no_file_chosen') }}</span>
                                <span style="display: none;">{{ __('messages.choose_file') }}</span>
                            </label>

                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.date_of_issue') }}:</label>
                            <input type="date" name="ability_issue" required id="ability_issue"
                                class="form-control form-control-solid" value="{{ old('ability_issue') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.expiry') }}:</label>
                            <input type="date" name="ability_expiry" id="ability_expiry" readonly required
                                class="form-control form-control-solid" />
                        </div>
                        {{-- <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 col-form-label">{!! __('messages.equipment_certificate')
                                !!}</label>
                            <label class="custom-file-upload"
                                style="border: 1px solid #ccc; padding: 6px 12px; cursor: pointer;">
                                <input class="form-control" type="file" name="equipment_certificate"
                                    style="display: none;" onchange="updateFileName(this, 'equipment');">
                                <span id="file-name-equipment" style="display: inline-block;">{{
                                    __('messages.no_file_chosen') }}</span>
                                <span style="display: none;">{{ __('messages.choose_file') }}</span>
                            </label>


                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.expiry') }}:</label>
                            <input type="date" name="equipment_expiry" id="equipment_expiry" readonly
                                class="form-control form-control-solid" />
                        </div> --}}
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">{{ __('messages.update') }}</button>
                        <button type="reset" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('messages.cancel') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="forkliftDeleteModal" tabindex="-1" role="dialog" aria-labelledby="forkliftDeleteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="forkliftDeleteModalLabel">{{ __('messages.del_forklift') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>{{ __('messages.sure_del_forklift') }} </p>
            </div>
            <div class="modal-footer">
                <a id="deleteUrl" class="btn btn-primary font-weight-bold">{{ __('messages.yes') }}</a>
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">{{ __('messages.close') }}</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="forkliftStatusModal" tabindex="-1" role="dialog" aria-labelledby="forkliftStatusModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="forkliftStatusModalLabel">{{ __('messages.change_status') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <form action="{{ url('admin/update/forklift/status') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label> {{ __('messages.status') }}:</label>
                        <select class="form-control form-control-solid" id="status" required name="status">
                            {{-- <option value="0">Cancelled</option> --}}
                            <option selected value="Available">{{ __('messages.available') }} </option>
                            <option value="Maintenance">{{ __('messages.status_maintenance') }}</option>
                            <option value="Transit">{{ __('messages.transit') }}</option>
                            {{-- <option value="Overdue">{{ __("messages.overdue") }}</option> --}}
                            {{-- <option value="Deposit">{{ __("messages.deposit") }}</option> --}}
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" id="forkliftId" name="forklift_id" />
                    <input type="submit" class="btn btn-primary font-weight-bold" value="{{ __('messages.submit') }}" />
                    <button type="button" class="btn btn-light-primary font-weight-bold"
                        data-dismiss="modal">{{ __('messages.cancel') }}</button>
                </div>
            </form>

        </div>
    </div>
</div>


<!--end::Content-->
@include('admin.includes.footer')

<script src="{{ asset('/assets/plugins/custom/datatables/datatables.bundle.js?v=7.0.5') }}"></script>
{{--
<script src="{{ asset('/assets/js/pages/crud/datatables/basic/paginations.js?v=7.0.5') }}"></script> --}}

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.8.0/dist/leaflet.css"
    integrity="sha512-hoalWLoI8r4UszCkZ5kL8vayOGVae1oxXe/2A4AO6J9+580uKHDO3JdHb7NzwwzK5xr/Fs0W40kiNHxM9vyTtQ=="
    crossorigin="" />
<script src="https://unpkg.com/leaflet@1.8.0/dist/leaflet.js"
    integrity="sha512-BB3hKbKWOc9Ez/TAwyWxNXeoV9c1v6FIeYiBieIWkpLjauysF18NzgR1MBNBXf8/KABdlkX68nAhlwcDFLGPCQ=="
    crossorigin=""></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.1/MarkerCluster.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.1/leaflet.markercluster.js"></script>



<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.16/css/bootstrap-multiselect.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.16/js/bootstrap-multiselect.min.js">
</script>

<!-- Include flatpickr library CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- Include flatpickr library JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    "use strict";

    flatpickr('#gas_expiry', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd/m/Y',

        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#ability_expiry', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd/m/Y',

        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#gas_issue', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd/m/Y',

        // Add any additional configuration options for flatpickr as needed
    });
    flatpickr('#gas_issue_create', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd/m/Y',

        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#gas_expiry_create', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd/m/Y',

        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#ability_expiry_create', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd/m/Y',

        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#ability_issue_create', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd/m/Y',

        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#ability_issue', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd/m/Y',

        // Add any additional configuration options for flatpickr as needed
    });

    function updateFileName(input, identifier) {
        const fileNameSpan = document.getElementById('file-name-' + identifier);

        if (input.files.length > 0) {
            fileNameSpan.textContent = input.files[0].name;
        } else {
            fileNameSpan.textContent = '{{ __('messages.no_file_chosen') }}';
        }
    }


    var leaflet = L.map('map', {
        center: [-16.887074, -64.709964],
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

    setInterval(function () {
        allPositions();
    }, 5000);
    var markers = [];
    var fitbounds = true;
    allPositions()
    var caricon = "{{ asset('/assets/media/icons/forklift.png') }}";

    function allPositions() {
        $.ajax({
            url: "{{ url('/admin/forklifts/positions') }}",
            method: "GET",
            data: "json",
            success: function (data) {
                var leafletDriverIcon = L.divIcon({
                    html: `<span class="svg-icon svg-icon-danger svg-icon-3x"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="24" width="24" height="0"/><path d="M5,10.5 C5,6 8,3 12.5,3 C17,3 20,6.75 20,10.5 C20,12.8325623 17.8236613,16.03566 13.470984,20.1092932 C12.9154018,20.6292577 12.0585054,20.6508331 11.4774555,20.1594925 C7.15915182,16.5078313 5,13.2880005 5,10.5 Z M12.5,12 C13.8807119,12 15,10.8807119 15,9.5 C15,8.11928813 13.8807119,7 12.5,7 C11.1192881,7 10,8.11928813 10,9.5 C10,10.8807119 11.1192881,12 12.5,12 Z" fill="#F64E60" fill-rule="nonzero"/></g></svg></span>`,
                    // icon: caricon,
                    bgPos: [10, 10],
                    iconAnchor: [20, 37],
                    popupAnchor: [0, -37],
                    className: 'leaflet-marker'
                });
                var i = 0;
                var markerCoords = [];
                var bounds = L.latLngBounds();
                Object.entries(data).forEach(([key, data]) => {
                    var coordinates = [data.latitude, data.longitude];
                    markerCoords.push(coordinates);

                    data.speed = (data.speed * 1.85).toFixed(2) + " kph"

                    // set custom SVG icon marker
                    // Check if a marker already exists for this data
                    if (data.company != "Not Assigned") {
                        data.company = data.company.name
                    }
                    // console.log(data);
                    if (markers[i]) {

                        markers[i].setLatLng(coordinates);
                        $("#driver_marker" + data.id).html("<b>Company:</b> " + data.company +
                            "<br>" +
                            "<b>Make:</b> " + data.make + "<br>" +
                            "<b>Model:</b> " + data.model + "<br>" +
                            "<b>Reg. #:</b> " + data.reg_no + "<br>" +
                            "<b>Reg. date:</b> " + data.reg_date + "<br>" +
                            "<b>Speed:</b> " + data.speed + "<br>" +
                            "<b>Last Update:</b> " + data.time)
                    } else {
                        // Create a new marker
                        const marker = L.marker(coordinates, {
                            icon: leafletDriverIcon
                        }).addTo(leaflet);
                        marker.bindPopup(`<div id="driver_marker${data.id}"><b>Company:</b> ${data.company}<br>
                        <b>Make:</b> ${data.make}<br>
                        <b>Model:</b> ${data.model}<br>
                        <b>Reg. #:</b>  ${data.reg_no} <br>
                        <b>Reg. date:</b> ${data.reg_date}<br>
                        <b>Speed:</b> ${data.speed}<br>
                        <b>Last Update:</b> ${data.time} </div>`);

                        // Store a reference to the marker so we can update it later
                        markers[i] = marker;
                    }

                    // if (markerCoords.length > 0) {
                    //     leaflet.fitBounds(markerCoords);
                    // }
                    bounds.extend(coordinates);
                    i++
                });


                if (fitbounds) {
                    leaflet.fitBounds(bounds);
                    fitbounds = false
                }

            }
        });


    }

    $("#users_main_menu").addClass("menu-item-open");
    $("#forklifts_menu").addClass("menu-item-active");

    $('#forklift_create').on('change', function () {
        var value = this.value;
        $.ajax({
            url: "{{ url('admin/get/company/warehouses') }}" + "/" + value,
            method: "GET",
            success: function (response) {
                var options = '';
                if (response.length == 0) {
                    options += '<option> No Warehouse Available </option>';
                } else {
                    options += '<option>---Select Warehouse---</option>';
                }
                for (var j = 0, len = response.length; j < len; ++j) {
                    options += '<option value="' + response[j]['id'] + '">' + response[j]['name'] +
                        '</option>';
                }

                $("#warhouse_create").html(options);
            }
        });




        $.ajax({
            url: "{{ url('admin/get/company/operators') }}" + "/" + value,
            method: "GET",
            success: function (response) {
                var options = '';
                if (response.length == 0) {
                    options += '<option disabled> No Operator Available </option>';
                } else {
                    options += '<option disabled>---Select Operator---</option>';
                }
                for (var j = 0, len = response.length; j < len; ++j) {
                    options += '<option value="' + response[j]['id'] + '">' + response[j]['name'] +
                        '</option>';
                }

                $("#operator_id_create").html(options);

                $('#operator_id_create').multiselect('rebuild');

            }
        });


    });

    $(document).on('click', '.edit-status', function () {
        let id = $(this).attr('forklift_id')
        let status = $(this).attr('status')
        $("#forkliftId").val(id)
        $("#status").val(status)
        $("#forkliftStatusModal").modal('show');
    });

    $('#company_id').on('change', function () {
        var value = this.value;
        $.ajax({
            url: "{{ url('admin/get/company/warehouses') }}" + "/" + value,
            method: "GET",
            success: function (response) {
                var options = '';
                if (response.length == 0) {
                    options += '<option value=""> No Warehouse Available </option>';
                } else {
                    options += '<option value="">---Select Warehouse---</option>';
                }
                for (var j = 0, len = response.length; j < len; ++j) {
                    options += '<option value="' + response[j]['id'] + '">' + response[j]['name'] +
                        '</option>';
                }

                $("#ware_house_id").html(options);
            }
        });


        $.ajax({
            url: "{{ url('admin/get/company/operators') }}" + "/" + value,
            method: "GET",
            success: function (response) {
                var options = '';
                if (response.length == 0) {
                    options += '<option disabled> No Operator Available </option>';
                } else {
                    options += '<option disabled>---Select Operator---</option>';
                }
                for (var j = 0, len = response.length; j < len; ++j) {
                    options += '<option value="' + response[j]['id'] + '">' + response[j]['name'] +
                        '</option>';
                }

                $("#operator_id").html(options);

                $('#operator_id').multiselect('rebuild');

            }
        });


    });


    $(document).on('click', '.edit-forklift', function () {
        let user = $(this).attr('forklift_id');
        // $("input[type=checkbox]").removeAttr('checked')

        $.ajax({
            url: "{{ url('admin/get/forklift') }}" + "/" + user,
            method: "GET",
            beforeSend: function () {
                $("#forkliftEditModal").modal('show');
            },
            success: function (data) {

                $("#hidden_forklift_id").val(data['forklift'].id);
                var options = '';
                if (data['warehouses'].length == 0) {
                    options += '<option value=""> No Warehouse Available </option>';
                } else {
                    options += '<option value="">---Select Warehouse---</option>';
                }
                for (var j = 0, len = data['warehouses'].length; j < len; ++j) {
                    options += '<option value="' + data['warehouses'][j]['id'] + '">' +
                        data['warehouses'][j]['name'] +
                        '</option>';
                }

                $("#ware_house_id").html(options);

                $("#ware_house_id").val(data['forklift'].warehouse_id)

                $("#make").val(data['forklift'].make)
                $("#model").val(data['forklift'].model)
                $("#forklift_type").val(data['forklift'].electric)
                $("#city").val(data['forklift'].city)
                $("#serie").val(data['forklift'].serie)
                $("#b_sisa").val(data['forklift'].b_sisa)
                $("#dui").val(data['forklift'].dui)
                $("#frm").val(data['forklift'].frm)

                if (data['device'] != null) {
                    $('#device_id').append('<option value="' + data['device'].id +
                        '" selected="selected">' + data['device'].name + '</option>');
                }
                // console.log("HELLO");


                $("#device_id").val(data['forklift'].device_id)
                $("#company_id").val(data['forklift'].company_id)

                options = '';


                if (data['availableOperators'].length == 0 && data['operator'] == undefined) {
                    options += '<option value=""> No Operator Available </option>';
                } else {
                    options += '<option value=""> ---Select Operator--- </option>';
                }
                for (var j = 0, len = data['availableOperators'].length; j < len; ++j) {
                    options += '<option value="' + data['availableOperators'][j]['id'] + '">' +
                        data['availableOperators'][j]['name'] +
                        '</option>';
                }
                console.log(options)
                for (var j = 0, len = data['operator'].length; j < len; ++j) {
                    options += '<option value="' + data['operator'][j]['id'] + '">' +
                        data['operator'][j]['name'] +
                        '</option>';
                }
                console.log(options)


                $("#operator_id").html(options);
                $('#operator_id').multiselect('rebuild');



                var selectedIdsArray = [];
                if (data['forklift'].operator_id != null)
                    selectedIdsArray = data['forklift'].operator_id.split(",");

                // console.log(selectedIdsArray);
                var selectElement = document.getElementById('operator_id');
                var selectOptions = selectElement.options;

                for (let i = 0; i < selectOptions.length; i++) {
                    var option_get = selectOptions[i];
                    // console.log(option_get.value);
                    if (selectedIdsArray.includes(option_get.value)) {
                        var inputElement = $("input[type='checkbox'][value='" + option_get.value +
                            "']").filter(":input");
                        inputElement.prop("checked", true);
                        inputElement.closest(".dropdown-item").addClass("active");
                        option_get.selected = true;
                    } else {
                        var inputElement = $("input[type='checkbox'][value='" + option_get.value +
                            "']").filter(":input");
                        inputElement.prop("checked", false);
                        inputElement.closest(".dropdown-item").removeClass("active");
                        option_get.selected = false;
                        // }
                    }
                }

                // $("#operator_id").val(data['forklift'].operator_id)
                $("#reg_no").val(data['forklift'].reg_no)
                $("#asset_status").val(data['forklift'].rented)

                $("#reg_date").val(data['forklift'].reg_date.split(' ')[0])

                if (data.forklift.gas_certificate_expiry != null) {
                    let time = data.forklift.gas_certificate_expiry.split(' ')[0]
                    $("#gas_expiry").val(time)
                    console.log(time);

                }
                if (data.forklift.ability_certificate_expiry != null) {
                    let time = data.forklift.ability_certificate_expiry.split(' ')[0]
                    $("#ability_expiry").val(time)
                    console.log(time);

                }
                if (data.forklift.gas_certificate_renew != null) {
                    let time = data.forklift.gas_certificate_renew.split(' ')[0]
                    $("#gas_issue").val(time)
                    console.log(time);

                }
                if (data.forklift.ability_certificate_renew != null) {
                    let time = data.forklift.ability_certificate_renew.split(' ')[0]
                    $("#ability_issue").val(time)
                    console.log(time);

                }

                // $(".gas_certificate").css('background-image', 'url(' + '/assets/media/forklift-document-images' +
                //     '/' + data.forklift.gas_certificate + ')');
                // $(".ability_certificate").css('background-image', 'url(' + '/assets/media/forklift-document-images' +
                //     '/' + data.forklift.ability_certificate + ')');
                // $(".equipment_certificate").css('background-image', 'url(' + '/assets/media/forklift-document-images' +
                //     '/' + data.forklift.equipment_certificate + ')');
            }
        });

    });

    
    $(document).on('change', '.switch', function() {
        let toggleSwitch = $(this); 
        var id = toggleSwitch.attr('forklift_id');
        var checkbox = toggleSwitch.find('[class*="forklift-status"]');


        if (toggleSwitch.find('[class*="forklift-status"]').is(':checked')) {
            toggleSwitch.addClass('switch-danger')
            toggleSwitch.attr('title', 'Disabled')

        } else {
            console.log("Remove")
            toggleSwitch.removeClass('switch-danger')
            toggleSwitch.attr('title', 'Enabled')
        }
        $.ajax({
            type: "put",
            data: {
                _token: '{{ csrf_token() }}'
            },
            url: "{{ url('admin/forklift-status') }}" + "/" + id,
            success: function(response) {
                if (response == "Device") {
                    checkbox.prop('checked', false);
                    toggleSwitch.removeClass('switch-danger')
                    toggleSwitch.attr('title', 'Enabled')
                    toastr.error("Device not found")
                } else if (response == "Error") {
                    checkbox.prop('checked', false);
                    toggleSwitch.removeClass('switch-danger')
                    toggleSwitch.attr('title', 'Enabled')
                    toastr.error("Something went wrong")
                } else {
                    toastr.success(response)
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    });

    $(document).ready(function () {

        $('#operator_id_create').multiselect({
            buttonWidth: '100%', // Minimum width
            // enableFiltering: true, // Enable search
            filterPlaceholder: '{{ __('messages.search') }}...', // Search placeholder
            nonSelectedText: '{{ __('messages.select_an_operator') }}', // Default text
            allSelectedText: '{{ __('messages.all_operators_selected') }}', // Text when all options are selected
            includeSelectAllOption: true, // Show Select All option
            selectAllText: '{{ __('messages.select_all') }}', // Select All text
            enableCaseInsensitiveFiltering: true, // Enable case insensitive search
            templates: { // Add search icon to the search box
                filter: '<li class="multiselect-item filter"><div class="input-group"><input class="form-control multiselect-search" type="text"></div></li>',
            }
        });

        $('#operator_id').multiselect({
            buttonWidth: '100%', // Minimum width
            // enableFiltering: true, // Enable search
            filterPlaceholder: '{{ __('messages.search') }}...', // Search placeholder
            nonSelectedText: '{{ __('messages.select_an_operator') }}', // Default text
            allSelectedText: '{{ __('messages.all_operators_selected') }}', // Text when all options are selected
            includeSelectAllOption: true, // Show Select All option
            selectAllText: '{{ __('messages.select_all') }}...', // Select All text
            enableCaseInsensitiveFiltering: true, // Enable case insensitive search
            templates: { // Add search icon to the search box
                filter: '<li class="multiselect-item filter"><div class="input-group"><input class="form-control multiselect-search" type="text"></div></li>',
            }
        });
        var table = $('#forklift_datatable').DataTable({
            paging: true,
            // pageLength : parseInt(vv),
            responsive: false,
            processing: false,
            serverSide: false,
            scrollX: true,
            scrollY: '500px',
            scrollCollapse: true,
            scrollX: true,
            fixedHeader: true,
            ajax: {
                url: "{{ url('/admin/forklifts') }}"
            },

            columns: [
                {
                    "data": "id",
                    "title": "#",
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    "data": "id",
                    render: function (data, type, row, meta) {
                        return '<input type="checkbox" name="qr_checkbox" value="' + data + '" />';
                    }
                },
                {
                    data: 'qr_code',
                    title: '{{ __('messages.registration') }}',
                    render: function (data, type, row) {
                        return data;
                    }
                },

                {
                    data: 'reg_no',
                    title: '{{ __('messages.equipment') }} ID',
                    render: function (data, type, row) {
                        return data;
                    }
                },
                {
                    data: 'company_id',
                    title: '{{ __('messages.companies') }}',
                    render: function (data, type, row) {
                        if (row.company == null) {
                            return "<span class=''>Not&nbsp;Assigned</span>"
                        } else {
                            return row.company.name.replace(/ /g, '\u00A0');
                        }
                    }
                }, {
                    data: 'warehouse_id',
                    title: '{!! __('messages.warehouse') !!}',
                    render: function (data, type, row) {
                        if (row.warehouse == null) {
                            return "<span class=''>Not&nbsp;Assigned</span>"
                        } else {
                            return row.warehouse.name.replace(/ /g, '\u00A0');
                        }
                    }
                }, {
                    data: 'make',
                    title: '{{ __('messages.make') }}',
                    render: function (data, type, row) {
                        return data.replace(/ /g, '\u00A0');
                    }

                }, {
                    data: 'model',
                    title: '{{ __('messages.model') }}',
                    render: function (data, type, row) {
                        return data.replace(/ /g, '\u00A0');
                    }
                }, {
                    data: 'electric',
                    title: '{{ __('messages.type') }}',
                    render: function (data, type, row) {
                        if (data == 0) {
                            return "Type 1"
                        } else {
                            return "Type 2"
                        }
                    }
                }, {
                    data: 'serie',
                    title: 'SERIE'
                }, {
                    data: 'device_id',
                    title: '{{ __('messages.devices') }}',
                    render: function (data, type, row) {
                        if (row.device == null) {
                            return "<span class=''>Not Assigned</span>"
                        } else {
                            return row.device.name
                        }
                    }
                }, {
                    data: 'reg_date',
                    title: '{!! __('messages.reg_date') !!}',
                    render: function (data, type, row) {
                        let date = data.split(' ')[0]
                        let html = date.split('-')[2] + "/" + date.split('-')[1] + "/" + date
                            .split('-')[0];
                        return html
                    }

                },
                {
                    data: 'operator_names',
                    title: '{{ __('messages.operator') }}',
                    render: function (data, type, row) {
                        let html = ''
                        if (data != null) {
                            for (let i = 0; i < data.length; i++) {
                                html += data[i]

                                if (i < data.length - 1) {
                                    html += ", "
                                }
                            }
                            return html
                        }
                        return 'Not Assigned'
                    }

                }, {
                    data: 'b_sisa',
                    title: 'BSISA',
                }, {
                    data: 'dui',
                    title: 'DUI',
                }, {
                    data: 'frm',
                    title: 'FRM',
                }, {
                    data: 'rented',
                    title: '{!! __('messages.status_of_assets') !!}',
                    render: function (data, type, row) {
                        if (data == 1) {
                            return "{{ __('messages.rented') }}"
                        } else {
                            return "{{ __('messages.owned') }}"
                        }
                    }

                }, {
                    data: 'status',
                    title: '{{ __('messages.availability') }}',
                    render: function (data, type, row) {
                        if (data == "Available") {
                            return "{{ __('messages.available') }}"
                        }
                        if (data == "Maintenance") {
                            return "{{ __('messages.status_maintenance') }}"
                        }
                        if (data == "Overdue") {
                            return "{{ __('messages.overdue') }}"
                        }
                        if (data == "Deposit") {
                            return "{{ __('messages.deposit') }}"
                        }
                        if (data == "Transit") {
                            return "{{ __('messages.transit') }}"
                        }
                        return "-"
                    }

                }, {
                    data: 'gas_certificate',
                    title: '{!! __('messages.gas_certificate') !!}',
                    render: function (data, type, row) {
                        if (data != null) {
                            let url = "{{ asset('assets/media/forklift-document-images') }}" +
                                "/" +
                                data
                            let html = "<a class='btn btn-primary' href='" + url +
                                "' download target='_blank'>{{ __('messages.download') }}</a>"

                            if (row.gas_certificate_renew != null) {
                                let date = row.gas_certificate_renew.split(' ')[0];
                                html += "<br><br>{{ __('messages.issue') }}: " + date.split(
                                    '-')[2] + "/" + date.split('-')[1] + "/" + date.split(
                                        '-')[0];
                            }
                            if (row.gas_certificate_expiry != null) {
                                let date = row.gas_certificate_expiry.split(' ')[0];
                                html += "<br><br>{{ __('messages.expiry') }}: " + date.split(
                                    '-')[2] + "/" + date.split('-')[1] + "/" + date.split(
                                        '-')[0];
                            }
                            return html
                        }
                        return "Not Found"
                    }

                }, {

                    data: 'ability_certificate',
                    title: '{!! __('messages.ability_certificate') !!}',
                    render: function (data, type, row) {
                        if (data != null) {
                            let url = "{{ asset('assets/media/forklift-document-images') }}" +
                                "/" +
                                data
                            let html = "<a class='btn btn-primary' href='" + url +
                                "' download target='_blank'>{{ __('messages.download') }}</a>"

                            if (row.ability_certificate_renew != null) {
                                let date = row.ability_certificate_renew.split(' ')[0]
                                html += "<br><br>{{ __('messages.issue') }}: " + date.split(
                                    '-')[2] + "/" + date.split('-')[1] + "/" + date.split(
                                        '-')[0];;
                            }
                            if (row.ability_certificate_expiry != null) {
                                let date = row.ability_certificate_expiry.split(' ')[0];
                                html += "<br><br>{{ __('messages.expiry') }}: " + date.split(
                                    '-')[2] + "/" + date.split('-')[1] + "/" + date.split(
                                        '-')[0];
                            }
                            return html
                        }
                        return "Not Found"
                    }

                }, {
                    data: "id",
                    title: '{{ __('messages.action') }}',
                    width: 150,
                    render: function (data, type, row) {
                        let permission_icon =
                            "{{ asset('/assets/media/svg/icons/Communication/Shield-user.svg') }}"
                        let html = ''
                        html += '<div class="row">'
                        html += '<a href="javascript:;" forklift_id=' + data +
                            ' class="edit-forklift btn btn-sm btn-clean btn-icon mr-2" title="{{  __("messages.edit_details") }}">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "></path>	                                        <rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"></rect>	                                    </g>	                                </svg>	                            </span></a>'
                        // console.log(row.blocked);

                        if (row.disabled == 1) {
                            html +=
                                ' &nbsp;<a class="switch switch-sm switch-danger " title="blocked" forklift_id="' +
                                data +
                                '" href="javascript:;" > <label> <input class="forklift-status" type="checkbox" checked="checked" name="status" /> <span></span> </label> </a> '
                        } else {
                            html += ' &nbsp;<a  forklift_id="' + data +
                                '" title="un-blocked" class="switch switch-sm" href="javascript:;" > <label> <input class="forklift-status" type="checkbox"   name="status" /> <span></span> </label> </a>'
                        }
                        html += '&nbsp;&nbsp;&nbsp;<a href="javascript:;" forklift_id=' + data +
                            '  status=' + row.status +
                            ' class="edit-status btn btn-sm btn-clean btn-icon" title="{{ __("messages.update_status") }}">	 <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Settings.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">        <rect opacity="0.200000003" x="0" y="0" width="24" height="24"/>        <path d="M4.5,7 L9.5,7 C10.3284271,7 11,7.67157288 11,8.5 C11,9.32842712 10.3284271,10 9.5,10 L4.5,10 C3.67157288,10 3,9.32842712 3,8.5 C3,7.67157288 3.67157288,7 4.5,7 Z M13.5,15 L18.5,15 C19.3284271,15 20,15.6715729 20,16.5 C20,17.3284271 19.3284271,18 18.5,18 L13.5,18 C12.6715729,18 12,17.3284271 12,16.5 C12,15.6715729 12.6715729,15 13.5,15 Z" fill="#000000" opacity="0.3"/>        <path d="M17,11 C15.3431458,11 14,9.65685425 14,8 C14,6.34314575 15.3431458,5 17,5 C18.6568542,5 20,6.34314575 20,8 C20,9.65685425 18.6568542,11 17,11 Z M6,19 C4.34314575,19 3,17.6568542 3,16 C3,14.3431458 4.34314575,13 6,13 C7.65685425,13 9,14.3431458 9,16 C9,17.6568542 7.65685425,19 6,19 Z" fill="#000000"/>    </g></svg><!--end::Svg Icon--></span>	                        </a>'


                        let url = "{{ url('admin/forklift/maintenances') }}" + "/" + data
                        html += '&nbsp;<a href="' + url +
                            '" class="all-maintenance btn btn-sm btn-clean btn-icon" title="{{ __("messages.update_status") }}"> <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Settings-2.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1"> <g stroke="#ffffff" stroke-width="1" fill="none" fill-rule="evenodd"> <rect x="0" y="0" width="24" height="24" /> <path d="M5,8.6862915 L5,5 L8.6862915,5 L11.5857864,2.10050506 L14.4852814,5 L19,5 L19,9.51471863 L21.4852814,12 L19,14.4852814 L19,19 L14.4852814,19 L11.5857864,21.8994949 L8.6862915,19 L5,19 L5,15.3137085 L1.6862915,12 L5,8.6862915 Z M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z" fill="#000000" /></g> </svg><!--end::Svg Icon--></span></a>'


                        html += '</div>'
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
            buttons: [
                // {
                //     extend: 'pdfHtml5',
                //     text: '{{ __('messages.export') }}',
                //     title: $('h3').text(),
                //     orientation: 'landscape',
                //     pageSize: 'LEGAL',
                //     exportOptions: {
                //         columns: ':not(:last-child):not(:first-child)'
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
                        columns: ':not(:last-child):not(:first-child)'
                    },
                }, {
                    extend: 'excel',
                    text: '{{ __('messages.Excel') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':not(:last-child):not(:first-child)'
                    }
                },
                {
                    extend: 'copy',
                    text: '{{ __('messages.Copy') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':not(:last-child):not(:first-child)'
                    }
                }

            ],

        });
    });

    $(document).on('click', '#print_qr', function () {
        var selectedIds = [];

        $('input[name="qr_checkbox"]:checked').each(function () {
            selectedIds.push($(this).val());
        });

        if (selectedIds.length > 0) {
            var url = "/admin/print/QR/code?ids=" + selectedIds.join(",");
            // console.log(url);
            window.location.href = url;
        } else {
            toastr.error("Please select at least one Forklift.");
        }
    });
</script>
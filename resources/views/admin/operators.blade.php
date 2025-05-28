@include('admin.includes.sidebar')
@include('admin.includes.header')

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
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">{{ __('messages.manage_operators') }}</h5>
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
                            <a class="nav-link h-100 dropdown-toggle active bg-primary text-white"
                                data-toggle="dropdown" href="#" role="button" aria-haspopup="true"
                                aria-expanded="false">
                                {{ __('messages.users') }}
                            </a>
                            <span class="mx-2 text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="0"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h13M12 5l7 7-7 7" />
                                </svg>{{ __('messages.operator') }}</span>

                            <div class="dropdown-menu">
                                <a class="dropdown-item " href="{{ url('admin/users') }}">
                                    {{ __('messages.user_managment') }}</a>
                                <a class="dropdown-item active" href="{{ url('admin/operators') }}">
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
                            <span class="mx-2 text-muted"></span>

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/companies') }}" role="button" aria-haspopup="true">
                                {!! __('messages.companies') !!}
                            </a>
                            <span class="mx-2 text-muted"></span>

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/warehouses') }}" role="button" aria-haspopup="true">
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
                            <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.inspections') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
                            <div class="dropdown-menu">
                                <!-- Routine Inspections with Popover -->
                                <!-- <a class="dropdown-item" href="#" id="routinePopover" data-toggle="popover"
                                    data-html="true" data-content="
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
                            <span class="mx-2 text-muted"></span>

                            <div class="dropdown-menu">
                                <a class="dropdown-item  " href="{{ url('admin/weights') }}">
                                    {{ __('messages.weights') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/limits') }}">
                                    {{ __('messages.limits') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/parameters') }}">
                                    {{ __('messages.parameters') }}</a>
                            </div>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/post/query') }}" role="button"
                                aria-haspopup="true">
                                {!! __('messages.post_query') !!}
                            </a>
                            <span class="mx-2 text-muted"></span>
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
                        <h3 class="card-label">{{ __('messages.manage_operators') }} </h3>
                        {{-- <span class="d-block text-muted pt-2 font-size-sm">User management made easy</span></h3>
                        --}}
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->

                        <button id="addUser" data-toggle="modal" data-target="#userAddModal"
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
                            </span>{{ __('messages.add_operator') }}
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
                                        {{ $totalOperators }}
                                    </div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ __('messages.total_operators') }}
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!--end::Body-->
                        <!--end::Stats Widget 13-->
                    </div>
                    <table class="table table-separate table-head-custom table-checkable" id="users_datatable">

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
<div class="modal fade" id="userAddModal" tabindex="-1" role="dialog" aria-labelledby="userAddModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userAddModalLabel">{{ __('messages.add_operator') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" action="{{ url('admin/create/operator') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>{{ __('messages.full_name') }}:</label>
                            <input type="text" name="name" class="form-control form-control-solid"
                                value="{{ old('name') }}" required />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.i_button') !!}:</label>
                            <input type="text" name="ibutton_key" class="form-control form-control-solid"
                                value="{{ old('ibutton_key') }}" required />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.joining_date') !!}:</label>
                            <input type="date" name="date_of_joining" class="form-control form-control-solid"
                                value="{{ old('date_of_joining') }}" required />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.email_address') }}:</label>
                            <input type="email" name="email" class="form-control form-control-solid" required
                                value="{{ old('email') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.password') }}:</label>
                            <input type="password" minlength="8" name="password" class="form-control form-control-solid"
                                required value="{{ old('password') }}"
                                placeholder="{{ __('messages.enter_password') }}" />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.phone') !!}:</label>
                            <input type="text" name="phone" class="form-control form-control-solid" required
                                value="{{ old('phone') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.address') }}:</label>
                            {{-- <input type="text" name="address" class="form-control form-control-solid" required
                                placeholder="Entere address" /> --}}
                            <textarea name="address" class="form-control form-control-solid" required
                                placeholder="{{ __('messages.enter_address') }}">{{ old('address') }}</textarea>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 col-form-label">{!! __('messages.image') !!}:</label>
                            <div class="col-lg-9 col-xl-6">
                                <div class="image-input image-input-outline" id="kt_profile_avatar"
                                    style="background-image: url({{ asset(auth::user()->image) }})">
                                    <div class="image-input-wrapper"
                                        style="background-image: url({{ asset(auth::user()->image) }})">
                                    </div>
                                    <label
                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                        data-action="change" data-toggle="tooltip" title=""
                                        data-original-title="Change avatar">
                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                        <input type="file" name="profile_avatar" accept=".png, .jpg, .jpeg">
                                        <input type="hidden" name="profile_avatar_remove">
                                    </label>
                                    <span
                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                        data-action="cancel" data-toggle="tooltip" title=""
                                        data-original-title="Cancel avatar">
                                        <i class="ki ki-bold-close icon-xs text-muted"></i>
                                    </span>
                                    <span
                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                        data-action="remove" data-toggle="tooltip" title=""
                                        data-original-title="Remove avatar">
                                        <i class="ki ki-bold-close icon-xs text-muted"></i>
                                    </span>
                                </div>
                                <span class="form-text text-muted">{{ __('messages.allowed_file') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.assign_company') }}:</label>
                            <select class="form-control form-control-solid" name="company_id" id="forklift_create">
                                <option>{{ __('messages.not_assigned') }}</option>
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

                        <div class="col-lg-12 col-xl-12">
                            <label class="col-xl-6 col-lg-6 col-form-label"> {!! __('messages.id') !!}
                            </label>
                            {{-- <input class="form-control" type="file" style="height: auto;" name="id_card"> --}}

                            <label class="custom-file-upload"
                                style="border: 1px solid #ccc; padding: 6px 12px; cursor: pointer;">
                                <input class="form-control" type="file" name="id_card" style="display: none;"
                                    onchange="updateFileName(this, 'id');">
                                <span id="file-name-id"
                                    style="display: inline-block;">{{ __('messages.no_file_chosen') }}</span>
                                <span style="display: none;">{{ __('messages.choose_file') }}</span>
                            </label>

                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.operator_id') !!}:</label>
                            <input type="text" name="operator_id" class="form-control form-control-solid"
                                value="{{ old('operator_id') }}" required />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.date_of_issue') }}:</label>
                            <input type="date" name="id_issue" id="id_issue_create"
                                class="form-control form-control-solid" value="{{ old('id_issue') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.expiry') }}:</label>
                            <input type="date" name="id_expiry" id="id_expiry_create"
                                class="form-control form-control-solid" value="{{ old('id_expiry') }}" />
                        </div>

                        <div class="col-lg-12 col-xl-12">
                            <label class="col-xl-6 col-lg-6 col-form-label"> {!! __('messages.driving_license') !!}
                            </label>
                            {{-- <input class="form-control" type="file" style="height: auto;" name="license_image">
                            --}}
                            <label class="custom-file-upload"
                                style="border: 1px solid #ccc; padding: 6px 12px; cursor: pointer;">
                                <input class="form-control" type="file" name="license_image" style="display: none;"
                                    onchange="updateFileName(this, 'license');">
                                <span id="file-name-license"
                                    style="display: inline-block;">{{ __('messages.no_file_chosen') }}</span>
                                <span style="display: none;">{{ __('messages.choose_file') }}</span>
                            </label>

                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.date_of_issue') }}:</label>
                            <input type="date" name="license_issue" id="license_issue_create"
                                class="form-control form-control-solid" value="{{ old('license_issue') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.expiry') }}:</label>
                            <input type="date" name="license_expiry" id="license_expiry_create"
                                class="form-control form-control-solid" value="{{ old('license_expiry') }}" />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.driving_license_no') !!}:</label>
                            <input type="text" name="license" class="form-control form-control-solid" required
                                value="{{ old('license') }}" />
                        </div>

                        <div class="col-lg-12 col-xl-12">
                            <label class="col-xl-6 col-lg-6 col-form-label"> {!! __('messages.training_certificate') !!}
                            </label>
                            {{-- <input class="form-control" type="file" style="height: auto;" name="training_image">
                            --}}
                            <label class="custom-file-upload"
                                style="border: 1px solid #ccc; padding: 6px 12px; cursor: pointer;">
                                <input class="form-control" type="file" name="training_image" style="display: none;"
                                    onchange="updateFileName(this, 'training');">
                                <span id="file-name-training"
                                    style="display: inline-block;">{{ __('messages.no_file_chosen') }}</span>
                                <span style="display: none;">{{ __('messages.choose_file') }}</span>
                            </label>

                        </div>
                        <br>
                        <div class="form-group">
                            <label>{{ __('messages.date_of_issue') }}:</label>
                            <input type="date" name="training_issue" id="training_issue_create"
                                class="form-control form-control-solid" value="{{ old('training_issue') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.expiry') }}:</label>
                            <input type="date" name="training_expiry" id="training_expiry_create"
                                class="form-control form-control-solid" value="{{ old('training_expiry') }}" />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.training_certificate') !!}:</label>
                            <input type="text" name="training_certificate" class="form-control form-control-solid"
                                value="{{ old('training_certificate') }}" required />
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
<div class="modal fade" id="userEditModal" tabindex="-1" role="dialog" aria-labelledby="userEditModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userEditModalLabel">{{ __('messages.edit_user') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="editForm" action="{{ url('admin/update/operator') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <input type="hidden" name="user_id" id="user_id" />
                        <div class="form-group">
                            <label>{{ __('messages.full_name') }}:</label>
                            <input type="text" name="name" id="name" class="form-control form-control-solid"
                                value="Loading..." required placeholder="Loading..." />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.i_button') !!}:</label>
                            <input type="text" name="ibutton_key" id="ibutton_key"
                                class="form-control form-control-solid" value="{{ old('ibutton_key') }}" required />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.joining_date') !!}:</label>
                            <input type="date" name="date_of_joining" id="date_of_joining"
                                class="form-control form-control-solid" value="{{ old('date_of_joining') }}" required />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.email_address') }}:</label>
                            <input type="email" name="email" id="email" class="form-control form-control-solid"
                                value="Loading..." required placeholder="Loading..." />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.phone') !!}:</label>
                            <input type="text" name="phone" id="phone" class="form-control form-control-solid"
                                value="Loading..." required placeholder="Loading..." />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.address') }}:</label>
                            <textarea name="address" id="address" class="form-control form-control-solid" required
                                placeholder="Loading..."></textarea>
                        </div>
                        <div class="col-lg-9 col-xl-6">
                            <div class="image-input image-input-outline logo" id="kt_profile_avatar1"
                                style="background-image: url({{ asset(auth::user()->image) }})">
                                <div class="image-input-wrapper"
                                    style="background-image: url({{ asset(auth::user()->image) }})">
                                </div>
                                <label
                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                    data-action="change" data-toggle="tooltip" title=""
                                    data-original-title="Change avatar">
                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                    <input type="file" name="profile_avatar" accept=".png, .jpg, .jpeg">
                                    <input type="hidden" name="profile_avatar_remove">
                                </label>

                            </div>
                            <span class="form-text text-muted">{{ __('messages.allowed_file') }}</span>
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.assign_company') }}:</label>
                            <select class="form-control form-control-solid" id="company_edit" name="company_id">
                                <option hidden value="">--{{ __('messages.assign_company') }}--</option>
                                @foreach ($companies as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_warehouse') }}:</label>
                            <select class="form-control form-control-solid" name="warehouse_id" id="warehouse_edit">
                                <option value="">{{ __('messages.select_company_first') }}</option>
                            </select>
                        </div>

                        <div class="col-lg-12 col-xl-12">
                            <label class="col-xl-6 col-lg-6 col-form-label"> {!! __('messages.id') !!}
                            </label>
                            {{-- <input class="form-control" type="file" style="height: auto;" name="id_card"> --}}
                            <label class="custom-file-upload"
                                style="border: 1px solid #ccc; padding: 6px 12px; cursor: pointer;">
                                <input class="form-control" type="file" name="id_card" style="display: none;"
                                    onchange="updateFileName(this, 'id-edit');">
                                <span id="file-name-id-edit"
                                    style="display: inline-block;">{{ __('messages.no_file_chosen') }}</span>
                                <span style="display: none;">{{ __('messages.choose_file') }}</span>
                            </label>
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.operator_id') !!}:</label>
                            <input type="text" name="operator_id" id="operator_id"
                                class="form-control form-control-solid" value="{{ old('operator_id') }}" required />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.date_of_issue') }}:</label>
                            <input type="date" name="id_issue" id="id_issue" class="form-control form-control-solid"
                                value="{{ old('id_issue') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.expiry') }}:</label>
                            <input type="date" name="id_expiry" id="id_expiry"
                                class="form-control form-control-solid" />
                        </div>

                        <div class="col-lg-12 col-xl-12">
                            <label class="col-xl-6 col-lg-6 col-form-label"> {!! __('messages.driving_license') !!}
                            </label>
                            {{-- <input class="form-control" type="file" style="height: auto;" name="license_image">
                            --}}
                            <label class="custom-file-upload"
                                style="border: 1px solid #ccc; padding: 6px 12px; cursor: pointer;">
                                <input class="form-control" type="file" name="license_image" style="display: none;"
                                    onchange="updateFileName(this, 'license-edit');">
                                <span id="file-name-license-edit"
                                    style="display: inline-block;">{{ __('messages.no_file_chosen') }}</span>
                                <span style="display: none;">{{ __('messages.choose_file') }}</span>
                            </label>

                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.date_of_issue') }}:</label>
                            <input type="date" name="license_issue" id="license_issue"
                                class="form-control form-control-solid" value="{{ old('license_issue') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.expiry') }}:</label>
                            <input type="date" name="license_expiry" id="license_expiry"
                                class="form-control form-control-solid" />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.driving_license_no') !!}:</label>
                            <input type="text" name="license" id="license" class="form-control form-control-solid"
                                required value="{{ old('license') }}" />
                        </div>

                        <div class="col-lg-12 col-xl-12">
                            <label class="col-xl-6 col-lg-6 col-form-label"> {!! __('messages.training_certificate') !!}
                            </label>
                            {{-- <input class="form-control" type="file" style="height: auto;" name="training_image">
                            --}}
                            <label class="custom-file-upload"
                                style="border: 1px solid #ccc; padding: 6px 12px; cursor: pointer;">
                                <input class="form-control" type="file" name="training_image" style="display: none;"
                                    onchange="updateFileName(this, 'training-edit');">
                                <span id="file-name-training-edit"
                                    style="display: inline-block;">{{ __('messages.no_file_chosen') }}</span>
                                <span style="display: none;">{{ __('messages.choose_file') }}</span>
                            </label>

                        </div>
                        <br>
                        <div class="form-group">
                            <label>{{ __('messages.date_of_issue') }}:</label>
                            <input type="date" name="training_issue" id="training_issue"
                                class="form-control form-control-solid" value="{{ old('training_issue') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.expiry') }}:</label>
                            <input type="date" name="training_expiry" id="training_expiry"
                                class="form-control form-control-solid" />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.training_certificate') !!}:</label>
                            <input type="text" name="training_certificate" id="training_certificate"
                                class="form-control form-control-solid" value="{{ old('training_certificate') }}"
                                required />
                        </div>

                    </div>
                    <div class="card-footer">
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

<div class="modal fade" id="userDeleteModal" tabindex="-1" role="dialog" aria-labelledby="userDeleteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userDeleteModalLabel">{{ __('messages.del_User') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>{{ __('messages.sure_del_user') }} </p>
            </div>
            <div class="modal-footer">
                <a id="deleteUrl" class="btn btn-primary font-weight-bold">{{ __('messages.yes') }}</a>
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">{{ __('messages.close') }}</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="passChangeModal" tabindex="-1" role="dialog" aria-labelledby="passChangeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="passChangeModalLabel">{{ __('messages.change_password') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <form action="{{ url('admin/change/password') }}" method="post" id="changePasswordForm">
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="user_id" id="changePassUser" />
                    <div class="form-group">
                        <label>{{ __('messages.new_password') }}:</label>
                        <input type="password" name="password" minlength="8" id="password"
                            class="form-control form-control-solid" required placeholder="" />
                    </div>
                    <div class="form-group">
                        <label>{{ __('messages.confirm_password') }}:</label>
                        <input type="password" name="password" minlength="8" id="confirm_password"
                            class="form-control form-control-solid" required placeholder="" />
                    </div>
                </div>
                <div class="card-footer">
                    <button type="button" id="change_password_button"
                        class="btn btn-primary mr-2">{{ __('messages.change') }}</button>
                    <button type="reset" class="btn btn-secondary"
                        data-dismiss="modal">{{ __('messages.cancel') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!--end::Content-->
@include('admin.includes.footer')

<script src="{{ asset('/assets/plugins/custom/datatables/datatables.bundle.js?v=7.0.5') }}"></script>


<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.16/css/bootstrap-multiselect.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.16/js/bootstrap-multiselect.min.js">
</script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    "use strict";

    flatpickr('#id_expiry', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd-m-Y',
        // Add any additional configuration options for flatpickr as needed
    });
    flatpickr('#id_expiry_create', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd-m-Y',
        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#id_issue', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd-m-Y',
        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#id_issue_create', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd-m-Y',
        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#license_expiry', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd-m-Y',
        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#license_expiry_create', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd-m-Y',
        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#license_issue', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd-m-Y',
        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#license_issue_create', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd-m-Y',
        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#training_expiry', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd-m-Y',
        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#training_expiry_create', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd-m-Y',
        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#training_issue', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd-m-Y',
        // Add any additional configuration options for flatpickr as needed
    });

    flatpickr('#training_issue_create', {
        disableMobile: true, // Disable mobile input to prevent the native date picker from showing
        allowInput: false, // Disable manual input
        dateFormat: 'd-m-Y',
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



    $("#change_password_button").on('click', function () {
        let password = $("#password").val()
        let confirm_password = $("#confirm_password").val()
        if (password.length < 8) {
            swal.fire({
                text: "Password must be atleast 8 character long",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok!",
                customClass: {
                    confirmButton: "btn font-weight-bold btn-light-danger"
                }
            }).then(function () { });
        } else if (password != confirm_password) {
            swal.fire({
                text: "Password do not match",
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "Ok!",
                customClass: {
                    confirmButton: "btn font-weight-bold btn-light-danger"
                }
            }).then(function () { });
        } else {
            $("#changePasswordForm").submit()
        }
    })
    // Class definition
    var KTProfile = function () {
        // Elements
        var avatar;
        var offcanvas;
        var logo;
        // Private functions
        var _initAside = function () {
            // Mobile offcanvas for mobile mode
            offcanvas = new KTOffcanvas('kt_profile_aside', {
                overlay: true,
                baseClass: 'offcanvas-mobile',
                //closeBy: 'kt_user_profile_aside_close',
                toggleBy: 'kt_subheader_mobile_toggle'
            });
        }

        var _initForm = function () {
            avatar = new KTImageInput('kt_profile_avatar');
            avatar = new KTImageInput('kt_profile_avatar1');

        }

        return {
            // public functions
            init: function () {
                _initAside();
                _initForm();
            }
        };
    }();
    $(document).ready(function () {
        KTProfile.init();
    });
    $("#users_main_menu").addClass("menu-item-open");
    $("#operational_menu").addClass("menu-item-open");
    $("#operational_menu").addClass("menu-item-active");
    $("#operational_maintenance_menu").addClass("subsection-active-menu");
    $('#forklift_create').on('change', function () {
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
                $("#warhouse_create").html(options);
            }
        });
    });
    var operator_warehouse_id = null;
    $('#company_edit').on('change', function () {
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
                $("#warehouse_edit").html(options);
                if (operator_warehouse_id != null)
                    $("#warehouse_edit").val(operator_warehouse_id);
            }
        });

    });
    $(document).on('click', '.edit-user', function () {
        let user = $(this).attr('user_id');
        // $("input[type=checkbox]").removeAttr('checked')
        $.ajax({
            url: "{{ url('admin/get/user') }}" + "/" + user,
            method: "GET",
            beforeSend: function () {
                $("#userEditModal").modal('show');
            },
            success: function (data) {
                operator_warehouse_id = data.warehouse_id
                $("#user_id").val(data.id)
                $("#name").val(data.name)
                $("#email").val(data.email)
                $("#ibutton_key").val(data.ibutton_key)
                $("#license").val(data.license)
                $("#training_certificate").val(data.training_certificate)
                $("#operator_id").val(data.operator_id)
                $("#date_of_joining").val(data.date_of_joining)
                $("#company_edit").val(data.company_id).trigger("change");
                $("#userType").val(data.type)
                $("#phone").val(data.phone)
                $("textarea#address").val(data.address)
                $(".logo").css('background-image', 'url(' + '/assets/media/user-profile-images' +
                    '/' + data.image + ')');


                if (data.training_expiry != null)
                    $("#training_expiry").val(data.training_expiry.split(' ')[0])

                if (data.id_expiry != null)
                    $("#id_expiry").val(data.id_expiry.split(' ')[0])

                if (data.license_expiry != null)
                    $("#license_expiry").val(data.license_expiry.split(' ')[0])

                if (data.license_expiry != null)
                    $("#license_expiry").val(data.license_expiry.split(' ')[0])


                if (data.training_renew != null)
                    $("#training_issue").val(data.training_renew.split(' ')[0])

                if (data.id_renew != null)
                    $("#id_issue").val(data.id_renew.split(' ')[0])

                if (data.license_renew != null)
                    $("#license_issue").val(data.license_renew.split(' ')[0])
            }
        });

    });
    $(document).on('click', '.delete-user', function () {
        let user = $(this).attr('user_id');
        $("#deleteUrl").attr('href', "{{ url('admin/user/delete') }}" + "/" + user);
        $("#userDeleteModal").modal('show');
    });
    $(document).on('click', '.change-pass', function () {
        let user = $(this).attr('user_id');
        $("#changePassUser").val(user);
        $("#passChangeModal").modal('show');
    });
    $(document).on('click', '.assign-shift', function () {
        let user = $(this).attr('user_id');
        let company = $(this).attr('company_id');
        let shift_id = $(this).attr('shift_id');
        $("#changeShiftUser").val(user);

        $("#shift_id").html('<option value="">Loading data...</option>')
        $("#shiftModal").modal('show');

        $.ajax({
            url: "{{ url('admin/get/company/shifts') }}" + "/" + company,
            method: "GET",
            beforeSend: function () {
                $("#shiftModal").modal('show');
            },
            success: function (data) {
                let html = ''
                if (data.length == 0) {
                    html += '<option value="">No shifts for this company</option>'
                } else {
                    html += '<option value="" selected hidden>-- Select Here --</option>'
                    for (let i = 0; i < data.length; i++) {
                        html += '<option value="' + data[i].id
                        if (data[i].id == shift_id) {
                            html += '" selected '
                        }
                        html += '">' + data[i].name + '</option>'
                    }
                }

                $("#shift_id").html(html)
            }
        });

    });
    $(document).ready(function () {
        var table = $('#users_datatable').DataTable({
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
                url: "{{ url('admin/operators') }}"
            },

            columns: [{
                "data": "id",
                "title": "#",
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            }, {
                data: 'image',
                title: '{!! __('messages.image') !!}'
            }, {
                data: 'name',
                title: '{{ __('messages.name') }}',
                render: function (data, type, row) {
                    return data.replace(/ /g, '\u00A0');
                }
            }, {
                data: 'type',
                title: '{{ __('messages.type') }}',
                render: function (data, type, row) {
                    return data.replace(/ /g, '\u00A0');
                }

            }, {
                data: 'id',
                title: '{{ __('messages.companies') }}',
                render: function (data, type, row) {
                    if (row.company == null) {
                        return "<span class='text-danger'>Not Assigned</span>"
                    } else {
                        return row.company.name
                    }
                }

            }, {
                data: 'warehouse',
                title: '{!! __('messages.warehouse') !!}',
                render: function (data, type, row) {
                    if (data == null) {
                        return "<span class='text-danger'>Not Assigned</span>"
                    } else {
                        return data.name
                    }
                }

            }, {
                data: 'email',
                title: '{!! __('messages.email') !!}'
            }, {
                data: 'operator_id',
                title: '{!! __('messages.operator_id') !!}'

            }, {
                data: 'ibutton_key',
                title: '{!! __('messages.i_button') !!}'

            }, {
                data: 'license',
                title: '{{ __('messages.license') }}'

            }, {
                data: 'training_certificate',
                title: '{{ __('messages.training') }}&nbsp{{ __('messages.certificate') }}'

            }, {
                data: 'date_of_joining',
                title: '{!! __('messages.joining_date') !!}',
                render: function (data, type, row) {
                    if (data != null) {
                        let date = data.split(' ')[0]
                        let html = date.split('-')[2] + "/" + date.split('-')[1] + "/" +
                            date.split('-')[0];
                        return html
                    }
                    return "-"
                }


            }, {
                data: 'phone',
                title: '{!! __('messages.phone') !!}'
            }, {
                data: 'address',
                title: '{{ __('messages.address') }}'

            }, {
                data: 'id_card',
                title: '{!! __('messages.id') !!}',
                render: function (data, type, row) {
                    if (data != null) {
                        let url = "{{ asset('assets/media/user-profile-images') }}" +
                            "/" +
                            data
                        let html = "<a class='btn btn-primary' href='" + url +
                            "' download target='_blank'>{{ __('messages.download') }}</a>"
                        if (row.id_expiry != null) {
                            let date = row.id_expiry.split(' ')[0];
                            html += "<br><br>{{ __('messages.expiry') }}: " + date.split(
                                '-')[2] + "/" + date.split('-')[1] + "/" + date.split(
                                    '-')[0];
                        }
                        if (row.id_renew != null) {
                            let date = row.id_renew.split(' ')[0];
                            html += "<br><br>{{ __('messages.issue') }}: " + date.split(
                                '-')[2] + "/" + date.split('-')[1] + "/" + date.split(
                                    '-')[0];
                        }
                        return html
                    }
                    return "Not Found"
                }
            }, {
                data: 'license_image',
                title: '{!! __('messages.driving_license') !!}',
                render: function (data, type, row) {
                    if (data != null) {
                        let url = "{{ asset('assets/media/user-profile-images') }}" +
                            "/" +
                            data
                        let html = "<a class='btn btn-primary' href='" + url +
                            "' download target='_blank'>{{ __('messages.download') }}</a>"
                        if (row.license_expiry != null) {
                            let date = row.license_expiry.split(' ')[0];
                            html += "<br><br>{{ __('messages.expiry') }}: " + date.split(
                                '-')[2] + "/" + date.split('-')[1] + "/" + date.split(
                                    '-')[0];
                        }
                        if (row.license_renew != null) {
                            let date = row.license_renew.split(' ')[0];
                            html += "<br><br>{{ __('messages.issue') }}: " + date.split(
                                '-')[2] + "/" + date.split('-')[1] + "/" + date.split(
                                    '-')[0];
                        }
                        return html
                    }
                    return "Not Found"
                }
            }, {
                data: 'training_image',
                title: '{!! __('messages.training_certificate') !!}',
                render: function (data, type, row) {
                    if (data != null) {
                        let url = "{{ asset('assets/media/user-profile-images') }}" +
                            "/" +
                            data
                        let html = "<a class='btn btn-primary' href='" + url +
                            "' download target='_blank'>{{ __('messages.download') }}</a>"
                        if (row.training_expiry != null) {
                            let date = row.training_expiry.split(' ')[0];
                            html += "<br><br>{{ __('messages.expiry') }}: " + date.split(
                                '-')[2] + "/" + date.split('-')[1] + "/" + date.split(
                                    '-')[0];
                        }
                        if (row.training_renew != null) {
                            let date = row.training_renew.split(' ')[0];
                            html += "<br><br>{{ __('messages.issue') }}: " + date.split(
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
                        '{{ asset('/assets/media/svg/icons/Communication/Shield-user.svg') }}'
                    let html = ''
                    html += '<div class="row">'
                    html += '<a href="javascript:;" user_id=' + data +
                        ' class="edit-user btn btn-sm btn-clean btn-icon mr-2" title="{{ __('messages.edit_details') }}">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "></path>	                                        <rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"></rect>	                                    </g>	                                </svg>	                            </span>	                        </a>'
                    // html += '&nbsp;<a href="javascript:;" user_id=' + data +
                    //     ' class="delete-user btn btn-sm btn-clean btn-icon" title={{ __('messages.delete') }}>	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"></path>	                                        <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"></path>	                                    </g>	                                </svg>	                            </span>	                        </a>'
                    if (row.blocked == 1) {
                        html +=
                            ' &nbsp;<a class="switch switch-sm switch-danger" title="blocked" user_id="' +
                            data +
                            '" href="javascript:;" > <label> <input class="block-customer" type="checkbox" checked="checked" name="status" /> <span></span> </label> </a> '
                    } else {
                        html += ' &nbsp;<a  user_id="' + data +
                            '" title="un-blocked" class="switch switch-sm " href="javascript:;" > <label> <input class="block-customer" type="checkbox"   name="status" /> <span></span> </label> </a>'
                    }
                    html +=
                        '&nbsp;<a class="btn btn-sm btn-clean btn-icon mr-2" href="javascript:void(0);"><span class="svg-icon svg-icon-md"><img title="{{ __('messages.change_password') }}" user_id=' +
                        data +
                        ' class="change-pass cursor-pointer" src="{{ asset('/assets/media/svg/icons/Code/Lock-overturning.svg') }}"/></span></a>'

                    html += '&nbsp;<a href="javascript:;" user_id=' + data +
                        ' company_id=' + row.company_id + ' shift_id=' + row.shift_id +
                        ' class="assign-shift btn btn-sm btn-clean btn-icon" title="{{ __('messages.assign_shift') }}">	<span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Layout\Layout-3d.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"/><path d="M1.5,5 L4.5,5 C5.32842712,5 6,5.67157288 6,6.5 L6,17.5 C6,18.3284271 5.32842712,19 4.5,19 L1.5,19 C0.671572875,19 1.01453063e-16,18.3284271 0,17.5 L0,6.5 C-1.01453063e-16,5.67157288 0.671572875,5 1.5,5 Z M18.5,5 L22.5,5 C23.3284271,5 24,5.67157288 24,6.5 L24,17.5 C24,18.3284271 23.3284271,19 22.5,19 L18.5,19 C17.6715729,19 17,18.3284271 17,17.5 L17,6.5 C17,5.67157288 17.6715729,5 18.5,5 Z" fill="#000000"/><rect fill="#000000" opacity="0.3" x="8" y="5" width="7" height="14" rx="1.5"/></g></svg><!--end::Svg Icon--></span></a>'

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
        $(document).on('change', '.switch', function () {
            var id = $(this).attr('user_id');
            if ($(this).find('[class*="block-customer"]').is(':checked')) {
                console.log("Add")
                $(this).addClass('switch-danger')
                $(this).attr('title', 'blocked')

            } else {
                console.log("Remove")
                $(this).removeClass('switch-danger')
                $(this).attr('title', 'un-blocked')

            }
            $.ajax({
                type: "put",
                data: {
                    _token: '{{ csrf_token() }}'
                },
                url: "{{ url('/admin/user-status') }}" + "/" + id,
                success: function (response) {
                    toastr.success(response)
                },
                error: function (err) {
                    console.log(err);
                }
            })
        })
    });
</script>
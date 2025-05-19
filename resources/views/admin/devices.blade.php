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
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">{{ __('messages.devices') }}</h5>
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
                            <a class="nav-link h-100 dropdown-toggle " data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.users') }}
                            </a>
                            {{-- <span class="mx-2 text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="16"
                                    height="16" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="0"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h13M12 5l7 7-7 7" />
                                </svg>{{ __('messages.user_managment') }}</span> --}}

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
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/warehouses') }}" role="button" aria-haspopup="true">
                                {!! __('messages.warehouse') !!}
                            </a>
                            {{-- <span class="mx-2 text-muted"></span> --}}

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/forklifts') }}" role="button" aria-haspopup="true">
                                {{ __('messages.forklifts') }}
                            </a>
                            {{-- <span class="mx-2 text-muted"></span> --}}
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link text-white mx-2 bg-primary" href="{{ url('admin/devices') }}"
                                role="button" aria-haspopup="true">
                                {{ __('messages.devices') }}
                            </a>
                            {{-- <span class="mx-2 text-muted"></span> --}}
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/maintenance') }}" role="button"
                                aria-haspopup="true">
                                {{ __('messages.maintenance') }}
                            </a>
                            {{-- <span class="mx-2 text-muted"></span> --}}

                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.inspections') }}
                            </a>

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
                @if ($errors->first('unique_identifier'))
                    <div class="alert alert-danger m-2">
                        {{ $errors->first('unique_identifier') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <div class="card-title">
                        <h3 class="card-label">{{ __('messages.devices') }}
                            {{-- <span class="d-block text-muted pt-2 font-size-sm">Devices made easy</span> --}}
                        </h3>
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
                                        <circle fill="#000000" cx="9" cy="15" r="6"></circle>
                                        <path
                                            d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                            fill="#000000" opacity="0.3"></path>
                                    </g>
                                </svg>
                                <!--end::Svg Icon-->
                            </span>{{ __('messages.register_d') }}
                        </button>

                        <!--end::Button-->
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">
                    <!--begin: Datatable-->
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
                <h5 class="modal-title" id="userAddModalLabel">{{ __('messages.add_device') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" action="{{ url('admin/create/device') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>{{ __('messages.device_name') }}:</label>
                            <input type="text" value="{{ $errors->first('name') }}" name="name"
                                class="form-control form-control-solid" required placeholder="Enter device name" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.unique_id') }}:</label>
                            <input type="text" name="unique_identifier" class="form-control form-control-solid" required
                                placeholder="Enter unique identifier" />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.registered_telephone') !!}:</label>
                            <input type="text" name="phone" value="{{ $errors->first('phone') }}"
                                class="form-control form-control-solid" required placeholder="Enter phone" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.carrier') }}:</label>
                            <select class="form-control form-control-solid" name="carrier">
                                <option value="TIGO">TIGO</option>
                                <option value="ENTEL">ENTEL</option>
                                <option value="VIVA">VIVA</option>
                            </select>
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
<div class="modal fade" id="userEditModal" tabindex="-1" role="dialog" aria-labelledby="userEditModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userEditModalLabel">{{ __('messages.edit_device') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="editForm" action="{{ url('admin/update/device') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <input type="hidden" name="device_id" id="device_id" />
                        <div class="form-group">
                            <label>{{ __('messages.device_name') }}:</label>
                            <input type="text" name="name" id="name" class="form-control form-control-solid"
                                value="Loading..." required placeholder="Loading..." />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.unique_id') }}:</label>
                            <input type="text" name="unique_identifier" id="unique_identifier"
                                class="form-control form-control-solid" required
                                placeholder="Enter unique identifier" />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.joining_date') !!}:</label>
                            <input type="text" name="phone" id="phone" class="form-control form-control-solid"
                                value="Loading..." required placeholder="Loading..." />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.carrier') }}:</label>
                            <select class="form-control form-control-solid" id="carrier" name="carrier">
                                <option value="TIGO">TIGO</option>
                                <option value="ENTEL">ENTEL</option>
                                <option value="VIVA">VIVA</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">{{ __('messages.update') }}</button>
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


<!--end::Content-->
@include('admin.includes.footer')

<script src="{{ asset('/assets/plugins/custom/datatables/datatables.bundle.js?v=7.0.5') }}"></script>
{{--
<script src="{{ asset('/assets/js/pages/crud/datatables/basic/paginations.js?v=7.0.5') }}"></script> --}}

<script>
    "use strict";
    // $('#userAddModal').modal('show');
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
            logo = new KTImageInput('kt_profile_avatar1');
        }

        return {
            // public functions
            init: function () {
                _initAside();
                _initForm();
            }
        };
    }();

    jQuery(document).ready(function () {
        KTProfile.init();
    });
    $("#users_main_menu").addClass("menu-item-open");
    $("#devies_menu").addClass("menu-item-active");

    $(document).on('click', '.edit-user', function () {
        let user = $(this).attr('device_id');
        // $("input[type=checkbox]").removeAttr('checked')
        $.ajax({
            url: "{{ url('admin/get/device') }}" + "/" + user,
            method: "GET",
            beforeSend: function () {
                $("#userEditModal").modal('show');
            },
            success: function (data) {
                $("#device_id").val(data.id)
                $("#name").val(data.name)
                $("#phone").val(data.device_contact)
                $("#carrier").val(data.carrier)
                $("#unique_identifier").val(data.unique_identifier)
            }
        });

    });
    $(document).on('click', '.delete-user', function () {
        let user = $(this).attr('device_id');
        $("#deleteUrl").attr('href', "{{ url('user/delete') }}" + "/" + user);
        $("#userDeleteModal").modal('show');
    });

    $(document).ready(function () {
        var table = $('#users_datatable').DataTable({
            paging: true,
            // pageLength : parseInt(vv),
            responsive: false,
            processing: false,
            serverSide: false,

            ajax: {
                url: "{{ url('/admin/devices') }}"
            },

            columns: [{
                "data": "id",
                "title": "#",
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            }, {
                data: 'name',
                title: '{{ __('messages.name') }}'
            }, {
                data: 'unique_identifier',
                title: '{{ __('messages.unique_id') }}'

            }, {
                data: 'device_contact',
                title: '{{ __('messages.contact') }}'
            }, {
                data: 'carrier',
                title: '{{ __('messages.carrier') }}'
            }, {
                data: "id",
                title: '{{ __('messages.action') }}',
                width: 150,
                render: function (data, type, row) {
                    let permission_icon =
                        '{{ asset('/assets/media/svg/icons/Communication/Shield-user.svg') }}'
                    let html = ''
                    html += '<div class="row">'
                    html += '<a href="javascript:;" device_id=' + data +
                        ' class="edit-user btn btn-sm btn-clean btn-icon mr-2" title="{{  __("messages.edit_details") }}">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "></path>	                                        <rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"></rect>	                                    </g>	                                </svg>	                            </span></a>'
                    // console.log(row.blocked);

                    if (row.blocked == 1) {
                        html +=
                            ' &nbsp;<a class="switch switch-sm switch-danger" title="blocked" device_id="' +
                            data +
                            '" href="javascript:;" > <label> <input class="block-customer" type="checkbox" checked="checked" name="status" /> <span></span> </label> </a> '
                    } else {
                        html += ' &nbsp;<a  device_id="' + data +
                            '" title="un-blocked" class="switch switch-sm " href="javascript:;" > <label> <input class="block-customer" type="checkbox"   name="status" /> <span></span> </label> </a>'
                    }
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
            buttons: [{
                extend: 'pdfHtml5',
                text: '{{ __('messages.export') }}',
                title: $('h3').text(),
                orientation: 'landscape',
                pageSize: 'LEGAL',
                exportOptions: {
                    columns: ':visible:not(:last-child)'
                },
                customize: function (doc) {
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
                    columns: ':visible:not(:last-child)',
                },
            }, {
                extend: 'excel',
                text: '{{ __('messages.Excel') }}',
                title: $('h3').text(),
                exportOptions: {
                    columns: ':visible:not(:last-child)'
                }
            },
            {
                extend: 'copy',
                text: '{{ __('messages.Copy') }}',
                title: $('h3').text(),
                exportOptions: {
                    columns: ':visible:not(:last-child)'
                }
            }

            ],

        });

    });
</script>
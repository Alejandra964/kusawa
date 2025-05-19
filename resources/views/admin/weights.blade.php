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
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5"> {{ __('messages.weights') }}</h5>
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
                                <a class="dropdown-item" href="{{ url('admin/maintenance/technician') }}">
                                    {{ __('messages.maintenance_technician') }}</a>
                                {{-- <a class="dropdown-item" href="{{ url('admin/operational/productivity') }}">{{__('messages.productivity')}}</a>
                                <a class="dropdown-item "
                                    href="{{ url('admin/operational/security') }}">{{ __('messages.security') }}</a> --}}
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  mx-2 rounded-0" href="{{ url('admin/shifts') }}" role="button"
                                aria-haspopup="true">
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
                            <a class="nav-link" href="{{ url('admin/devices') }}" role="button"
                                aria-haspopup="true">
                                {{ __('messages.devices') }}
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
                            <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#"
                                role="button" aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.inspections') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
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
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle active bg-primary text-white"
                                data-toggle="dropdown" href="#" role="button" aria-haspopup="true"
                                aria-expanded="false">
                                {{ __('messages.scoring') }}
                            </a>
                            <span class="mx-2 text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="16"
                                    height="16" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="0"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h13M12 5l7 7-7 7" />
                                </svg>{{ __('messages.weights') }}</span>


                            <div class="dropdown-menu">
                                <a class="dropdown-item active" href="{{ url('admin/weights') }}">
                                    {{ __('messages.weights') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/limits') }}">
                                    {{ __('messages.limits') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/parameters') }}">
                                    {{ __('messages.parameters') }}</a>
                            </div>
                        </li>
                        <!-- <li class="nav-item ">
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
                        <h3 class="card-label">{{ __('messages.weights') }}</h3>
                        {{-- <span class="d-block text-muted pt-2 font-size-sm">User management made easy</span></h3> --}}
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->

                        <button data-toggle="modal" data-target="#editModal"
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
                            </span>{{ __('messages.edit') }}
                        </button>

                        <!--end::Button-->
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">
                    <!--begin: Datatable-->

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
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">{{ __('messages.update_weights') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" action="{{ url('admin/update/weight') }}" method="POST"
                    enctype="multipart/form-data" id="shiftForm">
                    @csrf
                    <div class="card-body row">

                        <div class="form-group col-md-6">
                            <label>{{ __('messages.impacts') }}:</label>
                            <input type="number" name="impacts" class="form-control "
                                value="{{ $data['impacts'] }}" required />
                        </div>
                        <div class="form-group col-md-6">
                            <label>{{ __('messages.daily_checklist') }}:</label>
                            <input type="number" name="daily_checklist" class="form-control "
                                value="{{ $data['daily_checklist'] }}" required />
                        </div>
                        <div class="form-group col-md-6">
                            <label>{{ __('messages.speeding') }}:</label>
                            <input type="number" name="speeding" class="form-control "
                                value="{{ $data['speeding'] }}" required />
                        </div>
                        <div class="form-group col-md-6">
                            <label>{{ __('messages.idling') }}:</label>
                            <input type="number" name="idling" class="form-control "
                                value="{{ $data['idling'] }}" required />
                        </div>
                        <div class="form-group col-md-6">
                            <label>{{ __('messages.hardBraking') }}:</label>
                            <input type="number" name="hardBraking" class="form-control "
                                value="{{ $data['hardBraking'] }}" required />
                        </div>
                        <div class="form-group col-md-6">
                            <label>{{ __('messages.hardCornering') }}:</label>
                            <input type="number" name="hardCornering" class="form-control "
                                value="{{ $data['hardCornering'] }}" required />
                        </div>
                        <div class="form-group col-md-6">
                            <label>{{ __('messages.excessiveAcceleration') }}:</label>
                            <input type="number" name="excessiveAcceleration" class="form-control "
                                value="{{ $data['excessiveAcceleration'] }}" required />
                        </div>
                        <div class="form-group col-md-6">
                            <label>{{ __('messages.documentation') }}:</label>
                            <input type="number" name="documentation" class="form-control "
                                value="{{ $data['documentation'] }}" required />
                        </div>

                    </div>
                    <div class="card-footer">
                        <button type="submit" id="submit_button"
                            class="btn btn-primary mr-2">{{ __('messages.submit') }}</button>
                        <button type="reset" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('messages.cancel') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@include('admin.includes.footer')

<script src="{{ asset('/assets/plugins/custom/datatables/datatables.bundle.js?v=7.0.5') }}"></script>

<script>
    "use strict";



    $("#users_main_menu").addClass("menu-item-open");
    $("#scoring_menu").addClass("menu-item-open");
    $("#scoring_menu").addClass("menu-item-active");
    $("#performance_equipment_menu").addClass("subsection-active-menu");
 
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('shiftForm');
        const inputs = form.querySelectorAll('input[type="number"]');

        form.addEventListener('submit', function(e) {
            let sum = 0;

            // Calculate the sum of all input values
            inputs.forEach(input => {
                sum += parseInt(input.value) || 0; // If the value is empty, treat it as 0
            });

            // Check if the sum is equal to 100
            if (sum !== 100) {
                e.preventDefault(); // Prevent form submission
                toastr.error('The total sum of all fields must be 100. Current sum is: ' + sum);
            }
        });
    });

    var types = {
        impacts: "{{ __('messages.impacts') }}",
        daily_checklist: "{{ __('messages.daily_checklist') }}",
        speeding: "{{ __('messages.speeding') }}",
        idling: "{{ __('messages.idling') }}",
        hardBraking: "{{ __('messages.hardBraking') }}",
        hardCornering: "{{ __('messages.hardCornering') }}",
        excessiveAcceleration: "{{ __('messages.excessiveAcceleration') }}",
        documentation: "{{ __('messages.documentation') }}"
    }

    $(document).ready(function() {
        var table = $('#shifts_datatable').DataTable({
            paging: true,
            // pageLength : parseInt(vv),
            responsive: false,
            processing: false,
            serverSide: false,

            ajax: {
                url: "{{ url('admin/weights') }}"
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
                render: function(data) {
                    return types[data];
                }
            }, {
                data: 'value',
                title: '{{ __('messages.weight') }}'
            }, ],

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

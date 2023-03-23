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
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Forklift</h5>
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
                        <h3 class="card-label">Forklifts
                            {{-- <span class="d-block text-muted pt-2 font-size-sm">Forklifts made easy</span> --}}
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->

                        <button data-toggle="modal" data-target="#forkliftAddModal"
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
                            </span>Register Forklift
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
                <h5 class="modal-title" id="forkliftAddModalLabel">Add Forklift</h5>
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
                            <label>Make</label>
                            <input type="text" name="make" class="form-control form-control-solid" required
                                placeholder="Enter Manufacturer Company Name" />
                        </div>
                        <div class="form-group">
                            <label>Model</label>
                            <input type="model" name="model" class="form-control form-control-solid" required
                                placeholder="Enter Model Name" />
                        </div>

                        <div class="form-group">
                            <label>Registration Date</label>
                            <input type="date" name="reg_date" class="form-control form-control-solid" required
                                placeholder="Enter Registration Date" />
                        </div>

                        <div class="form-group">
                            <label>Registration#</label>
                            <input type="Text" name="reg_no" class="form-control form-control-solid" required
                                placeholder="Enter phone" />
                        </div>

                        <div class="form-group">
                            <label>Assign Company:</label>
                            <select class="form-control form-control-solid" name="company_id" id="forklift_create">
                                <option>Not Assigned</option>
                                @foreach ($companies as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Assign Warehouse:</label>
                            <select class="form-control form-control-solid" name="warehouse_id" id="warhouse_create">
                                <option>--- Select Company First ---</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Assign Device:</label>

                            <select class="form-control form-control-solid" name="device_id">
                                <option>Not Assigned</option>
                                @foreach ($devices as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Assign Driver:</label>

                            <select class="form-control form-control-solid" name="operator_id">
                                <option>Not Assigned</option>
                                @foreach ($drivers as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">Register</button>
                        <button type="reset" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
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
<div class="modal fade" id="forkliftEditModal" tabindex="-1" role="dialog" aria-labelledby="forkliftEditModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="forkliftEditModalLabel">Edit Forklift</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="editForm" action="{{ url('admin/update/forklift') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="hidden_id" id="hidden_forklift_id"/> 
                    <div class="card-body">
                        <div class="form-group">
                            <label>Make</label>
                            <input type="text" name="make" id="make"
                                class="form-control form-control-solid" required
                                placeholder="Enter Manufacturer Company Name" />
                        </div>
                        <div class="form-group">
                            <label>Model</label>
                            <input type="model" name="model" id="model"
                                class="form-control form-control-solid" required placeholder="Enter Model Name" />
                        </div>

                        <div class="form-group">
                            <label>Registration Date</label>
                            <input type="date" name="reg_date" id="reg_date"
                                class="form-control form-control-solid" required
                                placeholder="Enter Registration Date" />
                        </div>

                        <div class="form-group">
                            <label>Registration#</label>
                            <input type="Text" name="reg_no" id="reg_no"
                                class="form-control form-control-solid" required placeholder="Enter phone" />
                        </div>

                        <div class="form-group">
                            <label>Assign Company:</label>
                            <select class="form-control form-control-solid" name="company_id" id="company_id">
                                <option>Not Assigned</option>
                                @foreach ($companies as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Assign Warehouse:</label>
                            <select class="form-control form-control-solid" name="warehouse_id" id="ware_house_id">
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Assign Device:</label>

                            <select class="form-control form-control-solid" id="device_id" name="device_id">
                                <option>Not Assigned</option>
                                @foreach ($devices as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Assign Operator:</label>
                            <select class="form-control form-control-solid" id="operator_id" name="operator_id">
                                <option>Not Assigned</option>
                                @foreach ($drivers as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">Update</button>
                        <button type="reset" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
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
                <h5 class="modal-title" id="forkliftDeleteModalLabel">Delete forklift</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure to delete this forklift ? </p>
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
@include('admin.includes.footer')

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
    $("#forklifts_menu").addClass("menu-item-active");

    $('#forklift_create').on('change', function() {
        var value = this.value;
        $.ajax({
            url: "{{ url('admin/get/company/warehouses') }}" + "/" + value,
            method: "GET",
            success: function(response) {
                var options = '';
                if (response.length == 0 && selctedOption == null) {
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
    });


    $(document).on('click', '.edit-forklift', function() {
        let user = $(this).attr('forklift_id');
        // $("input[type=checkbox]").removeAttr('checked')
        $.ajax({
            url: "{{ url('admin/get/forklift') }}" + "/" + user,
            method: "GET",
            beforeSend: function() {
                $("#forkliftEditModal").modal('show');
            },
            success: function(data) {
                
                $("#hidden_forklift_id").val(data['forklift'].id);
                var options = '';
                if (data['warehouses'].length == 0 && selctedOption == null) {
                    options += '<option> No Warehouse Available </option>';
                } else {
                    options += '<option>---Select Warehouse---</option>';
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
                $("#city").val(data['forklift'].city)


                $('#device_id').append('<option value="' + data['device'].id +
                    '" selected="selected">' + data['device'].name + '</option>');


                $("#device_id").val(data['forklift'].device_id)
                $("#company_id").val(data['forklift'].company_id)


                if (data['operator'] != undefined) {
                    $('#operator_id').append('<option value="' + data['operator'].id +
                    '" selected="selected">' + data['operator'].name + '</option>');
                }
            



                $("#operator_id").val(data['forklift'].operator_id)
                $("#reg_no").val(data['forklift'].reg_no)
                $("#reg_date").val(data['forklift'].reg_date)
            }
        });

    });
    // $(document).on('click', '.delete-user', function() {
    //     let user = $(this).attr('forklift_id');
    //     $("#deleteUrl").attr('href', "{{ url('user/delete') }}" + "/" + user);
    //     $("#forkliftDeleteModal").modal('show');
    // });

    $(document).ready(function() {
        var table = $('#forklift_datatable').DataTable({
            paging: true,
            // pageLength : parseInt(vv),
            responsive: false,
            processing: false,
            serverSide: false,

            ajax: {
                url: "{{ url('/admin/forklifts') }}"
            },

            columns: [{
                "data": "id",
                "title": "#",
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            }, {
                data: 'make',
                title: 'Make'

            }, {
                data: 'model',
                title: 'Model'
            }, {
                data: 'reg_date',
                title: 'Registration&nbsp;Date'

            }, {
                data: 'device_id',
                title: 'Device',
                render: function(data, type, row) {
                    if (row.device == null) {
                        return "<span class=''>Not Assigned</span>"
                    } else {
                        return row.device.name
                    }
                }
            }, {
                data: 'warehouse_id',
                title: 'Warehouse',
                render: function(data, type, row) {
                    if (row.warehouse == null) {
                        return "<span class=''>Not Assigned</span>"
                    } else {
                        return row.warehouse.name
                    }
                }
            }, {
                data: 'reg_no',
                title: 'Registration#'

            }, {
                data: 'company_id',
                title: 'Company',
                render: function(data, type, row) {
                    if (row.company == null) {
                        return "<span class=''>Not Assigned</span>"
                    } else {
                        return row.company.name
                    }
                }

            }, {
                data: 'operator_id',
                title: 'Operator'

            }, {
                data: "id",
                title: "Action",
                width: 150,
                render: function(data, type, row) {
                    let permission_icon =
                        '{{ asset('/assets/media/svg/icons/Communication/Shield-user.svg') }}'
                    let html = ''
                    html += '<div class="row">'
                    html += '<a href="javascript:;" forklift_id=' + data +
                        ' class="edit-forklift btn btn-sm btn-clean btn-icon mr-2" title="Edit details">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "></path>	                                        <rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"></rect>	                                    </g>	                                </svg>	                            </span></a>'
                    // console.log(row.blocked);

                    if (row.blocked == 1) {
                        html +=
                            ' &nbsp;<a class="switch switch-sm switch-danger" title="blocked" forklift_id="' +
                            data +
                            '" href="javascript:;" > <label> <input class="block-customer" type="checkbox" checked="checked" name="status" /> <span></span> </label> </a> '
                    } else {
                        html += ' &nbsp;<a  forklift_id="' + data +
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
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'pdfHtml5',
                    text: 'Export PDF',
                    title: $('h3').text(),
                    orientation: 'landscape',
                    pageSize: 'LEGAL',
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    },
                    customize: function(doc) {
                        doc.content[1].table.widths = Array(doc.content[1].table.body[0]
                            .length + 1).join('*').split('');
                        doc.defaultStyle.alignment = 'center';
                        doc.styles.tableHeader.alignment = 'center';

                    },

                }, {
                    extend: 'print',
                    text: 'Print PDF',
                    title: $('h3').text(),
                    // pageSize: 'LEGAL',
                    exportOptions: {
                        columns: ':visible:not(:last-child)',
                    },
                }, {
                    extend: 'excel',
                    text: window.csvButtonTrans,
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    }
                },
                {
                    extend: 'copy',
                    text: window.csvButtonTrans,
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    }
                }

            ],

        });
    });
</script>

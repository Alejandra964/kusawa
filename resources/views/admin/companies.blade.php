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
                        <h3 class="card-label">{{ __('messages.companies') }}
                            {{-- <span class="d-block text-muted pt-2 font-size-sm">Companies made easy</span> --}}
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
                            </span>{{ __('messages.register_company') }}
                        </button>

                        <!--end::Button-->
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">






                    <div class="row">
                        <div class="col-xl-4">
                            <!--begin::Stats Widget 13-->
                            <a href="#"
                                class="card card-custom  card-stretch gutter-b"
                                style="background: #1376d9">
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
                                        {{ $totalCompanies }}</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">{{ __('messages.total_companies') }}
                                    </div>
                                </div>
                                <!--end::Body-->
                            </a>
                            <!--end::Stats Widget 13-->
                        </div>

                    </div>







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
                <h5 class="modal-title" id="userAddModalLabel">{{ __('messages.add_company') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" action="{{ url('admin/register/company') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>{{ __('messages.company_name') }}:</label>
                            <input type="text" name="name" class="form-control form-control-solid" required
                                placeholder="Enter full name" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.email_address') }}:</label>
                            <input type="email" name="email" class="form-control form-control-solid" required
                                placeholder="Enter email" />
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.phone') }}:</label>
                            <input type="text" name="phone" class="form-control form-control-solid" required
                                placeholder="Enter phone" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.address') }}:</label>
                            <textarea name="address" id="address" class="form-control form-control-solid" required
                                placeholder="Enter Address">
                            </textarea>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 col-form-label">{{ __('messages.logo') }}</label>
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
                                <span class="form-text text-muted">{{ __('messages.allowed_file') }}.</span>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">{{ __('messages.register') }}</button>
                        <button type="reset" class="btn btn-secondary" data-dismiss="modal">{{ __('messages.cancel') }}</button>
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
                <h5 class="modal-title" id="userEditModalLabel">{{ __('messages.edit_company') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="editForm" action="{{ url('admin/update/company') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <input type="hidden" name="user_id" id="user_id" />
                        <div class="form-group">
                            <label>{{ __('messages.company_name') }}:</label>
                            <input type="text" name="name" id="name"
                                class="form-control form-control-solid" value="Loading..." required
                                placeholder="Loading..." />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.email_address') }}:</label>
                            <input type="email" name="email" id="email"
                                class="form-control form-control-solid" value="Loading..." required
                                placeholder="Loading..." />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.phone') }}:</label>
                            <input type="text" name="phone" id="phone"
                                class="form-control form-control-solid" value="Loading..." required
                                placeholder="Loading..." />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.address') }}:</label>
                            <textarea name="address" id="address" class="form-control form-control-solid" value="Loading..." required
                                placeholder="Loading...">
                                </textarea>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 col-form-label">{{ __('messages.logo') }}</label>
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
                                    <span
                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                        data-action="cancel" data-toggle="tooltip" title=""
                                        data-original-title="Cancel avatar">
                                        <i class="ki ki-bold-close icon-xs text-muted"></i>
                                    </span>
                                    {{-- <span
                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                        data-action="remove" data-toggle="tooltip" title=""
                                        data-original-title="Remove avatar">
                                        <i class="ki ki-bold-close icon-xs text-muted"></i>
                                    </span> --}}
                                </div>
                                <span class="form-text text-muted">{{ __('messages.allowed_file') }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">{{ __('messages.update') }}</button>
                        <button type="reset" class="btn btn-secondary" data-dismiss="modal">{{ __('messages.cancel') }}</button>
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
                <p>{{ __('messages.sure_del_user') }}</p>
            </div>
            <div class="modal-footer">
                <a id="deleteUrl" class="btn btn-primary font-weight-bold">{{ __('messages.yes') }}</a>
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">{{ __('messages.Close') }}</button>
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
    $("#companies_menu").addClass("menu-item-active");

    $(document).on('click', '.edit-user', function() {
        let user = $(this).attr('user_id');
        // $("input[type=checkbox]").removeAttr('checked')
        $.ajax({
            url: "{{ url('admin/get/company') }}" + "/" + user,
            method: "GET",
            beforeSend: function() {
                $("#userEditModal").modal('show');
            },
            success: function(data) {
                $("#user_id").val(data.id)
                $("#name").val(data.name)
                $("#email").val(data.email)
                $("#selectWarehouse").val(data.warehouse_id)
                $("#phone").val(data.contact_no)
                // $("#address").val(data.address)
                $("textarea#address").text(data.address);
                // console.log(data.logo);
                $(".logo").css('background-image', 'url(' + '/assets/media/company-profile-images' +
                    '/' + data.logo + ')');
            }
        });

    });
    $(document).on('click', '.delete-user', function() {
        let user = $(this).attr('user_id');
        $("#deleteUrl").attr('href', "{{ url('user/delete') }}" + "/" + user);
        $("#userDeleteModal").modal('show');
    });
    $(document).on('click', '.change-pass', function() {
        let user = $(this).attr('user_id');
        $("#changePassUser").val(user);
        $("#passChangeModal").modal('show');
    });
    $(document).ready(function() {
        var table = $('#users_datatable').DataTable({
            paging: true,
            // pageLength : parseInt(vv),
            responsive: false,
            processing: false,
            serverSide: false,

            ajax: {
                url: "{{ url('/admin/companies') }}"
            },

            columns: [{
                "data": "id",
                "title": "#",
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            }, {
                data: 'logo',
                title: '{{ __('messages.logo') }}'

            }, {
                data: 'name',
                title: '{{ __('messages.name') }}'
            }, {
                data: 'email',
                title: '{{ __('messages.email') }}'

            }, {
                data: 'contact_no',
                title: '{{ __('messages.contact') }}'
            }, {
                data: 'address',
                title: '{{ __('messages.address') }}'

            }, {
                data: "id",
                title: "{{ __('messages.action') }}",
                width: 150,
                render: function(data, type, row) {
                    let permission_icon =
                        '{{ asset('/assets/media/svg/icons/Communication/Shield-user.svg') }}'
                    let html = ''
                    html += '<div class="row">'
                    html += '<a href="javascript:;" user_id=' + data +
                        ' class="edit-user btn btn-sm btn-clean btn-icon mr-2" title="Edit details">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "></path>	                                        <rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"></rect>	                                    </g>	                                </svg>	                            </span></a>'
                    // console.log(row.blocked);

                    if (row.blocked == 1) {
                        html +=
                            ' &nbsp;<a class="switch switch-sm switch-danger" title="blocked" user_id="' +
                            data +
                            '" href="javascript:;" > <label> <input class="block-customer" type="checkbox" checked="checked" name="status" /> <span></span> </label> </a> '
                    } else {
                        html += ' &nbsp;<a  user_id="' + data +
                            '" title="un-blocked" class="switch switch-sm " href="javascript:;" > <label> <input class="block-customer" type="checkbox"   name="status" /> <span></span> </label> </a>'
                    }


                    let url = "{{url('admin/company/overview')}}" + "/" + data;
                    html += '<a href="' + url +'" class="btn btn-sm btn-clean btn-icon" title="View Orders"><span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Visible.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1"> <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">        <rect x="0" y="0" width="24" height="24"/>        <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>        <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>    </g></svg><!--end::Svg Icon--></span> </a>'
                   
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
                    text: '{{ __('messages.export') }}',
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
        $(document).on('change', '.switch', function() {
            var id = $(this).attr('user_id');
            console.log($(this).find('[class*="block-customer"]'))
            if ($(this).find('[class*="block-customer"]').is(':checked')) {
                console.log("Add")
                $(this).attr('title', 'blocked')

                $(this).addClass('switch-danger')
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
                url: "{{ url('/admin/company-status') }}" + "/" + id,
                success: function(response) {
                    toastr.success(response)
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
    });
</script>

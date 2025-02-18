@include('user.include.sidebar')
@include('user.include.header')

<style>
    #emailInputContainer {
        border-bottom: 1px solid #13e1e1;
        border-radius: 5px;
        display: inline-block;
        padding: 10px;
        color: #555;
        width: 80%;
    }

    .highlight-email {
        background-color: #ffff99;
        padding: 2px 5px;
        border-radius: 3px;
        margin: 2px;
        display: inline-block;
    }

    .tag {
        display: inline-block;
        margin: 2px;
        padding: 2px 5px;
        background-color: #f1f1f1;
        border-radius: 3px;
    }

    .remove {
        cursor: pointer;
        margin-left: 5px;
        color: #ff0000;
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
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">{{ __('messages.postQuery') }}</h5>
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
                            <a class="nav-link h-100 dropdown-toggle active"
                                data-toggle="dropdown" href="#" role="button" aria-haspopup="true"
                                aria-expanded="false">
                                {{ __('messages.users') }}
                            </a>
                            <span class="mx-2 text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="0"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <!-- <path d="M5 12h13M12 5l7 7-7 7" /> -->
                                </svg>
                                <!-- {{ __('messages.maintenance_technician') }} -->
                            </span>

                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ url('admin/users') }}">
                                    {{ __('messages.user_managment') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/operators') }}">
                                    {{ __('messages.operator') }}</a>
                                <a class="dropdown-item active" href="{{ url('admin/maintenance/technician') }}">
                                    {{ __('messages.maintenance_technician') }}</a>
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
                                <a class="dropdown-item" href="{{ url('admin/inspections/groups') }}">
                                    Inspection Groups
                                </a>
                                <a class="dropdown-item" href="{{ url('admin/custom/inspections') }}">
                                    {{ __('messages.custom_inspections') }}
                                </a>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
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
                            <a class="nav-link bg-primary text-white" href="{{ url('admin/post/query') }}" role="button" aria-haspopup="true">
                                {!! __('messages.post_query') !!}
                            </a>
                            <span class="mx-2 text-muted"></span>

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
                <div class="card-body " style="overflow: auto;">
                    <div class="row">
                        <div class="col-xl-3">
                            <a href="#" class="card card-custom  card-stretch gutter-b" style="background: #6b869b">
                                <div class="card-body">
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ $postQuery }}
                                    </div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ __('messages.total_check') }}
                                    </div>
                                </div>
                                <!--end::Body-->
                            </a>
                        </div>
                        <!-- <div class="col-xl-7"></div>
                        <div class="col-xl-2">
                            <button class="btn text-light emails-btn"
                                style="background: #6b869b">{{ __('messages.emails') }}</button>
                        </div> -->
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


<div class="modal fade" id="checkPostQueryModal" tabindex="-1" role="dialog" aria-labelledby="checkPostQueryModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="checkPostQueryModalLabel">{{ __('messages.check') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <form action="{{ url('admin/update/post/query/check') }}" method="POST">
                @csrf
                <div class="modal-body">

                    <p>{{ __('messages.check_post_query') }}</p>

                </div>
                <div class="modal-footer">
                    <input type="hidden" id="postQueryId" name="postquery_id" />
                    <input type="submit" class="btn btn-primary font-weight-bold" value="{{ __('messages.yes') }}" />
                    <button type="button" class="btn btn-light-primary font-weight-bold"
                        data-dismiss="modal">{{ __('messages.no') }}</button>
                </div>
            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="saveEmailsModal" tabindex="-1" role="dialog" aria-labelledby="saveEmailsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="saveEmailsModalLabel">{{ __('messages.emails') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <form action="{{ url('admin/save/operator/emails') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div id="emailInputContainer" name="emailInputContainer" tabindex="0"
                        data-emails="{{ json_encode($emails) }}"></div>
                    <input type="hidden" name="emails" id="hiddenEmailsInput">
                </div>
                <div class="modal-footer">
                    <input type="submit" class="btn btn-primary font-weight-bold" value="{{ __('messages.yes') }}" />
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">
                        {{ __('messages.no') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('user.include.footer')

<script src="{{ asset('/assets/plugins/custom/datatables/datatables.bundle.js?v=7.0.5') }}"></script>

<script>
    "use strict";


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
    $("#maintenance_menu").addClass("menu-item-active");
    $("#users_main_menu").addClass("menu-item-active");

    $(document).ready(function () {
        var table = $('#maintenance_datatable').DataTable({
            paging: true,
            // pageLength : parseInt(vv),
            responsive: false,
            processing: false,
            serverSide: false,

            ajax: {
                url: "{{ url('admin/post/query') }}"
            },

            columns: [{
                "data": "id",
                "title": "#",
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: 'user',
                title: '{{ __("messages.operators") }}',
                render: function (data, type, row) {
                    return data.name ?? '-';
                }
            },
            {
                data: 'user',
                title: '{{ __("messages.company") }}',
                render: function (data, type, row) {
                    return data.company ? data.company.name : '-';
                }
            },
            {
                data: 'title',
                title: '{{ __("messages.title") }}',
            },
            {
                data: 'description',
                title: '{{ __("messages.description") }}',
            },
            {
                data: "id",
                title: '{{ __('messages.action') }}',
                width: 150,
                render: function (data, type, row) {
                    let html = ''

                    html += '&nbsp;<a href="javascript:;" query_id=' + data + ' class="check_query btn btn-sm btn-clean btn-icon" title="{{ __('messages.update_status') }}">	 <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\Shopping\Settings.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">        <rect opacity="0.200000003" x="0" y="0" width="24" height="24"/>        <path d="M4.5,7 L9.5,7 C10.3284271,7 11,7.67157288 11,8.5 C11,9.32842712 10.3284271,10 9.5,10 L4.5,10 C3.67157288,10 3,9.32842712 3,8.5 C3,7.67157288 3.67157288,7 4.5,7 Z M13.5,15 L18.5,15 C19.3284271,15 20,15.6715729 20,16.5 C20,17.3284271 19.3284271,18 18.5,18 L13.5,18 C12.6715729,18 12,17.3284271 12,16.5 C12,15.6715729 12.6715729,15 13.5,15 Z" fill="#000000" opacity="0.3"/>        <path d="M17,11 C15.3431458,11 14,9.65685425 14,8 C14,6.34314575 15.3431458,5 17,5 C18.6568542,5 20,6.34314575 20,8 C20,9.65685425 18.6568542,11 17,11 Z M6,19 C4.34314575,19 3,17.6568542 3,16 C3,14.3431458 4.34314575,13 6,13 C7.65685425,13 9,14.3431458 9,16 C9,17.6568542 7.65685425,19 6,19 Z" fill="#000000"/>    </g></svg><!--end::Svg Icon--></span>	                        </a>'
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

    $(document).on('click', '.check_query', function () {
        let id = $(this).attr('query_id');
        $("#postQueryId").val(id);
        $('#checkPostQueryModal').modal('show')
    });

    $(document).on('click', '.emails-btn', function () {
        $('#saveEmailsModal').modal('show')
    });


    document.addEventListener("DOMContentLoaded", function () {
        const emailInputContainer = document.getElementById('emailInputContainer');
        const form = document.querySelector('form');

        if (!emailInputContainer) {
            console.error("emailInputContainer is missing in the DOM.");
            return;
        }

        let locationEmails = [];

        const emailString = emailInputContainer.getAttribute('data-emails');

        let cleanedString = emailString.replace(/[\[\]"]/g, '');

        let emails = cleanedString.split(',').map(email => email.trim());

        emails.forEach(email => {
            const tag = createTag(email);
            emailInputContainer.appendChild(tag);
        });

        function createTag(text) {
            if (locationEmails.length >= 3) {
                toastr.error("You can only add up to 3 emails.");
                return;
            }

            const tag = document.createElement('span');
            tag.classList.add('tag', 'highlight-email');
            tag.innerText = text;

            locationEmails.push(text);
            updateHiddenInput();

            const remove = document.createElement('span');
            remove.classList.add('remove');
            remove.innerText = " x";
            tag.append(remove);

            remove.addEventListener('click', () => {
                const index = locationEmails.indexOf(text);
                if (index !== -1) {
                    locationEmails.splice(index, 1);
                    updateHiddenInput();
                }
                tag.remove();
            });

            return tag;
        }

        function createNewInput(container) {
            if (locationEmails.length >= 3) {
                toastr.error("You can only add up to 3 emails.");
                return;
            }

            const newInput = document.createElement('input');
            newInput.setAttribute('type', 'email');
            newInput.setAttribute('placeholder', 'Enter email');
            newInput.classList.add('tempinput', 'form-control');
            container.appendChild(newInput);
            newInput.focus();

            newInput.addEventListener('blur', () => {
                const email = newInput.value.trim();
                if (email.length > 0 && locationEmails.length < 3) {
                    const tag = createTag(email);
                    container.appendChild(tag);
                }
                newInput.remove();
            });
        }

        function updateHiddenInput() {
            const hiddenInput = document.getElementById('hiddenEmailsInput');
            if (hiddenInput) {
                hiddenInput.value = locationEmails.join(',');
            }
        }

        emailInputContainer.addEventListener('click', () => createNewInput(emailInputContainer));

        form.addEventListener('submit', function () {
            updateHiddenInput();
        });
    });
</script>
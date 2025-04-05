@include('user.include.sidebar')
@include('user.include.header')

<style>
    .datainputs {
        margin-top: 20px;
    }

    .datainputs input {
        font-size: 18px;
        line-height: 21px;
        color: #3D3D3D;
        height: 50px;
        padding: 0px 20px;
        border-radius: 5px;
        border: 1px solid #ddd;
        box-shadow: 0px 0px 1px #D8D8D8;
        margin: 0px 30px 20px 0px !important;
    }

    input:focus {
        outline: none;
    }

    .add_input,
    .inputRemove {
        display: inline-block;
        color: #3d3d3d;
        text-align: center;
        text-decoration: none;
        width: auto;
        height: 40px;
        line-height: 40px;
        border: 2px solid #3d3d3d;
        padding: 0px 15px;
        border-radius: 5px;
    }

    .inputRemove {
        cursor: pointer;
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
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">{{ __('messages.companies') }}</h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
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
                            <span class="mx-2 text-muted"></span>

                            <div class="dropdown-menu">
                                <a class="dropdown-item " href="{{ url('users') }}">
                                    {{ __('messages.user_managment') }}</a>
                                <a class="dropdown-item" href="{{ url('operators') }}">
                                    {{ __('messages.operator') }}</a>
                                <a class="dropdown-item" href="{{ url('maintenance/technician') }}">
                                    {{ __('messages.maintenance_technician') }}</a>
                                {{-- <a class="dropdown-item"
                                    href="{{ url('operational/productivity') }}">{{__('messages.productivity')}}</a>
                                <a class="dropdown-item " href="{{ url('operational/security') }}">{{
                                    __('messages.security') }}</a> --}}
                            </div>
                        </li>
                        {{-- text-white mx-2 bg-primary rounded-0 --}}
                        <li class="nav-item">
                            <a class="nav-link " href="{{ url('/shifts') }}" role="button" aria-haspopup="true">
                                {{ __('messages.shifts') }}
                            </a>
                            <span class="mx-2 text-muted"></span>

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('warehouses') }}" role="button" aria-haspopup="true">
                                {!! __('messages.warehouse') !!}
                            </a>
                            <span class="mx-2 text-muted"></span>

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link  mx-2  rounded-0" href="{{ url('forklifts') }}" role="button"
                                aria-haspopup="true">
                                {{ __('messages.forklifts') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " href="{{ url('/maintenance') }}" role="button" aria-haspopup="true">
                                {{ __('messages.maintenance') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle bg-primary text-light" data-toggle="dropdown"
                                href="#" role="button" aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.inspections') }}
                            </a>
                            <span class="mx-2 text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="0"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h13M12 5l7 7-7 7" />
                                </svg>{{ __('messages.type') }} 1</span>

                            <div class="dropdown-menu">
                                <!-- Routine Inspections with Popover -->
                                <!-- <a class="dropdown-item" href="#" id="routinePopover" data-toggle="popover"
                                    data-html="true" data-content="
                                       <a class='text-center text-dark my-2' href='{{ url('/inspections/fuel') }}'>{{ __('messages.type') }} 1 </a><br>
                                       <a class='text-center text-dark my-2' href='{{ url('/inspections/electric') }}'>{{ __('messages.type') }} 2</a>
                                   ">
                                    {{ __('messages.routine_inspections') }}
                                </a> -->
                                <!-- Custom Inspections -->
                                <a class="dropdown-item" href="{{ url('/inspections/groups') }}">
                                    Inspection Groups
                                </a>
                                <a class="dropdown-item" href="{{ url('/custom/inspections') }}">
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
                                <a class="dropdown-item  " href="{{ url('weights') }}">
                                    {{ __('messages.weights') }}</a>
                                <a class="dropdown-item" href="{{ url('limits') }}">
                                    {{ __('messages.limits') }}</a>
                                <a class="dropdown-item" href="{{ url('parameters') }}">
                                    {{ __('messages.parameters') }}</a>
                            </div>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link mx-2  rounded-0" href="{{ url('post/query') }}"
                                role="button" aria-haspopup="true">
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
                        <h3 class="card-label">{{ __('messages.inspections') }}
                            {{-- <span class="d-block text-muted pt-2 font-size-sm">Warehouse management made
                                easy</span> --}}
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->

                        <button id="addUser" data-toggle="modal" data-target="#questionsModal"
                            class="btn font-weight-bolder text-white" style="background: #6b869b">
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
                            </span> {{ __('messages.question') }}
                        </button>

                        <!--end::Button-->
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">


                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable" id="inspections_datatable">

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

<div class="modal fade" id="questionsModal" tabindex="-1" role="dialog" aria-labelledby="warehouseAddModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="warehouseAddModalLabel">{{ __('messages.add') }}
                    {{ __('messages.inspections') }} {{ __('messages.question') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="addForm" action="{{ url('/update/inspection/questions') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="">Select Group</label>
                            <select name="group" id="group" class="form-control">
                                <option value="">-- Select Group --</option>
                                @foreach ($groups as $item)
                                    <option value="{{ $item->id }}" data-subgroups="{{ json_encode($item->subGroups) }}">
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Select Sub Group</label>
                            <select name="subgroup" id="subgroup" class="form-control">
                            </select>
                        </div>
                        <div id="req_input" class="datainputs">

                        </div>

                        <a href="javascript:void(0);" id="addmore" class="add_input border border-primary">
                            {{ __('messages.add') }} {{ __('messages.question') }}
                        </a>
                    </div>
                    <div class="card-footer">
                        <input type="hidden" name="ins_type" value="fuel">
                        <input type="submit" class="btn btn-primary mr-2" value="{{ __('messages.submit') }}" />
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>


<!--end::Content-->
@include('user.include.footer')

<script src="{{ asset('/assets/plugins/custom/datatables/datatables.bundle.js?v=7.0.5') }}"></script>
{{--
<script src="{{ asset('/assets/js/pages/crud/datatables/basic/paginations.js?v=7.0.5') }}"></script> --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.8.0/dist/leaflet.css"
    integrity="sha512-hoalWLoI8r4UszCkZ5kL8vayOGVae1oxXe/2A4AO6J9+580uKHDO3JdHb7NzwwzK5xr/Fs0W40kiNHxM9vyTtQ=="
    crossorigin="" />
<script src="https://unpkg.com/leaflet@1.8.0/dist/leaflet.js"
    integrity="sha512-BB3hKbKWOc9Ez/TAwyWxNXeoV9c1v6FIeYiBieIWkpLjauysF18NzgR1MBNBXf8/KABdlkX68nAhlwcDFLGPCQ=="
    crossorigin=""></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
<script>
    $("#inspection_menu").addClass("menu-item-active");
    $("#inspections_main_menu").addClass("menu-item-open");
    $("#inspections_sub_menu").attr('style', "");
    $("#users_main_menu").addClass("menu-item-active");

    $(document).ready(function () {

        var questionNo = {{ json_decode(count($questions)) }};
        // $("#addmore").click(function() {
        // $(document).on('click','#addmore',function(){
        //     questionNo++;
        //     $("#req_input").append(
        //         '<div class="required_inp"><label><h4>{{ __('messages.add_question') }}</h4></label><input class="form-control form-control" required placeholder=" {{ __('messages.enter') }} {{ __('messages.question') }}" name="question[]" type="text">' +
        //         '<input type="button" class="inputRemove btn btn-primary" style="height:40px; width: fit-content;" value="{{ __('messages.remove') }}"/></div>'
        //     );
        // });
        // $('body').on('click', '.inputRemove', function() {
        //     $(this).parent('div.required_inp').remove()
        // });

        $(document).on('click', '#addmore', function () {
            questionNo++;
            $("#req_input").append(
                `<div class="required_inp">
            <label>
                <h4>{{ __('messages.add_question') }}</h4>
            </label>
            <input class="form-control form-control" required placeholder="{{ __('messages.enter') }} {{ __('messages.question') }}"
                name="questions[${questionNo}][question]" type="text">
            <input type="hidden" name="questions[${questionNo}][id]" value="">
            <input type="button" class="inputRemove btn btn-primary" style="height:40px; width: fit-content;"
                value="{{ __('messages.remove') }}" />
        </div>`
            );
        });


        $(document).on('change', '#group', function () {
            let group = $(this).val();

            let subgroups = $("#group option:selected").attr('data-subgroups');
            subgroups = JSON.parse(subgroups)

            let select = '<option value="">-- Select sub group --</option>'
            subgroups.forEach(element => {
                select += ` <option value="${element.id}">${element.name}</option>`
            });
            $("#subgroup").html(select)
        })


        $(document).on('change', '#subgroup', function () {
            let subgroup = $(this).val();

            $.ajax({
                url: "{{ url('get/inspection/question/fuel') }}" + "/" + $("#group").val() + "/" +
                    subgroup,
                success: function (data) {
                    let questions = ''
                    data.questions.forEach((element, index) => {
                        questions += `  <div class="required_inp">
                                    <label>
                                        <h4>{{ __('messages.add_question') }}</h4>
                                    </label>
                                    <input class="form-control form-control" required
                                        placeholder="{{ __('messages.enter') }} {{ __('messages.question') }}"
                                        name="questions[${index}][question]" type="text" value="${element.question}">
                                    <input type="hidden" name="questions[${index}][id]" value="${element.id}">
                                    <input type="button" class="inputRemove btn btn-primary"
                                        style="height:40px; width: fit-content;" value="{{ __('messages.remove') }}" />
                                </div>
                                <br>`

                    });
                    $("#req_input").html(questions)
                }
            })
        })

        $('body').on('click', '.inputRemove', function () {
            $(this).parent('div.required_inp').remove()
        });
        var table = $('#inspections_datatable').DataTable({
            paging: true,
            responsive: false,
            processing: false,
            serverSide: false,
            columnDefs: [{
                orderable: false,
                targets: [0, 1, 2, 3, 4]
            }],
            ajax: {
                url: "{{ url('/inspections/fuel') }}"
            },

            columns: [{
                "data": "id",
                "title": "#",
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            }, {
                data: 'forklift_id',
                title: '{{ __('messages.forklift_re') }}',
                render: function (data, type, row) {
                    if (row.forklift == null) {
                        return "<span class='text-danger'>Not Assigned</span>"
                    } else {
                        return row.forklift.reg_no
                    }
                }
            }, {
                data: 'operator_id',
                title: '{{ __('messages.operator') }}',
                render: function (data, type, row) {
                    if (row.operator == null) {
                        return "<span class='text-danger'>Not Assigned</span>"
                    } else {
                        return row.operator.name
                    }
                }

            },
            // {
            //     data: 'group',
            //     title: 'Group',
            //     render: function(data, type, row) {
            //         if (data == null) {
            //             return "<span class='text-danger'>No Group</span>"
            //         } else {
            //             return `<span class='font-weight-bold'>Group:${data.name}</span><br><span class='font-weight-bold'>Sub Group:${row.subgroup.name}</span>`
            //         }
            //     }

            // },
            {
                data: 'bad',
                title: '{{ __('messages.observations') }}',
                render: function (data, type, row) {
                    let html =
                        '<span class="text-success">{{ __('messages.observation') }}</span>'
                    if (data.length > 0) {
                        html =
                            '<span class="text-danger">{{ __('messages.with_observation') }}</span>'
                    }
                    return html
                }

            }, {
                data: 'shift',
                title: '{{ __('messages.shift') }}',
            }, {
                data: 'shift_hours',
                title: '{{ __('messages.hourometer') }}'
            }, {
                data: 'created_at',
                title: '{{ __('messages.time') }}',
                render: function (data, type, row) {
                    const dateString = data;
                    const date = new Date(dateString);

                    const day = date.getDate().toString().padStart(2, '0');
                    const month = (date.getMonth() + 1).toString().padStart(2, '0');
                    const year = date.getFullYear().toString();
                    const hours = date.getHours().toString().padStart(2, '0');
                    const minutes = date.getMinutes().toString().padStart(2, '0');

                    const formattedDate = `${day}/${month}/${year} ${hours}:${minutes}`;
                    return formattedDate;
                }

            }, {
                data: "id",
                title: "{{ __('messages.operator') }}",
                width: 150,
                render: function (data, type, row) {
                    let url = "{{ url('/inspection/details') }}" + "/" + data;
                    html = '<a href="' + url +
                        '" class="btn btn-sm btn-clean btn-icon" title="View Details"><span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\themes\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Visible.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1"> <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">        <rect x="0" y="0" width="24" height="24"/>        <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>        <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>    </g></svg><!--end::Svg Icon--></span> </a>'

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
</script>
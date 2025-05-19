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
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">{{ __('messages.companies') }}</h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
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
                        <h3 class="card-label">{{ __('messages.inspection_details') }}
                            {{-- <span class="d-block text-muted pt-2 font-size-sm">Warehouse management made
                                easy</span> --}}
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ URL::previous() }}" class="btn btn-secondary btn-pill p-5"> <i
                                class="fa fa-reply"></i>
                            Back</a>
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">

                    <div class="row">

                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom  card-stretch gutter-b"
                                style="background: #6b869b">
                                <!--begin::Body-->
                                <div class="card-body">

                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ __('messages.operator') }}
                                    </div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ $detail['operator']->name }}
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

                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ __('messages.forklift_re') }}
                                    </div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ $detail['forklift']->reg_no }}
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
                    <table class="table table-separate table-head-custom table-checkable">
                        <thead>
                            <tr>
                                <th>
                                    {{ __('messages.group') }}
                                </th>
                                <th>
                                    {{ __('messages.sub_group') }}
                                </th>
                                <th>
                                    {{ __('messages.name') }}
                                </th>
                                <th>
                                    {{ __('messages.condition') }}
                                </th>
                                <th>
                                    {{ __('messages.remarks') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($questions as $question)
                                <tr>
                                    <td>{{ $question->group->name ?? 'N/A' }}</td>
                                    <td>{{ $question->subgroup->name ?? 'N/A' }}</td>
                                    <td>{{ $question->question }}</td>
                                    <td>{{ $question->question }}</td>
                                    <td>{{ $question->condition == 'Good' ? __('messages.good') : __('messages.bad') }}
                                    </td>
                                    <td>{{ $question->remark }}</td>
                                </tr>
                            @endforeach

                        </tbody>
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




<!--end::Content-->
@include('user.include.footer')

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
    $("#real_time_main_menu").addClass("menu-item-open");
    $("#dashboard_toggle_menu").addClass("menu-item-open");
    $("#dashboard_toggle_menu").addClass("menu-item-active");
    $("#geolift_menu").addClass("menu-item-open");

    $(document).ready(function() {
        var table = $('#inspections_datatable').DataTable({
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
                    text: '{{ __('messages.export') }} ',
                    title: $('h3').text(),
                    orientation: 'landscape',
                    pageSize: 'LEGAL',
                    exportOptions: {
                        // columns: ':visible:not(:last-child):not(:first-child)'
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
                    exportOptions: {
                        // columns: ':visible:not(:last-child):not(:first-child)',
                    },
                }, {
                    extend: 'excel',
                    text: '{{ __('messages.Excel') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        // columns: ':visible:not(:last-child):not(:first-child)'
                    }
                },
                {
                    extend: 'copy',
                    text: '{{ __('messages.Copy') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        // columns: ':visible:not(:last-child):not(:first-child)'
                    }
                }

            ],
        });

    });
</script>

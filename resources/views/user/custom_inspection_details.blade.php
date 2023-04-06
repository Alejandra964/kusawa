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
                        <h3 class="card-label">Inspection Details
                            {{-- <span class="d-block text-muted pt-2 font-size-sm">Warehouse management made easy</span> --}}
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->


                        <!--end::Button-->
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">

                    <div class="row">

                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom  card-stretch gutter-b"
                                style="background: #1376d9">
                                <!--begin::Body-->
                                <div class="card-body">

                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        Operator Name</div>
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
                                style="background: rgba(97,189,181,255)">
                                <!--begin::Body-->
                                <div class="card-body">

                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        Forklift Reg#</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ $detail['forklift']->reg_no ?? '' }}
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
                                    Question
                                </th>
                                <th>
                                    Condition
                                </th>
                                <th>
                                    Remarks
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($questions as $question)
                                <tr>
                                    <td>
                                        {{$question->question}}
                                    </td>
                                    <td>
                                        {{$question->condition}}
                                    </td>
                                    <td>
                                        {{$question->remark}}
                                    </td>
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

<script src="{{ asset('/assets/plugins/custom/datatables/datatables.bundle.js?v=7.0.5') }}"></script>
{{-- <script src="{{ asset('/assets/js/pages/crud/datatables/basic/paginations.js?v=7.0.5') }}"></script> --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.8.0/dist/leaflet.css"
    integrity="sha512-hoalWLoI8r4UszCkZ5kL8vayOGVae1oxXe/2A4AO6J9+580uKHDO3JdHb7NzwwzK5xr/Fs0W40kiNHxM9vyTtQ=="
    crossorigin="" />
<script src="https://unpkg.com/leaflet@1.8.0/dist/leaflet.js"
    integrity="sha512-BB3hKbKWOc9Ez/TAwyWxNXeoV9c1v6FIeYiBieIWkpLjauysF18NzgR1MBNBXf8/KABdlkX68nAhlwcDFLGPCQ=="
    crossorigin=""></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
<script>

</script>

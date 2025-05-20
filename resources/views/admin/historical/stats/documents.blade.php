@include('admin/includes.sidebar')
@include('admin/includes.header')

<head>
    <style>
        .spinner {
            margin: 75px auto;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 5px solid #ccc;
            border-top-color: #333;
            animation: spinner 1s ease-in-out infinite;
        }



        .spinner::before {

            display: none;

        }



        @keyframes spinner {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<div class="row mb-2">
    <div class="col-md-2">
    </div>
    <div class="col-md-8">
        <div class="card py-2 px-5">
            <div class="row">
                <label class="col-md-1" style="  font-weight: bold;  margin-top: 10px;"
                    for="">{{  __('messages.from') }}:</label>
                <input class="col-md-4 form-control " id="from" type="date"
                    value="{{ date('Y-m-d', strtotime('-1 day')) }}">

                <label class="col-md-1" style="font-weight: bold;margin-left: 80px;margin-top: 10px;"
                    for="">{{ __('messages.to') }}:</label>
                <input class="col-md-4 form-control" id="to" value="{{ date('Y-m-d', strtotime('-1 day')) }}"
                    type="date">
                <div class="col-md-1">
                    <button id="search" class="btn btn-sm btn-primary mt-1">{{ __('messages.search') }}</button>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
    </div>
</div>
<div id="kt_app_content " class="app-content  flex-column-fluid pt-4">

    <div id="kt_app_content_container" class="app-container  container-xxl ">
        <div class="row gy-5 g-xl-10">
            {{-- <div class="col-xl-7 mb-5 mb-xl-10">
                <div class="row g-lg-5 g-xl-10"> --}}

                    <div class="col-md-12 col-xl-12 mb-5 mb-xl-10">

                        <div class="row">
                            <div class="mb-2 col-md-6">
                                <div class="card h-md-100 text-center" dir="ltr" style="min-height: 400px;">
                                    <div class="card-body row">
                                        <h3 class="col-md-12">{{ __('messages.forklifts') }}</h3>
                                        {{-- <div class=" row"> --}}
                                            <div class="mb-2 col-md-12">
                                                <h3 class="fs-4 bold-20"><span class="font-size: 40px;">
                                                        {{ __('messages.valid_documentation') }}:</span>&nbsp;&nbsp;<span
                                                        id="valid_forklift"
                                                        style="color: #2d6e66;font-size: 40px;font-weight: 700;">0</span>
                                                </h3>
                                                {{-- <h2 class="p-5" style="color:#6f8e84" id="no_comments_count"> 0
                                                </h2> --}}

                                            </div>

                                            <div class="mb-2 col-md-12">
                                                <h3 class="fs-4 bold-20"><span
                                                        class="font-size: 40px;">{{ __('messages.expired_documentation') }}:</span>&nbsp;&nbsp;<span
                                                        id="expired_forklift"
                                                        style="color: #d70504;font-size: 40px;font-weight: 700;">0</span>
                                                </h3>
                                                {{-- <h2 class="p-5" style="color:#d70504" id="observed_count"> 0</h2>
                                                --}}


                                            </div>
                                            {{--
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                            <div class="mb-2 col-md-6">
                                <div class="card h-md-100 text-center" dir="ltr" style="min-height: 400px;">
                                    <div class="card-body row">
                                        <h3 class="col-md-12">{{ __('messages.operators') }}</h3>
                                        {{-- <div class=" row"> --}}
                                            <div class="mb-2 col-md-12">
                                                <h3 class="fs-4 bold-20"><span class="font-size: 40px;">
                                                        {{ __('messages.valid_documentation') }}:</span>&nbsp;&nbsp;<span
                                                        id="valid_operator"
                                                        style="color: #2d6e66;font-size: 40px;font-weight: 700;">0</span>
                                                </h3>
                                                {{-- <h2 class="p-5" style="color:#6f8e84" id="no_comments_count"> 0
                                                </h2> --}}

                                            </div>

                                            <div class="mb-2 col-md-12">
                                                <h3 class="fs-4 bold-20"><span
                                                        class="font-size: 40px;">{{ __('messages.expired_documentation') }}:</span>&nbsp;&nbsp;<span
                                                        id="expired_operator"
                                                        style="color: #d70504;font-size: 40px;font-weight: 700;">0</span>
                                                </h3>
                                                {{-- <h2 class="p-5" style="color:#d70504" id="observed_count"> 0</h2>
                                                --}}


                                            </div>
                                            {{--
                                        </div> --}}
                                    </div>
                                </div>
                            </div>

                            <div class="my-2 col-md-6">
                                <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                                    <div class="card-body">
                                        <div class="row">

                                            <h3 class="col-md-12 text-center">{{ __('messages.fleet_score') }}
                                            </h3>
                                            <div class="mb-2 col-md-12" style="height: 300px;overflow:auto">
                                                <table id="observation_table" class="table text-center  mt-5">
                                                    <thead>
                                                        <tr>
                                                            <th>{!! __('messages.forklift_id') !!}</th>
                                                            <th>{!! __("messages.ability_certificate") !!}</th>
                                                            <th>{!! __("messages.gas_certificate") !!}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="forklift_body">
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="my-2 col-md-6">
                                <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                                    <div class="card-body">
                                        <div class="row">

                                            <h3 class="col-md-12 text-center">
                                                {{ __('messages.distribution_of_checklists') }}
                                            </h3>
                                            <div class="mb-2 col-md-12" style="height: 300px;overflow:auto">
                                                <table id="observation_table" class="table text-center  mt-5">
                                                    <thead>
                                                        <tr>
                                                            <th>{!! __('messages.operator') !!}</th>
                                                            <th>{!! __("messages.id") !!}</th>
                                                            <th>{!! __("messages.driver_license") !!}</th>
                                                            <th>{!! __("messages.forklift_handle_training") !!}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="operator_body">
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade p-5" id="observationModal" tabindex="-1" role="dialog"
            aria-labelledby="activitiesModalLabel" aria-hidden="true">
            <div class="modal-dialog " role="document">
                <div class="modal-content">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" style="    float: right;margin: 5px;">&times;</span>
                    </button>
                    <table class="table text-center mt-5">
                        <thead>
                            <tr>
                                <th>{{ __('messages.remark') }}</th>
                                <th>{{ __('messages.cases') }}</th>
                                <th>%</th>
                            </tr>
                        </thead>
                        <tbody id="all_observation_body">
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


        <script type="text/javascript">
            $("#historical_main_menu").addClass("menu-item-open");
            $("#historical_stats_main_menu").addClass("menu-item-open");
            $("#historical_stats_main_menu").addClass("menu-item-active");
            $("#historical_stats_document_menu").addClass("subsection-active-menu");

            forklift_documents()

            function forklift_documents() {
                $.ajax({
                    url: "{{ url('admin/stats/documents/forklift') }}",
                    method: "GET",
                    dataType: "json",
                    success: function (data) {
                        $("#valid_forklift").html(data.valid)
                        $("#expired_forklift").html(data.expired)

                        let html = ''
                        for (let i = 0; i < data.response.length; i++) {
                            html += ' <tr><td>' + data.response[i].reg_no + '</td><td>' + data.response[i].ability_certificate_expiry + '</td><td>' + data.response[i].gas_certificate_expiry + '</td></tr>'
                        }
                        // html += ' <tr><th>Average</th><th>' + data.avg + '</th></tr>'
                        $("#forklift_body").html(html)
                    }
                })
            }

            operator_documents()

            function operator_documents() {
                $.ajax({
                    url: "{{ url('admin/stats/documents/operator') }}",
                    method: "GET",
                    dataType: "json",
                    success: function (data) {
                        $("#valid_operator").html(data.valid)
                        $("#expired_operator").html(data.expired)

                        let html = ''
                        for (let i = 0; i < data.response.length; i++) {
                            html += ' <tr><td>' + data.response[i].name + '</td><td>' + data.response[i].id_expiry + '</td><td>' + data.response[i].license_expiry + '</td><td>' + data.response[i].training_expiry + '</td></tr>'
                        }
                        // html += ' <tr><th>Average</th><th>' + data.avg + '</th></tr>'
                        $("#operator_body").html(html)
                    }
                })
            }
        </script>

        @include('admin.includes.footer')
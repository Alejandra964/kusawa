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
                            <div class="col-md-4 mb-4" style="min-height: 400px;">
                                <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                                    <div class="card-body row">
                                        <div class="col-md-12 mb-2">
                                            <h3>{{ __('messages.operators') }}</h3>
                                            <div class=" row">
                                                <div class="col-md-12">
                                                    <p class="fs-4 bold-20" style="font-weight: 800">
                                                        {{ __('messages.driver_license') }}
                                                    </p>
                                                    <h2 class="p-4 text-center "
                                                        style="font-weight:bolder;font-size:30px;    color: #6b896b;"
                                                        id="license_count"> 0%</h2>

                                                </div>

                                                <div class="col-md-12">
                                                    <p class="fs-4 bold-20" style="font-weight: 800">
                                                        {{ __('messages.forklift_handle_training') }}
                                                    </p>
                                                    <h2 class="p-4 text-center  "
                                                        style="font-weight:bolder;font-size:30px;    color: #d7d29f;"
                                                        id="training_count"> 0%</h2>
                                                </div>
                                                <div class="col-md-12">
                                                    <p class="fs-4 bold-20" style="font-weight: 800">
                                                        {{ __('messages.identity_card') }}
                                                    </p>
                                                    <h2 class="p-4 text-center "
                                                        style="font-weight:bolder;font-size:30px;color:#d70504"
                                                        id="id_count"> 0%</h2>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4" style="min-height: 400px;">
                                <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                                    <div class="card-body row">
                                        <div class="col-md-12 mb-2">
                                            <h3>{{ __('messages.seat_belt') }}</h3>
                                            <div class="row text-center" style="margin-top: 95px;">
                                                <div class="mb-2 col-md-6">
                                                    <p style="font-size:20px" class="fs-5 font-weight-bold ">
                                                        {{ __('messages.yes') }}
                                                    </p>
                                                    <h2 class="p-5 font-weight-bold"
                                                        style="font-size:40px;color: #6b896b;"> 0</h2>
                                                </div>
                                                <div class="mb-2 col-md-6">
                                                    <p style="font-size:20px" class="fs-5 font-weight-bold ">
                                                        {{ __('messages.no') }}
                                                    </p>
                                                    <h2 class="p-5 font-weight-bold"
                                                        style="font-size:40px;color: #d70504;"> 0</h2>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4" style="min-height: 400px;">
                                <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                                    <div class="card-body row">
                                        <div class="col-md-12 mb-2">
                                            <h3>{{ __('messages.checklists') }}</h3>
                                            <div class="row text-center" style="margin-top: 95px;">
                                                <div class="mb-2 col-md-6">
                                                    <p style="font-size:15px" class="fs-4 font-weight-bold bold-20">
                                                        {{ __('messages.observation') }}
                                                    </p>
                                                    <h2 class="p-5 font-weight-bold"
                                                        style="font-size:40px;color: #6b896b;" id="no_comments_count"> 0
                                                    </h2>
                                                </div>
                                                <div class="mb-2 col-md-6">
                                                    <p style="font-size:15px" class="font-weight-bold fs-4 bold-20">
                                                        {{ __('messages.with_observation') }}
                                                    </p>
                                                    <h2 class="p-5 font-weight-bold"
                                                        style="font-size:40px;color: #d70504;" id="observed_count"> 0
                                                    </h2>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="card h-md-100" dir="ltr">
                                    <div class="card-body row">
                                        <div class="mb-2 col-md-12">
                                            <h3>{{ __('messages.geofence_exit_alarm') }}</h3>
                                            <div class="row text-center">
                                                <div class="mb-2 col-md-6">
                                                    <h2 class="px-5 " style="color: #f9c95b;font-size:40px;"
                                                        id="geofence_count"> 0</h2>
                                                    <h3>{{ __("messages.incidents") }}</h3>

                                                </div>
                                                <div class="mb-2 col-md-6">
                                                    <button class="btn  show-locations"
                                                        style="background: orange;width: 150px;height: 60px;"
                                                        type="geofence">{{ __('messages.details') }}</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="card h-md-100" dir="ltr">
                                    <div class="card-body row">
                                        <div class="mb-2 col-md-12">
                                            <h3>{{ __('messages.impacts') }}</h3>
                                            <div class="row text-center">
                                                <div class="mb-2 col-md-6">
                                                    <h2 class="px-5 " style="color: #d70504;font-size:40px;"
                                                        id="impacts_count">0</h2>
                                                    <h3>{{ __("messages.incidents") }}</h3>

                                                </div>
                                                <div class="mb-2 col-md-6">
                                                    {{-- <p class="fs-4 bold-20"> </p> --}}
                                                    {{-- <h2 class="p-5 " style="color: red;"> 0</h2> --}}
                                                    <button class="btn btn-danger show-locations"
                                                        style="width: 150px;height: 60px;"
                                                        type="impacts">{{ __('messages.details') }}</button>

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
        </div>

        <div class="modal fade p-5" id="activitiesModal" tabindex="-1" role="dialog"
            aria-labelledby="activitiesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true" style="    float: right;margin: 5px;">&times;</span>
                    </button>
                    <table id="activities_table" class="table table-striped text-center">
                        <thead>
                            <tr>
                                <th>{{ __("messages.operator") }}</th>
                                <th>{{ __("messages.equipment") }} ID</th>
                                <th>{{ __("messages.time") }}</th>
                                <th>{{ __("messages.date") }}</th>
                            </tr>
                        </thead>
                        <tbody id="activities_table_body"></tbody>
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
            $("#historical_stats_security_menu").addClass("subsection-active-menu");

            $("#search").on('click', function () {
                geofence()
                countChecklists()
                impacts()
            });

            operator()

            function operator() {
                $.ajax({
                    url: "{{ url('admin/stats/security/operator') }}",
                    method: "GET",
                    dataType: "json",
                    success: function (data) {
                        let id = 100 - (data.id / data.total) * 100
                        let license = 100 - (data.license / data.total) * 100
                        let training = 100 - (data.training / data.total) * 100
                        $("#id_count").html(id.toFixed(0) + "%")
                        $("#training_count").html(training.toFixed(0) + "%")
                        $("#license_count").html(license.toFixed(0) + "%")
                    }
                });
            }


            countChecklists()

            function countChecklists() {
                $.ajax({
                    url: "{{ url('admin/historical/stats/checklists/count') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
                    method: "GET",
                    dataType: "json",
                    success: function (data) {

                        $("#no_comments_count").html(data.fuel.no_comments + data.electric.no_comments)
                        $("#observed_count").html(data.fuel.observed + data.electric.observed)
                    }
                });

            }

            var geoLocations = [],
                impactLocations = [];

            geofence()

            function geofence() {
                $.ajax({
                    url: "{{ url('admin/historical/stats/security/geofence') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
                    method: "GET",
                    dataType: "json",
                    beforeSend: function () {
                        $("#geofence_count").html(`<div class="spinner-border mx-auto" style="margin:0px !important"><div>`)
                    },
                    success: function (data) {
                        geoLocations = data
                        $("#geofence_count").html(data.length)
                    }
                });

            }

            impacts()

            function impacts() {
                $.ajax({
                    url: "{{ url('admin/historical/stats/security/impacts') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
                    method: "GET",
                    dataType: "json",
                    beforeSend: function () {
                        $("#impacts_count").html(`<div class="spinner-border mx-auto" style="margin:0px !important"><div>`)
                    },
                    success: function (data) {
                        impactLocations = data
                        $("#impacts_count").html(data.length)
                    }
                });

            }

            function addTableRow(data) {
                let row = `<tr>
                                <td>${data[0]}</td>
                                <td>${data[1]}</td>
                                <td>${data[2]}</td>
                                <td>${data[3]}</td>
                            </tr>`;
                $("#activities_table_body").append(row);
            }

            $(".show-locations").on('click', function () {
                $("#activities_table_body").html('');
                let type = $(this).attr('type');

                if (type == "geofence") {
                    for (let i = 0; i < geoLocations.length; i++) {
                        let operator = geoLocations[i].operator ? geoLocations[i].operator.name : 'N/A';
                        let equipmentId = geoLocations[i].forklift ? geoLocations[i].forklift.reg_no : 'N/A';

                        let eventTime = geoLocations[i].event_time.split(" ");
                        let time = eventTime[1];
                        let date = eventTime[0];

                        let event = geoLocations[i].position ? geoLocations[i].position.event : 'N/A';
                        addTableRow([operator, equipmentId, date, time, event]);
                    }
                }

                if (type == "impacts") {
                    for (let i = 0; i < impactLocations.length; i++) {
                        let operator = impactLocations[i].operator ? impactLocations[i].operator.name : 'N/A';
                        let equipmentId = impactLocations[i].forklift ? impactLocations[i].forklift.reg_no : 'N/A';

                        let eventTime = impactLocations[i].event_time.split(" ");
                        let time = eventTime[1];
                        let date = eventTime[0];

                        let event = impactLocations[i].position ? impactLocations[i].position.event : 'N/A';
                        addTableRow([operator, equipmentId, date, time, event]);
                    }
                }
                // else {
                //     $("#activities_table_body").html('<tr><td colspan="5" class="text-center text-danger">No Data</td></tr>');
                // }

                $("#activitiesModal").modal("show");
            });
        </script>


        @include('admin.includes.footer')
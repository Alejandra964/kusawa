@include('user.include.sidebar')
@include('user.include.header')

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

        .progress {
            position: relative;
            margin: 4px;
            height: 220px;
            width: 320px;
            background: :none;
            float: left;
            text-align: center;
        }


        .barOverflow {
            /* Wraps the rotating .bar */
            position: relative;
            width: 280px;
            height: 140px;
            margin-bottom: -14px;
            overflow: hidden;

        }

        .bar {
            position: absolute;
            top: 0;
            left: 0;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            box-sizing: border-box;
            border: 10px solid #ccc;
            border-bottom-color: #0bf;
            border-right-color: #0bf;
            transform: rotate(45deg);
        }

        .card-body {
            padding: 9px !important;
        }
    </style>
</head>
<div class="row mb-2">
    <div class="col-md-3 pl-10">
        <div class="card p-2">
            <select id="warehouse" class="form-control">
                <option value="">All Warehouse</option>
                @foreach ($warehouses as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
            </select>

        </div>
    </div>
    <div class="col-md-9">
        <div class="card py-2 px-5">
            <div class="row">
                <label class="col-md-1" style="  font-weight: bold;  margin-top: 10px;"
                    for="">{{ __('messages.from') }}:</label>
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
</div>
<div id="kt_app_content_container" class="app-container  container-xxl ">
    <div class="row gy-5 g-xl-10">


        <div class="col-md-3">
            <div class="card h-md-100" dir="ltr" style="height: 500px; overflow-y: auto;">
                <div class="card-body row">
                    <div class="mb-2 col-md-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Forklift ID</th>
                                    <th>{{ __('messages.use_hours') }}</th>
                                    <th>{{ __('messages.days_worked') }}</th>
                                </tr>
                            </thead>
                            <tbody id="equipment_hours_data"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-9 mb-5 mb-xl-10">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-md-100" dir="ltr" style="min-height: 300px;">
                        <div class="card-body row">
                            <div class="mb-2 col-md-12">
                                <h2 class="fs-10 bold-40">{{ __('messages.fleet_utilization') }}</h2>

                                <div class="py-5 text-center">
                                    <!-- Circular Progress Chart -->
                                    <div class="py-5" id="progress_one"
                                        style="position: relative; margin: 4px; height: 160px; background: none; width: 320px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 280px; height: 140px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 280px; height: 280px; border-radius: 50%; box-sizing: border-box; border: 40px solid #ccc; border-bottom-color: #2d6e66; border-right-color: #2d6e66; transform: rotate(45deg);">
                                            </div>
                                        </div>
                                        <span
                                            style="font-size: 40px;font-weight:bolder; position: absolute; top: 80%; left: 45%; transform: translate(-50%, -50%);">
                                            <span id="heading_one">0</span><span>%</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-md-100" dir="ltr" style="min-height: 300px;">
                        <div class="card-body row">
                            <div class="mb-2 col-md-12">
                                <h2 class="fs-10 bold-40">{{ __('messages.productivity_driving') }}</h2>

                                <div class="py-5 text-center">
                                    {{-- <canvas id="driving_productivity" width="200" height="200"></canvas> --}}
                                    {{-- <div class=" py-5" id="progress_five"
                                        style="position: relative; margin: 4px; height: 160px; background: none; width: 320px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 280px; height: 140px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 280px; height: 280px; border-radius: 50%; box-sizing: border-box; border: 40px solid #ccc; border-bottom-color: #f9c95b; border-right-color: #f9c95b; transform: rotate(45deg);">
                                            </div>
                                        </div>

                                    </div> --}}
                                    <span
                                        style="color:#f9c95b;font-size: 40px;font-weight:bolder; position: absolute; top: 50%; left: 45%; transform: translate(-50%, -50%);"><span
                                            id="heading_five">0</span></span>
                                    <h3 style="position: absolute;top: 60%;left: 33%;">{{ __('messages.kilometers') }}
                                    </h3>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-md-100" dir="ltr" style="min-height: 300px;">
                        <div class="card-body row">
                            <div class="mb-2 col-md-12">
                                <h2 class="fs-10 bold-40">{{ __('messages.ignition_productivity') }}</h2>

                                <div class="py-5 text-center">
                                    {{-- <canvas id="ignition_productivity" width="200" height="200"></canvas> --}}
                                    <div class=" py-5" id="progress_four"
                                        style="position: relative; margin: 4px; height: 160px; background: none; width: 320px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 280px; height: 140px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 280px; height: 280px; border-radius: 50%; box-sizing: border-box; border: 40px solid #ccc; border-bottom-color: #6b869b; border-right-color: #6b869b; transform: rotate(45deg);">
                                            </div>
                                        </div>
                                        <span
                                            style="font-size: 40px;font-weight:bolder; position: absolute; top: 80%; left: 45%; transform: translate(-50%, -50%);"><span
                                                id="heading_four">0</span><span>%</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-md-100" dir="ltr" style="min-height: 300px;">
                        <div class="card-body row">
                            <div class="mb-2 col-md-12">
                                <h2 class="fs-10 bold-40">{{ __('messages.excessive_idling') }}</h2>

                                <div class="py-5 text-center">
                                    {{-- <div class=" py-5" id="progress_three"
                                        style="position: relative; margin: 4px; height: 160px; background: none; width: 320px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 280px; height: 140px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 280px; height: 280px; border-radius: 50%; box-sizing: border-box; border: 40px solid #ccc; border-bottom-color: #8db1cc; border-right-color: #8db1cc; transform: rotate(45deg);">
                                            </div>
                                        </div>
                                        <span
                                            style="font-size: 40px;font-weight:bolder; position: absolute; top: 80%; left: 45%; transform: translate(-50%, -50%);"><span
                                                id="heading_three">0</span><span>%</span></span>
                                    </div> --}}
                                    <h1 style="margin-top: 50px;font-size: 50px;font-weight: bolder;color: #6b869b;"
                                        id="idle_events">0</h1>
                                    <h3>{{ __('messages.alarms') }}</h3>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-md-100" dir="ltr" style="min-height: 300px;">
                        <div class="card-body row">
                            <div class="mb-2 col-md-12">
                                <h2 class="fs-10 bold-40">{{ __('messages.inactivity_fleet') }}</h2>
                                <div class="py-5 text-center">
                                    {{-- <canvas id="fleet_inactivity" width="200" height="200"></canvas> --}}
                                    <div class=" py-5" id="progress_two"
                                        style="position: relative; margin: 4px; height: 160px; background: none; width: 320px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 280px; height: 140px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 280px; height: 280px; border-radius: 50%; box-sizing: border-box; border: 40px solid #ccc; border-bottom-color: #d70504; border-right-color: #d70504; transform: rotate(45deg);">
                                            </div>
                                        </div>
                                        <span
                                            style="font-size: 40px;font-weight:bolder; position: absolute; top: 80%; left: 45%; transform: translate(-50%, -50%);"><span
                                                id="heading_two">0</span><span>%</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-md-100" dir="ltr" style="min-height: 300px;">
                        <div class="card-body row">
                            <div class="mb-2 col-md-12">
                                <h2 class="fs-10 bold-40">{{ __('messages.productivity_load') }}</h2>

                                <div class="py-5 text-center">
                                    {{-- <canvas id="idling" width="200" height="200"></canvas> --}}
                                    {{-- <div class=" py-5" id="progress_six"
                                        style="position: relative; margin: 4px; height: 160px; background: none; width: 320px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 280px; height: 140px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 280px; height: 280px; border-radius: 50%; box-sizing: border-box; border: 40px solid #ccc; border-bottom-color: #8c6d73; border-right-color: #8c6d73; transform: rotate(45deg);">
                                            </div>
                                        </div>
                                        <span
                                            style="font-size: 40px;font-weight:bolder; position: absolute; top: 80%; left: 45%; transform: translate(-50%, -50%);"><span
                                                id="heading_six">0</span><span>%</span></span>
                                    </div> --}}
                                    <h1 style="margin-top: 50px;font-size: 50px;font-weight: bolder;color: #8c6d73;"
                                        id="idle_events">0</h1>
                                    <h3>{{ __('messages.transported_kilograms') }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>


{{-- </div>
</div> --}}
</div>
</div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>

<script type="text/javascript">
    var months = [];

    $("#historical_main_menu").addClass("menu-item-open");
    $("#historical_stats_main_menu").addClass("menu-item-open");
    $("#historical_stats_main_menu").addClass("menu-item-active");
    $("#historical_stats_productivity_menu").addClass("subsection-active-menu");

    $("#search").on('click', function() {
        grossUtilization()
        idle_events()
        fetchEquipmentHours()
        utilization()
    });
    utilization()

    function utilization() {
        $.ajax({
            url: "{{ url('historical/stats/productivity/utilization') }}" + "/" + $("#from").val() + "/" + $(
                    "#to")
                .val(),
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function(data) {
                var container = $("#progress_one");
                var bar = container.find(".bar");
                var val = container.find("#heading_one");
                var perc = data.fleet_utilization
                $({
                    p: 0
                }).animate({
                    p: perc
                }, {
                    duration: 1500,
                    easing: "swing",
                    step: function(p) {
                        bar.css({
                            transform: "rotate(" + (45 + p * 1.8) + "deg)",
                        });
                        val.text(Math.round(p));
                    }
                });
            }
        });
    }

    idle_events()

    function idle_events() {


        $.ajax({
            url: "{{ url('historical/stats/productivity/idle/events') }}" + "/" + $("#from").val() + "/" + $(
                    "#to")
                .val(),
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function(data) {
                $("#idle_events").html(data);
            }
        });
    }



    grossUtilization()

    function grossUtilization() {


        $.ajax({
            url: "{{ url('historical/stats/productivity/gross/utilization') }}" + "/" + $("#from").val() +
                "/" + $(
                    "#to").val(),
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function(data) {

                $("#heading_five").html(data.moving);

                var value = data.not.toFixed(0);
                var container1 = $("#progress_two");
                var bar1 = container1.find(".bar");
                var val1 = container1.find("#heading_two");
                var perc2 = 100 - (100 * data.fit / (data.fit + data.not))
                $({
                    p: 0
                }).animate({
                    p: perc2
                }, {
                    duration: 700,
                    easing: "swing",
                    step: function(p) {
                        bar1.css({
                            transform: "rotate(" + (45 + p * 1.8) +
                                "deg)",
                        });
                        val1.text(Math.round(p));
                    }
                });


                var ignitionPerc, idlePerc
                setTimeout(() => {

                    var percentage = data.fit
                    var value = data.fit.toFixed(0);
                    var minValue = 0;
                    var maxValue = data.fit + data.not
                    var $container = $("#progress_four");
                    var $bar = $container.find(".bar");
                    var $val = $container.find("#heading_four");
                    ignitionPerc = percentage
                    $({
                        p: 0
                    }).animate({
                        p: ignitionPerc
                    }, {
                        duration: 500,
                        easing: "swing",
                        step: function(p) {
                            $bar.css({
                                transform: "rotate(" + (45 + p * 1.8) +
                                    "deg)",
                            });
                            $val.text(Math.round(p));
                        }
                    });


                }, 1400);

            }

        });
    }


    fetchEquipmentHours();

    function fetchEquipmentHours() {
        $.ajax({
            url: "{{ url('/historical/equipment-hours/') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
            type: 'GET',
            data: {
                warehouse: $("#warehouse").val(),
            },
            success: function(response) {
                console.log(response);
                updateTable(response.forklift, response.averageWorkingHours, response
                .averageIgnition_count);
            },
            error: function(xhr) {
                console.log('Error: ' + xhr.statusText);
            }
        });
    }

    function updateTable(forkliftData, averageWorkingHours, averageIgnition_count) {
        $('#equipment_hours_data').empty();

        forkliftData.forEach(function(usage) {
            var row = '<tr>' +
                '<td>' + usage.reg_no + '</td>' +
                '<td>' + usage.working_hours.toFixed(2) + '</td>' +
                '<td>' + usage.ignition_count.toFixed(2) + '</td>' +
                '</tr>';
            $('#equipment_hours_data').append(row);
        });

        var averageRow = '<tr>' +
            '<td><strong>Fleet Average</strong></td>' +
            '<td><strong>' + averageWorkingHours.toFixed(2) + '</strong></td>' +
            '<td><strong>' + averageIgnition_count.toFixed(2) + '</strong></td>' +
            '</tr>';
        $('#equipment_hours_data').append(averageRow);
    }
</script>
@include('user.include.footer')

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

        .bold-20 {
            font-weight: 600;
        }

        @keyframes spinner {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<div class="row mb-2">
    <div class="col-md-8">
    </div>
    <div class="col-md-2">
        <select  id="warehouse" class="form-control">
            <option value="">All Warehouse</option>
            @foreach ($warehouses as $item)
            <option value="{{$item->id}}">{{$item->name}}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <a href="{{url('admin/historical/stats/maintenance')}}" class="btn text-light"
                                        style="background-color:#6B869B; border-radius: 20px;">{{__('messages.previous_periods')}}</a>
    </div>
</div>
<div id="kt_app_content " class="app-content  flex-column-fluid pt-0">
    <div id="kt_app_content_container" class="app-container  container-xxl ">
        <div class="row gy-5 g-xl-10">

            <div class="col-md-12 col-xl-12 mb-5 mb-xl-10">
                <div class="row">
                    <div class="mb-4 col-md-4" style="min-height: 400px;">
                        <div class="card h-md-100 p-1" dir="ltr">
                            <div class="card-body row align-items-center" style="min-height:400px">
                                <div class="mb-2">
                                    {{-- <h3>Operators</h3> --}}
                                    <div class=" row">
                                        <div class="mb-2 col-md-6">
                                            <p class="fs-4 bold-20">{{ __('messages.status_maintenance') }}</p>
                                            <h2 class="p-5" style="color:#8db1cc" id="maintenance_count"> 0</h2>

                                        </div>

                                        <div class="mb-2 col-md-6">
                                            <p class="fs-4 bold-20">% {{ __('messages.fleet') }}</p>
                                            <h2 class="p-5 " style="color: #6b869b;" id="fleet_percentage"> 0%</h2>
                                        </div>
                                        <div class="mb-2 col-md-4">
                                            <p class="fs-4 bold-20">{{ __('messages.preventive') }}</p>
                                            <h2 class="p-5" style="color:#2d6e66" id="preventive_count"> 0</h2>

                                        </div>
                                        <div class="mb-2 col-md-4">
                                            <p class="fs-4 bold-20">{{ __('messages.corrective') }}</p>
                                            <h2 class="p-5" style="color:#d70504" id="corrective_count"> 0</h2>

                                        </div>
                                        <div class="mb-2 col-md-4">
                                            <p class="fs-4 bold-20">{{ __('messages.general') }}</p>
                                            <h2 class="p-5" style="color:#d70504" id="general_count"> 0</h2>

                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4 col-md-4" style="min-height: 400px;">
                        <div class="card h-md-100 p-1" dir="ltr">
                            <div class="card-body row align-items-center" style="min-height:400px">
                                <div class="mb-2">
                                    <h4 class="mb-2">{{ __('messages.hours_remaining_for_preventive') }}</h4>
                                    <canvas id="preventiveChart" height="250" width="250"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4 col-md-4" style="min-height: 400px;">
                        <div class="card h-md-100 p-1" dir="ltr">

                            <div class="card-body row align-items-center" style="min-height:400px">
                                <div class="mb-2">
                                    <h4>{{ __('messages.hours_remaining_for_general') }}</h4>
                                    <canvas id="correctiveChart" height="250" width="250"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4 col-md-4" style="min-height: 400px;">
                        <div class="card h-md-100 p-1" dir="ltr">

                            <div class="card-body row align-items-center" style="min-height:400px">
                                <div class="col-md-12 mb-2">
                                    <h3 class="mb-3">{{ __('messages.alarms') }}</h3>
                                    <div class=" row">
                                        <div class="col-md-12">
                                            <p class="fs-4 bold-20"> {{ __('messages.temperature') }}</p>
                                            <h2 class="p-2 " style="color:#2d6e66" id="temperature_count"> 0</h2>

                                        </div>

                                        <div class="col-md-12">
                                            <p class="fs-4 bold-20">{{ __('messages.oil_pressure') }}</p>
                                            <h2 class="p-2 " style="color:#d7d29f" id="oil_count"> 0</h2>
                                        </div>
                                        <div class="col-md-12">
                                            <p class="fs-4 bold-20">{{ __('messages.transmission') }} </p>
                                            <h2 class="p-2 " style="    color: #d70504;" id="transmission_count"> 0
                                            </h2>

                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4 col-md-4" style="min-height: 400px;">
                        <div class="card h-md-100 p-1" dir="ltr">

                            <div class="card-body row align-items-center" style="min-height:400px">
                                <div class="mb-2">
                                    <h4>{{ __('messages.odometer_general_forklift') }} </h4>
                                    <canvas id="odometerChart" height="250" width="250"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4 col-md-4" style="min-height: 400px;">
                        <div class="card h-md-100 p-1" dir="ltr">

                            <div class="card-body row align-items-center" style="min-height:400px">
                                <div class="col-md-12 mb-2">
                                    <h4>{{ __('messages.accumulated_hours') }}</h4>
                                    <canvas id="accumulatedChart" height="250" width="250"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{--
            </div>
        </div> --}}

    </div>
</div>
</div>
</div>

<div class="hidden">
    <input type="hidden" id="from" value="{{ now()->startOfDay()->format('Y-m-d') }}">
    <input type="hidden" id="to" value="{{ now()->addDay()->endOfDay()->format('Y-m-d') }}">
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script type="text/javascript">
    $("#real_time_main_menu").addClass("menu-item-open");
    $("#stats_main_menu").addClass("menu-item-open");
    $("#stats_main_menu > a > .menu-text").addClass("text-light");
    $("#stats_maintenance_menu").addClass("sub-subsection-active-menu");

    $("#warehouse").on('change', function() {
        maintenance() 
        nextPreventive()
        nextCorrective()
        odometerMaintenance()
        accumulatedHours()
        alarms()
    });


    maintenance()

    function maintenance() {
        $.ajax({
            url: "{{ url('/admin/stats/maintenance/count') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function (data) {
                console.log(data);
                
                $("#maintenance_count").html(data.maintenance.length)
                let percentage = (data.maintenance.length / data.all) * 100
                $("#fleet_percentage").html(percentage.toFixed(0) + "%")
                $("#preventive_count").html(data.preventive)
                $("#corrective_count").html(data.corrective)
                $("#general_count").html(data.general)
            }

        });
    }

    nextPreventive()

    var preventiveChart = null;
    function nextPreventive() {
        $.ajax({
            url: "{{ url('/admin/stats/maintenance/next/preventive') }}",
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function (data) {

                // console.log(typeof(data));
                var values = [0, 0, 0, 0, 0, 0];

                Object.keys(data).forEach(key => {
                    const value = data[key];
                    if (value.hours < 26) {
                        values[4]++

                    } else if (value.hours < 51) {
                        values[3]++
                    } else if (value.hours < 76) {
                        values[2]++

                    } else if (value.hours < 100) {
                        values[1]++

                    } else {
                        values[0]++

                    }
                });

                // Example range values
                var range = ['{{ __('messages.more_than_100') }}', "76-100", "51-75", "26-50", "0-25"];

                // Destroy the previous chart if it exists
                if (preventiveChart) {
                    preventiveChart.destroy();
                }

                // Get the canvas element
                var ctx = document.getElementById('preventiveChart').getContext('2d');

                // Create the chart
                preventiveChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: range,
                        datasets: [{
                            data: values,
                            label: '{{ __('messages.number_of_cases') }}',
                            backgroundColor: '#6f8e84',
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: false,
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return context.label + ": " + context.parsed.x;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    display: false
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    precision: 0
                                }
                            }
                        },
                    }
                });
            }
        });




    }

    nextCorrective()

    var correctiveChart = null;
    function nextCorrective() {
        $.ajax({
            url: "{{ url('/admin/stats/maintenance/next/general') }}",
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function (data) {

                var values = [0, 0, 0, 0, 0, 0];
                Object.keys(data).forEach(key => {
                    const value = data[key];
                    if (value.hours < 100) {
                        values[4]++

                    } else if (value.hours < 251) {
                        values[3]++
                    } else if (value.hours < 501) {
                        values[2]++

                    } else if (value.hours < 1000) {
                        values[1]++

                    } else {
                        values[0]++

                    }
                });
                // Example range values
                var range = ['{{ __('messages.more_than_1000') }}', "501-1000", "251-500", "101-250",
                    "0-100"
                ];

                // Get the canvas element
                var ctx = document.getElementById('correctiveChart').getContext('2d');

                // Destroy the previous chart if it exists
                if (correctiveChart) {
                    correctiveChart.destroy();
                }
                // Create the chart
                correctiveChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: range,
                        datasets: [{
                            data: values,
                            label: '{{ __('messages.number_of_cases') }}',
                            backgroundColor: '#6f8e84',
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: false,
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return context.label + ": " + context.parsed.x;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    display: false
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    precision: 0
                                }
                            }
                        },
                    }
                });
            }
        });




    }


    odometerMaintenance()

    var odometerChart = null;
    function odometerMaintenance() {
        $.ajax({
            url: "{{ url('/admin/stats/maintenance/odometer') }}",
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function (data) {

                var values = [0, 0, 0, 0, 0, 0];

                Object.keys(data).forEach(key => {
                    const value = data[key];
                    if (value.current_engine_hours < 100) {
                        values[4]++

                    } else if (value.current_engine_hours < 251) {
                        values[3]++
                    } else if (value.current_engine_hours < 501) {
                        values[2]++

                    } else if (value.current_engine_hours < 1000) {
                        values[1]++

                    } else {
                        values[0]++

                    }
                });

                // Example range values
                var range = ['{{ __('messages.more_than_1000') }}', "501-1000", "251-500", "101-250",
                    "0-100"
                ];

                // Get the canvas element
                var ctx = document.getElementById('odometerChart').getContext('2d');

                // Destroy the previous chart if it exists
                if (odometerChart) {
                    odometerChart.destroy();
                }
                // Create the chart
                odometerChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: range,
                        datasets: [{
                            data: values,
                            label: '{{ __('messages.number_of_cases') }}',
                            backgroundColor: '#6f8e84',
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: false,
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return context.label + ": " + context.parsed.x;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    display: false
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    precision: 0
                                }
                            }
                        },
                    }
                });
            }
        });

    }

    accumulatedHours()

    var accumulatedChart = null;
    function accumulatedHours() {
        $.ajax({
            url: "{{ url('/admin/stats/maintenance/accumulated/hours') }}",
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function (data) {


                // console.log(data);
                var labels = [];
                var values = [];

                Object.keys(data).forEach(key => {
                    const value = data[key];
                    labels.push(value[1]);
                    values.push(value[0]);
                });

                // Get the canvas element
                var ctx = document.getElementById('accumulatedChart').getContext('2d');

                // Destroy the previous chart if it exists
                if (accumulatedChart) {
                    accumulatedChart.destroy();
                }
                // Create the chart
                accumulatedChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            label: '{{ __('messages.number_of_cases') }}',
                            backgroundColor: 'black',
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: false,
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return context.label + ": " + context.parsed.x;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    display: false
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        },
                    }
                });
            }
        });

    }

    alarms()

    function alarms() {
        $.ajax({
            url: "{{ url('admin/stats/maintenance/alarms') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function (data) {

                $("#temperature_count").html(data.temperature)
                $("#oil_count").html(data.oil)
                $("#transmission_count").html(data.transmission)
            }

        });
    }
</script>


@include('admin.includes.footer')

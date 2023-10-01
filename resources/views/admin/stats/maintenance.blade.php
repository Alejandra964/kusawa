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
<div class="sec-header mb-5">
    <!--begin::Container-->
    <div class="container-fluid row d-flex align-items-stretch justify-content-between p-5">
        <!--begin::Header Menu Wrapper-->
        <div class="col-md-9" id="kt_header_menu_wrapper">
            <!--begin::Header Menu-->
            <div id="kt_header_menu" class="d-flex h-100 align-items-center">
                <!--begin::Header Nav-->
                <ul class="nav align-items-center">
                    {{-- text-white mx-2 bg-primary rounded-0 --}}
                    <li class="nav-item ">
                        <a class="nav-link " href="{{ url('admin/stats/checklists') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.checklist') }}
                        </a>

                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/stats/control') }}" role="button" aria-haspopup="true">
                            {{ __('messages.control') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link text-white mx-2 bg-primary rounded-0"
                            href="{{ url('admin/stats/maintenance') }}" role="button" aria-haspopup="true">
                            {{ __('messages.maintainance') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/stats/productivity') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.productivity') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/stats/security') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.security') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/stats/scoring') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.scoring') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/stats/documents') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.documents') }}
                        </a>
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

<div class="row mb-2">
    <div class="col-md-2">
    </div>
    <div class="col-md-8">
        <div class="card py-2 px-5">
            <div class="row">
                <label class="col-md-1" style="  font-weight: bold;  margin-top: 10px;"
                    for="">{{ __('messages.from') }}:</label>
                <input class="col-md-4 form-control " id="from" type="date" value="{{ date('Y-m-d') }}">

                <label class="col-md-1" style="font-weight: bold;margin-left: 80px;margin-top: 10px;"
                    for="">{{ __('messages.to') }}:</label>
                <input class="col-md-4 form-control" id="to" value="{{ date('Y-m-d') }}" type="date">
                <div class="col-md-1">
                    <button id="search" class="btn btn-sm btn-primary mt-1">Search</button>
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
                {{-- </div>
                </div> --}}

            </div>
        </div>
    </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script type="text/javascript">
    $("#stats_main_menu").addClass("menu-item-active");
    $("#stats_sub_menu").attr('style', "");
    $("#stats_maintenance_menu").addClass("menu-item-active");


    $("#search").on('click', function() {
        alarms()
    });
    maintenance()

    function maintenance() {
        $.ajax({
            url: "{{ url('/admin/stats/maintenance/count') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {
                $("#maintenance_count").html(data.maintenance.length)
                let percentage = (data.maintenance.length / data.all) * 100
                $("#fleet_percentage").html(percentage.toFixed(0) + "%")

                let preventive = 0,
                    corrective = 0,
                    general = 0;
                for (let i = 0; i < data.maintenance.length; i++) {
                    // console.log(data.maintenance[i].closest_maintenance);
                    if (data.maintenance[i].closest_maintenance != null) {
                        if (data.maintenance[i].closest_maintenance.preventive == 1) {
                            preventive++;
                        } else if (data.maintenance[i].closest_maintenance.preventive == 0) {
                            general++;
                        } else if (data.maintenance[i].closest_maintenance.preventive == 2) {
                            corrective++;
                        }
                    }
                }

                $("#preventive_count").html(preventive)
                $("#corrective_count").html(corrective)
                $("#general_count").html(general)
            }

        });
    }


    nextPreventive()

    function nextPreventive() {
        $.ajax({
            url: "{{ url('/admin/stats/maintenance/next/preventive') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {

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

                // Get the canvas element
                var ctx = document.getElementById('preventiveChart').getContext('2d');

                // Create the chart
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: range,
                        datasets: [{
                            data: values,
                            label: '{{ __('messages.number_of_cases') }}',
                            backgroundColor: 'green',
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: false,
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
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

    function nextCorrective() {
        $.ajax({
            url: "{{ url('/admin/stats/maintenance/next/general') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {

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
                    "0-1000"
                ];

                // Get the canvas element
                var ctx = document.getElementById('correctiveChart').getContext('2d');

                // Create the chart
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: range,
                        datasets: [{
                            data: values,
                            label: '{{ __('messages.number_of_cases') }}',
                            backgroundColor: 'green',
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: false,
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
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

    function odometerMaintenance() {
        $.ajax({
            url: "{{ url('/admin/stats/maintenance/odometer') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {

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
                    "0-1000"
                ];

                // Get the canvas element
                var ctx = document.getElementById('odometerChart').getContext('2d');

                // Create the chart
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: range,
                        datasets: [{
                            data: values,
                            label: '{{ __('messages.number_of_cases') }}',
                            backgroundColor: 'green',
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: false,
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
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

    function accumulatedHours() {
        $.ajax({
            url: "{{ url('/admin/stats/maintenance/accumulated/hours') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {


                // console.log(data);
                var labels = [];
                var values = [];

                Object.keys(data).forEach(key => {
                    const value = data[key];
                    labels.push(value.forklift.make);
                    values.push(value.general_hours);
                });
               
                // Get the canvas element
                var ctx = document.getElementById('accumulatedChart').getContext('2d');

                // Create the chart
                var myChart = new Chart(ctx, {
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
                                    label: function(context) {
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
            dataType: "json",
            success: function(data) {

                $("#temperature_count").html(data.temperature)
                $("#oil_count").html(data.oil)
                $("#transmission_count").html(data.transmission)
            }

        });
    }
</script>


@include('admin.includes.footer')

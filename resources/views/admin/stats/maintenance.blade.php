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
                        <a class="nav-link " href="{{ url('admin/stats/checklists') }}" role="button" aria-haspopup="true">
                            {{ __('messages.checklist') }}
                        </a>
                        
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/stats/control') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.control') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link text-white mx-2 bg-primary rounded-0" href="{{ url('admin/stats/maintenance') }}" role="button"
                            aria-haspopup="true">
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
<div id="kt_app_content " class="app-content  flex-column-fluid pt-12">
    <div id="kt_app_content_container" class="app-container  container-xxl ">
        <div class="row gy-5 g-xl-10">
            {{-- <div class="col-xl-7 mb-5 mb-xl-10">
                <div class="row g-lg-5 g-xl-10"> --}}

            <div class="col-md-12 col-xl-12 mb-5 mb-xl-10">

                <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                    <div class="card-body row">
                        <div class="mb-2 col-md-4">
                            {{-- <h3>Operators</h3> --}}
                            <div class=" row">
                                <div class="mb-2 col-md-6">
                                    <p class="fs-4 bold-20"> In Maintenance</p>
                                    <h2 class="p-5" style="color:lightblue" id="maintenance_count"> 0</h2>

                                </div>

                                <div class="mb-2 col-md-6">
                                    <p class="fs-4 bold-20">% Fleet</p>
                                    <h2 class="p-5 " style="    color: lightblue;" id="fleet_percentage"> 0%</h2>
                                </div>
                                <div class="mb-2 col-md-6">
                                    <p class="fs-4 bold-20">Preventive</p>
                                    <h2 class="p-5 text-success" id="preventive_count"> 0</h2>

                                </div>
                                <div class="mb-2 col-md-6">
                                    <p class="fs-4 bold-20">Corrective</p>
                                    <h2 class="p-5 text-danger" id="corrective_count"> 0</h2>

                                </div>

                            </div>

                        </div>

                        <div class="mb-2 col-md-4">
                            <h4>Hours Remaining for Preventive
                                Maintenance</h4>
                            <canvas id="preventiveChart" height="200" width="200"></canvas>
                        </div>
                        <div class="mb-2 col-md-4">
                            <h4>Hours Remaining for General
                                Maintenance</h4>
                            <canvas id="correctiveChart" height="200" width="200"></canvas>
                        </div>


                        <div class="mb-2 col-md-4">
                            <h3>Alarms</h3>
                            <div class=" row">
                                <div class="col-md-12">
                                    <p class="fs-4 bold-20"> Temperature</p>
                                    <h2 class="p-2 text-danger" id="temperature_count"> 0</h2>

                                </div>

                                <div class="col-md-12">
                                    <p class="fs-4 bold-20">Oil Pressure</p>
                                    <h2 class="p-2 " style="    color: orange;" id="oil_count"> 0</h2>
                                </div>
                                <div class="col-md-12">
                                    <p class="fs-4 bold-20">transmission </p>
                                    <h2 class="p-2 " style="    color: violet;" id="transmission_count"> 0</h2>

                                </div>

                            </div>

                        </div>

                        <div class="mb-2 col-md-4">
                            <h4>Odometer Forklift with current General Maintenance</h4>
                            <canvas id="odometerChart" height="200" width="200"></canvas>
                        </div>
                        <div class="mb-2 col-md-4">
                            <h4>Accumulated Hours</h4>
                            <canvas id="accumulatedChart" height="200" width="200"></canvas>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script type="text/javascript">
    $("#stats_main_menu").addClass("menu-item-active");
    $("#stats_sub_menu").attr('style', "");
    $("#stats_maintenance_menu").addClass("menu-item-active");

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
                    corrective = 0;
                for (let i = 0; i < data.maintenance.length; i++) {
                    // console.log(data.maintenance[i].closest_maintenance);
                    if (data.maintenance[i].closest_maintenance != null) {
                        if (data.maintenance[i].closest_maintenance.preventive == 1) {
                            preventive++;
                        } else {
                            corrective++;
                        }
                    }
                }

                $("#preventive_count").html(preventive)
                $("#corrective_count").html(corrective)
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

                var values = [0, 0, 0, 0, 0, 0];
                for (let i = 0; i < data.length; i++) {
                    if (data[i].remaining_hours < 26) {
                        values[4]++

                    } else if (data[i].remaining_hours < 51) {
                        values[3]++
                    } else if (data[i].remaining_hours < 76) {
                        values[2]++

                    } else if (data[i].remaining_hours < 100) {
                        values[1]++

                    } else {
                        values[0]++

                    }

                }

                // Example range values
                var range = ["More than 100", "76-100", "51-75", "26-50", "0-25"];

                // Get the canvas element
                var ctx = document.getElementById('preventiveChart').getContext('2d');

                // Create the chart
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: range,
                        datasets: [{
                            data: values,
                            label: "Number of cases",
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
            url: "{{ url('/admin/stats/maintenance/next/corrective') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {

                var values = [0, 0, 0, 0, 0, 0];
                for (let i = 0; i < data.length; i++) {
                    if (data[i].remaining_hours < 100) {
                        values[4]++

                    } else if (data[i].remaining_hours < 251) {
                        values[3]++
                    } else if (data[i].remaining_hours < 501) {
                        values[2]++

                    } else if (data[i].remaining_hours < 1000) {
                        values[1]++

                    } else {
                        values[0]++

                    }

                }

                // Example range values
                var range = ["More than 1000", "501-1000", "251-500", "101-250", "0-100"];

                // Get the canvas element
                var ctx = document.getElementById('correctiveChart').getContext('2d');

                // Create the chart
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: range,
                        datasets: [{
                            data: values,
                            label: "Number of cases",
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
                for (let i = 0; i < data.length; i++) {
                    if (data[i].odometer < 100) {
                        values[4]++

                    } else if (data[i].odometer < 251) {
                        values[3]++
                    } else if (data[i].odometer < 501) {
                        values[2]++

                    } else if (data[i].odometer < 1000) {
                        values[1]++

                    } else {
                        values[0]++

                    }

                }

                // Example range values
                var range = ["More than 1000", "501-1000", "251-500", "101-250", "0-100"];

                // Get the canvas element
                var ctx = document.getElementById('odometerChart').getContext('2d');

                // Create the chart
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: range,
                        datasets: [{
                            data: values,
                            label: "Number of cases",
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


                console.log(data);
                var labels = [];
                var values = [];


                for (let i = 0; i < data.length; i++) {

                    labels.push(data[i]);
                    values.push(Math.floor(Math.random() * 90) + 10);
                }
                console.log(labels);
                console.log(values);
                // Example range values

                // Get the canvas element
                var ctx = document.getElementById('accumulatedChart').getContext('2d');

                // Create the chart
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            label: "Number of cases",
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
            url: "{{ url('admin/stats/maintenance/alarms') }}",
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

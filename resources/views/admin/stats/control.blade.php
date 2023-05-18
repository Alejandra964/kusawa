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
                        <a class="nav-link" href="{{ url('admin/stats/checklists') }}" role="button" aria-haspopup="true">
                            {{ __('messages.checklist') }}
                        </a>
                        
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link text-white mx-2 bg-primary rounded-0" href="{{ url('admin/stats/control') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.control') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/stats/maintenance') }}" role="button"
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
                        <div class="mb-2 col-md-6">
                            {{-- <h3>Operators</h3> --}}
                            <div class=" row">
                                <div class="mb-2 col-md-8">
                                    <p class="fs-4 bold-20"> Fleet Status</p>
                                    <canvas id="radarChart" height="300" width="300"></canvas>


                                </div>

                                <div class="mb-2 col-md-4">
                                    <div class="row">
                                        <div class=" col-md-12">
                                            <p class="fs-4 bold-20">Working</p>
                                            <h2 class="text-success" id="working_count"> 0</h2>

                                        </div>
                                        <div class=" col-md-12">
                                            <p class="fs-4 bold-20">Idling</p>
                                            <h2 class="text-warning" id="idling_count"> 0</h2>

                                        </div>
                                        <div class=" col-md-12">
                                            <p class="fs-4 bold-20">Shutdown</p>
                                            <h2 class="text-danger" id="in_active_count"> 0</h2>

                                        </div>
                                        <div class=" col-md-12">
                                            <p class="fs-4 bold-20">In Maintenance</p>
                                            <h2 style="color:lightblue" id="maintenance_count"> 0</h2>

                                        </div>
                                        <div class=" col-md-12">
                                            <p class="fs-4 bold-20">In Transit</p>
                                            <h2 style="color:violet" id="transit_count"> 0</h2>

                                        </div>
                                        <div class=" col-md-12">
                                            <p class="fs-4 bold-20">No data</p>
                                            <h2 style="color:gray" id="no_data_count"> 0</h2>

                                        </div>
                                    </div>
                                </div>


                            </div>

                        </div>

                        <div class="mb-2 col-md-3">
                            <h4>Distribution by engine condition</h4>
                            <div class=" row">

                                <div class="mb-2 col-md-12">
                                    {{-- <p style="font-weight:bold"> On</p> --}}
                                    <canvas id="ignitionOnChart" height="180"
                                        width="210"></canvas>

                                </div>
                                <div class="mb-2 col-md-12">
                                    {{-- <p style="font-weight:bold"> Off</p> --}}
                                    <canvas id="ignitionOffChart" height="180"
                                        width="210"></canvas>

                                </div>
                            </div>


                        </div>

                        <div class="mb-2 col-md-3">
                            <div class=" row">
                                <div class="mb-2 col-md-12">
                                    <h4>Idle Hours</h4>
                                    <h2 class="p-5 text-primary" id="license_count"> 0%</h2>
                                </div>

                                <div class="mb-2 col-md-12">
                                    <h4>Idle operators</h4>
                                    <h2 class="p-5 " style="    color: orange;" id="idle_operators"> 0</h2>
                                </div>
                               

                            </div>

                        </div>

                        <div class="mb-2 col-md-4">
                            <div class="row" style="margin-top: 50px;">
                                <div class="mb-2 col-md-6">
                                    <h6>Excessive Speed</h6>
                                    <h2 class="p-5 " style="color: blue;"> 0</h2>
                                </div>
                                <div class="mb-2 col-md-6">
                                    <h6>Operators</h6>
                                    <h2 class="p-5 " style="color: red;"> 0</h2>
                                </div>
                            </div>

                        </div>
                        <div class="mb-2 col-md-4">
                            <div class="row" style="margin-top: 50px;">
                                <div class="mb-2 col-md-6">
                                    <h6>Hard Braking</h6>
                                    <h2 class="p-5 " style="color: blue;"> 0</h2>
                                </div>
                                <div class="mb-2 col-md-6">
                                    <h6>Operators</h6>
                                    <h2 class="p-5 " style="color: red;"> 0</h2>
                                </div>
                            </div>

                        </div>
                        <div class="mb-2 col-md-4">
                            <div class="row" style="margin-top: 50px;">
                                <div class="mb-2 col-md-6">
                                    <h6>Impacts</h6>
                                    <h2 class="p-5 " style="color: blue;"> 0</h2>
                                </div>
                                <div class="mb-2 col-md-6">
                                    <h6>Operators</h6>
                                    <h2 class="p-5 " style="color: red;"> 0</h2>
                                </div>
                            </div>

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
    $("#stats_sub_menu").attr('style',"");
    $("#stats_control_menu").addClass("menu-item-active");

    status()

    function status() {
        $.ajax({
            url: "{{ url('admin/stats/control/status') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {

                $("#working_count").html(data.moving)
                $("#idling_count").html(data.idle)
                $("#in_active_count").html(data.inActive)
                $("#maintenance_count").html(data.maintenance)
                $("#transit_count").html(data.transit)
                $("#no_data_count").html(data.no_data)
                var labels = [];
                var values = [];
                for (let property in data) {
                    var modifiedProperty = property.replace(/_/g, ' ');
                    modifiedProperty = modifiedProperty.charAt(0).toUpperCase() + modifiedProperty.slice(1);
                    labels.push(modifiedProperty);
                    values.push(data[property]);
                }
                console.log(labels);
                console.log(values);
                var radarCanvas = document.getElementById("radarChart");
                var data = {
                    labels: labels,
                    datasets: [{
                        label: "Number of cases",
                        data: values, // Add your data values here
                        backgroundColor: "red", // Set the background color
                        borderColor: "red", // Set the border color
                        pointBackgroundColor: "red", // Set the point background color
                        pointBorderColor: "#fff", // Set the point border color
                        pointHoverBackgroundColor: "#fff", // Set the point hover background color
                        pointHoverBorderColor: "red", // Set the point hover border color
                    }, ],
                };
                var options = {
                    scale: {
                        ticks: {
                            beginAtZero: true,
                            min: 0,
                            max: 100,
                            stepSize: 20,
                        },
                    },
                };
                var radarChart = new Chart(radarCanvas, {
                    type: "radar",
                    data: data,
                    options: options,
                });
            }
        });

    }



    ignition()

    function ignition() {
        $.ajax({
            url: "{{ url('/admin/stats/control/ignition') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {

                console.log(data);
                var labels = [];
                var values = [];


                for (let property in data[0]) {
                    var modifiedProperty = property.split('_')[0];
                    modifiedProperty = modifiedProperty.charAt(0).toUpperCase() + modifiedProperty.slice(1);
                    labels.push(modifiedProperty);
                    values.push(data[0][property]);
                }

                console.log(labels);
                console.log(values);


                // Get the canvas element
                var ctx = document.getElementById('ignitionOnChart').getContext('2d');

                // Create the chart
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            label: "On",
                            backgroundColor: 'blue',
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



                var labels = [];
                var values = [];


                for (let property in data[1]) {
                    var modifiedProperty = property.split('_')[0];
                    modifiedProperty = modifiedProperty.charAt(0).toUpperCase() + modifiedProperty.slice(1);
                    labels.push(modifiedProperty);
                    values.push(data[1][property]);
                }

                console.log(labels);
                console.log(values);


                // Get the canvas element
                var ctx = document.getElementById('ignitionOffChart').getContext('2d');

                // Create the chart
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            label: "Off",
                            backgroundColor: 'red',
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


</script>

@include('admin.includes.footer')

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
                        <a class="nav-link" href="{{ url('admin/trends/checklists') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.checklist') }}
                        </a>

                    </li>
                    <li class="nav-item ">
                        <a class="nav-link text-white mx-2 bg-primary rounded-0"
                            href="{{ url('admin/trends/control') }}" role="button" aria-haspopup="true">
                            {{ __('messages.control') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/trends/maintenance') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.maintainance') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/trends/productivity') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.productivity') }}
                        </a>
                    </li>
                    {{-- <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/trends/security') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.security') }}
                        </a>
                    </li> --}}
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

                <div class="h-md-100" dir="ltr" style="min-height: 400px;">
                    <div class="row">
                        {{-- <div class="p-1 col-md-4">
                            <div class="card p-2" style="background-color: rgba(215, 5, 4, 0.2);">
                                <h4 class="fs-4 bold-20">{{ __('messages.fleet_status') }}</h4>

                                <div class="py-10 text-center">
                                    <div id="not-observed">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-4">
                            <div class="card p-2">

                                <h4 class="fs-4 bold-20"> {{ __('messages.distribution_by_engine') }}</h4>

                                <div class="py-10 text-center">
                                    <canvas id="ignition-chart" height="290"></canvas>
                                </div>
                            </div>
                        </div> --}}
                        <div class="p-1 col-md-6">
                            <div class="card p-2" style="  background-color: rgba(152, 182, 176, 0.2);">
                                <h4 class="fs-4 bold-20">{{ __('messages.overspeed') }}</h4>

                                <div class="py-10 text-center">
                                    {{-- <div id="overpeed-count">
                                        <div class="spinner"></div>

                                    </div> --}}
                                    <canvas id="overpeed-count" height="280"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-6">
                            <div class="card p-2" style="  background-color: rgba(190, 161, 156, 0.2);">

                                <h4 class="fs-4 bold-20">{{ __('messages.hard_braking') }}</h4>

                                <div class="py-10 text-center">
                                    <canvas id="braking-chart" height="280"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-6">
                            <div class="card p-2" style="background-color: rgba(249, 201, 91, 0.2);">

                                <h4 class="fs-4 bold-20">{{ __('messages.geofence_exits') }}</h4>

                                <div class="py-10 text-center">
                                    <canvas id="geofenes-chart" height="280"></canvas>
                                </div>
                            </div>
                        </div>

                        <div class="p-1 col-md-6">
                            <div class="card p-2" style="background-color: rgba(215, 5, 4, 0.2);">

                                <h4 class="fs-4 bold-20">{{ __('messages.impacts') }}</h4>

                                <div class="py-10 text-center">
                                    <canvas id="impact-chart" height="280"></canvas>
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.37.1/apexcharts.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.6.0/dist/chart.min.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> --}}

<script type="text/javascript">
    $("#trends_main_menu").addClass("menu-item-active");
    $("#trends_sub_menu").attr('style', "");
    $("#trends_control_menu").addClass("menu-item-active");

    var months = [];
    var years = [];
    const date = new Date();
    date.setDate(10);
    for (let i = 0; i < 6; i++) {
        const monthName = date.toLocaleString('default', {
            month: 'long'
        });
        months.push(monthName);
        const year = date.getFullYear().toString().slice(-2);
        years.push(year);
        date.setMonth(date.getMonth() - 1);
    }
    months = months.reverse()
    years = years.reverse()


    var months_labels = []
    months.forEach((element, index) => {
        if (element == "January")
            months_labels.push("{{ __('messages.January') }}" + "-" + years[index]);
        if (element == "February")
            months_labels.push("{{ __('messages.February') }}" + "-" + years[index]);
        if (element == "March")
            months_labels.push("{{ __('messages.March') }}" + "-" + years[index]);
        if (element == "April")
            months_labels.push("{{ __('messages.April') }}" + "-" + years[index]);
        if (element == "May")
            months_labels.push("{{ __('messages.May') }}" + "-" + years[index]);
        if (element == "June")
            months_labels.push("{{ __('messages.June') }}" + "-" + years[index]);
        if (element == "July")
            months_labels.push("{{ __('messages.July') }}" + "-" + years[index]);
        if (element == "August")
            months_labels.push("{{ __('messages.August') }}" + "-" + years[index]);
        if (element == "September")
            months_labels.push("{{ __('messages.September') }}" + "-" + years[index]);
        if (element == "October")
            months_labels.push("{{ __('messages.October') }}" + "-" + years[index]);
        if (element == "November")
            months_labels.push("{{ __('messages.November') }}" + "-" + years[index]);
        if (element == "December")
            months_labels.push("{{ __('messages.December') }}" + "-" + years[index]);
    });


    noObservations()

    function noObservations() {
        $.ajax({
            url: "{{ url('admin/trends/control/overspeed/count') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {


                // console.log(months);
                // console.log(data);
                var overspeed = []
                months.forEach(function(month, index) {
                    overspeed[index] = 0
                    Object.keys(data).forEach(function(m, i) {
                        // console.log(month);
                        // console.log(m);
                        // console.log(i);
                        if (month == m)
                            overspeed[index] = data[m]
                    });
                });

                console.log(overspeed);


                var not_observed_months = [0, 3, 5, 12, 5, 1]

                // $("#not-observed").html('')
                $("#overpeed-count").html('')
                // console.log(data);
                // var options1 = {
                //     chart: {
                //         height: 280,
                //         type: "area",
                //         toolbar: {
                //             show: false
                //         },
                //         zoom: {
                //             enabled: false
                //         }
                //     },

                //     dataLabels: {
                //         enabled: false
                //     },
                //     series: [{
                //         name: "Forklifts",
                //         data: not_observed_months
                //     }],

                //     fill: {
                //         type: "gradient",
                //         gradient: {
                //             shadeIntensity: 1,
                //             opacityFrom: 0.7,
                //             opacityTo: 0.9,
                //             stops: months_labels
                //         }
                //     },
                //     xaxis: {
                //         title: {
                //             display: true,
                //             text: '{{ __('messages.months') }}'
                //         },
                //         categories: months_labels
                //     },
                //     yaxis: {
                //         tickAmount: Math.max(...not_observed_months),
                //         labels: {
                //             formatter: function(val) {
                //                 return Math.round(
                //                     val);
                //             }
                //         },
                //         title: {
                //             display: true,
                //             text: '{{ __('messages.number_of_forklifts') }}'
                //         },
                //     },
                //     colors: ['#d70504']
                // };
                // var chart1 = new ApexCharts(document.querySelector("#not-observed"), options1);
                // chart1.render();

                // var options1 = {
                //     chart: {
                //         height: 280,
                //         type: "area",
                //         toolbar: {
                //             show: false
                //         },
                //         zoom: {
                //             enabled: false
                //         }
                //     },

                //     dataLabels: {
                //         enabled: false
                //     },
                //     series: [{
                //         name: "{{ __('messages.number_of_events') }}",
                //         data: overspeed
                //     }],

                //     fill: {
                //         type: "gradient",
                //         gradient: {
                //             shadeIntensity: 1,
                //             opacityFrom: 0.7,
                //             opacityTo: 0.9,
                //             stops: months_labels
                //         }
                //     },
                //     xaxis: {
                //         title: {
                //             display: true,
                //             text: '{{ __('messages.months') }}'
                //         },
                //         categories: months_labels
                //     },
                //     yaxis: {
                //         tickAmount: 5,
                //         labels: {
                //             formatter: function(val) {
                //                 return Math.round(
                //                     val);
                //             }
                //         },
                //         title: {
                //             display: true,
                //             text: '{{ __('messages.alarms') }}'
                //         },
                //     },
                //     colors: ['#9F000F']
                // };

                // var chart1 = new ApexCharts(document.querySelector("#overpeed-count"), options1);
                // chart1.render();


                var chartData = {
                    labels: months_labels,
                    datasets: [{
                        label: "{{ __('messages.overspeed') }}",
                        backgroundColor: "#98b6b0",
                        data: overspeed
                    }]
                };

                var chartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: '{{ __('messages.months') }}',
                                font: {
                                weight: '700',
                                family: 'Arial',
                            }
                            },
                           
                        },
                        y: {
                            ticks: {
                                beginAtZero: true
                            },
                            title: {
                                display: true,
                                text: '{{ __('messages.alarms') }}',
                                font: {
                                    weight: '700',
                                    family: 'Arial',
                                }
                            },
                        }
                    }
                };

                // Initialize the chart
                var ctx = document.getElementById("overpeed-count").getContext("2d");
                var myChart = new Chart(ctx, {
                    type: 'line',
                    data: chartData,
                    options: chartOptions
                });

            }
        });

    }




    // ignition()

    // function ignition() {


    //     $.ajax({
    //         url: "{{ url('/admin/trends/control/ignition') }}",
    //         method: "GET",
    //         dataType: "json",
    //         success: function(data) {
    //             var braking = []
    //             months.forEach(function(month, index) {

    //                 // console.log(month);
    //                 braking.push(data[month])

    //             });



    //             var ignitionOn = []
    //             var ignitionOff = []
    //             months.forEach(function(month, index) {
    //                 ignitionOn[index] = data[month][0]
    //                 ignitionOff[index] = data[month][1]
    //             });

    //             console.log(ignitionOn);
    //             console.log(ignitionOff);

    //             var chartData = {
    //                 labels: months_labels,
    //                 datasets: [{
    //                     label: "Off",
    //                     backgroundColor: "#d70504",
    //                     data: ignitionOff
    //                 }, {
    //                     label: "On",
    //                     backgroundColor: "#2d6e66",
    //                     data: ignitionOn
    //                 }]
    //             };


    //             var chartOptions = {
    //                 responsive: true,
    //                 maintainAspectRatio: false,
    //                 scales: {
    //                     x: {
    //                         title: {
    //                             display: true,
    //                             text: '{{ __('messages.months') }}',
    //                             font: {
    //                             weight: '700',
    //                             family: 'Arial',
    //                         }
    //                         }
    //                     },
    //                     y: {
    //                         ticks: {
    //                             beginAtZero: true
    //                         },
    //                         title: {
    //                             display: true,
    //                             text: '{{ __('messages.number_of_forklifts') }}',
    //                             font: {
    //                             weight: '700',
    //                             family: 'Arial',
    //                         }
    //                         }
    //                     }

    //                 }
    //             };
    //             // Initialize the chart
    //             var ctx = document.getElementById("ignition-chart").getContext("2d");
    //             var myChart = new Chart(ctx, {
    //                 type: 'bar',
    //                 // height: 280px;
    //                 data: chartData,
    //                 options: chartOptions
    //             });

    //         }
    //     });

    // }

    goefences()

    function goefences() {
        $.ajax({
            url: "{{ url('admin/trends/control/geofences') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {
                var geofences = []
                months.forEach(function(month, index) {

                    // console.log(month);
                    geofences.push(data[month])

                });
                var chartData = {
                    labels: months_labels,
                    datasets: [{
                        label: "{{ __('messages.geofences') }}",
                        backgroundColor: "#f9c95b",
                        data: geofences
                    }]
                };

                var chartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: '{{ __('messages.months') }}',
                                font: {
                                weight: '700',
                                family: 'Arial',
                            }
                            },
                           
                        },
                        y: {
                            ticks: {
                                beginAtZero: true
                            },
                            title: {
                                display: true,
                                text: '{{ __('messages.alarms') }}',
                                font: {
                                    weight: '700',
                                    family: 'Arial',
                                }
                            },
                        }
                    }
                };

                // Initialize the chart
                var ctx = document.getElementById("geofenes-chart").getContext("2d");
                var myChart = new Chart(ctx, {
                    type: 'line',
                    data: chartData,
                    options: chartOptions
                });
            }
        });

    }
    braking()

    function braking() {
        $.ajax({
            url: "{{ url('admin/trends/control/braking') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {
                var braking = []
                months.forEach(function(month, index) {

                    // console.log(month);
                    braking.push(data[month])

                });
                var chartData = {
                    labels: months_labels,
                    datasets: [{
                        label: "{{ __('messages.hard_braking') }}",
                        backgroundColor: "#bea19c",
                        data: braking
                    }]
                };

                var chartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: '{{ __('messages.months') }}',
                                font: {
                                weight: '700',
                                family: 'Arial',
                            }
                            },
                        },
                        y: {
                            ticks: {
                                beginAtZero: true,
                            },
                            title: {
                                display: true,
                                text: '{{ __('messages.alarms') }}',
                                font: {
                                weight: '700',
                                family: 'Arial',
                            }
                            },
                            
                        }
                    }
                };

                // Initialize the chart
                var ctx = document.getElementById("braking-chart").getContext("2d");
                var myChart = new Chart(ctx, {
                    type: 'line',
                    data: chartData,
                    options: chartOptions
                });

            }
        });

    }


    impact()

    function impact() {
        $.ajax({
            url: "{{ url('admin/trends/control/impacts') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {
                var impact = []
                months.forEach(function(month, index) {

                    // console.log(month);
                    impact.push(data[month])

                });
                var chartData = {
                    labels: months_labels,
                    datasets: [{
                        label: "{{ __('messages.impacts') }}",
                        backgroundColor: "#d70504",
                        data: impact
                    }]
                };

                var chartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: '{{ __('messages.months') }}',
                                font: {
                                weight: '700',
                                family: 'Arial',
                            }
                            },
                           
                        },
                        y: {
                            ticks: {
                                beginAtZero: true
                            },
                            title: {
                                display: true,
                                text: '{{ __('messages.number_of_forklifts') }}',
                                font: {
                                weight: '700',
                                family: 'Arial',
                            }
                            },
                           
                        }
                    }
                };

                // Initialize the chart
                var ctx = document.getElementById("impact-chart").getContext("2d");
                var myChart = new Chart(ctx, {
                    type: 'line',
                    data: chartData,
                    options: chartOptions
                });
            }
        });

    }
</script>


@include('admin.includes.footer')

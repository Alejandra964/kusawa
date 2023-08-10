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
                        <a class="nav-link" href="{{ url('admin/trends/control') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.control') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link text-white mx-2 bg-primary rounded-0"
                            href="{{ url('admin/trends/maintenance') }}" role="button" aria-haspopup="true">
                            {{ __('messages.maintainance') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/trends/productivity') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.productivity') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/trends/security') }}" role="button"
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

                <div class="h-md-100" dir="ltr" style="min-height: 400px;">
                    <div class="row">
                        <div class="p-1 col-md-4">
                            <div class="p-2 card">
                                <h4 class="fs-4 bold-20">Maintenance</h4>

                                <div class="py-5 text-center">
                                    <canvas id="maintenance-chart" height="295"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-4">
                            <div class="p-2 card" style="background-color: rgba(215, 5, 4, 0.3);">
                                <h4 class="fs-4 bold-20">{{ __('messages.preventive_maintenance') }}</h4>

                                <div class="py-5 text-center">
                                    <div id="next-preventive">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-4">
                            <div class="p-2 card" style=" background-color: rgba(45, 110, 102, 0.2);">
                                <h4 class="fs-4 bold-20"> General Maintenance</h4>

                                <div class="py-5 text-center">
                                    <div id="next-corrective">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-6">
                            <div class="p-2 card">
                                <h4 class="fs-4 bold-20">Evolution</h4>

                                <div class="py-2 text-center">
                                    <canvas id="evolution" height="150"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-6">
                            <div class="p-2 card" style="background-color: rgba(155, 27, 48, 0.2);">
                                <h4 class="fs-4 bold-20">Odometer Forklift with Current Preventive Maintenance</h4>

                                <div class="py-5 text-center">
                                    <div id="odometer-chart">
                                        {{-- <div class="spinner"></div> --}}

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-12">
                            <div class="p-1 card">
                                <h4 class="fs-4 bold-20">Hours Accumulated by Forklift Brands</h4>

                                <div class="py-5 text-center">
                                    <div id="hours-chart">
                                        {{-- <div class="spinner"></div> --}}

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

<script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.37.1/apexcharts.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.6.0/dist/chart.min.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> --}}

<script type="text/javascript">
    var months = [];
    const date = new Date();
    date.setDate(10);
    for (let i = 0; i < 6; i++) {
        const monthName = date.toLocaleString('default', {
            month: 'long'
        });
        months.push(monthName);
        date.setMonth(date.getMonth() - 1);
    }
    months = months.reverse()




    $("#trends_main_menu").addClass("menu-item-active");
    $("#trends_sub_menu").attr('style', "");
    $("#trends_maintenance_menu").addClass("menu-item-active");


    odometer()

    function odometer() {
        var months_try = ["January", "February", "March", "April", "May", "June"];
        var not_observed_months = [30, 40, 35, 50, 45, 60];

        var options1 = {
            chart: {
                height: 280,
                type: "area",
                toolbar: {
                    show: false
                },
                zoom: {
                    enabled: false
                }
            },
            dataLabels: {
                enabled: false
            },
            series: [{
                name: "Forklifts",
                data: not_observed_months
            }],
            fill: {
                type: "gradient",
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.9,
                    stops: months
                }
            },
            xaxis: {
                title: 'Months',
                categories: months_try
            },

            colors: ['#9B1B30']
        };

        var chart1 = new ApexCharts(document.querySelector("#odometer-chart"), options1);
        chart1.render();
    }
    hours()

    function hours() {
        var months_try = ["January", "February", "March", "April", "May", "June"];
        var not_observed_months = [30, 40, 35, 50, 45, 60];
        var not_observed_months1 = [10, 30, 75, 5, 450, 500];
        var not_observed_months2 = [50, 50, 75, 150, 105, 60];

        var options1 = {
            chart: {
                height: 280,
                type: "area",
                toolbar: {
                    show: false
                },
                zoom: {
                    enabled: false
                }
            },
            dataLabels: {
                enabled: false
            },
            series: [{
                name: "Volvo",
                data: not_observed_months
            }, {
                name: "Mod6",
                data: not_observed_months1
            }, {
                name: "T34ERS",
                data: not_observed_months2
            }],
            fill: {
                type: "gradient",
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.9,
                    stops: months
                }
            },
            xaxis: {
                title: 'Months',
                categories: months_try
            },

            colors: ['#fcc100', '#0061fc', '#6500fc']
        };

        var chart1 = new ApexCharts(document.querySelector("#hours-chart"), options1);
        chart1.render();
    }
    nextMaintenance()

    function nextMaintenance() {
        $.ajax({
            url: "{{ url('admin/trends/maintenance/next') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {



                var upcoming_months = []
                const date = new Date();
                date.setDate(10);
                for (let i = 0; i < 6; i++) {
                    var monthName = date.toLocaleString('default', {
                        month: 'long'
                    });
                    upcoming_months.push(monthName);
                    date.setMonth(date.getMonth() + 1);
                }
                // upcoming_months = upcoming_months.reverse()


                var preventive = []
                var corrective = []
                upcoming_months.forEach(function(month, index) {
                    corrective[index] = data[month][0]
                    preventive[index] = data[month][1]
                });


                $("#next-preventive").html('')
                $("#next-corrective").html('')
                // console.log(data);
                var options1 = {
                    chart: {
                        height: 280,
                        type: "area",
                        toolbar: {
                            show: false
                        },
                        zoom: {
                            enabled: false
                        }
                    },

                    dataLabels: {
                        enabled: false
                    },
                    series: [{
                        name: "Maintenance",
                        data: preventive
                    }],

                    fill: {
                        type: "gradient",
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.7,
                            opacityTo: 0.9,
                            stops: upcoming_months
                        }
                    },
                    xaxis: {
                        title: 'Upcoming Months',
                        categories: upcoming_months
                    },
                    yaxis: {
                        tickAmount: Math.max(...preventive),
                        labels: {
                            formatter: function(val) {
                                return Math.round(
                                    val);
                            }
                        }
                    },
                    colors: ['#d70504']
                };
                var chart1 = new ApexCharts(document.querySelector("#next-preventive"), options1);
                chart1.render();

                var options1 = {
                    chart: {
                        height: 280,
                        type: "area",
                        toolbar: {
                            show: false
                        },
                        zoom: {
                            enabled: false
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    series: [{
                        name: "Maintenance",
                        data: corrective
                    }],

                    fill: {
                        type: "gradient",
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.7,
                            opacityTo: 0.9,
                            stops: upcoming_months
                        }
                    },
                    xaxis: {
                        title: 'Upcoming Months',
                        categories: upcoming_months
                    },
                    yaxis: {
                        tickAmount: Math.max(...corrective),
                        labels: {
                            formatter: function(val) {
                                return Math.round(
                                    val);
                            }
                        }
                    },
                    colors: ['#2d6e66']
                };

                var chart1 = new ApexCharts(document.querySelector("#next-corrective"), options1);
                chart1.render();

            }
        });

    }


    maintenance()

    function maintenance() {
        $.ajax({
            url: "{{ url('admin/trends/maintenance/total') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {
                var preventive = []
                var corrective = []
                months.forEach(function(month, index) {

                    // console.log(month);
                    corrective.push(data[month][0])
                    preventive.push(data[month][1])

                });
                var chartData = {
                    labels: months,
                    datasets: [{
                        label: "Preventive",
                        backgroundColor: "green",
                        data: preventive
                    }, {
                        label: "Corrective",
                        backgroundColor: "orange",
                        data: corrective
                    }]
                };

                var chartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        yaxis: {
                            tickAmount: Math.max(...preventive) + Math.max(...corrective),
                            labels: {
                                formatter: function(val) {
                                    return Math.round(
                                        val);
                                }
                            }
                        },
                    }
                };

                // Initialize the chart
                var ctx = document.getElementById("maintenance-chart").getContext("2d");
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: chartData,
                    options: chartOptions
                });
            }
        });

    }


    evolution()

    function evolution() {
        $.ajax({
            url: "{{ url('admin/trends/checklists/observations/evolution') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {
                // Get the canvas element
                var ctx = document.getElementById('evolution').getContext('2d');

                // Define the data for the chart
                var chart_data = {
                    labels: months,
                    datasets: [{
                            label: 'Engine Oil',
                            data: data.engine_oil,
                            borderColor: '#FF0000',
                            tension: 0.4
                        },
                        {
                            label: 'Hydraulic Oil',
                            data: data.hydraulic_oil,
                            borderColor: '#FFA500 ',
                            tension: 0.4
                        },
                        {
                            label: 'Brake Fluid',
                            data: data.brake_fluid,
                            borderColor: '#FFFF00',
                            tension: 0.4
                        },
                        {
                            label: 'Battery Electrolyte',
                            data: data.battery_electrolyte,
                            borderColor: '#008000',
                            tension: 0.4
                        },
                        {
                            label: 'Fuel',
                            data: data.fuel,
                            borderColor: '#00FFFF',
                            tension: 0.4
                        },
                        {
                            label: 'Leaks',
                            data: data.Leaks,
                            borderColor: '#0000FF ',
                            tension: 0.4
                        },
                        {
                            label: 'Mast Chains',
                            data: data.mast_chains,
                            borderColor: '#800080',
                            tension: 0.4
                        },
                        {
                            label: 'Hydraulic Drive',
                            data: data.hydraulic_drive,
                            borderColor: '#FFC0CB ',
                            tension: 0.4
                        },
                        {
                            label: 'Hydraulic Hoses',
                            data: data.hydraulic_hoses,
                            borderColor: '#808080',
                            tension: 0.4
                        },
                        {
                            label: 'Mirrors',
                            data: data.mirrors,
                            borderColor: '#FFD700',
                            tension: 0.4
                        },
                        {
                            label: 'Pedals',
                            data: data.pedals,
                            borderColor: '#00FF00 ',
                            tension: 0.4
                        },
                        {
                            label: 'Tires',
                            data: data.tires,
                            borderColor: '#800000',
                            tension: 0.4
                        },
                        {
                            label: 'Forks',
                            data: data.forks,
                            borderColor: '#FF69B4',
                            tension: 0.4
                        },
                        {
                            label: 'Retro horn',
                            data: data.retro_horn,
                            borderColor: '#9400D3',
                            tension: 0.4
                        },
                        {
                            label: 'Flasher-Beacon',
                            data: data.flasher_beacon,
                            borderColor: '#00BFFF ',
                            tension: 0.4
                        },
                    ]
                };

                // Create the chart
                var myChart = new Chart(ctx, {
                    type: 'line',
                    data: chart_data,
                    options: {
                        responsive: true,
                        plugins: {
                            title: {
                                display: true,
                                text: ' Evolution of Checklist Observations'
                            },
                            legend: {
                                display: true,
                                position: 'bottom'
                            }
                        }
                    }
                });


            }
        });

    }



    // braking()

    // function braking() {
    //     $.ajax({
    //         url: "{{ url('admin/trends/control/braking') }}",
    //         method: "GET",
    //         dataType: "json",
    //         success: function(data) {
    //             var braking = []
    //             months.forEach(function(month, index) {

    //                 // console.log(month);
    //                 braking.push(data[month])

    //             });
    //             var chartData = {
    //                 labels: months,
    //                 datasets: [{
    //                     label: "Braking",
    //                     backgroundColor: "violet",
    //                     data: braking
    //                 }]
    //             };

    //             var chartOptions = {
    //                 responsive: true,
    //                 maintainAspectRatio: false,
    //                 scales: {
    //                     yAxes: [{
    //                         ticks: {
    //                             beginAtZero: true
    //                         }
    //                     }]
    //                 }
    //             };

    //             // Initialize the chart
    //             var ctx = document.getElementById("braking-chart").getContext("2d");
    //             var myChart = new Chart(ctx, {
    //                 type: 'bar',
    //                 data: chartData,
    //                 options: chartOptions
    //             });
    //         }
    //     });

    // }


    // impact()

    // function impact() {
    //     $.ajax({
    //         url: "{{ url('admin/trends/control/impacts') }}",
    //         method: "GET",
    //         dataType: "json",
    //         success: function(data) {
    //             var impact = []
    //             months.forEach(function(month, index) {

    //                 // console.log(month);
    //                 impact.push(data[month])

    //             });
    //             var chartData = {
    //                 labels: months,
    //                 datasets: [{
    //                     label: "Impacts",
    //                     backgroundColor: "red",
    //                     data: impact
    //                 }]
    //             };

    //             var chartOptions = {
    //                 responsive: true,
    //                 maintainAspectRatio: false,
    //                 scales: {
    //                     yAxes: [{
    //                         ticks: {
    //                             beginAtZero: true
    //                         }
    //                     }]
    //                 }
    //             };

    //             // Initialize the chart
    //             var ctx = document.getElementById("impact-chart").getContext("2d");
    //             var myChart = new Chart(ctx, {
    //                 type: 'bar',
    //                 data: chartData,
    //                 options: chartOptions
    //             });
    //         }
    //     });

    // }
</script>


@include('admin.includes.footer')

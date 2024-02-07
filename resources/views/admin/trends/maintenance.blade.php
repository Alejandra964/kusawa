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
                        <div class="p-1 col-md-6">
                            <div class="p-4 card" style="background-color: rgba(249, 201, 91, 0.2);">
                                <h4 class="fs-4 bold-20">{{ __('messages.maintenance_types') }}</h4>

                                <div class="py-5 text-center">
                                    <canvas id="maintenance-chart" height="295"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-6">
                            <div class="p-4 card" style=" background-color: rgba(45, 110, 102, 0.2);">
                                <h4 class="fs-4 bold-20"> {{ __('messages.corrective_performed') }}</h4>

                                <div class="py-5 text-center">
                                    <div id="corrective">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-6">
                            <div class="p-4 card" style="background-color:#bea19c8c;">
                                <h4 class="fs-4 bold-20">{{ __('messages.upcoming_preventive') }}</h4>

                                <div class="py-5 text-center">
                                    <div id="next-preventive">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-6">
                            <div class="p-4 card" style=" background-color: rgba(45, 110, 102, 0.2);">
                                <h4 class="fs-4 bold-20"> {{ __('messages.upcoming_general') }}</h4>

                                <div class="py-5 text-center">
                                    <div id="next-general">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- <div class="p-1 col-md-6">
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
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-12">
                            <div class="p-1 card">
                                <h4 class="fs-4 bold-20">Hours Accumulated by Forklift Brands</h4>

                                <div class="py-5 text-center">
                                    <div id="hours-chart">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div> --}}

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
    var upcoming_months = [];
    var years = [];
    var upcoming_years = [];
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

    const date2 = new Date();
    date2.setDate(10);
    for (let i = 0; i < 6; i++) {
        const monthName = date2.toLocaleString('default', {
            month: 'long'
        });
        upcoming_months.push(monthName);
        const year = date2.getFullYear().toString().slice(-2);
        upcoming_years.push(year);
        date2.setMonth(date2.getMonth() + 1);
    }
    // console.log(upcoming_months)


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

    var upcoming_months_labels = []
    upcoming_months.forEach((element, index) => {
        if (element == "January")
            upcoming_months_labels.push("{{ __('messages.January') }}" + "-" + upcoming_years[index]);
        if (element == "February")
            upcoming_months_labels.push("{{ __('messages.February') }}" + "-" + upcoming_years[index]);
        if (element == "March")
            upcoming_months_labels.push("{{ __('messages.March') }}" + "-" + upcoming_years[index]);
        if (element == "April")
            upcoming_months_labels.push("{{ __('messages.April') }}" + "-" + upcoming_years[index]);
        if (element == "May")
            upcoming_months_labels.push("{{ __('messages.May') }}" + "-" + upcoming_years[index]);
        if (element == "June")
            upcoming_months_labels.push("{{ __('messages.June') }}" + "-" + upcoming_years[index]);
        if (element == "July")
            upcoming_months_labels.push("{{ __('messages.July') }}" + "-" + upcoming_years[index]);
        if (element == "August")
            upcoming_months_labels.push("{{ __('messages.August') }}" + "-" + upcoming_years[index]);
        if (element == "September")
            upcoming_months_labels.push("{{ __('messages.September') }}" + "-" + upcoming_years[index]);
        if (element == "October")
            upcoming_months_labels.push("{{ __('messages.October') }}" + "-" + upcoming_years[index]);
        if (element == "November")
            upcoming_months_labels.push("{{ __('messages.November') }}" + "-" + upcoming_years[index]);
        if (element == "December")
            upcoming_months_labels.push("{{ __('messages.December') }}" + "-" + upcoming_years[index]);
    });





    $("#trends_main_menu").addClass("menu-item-active");
    $("#trends_sub_menu").attr('style', "");
    $("#trends_maintenance_menu").addClass("menu-item-active");


    // odometer()

    // function odometer() {
    //     var months_try = ["January", "February", "March", "April", "May", "June"];
    //     var not_observed_months = [30, 40, 35, 50, 45, 60];

    //     var options1 = {
    //         chart: {
    //             height: 280,
    //             type: "area",
    //             toolbar: {
    //                 show: false
    //             },
    //             zoom: {
    //                 enabled: false
    //             }
    //         },
    //         dataLabels: {
    //             enabled: false
    //         },
    //         series: [{
    //             name: "Forklifts",
    //             data: not_observed_months
    //         }],
    //         fill: {
    //             type: "gradient",
    //             gradient: {
    //                 shadeIntensity: 1,
    //                 opacityFrom: 0.7,
    //                 opacityTo: 0.9,
    //                 stops: months_labels
    //             }
    //         },
    //         xaxis: {
    //             title: 'Months',
    //             categories: months_labels
    //         },

    //         colors: ['#9B1B30']
    //     };

    //     var chart1 = new ApexCharts(document.querySelector("#odometer-chart"), options1);
    //     chart1.render();
    // }

    // hours()

    // function hours() {
    //     var months_try = ["January", "February", "March", "April", "May", "June"];
    //     var not_observed_months = [30, 40, 35, 50, 45, 60];
    //     var not_observed_months1 = [10, 30, 75, 5, 450, 500];
    //     var not_observed_months2 = [50, 50, 75, 150, 105, 60];

    //     var options1 = {
    //         chart: {
    //             height: 280,
    //             type: "area",
    //             toolbar: {
    //                 show: false
    //             },
    //             zoom: {
    //                 enabled: false
    //             }
    //         },
    //         dataLabels: {
    //             enabled: false
    //         },
    //         series: [{
    //             name: "Volvo",
    //             data: not_observed_months
    //         }, {
    //             name: "Mod6",
    //             data: not_observed_months1
    //         }, {
    //             name: "T34ERS",
    //             data: not_observed_months2
    //         }],
    //         fill: {
    //             type: "gradient",
    //             gradient: {
    //                 shadeIntensity: 1,
    //                 opacityFrom: 0.7,
    //                 opacityTo: 0.9,
    //                 stops: months_labels
    //             }
    //         },
    //         xaxis: {
    //             title: 'Months',
    //             categories: months_try
    //         },

    //         colors: ['#fcc100', '#0061fc', '#6500fc']
    //     };

    //     var chart1 = new ApexCharts(document.querySelector("#hours-chart"), options1);
    //     chart1.render();
    // }

    nextMaintenance()

    function nextMaintenance() {
        $.ajax({
            url: "{{ url('admin/trends/maintenance/next') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {

                var preventive = []
                var general = []
                console.log(months);
                console.log(data);

                upcoming_months.forEach(function(month, index) {

                    general.push(data[month][0])
                    preventive.push(data[month][1])

                });

                $("#next-preventive").html('')
                $("#next-general").html('')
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
                        name: "{{ __('messages.upcoming_preventive') }}",
                        data: preventive
                    }],

                    fill: {
                        type: "gradient",
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.7,
                            opacityTo: 0.9,
                            stops: upcoming_months_labels
                        }
                    },
                    xaxis: {
                        title: {
                            text: '{{ __('messages.months') }}',
                            style: {
                                fontSize: '14px'
                            }
                        },
                        categories: upcoming_months_labels
                    },
                    yaxis: {
                        title: {
                            text: '{{ __('messages.no_preventive_maintenance') }}',
                            style: {
                                fontSize: '14px'
                            }
                        },
                        tickAmount: Math.max(...preventive),
                        labels: {
                            formatter: function(val) {
                                return Math.round(
                                    val);
                            }
                        }
                    },
                    colors: ['#bea19c']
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
                        name: "{{ __('messages.upcoming_general') }}",
                        data: general
                    }],

                    fill: {
                        type: "gradient",
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.7,
                            opacityTo: 0.9,
                            stops: upcoming_months_labels
                        }
                    },
                    xaxis: {
                        title: {
                            text: '{{ __('messages.months') }}',
                            style: {
                                fontSize: '14px'
                            }
                        },
                        categories: upcoming_months_labels
                    },
                    yaxis: {
                        title: {
                            text: '{{ __('messages.no_general_maintenance') }}',
                            style: {
                                fontSize: '14px'
                            }
                        },
                        tickAmount: Math.max(...general),
                        labels: {
                            formatter: function(val) {
                                return Math.round(
                                    val);
                            }
                        }
                    },
                    colors: ['#8db1cc']
                };

                var chart1 = new ApexCharts(document.querySelector("#next-general"), options1);
                chart1.render();

            }
        });

    }


    allMaintenance()

    function allMaintenance() {
        $.ajax({
            url: "{{ url('admin/trends/maintenance/total') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {
                var preventive = []
                var general = []
                var corrective = []
                months.forEach(function(month, index) {

                    // console.log(month);
                    general.push(data[month][0])
                    preventive.push(data[month][1])
                    corrective.push(data[month][2])

                });
                var chartData = {
                    labels: months_labels,
                    datasets: [{
                        label: "{{ __('messages.general') }}",
                        backgroundColor: "#8db1cc",
                        data: general
                    }, {
                        label: "{{ __('messages.preventive') }}",
                        backgroundColor: "#98b6b0",
                        data: preventive
                    }, {
                        label: "{{ __('corrective') }}",
                        backgroundColor: "#d70504",
                        data: corrective
                    }]
                };

                var chartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    xaxis:{
                        title: {
                            text: '{{ __('messages.months') }}',
                            style: {
                                fontSize: '14px'
                            }
                        },
                    },
                    yaxis: {
                        title: {
                            text: '{{ __('messages.maintenance') }}',
                            style: {
                                fontSize: '14px'
                            }
                        },
                        tickAmount: 3,
                        labels: {
                            formatter: function(val) {
                                return Math.round(
                                    val);
                            }
                        }
                    },
                    scales: {
                        y: {
                            ticks: {
                                stepSize: 2,
                                beginAtZero: true,
                                callback: function(value, index, values) {
                                    return Math.round(
                                    value); // Rounds the y-axis label to the nearest integer
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    },
                };

                // Initialize the chart
                var ctx = document.getElementById("maintenance-chart").getContext("2d");
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: chartData,
                    options: chartOptions
                });




                $("#corrective").html('')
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
                        name: "{{ __('messages.corrective') }}",
                        data: corrective
                    }],

                    fill: {
                        type: "gradient",
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.7,
                            opacityTo: 0.9,
                            stops: months_labels
                        }
                    },
                    xaxis: {
                        title: {
                            text: '{{ __('messages.months') }}',
                            style: {
                                fontSize: '14px'
                            }
                        },
                        categories: months_labels
                    },
                    yaxis: {
                        title: {
                            text: '{{ __('messages.no_corrective_maintenance') }}',
                            style: {
                                fontSize: '14px'
                            }
                        },
                        tickAmount: Math.max(...corrective),
                        labels: {
                            formatter: function(val) {
                                return Math.round(
                                    val);
                            }
                        }
                    },
                    colors: ['#8db1cc']
                };
                var chart1 = new ApexCharts(document.querySelector("#corrective"), options1);
                chart1.render();
            }
        });

    }


    // evolution()

    // function evolution() {
    //     $.ajax({
    //         url: "{{ url('admin/trends/checklists/observations/evolution') }}",
    //         method: "GET",
    //         dataType: "json",
    //         success: function(data) {
    //             // Get the canvas element
    //             var ctx = document.getElementById('evolution').getContext('2d');

    //             // Define the data for the chart
    //             var chart_data = {
    //                 labels: months,
    //                 datasets: [{
    //                         label: 'Engine Oil',
    //                         data: data.engine_oil,
    //                         borderColor: '#FF0000',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Hydraulic Oil',
    //                         data: data.hydraulic_oil,
    //                         borderColor: '#FFA500 ',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Brake Fluid',
    //                         data: data.brake_fluid,
    //                         borderColor: '#FFFF00',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Battery Electrolyte',
    //                         data: data.battery_electrolyte,
    //                         borderColor: '#008000',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Fuel',
    //                         data: data.fuel,
    //                         borderColor: '#00FFFF',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Leaks',
    //                         data: data.Leaks,
    //                         borderColor: '#0000FF ',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Mast Chains',
    //                         data: data.mast_chains,
    //                         borderColor: '#800080',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Hydraulic Drive',
    //                         data: data.hydraulic_drive,
    //                         borderColor: '#FFC0CB ',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Hydraulic Hoses',
    //                         data: data.hydraulic_hoses,
    //                         borderColor: '#808080',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Mirrors',
    //                         data: data.mirrors,
    //                         borderColor: '#FFD700',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Pedals',
    //                         data: data.pedals,
    //                         borderColor: '#00FF00 ',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Tires',
    //                         data: data.tires,
    //                         borderColor: '#800000',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Forks',
    //                         data: data.forks,
    //                         borderColor: '#FF69B4',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Retro horn',
    //                         data: data.retro_horn,
    //                         borderColor: '#9400D3',
    //                         tension: 0.4
    //                     },
    //                     {
    //                         label: 'Flasher-Beacon',
    //                         data: data.flasher_beacon,
    //                         borderColor: '#00BFFF ',
    //                         tension: 0.4
    //                     },
    //                 ]
    //             };

    //             // Create the chart
    //             var myChart = new Chart(ctx, {
    //                 type: 'line',
    //                 data: chart_data,
    //                 options: {
    //                     responsive: true,
    //                     plugins: {
    //                         title: {
    //                             display: true,
    //                             text: ' Evolution of Checklist Observations'
    //                         },
    //                         legend: {
    //                             display: true,
    //                             position: 'bottom'
    //                         }
    //                     }
    //                 }
    //             });


    //         }
    //     });

    // }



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

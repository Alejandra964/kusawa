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
                        <a class="nav-link text-white mx-2 bg-primary rounded-0" href="{{ url('admin/trends/checklists') }}" role="button" aria-haspopup="true">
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
                    <div class=" row">
                        <div class="p-1 col-md-6">
                            <div class="card" style="background-color: rgba(215, 5, 4, 0.3);">
                                <div class=" card-body mb-2 ">
                                    <h4 class="fs-4 bold-20">{{ __('messages.checklists_comments') }}</h4>

                                    <div class="py-10 text-center">
                                        <div id="not-observed">
                                            <div class="spinner"></div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-1 col-md-6">
                            <div class="card" style=" background-color: rgba(111, 142, 132, 0.3);">
                                <div class="card-body mb-2 ">
                                    <h4 class="fs-4 bold-20">{{ __('messages.observed_checklist') }}</h4>

                                    <div class="py-10 text-center">
                                        <div id="observed">
                                            <div class="spinner"></div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-1 col-md-12">
                            <div class="card ">
                                <div class="card-body mb-2">
                                    <h4 class="fs-4 bold-20">{{ __('messages.evolution') }}</h4>

                                    <div class="py-10 text-center">
                                        <canvas id="myChart"></canvas>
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
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.37.1/apexcharts.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.6.0/dist/chart.min.js"></script>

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
    $("#trends_sub_menu").attr('style',"");
    $("#trends_checklists_menu").addClass("menu-item-active");

    noObservations()

    function noObservations() {
        $.ajax({
            url: "{{ url('admin/trends/checklists/observations') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {




                var not_observed_months = []
                var observed_months = []
                months.forEach(function(month, index) {
                    not_observed_months[index] = 0
                    observed_months[index] = 0
                    if (data[month].length != 0) {
                        // console.log(data[month]);

                        data[month].forEach(function(forklift) {

                            if (forklift.hasOwnProperty('notObserved')) {
                                not_observed_months[index]++;
                            }
                            if (forklift.hasOwnProperty('observed')) {
                                observed_months[index]++;
                            }
                            // console.log(index);
                            // console.log(forklift);
                        });


                    }
                });

                console.log(observed_months);
                console.log(not_observed_months);

                $("#not-observed").html('')
                $("#observed").html('')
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
                        title: {
                            text: '{{ __('messages.months') }}'
                        },
                        categories: months
                    },
                    yaxis: {
                        tickAmount: Math.max(...not_observed_months),
                        labels: {
                            formatter: function(val) {
                                return Math.round(
                                    val);
                            }
                        },
                        title: {
                            text: '{{ __('messages.number_of_inspections') }}'
                        },
                    },
                    colors: ['#d70504']
                };
                var chart1 = new ApexCharts(document.querySelector("#not-observed"), options1);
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
                        name: "Forklifts",
                        data: observed_months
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
                        title: {
                            text: '{{ __('messages.months') }}'
                        },
                        categories: months
                    },
                    yaxis: {
                        tickAmount: Math.max(...observed_months),
                        labels: {
                            formatter: function(val) {
                                return Math.round(
                                    val);
                            }
                        },
                        title: {
                            text: '{{ __('messages.number_of_inspections') }}'
                        },
                    },
                    colors: ['#6f8e84']
                };

                var chart1 = new ApexCharts(document.querySelector("#observed"), options1);
                chart1.render();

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
                var ctx = document.getElementById('myChart').getContext('2d');

                // Define the data for the chart
                var chart_data = {
                    labels: months,
                    datasets: [
                        {
                            label: '{{ __("messages.radiator_level") }}',
                            data: data.radiator_level,
                            borderColor: '#41515e',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.engine_oil") }}',
                            data: data.engine_oil,
                            borderColor: '#d70504',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.hydraulic_oil") }}',
                            data: data.hydraulic_oil,
                            borderColor: '#fbe5b2 ',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.brake_fluid") }}',
                            data: data.brake_fluid,
                            borderColor: '#f9c95b',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.battery_electrolyte") }}',
                            data: data.battery_electrolyte,
                            borderColor: '#6f8e84',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.fuel") }}',
                            data: data.fuel,
                            borderColor: '#bea19c',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.leaks") }}',
                            data: data.Leaks,
                            borderColor: '#9bb8b2 ',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.mast_chains") }}',
                            data: data.mast_chains,
                            borderColor: '#00000',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.hydraulic_drive") }}',
                            data: data.hydraulic_drive,
                            borderColor: '#8db1cc ',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.hydraulic_hoses") }}',
                            data: data.hydraulic_hoses,
                            borderColor: '#6B859B',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.mirrors") }}',
                            data: data.mirrors,
                            borderColor: '#da7070',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.pedals") }}',
                            data: data.pedals,
                            borderColor: '#9e9d9e ',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.tires") }}',
                            data: data.tires,
                            borderColor: '#8C6D73',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.forks") }}',
                            data: data.forks,
                            borderColor: '#dddbdc',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.retro_horns") }}',
                            data: data.retro_horn,
                            borderColor: '#d7d29f',
                            tension: 0.4
                        },
                        {
                            label: '{{ __("messages.flasher_beacon") }}',
                            data: data.flasher_beacon,
                            borderColor: '#2d6e66 ',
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
                            // title: {
                                // display: true,
                                // text: ' Evolution of Checklist Observations'
                            // },
                            legend: {
                                display: true,
                                position: 'bottom'
                            }
                        },
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: '{{ __("messages.months") }}'
                                }
                            },
                            y: {
                                title: {
                                    display: true,
                                    text: '{{ __("messages.number_of_observations") }}'
                                }
                            }
                        }
                    }
                });


            }
        });

    }
</script>

@include('admin.includes.footer')

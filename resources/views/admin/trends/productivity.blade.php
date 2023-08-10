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
                        <a class="nav-link" href="{{ url('admin/trends/maintenance') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.maintainance') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link text-white mx-2 bg-primary rounded-0"
                            href="{{ url('admin/trends/productivity') }}" role="button" aria-haspopup="true">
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

                <div class=" h-md-100" dir="ltr" style="min-height: 400px;">
                    <div class="row">

                        <div class="p-1 col-md-4">
                            <div class="p-2 card" style=" background-color: rgba(111, 143, 131, 0.2);">
                                <h4 class="fs-4 bold-20">{{ __("messages.fleet_utilization") }}</h4>

                                <div class="py-5 text-center">
                                    <div id="fleet-utilization">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-4">
                            <div class="p-2 card" style="background-color: rgba(215, 5, 4, 0.2);">
                                <h4 class="fs-4 bold-20">{{ __("messages.fleet_inactivity") }}</h4>

                                <div class="py-5 text-center">
                                    <div id="fleet-inactivity">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-4">
                            <div class="p-2 card" style="background-color: rgba(249, 201, 91, 0.2);">

                                <h4 class="fs-4 bold-20">{{ __("messages.excessive_idling") }}</h4>

                                <div class="py-5 text-center">
                                    <div id="gross-utilization">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-4">
                            <div class="p-2 card" style="background-color: rgba(65, 81, 94, 0.2);">
                                <h4 class="fs-4 bold-20">{{ __("messages.ignition_in_shift") }}</h4>

                                <div class="py-5 text-center">
                                    <div id="ignition-productivity">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-4">
                            <div class="p-2 card" style=" background-color: rgba(140, 109, 115, 0.2);">

                                <h4 class="fs-4 bold-20">{{ __("messages.driving_in_shift") }}</h4>

                                <div class="py-5 text-center">
                                    <div id="driving-productivity">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-4">
                            <div class="p-2 card" style="background-color: rgba(158, 157, 158, 0.1);">
                                <h4 class="fs-4 bold-20">{{ __("messages.activity_in_designated_area") }}</h4>

                                <div class="py-5 text-center">
                                    <div id="idling">
                                        <div class="spinner"></div>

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



        $("#trends_main_menu").addClass("menu-item-active");
        $("#trends_sub_menu").attr('style', "");
        $("#trends_productivity_menu").addClass("menu-item-active");


        fleet()

        function fleet() {
            $("#fleet-utilization").html('');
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

                colors: ['#6F8F83']
            };

            var chart1 = new ApexCharts(document.querySelector("#fleet-utilization"), options1);
            chart1.render();
        }

        inactivity()

        function inactivity() {
            $("#fleet-inactivity").html('');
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

                colors: ['#d70504']
            };

            var chart1 = new ApexCharts(document.querySelector("#fleet-inactivity"), options1);
            chart1.render();
        }

        grossUtilization()

        function grossUtilization() {
            $("#gross-utilization").html('');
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

                colors: ['#F9C95B']
            };

            var chart1 = new ApexCharts(document.querySelector("#gross-utilization"), options1);
            chart1.render();
        }

        ignitionProductivity()

        function ignitionProductivity() {
            $("#ignition-productivity").html('');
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

                colors: ['#41515e']
            };

            var chart1 = new ApexCharts(document.querySelector("#ignition-productivity"), options1);
            chart1.render();
        }

        drivingProductivity()

        function drivingProductivity() {
            $("#driving-productivity").html('');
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

                colors: ['#8C6D73']
            };

            var chart1 = new ApexCharts(document.querySelector("#driving-productivity"), options1);
            chart1.render();
        }

        idling()

        function idling() {
            $("#idling").html('');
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

                colors: ['#9e9d9e']
            };

            var chart1 = new ApexCharts(document.querySelector("#idling"), options1);
            chart1.render();
        }
    </script>


    @include('admin.includes.footer')

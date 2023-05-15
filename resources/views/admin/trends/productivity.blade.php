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
<div id="kt_app_content " class="app-content  flex-column-fluid pt-12">
    <div id="kt_app_content_container" class="app-container  container-xxl ">
        <div class="row gy-5 g-xl-10">
            {{-- <div class="col-xl-7 mb-5 mb-xl-10">
                <div class="row g-lg-5 g-xl-10"> --}}

           
                    <div class="col-md-12 col-xl-12 mb-5 mb-xl-10">

                        <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                            <div class="card-body row">
                               
                                <div class="mb-2 col-md-4">
                                    <p class="fs-4 bold-20">Fleet Utilization</p>
        
                                    <div class="py-5 text-center">
                                        <div id="fleet-utilization">
                                            <div class="spinner"></div>
        
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-2 col-md-4">
                                    <p class="fs-4 bold-20">Fleet Inactivity</p>
        
                                    <div class="py-5 text-center">
                                        <div id="fleet-inactivity">
                                            <div class="spinner"></div>
        
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-2 col-md-4">
                                    <p class="fs-4 bold-20">Gross Fleet Utilization</p>
        
                                    <div class="py-5 text-center">
                                        <div id="gross-utilization">
                                            <div class="spinner"></div>
        
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-2 col-md-4">
                                    <p class="fs-4 bold-20">Ignition Productivity</p>
        
                                    <div class="py-5 text-center">
                                        <div id="ignition-productivity">
                                            <div class="spinner"></div>
        
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-2 col-md-4">
                                    <p class="fs-4 bold-20">Driving Productivity</p>
        
                                    <div class="py-5 text-center">
                                        <div id="driving-productivity">
                                            <div class="spinner"></div>
        
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-2 col-md-4">
                                    <p class="fs-4 bold-20">Idling</p>
        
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
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.37.1/apexcharts.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.6.0/dist/chart.min.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> --}}

<script type="text/javascript">
    var months = [];


    
    $("#trends_main_menu").addClass("menu-item-open");
    $("#trends_sub_menu").attr('style',"");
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
            
            colors: ['#9B1B30']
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
            
            colors: ['#3C1B30']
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
            
            colors: ['#6D0B30']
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
            
            colors: ['#60CB30']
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
            
            colors: ['#CD4V30']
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
            
            colors: ['#C00V30']
        };
    
        var chart1 = new ApexCharts(document.querySelector("#idling"), options1);
        chart1.render();
    }
</script>


@include('admin.includes.footer')

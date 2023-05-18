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
                        <a class="nav-link" href="{{ url('admin/stats/control') }}" role="button"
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
                        <a class="nav-link text-white mx-2 bg-primary rounded-0" href="{{ url('admin/stats/productivity') }}" role="button"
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
                            <p class="fs-4 bold-20">Fleet Utilization</p>

                            <div class="py-5 text-center">
                                <canvas id="fleet_utilization" width="200" height="200"></canvas>
                            </div>
                        </div>
                        <div class="mb-2 col-md-4">
                            <p class="fs-4 bold-20">Fleet Inactivity</p>
                            <div class="py-5 text-center">
                                <canvas id="fleet_inactivity" width="200" height="200"></canvas>
                            </div>
                        </div>
                        <div class="mb-2 col-md-4">
                            <p class="fs-4 bold-20">Gross Fleet Utilization</p>

                            <div class="py-5 text-center">
                                <canvas id="gross_utilization" width="200" height="200"></canvas>
                            </div>
                        </div>
                        <div class="mb-2 col-md-4">
                            <p class="fs-4 bold-20">Ignition Productivity</p>

                            <div class="py-5 text-center">
                                <canvas id="ignition_productivity" width="200" height="200"></canvas>
                            </div>
                        </div>
                        <div class="mb-2 col-md-4">
                            <p class="fs-4 bold-20">Driving Productivity</p>

                            <div class="py-5 text-center">
                                <canvas id="driving_productivity" width="200" height="200"></canvas>
                            </div>
                        </div>
                        <div class="mb-2 col-md-4">
                            <p class="fs-4 bold-20">Idling</p>

                            <div class="py-5 text-center">
                                <canvas id="idling" width="200" height="200"></canvas>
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


    
    $("#stats_main_menu").addClass("menu-item-active");
    $("#stats_sub_menu").attr('style',"");
    $("#stats_productivity_menu").addClass("menu-item-active");


    fleet()

    function fleet() {
        $("#fleet-utilization").html('');


        $.ajax({
            url: "{{ url('admin/stats/productivity/utilization') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {
                var fit = 0
                for (let i = 0; i < data.length; i++) {
                    if (data[i].last_no_comments.length != 0) {
                        fit++
                    }
                }
                var percentage = 100 * fit / data.length


                // Example usage
                var value = fit.toFixed(0);
                var minValue = 0;
                var maxValue = data.length;
                drawSpeedMeter("fleet_utilization", value, minValue, maxValue, '#6F4E37');
                drawSpeedMeter("fleet_inactivity", value, minValue, maxValue, 'yellow');
                drawSpeedMeter("gross_utilization", value, minValue, maxValue, '#49b2fc');
                drawSpeedMeter("ignition_productivity", value, minValue, maxValue, 'blue');
                drawSpeedMeter("driving_productivity", value, minValue, maxValue, 'green');
                drawSpeedMeter("idling", value, minValue, maxValue, 'red');
            }

        });


    }


    function drawSpeedMeter(canvasId, value, minValue, maxValue, color) {
        var canvas = document.getElementById(canvasId);
        var ctx = canvas.getContext("2d");
        var centerX = canvas.width / 2;
        var centerY = canvas.height / 2;
        var radius = Math.min(canvas.width, canvas.height) / 2 - 10;
        var startAngle = (Math.PI * 3) / 4;
        var endAngle = (Math.PI * 5) / 4;

        // Clear the canvas
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        // Draw the background circle
        ctx.beginPath();
        ctx.arc(centerX, centerY, radius, startAngle, endAngle);
        ctx.lineWidth = 20;
        ctx.strokeStyle = "lightgray";
        ctx.stroke();

        // Draw the progress arc
        var valueAngle = startAngle + ((value - minValue) / (maxValue - minValue)) * (endAngle - startAngle);
        ctx.beginPath();
        ctx.arc(centerX, centerY, radius, startAngle, valueAngle);
        ctx.lineWidth = 20;
        ctx.strokeStyle = color;
        ctx.stroke();

        // Draw the text
        ctx.font = "bold 24px Arial";
        ctx.fillStyle = "black";
        ctx.textAlign = "center";
        ctx.fillText(value + "%", centerX, centerY + 10);

        ctx.font = "16px Arial";
        // ctx.fillText(minValue, centerX - radius, centerY + 30);
        // ctx.fillText(maxValue, centerX + radius, centerY + 30);
    }
</script>


@include('admin.includes.footer')

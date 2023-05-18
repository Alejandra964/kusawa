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
                        <a class="nav-link text-white mx-2 bg-primary rounded-0" href="{{ url('admin/stats/checklists') }}" role="button" aria-haspopup="true">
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
                            <h3>Checklists</h3>
                            <div class=" row">
                                <div class="mb-2 col-md-6">
                                    <p class="fs-4 bold-20"> No Comments</p>
                                    <h2 class="p-5 text-success" id="no_comments_count"> 0</h2>

                                </div>

                                <div class="mb-2 col-md-6">
                                    <p class="fs-4 bold-20">Observations</p>
                                    <h2 class="p-5 text-danger" id="observed_count"> 0</h2>


                                </div>

                            </div>

                        </div>

                        <div class="mb-2 col-md-6">
                            <div class="row">

                                <h3>Distribution of checklist observations</h3>
                                <p class="fs-4 bold-20"></p>
                                <div class="mb-2 col-md-12">
                                    <table class="table text-center mt-5">
                                        <thead>
                                            <tr>
                                                <th>Remark</th>
                                                <th>No. of Cases</th>
                                                <th>In Percentage</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td id="remark_count">0</td>
                                                <td id="cases_count">0</td>
                                                <td id="in_percentage">0%</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                            </div>

                        </div>

                        <div class="mb-2 mt-5 col-md-12">
                            <h3 class="text-center">Checklists Remarks</h3>
                            <div class="row">

                                <div class="mb-2 col-md-6">
                                    <canvas id="myChart" height="500" width="500"></canvas>
                                </div>
                                <div class="mb-2 col-md-6">
                                    <canvas id="radarChart" height="500" width="500"></canvas>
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
    $("#stats_sub_menu").attr('style', "");
    $("#stats_checklists_menu").addClass("menu-item-active");

    countChecklists()

    function countChecklists() {
        $.ajax({
            url: "{{ url('admin/stats/checklists/count') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {

                $("#no_comments_count").html(data.no_comments)
                $("#observed_count").html(data.observed)
            }
        });

    }

    distribution()

    function distribution() {
        $.ajax({
            url: "{{ url('/admin/stats/checklists/distribution') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {

                $("#remark_count").html(data.observations)
                $("#cases_count").html(data.cases)
                let percent = ((data.cases / data.total_cases) * 100).toFixed(0)
                console.log(percent);
                if (percent != "NaN")
                    $("#in_percentage").html(percent + "%")
            }
        });

    }

    remark()

    function remark() {
        $.ajax({
            url: "{{ url('admin/stats/checklists/remark') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {


                console.log(data);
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



                // Get the canvas element
                var ctx = document.getElementById('myChart').getContext('2d');

                // Create the chart
                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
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


                var radarCanvas = document.getElementById("radarChart");

                // Radar chart data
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

                // Radar chart options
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

                // Create the radar chart
                var radarChart = new Chart(radarCanvas, {
                    type: "radar",
                    data: data,
                    options: options,
                });
            }
        });

    }
</script>

@include('admin.includes.footer')

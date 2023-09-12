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
                        <a class="nav-link text-white mx-2 bg-primary rounded-0"
                            href="{{ url('admin/stats/checklists') }}" role="button" aria-haspopup="true">
                            {{ __('messages.checklist') }}
                        </a>

                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/stats/control') }}" role="button" aria-haspopup="true">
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
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/stats/scoring') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.scoring') }}
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/stats/documents') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.documents') }}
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
<div class="row mb-2">
    <div class="col-md-2">
    </div>
    <div class="col-md-8">
        <div class="card py-2 px-5">
            <div class="row">
                <label class="col-md-1" style="  font-weight: bold;  margin-top: 10px;" for="">From:</label>
                <input class="col-md-4 form-control " id="from" type="date" value="{{ date('Y-m-d') }}">

                <label class="col-md-1" style="font-weight: bold;margin-left: 80px;margin-top: 10px;"
                    for="">To:</label>
                <input class="col-md-4 form-control" id="to" value="{{ date('Y-m-d') }}" type="date">
                <div class="col-md-1">
                    <button id="search" class="btn btn-sm btn-primary mt-1">Search</button>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
    </div>
</div>
<div id="kt_app_content " class="app-content  flex-column-fluid pt-4">

    <div id="kt_app_content_container" class="app-container  container-xxl ">
        <div class="row gy-5 g-xl-10">
            {{-- <div class="col-xl-7 mb-5 mb-xl-10">
                <div class="row g-lg-5 g-xl-10"> --}}

            <div class="col-md-12 col-xl-12 mb-5 mb-xl-10">

                <div class="row">
                    <div class="mb-2 col-md-6">
                        <div class="card h-md-100 text-center" dir="ltr" style="min-height: 400px;">
                            <div class="card-body row">
                                <h3 class="col-md-12">{{ __('messages.checklist') }}</h3>
                                {{-- <div class=" row"> --}}
                                <div class="mb-2 col-md-6">
                                    <p class="fs-4 bold-20"> {{ __('messages.checklists_comments') }}</p>
                                    <h2 class="p-5" style="color:#6f8e84" id="no_comments_count"> 0</h2>

                                </div>

                                <div class="mb-2 col-md-6">
                                    <p class="fs-4 bold-20">{{ __('messages.observed_checklist') }}</p>
                                    <h2 class="p-5" style="color:#d70504" id="observed_count"> 0</h2>


                                </div>
                                {{-- </div> --}}
                            </div>
                        </div>
                    </div>

                    <div class="mb-2 col-md-6">
                        <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                            <div class="card-body">
                                <div class="row">

                                    <h3 class="col-md-12 text-center">{{ __('messages.distribution_of_checklists') }}
                                    </h3>
                                    <div class="mb-2 col-md-12">
                                        <table id="observation_table" class="table text-center cursor-pointer mt-5">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('messages.remark') }}</th>
                                                    <th>{{ __('messages.cases') }}</th>
                                                    <th>%</th>
                                                </tr>
                                            </thead>
                                            <tbody id="observation_body">
                                            </tbody>
                                        </table>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="mb-2 mt-5 col-md-12">
                        <div class="card h-md-100 " dir="ltr" style="min-height: 400px;">
                            <div class="card-body row">
                                <h3 class="text-center col-md-12">{{ __('messages.checklist_remark') }}</h3>
                                {{-- <div class="row"> --}}

                                <div class="mb-2 col-md-6">
                                    <canvas id="myChart" height="500" width="500"></canvas>
                                </div>
                                <div class="mb-2 col-md-6">
                                    <canvas id="radarChart" height="500" width="500"></canvas>
                                </div>
                                {{-- </div> --}}

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade p-5" id="observationModal" tabindex="-1" role="dialog"
    aria-labelledby="activitiesModalLabel" aria-hidden="true">
    <div class="modal-dialog " role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true" style="    float: right;margin: 5px;">&times;</span>
            </button>
            <table class="table text-center mt-5">
                <thead>
                    <tr>
                        <th>{{ __('messages.remark') }}</th>
                        <th>{{ __('messages.cases') }}</th>
                        <th>%</th>
                    </tr>
                </thead>
                <tbody id="all_observation_body">
                </tbody>
            </table>

        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script type="text/javascript">
    $("#stats_main_menu").addClass("menu-item-active");
    $("#stats_sub_menu").attr('style', "");
    $("#stats_checklists_menu").addClass("menu-item-active");


    $("#search").on('click', function() {
        countChecklists()
        distribution()
        remark()
    });
    countChecklists()

    function countChecklists() {
        $.ajax({
            url: "{{ url('admin/stats/checklists/count') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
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
            url: "{{ url('/admin/stats/checklists/distribution') }}" + "/" + $("#from").val() + "/" + $("#to")
                .val(),
            method: "GET",
            dataType: "json",
            success: function(data) {

                // Sort the data based on the `cases` property in descending order
                data.details.sort(function(a, b) {
                    if (b.cases !== a.cases) {
                        return b.cases - a.cases; // Sort by cases in descending order
                    } else {
                        // If cases are equal, sort by another property (e.g., "total_cases") in ascending order
                        return a.total_cases - b.total_cases;
                    }
                });
                console.log(data);

                var html = ''
                var all_cases = 0;
                var remaining_cases = 0;
                var remaining_total = 0;
                for (let i = 0; i < data.details.length; i++) {
                    all_cases += data.details[i].cases
                    if (i < 3) {
                        html += '<tr>'
                        html += '<td>{{ __('messages.observations') }} &nbsp;' + (i + 1) + '</td>'
                        html += '<td>' + data.details[i].cases + '</td>'
                        html += '<td>' + ((data.details[i].cases / data.details[i].total_cases) * 100)
                            .toFixed(0) + '%</td>'
                        html += '</tr>'
                    } else {
                        remaining_cases += data.details[i].cases
                        remaining_total += data.details[i].total_cases
                    }
                }
                html += '<tr>'
                html += '<td>{{ __('messages.other') }}</td>'
                html += '<td>' + remaining_cases + '</td>'
                html += '<td>' + ((remaining_cases / remaining_total) * 100).toFixed(0) + '%</td>'
                html += '</tr>'

                html += '<tr>'
                html += '<th>TOTAL</th>'
                html += '<th>' + all_cases + '</th>'
                html += '<th>100%</th>'
                html += '</tr>'

                $("#observation_body").html(html)

                $("#observation_table").on('click', function() {
                    var columnCounts = {
                        radiator_level: 0,
                        engine_oil: 0,
                        hydraulic_oil: 0,
                        brake_fluid: 0,
                        battery_electrolyte: 0,
                        fuel: 0,
                        Leaks: 0,
                        mast_chains: 0,
                        hydraulic_drive: 0,
                        hydraulic_hoses: 0,
                        mirrors: 0,
                        pedals: 0,
                        tires: 0,
                        forks: 0,
                        retro_horn: 0,
                        flasher_beacon: 0
                    };

                    // Iterate over the array
                    for (var i = 0; i < data.observations.length; i++) {
                        var observation = data.observations[i];

                        // Iterate over the columns and check for "Bad" value
                        for (var column in columnCounts) {
                            if (observation[column] === 'Bad') {
                                columnCounts[column]++;
                            }
                        }
                    }

                    // Display the counts for each column
                    let html = ''
                    let label, sum_cases = 0;
                    for (var column in columnCounts) {
                        if (column == 'radiator_level')
                            label = "{{ __('messages.radiator_level') }}";
                        if (column == 'engine_oil')
                            label = "{{ __('messages.engine_oil') }}";
                        if (column == 'hydraulic_oil')
                            label = "{{ __('messages.hydraulic_oil') }}";
                        if (column == 'brake_fluid')
                            label = "{{ __('messages.brake_fluid') }}";
                        if (column == 'battery_electrolyte')
                            label = "{{ __('messages.battery_electrolyte') }}";
                        if (column == 'fuel')
                            label = "{{ __('messages.fuel') }}";
                        if (column == 'leaks')
                            label = "{{ __('messages.leaks') }}";
                        if (column == 'mast_chains')
                            label = "{{ __('messages.mast_chains') }}";
                        if (column == 'hydraulic_drive')
                            label = "{{ __('messages.hydraulic_drive') }}";
                        if (column == 'hydraulic_hoses')
                            label = "{{ __('messages.hydraulic_hoses') }}";
                        if (column == 'mirrors')
                            label = "{{ __('messages.mirrors') }}";
                        if (column == 'pedals')
                            label = "{{ __('messages.pedals') }}";
                        if (column == 'tires')
                            label = "{{ __('messages.tires') }}";
                        if (column == 'forks')
                            label = "{{ __('messages.forks') }}";
                        if (column == 'retro_horn')
                            label = "{{ __('messages.retro_horns') }}";
                        if (column == 'flasher_beacon')
                            label = "{{ __('messages.flasher_beacon') }}";

                        html += '<tr>'
                        html += '<th>' + label + '</th>'
                        html += '<td>' + columnCounts[column] + '</td>'
                        html += '<td>' + ((columnCounts[column] / data.details.length) * 100)
                            .toFixed(0) +
                            '%</td>'
                        html += '</tr>'

                        sum_cases += columnCounts[column]
                        // console.log(column + " Count:", columnCounts[column]);
                    }

                    html += '<tr>'
                    html += '<th>TOTAL</th>'
                    html += '<th>' + sum_cases + '</th>'
                    html += '<th>100%</th>'
                    html += '</tr>'


                    $("#all_observation_body").html(html)
                    $("#observationModal").modal('show')

                });
                // $("#remark_count").html(data.observations)
                // $("#cases_count").html(data.cases)
                // let percent = ((data.cases / data.total_cases) * 100).toFixed(0)
                // console.log(percent);
                // if (percent != "NaN")
                //     $("#in_percentage").html(percent + "%")
            }
        });

    }





    remark()

    var radarChart = false
    var myChart = false; // Initialize the chart variable


    function remark() {
        $.ajax({
            url: "{{ url('admin/stats/checklists/remark') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
            method: "GET",
            dataType: "json",
            success: function(data) {


                console.log(data);
                var labels = [];
                var values = [];

                for (let property in data) {
                    if (property == 'radiator_level')
                        labels.push("{{ __('messages.radiator_level') }}");
                    if (property == 'engine_oil')
                        labels.push("{{ __('messages.engine_oil') }}");
                    if (property == 'hydraulic_oil')
                        labels.push("{{ __('messages.hydraulic_oil') }}");
                    if (property == 'brake_fluid')
                        labels.push("{{ __('messages.brake_fluid') }}");
                    if (property == 'battery_electrolyte')
                        labels.push("{{ __('messages.battery_electrolyte') }}");
                    if (property == 'fuel')
                        labels.push("{{ __('messages.fuel') }}");
                    if (property == 'leaks')
                        labels.push("{{ __('messages.leaks') }}");
                    if (property == 'mast_chains')
                        labels.push("{{ __('messages.mast_chains') }}");
                    if (property == 'hydraulic_drive')
                        labels.push("{{ __('messages.hydraulic_drive') }}");
                    if (property == 'hydraulic_hoses')
                        labels.push("{{ __('messages.hydraulic_hoses') }}");
                    if (property == 'mirrors')
                        labels.push("{{ __('messages.mirrors') }}");
                    if (property == 'pedals')
                        labels.push("{{ __('messages.pedals') }}");
                    if (property == 'tires')
                        labels.push("{{ __('messages.tires') }}");
                    if (property == 'forks')
                        labels.push("{{ __('messages.forks') }}");
                    if (property == 'retro_horn')
                        labels.push("{{ __('messages.retro_horns') }}");
                    if (property == 'flasher_beacon')
                        labels.push("{{ __('messages.flasher_beacon') }}");
                    values.push(data[property]);
                }

                console.log(labels);
                console.log(values);



                // Get the canvas element
                var ctx = document.getElementById('myChart').getContext('2d');

                // Create the chart

                 if (myChart) {
                    // Chart already exists, update data
                    myChart.data.datasets[0].data = values; // Replace with your updated data
                    myChart.data.labels = labels; // Replace with your updated data
                    myChart.update();
                } else {
                    // Create the bar chart
                    myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: values,
                            label: "    {{ __('messages.number_of_cases') }}",
                            backgroundColor: '#f9c95b',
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
                                },
                                title: {
                                    display: true,
                                    text: "{{ __('messages.observations') }}"
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                title: {
                                    display: true,
                                    text: "{{ __('messages.number_of_cases') }}"
                                },
                                ticks: {
                                    precision: 0 // Display integer values on the x-axis
                                }
                            },
                        },

                    }
                });
                }
              



                // var ctx = document.getElementById('myChart').getContext('2d');

                // // Bar chart data
                // var data = {
                //     labels: labels,
                //     datasets: [{
                //         data: values,
                //         label: "    {{ __('messages.number_of_cases') }}",
                //         backgroundColor: '#f9c95b',
                //     }]
                // };

                // // Bar chart options
                // var options = {
                //     indexAxis: 'y',
                //     responsive: false,
                //     plugins: {
                //         tooltip: {
                //             callbacks: {
                //                 label: function(context) {
                //                     return context.label + ": " + context.parsed.x;
                //                 }
                //             }
                //         }
                //     },
                //     scales: {
                //         y: {
                //             beginAtZero: true,
                //             grid: {
                //                 display: false
                //             },
                //             title: {
                //                 display: true,
                //                 text: "{{ __('messages.observations') }}"
                //             }
                //         },
                //         x: {
                //             grid: {
                //                 display: false
                //             },
                //             title: {
                //                 display: true,
                //                 text: "{{ __('messages.number_of_cases') }}"
                //             },
                //             ticks: {
                //                 precision: 0 // Display integer values on the x-axis
                //             }
                //         },
                //     },
                // };


                // if (myChart) {
                //     // Chart already exists, update data
                //     myChart.data.datasets[0].data = values; // Replace with your updated data
                //     myChart.update();
                // } else {
                //     // Create the bar chart
                //     myChart = new Chart(ctx, {
                //         type: 'bar',
                //         data: data,
                //         options: options,
                //     });
                // }



                var radarCanvas = document.getElementById("radarChart");

                // Radar chart data
                var data = {
                    labels: labels,
                    datasets: [{
                        label: "{{ __('messages.number_of_cases') }}",
                        data: values, // Add your data values here
                        backgroundColor: "#8c6d73", // Set the background color
                        borderColor: "#8c6d73", // Set the border color
                        pointBackgroundColor: "#8c6d73", // Set the point background color
                        pointBorderColor: "#fff", // Set the point border color
                        pointHoverBackgroundColor: "#fff", // Set the point hover background color
                        pointHoverBorderColor: "#8c6d73", // Set the point hover border color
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
                // radarChart = new Chart(radarCanvas, {
                //     type: "radar",
                //     data: data,
                //     options: options,
                // });


                if (radarChart) {
                    // Chart already exists, update data
                    radarChart.data.datasets[0].data = values; // Replace with your updated data
                    radarChart.data.labels = labels; // Replace with your updated labels
                    radarChart.update();
                } else {
                    // Create the radar chart
                    radarChart = new Chart(radarCanvas, {
                        type: "radar",
                        data: data,
                        options: options,
                    });
                }
            }
        });

    }
</script>

@include('admin.includes.footer')

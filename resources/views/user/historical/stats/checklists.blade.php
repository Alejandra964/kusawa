@include('user.include.sidebar')
@include('user.include.header')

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
<div class="row mb-2">
    <div class="col-md-2 pl-10">
        <div class="card p-2">
            <select id="warehouse" class="form-control">
                <option value="">All Warehouse</option>
                @foreach ($warehouses as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
            </select>

        </div>
    </div>
    <div class="col-md-9">
        <div class="card py-2 px-5">
            <div class="row">
                <label class="col-md-1" style="  font-weight: bold;  margin-top: 10px;"
                    for="">{{ __('messages.from') }}:</label>
                <input class="col-md-4 form-control " id="from" type="date"
                    value="{{ date('Y-m-d', strtotime('-1 day')) }}">

                <label class="col-md-1" style="font-weight: bold;margin-left: 80px;margin-top: 10px;"
                    for="">{{ __('messages.to') }}:</label>
                <input class="col-md-4 form-control" id="to" value="{{ date('Y-m-d', strtotime('-1 day')) }}"
                    type="date">
                <div class="col-md-1">
                    <button id="search" class="btn btn-sm btn-primary mt-1">{{ __('messages.search') }}</button>
                </div>
            </div>
        </div>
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

                                <div class="mb-2 col-md-4">
                                    <h1 class="fs-4 bold-20"> {{ __('messages.totals') }}</h1>
                                    <h2 class="p-5" style="color:#6f8e84" id="type1_total_count"> 0</h2>
                                    <h2 class="p-5" style="color:#6f8e84" id="type2_total_count"> 0</h2>
                                </div>

                                <div class="mb-2 col-md-4">
                                    <p class="fs-4 bold-20"> {{ __('messages.checklists_comments') }}</p>
                                    <h2 class="p-5" style="color:#6f8e84" id="no_type1_comments_count"> 0</h2>
                                    <h2 class="p-5" style="color:#6f8e84" id="no_type2_comments_count"> 0</h2>
                                </div>

                                <div class="mb-2 col-md-4">
                                    <p class="fs-4 bold-20">{{ __('messages.observed_checklist') }}</p>
                                    <h2 class="p-5" style="color:#d70504" id="type1_observed_count"> 0</h2>
                                    <h2 class="p-5" style="color:#d70504" id="type2_observed_count"> 0</h2>


                                </div>
                                {{--
                                    </div> --}}
                            </div>
                        </div>
                    </div>


                    <div class="mb-2 col-md-6">
                        <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                            <div class="card-body">
                                <div class="row">

                                    <h3 class="col-md-12 text-center">
                                        {{ __('messages.inspection_by_operator') }}
                                    </h3>
                                    <div class="mb-2 col-md-12">
                                        <div id="inspection_operator_chart"></div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="mb-2 col-md-6">
                        <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                            <div class="card-body">
                                <div class="row">

                                    <h3 class="col-md-12 text-center">
                                        {{ __('messages.distribution_of_checklists') }}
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

                    <div class="mb-2 col-md-6">
                        <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                            <div class="card-body">
                                <div class="row">

                                    <h3 class="col-md-12 text-center">
                                        {{ __('messages.inspection_by_forklift') }}
                                    </h3>
                                    <div class="mb-2 col-md-12">
                                        <div id="inspection_forklift_chart"></div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- <div class="mb-2 mt-5 col-md-12">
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
                                        {{--
                                    </div> --}}

                                </div>
                            </div>
                        </div> -->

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
    $("#historical_main_menu").addClass("menu-item-open");
    $("#historical_stats_main_menu").addClass("menu-item-open");
    $("#historical_stats_main_menu").addClass("menu-item-active");
    $("#historical_stats_checklists_menu").addClass("subsection-active-menu");

    $("#search").on('click', function() {
        countChecklists()
        distribution()
        inspectionOperator()
        forkliftInspection()
    });
    countChecklists()

    function countChecklists() {
        $.ajax({
            url: "{{ url('historical/stats/checklists/count') }}" + "/" + $("#from").val() + "/" + $("#to")
                .val(),
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function(data) {

                $("#type1_total_count").html(`Type1 - ${data.fuel.total}`)
                $("#type2_total_count").html(`Type2 - ${data.electric.total}`)

                $("#no_type1_comments_count").html(data.fuel.no_comments)
                $("#no_type2_comments_count").html(data.electric.no_comments)
                $("#type1_observed_count").html(data.fuel.observed)
                $("#type2_observed_count").html(data.electric.observed)
            }
        });

    }

    distribution()

    function distribution() {
        $.ajax({
            url: "{{ url('/stats/checklists/distribution') }}" + "/" + $("#from").val() + "/" + $("#to")
                .val(),
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function(data) {
                var observations = data.observations
                const questionCounts = observations.reduce((acc, observation) => {
                    const {
                        question
                    } = observation;
                    acc[question] = (acc[question] || 0) + 1;
                    return acc;
                }, {});
                const questionStatistics = Object.keys(questionCounts).map(question => {
                    const occurrences = questionCounts[question];
                    const percentage = (occurrences / observations.length) * 100;
                    return {
                        question,
                        occurrences,
                        percentage: percentage.toFixed(2) + '%'
                    };
                });
                questionStatistics.sort((a, b) => b.occurrences - a.occurrences);
                var html = ''
                var all_cases = observations.length;
                var remaining_cases = 0;
                let display = 0;
                for (let i = 0; i < questionStatistics.length; i++) {
                    if (i < 3) {
                        display += questionStatistics[i].occurrences
                        html += '<tr>'
                        html += '<td>' + questionStatistics[i].question + '</td>'
                        html += '<td>' + questionStatistics[i].occurrences + '</td>'
                        html += '<td>' + questionStatistics[i].percentage + '</td>'
                        html += '</tr>'

                    } else {
                        remaining_cases += observations.length - display
                        break;
                    }
                }
                html += '<tr>'
                html += '<td>{{ __('messages.other') }}</td>'
                html += '<td>' + remaining_cases + '</td>'
                html += '<td>' + (all_cases != 0 ? ((remaining_cases / all_cases) * 100)
                    .toFixed(0) : 0) + '%</td>'
                html += '</tr>'

                html += '<tr>'
                html += '<th>TOTAL</th>'
                html += '<th>' + all_cases + '</th>'
                html += '<th>100%</th>'
                html += '</tr>'

                $("#observation_body").html(html)

                $("#observation_table").on('click', function() {
                    var columnCounts = {};
                    let html = ''
                    for (var i = 0; i < questionStatistics.length; i++) {
                        var observation = questionStatistics[i];
                        html += '<tr>'
                        html += '<th>' + observation.question + '</th>'
                        html += '<td>' + observation.occurrences + '</td>'
                        html += '<td>' + observation.percentage +
                            '</td>'
                        html += '</tr>'
                    }
                    html += '<tr>'
                    html += '<th>TOTAL</th>'
                    html += '<th>' + observations.length + '</th>'
                    html += '<th>100%</th>'
                    html += '</tr>'
                    $("#all_observation_body").html(html)
                    $("#observationModal").modal('show')
                });
            }
        });

    }

    inspectionOperator();

    var inspectionOperatorChart = null;

    function inspectionOperator() {
        $.ajax({
            url: "{{ url('historical/stats/checklist/inspection/operator') }}" + "/" + $("#from").val() + "/" +
                $("#to").val(),
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function(data) {

                var operators = [];
                var inspectionOperator = [];


                data.forEach(function(inspection) {
                    const name = inspection.operator ? inspection.operator.name : '';

                    const index = operators.indexOf(name);

                    if (index === -1) {
                        operators.push(name);
                        inspectionOperator.push(1);
                    } else {
                        inspectionOperator[index] += 1;
                    }
                });


                if (inspectionOperatorChart) {
                    inspectionOperatorChart.destroy();
                }

                inspectionOperatorChart = new ApexCharts(document.querySelector(
                    "#inspection_operator_chart"), {
                    series: [{
                        name: 'Inspection operator',
                        data: inspectionOperator
                    }],
                    chart: {
                        type: 'bar',
                        height: 300,
                        width: '100%'
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: '55%',
                            endingShape: 'rounded'
                        },
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        show: true,
                        width: 2,
                        colors: ['transparent']
                    },
                    xaxis: {
                        categories: operators,
                    },
                    yaxis: {
                        title: {
                            text: 'Count'
                        },
                        labels: {
                            formatter: function(value) {
                                return value.toFixed(0); // Keep one decimal for clarity
                            }
                        },
                        // min: 0, // Adjust as needed
                        // max: 3, // Adjust as needed
                        // tickAmount: 3,
                    },
                    fill: {
                        opacity: 1
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + " units"
                            }
                        }
                    }
                });

                inspectionOperatorChart.render();
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });
    }


    forkliftInspection();

    var forkliftInspectionChart = null;

    function forkliftInspection() {
        $.ajax({
            url: "{{ url('historical/stats/checklist/inspection/forklift') }}" + "/" + $("#from").val() + "/" +
                $("#to").val(),
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function(data) {

                var operators = [];
                var forkliftInspection = [];


                data.forEach(function(inspection) {
                    const name = inspection.forklift ? inspection.forklift.reg_no : '';

                    const index = operators.indexOf(name);

                    if (index === -1) {
                        operators.push(name);
                        forkliftInspection.push(1);
                    } else {
                        forkliftInspection[index] += 1;
                    }
                });

                console.log(operators);
                console.log(forkliftInspection);


                if (forkliftInspectionChart) {
                    forkliftInspectionChart.destroy();
                }

                forkliftInspectionChart = new ApexCharts(document.querySelector(
                    "#inspection_forklift_chart"), {
                    series: [{
                        name: 'Inspection Count',
                        data: forkliftInspection
                    }],
                    chart: {
                        type: 'bar',
                        height: 300,
                        width: '100%'
                    },
                    plotOptions: {
                        bar: {
                            // horizontal: true,
                            columnWidth: '55%',
                            endingShape: 'rounded'
                        },
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        show: true,
                        width: 2,
                        colors: ['transparent']
                    },
                    xaxis: {
                        categories: operators,
                    },
                    yaxis: {
                        title: {
                            text: 'Count'
                        },
                        labels: {
                            formatter: function(value) {
                                return value.toFixed(0); // Keep one decimal for clarity
                            },
                        },
                        min: 0, // Adjust as needed
                        // max: 3, // Adjust as needed
                        // tickAmount: 3,
                    },
                    fill: {
                        opacity: 1
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + " units"
                            }
                        }
                    }
                });

                forkliftInspectionChart.render();
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });
    }
</script>

@include('user.include.footer')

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
    <div class="col-md-2">
    </div>
    <div class="col-md-8">
        <div class="card py-2 px-5">
            <div class="row">
                <label class="col-md-1" style="  font-weight: bold;  margin-top: 10px;"
                    for="">{{ __('messages.from') }}:</label>
                <input class="col-md-4 form-control " id="from" type="date" value="{{ date('Y-m-d',strtotime('-1 day')) }}">

                <label class="col-md-1" style="font-weight: bold;margin-left: 80px;margin-top: 10px;"
                    for="">{{ __('messages.to') }}:</label>
                <input class="col-md-4 form-control" id="to" value="{{ date('Y-m-d') }}" type="date">
                <div class="col-md-1">
                    <button id="search" class="btn btn-sm btn-primary mt-1">{{ __('messages.search') }}</button>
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

                            <div class="col-md-6" style=" display: flex;">
                                {{-- <h3>Operators</h3> --}}
                                <div style=" flex-grow: 1;display: flex;">
                                    <div class="card p-2" style=" flex-grow: 1;height: 100%;">
                                        <div class="row">
                                            <div class="mb-2 col-md-12">
                                                <h4 class="fs-4 bold-20 pl-5"> {{ __('messages.forklifts') }}</h4>
                                                <div id="forklift" height="300" width="300"></div>
                                                {{-- <div id="total-fleet-status"></div> --}}

                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-6" style=" display: flex;">
                                {{-- <h3>Operators</h3> --}}
                                <div style=" flex-grow: 1;display: flex;">
                                    <div class="card p-2" style=" flex-grow: 1;height: 100%;">
                                        <div class="row">
                                            <div class="mb-2 col-md-12">
                                                <h4 class="fs-4 bold-20 pl-5"> {{ __('messages.operators') }}</h4>
                                                <div id="operator" height="300" width="300"></div>
                                                {{-- <div id="total-fleet-status"></div> --}}

                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="my-2 col-md-6">
                                <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                                    <div class="card-body">
                                        <div class="row">

                                            <h3 class="col-md-12 text-center">{{ __('messages.fleet_score') }}
                                                <span id="avg_forklift"></span>
                                            </h3>
                                            <div class="mb-2 col-md-12" style="height: 300px;overflow:auto">
                                                <table id="observation_table" class="table text-center  mt-5">
                                                    <thead>
                                                        <tr>
                                                            <th>{!! __('messages.forklift_id') !!}</th>
                                                            <th>Score</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="fleet_score_body">
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="my-2 col-md-6">
                                <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                                    <div class="card-body">
                                        <div class="row">

                                            <h3 class="col-md-12 text-center">{{ __('messages.operator_scoring') }}
                                                <span id="avg_operator"></span>
                                            </h3>
                                            <div class="mb-2 col-md-12" style="height: 300px;overflow:auto">
                                                <table id="observation_table" class="table text-center  mt-5">
                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('messages.operator') }}</th>
                                                            <th>Score</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="operator_score_body">
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>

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

            $("#historical_main_menu").addClass("menu-item-open");
            $("#historical_stats_main_menu").addClass("menu-item-open");
            $("#historical_stats_scoring_menu").addClass("menu-item-active");
            $("#historical_stats_scoring_menu .menu-text").addClass("text-light");

            var forkliftScoreChart
            var operatorScoreChart

            $("#search").on('click', function () {
                operator()
            });



            forklift()

            function forklift() {
                $.ajax({
                    url: "{{ url('historical/stats/scoring/forklift') }}",
                    method: "GET",
                    dataType: "json",
                    success: function (data) {
                        console.log(data);

                        let optimum = (data.optimum * 100) / (data.optimum + data.medium + data.defficient)
                        let medium = (data.medium * 100) / (data.optimum + data.medium + data.defficient)
                        let defficient = (data.defficient * 100) / (data.optimum + data.medium + data.defficient)

                        forkliftScoreChart = new ApexCharts(document.querySelector("#forklift"), {
                            series: [optimum, medium, defficient],
                            chart: {
                                width: 620,
                                height: 350,
                                type: "donut",
                            },
                            colors: ["#6f8e84", "#f9c95b", "#d70504"],
                            plotOptions: {
                                pie: {
                                    donut: {
                                        labels: {

                                        }
                                    }
                                }
                            },
                            labels: [
                                '<div class="d-inline-block p-2" style="background-color: #6f8e84;"><span class="fs-5 bold-20 d-inline-block ">' +
                                data.optimum + ' </span>&nbsp;{{ __('messages.optimum') }}</div>',
                                '<div class="d-inline-block p-2" style="background-color: #f9c95b;"><span class="fs-5 bold-20 d-inline-block ">' +
                                data.medium + ' </span>&nbsp;{{ __('messages.medium') }}</div>',
                                '<div class="d-inline-block p-2" style="background-color: #d70504;"><span class="fs-5 bold-20 d-inline-block ">' +
                                data.defficient + ' </span>&nbsp;{{ __('messages.defficient') }}</div>'
                            ],
                            dataLabels: {
                                enabled: true,
                                formatter: function (val, opts) {
                                    return val.toFixed(0) + '%';
                                },
                                style: {
                                    fontSize: '18px',
                                    fontWeight: 'bold'
                                }
                            },
                            tooltip: {
                                // your tooltip options here
                            },
                            legend: {
                                show: true,
                            }
                        });
                        forkliftScoreChart.render();
                        forkliftScoreChart.updateSeries([optimum, medium, defficient]);
                        const sortedData = data.list.sort((a, b) => b.score - a.score);

                        let html = ''
                        for (let i = 0; i < sortedData.length; i++) {
                            html += ' <tr><td>' + sortedData[i].id + '</td><td>' + sortedData[i].score +
                                '</td></tr>'
                        }
                        // html += ' <tr><th>Average</th><th>' + data.avg + '</th></tr>'
                        $("#fleet_score_body").html(html)
                        $("#avg_forklift").html("(" + data.avg + ")")
                    }
                });

            }


            operator();

            function operator() {
                $.ajax({
                    url: "{{ url('historical/stats/scoring/operator') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
                    method: "GET",
                    dataType: "json",
                    beforeSend: function () {
                        $("#operator_score_body").html('');
                        $("#avg_operator").html(0);
                    },
                    success: function (data) {
                        let totalOperators = data.counts.optimum + data.counts.medium + data.counts.deficient;
                        let optimum = (data.counts.optimum * 100) / totalOperators;
                        let medium = (data.counts.medium * 100) / totalOperators;
                        let deficient = (data.counts.deficient * 100) / totalOperators;

                        const labels = [
                            `<div class="d-inline-block p-2" style="background-color: #6f8e84;"><span class="fs-5 bold-20 d-inline-block">${data.counts.optimum}</span>&nbsp;{{ __('messages.optimum') }}</div>`,
                            `<div class="d-inline-block p-2" style="background-color: #f9c95b;"><span class="fs-5 bold-20 d-inline-block">${data.counts.medium}</span>&nbsp;{{ __('messages.medium') }}</div>`,
                            `<div class="d-inline-block p-2" style="background-color: #d70504;"><span class="fs-5 bold-20 d-inline-block">${data.counts.deficient}</span>&nbsp;{{ __('messages.defficient') }}</div>`
                        ];

                        if (window.operatorScoreChart) {
                            operatorScoreChart.destroy();
                        }

                        operatorScoreChart = new ApexCharts(document.querySelector("#operator"), {
                            series: [optimum, medium, deficient],
                            chart: {
                                width: 620,
                                height: 350,
                                type: "donut",
                            },
                            colors: ["#6f8e84", "#f9c95b", "#d70504"],
                            plotOptions: {
                                pie: {
                                    donut: {
                                        labels: {
                                        }
                                    }
                                }
                            },
                            labels: labels,
                            dataLabels: {
                                enabled: true,
                                formatter: function (val, opts) {
                                    return val.toFixed(0) + '%';
                                },
                                style: {
                                    fontSize: '18px',
                                    fontWeight: 'bold'
                                }
                            },
                            tooltip: {
                            },
                            legend: {
                                show: true,
                            }
                        });

                        operatorScoreChart.render();

                        let array = [];
                        let html = '';

                        for (let i = 0; i < data.operators.length; i++) {
                            array.push({
                                'name': data.operators[i].name,
                                'score': data.operators[i].score
                            });
                        }

                        const sortedData = array.sort((a, b) => b.score - a.score);

                        let total = 0.0;
                        let i = 0;
                        for (; i < sortedData.length; i++) {
                            if (i === 9) break;
                            total += parseFloat(sortedData[i].score);
                            html += `<tr><td>${sortedData[i].name}</td><td>${sortedData[i].score.toFixed(1)}</td></tr>`;
                        }

                        $("#operator_score_body").html(html);
                        $("#avg_operator").html("(" + (total / i).toFixed(1) + ")");
                    },
                    error: function (xhr, status, error) {
                        console.error("Error fetching data:", error);
                    }
                });
            }
        </script>

        @include('user.include.footer')

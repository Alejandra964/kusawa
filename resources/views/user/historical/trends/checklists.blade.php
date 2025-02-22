@include('user/include.sidebar')
@include('user/include.header')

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
<div id="kt_app_content " class="app-content  flex-column-fluid pt-0">
    <div id="kt_app_content_container" class="app-container  container-xxl ">
        <div class="row gy-5 g-xl-10">
            {{-- <div class="col-xl-7 mb-5 mb-xl-10">
                <div class="row g-lg-5 g-xl-10"> --}}

            <div class="col-md-12 col-xl-12 mb-5 mb-xl-10">

                <div class=" h-md-100" dir="ltr" style="min-height: 400px;">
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
        </div>
    </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.37.1/apexcharts.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.6.0/dist/chart.min.js"></script>

<script type="text/javascript">
    var months = [];
    var years = [];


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
    // console.log(months_labels);



    $("#historical_main_menu").addClass("menu-item-open");
    $("#historical_dashboard_toggle_menu").addClass("menu-item-open");
    $("#historical_trends_main_menu").addClass("menu-item-open");
    $("#historical_geoliftcheck_menu").addClass("menu-item-active");
    $("#historical_geoliftcheck_menu .menu-text").addClass("text-light");

    noObservations()

    function noObservations() {
        $.ajax({
            url: "{{ url('/trends/checklists/observations') }}",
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
                        categories: months_labels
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
                        categories: months_labels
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
            url: "{{ url('/trends/checklists/observations/evolution') }}",
            method: "GET",
            dataType: "json",
            success: function(data) {
                // Get the canvas element
                var ctx = document.getElementById('myChart').getContext('2d');

                data.labels = months_labels
                var myChart = new Chart(ctx, {
                    type: 'line',
                    data: data,
                    options: {
                        responsive: true,
                        plugins: {
                            // title: {
                            // display: true,
                            // text: ' Evolution of Checklist Observations'
                            // },
                            legend: {
                                display: true,
                                position: 'right'
                            }
                        },
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: '{{ __('messages.months') }}'
                                }
                            },
                            y: {
                                title: {
                                    display: true,
                                    text: '{{ __('messages.number_of_observations') }}'
                                }
                            }
                        }
                    }
                });


            }
        });

    }
</script>

@include('user.include.footer')

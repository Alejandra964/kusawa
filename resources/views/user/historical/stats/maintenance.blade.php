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

        .bold-20 {
            font-weight: 600;
        }

        @keyframes spinner {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<div class="row mb-2">
     <div class="col-md-3 pl-10">
        <div class="card p-2">
            <select  id="warehouse"  class="form-control">
                <option value="">All Warehouse</option>
                @foreach ($warehouses as $item)
                <option value="{{$item->id}}">{{$item->name}}</option>
                @endforeach
            </select>

        </div>
    </div>
    <div class="col-md-9">
        <div class="card py-2 px-5">
            <div class="row">
                <label class="col-md-1" style="  font-weight: bold;  margin-top: 10px;"
                    for="">{{ __('messages.from') }}:</label>
                <input class="col-md-4 form-control " id="from" type="date" value="{{ date('Y-m-d',strtotime('-1 day')) }}">

                <label class="col-md-1" style="font-weight: bold;margin-left: 80px;margin-top: 10px;"
                    for="">{{ __('messages.to') }}:</label>
                <input class="col-md-4 form-control" id="to" value="{{ date('Y-m-d',strtotime('-1 day')) }}" type="date">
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

            <div class="col-md-12 col-xl-12 mb-5 mb-xl-10">
                <div class="row">
                    <div class="mb-4 col-md-4" style="min-height: 400px;">
                        <div class="card h-md-100 p-1" dir="ltr">
                            <div class="card-body row align-items-center" style="min-height:400px">

                                <div class="col-md-4">
                                    <p class="fs-4 bold-20">{{ __('messages.preventive') }}</p>
                                    <h2 class="p-5" style="color:#2d6e66" id="preventive_count"> 0</h2>

                                </div>
                                <div class="col-md-4">
                                    <p class="fs-4 bold-20">{{ __('messages.corrective') }}</p>
                                    <h2 class="p-5" style="color:#d70504" id="corrective_count"> 0</h2>

                                </div>
                                <div class="col-md-4">
                                    <p class="fs-4 bold-20">{{ __('messages.general') }}</p>
                                    <h2 class="p-5" style="color:#d70504" id="general_count"> 0</h2>

                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="mb-4 col-md-8" style="min-height: 400px;">
                        <div class="card h-md-100 p-1" dir="ltr">
                            <div class="card-body row align-items-center" style="min-height:400px">
                                <div class="mb-2 w-100"> <!-- Add w-100 to make the container full width -->
                                    <h4 class="mb-2 text-center">{{ __('messages.maintenance_by_equipment') }}</h4>
                                    <div id="maintenanceTypeChart" style="width: 100%; height: 250px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4 col-md-4" style="min-height: 400px;">
                        <div class="card h-md-100 p-1" dir="ltr">

                            <div class="card-body row align-items-center" style="min-height:400px">
                                <div class="col-md-12 mb-2">

                                    <div class=" row">
                                        <div class="mb-2 col-md-6">
                                            <p class="fs-4 bold-20">{{ __('messages.status_maintenance') }}</p>
                                            <h2 class="p-5" style="color:#8db1cc" id="maintenance_count"> 0</h2>

                                        </div>

                                        <div class="mb-2 col-md-6">
                                            <p class="fs-4 bold-20">% {{ __('messages.fleet') }}</p>
                                            <h2 class="p-5 " style="color: #6b869b;" id="fleet_percentage"> 0%</h2>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4 col-md-8" style="min-height: 400px;">
                        <div class="card h-md-100 p-1" dir="ltr">
                            <div class="card-body row align-items-center" style="min-height:400px">
                                <div class="mb-2 w-100"> <!-- Add w-100 to make the container full width -->
                                    <h4 class="mb-2 text-center">{{ __('messages.maintenance_hours') }}</h4>
                                    <div id="maintenanceHoursChart" style="width: 100%; height: 250px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                {{--
            </div>
        </div> --}}

    </div>
</div>
</div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script type="text/javascript">
    $("#historical_main_menu").addClass("menu-item-open");
    $("#historical_stats_main_menu").addClass("menu-item-open");
    $("#historical_stats_maintenance_menu").addClass("menu-item-active");
    $("#historical_stats_maintenance_menu .menu-text").addClass("text-dark");


    $("#search").on('click', function () {
        maintenance()
        loadMaintenanceByEquipmentChart()
        loadMaintenanceHoursChart()
    });
    maintenance()

    function maintenance() {
        $.ajax({
            url: "{{ url('/stats/maintenance/count') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function (data) {
                $("#maintenance_count").html(data.maintenance.length)
                let percentage = (data.maintenance.length / data.all) * 100
                $("#fleet_percentage").html(percentage.toFixed(0) + "%")
                $("#preventive_count").html(data.preventive)
                $("#corrective_count").html(data.corrective)
                $("#general_count").html(data.general)
            }

        });
    }


    var maintenanceByEquipmentChart = null;

    function loadMaintenanceByEquipmentChart() {
        $.ajax({
            url: "{{ url('historical/maintenance/stats/by-equipment') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function (data) {
                var equipmentIds = [];
                var generalMaintenance = [];
                var preventiveMaintenance = [];
                var correctiveMaintenance = [];

                Object.keys(data).forEach(function (equipmentId) {
                    equipmentIds.push(equipmentId);
                    generalMaintenance.push(data[equipmentId].general);
                    preventiveMaintenance.push(data[equipmentId].preventive);
                    correctiveMaintenance.push(data[equipmentId].corrective);
                });

                if (maintenanceByEquipmentChart) {
                    maintenanceByEquipmentChart.destroy();
                }

                maintenanceByEquipmentChart = new ApexCharts(document.querySelector("#maintenanceTypeChart"), {
                    series: [
                        {
                            name: 'General',
                            data: generalMaintenance
                        },
                        {
                            name: 'Preventive',
                            data: preventiveMaintenance
                        },
                        {
                            name: 'Corrective',
                            data: correctiveMaintenance
                        }
                    ],
                    chart: {
                        type: 'bar',
                        height: 300,
                        width: '100%', // Set width to 100%
                        stacked: false,
                        toolbar: {
                            show: true
                        },
                        zoom: {
                            enabled: true
                        }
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
                        categories: equipmentIds,
                        title: {
                            text: 'Equipment ID'
                        }
                    },
                    yaxis: {
                        title: {
                            text: 'Number of Maintenance'
                        },
                        labels: {
                            formatter: function (value) {
                                return value.toFixed(0);
                            }
                        },
                    },
                    fill: {
                        opacity: 1
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return val + " maintenance"
                            }
                        }
                    },
                    responsive: [{
                        breakpoint: 480, // Adjust breakpoints as needed
                        options: {
                            chart: {
                                height: 300
                            },
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }]
                });

                maintenanceByEquipmentChart.render();
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });
    }

    loadMaintenanceByEquipmentChart();


    var maintenanceHoursChart = null;
    loadMaintenanceHoursChart();

    function loadMaintenanceHoursChart() {
        $.ajax({
            url: "{{ url('historical/maintenance/hours-by-equipment') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
            method: "GET",
            data: {
                warehouse: $("#warehouse").val(),
            },
            dataType: "json",
            success: function (data) {
                var equipmentIds = [];
                var generalHours = [];
                var preventiveHours = [];

                Object.keys(data).forEach(function (forkliftId) {
                    equipmentIds.push(forkliftId);
                    generalHours.push(data[forkliftId].general_remaining_hours);
                    preventiveHours.push(data[forkliftId].preventive_remaining_hours);
                });

                if (maintenanceHoursChart) {
                    maintenanceHoursChart.destroy();
                }

                maintenanceHoursChart = new ApexCharts(document.querySelector("#maintenanceHoursChart"), {
                    series: [
                        {
                            name: 'General Hours',
                            data: generalHours
                        },
                        {
                            name: 'Preventive Hours',
                            data: preventiveHours
                        }
                    ],
                    chart: {
                        type: 'bar',
                        height: 300,
                        width: '100%',
                        stacked: false,
                        toolbar: {
                            show: true
                        },
                        zoom: {
                            enabled: true
                        }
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
                        categories: equipmentIds,
                        title: {
                            text: 'Equipment ID'
                        }
                    },
                    yaxis: {
                        title: {
                            text: 'Maintenance Hours'
                        }
                    },
                    fill: {
                        opacity: 1
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return val + " hours"
                            }
                        }
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            chart: {
                                height: 300
                            },
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }]
                });

                maintenanceHoursChart.render();
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });
    }
</script>


@include('user.include.footer')

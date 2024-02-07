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
                    {{-- <li class="nav-item ">
                        <a class="nav-link" href="{{ url('admin/trends/security') }}" role="button"
                            aria-haspopup="true">
                            {{ __('messages.security') }}
                        </a>
                    </li> --}}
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

                        {{-- <div class="p-1 col-md-4">
                            <div class="p-2 card" style=" background-color: rgba(111, 143, 131, 0.2);">
                                <h4 class="fs-4 bold-20">{{ __('messages.fleet_utilization') }}</h4>

                                <div class="py-5 text-center">
                                    <div id="fleet-utilization">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        {{-- <div class="p-1 col-md-4">
                            <div class="p-2 card" style="background-color: rgba(215, 5, 4, 0.2);">
                                <h4 class="fs-4 bold-20">{{ __('messages.fleet_inactivity') }}</h4>

                                <div class="py-5 text-center">
                                    <div id="fleet-inactivity">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div class="p-1 col-md-6 ">
                            <div class="p-2 card" style="background-color: rgba(249, 201, 91, 0.2);">

                                <h4 class="fs-4 bold-20">{{ __('messages.excessive_idling') }}</h4>

                                <div class="py-5 text-center">
                                    <div id="idling">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-6 ">
                            <div class="p-2 card" style="background-color: rgba(65, 81, 94, 0.2);">
                                <h4 class="fs-4 bold-20">{{ __('messages.ignition_in_shift') }}</h4>

                                <div class="py-5 text-center">
                                    <div id="ignition-productivity">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-6 ">
                            <div class="p-2 card" style=" background-color: rgba(140, 109, 115, 0.2);">

                                <h4 class="fs-4 bold-20">{{ __('messages.driving_in_shift') }}</h4>

                                <div class="py-5 text-center">
                                    <div id="driving-productivity">
                                        <div class="spinner"></div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-1 col-md-6 ">
                            <div class="p-2 card" style="background-color: rgba(158, 157, 158, 0.1);">
                                <h4 class="fs-4 bold-20">{{ __('messages.activity_in_designated_area') }}</h4>

                                <div class="py-5 text-center">
                                    <div id="fleet-activity">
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
        $("#trends_main_menu").addClass("menu-item-active");
        $("#trends_sub_menu").attr('style', "");
        $("#trends_productivity_menu").addClass("menu-item-active");

        var months = [];
        var years = [];
        const date = new Date();
        // date.setDate(10);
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

        // function fleet() {
        //     return new Promise((resolve, reject) => {
        //         $.ajax({
        //                 url: "{{ url('admin/trends/productivity/distance') }}",
        //                 method: "GET",
        //                 dataType: "json",
        //                 success: function(data) {
        //                     $("#fleet-utilization").html('');
        //                     var labels = []
        //                     var values = []
        //                     // data.forEach((element, index) => {
        //                     //     labels.push(index)
        //                     //     values.push(element)
        //                     // });

        //                     // for (var month in data) {
        //                     if (data.hasOwnProperty(month)) {
        //                         var records = data[month];
        //                         values.push(records)
        //                         labels.push(month)
        //                     }
        //                     // }


        //                     $("#driving-productivity").html('');

        //                     var options1 = {
        //                         chart: {
        //                             height: 280,
        //                             type: "area",
        //                             toolbar: {
        //                                 show: false
        //                             },
        //                             zoom: {
        //                                 enabled: false
        //                             }
        //                         },
        //                         dataLabels: {
        //                             enabled: false
        //                         },
        //                         series: [{
        //                             name: "{{ __('messages.hours') }}",
        //                             data: inactivity
        //                         }],
        //                         fill: {
        //                             type: "gradient",
        //                             gradient: {
        //                                 shadeIntensity: 1,
        //                                 opacityFrom: 0.7,
        //                                 opacityTo: 0.9,
        //                                 stops: months_labels
        //                             }
        //                         },
        //                         xaxis: {
        //                             title: 'Months',
        //                             categories: months_labels
        //                         },

        //                         colors: ['#8C6D73']
        //                     };

        //                     var chart1 = new ApexCharts(document.querySelector("#driving-productivity"),
        //                         options1);
        //                     chart1.render();

        //                 }
        //             })
        //             .done(data => resolve(data))
        //             .fail(error => reject(error));
        //     });
        // }


        activity()

        function activity() {
            $.ajax({
                url: "{{ url('admin/trends/productivity/activity') }}",
                method: "GET",
                dataType: "json",
                success: function(data) {
                    $("#fleet-activity").html('');
                    var labels = [];
                    var values = [];

                    for (var month in data) {
                        if (data.hasOwnProperty(month)) {
                            var records = data[month];
                            values.push(records)
                            labels.push(month)
                        }
                    }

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
                            name: "{{ __('messages.alarms') }}",
                            data: values
                        }],
                        fill: {
                            type: "gradient",
                            gradient: {
                                shadeIntensity: 1,
                                opacityFrom: 0.7,
                                opacityTo: 0.9,
                                stops: months_labels
                            }
                        },
                        xaxis: {
                            categories: months_labels,
                            title: {
                                text: '{{ __('messages.months') }}',
                                style: {
                                    fontSize: '14px'
                                }
                            }
                        },
                        yaxis: {
                            title: {
                                text: '{{ __('messages.alarms') }}',
                                style: {
                                    fontSize: '14px'
                                }
                            }
                        },

                        colors: ['#9e9d9e']
                    };

                    var chart1 = new ApexCharts(document.querySelector("#fleet-activity"), options1);
                    chart1.render();
                }
            })
        }

        // idling()

        function idling() {
            return new Promise((resolve, reject) => {
                $.ajax({
                        url: "{{ url('admin/trends/productivity/idle') }}",
                        method: "GET",
                        dataType: "json",
                        success: function(data) {
                            $("#idling").html('');
                            var values = []
                            var inactivity = []

                            for (var month in data) {
                                if (data.hasOwnProperty(month)) {
                                    var records = data[month];
                                    inactivity.push((records / 60).toFixed(0))
                                    values.push(records)
                                }
                            }

                            // console.log(labels);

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
                                    name: "{{ __('messages.alarms') }}",
                                    data: values
                                }],
                                fill: {
                                    type: "gradient",
                                    gradient: {
                                        shadeIntensity: 1,
                                        opacityFrom: 0.7,
                                        opacityTo: 0.9,
                                        stops: months_labels
                                    }
                                },
                                xaxis: {
                                    categories: months_labels,
                                    title: {
                                        text: '{{ __('messages.months') }}',
                                        style: {
                                            fontSize: '14px'
                                        }
                                    }
                                },
                                yaxis: {
                                    title: {
                                        text: '{{ __('messages.alarms') }}',
                                        style: {
                                            fontSize: '14px'
                                        }
                                    }
                                },

                                colors: ['#9e9d9e']
                            };

                            var chart1 = new ApexCharts(document.querySelector("#idling"), options1);
                            chart1.render();

                            // $("#fleet-inactivity").html('');
                            // var options1 = {
                            //     chart: {
                            //         height: 280,
                            //         type: "area",
                            //         toolbar: {
                            //             show: false
                            //         },
                            //         zoom: {
                            //             enabled: false
                            //         }
                            //     },
                            //     dataLabels: {
                            //         enabled: false
                            //     },
                            //     series: [{
                            //         name: "{{ __('messages.hours') }}",
                            //         data: inactivity
                            //     }],
                            //     fill: {
                            //         type: "gradient",
                            //         gradient: {
                            //             shadeIntensity: 1,
                            //             opacityFrom: 0.7,
                            //             opacityTo: 0.9,
                            //             stops: months_labels
                            //         }
                            //     },
                            //     xaxis: {
                            //         title: 'Months',
                            //         categories: months_labels
                            //     },

                            //     colors: ['#d70504']
                            // };

                            // var chart1 = new ApexCharts(document.querySelector("#fleet-inactivity"),
                            //     options1);
                            // chart1.render();
                        }
                    })
                    .done(data => resolve(data))
                    .fail(error => reject(error));
            });

        }

        $("#driving-productivity").html('');
        $("#ignition-productivity").html('');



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
                name: "{{ __('messages.hours') }}",
                data: [0, 2, 3, 3, 1, 3]
            }],
            fill: {
                type: "gradient",
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.9,
                    stops: months_labels
                }
            },
            xaxis: {
                categories: months_labels,
                title: {
                    text: '{{ __('messages.months') }}',
                    style: {
                        fontSize: '14px'
                    }
                }
            },
            yaxis: {
                title: {
                    text: '{{ __('messages.hours') }}',
                    style: {
                        fontSize: '14px'
                    }
                }
            },

            colors: ['#8C6D73']
        };

        var chart1 = new ApexCharts(document.querySelector("#driving-productivity"),
            options1);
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
                name: "{{ __('messages.hours') }}",
                data: [0, 2, 3, 3, 1, 3]
            }],
            fill: {
                type: "gradient",
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.9,
                    stops: months_labels
                }
            },
            xaxis: {
                categories: months_labels,
                title: {
                    text: '{{ __('messages.months') }}',
                    style: {
                        fontSize: '14px'
                    }
                }
            },
            yaxis: {
                title: {
                    text: '{{ __('messages.hours') }}',
                    style: {
                        fontSize: '14px'
                    }
                }
            },

            colors: ['#8C6D73']
        };

        var chart1 = new ApexCharts(document.querySelector("#ignition-productivity"),
            options1);
        chart1.render();




        // Usage
        Promise.all([idling(), fleet()]).then(results => {
            // Both Ajax calls have completed successfully, and you can perform your calculations here
            const result1 = results[0];
            const result2 = results[1];
            console.log(results);

            var labels = []
            var inactivity = []
            for (var month in result1) {
                if (result1.hasOwnProperty(month)) {
                    var records = result1[month];
                    var driving = result2[month] - (records / 60).toFixed(0)
                    driving = driving >= 0 ? driving : 0
                    inactivity.push(driving)
                    // labels.push(month)
                }
            }


            // Perform calculations on result1 and result2
        }).catch(error => {
            // Handle errors from either of the Ajax calls
        });
    </script>


    @include('admin.includes.footer')

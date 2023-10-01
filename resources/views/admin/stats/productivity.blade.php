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

        .progress {
            position: relative;
            margin: 4px;
            height: 220px;
            width: 320px;
            background: :none;
            float: left;
            text-align: center;
        }


        .barOverflow {
            /* Wraps the rotating .bar */
            position: relative;
            width: 280px;
            height: 140px;
            margin-bottom: -14px;
            overflow: hidden;

        }

        .bar {
            position: absolute;
            top: 0;
            left: 0;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            box-sizing: border-box;
            border: 10px solid #ccc;
            border-bottom-color: #0bf;
            border-right-color: #0bf;
            transform: rotate(45deg);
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
                        <a class="nav-link" href="{{ url('admin/stats/checklists') }}" role="button"
                            aria-haspopup="true">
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
                        <a class="nav-link text-white mx-2 bg-primary rounded-0"
                            href="{{ url('admin/stats/productivity') }}" role="button" aria-haspopup="true">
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
                <label class="col-md-1" style="  font-weight: bold;  margin-top: 10px;" for="">{{  __('messages.from') }}:</label>
                <input class="col-md-4 form-control " id="from" type="date" value="{{ date('Y-m-d') }}">

                <label class="col-md-1" style="font-weight: bold;margin-left: 80px;margin-top: 10px;"
                    for="">{{ __('messages.to') }}:</label>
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
<div id="kt_app_content_container" class="app-container  container-xxl ">
    <div class="row gy-5 g-xl-10">
        {{-- <div class="col-xl-7 mb-5 mb-xl-10">
                <div class="row g-lg-5 g-xl-10"> --}}


        <div class="col-md-12 col-xl-12 mb-5 mb-xl-10">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                        <div class="card-body row">
                            <div class="mb-2 col-md-4">
                                <p class="fs-4 bold-20">{{ __('messages.fleet_utilization') }}</p>

                                <div class="py-5 text-center">
                                    {{-- <canvas id="fleet_utilization" width="200" height="200"></canvas> --}}
                                    <div class=" py-5" id="progress_one"
                                        style="position: relative; margin: 4px; height: 160px; background: none; width: 320px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 280px; height: 140px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 280px; height: 280px; border-radius: 50%; box-sizing: border-box; border: 10px solid #ccc; border-bottom-color: #41515e; border-right-color: #41515e; transform: rotate(45deg);">
                                            </div>
                                        </div>
                                        <span
                                            style="font-size: 25px; position: absolute; top: 80%; left: 45%; transform: translate(-50%, -50%);"><span
                                                id="heading_one">0</span><span>%</span></span>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                        <div class="card-body row">
                            <div class="mb-2 col-md-4">
                                <p class="fs-4 bold-20">{{ __('messages.inactivity_fleet') }}</p>
                                <div class="py-5 text-center">
                                    {{-- <canvas id="fleet_inactivity" width="200" height="200"></canvas> --}}
                                    <div class=" py-5" id="progress_two"
                                        style="position: relative; margin: 4px; height: 160px; background: none; width: 320px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 280px; height: 140px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 280px; height: 280px; border-radius: 50%; box-sizing: border-box; border: 10px solid #ccc; border-bottom-color: #6b869b; border-right-color: #6b869b; transform: rotate(45deg);">
                                            </div>
                                        </div>
                                        <span
                                            style="font-size: 25px; position: absolute; top: 80%; left: 45%; transform: translate(-50%, -50%);"><span
                                                id="heading_two">0</span><span>%</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                        <div class="card-body row">
                            <div class="mb-2 col-md-4">
                                <p class="fs-4 bold-20">{{ __('messages.gross_fleet_utilization') }}</p>

                                <div class="py-5 text-center">
                                    {{-- <canvas id="gross_utilization" width="200" height="200"></canvas> --}}
                                    <div class=" py-5" id="progress_three"
                                        style="position: relative; margin: 4px; height: 160px; background: none; width: 320px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 280px; height: 140px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 280px; height: 280px; border-radius: 50%; box-sizing: border-box; border: 10px solid #ccc; border-bottom-color: #8db1cc; border-right-color: #8db1cc; transform: rotate(45deg);">
                                            </div>
                                        </div>
                                        <span
                                            style="font-size: 25px; position: absolute; top: 80%; left: 45%; transform: translate(-50%, -50%);"><span
                                                id="heading_three">0</span><span>%</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                        <div class="card-body row">
                            <div class="mb-2 col-md-4">
                                <p class="fs-4 bold-20">{{ __('messages.ignition_productivity') }}</p>

                                <div class="py-5 text-center">
                                    {{-- <canvas id="ignition_productivity" width="200" height="200"></canvas> --}}
                                    <div class=" py-5" id="progress_four"
                                        style="position: relative; margin: 4px; height: 160px; background: none; width: 320px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 280px; height: 140px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 280px; height: 280px; border-radius: 50%; box-sizing: border-box; border: 10px solid #ccc; border-bottom-color: #2d6e66; border-right-color: #2d6e66; transform: rotate(45deg);">
                                            </div>
                                        </div>
                                        <span
                                            style="font-size: 25px; position: absolute; top: 80%; left: 45%; transform: translate(-50%, -50%);"><span
                                                id="heading_four">0</span><span>%</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                        <div class="card-body row">
                            <div class="mb-2 col-md-4">
                                <p class="fs-4 bold-20">{{ __('messages.productivity_driving') }}</p>

                                <div class="py-5 text-center">
                                    {{-- <canvas id="driving_productivity" width="200" height="200"></canvas> --}}
                                    <div class=" py-5" id="progress_five"
                                        style="position: relative; margin: 4px; height: 160px; background: none; width: 320px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 280px; height: 140px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 280px; height: 280px; border-radius: 50%; box-sizing: border-box; border: 10px solid #ccc; border-bottom-color: #bea19c; border-right-color: #bea19c; transform: rotate(45deg);">
                                            </div>
                                        </div>
                                        <span
                                            style="font-size: 25px; position: absolute; top: 80%; left: 45%; transform: translate(-50%, -50%);"><span
                                                id="heading_five">0</span><span>%</span></span>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-md-100" dir="ltr" style="min-height: 400px;">
                        <div class="card-body row">
                            <div class="mb-2 col-md-4">
                                <p class="fs-4 bold-20">{{ __('messages.excessive_idling') }}</p>

                                <div class="py-5 text-center">
                                    {{-- <canvas id="idling" width="200" height="200"></canvas> --}}
                                    <div class=" py-5" id="progress_six"
                                        style="position: relative; margin: 4px; height: 160px; background: none; width: 320px; background: none; float: left; text-align: center;">
                                        <div class="barOverflow"
                                            style="position: relative; width: 280px; height: 140px; margin-bottom: -14px; overflow: hidden;">
                                            <div class="bar"
                                                style="position: absolute; top: 0; left: 0; width: 280px; height: 280px; border-radius: 50%; box-sizing: border-box; border: 10px solid #ccc; border-bottom-color: #8c6d73; border-right-color: #8c6d73; transform: rotate(45deg);">
                                            </div>
                                        </div>
                                        <span
                                            style="font-size: 25px; position: absolute; top: 80%; left: 45%; transform: translate(-50%, -50%);"><span
                                                id="heading_six">0</span><span>%</span></span>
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


{{-- </div>
            </div> --}}
</div>
</div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>

<script type="text/javascript">
    var months = [];



    $("#stats_main_menu").addClass("menu-item-active");
    $("#stats_sub_menu").attr('style', "");
    $("#stats_productivity_menu").addClass("menu-item-active");

    $("#search").on('click', function() {
        inactivity()
        grossUtilization()
    });
    utilization()

    function utilization() {


        $.ajax({
            url: "{{ url('admin/stats/productivity/utilization') }}" + "/" + $("#from").val() + "/" + $("#to")
                .val(),
            method: "GET",
            dataType: "json",
            success: function(data) {
                var percentage = 100 * data.fit / (data.fit + data.not)
                var value = data.fit.toFixed(0);
                var minValue = 0;
                var maxValue = data.fit + data.not
                var $container = $("#progress_one");
                var $bar = $container.find(".bar");
                var $val = $container.find("#heading_one");
                var perc = percentage
                $({
                    p: 0
                }).animate({
                    p: perc
                }, {
                    duration: 1500,
                    easing: "swing",
                    step: function(p) {
                        $bar.css({
                            transform: "rotate(" + (45 + p * 1.8) + "deg)",
                        });
                        $val.text(Math.round(p));
                    }
                });
            }

        });


    }

    ignitionProductivity()
    function ignitionProductivity() {


        $.ajax({
            url: "{{ url('admin/stats/productivity/utilization') }}" + "/" + $("#from").val() + "/" + $("#to")
                .val(),
            method: "GET",
            dataType: "json",
            success: function(data) {
                var percentage = 100 * data.fit / (data.fit + data.not)
                var value = data.fit.toFixed(0);
                var minValue = 0;
                var maxValue = data.fit + data.not
                var $container = $("#progress_four");
                var $bar = $container.find(".bar");
                var $val = $container.find("#heading_four");
                var perc = percentage
                $({
                    p: 0
                }).animate({
                    p: perc
                }, {
                    duration: 1500,
                    easing: "swing",
                    step: function(p) {
                        $bar.css({
                            transform: "rotate(" + (45 + p * 1.8) + "deg)",
                        });
                        $val.text(Math.round(p));
                    }
                });
            }

        });


    }

    inactivity()

    function inactivity() {


        $.ajax({
            url: "{{ url('admin/stats/productivity/inactivity') }}" + "/" + $("#from").val() + "/" + $("#to")
                .val(),
            method: "GET",
            dataType: "json",
            success: function(data) {
                if (data.total != 0) {
                    var percentage = 100 * data.inactive / (data.total)
                    var value = data.inactive.toFixed(0);
                    var minValue = 0;
                    var maxValue = data.total
                    var $container = $("#progress_two");
                    var $bar = $container.find(".bar");
                    var $val = $container.find("#heading_two");
                    var perc = percentage
                    $({
                        p: 0
                    }).animate({
                        p: perc
                    }, {
                        duration: 1500,
                        easing: "swing",
                        step: function(p) {
                            $bar.css({
                                transform: "rotate(" + (45 + p * 1.8) + "deg)",
                            });
                            $val.text(Math.round(p));
                        }
                    });
                }
            }

        });
    }
    grossUtilization()

    function grossUtilization() {


        $.ajax({
            url: "{{ url('admin/stats/productivity/gross/utilization') }}" + "/" + $("#from").val() + "/" + $(
                "#to").val(),
            method: "GET",
            dataType: "json",
            success: function(data) {
                if (data.total != 0) {
                    var percentage = 100 * data.engineHours / (data.total)
                    var value = data.engineHours.toFixed(0);
                    var minValue = 0;
                    var maxValue = data.total
                    var $container = $("#progress_three");
                    var $bar = $container.find(".bar");
                    var $val = $container.find("#heading_three");
                    var perc = percentage
                    $({
                        p: 0
                    }).animate({
                        p: perc
                    }, {
                        duration: 1500,
                        easing: "swing",
                        step: function(p) {
                            $bar.css({
                                transform: "rotate(" + (45 + p * 1.8) + "deg)",
                            });
                            $val.text(Math.round(p));
                        }
                    });
                }
            }

        });
    }

    // test()
    function test() {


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
                var progressData = [{
                        containerId: "progress_one",
                        headingId: "heading_one"
                    },
                    {
                        containerId: "progress_two",
                        headingId: "heading_two"
                    },
                    {
                        containerId: "progress_three",
                        headingId: "heading_three"
                    },
                    {
                        containerId: "progress_four",
                        headingId: "heading_four"
                    },
                    {
                        containerId: "progress_five",
                        headingId: "heading_five"
                    },
                    {
                        containerId: "progress_six",
                        headingId: "heading_six"
                    }
                ];

                $.each(progressData, function(index, data) {
                    var $container = $("#" + data.containerId);
                    var $bar = $container.find(".bar");
                    var $val = $container.find("#" + data.headingId);
                    // var perc = parseInt($val.text(), 10);
                    var perc = percentage

                    console.log();
                    $({
                        p: 0
                    }).animate({
                        p: perc
                    }, {
                        duration: 1500,
                        easing: "swing",
                        step: function(p) {
                            $bar.css({
                                transform: "rotate(" + (45 + p * 1.8) + "deg)",
                            });
                            $val.text(Math.round(p));
                        }
                    });
                });
            }

        });


    }
</script>


@include('admin.includes.footer')

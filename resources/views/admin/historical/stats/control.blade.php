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
<div class="row mb-2">
    <div class="col-md-2">
    </div>
    <div class="col-md-8">
        <div class="card py-2 px-5">
            <div class="row">
                <label class="col-md-1" style="  font-weight: bold;  margin-top: 10px;"
                    for="">{{ __('messages.from') }}:</label>
                <input class="col-md-4 form-control " id="from" type="date" value="{{ date('Y-m-d') }}">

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
                        {{-- <div class="h-md-100" dir="ltr" style="min-height: 400px;"> --}}

                            <div class="row">
                                <div class="col-md-4" style=" display: flex;">
                                    {{-- <h3>Operators</h3> --}}
                                    <div style=" flex-grow: 1;display: flex;">
                                        <div class="card p-2" style=" flex-grow: 1;height: 100%;">
                                            <div class="row">
                                                <div class="mb-2 col-md-12">
                                                    <h4 class="fs-4 bold-20"> {{ __('messages.fleet_utilization') }}
                                                    </h4>
                                                    <div id="statusChart" height="300" width="300"></div>
                                                    <div id="total-fleet-status"></div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>


                                <div class="col-md-4" style=" display: flex;">
                                    {{-- <h3>Operators</h3> --}}
                                    <div style=" flex-grow: 1;display: flex;">
                                        <div class="card p-2" style=" flex-grow: 1;height: 100%;">
                                            <div class="row">
                                                <div class="mb-2 col-md-8">
                                                    <h4 class="fs-4 bold-20"> {{ __('messages.operators_working') }}
                                                    </h4>
                                                    <div id="operatorChart" height="300" width="300"></div>
                                                    <div id="total-fleet-operator"></div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>


                                <!-- <div class=" col-md-3">
                        <div class="row">
                            <div class="card p-2  col-md-12">
                                <h4>{{ __('messages.distribution_by_engine') }}</h4>
                                <div class=" row">

                                    <div class="mb-2 col-md-12">
                                        <canvas id="ignitionOnChart" height="180" width="210"></canvas>

                                    </div>
                                </div>
                            </div>
                            <div class="card p-2 mt-3 col-md-12">
                                <h4>{{ __('messages.distribution_by_availability') }}</h4>
                                <div class=" row">
                                    <div class=" col-md-12">
                                        {{-- <p style="font-weight:bold"> Off</p> --}}
                                        <canvas id="ignitionOffChart" height="180" width="210"></canvas>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->

                                <div class=" col-md-4 text-center" style="display: flex">
                                    <div class="card p-2">
                                        <div class=" row">

                                            <div class="col-md-12">
                                                <h4>{{ __('messages.working_hours') }}</h4>
                                                <h2 class="p-5 text-primary"
                                                    style="color: #6b869b;font-size: 40px;font-weight: 700;"
                                                    id="working_hours">
                                                    0 Hrs
                                                </h2>
                                            </div>

                                            <div class="col-md-12">
                                                <h4>{{ __('messages.displacement_hours') }}</h4>
                                                <h2 class="p-5 text-primary"
                                                    style="color: #6b869b;font-size: 40px;font-weight: 700;"
                                                    id="displacement_hours">
                                                    0 Hrs
                                                </h2>
                                            </div>

                                            <div class="col-md-12">
                                                <h4>{{ __('messages.traveling_hours') }}</h4>
                                                <h2 class="p-5 text-primary"
                                                    style="color: #6b869b;font-size: 40px;font-weight: 700;"
                                                    id="traveling_hours">
                                                    0 Hrs
                                                </h2>
                                            </div>

                                            <div class="mb-2 col-md-12">
                                                <h4>{{ __('messages.idling_operators') }}</h4>
                                                <div class="mb-2 col-md-12">
                                                    <table class="table">
                                                        <tbody id="operatorsIdling"></tbody>
                                                    </table>

                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>

                                <div class="col-md-3" style="font-size: smaller">
                                    <div class="card p-5" style="margin-top: 50px;">
                                        <div class="row">
                                            <div class="mb-2 col-md-8">
                                                <div class="col-md-12 mb-10">
                                                    <!--begin::Engage widget 1-->
                                                    <div class="card  h-md-100 " dir="ltr"
                                                        style="background: #8db1cc; border: 0.5px solid #8db1cc; min-height: 220px;box-shadow: 0px 2px 10px rgba(80, 80, 80, 0.25); border-radius: 20px;">
                                                        <!--begin::Body-->
                                                        <div class="card-body p-5 d-flex flex-column ">
                                                            <!--begin::Heading-->
                                                            <div class="mb-2 card-ins">
                                                                <span style="font-weight: bold;font-size: 17px;">
                                                                    {{ __('messages.excessive_acceleration') }}</span>

                                                                <div
                                                                    class="row d-flex justify-content-around align-items-center mt-5">
                                                                    <svg class="col-5 p-0" width="74" height="50"
                                                                        viewBox="0 0 74 68" fill="none"
                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M12.9963 32.044C13.0169 28.5622 13.0402 25.0868 13.0629 21.6119C13.1014 15.9335 13.1393 10.255 13.1682 4.55028C13.1717 4.01816 13.1445 3.54007 13.1226 3.16179C13.0746 2.3065 13.0458 1.80803 13.4126 1.26527C13.9679 0.445001 14.662 0.448256 16.3308 0.456082L40.9099 0.571349C41.5246 0.574231 41.3867 0.574121 41.4286 0.574318C42.406 0.567636 42.8614 0.565481 43.3735 1.06569C43.8092 1.49151 43.8594 1.89513 43.954 2.65194C43.9788 2.85268 44.0103 3.10173 44.0808 3.52369L50.0369 39.0598L47.6684 39.4521L41.7128 3.91651C41.6574 3.58796 41.6125 3.22995 41.5773 2.94066C41.5758 2.93153 41.5758 2.92348 41.5758 2.91597C41.551 2.94643 41.5096 2.96823 41.4367 2.96843C41.0837 2.96999 41.1175 2.97498 40.8986 2.97395L16.3196 2.85868C15.5509 2.85508 15.5639 2.36216 15.397 2.6076C15.3079 2.74022 15.4986 2.68049 15.5184 3.03195C15.5391 3.41076 15.5664 3.88938 15.5633 4.56151C15.5333 10.2663 15.4959 15.9447 15.458 21.6231C15.4353 25.098 15.4115 28.5734 15.3903 32.0552L12.9963 32.044ZM41.6934 2.77598C41.5754 2.6601 41.6211 2.7574 41.6035 2.85119C41.6681 2.80644 41.8136 2.89295 41.6934 2.77598Z"
                                                                            fill="white" />
                                                                        <mask id="mask0_1_414"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="54" y="0"
                                                                            width="20" height="52">
                                                                            <path
                                                                                d="M55.0418 0.940506L73.0788 1.02509L72.8424 51.4351L54.8054 51.3505L55.0418 0.940506Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask0_1_414)">
                                                                            <path
                                                                                d="M57.4486 0.950832L57.2218 49.3072L72.8519 49.3805L72.8424 51.407L54.8086 51.3224L55.0449 0.93956L57.4486 0.950832Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <path
                                                                            d="M50.6501 52.7986L50.7079 40.4664L26.2673 40.3518L26.2839 36.8023C26.2884 35.8432 25.8988 34.9676 25.2677 34.3311C24.6356 33.6941 23.7647 33.2957 22.805 33.2912L6.41648 33.2144C5.45629 33.2099 4.58063 33.6 3.94361 34.2311C3.3066 34.8616 2.90877 35.7336 2.90427 36.6927L2.81149 56.4778C2.80759 57.3093 3.14574 58.0677 3.69245 58.6196C4.23916 59.1715 4.99391 59.5156 5.82535 59.5195L7.48341 59.5273L7.47214 61.9299L5.81408 61.9221C4.3191 61.9151 2.96322 61.2983 1.98512 60.3105C1.00488 59.3221 0.400807 57.961 0.407816 56.4665L0.5006 36.6814C0.508213 35.0582 1.17867 33.5873 2.25222 32.5232C3.32577 31.4602 4.80402 30.8036 6.42775 30.8112L22.8163 30.8881C24.4395 30.8957 25.9104 31.5661 26.975 32.6402C28.0386 33.7132 28.6963 35.191 28.6886 36.8136L28.6833 37.9599L53.1228 38.0746L53.0537 52.8099L50.6501 52.7986ZM17.6865 59.5752L17.6753 61.9778L33.0591 62.0499L33.0704 59.6473L17.6865 59.5752Z"
                                                                            fill="white" />
                                                                        <mask id="mask1_1_414"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="30" y="44"
                                                                            width="24" height="24">
                                                                            <path
                                                                                d="M30.5341 44.0961L53.6042 44.2043L53.4962 67.246L30.4261 67.1378L30.5341 44.0961Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask1_1_414)">
                                                                            <path
                                                                                d="M42.0194 46.6178C39.5095 46.606 37.2325 47.6124 35.5806 49.2488C33.9277 50.8846 32.9 53.1516 32.8883 55.6604C32.8765 58.1692 33.8829 60.4457 35.5204 62.097C37.1568 63.7488 39.4243 64.7765 41.9341 64.7883C44.4435 64.8 46.721 63.7937 48.3729 62.1573C50.0252 60.5214 51.0535 58.2544 51.0652 55.7456C51.077 53.2368 50.0701 50.9603 48.4331 49.3091C46.7967 47.6572 44.5287 46.6295 42.0194 46.6178ZM33.8882 47.5409C35.9781 45.4721 38.8572 44.1997 42.0306 44.2146C45.2035 44.2295 48.0711 45.5288 50.1415 47.6171C52.2109 49.7066 53.4838 52.5851 53.4689 55.7569C53.454 58.9298 52.1542 61.7952 50.0653 63.8651C47.9754 65.934 45.0958 67.2063 41.9229 67.1914C38.7494 67.1765 35.8824 65.8773 33.812 63.7889C31.7426 61.6995 30.4697 58.8215 30.4846 55.6491C30.4995 52.4773 31.7993 49.6108 33.8882 47.5409Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <path
                                                                            d="M41.9822 54.4628C41.64 54.4611 41.3287 54.5992 41.1034 54.8223C40.8782 55.045 40.7373 55.3549 40.7356 55.6971C40.734 56.0404 40.8721 56.3506 41.0952 56.5753C41.3184 56.8006 41.6283 56.9415 41.9706 56.9431C42.3128 56.9447 42.624 56.8067 42.8493 56.5836C43.0746 56.3609 43.215 56.0521 43.2166 55.7088C43.2182 55.3665 43.0807 55.0553 42.8575 54.8306C42.6344 54.6053 42.3244 54.4644 41.9822 54.4628ZM39.4115 53.115C40.0744 52.4594 40.9877 52.0554 41.9935 52.0602C42.9992 52.0649 43.9087 52.4774 44.5649 53.1392C45.221 53.8015 45.6255 54.7148 45.6208 55.72C45.6161 56.7258 45.203 57.6347 44.5407 58.2909C43.8783 58.947 42.9651 59.351 41.9593 59.3463C40.9524 59.3415 40.0441 58.9291 39.3874 58.2667C38.7312 57.6044 38.3273 56.6916 38.332 55.6859C38.3367 54.6806 38.7492 53.7712 39.4115 53.115Z"
                                                                            fill="white" />
                                                                        <mask id="mask2_1_414"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="6" y="54"
                                                                            width="13" height="14">
                                                                            <path
                                                                                d="M6.2594 54.419L18.9483 54.4785L18.8892 67.0837L6.20029 67.0242L6.2594 54.419Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask2_1_414)">
                                                                            <path
                                                                                d="M12.5977 56.8534C11.5206 56.8483 10.5439 57.2804 9.83468 57.9825C9.12545 58.684 8.68477 59.6572 8.67972 60.7338C8.67467 61.8103 9.10621 62.7865 9.80882 63.4957C10.5114 64.2044 11.4841 64.6451 12.5612 64.6502C13.6378 64.6552 14.6155 64.2237 15.3237 63.5216C16.0329 62.819 16.4736 61.8469 16.4787 60.7703C16.4837 59.6937 16.0522 58.7165 15.3496 58.0083C14.648 57.2996 13.6743 56.8584 12.5977 56.8534ZM8.14329 56.2751C9.28905 55.1401 10.8683 54.4421 12.609 54.4502C14.3491 54.4584 15.9224 55.1712 17.0574 56.3169C18.193 57.4627 18.8916 59.042 18.8834 60.7816C18.8752 62.5212 18.1619 64.0939 17.0156 65.2284C15.8699 66.3629 14.29 67.0615 12.5499 67.0533C10.8092 67.0451 9.23657 66.3318 8.10149 65.1866C6.96535 64.0414 6.26789 62.4621 6.27605 60.7225C6.28421 58.9829 6.99645 57.4102 8.14329 56.2751Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                                            d="M12.5864 59.1839C11.719 59.1798 11.013 59.8792 11.009 60.7461C11.0049 61.6129 11.7043 62.3189 12.5717 62.323C13.4385 62.3271 14.1445 61.6277 14.1486 60.7608C14.1527 59.894 13.4533 59.188 12.5864 59.1839Z"
                                                                            fill="white" />
                                                                        <path
                                                                            d="M29.1458 20.9976C29.1596 21.0181 33.8919 27.4458 33.1181 33.7832L41.1681 33.821L41.1568 36.2236L30.096 36.1717L30.508 34.662C32.0554 28.9971 27.2187 22.4252 27.2037 22.4063L29.1458 20.9976Z"
                                                                            fill="white" />
                                                                    </svg>
                                                                    <div class="col-7 text-end">
                                                                        {{-- <span class="greater-90">&#62;90 C</span>
                                                                        --}}
                                                                        <span class="spa-num" style="font-size: 25px;"
                                                                            id="acceleration">0</span>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <span
                                                                style="color:white;background: transparent; border-radius: 8px; display: inline-block;    margin-left: 40px;  padding: 0.25rem;">
                                                                {{ __('messages.number_of_events') }}</span>
                                                            <!--end::Heading-->

                                                        </div>
                                                        <!--end::Body-->
                                                    </div>
                                                    <!--end::Engage widget 1-->
                                                </div>
                                            </div>
                                            <div class="text-center mb-2 col-md-4">
                                                <h6 style="width: 80px;">Operators</h6>
                                                <h2 class="p-2" style="color: red;" id="harshAcceleration_operators"> 0
                                                </h2>
                                                <span data-toggle="modal" data-target="#eventsLocationModal"
                                                    onclick="accelerationLocations()"
                                                    class="p-2 btn btn-warning">{{ __('messages.location') }}</span>

                                                <span onclick="showHeatMap()"
                                                    class="p-1 btn btn-danger mt-3">{{ __('messages.heat_map') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" style="font-size: smaller">
                                    <div class="card p-5" style="margin-top: 50px;">
                                        <div class="row">
                                            <div class="mb-2 col-md-8">

                                                <div class="col-md-12 mb-10">
                                                    <!--begin::Engage widget 1-->
                                                    <div class="card  h-md-100" dir="ltr"
                                                        style="background: #d7d295; border: 0.5px solid #d7d295; min-height: 220px;box-shadow: 0px 2px 10px rgba(80, 80, 80, 0.25); border-radius: 20px;">
                                                        <!--begin::Body-->
                                                        <div class="card-body p-5 d-flex flex-column flex-center">
                                                            <!--begin::Heading-->
                                                            <div class="mb-5">
                                                                <p style="font-weight: bold;font-size: 17px;">
                                                                    {{ __('messages.hard_braking') }}
                                                                </p>

                                                                <div
                                                                    class="row d-flex justify-content-around align-items-center">
                                                                    <svg class="col-5 p-0" width="90" height="105"
                                                                        viewBox="0 0 90 99" fill="none"
                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M22.6728 33.9129C23.7518 30.6023 24.8313 27.2988 25.9101 23.9955C27.6743 18.598 29.4379 13.2002 31.201 7.77467C31.3663 7.26886 31.4858 6.80515 31.5801 6.43815C31.7945 5.6088 31.9188 5.1252 32.4333 4.71976C33.2118 4.1073 33.872 4.32158 35.4593 4.83673L58.8382 12.4243C59.4229 12.614 59.2916 12.572 59.3314 12.5849C60.2645 12.8759 60.699 13.0124 61.0347 13.6447C61.3202 14.1829 61.2452 14.5826 61.1051 15.3323C61.0676 15.5311 61.0219 15.778 60.9606 16.2013L55.8232 51.865L53.4476 51.5181L58.5854 15.8551C58.6326 15.5253 58.6987 15.1706 58.7532 14.8843C58.7545 14.8751 58.757 14.8675 58.7593 14.8604C58.7264 14.8818 58.6803 14.89 58.6108 14.868C58.2741 14.7621 58.3047 14.7771 58.0965 14.7095L34.7177 7.12201C33.9865 6.88472 34.1489 6.41914 33.9152 6.60217C33.79 6.70138 33.9898 6.70251 33.9018 7.04333C33.8063 7.4105 33.6866 7.87472 33.4792 8.51403C31.715 13.9393 29.9519 19.3372 28.1882 24.7349C27.1094 28.0381 26.0294 31.3415 24.95 34.6519L22.6728 33.9129ZM58.9139 14.7628C58.8368 14.6165 58.8507 14.7231 58.8054 14.8071C58.8805 14.7841 58.9928 14.9107 58.9139 14.7628Z"
                                                                            fill="white" />
                                                                        <mask id="mask0_1_359"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="56" y="17"
                                                                            width="34" height="54">
                                                                            <path
                                                                                d="M72.188 17.0753L89.3442 22.6433L73.7827 70.5918L56.6265 65.0238L72.188 17.0753Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask0_1_359)">
                                                                            <path
                                                                                d="M74.4775 17.8174L59.55 63.8125L74.4168 68.6375L73.7913 70.565L56.6381 64.998L72.1912 17.0753L74.4775 17.8174Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <path
                                                                            d="M52.2275 65.1391L56.0345 53.4091L32.7872 45.8643L33.8829 42.4882C34.179 41.5759 34.0743 40.6232 33.6667 39.8249C33.2584 39.0257 32.5499 38.3813 31.6372 38.0851L16.0489 33.026C15.1356 32.7295 14.1827 32.8348 13.3839 33.2422C12.5852 33.649 11.941 34.3586 11.6449 35.2709L5.53727 54.0899C5.28061 54.8808 5.37197 55.7062 5.72487 56.3982C6.07777 57.0902 6.69204 57.6477 7.48288 57.9044L9.05998 58.4162L8.3183 60.7015L6.7412 60.1897C5.31921 59.7282 4.21526 58.7281 3.58406 57.4895C2.95099 56.2497 2.78963 54.7694 3.25097 53.3479L9.35861 34.5289C9.85969 32.985 10.9459 31.7877 12.2923 31.1007C13.6383 30.4147 15.2463 30.2389 16.7907 30.7402L32.379 35.7993C33.9229 36.3004 35.1202 37.3865 35.8076 38.7336C36.4942 40.0793 36.6712 41.6871 36.1703 43.2305L35.8164 44.3208L59.0626 51.8653L54.5139 65.8811L52.2275 65.1391ZM18.7649 61.5659L18.0232 63.8512L32.6559 68.6002L33.3976 66.3149L18.7649 61.5659Z"
                                                                            fill="white" />
                                                                        <mask id="mask1_1_359"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="28" y="50"
                                                                            width="30" height="30">
                                                                            <path
                                                                                d="M35.7127 50.7292L57.6563 57.851L50.5434 79.7676L28.5998 72.6458L35.7127 50.7292Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask1_1_359)">
                                                                            <path
                                                                                d="M45.8863 56.6255C43.499 55.8507 41.0238 56.1167 38.9524 57.173C36.8802 58.2284 35.2115 60.0752 34.437 62.4616C33.6626 64.8479 33.9287 67.3226 34.9862 69.3938C36.0425 71.4652 37.8898 73.134 40.2771 73.9088C42.6639 74.6834 45.1397 74.4176 47.2111 73.3613C49.2828 72.3057 50.952 70.4591 51.7264 68.0728C52.5009 65.6864 52.2343 63.2115 51.1773 61.1405C50.121 59.0691 48.2732 57.4002 45.8863 56.6255ZM37.8597 55.0311C40.48 53.6962 43.6097 53.3601 46.6282 54.3397C49.6462 55.3192 51.9825 57.4293 53.3195 60.0485C54.6551 62.6685 54.9919 65.7978 54.0127 68.8148C53.0333 71.8327 50.9233 74.1669 48.3037 75.5032C45.6834 76.8381 42.5532 77.174 39.5353 76.1946C36.5168 75.2149 34.181 73.105 32.844 70.4858C31.5084 67.8658 31.1714 64.737 32.1507 61.7195C33.1299 58.7026 35.2401 56.3674 37.8597 55.0311Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <path
                                                                            d="M43.4643 64.0873C43.1387 63.9817 42.8003 64.0185 42.5178 64.1625C42.2354 64.3061 42.0069 64.5584 41.9013 64.884C41.7953 65.2105 41.8324 65.548 41.9766 65.8299C42.1207 66.1124 42.373 66.341 42.6986 66.4466C43.0241 66.5523 43.3626 66.5155 43.645 66.3714C43.9274 66.2279 44.1551 65.9764 44.261 65.6498C44.3667 65.3243 44.3304 64.986 44.1862 64.704C44.0421 64.4215 43.7898 64.193 43.4643 64.0873ZM41.4255 62.0214C42.2564 61.5985 43.2493 61.4916 44.2059 61.8021C45.1626 62.1125 45.9035 62.7822 46.3272 63.6122C46.7507 64.4428 46.8582 65.4358 46.5479 66.392C46.2374 67.3487 45.5674 68.0888 44.7368 68.5124C43.9063 68.9359 42.9134 69.0429 41.9567 68.7324C40.999 68.4216 40.2592 67.7523 39.8351 66.9216C39.4116 66.091 39.3045 65.0986 39.615 64.142C39.9253 63.1858 40.5949 62.4449 41.4255 62.0214Z"
                                                                            fill="white" />
                                                                        <mask id="mask2_1_359"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="5" y="53"
                                                                            width="17" height="17">
                                                                            <path
                                                                                d="M9.44812 53.1777L21.5174 57.0947L17.6262 69.0844L5.5569 65.1674L9.44812 53.1777Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask2_1_359)">
                                                                            <path
                                                                                d="M14.7454 57.425C13.7209 57.0925 12.659 57.2069 11.7698 57.6599C10.8808 58.1125 10.1649 58.9054 9.83256 59.9294C9.50022 60.9534 9.61432 62.0146 10.0679 62.904C10.5216 63.7929 11.314 64.5085 12.3385 64.8411C13.3625 65.1734 14.4253 65.0598 15.3134 64.6064C16.2028 64.1529 16.9183 63.361 17.2507 62.337C17.583 61.3129 17.4693 60.2507 17.0154 59.3624C16.5627 58.4738 15.7694 57.7573 14.7454 57.425ZM10.678 55.519C12.1148 54.7863 13.8316 54.6018 15.4872 55.1392C17.1424 55.6764 18.4242 56.834 19.1569 58.2708C19.8901 59.7077 20.075 61.4246 19.538 63.0793C19.001 64.7339 17.843 66.0151 16.4059 66.7471C14.9693 67.4792 13.2518 67.664 11.5967 67.1269C9.94101 66.5895 8.6599 65.4316 7.92704 63.9953C7.19317 62.5587 7.00924 60.8421 7.54625 59.1874C8.08327 57.5328 9.2402 56.2513 10.678 55.519Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                                            d="M14.0256 59.6416C13.2006 59.3738 12.3152 59.8253 12.0476 60.6498C11.78 61.4743 12.2315 62.3596 13.0565 62.6274C13.8811 62.895 14.7664 62.4435 15.034 61.619C15.3016 60.7945 14.8501 59.9092 14.0256 59.6416Z"
                                                                            fill="white" />
                                                                        <path
                                                                            d="M41.4175 28.3033C41.4244 28.327 43.9769 35.8897 41.3118 41.6913L48.9687 44.1764L48.227 46.4616L37.7062 43.0472L38.558 41.7344C41.7555 36.8087 39.1474 29.0769 39.1389 29.0544L41.4175 28.3033Z"
                                                                            fill="white" />
                                                                        <mask id="mask3_1_359"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="13" y="65"
                                                                            width="22" height="25">
                                                                            <path
                                                                                d="M23.6032 65.5175L34.1082 71.2595L24.2983 89.2066L13.7933 83.4646L23.6032 65.5175Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask3_1_359)">
                                                                            <path
                                                                                d="M35.6942 74.1134L26.6109 73.7243L28.9967 75.281L22.351 75.3769L24.1696 76.5987L15.6791 77.7253L27.0611 77.6015L24.8114 76.0344L31.6825 75.997L29.4373 74.5541L35.6942 74.1134Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <mask id="mask4_1_359"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="22" y="73"
                                                                            width="15" height="22">
                                                                            <path
                                                                                d="M22.9886 74.2923L34.9383 73.5634L36.1836 93.9786L24.2339 94.7075L22.9886 74.2923Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask4_1_359)">
                                                                            <path
                                                                                d="M37.8001 75.1357L29.9027 79.6401L32.7511 79.6884L27.1755 83.3061L29.3654 83.3728L22.7765 88.8449L32.3471 82.6831L29.6085 82.5535L35.406 78.8653L32.7372 78.8385L37.8001 75.1357Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <mask id="mask5_1_359"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="27" y="76"
                                                                            width="24" height="23">
                                                                            <path
                                                                                d="M27.2726 84.762L35.6065 76.1672L50.2902 90.4052L41.9563 99L27.2726 84.762Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask5_1_359)">
                                                                            <path
                                                                                d="M38.78 75.3989L35.9843 84.0501L38.1206 82.1653L36.4419 88.5963L38.1042 87.1691L36.9273 95.6527L39.8413 84.6494L37.7313 86.4001L39.5264 79.7675L37.5374 81.547L38.78 75.3989Z"
                                                                                fill="white" />
                                                                        </g>
                                                                    </svg>

                                                                    <div class="col-7 text-end">
                                                                        {{-- <span class="greater-90">&#62;90 C</span>
                                                                        --}}
                                                                        <span class="spa-num" style="font-size: 25px;"
                                                                            id="braking">0</span>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <span
                                                                style="color:white;background: transparent; border-radius: 8px; display: inline-block;  padding: 0.25rem;    margin-left: 40px;    margin-top: -35px;">
                                                                {{ __('messages.number_of_events') }}</span>
                                                            <!--end::Heading-->

                                                        </div>
                                                        <!--end::Body-->
                                                    </div>
                                                    <!--end::Engage widget 1-->
                                                </div>
                                            </div>
                                            <div class="text-center  mb-2 col-md-4">
                                                <h6 style="width: 80px;">Operators</h6>
                                                <h2 class="p-2" style="color: red;" id="hardBreaking_operators"> 0</h2>
                                                <span data-toggle="modal" data-target="#eventsLocationModal"
                                                    onclick="brakingLocations()"
                                                    class="p-2 btn btn-warning">{{ __('messages.location') }}</span>

                                                <span onclick="showHeatMap()"
                                                    class="p-1 btn btn-danger mt-3">{{ __('messages.heat_map') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" style="font-size: smaller">
                                    <div class="card p-5" style="margin-top: 50px;">
                                        <div class="row">
                                            <div class="mb-2 col-md-8">
                                                <div class="col-md-12 mb-10">
                                                    <!--begin::Engage widget 1-->
                                                    <div class="card  h-md-100" dir="ltr"
                                                        style="background: #bea19c; border: 0.5px solid #bea19c; min-height: 220px;box-shadow: 0px 2px 10px rgba(80, 80, 80, 0.25); border-radius: 20px;">
                                                        <!--begin::Body-->
                                                        <div class="card-body p-5 d-flex flex-column flex-center">
                                                            <!--begin::Heading-->
                                                            <div class="mb-2 card-ins">
                                                                <p style="font-weight: bold;font-size: 17px;">
                                                                    {{ __('messages.impact') }}
                                                                </p>

                                                                <div
                                                                    class="row d-flex justify-content-around align-items-center">

                                                                    <svg class="col-5 p-0" width="112" height="109"
                                                                        viewBox="20 0 82 140" fill="none"
                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M31.9155 52.6175C31.9361 49.1356 31.9594 45.6602 31.9821 42.1854C32.0205 36.507 32.0584 30.8285 32.0873 25.1238C32.0909 24.5916 32.0636 24.1136 32.0418 23.7353C31.9938 22.88 31.965 22.3815 32.3318 21.8388C32.8871 21.0185 33.5812 21.0217 35.25 21.0296L59.829 21.1448C60.4438 21.1477 60.3059 21.1476 60.3477 21.1478C61.3251 21.1411 61.7806 21.139 62.2927 21.6392C62.7284 22.065 62.7785 22.4686 62.8731 23.2254C62.898 23.4262 62.9295 23.6752 62.9999 24.0972L68.9561 59.6333L66.5875 60.0256L60.6319 24.49C60.5766 24.1614 60.5316 23.8034 60.4965 23.5141C60.4949 23.505 60.495 23.497 60.495 23.4895C60.4702 23.5199 60.4288 23.5417 60.3558 23.5419C60.0028 23.5435 60.0366 23.5485 59.8178 23.5474L35.2387 23.4322C34.47 23.4286 34.4831 22.9356 34.3162 23.1811C34.227 23.3137 34.4177 23.254 34.4376 23.6054C34.4583 23.9842 34.4856 24.4629 34.4824 25.135C34.4524 30.8397 34.4151 36.5182 34.3772 42.1966C34.3545 45.6715 34.3306 49.1469 34.3095 52.6287L31.9155 52.6175ZM60.6126 23.3495C60.4946 23.2336 60.5403 23.3309 60.5227 23.4247C60.5872 23.3799 60.7327 23.4664 60.6126 23.3495Z"
                                                                            fill="white" />
                                                                        <mask id="mask0_1_455"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="73" y="21"
                                                                            width="19" height="52">
                                                                            <path
                                                                                d="M73.961 21.514L91.9979 21.5986L91.7615 72.0085L73.7246 71.924L73.961 21.514Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask0_1_455)">
                                                                            <path
                                                                                d="M76.3678 21.5243L76.141 69.8807L91.7711 69.954L91.7616 71.9804L73.7278 71.8959L73.9641 21.513L76.3678 21.5243Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <path
                                                                            d="M69.5693 73.3721L69.6271 61.0399L45.1864 60.9253L45.2031 57.3758C45.2076 56.4167 44.818 55.5411 44.1869 54.9046C43.5547 54.2676 42.6838 53.8692 41.7242 53.8647L25.3357 53.7878C24.3755 53.7833 23.4998 54.1735 22.8628 54.8046C22.2258 55.4351 21.828 56.3071 21.8235 57.2662L21.7307 77.0513C21.7268 77.8827 22.0649 78.6412 22.6116 79.1931C23.1584 79.745 23.9131 80.0891 24.7445 80.093L26.4026 80.1008L26.3913 82.5034L24.7333 82.4956C23.2383 82.4886 21.8824 81.8718 20.9043 80.8839C19.9241 79.8955 19.32 78.5345 19.327 77.04L19.4198 57.2549C19.4274 55.6317 20.0979 54.1608 21.1714 53.0967C22.245 52.0337 23.7232 51.3771 25.3469 51.3847L41.7355 51.4616C43.3587 51.4692 44.8296 52.1396 45.8942 53.2137C46.9577 54.2867 47.6154 55.7645 47.6078 57.3871L47.6025 58.5334L72.042 58.648L71.9729 73.3833L69.5693 73.3721ZM36.6057 80.1486L36.5945 82.5512L51.9783 82.6234L51.9896 80.2208L36.6057 80.1486Z"
                                                                            fill="white" />
                                                                        <mask id="mask1_1_455"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="49" y="64"
                                                                            width="24" height="24">
                                                                            <path
                                                                                d="M49.4533 64.6696L72.5234 64.7778L72.4154 87.8195L49.3453 87.7113L49.4533 64.6696Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask1_1_455)">
                                                                            <path
                                                                                d="M60.9385 67.1913C58.4286 67.1795 56.1516 68.1859 54.4998 69.8223C52.8469 71.4581 51.8192 73.7251 51.8074 76.2339C51.7957 78.7427 52.8021 81.0192 54.4395 82.6705C56.0759 84.3223 58.3434 85.35 60.8533 85.3618C63.3626 85.3735 65.6402 84.3671 67.292 82.7307C68.9444 81.0949 69.9726 78.8279 69.9844 76.3191C69.9961 73.8103 68.9892 71.5338 67.3523 69.8825C65.7159 68.2307 63.4479 67.203 60.9385 67.1913ZM52.8073 68.1144C54.8973 66.0455 57.7764 64.7732 60.9498 64.7881C64.1227 64.803 66.9902 66.1023 69.0607 68.1906C71.1301 70.28 72.4029 73.1586 72.3881 76.3304C72.3732 79.5033 71.0734 82.3687 68.9845 84.4386C66.8945 86.5075 64.0149 87.7798 60.842 87.7649C57.6686 87.75 54.8016 86.4508 52.7311 84.3624C50.6617 82.273 49.3889 79.395 49.4038 76.2226C49.4186 73.0508 50.7184 70.1843 52.8073 68.1144Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <path
                                                                            d="M60.9014 75.0362C60.5591 75.0346 60.2479 75.1726 60.0226 75.3958C59.7974 75.6184 59.6564 75.9284 59.6548 76.2706C59.6532 76.6139 59.7912 76.9241 60.0144 77.1488C60.2376 77.3741 60.5475 77.515 60.8897 77.5166C61.232 77.5182 61.5432 77.3802 61.7685 77.157C61.9938 76.9344 62.1341 76.6255 62.1358 76.2822C62.1374 75.94 61.9999 75.6288 61.7767 75.404C61.5535 75.1788 61.2436 75.0378 60.9014 75.0362ZM58.3307 73.6885C58.9936 73.0329 59.9069 72.6289 60.9126 72.6336C61.9184 72.6384 62.8279 73.0508 63.484 73.7126C64.1402 74.375 64.5447 75.2883 64.54 76.2935C64.5352 77.2993 64.1222 78.2082 63.4599 78.8644C62.7975 79.5205 61.8843 79.9245 60.8785 79.9198C59.8716 79.915 58.9632 79.5026 58.3066 78.8402C57.6504 78.1779 57.2464 77.2651 57.2512 76.2593C57.2559 75.2541 57.6684 74.3446 58.3307 73.6885Z"
                                                                            fill="white" />
                                                                        <mask id="mask2_1_455"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="25" y="74"
                                                                            width="13" height="14">
                                                                            <path
                                                                                d="M25.1786 74.9925L37.8675 75.052L37.8084 87.6572L25.1195 87.5977L25.1786 74.9925Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask2_1_455)">
                                                                            <path
                                                                                d="M31.5169 77.4269C30.4398 77.4218 29.4631 77.8539 28.7539 78.556C28.0446 79.2575 27.604 80.2307 27.5989 81.3072C27.5939 82.3838 28.0254 83.36 28.728 84.0692C29.4306 84.7779 30.4032 85.2186 31.4804 85.2237C32.5569 85.2287 33.5347 84.7972 34.2429 84.0951C34.9521 83.3925 35.3928 82.4204 35.3978 81.3438C35.4029 80.2672 34.9714 79.29 34.2687 78.5818C33.5672 77.8731 32.5935 77.4319 31.5169 77.4269ZM27.0625 76.8486C28.2082 75.7136 29.7875 75.0156 31.5282 75.0237C33.2683 75.0319 34.8415 75.7447 35.9766 76.8904C37.1122 78.0362 37.8107 79.6155 37.8026 81.3551C37.7944 83.0947 37.0811 84.6674 35.9348 85.8019C34.7891 86.9364 33.2092 87.6349 31.4691 87.6268C29.7284 87.6186 28.1558 86.9053 27.0207 85.7601C25.8845 84.6149 25.1871 83.0356 25.1952 81.296C25.2034 79.5564 25.9156 77.9837 27.0625 76.8486Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                                            d="M31.5056 79.7574C30.6382 79.7533 29.9323 80.4527 29.9282 81.3196C29.9241 82.1864 30.6235 82.8924 31.4909 82.8965C32.3578 82.9006 33.0638 82.2011 33.0678 81.3343C33.0719 80.4675 32.3725 79.7615 31.5056 79.7574Z"
                                                                            fill="white" />
                                                                        <path
                                                                            d="M48.065 41.5711C48.0788 41.5916 52.8111 48.0192 52.0373 54.3567L60.0873 54.3945L60.076 56.7971L49.0152 56.7452L49.4272 55.2355C50.9746 49.5706 46.1379 42.9986 46.1229 42.9798L48.065 41.5711Z"
                                                                            fill="white" />
                                                                        <rect x="95" y="22" width="9" height="69"
                                                                            fill="white" />
                                                                        <mask id="path-13-inside-1_1_455" fill="white">
                                                                            <path
                                                                                d="M74.6258 36.8521L82.1719 42.8892V37.2422C82.1719 36.94 82.4168 36.6951 82.7187 36.6951C82.9114 36.6951 83.0811 36.7949 83.1781 36.9452L86.0431 41.2428L89.0132 35.3032L89.0108 35.3021C89.1458 35.0323 89.4744 34.9228 89.7445 35.0578C89.8947 35.1326 89.9948 35.2674 90.0316 35.4183L92.8556 45.3023L94.0562 40.5002L94.5859 40.6327L94.0554 40.5C94.1286 40.207 94.4256 40.0289 94.7186 40.102C94.9248 40.1536 95.0741 40.316 95.1191 40.5099L96.4814 44.5972L102.637 36.9025L103.063 37.2422L102.635 36.9006C102.824 36.6648 103.168 36.6266 103.404 36.8149C103.589 36.963 103.652 37.2058 103.581 37.4177L100.481 48.2655L104.586 46.8976L104.585 46.8952C104.871 46.7996 105.181 46.9545 105.277 47.241C105.332 47.4074 105.303 47.5818 105.213 47.717L102.126 52.3482L106.756 55.4354C107.008 55.603 107.076 55.9422 106.908 56.1937C106.824 56.3202 106.696 56.4004 106.558 56.4274L100.518 57.9371L105.225 65.7818L105.227 65.7807C105.382 66.0399 105.298 66.376 105.039 66.5314C104.821 66.6624 104.548 66.6231 104.374 66.4524L96.8281 60.4154V69.4527C96.8281 69.755 96.5834 69.9998 96.281 69.9998C96.0663 69.9998 95.8802 69.8755 95.7907 69.6953L91.4056 62.3866L90.0297 67.89L89.5 67.7575L90.0304 67.8902C89.9573 68.1832 89.6603 68.3613 89.3673 68.2882C89.1503 68.2338 88.9965 68.0569 88.9609 67.8494L87.4692 60.39L78.0198 69.8397C77.806 70.0532 77.4596 70.0532 77.2461 69.8397C77.0766 69.6702 77.0417 69.4163 77.1415 69.2124L80.217 61.5231H75.9377C75.6353 61.5231 75.3906 61.2784 75.3906 60.9765C75.3906 60.8241 75.4529 60.6865 75.553 60.5874L78.497 57.6434L72.2199 52.9356L72.5472 52.4998L72.219 52.9375C71.9771 52.756 71.9281 52.4134 72.1095 52.1717C72.1958 52.0566 72.3186 51.9853 72.4499 51.9617L80.2163 50.4086L73.755 37.4855L74.2423 37.2422L73.7531 37.4866C73.6181 37.2166 73.7276 36.888 73.9976 36.753C74.2123 36.6459 74.4638 36.6925 74.6258 36.8521Z" />
                                                                        </mask>
                                                                        <path
                                                                            d="M74.6258 36.8521L82.1719 42.8892V37.2422C82.1719 36.94 82.4168 36.6951 82.7187 36.6951C82.9114 36.6951 83.0811 36.7949 83.1781 36.9452L86.0431 41.2428L89.0132 35.3032L89.0108 35.3021C89.1458 35.0323 89.4744 34.9228 89.7445 35.0578C89.8947 35.1326 89.9948 35.2674 90.0316 35.4183L92.8556 45.3023L94.0562 40.5002L94.5859 40.6327L94.0554 40.5C94.1286 40.207 94.4256 40.0289 94.7186 40.102C94.9248 40.1536 95.0741 40.316 95.1191 40.5099L96.4814 44.5972L102.637 36.9025L103.063 37.2422L102.635 36.9006C102.824 36.6648 103.168 36.6266 103.404 36.8149C103.589 36.963 103.652 37.2058 103.581 37.4177L100.481 48.2655L104.586 46.8976L104.585 46.8952C104.871 46.7996 105.181 46.9545 105.277 47.241C105.332 47.4074 105.303 47.5818 105.213 47.717L102.126 52.3482L106.756 55.4354C107.008 55.603 107.076 55.9422 106.908 56.1937C106.824 56.3202 106.696 56.4004 106.558 56.4274L100.518 57.9371L105.225 65.7818L105.227 65.7807C105.382 66.0399 105.298 66.376 105.039 66.5314C104.821 66.6624 104.548 66.6231 104.374 66.4524L96.8281 60.4154V69.4527C96.8281 69.755 96.5834 69.9998 96.281 69.9998C96.0663 69.9998 95.8802 69.8755 95.7907 69.6953L91.4056 62.3866L90.0297 67.89L89.5 67.7575L90.0304 67.8902C89.9573 68.1832 89.6603 68.3613 89.3673 68.2882C89.1503 68.2338 88.9965 68.0569 88.9609 67.8494L87.4692 60.39L78.0198 69.8397C77.806 70.0532 77.4596 70.0532 77.2461 69.8397C77.0766 69.6702 77.0417 69.4163 77.1415 69.2124L80.217 61.5231H75.9377C75.6353 61.5231 75.3906 61.2784 75.3906 60.9765C75.3906 60.8241 75.4529 60.6865 75.553 60.5874L78.497 57.6434L72.2199 52.9356L72.5472 52.4998L72.219 52.9375C71.9771 52.756 71.9281 52.4134 72.1095 52.1717C72.1958 52.0566 72.3186 51.9853 72.4499 51.9617L80.2163 50.4086L73.755 37.4855L74.2423 37.2422L73.7531 37.4866C73.6181 37.2166 73.7276 36.888 73.9976 36.753C74.2123 36.6459 74.4638 36.6925 74.6258 36.8521Z"
                                                                            fill="white" />
                                                                        <path
                                                                            d="M106.34 55.1581L106.037 55.613L106.869 56.1677L107.172 55.7128L106.34 55.1581ZM74.6258 36.8521L73.9238 37.5644L73.9607 37.6007L74.0011 37.633L74.6258 36.8521ZM82.1719 42.8892L81.5472 43.6701L83.1719 44.9699V42.8892H82.1719ZM83.1781 36.9452L82.3381 37.4877L82.342 37.4938L82.3461 37.4999L83.1781 36.9452ZM86.0431 41.2428L85.2111 41.7975L86.1669 43.2312L86.9375 41.69L86.0431 41.2428ZM89.0132 35.3032L89.9076 35.7505L90.3549 34.856L89.4603 34.4088L89.0132 35.3032ZM89.0108 35.3021L88.1165 34.8545L87.6688 35.7492L88.5637 36.1965L89.0108 35.3021ZM89.7445 35.0578L89.2972 35.9523L89.2989 35.9531L89.7445 35.0578ZM90.0316 35.4183L89.06 35.6552L89.0647 35.6742L89.0701 35.6931L90.0316 35.4183ZM92.8556 45.3023L91.8941 45.577L92.92 49.1677L93.8257 45.5448L92.8556 45.3023ZM94.0562 40.5002L94.2987 39.5301L93.3286 39.2876L93.086 40.2577L94.0562 40.5002ZM94.5859 40.6327L94.3433 41.6028L94.8285 39.6626L94.5859 40.6327ZM94.0554 40.5L93.0852 40.2578L92.8432 41.2276L93.8128 41.4701L94.0554 40.5ZM94.7186 40.102L94.9611 39.1319L94.9607 39.1318L94.7186 40.102ZM95.1191 40.5099L94.145 40.736L94.1556 40.7816L94.1704 40.826L95.1191 40.5099ZM96.4814 44.5972L95.5327 44.9134L96.114 46.6573L97.2623 45.2219L96.4814 44.5972ZM102.637 36.9025L103.261 36.1212L102.481 35.4975L101.856 36.2778L102.637 36.9025ZM103.063 37.2422L102.438 38.0235L103.687 36.4612L103.063 37.2422ZM102.635 36.9006L101.854 36.2763L101.23 37.0573L102.011 37.6816L102.635 36.9006ZM103.404 36.8149L104.03 36.0348L104.028 36.0333L103.404 36.8149ZM103.581 37.4177L102.633 37.098L102.625 37.1203L102.619 37.143L103.581 37.4177ZM100.481 48.2655L99.5196 47.9908L98.9988 49.8136L100.797 49.2142L100.481 48.2655ZM104.586 46.8976L104.902 47.8463L105.822 47.5395L105.543 46.6103L104.586 46.8976ZM104.585 46.8952L104.268 45.9468L103.349 46.254L103.627 47.1825L104.585 46.8952ZM105.277 47.241L104.328 47.557L104.328 47.5576L105.277 47.241ZM105.213 47.717L106.045 48.2717L106.045 48.2711L105.213 47.717ZM102.126 52.3482L101.294 51.7935L100.739 52.6256L101.571 53.1802L102.126 52.3482ZM106.756 55.4354L106.202 56.2674L106.202 56.2676L106.756 55.4354ZM106.908 56.1937L106.076 55.6391L106.075 55.64L106.908 56.1937ZM106.558 56.4274L106.366 55.4459L106.341 55.4509L106.315 55.4572L106.558 56.4274ZM100.518 57.9371L100.276 56.9669L98.9662 57.2943L99.6607 58.4516L100.518 57.9371ZM105.225 65.7818L104.368 66.2963L104.925 67.225L105.806 66.5956L105.225 65.7818ZM105.227 65.7807L106.085 65.2665L105.528 64.3372L104.646 64.9668L105.227 65.7807ZM105.039 66.5314L105.554 67.389L105.554 67.3887L105.039 66.5314ZM104.374 66.4524L105.075 65.7391L105.039 65.7034L104.999 65.6716L104.374 66.4524ZM96.8281 60.4154L97.4528 59.6345L95.8281 58.3347V60.4154H96.8281ZM95.7907 69.6953L96.6863 69.2504L96.6686 69.2148L96.6482 69.1808L95.7907 69.6953ZM91.4056 62.3866L92.2631 61.8721L91.021 59.8019L90.4355 62.1441L91.4056 62.3866ZM90.0297 67.89L89.7872 68.8601L90.7573 69.1026L90.9999 68.1325L90.0297 67.89ZM89.5 67.7575L89.7425 66.7874L89.2573 68.7277L89.5 67.7575ZM90.0304 67.8902L91.0007 68.1324L91.2427 67.1626L90.2731 66.9201L90.0304 67.8902ZM89.3673 68.2882L89.1243 69.2582L89.1252 69.2584L89.3673 68.2882ZM88.9609 67.8494L89.9464 67.6801L89.9441 67.6667L89.9415 67.6533L88.9609 67.8494ZM87.4692 60.39L88.4498 60.1939L88.0834 58.3616L86.7621 59.6829L87.4692 60.39ZM78.0198 69.8397L78.7265 70.5472L78.7269 70.5468L78.0198 69.8397ZM77.2461 69.8397L76.539 70.5468H76.539L77.2461 69.8397ZM77.1415 69.2124L78.0396 69.6522L78.0561 69.6186L78.07 69.5838L77.1415 69.2124ZM80.217 61.5231L81.1455 61.8945L81.694 60.5231H80.217V61.5231ZM75.553 60.5874L76.2568 61.2978L76.2601 61.2945L75.553 60.5874ZM78.497 57.6434L79.2041 58.3505L80.0194 57.5352L79.097 56.8434L78.497 57.6434ZM72.2199 52.9356L71.4203 52.3351L70.8195 53.1352L71.6199 53.7356L72.2199 52.9356ZM72.5472 52.4998L73.3472 53.0998L71.7475 51.8994L72.5472 52.4998ZM72.219 52.9375L71.619 53.7375L72.4191 54.3375L73.0191 53.5374L72.219 52.9375ZM72.1095 52.1717L72.9093 52.7721L72.9097 52.7714L72.1095 52.1717ZM72.4499 51.9617L72.6274 52.9458L72.6367 52.9441L72.646 52.9423L72.4499 51.9617ZM80.2163 50.4086L80.4124 51.3892L81.6963 51.1324L81.1108 49.9614L80.2163 50.4086ZM73.755 37.4855L73.3083 36.5908L72.4131 37.0377L72.8606 37.9327L73.755 37.4855ZM74.2423 37.2422L74.6893 38.1367L73.7956 36.3475L74.2423 37.2422ZM73.7531 37.4866L72.8587 37.9338L73.3058 38.8281L74.2002 38.3811L73.7531 37.4866ZM73.9976 36.753L73.5512 35.8582L73.5504 35.8585L73.9976 36.753ZM74.0011 37.633L81.5472 43.6701L82.7966 42.1083L75.2505 36.0713L74.0011 37.633ZM83.1719 42.8892V37.2422H81.1719V42.8892H83.1719ZM83.1719 37.2422C83.1719 37.492 82.9694 37.6951 82.7187 37.6951V35.6951C81.8643 35.6951 81.1719 36.388 81.1719 37.2422H83.1719ZM82.7187 37.6951C82.5584 37.6951 82.4178 37.6111 82.3381 37.4877L84.0182 36.4026C83.7444 35.9787 83.2644 35.6951 82.7187 35.6951V37.6951ZM82.3461 37.4999L85.2111 41.7975L86.8752 40.6881L84.0102 36.3905L82.3461 37.4999ZM86.9375 41.69L89.9076 35.7505L88.1187 34.856L85.1487 40.7956L86.9375 41.69ZM89.4603 34.4088L89.4579 34.4076L88.5637 36.1965L88.566 36.1977L89.4603 34.4088ZM89.9051 35.7496C89.7929 35.9738 89.5208 36.064 89.2972 35.9523L90.1917 34.1634C89.4281 33.7816 88.4988 34.0907 88.1165 34.8545L89.9051 35.7496ZM89.2989 35.9531C89.1717 35.8898 89.0893 35.7753 89.06 35.6552L91.0031 35.1815C90.9003 34.7595 90.6177 34.3754 90.19 34.1626L89.2989 35.9531ZM89.0701 35.6931L91.8941 45.577L93.8171 45.0276L90.9931 35.1436L89.0701 35.6931ZM93.8257 45.5448L95.0263 40.7428L93.086 40.2577L91.8854 45.0597L93.8257 45.5448ZM93.8136 41.4704L94.3433 41.6028L94.8284 39.6625L94.2987 39.5301L93.8136 41.4704ZM94.8285 39.6626L94.2981 39.5299L93.8128 41.4701L94.3432 41.6028L94.8285 39.6626ZM95.0257 40.7422C94.9649 40.9856 94.7187 41.1327 94.4764 41.0722L94.9607 39.1318C94.1324 38.925 93.2922 39.4284 93.0852 40.2578L95.0257 40.7422ZM94.476 41.0721C94.3034 41.029 94.1814 40.8928 94.145 40.736L96.0932 40.2837C95.9668 39.7392 95.5462 39.2781 94.9611 39.1319L94.476 41.0721ZM94.1704 40.826L95.5327 44.9134L97.4301 44.281L96.0678 40.1937L94.1704 40.826ZM97.2623 45.2219L103.418 37.5272L101.856 36.2778L95.7006 43.9725L97.2623 45.2219ZM102.013 37.6838L102.438 38.0235L103.687 36.4608L103.261 36.1212L102.013 37.6838ZM103.687 36.4612L103.26 36.1196L102.011 37.6816L102.438 38.0232L103.687 36.4612ZM103.417 37.525C103.26 37.7211 102.975 37.752 102.78 37.5964L104.028 36.0333C103.361 35.5013 102.388 35.6086 101.854 36.2763L103.417 37.525ZM102.778 37.5949C102.625 37.4719 102.575 37.2709 102.633 37.098L104.528 37.7374C104.729 37.1408 104.553 36.4541 104.03 36.0348L102.778 37.5949ZM102.619 37.143L99.5196 47.9908L101.443 48.5402L104.542 37.6924L102.619 37.143ZM100.797 49.2142L104.902 47.8463L104.269 45.9489L100.165 47.3168L100.797 49.2142ZM105.543 46.6103L105.543 46.6079L103.627 47.1825L103.628 47.1849L105.543 46.6103ZM104.902 47.8437C104.664 47.9232 104.407 47.7948 104.328 47.557L106.225 46.925C105.955 46.1143 105.078 45.676 104.268 45.9468L104.902 47.8437ZM104.328 47.5576C104.282 47.4181 104.307 47.2726 104.38 47.163L106.045 48.2711C106.298 47.891 106.383 47.3967 106.225 46.9243L104.328 47.5576ZM104.381 47.1624L101.294 51.7935L102.958 52.9029L106.045 48.2717L104.381 47.1624ZM101.571 53.1802L106.202 56.2674L107.311 54.6034L102.68 51.5161L101.571 53.1802ZM106.202 56.2676C105.993 56.1286 105.937 55.8468 106.076 55.6392L107.74 56.7482C108.214 56.0376 108.022 55.0774 107.311 54.6032L106.202 56.2676ZM106.075 55.64C106.145 55.535 106.253 55.468 106.366 55.4459L106.749 57.4088C107.139 57.3328 107.503 57.1055 107.741 56.7473L106.075 55.64ZM106.315 55.4572L100.276 56.9669L100.761 58.9072L106.8 57.3975L106.315 55.4572ZM99.6607 58.4516L104.368 66.2963L106.083 65.2673L101.376 57.4226L99.6607 58.4516ZM105.806 66.5956L105.808 66.5945L104.646 64.9668L104.644 64.968L105.806 66.5956ZM104.369 66.2948C104.24 66.08 104.31 65.8026 104.524 65.6741L105.554 67.3887C106.285 66.9495 106.524 65.9997 106.085 65.2665L104.369 66.2948ZM104.525 65.6738C104.708 65.5642 104.933 65.5993 105.075 65.7391L103.673 67.1658C104.163 67.6468 104.934 67.7607 105.554 67.389L104.525 65.6738ZM104.999 65.6716L97.4528 59.6345L96.2034 61.1962L103.749 67.2333L104.999 65.6716ZM95.8281 60.4154V69.4527H97.8281V60.4154H95.8281ZM95.8281 69.4527C95.8281 69.2028 96.0311 68.9998 96.281 68.9998V70.9998C97.1357 70.9998 97.8281 70.3073 97.8281 69.4527H95.8281ZM96.281 68.9998C96.4616 68.9998 96.6139 69.1047 96.6863 69.2504L94.8951 70.1402C95.1465 70.6463 95.6711 70.9998 96.281 70.9998V68.9998ZM96.6482 69.1808L92.2631 61.8721L90.5481 62.9011L94.9332 70.2098L96.6482 69.1808ZM90.4355 62.1441L89.0596 67.6474L90.9999 68.1325L92.3758 62.6292L90.4355 62.1441ZM90.2723 66.9198L89.7425 66.7874L89.2574 68.7277L89.7872 68.8601L90.2723 66.9198ZM89.2573 68.7277L89.7878 68.8603L90.2731 66.9201L89.7426 66.7874L89.2573 68.7277ZM89.0602 67.648C89.1209 67.4046 89.3672 67.2575 89.6095 67.318L89.1252 69.2584C89.9534 69.4652 90.7936 68.9618 91.0007 68.1324L89.0602 67.648ZM89.6103 67.3182C89.7921 67.3637 89.9176 67.5122 89.9464 67.6801L87.9753 68.0187C88.0754 68.6015 88.5084 69.1039 89.1243 69.2582L89.6103 67.3182ZM89.9415 67.6533L88.4498 60.1939L86.4886 60.5861L87.9803 68.0455L89.9415 67.6533ZM86.7621 59.6829L77.3127 69.1326L78.7269 70.5468L88.1763 61.0971L86.7621 59.6829ZM77.3131 69.1322C77.4895 68.9559 77.776 68.9554 77.9532 69.1326L76.539 70.5468C77.1432 71.151 78.1225 71.1505 78.7265 70.5472L77.3131 69.1322ZM77.9532 69.1326C78.0952 69.2746 78.1219 69.4842 78.0396 69.6522L76.2434 68.7727C75.9614 69.3485 76.058 70.0658 76.539 70.5468L77.9532 69.1326ZM78.07 69.5838L81.1455 61.8945L79.2885 61.1517L76.213 68.8411L78.07 69.5838ZM80.217 60.5231H75.9377V62.5231H80.217V60.5231ZM75.9377 60.5231C76.187 60.5231 76.3906 60.7256 76.3906 60.9765H74.3906C74.3906 61.8312 75.0836 62.5231 75.9377 62.5231V60.5231ZM76.3906 60.9765C76.3906 61.1029 76.3377 61.2177 76.2568 61.2978L74.8493 59.877C74.5682 60.1554 74.3906 60.5454 74.3906 60.9765H76.3906ZM76.2601 61.2945L79.2041 58.3505L77.7899 56.9363L74.8459 59.8803L76.2601 61.2945ZM79.097 56.8434L72.8199 52.1356L71.6199 53.7356L77.897 58.4434L79.097 56.8434ZM73.0196 53.5361L73.3468 53.1003L71.7475 51.8994L71.4203 52.3351L73.0196 53.5361ZM71.7471 51.8999L71.419 52.3375L73.0191 53.5374L73.3472 53.0998L71.7471 51.8999ZM72.819 52.1375C73.0186 52.2872 73.0599 52.5714 72.9093 52.7721L71.3098 51.5713C70.7964 52.2553 70.9356 53.2249 71.619 53.7375L72.819 52.1375ZM72.9097 52.7714C72.8383 52.8668 72.7345 52.9265 72.6274 52.9458L72.2724 50.9776C71.9028 51.0442 71.5533 51.2464 71.3093 51.572L72.9097 52.7714ZM72.646 52.9423L80.4124 51.3892L80.0202 49.428L72.2538 50.9811L72.646 52.9423ZM81.1108 49.9614L74.6494 37.0383L72.8606 37.9327L79.3219 50.8558L81.1108 49.9614ZM74.2017 38.3801L74.689 38.1368L73.7956 36.3475L73.3083 36.5908L74.2017 38.3801ZM73.7953 36.3476L73.3061 36.5921L74.2002 38.3811L74.6893 38.1367L73.7953 36.3476ZM74.6475 37.0394C74.7594 37.2631 74.669 37.5353 74.4448 37.6474L73.5504 35.8585C72.7862 36.2407 72.4768 37.1701 72.8587 37.9338L74.6475 37.0394ZM74.444 37.6478C74.2667 37.7363 74.0586 37.6972 73.9238 37.5644L75.3277 36.1399C74.869 35.6878 74.1579 35.5554 73.5512 35.8582L74.444 37.6478Z"
                                                                            fill="black" fill-opacity="0.22"
                                                                            mask="url(#path-13-inside-1_1_455)" />
                                                                    </svg>



                                                                    <div class="col-7 text-end">
                                                                        {{-- <span class="greater-90">&#62;90 C</span>
                                                                        --}}
                                                                        <span class="spa-num" style="font-size: 25px; "
                                                                            id="impacts">0</span>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <span
                                                                style="color:white;background: transparent; border-radius: 8px; display: inline-block;  padding: 0.25rem;   margin-top: -35px;    margin-left: 40px;">
                                                                {{ __('messages.number_of_events') }}</span>
                                                            <!--end::Heading-->

                                                        </div>
                                                        <!--end::Body-->
                                                    </div>
                                                    <!--end::Engage widget 1-->
                                                </div>
                                            </div>
                                            <div class="text-center  mb-2 col-md-4">
                                                <h6 style="width: 80px;">Operators</h6>
                                                <h2 class="p-2" style="color: red;" id="impacts_operators"> 0</h2>
                                                <span data-toggle="modal" data-target="#eventsLocationModal"
                                                    onclick="impactLocations()"
                                                    class="p-2 btn btn-warning">{{ __('messages.location') }}</span>

                                                <span onclick="showHeatMap()"
                                                    class="p-1 btn btn-danger mt-3">{{ __('messages.heat_map') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3" style="font-size: smaller">
                                    <div class="card p-5" style="margin-top: 50px;">
                                        <div class="row">
                                            <div class="mb-2 col-md-8">
                                                <div class="col-md-12 mb-10">
                                                    <!--begin::Engage widget 1-->
                                                    <div class="card  h-md-100" dir="ltr"
                                                        style="background: #98b6b0; border: 0.5px solid #98b6b0; min-height: 220px;box-shadow: 0px 2px 10px rgba(80, 80, 80, 0.25); border-radius: 20px;">
                                                        <!--begin::Body-->
                                                        <div class="card-body p-5 d-flex flex-column flex-center">
                                                            <!--begin::Heading-->
                                                            <div class="mb-2 card-ins">
                                                                <p style="font-weight: bold;font-size: 17px;">
                                                                    {{ __('messages.overspeed') }}
                                                                </p>

                                                                <div
                                                                    class="row d-flex justify-content-around align-items-center">


                                                                    <svg class="col-5 p-0" width="70" height="70"
                                                                        viewBox="0 0 40 26" fill="none"
                                                                        xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M15.6115 12.3353C15.6131 10.9764 15.6159 9.61993 15.6184 8.2637C15.623 6.04743 15.6274 3.83116 15.6282 1.60463C15.6286 1.39695 15.6171 1.21041 15.6079 1.06281C15.5876 0.729097 15.5755 0.534603 15.7176 0.322104C15.9328 0.000947532 16.2037 0.000947494 16.8551 0.000947494H26.4481C26.688 0.000947494 26.6342 0.00115685 26.6505 0.00115685C27.032 -0.00323966 27.2097 -0.00491455 27.4105 0.18937C27.5813 0.354763 27.6016 0.512201 27.6399 0.807397C27.65 0.885697 27.6628 0.982839 27.691 1.1474L30.0806 15.0057L29.157 15.1631L26.7676 1.30504C26.7454 1.17691 26.7271 1.03727 26.7129 0.924428C26.7123 0.920869 26.7123 0.917729 26.7123 0.914798C26.7027 0.926731 26.6865 0.935315 26.6581 0.935524C26.5203 0.93678 26.5335 0.938665 26.4481 0.938665H16.8551C16.555 0.938665 16.5592 0.746264 16.4945 0.84236C16.46 0.894281 16.5343 0.870623 16.5427 1.00775C16.5515 1.15556 16.563 1.34231 16.563 1.60463C16.5617 3.83116 16.5576 6.04743 16.5532 8.2637C16.5506 9.61993 16.5477 10.9764 16.5458 12.3353H15.6115ZM26.7579 0.859946C26.7117 0.814934 26.7297 0.852828 26.723 0.889465C26.7481 0.871879 26.805 0.905377 26.7579 0.859946Z"
                                                                            fill="white" />
                                                                        <mask id="mask0_2_1138"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="31" y="0"
                                                                            width="9" height="20">
                                                                            <path
                                                                                d="M31.9641 0.119293H39.0038V19.7939H31.9641V0.119293Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask0_2_1138)">
                                                                            <path
                                                                                d="M32.9035 0.118927V18.9921H39.0038V19.783H31.9653V0.118927H32.9035Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <path
                                                                            d="M30.345 20.3666V15.5535H20.8059V14.1681C20.8059 13.7938 20.6523 13.4528 20.4048 13.2055C20.1569 12.958 19.8163 12.8042 19.4418 12.8042H13.0454C12.6707 12.8042 12.3296 12.958 12.0822 13.2055C11.8347 13.4528 11.6811 13.7938 11.6811 14.1681V21.8901C11.6811 22.2146 11.8144 22.51 12.0288 22.7244C12.2432 22.9388 12.5384 23.0717 12.8629 23.0717H13.51V24.0095H12.8629C12.2794 24.0095 11.7491 23.7712 11.3656 23.3875C10.9812 23.0035 10.7429 22.4734 10.7429 21.8901V14.1681C10.7429 13.5346 11.0019 12.9593 11.4189 12.5421C11.836 12.1252 12.4117 11.8662 13.0454 11.8662H19.4418C20.0753 11.8662 20.6506 12.1252 21.0681 12.5425C21.4851 12.9593 21.7445 13.5348 21.7445 14.1681V14.6155H31.2831V20.3666H30.345ZM17.4922 23.0717V24.0095H23.4964V23.0717H17.4922Z"
                                                                            fill="white" />
                                                                        <mask id="mask1_2_1138"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="22" y="17"
                                                                            width="10" height="9">
                                                                            <path
                                                                                d="M22.4783 17.007H31.4824V26H22.4783V17.007Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask1_2_1138)">
                                                                            <path
                                                                                d="M26.9653 17.9703C25.9857 17.9703 25.0988 18.3672 24.4572 19.0089C23.8151 19.6504 23.4181 20.537 23.4181 21.5162C23.4181 22.4954 23.8151 23.382 24.4572 24.0235C25.0988 24.6651 25.9857 25.0621 26.9653 25.0621C27.9447 25.0621 28.8317 24.6651 29.4734 24.0235C30.1153 23.382 30.5124 22.4954 30.5124 21.5162C30.5124 20.537 30.1153 19.6504 29.4734 19.0089C28.8317 18.3672 27.9447 17.9703 26.9653 17.9703ZM23.7935 18.3454C24.6054 17.5342 25.7267 17.0323 26.9653 17.0323C28.2036 17.0323 29.3252 17.5342 30.1371 18.3454C30.9485 19.1571 31.4506 20.2782 31.4506 21.5162C31.4506 22.7545 30.9485 23.8752 30.1371 24.6869C29.3252 25.4982 28.2036 26 26.9653 26C25.7267 26 24.6054 25.4982 23.7935 24.6869C22.982 23.8752 22.48 22.7543 22.48 21.5162C22.48 20.2782 22.982 19.1571 23.7935 18.3454Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <path
                                                                            d="M26.9651 21.0321C26.8315 21.0321 26.7103 21.0865 26.6228 21.1741C26.5353 21.2614 26.4809 21.3826 26.4809 21.5161C26.4809 21.6501 26.5353 21.7709 26.6228 21.8582C26.7103 21.9457 26.8315 22.0002 26.9651 22.0002C27.0987 22.0002 27.2199 21.9457 27.3074 21.8582C27.3949 21.7709 27.4491 21.6501 27.4491 21.5161C27.4491 21.3826 27.3949 21.2614 27.3074 21.1741C27.2199 21.0865 27.0987 21.0321 26.9651 21.0321ZM25.9593 20.5108C26.2169 20.2537 26.5726 20.0944 26.9651 20.0944C27.3577 20.0944 27.7134 20.2537 27.9707 20.5108C28.228 20.7681 28.3875 21.1238 28.3875 21.5161C28.3875 21.9087 28.228 22.2642 27.9707 22.5215C27.7134 22.7788 27.3577 22.9381 26.9651 22.9381C26.5721 22.9381 26.2169 22.7788 25.9593 22.5215C25.702 22.2642 25.5427 21.9087 25.5427 21.5161C25.5427 21.1238 25.702 20.7681 25.9593 20.5108Z"
                                                                            fill="white" />
                                                                        <mask id="mask2_2_1138"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="13" y="21"
                                                                            width="5" height="5">
                                                                            <path
                                                                                d="M13.0229 21.0802H17.9753V25.9999H13.0229V21.0802Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask2_2_1138)">
                                                                            <path
                                                                                d="M15.5012 22.0189C15.0808 22.0189 14.7004 22.1893 14.4249 22.4646C14.1494 22.7397 13.9792 23.1203 13.9792 23.5405C13.9792 23.9607 14.1494 24.3409 14.4249 24.6164C14.7004 24.8917 15.0808 25.0619 15.5012 25.0619C15.9214 25.0619 16.3022 24.8917 16.5773 24.6164C16.8528 24.3409 17.023 23.9607 17.023 23.5405C17.023 23.1203 16.8528 22.7397 16.5773 22.4646C16.3022 22.1893 15.9214 22.0189 15.5012 22.0189ZM13.7616 21.8013C14.2067 21.3562 14.8218 21.0809 15.5012 21.0809C16.1803 21.0809 16.7957 21.3562 17.2407 21.8013C17.6861 22.2464 17.9616 22.8615 17.9616 23.5405C17.9616 24.2194 17.6861 24.8345 17.2407 25.2794C16.7957 25.7243 16.1803 25.9998 15.5012 25.9998C14.8218 25.9998 14.2067 25.7243 13.7616 25.2794C13.3161 24.8345 13.041 24.2194 13.041 23.5405C13.041 22.8615 13.3161 22.2464 13.7616 21.8013Z"
                                                                                fill="white" />
                                                                        </g>
                                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                                            d="M15.501 22.9281C15.1624 22.9281 14.8882 23.2024 14.8882 23.5407C14.8882 23.879 15.1624 24.1533 15.501 24.1533C15.8393 24.1533 16.1136 23.879 16.1136 23.5407C16.1136 23.2024 15.8393 22.9281 15.501 22.9281Z"
                                                                            fill="white" />
                                                                        <path
                                                                            d="M21.894 7.9946C21.8995 8.00255 23.7582 10.5025 23.4678 12.9773H26.6096V13.915H22.2927L22.4507 13.3251C23.0443 11.1113 21.1445 8.55526 21.1387 8.54793L21.894 7.9946Z"
                                                                            fill="white" />
                                                                        <path
                                                                            d="M11.3519 7.73479C11.3351 7.72073 11.3197 7.70628 11.3055 7.69143M11.3519 7.73479C11.3686 7.74872 11.3865 7.76224 11.4058 7.77537M11.3519 7.73479L11.4059 7.67009C11.4059 7.67008 11.4059 7.67006 11.4059 7.67005M11.3519 7.73479L11.4059 7.67005M11.3055 7.69143L11.8502 7.94114M11.3055 7.69143C11.2912 7.67657 11.2783 7.66146 11.2668 7.64581M11.3055 7.69143L11.2668 7.64581M11.4058 7.77537C11.4249 7.78837 11.4452 7.80083 11.4664 7.81277M11.4058 7.77537L11.4532 7.7057C11.47 7.71714 11.4881 7.7283 11.5074 7.73916M11.4058 7.77537L11.4533 7.70577L11.6353 7.7977M11.4664 7.81277C11.4877 7.82457 11.51 7.83584 11.5333 7.84658C11.5567 7.85732 11.5808 7.86727 11.6059 7.87669M11.4664 7.81277L11.5077 7.73931C11.5076 7.73926 11.5075 7.73921 11.5074 7.73916M11.4664 7.81277L11.5071 7.73901C11.5072 7.73906 11.5073 7.73911 11.5074 7.73916M11.6059 7.87669C11.6311 7.88597 11.6568 7.89472 11.6835 7.90255C11.71 7.9105 11.7373 7.91766 11.7652 7.92416C11.793 7.93066 11.8214 7.93623 11.8502 7.94114M11.6059 7.87669L11.6355 7.79779C11.6354 7.79776 11.6354 7.79773 11.6353 7.7977M11.6059 7.87669L11.635 7.79761C11.6351 7.79764 11.6352 7.79767 11.6353 7.7977M11.8502 7.94114L11.8643 7.85806C11.8643 7.85806 11.8643 7.85805 11.8643 7.85805L11.8502 7.94114ZM11.6353 7.7977C11.6119 7.78892 11.5897 7.77977 11.5686 7.77003C11.5472 7.76018 11.5268 7.74989 11.5074 7.73916M11.4059 7.67005C11.3915 7.65806 11.3785 7.64578 11.3665 7.63321L11.3665 7.63321L11.3662 7.63293C11.3542 7.62051 11.3438 7.60821 11.3346 7.5958L11.3346 7.5958L11.3344 7.59552C11.3252 7.58313 11.3173 7.57074 11.3106 7.55823L11.3106 7.55823L11.3104 7.55798C11.3035 7.5454 11.2981 7.53322 11.2939 7.52142C11.2894 7.50861 11.2862 7.49656 11.2842 7.48504L11.2012 7.49954C11.1982 7.4827 11.1968 7.46599 11.1968 7.44914C11.1968 7.4323 11.1982 7.41546 11.2012 7.39862L11.2842 7.41312C11.2862 7.4016 11.2894 7.38955 11.2939 7.37674C11.2981 7.36494 11.3035 7.35276 11.3104 7.34018L11.3104 7.34018L11.3106 7.33992C11.3173 7.32741 11.3252 7.31503 11.3344 7.30264L11.3344 7.30264L11.3346 7.30236C11.3438 7.28995 11.3542 7.27765 11.3662 7.26523L11.3662 7.26523L11.3665 7.26495L11.4059 7.67005ZM11.4059 7.22807C11.4205 7.21593 11.4361 7.20412 11.453 7.19274L11.453 7.19275L11.4535 7.19237C11.4702 7.1809 11.4882 7.16982 11.5073 7.15917L11.5075 7.15908C11.5268 7.14831 11.5471 7.13803 11.5686 7.12813C11.5898 7.11839 11.6119 7.10924 11.6353 7.10046C11.6588 7.0918 11.6828 7.08377 11.7076 7.07637C11.7325 7.06894 11.758 7.06221 11.7843 7.05607C11.8102 7.05003 11.8369 7.04478 11.8643 7.04011C11.8916 7.03547 11.9192 7.03158 11.9472 7.02844L11.4059 7.22807ZM11.4059 7.22807C11.4059 7.22808 11.4059 7.22809 11.4059 7.22811L11.3519 7.16337L11.4059 7.22807ZM12.9245 7.55823L12.9246 7.55798C12.9315 7.54539 12.9369 7.53321 12.9411 7.52142C12.9456 7.50861 12.9488 7.49656 12.9508 7.48504L13.0339 7.49954L12.9508 7.48515C12.9529 7.47295 12.954 7.46105 12.954 7.44914C12.954 7.4372 12.9529 7.42517 12.9508 7.413L13.0339 7.39862L12.9508 7.41312C12.9488 7.4016 12.9456 7.38955 12.9411 7.37674C12.9369 7.36494 12.9315 7.35276 12.9246 7.34018L12.9245 7.33992C12.9177 7.32741 12.9098 7.31503 12.9006 7.30264L12.9004 7.30236C12.8912 7.28993 12.8807 7.27754 12.8687 7.26495L12.9245 7.55823ZM12.9245 7.55823C12.9177 7.57074 12.9098 7.58313 12.9006 7.59552L12.9004 7.5958M12.9245 7.55823L12.9004 7.5958M12.9004 7.5958C12.8912 7.60822 12.8807 7.62062 12.8687 7.63321M12.9004 7.5958L12.8687 7.63321M12.5278 7.82168L12.5278 7.82168C12.5521 7.81454 12.576 7.80646 12.5997 7.7977C12.6231 7.78892 12.6453 7.77977 12.6664 7.77003C12.6879 7.76013 12.7084 7.74979 12.7279 7.73901L12.7686 7.81277M12.5278 7.82168L12.8291 7.67005C12.8291 7.67006 12.8291 7.67008 12.8291 7.67009C12.8145 7.68223 12.7988 7.69412 12.7817 7.70577L12.8292 7.77537M12.5278 7.82168L12.5273 7.82182M12.5278 7.82168L12.5273 7.82182M12.7686 7.81277L12.7275 7.73921C12.7468 7.72844 12.7648 7.71727 12.7818 7.7057L12.8292 7.77537M12.7686 7.81277C12.79 7.80083 12.8101 7.78837 12.8292 7.77537M12.7686 7.81277C12.7473 7.82457 12.725 7.83584 12.7017 7.84658C12.6783 7.85732 12.6542 7.86727 12.6291 7.87669L12.8292 7.77537M12.5273 7.82182C12.5027 7.82921 12.4771 7.83593 12.4507 7.84209M12.5273 7.82182L12.4507 7.84209M12.2078 6.9374C12.2378 6.93899 12.2676 6.94151 12.2972 6.94469L12.2878 7.02844C12.3158 7.03158 12.3434 7.03547 12.3707 7.04011L12.3848 6.95702C12.4136 6.96193 12.442 6.9675 12.4699 6.974C12.4977 6.98049 12.525 6.98766 12.5515 6.99561C12.5782 7.00357 12.6039 7.01219 12.6291 7.02147M12.2078 6.9374L12.3707 7.0401C12.3981 7.04477 12.4248 7.05002 12.4507 7.05607C12.4771 7.06223 12.5027 7.06895 12.5273 7.07633L12.5274 7.07637C12.5522 7.08377 12.5762 7.0918 12.5997 7.10046M12.2078 6.9374C12.1777 6.93567 12.1476 6.93488 12.1175 6.93488M12.2078 6.9374L12.1175 6.93488M12.6291 7.02147L12.5995 7.10036C12.5996 7.10039 12.5997 7.10043 12.5997 7.10046M12.6291 7.02147C12.6542 7.03089 12.6783 7.04083 12.7017 7.05157C12.725 7.06232 12.7473 7.07359 12.7686 7.08552M12.6291 7.02147L12.6 7.10055C12.5999 7.10052 12.5998 7.10049 12.5997 7.10046M12.5997 7.10046L12.7686 7.08552M12.7686 7.08552C12.79 7.09733 12.8101 7.10979 12.8292 7.12292L12.7686 7.08552ZM12.8687 7.63321L12.9296 7.69143L12.8687 7.63321ZM12.4507 7.84209C12.4248 7.84814 12.3981 7.85338 12.3707 7.85806L12.4507 7.84209ZM11.2668 7.64581C11.2553 7.63029 11.2452 7.61451 11.2364 7.59833L11.2668 7.64581ZM12.1175 6.93488C12.0874 6.93488 12.0573 6.93567 12.0272 6.9374L12.1175 6.93488ZM12.8291 7.22807C12.8291 7.22808 12.8291 7.22809 12.8291 7.22811L12.8831 7.16337L12.8291 7.22807Z"
                                                                            stroke="white" stroke-width="0.168549"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                        <mask id="mask3_2_1138"
                                                                            style="mask-type:luminance"
                                                                            maskUnits="userSpaceOnUse" x="0" y="0"
                                                                            width="14" height="8">
                                                                            <path
                                                                                d="M0 0.244049H13.917V7.47511H0V0.244049Z"
                                                                                fill="white" />
                                                                        </mask>
                                                                        <g mask="url(#mask3_2_1138)">
                                                                            <mask id="path-14-inside-1_2_1138"
                                                                                fill="white">
                                                                                <path
                                                                                    d="M13.789 3.85087C13.789 3.90842 13.7863 3.96597 13.7807 4.02353C13.7753 4.08095 13.7671 4.13837 13.7561 4.19566C13.7451 4.25294 13.7314 4.3101 13.715 4.36699C13.6987 4.42401 13.6794 4.48064 13.6577 4.53713C13.6358 4.59363 13.6113 4.64972 13.5841 4.70555C13.5569 4.76138 13.5272 4.81694 13.4947 4.87198C13.4622 4.92701 13.4271 4.98165 13.3894 5.03589C13.3517 5.09012 13.3114 5.14383 13.2686 5.19701C13.2259 5.25019 13.1805 5.30283 13.1327 5.35482C13.0848 5.4068 13.0345 5.45826 12.9818 5.50905C12.9291 5.55984 12.8739 5.60983 12.8164 5.6593C12.759 5.70863 12.699 5.7573 12.637 5.80517C12.5748 5.85304 12.5103 5.89999 12.4438 5.94627C12.377 5.99255 12.3082 6.0379 12.2373 6.08233C12.1663 6.12688 12.0933 6.17051 12.0182 6.21308C11.943 6.25578 11.8658 6.29742 11.7868 6.33814C11.7076 6.37885 11.6267 6.4185 11.5438 6.45722C11.4608 6.49581 11.3762 6.53347 11.2898 6.56994C11.2033 6.60654 11.1151 6.64182 11.0252 6.67616C10.9353 6.71051 10.8439 6.74366 10.7508 6.77562C10.6579 6.80758 10.5633 6.83835 10.4674 6.86792C10.3714 6.89749 10.2741 6.92587 10.1754 6.95306C10.0768 6.98024 9.9769 7.0061 9.87572 7.03064C9.77467 7.0553 9.67243 7.07864 9.56899 7.10065C9.46568 7.12267 9.36132 7.14335 9.25603 7.16272C9.1506 7.18221 9.04438 7.20025 8.93736 7.21696C8.83034 7.23366 8.72253 7.24905 8.61405 7.26297C8.50544 7.27703 8.3963 7.28963 8.28663 7.30077C8.17696 7.31204 8.06676 7.32185 7.95603 7.33034C7.84543 7.33883 7.73444 7.34585 7.62304 7.35142C7.51165 7.35713 7.40012 7.36137 7.28846 7.36415C7.17667 7.36694 7.06488 7.3684 6.95295 7.3684C6.84116 7.3684 6.72937 7.36694 6.61758 7.36415C6.50579 7.36137 6.39426 7.35713 6.283 7.35142C6.17161 7.34585 6.06061 7.33883 5.94988 7.33034C5.83928 7.32185 5.72908 7.31204 5.61941 7.30077C5.50961 7.28963 5.40047 7.2769 5.29199 7.26297C5.18351 7.24905 5.0757 7.23366 4.96855 7.21696C4.86153 7.20025 4.75531 7.18221 4.65002 7.16272C4.54472 7.14335 4.44036 7.12267 4.33692 7.10065C4.23361 7.07864 4.13137 7.0553 4.03019 7.03064C3.92914 7.0061 3.82915 6.98024 3.73048 6.95306C3.63182 6.92587 3.53448 6.89749 3.43861 6.86792C3.3426 6.83835 3.24818 6.80758 3.15508 6.77562C3.06212 6.74366 2.97062 6.71051 2.88084 6.67616C2.79093 6.64182 2.70274 6.60654 2.61628 6.56994C2.52982 6.53347 2.44508 6.49581 2.3622 6.45722C2.27931 6.4185 2.19829 6.37885 2.11925 6.33814C2.04008 6.29742 1.96303 6.25578 1.88784 6.21308C1.81265 6.17051 1.73971 6.12688 1.66864 6.08233C1.59769 6.0379 1.52886 5.99255 1.46229 5.94627C1.39559 5.89999 1.33127 5.85304 1.26908 5.80517C1.20688 5.7573 1.14707 5.70863 1.08952 5.6593C1.03197 5.60983 0.976931 5.55984 0.924152 5.50905C0.871372 5.45826 0.821113 5.4068 0.773373 5.35482C0.7255 5.30283 0.680146 5.25019 0.637313 5.19701C0.594479 5.14383 0.554298 5.09012 0.516636 5.03589C0.478841 4.98165 0.443832 4.92701 0.411342 4.87198C0.378852 4.81694 0.349014 4.76138 0.321829 4.70555C0.294644 4.64972 0.27011 4.59363 0.248362 4.53713C0.226481 4.48064 0.207385 4.42401 0.190941 4.36699C0.174497 4.3101 0.160838 4.25294 0.149831 4.19566C0.138957 4.13837 0.130735 4.08095 0.125165 4.02353C0.119728 3.96597 0.116943 3.90842 0.116943 3.85087C0.116943 3.79331 0.119728 3.73576 0.125165 3.67834C0.130735 3.62078 0.138957 3.56336 0.149831 3.50607C0.160838 3.44879 0.174497 3.39176 0.190941 3.33474C0.207385 3.27785 0.226481 3.22109 0.248362 3.16473C0.27011 3.10824 0.294644 3.05201 0.321829 2.99618C0.349014 2.94035 0.378852 2.88492 0.411342 2.82989C0.443832 2.77472 0.478841 2.72008 0.516636 2.66585C0.554298 2.61174 0.594479 2.55803 0.637313 2.50485C0.680146 2.45168 0.7255 2.39903 0.773373 2.34705C0.821113 2.29493 0.871372 2.24348 0.924152 2.19282C0.976931 2.14203 1.03197 2.0919 1.08952 2.04257C1.14707 1.99324 1.20688 1.94457 1.26908 1.8967C1.33127 1.84882 1.39559 1.80175 1.46229 1.7556C1.52886 1.70931 1.59769 1.66396 1.66864 1.6194C1.73971 1.57498 1.81265 1.53135 1.88784 1.48865C1.96303 1.44608 2.04008 1.40431 2.11925 1.3636C2.19829 1.32302 2.27931 1.28323 2.3622 1.24464C2.44508 1.20592 2.52982 1.16839 2.61628 1.13179C2.70274 1.09532 2.79093 1.05991 2.88084 1.02557C2.97062 0.991354 3.06212 0.958201 3.15508 0.926241C3.24818 0.894282 3.3426 0.863383 3.43861 0.833811C3.53448 0.804238 3.63182 0.775859 3.73048 0.748806C3.82915 0.721621 3.92914 0.695761 4.03019 0.671096C4.13137 0.646562 4.23361 0.623223 4.33692 0.601209C4.44036 0.579196 4.54472 0.558376 4.65002 0.539014C4.75531 0.519653 4.86153 0.501618 4.96855 0.484908C5.0757 0.468199 5.18351 0.452816 5.29199 0.438892C5.40047 0.424835 5.50961 0.412237 5.61941 0.400965C5.72908 0.389826 5.83928 0.37988 5.94988 0.371525C6.06061 0.363038 6.17161 0.35601 6.283 0.350307C6.39426 0.344738 6.50579 0.340494 6.61758 0.337709C6.72937 0.334792 6.84116 0.333466 6.95295 0.333466C7.06488 0.333466 7.17667 0.334792 7.28846 0.337709C7.40012 0.340494 7.51165 0.344738 7.62304 0.350307C7.73444 0.35601 7.84543 0.363038 7.95603 0.371525C8.06676 0.37988 8.17696 0.389826 8.28663 0.400965C8.3963 0.412237 8.50544 0.424835 8.61405 0.438892C8.72253 0.452816 8.83034 0.468199 8.93736 0.484908C9.04438 0.501618 9.1506 0.519653 9.25603 0.539014C9.36132 0.558376 9.46568 0.579196 9.56899 0.601209C9.67243 0.623223 9.77467 0.646562 9.87572 0.671096C9.9769 0.695761 10.0768 0.721621 10.1754 0.748806C10.2741 0.775859 10.3714 0.804238 10.4674 0.833811C10.5633 0.863383 10.6579 0.894282 10.7508 0.926241C10.8439 0.958201 10.9353 0.991354 11.0252 1.02557C11.1151 1.05991 11.2033 1.09532 11.2898 1.13179C11.3762 1.16839 11.4608 1.20592 11.5438 1.24464C11.6267 1.28323 11.7076 1.32302 11.7868 1.3636C11.8658 1.40431 11.943 1.44608 12.0182 1.48865C12.0933 1.53135 12.1663 1.57498 12.2373 1.6194C12.3082 1.66396 12.377 1.70931 12.4438 1.7556C12.5103 1.80175 12.5748 1.84882 12.637 1.8967C12.699 1.94457 12.759 1.99324 12.8164 2.04257C12.8739 2.0919 12.9291 2.14203 12.9818 2.19282C13.0345 2.24348 13.0848 2.29493 13.1327 2.34705C13.1805 2.39903 13.2259 2.45168 13.2686 2.50485C13.3114 2.55803 13.3517 2.61174 13.3894 2.66585C13.4271 2.72008 13.4622 2.77472 13.4947 2.82989C13.5272 2.88492 13.5569 2.94035 13.5841 2.99618C13.6113 3.05201 13.6358 3.10824 13.6577 3.16473C13.6794 3.22109 13.6987 3.27785 13.715 3.33474C13.7314 3.39176 13.7451 3.44879 13.7561 3.50607C13.7671 3.56336 13.7753 3.62078 13.7807 3.67834C13.7863 3.73576 13.789 3.79331 13.789 3.85087Z" />
                                                                            </mask>
                                                                            <path
                                                                                d="M13.789 3.85087C13.789 3.90842 13.7863 3.96597 13.7807 4.02353C13.7753 4.08095 13.7671 4.13837 13.7561 4.19566C13.7451 4.25294 13.7314 4.3101 13.715 4.36699C13.6987 4.42401 13.6794 4.48064 13.6577 4.53713C13.6358 4.59363 13.6113 4.64972 13.5841 4.70555C13.5569 4.76138 13.5272 4.81694 13.4947 4.87198C13.4622 4.92701 13.4271 4.98165 13.3894 5.03589C13.3517 5.09012 13.3114 5.14383 13.2686 5.19701C13.2259 5.25019 13.1805 5.30283 13.1327 5.35482C13.0848 5.4068 13.0345 5.45826 12.9818 5.50905C12.9291 5.55984 12.8739 5.60983 12.8164 5.6593C12.759 5.70863 12.699 5.7573 12.637 5.80517C12.5748 5.85304 12.5103 5.89999 12.4438 5.94627C12.377 5.99255 12.3082 6.0379 12.2373 6.08233C12.1663 6.12688 12.0933 6.17051 12.0182 6.21308C11.943 6.25578 11.8658 6.29742 11.7868 6.33814C11.7076 6.37885 11.6267 6.4185 11.5438 6.45722C11.4608 6.49581 11.3762 6.53347 11.2898 6.56994C11.2033 6.60654 11.1151 6.64182 11.0252 6.67616C10.9353 6.71051 10.8439 6.74366 10.7508 6.77562C10.6579 6.80758 10.5633 6.83835 10.4674 6.86792C10.3714 6.89749 10.2741 6.92587 10.1754 6.95306C10.0768 6.98024 9.9769 7.0061 9.87572 7.03064C9.77467 7.0553 9.67243 7.07864 9.56899 7.10065C9.46568 7.12267 9.36132 7.14335 9.25603 7.16272C9.1506 7.18221 9.04438 7.20025 8.93736 7.21696C8.83034 7.23366 8.72253 7.24905 8.61405 7.26297C8.50544 7.27703 8.3963 7.28963 8.28663 7.30077C8.17696 7.31204 8.06676 7.32185 7.95603 7.33034C7.84543 7.33883 7.73444 7.34585 7.62304 7.35142C7.51165 7.35713 7.40012 7.36137 7.28846 7.36415C7.17667 7.36694 7.06488 7.3684 6.95295 7.3684C6.84116 7.3684 6.72937 7.36694 6.61758 7.36415C6.50579 7.36137 6.39426 7.35713 6.283 7.35142C6.17161 7.34585 6.06061 7.33883 5.94988 7.33034C5.83928 7.32185 5.72908 7.31204 5.61941 7.30077C5.50961 7.28963 5.40047 7.2769 5.29199 7.26297C5.18351 7.24905 5.0757 7.23366 4.96855 7.21696C4.86153 7.20025 4.75531 7.18221 4.65002 7.16272C4.54472 7.14335 4.44036 7.12267 4.33692 7.10065C4.23361 7.07864 4.13137 7.0553 4.03019 7.03064C3.92914 7.0061 3.82915 6.98024 3.73048 6.95306C3.63182 6.92587 3.53448 6.89749 3.43861 6.86792C3.3426 6.83835 3.24818 6.80758 3.15508 6.77562C3.06212 6.74366 2.97062 6.71051 2.88084 6.67616C2.79093 6.64182 2.70274 6.60654 2.61628 6.56994C2.52982 6.53347 2.44508 6.49581 2.3622 6.45722C2.27931 6.4185 2.19829 6.37885 2.11925 6.33814C2.04008 6.29742 1.96303 6.25578 1.88784 6.21308C1.81265 6.17051 1.73971 6.12688 1.66864 6.08233C1.59769 6.0379 1.52886 5.99255 1.46229 5.94627C1.39559 5.89999 1.33127 5.85304 1.26908 5.80517C1.20688 5.7573 1.14707 5.70863 1.08952 5.6593C1.03197 5.60983 0.976931 5.55984 0.924152 5.50905C0.871372 5.45826 0.821113 5.4068 0.773373 5.35482C0.7255 5.30283 0.680146 5.25019 0.637313 5.19701C0.594479 5.14383 0.554298 5.09012 0.516636 5.03589C0.478841 4.98165 0.443832 4.92701 0.411342 4.87198C0.378852 4.81694 0.349014 4.76138 0.321829 4.70555C0.294644 4.64972 0.27011 4.59363 0.248362 4.53713C0.226481 4.48064 0.207385 4.42401 0.190941 4.36699C0.174497 4.3101 0.160838 4.25294 0.149831 4.19566C0.138957 4.13837 0.130735 4.08095 0.125165 4.02353C0.119728 3.96597 0.116943 3.90842 0.116943 3.85087C0.116943 3.79331 0.119728 3.73576 0.125165 3.67834C0.130735 3.62078 0.138957 3.56336 0.149831 3.50607C0.160838 3.44879 0.174497 3.39176 0.190941 3.33474C0.207385 3.27785 0.226481 3.22109 0.248362 3.16473C0.27011 3.10824 0.294644 3.05201 0.321829 2.99618C0.349014 2.94035 0.378852 2.88492 0.411342 2.82989C0.443832 2.77472 0.478841 2.72008 0.516636 2.66585C0.554298 2.61174 0.594479 2.55803 0.637313 2.50485C0.680146 2.45168 0.7255 2.39903 0.773373 2.34705C0.821113 2.29493 0.871372 2.24348 0.924152 2.19282C0.976931 2.14203 1.03197 2.0919 1.08952 2.04257C1.14707 1.99324 1.20688 1.94457 1.26908 1.8967C1.33127 1.84882 1.39559 1.80175 1.46229 1.7556C1.52886 1.70931 1.59769 1.66396 1.66864 1.6194C1.73971 1.57498 1.81265 1.53135 1.88784 1.48865C1.96303 1.44608 2.04008 1.40431 2.11925 1.3636C2.19829 1.32302 2.27931 1.28323 2.3622 1.24464C2.44508 1.20592 2.52982 1.16839 2.61628 1.13179C2.70274 1.09532 2.79093 1.05991 2.88084 1.02557C2.97062 0.991354 3.06212 0.958201 3.15508 0.926241C3.24818 0.894282 3.3426 0.863383 3.43861 0.833811C3.53448 0.804238 3.63182 0.775859 3.73048 0.748806C3.82915 0.721621 3.92914 0.695761 4.03019 0.671096C4.13137 0.646562 4.23361 0.623223 4.33692 0.601209C4.44036 0.579196 4.54472 0.558376 4.65002 0.539014C4.75531 0.519653 4.86153 0.501618 4.96855 0.484908C5.0757 0.468199 5.18351 0.452816 5.29199 0.438892C5.40047 0.424835 5.50961 0.412237 5.61941 0.400965C5.72908 0.389826 5.83928 0.37988 5.94988 0.371525C6.06061 0.363038 6.17161 0.35601 6.283 0.350307C6.39426 0.344738 6.50579 0.340494 6.61758 0.337709C6.72937 0.334792 6.84116 0.333466 6.95295 0.333466C7.06488 0.333466 7.17667 0.334792 7.28846 0.337709C7.40012 0.340494 7.51165 0.344738 7.62304 0.350307C7.73444 0.35601 7.84543 0.363038 7.95603 0.371525C8.06676 0.37988 8.17696 0.389826 8.28663 0.400965C8.3963 0.412237 8.50544 0.424835 8.61405 0.438892C8.72253 0.452816 8.83034 0.468199 8.93736 0.484908C9.04438 0.501618 9.1506 0.519653 9.25603 0.539014C9.36132 0.558376 9.46568 0.579196 9.56899 0.601209C9.67243 0.623223 9.77467 0.646562 9.87572 0.671096C9.9769 0.695761 10.0768 0.721621 10.1754 0.748806C10.2741 0.775859 10.3714 0.804238 10.4674 0.833811C10.5633 0.863383 10.6579 0.894282 10.7508 0.926241C10.8439 0.958201 10.9353 0.991354 11.0252 1.02557C11.1151 1.05991 11.2033 1.09532 11.2898 1.13179C11.3762 1.16839 11.4608 1.20592 11.5438 1.24464C11.6267 1.28323 11.7076 1.32302 11.7868 1.3636C11.8658 1.40431 11.943 1.44608 12.0182 1.48865C12.0933 1.53135 12.1663 1.57498 12.2373 1.6194C12.3082 1.66396 12.377 1.70931 12.4438 1.7556C12.5103 1.80175 12.5748 1.84882 12.637 1.8967C12.699 1.94457 12.759 1.99324 12.8164 2.04257C12.8739 2.0919 12.9291 2.14203 12.9818 2.19282C13.0345 2.24348 13.0848 2.29493 13.1327 2.34705C13.1805 2.39903 13.2259 2.45168 13.2686 2.50485C13.3114 2.55803 13.3517 2.61174 13.3894 2.66585C13.4271 2.72008 13.4622 2.77472 13.4947 2.82989C13.5272 2.88492 13.5569 2.94035 13.5841 2.99618C13.6113 3.05201 13.6358 3.10824 13.6577 3.16473C13.6794 3.22109 13.6987 3.27785 13.715 3.33474C13.7314 3.39176 13.7451 3.44879 13.7561 3.50607C13.7671 3.56336 13.7753 3.62078 13.7807 3.67834C13.7863 3.73576 13.789 3.79331 13.789 3.85087Z"
                                                                                stroke="white" stroke-width="2"
                                                                                stroke-linecap="round"
                                                                                stroke-linejoin="round"
                                                                                mask="url(#path-14-inside-1_2_1138)" />
                                                                        </g>
                                                                        <path
                                                                            d="M12.9405 9.08978C12.9199 9.09655 12.8991 9.10251 12.8776 9.10795C12.8563 9.11339 12.8344 9.11816 12.8122 9.12227M12.9405 9.08978L12.7999 9.05557L12.8122 9.12227M12.9405 9.08978C12.9609 9.08315 12.9808 9.07586 13 9.0679C13.0193 9.06008 13.038 9.05159 13.0559 9.04257C13.0738 9.03356 13.0909 9.02414 13.1073 9.01406C13.1238 9.00398 13.1393 8.99351 13.154 8.9825C13.1687 8.97163 13.1825 8.96022 13.1954 8.94842L12.9405 9.08978ZM12.8122 9.12227C12.79 9.12639 12.7676 9.12983 12.7449 9.13262M12.8122 9.12227L12.7999 9.05558C12.8206 9.05172 12.8411 9.04726 12.8609 9.04222L12.861 9.04219C12.8811 9.0371 12.9004 9.03156 12.9193 9.02535L12.9195 9.02527C12.9384 9.01915 12.9566 9.01246 12.9741 9.00522L12.9745 9.00507L12.9745 9.00507C12.9921 8.99791 13.0091 8.99017 13.0253 8.98199C13.0418 8.9737 13.0572 8.96519 13.0719 8.95623C13.0867 8.94716 13.1004 8.93785 13.1134 8.92818L13.1137 8.92794L13.1137 8.92794C13.1265 8.9185 13.1384 8.90863 13.1495 8.89844C13.1606 8.88824 13.1708 8.87783 13.1799 8.86736L13.18 8.86732C13.1894 8.85651 13.1975 8.84611 13.2043 8.83587L13.2046 8.83548C13.2118 8.82477 13.2181 8.81394 13.2235 8.80311C13.2287 8.79276 13.233 8.78213 13.2365 8.77131L13.2996 8.79173L13.2365 8.77131C13.24 8.76046 13.2426 8.7498 13.2443 8.73942L13.3113 8.75016L13.2443 8.73952C13.246 8.72856 13.2469 8.71807 13.2469 8.70773C13.2469 8.69736 13.246 8.68673 13.2443 8.6758L12.7449 9.13262M12.7449 9.13262L12.7367 9.06528L12.7449 9.13262ZM12.7449 9.13262C12.7221 9.1354 12.6991 9.13752 12.6761 9.13885C12.653 9.14031 12.6299 9.14097 12.6067 9.14097C12.5835 9.14097 12.5604 9.14031 12.5373 9.13885C12.5143 9.13752 12.4913 9.1354 12.4685 9.13262M12.7449 9.13262L12.7366 9.06529C12.7151 9.06791 12.6937 9.06989 12.6722 9.07113L12.6722 9.07113L12.6718 9.07115C12.6503 9.07251 12.6286 9.07314 12.6067 9.07314C12.5848 9.07314 12.5631 9.07251 12.5416 9.07115L12.5416 9.07115L12.5412 9.07113C12.5197 9.06989 12.4983 9.06791 12.4768 9.06529M12.4685 9.13262L12.4768 9.06529M12.4685 9.13262C12.4458 9.12983 12.4233 9.12639 12.4011 9.12227C12.379 9.11816 12.3571 9.11339 12.3358 9.10795M12.4685 9.13262L12.4767 9.06528L12.3358 9.10795M12.4768 9.06529C12.4554 9.06267 12.4343 9.05943 12.4135 9.05558C12.3928 9.05172 12.3723 9.04726 12.3525 9.04222L12.3524 9.04219C12.3322 9.03707 12.3128 9.03155 12.2942 9.02539L12.2942 9.02539L12.2939 9.02527C12.275 9.01915 12.2568 9.01246 12.2393 9.00522L12.2393 9.00522L12.2388 9.00501C12.2213 8.99793 12.2044 8.99022 12.1881 8.98199C12.1714 8.97362 12.156 8.96515 12.1417 8.95636L12.1415 8.95623C12.1267 8.94716 12.113 8.93785 12.1 8.92818L12.0997 8.92794C12.0869 8.9185 12.075 8.90863 12.0639 8.89844C12.0529 8.88834 12.0427 8.87793 12.0333 8.86734C12.0239 8.85645 12.0158 8.84592 12.0087 8.83548L11.9525 8.87349C11.9438 8.86037 11.9359 8.84697 11.9292 8.83344C11.9224 8.81992 11.9168 8.80613 11.9123 8.7922L12.4768 9.06529ZM12.3358 9.10795C12.3143 9.10251 12.2933 9.09655 12.2729 9.08978L12.3358 9.10795ZM11.9021 8.66516L11.9691 8.6759C11.9708 8.66553 11.9734 8.65487 11.9769 8.64402C11.9803 8.63335 11.9846 8.62276 11.99 8.61198L11.9292 8.58188M11.9021 8.66516L12.1575 8.37275C12.1396 8.38177 12.1224 8.39132 12.1061 8.40126M11.9021 8.66516C11.9044 8.6511 11.9078 8.63705 11.9123 8.62312C11.9168 8.6092 11.9224 8.59554 11.9292 8.58188M11.9021 8.66516L12.2729 8.32554M11.9292 8.58188C11.9359 8.56835 11.9438 8.55496 11.9525 8.54183M11.9292 8.58188L11.9899 8.61222C11.9953 8.60137 12.0017 8.5904 12.009 8.57946L11.9525 8.54183M11.9525 8.54183L12.0087 8.57985C12.0158 8.56941 12.0239 8.55888 12.0333 8.54799C12.0427 8.53739 12.0529 8.52699 12.0639 8.51689C12.0748 8.50686 12.0868 8.49703 12.1 8.48715C12.113 8.47748 12.1267 8.46816 12.1415 8.4591L12.1061 8.40126M11.9525 8.54183C11.9614 8.5287 11.9714 8.51597 11.9822 8.50337C11.9932 8.49091 12.0052 8.47871 12.018 8.46691C12.0309 8.4551 12.0447 8.44383 12.0594 8.43282C12.0741 8.42182 12.0896 8.41134 12.1061 8.40126M12.1061 8.40126L12.1414 8.45918C12.1561 8.45024 12.1717 8.44157 12.1881 8.43333C12.2044 8.4251 12.2213 8.41739 12.2388 8.41031L12.2388 8.41032L12.2393 8.4101C12.2566 8.40295 12.2749 8.39635 12.2942 8.38994L12.2729 8.32554M12.2729 8.32554C12.2933 8.31891 12.3143 8.31281 12.3358 8.30737C12.3571 8.30194 12.379 8.29716 12.4011 8.29305C12.4233 8.28894 12.4458 8.28549 12.4685 8.28271M12.2729 8.32554L13.1954 8.46691C13.1825 8.4551 13.1687 8.44383 13.154 8.43282C13.1393 8.42182 13.1238 8.41134 13.1073 8.40126M12.2729 8.32554L12.2939 8.39006C12.3129 8.38386 12.3325 8.37818 12.3524 8.37313L12.3525 8.37311C12.3723 8.36806 12.3928 8.3636 12.4135 8.35975C12.4343 8.3559 12.4554 8.35266 12.4768 8.35003L12.4685 8.28271M12.2729 8.32554L12.6761 8.27647M12.4685 8.28271L12.4767 8.35004C12.498 8.34745 12.5196 8.34557 12.5416 8.34417L12.5373 8.27647M12.4685 8.28271C12.4913 8.27992 12.5143 8.27793 12.5373 8.27647M12.5373 8.27647C12.5604 8.27515 12.5835 8.27435 12.6067 8.27435C12.6299 8.27435 12.653 8.27515 12.6761 8.27647M12.5373 8.27647L12.5412 8.3442C12.5633 8.34293 12.585 8.34219 12.6067 8.34219C12.6284 8.34219 12.6501 8.34293 12.6722 8.3442L12.6761 8.27647M12.6761 8.27647L12.6718 8.34417C12.6938 8.34557 12.7154 8.34745 12.7367 8.35004L12.7449 8.28271C12.7676 8.28549 12.79 8.28894 12.8122 8.29305L12.7999 8.35975C12.8206 8.3636 12.8411 8.36806 12.8609 8.37311L12.861 8.37313C12.8808 8.37814 12.9001 8.3838 12.9194 8.39002C12.9387 8.39641 12.9569 8.40298 12.9741 8.4101L12.9741 8.4101L12.9745 8.41025C12.9921 8.41741 13.0091 8.42515 13.0253 8.43333C13.0416 8.44151 13.0571 8.45019 13.0722 8.4593L13.1073 8.40126M13.1073 8.40126C13.0909 8.39132 13.0738 8.38177 13.0559 8.37275L13.2235 8.61222C13.2181 8.60138 13.2118 8.59055 13.2046 8.57985L13.2043 8.57946L13.2043 8.57946C13.1975 8.56921 13.1894 8.55882 13.18 8.548L13.1799 8.54797C13.1708 8.5375 13.1606 8.52709 13.1495 8.51689C13.1386 8.50686 13.1266 8.49703 13.1134 8.48715C13.1004 8.47748 13.0867 8.46816 13.0719 8.4591L13.1073 8.40126Z"
                                                                            stroke="white" stroke-width="0.135666"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                        <path
                                                                            d="M13.0359 9.42367L13.0407 9.46991C13.0726 9.46661 13.1048 9.46485 13.1372 9.46485C13.1696 9.46485 13.2017 9.46661 13.2336 9.46991L13.2384 9.42367L13.2334 9.46989C13.2652 9.47329 13.2959 9.47832 13.3256 9.48495L13.3256 9.48495L13.3258 9.48499C13.3554 9.49147 13.3834 9.49955 13.4099 9.50898L13.4255 9.46518L13.4099 9.50896C13.4362 9.51833 13.4603 9.52896 13.4823 9.54068L13.5041 9.49966L13.4823 9.54068C13.5041 9.55231 13.5232 9.56484 13.5398 9.57804L13.5687 9.54169L13.5395 9.57782C13.5561 9.59128 13.5694 9.60467 13.5798 9.6181C13.5904 9.63179 13.5978 9.64509 13.6026 9.65796C13.6074 9.67096 13.6096 9.68354 13.6096 9.69592C13.6096 9.70846 13.6074 9.72103 13.6026 9.73402L13.6462 9.75016L13.6026 9.73391C13.5978 9.74671 13.5904 9.76004 13.5798 9.77375C13.5694 9.78727 13.556 9.80074 13.5396 9.8139L13.5687 9.85015L13.5398 9.8138C13.5232 9.82701 13.5041 9.83953 13.4823 9.85117C13.4603 9.86288 13.4361 9.87355 13.4097 9.88309L13.4255 9.9268L13.4099 9.883C13.3835 9.89239 13.3555 9.90037 13.3256 9.90702L13.3256 9.90703C13.2961 9.91363 13.2653 9.91854 13.2334 9.92196C13.2017 9.92535 13.1697 9.927 13.1372 9.927C13.1047 9.927 13.0725 9.92535 13.0408 9.92196C13.009 9.91854 12.9782 9.91363 12.9487 9.90703C12.9189 9.90037 12.8907 9.89238 12.8643 9.883L12.8488 9.9268L12.8646 9.88309C12.8382 9.87355 12.814 9.86288 12.792 9.85117L12.7701 9.89219M13.0359 9.42367L13.0408 9.46989C13.0091 9.47329 12.9783 9.47832 12.9487 9.48495L12.9485 9.48499L12.9485 9.48499C12.919 9.49147 12.8909 9.49956 12.8643 9.50898L12.8488 9.46518M13.0359 9.42367C13.0025 9.42725 12.97 9.43256 12.9386 9.43958C12.9071 9.44648 12.8772 9.4551 12.8488 9.46518M13.0359 9.42367L12.6281 9.75016M12.8488 9.46518L12.8644 9.50896C12.8381 9.51833 12.814 9.52896 12.792 9.54068L12.7701 9.49966M12.8488 9.46518C12.8205 9.47526 12.7943 9.48679 12.7701 9.49966M12.7701 9.49966L12.7921 9.54063C12.7702 9.55234 12.7511 9.56486 12.7348 9.57794L12.7057 9.54169M12.7701 9.49966C12.7461 9.51252 12.7245 9.52658 12.7057 9.54169M12.7057 9.54169L12.7348 9.57792C12.7181 9.59132 12.7048 9.60468 12.6945 9.6181C12.6839 9.63179 12.6765 9.64509 12.6717 9.65796C12.6669 9.67096 12.6646 9.68354 12.6646 9.69592C12.6646 9.70846 12.6669 9.72104 12.6717 9.73402L12.6281 9.75016M12.7057 9.54169C12.6867 9.55695 12.6707 9.57286 12.6577 9.5897C12.6447 9.60654 12.6347 9.62391 12.6281 9.64182C12.6215 9.65972 12.6182 9.67775 12.6182 9.69592C12.6182 9.71422 12.6215 9.73226 12.6281 9.75016M12.6281 9.75016L12.6717 9.73391C12.6764 9.74671 12.6839 9.76004 12.6945 9.77375C12.7049 9.78726 12.7182 9.80069 12.7347 9.8138L12.7348 9.8139C12.7511 9.82698 12.7702 9.83951 12.7921 9.85122L12.7701 9.89219M12.7701 9.89219C12.7461 9.87933 12.7245 9.86527 12.7057 9.85015L13.3357 9.95239C13.3043 9.95942 13.2718 9.96459 13.2384 9.96818C13.205 9.97176 13.1713 9.97348 13.1372 9.97348C13.1031 9.97348 13.0693 9.97176 13.0359 9.96818C13.0025 9.96459 12.97 9.95942 12.9386 9.95239C12.9071 9.94537 12.8772 9.93688 12.8488 9.9268C12.8205 9.91659 12.7943 9.90505 12.7701 9.89219Z"
                                                                            stroke="white" stroke-width="0.0929646"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round" />
                                                                    </svg>

                                                                    <div class="col-7 text-end">
                                                                        {{-- <span class="greater-90">&#62;90 C</span>
                                                                        --}}
                                                                        <span class="spa-num" style="font-size: 25px; "
                                                                            id="overspeed">0</span>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <span
                                                                style="color:white;background: transparent; border-radius: 8px; display: inline-block;  padding: 0.25rem;   margin-top: -35px;    margin-left: 40px;">
                                                                {{ __('messages.number_of_events') }}</span>
                                                            <!--end::Heading-->

                                                        </div>
                                                        <!--end::Body-->
                                                    </div>
                                                    <!--end::Engage widget 1-->
                                                </div>
                                            </div>
                                            <div class="text-center  mb-2 col-md-4">
                                                <h6 style="width: 80px;">Operators</h6>
                                                <h2 class="p-2" style="color: red;" id="overspeed_operators"> 0</h2>
                                                <span data-toggle="modal" data-target="#eventsLocationModal"
                                                    onclick="overspeedLocations()"
                                                    class="p-2 btn btn-warning">{{ __('messages.location') }}</span>

                                                <span onclick="showHeatMap()"
                                                    class="p-1 btn btn-danger mt-3">{{ __('messages.heat_map') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{--
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="eventsLocationModal" tabindex="-1" role="dialog"
            aria-labelledby="eventsLocationModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="eventsLocationModalLabel">{{ __('messages.location') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <i aria-hidden="true" class="ki ki-close"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div id="map" style="height: 470px;cursor: crosshair;"></div>

                    </div>
                    {{-- <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold"
                            data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary font-weight-bold">Save changes</button>
                    </div> --}}
                </div>
            </div>
        </div>

        <div class="modal fade" id="heatMapModal" tabindex="-1" aria-labelledby="heatMapModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="heatMapModalLabel">{{ __('messages.heat_map') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Placeholder for the heatmap -->
                        <div id="chart_10" style="width: 100%; height: 400px;"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.8.0/dist/leaflet.css"
            integrity="sha512-hoalWLoI8r4UszCkZ5kL8vayOGVae1oxXe/2A4AO6J9+580uKHDO3JdHb7NzwwzK5xr/Fs0W40kiNHxM9vyTtQ=="
            crossorigin="" />
        <script src="https://unpkg.com/leaflet@1.8.0/dist/leaflet.js"
            integrity="sha512-BB3hKbKWOc9Ez/TAwyWxNXeoV9c1v6FIeYiBieIWkpLjauysF18NzgR1MBNBXf8/KABdlkX68nAhlwcDFLGPCQ=="
            crossorigin=""></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.37.1/apexcharts.min.js"></script>

        <script type="text/javascript">
            $("#historical_main_menu").addClass("menu-item-open");
            $("#historical_stats_main_menu").addClass("menu-item-open");
            $("#historical_stats_control_menu").addClass("menu-item-active");
            $("#historical_stats_control_menu .menu-text").addClass("text-light");

            var leaflet = L.map('map', {
                center: [-16.887074, -64.709964],
                zoom: 9,
                fullscreenControl: true,
            })

            var leafletTitleLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(leaflet);
            var Stadia_AlidadeSmoothDark = L.tileLayer(
                'https://tiles.stadiamaps.com/tiles/alidade_smooth_dark/{z}/{x}/{y}{r}.png?api_key=d289f31a-a71d-4025-9b8d-c4716090f011', {
                // 'Stadia-Auth':'d289f31a-a71d-4025-9b8d-c4716090f011',
                attribution: '© <a href="https://stadiamaps.com/">Stadia Maps</a>, © <a href="https://openmaptiles.org/">OpenMapTiles</a> © <a href="http://openstreetmap.org">OpenStreetMap</a> contributors'
            });
            var osm = L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"),
                mqi = L.tileLayer("https://{s}.mqcdn.com/tiles/1.0.0/sat/{z}/{x}/{y}.png", {
                    subdomains: ['otile1', 'otile2', 'otile3', 'otile4']
                });

            $("#search").on('click', function () {
                getAlarms()
                idle_operators()
            });

            status()

            function status() {
                $.ajax({
                    url: "{{ url('admin/historical/stats/control/status') }}",
                    method: "GET",
                    dataType: "json",
                    success: function (data) {

                        $("#working_count").html(data.moving)
                        $("#idling_count").html(data.idle)
                        $("#in_active_count").html((data.inActive + data.stopped))
                        $("#maintenance_count").html(data.maintenance)
                        $("#transit_count").html(data.in_transit)
                        $("#no_data_count").html(data.no_data)

                        var labels = [];
                        var values = [];
                        for (let property in data) {
                            var modifiedProperty = property.replace(/_/g, ' ');
                            modifiedProperty = modifiedProperty.charAt(0).toUpperCase() + modifiedProperty.slice(1);
                            if (modifiedProperty == "Moving") {
                                labels.push("Working");
                                values.push(data[property]);
                            } else if (modifiedProperty == "Idle") {
                                labels.push("Idling");
                                values.push(data[property]);
                            } else if (modifiedProperty == "InActive") {
                                labels.push("Shutdown");
                                values.push(data[property]);
                            } else if (modifiedProperty == "Transit") {
                                labels.push("Transit");
                                values.push(data[property]);
                            } else if (modifiedProperty == "No data") {
                                labels.push("No Data");
                                values.push(data[property]);
                            }
                        }
                        labels.push("Maintenance");
                        values.push(data.maintenance);


                        var chart = new ApexCharts(document.querySelector("#statusChart"), {
                            series: values,
                            chart: {
                                width: 400,
                                height: 250,
                                type: "donut",
                            },
                            colors: ["#8c6d73", "#dddbdc", "#6b869b", "#d70504", "#98b6b0", "#d7d29f"],
                            plotOptions: {
                                pie: {
                                    donut: {
                                        labels: {

                                        }
                                    }
                                }
                            },
                            labels: [
                                '<div class="d-inline-block p-2" style="background-color: #8c6d73;"><span class="fs-5 bold-20 d-inline-block ">' +
                                data.moving + ' </span>&nbsp;{{ __('messages.working') }}</div>',
                                '<div class="d-inline-block p-2" style="background-color: #dddbdc;"><span class="fs-5 bold-20 d-inline-block ">' +
                                data.idle + ' </span>&nbsp;{{ __('messages.status_idling') }}</div>',
                                '<div class="d-inline-block p-2" style="background-color: #6b869b;"><span class="fs-5 bold-20 d-inline-block ">' +
                                data.shutdown + ' </span>&nbsp;{{ __('messages.shutdown') }}</div>',
                                '<div class="d-inline-block p-2" style="  background-color: #d70504;"><span class="fs-5 bold-20 d-inline-block ">' +
                                data.maintenance +
                                ' </span>&nbsp;{{ __('messages.in_maintenance') }}</div>',
                                '<div class="d-inline-block p-2" style="  background-color: #98b6b0;"><span class="fs-5 bold-20 d-inline-block ">' +
                                data.transit + ' </span>&nbsp;{{ __('messages.in_transit') }}</div>',
                                '<div class="d-inline-block p-2" style="  background-color: #d7d29f;"><span class="fs-5 bold-20 d-inline-block ">' +
                                data.no_data + ' </span>&nbsp;{{ __('messages.no_data') }}</div>'
                            ],
                            dataLabels: {
                                enabled: true,
                                formatter: function (val, opts) {
                                    return val.toFixed(0) + '%';
                                },
                                style: {
                                    fontSize: '14px',
                                    fontWeight: 'bold'
                                }
                            },
                            tooltip: {
                            },
                            legend: {
                                show: true,
                            }
                        });
                        chart.render();
                        var total_fleet = data.moving + data.idle + data.maintenance + data.transit + data.no_data +
                            data.shutdown
                        $("#total-fleet-status").html("<h2 class='px-5'>" + (total_fleet) +
                            "</h2>{{ __('messages.forklifts') }}")
                        chart.updateSeries([data.moving, data.idle, data.shutdown, data.maintenance, data.transit,
                        data.no_data
                        ]);
                    }
                });

            }

            operator();

            function operator() {
                $.ajax({
                    url: "{{ url('admin/historical/stats/control/operator') }}",
                    method: "GET",
                    dataType: "json",
                    success: function (data) {
                        // Update the total operators count
                        $("#total-fleet-operator").html("<h2 class='px-5'>" + data.total_operators + "</h2>{{ __('messages.operators') }}");

                        // Define labels and values for the chart
                        var labels = [
                            '<div class="d-inline-block p-2" style="background-color: #6b869b;"><span class="fs-5 bold-20 d-inline-block">' +
                            data.average_active_operators + ' </span>&nbsp;{{ __('messages.active_operators') }}</div>',
                            '<div class="d-inline-block p-2" style="background-color: #8c6d73;"><span class="fs-5 bold-20 d-inline-block">' +
                            data.average_non_active_operators + ' </span>&nbsp;{{ __('messages.not_active_operators') }}</div>'
                        ];

                        var values = [data.average_active_operators, data.average_non_active_operators];
                        var colors = ['#6b869b', '#8c6d73'];

                        // Render the chart
                        var chart = new ApexCharts(document.querySelector("#operatorChart"), {
                            series: values,
                            chart: {
                                width: 400,
                                height: 250,
                                type: "donut",
                            },
                            colors: colors,
                            plotOptions: {
                                pie: {
                                    donut: {
                                        labels: {
                                            show: true,
                                            total: {
                                                show: true,
                                                label: 'Total Operators',
                                                formatter: function (w) {
                                                    return data.total_operators;
                                                }
                                            }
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
                                    fontSize: '14px',
                                    fontWeight: 'bold'
                                }
                            },
                            tooltip: {
                                enabled: true,
                                y: {
                                    formatter: function (val) {
                                        return val + ' operators';
                                    }
                                }
                            },
                            legend: {
                                show: true,
                                position: 'bottom',
                                horizontalAlign: 'center',
                                fontSize: '14px',
                                markers: {
                                    width: 12,
                                    height: 12,
                                    radius: 12,
                                },
                                itemMargin: {
                                    horizontal: 10,
                                    vertical: 5
                                }
                            }
                        });

                        chart.render();

                        // Update the chart series with the latest data
                        chart.updateSeries([data.average_active_operators, data.average_non_active_operators]);
                    }
                });
            }

            // ignition()

            // function ignition() {
            //     $.ajax({
            //         url: "{{ url('/admin/stats/control/ignition') }}",
            //         method: "GET",
            //         dataType: "json",
            //         success: function (data) {
            //             var labels = [];
            //             var values = [];
            //             for (let property in data[0]) {
            //                 if (property == "moving")
            //                     labels.push("{{ __('messages.working') }}");
            //                 if (property == "idle")
            //                     labels.push("{{ __('messages.status_idling') }}");
            //                 // if (property == "maintenance_on")
            //                 //     labels.push("{{ __('messages.maintenance') }}");
            //                 // values.push(data[0][property]);
            //             }

            //             // Get the canvas element
            //             var ctx = document.getElementById('ignitionOnChart').getContext('2d');

            //             // Create the chart
            //             var myChart = new Chart(ctx, {
            //                 type: 'bar',
            //                 data: {
            //                     labels: labels,
            //                     datasets: [{
            //                         data: values,
            //                         // url: "{{ url('/stats/control/ignition') }}",
            //                         label: "{{ __('messages.switched_on') }}",
            //                         backgroundColor: '#f9c95b',
            //                     }]
            //                 },
            //                 options: {
            //                     indexAxis: 'y',
            //                     responsive: false,
            //                     plugins: {
            //                         tooltip: {
            //                             callbacks: {
            //                                 label: function (context) {
            //                                     return context.label + ": " + context.parsed.x;
            //                                 }
            //                             }
            //                         }
            //                     },
            //                     scales: {
            //                         y: {
            //                             beginAtZero: true,
            //                             grid: {
            //                                 display: false
            //                             },
            //                             title: {
            //                                 display: false,
            //                                 text: "{{ __('messages.status') }}"
            //                             },
            //                             ticks: {
            //                                 crossAlign: "far",
            //                             },
            //                         },
            //                         x: {
            //                             grid: {
            //                                 display: false
            //                             },
            //                             title: {
            //                                 display: true,
            //                                 text: "{{ __('messages.number_of_cases') }}"
            //                             },
            //                             ticks: {
            //                                 precision: 0
            //                             }
            //                         }
            //                     },
            //                 }
            //             });

            //             var labels = [];
            //             var values = [];

            //             for (let property in data[1]) {
            //                 if (property == "moving_off")
            //                     labels.push("{{ __('messages.transit') }}");
            //                 if (property == "stopped")
            //                     labels.push("{{ __('messages.available') }}");
            //                 if (property == "maintenance_off")
            //                     labels.push("{{ __('messages.maintenance') }}");
            //                 values.push(data[1][property]);
            //             }


            //             // Get the canvas element
            //             var ctx = document.getElementById('ignitionOffChart').getContext('2d');

            //             // Create the chart
            //             var myChart = new Chart(ctx, {
            //                 type: 'bar',
            //                 data: {
            //                     labels: labels,
            //                     datasets: [{
            //                         data: values,
            //                         label: "{{ __('messages.off') }}",
            //                         backgroundColor: '#8c6d73',
            //                     }]
            //                 },
            //                 options: {
            //                     indexAxis: 'y',
            //                     responsive: false,
            //                     plugins: {
            //                         tooltip: {
            //                             callbacks: {
            //                                 label: function (context) {
            //                                     return context.label + ": " + context.parsed.x;
            //                                 }
            //                             }
            //                         }
            //                     },
            //                     scales: {
            //                         y: {
            //                             beginAtZero: true,
            //                             grid: {
            //                                 display: false
            //                             },
            //                             title: {
            //                                 display: false,
            //                                 text: "{{ __('messages.status') }}"
            //                             },
            //                             ticks: {
            //                                 crossAlign: "far",
            //                             },
            //                         },
            //                         x: {
            //                             grid: {
            //                                 display: false
            //                             },
            //                             ticks: {
            //                                 precision: 0
            //                             },
            //                             title: {
            //                                 display: true,
            //                                 text: "{{ __('messages.number_of_cases') }}"
            //                             },
            //                         }
            //                     }
            //                 }
            //             });

            //         }
            //     });
            // }


            idle_operators()
            function idle_operators() {

                $.ajax({
                    url: "{{ url('admin/historical/stats/working/hours') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
                    method: "GET",
                    dataType: "json",
                    success: function (data) {
                        $("#working_hours").html((parseFloat(data.working_hours) || 0).toFixed(1) + " Hrs");
                        $("#displacement_hours").html((parseFloat(data.displacement_hours) || 0).toFixed(1) + " Hrs");
                        $("#traveling_hours").html((parseFloat(data.traveling_hours) || 0).toFixed(1) + " Hrs");
                    }
                })


                $.ajax({
                    url: "{{ url('admin/historical/stats/operator/idling') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
                    method: "GET",
                    dataType: "json",
                    success: function (data) {

                        var html = '';
                        if (data.length > 0) {
                            data.forEach((element, index) => {
                                if (index < 5) {
                                    html += '<tr>';
                                    html += '<th>' + element.name + '</th>';
                                    html += '<td>' + element.idle + '</td>';
                                    html += '</tr>';
                                }
                            });
                        } else {
                            html = '<tr><td colspan="2">No Operators</td></tr>';
                        }
                        $("#operatorsIdling").html(html);
                    }
                });
            }


            getAlarms();
            // setInterval(getAlarms, 5000);


            var allAlarms = [];

            function getAlarms() {
                $.ajax({
                    url: "{{ url('admin/historical/stats/events/locations') }}" + "/" + $("#from").val() + "/" + $("#to").val(),
                    method: "GET",
                    dataType: "json",
                    success: function (data) {

                        allAlarms = data

                        $("#acceleration").html(data.hardAcceleration ? data.hardAcceleration.length : 0)
                        $("#braking").html(data.hardBraking ? data.hardBraking.length : 0)
                        $("#impacts").html(data.impacts ? data.impacts.length : 0)
                        $("#overspeed").html(data.OverSpeed ? data.OverSpeed.length : 0)


                        $("#hardBreaking_operators").html(data.hardBreaking_operators)
                        $("#harshAcceleration_operators").html(data.harshAcceleration_operators)
                        $("#impacts_operators").html(data.impacts_operators)
                        $("#overspeed_operators").html(data.overspeed_operators)

                        leaflet.eachLayer(function (layer) {
                            leaflet.removeLayer(layer);
                            if (layer !== leafletTitleLayer) { }
                        });

                        leafletTitleLayer.addTo(leaflet)
                        // L.control.layers(baseMaps).addTo(leaflet);

                        addGeofences(data.geofences)
                    }
                });
            }


            function addGeofences(geofences) {
                // console.log(geofences);

                if (geofences !== undefined) {

                    geofences.forEach(element => {

                        // Sample geofence data
                        var geofenceData = element

                        // Check if the geofence is a polygon and has defined coordinates
                        if (geofenceData.type === "POLYGON" && Array.isArray(geofenceData.latLongs) &&
                            geofenceData.latLongs.length >= 3) {
                            // Initialize Leaflet map


                            // Create a polygon using the latLongs coordinates
                            const polygon = L.polygon(geofenceData.latLongs).addTo(leaflet);

                            // You can customize the polygon style if needed
                            polygon.setStyle({
                                color: 'blue',
                                fillColor: 'lightblue',
                                fillOpacity: 0.4
                            });

                            // Add a popup with the geofence name
                            // polygon.bindPopup(geofenceData.name).openPopup();
                        } else {
                            console.log(
                                'Geofence is not a valid polygon or does not have defined coordinates.'
                            );
                        }


                    });
                }
            }


            // Define a custom red marker icon
            const redIcon = L.divIcon({
                className: 'custom-icon',
                html: '<div style="background-color: red; width: 3px; height: 3px; border-radius: 50%;"></div>',
                iconSize: [20, 20],
                iconAnchor: [10, 10],
                popupAnchor: [-8, -8],
            });

            function brakingLocations() {


                leaflet.eachLayer(function (layer) {
                    // Check if the layer is a polygon
                    // if (layer instanceof L.Polygon && layer !== leafletTitleLayer) {
                    //     // Do nothing or handle polygons differently if needed
                    // } else {
                    //     // Remove the layer if it's not a polygon
                    // }
                    leaflet.removeLayer(layer);
                });
                leafletTitleLayer.addTo(leaflet)
                addGeofences(allAlarms.geofences)

                if (allAlarms.hardBraking !== undefined && allAlarms.hardBraking.length != 0) {

                    allAlarms.hardBraking.forEach((item) => {

                        if (item.latitude !== null && item.longitude !== null) {
                            const marker = L.marker([item.latitude, item.longitude], {
                                icon: redIcon
                            }).addTo(leaflet);

                            let operator_name = item?.operator?.name ?? 'No Operator';
                            // You can customize the marker icon and popup content as needed
                            marker.bindPopup(
                                `Operator: ${operator_name}<br>Forklift: ${item.forklift.make} - ${item.forklift.reg_no}<br>Speed: ${(item.speed * 1.85).toFixed(1)} kmh<br>Event Time: ${item.eventtime}`
                            );
                        }
                    });

                    leaflet.setView([allAlarms.hardBraking[0].latitude, allAlarms.hardBraking[0].longitude], 17);

                } else {
                    toastr.error('{{ __('messages.no_data_found') }}');
                }

                setTimeout(() => {
                    leaflet.invalidateSize();
                }, 1500);

            }

            function accelerationLocations() {

                leaflet.eachLayer(function (layer) {
                    // Check if the layer is a polygon
                    if (layer instanceof L.Polygon && layer !== leafletTitleLayer) {
                        // Do nothing or handle polygons differently if needed
                    } else {
                        // Remove the layer if it's not a polygon
                        leaflet.removeLayer(layer);
                    }
                });
                leafletTitleLayer.addTo(leaflet)
                addGeofences(allAlarms.geofences)

                if (allAlarms.hardAcceleration !== undefined && allAlarms.hardAcceleration.length != 0) {
                    allAlarms.hardAcceleration.forEach((item) => {

                        if (item.latitude !== null && item.longitude !== null) {
                            const marker = L.marker([item.latitude, item.longitude], {
                                icon: redIcon
                            }).addTo(leaflet);

                            let operator_name = item?.operator?.name ?? 'No Operator';
                            // You can customize the marker icon and popup content as needed
                            marker.bindPopup(
                                `Operator: ${operator_name}<br>Forklift: ${item.forklift.make} - ${item.forklift.reg_no}<br>Speed: ${(item.speed * 1.85).toFixed(1)} kmh<br>Event Time: ${item.eventtime}`
                            );
                        }
                    });

                    leaflet.setView([allAlarms.hardAcceleration[0].latitude, allAlarms.hardAcceleration[0].longitude], 17);

                } else {
                    toastr.error('{{ __('messages.no_data_found') }}');
                }
                setTimeout(() => {
                    leaflet.invalidateSize();
                }, 1500);

            }

            function impactLocations() {

                leaflet.eachLayer(function (layer) {
                    if (layer instanceof L.Polygon && layer !== leafletTitleLayer) {
                    } else {
                        leaflet.removeLayer(layer);
                    }
                });

                leafletTitleLayer.addTo(leaflet)
                addGeofences(allAlarms.geofences)

                if (allAlarms.impacts !== undefined && allAlarms.impacts.length != 0) {
                    allAlarms.impacts.forEach((item) => {
                        if (item.latitude !== null && item.longitude !== null) {
                            const marker = L.marker([item.latitude, item.longitude], {
                                icon: redIcon
                            }).addTo(leaflet);

                            let operator_name = item?.operator?.name ?? 'No Operator';
                            marker.bindPopup(
                                `Operator: ${operator_name}<br>Forklift: ${item.forklift.make} - ${item.forklift.reg_no}<br>Speed: ${(item.speed * 1.85).toFixed(1)} kmh<br>Event Time: ${item.eventtime}`
                            );
                        }
                    });

                    leaflet.setView([allAlarms.impacts[0].latitude, allAlarms.impacts[0].longitude], 17);


                } else {
                    toastr.error('{{ __('messages.no_data_found') }}');
                }
                setTimeout(() => {
                    leaflet.invalidateSize();
                }, 1500);
            }


            function overspeedLocations() {

                leaflet.eachLayer(function (layer) {
                    if (layer instanceof L.Polygon && layer !== leafletTitleLayer) {
                    } else {
                        leaflet.removeLayer(layer);
                    }
                });

                leafletTitleLayer.addTo(leaflet)
                addGeofences(allAlarms.geofences)

                if (allAlarms.OverSpeed !== undefined && allAlarms.OverSpeed.length != 0) {
                    allAlarms.OverSpeed.forEach((item) => {
                        if (item.latitude !== null && item.longitude !== null) {
                            const marker = L.marker([item.latitude, item.longitude], {
                                icon: redIcon
                            }).addTo(leaflet);

                            let operator_name = item?.operator?.name ?? 'No Operator';
                            marker.bindPopup(
                                `Operator: ${operator_name}<br>Forklift: ${item.forklift.make} - ${item.forklift.reg_no}<br>Speed: ${(item.speed * 1.85).toFixed(1)} kmh<br>Event Time: ${item.eventtime}`
                            );
                        }
                    });

                    leaflet.setView([allAlarms.OverSpeed[0].latitude, allAlarms.OverSpeed[0].longitude], 17);


                } else {
                    toastr.error('{{ __('messages.no_data_found') }}');
                }
                setTimeout(() => {
                    leaflet.invalidateSize();
                }, 1500);
            }

            function showHeatMap() {
                // console.log(allAlarms);

                if (allAlarms.hardAcceleration !== undefined && allAlarms.hardAcceleration.length !== 0) {
                    const heatmapData = processHeatMapData(allAlarms.hardAcceleration);
                    renderHeatMap(heatmapData);
                    $('#heatMapModal').modal('show');

                    if (allAlarms.hardBraking.length !== undefined && allAlarms.hardBraking.length !== 0) {
                        const heatmapData = processHeatMapData(allAlarms.hardBraking);
                        renderHeatMap(heatmapData);
                        $('#heatMapModal').modal('show');
                    }
                    if (allAlarms.impacts !== undefined && allAlarms.impacts.length != 0) {
                        const heatmapData = processHeatMapData(allAlarms.impacts);
                        renderHeatMap(heatmapData);
                        $('#heatMapModal').modal('show');
                    }
                    if (allAlarms.OverSpeed !== undefined && allAlarms.OverSpeed.length != 0) {
                        const heatmapData = processHeatMapData(allAlarms.OverSpeed);
                        renderHeatMap(heatmapData);
                        $('#heatMapModal').modal('show');
                    }
                } else {
                    toastr.error('{{ __('messages.no_data_found') }}');
                }
            }

            function processHeatMapData(harshAccelerationData) {
                const seriesMap = new Map();

                harshAccelerationData.forEach((item) => {
                    const eventDate = new Date(item.eventDetails.eventtime);
                    const dateKey = eventDate.toISOString().split('T')[0];
                    const operatorName = item?.operator?.name ?? 'No Operator';

                    // Ensure speed is a valid number, otherwise default to null
                    const speed = parseFloat(item.speed);
                    const processedSpeed = isNaN(speed) ? null : (speed * 1.85).toFixed(1);

                    if (!seriesMap.has(operatorName)) {
                        seriesMap.set(operatorName, {});
                    }

                    seriesMap.get(operatorName)[dateKey] = processedSpeed;
                });

                const categories = Array.from(seriesMap.keys());
                const series = [];

                const uniqueDates = new Set();
                seriesMap.forEach((operatorData) => {
                    Object.keys(operatorData).forEach((date) => uniqueDates.add(date));
                });

                Array.from(uniqueDates).sort().forEach((date) => {
                    const data = categories.map((operator) => {
                        return seriesMap.get(operator)[date] || null;
                    });
                    series.push({
                        name: date,
                        data: data
                    });
                });

                return { series, categories };
            }

            function renderHeatMap(data) {
                var options = {
                    series: data.series,
                    chart: {
                        height: 350,
                        type: 'heatmap',
                    },
                    plotOptions: {
                        heatmap: {
                            shadeIntensity: 0.5,
                            colorScale: {
                                ranges: [{
                                    from: -30,
                                    to: 5,
                                    name: 'low',
                                    color: '#00FF00'
                                },
                                {
                                    from: 6,
                                    to: 20,
                                    name: 'medium',
                                    color: '#0000FF'
                                },
                                {
                                    from: 21,
                                    to: 45,
                                    name: 'high',
                                    color: '#FFFF00'
                                },
                                {
                                    from: 46,
                                    to: 55,
                                    name: 'extreme',
                                    color: '#FF0000'
                                }]
                            }
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    xaxis: {
                        categories: data.categories,
                        // title: {
                        //     text: 'Operator'
                        // }
                    },
                    yaxis: {
                        categories: data.series.map((s) => s.name),
                        title: {
                            text: 'Date'
                        }
                    }
                };

                var chart = new ApexCharts(document.querySelector("#chart_10"), options);
                chart.render();
            }
        </script>
        @include('admin.includes.footer')
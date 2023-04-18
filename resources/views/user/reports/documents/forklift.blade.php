@include('user.include.sidebar')
@include('user.include.header')

<head>
    <base href="">
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Goeliftec| Dashboard</title>
    <meta name="description" content="Updates and statistics" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!--begin::Fonts-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.37.1/apexcharts.min.css">

    <!--end::Fonts-->
    <!--begin::Page Vendors Styles(used by this page)-->
    <link href="{{ asset('/assets/plugins/custom/fullcalendar/fullcalendar.bundle.css?v=7.0.5') }}" rel="stylesheet"
        type="text/css" />
    <!--end::Page Vendors Styles-->
    <!--begin::Global Theme Styles(used by all pages)-->
    <link href="{{ asset('/assets/plugins/global/plugins.bundle.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/plugins/custom/prismjs/prismjs.bundle.css?v=7.0.5') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('/assets/css/style.bundle.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/css/style.css') }}" rel="stylesheet" type="text/css" />

    <!--end::Global Theme Styles-->
    <!--begin::Layout Themes(used by all pages)-->
    <link href="{{ asset('/assets/css/themes/layout/header/base/light.css?v=7.0.5') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('/assets/css/themes/layout/header/menu/light.css?v=7.0.5') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('/assets/css/themes/layout/brand/light.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/assets/css/themes/layout/aside/light.css?v=7.0.5') }}" rel="stylesheet" type="text/css" />
    <!--end::Layout Themes-->
    <link rel="shortcut icon" href="{{ asset('/assets/media/logos/geoliftec-logo.png') }}" />


  
</head>
<div class="sec-header">
    <!--begin::Container-->
    <div class="container-fluid row d-flex align-items-stretch justify-content-between">
        <!--begin::Header Menu Wrapper-->
        <div class="col-md-9" id="kt_header_menu_wrapper">
            <!--begin::Header Menu-->
            <div id="kt_header_menu" class="d-flex h-100 align-items-center">
                <!--begin::Header Nav-->
                <ul class="nav">

                    <li class="nav-item dropdown">
                        <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            {{ __('messages.operational') }}
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item " href="{{ url('operational/control') }}">
                                {{ __('messages.control') }}</a>
                            <a class="dropdown-item" href="{{ url('operational/maintainence') }}">
                                {{ __('messages.maintainance') }}</a>
                            <a class="dropdown-item" href="{{ url('operational/productivity') }}">{{__('messages.productivity')}}</a>
                            {{-- <div class="dropdown-divider"></div> --}}
                            <a class="dropdown-item "
                                href="{{ url('operational/security') }}">{{ __('messages.security') }}</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link h-100 dropdown-toggle active" data-toggle="dropdown" href="#" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            {{ __('messages.documents') }}
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item active"
                                href="{{ url('documents/forklifts') }}">{{ __('messages.forklifts') }}</a>
                            <a class="dropdown-item"
                                href="{{ url('documents/operator') }}">{{ __('messages.operator') }}</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            {{ __('messages.scoring') }}
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item"
                                href="{{ url('scoring/forklifts') }}">{{ __('messages.forklifts') }}</a>
                            <a class="dropdown-item"
                                href="{{ url('scoring/operator') }}">{{ __('messages.operator') }}</a>
                        </div>
                    </li>
                </ul>
                <!--end::Header Nav-->
            </div>
            <!--end::Header Menu-->
        </div>
        <!--end::Header Menu Wrapper-->
        <!--begin::Topbar-->
        <div class="nav col-md-3 align-items-center">
            <!-- Right navbar links -->
            {{-- <ul class="navbar-nav ml-auto">
              <!-- Navbar Search -->
              <li class="nav-item"> --}}
            <div class="col-6 text-end">
                <a class="nav-item m-auto" href="#" role="button">
                    10 of 129
                </a>
            </div>
            <div class="col-3 text-end p-1">
                <a href="" class="nav-item"><svg width="40" height="40" viewBox="0 0 40 40"
                        fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="20" cy="20" r="19.5" fill="white" stroke="#979797" />
                        <path opacity="0.7" fill-rule="evenodd" clip-rule="evenodd"
                            d="M21.59 26L23 24.5754L18.42 19.9378L23 15.3002L21.59 13.8756L15.59 19.9378L21.59 26Z"
                            fill="#407BFF" stroke="#407BFF" />
                    </svg>
                </a>
            </div>
            <div class="col-3 text-first p-1">
                <a class="nav-item m-auto" href="#">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <circle cx="20" cy="20" r="19.5" fill="white" stroke="#979797" />
                        <path opacity="0.7" fill-rule="evenodd" clip-rule="evenodd"
                            d="M17.41 14L16 15.4246L20.58 20.0622L16 24.6998L17.41 26.1244L23.41 20.0622L17.41 14Z"
                            fill="#407BFF" stroke="#407BFF" />
                    </svg>

                </a>
            </div>

            {{-- </li>
          </ul> --}}

        </div>
        <!--end::Topbar-->
    </div>
    <!--end::Container-->
</div>

<div id="kt_app_content " class="app-content  flex-column-fluid pt-12">
    <!--begin::Content container-->
    <div id="kt_app_content_container" class="app-container  mx-5">

        {{-- <div class="container-fluid"> --}}
        <div class="row" id="table-responsive">
            <div class="col-lg-4 mb-5">
                <div class="card">
                    <div class="card-header pb-0">
                        <h4 class="card-title">{{ __('messages.forklifts') }} ID: <span id="fork_id"> SURMER -30147
                            </span></h4>
                    </div>
                    <div class="card-body p-0">
                        <div id="kt_card_widget_13_chart"
                            class="row d-flex justify-content-center align-items-center min-h-auto p-6 mb-3"
                            style="">
                            <div class="col-md-9 p-0">
                                <span><b>{{ __('messages.location') }}: </b> <span id="fork_loc">Islamabad,
                                        Pakistan</span> </span><br>
                                <span><b>{{ __('messages.brand') }}: </b> <span id="fork_brand">Toyota</span>
                                </span><br>
                                <span><b>{{ __('messages.model') }}: </b> <span id="fork_model">452-92</span>
                                </span><br>
                                <span><b>Type: </b> <span id="fork_type">Fuel</span> </span><br>
                            </div>
                            <div class="col-md-3 p-0 d-flex">
                                <svg width="103" height="70" viewBox="0 0 103 70" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <mask id="mask0_1_491" style="mask-type:luminance" maskUnits="userSpaceOnUse"
                                        x="73" y="18" width="30" height="37">
                                        <path d="M73.7231 18.7912H102.865V54.3072H73.7231V18.7912Z" fill="white">
                                        </path>
                                    </mask>
                                    <g mask="url(#mask0_1_491)">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M101.6 54.1195H86.4391C85.7749 54.1195 85.2352 53.6021 85.2352 52.9654V48.5611H79.3317C67.4871 48.5611 78.0675 42.831 78.2328 42.831H85.2352V20.0381C85.2352 19.4006 85.7749 18.8839 86.4391 18.8839H90.0069C90.6711 18.8839 91.2108 19.4014 91.2108 20.0381V48.3902L101.6 48.3894C102.264 48.3894 102.804 48.9076 102.804 49.5443V52.9654C102.805 53.6028 102.264 54.1195 101.6 54.1195Z"
                                            fill="#4A5254"></path>
                                    </g>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M58.8724 37.0966H55.6915C55.3719 37.0966 55.0657 36.9751 54.8393 36.7584L51.8801 33.92C51.4101 33.4693 51.4101 32.7381 51.8801 32.2874C52.3508 31.8359 53.113 31.8359 53.5829 32.2874L56.1897 34.7876H58.8708C59.535 34.7876 60.0747 35.3051 60.0747 35.9417C60.077 36.5792 59.5366 37.0966 58.8724 37.0966Z"
                                        fill="#4A5254"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M65.1374 29.5105C64.615 29.5105 64.1341 29.1806 63.9813 28.6751L55.8008 1.47414C55.6168 0.861458 55.9849 0.22178 56.6233 0.0440492C57.2624 -0.128431 57.929 0.22028 58.1138 0.833711L66.2943 28.0347C66.4784 28.6474 66.1095 29.287 65.4719 29.464C65.3607 29.4955 65.2487 29.5105 65.1374 29.5105Z"
                                        fill="#4A5254"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M42.9074 42.1607C42.6576 42.1607 42.4249 42.0872 42.2322 41.962H32.3458C32.1797 41.962 32.045 41.833 32.045 41.6733V33.2187C31.5985 33.05 31.2821 32.633 31.2821 32.1448C31.2821 31.5074 31.8218 30.9907 32.486 30.9907H42.9074C43.5716 30.9907 44.1113 31.5074 44.1113 32.1448V41.0066C44.1113 41.644 43.5724 42.1607 42.9074 42.1607Z"
                                        fill="#4A5254"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M58.8719 29.5105C58.5688 29.5105 58.2649 29.401 58.0307 29.182L53.5966 25.0365C53.1203 24.5911 53.1109 23.8606 53.5754 23.4039C54.0391 22.9472 54.802 22.9375 55.2782 23.3844L59.7123 27.53C60.1878 27.9754 60.1972 28.7059 59.7335 29.1626C59.4977 29.3943 59.1844 29.5105 58.8719 29.5105Z"
                                        fill="#4A5254"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M29.5795 29.5104C28.9153 29.5104 28.3756 28.993 28.3756 28.3555V23.4938H14.9534V28.3555C14.9534 28.993 14.4145 29.5104 13.7495 29.5104C13.0853 29.5104 12.5457 28.993 12.5457 28.3555V22.339C12.5457 21.7023 13.0853 21.1848 13.7495 21.1848H29.5795C30.2437 21.1848 30.7834 21.7023 30.7834 22.339V28.3555C30.7834 28.993 30.2445 29.5104 29.5795 29.5104Z"
                                        fill="#4A5254"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M22.6577 23.4932C21.9934 23.4932 21.4538 22.9757 21.4538 22.3383V1.15464C21.4538 0.517211 21.9934 0.000518799 22.6577 0.000518799H65.1971C65.8621 0.000518799 66.401 0.517211 66.401 1.15464C66.401 1.79207 65.8614 2.30876 65.1971 2.30876H23.8615V22.339C23.8615 22.9765 23.3234 23.4932 22.6577 23.4932Z"
                                        fill="#4A5254"></path>
                                    <mask id="mask1_1_491" style="mask-type:luminance" maskUnits="userSpaceOnUse"
                                        x="0" y="27" width="85" height="35">
                                        <path d="M0 27.0464H84.3505V61.0266H0V27.0464Z" fill="white"></path>
                                    </mask>
                                    <g mask="url(#mask1_1_491)">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M83.0809 60.8863C57.0253 60.8863 30.3549 60.8848 4.31898 60.8848C1.98248 60.8863 0.0814819 59.0625 0.0814819 56.8217V31.2653C0.0814819 29.0246 1.98248 27.2015 4.31898 27.2015H32.4862C33.1512 27.2015 33.6901 27.7182 33.6901 28.3556V39.8511H57.6676V28.3556C57.6676 27.7182 58.2081 27.2015 58.8715 27.2015H65.1385C67.6543 27.2015 70.1459 27.5427 72.5459 28.2161C73.2594 28.4164 75.4338 29.0261 84.2401 59.4217C84.3404 59.7696 84.266 60.1416 84.0388 60.4296C83.8109 60.7175 83.4568 60.8863 83.0809 60.8863Z"
                                            fill="#FF9621"></path>
                                    </g>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M5.36203 27.2015H26.7211V34.5799C26.7211 38.6482 23.2692 41.9584 19.027 41.9584H13.0561C8.81391 41.9584 5.36203 38.6482 5.36203 34.5799V27.2015Z"
                                        fill="#FFCC00"></path>
                                    <mask id="mask2_1_491" style="mask-type:luminance" maskUnits="userSpaceOnUse"
                                        x="8" y="49" width="23" height="21">
                                        <path d="M8.95609 49.3158H30.4115V70H8.95609V49.3158Z" fill="white"></path>
                                    </mask>
                                    <g mask="url(#mask2_1_491)">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M19.6876 69.995C13.7857 69.995 8.98422 65.3905 8.98422 59.7309C8.98422 54.0713 13.7865 49.4676 19.6876 49.4676C25.5888 49.4676 30.3903 54.0713 30.3903 59.7317C30.3903 65.3913 25.5896 69.995 19.6876 69.995Z"
                                            fill="#4D4D4D"></path>
                                    </g>
                                    <mask id="mask3_1_491" style="mask-type:luminance" maskUnits="userSpaceOnUse"
                                        x="56" y="49" width="22" height="21">
                                        <path d="M56.0777 49.3158H77.7336V70H56.0777V49.3158Z" fill="white"></path>
                                    </mask>
                                    <g mask="url(#mask3_1_491)">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M66.8662 69.995C60.9642 69.995 56.1628 65.3905 56.1628 59.7309C56.1628 54.0713 60.9642 49.4676 66.8662 49.4676C72.7681 49.4676 77.568 54.0728 77.568 59.7317C77.568 65.3905 72.7673 69.995 66.8662 69.995Z"
                                            fill="#4D4D4D"></path>
                                    </g>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M53.0327 27.1098C52.775 27.1098 52.5165 27.0311 52.2972 26.8691C51.7708 26.4799 51.6737 25.7547 52.0802 25.2493L54.8898 21.7577C55.2955 21.253 56.0522 21.1592 56.5785 21.5492C57.1049 21.9392 57.202 22.6636 56.7963 23.1683L53.9859 26.6606C53.7486 26.9553 53.3922 27.1098 53.0327 27.1098Z"
                                        fill="#4A5254"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M53.1638 52.8629H46.029C45.3647 52.8629 44.8251 52.3455 44.8251 51.7088C44.8251 51.0721 45.3647 50.5547 46.029 50.5547H53.1638C53.828 50.5547 54.3677 51.0721 54.3677 51.7088C54.3677 52.3455 53.8288 52.8629 53.1638 52.8629Z"
                                        fill="#4A5254"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M66.8654 64.2059C64.2924 64.2059 62.1987 62.1984 62.1987 59.7312C62.1987 57.2632 64.2924 55.2557 66.8654 55.2557C69.4385 55.2557 71.5314 57.2632 71.5314 59.7312C71.5314 62.1984 69.4385 64.2059 66.8654 64.2059Z"
                                        fill="white"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M19.6875 64.2059C17.1144 64.2059 15.0208 62.1984 15.0208 59.7312C15.0208 57.2632 17.1144 55.2557 19.6875 55.2557C22.2605 55.2557 24.3534 57.2632 24.3534 59.7312C24.3534 62.1984 22.2605 64.2059 19.6875 64.2059Z"
                                        fill="white"></path>
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M51.2736 34.8605C49.4979 34.8605 48.0536 33.4754 48.0536 31.7723C48.0536 30.07 49.4979 28.6849 51.2736 28.6849C53.0493 28.6849 54.4929 30.0708 54.4929 31.7723C54.4929 33.4754 53.0485 34.8605 51.2736 34.8605Z"
                                        fill="#4A5254"></path>
                                </svg>
                            </div>
                        </div>
                        <input type="hidden" id="tc_device_id" value="0">
                        <div id="kt_card_widget_13_chart" class="row table-responsive p-0 m-0 mb-3">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th class="info-table-header  cursor-pointer" time="Today" scope="col">
                                            {{ __('messages.today') }}</th>
                                        <th class="info-table-header  cursor-pointer" time="Yesterday"
                                            scope="col">{{ __('messages.yesterday') }}</th>
                                        <th class="info-table-header  cursor-pointer" time="Week" scope="col">
                                            {{ __('messages.week') }}</th>
                                        <th class="info-table-header  cursor-pointer" time="Month" scope="col">
                                            {{ __('messages.month') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="4" width="40%" class="text-center" id="date_report">
                                            {{ date('Y-m-d') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div id="kt_card_widget_13_chart" class="row p-6 mb-3">
                            <div class="col-lg-6 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.status_of_assets') }}</p>
                                <span class="text-muted">
                                      
                                    <span id="fork_temperature"> 
                                        {{ __('messages.owned') }}</span>
                                </span>
                            </div>
                            <div class="col-lg-6 three-tabs spanflx p-0 ">
                                <p class="fw-600">{{ __('messages.state_of_vehicle') }} </p>
                                <span class="text-muted">
                                    <span id="fork_oil">
                                        {{ __('messages.active') }} </span>
                                </span>
                            </div>
                        </div>
                        <div id="kt_card_widget_13_chart" class="row p-6">
                            <div class="col-lg-6 three-tabs spanflx  p-0">
                                <p class="fw-600">{{ __('messages.gas_emission_certificate') }}</p> <span class="text-muted">
                                        <svg width="50" height="50">
                                            <circle cx="26" cy="26" r="22" stroke="green" stroke-width="4" fill="green" /> 
                                             <text fill="#ffffff" font-size="9
                                             " font-family="Verdana"
                                            x="5" y="32">{{ __('messages.current') }}</text>
                                          </svg></span>
                            </div>
                            <div class="col-lg-6 three-tabs spanflx  p-0">
                                <p class="fw-600">{{ __('messages.certificate_of_capacity') }}</p> <span class="text-muted">
                                        <svg width="50" height="50">
                                            <circle cx="26" cy="26" r="22" stroke="red" stroke-width="4" fill="red" /> 
                                             <text fill="#ffffff" font-size="9
                                             " font-family="Verdana"
                                            x="5" y="32">{{ __('messages.expired') }}</text>
                                          </svg></span>
                            </div>
                         
                        </div>
                        
                    </div>
                </div>
            </div>
            <div class="col-lg-8 mb-5">
                <div class="card">
                    {{-- <div class="card-header">
                  <h4 class="card-title">Always responsive</h4>
                </div> --}}
                    <div class="card-content">
                        <!-- table responsive -->
                        <div class="table-responsive scroll-inner">
                            <table id="forklift_table" class="table mb-0">
                                <thead>
                                    <tr>
                                        {{-- <th class="th-lg" scope="col">#</th> --}}
                                        <th class="th-lg" scope="col">
                                            <div><svg width="46" height="32" viewBox="0 0 46 32"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1272" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="20" y="0"
                                                        width="26" height="25">
                                                        <path
                                                            d="M27.4155 0L45.9498 8.37966L38.5344 24.7812L20.0001 16.4016L27.4155 0Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1272)">
                                                        <path
                                                            d="M30.5948 16.8199C31.7749 17.3534 32.233 17.5776 32.2395 17.5809C32.3432 17.6315 32.4082 17.7383 32.4047 17.8537C32.4024 17.9297 32.3388 19.5513 30.8445 20.6037C33.1399 21.202 34.8349 19.0361 34.8528 19.0121C34.9359 18.9033 35.0837 18.8664 35.2085 18.9228C39.5667 20.8933 42.4062 14.7468 42.4344 14.6845C43.8248 11.6092 42.3721 8.35088 38.5494 5.96817C34.7545 3.60229 31.2585 2.66413 28.7038 3.32448C27.2796 3.6922 26.1839 4.5504 25.4466 5.87557C24.2864 7.96036 23.9938 10.1362 24.6216 12.0027C25.1757 13.6506 26.3976 14.94 28.1565 15.7352C28.1837 15.7475 28.2112 15.7596 28.2386 15.7716C29.2279 16.2063 30.0024 16.552 30.5948 16.8199ZM30.0318 20.9386C29.9279 20.8916 29.8601 20.7887 29.8586 20.6744C29.8567 20.5601 29.9211 20.4553 30.024 20.4051C31.4112 19.7265 31.725 18.4887 31.7956 18.0221C31.387 17.8283 30.2586 17.304 28.0012 16.3117C26.063 15.4523 24.6796 14.0261 24.0624 12.191C23.3809 10.1649 23.6892 7.82018 24.9313 5.58897C25.7503 4.1171 26.9699 3.16335 28.5562 2.75329C31.2679 2.0519 34.9289 3.01525 38.8617 5.46791C42.9587 8.02145 44.4954 11.5579 42.9719 14.9275C41.9319 17.2279 38.9832 21.0914 35.1698 19.548C34.6152 20.1613 32.5912 22.0957 30.0318 20.9386Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M4.86854 17.574C4.87022 16.2151 4.87294 14.8586 4.87545 13.5024C4.88006 11.2861 4.88445 9.06987 4.88529 6.84334C4.88571 6.63566 4.87419 6.44912 4.86498 6.30152C4.84467 5.96781 4.83253 5.77331 4.97469 5.56081C5.18991 5.23966 5.46082 5.23966 6.11213 5.23966H15.7052C15.9451 5.23966 15.8913 5.23987 15.9076 5.23987C16.2891 5.23547 16.4668 5.23379 16.6676 5.42808C16.8384 5.59347 16.8587 5.75091 16.897 6.04611C16.9071 6.12441 16.9198 6.22155 16.9481 6.3861L19.3377 20.2444L18.414 20.4018L16.0246 6.54375C16.0024 6.41562 15.9842 6.27598 15.97 6.16314C15.9694 6.15958 15.9694 6.15644 15.9694 6.15351C15.9597 6.16544 15.9436 6.17402 15.9151 6.17423C15.7774 6.17549 15.7906 6.17737 15.7052 6.17737H6.11213C5.81212 6.17737 5.81631 5.98497 5.75162 6.08107C5.71707 6.13299 5.79139 6.10933 5.79977 6.24646C5.80856 6.39427 5.82008 6.58102 5.82008 6.84334C5.81882 9.06987 5.81463 11.2861 5.81024 13.5024C5.80772 14.8586 5.80479 16.2151 5.80291 17.574H4.86854ZM16.015 6.09865C15.9687 6.05364 15.9867 6.09154 15.98 6.12817C16.0052 6.11059 16.0621 6.14409 16.015 6.09865Z"
                                                        fill="white" />
                                                    <mask id="mask1_2_1272" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="20" y="5"
                                                        width="10" height="21">
                                                        <path
                                                            d="M20.0386 5.86545L27.0249 5.00001L29.4436 24.5254L22.4573 25.3908L20.0386 5.86545Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_2_1272)">
                                                        <path
                                                            d="M20.9708 5.7496L23.291 24.4796L26.318 24.1046L29.345 23.7296L29.4423 24.5145L22.4572 25.3798L20.0398 5.86493L20.9708 5.7496Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M19.602 25.6053V20.7922H10.063V19.4068C10.063 19.0325 9.90936 18.6915 9.6619 18.4442C9.41402 18.1968 9.07339 18.0429 8.69885 18.0429H2.30253C1.92777 18.0429 1.58673 18.1968 1.33927 18.4442C1.0918 18.6915 0.938136 19.0325 0.938136 19.4068V27.1288C0.938136 27.4533 1.0715 27.7487 1.28588 27.9631C1.50026 28.1775 1.79546 28.3104 2.11996 28.3104H2.76709V29.2482H2.11996C1.53648 29.2482 1.00618 29.0099 0.622632 28.6262C0.23825 28.2422 0 27.7121 0 27.1288V19.4068C0 18.7733 0.258977 18.198 0.676019 17.7808C1.09306 17.3639 1.6688 17.1049 2.30253 17.1049H8.69885C9.33237 17.1049 9.90768 17.3639 10.3251 17.7812C10.7422 18.198 11.0016 18.7735 11.0016 19.4068V19.8542H20.5402V25.6053H19.602ZM6.7493 28.3104V29.2482H12.7535V28.3104H6.7493Z"
                                                        fill="white" />
                                                    <mask id="mask2_2_1272" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="11" y="22"
                                                        width="10" height="10">
                                                        <path d="M11.7354 22.2457H20.7394V31.2387H11.7354V22.2457Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask2_2_1272)">
                                                        <path
                                                            d="M16.2224 23.209C15.2428 23.209 14.3559 23.6059 13.7142 24.2476C13.0721 24.8891 12.6752 25.7757 12.6752 26.7549C12.6752 27.7341 13.0721 28.6207 13.7142 29.2622C14.3559 29.9039 15.2428 30.3008 16.2224 30.3008C17.2017 30.3008 18.0888 29.9039 18.7305 29.2622C19.3724 28.6207 19.7695 27.7341 19.7695 26.7549C19.7695 25.7757 19.3724 24.8891 18.7305 24.2476C18.0888 23.6059 17.2017 23.209 16.2224 23.209ZM13.0506 23.5842C13.8625 22.7729 14.9838 22.2711 16.2224 22.2711C17.4607 22.2711 18.5822 22.7729 19.3941 23.5842C20.2056 24.3958 20.7077 25.517 20.7077 26.7549C20.7077 27.9932 20.2056 29.1139 19.3941 29.9256C18.5822 30.7369 17.4607 31.2387 16.2224 31.2387C14.9838 31.2387 13.8625 30.7369 13.0506 29.9256C12.2391 29.1139 11.7371 27.993 11.7371 26.7549C11.7371 25.517 12.2391 24.3958 13.0506 23.5842Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M16.2224 26.2708C16.0889 26.2708 15.9676 26.3252 15.8801 26.4128C15.7926 26.5001 15.7382 26.6213 15.7382 26.7549C15.7382 26.8888 15.7926 27.0096 15.8801 27.0969C15.9676 27.1845 16.0889 27.2389 16.2224 27.2389C16.356 27.2389 16.4772 27.1845 16.5647 27.0969C16.6522 27.0096 16.7065 26.8888 16.7065 26.7549C16.7065 26.6213 16.6522 26.5001 16.5647 26.4128C16.4772 26.3252 16.356 26.2708 16.2224 26.2708ZM15.2167 25.7495C15.4742 25.4924 15.8299 25.3331 16.2224 25.3331C16.615 25.3331 16.9707 25.4924 17.228 25.7495C17.4853 26.0068 17.6448 26.3625 17.6448 26.7549C17.6448 27.1474 17.4853 27.5029 17.228 27.7602C16.9707 28.0175 16.615 28.1768 16.2224 28.1768C15.8295 28.1768 15.4742 28.0175 15.2167 27.7602C14.9594 27.5029 14.8 27.1474 14.8 26.7549C14.8 26.3625 14.9594 26.0068 15.2167 25.7495Z"
                                                        fill="white" />
                                                    <mask id="mask3_2_1272" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="2" y="26"
                                                        width="6" height="6">
                                                        <path d="M2.28003 26.3189H7.23241V31.2387H2.28003V26.3189Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask3_2_1272)">
                                                        <path
                                                            d="M4.75827 27.2576C4.33788 27.2576 3.95747 27.428 3.68196 27.7033C3.40644 27.9784 3.23623 28.359 3.23623 28.7792C3.23623 29.1994 3.40644 29.5796 3.68196 29.8551C3.95747 30.1304 4.33788 30.3006 4.75827 30.3006C5.17845 30.3006 5.55927 30.1304 5.83437 29.8551C6.10989 29.5796 6.2801 29.1994 6.2801 28.7792C6.2801 28.359 6.10989 27.9784 5.83437 27.7033C5.55927 27.428 5.17845 27.2576 4.75827 27.2576ZM3.01871 27.04C3.4638 26.5949 4.0789 26.3196 4.75827 26.3196C5.43743 26.3196 6.05273 26.5949 6.49783 27.04C6.94313 27.4851 7.21865 28.1002 7.21865 28.7792C7.21865 29.4581 6.94313 30.0732 6.49783 30.5181C6.05273 30.963 5.43743 31.2385 4.75827 31.2385C4.0789 31.2385 3.4638 30.963 3.01871 30.5181C2.57319 30.0732 2.2981 29.4581 2.2981 28.7792C2.2981 28.1002 2.57319 27.4851 3.01871 27.04Z"
                                                            fill="white" />
                                                    </g>
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M4.7583 28.1668C4.41977 28.1668 4.14551 28.4411 4.14551 28.7794C4.14551 29.1177 4.41977 29.392 4.7583 29.392C5.09662 29.392 5.37088 29.1177 5.37088 28.7794C5.37088 28.4411 5.09662 28.1668 4.7583 28.1668Z"
                                                        fill="white" />
                                                    <path
                                                        d="M11.1511 13.2333C11.1566 13.2413 13.0152 15.7412 12.7249 18.216H15.8667V19.1538H11.5497L11.7078 18.5638C12.3013 16.35 10.4016 13.794 10.3958 13.7866L11.1511 13.2333Z"
                                                        fill="white" />
                                                    <path
                                                        d="M28.6963 10.945H29.3201L30.4926 14.0726L31.6623 10.945H32.2861L30.7377 15H30.2419L28.6963 10.945ZM28.4122 10.945H29.0054L29.1084 13.6521V15H28.4122V10.945ZM31.977 10.945H32.573V15H31.874V13.6521L31.977 10.945ZM36.6363 12.8611V13.0839C36.6363 13.3903 36.5964 13.6651 36.5166 13.9083C36.4367 14.1515 36.3225 14.3585 36.174 14.5293C36.0273 14.7001 35.8509 14.831 35.6449 14.922C35.4388 15.0111 35.2104 15.0557 34.9597 15.0557C34.7109 15.0557 34.4835 15.0111 34.2774 14.922C34.0732 14.831 33.8959 14.7001 33.7455 14.5293C33.5951 14.3585 33.4781 14.1515 33.3946 13.9083C33.3129 13.6651 33.272 13.3903 33.272 13.0839V12.8611C33.272 12.5548 33.3129 12.2809 33.3946 12.0395C33.4763 11.7963 33.5914 11.5893 33.7399 11.4185C33.8903 11.2458 34.0676 11.1149 34.2718 11.0258C34.4779 10.9348 34.7054 10.8893 34.9542 10.8893C35.2048 10.8893 35.4332 10.9348 35.6393 11.0258C35.8454 11.1149 36.0227 11.2458 36.1712 11.4185C36.3198 11.5893 36.4339 11.7963 36.5138 12.0395C36.5955 12.2809 36.6363 12.5548 36.6363 12.8611ZM35.9373 13.0839V12.8555C35.9373 12.629 35.915 12.4294 35.8704 12.2568C35.8277 12.0822 35.7637 11.9365 35.6783 11.8195C35.5947 11.7007 35.4917 11.6116 35.3691 11.5522C35.2466 11.4909 35.1083 11.4603 34.9542 11.4603C34.8001 11.4603 34.6627 11.4909 34.542 11.5522C34.4213 11.6116 34.3183 11.7007 34.2329 11.8195C34.1493 11.9365 34.0853 12.0822 34.0407 12.2568C33.9961 12.4294 33.9738 12.629 33.9738 12.8555V13.0839C33.9738 13.3104 33.9961 13.5109 34.0407 13.6855C34.0853 13.86 34.1502 14.0076 34.2356 14.1283C34.3229 14.2471 34.4269 14.3372 34.5476 14.3984C34.6682 14.4579 34.8056 14.4876 34.9597 14.4876C35.1157 14.4876 35.254 14.4579 35.3747 14.3984C35.4954 14.3372 35.5975 14.2471 35.6811 14.1283C35.7646 14.0076 35.8277 13.86 35.8704 13.6855C35.915 13.5109 35.9373 13.3104 35.9373 13.0839ZM38.5134 15H37.6473L37.6529 14.4458H38.5134C38.7641 14.4458 38.9739 14.391 39.1428 14.2815C39.3136 14.1719 39.4418 14.015 39.5272 13.8108C39.6144 13.6066 39.6581 13.3633 39.6581 13.0811V12.8611C39.6581 12.642 39.633 12.448 39.5829 12.279C39.5346 12.1101 39.4622 11.9681 39.3656 11.8529C39.2709 11.7378 39.154 11.6506 39.0147 11.5911C38.8773 11.5317 38.7186 11.502 38.5385 11.502H37.6306V10.945H38.5385C38.8077 10.945 39.0537 10.9905 39.2765 11.0815C39.4993 11.1706 39.6915 11.2996 39.853 11.4686C40.0164 11.6376 40.1417 11.8399 40.229 12.0757C40.3163 12.3115 40.3599 12.5752 40.3599 12.8667V13.0811C40.3599 13.3726 40.3163 13.6363 40.229 13.8721C40.1417 14.1079 40.0164 14.3102 39.853 14.4792C39.6896 14.6463 39.4947 14.7753 39.2682 14.8663C39.0435 14.9554 38.7919 15 38.5134 15ZM38.0344 10.945V15H37.3354V10.945H38.0344Z"
                                                        fill="white" />
                                                </svg>
                                                <span>{{ __('messages.brand') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="29" height="18" viewBox="0 0 29 18"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1061" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0"
                                                        width="29" height="18">
                                                        <path d="M0 0H29V17.4H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1061)">
                                                        <path
                                                            d="M1.16022 0C0.526222 0 0 0.525849 0 1.15985V16.2401C0 16.8738 0.526222 17.4 1.16022 17.4H27.8401C28.4742 17.4 29 16.8738 29 16.2401V1.15985C29 0.525849 28.4742 0 27.8401 0H1.16022ZM1.16022 1.15985H27.8401V16.2401H1.16022V1.15985ZM4.64015 2.32007C4.60211 2.32007 4.56407 2.3238 4.52677 2.33126C4.48948 2.33872 4.45331 2.34954 4.41825 2.36408C4.38282 2.37863 4.34963 2.39653 4.31793 2.41779C4.28623 2.43904 4.25676 2.46291 4.22991 2.48976C4.20306 2.51662 4.17882 2.54608 4.15793 2.57778C4.13668 2.60948 4.11878 2.64267 4.10423 2.6781C4.08969 2.71316 4.0785 2.74933 4.07104 2.787C4.06358 2.82429 4.06022 2.86196 4.06022 2.9C4.06022 2.93804 4.06358 2.97571 4.07104 3.013C4.0785 3.0503 4.08969 3.08684 4.10423 3.1219C4.11878 3.15696 4.13668 3.19052 4.15793 3.22222C4.17882 3.25392 4.20306 3.28301 4.22991 3.31024C4.25676 3.33709 4.28623 3.36096 4.31793 3.38221C4.34963 3.40347 4.38282 3.42137 4.41825 3.43592C4.45331 3.45046 4.48948 3.46128 4.52677 3.46874C4.56407 3.4762 4.60211 3.47993 4.64015 3.47993C4.67819 3.47993 4.71586 3.4762 4.75315 3.46874C4.79044 3.46128 4.82699 3.45046 4.86205 3.43592C4.89711 3.42137 4.93067 3.40347 4.96237 3.38221C4.99407 3.36096 5.02316 3.33709 5.05001 3.31024C5.07724 3.28301 5.10111 3.25392 5.12236 3.22222C5.14362 3.19052 5.16115 3.15696 5.17607 3.1219C5.19061 3.08684 5.20143 3.0503 5.20889 3.013C5.21635 2.97571 5.22007 2.93804 5.22007 2.9C5.22007 2.86196 5.21635 2.82429 5.20889 2.787C5.20143 2.74933 5.19061 2.71316 5.17607 2.6781C5.16115 2.64267 5.14362 2.60948 5.12236 2.57778C5.10111 2.54608 5.07724 2.51662 5.05001 2.48976C5.02316 2.46291 4.99407 2.43904 4.96237 2.41779C4.93067 2.39653 4.89711 2.37863 4.86205 2.36408C4.82699 2.34954 4.79044 2.33872 4.75315 2.33126C4.71586 2.3238 4.67819 2.32007 4.64015 2.32007ZM24.3602 2.32007C24.3218 2.32007 24.2841 2.3238 24.2468 2.33126C24.2096 2.33872 24.1734 2.34954 24.138 2.36408C24.1029 2.37863 24.0693 2.39653 24.0376 2.41779C24.0063 2.43904 23.9768 2.46291 23.95 2.48976C23.9231 2.51662 23.8989 2.54608 23.8776 2.57778C23.8568 2.60948 23.8389 2.64267 23.8243 2.6781C23.8098 2.71316 23.7986 2.74933 23.7911 2.787C23.7837 2.82429 23.7799 2.86196 23.7799 2.9C23.7799 2.93804 23.7837 2.97571 23.7911 3.013C23.7986 3.0503 23.8098 3.08684 23.8243 3.1219C23.8389 3.15696 23.8568 3.19052 23.8776 3.22222C23.8989 3.25392 23.9231 3.28301 23.95 3.31024C23.9768 3.33709 24.0063 3.36096 24.0376 3.38221C24.0693 3.40347 24.1029 3.42137 24.138 3.43592C24.1734 3.45046 24.2096 3.46128 24.2468 3.46874C24.2841 3.4762 24.3218 3.47993 24.3602 3.47993C24.3983 3.47993 24.4359 3.4762 24.4732 3.46874C24.5105 3.46128 24.5467 3.45046 24.5821 3.43592C24.6172 3.42137 24.6507 3.40347 24.6824 3.38221C24.7138 3.36096 24.7432 3.33709 24.7701 3.31024C24.7969 3.28301 24.8212 3.25392 24.8424 3.22222C24.8633 3.19052 24.8812 3.15696 24.8958 3.1219C24.9103 3.08684 24.9215 3.0503 24.929 3.013C24.9364 2.97571 24.9401 2.93804 24.9401 2.9C24.9401 2.86196 24.9364 2.82429 24.929 2.787C24.9215 2.74933 24.9103 2.71316 24.8958 2.6781C24.8812 2.64267 24.8633 2.60948 24.8424 2.57778C24.8212 2.54608 24.7969 2.51662 24.7701 2.48976C24.7432 2.46291 24.7138 2.43904 24.6824 2.41779C24.6507 2.39653 24.6172 2.37863 24.5821 2.36408C24.5467 2.34954 24.5105 2.33872 24.4732 2.33126C24.4359 2.3238 24.3983 2.32007 24.3602 2.32007ZM7.6759 5.8C7.18026 5.8 6.72788 5.83431 6.37993 5.91114V11.54C6.64099 11.5743 7.00647 11.6 7.44132 11.6C8.42477 11.6 9.01588 11.3964 9.36384 11.0223C9.64243 10.7422 9.79869 10.3756 9.79869 9.89976C9.79869 9.27023 9.43432 8.71753 8.75557 8.52994V8.496C9.33848 8.24949 9.60737 7.75571 9.60737 7.24552C9.60737 6.84573 9.47758 6.46309 9.16431 6.20763C8.75557 5.8675 8.22413 5.8 7.6759 5.8ZM12.8065 5.8C11.6668 5.8 10.4401 6.63726 10.4401 8.78503C10.4401 10.3995 11.1536 11.6 12.6502 11.6C13.0504 11.6 13.3718 11.5411 13.5371 11.465L13.4237 10.533C13.2846 10.5752 13.0672 10.6177 12.8755 10.6177C12.1796 10.6177 11.65 10.0862 11.65 8.72499C11.65 7.31303 12.2318 6.77189 12.8755 6.77189C13.1279 6.77189 13.2764 6.82261 13.4069 6.88191L13.5982 5.95179C13.4852 5.87571 13.2066 5.8 12.8065 5.8ZM21.4748 5.8C20.9579 5.8 20.4675 5.98535 20.2049 6.15355L20.4067 7.05159C20.617 6.91957 20.9049 6.7607 21.2641 6.7607C21.7369 6.7607 21.9913 7.0874 21.9913 7.54574C21.9913 8.3651 21.3868 9.15014 20.6513 10.0933L20.0826 10.8239V11.6H23.2V10.586H21.4565V10.5692L21.7989 10.1634C22.456 9.39628 23.1206 8.53255 23.1206 7.45736C23.1206 6.63763 22.7182 5.8 21.4748 5.8ZM25.3545 5.8C24.885 5.8 24.424 5.9488 24.189 6.09686L24.3375 6.95761C24.5463 6.82708 24.7977 6.73236 25.0498 6.73236C25.45 6.73236 25.7114 6.97514 25.7114 7.38463C25.7114 7.9336 25.1717 8.10777 24.7544 8.11672H24.6411V8.95248H24.7984C25.3813 8.95248 25.8598 9.22287 25.8598 9.84978C25.8598 10.3283 25.5551 10.6676 25.0069 10.6676C24.7022 10.6676 24.3893 10.5807 24.1629 10.4502L23.9977 11.3475C24.2498 11.4866 24.65 11.5989 25.111 11.5989C26.3379 11.5989 26.9995 10.7545 26.9995 9.89267C26.9995 9.12665 26.5815 8.63809 26.0332 8.45535V8.43819C26.5293 8.20324 26.8422 7.73333 26.8422 7.16721C26.8422 6.44444 26.3465 5.8 25.3545 5.8ZM18.1295 5.87235L16.8201 6.55111L17.0125 7.45848L17.9799 6.95649H17.9971V11.6H19.1402V5.87235H18.1295ZM3.07677 5.89958L1.80691 11.5978H2.91119L3.17188 10.2962H4.22544L4.47792 11.5978H5.58257L4.44286 5.89958H3.07677ZM7.81538 6.63241C8.28529 6.63241 8.48593 6.95687 8.48593 7.37344C8.48593 7.84074 8.17229 8.18124 7.76317 8.18124H7.51964V6.66672C7.58938 6.64099 7.69343 6.63241 7.81538 6.63241ZM3.71115 6.94754H3.73726C3.78984 7.32795 3.86816 7.89556 3.92858 8.2424L4.11989 9.43395H3.28525L3.50268 8.25023C3.56309 7.92092 3.65073 7.32795 3.71115 6.94754ZM13.9201 8.12007V9.27993H16.2401V8.12007H13.9201ZM7.51964 9.00581H7.76317C8.21555 9.01402 8.61609 9.312 8.61609 9.88148C8.61609 10.4685 8.23345 10.74 7.77212 10.74C7.6677 10.74 7.58938 10.74 7.51964 10.7232V9.00581ZM4.64015 13.9201C4.60211 13.9201 4.56407 13.9238 4.52677 13.9313C4.48948 13.9387 4.45331 13.9495 4.41825 13.9641C4.38282 13.9786 4.34963 13.9965 4.31793 14.0178C4.28623 14.039 4.25676 14.0629 4.22991 14.0898C4.20306 14.1166 4.17882 14.1461 4.15793 14.1778C4.13668 14.2095 4.11878 14.2427 4.10423 14.2781C4.08969 14.3132 4.0785 14.3493 4.07104 14.387C4.06358 14.4243 4.06022 14.462 4.06022 14.5C4.06022 14.538 4.06358 14.5757 4.07104 14.613C4.0785 14.6503 4.08969 14.6868 4.10423 14.7219C4.11878 14.757 4.13668 14.7905 4.15793 14.8222C4.17882 14.8539 4.20306 14.883 4.22991 14.9102C4.25676 14.9371 4.28623 14.961 4.31793 14.9822C4.34963 15.0035 4.38282 15.0214 4.41825 15.0359C4.45331 15.0505 4.48948 15.0613 4.52677 15.0687C4.56407 15.0762 4.60211 15.0799 4.64015 15.0799C4.67819 15.0799 4.71586 15.0762 4.75315 15.0687C4.79044 15.0613 4.82699 15.0505 4.86205 15.0359C4.89711 15.0214 4.93067 15.0035 4.96237 14.9822C4.99407 14.961 5.02316 14.9371 5.05001 14.9102C5.07724 14.883 5.10111 14.8539 5.12236 14.8222C5.14362 14.7905 5.16115 14.757 5.17607 14.7219C5.19061 14.6868 5.20143 14.6503 5.20889 14.613C5.21635 14.5757 5.22007 14.538 5.22007 14.5C5.22007 14.462 5.21635 14.4243 5.20889 14.387C5.20143 14.3493 5.19061 14.3132 5.17607 14.2781C5.16115 14.2427 5.14362 14.2095 5.12236 14.1778C5.10111 14.1461 5.07724 14.1166 5.05001 14.0898C5.02316 14.0629 4.99407 14.039 4.96237 14.0178C4.93067 13.9965 4.89711 13.9786 4.86205 13.9641C4.82699 13.9495 4.79044 13.9387 4.75315 13.9313C4.71586 13.9238 4.67819 13.9201 4.64015 13.9201ZM24.3602 13.9201C24.3218 13.9201 24.2841 13.9238 24.2468 13.9313C24.2096 13.9387 24.1734 13.9495 24.138 13.9641C24.1029 13.9786 24.0693 13.9965 24.0376 14.0178C24.0063 14.039 23.9768 14.0629 23.95 14.0898C23.9231 14.1166 23.8989 14.1461 23.8776 14.1778C23.8568 14.2095 23.8389 14.2427 23.8243 14.2781C23.8098 14.3132 23.7986 14.3493 23.7911 14.387C23.7837 14.4243 23.7799 14.462 23.7799 14.5C23.7799 14.538 23.7837 14.5757 23.7911 14.613C23.7986 14.6503 23.8098 14.6868 23.8243 14.7219C23.8389 14.757 23.8568 14.7905 23.8776 14.8222C23.8989 14.8539 23.9231 14.883 23.95 14.9102C23.9768 14.9371 24.0063 14.961 24.0376 14.9822C24.0693 15.0035 24.1029 15.0214 24.138 15.0359C24.1734 15.0505 24.2096 15.0613 24.2468 15.0687C24.2841 15.0762 24.3218 15.0799 24.3602 15.0799C24.3983 15.0799 24.4359 15.0762 24.4732 15.0687C24.5105 15.0613 24.5467 15.0505 24.5821 15.0359C24.6172 15.0214 24.6507 15.0035 24.6824 14.9822C24.7138 14.961 24.7432 14.9371 24.7701 14.9102C24.7969 14.883 24.8212 14.8539 24.8424 14.8222C24.8633 14.7905 24.8812 14.757 24.8958 14.7219C24.9103 14.6868 24.9215 14.6503 24.929 14.613C24.9364 14.5757 24.9401 14.538 24.9401 14.5C24.9401 14.462 24.9364 14.4243 24.929 14.387C24.9215 14.3493 24.9103 14.3132 24.8958 14.2781C24.8812 14.2427 24.8633 14.2095 24.8424 14.1778C24.8212 14.1461 24.7969 14.1166 24.7701 14.0898C24.7432 14.0629 24.7138 14.039 24.6824 14.0178C24.6507 13.9965 24.6172 13.9786 24.5821 13.9641C24.5467 13.9495 24.5105 13.9387 24.4732 13.9313C24.4359 13.9238 24.3983 13.9201 24.3602 13.9201Z"
                                                            fill="white" />
                                                    </g>
                                                </svg> <span>{{ __('messages.forklifts') }} ID</span></div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="29" height="18" viewBox="0 0 29 18"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1061" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0"
                                                        width="29" height="18">
                                                        <path d="M0 0H29V17.4H0V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1061)">
                                                        <path
                                                            d="M1.16022 0C0.526222 0 0 0.525849 0 1.15985V16.2401C0 16.8738 0.526222 17.4 1.16022 17.4H27.8401C28.4742 17.4 29 16.8738 29 16.2401V1.15985C29 0.525849 28.4742 0 27.8401 0H1.16022ZM1.16022 1.15985H27.8401V16.2401H1.16022V1.15985ZM4.64015 2.32007C4.60211 2.32007 4.56407 2.3238 4.52677 2.33126C4.48948 2.33872 4.45331 2.34954 4.41825 2.36408C4.38282 2.37863 4.34963 2.39653 4.31793 2.41779C4.28623 2.43904 4.25676 2.46291 4.22991 2.48976C4.20306 2.51662 4.17882 2.54608 4.15793 2.57778C4.13668 2.60948 4.11878 2.64267 4.10423 2.6781C4.08969 2.71316 4.0785 2.74933 4.07104 2.787C4.06358 2.82429 4.06022 2.86196 4.06022 2.9C4.06022 2.93804 4.06358 2.97571 4.07104 3.013C4.0785 3.0503 4.08969 3.08684 4.10423 3.1219C4.11878 3.15696 4.13668 3.19052 4.15793 3.22222C4.17882 3.25392 4.20306 3.28301 4.22991 3.31024C4.25676 3.33709 4.28623 3.36096 4.31793 3.38221C4.34963 3.40347 4.38282 3.42137 4.41825 3.43592C4.45331 3.45046 4.48948 3.46128 4.52677 3.46874C4.56407 3.4762 4.60211 3.47993 4.64015 3.47993C4.67819 3.47993 4.71586 3.4762 4.75315 3.46874C4.79044 3.46128 4.82699 3.45046 4.86205 3.43592C4.89711 3.42137 4.93067 3.40347 4.96237 3.38221C4.99407 3.36096 5.02316 3.33709 5.05001 3.31024C5.07724 3.28301 5.10111 3.25392 5.12236 3.22222C5.14362 3.19052 5.16115 3.15696 5.17607 3.1219C5.19061 3.08684 5.20143 3.0503 5.20889 3.013C5.21635 2.97571 5.22007 2.93804 5.22007 2.9C5.22007 2.86196 5.21635 2.82429 5.20889 2.787C5.20143 2.74933 5.19061 2.71316 5.17607 2.6781C5.16115 2.64267 5.14362 2.60948 5.12236 2.57778C5.10111 2.54608 5.07724 2.51662 5.05001 2.48976C5.02316 2.46291 4.99407 2.43904 4.96237 2.41779C4.93067 2.39653 4.89711 2.37863 4.86205 2.36408C4.82699 2.34954 4.79044 2.33872 4.75315 2.33126C4.71586 2.3238 4.67819 2.32007 4.64015 2.32007ZM24.3602 2.32007C24.3218 2.32007 24.2841 2.3238 24.2468 2.33126C24.2096 2.33872 24.1734 2.34954 24.138 2.36408C24.1029 2.37863 24.0693 2.39653 24.0376 2.41779C24.0063 2.43904 23.9768 2.46291 23.95 2.48976C23.9231 2.51662 23.8989 2.54608 23.8776 2.57778C23.8568 2.60948 23.8389 2.64267 23.8243 2.6781C23.8098 2.71316 23.7986 2.74933 23.7911 2.787C23.7837 2.82429 23.7799 2.86196 23.7799 2.9C23.7799 2.93804 23.7837 2.97571 23.7911 3.013C23.7986 3.0503 23.8098 3.08684 23.8243 3.1219C23.8389 3.15696 23.8568 3.19052 23.8776 3.22222C23.8989 3.25392 23.9231 3.28301 23.95 3.31024C23.9768 3.33709 24.0063 3.36096 24.0376 3.38221C24.0693 3.40347 24.1029 3.42137 24.138 3.43592C24.1734 3.45046 24.2096 3.46128 24.2468 3.46874C24.2841 3.4762 24.3218 3.47993 24.3602 3.47993C24.3983 3.47993 24.4359 3.4762 24.4732 3.46874C24.5105 3.46128 24.5467 3.45046 24.5821 3.43592C24.6172 3.42137 24.6507 3.40347 24.6824 3.38221C24.7138 3.36096 24.7432 3.33709 24.7701 3.31024C24.7969 3.28301 24.8212 3.25392 24.8424 3.22222C24.8633 3.19052 24.8812 3.15696 24.8958 3.1219C24.9103 3.08684 24.9215 3.0503 24.929 3.013C24.9364 2.97571 24.9401 2.93804 24.9401 2.9C24.9401 2.86196 24.9364 2.82429 24.929 2.787C24.9215 2.74933 24.9103 2.71316 24.8958 2.6781C24.8812 2.64267 24.8633 2.60948 24.8424 2.57778C24.8212 2.54608 24.7969 2.51662 24.7701 2.48976C24.7432 2.46291 24.7138 2.43904 24.6824 2.41779C24.6507 2.39653 24.6172 2.37863 24.5821 2.36408C24.5467 2.34954 24.5105 2.33872 24.4732 2.33126C24.4359 2.3238 24.3983 2.32007 24.3602 2.32007ZM7.6759 5.8C7.18026 5.8 6.72788 5.83431 6.37993 5.91114V11.54C6.64099 11.5743 7.00647 11.6 7.44132 11.6C8.42477 11.6 9.01588 11.3964 9.36384 11.0223C9.64243 10.7422 9.79869 10.3756 9.79869 9.89976C9.79869 9.27023 9.43432 8.71753 8.75557 8.52994V8.496C9.33848 8.24949 9.60737 7.75571 9.60737 7.24552C9.60737 6.84573 9.47758 6.46309 9.16431 6.20763C8.75557 5.8675 8.22413 5.8 7.6759 5.8ZM12.8065 5.8C11.6668 5.8 10.4401 6.63726 10.4401 8.78503C10.4401 10.3995 11.1536 11.6 12.6502 11.6C13.0504 11.6 13.3718 11.5411 13.5371 11.465L13.4237 10.533C13.2846 10.5752 13.0672 10.6177 12.8755 10.6177C12.1796 10.6177 11.65 10.0862 11.65 8.72499C11.65 7.31303 12.2318 6.77189 12.8755 6.77189C13.1279 6.77189 13.2764 6.82261 13.4069 6.88191L13.5982 5.95179C13.4852 5.87571 13.2066 5.8 12.8065 5.8ZM21.4748 5.8C20.9579 5.8 20.4675 5.98535 20.2049 6.15355L20.4067 7.05159C20.617 6.91957 20.9049 6.7607 21.2641 6.7607C21.7369 6.7607 21.9913 7.0874 21.9913 7.54574C21.9913 8.3651 21.3868 9.15014 20.6513 10.0933L20.0826 10.8239V11.6H23.2V10.586H21.4565V10.5692L21.7989 10.1634C22.456 9.39628 23.1206 8.53255 23.1206 7.45736C23.1206 6.63763 22.7182 5.8 21.4748 5.8ZM25.3545 5.8C24.885 5.8 24.424 5.9488 24.189 6.09686L24.3375 6.95761C24.5463 6.82708 24.7977 6.73236 25.0498 6.73236C25.45 6.73236 25.7114 6.97514 25.7114 7.38463C25.7114 7.9336 25.1717 8.10777 24.7544 8.11672H24.6411V8.95248H24.7984C25.3813 8.95248 25.8598 9.22287 25.8598 9.84978C25.8598 10.3283 25.5551 10.6676 25.0069 10.6676C24.7022 10.6676 24.3893 10.5807 24.1629 10.4502L23.9977 11.3475C24.2498 11.4866 24.65 11.5989 25.111 11.5989C26.3379 11.5989 26.9995 10.7545 26.9995 9.89267C26.9995 9.12665 26.5815 8.63809 26.0332 8.45535V8.43819C26.5293 8.20324 26.8422 7.73333 26.8422 7.16721C26.8422 6.44444 26.3465 5.8 25.3545 5.8ZM18.1295 5.87235L16.8201 6.55111L17.0125 7.45848L17.9799 6.95649H17.9971V11.6H19.1402V5.87235H18.1295ZM3.07677 5.89958L1.80691 11.5978H2.91119L3.17188 10.2962H4.22544L4.47792 11.5978H5.58257L4.44286 5.89958H3.07677ZM7.81538 6.63241C8.28529 6.63241 8.48593 6.95687 8.48593 7.37344C8.48593 7.84074 8.17229 8.18124 7.76317 8.18124H7.51964V6.66672C7.58938 6.64099 7.69343 6.63241 7.81538 6.63241ZM3.71115 6.94754H3.73726C3.78984 7.32795 3.86816 7.89556 3.92858 8.2424L4.11989 9.43395H3.28525L3.50268 8.25023C3.56309 7.92092 3.65073 7.32795 3.71115 6.94754ZM13.9201 8.12007V9.27993H16.2401V8.12007H13.9201ZM7.51964 9.00581H7.76317C8.21555 9.01402 8.61609 9.312 8.61609 9.88148C8.61609 10.4685 8.23345 10.74 7.77212 10.74C7.6677 10.74 7.58938 10.74 7.51964 10.7232V9.00581ZM4.64015 13.9201C4.60211 13.9201 4.56407 13.9238 4.52677 13.9313C4.48948 13.9387 4.45331 13.9495 4.41825 13.9641C4.38282 13.9786 4.34963 13.9965 4.31793 14.0178C4.28623 14.039 4.25676 14.0629 4.22991 14.0898C4.20306 14.1166 4.17882 14.1461 4.15793 14.1778C4.13668 14.2095 4.11878 14.2427 4.10423 14.2781C4.08969 14.3132 4.0785 14.3493 4.07104 14.387C4.06358 14.4243 4.06022 14.462 4.06022 14.5C4.06022 14.538 4.06358 14.5757 4.07104 14.613C4.0785 14.6503 4.08969 14.6868 4.10423 14.7219C4.11878 14.757 4.13668 14.7905 4.15793 14.8222C4.17882 14.8539 4.20306 14.883 4.22991 14.9102C4.25676 14.9371 4.28623 14.961 4.31793 14.9822C4.34963 15.0035 4.38282 15.0214 4.41825 15.0359C4.45331 15.0505 4.48948 15.0613 4.52677 15.0687C4.56407 15.0762 4.60211 15.0799 4.64015 15.0799C4.67819 15.0799 4.71586 15.0762 4.75315 15.0687C4.79044 15.0613 4.82699 15.0505 4.86205 15.0359C4.89711 15.0214 4.93067 15.0035 4.96237 14.9822C4.99407 14.961 5.02316 14.9371 5.05001 14.9102C5.07724 14.883 5.10111 14.8539 5.12236 14.8222C5.14362 14.7905 5.16115 14.757 5.17607 14.7219C5.19061 14.6868 5.20143 14.6503 5.20889 14.613C5.21635 14.5757 5.22007 14.538 5.22007 14.5C5.22007 14.462 5.21635 14.4243 5.20889 14.387C5.20143 14.3493 5.19061 14.3132 5.17607 14.2781C5.16115 14.2427 5.14362 14.2095 5.12236 14.1778C5.10111 14.1461 5.07724 14.1166 5.05001 14.0898C5.02316 14.0629 4.99407 14.039 4.96237 14.0178C4.93067 13.9965 4.89711 13.9786 4.86205 13.9641C4.82699 13.9495 4.79044 13.9387 4.75315 13.9313C4.71586 13.9238 4.67819 13.9201 4.64015 13.9201ZM24.3602 13.9201C24.3218 13.9201 24.2841 13.9238 24.2468 13.9313C24.2096 13.9387 24.1734 13.9495 24.138 13.9641C24.1029 13.9786 24.0693 13.9965 24.0376 14.0178C24.0063 14.039 23.9768 14.0629 23.95 14.0898C23.9231 14.1166 23.8989 14.1461 23.8776 14.1778C23.8568 14.2095 23.8389 14.2427 23.8243 14.2781C23.8098 14.3132 23.7986 14.3493 23.7911 14.387C23.7837 14.4243 23.7799 14.462 23.7799 14.5C23.7799 14.538 23.7837 14.5757 23.7911 14.613C23.7986 14.6503 23.8098 14.6868 23.8243 14.7219C23.8389 14.757 23.8568 14.7905 23.8776 14.8222C23.8989 14.8539 23.9231 14.883 23.95 14.9102C23.9768 14.9371 24.0063 14.961 24.0376 14.9822C24.0693 15.0035 24.1029 15.0214 24.138 15.0359C24.1734 15.0505 24.2096 15.0613 24.2468 15.0687C24.2841 15.0762 24.3218 15.0799 24.3602 15.0799C24.3983 15.0799 24.4359 15.0762 24.4732 15.0687C24.5105 15.0613 24.5467 15.0505 24.5821 15.0359C24.6172 15.0214 24.6507 15.0035 24.6824 14.9822C24.7138 14.961 24.7432 14.9371 24.7701 14.9102C24.7969 14.883 24.8212 14.8539 24.8424 14.8222C24.8633 14.7905 24.8812 14.757 24.8958 14.7219C24.9103 14.6868 24.9215 14.6503 24.929 14.613C24.9364 14.5757 24.9401 14.538 24.9401 14.5C24.9401 14.462 24.9364 14.4243 24.929 14.387C24.9215 14.3493 24.9103 14.3132 24.8958 14.2781C24.8812 14.2427 24.8633 14.2095 24.8424 14.1778C24.8212 14.1461 24.7969 14.1166 24.7701 14.0898C24.7432 14.0629 24.7138 14.039 24.6824 14.0178C24.6507 13.9965 24.6172 13.9786 24.5821 13.9641C24.5467 13.9495 24.5105 13.9387 24.4732 13.9313C24.4359 13.9238 24.3983 13.9201 24.3602 13.9201Z"
                                                            fill="white" />
                                                    </g>
                                                </svg> <span>{{ __('messages.certification') }}</span></div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="16" height="25" viewBox="0 0 16 25"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M8.17715 18.1262L8.89174 24.0835H6.44636L7.26081 18.1462C7.53588 18.3836 7.91767 18.3859 8.17715 18.1262ZM7.11863 14.8036H8.28369L8.77852 15.7202L7.70014 17.3006L6.6238 15.7202L7.11863 14.8036ZM1.17156 14.6549C1.02066 14.899 0.856396 15.1344 0.754312 15.4028C0.856396 15.1299 1.01843 14.9012 1.17156 14.6549ZM14.2198 14.6371C14.3774 14.8901 14.5459 15.1255 14.6502 15.4094C14.5459 15.1299 14.3774 14.8879 14.2198 14.6371ZM6.8547 14.3574L6.79029 14.4729L6.10243 15.7469L7.51379 17.8199C7.50934 17.811 7.49152 17.8288 7.48484 17.8199L6.96123 17.0452L5.93371 24.5317H9.39103L8.48786 16.981L8.15061 17.4669L7.91099 17.8199C7.90431 17.8288 7.8954 17.811 7.89095 17.8199L9.30008 15.7469L8.55004 14.3574H6.8547ZM2.18349 13.5318C1.95501 13.707 1.7308 13.8869 1.54445 14.1022C1.73302 13.8824 1.95278 13.7093 2.18349 13.5318ZM13.2123 13.5251C13.4475 13.707 13.6695 13.8824 13.8647 14.1089C13.6739 13.8869 13.443 13.7048 13.2123 13.5251ZM11.599 13.1944C13.2877 13.6428 14.4839 15.1498 14.4839 16.9077V24.0835H9.81273L8.96951 17.063L11.599 13.1944ZM3.80348 13.1944L6.47735 17.1297L5.52092 24.0835H0.918575V16.9077C0.918575 15.1498 2.11241 13.6428 3.80348 13.1944ZM9.84818 13.0479H10.5938L9.35558 14.8658L9.0781 14.353L9.84818 13.0479ZM6.61712 13.0479H8.78521L8.2926 13.8891H7.10768L6.61712 13.0479ZM4.80651 13.0479H5.55655L6.322 14.3552L6.04693 14.868L4.80651 13.0479ZM11.8654 12.8304C12.1516 12.9169 12.4157 13.019 12.6709 13.1612C12.4179 13.0234 12.1494 12.9147 11.8654 12.8304ZM3.53491 12.8304C3.25538 12.9147 2.98681 13.0234 2.73605 13.1589C2.99126 13.019 3.25315 12.9147 3.53491 12.8304ZM5.8383 12.5995L6.03357 12.937L6.85247 14.3353H8.54781L9.56643 12.5995H5.8383ZM6.27541 11.794C7.20531 12.1047 8.19497 12.1047 9.12691 11.794V12.1312H6.27541V11.794ZM5.8294 11.1924V12.5797H9.57311V11.1924L9.26463 11.319C8.26383 11.7363 7.13868 11.7363 6.13565 11.319L5.8294 11.1924ZM11.4038 9.17932C11.0576 9.97168 10.4895 10.662 9.71065 11.1037L9.59743 11.1679V12.5797H10.625C10.6738 12.5797 10.7137 12.6062 10.7647 12.6084C10.7181 12.6084 10.6693 12.5995 10.6227 12.5995H9.59074L9.52634 12.7105L8.56786 14.3441L9.31122 15.7246L11.3527 12.7261C11.3572 12.7261 11.3705 12.7306 11.375 12.7306L11.3305 12.7994L8.50568 16.9498L9.41553 24.5317H14.93V16.9099C14.93 16.6346 14.8433 16.3817 14.7922 16.1198C14.8433 16.3861 14.952 16.6302 14.952 16.9099V24.554H0.450471V16.9099C0.450471 16.6569 0.552556 16.4349 0.592461 16.1951C0.554597 16.4327 0.470331 16.6614 0.470331 16.9099V24.5317H5.91162L6.94119 17.0209L4.02306 12.7328C4.02974 12.7328 4.04088 12.7283 4.04756 12.7283L6.08906 15.7268L6.83242 14.3463L5.80954 12.6017H4.66879C4.70888 12.6017 4.73988 12.5797 4.77755 12.5797H5.80508V11.1702L5.69409 11.1059C4.91509 10.6664 4.34936 9.97836 4.00097 9.18823C4.63334 10.6087 6.0447 11.6119 7.69791 11.6119C9.35558 11.6119 10.7736 10.6065 11.4015 9.17932H11.4038ZM7.62237 5.84561C7.67787 5.84561 7.72668 5.84561 7.77995 5.84561C8.80748 5.89443 9.81273 6.13627 10.7469 6.55798C10.9245 6.63797 11.1198 6.60252 11.3084 6.59138V7.55469C11.3084 9.54998 9.69728 11.1635 7.70014 11.1635C5.70522 11.1635 4.09415 9.54998 4.09415 7.55469V6.59138C4.28495 6.60252 4.48021 6.6402 4.65784 6.55798C5.592 6.13627 6.59726 5.89443 7.62237 5.84561ZM7.60028 5.37732C7.66692 5.37287 7.73336 5.37287 7.8 5.37732C8.88506 5.42836 9.95027 5.6858 10.9399 6.13182C11.3438 6.3139 11.8297 6.083 11.9407 5.65035C11.9563 5.59485 11.9563 5.53713 11.9608 5.48163C11.9496 5.53936 11.9786 5.59708 11.9608 5.65462C11.934 5.75689 11.8875 5.85007 11.821 5.9321L11.7722 5.99206V7.55469C11.7722 8.08943 11.6345 8.59558 11.4414 9.07501C11.6322 8.60449 11.7477 8.09388 11.7477 7.55469V6.08969L11.457 6.18286C11.2816 6.23836 11.0931 6.22741 10.9245 6.15186C9.9369 5.70566 8.87615 5.45045 7.79554 5.39941C7.72891 5.39273 7.66246 5.39273 7.5936 5.39941C6.51522 5.45045 5.45447 5.70566 4.46685 6.15186C4.29831 6.22741 4.10751 6.23836 3.92988 6.18286L3.63922 6.08969V7.55469C3.63922 8.08943 3.7569 8.59781 3.9477 9.0661C3.75244 8.5889 3.6214 8.08516 3.6214 7.55469V5.99428L3.56813 5.93433C3.50391 5.85229 3.45955 5.75689 3.43505 5.65685C3.42391 5.61249 3.44396 5.5659 3.43505 5.51931C3.44396 5.56367 3.43951 5.60803 3.45064 5.65239C3.56145 6.08523 4.04756 6.31613 4.45144 6.13405C5.44333 5.68803 6.50854 5.43059 7.59137 5.37955L7.60028 5.37732ZM7.41839 4.53169C8.82511 4.50274 10.2233 4.71804 11.5658 5.14197C11.5502 5.27524 11.5368 5.40832 11.5081 5.53936C11.4615 5.71012 11.2839 5.7968 11.122 5.72348C10.0811 5.25296 8.96283 4.98439 7.82209 4.93112C7.74227 4.92444 7.66023 4.92444 7.58024 4.93112C6.43745 4.98439 5.31897 5.25296 4.27827 5.72348C4.11401 5.7968 3.93656 5.71012 3.8922 5.53936C3.85898 5.40832 3.84784 5.27524 3.83225 5.14197C4.99509 4.77354 6.20006 4.56046 7.41839 4.53169ZM7.70014 4.06117C9.06269 4.06117 10.4208 4.2698 11.7343 4.68927L11.9652 4.7624C11.9652 4.77131 11.9652 4.78022 11.9652 4.78913L11.8875 4.76463C10.4451 4.28298 8.92942 4.05226 7.40948 4.08549C6.08461 4.11444 4.76865 4.34515 3.51041 4.76463L3.43951 4.7869C3.43951 4.77799 3.43951 4.77131 3.43951 4.7624L3.66799 4.68927C4.97727 4.2698 6.33982 4.06117 7.70014 4.06117ZM3.45064 3.94573C3.45064 3.96113 3.47273 3.96781 3.46827 3.9834C3.45732 4.03222 3.45064 4.08103 3.43951 4.13208C3.45064 4.08549 3.4306 4.0389 3.43951 3.99231L3.45064 3.94573ZM11.9496 3.93904L11.9608 3.99454C11.9786 4.04558 11.9496 4.10108 11.9608 4.15435C11.9496 4.09885 11.9452 4.0389 11.9276 3.9834C11.9276 3.96559 11.9452 3.95668 11.9452 3.93904H11.9496ZM11.3594 1.33775C11.6877 1.48642 12.045 1.56864 12.3535 1.75945C13.0369 2.18115 13.0369 3.15336 12.3535 3.57507C12.2603 3.63279 12.1649 3.68829 12.0695 3.74378L12.0207 3.77033C12.0317 3.76142 12.0207 3.73933 12.0384 3.73265C12.136 3.67492 12.2336 3.6172 12.3335 3.55725C12.9881 3.15336 12.9881 2.18338 12.3335 1.77949C12.0274 1.59073 11.6833 1.48642 11.3594 1.33775ZM8.10625 0.924953C9.51984 0.991401 10.8933 1.41756 12.0983 2.15888C12.4844 2.39645 12.4844 2.93806 12.0983 3.17768C12.0074 3.23318 11.912 3.28867 11.8166 3.34417C11.5524 3.49284 11.4216 3.80578 11.4992 4.09885C11.5059 4.12539 11.5125 4.15435 11.517 4.18089C9.0226 3.45516 6.37972 3.45516 3.88329 4.18089C3.88775 4.15435 3.89443 4.12539 3.89889 4.09885C3.98092 3.80578 3.85007 3.49284 3.58372 3.34417C3.48832 3.28867 3.39514 3.23318 3.30197 3.17768C2.91572 2.93806 2.91572 2.39645 3.30197 2.15888C4.7421 1.27111 6.4174 0.842729 8.10848 0.924953H8.10625ZM5.40342 0.785005C4.58675 1.00699 3.7968 1.33106 3.06662 1.77949C2.41198 2.18115 2.41198 3.15336 3.06662 3.55725C3.16648 3.6172 3.26188 3.67492 3.36396 3.73265C3.3751 3.73933 3.36396 3.75696 3.37955 3.7681L3.33519 3.74156C3.23979 3.68829 3.14662 3.63279 3.05344 3.57507C2.3743 3.15782 2.3743 2.20565 3.03562 1.77727L3.06439 1.75945C3.79235 1.31102 4.58675 1.00699 5.40788 0.785005H5.40342ZM8.9916 0.629651C9.39771 0.689602 9.79714 0.725053 10.1921 0.840501C9.8016 0.72728 9.39326 0.689602 8.9916 0.629651ZM7.27844 0.454437C7.45829 0.445527 7.62905 0.507706 7.80891 0.509933C7.13422 0.503251 6.46844 0.569699 5.81603 0.711875C6.29991 0.605336 6.77915 0.478751 7.27621 0.454437H7.27844ZM7.25635 0.00823459C5.71413 0.0837771 4.22277 0.549839 2.90254 1.34665H2.86913L2.81363 1.37988C1.86165 1.96584 1.86165 3.36867 2.81363 3.95464C2.87581 3.99454 2.94022 4.02999 3.00685 4.06767C2.88918 4.63155 2.86022 5.21083 3.00685 5.76784C3.04008 5.89443 3.10448 6.00542 3.17316 6.11419V7.55469C3.17316 9.13719 4.01192 10.5886 5.35684 11.4055V12.1312H4.77533C2.14136 12.1312 0 14.2731 0 16.9077V25H15.3958V16.9077C15.3958 14.2731 13.2545 12.1312 10.6205 12.1312H10.039V11.4055C11.3837 10.5864 12.2227 9.13719 12.2227 7.55469V6.11419C12.2936 6.00542 12.3602 5.89443 12.3934 5.76784C12.5376 5.21083 12.5089 4.63155 12.3934 4.06767C12.4578 4.02999 12.52 3.99454 12.5842 3.95464C13.534 3.36867 13.534 1.96584 12.5842 1.37988C10.9887 0.39894 9.13582 -0.0782588 7.26526 0.0104619C7.26526 0.0104619 7.26081 0.0104619 7.25635 0.0104619V0.00823459Z"
                                                        fill="white" />
                                                </svg>
                                                <span>{{ __('messages.certification_status') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="14" height="24" viewBox="0 0 14 24"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1096" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="1" y="18"
                                                        width="12" height="6">
                                                        <path d="M1.2959 18.0378H12.5775V24H1.2959V18.0378Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1096)">
                                                        <path
                                                            d="M4.37123 18.7501C4.25863 18.5251 4.12726 18.3001 3.99606 18.0752C2.38261 18.6377 1.31323 19.6313 1.31323 20.8127C1.31323 22.5938 3.78963 24.0002 6.94146 24.0002C10.0933 24.0002 12.5697 22.5938 12.5697 20.8127C12.5697 19.6313 11.5003 18.6377 9.88686 18.0752C9.7555 18.3001 9.64289 18.5251 9.51169 18.7501C10.8812 19.1814 11.8192 19.9502 11.8192 20.8127C11.8192 22.1252 9.58676 23.2502 6.94146 23.2502C4.29617 23.2502 2.06357 22.1252 2.06357 20.8127C2.06357 19.9502 3.00158 19.2002 4.37123 18.7501Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M6.94158 0C3.1706 0 0 3.18753 0 6.93756C0 10.6313 6.35997 20.7751 6.62254 21.1877C6.69761 21.3001 6.81021 21.3564 6.94158 21.3564C7.07295 21.3564 7.18538 21.2813 7.26045 21.1877C7.52319 20.7564 13.883 10.6125 13.883 6.93756C13.883 3.18753 10.7124 0 6.94158 0ZM6.94158 9.93758C5.08416 9.93758 3.56454 8.41881 3.56454 6.56256C3.56454 4.70631 5.08416 3.18753 6.94158 3.18753C8.79883 3.18753 10.3185 4.70631 10.3185 6.56256C10.3185 8.41881 8.79883 9.93758 6.94158 9.93758Z"
                                                        fill="white" />
                                                    <path
                                                        d="M8.06716 6.56254C8.06716 6.5994 8.06531 6.6361 8.06163 6.6728C8.05811 6.70949 8.05258 6.74585 8.04537 6.78205C8.03834 6.81807 8.02929 6.85376 8.01856 6.88912C8.00784 6.92431 7.99544 6.95899 7.98136 6.99301C7.96729 7.02702 7.95154 7.06037 7.93411 7.09287C7.91685 7.12538 7.89792 7.15688 7.87731 7.18755C7.85687 7.21821 7.83492 7.2477 7.81162 7.27619C7.78817 7.30467 7.76353 7.33198 7.73739 7.35796C7.71125 7.3841 7.68411 7.40873 7.65546 7.43219C7.62697 7.45548 7.59748 7.47743 7.56682 7.49787C7.53615 7.51848 7.50465 7.53725 7.47214 7.55467C7.43964 7.5721 7.40629 7.58785 7.37228 7.60193C7.33809 7.616 7.30341 7.6284 7.26822 7.63912C7.23287 7.64985 7.19718 7.65873 7.16098 7.66593C7.12496 7.67314 7.08843 7.6785 7.05173 7.68219C7.01504 7.68571 6.97834 7.68755 6.94148 7.68755C6.90461 7.68755 6.86775 7.68571 6.83105 7.68219C6.79436 7.6785 6.758 7.67314 6.7218 7.66593C6.68561 7.65873 6.64992 7.64985 6.61473 7.63912C6.57937 7.6284 6.54469 7.616 6.51067 7.60193C6.47666 7.58785 6.44331 7.5721 6.41081 7.55467C6.3783 7.53725 6.3468 7.51848 6.31614 7.49787C6.28547 7.47743 6.25581 7.45548 6.22733 7.43219C6.19884 7.40873 6.17153 7.3841 6.14556 7.35796C6.11942 7.33198 6.09462 7.30467 6.07133 7.27619C6.04787 7.2477 6.02592 7.21821 6.00548 7.18755C5.98503 7.15688 5.9661 7.12538 5.94867 7.09287C5.93125 7.06037 5.91566 7.02702 5.90142 6.99301C5.88734 6.95899 5.87495 6.92431 5.86422 6.88912C5.8535 6.85376 5.84462 6.81807 5.83741 6.78205C5.83021 6.74585 5.82484 6.70949 5.82116 6.6728C5.81764 6.6361 5.8158 6.5994 5.8158 6.56254C5.8158 6.52568 5.81764 6.48898 5.82116 6.45228C5.82484 6.41559 5.83021 6.37923 5.83741 6.34303C5.84462 6.30684 5.8535 6.27115 5.86422 6.23596C5.87495 6.20077 5.88734 6.16609 5.90142 6.13207C5.91566 6.09789 5.93125 6.06471 5.94867 6.03221C5.9661 5.9997 5.98503 5.9682 6.00548 5.93753C6.02592 5.90687 6.04787 5.87738 6.07133 5.84889C6.09462 5.82041 6.11942 5.7931 6.14556 5.76696C6.17153 5.74098 6.19884 5.71619 6.22733 5.69289C6.25581 5.66944 6.28547 5.64765 6.31614 5.62704C6.3468 5.6066 6.3783 5.58767 6.41081 5.57041C6.44331 5.55298 6.47666 5.53723 6.51067 5.52315C6.54469 5.50908 6.57937 5.49668 6.61473 5.48596C6.64992 5.47523 6.68561 5.46635 6.7218 5.45915C6.758 5.45194 6.79436 5.44658 6.83105 5.44289C6.86775 5.43937 6.90461 5.43753 6.94148 5.43753C6.97834 5.43753 7.01504 5.43937 7.05173 5.44289C7.08843 5.44658 7.12496 5.45194 7.16098 5.45915C7.19718 5.46635 7.23287 5.47523 7.26822 5.48596C7.30341 5.49668 7.33809 5.50908 7.37228 5.52315C7.40629 5.53723 7.43964 5.55298 7.47214 5.57041C7.50465 5.58767 7.53615 5.6066 7.56682 5.62704C7.59748 5.64765 7.62697 5.66944 7.65562 5.69289C7.68411 5.71619 7.71125 5.74098 7.73739 5.76696C7.76353 5.7931 7.78817 5.82041 7.81162 5.84889C7.83492 5.87738 7.85687 5.90687 7.87731 5.93753C7.89792 5.9682 7.91685 5.9997 7.93411 6.03221C7.95154 6.06471 7.96729 6.09789 7.98136 6.13207C7.99544 6.16609 8.00784 6.20077 8.01856 6.23596C8.02929 6.27115 8.03834 6.30684 8.04537 6.34303C8.05258 6.37923 8.05811 6.41559 8.06163 6.45228C8.06531 6.48898 8.06716 6.52568 8.06716 6.56254Z"
                                                        fill="white" />
                                                </svg>
                                                <span>{{ __('messages.last_renewal_date') }}</span>
                                            </div>
                                        </th>
                                        <th class="th-lg" scope="col">
                                            <div><svg width="14" height="24" viewBox="0 0 14 24"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1096" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="1" y="18"
                                                        width="12" height="6">
                                                        <path d="M1.2959 18.0378H12.5775V24H1.2959V18.0378Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1096)">
                                                        <path
                                                            d="M4.37123 18.7501C4.25863 18.5251 4.12726 18.3001 3.99606 18.0752C2.38261 18.6377 1.31323 19.6313 1.31323 20.8127C1.31323 22.5938 3.78963 24.0002 6.94146 24.0002C10.0933 24.0002 12.5697 22.5938 12.5697 20.8127C12.5697 19.6313 11.5003 18.6377 9.88686 18.0752C9.7555 18.3001 9.64289 18.5251 9.51169 18.7501C10.8812 19.1814 11.8192 19.9502 11.8192 20.8127C11.8192 22.1252 9.58676 23.2502 6.94146 23.2502C4.29617 23.2502 2.06357 22.1252 2.06357 20.8127C2.06357 19.9502 3.00158 19.2002 4.37123 18.7501Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M6.94158 0C3.1706 0 0 3.18753 0 6.93756C0 10.6313 6.35997 20.7751 6.62254 21.1877C6.69761 21.3001 6.81021 21.3564 6.94158 21.3564C7.07295 21.3564 7.18538 21.2813 7.26045 21.1877C7.52319 20.7564 13.883 10.6125 13.883 6.93756C13.883 3.18753 10.7124 0 6.94158 0ZM6.94158 9.93758C5.08416 9.93758 3.56454 8.41881 3.56454 6.56256C3.56454 4.70631 5.08416 3.18753 6.94158 3.18753C8.79883 3.18753 10.3185 4.70631 10.3185 6.56256C10.3185 8.41881 8.79883 9.93758 6.94158 9.93758Z"
                                                        fill="white" />
                                                    <path
                                                        d="M8.06716 6.56254C8.06716 6.5994 8.06531 6.6361 8.06163 6.6728C8.05811 6.70949 8.05258 6.74585 8.04537 6.78205C8.03834 6.81807 8.02929 6.85376 8.01856 6.88912C8.00784 6.92431 7.99544 6.95899 7.98136 6.99301C7.96729 7.02702 7.95154 7.06037 7.93411 7.09287C7.91685 7.12538 7.89792 7.15688 7.87731 7.18755C7.85687 7.21821 7.83492 7.2477 7.81162 7.27619C7.78817 7.30467 7.76353 7.33198 7.73739 7.35796C7.71125 7.3841 7.68411 7.40873 7.65546 7.43219C7.62697 7.45548 7.59748 7.47743 7.56682 7.49787C7.53615 7.51848 7.50465 7.53725 7.47214 7.55467C7.43964 7.5721 7.40629 7.58785 7.37228 7.60193C7.33809 7.616 7.30341 7.6284 7.26822 7.63912C7.23287 7.64985 7.19718 7.65873 7.16098 7.66593C7.12496 7.67314 7.08843 7.6785 7.05173 7.68219C7.01504 7.68571 6.97834 7.68755 6.94148 7.68755C6.90461 7.68755 6.86775 7.68571 6.83105 7.68219C6.79436 7.6785 6.758 7.67314 6.7218 7.66593C6.68561 7.65873 6.64992 7.64985 6.61473 7.63912C6.57937 7.6284 6.54469 7.616 6.51067 7.60193C6.47666 7.58785 6.44331 7.5721 6.41081 7.55467C6.3783 7.53725 6.3468 7.51848 6.31614 7.49787C6.28547 7.47743 6.25581 7.45548 6.22733 7.43219C6.19884 7.40873 6.17153 7.3841 6.14556 7.35796C6.11942 7.33198 6.09462 7.30467 6.07133 7.27619C6.04787 7.2477 6.02592 7.21821 6.00548 7.18755C5.98503 7.15688 5.9661 7.12538 5.94867 7.09287C5.93125 7.06037 5.91566 7.02702 5.90142 6.99301C5.88734 6.95899 5.87495 6.92431 5.86422 6.88912C5.8535 6.85376 5.84462 6.81807 5.83741 6.78205C5.83021 6.74585 5.82484 6.70949 5.82116 6.6728C5.81764 6.6361 5.8158 6.5994 5.8158 6.56254C5.8158 6.52568 5.81764 6.48898 5.82116 6.45228C5.82484 6.41559 5.83021 6.37923 5.83741 6.34303C5.84462 6.30684 5.8535 6.27115 5.86422 6.23596C5.87495 6.20077 5.88734 6.16609 5.90142 6.13207C5.91566 6.09789 5.93125 6.06471 5.94867 6.03221C5.9661 5.9997 5.98503 5.9682 6.00548 5.93753C6.02592 5.90687 6.04787 5.87738 6.07133 5.84889C6.09462 5.82041 6.11942 5.7931 6.14556 5.76696C6.17153 5.74098 6.19884 5.71619 6.22733 5.69289C6.25581 5.66944 6.28547 5.64765 6.31614 5.62704C6.3468 5.6066 6.3783 5.58767 6.41081 5.57041C6.44331 5.55298 6.47666 5.53723 6.51067 5.52315C6.54469 5.50908 6.57937 5.49668 6.61473 5.48596C6.64992 5.47523 6.68561 5.46635 6.7218 5.45915C6.758 5.45194 6.79436 5.44658 6.83105 5.44289C6.86775 5.43937 6.90461 5.43753 6.94148 5.43753C6.97834 5.43753 7.01504 5.43937 7.05173 5.44289C7.08843 5.44658 7.12496 5.45194 7.16098 5.45915C7.19718 5.46635 7.23287 5.47523 7.26822 5.48596C7.30341 5.49668 7.33809 5.50908 7.37228 5.52315C7.40629 5.53723 7.43964 5.55298 7.47214 5.57041C7.50465 5.58767 7.53615 5.6066 7.56682 5.62704C7.59748 5.64765 7.62697 5.66944 7.65562 5.69289C7.68411 5.71619 7.71125 5.74098 7.73739 5.76696C7.76353 5.7931 7.78817 5.82041 7.81162 5.84889C7.83492 5.87738 7.85687 5.90687 7.87731 5.93753C7.89792 5.9682 7.91685 5.9997 7.93411 6.03221C7.95154 6.06471 7.96729 6.09789 7.98136 6.13207C7.99544 6.16609 8.00784 6.20077 8.01856 6.23596C8.02929 6.27115 8.03834 6.30684 8.04537 6.34303C8.05258 6.37923 8.05811 6.41559 8.06163 6.45228C8.06531 6.48898 8.06716 6.52568 8.06716 6.56254Z"
                                                        fill="white" />
                                                </svg>
                                                <span>{{ __('messages.duration') }}</span>
                                            </div>
                                        </th>
                                        <th width="20%" class="th-lg" scope="col">
                                            <div>
                                                <svg width="24" height="23" viewBox="0 0 24 23"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <mask id="mask0_2_1105" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="12" y="0"
                                                        width="2" height="1">
                                                        <path d="M12.3821 0H13.3468V0.925265H12.3821V0Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_2_1105)">
                                                        <path
                                                            d="M13.2859 0.878615H12.4236V0.021759H13.2807L13.2859 0.878615Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M10.4081 1.14797L10.2675 0.303002L11.1029 0.164154L11.2684 0.983906L10.4081 1.14797ZM8.4929 1.81235L8.20332 1.00565L9.00018 0.721284L9.30976 1.49611L8.8964 1.66829L8.4929 1.81235ZM6.83369 2.85792L6.29801 2.18861L6.69136 1.8825L7.06153 1.66684L7.49343 2.4063L7.1453 2.60863L6.83369 2.85792ZM5.3455 4.19161L4.6759 3.65622L4.99736 3.2646L5.31709 2.9785L5.88958 3.61593L5.59333 3.88203L5.3455 4.19161ZM4.11848 5.79111L3.3651 5.38123L3.60454 4.95107L3.8573 4.60496L4.54864 5.11021L4.31095 5.43805L4.11848 5.79111ZM3.23959 7.59497L2.42071 7.34394L2.57666 6.86044L2.76739 6.47723L3.5341 6.86044L3.3567 7.21669L3.23959 7.59497ZM2.63173 9.60261L1.8114 9.35158L1.92851 8.96866L1.99054 8.57212L2.83783 8.70256L2.75725 9.19447L2.63173 9.60261Z"
                                                        fill="white" />
                                                    <path d="M2.5715 11.587H1.71436V10.7304L2.5715 10.7255V11.587Z"
                                                        fill="white" />
                                                    <mask id="mask1_2_1105" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="1" y="0"
                                                        width="23" height="23">
                                                        <path d="M1.69592 0H24V22.2968H1.69592V0Z" fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask1_2_1105)">
                                                        <path
                                                            d="M12.8574 22.2957C6.71357 22.2957 1.71448 17.2995 1.71448 11.1589C1.71448 10.9229 1.90695 10.7304 2.1432 10.7304C2.37915 10.7304 2.57162 10.9229 2.57162 11.1589C2.57162 16.8275 7.18548 21.4388 12.8574 21.4388C18.5293 21.4388 23.1431 16.8275 23.1431 11.1589C23.1431 5.48987 18.5293 0.878615 12.8574 0.878615C12.6214 0.878615 12.4289 0.686141 12.4289 0.450187C12.4289 0.214233 12.6214 0.021759 12.8574 0.021759C19.0015 0.021759 24.0003 5.01796 24.0003 11.1589C24.0003 17.2995 19.0015 22.2957 12.8574 22.2957Z"
                                                            fill="white" />
                                                    </g>
                                                    <path
                                                        d="M3.85723 13.3004C3.74679 13.3004 3.6378 13.2587 3.55402 13.1749L2.14294 11.7644L0.731559 13.1749C0.564304 13.3422 0.292986 13.3422 0.125441 13.1749C-0.0418138 13.0076 -0.0418138 12.7366 0.125441 12.5694L1.83973 10.8559C2.00728 10.6887 2.2786 10.6887 2.44585 10.8559L4.16014 12.5694C4.32769 12.7366 4.32769 13.0076 4.16014 13.1749C4.07637 13.2587 3.96767 13.3004 3.85723 13.3004Z"
                                                        fill="white" />
                                                    <path d="M13.2856 4.73359H12.4285V2.1636H13.2856V4.73359Z"
                                                        fill="white" />
                                                    <path d="M13.2856 20.1537H12.4285V17.5837H13.2856V20.1537Z"
                                                        fill="white" />
                                                    <path
                                                        d="M16.9855 19.1632L15.7 16.9379L16.4432 16.5095L17.729 18.7348L16.9855 19.1632Z"
                                                        fill="white" />
                                                    <path
                                                        d="M20.4372 16.0277L18.2107 14.7427L18.6394 13.9998L20.8659 15.2848L20.4372 16.0277Z"
                                                        fill="white" />
                                                    <path d="M6.42886 11.5871H3.85742V10.7305H6.42886V11.5871Z"
                                                        fill="white" />
                                                    <path d="M19.2856 11.5871V10.7305H21.8571V11.5871H19.2856Z"
                                                        fill="white" />
                                                    <path
                                                        d="M5.27816 16.026L4.84973 15.2848L7.07622 13.9998L7.50465 14.7427L5.27816 16.026Z"
                                                        fill="white" />
                                                    <path
                                                        d="M18.6394 8.3158L18.2107 7.57461L20.4372 6.28961L20.8659 7.03081L18.6394 8.3158Z"
                                                        fill="white" />
                                                    <path
                                                        d="M8.72891 19.1615L7.98743 18.7334L9.273 16.5078L10.0148 16.9362L8.72891 19.1615Z"
                                                        fill="white" />
                                                    <path
                                                        d="M16.4431 5.80787L15.7017 5.37945L16.9872 3.15411L17.729 3.58254L16.4431 5.80787Z"
                                                        fill="white" />
                                                    <path
                                                        d="M10.1601 14.46L9.55396 13.8544L12.4286 10.9815V6.01868H13.2857V11.1589C13.2857 11.2726 13.2405 11.3813 13.1602 11.4616L10.1601 14.46Z"
                                                        fill="white" />
                                                </svg>
                                                <span>{{ __('messages.expiration_date') }} </span>
                                            </div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    @foreach ($response as $value)
                                        <tr class="forklifts" data="{{ json_encode($value) }}"
                                            style="cursor:pointer">
                                            
                                            <td>{{ $value->forklift->make }}</td>
                                            <td>{{ $value->forklift->reg_no }}</td>
                                            <td>Gas Emission Certificate,</td>
                                            <td>Expired </td>
                                            <td>5  </td>
                                            <td>12-Feb-2023</td>
                                            <td> 12-Feb-2023 </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- </div> --}}

    </div>
</div>

<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>


{{-- <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.0.3/js/dataTables.buttons.min.js"></script>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.0.3/css/buttons.dataTables.min.css">
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.4.1/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.flash.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.html5.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.4.1/js/buttons.print.min.js"></script> --}}

<script>
    // var table = $('#forklift_table').DataTable({
    //         "serverSide": false,
    //         "responsive": true,
    //         "rowReorder": true,
    //         "autoWidth": true,
    //         ajax: {
    //             url: "{{ url('/operational/control') }}" ,
    //             type: "GET",
    //             dataType: "json",
    //             //  success:function(){alert('hello');}
    //         },
    //         dom: 'Blfrtip',
    //         buttons: [
    //             'copy', 'csv', 'excel', 'pdf', 'print'
    //         ],
    //         // columns: [
    //         //     {
    //         //         "title": "#",
    //         //         render: function (data, type, row, meta) {
    //         //             return meta.row + meta.settings._iDisplayStart + 1;
    //         //         }
    //         //     },
    //         //     {
    //         //         data: 'duration',
    //         //         title: 'Geofence Name',
    //         //         render: function(data, type, row) {
    //         //             return row.geofence.name;
    //         //         }

    //         //     },
    //         //     {
    //         //         data: 'enter_time',
    //         //         title: 'Enter time'
    //         //     },
    //         //     {
    //         //         data: 'exit_time',
    //         //         title: 'Exit time',
    //         //     },
    //         //     {
    //         //         data: 'duration',
    //         //         title: 'Duration'
    //         //     },
    //         //     {
    //         //         data: 'moving_time',
    //         //         title: 'Moving Time',
    //         //         render: function(data, type, row) {
    //         //             var html = '<div class="text-nowrap align-middle">'+
    //         //                 '<span class="text-succcess">' + row.moving_time + '</span>';
    //         //             return html;
    //         //         }
    //         //     },
    //         //     {
    //         //         data: 'stop_time',
    //         //         title: 'Stop time',
    //         //         render: function(data, type, row) {
    //         //             var html = '<div class="text-nowrap align-middle">'+
    //         //                 '<span class="text-danger">' + row.stop_time + '</span>';
    //         //             return html;
    //         //         }
    //         //     },
    //         //     {
    //         //         data: 'idle_time',
    //         //         title: 'Idle time',
    //         //         render: function(data, type, row) {
    //         //             var html = '<div class="text-nowrap align-middle">'+
    //         //                 '<span class="text-warning">' + row.idle_time + '</span>';
    //         //             return html;
    //         //         }
    //         //     },
    //         // ]
    //     });


    $(document).on('ready', function() {

        $(".progress").each(function(){
  var $bar = $(this).find(".bar");
  var $val = $(this).find("span");
  var perc = parseInt( $val.text(), 10);
 
  $({p:0}).animate({p:perc}, {
    duration: 3000,
    easing: "swing",
    step: function(p) {
      $bar.css({
        transform: "rotate("+ (45+(p*1.8)) +"deg)", // 100%=180° so: ° = % * 1.8
        // 45 is to add the needed rotation to have the green borders at the bottom
      });
      $val.text(p|0);
    }
  });
}); 

    $("#reports_menu").addClass("menu-item-active");

        const firstForklift = document.querySelector('.forklifts:first-child');
        if (firstForklift) {
        firstForklift.click();
        }

        const headerCells = document.querySelectorAll('info-table-header');
        headerCells.forEach((cell) => {
            cell.addEventListener('click', () => {
                // remove the "active" class from all cells
                headerCells.forEach((cell) => cell.classList.remove('active'));

                // add the "active" class to the clicked cell
                cell.classList.add('active');
            });
        });
    });


    $(".info-table-header").on('click', function() {
        $(".info-table-header").not(this).removeClass("active");
        $(this).addClass('active');

        // Get the selected header label
        var selectedLabel = $(this).attr('time');

        // Set the date range in the time cell based on the selected header label
        var currentDate = new Date();
        var dateString;
        var type;
        let startDate, endDate, dateRange;
        switch (selectedLabel) {
            case "Today":
                type = 'Today';
                var today = new Date();
                var starting_date = today.toLocaleDateString();
                var ending_date = today.toLocaleDateString();
                break;
            case "Yesterday":
                type = 'Yesterday';
                var today = new Date();
                var yesterday = new Date(today);
                yesterday.setDate(today.getDate() - 1);
                var starting_date = yesterday.toLocaleDateString();
                var ending_date = yesterday.toLocaleDateString();
                break;
            case "Week":
                type = 'Week';
                var today = new Date();
                var week_ago = new Date(today);
                week_ago.setDate(today.getDate() - 7);
                var starting_date = week_ago.toLocaleDateString();
                var ending_date = today.toLocaleDateString();
                break;
            case "Month":
                type = 'Month';
                var today = new Date();
                var month_ago = new Date(today);
                month_ago.setDate(today.getDate() - 30);
                var starting_date = month_ago.toLocaleDateString();
                var ending_date = today.toLocaleDateString();
                break;
        }
        var date_range = starting_date + ' - ' + ending_date;

        ajaxCall(starting_date, ending_date)
        // Set the date range in the time cell
        $('td[colspan="4"]').text(date_range);
    });
    
    $("#date_navigate").on('click', function() {
        ajaxCall($("#start-date").val() ,$("#end-date").val());
        // ajaxCall( ) 
    });

    function ajaxCall(from, to) {
        // Send the AJAX request
        $.ajax({
            type: "POST",
            url: "{{ url('/get/alarms') }}",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                deviceId: $("#tc_device_id").val(),
                // type: type,
                from: from,
                to:to
            },
            success: function(response) {
                // Do something with the response
                $("#fork_alarms").html(response);
            },
            error: function() {
                // Handle errors
            }
        });

    }


    $(".forklifts").on('click', function() {
        var data = JSON.parse($(this).attr('data'));
        console.log(data);
        let serverTime = new Date(data.position.serverTime);
        let last_time =
            `${serverTime.getDate()}-${serverTime.getMonth()+1}-${serverTime.getFullYear()} ${serverTime.getHours()}:${serverTime.getMinutes()}:${serverTime.getSeconds()}`;

        let braking = typeof data.braking !== 'undefined' ? data.braking : 0;
        let accelerations = typeof data.accelerations !== 'undefined' ? data.accelerations : 0;
        let contact = typeof data.position.attributes.ignition !== 'undefined' ? data.position.attributes
            .ignition : "Off";

        $("#tc_device_id").val(data.forklift.device.tc_device_id)
        $("#fork_id").html(data.forklift.reg_no)
        $("#fork_loc").html(data.position.address == null ? "-" : data.position.address)
        $("#fork_brand").html(data.forklift.make)
        $("#fork_model").html(data.forklift.model)
        $("#fork_type").html("Fuel")
        $("#fork_last_time").html(last_time)
        $("#fork_alarms").html(braking + accelerations);
        $("#contact").html(contact);
        $("#fork_speed").html((data.position.speed * 1.852).toFixed(2));
        $("#fork_state").html(data.position.attributes.motion ? "Machine in Motion" : "Machine Stopped");
        $(".info-table-header:first").trigger("click");
    });
</script>

@include('user.include.footer')

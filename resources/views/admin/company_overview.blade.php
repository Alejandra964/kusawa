@include('admin.includes.sidebar')
@include('admin.includes.header')
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">{{ __('messages.company_overiew') }}</h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Subheader-->
    <div class="sec-header mb-5">
        <!--begin::Container-->
        <div class="container-fluid row d-flex align-items-stretch justify-content-between p-5">
            <!--begin::Header Menu Wrapper-->
            <div class="col-md-9" id="kt_header_menu_wrapper">
                <!--begin::Header Menu-->
                <div id="kt_header_menu" class="d-flex h-100 align-items-center">
                    <!--begin::Header Nav-->
                    <ul class="nav align-items-center">
    
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#" role="button"
                                aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.users') }}
                            </a>
                            <span class="mx-2 text-muted"></span>

                            <div class="dropdown-menu">
                                <a class="dropdown-item " href="{{ url('admin/users') }}">
                                    {{ __('messages.user_managment') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/operators') }}">
                                    {{ __('messages.operator') }}</a>
                                {{-- <a class="dropdown-item" href="{{ url('admin/operational/productivity') }}">{{__('messages.productivity')}}</a>
                                <a class="dropdown-item "
                                    href="{{ url('admin/operational/security') }}">{{ __('messages.security') }}</a> --}}
                            </div>
                        </li>
                        <li class="nav-item  ">
                            <a class="nav-link" href="{{ url('admin/shifts') }}" role="button" aria-haspopup="true">
                                {{ __('messages.shifts') }}
                            </a>
                            <span class="mx-2 text-muted"></span>

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link text-white mx-2 bg-primary" href="{{ url('admin/companies') }}" role="button" aria-haspopup="true">
                                {!! __('messages.companies') !!}
                            </a>
                            <span class="mx-2 text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="0" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h13M12 5l7 7-7 7"/></svg>{{ __('messages.view') }}</span>
                        </li>

                        {{-- text-white mx-2 bg-primary rounded-0 --}}
                        <li class="nav-item ">
                            <a class="nav-link mx-2 rounded-0" href="{{ url('admin/warehouses') }}" role="button" aria-haspopup="true">
                                {!! __('messages.warehouse') !!}
                            </a>
                            <span class="mx-2 text-muted"></span>
                            
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/forklifts') }}" role="button"
                                aria-haspopup="true">
                                {{ __('messages.forklifts') }}
                            </a>
                            <span class="mx-2 text-muted"></span>

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/devices') }}" role="button"
                                aria-haspopup="true">
                                {{ __('messages.devices') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/maintenance') }}" role="button" aria-haspopup="true">
                                {{ __('messages.maintenance') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
                            
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#"
                                role="button" aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.inspections') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
                            <div class="dropdown-menu">
                                <!-- Routine Inspections with Popover -->
                                <a class="dropdown-item" href="#" id="routinePopover" data-toggle="popover"
                                    data-html="true" 
                                    data-content="
                                       <a class='text-center text-dark my-2' href='{{ url('admin/inspections/fuel') }}'>{{ __('messages.type') }} 1</a><br>
                                       <a class='text-center text-dark my-2' href='{{ url('admin/inspections/electric') }}'>{{ __('messages.type') }} 2</a>
                                   ">
                                    {{ __('messages.routine_inspections') }}
                                </a>
                            <!-- Custom Inspections -->
                                <a class="dropdown-item" href="{{ url('admin/inspections/groups') }}">
                                    Inspection Groups
                                </a>
                                <a class="dropdown-item" href="{{ url('admin/custom/inspections') }}">
                                    {{ __('messages.custom_inspections') }}
                                </a>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle active " data-toggle="dropdown" href="#"
                                role="button" aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.scoring') }}
                            </a>
                            <span class="mx-2 text-muted"></span>

                            <div class="dropdown-menu">
                                <a class="dropdown-item  " href="{{ url('admin/weights') }}">
                                    {{ __('messages.weights') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/limits') }}">
                                    {{ __('messages.limits') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/parameters') }}">
                                    {{ __('messages.parameters') }}</a>


                            </div>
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
    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Dashboard-->
            <div class="card card-custom">
                <!--begin::Header-->
                @if (session('success'))
                    <div class="alert alert-success m-2">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger m-2">
                        {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <div class="card-title">
                        <h3 class="card-label">{{ __('messages.name') }}: {{ $company->name }}
                            {{-- <span class="d-block text-muted pt-2 font-size-sm">Companies made easy</span> --}}
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->
                        <!--end::Button-->
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">


                    <div class="row">

                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom  card-stretch gutter-b"
                                style="background: #6b869b">
                                <!--begin::Body-->
                                <div class="card-body">
                                    <span class="svg-icon svg-icon-2x svg-icon-white">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Group.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <path
                                                    d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z"
                                                    fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                                <path
                                                    d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z"
                                                    fill="#000000" fill-rule="nonzero"></path>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ $totalUsers }}</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ __('messages.total_users') }}
                                    </div>
                                </div>
                                <!--end::Body-->
                            </a>
                            <!--end::Stats Widget 13-->
                        </div>

                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom   card-stretch gutter-b"
                                style="background: #8db1cc">
                                <!--begin::Body-->
                                <div class="card-body">
                                    <span class="svg-icon svg-icon-2x svg-icon-white">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Group.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <path
                                                    d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z"
                                                    fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                                <path
                                                    d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z"
                                                    fill="#000000" fill-rule="nonzero"></path>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ $totalAdmins }}</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ __('messages.total_admin') }}
                                    </div>
                                </div>
                                <!--end::Body-->
                            </a>
                            <!--end::Stats Widget 13-->
                        </div>
                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom  card-stretch gutter-b "
                                style="background: #2d6e66">
                                <!--begin::Body-->
                                <div class="card-body">
                                    <span class="svg-icon svg-icon-2x svg-icon-white">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Group.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <path
                                                    d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z"
                                                    fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                                <path
                                                    d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z"
                                                    fill="#000000" fill-rule="nonzero"></path>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ $totalManagers }}</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ __('messages.total_manager') }}
                                    </div>
                                </div>
                                <!--end::Body-->
                            </a>
                            <!--end::Stats Widget 13-->
                        </div>
                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom card-stretch gutter-b"
                                style="background: #d7d29f ">
                                <!--begin::Body-->
                                <div class="card-body">
                                    <span class="svg-icon svg-icon-2x svg-icon-white">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Group.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                                <path
                                                    d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z"
                                                    fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                                <path
                                                    d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z"
                                                    fill="#000000" fill-rule="nonzero"></path>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ $totalOperators }}</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ __('messages.total_operators') }}
                                    </div>
                                </div>
                                <!--end::Body-->
                            </a>
                            <!--end::Stats Widget 13-->
                        </div>

                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom card-stretch gutter-b"
                                style="background: #8c6d73">
                                <!--begin::Body-->
                                <div class="card-body">
                                    <span class="svg-icon svg-icon-2x svg-icon-white">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Group.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M3.95709826,8.41510662 L11.47855,3.81866389 C11.7986624,3.62303967 12.2013376,3.62303967 12.52145,3.81866389 L20.0429,8.41510557 C20.6374094,8.77841684 21,9.42493654 21,10.1216692 L21,19.0000642 C21,20.1046337 20.1045695,21.0000642 19,21.0000642 L4.99998155,21.0000673 C3.89541205,21.0000673 2.99998155,20.1046368 2.99998155,19.0000673 L2.99999828,10.1216672 C2.99999935,9.42493561 3.36258984,8.77841732 3.95709826,8.41510662 Z M10,13 C9.44771525,13 9,13.4477153 9,14 L9,17 C9,17.5522847 9.44771525,18 10,18 L14,18 C14.5522847,18 15,17.5522847 15,17 L15,14 C15,13.4477153 14.5522847,13 14,13 L10,13 Z"
                                                    fill="#000000" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ $totalWarehouses }}</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ __('messages.total_warehouse') }}
                                    </div>
                                </div>
                                <!--end::Body-->
                            </a>
                            <!--end::Stats Widget 13-->
                        </div>

                        <div class="col-xl-3">
                            <!--begin::Stats Widget 13-->
                            <a href="#" class="card card-custom  card-stretch gutter-b "
                                style="background: #9e9d9e ">
                                <!--begin::Body-->
                                <div class="card-body">
                                    <span class="svg-icon svg-icon-2x svg-icon-white">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Group.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M14,13.381038 L14,3.47213595 L7.99460483,15.4829263 L14,13.381038 Z M4.88230018,17.2353996 L13.2844582,0.431083506 C13.4820496,0.0359007077 13.9625881,-0.12427877 14.3577709,0.0733126292 C14.5125928,0.15072359 14.6381308,0.276261584 14.7155418,0.431083506 L23.1176998,17.2353996 C23.3152912,17.6305824 23.1551117,18.1111209 22.7599289,18.3087123 C22.5664522,18.4054506 22.3420471,18.4197165 22.1378777,18.3482572 L14,15.5 L5.86212227,18.3482572 C5.44509941,18.4942152 4.98871325,18.2744737 4.84275525,17.8574509 C4.77129597,17.6532815 4.78556182,17.4288764 4.88230018,17.2353996 Z"
                                                    fill="#000000" fill-rule="nonzero"
                                                    transform="translate(14.000087, 9.191034) rotate(-315.000000) translate(-14.000087, -9.191034) " />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <div class="text-inverse-danger font-weight-bolder font-size-h5 mb-2 mt-5">
                                        {{ $totalForklifts }}</div>
                                    <div class="font-weight-bold text-inverse-danger font-size-sm">
                                        {{ __('messages.total_forklifts') }}
                                    </div>
                                </div>
                                <!--end::Body-->
                            </a>
                            <!--end::Stats Widget 13-->
                        </div>
                    </div>
                    <br>

                    <div class="navbar navbar-expand-lg navbar-light">
                        <h3 class="card-label"> {{ __('messages.companies') }} {{ __('messages.users') }}</h3>
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <button id="addUser" data-toggle="modal" data-target="#userAddModal"
                                        class="btn btn-primary font-weight-bolder">
                                        <span class="svg-icon svg-icon-md">
                                            <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24"
                                                        height="24"></rect>
                                                    <circle fill="#000000" cx="9" cy="15"
                                                        r="6"></circle>
                                                    <path
                                                        d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                                        fill="#000000" opacity="0.3"></path>
                                                </g>
                                            </svg>
                                            <!--end::Svg Icon-->
                                        </span>{{ __('messages.add_user') }}
                                    </button>

                                </li>
                            </ul>
                        </div>
                    </div>



                    <hr>
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable" id="users_datatable">

                    </table>
                    <!--end: Datatable-->
                    <br><br>


                    <div class="navbar navbar-expand-lg navbar-light">
                        <h3 class="card-label"> {{ __('messages.companies') }} {!! __('messages.warehouse') !!}</h3>
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <button id="add-warehouse" data-toggle="modal" data-target="#warehouseAddModal"
                                        class="btn btn-primary font-weight-bolder">
                                        <span class="svg-icon svg-icon-md">
                                            <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24"
                                                        height="24"></rect>
                                                    <circle fill="#000000" cx="9" cy="15"
                                                        r="6"></circle>
                                                    <path
                                                        d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                                        fill="#000000" opacity="0.3"></path>
                                                </g>
                                            </svg>
                                            <!--end::Svg Icon-->
                                        </span>{{ __('messages.add_warehouse') }}
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>


                    <hr>

                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable" id="warehouse_datatable">
                    </table>
                    <!--end: Datatable-->
                    <br> <br>




                    <div class="navbar navbar-expand-lg navbar-light">
                        <h3 class="card-label"> {{ __('messages.companies') }} {{ __('messages.forklifts') }}</h3>
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <button data-toggle="modal"id="forkliftAddButton" data-target="#forkliftAddModal"
                                        class="btn btn-primary font-weight-bolder">
                                        <span class="svg-icon svg-icon-md">
                                            <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none"
                                                    fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24"
                                                        height="24"></rect>
                                                    <circle fill="#000000" cx="9" cy="15"
                                                        r="6"></circle>
                                                    <path
                                                        d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                                        fill="#000000" opacity="0.3"></path>
                                                </g>
                                            </svg>
                                            <!--end::Svg Icon-->
                                        </span>{{ __('messages.add_forklifts') }}
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <hr>

                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable" id="forklift_datatable">

                    </table>
                    <!--end: Datatable-->
                </div>
                <!--end::Body-->
            </div>


            <!--end::Dashboard-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>

<!-- Modal-->
<div class="modal fade" id="userAddModal" tabindex="-1" role="dialog" aria-labelledby="userAddModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userAddModalLabel">{{ __('messages.add_user') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" action="{{ url('admin/create/user') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>{{ __('messages.full_name') }}:</label>
                            <input type="text" name="name" class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.email_address') }}:</label>
                            <input type="email" name="email" class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.password') }}:</label>
                            <input type="password" minlength="8" name="password"
                                class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.phone') !!}:</label>
                            <input type="text" name="phone" class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.address') }}:</label>
                            {{-- <input type="text" name="address" class="form-control form-control-solid" required placeholder="Entere address" /> --}}
                            <textarea name="address" id="address" class="form-control form-control-solid" required></textarea>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-3 col-lg-3 col-form-label">{!! __('messages.image') !!}</label>
                            <div class="col-lg-9 col-xl-6">
                                <div class="image-input image-input-outline" id="kt_profile_avatar"
                                    style="background-image: url({{ asset(auth::user()->image) }})">
                                    <div class="image-input-wrapper"
                                        style="background-image: url({{ asset(auth::user()->image) }})">
                                    </div>
                                    <label
                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                        data-action="change" data-toggle="tooltip" title=""
                                        data-original-title="Change avatar">
                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                        <input type="file" name="profile_avatar" accept=".png, .jpg, .jpeg">
                                        <input type="hidden" name="profile_avatar_remove">
                                    </label>
                                    <span
                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                        data-action="cancel" data-toggle="tooltip" title=""
                                        data-original-title="Cancel avatar">
                                        <i class="ki ki-bold-close icon-xs text-muted"></i>
                                    </span>
                                    <span
                                        class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                        data-action="remove" data-toggle="tooltip" title=""
                                        data-original-title="Remove avatar">
                                        <i class="ki ki-bold-close icon-xs text-muted"></i>
                                    </span>
                                </div>
                                <span class="form-text text-muted">{{ __('messages.allowed_file') }}</span>
                            </div>
                        </div>

                        <div class="form-group" style="display:none">
                            <select class="form-control form-control-solid" type="hidden" name="company_id">
                                <option value="{{ $company->id }}">{{ $company->name }}</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.designation') }}</label>
                            <select class="form-control form-control-solid" name="type">
                                <option hidden value="">--Select Designation--</option>
                                @foreach ($types as $key => $value)
                                    <option value="{{ $value }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">{{ __('messages.submit') }}</button>
                        <button type="reset" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('messages.cancel') }}</button>
                    </div>
                </form>
            </div>
            {{-- <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary font-weight-bold">Save changes</button>
            </div> --}}
        </div>
    </div>
</div>
<div class="modal fade" id="userEditModal" tabindex="-1" role="dialog" aria-labelledby="userEditModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userEditModalLabel">{{ __('messages.edit_user') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="editForm" action="{{ url('admin/update/user') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <input type="hidden" name="user_id" id="user_id" />
                        <div class="form-group">
                            <label>{{ __('messages.full_name') }}:</label>
                            <input type="text" name="name" id="name"
                                class="form-control form-control-solid" value="Loading..." required
                                placeholder="Loading..." />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.email_address') }}:</label>
                            <input type="email" name="email" id="email"
                                class="form-control form-control-solid" value="Loading..." required
                                placeholder="Loading..." />
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.phone') !!}:</label>
                            <input type="text" name="phone" id="phone"
                                class="form-control form-control-solid" value="Loading..." required
                                placeholder="Loading..." />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.address') }}:</label>
                            <textarea name="address" id="edit_user_address" class="form-control form-control-solid" value="Loading..." required
                                placeholder="Loading..."></textarea>
                        </div>
                        <div class="col-lg-9 col-xl-6">
                            <div class="image-input image-input-outline logo" id="kt_profile_avatar1"
                                style="background-image: url({{ asset(auth::user()->image) }})">
                                <div class="image-input-wrapper"
                                    style="background-image: url({{ asset(auth::user()->image) }})">
                                </div>
                                <label
                                    class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow"
                                    data-action="change" data-toggle="tooltip" title=""
                                    data-original-title="Change avatar">
                                    <i class="fa fa-pen icon-sm text-muted"></i>
                                    <input type="file" name="profile_avatar" accept=".png, .jpg, .jpeg">
                                    <input type="hidden" name="profile_avatar_remove">
                                </label>
                                {{-- <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="" data-original-title="Cancel avatar">
                                    <i class="ki ki-bold-close icon-xs text-muted"></i>
                                </span>
                                <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="" data-original-title="Remove avatar">
                                    <i class="ki ki-bold-close icon-xs text-muted"></i>
                                </span> --}}
                            </div>
                            <span class="form-text text-muted">{{ __('messages.allowed_file') }}</span>
                        </div>
                        <div class="form-group" style="display:none">
                            <label>{{ __('messages.assign_company') }}:</label>
                            <select type="hidden" class="form-control form-control-solid" id="selectWarehouse"
                                name="company_id">
                                <option selected value="{{ $company->id }}">{{ $company->name }}</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.designation') }}</label>
                            <select class="form-control form-control-solid" id="userType" name="type">
                                <option hidden value="">--Select Designation--</option>
                                @foreach ($types as $key => $value)
                                    <option value="{{ $value }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>


                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">{{ __('messages.submit') }}</button>
                        <button type="reset" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('messages.cancel') }}</button>
                    </div>
                </form>
            </div>
            {{-- <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary font-weight-bold">Save changes</button>
            </div> --}}
        </div>
    </div>
</div>

<div class="modal fade" id="userDeleteModal" tabindex="-1" role="dialog" aria-labelledby="userDeleteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userDeleteModalLabel">{{ __('messages.del_User') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>{{ __('messages.sure_del_user') }} </p>
            </div>
            <div class="modal-footer">
                <a id="useDeleteUrl" class="btn btn-primary font-weight-bold">Yes</a>
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">{{ __('messages.close') }} </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="passChangeModal" tabindex="-1" role="dialog" aria-labelledby="passChangeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="passChangeModalLabel">{{ __('messages.change_password') }} </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <form action="{{ url('admin/change/password') }}" method="post" id="changePasswordForm">
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="user_id" id="changePassUser" />
                    <div class="form-group">
                        <label>{{ __('messages.new_password') }}:</label>
                        <input type="password" name="password" minlength="8" id="password"
                            class="form-control form-control-solid" required placeholder="" />
                    </div>
                    <div class="form-group">
                        <label>{{ __('messages.confirm_password') }}:</label>
                        <input type="password" name="password" minlength="8" id="confirm_password"
                            class="form-control form-control-solid" required placeholder="" />
                    </div>
                </div>
                <div class="card-footer">
                    <button type="button" id="change_password_button"
                        class="btn btn-primary mr-2">{{ __('messages.change') }}</button>
                    <button type="reset" class="btn btn-secondary"
                        data-dismiss="modal">{{ __('messages.cancel') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--end::Content-->









<!-- Modal-->
<div class="modal fade" id="warehouseAddModal" tabindex="-1" role="dialog"
    aria-labelledby="warehouseAddModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="warehouseAddModalLabel">{{ __('messages.add') }} </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="addForm" action="{{ url('admin/create/warehouse') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group" style="display:none">
                            <select class="form-control form-control-solid" type="hidden" id="selectCompany"
                                name="company_id" required>
                                <option selected value="{{ $company->id }}">{{ $company->name }}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>{!! __('messages.warehouse') !!} {{ __('messages.name') }}:</label>
                            <input type="text" name="name" id="warehouseName"
                                class="form-control form-control-solid" required />
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.geofence') }}:</label>
                            <span class="btn btn-sm btn-danger" id="geo_reset"
                                style="float:right">{{ __('messages.reset_map') }}</span>
                        </div>

                        <div id="map" style="height: 470px;"></div>


                    </div>
                    <div class="card-footer">
                        <input type="hidden" name="geofence" id="geofence_area">
                        <input type="hidden" name="warehouse_id" id="warehouse_id">
                        <input type="hidden" name="geofence_id" id="geofence_id">
                        <button type="button" id="form_submit"
                            class="btn btn-primary mr-2">{{ __('messages.submit') }}</button>
                        <button type="reset" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('messages.cancel') }}</button>
                    </div>
                </form>
            </div>
            {{-- <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary font-weight-bold">Save changes</button>
            </div> --}}
        </div>
    </div>
</div>
<div class="modal fade" id="warehouseDeleteModal" tabindex="-1" role="dialog"
    aria-labelledby="warehouseDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="warehouseDeleteModalLabel">{{ __('messages.warehouse_del') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>{{ __('messages.del_warehouse') }} </p>
            </div>
            <div class="modal-footer">
                <a id="deleteUrl" class="btn btn-primary font-weight-bold">{{ __('messages.yes') }}</a>
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">{{ __('messages.close') }}</button>
            </div>
        </div>
    </div>
</div>



<!-- Modal-->
<div class="modal fade" id="forkliftAddModal" tabindex="-1" role="dialog" aria-labelledby="forkliftAddModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="forkliftAddModalLabel">{{ __('messages.add_forklift') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" action="{{ url('admin/create/forklift') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>{{ __('messages.make') }}</label>
                            <input type="text" name="make" class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.model') }}</label>
                            <input type="model" name="model" class="form-control form-control-solid" required />
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.registration_date') }}</label>
                            <input type="date" name="reg_date" class="form-control form-control-solid" required />
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.registration') }}#</label>
                            <input type="Text" name="reg_no" class="form-control form-control-solid" required />
                        </div>

                        <div class="form-group" style="display:none">
                            <select class="form-control form-control-solid" type="hidden" name="company_id"
                                id="forklift_company">
                                <option selected value="{{ $company->id }}">{{ $company->name }}</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_warehouse') }}:</label>
                            <select class="form-control form-control-solid" name="warehouse_id"
                                id="warehouse_create">
                                <option value="">--- Select Company First ---</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_device') }}:</label>

                            <select class="form-control form-control-solid" name="device_id">
                                <option value="">Not Assigned</option>
                                @foreach ($forkliftDevices as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_operator') }}:</label>

                            <select class="form-control form-control-solid" id="operator_id_create"
                                name="operator_id">
                                <option value="">Not Assigned</option>
                            </select>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">{{ __('messages.register') }}</button>
                        <button type="reset" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('messages.cancel') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="forkliftEditModal" tabindex="-1" role="dialog"
    aria-labelledby="forkliftEditModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="forkliftEditModalLabel">{{ __('messages.edit_forklift') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="editFormForklift" action="{{ url('admin/update/forklift') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="hidden_id" id="hidden_forklift_id" />
                    <div class="card-body">
                        <div class="form-group">
                            <label>{{ __('messages.make') }}</label>
                            <input type="text" name="make" id="make"
                                class="form-control form-control-solid" required />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.model') }}</label>
                            <input type="model" name="model" id="model"
                                class="form-control form-control-solid" required />
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.registration_date') }}</label>
                            <input type="date" name="reg_date" id="reg_date"
                                class="form-control form-control-solid" required />
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.registration') }}#</label>
                            <input type="Text" name="reg_no" id="reg_no"
                                class="form-control form-control-solid" required />
                        </div>

                        <div class="form-group" style="display:none">
                            <select type="hidden" class="form-control form-control-solid" name="company_id"
                                id="company_id">
                                <option selected value="{{ $company->id }}">{{ $company->name }}</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_warehouse') }}:</label>
                            <select class="form-control form-control-solid" name="warehouse_id" id="ware_house_id">
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_device') }}:</label>

                            <select class="form-control form-control-solid" id="device_id" name="device_id">
                                <option value="">Not Assigned</option>
                                @foreach ($forkliftDevices as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.assign_operator') }}:</label>
                            <select class="form-control form-control-solid" id="operator_id" name="operator_id">
                                <option value="">Not Assigned</option>
                                @foreach ($forkliftDrivers as $key => $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">{{ __('messages.update') }}</button>
                        <button type="reset" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('messages.cancel') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




<!--end::Content-->
@include('admin.includes.footer')

<script src="{{ asset('/assets/plugins/custom/datatables/datatables.bundle.js?v=7.0.5') }}"></script>
{{-- <script src="{{ asset('/assets/js/pages/crud/datatables/basic/paginations.js?v=7.0.5') }}"></script> --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.8.0/dist/leaflet.css"
    integrity="sha512-hoalWLoI8r4UszCkZ5kL8vayOGVae1oxXe/2A4AO6J9+580uKHDO3JdHb7NzwwzK5xr/Fs0W40kiNHxM9vyTtQ=="
    crossorigin="" />
<script src="https://unpkg.com/leaflet@1.8.0/dist/leaflet.js"
    integrity="sha512-BB3hKbKWOc9Ez/TAwyWxNXeoV9c1v6FIeYiBieIWkpLjauysF18NzgR1MBNBXf8/KABdlkX68nAhlwcDFLGPCQ=="
    crossorigin=""></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
<script>
    "use strict";

    $("#change_password_button").on('click', function() {
        let password = $("#password").val()
        let confirm_password = $("#confirm_password").val()
        if (password.length < 8) {
            sweetAlert("Error", "Password must be atleast 8 characters long.", "error");

        }else if (password != confirm_password) {
            sweetAlert("Error", "Password donot match.", "error");

        }else{
            $("#changePasswordForm").submit()
        }
    })
    // Class definition
    var KTProfile = function() {
        // Elements
        var avatar;
        var offcanvas;
        var logo;
        // Private functions
        var _initAside = function() {
            // Mobile offcanvas for mobile mode
            offcanvas = new KTOffcanvas('kt_profile_aside', {
                overlay: true,
                baseClass: 'offcanvas-mobile',
                //closeBy: 'kt_user_profile_aside_close',
                toggleBy: 'kt_subheader_mobile_toggle'
            });
        }

        var _initForm = function() {
            avatar = new KTImageInput('kt_profile_avatar');
            logo = new KTImageInput('kt_profile_avatar1');
        }

        return {
            // public functions
            init: function() {
                _initAside();
                _initForm();
            }
        };
    }();

    jQuery(document).ready(function() {
        KTProfile.init();
    });
    $("#users_main_menu").addClass("menu-item-active");

    $(document).on('click', '.delete-user', function() {
        let user = $(this).attr('user_id');
        $("#deleteUrl").attr('href', "{{ url('user/delete') }}" + "/" + user);
        $("#userDeleteModal").modal('show');
    });
    $(document).on('click', '.change-pass', function() {
        let user = $(this).attr('user_id');
        $("#changePassUser").val(user);
        $("#passChangeModal").modal('show');
    });

    $(document).on('click', '.edit-user', function() {
        let user = $(this).attr('user_id');
        // $("input[type=checkbox]").removeAttr('checked')
        $.ajax({
            url: "{{ url('admin/get/user') }}" + "/" + user,
            method: "GET",
            beforeSend: function() {
                $("#userEditModal").modal('show');
            },
            success: function(data) {
                $("#user_id").val(data.id)
                $("#name").val(data.name)
                $("#email").val(data.email)
                $("#userType").val(data.type)
                $("#phone").val(data.phone)
                $("textarea#edit_user_address").val(data.address)
                $(".logo").css('background-image', 'url(' + '/assets/media/user-profile-images' +
                    '/' + data.image + ')');

            }
        });

    });
    $(document).on('click', '.delete-user', function() {
        let user = $(this).attr('user_id');
        $("#deleteUrl").attr('href', "{{ url('admin/user/delete') }}" + "/" + user);
        $("#userDeleteModal").modal('show');
    });
    $(document).on('click', '.change-pass', function() {
        let user = $(this).attr('user_id');
        $("#changePassUser").val(user);
        $("#passChangeModal").modal('show');
    });


    $(document).ready(function() {
        var table = $('#users_datatable').DataTable({
            paging: true,
            // pageLength : parseInt(vv),
            responsive: false,
            processing: false,
            serverSide: false,

            ajax: {
                url: "{{ url('admin/company') }}" + "/" + {{ $company->id }} + "/users"
            },

            columns: [{
                "data": "id",
                "title": "#",
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            }, {
                data: 'image',
                title: '{!! __('messages.image') !!}'
            }, {
                data: 'name',
                title: '{{ __('messages.name') }}'
            }, {
                data: 'email',
                title: '{!! __('messages.email') !!}'

            }, {
                data: 'phone',
                title: '{!! __('messages.phone') !!}'
            }, {
                data: 'address',
                title: '{{ __('messages.address') }}'

            }, {
                data: 'type',
                title: '{{ __('messages.type') }}'

            }, {
                data: 'id',
                title: '{{ __('messages.companies') }}',
                render: function(data, type, row) {
                    if (row.company == null) {
                        return "<span class='text-danger'>Not Assigned</span>"
                    } else {
                        return row.company.name
                    }
                }

            }, {
                data: "id",
                title: "{{ __('messages.action') }}",
                width: 150,
                render: function(data, type, row) {
                    let permission_icon =
                        '{{ asset('/assets/media/svg/icons/Communication/Shield-user.svg') }}'
                    let html = ''
                    html += '<div class="row">'
                    html += '<a href="javascript:;" user_id=' + data +
                        ' class="edit-user btn btn-sm btn-clean btn-icon mr-2" title="{{  __("messages.edit_details") }}">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "></path>	                                        <rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"></rect>	                                    </g>	                                </svg>	                            </span>	                        </a>'
                    // html += '&nbsp;<a href="javascript:;" user_id=' + data +
                    //     ' class="delete-user btn btn-sm btn-clean btn-icon" title={{  __("messages.delete") }}>	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"></path>	                                        <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"></path>	                                    </g>	                                </svg>	                            </span>	                        </a>'
                    if (row.blocked == 1) {
                        html +=
                            '&nbsp;<a class="switch-user switch switch-sm switch-danger" title="blocked" user_id="' +
                            data +
                            '" href="javascript:;" > <label> <input class="block-customer" type="checkbox" checked="checked" name="status" /> <span></span> </label> </a> '
                    } else {
                        html += '&nbsp;<a  user_id="' + data +
                            '" title="un-blocked" class="switch-user switch switch-sm " href="javascript:;" > <label> <input class="block-customer" type="checkbox"   name="status" /> <span></span> </label> </a>'
                    }
                    html +=
                        '&nbsp;<a class="btn btn-sm btn-clean btn-icon mr-2" href="javascript:void(0);"><span class="svg-icon svg-icon-md"><img title="{{  __("messages.change_password") }}" user_id=' +
                        data +
                        ' class="change-pass cursor-pointer" src="{{ asset('/assets/media/svg/icons/Code/Lock-overturning.svg') }}"/></span></a>'

                    html += '</div>'
                    return html;
                }
            }],

            "autoWidth": false,

            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'pdfHtml5',
                    text: '{{ __('messages.export') }}',
                    title: $('h3').text(),
                    orientation: 'landscape',
                    pageSize: 'LEGAL',
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    },
                    customize: function(doc) {
                        doc.content[1].table.widths = Array(doc.content[1].table.body[0]
                            .length + 1).join('*').split('');
                        doc.defaultStyle.alignment = 'center';
                        doc.styles.tableHeader.alignment = 'center';

                    },

                }, {
                    extend: 'print',
                    text: '{{ __('messages.print_pdf') }}',
                    title: $('h3').text(),
                    // pageSize: 'LEGAL',
                    exportOptions: {
                        columns: ':visible:not(:last-child)',
                    },
                }, {
                    extend: 'excel',
                    text: '{{ __('messages.Excel') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    }
                },
                {
                    extend: 'copy',
                    text: '{{ __('messages.Copy') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    }
                }

            ],

        });
        $(document).on('change', '.switch-user', function() {
            var id = $(this).attr('user_id');
            if ($(this).find('[class*="block-customer"]').is(':checked')) {
                console.log("Add")
                $(this).addClass('switch-danger')
                $(this).attr('title', 'blocked')

            } else {
                console.log("Remove")
                $(this).removeClass('switch-danger')
                $(this).attr('title', 'un-blocked')

            }
            $.ajax({
                type: "put",
                data: {
                    _token: '{{ csrf_token() }}'
                },
                url: "{{ url('/admin/user-status') }}" + "/" + id,
                success: function(response) {
                    toastr.success(response)
                },
                error: function(err) {
                    console.log(err);
                }
            })
        })
    });




    var leaflet = L.map('map', {
        center: [45.521743896993634, -74.18518066406251],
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



    var googleStreets = L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    });
    // set custom SVG icon marker
    var googleHybrid = L.tileLayer('https://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    });
    var googleSat = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    });
    var googleTerrain = L.tileLayer('https://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    });
    var baseMaps = {
        "Street View": googleStreets,
        "Open Hybrid View": googleHybrid,
        "Google View": googleSat,
        "Terrain View": googleTerrain,
        "Dark Mode": Stadia_AlidadeSmoothDark
    };
    L.control.layers(baseMaps).addTo(leaflet);

    var lat, lng;
    var latlngs = [];
    var selectedLatLong = '';
    var rad, markers = [];
    var polygon, polyline;
    var mp, first_point;

    $("#warehouseAddModal").on('shown.bs.modal', function(e) {
        $("#addForm")[0].reset()
        refreshMap();
    });
    $(document).on('click', '#add-warehouse', function() {
        $("#warehouseAddModalLabel").html("Add Warehouse")
        $("#addForm").attr('action', "{{ url('/admin/create/warehouse') }}")
    });
    $(document).on('click', '.edit-warehouse', function() {
        let warehouse_id = $(this).attr('warehouse_id');
        $.ajax({
            url: "{{ url('admin/get/warehouse') }}" + "/" + warehouse_id,
            method: "GET",
            beforeSend: function() {
                $("#warehouseAddModalLabel").html("Edit Warehouse")
                $("#addForm").attr('action', "{{ url('/admin/update/warehouse') }}")
                $("#warehouseAddModal").modal('show');
            },
            success: function(data) {
                $("#warehouseName").val(data.name)
                $("#selectCompany").val(data.company_id)
                $("#warehouse_id").val(data.id)
                $("#geofence_id").val(data.geofence_id)
                // $("#geofence_area").val(data.geofence)
                // selectedLatLong += "POLYGON(("

                for (let i = 0; i < data.latLongs.length; i++) {
                    // selectedLatLong += data.latLongs[i][0] + ' ' + data.latLongs[i][1] + ', ';

                    let latlng = L.latLng(data.latLongs[i][0], data.latLongs[i][1]);
                    leaflet.fire('click', {
                        latlng: latlng
                    });

                }
            }
        });

    });


    leaflet.on("click", function(e) {
        leaflet.eachLayer(function(layer) {
            if (layer == polygon)
                leaflet.removeLayer(polygon);
        });

        if (selectedLatLong == '') {
            first_point = e.latlng.lat + ' ' + e.latlng.lng
            selectedLatLong += "POLYGON(("
        }


        mp = new L.Marker([e.latlng.lat, e.latlng.lng]).addTo(leaflet);
        markers.push(mp);
        latlngs.push([e.latlng.lat, e.latlng.lng]);
        selectedLatLong += e.latlng.lat + ' ' + e.latlng.lng + ', ';
        polygon = new L.polygon(latlngs, {
            color: 'red'
        }).addTo(leaflet);

        $("#geofence_area").val(selectedLatLong + first_point + "))");

        console.log(selectedLatLong);

    });


    function refreshMap() {
        latlngs = [];
        selectedLatLong = ''
        leaflet.eachLayer(function(layer) {
            leaflet.removeLayer(layer);
        });
        leafletTitleLayer.addTo(leaflet);

        leaflet.invalidateSize();

    }


    $("#form_submit").click(function() {
        if ($("#selectCompany").val() == '' || $("#warehouseName").val() == '') {
            sweetAlert("Error", "All the feild are mandatory to fill", "error");
        } else if ($("#geofence_area").val() == '') {
            sweetAlert("Error", "Please create a geofence on map", "error");
        } else {
            $("#addForm").submit()
        }
    });



    $("#forkliftAddButton").click(function() {
        $.ajax({
            url: "{{ url('/admin/company/') }}" + "/" + {{ $company->id }} + "/warehouses",
            method: "GET",
            success: function(response) {
                var options = '';
                if (response.length == 0 && selctedOption == null) {
                    options += '<option> No Warehouse Available </option>';
                } else {
                    options += '<option value="">---Select Warehouse---</option>';
                }
                for (var j = 0, len = response.length; j < len; ++j) {
                    options += '<option value="' + response[j]['id'] + '">' + response[j]['name'] +
                        '</option>';
                }
                $("#warehouse_id").html(options);
            }
        });


        $.ajax({
            url: "{{ url('admin/get/company/operators') }}" + "/" + {{ $company->id }},
            method: "GET",
            success: function(response) {
                var options = '';
                if (response.length == 0) {
                    options += '<option> No Operator Available </option>';
                } else {
                    options += '<option>---Select Operator---</option>';
                }
                for (var j = 0, len = response.length; j < len; ++j) {
                    options += '<option value="' + response[j]['id'] + '">' + response[j]['name'] +
                        '</option>';
                }

                $("#operator_id_create").html(options);
            }
        });


    });




    $("#geo_reset").click(function() {
        $("#geofence_area").val('');
        selectedLatLong = '';
        latlngs = [];
        leaflet.eachLayer(function(layer) {
            leaflet.removeLayer(layer);
        });
        leafletTitleLayer.addTo(leaflet);


    });


    $(document).on('click', '.delete-warehouse', function() {
        let warehouse_id = $(this).attr('warehouse_id');
        $("#deleteUrl").attr('href', "{{ url('admin/warehouse/delete') }}" + "/" + warehouse_id);
        $("#warehouseDeleteModal").modal('show');
    });
    $(document).ready(function() {
        var table = $('#warehouse_datatable').DataTable({
            paging: true,
            // pageLength : parseInt(vv),
            responsive: false,
            processing: false,
            serverSide: false,

            ajax: {
                url: "{{ url('/admin/company/') }}" + "/" + {{ $company->id }} + "/warehouses"
            },

            columns: [{
                "data": "id",
                "title": "#",
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            }, {
                data: 'name',
                title: '{{ __('messages.name') }}'
            }, {
                data: 'Comapny',
                title: '{{ __('messages.companies') }}',
                render: function(data, type, row) {
                    if (row.company == null) {
                        return "<span class='text-danger'>Not Assigned</span>"
                    } else {
                        return row.company.name
                    }
                }

            }, {
                data: "id",
                title: '{{ __('messages.action') }}',
                width: 150,
                render: function(data, type, row) {
                    let permission_icon =
                        '{{ asset('/assets/media/svg/icons/Communication/Shield-user.svg') }}'
                    let html = ''
                    html += '<div class="row">'
                    html += '<a href="javascript:;" warehouse_id=' + data +
                        ' class="edit-warehouse btn btn-sm btn-clean btn-icon mr-2" title="{{  __("messages.edit_details") }}">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "></path>	                                        <rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"></rect>	                                    </g>	                                </svg>	                            </span>	                        </a>'
                    html += '&nbsp;<a href="javascript:;" warehouse_id=' + data +
                        ' class="delete-warehouse btn btn-sm btn-clean btn-icon" title={{  __("messages.delete") }}>	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"></path>	                                        <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"></path>	                                    </g>	                                </svg>	                            </span>	                        </a>'

                    html += '</div>'
                    return html;
                }
            }],

            "autoWidth": false,

            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'pdfHtml5',
                    text: 'Export PDF',
                    title: $('h3').text(),
                    orientation: 'landscape',
                    pageSize: 'LEGAL',
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    },
                    customize: function(doc) {
                        doc.content[1].table.widths = Array(doc.content[1].table.body[0]
                            .length + 1).join('*').split('');
                        doc.defaultStyle.alignment = 'center';
                        doc.styles.tableHeader.alignment = 'center';

                    },

                }, {
                    extend: 'print',
                    text: '{{ __('messages.print_pdf') }}',
                    title: $('h3').text(),
                    // pageSize: 'LEGAL',
                    exportOptions: {
                        columns: ':visible:not(:last-child)',
                    },
                }, {
                    extend: 'excel',
                    text: '{{ __('messages.Excel') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    }
                },
                {
                    extend: 'copy',
                    text: '{{ __('messages.Copy') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    }
                }

            ],

        });
    });


    $('#forklift_company').on('change', function() {
        var value = this.value;
        $.ajax({
            url: "{{ url('admin/get/company/warehouses') }}" + "/" + value,
            method: "GET",
            success: function(response) {
                var options = '';
                if (response.length == 0 && selctedOption == null) {
                    options += '<option> No Warehouse Available </option>';
                } else {
                    options += '<option value="">---Select Warehouse---</option>';
                }
                for (var j = 0, len = response.length; j < len; ++j) {
                    options += '<option value="' + response[j]['id'] + '">' + response[j]['name'] +
                        '</option>';
                }

                $("#warehouse_create").html(options);

            }
        });
    });


    $(document).on('click', '.edit-forklift', function() {
        let user = $(this).attr('forklift_id');
        // $("input[type=checkbox]").removeAttr('checked')
        $.ajax({
            url: "{{ url('admin/get/forklift') }}" + "/" + user,
            method: "GET",
            beforeSend: function() {
                $("#forkliftEditModal").modal('show');
            },
            success: function(data) {

                $("#hidden_forklift_id").val(data['forklift'].id);
                var options = '';
                if (data['warehouses'].length == 0 && selctedOption == null) {
                    options += '<option value=""> No Warehouse Available </option>';
                } else {
                    options += '<option value="">---Select Warehouse---</option>';
                }
                for (var j = 0, len = data['warehouses'].length; j < len; ++j) {
                    options += '<option value="' + data['warehouses'][j]['id'] + '">' +
                        data['warehouses'][j]['name'] +
                        '</option>';
                }

                $("#ware_house_id").html(options);

                $("#ware_house_id").val(data['forklift'].warehouse_id)

                $("#make").val(data['forklift'].make)
                $("#model").val(data['forklift'].model)
                $("#city").val(data['forklift'].city)


                if (data['device'] != null) {
                    $('#device_id').append('<option value="' + data['device'].id +
                        '" selected="selected">' + data['device'].name + '</option>');
                }

                $("#device_id").val(data['forklift'].device_id)
                $("#company_id").val(data['forklift'].company_id)

                options = '';


                if (data['availableOperators'].length == 0 && data['operator'] == undefined) {
                    options += '<option value=""> No Operator Available </option>';
                } else {
                    options += '<option value=""> ---Select Operator--- </option>';
                }
                for (var j = 0, len = data['availableOperators'].length; j < len; ++j) {
                    options += '<option value="' + data['availableOperators'][j]['id'] + '">' +
                        data['availableOperators'][j]['name'] +
                        '</option>';
                }

                if (data['operator'] != undefined) {

                    options += '<option value="' + data['operator'].id +
                        '" selected="selected">' + data['operator'].name + '</option>';
                }



                $("#operator_id").html(options);
                $("#operator_id").val(data['forklift'].operator_id)
                $("#reg_no").val(data['forklift'].reg_no)
                $("#reg_date").val(data['forklift'].reg_date)
            }
        });

    });
    // $(document).on('click', '.delete-user', function() {
    //     let user = $(this).attr('forklift_id');
    //     $("#deleteUrl").attr('href', "{{ url('user/delete') }}" + "/" + user);
    //     $("#forkliftDeleteModal").modal('show');
    // });

    $(document).on('change', '.switch-forklift', function() {
        var id = $(this).attr('forklift_id');
        $(this).is(':checked')

        if ($(this).find('[class*="forklift-status"]').is(':checked')) {
            $(this).addClass('switch-danger')
            $(this).attr('title', 'Disabled')

        } else {
            console.log("Remove")
            $(this).removeClass('switch-danger')
            $(this).attr('title', 'Enabled')

        }
        $.ajax({
            type: "put",
            data: {
                _token: '{{ csrf_token() }}'
            },
            url: "{{ url('/admin/forklift-status') }}" + "/" + id,
            success: function(response) {
                toastr.success(response)
            },
            error: function(err) {
                console.log(err);
            }
        });
    });

    $(document).ready(function() {
        var table = $('#forklift_datatable').DataTable({
            paging: true,
            // pageLength : parseInt(vv),
            responsive: false,
            processing: false,
            serverSide: false,

            ajax: {
                url: "{{ url('/admin/company') }}" + "/" + {{ $company->id }} + "/forklifts"
            },

            columns: [{
                "data": "id",
                "title": "#",
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            }, {
                data: 'make',
                title: '{{ __('messages.make') }}'

            }, {
                data: 'model',
                title: '{{ __('messages.model') }}'
            }, {
                data: 'reg_date',
                title: '{{ __('messages.registration_date') }}'

            }, {
                data: 'device_id',
                title: '{{ __('messages.devices') }}',
                render: function(data, type, row) {
                    if (row.device == null) {
                        return "<span class=''>Not Assigned</span>"
                    } else {
                        return row.device.name
                    }
                }
            }, {
                data: 'warehouse_id',
                title: '{!! __('messages.warehouse') !!}',
                render: function(data, type, row) {
                    if (row.warehouse == null) {
                        return "<span class=''>Not Assigned</span>"
                    } else {
                        return row.warehouse.name
                    }
                }
            }, {
                data: 'reg_no',
                title: '{{ __('messages.registration') }}#'

            }, {
                data: 'company_id',
                title: '{{ __('messages.companies') }}',
                render: function(data, type, row) {
                    if (row.company == null) {
                        return "<span class=''>Not Assigned</span>"
                    } else {
                        return row.company.name
                    }
                }

            }, {
                data: 'operator_names',
                title: '{{ __('messages.operator') }}',
                render: function(data, type, row) {
                    let html = ''
                    if (row.operator_id != null) {
                        for (let i = 0; i < data.length; i++) {
                            html += data[i]

                            if (i < data.length - 1) {
                                html += ", "
                            }
                        }
                        return html
                    }
                    return 'Not Assigned'
                }

            }, {
                data: "id",
                title: '{{ __('messages.action') }}',
                width: 150,
                render: function(data, type, row) {
                    let permission_icon =
                        '{{ asset('/assets/media/svg/icons/Communication/Shield-user.svg') }}'
                    let html = ''
                    html += '<div class="row">'
                    html += '<a href="javascript:;" forklift_id=' + data +
                        ' class="edit-forklift btn btn-sm btn-clean btn-icon mr-2" title="{{  __("messages.edit_details") }}">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "></path>	                                        <rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"></rect>	                                    </g>	                                </svg>	                            </span></a>'

                    if (row.disabled == 1) {
                        html +=
                            ' &nbsp;<a class="switch-forklift switch switch-sm switch-danger " title="Disabled" forklift_id="' +
                            data +
                            '" href="javascript:;" > <label> <input class="forklift-status" type="checkbox" checked="checked" name="status" /> <span></span> </label> </a> '
                    } else {
                        html += ' &nbsp;<a  forklift_id="' + data +
                            '" title="Enabled" class="switch-forklift switch switch-sm" href="javascript:;" > <label> <input class="forklift-status" type="checkbox"   name="status" /> <span></span> </label> </a>'
                    }
                    html += '</div>'
                    return html;
                }
            }],

            "autoWidth": false,

            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'pdfHtml5',
                    text: '{{ __('messages.export') }}',
                    title: $('h3').text(),
                    orientation: 'landscape',
                    pageSize: 'LEGAL',
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    },
                    customize: function(doc) {
                        doc.content[1].table.widths = Array(doc.content[1].table.body[0]
                            .length + 1).join('*').split('');
                        doc.defaultStyle.alignment = 'center';
                        doc.styles.tableHeader.alignment = 'center';

                    },

                }, {
                    extend: 'print',
                    text: '{{ __('messages.print_pdf') }}',
                    title: $('h3').text(),
                    // pageSize: 'LEGAL',
                    exportOptions: {
                        columns: ':visible:not(:last-child)',
                    },
                }, {
                    extend: 'excel',
                    text: '{{ __('messages.Excel') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    }
                },
                {
                    extend: 'copy',
                    text: '{{ __('messages.Copy') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    }
                }

            ],

        });
    });
</script>

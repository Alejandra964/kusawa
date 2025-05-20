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
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">{!! __('messages.warehouse_operations') !!}</h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
                {{-- <span class="text-muted font-weight-bold mr-4">#XRS-45670</span>
                <a href="#" class="btn btn-light-warning font-weight-bolder btn-sm">Add New</a> --}}
                <!--end::Actions-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Subheader-->
    <div class="sec-header mb-5" style="display:none;">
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

                            <div class="dropdown-menu">
                                <a class="dropdown-item " href="{{ url('admin/users') }}">
                                    {{ __('messages.user_managment') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/operators') }}">
                                    {{ __('messages.operator') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/maintenance/technician') }}">
                                    {{ __('messages.maintenance_technician') }}</a>
                                {{-- <a class="dropdown-item" href="{{ url('admin/operational/productivity') }}">{{__('messages.productivity')}}</a>
                                <a class="dropdown-item "
                                    href="{{ url('admin/operational/security') }}">{{ __('messages.security') }}</a> --}}
                            </div>
                        </li>
                        <li class="nav-item  ">
                            <a class="nav-link" href="{{ url('admin/shifts') }}" role="button" aria-haspopup="true">
                                {{ __('messages.shifts') }}
                            </a>
                            {{-- <span class="mx-2 text-muted"></span> --}}

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/companies') }}" role="button" aria-haspopup="true">
                                {!! __('messages.companies') !!}
                            </a>
                            {{-- <span class="mx-2 text-muted"></span> --}}

                        </li>

                        {{-- text-white mx-2 bg-primary rounded-0 --}}
                        <li class="nav-item ">
                            <a class="nav-link text-white mx-2 bg-primary rounded-0" href="{{ url('admin/warehouses') }}" role="button" aria-haspopup="true">
                                {!! __('messages.warehouse') !!}
                            </a>
                            
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/forklifts') }}" role="button"
                                aria-haspopup="true">
                                {{ __('messages.forklifts') }}
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/devices') }}" role="button"
                                aria-haspopup="true">
                                {{ __('messages.devices') }}
                            </a>
                            {{-- <span class="mx-2 text-muted"></span> --}}
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/maintenance') }}" role="button" aria-haspopup="true">
                                {{ __('messages.maintenance') }}
                            </a>
                            
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#"
                                role="button" aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.inspections') }}
                            </a>
                           
                            <div class="dropdown-menu">
                                <!-- Routine Inspections with Popover -->
                                <!-- <a class="dropdown-item" href="#" id="routinePopover" data-toggle="popover"
                                    data-html="true" 
                                    data-content="
                                       <a class='text-center text-dark my-2' href='{{ url('admin/inspections/fuel') }}'>{{ __('messages.type') }} 1</a><br>
                                       <a class='text-center text-dark my-2' href='{{ url('admin/inspections/electric') }}'>{{ __('messages.type') }} 2</a>
                                   ">
                                    {{ __('messages.routine_inspections') }}
                                </a> -->
                            <!-- Custom Inspections -->
                                <a class="dropdown-item" href="{{ url('admin/inspections/groups') }}">
                                    Inspection Groups
                                </a>
                                <a class="dropdown-item" href="{{ url('admin/custom/inspections') }}">
                                    {{ __('messages.custom_inspections') }}
                                </a>
                            </div>
                        </li>
                        <!-- <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle active " data-toggle="dropdown" href="#"
                                role="button" aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.scoring') }}
                            </a>

                            <div class="dropdown-menu">
                                <a class="dropdown-item  " href="{{ url('admin/weights') }}">
                                    {{ __('messages.weights') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/limits') }}">
                                    {{ __('messages.limits') }}</a>
                                <a class="dropdown-item" href="{{ url('admin/parameters') }}">
                                    {{ __('messages.parameters') }}</a>
                            </div>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('admin/post/query') }}" role="button"
                                aria-haspopup="true">
                                {!! __('messages.post_query') !!}
                            </a>
                        </li> -->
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
                        <h3 class="card-label">{!! __('messages.warehouse') !!}
                            {{-- <span class="d-block text-muted pt-2 font-size-sm">Warehouse management made easy</span> --}}
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->

                        <button id="add-warehouse" data-toggle="modal" data-target="#warehouseAddModal"
                            class="btn btn-primary font-weight-bolder">
                            <span class="svg-icon svg-icon-md">
                                <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"></rect>
                                        <circle fill="#000000" cx="9" cy="15" r="6"></circle>
                                        <path
                                            d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                            fill="#000000" opacity="0.3"></path>
                                    </g>
                                </svg>
                                <!--end::Svg Icon-->
                            </span>{{ __('messages.add_new_warehouse') }}
                        </button>

                        <!--end::Button-->
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">


                    <div class="row">
                        <div class="col-xl-4">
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
                    </div>


                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable" id="warehouse_datatable">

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
<div class="modal fade" id="warehouseAddModal" tabindex="-1" role="dialog" aria-labelledby="warehouseAddModalLabel"
    aria-hidden="true">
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
                        <label>{{ __('messages.companies') }}:</label>
                        <select class="form-control form-control-solid" id="selectCompany" name="company_id"
                            required>
                            <option hidden value="">{{ __('messages.select_company_first') }}</option>
                            @foreach ($companies as $key => $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endforeach
                        </select>
                        <div class="form-group">
                            <label>{{ __('messages.warehouse_name') }}:</label>
                            <input type="text" name="name" id="warehouseName"
                                class="form-control form-control-solid" required
                                placeholder="{{ __('messages.enter') }} {{ __('messages.full_name') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.city') }}:</label>
                            <input type="text" name="city" id="city"
                                class="form-control form-control-solid" required
                                placeholder="{{ __('messages.city') }}" />
                        </div>
                        <div class="form-group">
                            <label>{{ __('messages.address') }}:</label>
                            <input type="text" name="address" id="address"
                                class="form-control form-control-solid" required
                                placeholder="{{ __('messages.address') }}" />
                        </div>

                        <div class="form-group">
                            <label>{{ __('messages.geofence') }}:</label>
                            <span class="btn btn-sm btn-danger" id="geo_reset"
                                style="float:right">{{ __('messages.reset_map') }}</span>
                        </div>

                        <div id="map" style="height: 470px;cursor: crosshair;"></div>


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
                <h5 class="modal-title" id="warehouseDeleteModalLabel">{{ __('messages.delete_warehouse') }}</h5>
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
                    data-dismiss="modal">{{ __('messages.no') }}</button>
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
    $("#users_main_menu").addClass("menu-item-open");
    $("#warehouse_menu").addClass("menu-item-active");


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
        $("#warehouseAddModalLabel").html('{{ __('messages.add_warehouse') }}')
        $("#addForm").attr('action', "{{ url('/admin/create/warehouse') }}")
    });
    $(document).on('click', '.edit-warehouse', function() {
        $("#warehouseAddModal").modal('show');
        let warehouse_id = $(this).attr('warehouse_id');
        $.ajax({
            url: "{{ url('admin/get/warehouse') }}" + "/" + warehouse_id,
            method: "GET",
            beforeSend: function() {
                $("#warehouseAddModalLabel").html("{{ __('messages.edit_warehouse') }}")
                $("#addForm").attr('action', "{{ url('/admin/update/warehouse') }}")
            },
            success: function(data) {
                setTimeout(function() {

                    $("#warehouseName").val(data.name)
                    $("#selectCompany").val(data.company_id)
                    $("#warehouse_id").val(data.id)
                    $("#geofence_id").val(data.geofence_id)
                    $("#city").val(data.city)
                    $("#address").val(data.address)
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
                    leaflet.panTo(L.latLng(data.latLongs[1][0], data.latLongs[1][1]))
                        .setZoom(15)
                }, 1000);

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
            // .addTo(leaflet);
        }).addTo(leaflet);

        $("#geofence_area").val(selectedLatLong + first_point + "))");

        console.log(selectedLatLong);

    });


    $("#form_submit").click(function() {
        if ($("#selectCompany").val() == '' || $("#warehouseName").val() == '') {
            sweetAlert("Error", "All the feild are mandatory to fill", "error");
        } else if ($("#geofence_area").val() == '') {
            sweetAlert("Error", "Please create a geofence on map", "error");
        } else {
            $("#addForm").submit()
        }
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
                url: "{{ url('/admin/warehouses') }}"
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
                data: 'city',
                title: '{{ __('messages.city') }}',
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
                data: 'address',
                title: '{{ __('messages.address') }}',

            }, {
                data: "id",
                title: "{{ __('messages.action') }}",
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
            language: {
                "sInfo": "@lang('messages.showing_entries', ['from' => '_START_', 'to' => '_END_', 'total' => '_TOTAL_'])"
            },
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'pdfHtml5',
                    text: 'Export PDF',
                    title: $('h3').text(),
                    orientation: 'landscape',
                    pageSize: 'LEGAL',
                    exportOptions: {
                        modifier: {
                            page: 'current'
                        },
                        columns: ':not(:last-child):not(:first-child)'
                    },
                    customize: function(doc) {
                        doc.content[1].table.widths = Array(doc.content[1].table.body[0]
                            .length + 1).join('*').split('');
                        doc.defaultStyle.alignment = 'left';
                        doc.styles.tableHeader.alignment = 'left';

                    },

                }, {
                    extend: 'print',
                    text: '{{ __('messages.print_pdf') }}',
                    title: $('h3').text(),
                    // pageSize: 'LEGAL',
                    exportOptions: {
                        modifier: {
                            page: 'current'
                        },
                        columns: ':not(:last-child):not(:first-child)'
                    },
                }, {
                    extend: 'excel',
                    text: '{{ __('messages.Excel') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        modifier: {
                            page: 'current'
                        },
                        columns: ':not(:last-child):not(:first-child)'
                    }
                },
                {
                    extend: 'copy',
                    text: '{{ __('messages.Copy') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        modifier: {
                            page: 'current'
                        },
                        columns: ':not(:last-child):not(:first-child)'
                    }
                }

            ],

        });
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
</script>

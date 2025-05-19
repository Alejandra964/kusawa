@include('user.include.sidebar')
@include('user.include.header')

<style>
    .datainputs {
        margin-top: 20px;
    }

    .datainputs input {
        font-size: 18px;
        line-height: 21px;
        color: #3D3D3D;
        height: 50px;
        padding: 0px 20px;
        border-radius: 5px;
        border: 1px solid #ddd;
        box-shadow: 0px 0px 1px #D8D8D8;
        margin: 0px 30px 20px 0px !important;
    }

    input:focus {
        outline: none;
    }

    .add_input,
    .inputRemove {
        display: inline-block;
        color: #3d3d3d;
        text-align: center;
        text-decoration: none;
        width: auto;
        height: 40px;
        line-height: 40px;
        border: 2px solid #3d3d3d;
        padding: 0px 15px;
        border-radius: 5px;
    }

    .inputRemove {
        cursor: pointer;
    }
</style>
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Subheader-->
    <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
        <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex align-items-center flex-wrap mr-2">
                <!--begin::Page Title-->
                <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Inspection Groups</h5>
                <!--end::Page Title-->
                <!--begin::Actions-->
                <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>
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
                            <a class="nav-link h-100 dropdown-toggle" data-toggle="dropdown" href="#"
                                role="button" aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.users') }}
                            </a>
                            <span class="mx-2 text-muted"></span>

                            <div class="dropdown-menu">
                                <a class="dropdown-item " href="{{ url('users') }}">
                                    {{ __('messages.user_managment') }}</a>
                                <a class="dropdown-item" href="{{ url('operators') }}">
                                    {{ __('messages.operator') }}</a>
                                <a class="dropdown-item" href="{{ url('maintenance/technician') }}">
                                    {{ __('messages.maintenance_technician') }}</a>
                                {{-- <a class="dropdown-item"
                                    href="{{ url('operational/productivity') }}">{{__('messages.productivity')}}</a>
                                <a class="dropdown-item " href="{{ url('operational/security') }}">{{
                                    __('messages.security') }}</a> --}}
                            </div>
                        </li>
                        {{-- text-white mx-2 bg-primary rounded-0 --}}
                        <li class="nav-item">
                            <a class="nav-link " href="{{ url('/shifts') }}" role="button" aria-haspopup="true">
                                {{ __('messages.shifts') }}
                            </a>
                            <span class="mx-2 text-muted"></span>

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('warehouses') }}" role="button" aria-haspopup="true">
                                {!! __('messages.warehouse') !!}
                            </a>
                            <span class="mx-2 text-muted"></span>

                        </li>
                        <li class="nav-item ">
                            <a class="nav-link  mx-2  rounded-0" href="{{ url('forklifts') }}" role="button"
                                aria-haspopup="true">
                                {{ __('messages.forklifts') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " href="{{ url('/maintenance') }}" role="button" aria-haspopup="true">
                                {{ __('messages.maintenance') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link h-100 dropdown-toggle bg-primary text-light" data-toggle="dropdown"
                                href="#" role="button" aria-haspopup="true" aria-expanded="false">
                                {{ __('messages.inspections') }}
                            </a>
                            <span class="mx-2 text-muted"><svg xmlns="http://www.w3.org/2000/svg" width="16"
                                    height="16" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="0"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h13M12 5l7 7-7 7" />
                                </svg>Inspection Groups</span>
                            <div class="dropdown-menu">
                                <!-- Routine Inspections with Popover -->

                                <!-- Custom Inspections -->
                                <a class="dropdown-item active" href="{{ url('/inspections/groups') }}">
                                    Inspection Groups
                                </a>
                                <a class="dropdown-item" href="{{ url('/custom/inspections') }}">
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
                                <a class="dropdown-item  " href="{{ url('weights') }}">
                                    {{ __('messages.weights') }}</a>
                                <a class="dropdown-item" href="{{ url('limits') }}">
                                    {{ __('messages.limits') }}</a>
                                <a class="dropdown-item" href="{{ url('parameters') }}">
                                    {{ __('messages.parameters') }}</a>
                            </div>
                        </li>

                        <li class="nav-item ">
                            <a class="nav-link" href="{{ url('post/query') }}" role="button" aria-haspopup="true">
                                {{ __('messages.post_query') }}
                            </a>
                            <span class="mx-2 text-muted"></span>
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
                        <h3 class="card-label">{{ __('messages.inspections') }} Groups
                            {{-- <span class="d-block text-muted pt-2 font-size-sm">Warehouse management made
                                easy</span> --}}
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->

                        <button id="addUser" data-toggle="modal" data-target="#questionsModal"
                            class="btn font-weight-bolder text-white mx-2" style="background: #6b869b">
                            <span class="svg-icon svg-icon-md">
                                <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"></rect>
                                        <circle fill="#000000" cx="9" cy="15" r="6">
                                        </circle>
                                        <path
                                            d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                            fill="#000000" opacity="0.3"></path>
                                    </g>
                                </svg>
                                <!--end::Svg Icon-->
                            </span> {{ __('messages.question') }}
                        </button>

                        <button id="addUser" data-toggle="modal" data-target="#groupModal"
                            class="btn font-weight-bolder text-white" style="background: #6b869b">
                            <span class="svg-icon svg-icon-md">
                                <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"></rect>
                                        <circle fill="#000000" cx="9" cy="15" r="6">
                                        </circle>
                                        <path
                                            d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                            fill="#000000" opacity="0.3"></path>
                                    </g>
                                </svg>
                                <!--end::Svg Icon-->
                            </span> Add new
                        </button>

                        <!--end::Button-->
                    </div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body " style="overflow: auto;">


                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable" id="inspections_datatable">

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
<div class="modal fade" id="groupModal" tabindex="-1" role="dialog" aria-labelledby="groupModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="groupModalLabel">Add Group
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="addGroupForm" action="{{ url('/save/inspection/group') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="groupName">Group Name</label>
                        <input type="text" class="form-control" name="group_name" required
                            placeholder="Enter group name">
                    </div>
                    <div class="form-group">
                        <label for="groupName">Select Type</label>
                        <select name="type" class="form-control">
                            <option value="1">Type 1</option>
                            <option value="2">Type 2</option>
                        </select>
                    </div>

                    <div id="subgroupsContainer">
                        <div class="form-group subgroup-input">
                            <label for="subgroupName0">Sub group 1</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="subgroupName0"
                                    name="subgroups[0][name]" required placeholder="Enter sub group name">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-danger removeSubgroupBtn">Remove</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary"
                        id="addSubgroupBtn">{{ __('messages.add') }}</button>

                    <div class="card-footer mt-3">
                        <input type="submit" class="btn btn-primary" value="{{ __('messages.submit') }}" />
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editGroupModal" tabindex="-1" role="dialog" aria-labelledby="editGroupModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editGroupModalLabel">Edit Group</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="editGroupForm" action="{{ url('/update/inspection/group') }}"
                    method="POST">
                    @csrf
                    <input type="hidden" id="editGroupId" name="group_id">
                    <div class="form-group">
                        <label for="editGroupName">Group Name</label>
                        <input type="text" class="form-control" id="editGroupName" name="group_name" required
                            placeholder="Enter group name">
                    </div>

                    <div class="form-group">
                        <label for="groupName">Select Type</label>
                        <select name="type" id="editGroupType" class="form-control">
                            <option value="1">Type 1</option>
                            <option value="2">Type 2</option>
                        </select>
                    </div>


                    <div id="editSubgroupsContainer">
                        <!-- Subgroup inputs will be populated here via JavaScript -->
                    </div>

                    <button type="button" class="btn btn-secondary" id="addEditSubgroupBtn">Add Subgroup</button>

                    <div class="card-footer mt-3">
                        <input type="submit" class="btn btn-primary" value="Save Changes">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="questionsModal" tabindex="-1" role="dialog" aria-labelledby="warehouseAddModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="warehouseAddModalLabel">{{ __('messages.add') }}
                    {{ __('messages.inspections') }} {{ __('messages.question') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form" id="addForm" action="{{ url('/update/inspection/questions') }}"
                    method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="">Select Group</label>
                            <select name="group" id="group" class="form-control">
                                <option value="">-- Select Group --</option>
                                @foreach ($groups as $item)
                                    <option value="{{ $item->id }}"
                                        data-subgroups="{{ json_encode($item->subGroups) }}">
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Select Sub Group</label>
                            <select name="subgroup" id="subgroup" class="form-control">
                            </select>
                        </div>
                        <div id="req_input" class="datainputs">

                        </div>

                        <a href="javascript:void(0);" id="addmore" class="add_input border border-primary">
                            {{ __('messages.add') }} {{ __('messages.question') }}
                        </a>
                    </div>
                    <div class="card-footer">
                        <input type="hidden" name="ins_type" value="fuel">
                        <input type="submit" class="btn btn-primary mr-2" value="{{ __('messages.submit') }}" />
                    </div>
                </form>

            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="userDeleteModal" tabindex="-1" role="dialog" aria-labelledby="userDeleteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userDeleteModalLabel">{{ __('messages.delete_group') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>{{ __('messages.sure_delete_group') }} </p>
            </div>
            <div class="modal-footer">
                <a id="deleteUrl" class="btn btn-primary font-weight-bold">{{ __('messages.yes') }}</a>
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">{{ __('messages.close') }}</button>
            </div>
        </div>
    </div>
</div>

<!--end::Content-->
@include('user.include.footer')

<script src="{{ asset('/assets/plugins/custom/datatables/datatables.bundle.js?v=7.0.5') }}"></script>
{{--
<script src="{{ asset('/assets/js/pages/crud/datatables/basic/paginations.js?v=7.0.5') }}"></script> --}}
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
    $("#inspections_menu").addClass("menu-item-open");
    $("#inspections_menu").addClass("menu-item-active");
    $("#inspections_groups_menu").addClass("subsection-active-menu");

    // $("#inspection_menu").addClass("menu-item-active");
    // $("#inspections_main_menu").addClass("menu-item-open");
    // $("#inspections_sub_menu").attr('style', "");
    // $("#users_main_menu").addClass("menu-item-active");

    $(document).ready(function() {


        var questionNo = {{ json_decode(count($questions)) }};
        // $("#addmore").click(function() {
        // $(document).on('click','#addmore',function(){
        //     questionNo++;
        //     $("#req_input").append(
        //         '<div class="required_inp"><label><h4>{{ __('messages.add_question') }}</h4></label><input class="form-control form-control" required placeholder=" {{ __('messages.enter') }} {{ __('messages.question') }}" name="question[]" type="text">' +
        //         '<input type="button" class="inputRemove btn btn-primary" style="height:40px; width: fit-content;" value="{{ __('messages.remove') }}"/></div>'
        //     );
        // });
        // $('body').on('click', '.inputRemove', function() {
        //     $(this).parent('div.required_inp').remove()
        // });

        $(document).on('click', '#addmore', function() {
            questionNo++;
            $("#req_input").append(
                `<div class="required_inp">
            <label>
                <h4>{{ __('messages.add_question') }}</h4>
            </label>
            <input class="form-control form-control" required placeholder="{{ __('messages.enter') }} {{ __('messages.question') }}"
                name="questions[${questionNo}][question]" type="text">
            <input type="hidden" name="questions[${questionNo}][id]" value="">
            <input type="button" class="inputRemove btn btn-primary" style="height:40px; width: fit-content;"
                value="{{ __('messages.remove') }}" />
        </div>`
            );
        });


        $(document).on('change', '#group', function() {
            let group = $(this).val();

            let subgroups = $("#group option:selected").attr('data-subgroups');
            subgroups = JSON.parse(subgroups)

            let select = '<option value="">-- Select sub group --</option>'
            subgroups.forEach(element => {
                select += ` <option value="${element.id}">${element.name}</option>`
            });
            $("#subgroup").html(select)
        })


        $(document).on('change', '#subgroup', function() {
            let subgroup = $(this).val();

            $.ajax({
                url: "{{ url('get/inspection/question/fuel') }}" + "/" + $("#group").val() +
                    "/" +
                    subgroup,
                success: function(data) {
                    let questions = ''
                    data.questions.forEach((element, index) => {
                        questions += `  <div class="required_inp">
                                    <label>
                                        <h4>{{ __('messages.add_question') }}</h4>
                                    </label>
                                    <input class="form-control form-control" required
                                        placeholder="{{ __('messages.enter') }} {{ __('messages.question') }}"
                                        name="questions[${index}][question]" type="text" value="${element.question}">
                                    <input type="hidden" name="questions[${index}][id]" value="${element.id}">
                                    <input type="button" class="inputRemove btn btn-primary"
                                        style="height:40px; width: fit-content;" value="{{ __('messages.remove') }}" />
                                </div>
                                <br>`

                    });
                    $("#req_input").html(questions)
                }
            })
        })

        $('body').on('click', '.inputRemove', function() {
            $(this).parent('div.required_inp').remove()
        });

        document.getElementById('addSubgroupBtn').addEventListener('click', function() {
            const subgroupsContainer = document.getElementById('subgroupsContainer');
            const subgroupCount = subgroupsContainer.getElementsByClassName('subgroup-input').length;

            // Create a new input field for the subgroup
            const newSubgroupDiv = document.createElement('div');
            newSubgroupDiv.classList.add('form-group', 'subgroup-input');
            newSubgroupDiv.innerHTML = `
                <label for="subgroupName${subgroupCount}">Sub group ${subgroupCount + 1}</label>
                <div class="input-group">
                    <input type="text" class="form-control" id="subgroupName${subgroupCount}" name="subgroups[${subgroupCount}][name]" required placeholder="Enter sub group name">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-danger removeSubgroupBtn">Remove</button>
                    </div>
                </div>
            `;

            // Append the new input field to the container
            subgroupsContainer.appendChild(newSubgroupDiv);
        });


        $(document).on('click', '.edit-group', function() {
            var groupId = $(this).attr('group_id')
            // Fetch group data from the server
            fetch(`{{ url('/edit/inspection/group') }}/${groupId}`)
                .then(response => response.json())
                .then(data => {
                    // Populate the group name
                    document.getElementById('editGroupName').value = data.name;
                    document.getElementById('editGroupId').value = data.id;
                    document.getElementById('editGroupType').value = data.type;

                    // Clear any existing subgroup inputs
                    const subgroupsContainer = document.getElementById('editSubgroupsContainer');
                    subgroupsContainer.innerHTML = '';

                    // Populate subgroups
                    data.sub_groups.forEach((subgroup, index) => {
                        const subgroupDiv = document.createElement('div');
                        subgroupDiv.classList.add('form-group', 'subgroup-input');
                        subgroupDiv.innerHTML = `
                    <label for="subgroupName${index}">Sub group ${index + 1}</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="subgroupName${index}" 
                               name="subgroups[${index}][name]" value="${subgroup.name}" required 
                               placeholder="Enter sub group name">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-danger removeSubgroupBtn">Remove</button>
                        </div>
                    </div>
                `;
                        subgroupsContainer.appendChild(subgroupDiv);
                    });

                    // Open the modal
                    $('#editGroupModal').modal('show');
                })
                .catch(error => {
                    console.error('Error fetching group data:', error);
                    alert('Failed to load group data.');
                });
        })

        // Add new subgroup input on button click
        document.getElementById('addEditSubgroupBtn').addEventListener('click', function() {
            const editSubgroupsContainer = document.getElementById('editSubgroupsContainer');
            const subgroupCount = editSubgroupsContainer.getElementsByClassName('subgroup-input')
                .length;

            const newSubgroupDiv = document.createElement('div');
            newSubgroupDiv.classList.add('form-group', 'subgroup-input');
            newSubgroupDiv.innerHTML = `
        <label for="editSubgroupName${subgroupCount}">Sub group ${subgroupCount + 1}</label>
        <div class="input-group">
            <input type="text" class="form-control" id="editSubgroupName${subgroupCount}" 
                   name="subgroups[${subgroupCount}][name]" required 
                   placeholder="Enter sub group name">
            <div class="input-group-append">
                <button type="button" class="btn btn-danger removeSubgroupBtn">Remove</button>
            </div>
        </div>
    `;

            editSubgroupsContainer.appendChild(newSubgroupDiv);
        });

        document.getElementById('editSubgroupsContainer').addEventListener('click', function(event) {
            if (event.target.classList.contains('removeSubgroupBtn')) {
                event.target.closest('.subgroup-input').remove();
            }
        });


        // Event delegation for removing subgroup input fields
        document.getElementById('subgroupsContainer').addEventListener('click', function(event) {
            if (event.target.classList.contains('removeSubgroupBtn')) {
                event.target.closest('.subgroup-input').remove();
            }
        });

        $('body').on('click', '.inputRemove', function() {
            $(this).parent('div.required_inp').remove()
        });
        var table = $('#inspections_datatable').DataTable({
            paging: true,
            responsive: false,
            processing: false,
            serverSide: false,
            columnDefs: [{
                orderable: false,
                targets: [3]
            }],
            ajax: {
                url: "{{ url('/inspections/groups') }}"
            },

            columns: [{
                "data": "id",
                "title": "#",
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            }, {
                data: 'name',
                title: 'Group Name',
            }, {
                data: 'type',
                title: 'Type',
                render:function(data,type,row){
                    return `Type ${data}`
                }
            }, {
                data: 'sub_groups',
                title: 'Sub Group',
                render: function(data, type, row) {
                    if (data == null) {
                        return "<span class='text-danger'>No Sub Groups</span>"
                    } else {
                        let html = ''
                        data.forEach(element => {
                            html += "<span class='font-weight-bold'>" + element
                                .name + "</span><br>"
                        });
                        return html
                    }
                }

            }, {
                data: "id",
                title: "Action",
                width: 150,
                render: function(data, type, row) {

                    var html = ''
                    html += '<div class="row">'
                    html += '<a href="javascript:;" group_id="' + data +
                        '" class="edit-group btn btn-sm btn-clean btn-icon mr-2" title="{{ __('messages.edit_details') }}">	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M8,17.9148182 L8,5.96685884 C8,5.56391781 8.16211443,5.17792052 8.44982609,4.89581508 L10.965708,2.42895648 C11.5426798,1.86322723 12.4640974,1.85620921 13.0496196,2.41308426 L15.5337377,4.77566479 C15.8314604,5.0588212 16,5.45170806 16,5.86258077 L16,17.9148182 C16,18.7432453 15.3284271,19.4148182 14.5,19.4148182 L9.5,19.4148182 C8.67157288,19.4148182 8,18.7432453 8,17.9148182 Z" fill="#000000" fill-rule="nonzero" transform="translate(12.000000, 10.707409) rotate(-135.000000) translate(-12.000000, -10.707409) "></path>	                                        <rect fill="#000000" opacity="0.3" x="5" y="20" width="15" height="2" rx="1"></rect>	                                    </g>	                                </svg>	                            </span>	                        </a>'

                    html += '&nbsp;<a href="javascript:;" group_id=' + data +
                        ' class="delete-group btn btn-sm btn-clean btn-icon" title={{ __('messages.delete') }}>	                            <span class="svg-icon svg-icon-md">	                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">	                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">	                                        <rect x="0" y="0" width="24" height="24"></rect>	                                        <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"></path>	                                        <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"></path>	                                    </g>	                                </svg>	                            </span>	                        </a>'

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
                    text: '{{ __('messages.export') }}',
                    title: $('h3').text(),
                    orientation: 'landscape',
                    pageSize: 'LEGAL',
                    exportOptions: {
                        columns: ':visible:not(:last-child):not(:first-child)'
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
                        columns: ':visible:not(:last-child):not(:first-child)',
                    },
                }, {
                    extend: 'excel',
                    text: '{{ __('messages.Excel') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:last-child):not(:first-child)'
                    }
                },
                {
                    extend: 'copy',
                    text: '{{ __('messages.Copy') }}',
                    title: $('h3').text(),
                    exportOptions: {
                        columns: ':visible:not(:last-child):not(:first-child)'
                    }
                }

            ],

        });

        $(document).on('click', '.delete-group', function () {
            let user = $(this).attr('group_id');
            $("#deleteUrl").attr('href', "{{ url('/delete/inspection/group') }}" + "/" + user);
            $("#userDeleteModal").modal('show');
        });
    });
</script>

@extends('layouts.base')

@section('title', 'Branch')

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">{{ __('Settings')}}</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="#">{{ __('Branch')}}</a>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</div>
@endsection

@section('content')
<x-alert />
<div class="block block-rounded">
    <div class="block-header block-header-default">
        <h3 class="block-title">{{ __('Branch')}}</h3>
        <div class="block-options">
            <button type="button" class="btn-block-option mr-2" data-toggle="modal" data-target="#modal-add-branches">
                <i class="fa fa-plus mr-1"></i> {{ __('New Branch')}}
            </button>
           
        </div>
    </div>

    <div class="block-content block-content-full">
        @php
            $columns = [
                ['data' => 'id', 'name' => 'id', 'visible' => false, 'searchable' => false],
                ['data' => 'zone_name', 'name' => 'zone_name','th' => 'Zone Name'],
                ['data' => 'region_name', 'name' => 'region_name','th' => 'Region Name'],
                ['data' => 'area_name', 'name' => 'area_name','th' => 'Area Name'],
                ['data' => 'branch_name', 'name' => 'branch_name','th' => 'Branch Name'],  
                ['data' => 'branch_code', 'name' => 'branch_code','th' => 'Branch Code'], 
                ['data' => 'is_active', 'name' => 'status','th' => 'status'],
                ['data' => 'action', 'name' => 'branches', 'searchable' => false, 'sortable' => false]
            ];
            $url = route('branch.index');
        @endphp
        <x-datatable :columns="$columns" :url="$url" id="branches-table"></x-datatable>
    </div>

    <x-modal id="modal-add-branches" title="{{ __('Create New Branch')}}">
        <form action="{{ route('branch.store') }}" method="POST">
            @csrf
            <div class="block-content font-size-sm">

                <div class="form-group">
                    <label for="name">{{ __('Zone')}}*</label>
                    <select name="zone_id" id="zone_id" class="form-control" onchange="on_zone_change($(this).val())">
                        <option value="">Select Zone</option>
                        @foreach ($zones as $zone )
                            <option value="{{$zone->id}}"> {{$zone->zone_name}} </option>
                        @endforeach
                    </select>
                </div>

                
                <div class="form-group">
                    <label for="name">{{ __('Region')}}*</label>
                    <select name="region_id" id="region_id" class="form-control" onchange="on_region_change($(this).val())">
                        <option value="">Select Region</option>
                        
                    </select>
                </div>
                <div class="form-group">
                    <label for="name">{{ __('Area')}}*</label>
                    <select name="area_id" id="area_id" class="form-control">
                        <option value="">Select Area</option>
                        
                    </select>
                </div>

                <div class="form-group">
                    <label for="name">{{ __('Branch Code')}}*</label>
                    <input type="text" class="form-control" id="area_code" name="branch_code" readonly/> 
                </div>

                <div class="form-group">
                    <label for="name">{{ __('Branch Name')}}*</label>
                    <input type="text" class="form-control" id="name" name="branch_name" required/> 
                </div>


                <div class="form-group">
                    <label for="is_active">{{ __('Is Active')}}*</label>
                    <select class="form-control" id="is_active" name="is_active" required> 
                        <option value="1" selected>Yes</option>
                        <option value="0">No</option>
                    </select>
                </div> 


        
            </div>
            <div class="block-content block-content-full text-right border-top">
                <button type="button" class="btn btn-alt-primary mr-1" data-dismiss="modal">{{ __('Close')}}</button>
                <button type="submit" class="btn btn-primary" >{{ __('Submit')}}</button>
            </div>
        </form>
    </x-modal>
    <x-modal id="edit-modal" title="{{ __('Edit Branch')}}">
        <form action="" data-action="{{route("branch.update", ':id')}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="block-content font-size-sm">

                <div class="form-group">
                    <label for="name">{{ __('Zone')}}*</label>
                    <select name="zone_id" id="edit_zone_id" class="form-control" onchange="edit_on_zone_change($(this).val())">
                        <option value="">Select Zone</option>
                        @foreach ($zones as $zone )
                            <option value="{{$zone->id}}"> {{$zone->zone_name}} </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="name">{{ __('Region')}}*</label>
                    <select name="region_id" id="edit_region_id" class="form-control"  onchange="edit_on_region_change($(this).val())">
                        <option value="">Select Region</option>
                       
                    </select>
                </div>
                <div class="form-group">
                    <label for="name">{{ __('Area')}}*</label>
                    <select name="area_id" id="edit_area_id" class="form-control">
                        <option value="">Select Area</option>
                        
                    </select>
                </div>
                <div class="form-group">
                    <label for="name">{{ __('Branch Name')}}*</label>
                    <input type="text" class="form-control" id="edit_branch_name" name="branch_name" required/> 
                </div>


                <div class="form-group">
                    <label for="is_active">{{ __('Is Active')}}*</label>
                    <select class="form-control" id="edit_is_active" name="is_active" required> 
                        <option value="1" selected>Yes</option>
                        <option value="0">No</option>
                    </select>
                </div> 
        
            </div>
            <div class="block-content block-content-full text-right border-top">
                <button type="button" class="btn btn-alt-primary mr-1" data-dismiss="modal">{{ __('Close')}}</button>
                <button type="submit" class="btn btn-primary" >{{ __('Update')}}</button>
            </div>
        </form>
    </x-modal>

    <x-modal id="assign-modal" title="{{ __('Project Assign')}}">
        <form action="" data-action="{{route("branch.assign", ':id')}}" method="POST" enctype="multipart/form-data">
            @csrf
            {{-- @method('put') --}}
            <div class="block-content font-size-sm">

                <div class="form-group">
                    <label for="name">{{ __('Project')}}*</label>
                    <select name="project_id[]" id="project_id" class="form-control js-select2" multiple="multiple" style="width: 100%">
                       
                        @foreach ($projects as $project )
                            <option value="{{$project->id}}"> {{$project->project_name}} </option>
                        @endforeach
                    </select>
                </div>
            
        
            </div>
            <div class="block-content block-content-full text-right border-top">
                <button type="button" class="btn btn-alt-primary mr-1" data-dismiss="modal">{{ __('Close')}}</button>
                <button type="submit" class="btn btn-primary" >{{ __('Update')}}</button>
            </div>
        </form>
    </x-modal>
</div>
@endsection

@section('styles_before')
<link rel="stylesheet" href="{{ asset('theme/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/js/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection


@section('scripts')

<script src="{{ asset('theme/js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/select2/js/select2.full.min.js') }}"></script>

<script>

    jQuery(function(){One.helpers(['flatpickr', 'datepicker','select2']);}); 
    $(document).ready(function() {

        $('#userFilterForm').submit(function(e) {
            e.preventDefault();

            var is_active = $('#is_active').val();

            var actionUrl = '{{ $url }}' + `?is_active=${is_active}`;

            var dt = $('#branches-table').DataTable();
            dt.ajax.url(actionUrl);
            dt.draw();
        })

    })

    function edit($this) {
            setFormAction($this)
            const url = $($this).data('url')
            const targetid = $($this).data('targetid')
            $.ajax({
                type: 'GET',
                url: url,
                dataType: 'json',
                contentType: false,
                processData: false,
                success: function (response) {
                    if(response) {
                        $('#edit-modal select[name=zone_id]').val(response.zone_id)
                        edit_on_zone_change(response.zone_id)
                        edit_on_region_change(response.region_id)
                        setTimeout(() => {
                            $('#edit-modal select[name=region_id]').val(response.region_id)
                            $('#edit-modal select[name=area_id]').val(response.area_id)
                            $('#edit-modal input[name=branch_name]').val(response.branch_name)
                            $('#edit-modal select[name=is_active]').val(response.is_active)
                        }, 1000);
                      
                        $('#edit-modal select[name=parent_id] option').each(function() {
                            if ($(this).val() == targetid) {
                                $(this).hide();
                            } else {
                                $(this).show();
                            }
                        });
                    }                    
                },
                error: function (error) {
                    console.log(error)
                }
            });
    }
    function assign($this) {
            setAssignFormAction($this)
            const url = $($this).data('url')
            const targetid = $($this).data('targetid')
           
            $.ajax({
                type: 'GET',
                url: url,
                dataType: 'json',
                contentType: false,
                processData: false,
                success: function (response) {
                    if(response) {
                     
                         $('#project_id').val(response)
                        $('#assign-modal select[name=project_id] option').each(function() {
                            if ($(this).val() == targetid) {
                                $(this).hide();
                            } else {
                                $(this).show();
                            }
                        });
                    }
                    
                    $('#project_id').select2();
                },
                error: function (error) {
                    console.log(error)
                }
            });

            
        }


        function setFormAction($this) {
            let actionUrl = $("#edit-modal form").data("action")
            actionUrl = actionUrl.replace(':id', $($this).data('targetid'))
            $("#edit-modal form").attr("action", actionUrl)
        }

        function setAssignFormAction($this) {
            let actionUrl = $("#assign-modal form").data("action")
            actionUrl = actionUrl.replace(':id', $($this).data('targetid'))
            $("#assign-modal form").attr("action", actionUrl)
        }

        function on_zone_change(zone_id) {
		    action_url = '{{ route("getRegions") }}'+'/'+zone_id;
		    $.ajax({
		        url: action_url,
		        dataType: 'json',
		        success: function(res) {
		            $("#region_id").empty();
		            // $("#user_id").select2("val", "Selct User");
		            $('#region_id').html(res);
		        }
		    });
		}

        function edit_on_zone_change(zone_id) {
		    action_url = '{{ route("getRegions") }}'+'/'+zone_id;
		    $.ajax({
		        url: action_url,
		        dataType: 'json',
		        success: function(res) {
		            $("#edit_region_id").empty();
		            $('#edit_region_id').html(res);
		        }
		    });
		}

        function on_region_change(region_id) {
		    action_url = '{{ route("getAreas") }}'+'/'+region_id;
		    $.ajax({
		        url: action_url,
		        dataType: 'json',
		        success: function(res) {
		            $("#area_id").empty();
		            // $("#user_id").select2("val", "Selct User");
		            $('#area_id').html(res);
		        }
		    });
		}

        function edit_on_region_change(region_id) {
		    action_url = '{{ route("getAreas") }}'+'/'+region_id;
		    $.ajax({
		        url: action_url,
		        dataType: 'json',
		        success: function(res) {
		            $("#edit_area_id").empty();
		            $('#edit_area_id').html(res);
		        }
		    });
		}


</script>
@endsection


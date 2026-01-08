@extends('layouts.base')

@section('title', 'Manage User')

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <h1 class="flex-sm-fill h3 my-2">
                Manage User
            </h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">User</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="#">Manage User</a>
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
    <div class="block-header">
        <h3 class="block-title">Manage User</h3>

        <div class="block-options">
            <button type="button" class="btn btn-sm btn-alt-primary" data-toggle="modal"
                    data-original-title="Filter"
                    data-target="#modal-filter" data-class="d-none">
                <i class="fa fa-flask"></i> Filter
            </button>

            {{-- @if(auth()->user()->is_superuser)
            <a href="" class="btn btn-sm btn-alt-primary" data-class="d-none">
                <i class="fa fa-upload"></i> Bulk Upload
            </a>
            @endif --}}
        </div>
    </div>

    <div class="block-content block-content-full">
        @php
            $columns = [
                ['data' => 'id', 'name' => 'id', 'visible' => false, 'searchable' => false],
                ['data' => 'userid', 'name' => 'users.userid', 'sortable' => false],
                // ['data' => 'photo', 'name' => 'photo', 'searchable' => false, 'sortable' => false, 'className'=> 'text-center'],
                ['data' => 'name', 'name' => 'users.name'],
                ['data' => 'user_type', 'name' => 'user_type', 'sortable' => false, 'th'=> 'User Type'],
                ['data' => 'status', 'name' => 'users.is_active'],
                // ['data' => 'joining_date', 'name' => 'users.joining_date', 'searchable' => false, 'th'=> 'Joining Date'],
                ['data' => 'last_login', 'name' => 'users.last_login', 'searchable' => false, 'th'=> 'Last Login'],
                ['data' => 'action', 'name' => 'action', 'searchable' => false, 'sortable' => false]
            ];
            $url = route('users.get-users');
        @endphp
        <x-datatable :columns="$columns" :url="$url" id="users-table"></x-datatable>
    </div>

</div>

<x-modal id="modal-filter" title="Filter Users">
    <form action="" id="userFilterForm">
        @csrf
        @method('PUT')
        <div class="block-content font-size-sm">
            <div class="form-group">
                <label for="is_active">Status</label>
                <select name="is_active" id="is_active" class="form-control">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
        </div>
        <div class="block-content block-content-full text-right border-top">
            <button type="button" class="btn btn-alt-primary mr-1" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" >Submit</button>
        </div>
    </form>
</x-modal>

<x-modal id="assign-modal" title="{{ __('Project Assign')}}">
    <form action="" data-action="{{route("employee.assign", ':id')}}" method="POST" enctype="multipart/form-data">
        @csrf
        {{-- @method('put') --}}
        <div class="block-content font-size-sm">

            <div class="form-group">
                <label for="name">{{ __('Project')}}*</label>
                <select name="project_id[]" id="project_id" class="form-control js-select2" multiple="multiple" style="width: 100%">
                   
                    {{-- @foreach ($projects as $project )
                        <option value="{{$project->id}}"> {{$project->project_name}} </option>
                    @endforeach --}}
                </select>
            </div>
        
    
        </div>
        <div class="block-content block-content-full text-right border-top">
            <button type="button" class="btn btn-alt-primary mr-1" data-dismiss="modal">{{ __('Close')}}</button>
            <button type="submit" class="btn btn-primary" >{{ __('Update')}}</button>
        </div>
    </form>
</x-modal>

@endsection

@section('styles_before')
<link rel="stylesheet" href="{{ asset('theme/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/js/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection



@section('scripts_after')

<script src="{{ asset('theme/js/plugins/select2/js/select2.full.min.js') }}"></script>

<script type="text/javascript">
 jQuery(function(){One.helpers(['select2']);}); 
    $(document).ready(function() {

        $('#userFilterForm').submit(function(e) {
            e.preventDefault();

            var is_active = $('#is_active').val();

            var actionUrl = '{{ $url }}' + `?is_active=${is_active}`;

            var dt = $('#users-table').DataTable();
            dt.ajax.url(actionUrl);
            dt.draw();
        })

    })

    function confirmPasswordReset() {
        return confirm('Are you sure want to reset password? New Password Will be - appinion');
    }

    function confirmActivate() {
        return confirm('Are you sure want to activate user?');
    }

    function confirmDeactivate() {
        return confirm('Are you sure want to deactivate user?');
    }

    function assign($this) {
            setAssignFormAction($this)
            const url = $($this).data('url')
            const targetid = $($this).data('targetid')
            get_project(targetid);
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

        function setAssignFormAction($this) {
            let actionUrl = $("#assign-modal form").data("action")
            actionUrl = actionUrl.replace(':id', $($this).data('targetid'))
            $("#assign-modal form").attr("action", actionUrl)
        }
        function  get_project(targetid)
        {
            action_url = '{{ route("getBranchProject") }}'+'/'+targetid;
		    $.ajax({
		        url: action_url,
		        dataType: 'json',
		        success: function(res) {
		            $("#project_id").empty();
		            $('#project_id').html(res);
		        }
		    }); 
        }

</script>

@endsection

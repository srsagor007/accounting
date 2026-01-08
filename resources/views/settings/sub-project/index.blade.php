@extends('layouts.base')

@section('title', 'Manage Sub-Project')

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <h1 class="flex-sm-fill h3 my-2">
                Manage Sub-Project
            </h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">Setting</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="#">Manage Sub-Project</a>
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
        <h3 class="block-title">Sub-Project</h3>
        <div class="block-options">
            <a href="{{route('sub-project.create')}}" class="btn-block-option mr-2"><i class="fa fa-plus mr-1"></i>Add New Sub-Project</a> 
        </div>
    </div>

    <div class="block-content block-content-full">
        @php
            $columns = [
                ['data' => 'id', 'name' => 'id', 'visible' => false, 'searchable' => false],
                ['data' => 'parent_project', 'name' => 'parent_project', 'th'=>'Parent Project'],
                ['data' => 'project_code', 'name' => 'project_code', 'th'=>'Parent Code'],
                ['data' => 'project_name', 'name' => 'project_name', 'th'=>'Parent Name'],
                ['data' => 'short_name', 'name' => 'short_name', 'th'=>'Short Name'],
                // ['data' => 'start_date', 'name' => 'start_date', 'th'=>'Start Date'],
                // ['data' => 'end_date', 'name' => 'end_date', 'th'=>'End Date'],
                // ['data' => 'approval_date', 'name' => 'approval_date', 'th'=>'Approval Date'],
                ['data' => 'is_active', 'name' => 'is_active', 'th'=>'Status'],
                ['data' => 'action', 'name' => 'action', 'searchable' => false, 'sortable' => false]
            ];
            $url = route('sub-project.get-projects');
        @endphp
        <x-datatable :columns="$columns" :url="$url" id="users-table"></x-datatable>
    </div>

</div>



@endsection


@section('scripts_after')

<script type="text/javascript">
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
        return confirm('Are you sure want to reset password?');
    }

    function confirmActivate() {
        return confirm('Are you sure want to activate user?');
    }

    function confirmDeactivate() {
        return confirm('Are you sure want to deactivate user?');
    }

</script>

@endsection

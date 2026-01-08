@extends('layouts.base')

@section('title', 'Project Budget')

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <h1 class="flex-sm-fill h3 my-2">
                Manage Project Budget
            </h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">Voucher</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="#">Project Budget</a>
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
        <h3 class="block-title">Project Budget</h3>
        <div class="block-options">
            <a href="{{route('transactions.project_budget_create')}}" class="btn-block-option mr-2"><i class="fa fa-plus mr-1"></i>Add Project Budget</a> 
        </div>
    </div>

    <div class="block-content block-content-full">
        @php
            $columns = [
                ['data' => 'id', 'name' => 'id', 'visible' => false, 'searchable' => false],
                ['data' => 'project.project_name', 'name' => 'project_id','th'=> 'Project Name'],
                ['data' => 'budget_year', 'name' => 'budget_year','th'=> 'Budget Year'],
                ['data' => 'amount', 'name' => 'amount' , 'th'=> 'Amount'],
                ['data' => 'start_date', 'name' => 'start_date', 'sortable' => false, 'th'=> 'Start Date'],
                ['data' => 'end_date', 'name' => 'end_date','th'=> 'End Date'],
                ['data' => 'action', 'name' => 'action', 'searchable' => false, 'sortable' => false]
            ];
            $url = route('transactions.project_budget_get');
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

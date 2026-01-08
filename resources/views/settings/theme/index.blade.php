@extends('layouts.base')

@section('title', 'Project Category')

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">{{ __('Settings')}}</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="#">{{ __('Project Category')}}</a>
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
        <h3 class="block-title">{{ __('Project Category')}}</h3>
        <div class="block-options">
            <button type="button" class="btn-block-option mr-2" data-toggle="modal" data-target="#modal-add-branches">
                <i class="fa fa-plus mr-1"></i> {{ __('New Project Category')}}
            </button>
           
        </div>
    </div>

    <div class="block-content block-content-full">
        @php
            $columns = [
                ['data' => 'id', 'name' => 'id', 'visible' => false, 'searchable' => false],
                ['data' => 'theme_name', 'name' => 'theme_name' , 'th'=>'Project Category Name'],  
                ['data' => 'theme_code', 'name' => 'theme_code' , 'th'=>'Project Category Code'], 
                ['data' => 'is_active', 'name' => 'is_active' , 'th'=>'Status'],
                ['data' => 'action', 'name' => 'branches', 'searchable' => false, 'sortable' => false]
            ];
            $url = route('theme.index');
        @endphp
        <x-datatable :columns="$columns" :url="$url" id="branches-table"></x-datatable>
    </div>

    <x-modal id="modal-add-branches" title="{{ __('Create New Project Category')}}">
        <form action="{{ route('theme.store') }}" method="POST">
            @csrf
            <div class="block-content font-size-sm">

                <div class="form-group">
                    <label for="name">{{ __('Project Category Code')}}*</label>
                    <input type="text" class="form-control" id="theme_code" name="theme_code" readonly/> 
                </div>

                <div class="form-group">
                    <label for="name">{{ __('Project Category Name')}}*</label>
                    <input type="text" class="form-control" id="name" name="theme_name" required/> 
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
    <x-modal id="edit-modal" title="{{ __('Edit Project Category')}}">
        <form action="" data-action="{{route("theme.update", ':id')}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="block-content font-size-sm">

                <div class="form-group">
                    <label for="name">{{ __('Project Category Name')}}*</label>
                    <input type="text" class="form-control" id="edit_theme_name" name="theme_name" required/> 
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
</div>
@endsection


@section('styles')
<link rel="stylesheet" href="{{ asset('theme/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection


@section('scripts')

<script src="{{ asset('theme/js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/flatpickr/flatpickr.min.js') }}"></script>

<script>

    jQuery(function(){One.helpers(['flatpickr', 'datepicker']);}); 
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
                        $('#edit-modal input[name=theme_name]').val(response.theme_name)
                        $('#edit-modal select[name=is_active]').val(response.is_active)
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

        function setFormAction($this) {
            let actionUrl = $("#edit-modal form").data("action")
            actionUrl = actionUrl.replace(':id', $($this).data('targetid'))
            $("#edit-modal form").attr("action", actionUrl)
        }

</script>
@endsection


@extends('layouts.base')

@section('title', 'Opening Balance')

<style>
    dl, ol, ul {
    margin-top: 0;
    margin-bottom: 0rem !important;
}

    body {
      padding: 2rem;
    }
    label {
      display: block;
    }
    label span:before {
      content: ' ';
    }
    fieldset fieldset {
      border: none;
      padding: 0 0 0 1ch;
    }
    </style>

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <h1 class="flex-sm-fill h3 my-2">
                Admin Action
            </h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">Admin Console</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="#">Admin Action</a>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</div>
@endsection

@section('content')
<x-alert />


    <div class="row">
        <div class="col-lg-12">
            <div class="block block-rounded block-mode-loading-oneui">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Delete Voucher</h3>
                    <div class="block-options">
                       
                    </div>
                </div>
                <div class="block-content">
                    {{-- <form action="{{ route('admin_action.voucher_delete') }}"  id="filter_result" method="post">
                        @csrf --}}
                        <div class="form-row">
                           
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="currency_type">Project </label>
                                    <select name="project_id" id="project_id" class="form-control">
                                        <option value=""> Select Project</option>
                                        @foreach ($projects as $project)
                                            <option value="{{$project->id}}">{{$project->project_name}}</option>
                                        @endforeach
                                        
                                    </select>
                                </div>
                            </div>
                            
                            {{-- <div class="col-md-2">
                                <div class="form-group">
                                    <label for="currency_type">Voucher Type </label>
                                    <select name="voucher_type" id="voucher_type" class="form-control" >
                                        <option value=""> Select Project</option>
                                        <option value="0" @if(0 == $request->voucher_type  ) Selected @endif> All Voucher </option>
                                        <option value="1" @if(1 == $request->voucher_type  ) Selected @endif> Receive Voucher</option>
                                        <option value="2" @if(2 == $request->voucher_type  ) Selected @endif> Payment Voucher</option>
                                        <option value="3" @if(3 == $request->voucher_type  ) Selected @endif> Journal Voucher</option>
                                        <option value="4" @if(4 == $request->voucher_type  ) Selected @endif> Contra Voucher</option>
                                    </select>
                                </div>
                            </div> --}}
                           
                
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="currency_type">Voucher From Date </label>
                                    <input type="text" name="voucher_from_date" id="voucher_from_date" class="form-control js-datepicker bg-white bg-white"
                                   
                                    autocomplete="off"
                                    {{-- value="{{ $request->voucher_from_date }}" --}}
                                    data-week-start="1"
                                    data-autoclose="true"
                                    data-today-highlight="true"
                                    data-date-format="dd-mm-yyyy"
                                    placeholder="dd-mm-yyyy" required  />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="currency_type">Voucher To Date </label>
                                    <input type="text" name="voucher_to_date" id="voucher_to_date" class="form-control js-datepicker bg-white bg-white"
                                   
                                    autocomplete="off"
                                    {{-- value="{{ $request->voucher_to_date }}" --}}
                                    data-week-start="1"
                                    data-autoclose="true"
                                    data-today-highlight="true"
                                    data-date-format="dd-mm-yyyy"
                                    placeholder="dd-mm-yyyy" required  />
                                </div>
                            </div>
                            
                            
                            <div class="col-md-2">
                                <div class="form-group">
                                    <br>
                                    <button type="button" class="btn btn-danger mb-1" data-toggle="modal" onclick="delete_voucher()">
                                         Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    {{-- </form> --}}
                </div>
                
            </div>
        </div>
        
    </div>

    <x-modal id="modal-new-menu" title="Password Confirmation">
        <form action="{{ route('admin_action.voucher_delete') }}"  id="filter_result" method="post">
            @csrf

            <input type="hidden" name="project_id" id="new_project_id">
            <input type="hidden" name="voucher_from_date" id="new_voucher_from_date">
            <input type="hidden" name="voucher_to_date" id="new_voucher_to_date">
            <div class="block-content font-size-sm">
                <div class="form-group">
                    <label for="title">Please Type Your Admin User Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required />
                </div>
            </div>
            <div class="block-content block-content-full text-right border-top">
                <button type="button" class="btn btn-alt-primary mr-1" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" >Confirm</button>
            </div>
        </form>
    </x-modal>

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
$("#errorMsg").hide();

function delete_voucher()
{
    var project_id = $('#project_id').val();
    var voucher_from_date = $('#voucher_from_date').val();
    var voucher_to_date = $('#voucher_to_date').val();
    if(project_id && voucher_from_date && voucher_to_date )
    {
        $("#new_project_id").val(project_id);
        $("#new_voucher_from_date").val(voucher_from_date);
        $("#new_voucher_to_date").val(voucher_to_date);

        $('#modal-new-menu').modal('show');
    }
    else 
    {
        alert('All Field Is Required');
    }

}

</script>

@endsection

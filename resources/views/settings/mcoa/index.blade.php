@extends('layouts.base')

@section('title', 'Manage Donor')

<style>
    dl, ol, ul {
    margin-top: 0;
    margin-bottom: 0rem !important;
}
</style>

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <h1 class="flex-sm-fill h3 my-2">
                Manage Chart Of Accounts
            </h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">Chart Of Accounts</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="#">Manage Chart Of Accounts</a>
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
        <div class="col-lg-6">
            <div class="block block-rounded block-mode-loading-oneui">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Master Chart Of Accounts</h3>
                    <div class="block-options">
                       
                    </div>
                </div>
                <div class="block-content">
                    @foreach ($chart_of_accounts as $chart_of_account)
                        <li class="nav-main-item">
                            <a class="nav-main-link @if($chart_of_account->child_account->count() > 0)nav-main-link-submenu @endif"  @if($chart_of_account->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                <i class="nav-main-link-icon si si-puzzle"></i>
                                <span class="nav-main-link-name" onclick="function_new('{{$chart_of_account->id}}','{{$chart_of_account->account_name}}','{{$chart_of_account->payment_type_id}}','{{$chart_of_account->has_leaf}}')">[{{$chart_of_account->account_code}}] - {{$chart_of_account->account_name}} </span>
                            </a>
                            @foreach ($chart_of_account->child_account as $child_account )
                                <ul class="nav-main-submenu">
                                    <li class="nav-main-item">
                                        <a class="nav-main-link @if($child_account->child_account->count() > 0)nav-main-link-submenu @endif"  @if($child_account->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                            <span class="nav-main-link-name" onclick="function_new('{{$child_account->id}}','{{$child_account->account_name}}','{{$child_account->payment_type_id}}','{{$child_account->has_leaf}}')" >[{{$child_account->account_code}}] - {{$child_account->account_name}}</span>
                                        </a>
                                   
                                    @foreach ($child_account->child_account as $child_account_level_3 )
                                        <ul class="nav-main-submenu">
                                            <li class="nav-main-item">
                                                <a class="nav-main-link @if($child_account_level_3->child_account->count() > 0)nav-main-link-submenu @endif"  @if($child_account_level_3->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                    <span class="nav-main-link-name" onclick="function_new('{{$child_account_level_3->id}}','{{$child_account_level_3->account_name}}','{{$child_account_level_3->payment_type_id}}','{{$child_account_level_3->has_leaf}}')" >[{{$child_account_level_3->account_code}}] - {{$child_account_level_3->account_name}} </span>
                                                </a>
                                                @foreach ($child_account_level_3->child_account as $child_account_level_4 )
                                                <ul class="nav-main-submenu">
                                                    <li class="nav-main-item">
                                                        <a class="nav-main-link @if($child_account_level_4->child_account->count() > 0)nav-main-link-submenu @endif"  @if($child_account_level_4->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                            <span class="nav-main-link-name" onclick="function_new('{{$child_account_level_4->id}}','{{$child_account_level_4->account_name}}','{{$child_account_level_4->payment_type_id}}','{{$child_account_level_4->has_leaf}}')" >[{{$child_account_level_4->account_code}}] - {{$child_account_level_4->account_name}} </span>
                                                        </a>
                                                        @foreach ($child_account_level_4->child_account as $child_account_level_5 )
                                                            <ul class="nav-main-submenu">
                                                                <li class="nav-main-item">
                                                                    <a class="nav-main-link @if($child_account_level_5->child_account->count() > 0)nav-main-link-submenu @endif"  @if($child_account_level_5->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                                        <span class="nav-main-link-name" onclick="function_new('{{$child_account_level_5->id}}','{{$child_account_level_5->account_name}}','{{$child_account_level_5->payment_type_id}}','{{$child_account_level_5->has_leaf}}')" >[{{$child_account_level_5->account_code}}] - {{$child_account_level_5->account_name}} </span>
                                                                    </a>
                                                                    @foreach ($child_account_level_5->child_account as $child_account_level_6 )
                                                                    <ul class="nav-main-submenu">
                                                                        <li class="nav-main-item">
                                                                            <a class="nav-main-link @if($child_account_level_6->child_account->count() > 0)nav-main-link-submenu @endif"  @if($child_account_level_6->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                                                <span class="nav-main-link-name" onclick="function_new('{{$child_account_level_6->id}}','{{$child_account_level_6->account_name}}','{{$child_account_level_6->payment_type_id}}','{{$child_account_level_6->has_leaf}}')">[{{$child_account_level_6->account_code}}] - {{$child_account_level_6->account_name}}</span>
                                                                            </a>

                                                                            @foreach ($child_account_level_6->child_account as $child_account_level_7 )
                                                                            <ul class="nav-main-submenu">
                                                                                <li class="nav-main-item">
                                                                                    <a class="nav-main-link @if($child_account_level_7->child_account->count() > 0)nav-main-link-submenu @endif"  @if($child_account_level_7->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                                                        <span class="nav-main-link-name" onclick="function_new('{{$child_account_level_7->id}}','{{$child_account_level_7->account_name}}','{{$child_account_level_7->payment_type_id}}','{{$child_account_level_7->has_leaf}}')">[{{$child_account_level_7->account_code}}] - {{$child_account_level_7->account_name}}</span>
                                                                                    </a>
                                                                                </li>
                                                                            </ul>
                                                                        @endforeach

                                                                        </li>
                                                                    </ul>
                                                                @endforeach
                                                                </li>
                                                            </ul>
                                                        @endforeach
                                                    </li>
                                                </ul>
                                                @endforeach
                                            </li>
                                        </ul>
                                    @endforeach
                                </li>
                                </ul>
                            @endforeach
                            
                        </li>
                    @endforeach
                   
                </div>
                
            </div>
        </div>
        <div class="col-lg-6">
            <div class="row">
                <div class="col-lg-12">
                    <div class="block block-rounded block-mode-loading-oneui">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Update Chart Of Accounts</h3>
                            <div class="block-options">
                            
                            </div>
                        </div>
                        <div class="block-content" id="edit-account">
                        
                            <form action="" data-action="{{route("mastercoa.update", ':id')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                {{-- @method('put') --}}
                                <div class="form-group">
                                    <label for="Account Name">Account Name</label>
                                    <input type="text" class="form-control "  name="account_name" placeholder="Account Name">
                                </div>
                            
                                <div class="form-group">
                                    <label for="example-ltf-password2">Payment Type</label>
                                    <select name="payment_type_id" id="payment_type_id" class="form-control" required>
                                        <option value="1">Others</option>
                                        <option value="2">Cash</option>
                                        <option value="3">Bank</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Is Leaf</label>
                                    <div class="custom-control custom-switch mb-1">
                                        <input type="checkbox" class="custom-control-input" id="example-sw-custom11" name="has_leaf" >
                                        <label class="custom-control-label" for="example-sw-custom11"></label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-dark">Update</button>
                                    <a type="button" id="master_coa_delete" data-href="{{route("mastercoa.destroy", ':id')}}" class="btn btn-danger">Delete</a>
                                </div>
                            </form>
                           
                        </div>
                        
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="block block-rounded block-mode-loading-oneui">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Create Chart Of Accounts</h3>
                            <div class="block-options">
                                
                            </div>
                        </div>
                        <div class="block-content">
                          
                            <form action="{{ route('mastercoa.store') }}" method="POST" >
                                @csrf
                                <div class="form-group">
                                    <label for="Account Name">Account Name</label>
                                    <input type="text" class="form-control "  name="account_name" placeholder="Account Name">
                                </div>
                                <div class="form-group">
                                    <label for="example-ltf-password2">Parent Account</label>
                                    <select name="parent_coa_id" id="parent_coa_id" class="js-select2 form-control" required>
                                      <option value="">Select Parent</option>
                                        @foreach ($parent_heads as $parent_head )
                                             <option value="{{$parent_head->id}}">{{$parent_head->account_name}}</option>
                                        @endforeach
                                     
        
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="example-ltf-password2">Payment Type</label>
                                    <select name="payment_type_id" id="payment_type_id" class="form-control" required>
                                        <option value="1" {{ old('payment_type_id') == 1 ? 'selected' : '' }}>Others</option>
                                        <option value="2" {{ old('payment_type_id') == 2 ? 'selected' : '' }}>Cash</option>
                                        <option value="3" {{ old('payment_type_id') == 3 ? 'selected' : '' }}>Bank</option>
                                    </select>
                                </div>
        
                                <div class="form-group">
                                    <label>Is Leaf</label>
                                    <div class="custom-control custom-switch mb-1">
                                        <input type="checkbox" class="custom-control-input" id="example-sw-custom1" name="has_leaf" >
                                        <label class="custom-control-label" for="example-sw-custom1"></label>
                                    </div>
                                </div>
        
                                <div class="form-group">
                                    <button type="submit" class="btn btn-dark">Save</button>
                                </div>
                            </form>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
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
  
    function function_new(id,name,payment_type,has_leaf)
    {
        let actionUrl = $("#edit-account form").data("action")
            actionUrl = actionUrl.replace(':id', id)

        let deleteactionUrl = $("#master_coa_delete").data("href");
            deleteActionUrl = deleteactionUrl.replace(':id', id)
            $("#master_coa_delete").attr("href", deleteActionUrl)

            $("#edit-account form").attr("action", actionUrl)
            $('#edit-account input[name=account_name]').val(name)
            $('#edit-account select[name=payment_type_id]').val(payment_type)

            if(has_leaf == 1)
            {
                $('#example-sw-custom11').prop( "checked", true );
            }
            else 
            {
                $('#example-sw-custom11').prop( "checked", false );
            }
           
       
    }

</script>

@endsection

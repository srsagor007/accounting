@extends('layouts.base')

@section('title', 'Manage Report')

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <h1 class="flex-sm-fill h3 my-2">
                Manage Report
            </h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">Report</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="#"> Consolidated Report </a>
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
    <div class="col-md-12">
        <div class="panel" style="padding: 0px 0px !important;">
            <div class="panel-body">
                <form action="{{ route('report.consolidated_report_featch_report') }}"  id="filter_result" method="post">
                    @csrf
                    <div class="form-row">
                       
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="currency_type"> Select Report </label>
                                <select name="report_type" id="select_report_type" class="form-control" required>
                                    <option value=""> Select Report Type</option>
                                    <option value="1"> Trial Balance</option>
                                    <option value="2"> Income Statement</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="currency_type">Donor  </label>
                                <select name="donor_id" id="donor_id" class="form-control js-select2"  onchange="on_donor_change($(this).val())" required>
                                    <option value="0"> All Donor</option>
                                    @foreach ($donors as $donor)
                                        <option value="{{$donor->id}}" >{{$donor->donor_name}}</option>
                                    @endforeach
                                    
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="currency_type">Theme  </label>
                                <select name="them_id" id="them_id" class="form-control js-select2" required>
                                    <option value="0"> All Theme</option>
                                    @foreach ($themes as $theme)
                                    <option value="{{$theme->id}}" > {{$theme->theme_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="currency_type">Project * </label>
                                <select name="project_id" id="project_id" class="form-control js-select2" required>
                                    <option value="0"> All Project</option>
                                    
                                </select>
                            </div>
                        </div>
                       
                       
            
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="currency_type">Start date* </label>
                                <input type="text" name="start_date" id="voucher_from_date" class="form-control js-datepicker bg-white bg-white"
                               
                                autocomplete="off"
                                value=""
                                data-week-start="1"
                                data-autoclose="true"
                                data-today-highlight="true"
                                data-date-format="dd-mm-yyyy"
                                placeholder="dd-mm-yyyy" required  />
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="currency_type"> End date* </label>
                                <input type="text" name="end_date" id="voucher_from_date" class="form-control js-datepicker bg-white bg-white"
                               
                                autocomplete="off"
                                value=""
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
                                <button style="margin-top: 5px;" id="submit_button"
                                    class="btn btn-primary pull-right">show</button>
                            </div>
                        </div>
                    </div>
                </form>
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


<script type="text/javascript">
jQuery(function(){One.helpers(['flatpickr', 'datepicker','select2']);}); 
    $(document).ready(function() {

        

    })

    function on_donor_change(donor_id) {
		    action_url = '{{ route("getProjects") }}'+'/'+donor_id;
		    $.ajax({
		        url: action_url,
		        dataType: 'json',
		        success: function(res) {
                    
		            $("#project_id").empty();
		            // $("#user_id").select2("val", "Selct User");
		            $('#project_id').html(res);
		        }
		    });
		}

</script>

@endsection

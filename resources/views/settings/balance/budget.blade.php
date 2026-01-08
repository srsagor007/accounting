@extends('layouts.base')

@section('title', 'Project Budget')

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
                Project Budget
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


    <div class="row">
        <div class="col-lg-12">
            <div class="block block-rounded block-mode-loading-oneui">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Project Budget</h3>
                    <div class="block-options">
                       
                    </div>
                </div>
                <div class="block-content">
                    <form action="{{ route('transactions.project_budget_store') }}"  id="filter_result" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="currency_type">Start Date </label>
                                    <input type="text" name="start_date" id="start_date" class="form-control js-datepicker bg-white bg-white"
                                   
                                    autocomplete="off"
                                    value=""
                                    data-week-start="1"
                                    data-autoclose="true"
                                    data-today-highlight="true"
                                    data-date-format="dd-mm-yyyy"
                                    placeholder="dd-mm-yyyy" required  />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="currency_type">End Date </label>
                                    <input type="text" name="end_date" id="end_date" class="form-control js-datepicker bg-white bg-white"
                                   
                                    autocomplete="off"
                                    value=""
                                    data-week-start="1"
                                    data-autoclose="true"
                                    data-today-highlight="true"
                                    data-date-format="dd-mm-yyyy"
                                    placeholder="dd-mm-yyyy" required  />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="currency_type">Budget Year </label>
                                    <select name="budget_year" id="budget_year" class="form-control">
                                        <option value=""> Select Budget Year</option>
                                        <option value="1"> July - June</option>
                                        <option value="2"> January - December</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="currency_type">Project </label>
                                    <select name="project_id" id="project_id" class="form-control js-select2" onchange="get_chart_of_account()">
                                        <option value=""> Select Project</option>
                                        @foreach ($projects as $project)
                                            <option value="{{$project->id}}" >{{$project->project_code}} - {{$project->project_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                        </div>
                        <table class="table">
                            <thead>
                                <th>Parent</th>
                                <th>Account Code</th>
                                <th>Account Name</th>
                                <th>Debit Amount</th>
                                <th>Credit Amount</th>
                            </thead>
                            <tbody class="add_item">
                           
                            </tbody>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td>Total</td> 
                                    <td> <input type="text" class="form-control" name="debit_amount" id="debit_total" readonly></td>
                                    <td> <input type="text" class="form-control" name="credit_amount" id="credit_total" readonly></td>
                                </tr>
                            </tbody>
                        </table>
                        <button  style="margin-top: 30px;" class="btn btn-primary mb-1"> Save </button>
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

<script>

jQuery(function(){One.helpers(['flatpickr', 'datepicker','select2']);}); 
  
function get_chart_of_account() 
{
    var project_id = $('#project_id').val();
    
    if(project_id > 0)
    {
        action_url = '{{ route("transactions.chart_of_account") }}'+'/'+project_id;
		    $.ajax({
		        url: action_url,
		        dataType: 'json',
		        success: function(res) {
                    
                    var html = '';
                    var total_debit_amount = 0;
                    var total_credit_amount = 0;
                    var opening_date = '';
                    if(res.length > 0)
                    {
                        Object.keys(res).forEach(function(index,key) {
                        html += `<tr>
                        <td>${res[key]['master_coa']['parent_account'] ? res[key]['master_coa']['parent_account']['account_name']: ''}</td>
                        <td>${res[key]['master_coa']['account_code']}</td>
                        <td>${res[key]['master_coa']['account_name']}</td>
                        <input type="hidden" class="form-control" name="chart_of_accounts[]" value="${res[key]['id']}" >
                        <td> <input type="number" id="debit_amount_${key}" onkeyup="myFunction('${key}')" class="form-control debit_amount" name="single_debit_amount[]" value="0" > </td>
                        <td> <input type="number" id="credit_amount_${key}" onkeyup="credit_amount_myFunction('${key}')" class="form-control credit_amount" name="single_credit_amount[]" value="0" > </td>
                        </tr>`;
                        
                        });
                        $(".add_item").html(html);
                        $("#voucher_from_date").val(opening_date);
                    }
                   

		        }
		});
    }
}

function myFunction(getId)
{
  
    var debit_amount = parseFloat($("#debit_amount_"+getId).val());
    

    var input = document.getElementsByName('single_debit_amount[]');
           let  total_debit_amount = 0;
           for (var i = 0; i < input.length; i++) {
               var a = input[i];
               total_debit_amount = total_debit_amount + parseFloat(a.value);
           }
           $("#debit_total").val(total_debit_amount);
		  

   
}

function credit_amount_myFunction(getId)
{
    var credit_amount = parseFloat($("#credit_amount_"+getId).val());
    

    var input = document.getElementsByName('single_credit_amount[]');
           let  total_credit_amount = 0;
           for (var i = 0; i < input.length; i++) {
               var a = input[i];
               total_credit_amount = total_credit_amount + parseFloat(a.value);
           }
           $("#credit_total").val(total_credit_amount);
}



</script>

@endsection

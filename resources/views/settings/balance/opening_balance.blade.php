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
                Opening Balance
            </h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">Voucher</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="#">Opening Balance</a>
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
                    <h3 class="block-title">Opening Balance</h3>
                    <div class="block-options">
                       
                    </div>
                </div>
                <div class="block-content">
                    <form action="{{ route('transactions.opening_balance_store') }}"  id="filter_result" method="post">
                        @csrf
                        <div class="form-row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="currency_type">Balance Date <span>*</span> </label>
                                    <input type="text" name="opening_balance_date" id="voucher_from_date" class="form-control js-datepicker bg-white bg-white"
                                   
                                    autocomplete="off"
                                    value=""
                                    data-week-start="1"
                                    data-autoclose="true"
                                    data-today-highlight="true"
                                    data-date-format="dd-mm-yyyy"
                                    placeholder="dd-mm-yyyy" required />
                                </div>
                                <input type="hidden" name="is_update" id="is_update" value="0">
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="currency_type">Project </label>
                                    <select name="project_id" id="project_id" class="form-control js-select2">
                                        <option value=""> Select Project</option>
                                        @foreach ($projects as $project)
                                            <option value="{{$project->id}}" >{{$project->project_code}} - {{$project->project_name}}</option>
                                        @endforeach
                                        
                                    </select>
                                </div>
                            </div>
                            
                            
                            
                            <div class="col-md-2">
                                <div class="form-group">
                                    <button type="button" style="margin-top: 30px;" class="btn btn-primary mb-1 addeventmore" id="voucher_add"> Show </button>
                                </div>
                            </div>
                        </div>
                        <table class="table">
                            <thead>
                                <th>Parent</th>
                                <th>Account Code</th>
                                <th>Account Name</th>
                                <th>Debit</th>
                                <th>Credit</th>
                                <th>Balance</th>
                            </thead>
                            <tbody class="add_item">
                           
                            </tbody>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td>Total</td>
                                    <td id="debit_total"></td>
                                    <td id="credit_total"></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                        <button  style="margin-top: 30px;" class="btn btn-primary mb-1" id="saveBtn"> Save </button> <br>
                        <span id="errorMsg"> Error! There is a mismatch between the total debit and credit amount of the project </span>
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
$("#errorMsg").hide();
$(document).on("click", ".addeventmore", function() 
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
                    Object.keys(res).forEach(function(index,key) {
                     
                        html += `<tr>
                        <td>${res[key]['master_coa']['parent_account']['account_name']}</td>
                        <td>${res[key]['master_coa']['account_code']}</td>
                        <td>${res[key]['master_coa']['account_name']}</td>
                        <input type="hidden" class="form-control" name="coa_id[]" value="${res[key]['id']}" >
                        <td> <input type="number" id="debit_amount_${key}" onkeyup="myFunction('${key}','${res[key]['master_coa']['account_code']}')" class="form-control debit_amount" name="debit_amount[]" value="${res[key]['debit_amount'] ? res[key]['debit_amount'] : 0}" > </td>
                        <td> <input type="number" id="credit_amount_${key}" onkeyup="myFunction('${key}', '${res[key]['master_coa']['account_code']}')"  class="form-control credit_amount"  name="credit_amount[]" value="${res[key]['credit_amount'] ? res[key]['credit_amount'] : 0}" > </td>
                        <td> <input readonly type="number" id="opening_balance_${key}" class="form-control" name="opening_balance[]" value="${res[key]['opening_balance']}" > </td>
                        </tr>`;
                          total_debit_amount = total_debit_amount+res[key]['debit_amount'];
                          total_credit_amount = total_credit_amount+res[key]['credit_amount'];
                          opening_date = res[key]['opening_balance_date'];

                        });

                     $(".add_item").html(html);
                     $("#debit_total").html(total_debit_amount);
                     $("#credit_total").html(total_credit_amount);

                     
                    
                     
                     if(opening_date != '')
                     {
                        $('#voucher_from_date').prop('readonly', true);
                        $("#is_update").val(1);
                        $('#saveBtn').prop('disabled', true);
                        

                     }
                     else 
                     {
                        $('#voucher_from_date').prop('readonly', false);
                        $("#is_update").val(0);
                        $('#saveBtn').prop('disabled', false);
                     }

                     $("#voucher_from_date").val(opening_date);
                    

		        }
		});
    }
})

function myFunction(getId , account_code)
{
  
   var total = 0;
    let type = account_code.charAt(0);
    var debit_amount = parseFloat($("#debit_amount_"+getId).val());
    var credit_amount = parseFloat($("#credit_amount_"+getId).val());
    if(type == '1' || type == '4')
    {
        total = debit_amount - credit_amount;
    }
    else 
    {
        total = credit_amount - debit_amount; 
    }
    
    $("#opening_balance_" + getId).val(total);

    var input = document.getElementsByName('debit_amount[]');
           let  total_debit_amount = 0;
           for (var i = 0; i < input.length; i++) {
               var a = input[i];
               total_debit_amount = total_debit_amount + parseFloat(a.value);
           }
		   $("#debit_total").html(total_debit_amount);
    
    var input = document.getElementsByName('credit_amount[]');
           let  total_credit_amount = 0;
           for (var i = 0; i < input.length; i++) {
               var a = input[i];

               total_credit_amount = total_credit_amount + parseFloat(a.value);
           }
		   $("#credit_total").html(total_credit_amount);
           if( total_debit_amount != total_credit_amount)
            {
                $("#saveBtn").attr("disabled", true);
                $('#errorMsg').show();

            }
            else 
            {
                $("#saveBtn").attr("disabled", false);
                $("#errorMsg").hide();
            }
}



</script>

@endsection

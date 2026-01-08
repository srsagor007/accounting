@extends('layouts.base')

@section('title', 'Voucher')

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
                Edit Voucher
            </h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">Voucher</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="#">Edit {{$type}}</a>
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
                    <h3 class="block-title">Edit {{$type}}</h3>
                    <div class="block-options">
                       
                    </div>
                </div>
                <div class="block-content">
                    <form action="{{ route('transactions.voucher-update', ['voucher_id' => $voucher_info->id]) }}" onsubmit="return confirm('Do you want to Update this?');" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="currency_type">Project </label>
                                    <select name="project_id" id="project_id" class="form-control js-select2" onchange="project_id_change($(this).val())" disabled>
                                        <option value=""> Select Project</option>
                                        @foreach ($projects as $project)
                                            <option value="{{$project->id}}" @if($project->id == $voucher_info->project_id) selected @endif> {{$project->project_code}} - {{$project->project_name}}</option>
                                        @endforeach
                                        
                                    </select>
                                </div>
                            </div>
                            <input type="hidden" name="voucher_type_id" value="{{$voucher_info->voucher_type_id}}" id="edit_voucher_type" >
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="currency_type">Voucher Date </label>
                                    <input type="text" name="voucher_date" id="voucher_date" class="form-control js-datepicker bg-white bg-white"
                                   
                                    autocomplete="off"
                                    value="{{ $voucher_info->voucher_date ? $voucher_info->voucher_date->format('d-m-Y') : '' }}"
                                    data-week-start="1"
                                    data-autoclose="true"
                                    data-today-highlight="true"
                                    data-date-format="dd-mm-yyyy"
                                    placeholder="dd-mm-yyyy" required  />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="debit_account">Debit Account *  </label>
                                    <select name="select_debit_id" id="debit_id" class="form-control js-select2" onchange="change_debit_account($(this).val())" >
                                       <option value="">-Select-</option>
                                        @foreach ($debits as $debit )
                                        <option value="{{ $debit->id}}"> [{{ $debit->account_code}}] {{ $debit->account_name}} {{ $debit->account_type}}</option>
                                        @endforeach
                                       
                                    </select>
                                </div>
                            </div>
                           
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="currency_type">Voucher Amount </label>
                                    <input type="number" name="select_voucher_amount" id="voucher_amount" class="form-control bg-white bg-white"   />
                                </div>
                            </div>
                            @if($voucher_info->voucher_type_id == 1 || $voucher_info->voucher_type_id == 2)
                            <div class="col-md-3">
                                <div class="form-group">
                                    @if($voucher_info->voucher_type_id == 2)
                                    <label for="currency_type">Payment To </label>
                                    @elseif($voucher_info->voucher_type_id == 1)
                                    <label for="currency_type">Received From </label>
                                    @endif
                                    <input type="text" name="select_recived_from" id="recived_from" class="form-control bg-white bg-white"   />
                                    
                                </div>
                            </div>
                            @endif
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="currency_type">Credit Account *  </label>
                                    <select name="select_credit_id" id="credit_id" class="form-control js-select2" >
                                        <option value="">-Select-</option>
                                        @foreach ($credits as $credit )
                                        <option value="{{ $credit->id}}">{{ $credit->account_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 d-none" id="bank_info">
                                <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="currency_type">Cheque Type </label>
                                        <select name="select_cheque_type" id="select_cheque_type" class="form-control" >
                                            <option value="">Select Cheque Type</option>
                                            <option value="1">DD/TT/Pay Order</option>
                                            <option value="3">e-Fund Transfer</option>
                                            <option value="4">Cheque</option>
                                            <option value="5">Account Payee</option>
                                            <option value="2">Others</option>
                                        </select>
                                      
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="currency_type">Cheque No. </label>
                                        <input type="text" name="select_cheque_number" id="select_cheque_number" class="form-control bg-white bg-white"   />
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="currency_type"> Cheque Date </label>
                                        <input type="text" name="select_cheque_date" id="select_cheque_date" class="form-control js-datepicker bg-white bg-white"
                                        autocomplete="off"
                                        value="{{ old('select_cheque_date') }}"
                                        data-week-start="1"
                                        data-autoclose="true"
                                        data-today-highlight="true"
                                        data-date-format="dd-mm-yyyy"
                                        placeholder="dd-mm-yyyy"   />
                                    </div>
                                </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="select_narration"> Narration </label>
                                    <input type="text" name="select_narration" id="select_narration" class="form-control bg-white bg-white"   />
                                </div>
                            </div>
                           
                        </div>
                        <button type="button" class="btn btn-primary mb-1 addeventmore" id="voucher_add"> <i class="fa fa-plus" aria-hidden="true"></i> Add </button>
                    
                    <br>
                   <table class="table" >
                    <thead>
                        <tr>
                        @if($voucher_info->voucher_type_id != 1)  
                        <th>Debit Account</th>
                        @endif
                        @if($voucher_info->voucher_type_id != 2) 
                        <th>Credit Account</th>
                        @endif
                        @if($voucher_info->voucher_type_id != 1)  
                        <th>Amount</th>
                        @endif
                       
                       
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody class="add_item">
                        @foreach ( $voucher_info->voucher_detail as $key=> $voucher_detail  )
                        <tr class="delete_whole_extra_item_add" id="delete_whole_extra_item_add">
                            @if($voucher_info->voucher_type_id != 1)  
                            <td>[{{$voucher_detail->debit_chart_of_account->account_code}}] {{$voucher_detail->debit_chart_of_account->account_name}} {{$voucher_detail->debit_chart_of_account->account_type}}</td>
                            @endif 
                            @if($voucher_info->voucher_type_id != 2)  
                            <td>[{{$voucher_detail->credit_chart_of_account->account_code}}] {{$voucher_detail->credit_chart_of_account->account_name}} {{$voucher_detail->debit_chart_of_account->account_type}}</td>
                            @endif
                            @if($voucher_info->voucher_type_id != 1)  
                            <td>{{$voucher_detail->debit_amount}}</td>
                            @endif 
                           
                           
                            <input type ="hidden" name="debit_id[]" value="{{$voucher_detail->debit_chart_of_accounts_id}}" id="debit_id_{{$key}}">
                            <input type ="hidden" name="credit_id[]" value="{{$voucher_detail->credit_chart_of_accounts_id}}" id="credit_id_{{$key}}">
                            <input type ="hidden" name="recived_from[]" value="{{$voucher_detail->particulars}}" id="recived_from_{{$key}}">
                            <input type ="hidden" name="voucher_amount[]" value="{{$voucher_detail->credit_amount}}" id="voucher_amount_{{$key}}">
                            <input type ="hidden" name="cheque_type[]" value="{{$voucher_detail->cheque_type}}" id="select_cheque_type_{{$key}}">
                            <input type ="hidden" name="cheque_number[]" value="{{$voucher_detail->cheque_number}}" id="select_cheque_number_{{$key}}">
                            <input type ="hidden" name="cheque_date[]" value="{{$voucher_detail->cheque_date}}" id="select_cheque_date_{{$key}}">
                            <input type ="hidden" name="narration[]" value="{{$voucher_detail->particulars}}" id="select_narration_{{$key}}">
                            <td><i class="fa fa-trash removeeventmore text-danger" onclick="remove({{$voucher_detail->credit_chart_of_accounts_id}})"></i></td>
                        </tr>
                        @endforeach
                   
                    </tbody>
                   </table>
                   <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="currency_type">Total </label>
                            <input type="text" value="{{$voucher_info->voucher_amount}}" name="total_amount" id="total_amount" class="form-control bg-white bg-white"  readonly />
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="currency_type">Global Narration * </label>
                            <input type="text" value="{{$voucher_info->particulars}}" name="global_narration" id="global_narration" class="form-control bg-white bg-white"   />
                        </div>
                    </div>

                   </div>
                    <button type="submit" class="btn btn-success submit_form">Submit</button>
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
  
   

function project_id_change(project_id)
{
   
    if(project_id > 0)
    {
        action_url = '{{ route("project.getMcoaDebit") }}'+'/'+project_id;
		    $.ajax({
		        url: action_url,
		        dataType: 'json',
		        success: function(res) {
                    $("#credit_id").empty();
		            $('#credit_id').html(res);
		        }
		});

        action_url = '{{ route("project.getMcoaCredit") }}'+'/'+project_id;
		    $.ajax({
		        url: action_url,
		        dataType: 'json',
		        success: function(res) {
                    $("#debit_id").empty();
		            $('#debit_id').html(res);
		        }
		});
    }
    
}
let counter = 1;
$(document).on("click", ".addeventmore", function() 
{
			
			var credit_id = $("select#credit_id option").filter(":selected").text();
			var debit_id = $("select#debit_id option").filter(":selected").text();

            var credit_id_number = $("select#credit_id option").filter(":selected").val();
			var debit_id_number = $("select#debit_id option").filter(":selected").val();
          
            var select_cheque_type = $("select#select_cheque_type option").filter(":selected").val();
            var select_cheque_number = $("#select_cheque_number").val();
            var select_cheque_date = $("#select_cheque_date").val();

			var recived_from = $("#recived_from").val();
			var voucher_amount = $("#voucher_amount").val();

            var select_narration = $("#select_narration").val();

            var voucher_type = $("#edit_voucher_type").val();
		

			var html = '';
            if(voucher_type == 1)
            {
                html += `<tr class="delete_whole_extra_item_add" id="delete_whole_extra_item_add">
                        <input type ="hidden" name="debit_id[]" value="${debit_id_number}" id="debit_id_${counter}">
                        <input type ="hidden" name="credit_id[]" value="${credit_id_number}" id="credit_id_${counter}">
						<input type ="hidden" name="recived_from[]" value="${recived_from}" id="recived_from_${counter}">
                        <input type ="hidden" name="voucher_amount[]" value="${voucher_amount}" id="voucher_amount_${counter}">
                        <input type ="hidden" name="cheque_type[]" value="${select_cheque_type}" id="select_cheque_type_${counter}">
						<input type ="hidden" name="cheque_number[]" value="${select_cheque_number}" id="select_cheque_number_${counter}">
                        <input type ="hidden" name="cheque_date[]" value="${select_cheque_date}" id="select_cheque_date_${counter}">
                        <input type ="hidden" name="narration[]" value="${select_narration}" id="select_narration_${counter}">

                        <td>${credit_id}</td>
                        <td>${voucher_amount}</td>
                        <td><i class="fa fa-trash removeeventmore text-danger" onclick="remove(${credit_id})"></i></td>
                    </tr>`;
            }
            else if (voucher_type == 2)
            {
                html += `<tr class="delete_whole_extra_item_add" id="delete_whole_extra_item_add">
                        <input type ="hidden" name="debit_id[]" value="${debit_id_number}" id="debit_id_${counter}">
                        <input type ="hidden" name="credit_id[]" value="${credit_id_number}" id="credit_id_${counter}">
						<input type ="hidden" name="recived_from[]" value="${recived_from}" id="recived_from_${counter}">
                        <input type ="hidden" name="voucher_amount[]" value="${voucher_amount}" id="voucher_amount_${counter}">
                        <input type ="hidden" name="cheque_type[]" value="${select_cheque_type}" id="select_cheque_type_${counter}">
						<input type ="hidden" name="cheque_number[]" value="${select_cheque_number}" id="select_cheque_number_${counter}">
                        <input type ="hidden" name="cheque_date[]" value="${select_cheque_date}" id="select_cheque_date_${counter}">
                        <input type ="hidden" name="narration[]" value="${select_narration}" id="select_narration_${counter}">

                        <td>${debit_id}</td>
                        <td>${voucher_amount}</td>
                        <td><i class="fa fa-trash removeeventmore text-danger" onclick="remove(${credit_id})"></i></td>
                    </tr>`;
            }
            else if (voucher_type == 3)
            {
                html += `<tr class="delete_whole_extra_item_add" id="delete_whole_extra_item_add">
                        <input type ="hidden" name="debit_id[]" value="${debit_id_number}" id="debit_id_${counter}">
                        <input type ="hidden" name="credit_id[]" value="${credit_id_number}" id="credit_id_${counter}">
                        <input type ="hidden" name="voucher_amount[]" value="${voucher_amount}" id="voucher_amount_${counter}">
                        <input type ="hidden" name="cheque_type[]" value="${select_cheque_type}" id="select_cheque_type_${counter}">
						<input type ="hidden" name="cheque_number[]" value="${select_cheque_number}" id="select_cheque_number_${counter}">
                        <input type ="hidden" name="cheque_date[]" value="${select_cheque_date}" id="select_cheque_date_${counter}">
                        <input type ="hidden" name="narration[]" value="${select_narration}" id="select_narration_${counter}">
                        <td>${credit_id}</td>
                        <td>${debit_id}</td>
                        <td>${voucher_amount}</td>
                        
                        <td><i class="fa fa-trash removeeventmore text-danger" onclick="remove(${credit_id})"></i></td>
                    </tr>`;

            }
            else if (voucher_type == 4)
            {
                html += `<tr class="delete_whole_extra_item_add" id="delete_whole_extra_item_add">
                        <input type ="hidden" name="debit_id[]" value="${debit_id_number}" id="debit_id_${counter}">
                        <input type ="hidden" name="credit_id[]" value="${credit_id_number}" id="credit_id_${counter}">
						<input type ="hidden" name="recived_from[]" value="${recived_from}" id="recived_from_${counter}">
                        <input type ="hidden" name="voucher_amount[]" value="${voucher_amount}" id="voucher_amount_${counter}">
                        <input type ="hidden" name="cheque_type[]" value="${select_cheque_type}" id="select_cheque_type_${counter}">
						<input type ="hidden" name="cheque_number[]" value="${select_cheque_number}" id="select_cheque_number_${counter}">
                        <input type ="hidden" name="cheque_date[]" value="${select_cheque_date}" id="select_cheque_date_${counter}">
                        <input type ="hidden" name="narration[]" value="${select_narration}" id="select_narration_${counter}">

                        <td>${credit_id}</td>
                        <td>${debit_id}</td>
                        <td>${voucher_amount}</td>
                        <td><i class="fa fa-trash removeeventmore text-danger" onclick="remove(${credit_id})"></i></td>
                    </tr>`;
            }

			

			

			if (credit_id != '-Select-' && debit_id != '-Select-' && voucher_amount != '' && select_narration != ''  ) {
			
				$(".add_item").append(html);
                getTotalPrice()

                $("#bank_info").addClass("d-none");
                $("#credit_id").val('');
			    $("#debit_id").val('');
			    $("#recived_from").val('');
			    $("#voucher_amount").val('');
                $("#select_cheque_type").val('');
			    $("#select_cheque_number").val('');
                $("#select_cheque_date").val('');
                $("#select_narration").val('');
			   
			} 
             else {
				alert('Please Filled All Required Field');
			}

			counter++;

});

$(document).on("click", ".removeeventmore", function(event) 
{
			var credit_id = $("select#credit_id option").filter(":selected").val();

			// console.log(credit_id);
			// assistive_devices_id_list.pop(credit_id);


			var whole_extra_item_add = $("#whole_extra_item_add").html();
			// console.log($(this).closest(".delete_whole_extra_item_add"));
			$(this).closest(".delete_whole_extra_item_add").remove();
			counter -= 1;
            getTotalPrice()
});

function getTotalPrice() 
{

           var input = document.getElementsByName('voucher_amount[]');
           let  total = 0;
           for (var i = 0; i < input.length; i++) {
               var a = input[i];
                total = total + parseFloat(a.value);
           }
		   $("#total_amount").val(total);

}

function change_debit_account(debit_id)
{
   
    if(debit_id > 0)
    {
        action_url = '{{ route("project.getMocaDetail") }}'+'/'+debit_id;
		    $.ajax({
		        url: action_url,
		        dataType: 'json',
		        success: function(res) {
                    if(res == 1)
                    {
                        $("#bank_info").removeClass("d-none");
                    }
                    else 
                    {
                        $("#bank_info").addClass("d-none");
                    }
		        }
		});

    }
    
}

</script>

@endsection

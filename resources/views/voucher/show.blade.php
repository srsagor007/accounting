@extends('layouts.base')

@section('title', 'Manage Voucher')

<style>
    table {
    width: 100%;
    table-layout: fixed;
  }
</style>
@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <h1 class="flex-sm-fill h3 my-2">
                Manage Voucher
            </h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">Voucher</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="#">Manage Voucher</a>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</div>
@endsection

@section('content')
<x-alert />

<div class="content content-boxed">
    <!-- Invoice -->
    <div class="block block-rounded">
        <div class="block-header">
            <h3 class="block-title"></h3>
            <div class="block-options">
                <!-- Print Page functionality is initialized in Helpers.print() -->
                <a type="button" target="_blank" href="{{route('voucher.voucher_download', $voucher_info->id)}}" class="btn-block-option" >
                    <i class="si si-printer mr-1"></i> Print
                </a>
            </div>
        </div>
        <div class="block-content">
          
            <div class="">
                <div class="row">
                    {{-- <div class="col-1">
                    </div> --}}
                    <div class="col-12" style="text-align: center;">
                        <img src="data:image/png;base64,<?php echo base64_encode(file_get_contents(base_path('public/storage/'.$company_info->company_logo))); ?>"  style="height: 60px; width: 110px;">  <br>
                        <span class="h4" style=" font-size: 16px !important;">{{$company_info->company_name}}</span><br>
                        <span style=" font-size: 12px !important;">{{$company_info->company_address}}</span><br>
                        {{-- <span style=" font-size: 12px !important;">{{$company_info->company_address_two}}</span><br>
                        <span style=" font-size: 12px !important;">{{$company_info->company_address_three}}</span><br> --}}
                        <span style=" font-size: 12px !important;">{{$company_info->contact_number}} @if($company_info->email) , {{$company_info->email}} @endif</span><br>
                        <span style=" font-size: 12px !important;"> <b>{{$type}}</b></span>
                    </div>
                </div>
                <p class=" text-muted text-center py-3 my-3 border-top">
                   
                </p>
                <!-- Invoice Info -->
                <div class="row mb-4">
                    <!-- Company Info -->
                    <div class="col-6">
                        <span style="font-weight: bold; display: inline;">Project:</span> 
                        <span style="display: inline;">{{$voucher_info->project->project_name}}</span> 
                        <br>
                        <span style="font-weight: bold; display: inline;">Project Area:</span> 
                        <span style="display: inline;">{{$voucher_info->project->project_area}}</span>
                    </div>
                    <!-- END Company Info -->

                    <!-- Client Info -->
                    <div class="col-6 text-right ">
                        <span style="font-weight: bold;">Creation Date:</span> <span> {{ $voucher_info->voucher_date ? $voucher_info->voucher_date->format('d-m-Y') : ''}}</span> <br>
                        @if($voucher_info->voucher_approval_date)  <span style="font-weight: bold;">Posting Date:</span> <span> {{ $voucher_info->voucher_approval_date ? $voucher_info->voucher_approval_date->format('d-m-Y') : ''}}</span> <br> @endif
                        <span style="font-weight: bold;">Voucher No:</span> <span> {{ $voucher_info->voucher_no }}</span>
                    </div>
                    <!-- END Client Info -->
                </div>
                <!-- END Invoice Info -->
               
                <!-- Table -->
                <div class="table-responsive push">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                            
                                <th>A/C Code</th>
                                <th>Accounts Name</th>
                                <th>Cheque Info</th>
                                <th>Debit</th>
                                <th>Credit</th>
                                @if($voucher_info->voucher_type_id == 1 || $voucher_info->voucher_type_id == 2)
                                 <th style="text-align: center">Received From/Paid To</th>
                                 @endif
                                <th>Particulars</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $total_debit_amount = 0; $total_credit_amount = 0; ?>
                             <?php
                                $total_debits = []; // Associative array to store total debits for each account_code
                             ?>

                                @foreach ($voucher_info->voucher_detail as $voucher_detail)
                                    <?php
                                    $account_code = $voucher_detail->debit_chart_of_account->account_code;
                                    $debit_amount = $voucher_detail->debit_amount;
                                    
                                    // Initialize the total for this account_code if it doesn't exist
                                    if (!isset($total_debits[$account_code])) {
                                        $total_debits[$account_code] = 0;
                                    }
                                    
                                    // Add the current debit amount to the total for this account_code
                                    $total_debits[$account_code] += $debit_amount;
                                    ?>
                                @endforeach

                                <?php
                                $displayed_accounts = []; // Array to keep track of displayed account codes
                                ?>

                                @foreach ($voucher_info->voucher_detail as $voucher_detail)
                                    <?php
                                    $account_code = $voucher_detail->debit_chart_of_account->account_code;
                                    $account_name = $voucher_detail->debit_chart_of_account->account_name;
                                    if (!in_array($account_code, $displayed_accounts)) {
                                        $displayed_accounts[] = $account_code;
                                    ?>
                                    <tr>
                                        <td>{{$account_code}}</td>
                                        <td>{{$account_name}}</td>
                                        <td></td>
                                        <td>{{number_format($total_debits[$account_code])}}</td>
                                        <?php $total_debit_amount = $total_debit_amount+$total_debits[$account_code]  ?>
                                        <td>0</td>
                                        @if($voucher_info->voucher_type_id == 1 || $voucher_info->voucher_type_id == 2)
                                            @if($voucher_info->voucher_type_id == 2)
                                                <td>{{$voucher_detail->recived_from}}</td>
                                            @else
                                                 <td></td>
                                            @endif
                                        @endif
                                        <td></td>
                                    </tr>
                                    <?php } ?>
                                @endforeach
                            

                                <?php
                                    $total_credit = []; // Associative array to store total debits for each account_code
                                ?>

                                    @foreach ($voucher_info->voucher_detail as $voucher_detail)
                                        <?php
                                        $account_code = $voucher_detail->credit_chart_of_account->account_code;
                                        $credit_amount = $voucher_detail->credit_amount;
                                        
                                        // Initialize the total for this account_code if it doesn't exist
                                        if (!isset($total_credit[$account_code])) {
                                            $total_credit[$account_code] = 0;
                                        }
                                        
                                        // Add the current debit amount to the total for this account_code
                                        $total_credit[$account_code] += $credit_amount;
                                        ?>
                                    @endforeach

                                    <?php
                                    $displayed_accounts = []; // Array to keep track of displayed account codes
                                    ?>

                                    @foreach ($voucher_info->voucher_detail as $voucher_detail)
                                        <?php
                                        $account_code = $voucher_detail->credit_chart_of_account->account_code;
                                        $account_name = $voucher_detail->credit_chart_of_account->account_name;
                                        if (!in_array($account_code, $displayed_accounts)) {
                                            $displayed_accounts[] = $account_code;
                                        ?>
                                        <tr>
                                            <td>{{$account_code}}</td>
                                            <td>{{$account_name}}</td>
                                            <td></td>
                                            <td>0</td>
                                            <td>{{number_format($total_credit[$account_code])}}</td>
                                            <?php $total_credit_amount = $total_credit_amount+$total_credit[$account_code]  ?>
                                            @if($voucher_info->voucher_type_id == 1 || $voucher_info->voucher_type_id == 2)
                                                @if($voucher_info->voucher_type_id == 1)
                                                    <td>{{$voucher_detail->recived_from}}</td>
                                                @else
                                                    <td></td>
                                            @endif
                                        @endif
                                            <td></td>
                                        </tr>
                                        <?php } ?>
                                    @endforeach
                           
                                 <tr>
                                    <td colspan="3">Total</td>
                                    <td>{{number_format($total_debit_amount)}}</td>
                                    <td>{{number_format($total_credit_amount)}}</td>
                                    <td></td>
                                    @if($voucher_info->voucher_type_id == 1 || $voucher_info->voucher_type_id == 2)
                                    <td></td>
                                    @endif
                                 </tr>
                            <tr>
                                @if($voucher_info->voucher_type_id == 1 || $voucher_info->voucher_type_id == 2)
                                <td colspan="7"> Amount (In Word) : {!!number_to_word($voucher_info->voucher_amount)!!} Taka Only </td>
                                @else
                                <td colspan="6"> Amount (In Word) : {!!number_to_word($voucher_info->voucher_amount)!!} Taka Only </td>
                                @endif
                            </tr>
                        </tbody>
                    </table>
                    {{-- <a href="{{ url('storage/'.$voucher_info->supporting_file) }}"> Attachments </a> --}}
                </div>
                <!-- END Table -->

                <!-- Footer -->
             
                <div class="row ">
                    <div class="col-4">

                        <span>Prepared By -
                             {{-- {{$voucher_info->upload_by ? $voucher_info->upload_by->name : ''}} --}}
                            </span>
                    </div>
                    <div class="col-4">
                        <span>Checked By -
                             {{-- {{$voucher_info->approve_by ? $voucher_info->approve_by->name : ''}}  --}}
                            </span>
                    </div>
                    <div class="col-4">
                        <span>Approved By -
                             {{-- {{$voucher_info->approve_by ? $voucher_info->approve_by->name : ''}}  --}}
                            </span>
                    </div>
                </div>
                <!-- END Footer -->
            </div>
        </div>
    </div>
    <!-- END Invoice -->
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

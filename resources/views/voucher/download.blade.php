<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Voucher </title>
    {{-- <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Rochester"> --}}
    {{-- <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins"> --}}

    <style>
        /* @font-face {
            font-family: 'Rochester';
            font-style: normal;

            src: url(https://fonts.gstatic.com/s/rochester/v18/6ae-4KCqVa4Zy6Fif-UC2FHX.woff2) format('woff2');
        } */

        /* devanagari */
        /* @font-face {
            font-family: 'Poppins';
            font-style: normal;
            src:  url('/trainings/fonts/Poppins/Poppins-BlackItalic.ttf') format('truetype');
        } */

        body {
            font-family: 'Arial', sans-serif;
            padding-left: 0px;
            padding-right: 0px;
        }

        footer {
                position: fixed;
                bottom: 10px;
                left: 0px;
                right: 0px;
                height: 50px;
                font-size: 9pt !important;
                text-align: center;
                line-height: 35px;
            }

        body{
            /* background-image:url('http://sajida-fieldforce.appinionbd.com/trainings/sajida.png'); */
            background-attachment:fixed;
            background-repeat: no-repeat;
            background-size: cover;
            background-size: 100% 100%;
        }

        .name{
            padding-top:385px;
            padding-left: 35px;
            float: right;
        }
        

        table {
          font-family: arial, sans-serif;
          border-collapse: collapse;
          width: 100%;
          table-layout: fixed;
        }

        td, th {
          border: 1px solid black;
          text-align: left;
          padding: 2px;
        }

        header{
        position: fixed;
        left: 0px;
        right: 0px;
        height: 0px;

      }
        </style>
</head>
<body>
    <div class="block-content">

        <div class="p-sm-4 p-xl-7" >
            <header>
                <div class="row" style="width: 100%">
                    <div class="col-1" style="width: 10% ;float: left;">
                        <img src="data:image/png;base64,<?php echo base64_encode(file_get_contents(base_path('public/storage/'.$company_info->company_logo))); ?>"  style="height: 60px; width: 110px;">
                    </div>
                    <div class="col-11" style="width: 90% ;text-align: center; float: right;">

                        <span class="h4" style=" font-size: 12pt !important; font-weight: bold;">{{$company_info->company_name}}</span><br>
                        <span style=" font-size: 9pt !important; font-weight: bold;">{{$company_info->company_address}}</span><br> <br>
                        <span style=" font-size: 12pt !important; font-weight: bold; ">{{$type}}</span> <br>
                    </div>

                </div>
            </header>
            <br>
            <br>
            <br>
            <br>

            <hr>

            <!-- Invoice Info -->
            <div class="row" style="width: 100% ; margin-top: 15px; font-size: 9pt !important; ">
                <!-- Company Info -->
                <div class="col-6 font-size-sm" style="width: 50% ; float: left; text-align: left;">
                    <span style="font-weight: bold; font-size: 9pt !important;">Project:</span> <span style="font-weight: bold;"> {{$voucher_info->project->project_name}}</span> <br>
                    <span style="font-weight: bold; font-size: 9pt !important;">Project Area:</span> <span style="font-weight: bold;"> {{$voucher_info->project->project_area}}</span>

                </div>
                <!-- END Company Info -->

                <!-- Client Info -->
                <div class="col-6 text-right font-size-sm" style="width: 50% ; float: right; text-align: right; font-size: 9pt !important;">
                    
                    @if($voucher_info->voucher_approval_date)  <span style="font-weight: bold;">Posting Date:</span> <span style="font-weight: bold;"> {{ $voucher_info->voucher_approval_date ? $voucher_info->voucher_approval_date->format('d-m-Y') : ''}}</span> <br> 
                    @else
                    <span style="font-weight: bold;">Creation Date:</span> <span style="font-weight: bold;"> {{ $voucher_info->voucher_date ? $voucher_info->voucher_date->format('d-m-Y') : ''}}</span> <br>
                    @endif
                    <span style="font-weight: bold;">Voucher No.:</span> <span style="font-weight: bold;"> {{ $voucher_info->voucher_no }}</span>
                </div>
                <!-- END Client Info -->
            </div>
            <!-- END Invoice Info -->

            <!-- Table -->
            <br>
            <div class="table-responsive push" style="margin-top: 40px; font-size: 9pt !important;">
                <table class="table table-bordered" style="font-size: 9pt;">
                    <thead>
                        <tr style="text-align: center">

                            <th style="text-align: center">A/C Code</th>
                            <th style="text-align: center">Accounts Name</th>
                            {{-- <th>Cheque Info</th> --}}
                            <th style="text-align: center">Debit</th>
                            <th style="text-align: center">Credit</th>
                            @if($voucher_info->voucher_type_id == 1 || $voucher_info->voucher_type_id == 2)
                                 <th style="text-align: center">Received From/Paid To</th>
                            @endif
                           
                            <th style="text-align: center">Particulars</th>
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
                                    {{-- <td></td> --}}
                                    <td style="text-align: right">{{number_format($total_debits[$account_code])}}</td>
                                    <?php $total_debit_amount = $total_debit_amount+$total_debits[$account_code]  ?>
                                    <td style="text-align: right">0</td>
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
                                        {{-- <td></td> --}}
                                        <td style="text-align: right">0</td>
                                        <td style="text-align: right">{{number_format($total_credit[$account_code])}}</td>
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
                                <td colspan="2" style="font-weight: bold;">Total</td>
                                <td style="font-weight: bold;text-align: right;">{{number_format($total_debit_amount)}}</td>
                                <td style="font-weight: bold;text-align: right;">{{number_format($total_credit_amount)}}</td>
                                <td></td>
                                @if($voucher_info->voucher_type_id == 1 || $voucher_info->voucher_type_id == 2)
                                <td></td>
                                @endif
                             </tr>
                        <tr>
                            <td style="font-weight: bold;"> Amount (In Word) :</td>
                            @if($voucher_info->voucher_type_id == 1 || $voucher_info->voucher_type_id == 2)
                            <td colspan="5" style="font-weight: bold;"> {!! strtoupper(number_to_word($voucher_info->voucher_amount) )!!} <?php echo strtoupper( 'Taka Only') ?> </td>
                            @else
                            <td colspan="4" style="font-weight: bold;"> {!! strtoupper(number_to_word($voucher_info->voucher_amount) )!!} <?php echo strtoupper( 'Taka Only') ?> </td>
                            @endif
                        </tr>
                    </tbody>
                </table>
                <br>
                <span  style="font-weight: bold;mt-5">General Particulars: {{$voucher_info->particulars}}</span>
            </div>
            <!-- END Table -->

            <!-- Footer -->
         <footer>
            <div class="row" style="width: 100%;">
                <div class="col-4" style="width: 33%; float: left;">
                    <span style="font-weight: bold;font-size: 9pt !important;">Prepared By -</span>
                </div>
                <div class="col-4" style="width: 33%; float: left;">
                    <span style="font-weight: bold;font-size: 9pt !important;">Checked By -</span>
                </div>
                <div class="col-4" style="width: 33%; float: right;">
                    <span style="font-weight: bold;font-size: 9pt !important;">Approved By -</span>
                </div>
            </div>
            <br>
            <div class="row" style="border-left: 1px solid black; border-top: 1px solid black;
                border-right: 1px solid black; padding: 5px; margin-top: 40px; margin-bottom: 0px; width: 100%;">
                    <div class="col-4" style="width: 33%; float: left; text-align: left; margin-top:-22px;">
                        <span style="font-size: 8pt; line-height: 0.2; text-align: start;">User: {{$user_name}}</span>
                    </div>
                    <div class="col-4" style="width: 33%; float: left;margin-top:-22px;">
                        <span style="font-size: 8pt; line-height: 0.2;">Printing Date & Time: {{ date('Y-m-d H:i:s') }}</span>
                    </div>
                    <div class="col-4" style="width: 33%; float: right; text-align: right;margin-top:-22px;">
                        <span style="font-size: 8pt; line-height: 0.2; text-align: end;">Page: 1 of 1</span>
                    </div>
                </div>

         </footer>

            <!-- END Footer -->
        </div>
    </div>
</body>
</html>
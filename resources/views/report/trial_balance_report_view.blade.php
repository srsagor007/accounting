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
        @font-face {
            font-family: 'Rochester';
            font-style: normal;
         
            src: url(https://fonts.gstatic.com/s/rochester/v18/6ae-4KCqVa4Zy6Fif-UC2FHX.woff2) format('woff2');
        }

        /* devanagari */
        /* @font-face {
            font-family: 'Poppins';
            font-style: normal;
            src:  url('/trainings/fonts/Poppins/Poppins-BlackItalic.ttf') format('truetype');
        } */

        @page{
                margin-top: 150px;
                margin-bottom: 90px;
            }

        header{
        position: fixed;
        left: 0px;
        right: 0px;
        height: 0px;
        top: -120px;
       
      }

        footer {

                position: fixed; 
                bottom: -90px; 
                left: 0px; 
                right: 0px;
                height: 50px; 
                font-size: 13px !important;
                /* text-align: center; */
                
            }

        body{
            /* background-image:url('http://sajida-fieldforce.appinionbd.com/trainings/sajida.png'); */
            font-family: 'Arial', sans-serif;
            background-attachment:fixed;
            background-repeat: no-repeat;
            background-size: cover;
            background-size: 100% 100%;
        }

        .name{
            padding-top:385px;
            padding-left: 70px;
            float: right;
        }

       
        table {
          font-family: arial, sans-serif;
          border-collapse: collapse;
          width: 100%;
        }
        
        /* td, th {
          border: 1px solid #dddddd;
          text-align: left;
          padding: 8px;
        }
        
        tr:nth-child(even) {
          background-color: #dddddd;
        } */
       
         table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
        }
        tr{
            height: 25px;
        } 
    </style>
</head>
<body>
    {{-- <div class="block-content"> --}}
        <header>
            <div class="row" style="width: 100%">
               <div class="col-1" style="width: 10% ;float: left;">
               <img src="data:image/png;base64,<?php echo base64_encode(file_get_contents(base_path('public/storage/'.$company_info->company_logo))); ?>"  style="height: 60px; width: 110px;">
               </div>
               <div class="col-11" style="width: 90% ;text-align: center; float: right;">
                
                   <span class="h4" style=" font-size: 17px !important;">{{$company_info->company_name}}</span><br>
                   <span style=" font-size: 13px !important;">{{$company_info->company_address}}</span><br>
                   <span style=" font-size: 13px !important;">Trial Balance @if($report_type == 2)  ( Consolidated )  @endif</span> <br>
                   <span style=" font-size: 13px !important;">From {{$start_date}} to {{$end_date}}</span>
               </div>
               
            </div>
            <br>
            <br>
            <br>
            <br>
            <hr>
        </header>
        {{-- <footer>
            <div class="row " style="width: 100%">
                <div class="col-4"  style="width: 33% ; float: left;">
                    <span>Prepared By - </span>
                </div>
                <div class="col-4"  style="width: 33% ; float: left;">
                    <span>Checked By - </span>
                </div>
                <div class="col-4"  style="width: 33% ; float: right;">
                    <span>Approved By - </span>
                </div>
            </div>
        </footer> --}}
        <main>
        <div class="p-sm-4 p-xl-7" style=" font-size: 13px !important;" >
           
            <!-- Invoice Info -->
            <div class="row" style="width: 100% ; margin-top: -30px; ">
                <!-- Company Info -->
                @if($report_type == 1)
                <div class="col-12 font-size-sm" style="width: 100% ; float: left; text-align: left;">
                    <span style="font-weight: bold;">Project:</span> <span> {{$project->project_name}}</span> <br>
                    <span style="font-weight: bold;">Project Area:</span> <span> {{$project->project_area}}</span>
                  
                </div>
                @else
                <div class="col-12 font-size-sm" style="width: 100% ; float: left; text-align: left;">
                    <span style="font-weight: bold;">Donor:</span> <span> {{$donor_name}}</span> <br>
                    <span style="font-weight: bold;">Theme:</span> <span> {{$theme_name}}</span> <br>
                    <span style="font-weight: bold;">Project:</span> <span> {{$project_name}}</span>
                  
                </div>
                @endif
                <!-- END Company Info -->

            </div>
            <!-- END Invoice Info -->
           
            <!-- Table -->
            <div class="table-responsive push" style="margin-top: 60px;">
                <table style="font-size: 10px;">
                   
                        <tr>
                        
                            <th rowspan="2">A/C Code</th>
                            <th rowspan="2">Accounts Name</th>
                            <th rowspan="2">Opening Balance</th>
                            <th colspan="2">Transactions</th>
                            <th rowspan="2">Closing Balance</th>
                        </tr>
                        <tr>
                            
                            <th>Debit</th>
                            <th>Credit</th>
                           
                        </tr>
                        
                    
                        <!-- Asset Section Start -->
                        <?php
                            $total_opening_balance = 0;  
                            $total_asset_debit_amount = 0; 
                            $total_asset_credit_amount = 0; 
                            $total_closing_balance = 0;   
                            foreach ($asset_balance as $key => $asset) {
                                $total_opening_balance = $total_opening_balance +array_sum(array_column($asset, 'opening_balance')) ;
                                $total_asset_debit_amount = $total_asset_debit_amount +array_sum(array_column($asset, 'debit_amount')) ;
                                $total_asset_credit_amount = $total_asset_credit_amount +array_sum(array_column($asset, 'credit_amount')) ;
                                $total_closing_balance = $total_closing_balance +array_sum(array_column($asset, 'closing_balance')) ;
                            }
                        ?>
                        
                        @if($total_opening_balance == 0 && $total_asset_debit_amount == 0 && $total_asset_credit_amount == 0 )
                        @else
                        <tr>
                            <td colspan="2" > <b>Asset</b> </td>
                            <td style="text-align: right;">{{number_format($total_opening_balance,2)}}</td>
                            <td style="text-align: right;">{{number_format($total_asset_debit_amount,2)}}</td>
                            <td style="text-align: right;">{{number_format($total_asset_credit_amount,2)}}</td>
                            <td style="text-align: right;">{{number_format($total_closing_balance,2)}}</td>
                        </tr>
                        @endif
                        @foreach ($asset_balance as $key=> $asset )
                        @if(array_sum(array_column($asset, 'opening_balance')) == 0 && array_sum(array_column($asset, 'debit_amount')) == 0 && array_sum(array_column($asset, 'credit_amount')) == 0 )
                        @else
                         <tr>
                            <td colspan="2" style="padding-left: 15px;"> <b>{{$key}} </b></td>
                            <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'opening_balance')),2)}}</td>
                            <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'debit_amount')),2)}}</td>
                            <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'credit_amount')),2)}}</td>
                            <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'closing_balance')),2)}}</td>
                         </tr>
                         @endif
                            @foreach ($asset as $single )
                            @if($single['opening_balance'] == 0 && $single['debit_amount'] == 0 && $single['credit_amount'] == 0 )
                            @else
                             <tr>
                                <td  style="padding-left: 25px;" >{{$single['child_code']}}</td>
                                <td >{{$single['child_name']}}</td>
                                <td style="text-align: right;">{{number_format($single['opening_balance'],2)}}</td>
                                <td style="text-align: right;">{{number_format($single['debit_amount'],2)}}</td>
                                <td style="text-align: right;">{{number_format($single['credit_amount']),2}}</td>
                                <td style="text-align: right;">{{number_format($single['closing_balance'],2)}}</td>
                             </tr>
                             @endif
                            @endforeach
                        @endforeach

                       <!-- Asset Section End -->

                        <!-- LIABILITIES Section Start -->
                        <?php
                        $total_liabilities_opening_balance = 0;  
                        $total_liabilities_debit_amount = 0; 
                        $total_liabilities_credit_amount = 0; 
                        $total_liabilities_closing_balance = 0;   
                        foreach ($liabilities_balance as $key => $asset) {
                            $total_liabilities_opening_balance = $total_liabilities_opening_balance +array_sum(array_column($asset, 'opening_balance')) ;
                            $total_liabilities_debit_amount = $total_liabilities_debit_amount +array_sum(array_column($asset, 'debit_amount')) ;
                            $total_liabilities_credit_amount = $total_liabilities_credit_amount +array_sum(array_column($asset, 'credit_amount')) ;
                            $total_liabilities_closing_balance = $total_liabilities_closing_balance +array_sum(array_column($asset, 'closing_balance')) ;
                        }
                    ?>
                      @if($total_liabilities_opening_balance == 0 && $total_liabilities_debit_amount == 0 && $total_liabilities_credit_amount == 0 )
                      @else
                        <tr>
                            <td colspan="2" > <b> LIABILITIES </b> </td>
                            <td style="text-align: right;">{{number_format($total_liabilities_opening_balance,2)}}</td>
                            <td style="text-align: right;">{{number_format($total_liabilities_debit_amount,2)}}</td>
                            <td style="text-align: right;">{{number_format($total_liabilities_credit_amount,2)}}</td>
                            <td style="text-align: right;">{{number_format($total_liabilities_closing_balance,2)}}</td>
                        </tr>
                     @endif
                    @foreach ($liabilities_balance as $key=> $asset )
                    @if(array_sum(array_column($asset, 'opening_balance')) == 0 && array_sum(array_column($asset, 'debit_amount')) == 0 && array_sum(array_column($asset, 'credit_amount')) == 0 )
                    @else
                     <tr>
                        <td colspan="2" style="padding-left: 15px;"> <b>{{$key}} </b></td>
                        <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'opening_balance')),2)}}</td>
                        <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'debit_amount')),2)}}</td>
                        <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'credit_amount')),2)}}</td>
                        <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'closing_balance')),2)}}</td>
                     </tr>
                     @endif
                        @foreach ($asset as $single )
                        @if($single['opening_balance'] == 0 && $single['debit_amount'] == 0 && $single['credit_amount'] == 0 )
                        @else
                         <tr>
                            <td  style="padding-left: 25px;" >{{$single['child_code']}}</td>
                            <td >{{$single['child_name']}}</td>
                            <td style="text-align: right;">{{number_format($single['opening_balance'],2)}}</td>
                            <td style="text-align: right;">{{number_format($single['debit_amount'],2)}}</td>
                            <td style="text-align: right;">{{number_format($single['credit_amount'],2)}}</td>
                            <td style="text-align: right;">{{number_format($single['closing_balance'],2)}}</td>
                         </tr>
                         @endif
                        @endforeach
                    @endforeach
                        <!-- LIABILITIES Section End -->


                        <!-- INCOME Section Start -->
                        <?php
                        $total_income_opening_balance = 0;  
                        $total_income_debit_amount = 0; 
                        $total_income_credit_amount = 0; 
                        $total_income_closing_balance = 0;   
                        foreach ($income_balance as $key => $asset) {
                            $total_income_opening_balance = $total_income_opening_balance +array_sum(array_column($asset, 'opening_balance')) ;
                            $total_income_debit_amount = $total_income_debit_amount +array_sum(array_column($asset, 'debit_amount')) ;
                            $total_income_credit_amount = $total_income_credit_amount +array_sum(array_column($asset, 'credit_amount')) ;
                            $total_income_closing_balance = $total_income_closing_balance +array_sum(array_column($asset, 'closing_balance')) ;
                        }
                    ?>
                    
                    @if($total_income_opening_balance == 0 && $total_income_debit_amount == 0 && $total_income_credit_amount == 0 )
                    @else
                    <tr>
                        <td colspan="2" > <b> INCOME </b> </td>
                        <td style="text-align: right;">{{number_format($total_income_opening_balance,2)}}</td>
                        <td style="text-align: right;">{{number_format($total_income_debit_amount,2)}}</td>
                        <td style="text-align: right;">{{number_format($total_income_credit_amount,2)}}</td>
                        <td style="text-align: right;">{{number_format($total_income_closing_balance,2)}}</td>
                    </tr>
                    @endif
                    @foreach ($income_balance as $key=> $asset )
                    @if(array_sum(array_column($asset, 'opening_balance')) == 0 && array_sum(array_column($asset, 'debit_amount')) == 0 && array_sum(array_column($asset, 'credit_amount')) == 0 )
                    @else
                        <tr>
                            <td colspan="2" style="padding-left: 15px;"> <b>{{$key}} </b></td>
                            <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'opening_balance')),2)}}</td>
                            <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'debit_amount')),2)}}</td>
                            <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'credit_amount')),2)}}</td>
                            <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'closing_balance')),2)}}</td>
                        </tr>
                     @endif
                        @foreach ($asset as $single )
                        @if($single['opening_balance'] == 0 && $single['debit_amount'] == 0 && $single['credit_amount'] == 0 )
                        @else
                         <tr>
                            <td  style="padding-left: 25px;" >{{$single['child_code']}}</td>
                            <td >{{$single['child_name']}}</td>
                            <td style="text-align: right;">{{number_format($single['opening_balance'],2)}}</td>
                            <td style="text-align: right;">{{number_format($single['debit_amount'],2)}}</td>
                            <td style="text-align: right;">{{number_format($single['credit_amount'],2)}}</td>
                            <td style="text-align: right;">{{number_format($single['closing_balance'],2)}}</td>
                         </tr>
                         @endif
                        @endforeach
                    @endforeach
                        <!-- INCOME Section End -->

                        <!-- EXPENSE Section Start -->
                        <?php
                        $total_expance_opening_balance = 0;  
                        $total_expance_debit_amount = 0; 
                        $total_expance_credit_amount = 0; 
                        $total_expance_closing_balance = 0;   
                        foreach ($expance_balance as $key => $asset) {
                            $total_expance_opening_balance = $total_expance_opening_balance +array_sum(array_column($asset, 'opening_balance')) ;
                            $total_expance_debit_amount = $total_expance_debit_amount +array_sum(array_column($asset, 'debit_amount')) ;
                            $total_expance_credit_amount = $total_expance_credit_amount +array_sum(array_column($asset, 'credit_amount')) ;
                            $total_expance_closing_balance = $total_expance_closing_balance +array_sum(array_column($asset, 'closing_balance')) ;
                        }
                    ?>
                     @if($total_expance_opening_balance == 0 && $total_expance_debit_amount == 0 && $total_expance_credit_amount == 0 )
                     @else
                        <tr>
                            
                            <td colspan="2" > <b> EXPENSE </b></td>
                            <td style="text-align: right;">{{number_format($total_expance_opening_balance,2)}}</td>
                            <td style="text-align: right;">{{number_format($total_expance_debit_amount,2)}}</td>
                            <td style="text-align: right;">{{number_format($total_expance_credit_amount,2)}}</td>
                            <td style="text-align: right;" >{{number_format($total_expance_closing_balance,2)}}</td>
                        </tr>
                    @endif
                    @foreach ($expance_balance as $key=> $asset )
                    @if(array_sum(array_column($asset, 'opening_balance')) == 0 && array_sum(array_column($asset, 'debit_amount')) == 0 && array_sum(array_column($asset, 'credit_amount')) == 0 )
                    @else
                     <tr>
                        <td colspan="2" style="padding-left: 15px;"> <b>{{$key}} </b></td>
                        <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'opening_balance')),2)}}</td>
                        <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'debit_amount')),2)}}</td>
                        <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'credit_amount')),2)}}</td>
                        <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'closing_balance')),2)}}</td>
                     </tr>
                     @endif
                        @foreach ($asset as $single )
                        @if($single['opening_balance'] == 0 && $single['debit_amount'] == 0 && $single['credit_amount'] == 0 )
                        @else
                         <tr>
                            <td style="padding-left: 25px;" >{{$single['child_code']}}</td>
                            <td >{{$single['child_name']}}</td>
                            <td style="text-align: right;">{{number_format($single['opening_balance'],2)}}</td>
                            <td style="text-align: right;">{{number_format($single['debit_amount'],2)}}</td>
                            <td style="text-align: right;">{{number_format($single['credit_amount'],2)}}</td>
                            <td style="text-align: right;">{{number_format($single['closing_balance'],2)}}</td>
                         </tr>
                         @endif
                        @endforeach
                    @endforeach
                        <!-- EXPENSE Section End -->
                        <?php
                        $toal_opening = $total_opening_balance + $total_liabilities_opening_balance + $total_income_opening_balance + $total_expance_opening_balance;
                        $total_closing = $total_closing_balance + $total_liabilities_closing_balance + $total_income_closing_balance + $total_expance_closing_balance;    
                         ?>
                         @if($toal_opening == 0 && ($total_asset_debit_amount+$total_liabilities_debit_amount+$total_income_debit_amount+$total_expance_debit_amount) == 0 && ($total_asset_credit_amount+$total_liabilities_credit_amount+$total_income_credit_amount+$total_expance_credit_amount) == 0 )
                         @else
                            <tr>
                                <td colspan="2"  style="text-align: center; " >Grand Total</td>
                                <td style="text-align: right;">{{number_format($toal_opening,2)}}</td>
                                <td style="text-align: right;">{{number_format($total_asset_debit_amount+$total_liabilities_debit_amount+$total_income_debit_amount+$total_expance_debit_amount,2)}}</td>
                                <td style="text-align: right;">{{number_format($total_asset_credit_amount+$total_liabilities_credit_amount+$total_income_credit_amount+$total_expance_credit_amount,2)}}</td>
                                <td style="text-align: right;">{{number_format($total_closing,2)}}</td>
                            </tr>
                        @endif


                   
                </table>
            </div>
            <!-- END Table -->

            <!-- Footer -->
        <footer>
            <div class="row " style="width: 100%">
                <div class="col-4"  style="width: 33% ; float: left;">
                   
                    <span>Prepared By -  {{$user_name}} </span>
                </div>
                <div class="col-4"  style="width: 33% ; float: left; padding-left: 50px;">
                  
                    <span>Checked By - </span>
                </div>
                <div class="col-4"  style="width: 33% ; float: left; padding-left: 100px;">
                 
                    <span>Approved By - </span>
                </div> 
                <div class="col-4"  style="width: 100% ; float: center; padding-left: 250px; padding-top: 20px;">
                    <br>
                    <span>Prepared At : {{date('Y-m-d H:i:s')}} </span>
                </div> 
               
             
            </div>
        </footer>
           
            <!-- END Footer -->
        </div>
    </main>
    {{-- </div> --}}
</body>
</html>
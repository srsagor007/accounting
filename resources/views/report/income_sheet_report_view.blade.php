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
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            src:  url('/trainings/fonts/Poppins/Poppins-BlackItalic.ttf') format('truetype');
        }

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
                font-size: 14px !important;
                /* text-align: center; */
                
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
    <div class="block-content">
          
        <div class="p-sm-4 p-xl-7" >
        <header> 
            <div class="row" style="width: 100%">
                <div class="col-1" style="width: 10% ;float: left;">
                    <img src="data:image/png;base64,<?php echo base64_encode(file_get_contents(base_path('public/storage/'.$company_info->company_logo))); ?>"  style="height: 60px; width: 110px;">                </div>
                <div class="col-11" style="width: 90% ;text-align: center; float: right;">
                  
                    <span class="h4" style=" font-size: 17px !important;">{{$company_info->company_name}}</span><br>
                    <span style=" font-size: 13px !important;">{{$company_info->company_address}}</span><br>
                    <span style=" font-size: 13px !important;">Income Statement  @if($type == 2)  ( Consolidated )  @endif</span> <br>
                    <span style=" font-size: 13px !important;">As at {{$start_date}}</span>
                </div>
            </div>
            <br>
            <br>
            <br>
            <br>
            <hr>
           </header>
           
            <!-- Invoice Info -->
            <div class="row" style="width: 100% ; margin-top: -30px; " style=" font-size: 13px !important;">
                <!-- Company Info -->
                @if($type == 1)
                <div class="col-6 font-size-sm" style="width: 100% ; float: left; text-align: left;">
                    <span style="font-weight: bold;">Project:</span> <span> {{$project->project_name}}</span> <br>
                    <span style="font-weight: bold;">Project Area:</span> <span> {{$project->project_area}}</span>
                  
                </div>
                @else
                <div class="col-6 font-size-sm" style="width: 100% ; float: left; text-align: left ; font-size: 13px !important;">
                    <span style="font-weight: bold;">Donor:</span> <span> {{$donor_name}}</span> <br>
                    <span style="font-weight: bold;">Theme:</span> <span> {{$theme_name}}</span> <br>
                    <span style="font-weight: bold;">Project:</span> <span> {{$project_name}}</span>
                  
                </div>
                @endif
                <!-- END Company Info -->

                <!-- Client Info -->
                {{-- <div class="col-6 text-right font-size-sm" style="width: 50% ; float: right; text-align: right;">
                    <span style="font-weight: bold;">Psoting Date:</span> <span> {{$voucher_info->voucher_date}}</span> <br>
                    <span style="font-weight: bold;">Voucher No:</span> <span> {{ $voucher_info->voucher_no }}</span>
                </div> --}}
                <!-- END Client Info -->
            </div>
            <!-- END Invoice Info -->
           
            <!-- Table -->
            <div class="table-responsive push" style="margin-top: 60px; font-size: 13px !important;">
                <table class="table table-bordered" style="font-size: 11px;">
                    <thead>
                        <tr>
                        
                            <th rowspan="2">A/C Code</th>
                            <th rowspan="2">Accounts Name</th>
                            <th colspan="2">Amount in Taka</th>
                            
                        </tr>
                        <tr>
                            
                            <th>FY {{$current_year}}</th>
                            <th>FY {{$last_year}}</th>
                           
                        </tr>
                        
                    </thead>
                    <tbody>
                        <!-- Asset Section Start -->
                        <?php
                            $total_opening_balance_income = 0;  
                            $total_asset_debit_amount = 0; 
                             
                            foreach ($income_balance as $key => $asset) {
                                $total_opening_balance_income = $total_opening_balance_income +array_sum(array_column($asset, 'opening_balance')) ;
                                $total_asset_debit_amount = $total_asset_debit_amount +array_sum(array_column($asset, 'this_fy')) ;
                            }
                        ?>
                        
                        <tr>
                            <td colspan="2" > <b>Income</b></td>
                            <td style="text-align: right;">{{number_format($total_asset_debit_amount,2)}}</td>
                            <td style="text-align: right;">{{number_format($total_opening_balance_income,2)}}</td>
                         
                        </tr>
                        @foreach ($income_balance as $key=> $asset )
                         <tr>
                            <td colspan="2" style="padding-left: 15px;"> <b>{{$key}} </b></td>
                         
                            <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'this_fy')),2)}}</td>
                            <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'opening_balance')),2)}}</td>
                         </tr>
                            @foreach ($asset as $single )
                             <tr>
                                <td style="padding-left: 25px;">{{$single['child_code']}}</td>
                                <td>{{$single['child_name']}}</td>
                                <td style="text-align: right;">{{number_format($single['this_fy'],2)}}</td>
                                <td style="text-align: right;">{{number_format($single['opening_balance'],2)}}</td>
                             </tr>
                            @endforeach
                        @endforeach

                       <!-- Asset Section End -->

                        <!-- LIABILITIES Section Start -->
                        <?php
                        $total_opening_balance = 0;  
                        $total_liabilities_debit_amount = 0; 
                        $total_liabilities_credit_amount = 0; 
                        $total_closing_balance = 0;   
                        foreach ($expance_balance as $key => $asset) {
                            $total_opening_balance = $total_opening_balance +array_sum(array_column($asset, 'opening_balance')) ;
                            $total_liabilities_debit_amount = $total_liabilities_debit_amount +array_sum(array_column($asset, 'this_fy')) ;
                           
                        }
                    ?>
                    
                    <tr>
                        <td colspan="2" > <b> Expense  </b> </td>
                        <td style="text-align: right;">{{number_format($total_liabilities_debit_amount,2)}}</td>
                        <td style="text-align: right;">{{number_format($total_opening_balance,2)}}</td>
                       
                    </tr>
                    @foreach ($expance_balance as $key=> $asset )
                     <tr>
                        <td colspan="2" style="padding-left: 15px;"> <b>{{$key}} </b></td>
                        <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'this_fy')),2)}}</td>
                        <td style="text-align: right;">{{number_format(array_sum(array_column($asset, 'opening_balance')),2)}}</td>
                     
                     </tr>
                        @foreach ($asset as $single )
                         <tr>
                            <td style="padding-left: 25px;" >{{$single['child_code']}}</td>
                            <td >{{$single['child_name']}}</td>
                            <td style="text-align: right;">{{number_format($single['this_fy'],2)}}</td>
                            <td style="text-align: right;">{{number_format($single['opening_balance'],2)}}</td>
                          
                         </tr>
                        @endforeach
                    @endforeach
                        <!-- LIABILITIES Section End -->


                     
                    <tr>
                        <td colspan="2">Surplus / (Deficit) during the year</td>
                        <td style="text-align: right;">{{number_format($total_asset_debit_amount - $total_liabilities_debit_amount,2)}}</td> 
                        <td style="text-align: right;">{{number_format($total_opening_balance_income - $total_opening_balance,2)}}</td>
                      
                    </tr>


                    </tbody>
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
    </div>
</body>
</html>
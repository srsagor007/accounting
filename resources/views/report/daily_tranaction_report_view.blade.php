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
                font-size: 13px !important;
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
                    <span style=" font-size: 13px !important;">Daily Transactions</span> <br>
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
            <div class="row" style="width: 100% ; margin-top: -30px; font-size: 13px !important; ">
                <!-- Company Info -->
                <div class="col-6 font-size-sm" style="width: 50% ; float: left; text-align: left;">
                    <span style="font-weight: bold;">Project:</span> <span> {{$project->project_name}}</span> <br>
                    <span style="font-weight: bold;">Project Area:</span> <span> {{$project->project_area}}</span>
                  
                </div>
                <!-- END Company Info -->

              
            </div>
            <!-- END Invoice Info -->
           
            <!-- Table -->
            <div class="table-responsive push" style="margin-top: 60px; font-size: 13px !important;">
                <table class="table table-bordered" style="font-size: 11px;">
                    <thead>
                        <tr>
                            <th>Posting Date </th>
                            <th>Particulars</th>
                            <th>Voucher Type </th>
                            <th>Voucher No </th>
                            <th>Debit</th>
                            <th>Credit</th>
                        </tr>
                        
                    </thead>
                    <tbody>
                       @foreach ($all_transaction as $transaction )
                        <tr>
                            <td>{{$transaction['voucher_date']}} </td>
                            <td>{{$transaction['debit']['debit_head']}}</td>
                            <td>{{$transaction['debit']['voucher_type']}}</td>
                            <td>{{$transaction['debit']['voucher_no']}}</td>
                            <td>{{$transaction['debit']['debit_amount']}}</td>
                            <td></td>
                        </tr> 
                        <tr>
                            <td> </td>
                            <td>{{$transaction['credit']['credit_head']}}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>{{$transaction['credit']['credit_amount']}}</td>
                        </tr> 
                       @endforeach
                        
                        
                    
                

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
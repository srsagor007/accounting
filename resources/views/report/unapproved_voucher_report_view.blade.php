<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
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
            src: url('/trainings/fonts/Poppins/Poppins-BlackItalic.ttf') format('truetype');
        }

        @page {
            margin-top: 150px;
            margin-bottom: 90px;
        }

        header {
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

        body {
            /* background-image:url('http://sajida-fieldforce.appinionbd.com/trainings/sajida.png'); */
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-size: cover;
            background-size: 100% 100%;
        }

        .name {
            padding-top: 385px;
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

        table,
        th,
        td {
            border: 1px solid black;
            border-collapse: collapse;
        }

        tr {
            height: 25px;
        }
    </style>
</head>

<body>
    <div class="block-content">

        <div class="p-sm-4 p-xl-7">
            <header>
                <div class="row" style="width: 100%">
                    <div class="col-1" style="width: 10% ;float: left;">
                        <img src="data:image/png;base64,<?php echo base64_encode(file_get_contents(base_path('public/storage/' . $company_info->company_logo))); ?>" style="height: 60px; width: 110px;">
                    </div>
                    <div class="col-11" style="width: 90% ;text-align: center; float: right;">

                        <span class="h4"
                            style=" font-size: 17px !important;">{{ $company_info->company_name }}</span><br>
                        <span style=" font-size: 13px !important;">{{ $company_info->company_address }}</span><br>
                        <span style=" font-size: 13px !important;">Account Head Wise Ledger</span>
                        <span style=" font-size: 13px !important;">From {{ $start_date }} to
                            {{ $end_date }}</span>


                    </div>
                </div>
                <br>
                <br>
                <br>
                <br>
                <hr>
            </header>

            <!-- Invoice Info -->
            <div class="row" style="width: 100% ; margin-top: -30px; font-size: 14px !important;">
                <!-- Company Info -->
                <div class="col-6 font-size-sm" style="width: 100% ; float: left; text-align: left;">
                    <span style="font-weight: bold;">Project:</span> <span> {{ $project->project_name }}</span> <br>
                    <span style="font-weight: bold;">Project Area:</span> <span> {{ $project->project_area }}</span><br>
                    <span style="font-weight: bold;">A/C Head :</span> <span> [{{ $head->account_code }} ]
                        {{ $head->account_name }}</span><br>
                    <span style="font-weight: bold;">Opening Balance:</span> <span>
                        {{ number_format($opening_balance, 2) }}</span>
                </div>
                <!-- END Company Info -->


            </div>
            <!-- END Invoice Info -->
            <?php
            $cumulative = $opening_balance;
            $credit_amount = 0;
            $debit_amount = 0;
            ?>
            <!-- Table -->
            <div class="table-responsive push" style="margin-top: 100px; ">
                <table class="table table-bordered" style="font-size: 11px;">
                    <thead>
                        <tr>

                            <th>Voucher Code</th>
                            <th>Voucher Date</th>
                            <th>Debit</th>
                            <th>Credit</th>
                            <th>Cumulative</th>
                        </tr>

                    </thead>
                    <tbody>
                        <!-- Asset Section Start -->
                        @foreach ($all_transaction_amounts as $single)
                            <tr>
                                <td>{{ $single->voucher->voucher_no }}</td>
                                <td>{{ $single->voucher->voucher_date->format('d-m-Y') }}</td>
                                <td style="text-align: right;">
                                    @if ($mcoa_id == $single->debit_chart_of_accounts_id)
                                        {{ number_format($single->debit_amount, 2) }}
                                        <?php
                                        if ($type == 'ASSETS' || $type == 'EXPENSE') {
                                            $cumulative = $cumulative + $single->debit_amount;
                                        } else {
                                            $cumulative = $cumulative - $single->debit_amount;
                                        }
                                        $debit_amount = $debit_amount + $single->debit_amount;
                                        ?>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    @if ($mcoa_id == $single->credit_chart_of_accounts_id)
                                        {{ number_format($single->credit_amount, 2) }}

                                        <?php
                                        if ($type == 'ASSETS' || $type == 'EXPENSE') {
                                            $cumulative = $cumulative - $single->credit_amount;
                                        } else {
                                            $cumulative = $cumulative + $single->credit_amount;
                                        }
                                        $credit_amount = $credit_amount + $single->credit_amount;
                                        ?>
                                    @endif
                                </td>
                                <td style="text-align: right;"> {{ number_format($cumulative, 2) }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="2"><b>Total</b></td>
                            <td style="text-align: right;">{{ number_format($debit_amount, 2) }}</td>
                            <td style="text-align: right;">{{ number_format($credit_amount, 2) }}</td>
                            <td></td>
                        </tr>

                        <!-- Asset Section End -->

                    </tbody>
                </table>
            </div>
            <!-- END Table -->

            <!-- Footer -->
            <footer>
                <div class="row " style="width: 100%">
                    <div class="col-4" style="width: 33% ; float: left;">
                        <span>Prepared By - {{ $user_name }} </span>
                    </div>
                    <div class="col-4" style="width: 33% ; float: left; padding-left: 50px;">
                        <span>Checked By - </span>
                    </div>
                    <div class="col-4" style="width: 33% ; float: left; padding-left: 100px;">
                        <span>Approved By - </span>
                    </div>
                    <div class="col-4" style="width: 100% ; float: center; padding-left: 250px; padding-top: 20px;">
                        <br>
                        <span>Prepared At : {{ date('Y-m-d H:i:s') }} </span>
                    </div>
                </div>
            </footer>

            <!-- END Footer -->
        </div>
    </div>
</body>

</html>

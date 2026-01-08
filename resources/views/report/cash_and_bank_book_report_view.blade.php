<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Voucher </title>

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
    {{-- <div class="block-content"> --}}
    <header>
        <div class="row" style="width: 100%">
            <div class="col-1" style="width: 10% ;float: left;">
                {{-- <img src="data:image/png;base64,<?php echo base64_encode(file_get_contents(base_path('public/storage/' . $company_info->company_logo))); ?>"  style="height: 60px; width: 110px;"> --}}
            </div>
            <div class="col-11" style="width: 90% ;text-align: center; float: right;">

                <span class="h4" style=" font-size: 17px !important;">{{ $company_info->company_name }}</span><br>
                <span style=" font-size: 13px !important;">{{ $company_info->company_address }}</span><br>
                <span style=" font-size: 13px !important;"> Cash and Bank Book Report </span> <br>
                <span style=" font-size: 13px !important;">From {{ $start_date }} to {{ $end_date }}</span>
            </div>

        </div>
        <br>
        <br>
        <br>
        <br>
        <hr>
    </header>
    <main>
        <div class="p-sm-4 p-xl-7" style=" font-size: 13px !important;">

            <!-- Invoice Info -->
            <div class="row" style="width: 100% ; margin-top: -30px; ">
                <!-- Company Info -->

                <div class="col-12 font-size-sm" style="width: 100% ; float: left; text-align: left;">
                    <span style="font-weight: bold;">Project:</span> <span> {{ $project->project_name }}</span> <br>
                    <span style="font-weight: bold;">Branch:</span> <span> {{ $project->project_area }}</span>

                </div>

                <!-- END Company Info -->

            </div>
            <!-- END Invoice Info -->

            <!-- Table -->
            <div class="table-responsive push" style="margin-top: 60px;">
                <table style="font-size: 10px;">
                    <thead>
                        <tr>
                            <th rowspan="2">SL</th>
                            <th rowspan="2">Posting Date</th>
                            <th rowspan="2">Voucher No</th>
                            <th rowspan="2">Particulars</th>
                            <th colspan="2">Receipt (Debit)</th>
                            <th colspan="2">Payment (Credit)</th>
                            <th colspan="2">Balance</th>
                        </tr>
                        <tr>
                            <th>Cash</th>
                            <th>Bank</th>

                            <th>Cash</th>
                            <th>Bank</th>

                            <th>Cash</th>
                            <th>Bank</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total_opening_balance = 0;

                            $total_receipt_debit_cash_amount = 0;
                            $total_receipt_debit_bank_amount = 0;

                            $total_receipt_credit_cash_amount = 0;
                            $total_receipt_credit_bank_amount = 0;
                        @endphp

                        @php
                            $sl_no = 0;
                            $opening_balance = 0;

                            $opening_combined_cash_debit = $opening_balance_details['opening_combined_cash_debit'];
                            $opening_combined_bank_debit = $opening_balance_details['opening_combined_bank_debit'];
                            $opening_combined_cash_credit = $opening_balance_details['opening_combined_cash_credit'];
                            $opening_combined_bank_credit = $opening_balance_details['opening_combined_bank_credit'];
                            $opening_total_cash_amount = $opening_balance_details['opening_total_cash_amount'];
                            $opening_total_bank_amount = $opening_balance_details['opening_total_bank_amount'];

                            $balance_cash_amount = 0;
                            $balance_bank_amount = 0;
                            $total_receipt_cash_amount = 0;
                            $total_receipt_bank_amount = 0;

                            $total_payment_cash_amount = 0;
                            $total_payment_bank_amount = 0;
                        @endphp

                        <tr>
                            <td style="text-align: right;"><b>0</b></td>
                            <td></td>
                            <td></td>
                            <td style="text-align: right;"><b>Opening Balance</b></td>
                            <td style="text-align: right;">{{ $opening_combined_cash_debit }}</td>
                            <td style="text-align: right;">{{ $opening_combined_bank_debit }}</td>
                            <td style="text-align: right;">{{ $opening_combined_cash_credit }}</td>
                            <td style="text-align: right;">{{ $opening_combined_bank_credit }}</td>
                            <td style="text-align: right;">{{ $opening_total_cash_amount }}</td>
                            <td style="text-align: right;">{{ $opening_total_bank_amount }}</td>
                        </tr>
                        @foreach ($voucher_details as $key => $details)
                            @php
                                // dd($details);
                            @endphp
                            <tr>
                                <td style="text-align: right;"> <b>{{ $sl_no = $sl_no + 1 }} </b></td>
                                <td style="text-align: right;">
                                    <b>{{ \Carbon\Carbon::parse($details['voucher']['date'])->format('Y-m-d') ?? '' }}
                                    </b>
                                </td>
                                <td style="text-align: right;"> <b>{{ $details['voucher']['voucher_no'] ?? '' }} </b>
                                </td>
                                <td style="text-align: right;">
                                    <b>{{ isset($details['credit_chart_of_account']) ? $details['credit_chart_of_account']['account_name'] . '[' . $details['credit_chart_of_account']['account_code'] . ']' : (isset($details['debit_chart_of_account']) ? $details['debit_chart_of_account']['account_name'] . '[' . $details['debit_chart_of_account']['account_code'] . ']' : '') }}
                                    </b>
                                </td>

                                @php
                                    $receipt_debit_cash_amount = 0;
                                    $receipt_debit_bank_amount = 0;

                                    if ($details['voucher']['voucher_type_id'] == 1) {
                                        if (
                                            isset($details['credit_chart_of_account']) &&
                                            $details['credit_chart_of_account']['payment_type_id'] == 1
                                        ) {
                                            $receipt_debit_cash_amount =
                                                $receipt_debit_cash_amount + $details['debit_amount'];
                                        }

                                        if (
                                            isset($details['credit_chart_of_account']) &&
                                            $details['credit_chart_of_account']['payment_type_id'] == 2
                                        ) {
                                            $receipt_debit_bank_amount =
                                                $receipt_debit_bank_amount + $details['debit_amount'];
                                        }

                                        if (
                                            isset($details['debit_chart_of_account']) &&
                                            $details['debit_chart_of_account']['payment_type_id'] == 1
                                        ) {
                                            $receipt_debit_cash_amount =
                                                $receipt_debit_cash_amount + $details['debit_amount'];
                                        }

                                        if (
                                            isset($details['debit_chart_of_account']) &&
                                            $details['debit_chart_of_account']['payment_type_id'] == 2
                                        ) {
                                            $receipt_debit_bank_amount =
                                                $receipt_debit_bank_amount + $details['debit_amount'];
                                        }
                                    }
                                @endphp
                                <td style="text-align: right;">{{ number_format($receipt_debit_cash_amount) }}</td>
                                <td style="text-align: right;">{{ number_format($receipt_debit_bank_amount) }}</td>

                                @php
                                    $payment_credit_cash_amount = 0;
                                    $payment_credit_bank_amount = 0;

                                    //For vouchar type id 2 = Payment
                                    if ($details['voucher']['voucher_type_id'] == 2) {
                                        if (
                                            isset($details['credit_chart_of_account']) &&
                                            $details['credit_chart_of_account']['payment_type_id'] == 1
                                        ) {
                                            $payment_credit_cash_amount =
                                                $payment_credit_cash_amount + $details['credit_amount'];
                                        }

                                        if (
                                            isset($details['credit_chart_of_account']) &&
                                            $details['credit_chart_of_account']['payment_type_id'] == 2
                                        ) {
                                            $payment_credit_bank_amount =
                                                $payment_credit_bank_amount + $details['credit_amount'];
                                        }

                                        if (
                                            isset($details['debit_chart_of_account']) &&
                                            $details['debit_chart_of_account']['payment_type_id'] == 1
                                        ) {
                                            $payment_credit_cash_amount =
                                                $payment_credit_cash_amount + $details['credit_amount'];
                                        }

                                        if (
                                            isset($details['debit_chart_of_account']) &&
                                            $details['debit_chart_of_account']['payment_type_id'] == 2
                                        ) {
                                            $payment_credit_bank_amount =
                                                $payment_credit_bank_amount + $details['credit_amount'];
                                        }
                                    }
                                @endphp
                                <td style="text-align: right;"> {{ number_format($payment_credit_cash_amount) }}</td>
                                <td style="text-align: right;">{{ number_format($payment_credit_bank_amount) }}</td>

                                @php
                                    //Total Calculation
                                    if ($key == 0) {
                                        $balance_cash_amount =
                                            $receipt_debit_cash_amount != 0
                                                ? $balance_cash_amount +
                                                    $receipt_debit_cash_amount +
                                                    $opening_total_cash_amount
                                                : $balance_cash_amount -
                                                    $payment_credit_cash_amount +
                                                    $opening_total_cash_amount;
                                        $balance_bank_amount =
                                            $receipt_debit_bank_amount != 0
                                                ? $balance_bank_amount +
                                                    $receipt_debit_bank_amount +
                                                    $opening_total_bank_amount
                                                : $balance_bank_amount -
                                                    $payment_credit_bank_amount +
                                                    $opening_total_bank_amount;
                                    } else {
                                        $balance_cash_amount =
                                            $receipt_debit_cash_amount != 0
                                                ? $balance_cash_amount + $receipt_debit_cash_amount
                                                : $balance_cash_amount - $payment_credit_cash_amount;
                                        $balance_bank_amount =
                                            $receipt_debit_bank_amount != 0
                                                ? $balance_bank_amount + $receipt_debit_bank_amount
                                                : $balance_bank_amount - $payment_credit_bank_amount;
                                    }

                                    $total_receipt_cash_amount =
                                        $total_receipt_cash_amount + $receipt_debit_cash_amount;
                                    $total_receipt_bank_amount =
                                        $total_receipt_bank_amount + $receipt_debit_bank_amount;

                                    $total_payment_cash_amount =
                                        $total_payment_cash_amount + $payment_credit_cash_amount;
                                    $total_payment_bank_amount =
                                        $total_payment_bank_amount + $payment_credit_bank_amount;

                                    // $receipt_debit_cash_amount = 0;
                                    // $receipt_debit_bank_amount = 0;
                                    // $payment_credit_cash_amount = 0;
                                    // $payment_credit_bank_amount = 0;

                                @endphp
                                <td style="text-align: right;">
                                    {{ number_format($balance_cash_amount, 2) }}</td>
                                <td style="text-align: right;">
                                    {{ number_format($balance_bank_amount, 2) }}</td>
                            </tr>
                        @endforeach

                        <tr>
                            <td style="text-align: right;" colspan="4"> <b>Total (During this period)</b> </td>
                            <td style="text-align: right;">
                                {{ number_format($total_receipt_cash_amount + $opening_combined_cash_debit, 2) }}</td>
                            <td style="text-align: right;">
                                {{ number_format($total_receipt_bank_amount + $opening_combined_bank_debit, 2) }}</td>

                            <td style="text-align: right;">
                                {{ number_format($total_payment_cash_amount + $opening_combined_cash_credit, 2) }}</td>
                            <td style="text-align: right;">
                                {{ number_format($total_payment_bank_amount + $opening_combined_bank_credit, 2) }}</td>

                            <td style="text-align: right;">
                                {{ number_format($balance_cash_amount, 2) }}</td>
                            <td style="text-align: right;">
                                {{ number_format($balance_bank_amount, 2) }}</td>

                        </tr>

                        <tr>
                            <td style="text-align: right;" colspan="4"> <b>Closing Balance</b> </td>
                            <td style="text-align: right;">
                                {{ number_format($total_receipt_cash_amount + $opening_combined_cash_debit, 2) }}</td>
                            <td style="text-align: right;">
                                {{ number_format($total_receipt_bank_amount + $opening_combined_bank_debit, 2) }}</td>

                            <td style="text-align: right;">
                                {{ number_format($total_payment_cash_amount + $opening_combined_cash_credit, 2) }}</td>
                            <td style="text-align: right;">
                                {{ number_format($total_payment_bank_amount + $opening_combined_bank_credit, 2) }}</td>

                            <td style="text-align: right;">
                                {{ number_format($balance_cash_amount, 2) }}</td>
                            <td style="text-align: right;">
                                {{ number_format($balance_bank_amount, 2) }}</td>
                        </tr>

                    </tbody>
                </table>
            </div>

            @php
                $total_cash_bank_receipt =
                    $total_receipt_cash_amount +
                    $opening_combined_cash_debit +
                    ($total_receipt_bank_amount + $opening_combined_cash_credit);

                $total_cash_bank_payment =
                    $total_payment_cash_amount +
                    $opening_combined_cash_credit +
                    ($total_payment_bank_amount + $opening_combined_bank_credit);

                $period_balance = $total_cash_bank_receipt - $total_cash_bank_payment;
            @endphp

            <div class="col-sm-1" style="margin-top: 60px; width:30%;">
                <table style="font-size: 10px;">
                    <tr>
                        <td>Total Receipt (Cash+Bank) </td>
                        <td> {{ number_format($total_cash_bank_receipt, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td>Total Payment (Cash+Bank)</td>
                        <td>{{ number_format($total_cash_bank_payment, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td>Balance This Period</td>
                        <td>{{ number_format($period_balance, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td>Closing Cash Balance</td>
                        <td>{{ number_format($balance_cash_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td>Closing Bank Balance</td>
                        <td> {{ number_format($balance_bank_amount, 2) }} </td>
                    </tr>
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
    </main>
    {{-- </div> --}}
</body>

</html>

<?php
namespace App\Services;

use App\Models\Voucher;
use App\Models\VoucherDetail;
use Illuminate\Support\Facades\DB;

class OpeningBalanceService
{
    public function getOpeningBalance($type, $start_date, $end_date, $project_id)
    {
        // $project_mcoas = ChartOfAccount::with(['master_coa' => function ($q) {
        //     $q->where('has_leaf', 1);
        // }, 'master_coa.parent_account'])
        //     ->where('project_id', $project_id)
        //     ->whereHas('master_coa', function ($q) {
        //         $q->where('has_leaf', 1);
        //     })
        //     ->get()->map(function ($row) {
        //     $row->opening_balance_date = $row->opening_balance_date ? Carbon::parse($row->opening_balance_date)->format('d-m-Y') : '';
        //     return $row;
        // });

        // $asset_coa = $project_mcoas->pluck('master_coa_id');

        $all_voucher_before_report = Voucher::where('voucher_date', '<', $start_date)
            ->where('project_id', $project_id)
            ->where('status_id', 1)
            ->pluck('id');

        $opening_budget_credit_amounts = VoucherDetail::with('credit_chart_of_account', 'credit_chart_of_account.master_coa', 'voucher')
            ->WhereHas('credit_chart_of_account', function ($query) {
                $query->with('master_coa');
                // ->select('account_code', 'account_name', 'account_type', 'payment_type_id');
            })
            ->select(DB::raw('credit_chart_of_accounts_id, SUM(credit_amount) as credit_amount'))
            ->where('project_id', $project_id)
            ->whereIn('voucher_master_id', $all_voucher_before_report)
            ->groupBy('credit_chart_of_accounts_id')
            ->get()
            ->toArray();

        $opening_budget_debit_amounts = VoucherDetail::with('debit_chart_of_account', 'voucher')
            ->WhereHas('debit_chart_of_account', function ($query) {
                $query->with('master_coa');
                // select('account_code', 'account_name', 'account_type', 'payment_type_id');
            })
            ->select(DB::raw('debit_chart_of_accounts_id,SUM(debit_amount) as debit_amount'))
            ->where('project_id', $project_id)
            ->whereIn('voucher_master_id', $all_voucher_before_report)
            ->groupBy('debit_chart_of_accounts_id')
            ->get()
            ->toArray();

        $combined_cash_credit = 0;
        $combined_bank_credit = 0;
        $combined_cash_debit = 0;
        $combined_bank_debit = 0;

        foreach ($opening_budget_credit_amounts as $credit_amount) {
            $payment_type_id = $credit_amount['credit_chart_of_account']['payment_type_id'] ?? null;
            if ($payment_type_id == 1) {
                $combined_cash_credit +=
                isset($credit_amount['credit_chart_of_account']['master_coa']['opening_balance']) && $credit_amount['credit_chart_of_account']['master_coa']['opening_balance'] != null ?
                $credit_amount['credit_chart_of_account']['master_coa']['opening_balance'] + $credit_amount['credit_amount']
                : $credit_amount['credit_amount'];

            } elseif ($payment_type_id == 2) {
                $combined_bank_credit += isset($credit_amount['credit_chart_of_account']['master_coa']['opening_balance']) && $credit_amount['credit_chart_of_account']['master_coa']['opening_balance'] != null ?
                $credit_amount['credit_chart_of_account']['master_coa']['opening_balance'] + $credit_amount['credit_amount']
                : $credit_amount['credit_amount'];
            }
        }

        foreach ($opening_budget_debit_amounts as $debit_amount) {
            $payment_type_id = $debit_amount['debit_chart_of_account']['payment_type_id'] ?? null;
            if ($payment_type_id == 1) {
                $combined_cash_debit += isset($credit_amount['debit_chart_of_account']['master_coa']['opening_balance']) && $credit_amount['debit_chart_of_account']['master_coa']['opening_balance'] != null ?
                $credit_amount['debit_chart_of_account']['master_coa']['opening_balance'] + $debit_amount['debit_amount']
                : $debit_amount['debit_amount'];
            } elseif ($payment_type_id == 2) {
                $combined_bank_debit += isset($credit_amount['debit_chart_of_account']['master_coa']['opening_balance']) && $credit_amount['debit_chart_of_account']['master_coa']['opening_balance'] != null ?
                $credit_amount['debit_chart_of_account']['master_coa']['opening_balance'] + $debit_amount['debit_amount']
                : $debit_amount['debit_amount'];
            }
        }
        $opening_balance['opening_combined_cash_credit'] = $combined_cash_credit;
        $opening_balance['opening_combined_bank_credit'] = $combined_bank_credit;

        $opening_balance['opening_combined_cash_debit'] = $combined_cash_debit;
        $opening_balance['opening_combined_bank_debit'] = $combined_bank_debit;

        $opening_balance['opening_total_cash_amount'] = $combined_cash_debit - $combined_cash_credit;
        $opening_balance['opening_total_bank_amount'] = $combined_bank_debit - $combined_bank_credit;

        return $opening_balance;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\EmployeeWiseProject;
use App\Models\Project;
use App\Models\Voucher;
use App\Models\VoucherDetail;
use App\Services\OpeningBalanceService;
use Barryvdh\DomPDF\Facade as DomPDF;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class CashAndBankBookReportController extends Controller
{
    protected $openingBalance;

    public function __construct(OpeningBalanceService $opening_balance)
    {
        $this->openingBalance = $opening_balance;

        view()->share('main_menu', 'Report');
    }

    public function index()
    {
        $user = auth()->user()->id;
        if (auth()->user()->is_superuser == 1) {
            $projects = Project::get();
        } else {
            $project_id = EmployeeWiseProject::where('user_id', $user)->pluck('project_id')->toArray();
            $projects = Project::whereIn('id', $project_id)->get();
        }

        return view('report.cash_and_bank_book_report', compact('projects'));

    }

    public function fetch_report(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required',
            'voucher_from_date' => 'required',
            'voucher_to_date' => 'required',
        ]);
        $user_name = auth()->user()->name;
        $start_date = $request->voucher_from_date ? Carbon::parse($request->voucher_from_date)->format('Y-m-d') : null;
        $end_date = $request->voucher_to_date ? Carbon::parse($request->voucher_to_date)->format('Y-m-d') : null;
        $project_id = $request->project_id;

        $voucher_details = $this->voucharBalance($start_date, $end_date, $request->project_id);
        $company_info = Company::first();
        $project = Project::find($request->project_id);
        $report_type = 7;

        $opening_balance_details = $this->openingBalance->getOpeningBalance($report_type, $start_date, $end_date, $project_id);

        $data = [
            'project' => $project,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'voucher_details' => $voucher_details,
            'company_info' => $company_info,
            'report_type' => $report_type,
            'opening_balance_details' => $opening_balance_details,
            'user_name' => $user_name,
        ];
        //  return view('voucher.download',$data);
        // dd($data);
        $pdf = DomPDF::loadView('report.cash_and_bank_book_report_view', $data);
        return $pdf->download('cash_and_bank_book_report.pdf');

        return view('report.cash_and_bank_book_report_view', compact('project', 'report_type', 'user_name', 'start_date', 'end_date', 'company_info', 'voucher_details', 'opening_balance_details'));
    }

    public function voucharBalance($start_date, $end_date, $project_id)
    {
        $credit_voucher_between_report = Voucher::whereBetween('voucher_date', [$start_date, $end_date])
            ->where('project_id', $project_id)
            ->where('status_id', 1)
            ->where('voucher_type_id', 2)
            ->pluck('id');

        $credit_details = VoucherDetail::with('credit_chart_of_account', 'voucher:id,voucher_no,voucher_type_id,voucher_date as date')
        // ->WhereHas('credit_chart_of_account', function ($query) {
        //     $query->select('account_code', 'account_name', 'account_type', 'payment_type_id');
        // })
        // ->whereIn('credit_chart_of_accounts_id', $asset_coa)
            ->select(DB::raw('credit_chart_of_accounts_id, NULL as debit_chart_of_accounts_id, SUM(credit_amount) as credit_amount, 0 as debit_amount'))
            ->addSelect('voucher_master_id', 'created_at')
            ->whereIn('voucher_master_id', $credit_voucher_between_report)
            ->where('project_id', $project_id)
            ->groupBy('credit_chart_of_accounts_id')
            ->get()
            ->toArray();

        $debit_voucher_between_report = Voucher::whereBetween('voucher_date', [$start_date, $end_date])
            ->where('project_id', $project_id)
            ->where('status_id', 1)
            ->where('voucher_type_id', 1)
            ->pluck('id');

        $debit_details = VoucherDetail::with('debit_chart_of_account', 'voucher:id,voucher_no,voucher_type_id,voucher_date as date')
        // ->whereHas('debit_chart_of_account', function ($query) {
        //     $query->select('account_code', 'account_name', 'account_type', 'payment_type_id');
        // })
            ->whereIn('voucher_master_id', $debit_voucher_between_report)
            ->select(DB::raw('NULL as credit_chart_of_accounts_id, debit_chart_of_accounts_id, 0 as credit_amount, SUM(debit_amount) as debit_amount'))
            ->addSelect('voucher_master_id', 'created_at')
            ->where('project_id', $project_id)
            ->groupBy('debit_chart_of_accounts_id')
            ->get()
            ->toArray();

        $voucher_details = array_merge($credit_details, $debit_details);

        // Sort merged array by 'created_at' date in descending order
        usort($voucher_details, function ($a, $b) {
            return strtotime($a['created_at']) - strtotime($b['created_at']);
        });

        return $voucher_details;
    }
}

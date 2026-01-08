<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChartOfAccount;
use App\Models\MasterChartOfAccount;
use App\Models\Project;
use App\Models\Voucher;
use App\Models\EmployeeWiseProject;
use App\Models\Company;
use App\Models\VoucherDetail;
use DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade as DomPDF;
use Illuminate\Support\Facades\View;

class AcHeadWiseLedgerReportController extends Controller
{

    public function __construct()
    {
        view()->share('main_menu', 'Report');
    }
    
    public function index()
    {
        $user =  auth()->user()->id;

        if(auth()->user()->is_superuser == 1)
        {
            $projects = Project::get();
        }
        else
        {
            $project_id = EmployeeWiseProject::where('user_id',$user)->pluck('project_id')->toArray();
            $projects = Project::whereIn('id',$project_id)->get();
        }
        return view('report.ac_head_wise_ledger',compact('projects'));
   
    }

    public function fetch_report(Request $request)
    {

        $data = $request->validate([
            'voucher_from_date' => 'required',
            'voucher_to_date' => 'required',
            'project_id' => 'required',
            'ac_head' => 'required',
        ]);

        $start_date =  $request->voucher_from_date ? Carbon::parse($request->voucher_from_date)->format('Y-m-d') : null; ;
        $end_date =  $request->voucher_to_date ? Carbon::parse($request->voucher_to_date)->format('Y-m-d') : null;;
        $project_id = $request->project_id;

        $head = MasterChartOfAccount::find($request->ac_head);

        $type = $head->account_type;
        $mcoa_id = $request->ac_head;
        $opening_balance = $this->opening_balance($type,$mcoa_id,$start_date,$end_date, $project_id);
        $all_transaction_amounts = $this->asset_balance($type,$mcoa_id,$start_date,$end_date, $project_id);
        

        $company_info = Company::first();
        $project = Project::find($project_id);
        $report_type  = 1;
        $user_name =  auth()->user()->name;
        $data = [
            'project' => $project,
            'mcoa_id'=>$mcoa_id,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'all_transaction_amounts' => $all_transaction_amounts,
            'opening_balance' => $opening_balance,
            'company_info'=> $company_info,
            'report_type'=> $report_type,
            'type'=> $type,
            'user_name' => $user_name,
            'head'=> $head
        ];
        // return view('voucher.download',compact('voucher_info','type'));
         $pdf = DomPDF::loadView('report.ac_head_wise_ledger_view', $data);
         return $pdf->download('Account_Head_Wise_Ledger_Report.pdf');

        return view('report.ac_head_wise_ledger_view',compact('head','type','mcoa_id','start_date','end_date','project','company_info','all_transaction_amounts','opening_balance'));
    }

    public function opening_balance($type,$mcoa_id,$start_date,$end_date, $project_id)
    {
        $project_mcoas = ChartOfAccount::with(['master_coa'=>function($q) use($type){
            $q->where('has_leaf',1)
              ->where('account_type',$type);
          },'master_coa.parent_account'])
         ->where('project_id',$project_id)
         ->where('master_coa_id',$mcoa_id)
         ->whereHas('master_coa',function($q) use($type){
             $q->where('has_leaf',1)
                ->where('account_type',$type);
           })
         ->first();

         $asset_coa = $project_mcoas->pluck('master_coa_id');

         $all_voucher_before_report = Voucher::where('voucher_date','<',$start_date)
                                        ->where('project_id',$project_id)
                                        ->where('status_id',1)
                                        ->pluck('id');
        
         $opening_budget_credit_amounts = VoucherDetail::whereIn('credit_chart_of_accounts_id',$asset_coa)
                                        ->select(DB::raw('credit_chart_of_accounts_id, SUM(credit_amount) as credit_amount'))
                                        ->where('project_id',$project_id)
                                        ->whereIn('voucher_master_id',$all_voucher_before_report)
                                        ->where('credit_chart_of_accounts_id',$mcoa_id)
                                        ->first();

        
        $opening_budget_debit_amounts = VoucherDetail::whereIn('debit_chart_of_accounts_id',$asset_coa)
                                        ->select(DB::raw('debit_chart_of_accounts_id,SUM(debit_amount) as debit_amount'))
                                        ->where('project_id',$project_id)
                                        ->whereIn('voucher_master_id',$all_voucher_before_report)
                                        ->where('debit_chart_of_accounts_id',$mcoa_id)
                                        ->first();


        if( $type == 'ASSETS' || $type == 'EXPENSE' )
        {
            $opening_balance = $project_mcoas->opening_balance + ($opening_budget_debit_amounts->debit_amount - $opening_budget_credit_amounts->credit_amount );    
        }
        else 
        {
            $opening_balance = $project_mcoas->opening_balance + ($opening_budget_credit_amounts->credit_amount - $opening_budget_debit_amounts->debit_amount);              
   
        }

        return  $opening_balance;
    }

    public function asset_balance($type,$mcoa_id,$start_date,$end_date, $project_id)
    {
        
       $all_voucher_between_report = Voucher::whereBetween('voucher_date', [$start_date, $end_date])
                                    ->where('project_id',$project_id)
                                    ->where('status_id',1)
                                    ->pluck('id');

       $all_transaction_amounts = VoucherDetail::with('voucher')
                                    ->where('project_id',$project_id)
                                    ->whereIn('voucher_master_id',$all_voucher_between_report)
                                    ->where(function ($query) use ($mcoa_id) {
                                        $query->where('debit_chart_of_accounts_id',$mcoa_id)
                                            ->orWhere('credit_chart_of_accounts_id',$mcoa_id);
                                    })
                                    ->orderBy('id','desc')
                                    ->get();
      
        
       
        return $all_transaction_amounts;
    }
}

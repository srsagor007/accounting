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

class DailyTransactionReportController extends Controller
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
        return view('report.daily_tranaction_report',compact('projects'));
   
    }

    public function fetch_report(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required',
            'voucher_from_date' => 'required'
        ]);
        $user_name =  auth()->user()->name;
        $start_date =  $request->voucher_from_date ? Carbon::parse($request->voucher_from_date)->format('Y-m-d') : null;
    
        $project_id = $request->project_id;
      
        $all_transaction = $this->all_transaction($start_date , $project_id);
      
        $company_info = Company::first();
        $project = Project::find($project_id);
        $report_type  = 1;
        $type =1;
        $data = [
            'project' => $project,
            'start_date' => $start_date,
            'all_transaction' => $all_transaction,
            'company_info'=> $company_info,
            'report_type'=> $report_type,
            'user_name'=>$user_name
        ];

       
         $pdf = DomPDF::loadView('report.daily_tranaction_report_view', $data);
         return $pdf->download('daily_tranaction_report.pdf');

        return view('report.daily_tranaction_report_view',compact('report_type','type','user_name','start_date','project','company_info','all_transaction'));
    }

    public function all_transaction($start_date, $project_id)
    {
       

        

         $all_transactions = Voucher::with(['voucher_type','voucher_detail.credit_chart_of_account','voucher_detail.debit_chart_of_account'])
                            ->where('project_id',$project_id)
                            ->where('voucher_date',$start_date)
                            ->where('status_id',1)
                            ->get();
        $final_asset = [];
        foreach ( $all_transactions as $key=>  $all_transaction )
            {
                $final_asset[$key]['voucher_date']= $start_date;
                $final_asset[$key]['debit']['voucher_type']= $all_transaction->voucher_type->voucher_type_name;
                $final_asset[$key]['debit']['voucher_no']= $all_transaction->voucher_no;
                foreach($all_transaction->voucher_detail as $voucher_detail)
                {
                    $final_asset[$key]['debit']['debit_head']=  $voucher_detail->debit_chart_of_account->account_name.' - '.$voucher_detail->debit_chart_of_account->account_name;
                    $final_asset[$key]['debit']['debit_amount']= $voucher_detail->debit_amount;
                    $final_asset[$key]['credit']['credit_head']= $voucher_detail->credit_chart_of_account->account_name;
                    $final_asset[$key]['credit']['credit_amount']= $voucher_detail->credit_amount;
                }
                
            }
        //     dd($final_asset);
        // dd($all_transaction->toArray());
         return $final_asset;
    }
}

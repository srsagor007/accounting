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

class BalanceSheetReportController extends Controller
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
      
       
        return view('report.balance_sheet_report',compact('projects'));
   
    }

    public function fetch_report(Request $request)
    {
        $data = $request->validate([
            'voucher_from_date' => 'required'
        ]);
        
        $start_date =  $request->voucher_from_date ? Carbon::parse($request->voucher_from_date)->format('Y-m-d') : null;
        
        $time=strtotime($start_date);
        $month=date("m",$time);
        $year=date("Y",$time);

        if($month >=7 && $month <=12)
        {
            $current_year = $year.'-'.($year+1);
            $last_year = ($year-1).'-'.($year);
        }
        else 
        {
            $current_year = ($year-1).'-'.$year;
            $last_year = ($year-2).'-'.($year-1);
        }
       

        $project_id = $request->project_id;
        $type = 'ASSETS';
        $asset_balance = $this->asset_balance($type,$start_date, $project_id);
        $type = 'LIABILITIES';
        $liabilities_balance = $this->asset_balance($type,$start_date, $project_id);
        
        $type = 'INCOME';
        $income_balance = $this->asset_balance($type,$start_date, $project_id);
        $type = 'EXPENSE';
        $expance_balance = $this->asset_balance($type,$start_date, $project_id);


        $total_opening_balance = 0;  
        $total_liabilities_debit_amount = 0; 
       
        foreach ($expance_balance as $key => $asset) {
            $total_opening_balance = $total_opening_balance +array_sum(array_column($asset, 'opening_balance')) ;
            $total_liabilities_debit_amount = $total_liabilities_debit_amount +array_sum(array_column($asset, 'this_fy')) ;
           
        }


        $total_opening_balance_income = 0;  
        $total_asset_debit_amount = 0; 
         
        foreach ($income_balance as $key => $asset) {
            $total_opening_balance_income = $total_opening_balance_income +array_sum(array_column($asset, 'opening_balance')) ;
            $total_asset_debit_amount = $total_asset_debit_amount +array_sum(array_column($asset, 'this_fy')) ;
        }


       $this_year = $total_asset_debit_amount - $total_liabilities_debit_amount;
       $last_year = $total_opening_balance_income - $total_opening_balance;


        $company_info = Company::first();
        $project = Project::find($project_id);
        $user_name =  auth()->user()->name;
        $data = [
            'project' => $project,
            'start_date' => $start_date,
            'asset_balance' => $asset_balance,
            'liabilities_balance' => $liabilities_balance,
            'current_year'=> $current_year,
            'last_year'=>$last_year,
            'user_name' => $user_name,
            'this_year'=>$this_year,
            'last_year'=> $last_year,
            'company_info'=> $company_info
        ];
       
         $pdf = DomPDF::loadView('report.balance_sheet_report_view', $data);
         return $pdf->download('balance_sheet_report.pdf');

        return view('report.balance_sheet_report_view',compact('user_name','last_year','this_year','last_year','start_date','current_year','project','company_info','asset_balance','liabilities_balance'));
    }

    public function asset_balance($type,$start_date, $project_id)
    {

        $time=strtotime($start_date);
        $month=date("m",$time);
        $year=date("Y",$time);

        if($month >=7 && $month <=12)
        {
            $current_year = $year.'-'.($year+1);
            $last_year = ($year-1).'-'.($year);
            $previous_fy_last_date = date($year.'-06-30');
            $current_fy_first_date = date($year.'-07-01');
        }
        else 
        {
            $current_year = ($year-1).'-'.$year;
            $last_year = ($year-2).'-'.($year-1);
            $previous_fy_last_date = date(($year-1).'-06-30');
            $current_fy_first_date = date(($year-1).'-07-01');
        }


        $project_mcoas = ChartOfAccount::with(['master_coa'=>function($q) use($type){
            $q->where('has_leaf',1)
              ->where('account_type',$type);
          },'master_coa.parent_account'])
         ->where('project_id',$project_id)
         ->whereHas('master_coa',function($q) use($type){
             $q->where('has_leaf',1)
                ->where('account_type',$type);
           })
         ->get()->map( function($row){
             $row->opening_balance_date = $row->opening_balance_date ? Carbon::parse($row->opening_balance_date)->format('d-m-Y') : '';
             return $row;
         });

         $asset_coa = $project_mcoas->pluck('master_coa_id');

         $all_voucher_before_report = Voucher::where('voucher_date','<=',$previous_fy_last_date)
                                                ->where('project_id',$project_id)
                                                ->where('status_id',1)
                                                ->pluck('id');
         $all_voucher_between_report = Voucher::whereBetween('voucher_date', [$current_fy_first_date, $start_date])
                                                ->where('project_id',$project_id)
                                                ->where('status_id',1)
                                                ->pluck('id');

        
         $opening_budget_credit_amounts = VoucherDetail::whereIn('credit_chart_of_accounts_id',$asset_coa)
                                        ->select(DB::raw('credit_chart_of_accounts_id, SUM(credit_amount) as credit_amount'))
                                        ->where('project_id',$project_id)
                                        ->whereIn('voucher_master_id',$all_voucher_before_report)
                                        ->groupBy('credit_chart_of_accounts_id')
                                        ->get()->toArray();

        
        $opening_budget_debit_amounts = VoucherDetail::whereIn('debit_chart_of_accounts_id',$asset_coa)
                                        ->select(DB::raw('debit_chart_of_accounts_id,SUM(debit_amount) as debit_amount'))
                                        ->where('project_id',$project_id)
                                        ->whereIn('voucher_master_id',$all_voucher_before_report)
                                        ->groupBy('debit_chart_of_accounts_id')
                                        ->get()
                                        ->toArray();

        

        $asset_credit_amounts = VoucherDetail::whereIn('credit_chart_of_accounts_id',$asset_coa)
        ->select(DB::raw('credit_chart_of_accounts_id, SUM(credit_amount) as credit_amount'))
        ->whereIn('voucher_master_id',$all_voucher_between_report)
        ->where('project_id',$project_id)
        ->groupBy('credit_chart_of_accounts_id')
        ->get()
        ->toArray();


       $asset_debit_amounts = VoucherDetail::whereIn('debit_chart_of_accounts_id',$asset_coa)
        ->select(DB::raw('debit_chart_of_accounts_id,SUM(debit_amount) as debit_amount'))
        ->where('project_id',$project_id)
        ->whereIn('voucher_master_id',$all_voucher_between_report)
        ->groupBy('debit_chart_of_accounts_id')
        ->get()
        ->toArray();
      
        
         $final_asset = [];
         $new_array = array_column($asset_credit_amounts, 'credit_chart_of_accounts_id');
         $new_array_debit = array_column($asset_debit_amounts, 'debit_chart_of_accounts_id');


         $new_array_opening = array_column($opening_budget_credit_amounts, 'opening_budget_credit_amounts');
         $new_array_debit_opening = array_column($opening_budget_debit_amounts, 'opening_budget_debit_amounts');

         foreach($project_mcoas as $key=> $project_mcoa)
         {
           $opening_balance = $project_mcoa->opening_balance;
           $child_code =  $project_mcoa->master_coa->account_code;
           $child_name =  $project_mcoa->master_coa->account_name;
           $parent_account =  $project_mcoa->master_coa->parent_account->account_name;

            // opening balance Calculate
           if (array_search($project_mcoa->master_coa_id, $new_array_opening) !== FALSE) {
            $key_credit_open = array_keys($new_array_opening, $project_mcoa->master_coa_id);
            $credit_amount_opening = isset($opening_budget_credit_amounts[$key_credit_open[0]]['credit_amount']) ? $opening_budget_credit_amounts[$key_credit_open[0]]['credit_amount']: 0 ;
           } else 
           {
               $credit_amount_opening = 0;
           }

           if (array_search($project_mcoa->master_coa_id, $new_array_debit) !== FALSE) {
               $key_debit_open = array_keys($new_array_debit, $project_mcoa->master_coa_id);
               $debit_amount_opening = isset($opening_budget_debit_amounts[$key_debit_open[0]]['debit_amount']) ? $opening_budget_debit_amounts[$key_debit_open[0]]['debit_amount']: 0 ;
              } else 
              {
                  $debit_amount_opening = 0;
              }


            // time Period balance Calculate

           if (array_search($project_mcoa->master_coa_id, $new_array) !== FALSE) {
             $key_credit = array_keys($new_array, $project_mcoa->master_coa_id);
             $credit_amount = isset($asset_credit_amounts[$key_credit[0]]['credit_amount']) ? $asset_credit_amounts[$key_credit[0]]['credit_amount']: 0 ;
            } else 
            {
                $credit_amount = 0;
            }

            if (array_search($project_mcoa->master_coa_id, $new_array_debit) !== FALSE) {
                $key_debit = array_keys($new_array_debit, $project_mcoa->master_coa_id);
                $debit_amount = isset($asset_debit_amounts[$key_debit[0]]['debit_amount']) ? $asset_debit_amounts[$key_debit[0]]['debit_amount']: 0 ;
               } else 
               {
                   $debit_amount = 0;
               }

           $final_asset[$parent_account][$key]['master_coa_id'] = $project_mcoa->master_coa_id;
           if( $type == 'ASSETS' || $type == 'EXPENSE' )
           {
            $final_asset[$parent_account][$key]['opening_balance'] = $project_mcoa->opening_balance + ($debit_amount_opening-$credit_amount_opening); 
            $final_asset[$parent_account][$key]['this_fy'] = $debit_amount - $credit_amount;
   
           }
           else 
           {
            $final_asset[$parent_account][$key]['opening_balance'] = $project_mcoa->opening_balance + $credit_amount_opening - $debit_amount_opening;
            $final_asset[$parent_account][$key]['this_fy'] = $credit_amount - $debit_amount;
        }
           
        
           $final_asset[$parent_account][$key]['child_code'] = $child_code;
           $final_asset[$parent_account][$key]['child_name'] = $child_name;
         
         }
   
         return $final_asset;
    }
}

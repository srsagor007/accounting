<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChartOfAccount;
use App\Models\MasterChartOfAccount;
use App\Models\Project;
use App\Models\Voucher;
use App\Models\Donor;
use App\Models\Theme;
use App\Models\EmployeeWiseProject;
use App\Models\Company;
use App\Models\VoucherDetail;
use DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade as DomPDF;
use Illuminate\Support\Facades\View;


class ConsolidatedReportController extends Controller
{
    public function __construct()
    {
        view()->share('main_menu', 'Report');
    }

    public function index()
    {
        // $user =  auth()->user()->id;
        // $project_id = EmployeeWiseProject::where('user_id',$user)->pluck('project_id')->toArray();
        $donors = Donor::get();
        $themes = Theme::get();
        
        return view('report.consolidated_report',compact('donors','themes'));
   
    }

    public function fetch_report(Request $request)
    {
        $data = $request->validate([
            'report_type' => 'required',
            'start_date' => 'required',
            'donor_id' => 'required',
            'end_date' => 'required',
            'them_id' => 'required',
            'project_id' => 'required'
        ]);

        if($request->report_type == 1)
        {
            return $this->trial_report($request);
        }
        else 
        {
           return $this->income_report($request);
            
        }
    }
    public function income_report($request)
    {
        
        $start_date =  $request->start_date ? Carbon::parse($request->start_date)->format('Y-m-d') : null;
      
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
       
        $project_id = Project::when($request->donor_id > 0, function ($query) use ($request)
                                    {
                                        return $query->where('donor_id', $request->donor_id);
                                    })
                               ->when($request->them_id > 0, function ($query) use ($request)
                                    {
                                        return $query->where('theme_id', $request->them_id);
                                    })
                                ->when($request->project_id > 0, function ($query) use ($request)
                                    {
                                        return $query->where('id', $request->project_id);
                                    })
                                ->get()
                                ->pluck('id');
     
        $type = 'INCOME';
        $income_balance = $this->asset_balance($type,$start_date, $project_id);
        $type = 'EXPENSE';
        $expance_balance = $this->asset_balance($type,$start_date, $project_id);
        


        $company_info = Company::first();

        if($request->donor_id == 0)
        {
            $donor_name = 'All Donor';
        }
        else 
        {
            $donor = Donor::find($request->donor_id);
            $donor_name = $donor->donor_name;
        }
       
        if($request->them_id == 0)
        {
            $theme_name = 'All Theme';
        }
        else 
        {
            $theme = Theme::find($request->them_id);
            $theme_name = $theme->theme_name;
        }
         
        if($request->project_id == 0)
        {
            $project_name = 'All Project';
        }
        else 
        {
            $project = Project::find($request->project_id);
            $project_name = $project->project_name;
        }
        
        $user_name =  auth()->user()->name;

        $data = [
            'project_name' => $project_name,
            'start_date' => $start_date,
            'income_balance' => $income_balance,
            'expance_balance' => $expance_balance,
            'current_year'=> $current_year,
            'last_year'=>$last_year,
            'donor_name'=>$donor_name,
            'theme_name'=>$theme_name,
            'company_info'=> $company_info,
            'user_name' => $user_name,
            'type'=>2
        ];
       
         $pdf = DomPDF::loadView('report.income_sheet_report_view', $data);
         return $pdf->download('consolidated_income_report.pdf');

        return view('report.income_sheet_report_view',compact('last_year','start_date','current_year','project','company_info','asset_balance','liabilities_balance'));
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

        // dd($current_fy_first_date);
        $project_mcoas = ChartOfAccount::with(['master_coa'=>function($q) use($type){
            $q->where('has_leaf',1)
              ->where('account_type',$type);
          },'master_coa.parent_account'])
         ->whereIn('project_id',$project_id)
         ->whereHas('master_coa',function($q) use($type){
             $q->where('has_leaf',1)
                ->where('account_type',$type);
           })
        ->select(DB::raw('*,SUM(opening_balance) as opening_balance'))
        ->groupBy('master_coa_id')
         ->get();

         $asset_coa = $project_mcoas->pluck('master_coa_id')->toArray();

         $all_voucher_before_report = Voucher::where('voucher_date','<=',$previous_fy_last_date)
         ->whereIn('project_id',$project_id)
         ->where('status_id',1)
         ->pluck('id');
         $all_voucher_between_report = Voucher::whereBetween('voucher_date', [$current_fy_first_date, $start_date])
         ->whereIn('project_id',$project_id)
         ->where('status_id',1)
         ->pluck('id');

        // dd($all_voucher_between_report);
         $opening_budget_credit_amounts = VoucherDetail::whereIn('credit_chart_of_accounts_id',$asset_coa)
                                        ->select(DB::raw('credit_chart_of_accounts_id, SUM(credit_amount) as credit_amount'))
                                        // ->whereIn('project_id',$project_id)
                                        ->whereIn('voucher_master_id',$all_voucher_before_report)
                                        ->groupBy('credit_chart_of_accounts_id')
                                        ->get()
                                        ->toArray();

        
        $opening_budget_debit_amounts = VoucherDetail::whereIn('debit_chart_of_accounts_id',$asset_coa)
                                        ->select(DB::raw('debit_chart_of_accounts_id,SUM(debit_amount) as debit_amount'))
                                        // ->whereIn('project_id',$project_id)
                                        ->whereIn('voucher_master_id',$all_voucher_before_report)
                                        ->groupBy('debit_chart_of_accounts_id')
                                        ->get()
                                        ->toArray();

        

        $asset_credit_amounts = VoucherDetail::whereIn('credit_chart_of_accounts_id',$asset_coa)
        ->select(DB::raw('credit_chart_of_accounts_id, SUM(credit_amount) as credit_amount'))
        ->whereIn('voucher_master_id',$all_voucher_between_report)
        // ->whereIn('project_id',$project_id)
        ->groupBy('credit_chart_of_accounts_id')
        ->get()
        ->toArray();


       $asset_debit_amounts = VoucherDetail::whereIn('debit_chart_of_accounts_id',$asset_coa)
        ->select(DB::raw('debit_chart_of_accounts_id,SUM(debit_amount) as debit_amount'))
        // ->whereIn('project_id',$project_id)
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


    public function trial_report($request)
    {
        $start_date =  $request->start_date ? Carbon::parse($request->start_date)->format('Y-m-d') : null;
        $end_date =  $request->end_date ? Carbon::parse($request->end_date)->format('Y-m-d') : null;

        $project_id = Project::when($request->donor_id > 0, function ($query) use ($request)
                                    {
                                        return $query->where('donor_id', $request->donor_id);
                                    })
                                     ->when($request->them_id > 0, function ($query) use ($request)
                                    {
                                        return $query->where('theme_id', $request->them_id);
                                    })
                                        ->when($request->project_id > 0, function ($query) use ($request)
                                    {
                                        return $query->where('id', $request->project_id);
                                    })
                                ->get()
                                ->pluck('id')
                                ->toArray();

                                
        $type = 'ASSETS';
        $asset_balance = $this->trial_asset_balance($type,$start_date,$end_date, $project_id);
        
        $type = 'LIABILITIES';
        $liabilities_balance = $this->trial_asset_balance($type,$start_date,$end_date, $project_id);
        $type = 'INCOME';
        $income_balance = $this->trial_asset_balance($type,$start_date,$end_date, $project_id);
        $type = 'EXPENSE';
      
        $expance_balance = $this->trial_asset_balance($type,$start_date,$end_date, $project_id);

        $company_info = Company::first();

        if($request->donor_id == 0)
        {
            $donor_name = 'All Donor';
        }
        else 
        {
            $donor = Donor::find($request->donor_id);
            $donor_name = $donor->donor_name;
        }
       
        if($request->them_id == 0)
        {
            $theme_name = 'All Theme';
        }
        else 
        {
            $theme = Theme::find($request->them_id);
            $theme_name = $theme->theme_name;
        }
         
        if($request->project_id == 0)
        {
            $project_name = 'All Project';
        }
        else 
        {
            $project = Project::find($request->project_id);
            $project_name = $project->project_name;
        }
        $report_type =2;
        $user_name =  auth()->user()->name;
        $data = [
            'start_date' => $start_date,
            'end_date' => $end_date,
            'asset_balance' => $asset_balance,
            'liabilities_balance' => $liabilities_balance,
            'income_balance' => $income_balance,
            'expance_balance' => $expance_balance,
            'donor_name'=>$donor_name,
            'theme_name'=>$theme_name,
            'project_name' => $project_name,
            'report_type'=>2,
            'user_name'=> $user_name,
            'company_info'=> $company_info
        ];
        // return view('voucher.download',compact('voucher_info','type'));
        // dd($data);
         $pdf = DomPDF::loadView('report.trial_balance_report_view', $data);
         return $pdf->download('consolidated_trial_balance.pdf');

        return view('report.trial_balance_report_view',compact('end_date','donor_name','theme_name','project_name','start_date','report_type','company_info','asset_balance','liabilities_balance','income_balance','expance_balance'));
    }

    public function trial_asset_balance($type,$start_date,$end_date, $project_id)
    {
        $project_mcoas = ChartOfAccount::with(['master_coa'=>function($q) use($type){
             $q->where('has_leaf',1)
              ->where('account_type',$type);
            },'master_coa.parent_account'])
         ->whereIn('project_id',$project_id)
         ->whereHas('master_coa',function($q) use($type){
             $q->where('has_leaf',1)
                ->where('account_type',$type);
           })
         ->select(DB::raw('*,SUM(opening_balance) as opening_balance'))
         ->groupBy('master_coa_id')
         ->get();


         $asset_coa = $project_mcoas->pluck('master_coa_id')->toArray();
        
        
         $all_voucher_before_report = Voucher::where('voucher_date','<',$start_date)
         ->whereIn('project_id',$project_id)
         ->where('status_id',1)
         ->pluck('id')
         ->toArray();
      
         $all_voucher_between_report = Voucher::whereBetween('voucher_date', [$start_date, $end_date])
         ->whereIn('project_id',$project_id)
         ->where('status_id',1)
         ->get()
         ->pluck('id');
        
         $opening_budget_credit_amounts = VoucherDetail::whereIn('credit_chart_of_accounts_id',$asset_coa)
                                        ->select(DB::raw('credit_chart_of_accounts_id, SUM(credit_amount) as credit_amount'))
                                        
                                        ->whereIn('voucher_master_id',$all_voucher_before_report)
                                        ->groupBy('credit_chart_of_accounts_id')
                                        ->get()->toArray();

        
        $opening_budget_debit_amounts = VoucherDetail::whereIn('debit_chart_of_accounts_id',$asset_coa)
                                        ->select(DB::raw('debit_chart_of_accounts_id,SUM(debit_amount) as debit_amount'))
                                        
                                        ->whereIn('voucher_master_id',$all_voucher_before_report)
                                        ->groupBy('debit_chart_of_accounts_id')
                                        ->get()
                                        ->toArray();

        

        $asset_credit_amounts = VoucherDetail::whereIn('credit_chart_of_accounts_id',$asset_coa)
        ->select(DB::raw('credit_chart_of_accounts_id, SUM(credit_amount) as credit_amount'))
        ->whereIn('voucher_master_id',$all_voucher_between_report)
        ->whereIn('project_id',$project_id)
        ->groupBy('credit_chart_of_accounts_id')
        ->get()
        ->toArray();


       $asset_debit_amounts = VoucherDetail::whereIn('debit_chart_of_accounts_id',$asset_coa)
        ->select(DB::raw('debit_chart_of_accounts_id,SUM(debit_amount) as debit_amount'))
        ->whereIn('project_id',$project_id)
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
            $final_asset[$parent_account][$key]['closing_balance'] = ($project_mcoa->opening_balance + $debit_amount_opening-$credit_amount_opening )+ $debit_amount - $credit_amount;
   
           }
           else 
           {
            $final_asset[$parent_account][$key]['opening_balance'] = $project_mcoa->opening_balance + $credit_amount_opening - $debit_amount_opening;
            $final_asset[$parent_account][$key]['closing_balance'] = ($project_mcoa->opening_balance + $credit_amount_opening - $debit_amount_opening )+($credit_amount_opening - $debit_amount_opening);
   
           }
           
           $final_asset[$parent_account][$key]['credit_amount_opening'] = $credit_amount_opening;
           $final_asset[$parent_account][$key]['debit_amount_opening'] = $debit_amount_opening;
           $final_asset[$parent_account][$key]['child_code'] = $child_code;
           $final_asset[$parent_account][$key]['child_name'] = $child_name;
           $final_asset[$parent_account][$key]['credit_amount'] = $credit_amount;
           $final_asset[$parent_account][$key]['debit_amount'] = $debit_amount;
         }
    //    dd($final_asset);
         return $final_asset;
    }
}

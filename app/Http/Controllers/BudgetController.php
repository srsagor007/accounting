<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeWiseProject;
use App\Models\ChartOfAccount;
use App\Models\MasterChartOfAccount;
use App\Models\Project;
use Carbon\Carbon;
use App\Models\ProjectBudget;
use App\Models\ProjectBudgetDetail;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use App\Services\FileUploadService;
use Illuminate\Http\Response;

class BudgetController extends Controller
{
    public function index()
    {
        // $user =  auth()->user()->id;
        // $project_id = EmployeeWiseProject::where('user_id',$user)->pluck('project_id')->toArray();
        $projects = Project::get();
        return view('settings.balance.budget_index',compact('projects'));
    }

    public function create()
    {
        $projects = Project::get();
        return view('settings.balance.budget',compact('projects'));
    }

    public function project_budget_get()
    {
        $project_budgets = ProjectBudget::with('project')->get();
        $canEdit = auth()->user()->can('user-update');
        $result = DataTables::of($project_budgets)
            ->addIndexColumn()
            ->editColumn('budget_year', function ($row) {
                return $row->budget_year == 1 ? 'July - June' : 'January - December' ;
            })
            ->editColumn('amount', function ($row) {
                return number_format($row->amount) ;
            })
            ->editColumn('start_date', function ($row) {
                return $row->start_date->format('Y-m-d') ;
            })
            ->editColumn('end_date', function ($row) {
                return $row->end_date->format('Y-m-d') ;
            })
            ->addColumn('action', function ($row) use ($canEdit) {
                $btn = '';
                if ($canEdit) {
                    $btn .= '<a href="' . route('transactions.project_budget_edit', ['project_budget_id' => $row->id]) . '"
                        class="btn btn-sm btn-alt-info mr-1"
                        title="Edit"><i class="fa fa-fw fa-pen"></i></a>';
                }
               
                return $btn;
            })
            ->rawColumns(['action', 'name', 'photo', 'status','is_active'])
            ->make(true);
        return $result;
    }

    public function edit($budget_id)
    {
        $project_budgets = ProjectBudget::with('budget_detail.ChartOfAccount.master_coa.parent_account')
                                        ->find($budget_id); 
        $all_c_o_a =  $project_budgets['budget_detail']->pluck('chart_of_account_id');
        $project_mcoa = ChartOfAccount::with([
            'master_coa'=> function($q) {
                $q->where('has_leaf',1);
            },
            'master_coa.parent_account'
          ])
        ->where('project_id',$project_budgets['project_id'])
        ->whereHas('master_coa',function($q){
             $q->where('has_leaf',1);
           })
        ->whereNotIn('id',$all_c_o_a)
         ->get()->map( function($row){
             $row->opening_balance_date = $row->opening_balance_date ? Carbon::parse($row->opening_balance_date)->format('d-m-Y') : '';
             return $row;
         });
   
        
         $projects = Project::get();
         return view('settings.balance.budget_edit',compact('projects','project_budgets','project_mcoa'));
        
    }

    public function project_budget($projectId)
    {
        $project_mcoa = ChartOfAccount::with(['master_coa'=>function($q){
                                           $q->where('has_leaf',1);
                                         },'master_coa.parent_account'])
                                        ->where('project_id',$projectId)
                                        ->whereHas('master_coa',function($q){
                                            $q->where('has_leaf',1);
                                          })
                                        ->get()->map( function($row){
                                            $row->opening_balance_date = $row->opening_balance_date ? Carbon::parse($row->opening_balance_date)->format('d-m-Y') : '';
                                            return $row;
                                        });

        
        return response()->json($project_mcoa);
    }
    
    public function project_budget_store(Request $request)
    {
     
        $from = $request->start_date ? Carbon::parse($request->start_date)->format('Y-m-d') : null;
        $to = $request->end_date ? Carbon::parse($request->end_date)->format('Y-m-d') : null;


        $count_input = ProjectBudget::whereBetween('start_date', [$from, $to])
                                    ->OrwhereBetween('end_date', [$from, $to])
                                    ->where('project_id',$request->project_id)
                                    ->count();

        if( $count_input > 0)
        {
            return redirect()->route('transactions.project_budget_create')->withError('On Same Date ranage Already Budget Saved');  
        }

        $user =  auth()->user();
        $project_budget['project_id'] = $request->project_id;
        $project_budget['company_id'] = 1;
        $project_budget['created_by'] = $user->id;
        $project_budget['budget_year'] = $request->budget_year;
        $project_budget['debit_amount'] = $request->debit_amount;
        $project_budget['credit_amount'] = $request->credit_amount;
        $project_budget['amount'] = $request->credit_amount -  $request->debit_amount;
        $project_budget['date'] = date('Y-m-d');
        $project_budget['start_date'] = $request->start_date ? Carbon::parse($request->start_date)->format('Y-m-d') : null;
        $project_budget['end_date'] = $request->end_date ? Carbon::parse($request->end_date)->format('Y-m-d') : null;

        try {
            DB::beginTransaction();
            $project_budget_id = ProjectBudget::create($project_budget)->id;
            
            $data = [];
            foreach($request->single_debit_amount as $key=> $debit_amount)
            {
    
                $voucher_detail['project_budget_id'] = $project_budget_id;
                $voucher_detail['chart_of_account_id'] = $request->chart_of_accounts[$key];
                $voucher_detail['debit_amount'] = $debit_amount;
                $voucher_detail['credit_amount'] = $request->single_credit_amount[$key];
                $voucher_detail['amount'] = $request->single_credit_amount[$key] - $debit_amount ;
                array_push($data , $voucher_detail);
               
            }
            
            $voucher = ProjectBudgetDetail::insert($data);
           
            DB::commit();
            return redirect()->route('transactions.project_budget_index')->withSuccess('Project Budget Add Sucessfully'); 
            } catch (\Throwable $th) {
                DB::rollBack();
               
            }
       
    }
    public function project_budget_update(Request $request , $project_budget_id)
    {

       
        $from = $request->start_date ? Carbon::parse($request->start_date)->format('Y-m-d') : null;
        $to = $request->end_date ? Carbon::parse($request->end_date)->format('Y-m-d') : null;

        $count_input = ProjectBudget::whereBetween('start_date', [$from, $to])
                                    ->OrwhereBetween('end_date', [$from, $to])
                                    ->where('project_id',$request->project_id)
                                    ->where('id',$project_budget_id)
                                    ->count();

        $user =  auth()->user();
        $project_budget['budget_year'] = $request->budget_year;
        $project_budget['debit_amount'] = $request->debit_amount;
        $project_budget['credit_amount'] = $request->credit_amount;
        $project_budget['amount'] = $request->credit_amount -  $request->debit_amount;
        $project_budget['start_date'] = $request->start_date ? Carbon::parse($request->start_date)->format('Y-m-d') : null;;
        $project_budget['end_date'] = $request->end_date ? Carbon::parse($request->end_date)->format('Y-m-d') : null;
        try {
            DB::beginTransaction();
            $project_budget = ProjectBudget::where('id', $project_budget_id)->update($project_budget);
            $data = [];
            foreach($request->debit_amount_single as $key=> $debit_amount)
            {
                $voucher_detail['project_budget_id'] = $project_budget_id;
                $voucher_detail['chart_of_account_id'] = $request->chart_of_accounts[$key];
                $voucher_detail['debit_amount'] = $debit_amount;
                $voucher_detail['credit_amount'] = $request->credit_amount_single[$key];
                $voucher_detail['amount'] = $request->credit_amount_single[$key] - $debit_amount ;
                array_push($data , $voucher_detail);
            }
            $delete = ProjectBudgetDetail::where('project_budget_id', $project_budget_id)->delete();
            $voucher = ProjectBudgetDetail::insert($data);
            DB::commit();
            return redirect()->route('transactions.project_budget_index')->withSuccess('Project Budget Update Sucessfully'); 
            } catch (\Throwable $th) {
                DB::rollBack();
               
            }
       
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeWiseProject;
use App\Models\ChartOfAccount;
use App\Models\MasterChartOfAccount;
use App\Models\Project;
use App\Models\Voucher;
use Carbon\Carbon;

class OpeningBalanceController extends Controller
{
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
        return view('settings.balance.opening_balance',compact('projects'));
    }

    public function opening_blance($projectId)
    {
        $project_mcoa = ChartOfAccount::with([
            'master_coa' => function($q) {
                $q->where('has_leaf', 1);
            },
            'master_coa.parent_account'
        ])
        ->where('project_id', $projectId)
        ->whereHas('master_coa', function($q) {
            $q->where('has_leaf', 1)
              ->orderBy('account_code', 'asc');
        })
        ->get()
        ->map(function($row) {
            $row->opening_balance_date = $row->opening_balance_date 
                ? Carbon::parse($row->opening_balance_date)->format('d-m-Y') 
                : '';
            return $row;
        });
    
        foreach ($project_mcoa as &$project) {
            $original_code = $project->master_coa->account_code;
            $project['account_code'] = str_pad(substr($original_code, 0, 5), 5, '0', STR_PAD_LEFT);
        }
        
        $project_mcoa = $project_mcoa->toArray();
        
        // Sort the array using usort without converting to integers
        usort($project_mcoa, function ($a, $b) {
            // Ensure both are treated as strings
            return strcmp((string)$a['account_code'], (string)$b['account_code']);
        });
        
        return response()->json($project_mcoa);
    }
    
    public function opening_balance_store(Request $request)
    {
        if( $request->is_update == 0)
        {
            $data = $request->validate([
                'opening_balance_date' => 'required',
            ]);

            $opening_balance_date =  $request->opening_balance_date ? Carbon::parse($request->opening_balance_date)->format('Y-m-d') : null;
            //validate If Vouchar is already exist
            $count = Voucher::where('voucher_date','<=',$opening_balance_date)->where('project_id',$request->project_id)->count();
        
            if($count > 0)
            {
                return redirect()->route('transactions.openingbalance')->withError( 'There are created vouchers for this project before '.$opening_balance_date.'. Please delete all the previous vouchers before adding the Opening Balance');   
            } 
        } elseif( $request->is_update == 1 ){

            $voucher = Voucher::where('project_id',$request->project_id)->first();

            if($voucher && Carbon::parse($voucher->voucher_date)->format('Y-m-d') != Carbon::parse($request->opening_balance_date)->format('Y-m-d')){
                //TODO: Check Opening Balance date
                //return redirect()->route('transactions.openingbalance')->withError( 'Date Can not be changed while updating balance');   
            }
        }
        

        $all_entry = [];
        foreach($request->coa_id as $key=> $coa_id )
        {
            if($request->opening_balance_date && $request->is_update == 0)
            {
                $data['opening_balance_date'] = $request->opening_balance_date ? Carbon::parse($request->opening_balance_date)->format('Y-m-d') : null;
            }
            $data['debit_amount'] = $request->debit_amount[$key];
            $data['credit_amount'] = $request->credit_amount[$key];
            $data['opening_balance'] = $request->opening_balance[$key];
           
            $id = ChartOfAccount::where('id', $coa_id)
                                 ->update($data);
            
        }
        return redirect()->route('transactions.openingbalance')->withSuccess('Opening Balance Update Successfully'); 
       
    }
}

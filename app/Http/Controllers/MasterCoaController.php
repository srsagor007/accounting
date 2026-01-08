<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterChartOfAccount;
use App\Models\Project;
use App\Models\ChartOfAccount;
use App\Models\VoucherDetail;
use Illuminate\Support\Facades\View;
use DB;


class MasterCoaController extends Controller
{
    public function __construct()
    {
        View::share('main_menu', 'Chart Of Accounts');
    }

    public function index()
    {
        $parent_heads = MasterChartOfAccount::where('is_active',1)->where('has_leaf',0)->get();
        $chart_of_accounts = MasterChartOfAccount::with('child_account.child_account.child_account.child_account.child_account.child_account.child_account.child_account')
                            ->where('is_active',1)
                            ->where('parent_coa_id',null)
                            ->get();
        
        return view('settings.mcoa.index',compact('parent_heads','chart_of_accounts'));
    }

    public function store(Request $request)
    {

        $data = $request->validate([
            'account_name' => 'string|required',
            'parent_coa_id' => 'string|required',
            'payment_type_id' => 'required',
            'has_leaf'=>'nullable'
        ]);
        $data['has_leaf'] = isset($data['has_leaf']) ? $data['has_leaf'] == 'on' ? 1 : 0 : 0;
        $parent_info = MasterChartOfAccount::find($data['parent_coa_id']);

        $count = MasterChartOfAccount::where('parent_coa_id',$data['parent_coa_id'])->count();
        if( $count == 0 )
        {
            $next_number = $count +1;
            if($next_number < 10)
            {
                $final_number = '0'.$next_number;
            }
            else 
            {
                $final_number = $next_number; 
            }
            $code = $parent_info['account_code'].$final_number;
        }
        else 
        {
            $last_count = MasterChartOfAccount::where('parent_coa_id',$data['parent_coa_id'])->max('account_code');
            $code = $last_count +1;
        }
       


        $data['account_code'] =$code;
        $data['account_type']= $parent_info['account_type'];
        $data['created_by']= auth()->user()->id;
        $data['company_id'] = 1;
        
        try {
            $mcoa = MasterChartOfAccount::create($data);
            return redirect()->route('mastercoa.index')->withSuccess('Master Chart Of Accounts Head created successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withError($e->getMessage())->withInput($request->all());
        }
    }

    public function update(Request $request , $id)
    {
        $data = $request->validate([
            'account_name' => 'string|required',
            'payment_type_id' => 'required'
        ]);

        if(MasterChartOfAccount::where('parent_coa_id','=',$id)->count() == 0)
        {
            if(VoucherDetail::where('credit_chart_of_accounts_id','=',$id)->orWhere('debit_chart_of_accounts_id','=',$id)->count() == 0)
            {
                $data['has_leaf'] =  $request->has_leaf && $request->has_leaf == 'on' ? 1 : 0 ;
            }
        }



        try {
            $update_mcoa = MasterChartOfAccount::where('id', $id)->update($data);
            return redirect()->route('mastercoa.index')->withSuccess('Master Chart Of Accounts Head Update successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withError($e->getMessage())->withInput($request->all());
        }
       
    }

    public function destroy($id)
    {
        
        try {
            MasterChartOfAccount::find($id)->delete();
            return redirect()->route('mastercoa.index')->withSuccess('Master Chart Of Account Delete successfully');
        }
        catch (\Throwable $e) {
            DB::rollBack();
            return back()->withError('Cannot Delete Child Data Available');
        }
       
    }

    public function project_index()
    {
        
        $projects = Project::get();
        $chart_of_accounts = MasterChartOfAccount::with('child_account.child_account.child_account.child_account.child_account.child_account.child_account.child_account')
                            ->where('is_active',1)->where('parent_coa_id',null)
                            ->get();

        
        
        return view('settings.mcoa.project_index',compact('chart_of_accounts','projects'));
    }

    public function project_store(Request $request)
    {
       
         $user =  auth()->user();
         try {
         DB::beginTransaction();
         $credit_chart_of_accounts = VoucherDetail::where('project_id',$request->project_id)->pluck('credit_chart_of_accounts_id')->toArray();
         $debit_chart_of_accounts = VoucherDetail::where('project_id',$request->project_id)->pluck('debit_chart_of_accounts_id')->toArray();
         $voucher_added_array =  array_merge($credit_chart_of_accounts,$debit_chart_of_accounts);
         $id_open =  ChartOfAccount::where('project_id',$request->project_id)
                        ->where(function ($query) {
                            $query->where('credit_amount','!=',null)
                                ->orWhere('debit_amount','!=',null)
                                ->orWhere('opening_balance','!=',null);
                        })
                        ->pluck('master_coa_id')
                        ->toArray();

        $voucher_added_array =  array_merge($voucher_added_array,$id_open); 
         $count =  ChartOfAccount::where('project_id',$request->project_id)
                        ->WhereNotIn('master_coa_id',$voucher_added_array)
                        ->where('credit_amount',null)
                        ->where('debit_amount',null)
                        ->where('opening_balance',null)
                        ->delete();

        // $voucher_mcoa = ChartOfAccount::where('project_id',$request->project_id)->pluck('master_coa_id')->toArray();
     
        $get_ids = array_diff($request->master_coa_id,$voucher_added_array);
        $array_data = [];
        foreach($get_ids as $get_id )
        {
            $data['project_id'] = $request->project_id;
            $data['master_coa_id'] = $get_id;
            $data['created_by'] = $user->id;
            $data['updated_by'] = $user->id;
            array_push($array_data,$data);
        }
        ChartOfAccount::insert($array_data);
        // dd($array_data);
        //  dd($voucher_added_array);
        //  $master_coa_id = ChartOfAccount::where('project_id',$projectId)->pluck('master_coa_id')->toArray();
        // $model = Project::with('project_wise_moca')->find($request->project_id);
        // $model->project_wise_moca()->sync($request->master_coa_id);
        DB::commit();
        return back()->withSuccess("Project Assign Successfully created.");
        }
        catch (\Throwable $e) {
            DB::rollBack();
            return back()->withError('Cannot Delete Child Data Available');
        }
    }

    public function projectMoc($projectId)
    {
        $this->data['master_coa_id'] = ChartOfAccount::where('project_id',$projectId)->pluck('master_coa_id')->toArray();
        return response()->json($this->data['master_coa_id']);
    }

    public function projectDebitAccount($projectId)
    {
        $master_coa_id = ChartOfAccount::where('project_id',$projectId)->pluck('master_coa_id')->toArray();
        $all_moca = MasterChartOfAccount::whereIn('id',$master_coa_id)
                            ->where('has_leaf',1)
                            // ->whereIn('parent_coa_id',[9,12])
                            ->get();
        $html = '<option >-Select-</option>';
                      
        if($all_moca->count())
            {
                foreach($all_moca as $row) 
                {
                    $html .= '<option value="'.$row->id.'">'.$row->account_name.'-'.$row->account_code. ' ( '. $row->account_type .' ) </option>';
                }
            }                    
        return response()->json($html);
    }
    public function projectCreditAccount($projectId)
    {
        $master_coa_id = ChartOfAccount::where('project_id',$projectId)->pluck('master_coa_id')->toArray();
        $all_moca = MasterChartOfAccount::whereIn('id',$master_coa_id)
                            ->where('has_leaf',1)
                            // ->whereNotIn('parent_coa_id',[9,12])
                            ->get();
        $html = '<option >-Select-</option>';
                      
        if($all_moca->count())
            {
                foreach($all_moca as $row) 
                {
                    $html .= '<option value="'.$row->id.'">'.$row->account_name.'-'.$row->account_code.' ( '. $row->account_type .' ) </option>';
                }
            }                    
        return response()->json($html);
    }

    public function getMocaDetail($mocaId)
    {
        $moca_deatail = MasterChartOfAccount::find($mocaId);
        if($moca_deatail->payment_type_id == 3)
        {
            $is_bank = 1;
        }
        else 
        {
            $is_bank = 0;
        }
        return response()->json($is_bank);
    }

    public function projectMocList($projectId)
    {
        $this->data['master_coa_id'] = ChartOfAccount::where('project_id',$projectId)->get();
        return response()->json($this->data['master_coa_id']);
    }

    public function projectMoCDrop($projectId)
    {
        $master_coa_id = ChartOfAccount::where('project_id',$projectId)->pluck('master_coa_id')->toArray();
        $all_moca = MasterChartOfAccount::whereIn('id',$master_coa_id)
                            ->where('has_leaf',1)
                            ->get();
        $html = '<option value=" ">-Select-</option>';
                      
        if($all_moca->count())
            {
                foreach($all_moca as $row) 
                {
                    $html .= '<option value="'.$row->id.'">'.$row->account_name.'-'.$row->account_code.'</option>';
                }
            }                    
        return response()->json($html);
    }

    public function project_selected_coa($projectId)
    {
        $chart_of_accounts_new = MasterChartOfAccount::with('child_account.child_account.child_account.child_account.child_account.child_account.child_account.child_account')
        ->where('is_active',1)
        ->where('parent_coa_id',null)
        ->get();

        $selected_moc = ChartOfAccount::with('master_coa')
                        ->where('project_id',$projectId)
                        ->pluck('master_coa_id')
                        ->toArray();  

        // $selected_moc = MasterChartOfAccount::whereIn('id',$selected_moc)->where('has_leaf',1)->pluck('id')->toArray();

        $all_parent = MasterChartOfAccount::whereIn('id',$selected_moc)->pluck('parent_coa_id')->toArray();
       
       
        $all_parent_2 = MasterChartOfAccount::whereIn('id',$all_parent)->pluck('parent_coa_id')->toArray();
       
        $all_parent_3 = MasterChartOfAccount::whereIn('id',$all_parent_2)->pluck('parent_coa_id')->toArray();
       
        $all_parent_4 = MasterChartOfAccount::whereIn('id',$all_parent_3)->pluck('parent_coa_id')->toArray();
     
        $all_parent_3 =array_merge($all_parent_3,$all_parent_4);
       
        $all_parent_2 =array_merge($all_parent_2,$all_parent_3);
       
        $all_parent_fixed = [1,2,3,4];

        $all_parent =array_merge($all_parent,$all_parent_2);
        $all_parent =array_merge($all_parent,$all_parent_fixed);
        
        $selected_moc =array_merge($selected_moc,$all_parent);

        foreach($chart_of_accounts_new as $key0 => $chart_of_account)
        {

            if(count($chart_of_account->child_account) > 0 && in_array( $chart_of_account->id ,$selected_moc)  )
            {
                foreach($chart_of_account->child_account as $key=> $child_account_1)
                {
                    if(count($child_account_1->child_account) > 0  && in_array( $child_account_1->id ,$selected_moc) )
                    {
                        foreach($child_account_1->child_account as $key1=> $child_account_2)
                        {
                        
                         if(count($child_account_2->child_account) > 0  && in_array( $child_account_2->id ,$selected_moc))
                            {
                                foreach($child_account_2->child_account as $key2=> $child_account_3)
                                {
                                    
                                    if(count($child_account_3->child_account) > 0  && in_array( $child_account_3->id ,$selected_moc))
                                    {
                                        foreach($child_account_3->child_account as $key3=> $child_account_4)
                                        {
                                            if(count($child_account_4->child_account) > 0 && in_array( $child_account_4->id ,$selected_moc))
                                            {
                                                foreach($child_account_4->child_account as $key4=> $child_account_5)
                                                {
                                                    if(count($child_account_5->child_account) > 0 && in_array( $child_account_5->id ,$selected_moc))
                                                    {
                                                        foreach($child_account_5->child_account as $key5=> $child_account_6)
                                                        {
                                                            if(count($child_account_6->child_account) > 0 && in_array( $child_account_6->id ,$selected_moc) )
                                                                {
                                                                    foreach($child_account_6->child_account as $key6=> $child_account_7)
                                                                    {
                                                                        if(in_array($child_account_7->id ,$selected_moc))
                                                                        {
                                                                            unset($child_account_7->child_account[$key6]);
                                                                        }
                                                                        else 
                                                                        {
                                                                            
                                                                            unset($child_account_6->child_account[$key6]);
                                                                        }
                                                                    }
                                                                }
                                                                else 
                                                                {
                                                                    if(in_array($child_account_6->id , $selected_moc))
                                                                    {

                                                                    }
                                                                    else 
                                                                    {
                                                                        unset($child_account_5->child_account[$key5]);
                                                                    }
                                                                }
                                                        }
                                                    }
                                                    else 
                                                    {
                                                        if(in_array($child_account_5->id , $selected_moc ))
                                                        {

                                                        }
                                                        else 
                                                        {
                                                            unset($child_account_4->child_account[$key4]); 
                                                        }
                                                    }
                                                }
                                            }
                                            else 
                                            {
                                                if(in_array($child_account_4->id , $selected_moc))
                                                {

                                                }
                                                else 
                                                {
                                                // unset 
                                                unset($child_account_3->child_account[$key3]); 
                                                }
                                            }
                                        }
                                    }
                                    else 
                                    {
                                        if(in_array($child_account_3->id , $selected_moc ))
                                            {
                                                
                                            }
                                        else 
                                        {
                                            unset($child_account_2->child_account[$key2]); 
                                        
                                        }
                                    }
                                }
                                
                            }
                            else 
                            {
                                if(in_array($child_account_2->id ,$selected_moc ))
                                    {

                                    }
                                    else 
                                    {
                                        unset($child_account_1->child_account[$key1]); 
                                    }
                            }
                        }

                
                    }
                    else 
                    {
                        if(in_array( $child_account_1->id ,$selected_moc))
                        {

                        }
                        else 
                        {
                            
                            unset($chart_of_account->child_account[$key]); 
                        }
                    }

                }

            }
            else 
            {
            
            unset($chart_of_accounts_new[$key0]); 
            }

        }

       
        echo view('settings.mcoa.already_add',compact('chart_of_accounts_new'));
        die;

        // echo $abc;
        // die;
        return response()->json(['test'=>$abc]);
    }
}

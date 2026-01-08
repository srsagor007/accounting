<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeWiseProject;
use App\Models\BranchWiseProject;
use App\Models\MasterChartOfAccount;
use App\Models\ChartOfAccount;
use App\Models\Role;
use App\Models\User;
use App\Models\Project;
use App\Models\Voucher;
use App\Models\Company;
use App\Models\VoucherDetail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade as DomPDF;
use Illuminate\Support\Facades\View;
use App\Services\FileUploadService;


class VoucherController extends Controller
{
    public $fileUploadService;
    public $is_arroval_need;
    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
        $company_info = Company::first();
        $this->is_arroval_need = $company_info->is_voucher_approve;
        View::share('main_menu', 'Voucher');
    }


    public function index(Request $request)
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
       
        $voucher_lists=[];
        if($request->has('project_id'))
        {
            $voucher_lists = Voucher::with(['project','voucher_type'])
                                        ->when($request->project_id, function ($query) use ($request)
                                        {
                                            return $query->where('project_id', $request->project_id);
                                        })
                                        ->when($request->voucher_type, function ($query) use ($request)
                                        {
                                            return $query->where('voucher_type_id', $request->voucher_type);
                                        })
                                        ->when($request->voucher_from_date, function ($query) use ($request)
                                        {
                                           $voucher_from_date = $request->voucher_from_date ? Carbon::parse($request->voucher_from_date)->format('Y-m-d') : null;
                                            return $query->where('voucher_date', '>=',$voucher_from_date);
                                        })
                                        ->when($request->voucher_to_date, function ($query) use ($request)
                                        {
                                            $voucher_to_date = $request->voucher_to_date ? Carbon::parse($request->voucher_to_date)->format('Y-m-d') : null;
                                            return $query->where('voucher_date','<=',$voucher_to_date);
                                        })
                                        ->orderBy('id','desc')
                                        ->get();
        }
        return view('voucher.index',compact('projects','voucher_lists','request'));
    }
    public function ReceiptVoucher(Request $request)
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
       $project_id = 0;
       
       return view('voucher.receipt_voucher',compact('projects','project_id'));
      
    }

    public function ReceiptVoucherStore(Request $request)
    {
       
        $project = Project::find($request->project_id);
        $user =  auth()->user();
        $count = Voucher::where('voucher_type_id',1)->count();
        if($count <= 8)
        {
            $voucher_no = $project->project_code.'-RV-00'.($count+1);
        }
        else if ($count >= 9 && $count <= 98 )
        {
            $voucher_no = $project->project_code.'-RV-0'.($count+1);
        }
        else 
        {
            $voucher_no = $project->project_code.'-RV-'.($count+1); 
        }
        
        $voucher_info['amount_in_words'] = number_to_word($request->total_amount);
        $voucher_info['branch_id'] = $user->branch_id;
        $voucher_info['company_id'] = 1;
        $voucher_info['created_by'] = $user->id;
        $voucher_info['particulars'] = $request->global_narration;
        $voucher_info['project_id'] = $request->project_id;
        $voucher_info['ref_transaction_no'] = 0;
        $voucher_info['status_id'] = $this->is_arroval_need;
        $voucher_info['voucher_amount'] = $request->total_amount;
        $voucher_info['voucher_date'] =  $request->voucher_date ? Carbon::parse($request->voucher_date)->format('Y-m-d') : null;
        $voucher_info['voucher_status_id'] = 1;
        $voucher_info['voucher_no'] = $voucher_no;
        $voucher_info['voucher_type_id'] = 1;

        if (request()->has('supporting_file')) {
            $filePath = null;
            $filePath = $this->fileUploadService->uploadImage('supporting_file', 'voucher');
            $voucher_info['supporting_file'] = $filePath;
        }



        try {
        DB::beginTransaction();
        $parent_voucher = Voucher::create($voucher_info)->id;
        
        $data = [];
        foreach($request->debit_id as $key=> $debit_id)
        {

        
            $voucher_detail['branch_id'] = $user->branch_id;
            $voucher_detail['company_id'] = 1;
            $voucher_detail['created_by'] = $user->id;
            $voucher_detail['debit_chart_of_accounts_id'] = $debit_id;
            $voucher_detail['credit_chart_of_accounts_id'] = $request->credit_id[$key];
            $voucher_detail['credit_amount'] = $request->voucher_amount[$key];
            $voucher_detail['debit_amount'] = $request->voucher_amount[$key];
            $voucher_detail['particulars'] = $request->narration[$key];
            $voucher_detail['recived_from'] = $request->recived_from[$key];
            $voucher_detail['project_id'] = $request->project_id;
            $voucher_detail['bank_branch_name'] = '';
            $voucher_detail['bank_name'] = '';
            $voucher_detail['cheque_date'] = isset($request->cheque_date[$key]) ? Carbon::parse($request->cheque_date[$key])->format('Y-m-d') : null;
            $voucher_detail['cheque_number'] = $request->cheque_number[$key];
            $voucher_detail['cheque_type'] = $request->cheque_type[$key];
            $voucher_detail['status_id'] = 1;
            $voucher_detail['updated_by'] = $user->id;
            $voucher_detail['voucher_master_id'] = $parent_voucher; 
           
            $voucher = VoucherDetail::create($voucher_detail);
            
        }
        // dd($data);
         $project_id = $request->project_id;

         DB::commit();

         $voucherId = $parent_voucher;
         $url = route('voucher.voucher_detail', ['voucher_id' => $voucherId]);
    
         return redirect($url)->with('success', 'Voucher Created Successfully!');

        // return redirect()->route('transactions.receipt-voucher')
        //                 ->withSuccess('Voucher Created Successfully')
        //                 ->with('project_id',$project_id); 

        } catch (\Throwable $th) {
            DB::rollBack();
           
        }

    }

    public function PaymentVoucher()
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
       return view('voucher.payment_voucher',compact('projects'));
      
    }

    public function PaymentVoucherStore(Request $request)
    {
        
        $project = Project::find($request->project_id);

        $user =  auth()->user();
        $count = Voucher::where('voucher_type_id',2)->count();
        if($count <= 8)
        {
            $voucher_no = $project->project_code.'-PV-00'.($count+1);
        }
        else if ($count >= 9 && $count <= 98 )
        {
            $voucher_no = $project->project_code.'-PV-0'.($count+1);
        }
        else 
        {
            $voucher_no = $project->project_code.'-PV-'.($count+1); 
        }
        
        $voucher_info['amount_in_words'] =  number_to_word($request->total_amount);;
        $voucher_info['branch_id'] = $user->branch_id;
        $voucher_info['company_id'] = 1;
        $voucher_info['created_by'] = $user->id;
        $voucher_info['particulars'] = $request->global_narration;
        $voucher_info['project_id'] = $request->project_id;
        $voucher_info['ref_transaction_no'] = 0;
        $voucher_info['status_id'] = $this->is_arroval_need;
      
        $voucher_info['voucher_amount'] = $request->total_amount;
        $voucher_info['voucher_date'] =  $request->voucher_date ? Carbon::parse($request->voucher_date)->format('Y-m-d') : null;
        $voucher_info['voucher_status_id'] = 1;
        $voucher_info['voucher_no'] = $voucher_no;
        $voucher_info['voucher_type_id'] = 2; //2 for payment voucher

        if (request()->has('supporting_file')) {
            $filePath = null;
            $filePath = $this->fileUploadService->uploadImage('supporting_file', 'voucher');
            $voucher_info['supporting_file'] = $filePath;
        }

        try {
        DB::beginTransaction();
        $parent_voucher = Voucher::create($voucher_info)->id;
        
        $data = [];
        foreach($request->debit_id as $key=> $debit_id)
        {
            $voucher_detail['branch_id'] = $user->branch_id;
            $voucher_detail['company_id'] = 1;
            $voucher_detail['created_by'] = $user->id;
            $voucher_detail['debit_chart_of_accounts_id'] = $debit_id;
            $voucher_detail['credit_chart_of_accounts_id'] = $request->credit_id[$key];
            $voucher_detail['credit_amount'] = $request->voucher_amount[$key];
            $voucher_detail['debit_amount'] = $request->voucher_amount[$key];
            $voucher_detail['recived_from'] = $request->recived_from[$key];
            $voucher_detail['particulars'] = $request->narration[$key];
            $voucher_detail['project_id'] = $request->project_id;
            $voucher_detail['bank_branch_name'] = '';
            $voucher_detail['bank_name'] = '';
            $voucher_detail['cheque_date'] = isset($request->cheque_date[$key]) ? Carbon::parse($request->cheque_date[$key])->format('Y-m-d') : null;
            $voucher_detail['cheque_number'] = $request->cheque_number[$key];
            $voucher_detail['cheque_type'] = $request->cheque_type[$key];
            $voucher_detail['status_id'] = 1;
            $voucher_detail['updated_by'] = $user->id;
            $voucher_detail['voucher_master_id'] = $parent_voucher; 

            $voucher = VoucherDetail::create($voucher_detail);
            
        }
        // dd($data);
       
        DB::commit();
        $project_id = $request->project_id;

        $voucherId = $parent_voucher;
        $url = route('voucher.voucher_detail', ['voucher_id' => $voucherId]);
    
        return redirect($url)->with('success', 'Voucher Created Successfully!');

        // return redirect()->route('transactions.payment-voucher')
        // ->withSuccess('Voucher Created Successfully')
        // ->with('project_id',$project_id); 

        } catch (\Throwable $th) {
            DB::rollBack();
           
        }

    }

    public function JournalVoucher()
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
       return view('voucher.journal_voucher',compact('projects'));
      
    }

    public function JournalVoucherStore(Request $request)
    {
        $project = Project::find($request->project_id);

        $user =  auth()->user();
        $count = Voucher::where('voucher_type_id',3)->count();
        if($count <= 8)
        {
            $voucher_no = $project->project_code.'-JV-00'.($count+1);
        }
        else if ($count >= 9 && $count <= 98 )
        {
            $voucher_no = $project->project_code.'-JV-0'.($count+1);
        }
        else 
        {
            $voucher_no = $project->project_code.'-JV-'.($count+1); 
        }
        
        $voucher_info['amount_in_words'] =  number_to_word($request->total_amount);;
        $voucher_info['branch_id'] = $user->branch_id;
        $voucher_info['company_id'] = 1;
        $voucher_info['created_by'] = $user->id;
        $voucher_info['particulars'] = $request->global_narration;
        $voucher_info['project_id'] = $request->project_id;
        $voucher_info['ref_transaction_no'] = 0;
        $voucher_info['status_id'] = $this->is_arroval_need;
      
        $voucher_info['voucher_amount'] = $request->total_amount;
        $voucher_info['voucher_date'] =  $request->voucher_date ? Carbon::parse($request->voucher_date)->format('Y-m-d') : null;
        $voucher_info['voucher_status_id'] = 1;
        $voucher_info['voucher_no'] = $voucher_no;
        $voucher_info['voucher_type_id'] = 3; //3 for journal voucher

        if (request()->has('supporting_file')) {
            $filePath = null;
            $filePath = $this->fileUploadService->uploadImage('supporting_file', 'voucher');
            $voucher_info['supporting_file'] = $filePath;
        }


        try {
        DB::beginTransaction();
        $parent_voucher = Voucher::create($voucher_info)->id;
        
        $data = [];
        foreach($request->debit_id as $key=> $debit_id)
        {
            $voucher_detail['branch_id'] = $user->branch_id;
            $voucher_detail['company_id'] = 1;
            $voucher_detail['created_by'] = $user->id;
            $voucher_detail['debit_chart_of_accounts_id'] = $debit_id;
            $voucher_detail['credit_chart_of_accounts_id'] = $request->credit_id[$key];
            $voucher_detail['credit_amount'] = $request->voucher_amount[$key];
            $voucher_detail['debit_amount'] = $request->voucher_amount[$key];
            $voucher_detail['particulars'] = $request->narration[$key];
            // $voucher_detail['recived_from'] = $request->recived_from[$key];
            $voucher_detail['project_id'] = $request->project_id;
            $voucher_detail['bank_branch_name'] = '';
            $voucher_detail['bank_name'] = '';
            $voucher_detail['cheque_date'] = isset($request->cheque_date[$key]) ? Carbon::parse($request->cheque_date[$key])->format('Y-m-d') : null;
            $voucher_detail['cheque_number'] = $request->cheque_number[$key];
            $voucher_detail['cheque_type'] = $request->cheque_type[$key];
            $voucher_detail['status_id'] = 1;
            $voucher_detail['updated_by'] = $user->id;
            $voucher_detail['voucher_master_id'] = $parent_voucher; 
            
            $voucher = VoucherDetail::create($voucher_detail);
            
        }
        // dd($data);
       
        DB::commit();

        $project_id = $request->project_id;

        $voucherId = $parent_voucher;
        $url = route('voucher.voucher_detail', ['voucher_id' => $voucherId]);
    
        return redirect($url)->with('success', 'Voucher Created Successfully!');

        // return redirect()->route('transactions.journal-voucher')
        //                 ->withSuccess('Voucher Created Successfully')
        //                 ->with('project_id',$project_id); 

        } catch (\Throwable $th) {
            DB::rollBack();
           
        }

    }

    public function ContraVoucher()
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
       return view('voucher.contra_voucher',compact('projects'));
      
    }

    public function ContraVoucherStore(Request $request)
    {
        
        $user =  auth()->user();
        $count = Voucher::where('voucher_type_id',4)->count();
        $project = Project::find($request->project_id);

        if($count <= 8)
        {
            $voucher_no = $project->project_code.'-CV-00'.($count+1);
        }
        else if ($count >= 9 && $count <= 98 )
        {
            $voucher_no = $project->project_code.'-CV-0'.($count+1);
        }
        else 
        {
            $voucher_no = $project->project_code.'-CV-'.($count+1); 
        }
        
        $voucher_info['amount_in_words'] =  number_to_word($request->total_amount);;
        $voucher_info['branch_id'] = $user->branch_id;
        $voucher_info['company_id'] = 1;
        $voucher_info['created_by'] = $user->id;
        $voucher_info['particulars'] = $request->global_narration;
        $voucher_info['project_id'] = $request->project_id;
        $voucher_info['ref_transaction_no'] = 0;
        $voucher_info['status_id'] = $this->is_arroval_need;
      
        $voucher_info['voucher_amount'] = $request->total_amount;
        $voucher_info['voucher_date'] =  $request->voucher_date ? Carbon::parse($request->voucher_date)->format('Y-m-d') : null;
        $voucher_info['voucher_status_id'] = 1;
        $voucher_info['voucher_no'] = $voucher_no;
        $voucher_info['voucher_type_id'] = 4;

        if (request()->has('supporting_file')) {
            $filePath = null;
            $filePath = $this->fileUploadService->uploadImage('supporting_file', 'voucher');
            $voucher_info['supporting_file'] = $filePath;
        }


        try {
        DB::beginTransaction();
        $parent_voucher = Voucher::create($voucher_info)->id;
        
        $data = [];
        foreach($request->debit_id as $key=> $debit_id)
        {

        
            $voucher_detail['branch_id'] = $user->branch_id;
            $voucher_detail['company_id'] = 1;
            $voucher_detail['created_by'] = $user->id;
            $voucher_detail['debit_chart_of_accounts_id'] = $debit_id;
            $voucher_detail['credit_chart_of_accounts_id'] = $request->credit_id[$key];
            $voucher_detail['credit_amount'] = $request->voucher_amount[$key];
            $voucher_detail['debit_amount'] = $request->voucher_amount[$key];
            $voucher_detail['particulars'] = $request->narration[$key];
            // $voucher_detail['recived_from'] = $request->recived_from[$key];
            $voucher_detail['project_id'] = $request->project_id;
            $voucher_detail['bank_branch_name'] = '';
            $voucher_detail['bank_name'] = '';
            $voucher_detail['cheque_date'] = isset($request->cheque_date[$key]) ? Carbon::parse($request->cheque_date[$key])->format('Y-m-d') : null;
            $voucher_detail['cheque_number'] = $request->cheque_number[$key];
            $voucher_detail['cheque_type'] = $request->cheque_type[$key];
            $voucher_detail['status_id'] = 1;
            $voucher_detail['updated_by'] = $user->id;
            $voucher_detail['voucher_master_id'] = $parent_voucher; 
           
            $voucher = VoucherDetail::create($voucher_detail);
            
        }
        // dd($data);
       
        DB::commit();

        $project_id = $request->project_id;


        $voucherId = $parent_voucher;
        $url = route('voucher.voucher_detail', ['voucher_id' => $voucherId]);
    
        return redirect($url)->with('success', 'Voucher Created Successfully!');

        // return redirect()->route('transactions.contra-voucher')
        //                 ->withSuccess('Voucher Created Successfully')
        //                 ->with('project_id',$project_id);  

        } catch (\Throwable $th) {
            DB::rollBack();
           
        }

    }

    public function delete_voucher($voucher_id)
    {
        try {
            DB::beginTransaction();
            VoucherDetail::where('voucher_master_id',$voucher_id)->delete();
            Voucher::where('id',$voucher_id)->delete();
            DB::commit();

            $request = [
                'project_id' => request('project_id'), // example search parameter
                'voucher_type' => request('voucher_type'),
                'voucher_from_date' => request('voucher_from_date'),
                'voucher_to_date' => request('voucher_to_date')
            ];

            return redirect()->route('transactions.voucherList',$request)->withSuccess('Voucher Deleted Successfully'); 
            } catch (\Throwable $th) {
                DB::rollBack();
               
            }
    }

    public function approve_voucher($voucher_id)
    {

       
        // try {
            
            $user =  auth()->user();
            DB::beginTransaction();
            $voucher_info['status_id'] = 1;
            $voucher_info['voucher_approval_date'] = date('Y-m-d');
            $voucher_info['updated_by'] = $user->id;
            $parent_voucher = Voucher::where('id', $voucher_id)
                             ->update($voucher_info);
           
            DB::commit();
            $request = [
                'project_id' => request('project_id'), // example search parameter
                'voucher_type' => request('voucher_type'),
                'voucher_from_date' => request('voucher_from_date'),
                'voucher_to_date' => request('voucher_to_date'),
                // Add any other parameters you want to preserve
            ];
           

            return redirect()->route('transactions.voucherList', $request)
                 ->withSuccess('Voucher Approved Successfully');

            

            // } catch (\Throwable $th) {
            //     DB::rollBack();
               
            // }
    }

    
    public function voucher_detail($voucher_id)
    {
       
       
        $voucher_info = Voucher::with(['project','approve_by','upload_by','voucher_detail.credit_chart_of_account','voucher_detail.debit_chart_of_account'])->findOrFail($voucher_id);

        
       
        if($voucher_info->voucher_type_id == 1)
        {
            $type = 'Receipt Voucher';
        }
        else if ($voucher_info->voucher_type_id == 2)
        {
            $type = 'Payment Voucher';
        }
        else if ($voucher_info->voucher_type_id == 3)
        {
            $type = 'Journal Voucher';
        }
        else 
        {
            $type = 'Contra Voucher';
        }
        $company_info = Company::first();
        return view('voucher.show',compact('voucher_info','type','company_info'));
        
    }

   public function number_to_word($number)
    {
        //A function to convert numbers into Indian readable words with Cores, Lakhs and Thousands.
        $words = array(
        '0'=> '' ,'1'=> 'one' ,'2'=> 'two' ,'3' => 'three','4' => 'four','5' => 'five',
        '6' => 'six','7' => 'seven','8' => 'eight','9' => 'nine','10' => 'ten',
        '11' => 'eleven','12' => 'twelve','13' => 'thirteen','14' => 'fouteen','15' => 'fifteen',
        '16' => 'sixteen','17' => 'seventeen','18' => 'eighteen','19' => 'nineteen','20' => 'twenty',
        '30' => 'thirty','40' => 'fourty','50' => 'fifty','60' => 'sixty','70' => 'seventy',
        '80' => 'eighty','90' => 'ninty');
        
        //First find the length of the number
        $number_length = strlen($number);
        //Initialize an empty array
        $number_array = array(0,0,0,0,0,0,0,0,0);        
        $received_number_array = array();
        
        //Store all received numbers into an array
        for($i=0;$i<$number_length;$i++){    
              $received_number_array[$i] = substr($number,$i,1);    
          }
    
        //Populate the empty array with the numbers received - most critical operation
        for($i=9-$number_length,$j=0;$i<9;$i++,$j++){ 
            $number_array[$i] = $received_number_array[$j]; 
        }
    
        $number_to_words_string = "";
      
        for($i=0,$j=1;$i<9;$i++,$j++){
         
            if($i==0 || $i==2 || $i==4 || $i==7){
                if($number_array[$j]==0 || $number_array[$i] == "1"){
                    $number_array[$j] = intval($number_array[$i])*10+$number_array[$j];
                    $number_array[$i] = 0;
                }
                   
            }
        }
    
        $value = "";
        for($i=0;$i<9;$i++){
            if($i==0 || $i==2 || $i==4 || $i==7){    
                $value = $number_array[$i]*10; 
            }
            else{ 
                $value = $number_array[$i];    
            }            
            if($value!=0)         {    $number_to_words_string.= $words["$value"]." "; }
            if($i==1 && $value!=0){    $number_to_words_string.= "Crores"; }
            if($i==3 && $value!=0){    $number_to_words_string.= "Lakhs";    }
            if($i==5 && $value!=0){    $number_to_words_string.= "Thousand"; }
            if($i==6 && $value!=0){    $number_to_words_string.= "Hundred"; }            
    
        }
        if($number_length>9){ $number_to_words_string = "Sorry This does not support more than 99 Crores"; }
        return ucwords(strtolower($number_to_words_string));
    }
    public function generate_pdf($voucher_id)
    {
        $voucher_info = Voucher::with(['project', 'approve_by','upload_by','voucher_detail.credit_chart_of_account','voucher_detail.debit_chart_of_account'])
                                ->where('id',$voucher_id)
                                ->first();

        $type = '';
        if($voucher_info->voucher_type_id == 1)
        {
            $type = 'Receipt Voucher';
        }
        else if ($voucher_info->voucher_type_id == 2)
        {
            $type = 'Payment Voucher';
        }
        else if ($voucher_info->voucher_type_id == 3)
        {
            $type = 'Journal Voucher';
        }
        else 
        {
            $type = 'Contra Voucher';
        }
        $company_info = Company::first();
        $user_name =  auth()->user()->name;
        $data = [
            'voucher_info' => $voucher_info,
            'type' => $type,
            'company_info'=> $company_info,
            'user_name'=>$user_name
        ];

        //   return view('voucher.download',compact('voucher_info','type','company_info','user_name'));


         $pdf = DomPDF::loadView('voucher.download', $data);
         
         return $pdf->stream($voucher_info->voucher_no.'.pdf');
      

    }

    public function edit_voucher($voucher_id)
    {
        $voucher_info = Voucher::with(['voucher_detail.credit_chart_of_account','voucher_detail.debit_chart_of_account'])
                                ->where('id',$voucher_id)
                                ->first();

        if($voucher_info->voucher_type_id == 1)
        {
            $type = 'Receipt Voucher';

            $master_coa_id = ChartOfAccount::where('project_id',$voucher_info->project_id)
            ->pluck('master_coa_id')
            ->toArray();

            $debits = MasterChartOfAccount::whereIn('id',$master_coa_id)
            ->where('has_leaf',1)
            // ->whereIn('parent_coa_id',[9,12])
            ->get();
            $credits = MasterChartOfAccount::whereIn('id',$master_coa_id)
            ->where('has_leaf',1)
            // ->whereNotIn('parent_coa_id',[9,12])
            ->get();
          
        }
        else if ($voucher_info->voucher_type_id == 2)
        {
            $type = 'Payment Voucher';
            $master_coa_id = ChartOfAccount::where('project_id',$voucher_info->project_id)
                                            ->pluck('master_coa_id')
                                            ->toArray();
                                
            $credits = MasterChartOfAccount::whereIn('id',$master_coa_id)
            ->where('has_leaf',1)
            // ->whereIn('parent_coa_id',[9,12])
            ->get();
            $debits = MasterChartOfAccount::whereIn('id',$master_coa_id)
            ->where('has_leaf',1)
            // ->whereNotIn('parent_coa_id',[9,12])
            ->get();
        }
        else if ($voucher_info->voucher_type_id == 3)
        {
            $type = 'Journal Voucher';
            $master_coa_id = ChartOfAccount::where('project_id',$voucher_info->project_id)
            ->pluck('master_coa_id')
            ->toArray();

           
            $credits = MasterChartOfAccount::whereIn('id',$master_coa_id)
            ->where('has_leaf',1)
            // ->whereNotIn('parent_coa_id',[9,12])
            ->get();
            $debits = $credits;
        }
        else 
        {
            $type = 'Contra Voucher';
            $master_coa_id = ChartOfAccount::where('project_id',$voucher_info->project_id)
            ->pluck('master_coa_id')
            ->toArray();

            $debits = MasterChartOfAccount::whereIn('id',$master_coa_id)
            ->where('has_leaf',1)
            // ->whereIn('parent_coa_id',[9,12])
            ->get();
            $credits = $debits;
        }
        $user =  auth()->user()->id;
        $project_id = EmployeeWiseProject::where('user_id',$user)->pluck('project_id')->toArray();
        $projects = Project::whereIn('id',$project_id)->get();
        return view('voucher.voucher_edit',compact('voucher_info','type','projects','debits','credits'));
    }

    public function voucher_update(Request $request, $voucher_id)
    {
        $user =  auth()->user();
        $voucher_info['amount_in_words'] =  number_to_word($request->total_amount);;
       
        $voucher_info['particulars'] = $request->global_narration;
      
        $voucher_info['voucher_amount'] = $request->total_amount;
        $voucher_info['voucher_date'] =  $request->voucher_date ? Carbon::parse($request->voucher_date)->format('Y-m-d') : null;
        
        if (request()->has('supporting_file')) {
            $filePath = null;
            $filePath = $this->fileUploadService->uploadImage('supporting_file', 'voucher');
            $voucher_info['supporting_file'] = $filePath;
        }

        
        try {
        DB::beginTransaction();
        $parent_voucher = Voucher::where('id', $voucher_id)
                                 ->update($voucher_info);

        $parent_voucher = Voucher::find($voucher_id);
        $voucher_delete = VoucherDetail::where('voucher_master_id',$voucher_id)->delete();
        $data = [];


        foreach($request->debit_id as $key=> $debit_id)
        {
            $voucher_detail['branch_id'] = $user->branch_id;
            $voucher_detail['company_id'] = 1;
            $voucher_detail['created_by'] = $user->id;
            $voucher_detail['debit_chart_of_accounts_id'] = $debit_id;
            $voucher_detail['credit_chart_of_accounts_id'] = $request->credit_id[$key];
            $voucher_detail['credit_amount'] = $request->voucher_amount[$key];
            $voucher_detail['debit_amount'] = $request->voucher_amount[$key];
            $voucher_detail['particulars'] = $request->narration[$key];
            $voucher_detail['project_id'] = $parent_voucher->project_id;
            $voucher_detail['bank_branch_name'] = '';
            $voucher_detail['bank_name'] = '';
            $voucher_detail['cheque_date'] = isset($request->cheque_date[$key]) ? Carbon::parse($request->cheque_date[$key])->format('Y-m-d') : null;
            $voucher_detail['cheque_number'] = $request->cheque_number[$key];
            $voucher_detail['cheque_type'] = $request->cheque_type[$key];
            $voucher_detail['status_id'] = 1;
            $voucher_detail['updated_by'] = $user->id;
            $voucher_detail['voucher_master_id'] = $voucher_id; 

            $voucher = VoucherDetail::create($voucher_detail);
            
        }
        // dd($data);
       
        DB::commit();
        return redirect()->route('transactions.voucherList')->withSuccess('Voucher Update Successfully'); 
        } catch (\Throwable $th) {
            DB::rollBack();
           
        }
    }
}

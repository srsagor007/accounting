<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Voucher;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminActionController extends Controller
{
    public function index()
    {
        $projects = Project::get();
        return view('admin_console.admin_action.index',compact('projects'));
    }

    public function voucher_delete(Request $request)
    {
    
        $data = $request->validate([
            'voucher_from_date' => 'required',
            'voucher_to_date' => 'required',
            'project_id' => 'required',
            'password'=>'required',
        ]);

        $user = User::where('userid', 'superadmin')->firstOrFail(); 
      

        if(Hash::check($request->password, $user->password))
        {
            $voucher_from_date =  $request->voucher_from_date ? Carbon::parse($request->voucher_from_date)->format('Y-m-d') : null;
            $voucher_to_date =  $request->voucher_to_date ? Carbon::parse($request->voucher_to_date)->format('Y-m-d') : null;
    
            $voucher_delete = Voucher::where('voucher_date', '>=',$voucher_from_date)->where('voucher_date','<=',$voucher_to_date)->where('project_id',$request->project_id)->delete();
    
            if($voucher_delete)
            {
                return redirect()->route('admin_action.index')->withSuccess('Voucher  Delete Successfully'); 
            }
            else 
            {
                return redirect()->route('admin_action.index')->withError('Voucher  Not Delete Successfully'); 
            }
        }
        else 
        {
            return redirect()->route('admin_action.index')->withError('Admin Password Not Match');   
        }

        
       
    }
}

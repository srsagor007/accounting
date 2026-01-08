<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donor;
use App\Models\Company;
use Yajra\DataTables\DataTables;
use App\Services\FileUploadService;
use Illuminate\Http\Response;
use DB;

class DonorController extends Controller
{
    public $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
        view()->share('main_menu', 'settings');
    }

    public function index()
    {
       
        abort_unless(auth()->user()->can('donor-list'), Response::HTTP_UNAUTHORIZED);
        view()->share('sub_menu', 'donor');
        return view('settings.donor.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        abort_unless(auth()->user()->can('donor-create'), Response::HTTP_UNAUTHORIZED);
        view()->share('sub_menu', 'add donor');
        return view('settings.donor.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $data = $request->validate([
            'donor_name' => 'string|required',
            'donor_person' => 'string|nullable',
            'donor_type' => 'nullable',
            'phone_no' => 'string|nullable',
            'address' => 'string|nullable',
            'email' => 'nullable',
            'website' => 'nullable',
            'is_active' => 'integer|nullable',
        ]);
        $company = Company::select('id')->first();
        $data['company_id'] = $company->id;
        // $data['donor_code'] = $this->GetCode();
        
        try {
            $donor = Donor::create($data);
            return redirect()->route('donor.index')->withSuccess('Donor created successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withError($e->getMessage())->withInput($request->all());
        }
    }

    public function getUsers()
    {
        // Permissions
        $canEdit = auth()->user()->can('doner-update');
        $canDelete = auth()->user()->can('doner-delete');
       

        $status = request()->has('is_active') ? request()->is_active : 1;
        $users = Donor::query()
            ->select(['id', 'donor_name', 'donor_code', 'phone_no', 'email', 'is_active'])
            ->when(request()->has('is_active'), function ($q) {
                return $q->where('is_active', request()->is_active);
            })
            ->orderBy("id", 'desc')
            ->get();

        $result = DataTables::of($users)
            ->addIndexColumn()

            ->addColumn('is_active', function ($row) {
                return $row->is_active == 1 ? "<span class='badge badge-success'>Active</span>" : "<span class='badge badge-error'>Inactive</span>" ;
            })
            ->addColumn('action', function ($row) use ($canDelete, $canEdit) {
                $btn = '';

        
                if ($canEdit) {
                    $btn .= '<a href="' . route('donor.edit', ['donor' => $row->id]) . '"
                        class="btn btn-sm btn-alt-info mr-1"
                        title="Edit"><i class="fa fa-fw fa-pen"></i></a>';
                }
                if ($canDelete) {
                    $btn .= "<a class='btn btn-sm btn-alt-danger' href='#'
                    onclick='event.preventDefault(); confirmDelete(`".$row->id."`);'><i class='fa fa-fw fa-times'></i>
                </a>
    
                <form id='destroy-form-".$row->id."' action='".route('donor.destroy', $row->id)."' method='POST' class='d-none'>
                    <input type='hidden' name='_token' value='".csrf_token()."'>
                    <input type='hidden' name='_method' value='DELETE'>
                </form>";
                }
               
                return $btn;
            })
            ->rawColumns(['action', 'name', 'photo', 'status','is_active'])
            ->make(true);
        return $result;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        abort_unless(auth()->user()->can('donor-update'), Response::HTTP_UNAUTHORIZED);
        view()->share('sub_menu', 'manage donor');
        $donor = Donor::find($id);
       
        return view('settings.donor.update', [
            'donor' => $donor
        ]);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'donor_name' => 'string|required',
            'donor_person' => 'string|nullable',
            'donor_type' => 'nullable',
            'phone_no' => 'string|nullable',
            'address' => 'string|nullable',
            'email' => 'nullable',
            'website' => 'nullable',
            'is_active' => 'integer|nullable',
        ]);

        try {
            $donor = Donor::where('id', $id)->update($data);
            return redirect()->route('donor.index')->withSuccess('Donor Update successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withError($e->getMessage())->withInput($request->all());
        }
    }



    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        
        try {
            Donor::find($id)->delete();
            return redirect()->route('donor.index')->withSuccess('Donor Delete successfully');
        }
        catch (\Throwable $e) {
            DB::rollBack();
            return back()->withError('Cannot Delete Child Data Available');
        }
       
    }
}

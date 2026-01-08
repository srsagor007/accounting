<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Zone;
use App\Models\Area;
use App\Models\Region;
use App\Models\Branch;
use App\Models\BranchWiseProject;
use App\Models\Project;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB; 
use Yajra\DataTables\DataTables;

class BranchController extends Controller
{
    protected $model;
    protected $data = [];

    protected $basePath = "branch";

    protected $validationRules = [
        'zone_id' => 'required', 
        'region_id' => 'required', 
        'area_id' => 'required', 
        'branch_name' => 'required|string', 
        'is_active' => 'required|string'
    ];

    public function __construct(Branch $branch)
    {
        $this->model = $branch;
        view()->share('main_menu', 'settings');
    }

    public function index()
    {
        abort_unless(auth()->user()->can('branch-settings'), Response::HTTP_UNAUTHORIZED);
        
        view()->share('sub_menu', 'branch');
        if(request()->wantsJson()) {
            return DataTables::of($this->model->with('zone','region','area')->orderBy("id", 'desc'))
                ->addIndexColumn()
                ->editColumn('zone_name', function ($row) {
                    return $row->zone->zone_name;
                }) 
                ->editColumn('region_name', function ($row) {
                    return $row->region->region_name;
                }) 
                ->editColumn('area_name', function ($row) {
                    return $row->area->area_name;
                })
                ->addColumn('branch_name', function ($row) {
                    return $row->branch_name;
                }) 
                ->addColumn('branch_code', function ($row) {
                    return $row->branch_code;
                })  
                ->addColumn('is_active', function ($row) {

                    return $row->is_active == 1 ? "<span class='badge badge-success'>Active</span>" : "<span class='badge badge-error'>Inactive</span>" ;

                })   
                ->addColumn('action', function ($row) {

                    $row->addEditModalButton("{$this->basePath}.edit", true);
                    $row->addAssignModalButton("{$this->basePath}.branch_wise_project", true);
                     $row->addDestroyButton("{$this->basePath}.destroy");

                    return $row->getButtons();
                })
                ->rawColumns(['status','action','is_active'])
                ->make(true);
        }
        $this->data['zones'] = Zone::get();
        $this->data['regions'] = Region::get();
        $this->data['areas'] = Area::get();
        $this->data['projects'] = Project::get();
        return view("settings.".$this->basePath .".index", $this->data); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        

        if($this->validationRules) {
            $this->validate($request, $this->validationRules); 
        } 
        $company = Company::select('id')->first();

        request()->request->add(['company_id' => $company->id]);
        
        try {
            DB::beginTransaction(); 
           
            $this->model->fill($request->all());
            $this->model->save();
            DB::commit();
            return redirect()->route("{$this->basePath}.index")->withSuccess("Successfully created.");
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->route("{$this->basePath}.index")->withError($th->getMessage());
        }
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
        $this->data['edit'] = $this->model->findOrFail($id);
        return response()->json($this->data['edit']);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,  Branch $branch)
    {
       

        $validated = $request->validate([
            'zone_id' => 'required', 
            'region_id' => 'required', 
            'area_id' => 'required', 
            'branch_name' => 'required|string', 
            'is_active' => 'required|string'
        ]);
       
        try {
            $branch->update($validated);
            return redirect()->route("{$this->basePath}.index")->withSuccess("Successfully Updated.");
        } catch (Exception $e) {
            return redirect()->route("{$this->basePath}.index")->withError($th->getMessage());
        }


    }

    public function branch_wise_project($id)
    {
        $this->data['get_assign_project'] = BranchWiseProject::where('branch_id',$id)->pluck('project_id')->toArray();
        return response()->json($this->data['get_assign_project']);
    }

    public function branch_wise_project_submit(Request $request , $id)
    {
        
        $model = $this->model->find($id);
        $model->branch_project()->sync($request->project_id);
        return redirect()->route("{$this->basePath}.index")->withSuccess("Project Assign Successfully created.");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Branch $branch)
    {
        try {
            $branch->delete();
            return redirect()->route("{$this->basePath}.index")->withSuccess("Successfully Deleted.");
        } catch (\Throwable $th) {
            return redirect()->route("{$this->basePath}.index")->withError('Cannot Delete Child Data Available');
        }
    }
}

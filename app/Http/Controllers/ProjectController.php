<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Theme;
use App\Models\Donor;
use App\Models\Company;
use App\Models\Project;
use App\Models\ProjectWiseDonor;
use App\Services\FileUploadService;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Response;
use DB;

class ProjectController extends Controller
{
    public $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
        view()->share('main_menu', 'settings');
    }

    public function index()
    {
        abort_unless(auth()->user()->can('project-list'), Response::HTTP_UNAUTHORIZED);
        view()->share('sub_menu', 'project');
        return view('settings.project.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        abort_unless(auth()->user()->can('project-create'), Response::HTTP_UNAUTHORIZED);
        view()->share('sub_menu', 'project');
        $themes = Theme::where('is_active',1)->get();
        $donors  =  Donor::where('is_active',1)->get();
        view()->share('sub_menu', 'add project');
        return view('settings.project.create',compact('themes','donors'));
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
            'theme_id' => 'string|required',
            'donor_id' => 'string|required',
            'project_name' => 'string|nullable',
            'short_name' => 'nullable',
            'is_core_project' => 'string|nullable',
            'project_area' => 'string|nullable',
            'currency_type' => 'nullable',
            'amount' => 'nullable',
            'approval_type' => 'nullable',
            'project_approval_authority' => 'nullable',
            'approval_ref_number' => 'nullable',
            'approval_date' => 'nullable',
            'start_date' => 'nullable',
            'end_date' => 'nullable',
            'is_active' => 'integer|nullable',
        ]);
        $data['is_core_project'] = isset($data['is_core_project']) ? $data['is_core_project'] == 'on' ? 1 : 0 : 0;
        
        $company = Company::select('id')->first();
        $data['company_id'] = $company->id;
        $data['approval_date'] = $data['approval_date'] ? Carbon::parse($data['approval_date'])->format('Y-m-d') : null;
        $data['start_date'] = $data['start_date'] ? Carbon::parse($data['start_date'])->format('Y-m-d') : null;
        $data['end_date'] = $data['end_date'] ? Carbon::parse($data['end_date'])->format('Y-m-d') : null;
        try {
            $project = Project::create($data);
            $project_info['project_id'] = $project->id;
            $project_info['donor_id'] = $data['donor_id'];
            $project_info['donor_share'] = 100;
            ProjectWiseDonor::create($project_info);
            return redirect()->route('project.index')->withSuccess('Project created successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withError($e->getMessage())->withInput($request->all());
        }
    }

    public function getProjects()
    {
        // Permissions
        $canEdit = auth()->user()->can('project-update');
        $canDelete = auth()->user()->can('project-delete');
       
        $projects = Project::query()
                    ->orderBy("id", 'desc')
                    ->get();

        $result = DataTables::of($projects)
            ->addIndexColumn()
            ->editColumn('start_date', function ($row) {
                return $row->start_date ? $row->start_date->format('Y-m-d') : '' ;
            })
            ->editColumn('end_date', function ($row) {
                return  $row->end_date ? $row->end_date->format('Y-m-d') : '' ;
            })
            ->editColumn('approval_date', function ($row) {
                return $row->approval_date ? $row->approval_date->format('Y-m-d') : '' ;
            })
            ->addColumn('is_active', function ($row) {
                return $row->is_active == 1 ? "<span class='badge badge-success'>Active</span>" : "<span class='badge badge-error'>Inactive</span>" ;
            })
            ->addColumn('action', function ($row) use ($canDelete, $canEdit) {
                $btn = '';
        
                if ($canEdit) {
                    $btn .= '<a href="' . route('project.edit', ['project' => $row->id]) . '"
                        class="btn btn-sm btn-alt-info mr-1"
                        title="Edit"><i class="fa fa-fw fa-pen"></i></a>';
                }
                if ($canDelete) {
                    $btn .= "<a class='btn btn-sm btn-alt-danger' href='#'
                    onclick='event.preventDefault(); confirmDelete(`".$row->id."`);'><i class='fa fa-fw fa-times'></i>
                </a>
    
                <form id='destroy-form-".$row->id."' action='".route('project.destroy', $row->id)."' method='POST' class='d-none'>
                    <input type='hidden' name='_token' value='".csrf_token()."'>
                    <input type='hidden' name='_method' value='DELETE'>
                </form>";
                }
               
                return $btn;
            })
            ->rawColumns(['action','is_active'])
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

        abort_unless(auth()->user()->can('project-update'), Response::HTTP_UNAUTHORIZED);
        view()->share('sub_menu', 'project');
        $themes = Theme::where('is_active',1)->get();
        $donors  =  Donor::where('is_active',1)->get();
        $project = Project::with('donor')->find($id); 
       
        return view('settings.project.update', [
            'donors' => $donors,
            'themes' => $themes,
            'projects' =>  $project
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
            'theme_id' => 'string|required',
            'donor_id' => 'string|required',
            'project_name' => 'string|nullable',
            'short_name' => 'nullable',
            'is_core_project' => 'string|nullable',
            'project_area' => 'string|nullable',
            'currency_type' => 'nullable',
            'amount' => 'nullable',
            'approval_type' => 'nullable',
            'project_approval_authority' => 'nullable',
            'approval_ref_number' => 'nullable',
            'approval_date' => 'nullable',
            'start_date' => 'nullable',
            'end_date' => 'nullable',
            'is_active' => 'integer|nullable',
        ]);
        
        $data['is_core_project'] = isset($data['is_core_project']) ? $data['is_core_project'] == 'on' ? 1 : 0 : 0;
        $data['approval_date'] = $data['approval_date'] ? Carbon::parse($data['approval_date'])->format('Y-m-d') : null;
        $data['start_date'] = $data['start_date'] ? Carbon::parse($data['start_date'])->format('Y-m-d') : null;
        $data['end_date'] = $data['end_date'] ? Carbon::parse($data['end_date'])->format('Y-m-d') : null;

        try {
            $project = Project::where('id', $id)->update($data);
            return redirect()->route('project.index')->withSuccess('Project Update successfully');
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
            Project::find($id)->delete();
            return redirect()->route('project.index')->withSuccess('Project Delete successfully');
        }
        catch (\Throwable $e) {
            DB::rollBack();
            return back()->withError('Cannot Delete Child Data Available');
        }
    }

    public function getDonorProject($donor_id)
    {
        $html = '<option value=" ">-Select-</option>';
    	if($donor_id) {
    		$projects = Project::where('is_active', 1)
    		            ->where('donor_id', $donor_id)
	    	            //->orederBy('id', 'desc');
	    	            ->get(['id', 'project_name','project_code']);

	    	if($projects->count()) {
                $html = '<option value="0">All Project</option>';
	    		foreach($projects as $row) {
	    			$html .= '<option value="'.$row->id.'">'.$row->project_code.'-'.$row->project_name.'</option>';
	    		}
	    	}
    	}
    	return response()->json($html);
    }

    public function getThemeProject($theme_id)
    {
        $html = '<option value=" ">-Select-</option>';
    	if($theme_id) {
    		$projects = Project::where('is_active', 1)
    		            ->where('theme_id', $theme_id)
	    	            //->orederBy('id', 'desc');
	    	            ->get(['id', 'project_name']);

	    	if($projects->count()) {
                $html = '<option value="0">All Project</option>';
	    		foreach($projects as $row) {
	    			$html .= '<option value="'.$row->id.'">'.$row->project_name.'</option>';
	    		}
	    	}
    	}
    	return response()->json($html);
    }
}

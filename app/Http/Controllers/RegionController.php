<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Zone;
use App\Models\Region;
use App\Models\Area;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB; 
use Yajra\DataTables\DataTables;

class RegionController extends Controller
{
    protected $model;
    protected $data = [];

    protected $basePath = "region";

    protected $validationRules = [
        'zone_id' => 'required', 
        'region_name' => 'required|string', 
        'is_active' => 'required|string'
    ];

    public function __construct(Region $region)
    {
        $this->model = $region;
        view()->share('main_menu', 'settings');
    }

    public function index()
    {
        abort_unless(auth()->user()->can('region-settings'), Response::HTTP_UNAUTHORIZED);
        
        view()->share('sub_menu', 'region');
        if(request()->wantsJson()) {
            return DataTables::of($this->model->with('zone')->orderBy("id", 'desc'))
                ->addIndexColumn()
                ->editColumn('zone_name', function ($row) {
                    return $row->zone->zone_name;
                }) 
                ->addColumn('region_name', function ($row) {
                    return $row->region_name;
                }) 
                ->addColumn('region_code', function ($row) {
                    return $row->region_code;
                })  
                ->addColumn('is_active', function ($row) {

                    return $row->is_active == 1 ? "<span class='badge badge-success'>Active</span>" : "<span class='badge badge-error'>Inactive</span>" ;

                })   
                ->addColumn('action', function ($row) {

                    $row->addEditModalButton("{$this->basePath}.edit", true);

                    $row->addDestroyButton("{$this->basePath}.destroy");

                    return $row->getButtons();
                })
                ->rawColumns(['status','action','is_active'])
                ->make(true);
        }
        $this->data['zones'] = Zone::get();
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
    public function update(Request $request, Region $region)
    {
       

        $validated = $request->validate([
            'zone_id' => 'required', 
            'region_name' => 'required|string', 
            'is_active' => 'required|string', 
        ]);
       
        try {
            $region->update($validated);
            return redirect()->route("{$this->basePath}.index")->withSuccess("Successfully Updated.");
        } catch (Exception $e) {
            return redirect()->route("{$this->basePath}.index")->withError($th->getMessage());
        }


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Region $region)
    {
        try {
            $region->delete();
            return redirect()->route("{$this->basePath}.index")->withSuccess("Successfully Deleted.");
        } catch (\Throwable $th) {
            return redirect()->route("{$this->basePath}.index")->withError('Cannot Delete Child Data Available');
        }
    }

    public function getRegions($zone_id)
    {
        $html = '<option value=" ">-Select-</option>';
    	if($zone_id) {
    		$regions = Region::where('is_active', 1)
    		            ->where('zone_id', $zone_id)
	    	            //->orederBy('id', 'desc');
	    	            ->get(['id', 'region_name']);

	    	if($regions->count()) {
	    		foreach($regions as $row) {
	    			$html .= '<option value="'.$row->id.'">'.$row->region_name.'</option>';
	    		}
	    	}
    	}
    	return response()->json($html);
    }

    public function getAreas($region_id)
    {
        $html = '<option value=" ">-Select-</option>';
    	if($region_id) {
    		$areas = Area::where('is_active', 1)
    		            ->where('region_id', $region_id)
	    	            //->orederBy('id', 'desc');
	    	            ->get(['id', 'area_name']);

	    	if($areas->count()) {
	    		foreach($areas as $row) {
	    			$html .= '<option value="'.$row->id.'">'.$row->area_name.'</option>';
	    		}
	    	}
    	}
    	return response()->json($html);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Zone;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB; 
use Yajra\DataTables\DataTables;

class ZoneController extends Controller
{
    protected $model;
    protected $data = [];

    protected $basePath = "zone";

    protected $validationRules = [
        'zone_name' => 'required|string', 
        'is_active' => 'required|string'
    ];

    public function __construct(Zone $zone)
    {
        $this->model = $zone;
        view()->share('main_menu', 'settings');
    }

    public function index()
    {
        abort_unless(auth()->user()->can('zone-settings'), Response::HTTP_UNAUTHORIZED);
        
        view()->share('sub_menu', 'zone');
        if(request()->wantsJson()) {
            return DataTables::of($this->model->query()->orderBy("id", 'desc'))
                ->addIndexColumn()
                ->addColumn('zone_name', function ($row) {
                    return $row->zone_name;
                }) 
                ->addColumn('zone_code', function ($row) {
                    return $row->zone_code;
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
    public function update(Request $request, Zone $zone)
    {
       

        $validated = $request->validate([
            'zone_name'=>'required',
        ]);
       
        try {
            $zone->update($validated);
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
    public function destroy(Zone $zone)
    {
        try {
            $zone->delete();
            return redirect()->route("{$this->basePath}.index")->withSuccess("Successfully Deleted.");
        } catch (\Throwable $th) {
            return redirect()->route("{$this->basePath}.index")->withError('Cannot Delete Child Data Available');
        }
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Services\FileUploadService;
use Illuminate\Http\Response;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
        view()->share('main_menu', 'Settings');
    }


    public function index()
    {
        abort_unless(auth()->user()->can('company-settings'), Response::HTTP_UNAUTHORIZED);

        $company_info = Company::first();
        return view('settings.company.index',compact('company_info'));
        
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
       

        $data = $request->validate([
            'company_name' => 'string|required',
            'company_address' => 'string|required',
            'contact_number' => 'string|nullable',
            'company_website' => 'string|nullable',
            'email' => 'string|nullable|email',
            'land_phone_number' => 'string|nullable',
            'company_logo' => 'mimes:png,jpg,jpeg|max:2048|nullable',
            'is_active' => 'integer|required',
            'company_address_two' => 'string|nullable',
            'company_address_three' => 'string|nullable',
            'financial_start_month' => 'string|nullable',
            'booking_start_date' => 'string|nullable',
            'registration_no' => 'string|nullable',
            'home_currency' => 'string|nullable',
            'no_of_decimal_places' => 'string|nullable',
            'is_voucher_approve'=> 'nullable'
        ]);

       
        if (request()->has('company_logo')) {
            $filePath = null;
            $filePath = $this->fileUploadService->uploadImage('company_logo', 'company');
            $data['company_logo'] = $filePath;
        }

        try {
            $company = Company::first();
  
            if (!is_null($company)) {
                    $company->update($data);
            }else{
                    $company = Company::create($data);
            }
            return back()->withSuccess('Company updated successfully');
        } catch (Exception $e) {
            return back()->withError('Company update failed');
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}

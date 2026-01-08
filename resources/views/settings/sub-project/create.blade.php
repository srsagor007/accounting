@extends('layouts.base')

@section('title', 'Add New Sub-Project')

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            {{-- <h1 class="flex-sm-fill h3 my-2">
                New User <small class="d-block d-sm-inline-block mt-2 mt-sm-0 font-size-base font-w400 text-muted">Tables transformed with dynamic features.</small>
            </h1> --}}
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">Setting</li>
                    <li class="breadcrumb-item">Sub-Project</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="">Add New Sub-Project</a>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</div>
@endsection


@section('content')

<div class="row">
    <div class="col-xl-12 col-sm-12">
        <x-alert />
        <h2 class="content-heading">Add New Sub-Project</h2>

        <form action="{{ route('sub-project.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="block block-rounded">
               
                <div class="block-content block-content-full">

                    <div class="row">
                        <div class="col-md-5">
                            <label for="project_id">Project *</label>
                            <select name="project_id" id="project_id" class="form-control" required>
                                <option value=""> Select Project</option>
                                @foreach ($projects as $project )
                                    <option value="{{$project->id}}">{{$project->project_name}}</option>
                                @endforeach
                            
                            </select>
                        </div>


                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="project_code">Sub-Project Code *</label>
                                <input type="text" name="project_code" id="project_code" class="form-control"
                                    value="{{ old('project_code') }}"
                                    readonly />
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="project_name">Sub-Project Name *</label>
                                <input type="text" name="project_name" id="project_name" class="form-control"
                                    value="{{ old('project_name') }}"
                                    placeholder="" required />
                            </div>
                        </div>

                       
                    
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="short_name">Short Name</label>
                                <input type="text" name="short_name" id="short_name" class="form-control"
                                    value="{{ old('short_name') }}"
                                     />
                            </div>
                        </div>

                       

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="Project Area">Sub-Project Area </label>
                                <input type="text" name="project_area"  value="{{ old('project_area') }}" class="form-control" placeholder="Project Area"  />
                               
                            </div>
                        </div>

                       
                    
                        <div class="row is_core_project col-md-12" id="is_core_project">
                           
                            
                            {{-- <div class="col-md-3">
                                <div class="form-group">
                                    <label for="project_approval_authority">Sub-Project Approval Authority </label>
                                    <input type="text" name="project_approval_authority" id="project_approval_authority" value="{{ old('project_approval_authority') }}" class="form-control" />
                                </div>
                            </div> --}}
                            {{-- <div class="col-md-3">
                                <div class="form-group">
                                    <label for="approval_ref_number">Approval Reference Number </label>
                                    <input type="text" name="approval_ref_number" id="approval_ref_number" value="{{ old('approval_ref_number') }}" class="form-control"/>
                                </div>
                            </div> --}}
    
                            {{-- <div class="col-md-3">
                                <div class="form-group">
                                    <label for="address">Approval Date </label>
                                    <input type="text" name="approval_date" id="approval_date" class="form-control js-datepicker bg-white bg-white"
                                    autocomplete="off"
                                    value="{{ old('approval_date') }}"
                                    data-week-start="1"
                                    data-autoclose="true"
                                    data-today-highlight="true"
                                    data-date-format="dd-mm-yyyy"
                                    placeholder="dd-mm-yyyy"  readonly />
                                </div>
                            </div> --}}
                        </div>
                        

                        {{-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="website">Start Date </label>
                                <input type="text" name="start_date" id="start_date" class="form-control js-datepicker bg-white bg-white"
                                autocomplete="off"
                                value="{{ old('start_date') }}"
                                data-week-start="1"
                                data-autoclose="true"
                                data-today-highlight="true"
                                data-date-format="dd-mm-yyyy"
                                placeholder="dd-mm-yyyy"  readonly />
                            </div>
                        </div> --}}

                        {{-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="website">End Date </label>
                                <input type="text" name="end_date" id="end_date" class="form-control js-datepicker bg-white bg-white"
                                autocomplete="off"
                                value="{{ old('end_date') }}"
                                data-week-start="1"
                                data-autoclose="true"
                                data-today-highlight="true"
                                data-date-format="dd-mm-yyyy"
                                placeholder="dd-mm-yyyy"  readonly />
                            </div>
                        </div> --}}
                    
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="is_active">Is Active</label>
                                <select class="form-control" id="is_active" name="is_active" required> 
                                    <option value="1" selected>Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div> 
                        </div>
                      
                    </div>
                    
                    <button type="submit" class="btn btn-success submit_form">Submit</button>
                </div>

            </div>

        </form>
    </div>
</div>

@endsection


@section('styles_before')
<link rel="stylesheet" href="{{ asset('theme/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/js/plugins/select2/css/select2.min.css') }}">
@endsection

@section('scripts')
<script src="{{ asset('theme/js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/jquery.maskedinput/jquery.maskedinput.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/select2/js/select2.full.min.js') }}"></script>
<script>
    jQuery(function(){One.helpers(['datepicker', 'select2']);});
    $(document).ready(function(){
        // console.log('Page loaded')
        $(".phone").mask("99999999999");
    })

    $(".custom-control-input").change(function() {
    if(this.checked) {
        $('#is_core_project').hide();
        
     }
     else 
     {
        
       $('#is_core_project').show();
     }
   })

   



</script>

@endsection

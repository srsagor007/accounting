@extends('layouts.base')

@section('title', 'Edit Sub-Project')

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
                        <a class="link-fx" href="">Edit Sub-Project</a>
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
        <h2 class="content-heading">Edit Sub-Project</h2>

        <form action="{{ route('sub-project.update', ['sub_project' => $sub_project->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="block block-rounded">
               
                <div class="block-content block-content-full">

                    <div class="row">
                        <div class="col-md-5">
                            <label for="project_id">Projects *</label>
                            <select name="project_id" id="project_id" class="form-control" required>
                                <option value=""> Select Project</option>
                                @foreach ($projects as $project )
                                    <option value="{{$project->id}}" @if($project->id == $sub_project->project_id) Selected @endif>{{$project->project_name}}</option>
                                @endforeach
                            
                            </select>
                        </div>

                       
                    

                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="project_name">Project Name *</label>
                                <input type="text" name="project_name" id="project_name" class="form-control"
                                    value="{{  $sub_project->project_name }}"
                                    placeholder="" required />
                            </div>
                        </div>

                       
                    
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="short_name">Short Name</label>
                                <input type="text" name="short_name" id="short_name" class="form-control"
                                    value="{{ $sub_project->short_name }}"
                                     />
                            </div>
                        </div>
                       
                        

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="Project Area">Project Area </label>
                                <input type="text" name="project_area"  value="{{ $sub_project->project_area }}" class="form-control" placeholder="Project Area"  />
                               
                            </div>
                        </div>

                    

                       
                        {{-- <div class="row is_core_project col-md-12" id="is_core_project">
                           
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="project_approval_authority">Project Approval Authority </label>
                                    <input type="text" name="project_approval_authority" id="project_approval_authority" value="{{ $sub_project->project_approval_authority }}" class="form-control" />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="approval_ref_number">Approval Reference Number </label>
                                    <input type="text" name="approval_ref_number" id="approval_ref_number" value="{{ $sub_project->approval_ref_number }}" class="form-control"/>
                                </div>
                            </div>
    
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="address">Approval Date </label>
                                    <input type="text" name="approval_date" id="approval_date" class="form-control js-datepicker bg-white bg-white"
                                    autocomplete="off"
                                    value="{{ $sub_project->approval_date ? $sub_project->approval_date->format('d-m-Y') : '' }}"
                                    data-week-start="1"
                                    data-autoclose="true"
                                    data-today-highlight="true"
                                    data-date-format="dd-mm-yyyy"
                                    placeholder="dd-mm-yyyy"  readonly />
                                </div>
                            </div>
                        </div> --}}
                        

                        {{-- <div class="col-md-4">
                            <div class="form-group">
                                <label for="website">Start Date </label>
                                <input type="text" name="start_date" id="start_date" class="form-control js-datepicker bg-white bg-white"
                                autocomplete="off"
                                value="{{ $sub_project->start_date ? $sub_project->start_date->format('d-m-Y') : '' }}"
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
                                value="{{ $sub_project->end_date ? $sub_project->end_date->format('d-m-Y') : '' }}"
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
                                    <option value="1" @if($sub_project->is_active == 1) selected @endif>Yes</option>
                                    <option value="0" @if($sub_project->is_active == 0) selected @endif>No</option>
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
        var value = $('#is_core').val();
       
        if(value == 1) {
            $('#is_core_project').hide();
            
        }
        else 
        {
          $('#is_core_project').show();
        }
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

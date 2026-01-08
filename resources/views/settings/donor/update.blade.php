@extends('layouts.base')

@section('title', 'Update Donor')

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            {{-- <h1 class="flex-sm-fill h3 my-2">
                New User <small class="d-block d-sm-inline-block mt-2 mt-sm-0 font-size-base font-w400 text-muted">Tables transformed with dynamic features.</small>
            </h1> --}}
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">Donor</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="{{ route('donor.index') }}">Manage Donor</a>
                    </li>
                    <li class="breadcrumb-item">Update</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
@endsection


@section('content')
<div class="row">
    <div class="col-xl-8 offset-xl-2 col-sm-12">
        <x-alert />

        <form action="{{ route('donor.update', ['donor' => $donor->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="block block-rounded">
                <div class="block-header">
                    <h3 class="block-title">Update Donor Information</h3>
                </div>

                <div class="block-content block-content-full">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="donor_name">Donor Name *</label>
                                <input type="text" name="donor_name" id="donor_name" class="form-control"
                                    value="{{ $donor->donor_name }}"
                                    placeholder="" required />
                            </div>
                        </div>
                    
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="donor_person">Contact Person *</label>
                                <input type="text" name="donor_person" id="donor_person" class="form-control"
                                    value="{{ $donor->donor_person }}"
                                    required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="donor_type">Donor Type *</label>
                            <select name="donor_type" id="donor_type" class="form-control" required>
                                <option value="1" {{ $donor->donor_type == 1 ? 'selected' : '' }}>Local</option>
                                <option value="2" {{ $donor->donor_type == 2 ? 'selected' : '' }}>Foreign</option>
                               
                            </select>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" name="email"  value="{{ $donor->email }}" class="form-control" placeholder="email" required />
                               
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone_no">Phone *</label>
                                <input type="text" name="phone_no" id="phone_no" value="{{ $donor->phone_no }}" class="form-control phone" placeholder="01XXXXXXXXX" required />
                                <small class="helper">11 digit phone no</small>
                            </div>
                        </div>

                        
                        <div class="col-md-6">
                        <div class="form-group">
                            <label for="address">Address *</label>
                            <input type="text" name="address" id="address" value="{{ $donor->address }}" class="form-control" required/>
                        </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="website">Website *</label>
                                <input type="text" name="website" id="website" value="{{ $donor->website }}" class="form-control" required/>
                            </div>
                            </div>
                    
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="is_active">Is Active*</label>
                                <select class="form-control" id="is_active" name="is_active" required> 
                                    <option value="1" @if($donor->is_active ==  1) selected @endif>Yes</option>
                                    <option value="0" @if($donor->is_active ==  0) selected @endif>No</option>
                                </select>
                            </div> 
                        </div>
                      
                    </div>
                  


                    

                    <button type="submit" class="btn btn-success">Update</button>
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
        updateAge();
        $(".phone").mask("99999999999");
    })

    function updateAge()
    {
        var dob = $('#dob').val()
        if(dob.length) {
            var year = dob.split('-').pop();
            var currentYear = new Date().getFullYear();
            $('#age').val((currentYear - parseInt(year)))
        }
    }
</script>

@endsection

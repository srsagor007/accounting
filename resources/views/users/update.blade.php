@extends('layouts.base')

@section('title', 'Update User')

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            {{-- <h1 class="flex-sm-fill h3 my-2">
                New User <small class="d-block d-sm-inline-block mt-2 mt-sm-0 font-size-base font-w400 text-muted">Tables transformed with dynamic features.</small>
            </h1> --}}
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">User</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="{{ route('users.index') }}">Manage Users</a>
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

        <form action="{{ route('users.update', ['user' => $user->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="block block-rounded">
                <div class="block-header">
                    <h3 class="block-title">Update User Information</h3>
                </div>

                <div class="block-content block-content-full">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">User Full Name *</label>
                                <input type="text" name="name" id="name" class="form-control"
                                    value="{{ $user->name }}"
                                    placeholder="" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="last_educational_qual">Branch</label>
                                <select name="branch_id" id="branch_id" class="form-control" required>
                                    <option value="">-Select User Type-</option>
                                    @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ $user->branch_id == $branch->id ? 'selected' : '' }}>{{ $branch->branch_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email </label>
                                <input type="email" name="email" id="email" value="{{ $user->email }}" class="form-control"  />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="is_active">Employment Type *</label>
                                <select name="is_active" id="is_active" class="form-control" required>
                                    <option value="1" {{ $user->is_active == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $user->is_active == 0 ? 'selected' : '' }}>Inactive</option>
                                 
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="login_ip">Login Ip </label>
                                <input type="text" name="login_ip" id="login_ip" class="form-control"
                                    value="{{ $user->login_ip }}"
                                     />
                            </div>
                        </div>
                    </div>

                    {{-- <div class="row">
                        <div class="col-md-4">
                            <label for="gender">Gender *</label>
                            <select name="gender" id="gender" class="form-control" required>
                                <option value="1" {{ $user->gender == 1 ? 'selected' : '' }}>Male</option>
                                <option value="2" {{ $user->gender == 2 ? 'selected' : '' }}>Female</option>
                                <option value="3" {{ $user->gender == 3 ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="dob">Date of Birth *</label>
                                <input type="text" name="dob" id="dob" class="form-control js-datepicker bg-white"
                                    onchange="updateAge()"
                                    autocomplete="off"
                                    value="{{ $user->dob ? $user->dob->format('d-m-Y') : '' }}"
                                    data-week-start="1"
                                    data-autoclose="true"
                                    data-today-highlight="true"
                                    data-date-format="dd-mm-yyyy"
                                    placeholder="dd-mm-yyyy" required readonly />
                            </div>
                        </div>
                       
                        <div class="col-md-4">
                            <label for="blood_group">Blood Group</label>
                            <select name="blood_group" id="blood_group" class="form-control">
                                @foreach (Config::get('constants.blood_groups') as $index=>$bg)
                                <option value="{{ $index }}" {{ $user->blood_group == $index ? 'selected' : '' }}>{{ $bg }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Present Address *</label>
                        <input type="text" name="address" id="address" value="{{ $user->address }}" class="form-control" required/>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Permanent address *</label>
                        <input type="text" name="permanent_address" id="address" value="{{ $user->permanent_address }}" class="form-control" required/>
                    </div> --}}


                 

                    {{-- <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">Phone *</label>
                                <input type="text" name="phone" id="phone" value="{{ $user->phone }}" class="form-control phone" placeholder="01XXXXXXXXX" required />
                                <small class="helper">11 digit phone no</small>
                            </div>
                        </div>

                       
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nid">National ID *</label>
                                <input type="text" name="national_id" id="national_id" value="{{ $user->national_id }}" class="form-control " placeholder="7874XXXXXX" required />
                                
                            </div>
                        </div>
                   
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="photo">Photo</label>
                                <input type="file" name="photo" id="photo" class="form-control" />
                                <small>png,jpg,jpeg</small><br>
                                <a href="{{ url($user->photo_path) }}">View Photo</a>
                            </div>
                        </div>
                    </div> --}}

                  

                    {{-- <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="father_name">Father Name *</label>
                                <input type="text" name="father_name" id="father_name" value="{{ $user->father_name }}" class="form-control" required />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mother_name">Mother Name*</label>
                                <input type="text" name="mother_name" id="mother_name" value="{{ $user->mother_name }}" class="form-control" />
                            </div>
                        </div>
                    </div> --}}

                    {{-- <h2 class="content-heading border-bottom mb-4 pb-2">HR Info</h2>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="joining_date">Joining Date</label>
                                <input type="text" name="joining_date" id="joining_date"
                                    value="{{ $user->joining_date ? $user->joining_date->format('d-m-Y') : '' }}"
                                    autocomplete="off"
                                    data-week-start="1"
                                    data-autoclose="true"
                                    data-today-highlight="true"
                                    data-date-format="dd-mm-yyyy"
                                    placeholder="dd-mm-yyyy"
                                    class="form-control js-datepicker bg-white" readonly />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="last_educational_qual">Last Educational Qualification</label>
                                <select name="last_educational_qual" id="last_educational_qual" class="form-control" required>
                                    <option value="">-Select Educational Qualification-</option>
                                    @foreach ($educations as $education)
                                    <option value="{{ $education->id }}" {{ $user->last_educational_qual == $education->id ? 'selected' : '' }}>{{ $education->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="employee_designation">Designation</label>
                                <select name="employee_designation" id="employee_designation" class="form-control" required>
                                    <option value="">-Select Designation-</option>
                                    @foreach ($designations as $designation)
                                    <option value="{{ $designation->id }}" {{  $user->employee_designation == $designation->id ? 'selected' : '' }}>{{ $designation->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="job_status">Employment Type *</label>
                                <select name="job_status" id="job_status" class="form-control" required>
                                    <option value="1" {{ $user->job_status == 1 ? 'selected' : '' }}>Permanent</option>
                                    <option value="2" {{ $user->job_status == 2 ? 'selected' : '' }}>Part time</option>
                                    <option value="3" {{ $user->job_status == 3 ? 'selected' : '' }}>Contractual</option>
                                </select>
                            </div>
                        </div>
                    </div> --}}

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

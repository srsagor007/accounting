@extends('layouts.base')

@section('title', 'Add New User')

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            {{-- <h1 class="flex-sm-fill h3 my-2">
                New User <small class="d-block d-sm-inline-block mt-2 mt-sm-0 font-size-base font-w400 text-muted">Tables transformed with dynamic features.</small>
            </h1> --}}
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">User</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="">Add New User</a>
                    </li>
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
        <h2 class="content-heading">Add New User</h2>

        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="block block-rounded">
                <div class="block-header">
                    <h3 class="block-title">Create New User</h3>
                </div>

                <div class="block-content block-content-full">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">User Full Name *</label>
                                <input type="text" name="name" id="name" class="form-control"
                                    value="{{ old('name') }}"
                                    placeholder="" required />
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="userid">Login Name *</label>
                                <input type="text" name="userid" id="userid" class="form-control"
                                    value="{{ old('userid') }}"
                                    required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="userid">Password *</label>
                                <input type="password" name="password" id="password" class="form-control"
                                    value="{{ old('password') }}"
                                    required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="confirm_password">Verify Password *</label>
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                                    value="{{ old('confirm_password') }}"
                                    required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email </label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control"  />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="user_type_id">User Type *</label>
                                <select name="user_type_id" id="user_type_id" class="form-control" required>
                                    <option value="">-Select User Type-</option>
                                    @foreach ($user_types as $user_type)
                                    <option value="{{ $user_type->id }}" {{ old('user_type_id') == $user_type->id ? 'selected' : '' }}>{{ $user_type->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                       
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="last_educational_qual">Branch</label>
                                <select name="branch_id" id="branch_id" class="form-control" required>
                                    <option value="">-Select User Type-</option>
                                    @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->branch_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="is_active">Current Status *</label>
                                <select name="is_active" id="is_active" class="form-control" required>
                                    <option value="1" >Active</option>
                                    <option value="0" >Inactive</option>
                                    {{-- <option value="3" {{ old('job_status') == 3 ? 'selected' : '' }}>Contractual</option> --}}
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="login_ip">Login Ip </label>
                                <input type="text" name="login_ip" id="login_ip" class="form-control"
                                    value="{{ old('login_ip') }}"
                                     />
                            </div>
                        </div>
                    </div>

                  
                    <button type="submit" class="btn btn-success">Submit</button>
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

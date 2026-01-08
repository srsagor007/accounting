@extends('layouts.base')

@section('title', 'Dashboard')

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <h1 class="flex-sm-fill h3 my-2">
                 {{ __('Settings') }}
            </h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">  {{ __('Settings') }}</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="">  {{ __('Company Settings') }}</a>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</div>
@endsection


@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="block block-rounded">
            <x-alert />
            <div class="block-content tab-content">
                <div class="tab-pane active" id="ecom-general-config" role="tabpanel">
                    <form action="{{route('company.store')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">Company Name *</label>
                                <input type="text" name="company_name" id="name" class="form-control"
                                    value="{{ $company_info ? $company_info->company_name : ''}}"
                                    placeholder="" required />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">Company Address *</label>
                                <input type="text" name="company_address" id="name" class="form-control"
                                    value="{{ $company_info ? $company_info->company_address : '' }}"
                                    placeholder="" required />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">Company Address Part-2 </label>
                                <input type="text" name="company_address_two" id="name" class="form-control"
                                    value="{{ $company_info ? $company_info->company_address_two : '' }}"
                                    placeholder=""  />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">Company Address Part-3 </label>
                                <input type="text" name="company_address_three" id="name" class="form-control"
                                    value="{{ $company_info ? $company_info->company_address_three : '' }}"
                                    placeholder=""  />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">Contact No  </label>
                                <input type="text" name="contact_number" id="name" class="form-control"
                                    value="{{ $company_info ? $company_info->contact_number : '' }}"
                                    placeholder=""  />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">Company Website </label>
                                <input type="text" name="company_website" id="name" class="form-control"
                                    value="{{ $company_info ? $company_info->company_website : '' }}"
                                    placeholder=""  />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">Email ID </label>
                                <input type="text" name="email" id="name" class="form-control"
                                    value="{{ $company_info ? $company_info->email : '' }}"
                                    placeholder=""  />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">Land Phone Number  </label>
                                <input type="text" name="land_phone_number" id="name" class="form-control"
                                    value="{{ $company_info ? $company_info->land_phone_number : '' }}"
                                    placeholder=""  />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                            <label for="financial_start_month">Financial Start Month </label>
                            <select name="financial_start_month" id="financial_start_month" class="form-control" required>
                                <option value="1" {{ $company_info ? $company_info->financial_start_month  == 1 ? 'selected' : '' : '' }}>January</option>
                                <option value="2" {{ $company_info ? $company_info->financial_start_month  == 2 ? 'selected' : '' : '' }}>February</option>
                                <option value="3" {{ $company_info ? $company_info->financial_start_month  == 3 ? 'selected' : '' : '' }}>March</option>
                                <option value="4" {{ $company_info ? $company_info->financial_start_month  == 4 ? 'selected' : '' : '' }}>April</option>
                                <option value="5" {{ $company_info ? $company_info->financial_start_month  == 5 ? 'selected' : '' : '' }}>May</option>
                                <option value="6" {{ $company_info ? $company_info->financial_start_month  == 6 ? 'selected' : '' : '' }}>June</option>
                                <option value="7" {{ $company_info ? $company_info->financial_start_month  == 7 ? 'selected' : '' : '' }}>July</option>
                                <option value="8" {{ $company_info ? $company_info->financial_start_month  == 8 ? 'selected' : '' : '' }}>August</option>
                                <option value="9" {{ $company_info ? $company_info->financial_start_month  == 9 ? 'selected' : '' : '' }}>Septober</option>
                                <option value="10" {{ $company_info ? $company_info->financial_start_month  == 10 ? 'selected' : '' : '' }}>October</option>
                                <option value="11" {{ $company_info ? $company_info->financial_start_month  == 11 ? 'selected' : '' : '' }}>November</option>
                                <option value="12" {{ $company_info ? $company_info->financial_start_month  == 12 ? 'selected' : '' : '' }}>December</option>
                            </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">Book start date </label>
                                <input type="text" name="booking_start_date" id="booking_start_date" class="form-control js-datepicker bg-white bg-white"
                                autocomplete="off"
                                value="{{ $company_info && $company_info->booking_start_date ? $company_info->booking_start_date->format('d-m-Y') : '' }}"
                                data-week-start="1"
                                data-autoclose="true"
                                data-today-highlight="true"
                                data-date-format="dd-mm-yyyy"
                                placeholder="dd-mm-yyyy" required  />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="registration_no">Registration No </label>
                                <input type="text" name="registration_no" id="registration_no" class="form-control"
                                    value="{{ $company_info ? $company_info->registration_no : '' }}"
                                    placeholder=""  />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                            <label for="home_currency">Home Currency </label>
                            <select name="home_currency" id="home_currency" class="form-control" >
                                <option value="BDT" {{ $company_info ? $company_info->home_currency  == "BDT" ? 'selected' : '' : '' }}>BDT</option>
                                <option value="USD" {{ $company_info ? $company_info->home_currency  == "USD" ? 'selected' : '' : '' }}>USD</option>
                                <option value="RUPI" {{ $company_info ? $company_info->home_currency  == "RUPI" ? 'selected' : '' : '' }}>RUPI</option>
                            </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="name">No of Decimal Places </label>
                                <input type="text" name="no_of_decimal_places" id="name" class="form-control"
                                    value="{{ $company_info ? $company_info->no_of_decimal_places : '' }}"
                                    placeholder="2"  />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="photo">Company Logo</label>
                                <input type="file" name="company_logo" id="company_logo" class="form-control" />
                                <small>png,jpg,jpeg</small>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                            <label for="is_voucher_approve">Is Voucher Approved *</label>
                            <select name="is_voucher_approve" id="is_voucher_approve" class="form-control" required>
                                <option value="0" {{ $company_info ? $company_info->is_voucher_approve  == 0 ? 'selected' : '' : '' }}>Yes</option>
                                <option value="1" {{ $company_info ? $company_info->is_voucher_approve  == 1 ? 'selected' : '' : '' }}>No</option>
                            </select>
                            </div>
                        </div>
    
                        <div class="col-md-12">
                            <div class="form-group">
                            <label for="is_active">Status *</label>
                            <select name="is_active" id="is_active" class="form-control" required>
                                <option value="1" {{ $company_info ? $company_info->is_active  == 1 ? 'selected' : '' : '' }}>Active</option>
                                <option value="0" {{ $company_info ? $company_info->is_active  == 0 ? 'selected' : '' : '' }}>Inactive</option>
                            </select>
                            </div>
                        </div>
                        <div class="form-group">
                                <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
              
            </div>
        </div>
        <!-- END Extra Info Tabs -->
    </div>
</div>

@endsection


@section('styles')
<link rel="stylesheet" href="{{ asset('theme/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection

@section('scripts')
<script src="{{ asset('theme/js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/flatpickr/flatpickr.min.js') }}"></script>

<script>
    jQuery(function(){One.helpers(['flatpickr', 'datepicker']);});
    $(document).ready(function(){
        // console.log('Page loaded')
    })
</script>

@endsection
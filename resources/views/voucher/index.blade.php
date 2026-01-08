@extends('layouts.base')

@section('title', 'Manage Voucher')

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <h1 class="flex-sm-fill h3 my-2">
                Manage Voucher
            </h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item">Voucher</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="#">Manage Voucher</a>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
</div>
@endsection

@section('content')
<x-alert />
<div class="row">
    <div class="col-md-12">
        <div class="panel" style="padding: 0px 0px !important;">
            <div class="panel-body">
                <form action="{{ route('transactions.voucherList') }}"  id="filter_result" method="post">
                    @csrf
                    <div class="form-row">
                       
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="currency_type">Project </label>
                                <select name="project_id" id="project_id" class="form-control js-select2">
                                    <option value=""> Select Project</option>
                                    @foreach ($projects as $key => $project)
                                        <option value="{{$project->id}}" @if($request->project_id == $project->id  ) Selected @endif  > {{$project->project_code}} - {{$project->project_name}}</option>
                                    @endforeach
                                    
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="currency_type">Voucher Type </label>
                                <select name="voucher_type" id="voucher_type" class="form-control" >
                                    <option value=""> Select Project</option>
                                    <option value="0" @if(0 == $request->voucher_type  ) Selected @endif> All Voucher </option>
                                    <option value="1" @if(1 == $request->voucher_type  ) Selected @endif> Receive Voucher</option>
                                    <option value="2" @if(2 == $request->voucher_type  ) Selected @endif> Payment Voucher</option>
                                    <option value="3" @if(3 == $request->voucher_type  ) Selected @endif> Journal Voucher</option>
                                    <option value="4" @if(4 == $request->voucher_type  ) Selected @endif> Contra Voucher</option>
                                </select>
                            </div>
                        </div>
                       
            
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="currency_type">Voucher From Date </label>
                                <input type="text" name="voucher_from_date" id="voucher_from_date" class="form-control js-datepicker bg-white bg-white"
                               
                                autocomplete="off"
                                value="{{ $request->voucher_from_date }}"
                                data-week-start="1"
                                data-autoclose="true"
                                data-today-highlight="true"
                                data-date-format="dd-mm-yyyy"
                                placeholder="dd-mm-yyyy" required  />
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="currency_type">Voucher To Date </label>
                                <input type="text" name="voucher_to_date" id="voucher_to_date" class="form-control js-datepicker bg-white bg-white"
                               
                                autocomplete="off"
                                value="{{ $request->voucher_to_date }}"
                                data-week-start="1"
                                data-autoclose="true"
                                data-today-highlight="true"
                                data-date-format="dd-mm-yyyy"
                                placeholder="dd-mm-yyyy" required  />
                            </div>
                        </div>
                        
                        <div class="col-md-1">
                            <div class="form-group" style="    float: right;">
                                <br>
                                <button style="margin-top: 5px;" id="submit_button"
                                    class="btn btn-primary pull-right">show</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="block block-rounded">
   

    <div class="block-content block-content-full">
        <table class="table" id="voucher_list" >
            <thead>
                <tr>
                <th>Sl.</th>
                <th>Project</th>
                <th>Voucher No</th>
                <th>Date</th>
                <th>Voucher Type</th>
                <th>Amount</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody class="add_item">
                @foreach ($voucher_lists as $key => $voucher_list )
                <tr>
                    <td>{{++$key}}</td>
                    <td>{{$voucher_list->project->project_name}}</td>
                    <td>{{$voucher_list->voucher_no}}</td>
                    <td>{{$voucher_list->voucher_date ? $voucher_list->voucher_date->format('d-m-Y') : ''}}</td>
                    <td>{{$voucher_list->voucher_type->voucher_type_name}}</td>
                    <td>{{$voucher_list->voucher_amount}}</td>
                    <td> 
                        @if($voucher_list->supporting_file) 
                            <a  class="btn btn-sm btn-alt-primary js-tooltip-enabled" title="Supporting File" href="{{ url('storage/'.$voucher_list->supporting_file) }}"> <i class="fa fa-fw fa-link"></i> </a>
                        @endif
                            <a  class="btn btn-sm btn-alt-primary js-tooltip-enabled" href="{{route('voucher.voucher_detail', $voucher_list->id)}}"> <i class="si si-printer mr-1"></i> </a>
                            <a  class="btn btn-sm btn-alt-primary js-tooltip-enabled" href="{{route('transactions.voucher_edit', $voucher_list->id)}}"> <i class="fa fa-fw fa-pen"></i> </a>
                            {{-- <a  class="btn btn-sm btn-alt-danger js-tooltip-enabled" href="{{route('voucher.delete', $voucher_list->id)}}" onclick="return confirm('Do you want to Delete this?');" > <i class="fa fa-fw fa-times"></i> </a>  --}}
                            <a  class="btn btn-sm btn-alt-danger js-tooltip-enabled" href="{{ route('voucher.delete', ['voucher_id' => $voucher_list->id, 'project_id' => request('project_id'), 'voucher_type' => request('voucher_type'), 'voucher_from_date' => request('voucher_from_date'), 'voucher_to_date' => request('voucher_to_date')]) }}" onclick="return confirm('Do you want to Delete this?');" ><i class="fa fa-fw fa-times"></i></a>
                            
                        @if($voucher_list->status_id == 0) 
                        
                        <a class="btn btn-sm btn-alt-success js-tooltip-enabled" href="{{ route('voucher.approve_voucher', ['voucher_id' => $voucher_list->id, 'project_id' => request('project_id'), 'voucher_type' => request('voucher_type'), 'voucher_from_date' => request('voucher_from_date'), 'voucher_to_date' => request('voucher_to_date')]) }}" onclick="return confirm('Do you want to Approve this?');" ><i class="fa fa-fw fa-thumbs-up"></i></a>

                        {{-- <a  class="btn btn-sm btn-alt-success js-tooltip-enabled" href="{{route('voucher.approve_voucher', $voucher_list->id)}}" onclick="return confirm('Do you want to Approve this?');" > <i class="fa fa-fw fa-thumbs-up"></i> </a>  --}}
                        @endif

                       </td>
                </tr> 
                @endforeach
                
            </tbody>
           </table>
           
    </div>

</div>



@endsection


@section('styles_before')
<link rel="stylesheet" href="{{ asset('theme/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/js/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/js/plugins/flatpickr/flatpickr.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/js/plugins/datatables/dataTables.bootstrap4.css') }}">
<link rel="stylesheet" href="{{ asset('theme/js/plugins/datatables/buttons-bs4/buttons.bootstrap4.min.css') }}">
@endsection


@section('scripts')

<script src="{{ asset('theme/js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>


<script>
    $(document).ready( function () {
        $('#voucher_list').DataTable({
          searching: false,
          dom: 'rtip',
          ordering:  false
        });
    } );
  </script>

<script type="text/javascript">
jQuery(function(){One.helpers(['flatpickr', 'datepicker','select2']);}); 
    $(document).ready(function() {

        

    })

    function confirmPasswordReset() {
        return confirm('Are you sure want to reset password?');
    }

    function confirmActivate() {
        return confirm('Are you sure want to activate user?');
    }

    function confirmDeactivate() {
        return confirm('Are you sure want to deactivate user?');
    }

</script>

@endsection

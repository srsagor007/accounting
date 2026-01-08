@extends('layouts.base')

@section('title', 'Manage Donor')

<style>
    dl, ol, ul {
    margin-top: 0;
    margin-bottom: 0rem !important;
}

    body {
      padding: 2rem;
    }
    label {
      display: block;
    }
    label span:before {
      content: ' ';
    }
    fieldset fieldset {
      border: none;
      padding: 0 0 0 1ch;
    }
    </style>

@section('breadcrumb')
<div class="bg-body-light">
    <div class="content content-full">
        <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
            <h1 class="flex-sm-fill h3 my-2">
                Manage Project Wise Chart Of Accounts
            </h1>
            <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-alt">
                    <li class="breadcrumb-item"> Chart Of Accounts</li>
                    <li class="breadcrumb-item" aria-current="page">
                        <a class="link-fx" href="#">Manage Project Wise Chart Of Accounts</a>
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
        <div class="col-lg-6">
            <div class="block block-rounded block-mode-loading-oneui">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Project Wise Chart Of Accounts</h3>
                    <div class="block-options">
                       
                    </div>
                </div>
                <div class="block-content">
                    <form action="{{ route('project_mcoa.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                    <select name="project_id" id="project_id" class="form-control js-select2" onchange="project_id_change($(this).val())">
                        <option value=""> Select Project</option>
                        @foreach ($projects as $project)
                            <option value="{{$project->id}}">{{$project->project_code}} - {{$project->project_name}}</option>
                        @endforeach
                        
                    </select>
                    <br>
                    <fieldset class="nested-multiselect">
                    @foreach ($chart_of_accounts as $chart_of_account)
                        @php
                        $chartAccountLevel1 = $chart_of_account->child_account->pluck('id')->toArray();
                        @endphp 
                        <div class="d-flex align-items-start">
                            <div class="py-2"> 
                            <input type="checkbox" class="option" @if (count($chartAccountLevel1) > 0)
                                
                             data-children="{{implode(" ", $chartAccountLevel1)}}" @endif id="{{$chart_of_account->id}}" name="master_coa_id[]" value="{{$chart_of_account->id}}">
                            </div>
                            <li class="nav-main-item w-100 ">
                                <a class="nav-main-link w-100 @if(count($chartAccountLevel1) > 0)nav-main-link-submenu @endif"  @if(count($chartAccountLevel1) > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                    <label for="mcoa-{{$chart_of_account->id}}"> [{{$chart_of_account->account_code}}] - {{$chart_of_account->account_name}}</label>
                                </a>
                                
                                @foreach ($chart_of_account->child_account as $child_account )
                                    @php
                                    $chartAccountLevel2 = $child_account->child_account->pluck('id')->toArray();
                                    @endphp 
                                    <ul class="nav-main-submenu d-flex">                                       
                                        
                                            <div class="py-2 mr-2"> 
                                                <input type="checkbox" class="subOption" @if (count($chartAccountLevel2) > 0)
                                                    
                                                  data-children="{{implode(' ', $chartAccountLevel2)}}" @endif  data-parent="{{$chart_of_account->id}}" id="{{$child_account->id}}" name="master_coa_id[]" value="{{$child_account->id}}">
                                            </div>
                                            <li class="nav-main-item w-100">
                                                <a class="nav-main-link w-100 @if(count($chartAccountLevel2) > 0)nav-main-link-submenu @endif"  @if(count($chartAccountLevel2) > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                    <label for="mcoa-{{$child_account->id}}"> [{{$child_account->account_code}}] - {{$child_account->account_name}}</label>
                                                </a>
                                            
                                                @foreach ($child_account->child_account as $child_account_level_3 )
                                                @php
                                                $chartAccountLevel3 = $child_account_level_3->child_account->pluck('id')->toArray();
                                                @endphp 
                                                <ul class="nav-main-submenu d-flex">
                                                    <div class="py-2 mr-2"> 
                                                        <input type="checkbox" class="subOption" @if (count($chartAccountLevel3) > 0)
                                                            
                                                         data-children="{{implode(' ', $chartAccountLevel3)}}" @endif data-parent="{{$child_account->id}}"   id="{{$child_account_level_3->id}}" name="master_coa_id[]" value="{{$child_account_level_3->id}}">
                                                    </div>
                                                    <li class="nav-main-item w-100">
                                                        <a class="nav-main-link w-100 @if(count($chartAccountLevel3) > 0)nav-main-link-submenu @endif"  @if(count($chartAccountLevel3) > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                            <label for="mcoa-{{$child_account_level_3->id}}"> [{{$child_account_level_3->account_code}}] - {{$child_account_level_3->account_name}}</label>
                                                          
                                                        </a>
                                                        @foreach ($child_account_level_3->child_account as $child_account_level_4 )
                                                        @php
                                                        $chartAccountLevel4 = $child_account_level_4->child_account->pluck('id')->toArray();
                                                        @endphp 
                                                        <ul class="nav-main-submenu d-flex">
                                                            <div class="py-1 mr-2"> 
                                                                <input type="checkbox" @if (count($chartAccountLevel4) > 0)
                                                                    
                                                                 data-children="{{implode(' ',  $chartAccountLevel4)}}" @endif class="subOption" data-parent="{{$child_account_level_3->id}}" id="{{$child_account_level_4->id}}" name="master_coa_id[]" value="{{$child_account_level_4->id}}">
                                                            </div>
                                                            <li class="nav-main-item w-100">
                                                                <a class="nav-main-link w-100 @if(count($chartAccountLevel4) > 0)nav-main-link-submenu @endif"  @if(count($chartAccountLevel4) > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                                    <label for="mcoa-{{$child_account_level_4->id}}"> [{{$child_account_level_4->account_code}}] - {{$child_account_level_4->account_name}}</label>
                                                                    
                                                                </a>
                                                                @foreach ($child_account_level_4->child_account as $child_account_level_5 )
                                                                @php
                                                                $chartAccountLevel5 = $child_account_level_5->child_account->pluck('id')->toArray();
                                                                @endphp
                                                                    <ul class="nav-main-submenu d-flex">
                                                                        <div class="py-2 mr-2"> 
                                                                            <input type="checkbox" @if (count($chartAccountLevel5) > 0) data-children="{{implode(' ',  $chartAccountLevel5)}}" @endif class="subOption"  data-parent="{{$child_account_level_4->id}}" id="{{$child_account_level_5->id}}" name="master_coa_id[]" value="{{$child_account_level_5->id}}">
                                                                        </div>
                                                                        <li class="nav-main-item w-100">
                                                                            <a class="nav-main-link @if(count($chartAccountLevel5) > 0)nav-main-link-submenu @endif"  @if(count($chartAccountLevel5) > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                                                <label for="mcoa-{{$child_account_level_5->id}}"> [{{$child_account_level_5->account_code}}] - {{$child_account_level_5->account_name}}</label>
                                                                              
                                                                            </a>
                                                                            @foreach ($child_account_level_5->child_account as $child_account_level_6 )
                                                                            @php
                                                                            $chartAccountLevel6 = $child_account_level_6->child_account->pluck('id')->toArray();
                                                                            @endphp
                                                                            <ul class="nav-main-submenu d-flex">
                                                                                <div class="py-2 mr-2"> 
                                                                                    <input type="checkbox" @if (count($chartAccountLevel6) > 0) data-children="{{implode(' ', $chartAccountLevel6)}}" @endif class="subOption"  data-parent="{{$child_account_level_5->id}}" id="{{$child_account_level_6->id}}" name="master_coa_id[]" value="{{$child_account_level_6->id}}">
                                                                                </div>
                                                                                <li class="nav-main-item w-100">
                                                                                    <a class="nav-main-link w-100 @if(count($chartAccountLevel6) > 0)nav-main-link-submenu @endif"  @if(count($chartAccountLevel6) > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                                                       
                                                                                        <label for="mcoa-{{$child_account_level_6->id}}"> [{{$child_account_level_6->account_code}}] - {{$child_account_level_6->account_name}}</label>
                                                                                    </a>
        
                                                                                    @foreach ($child_account_level_6->child_account as $child_account_level_7 )
                                                                                    @php
                                                                                    $chartAccountLevel7 = $child_account_level_7->child_account->pluck('id')->toArray();
                                                                                    @endphp
                                                                                    <ul class="nav-main-submenu d-flex">
                                                                                        <div class="py-2 mr-2"> 
                                                                                            <input type="checkbox" class="subOption" @if (count($chartAccountLevel7) > 0) data-children="{{implode(' ', $chartAccountLevel7)}}" @endif  data-parent="{{$child_account_level_6->id}}" id="{{$child_account_level_7->id}}" name="master_coa_id[]" value="{{$child_account_level_7->id}}">
                                                                                        </div>
                                                                                        <li class="nav-main-item w-100">
                                                                                            <a class="nav-main-link w-100 @if(count($chartAccountLevel7) > 0)nav-main-link-submenu @endif"  @if(count($chartAccountLevel7) > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                                                            
                                                                                                <label for="mcoa-{{$child_account_level_7->id}}"> [{{$child_account_level_7->account_code}}] - {{$child_account_level_7->account_name}}</label>
                                                                                            </a>
                                                                                        </li>
                                                                                    </ul>
                                                                                @endforeach
        
                                                                                </li>
                                                                            </ul>
                                                                        @endforeach
                                                                        </li>
                                                                    </ul>
                                                                @endforeach
                                                            </li>
                                                        </ul>
                                                        @endforeach
                                                    </li>
                                                </ul>
                                              @endforeach
                                            </li>
                                    </ul>
                                @endforeach
                                
                            </li>
                        </div>
                    @endforeach
                    </fieldset>
                    <button type="submit" class="btn btn-success submit_form">Submit</button>
                </form>
                </div>
                
            </div>
        </div>
        <div class="col-lg-6">
            <div class="row">
                <div class="col-lg-12">
                    <div class="block block-rounded block-mode-loading-oneui">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Project Chart Of Accounts</h3>
                            <div class="block-options">
                            
                            </div>
                        </div>
                        <div class="block-content" id="edit_account_already_add">
                           
                          
                        </div>
                        
                    </div>
                </div>
                
            </div>
        </div>
    </div>


@endsection


@section('styles_before')
<link rel="stylesheet" href="{{ asset('theme/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/js/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('theme/js/plugins/flatpickr/flatpickr.min.css') }}">
@endsection


@section('scripts')

<script src="{{ asset('theme/js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/select2/js/select2.full.min.js') }}"></script>

<script>

    jQuery(function(){One.helpers(['flatpickr', 'datepicker','select2']);}); 
  
    function function_new(id,name,payment_type)
    {
        let actionUrl = $("#edit-account form").data("action")
            actionUrl = actionUrl.replace(':id', id)
            $("#edit-account form").attr("action", actionUrl)

        $('#edit-account input[name=account_name]').val(name)
        $('#edit-account select[name=payment_type_id]').val(payment_type)
       
    }

const setInputState = (el, state) => {
  if (state === 'indeterminate') {
    el.indeterminate = true
  } else {
    el.indeterminate = false
    el.checked = state
  }
}

const updateOwned = (el) => {
  if (el.hasAttribute('data-children')) {
    let state = el.checked
    el.getAttribute('data-children').split(' ').forEach(id => {
      let owned = document.getElementById(id)
      setInputState(owned, state)
      updateOwned(owned)
    })
  }
}

const updateOwner = (el) => {
  if (el.hasAttribute('data-parent')) {
    let owner = document.getElementById(el.getAttribute('data-parent'))
    let states = []
    let collectiveState
    owner.getAttribute('data-children').split(' ').every(id => {
      let owned = document.getElementById(id)
      let state = owned.indeterminate === true ? 'indeterminate' : owned.checked
      if (states.length > 0 && states.indexOf(state) === -1) {
        collectiveState = 'indeterminate'
        return false
      } else {
        states.push(state)
        return true
      }
    })
    collectiveState = collectiveState || states[0]
    setInputState(owner, collectiveState)
    updateOwner(owner)
  }
}

document.querySelectorAll('.nested-multiselect').forEach( multiselect => {    
  multiselect.querySelectorAll('input[type="checkbox"][data-children], input[type="checkbox"][data-parent]').forEach(input => {
    input.addEventListener('change', event => {
        
      updateOwned(event.currentTarget)
      updateOwner(event.currentTarget)
    })
  })
})

function project_id_change(project_id)
{
    var w = document.getElementsByTagName('input'); 
      for(var i = 0; i < w.length; i++){ 
        if(w[i].type=='checkbox'){ 
          w[i].checked = false; 
          updateOwned(w[i])
          updateOwner(w[i])
        }
      }
    if(project_id > 0)
    {
        action_url = '{{ route("mastercoa.projectMoc") }}'+'/'+project_id;
		    $.ajax({
		        url: action_url,
		        dataType: 'json',
		        success: function(res) {
                  
                    document.querySelectorAll('.nested-multiselect').forEach( multiselect => {   
                    multiselect.querySelectorAll('input[type="checkbox"][data-children], input[type="checkbox"][data-parent]').forEach(input => {

                        Object.keys(res).forEach(function(key) {
                            if (res[key] == input['id']) 
                            {
                                let test = $("#" + input['id']).prop('checked', true);
                                myElement = document.getElementById(input['id']);
                                // updateOwned(myElement) // select all child it has 
                                updateOwner(myElement) // select own parent 
                            }
                        });
                                                                    
                    })
                    })

		        }
		});

        // all ready selected Show 

        action_url = '{{ route("mastercoa.project_selected_coa") }}'+'/'+project_id;
		    $.ajax({
		        url: action_url,
		        dataType: 'html',
		        success: function(res) {
                    // console.log(res);
                   $('#edit_account_already_add').html(res);
		        }
		});
    }
    
}

</script>

@endsection

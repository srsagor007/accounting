@foreach ($chart_of_accounts_new as $chart_of_account)
                             <li class="nav-main-item">
                                <a class="nav-main-link @if($chart_of_account->child_account->count() > 0)nav-main-link-submenu @endif"  @if($chart_of_account->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                    <i class="nav-main-link-icon si si-puzzle"></i>
                                    <span class="nav-main-link-name" onclick="function_new('{{$chart_of_account->id}}','{{$chart_of_account->account_name}}','{{$chart_of_account->payment_type_id}}')">[{{$chart_of_account->account_code}}] - {{$chart_of_account->account_name}} </span>
                                </a>
                                @foreach ($chart_of_account->child_account as $child_account )
                                    <ul class="nav-main-submenu">
                                        <li class="nav-main-item">
                                            <a class="nav-main-link @if($child_account->child_account->count() > 0)nav-main-link-submenu @endif"  @if($child_account->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                <span class="nav-main-link-name" onclick="function_new('{{$child_account->id}}','{{$child_account->account_name}}','{{$child_account->payment_type_id}}')" >[{{$child_account->account_code}}] - {{$child_account->account_name}}</span>
                                            </a>
                                       
                                        @foreach ($child_account->child_account as $child_account_level_3 )
                                            <ul class="nav-main-submenu">
                                                <li class="nav-main-item">
                                                    <a class="nav-main-link @if($child_account_level_3->child_account->count() > 0)nav-main-link-submenu @endif"  @if($child_account_level_3->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                        <span class="nav-main-link-name" onclick="function_new('{{$child_account_level_3->id}}','{{$child_account_level_3->account_name}}','{{$child_account_level_3->payment_type_id}}')" >[{{$child_account_level_3->account_code}}] - {{$child_account_level_3->account_name}} </span>
                                                    </a>
                                                    @foreach ($child_account_level_3->child_account as $child_account_level_4 )
                                                    <ul class="nav-main-submenu">
                                                        <li class="nav-main-item">
                                                            <a class="nav-main-link @if($child_account_level_4->child_account->count() > 0)nav-main-link-submenu @endif"  @if($child_account_level_4->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                                <span class="nav-main-link-name" onclick="function_new('{{$child_account_level_4->id}}','{{$child_account_level_4->account_name}}','{{$child_account_level_4->payment_type_id}}')" >[{{$child_account_level_4->account_code}}] - {{$child_account_level_4->account_name}} </span>
                                                            </a>
                                                            @foreach ($child_account_level_4->child_account as $child_account_level_5 )
                                                                <ul class="nav-main-submenu">
                                                                    <li class="nav-main-item">
                                                                        <a class="nav-main-link @if($child_account_level_5->child_account->count() > 0)nav-main-link-submenu @endif"  @if($child_account_level_5->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                                            <span class="nav-main-link-name" onclick="function_new('{{$child_account_level_5->id}}','{{$child_account_level_5->account_name}}','{{$child_account_level_5->payment_type_id}}')" >[{{$child_account_level_5->account_code}}] - {{$child_account_level_5->account_name}} </span>
                                                                        </a>
                                                                        @foreach ($child_account_level_5->child_account as $child_account_level_6 )
                                                                        <ul class="nav-main-submenu">
                                                                            <li class="nav-main-item">
                                                                                <a class="nav-main-link @if($child_account_level_6->child_account->count() > 0)nav-main-link-submenu @endif"  @if($child_account_level_6->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                                                    <span class="nav-main-link-name" onclick="function_new('{{$child_account_level_6->id}}','{{$child_account_level_6->account_name}}','{{$child_account_level_6->payment_type_id}}')">[{{$child_account_level_6->account_code}}] - {{$child_account_level_6->account_name}}</span>
                                                                                </a>
    
                                                                                @foreach ($child_account_level_6->child_account as $child_account_level_7 )
                                                                                <ul class="nav-main-submenu">
                                                                                    <li class="nav-main-item">
                                                                                        <a class="nav-main-link @if($child_account_level_7->child_account->count() > 0)nav-main-link-submenu @endif"  @if($child_account_level_7->child_account->count() > 0) data-toggle="submenu" aria-haspopup="true" aria-expanded="false" href="#" @endif>
                                                                                            <span class="nav-main-link-name" onclick="function_new('{{$child_account_level_7->id}}','{{$child_account_level_7->account_name}}','{{$child_account_level_7->payment_type_id}}')">[{{$child_account_level_7->account_code}}] - {{$child_account_level_7->account_name}}</span>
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
@endforeach
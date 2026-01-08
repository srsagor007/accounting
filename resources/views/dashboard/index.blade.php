@extends('layouts.base')

@section('title', 'Dashboard')

@section('breadcrumb')

@endsection

<style>
    .text-muted-new {
    color: #090a0a !important;
}
</style>

@section('content')

<div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2 text-center text-sm-left mb-3">
    <div class="flex-sm-fill">
        <h1 class="h3 font-w700 mb-2">
            Main Dashboard
        </h1>
        <h2 class="h6 font-w500 text-muted-new mb-0">
            Welcome <a class="font-w600" href="javascript:void(0)">{{ auth()->user()->name }}</a>,
            you are logged in as <strong>{{ auth()->user()->is_superuser ? 'Super Admin' : (session()->has('role') ? session('role')->title : '') }}</strong>
        </h2>
    </div>
</div>

<div class="row row-deck">
    <div class="col-sm-6 col-xl-3" >
        <div class="block block-rounded d-flex flex-column" style="background-color: #e3c4c2;">
            <div class="block-content block-content-full flex-grow-1 d-flex justify-content-between align-items-center">
                <dl class="mb-0">
                    <dt class=" font-w700">0 BDT</dt>
                    <dd class="text-muted-new mb-0">Available Cash Balance </dd>
                </dl>
              
            </div>
           
        </div>
    </div>

    
    <div class="col-sm-6 col-xl-3" >
        <div class="block block-rounded d-flex flex-column" style="background-color: #adec97;">
            <div class="block-content block-content-full flex-grow-1 d-flex justify-content-between align-items-center">
                <dl class="mb-0">
                    <dt class=" font-w700">0 BDT</dt>
                    <dd class="text-muted-new mb-0">Available Bank Balance
                    </dd>
                </dl>
                
            </div>
        </div>
    </div>
   

    <div class="col-sm-6 col-xl-3" >
        <div class="block block-rounded d-flex flex-column" style="background-color: #d8c05e;">
            <div class="block-content block-content-full flex-grow-1 d-flex justify-content-between align-items-center">
                <dl class="mb-0">
                    <dt class=" font-w700">0 BDT</dt>
                    <dd class="text-muted-new mb-0">Today's Received </dd>
                </dl>
               
            </div>
        </div>
    </div>


    <div class="col-sm-6 col-xl-3">
        <div class="block block-rounded d-flex flex-column"  style="background-color: #7d6daf;">
            <div class="block-content block-content-full flex-grow-1 d-flex justify-content-between align-items-center">
                <dl class="mb-0">
                    <dt class=" font-w700">0 BDT</dt>
                    <dd class="text-muted-new mb-0">Today's Payment</dd>
                </dl>
             
            </div>
        </div>
    </div>
    
</div>
<div class="row">
    <div class="col-xl-8 d-flex flex-column">
        <!-- Earnings Summary -->
        <div class="block block-rounded flex-grow-1 d-flex flex-column">
            <div class="block-header block-header-default">
                <h3 class="block-title">Earnings Summary</h3>
                <div class="block-options">
                    <button type="button" class="btn-block-option" data-toggle="block-option" data-action="state_toggle" data-action-mode="demo">
                        <i class="si si-refresh"></i>
                    </button>
                    <button type="button" class="btn-block-option">
                        <i class="si si-settings"></i>
                    </button>
                </div>
            </div>
            <div class="block-content block-content-full flex-grow-1 d-flex align-items-center">
                <!-- Earnings Chart Container -->
                <!-- Chart.js Chart is initialized in js/pages/be_pages_dashboard.min.js which was auto compiled from _js/pages/be_pages_dashboard.js -->
                <!-- For more info and examples you can check out http://www.chartjs.org/docs/ -->
                <canvas class="js-chartjs-earnings"></canvas>
            </div>
            <div class="block-content bg-body-light">
                <div class="row items-push text-center w-100">
                    <div class="col-sm-4">
                        <dl class="mb-0">
                            <dt class="font-size-h3 font-w700">
                                <i class="fa fa-arrow-up font-size-lg text-success"></i> 2.5%
                            </dt>
                            <dd class="text-muted-new mb-0">Customer Growth</dd>
                        </dl>
                    </div>
                    <div class="col-sm-4">
                        <dl class="mb-0">
                            <dt class="font-size-h3 font-w700">
                                <i class="fa fa-arrow-up font-size-lg text-success"></i> 3.8%
                            </dt>
                            <dd class="text-muted-new mb-0">Page Views</dd>
                        </dl>
                    </div>
                    <div class="col-sm-4">
                        <dl class="mb-0">
                            <dt class="font-size-h3 font-w700">
                                <i class="fa fa-arrow-up font-size-lg text-success"></i> 1.7%
                            </dt>
                            <dd class="text-muted-new mb-0">New Products</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
        <!-- END Earnings Summary -->
    </div>
    <div class="col-xl-4 d-flex flex-column">
        <!-- Last 2 Weeks -->
        <!-- Sparkline Charts (.js-sparkline class is initialized in Helpers.sparkline() -->
        <!-- For more info and examples you can check out http://omnipotent.net/jquery.sparkline/#s-about -->
        <div class="row row-deck flex-grow-1">
            <div class="col-md-6 col-xl-12">
                <div class="block block-rounded d-flex flex-column">
                    <div class="block-content block-content-full flex-grow-1 d-flex justify-content-between">
                        <dl class="mb-0">
                            <dt class="font-size-h2 font-w700">570</dt>
                            <dd class="text-muted-new mb-0">Recived Voucher</dd>
                        </dl>
                        <div>
                            <div class="d-inline-block px-2 py-1 rounded-lg font-size-sm font-w600 text-danger bg-danger-light">
                                <i class="fa fa-caret-down mr-1"></i>
                                2.2%
                            </div>
                        </div>
                    </div>
                    <div class="block-content p-1 text-center overflow-hidden">
                        <!-- Sparkline Line: Orders -->
                        <span class="js-sparkline" data-type="line"
                              data-points="[33,29,32,37,38,30,34,28,43,45,26,45,49,39]"
                              data-width="100%"
                              data-height="70px"
                              data-chart-range-min="20"
                              data-line-color="rgba(210, 108, 122, .4)"
                              data-fill-color="rgba(210, 108, 122, .15)"
                              data-spot-color="transparent"
                              data-min-spot-color="transparent"
                              data-max-spot-color="transparent"
                              data-highlight-spot-color="#D26C7A"
                              data-highlight-line-color="#D26C7A"
                              data-tooltip-suffix="Orders"></span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-12">
                <div class="block block-rounded d-flex flex-column">
                    <div class="block-content block-content-full flex-grow-1 d-flex justify-content-between">
                        <dl class="mb-0">
                            <dt class="font-size-h2 font-w700">$5,234.21</dt>
                            <dd class="text-muted-new mb-0">Total Payment Voucher</dd>
                        </dl>
                        <div>
                            <div class="d-inline-block px-2 py-1 rounded-lg font-size-sm font-w600 text-success bg-success-light">
                                <i class="fa fa-caret-up mr-1"></i>
                                4.2%
                            </div>
                        </div>
                    </div>
                    <div class="block-content p-1 text-center oveflow-hidden">
                        <!-- Sparkline Line: Earnings -->
                        <span class="js-sparkline" data-type="line"
                              data-points="[716,1185,750,1365,956,890,1200,968,1158,1025,920,1190,720,1352]"
                              data-width="100%"
                              data-height="70px"
                              data-chart-range-min="300"
                              data-line-color="rgba(70,195,123, .4)"
                              data-fill-color="rgba(70,195,123, .15)"
                              data-spot-color="transparent"
                              data-min-spot-color="transparent"
                              data-max-spot-color="transparent"
                              data-highlight-spot-color="#46C37B"
                              data-highlight-line-color="#46C37B"
                              data-tooltip-prefix="$"></span>
                    </div>
                </div>
            </div>
            <div class="col-xl-12">
                <div class="block block-rounded d-flex flex-column">
                    <div class="block-content block-content-full flex-grow-1 d-flex justify-content-between">
                        <dl class="mb-0">
                            <dt class="font-size-h2 font-w700">264</dt>
                            <dd class="text-muted-new mb-0">Cash In Bank</dd>
                        </dl>
                        <div>
                            <div class="d-inline-block px-2 py-1 rounded-lg font-size-sm font-w600 text-success bg-success-light">
                                <i class="fa fa-caret-up mr-1"></i>
                                9.3%
                            </div>
                        </div>
                    </div>
                    <div class="block-content p-1 text-center oveflow-hidden">
                        <!-- Sparkline Line: New Customers -->
                        <span class="js-sparkline" data-type="line"
                              data-points="[25,15,36,14,29,19,36,41,28,26,29,33,23,41]"
                              data-width="100%"
                              data-height="70px"
                              data-chart-range-min="0"
                              data-line-color="rgba(70,195,123, .4)"
                              data-fill-color="rgba(70,195,123, .15)"
                              data-spot-color="transparent"
                              data-min-spot-color="transparent"
                              data-max-spot-color="transparent"
                              data-highlight-spot-color="#46C37B"
                              data-highlight-line-color="#46C37B"
                              data-tooltip-prefix="$"></span>
                    </div>
                </div>
            </div>
        </div>
        <!-- END Last 2 Weeks -->
    </div>
</div>



@endsection


@section('styles')
<!-- DevExtreme theme -->
{{-- <link rel="stylesheet" href="https://cdn3.devexpress.com/jslib/21.1.3/css/dx.light.css"> --}}
<link rel="stylesheet" href="{{ asset('theme/js/plugins/dev-extreme-21-1/dx.light.css') }}">

<style>
.dx-scheduler-header .dx-widget {
    visibility: hidden
}
.dx-scheduler-navigator-previous {
    visibility: hidden
}
.dx-scheduler-navigator-next {
    visibility: hidden
}
</style>

@endsection

@section('scripts')
<!-- DevExtreme library -->
{{-- <script type="text/javascript" src="https://cdn3.devexpress.com/jslib/21.1.3/js/dx.all.js"></script> --}}
<script type="text/javascript" src="{{ asset('theme/js/plugins/dev-extreme-21-1/dx.all.js') }}"></script>

<script src="{{ asset('theme/js/plugins/luxon.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
<script src="{{ asset('theme/js/plugins/chart.js/Chart.bundle.min.js') }}"></script>

        <!-- Page JS Code -->
        <script src="{{ asset('theme/js/pages/be_pages_dashboard.min.js') }}"></script>
 <script>jQuery(function(){One.helpers(['sparkline']);});</script>
<script>

    $(document).ready(function (){
        var today = luxon.DateTime.now().toISODate();
        $('#today').val(today);
        $('#curr_date_val').html(today);

        // getCalendarData();
    })

    function nextClick() {
        var curr_date = $('#today').val();
        var date = luxon.DateTime.fromISO(curr_date);
        var new_date = date.plus({ days: 1 }).toISODate();
        $('#today').val(new_date);
        $('#curr_date_val').html(new_date);
        getCalendarData();
    }

    function previousClick() {
        var curr_date = $('#today').val();
        var date = luxon.DateTime.fromISO(curr_date);
        var new_date = date.minus({ days: 1 }).toISODate();
        $('#today').val(new_date);
        $('#curr_date_val').html(new_date);
        getCalendarData();
    }

    function getCalendarData() {
        var session_date = $('#today').val();
    }

    function makeDailyCalenderView (data) {

        var curr_date = $('#today').val();
        var date = luxon.DateTime.fromISO(curr_date);
        var priorities = [];
        var events = [];

        data.sessions_data.forEach(function(item) {
            var sessionRes = {
                id: item.id,
                session_type: item.session_type,
                client: item.client,
                room: item.room,
                palce: item.place,
                palce_of_service: item.place_of_service,
                startDate: new Date((item.startDate)),
                endDate: new Date(item.endDate),
                start_time: item.start_time,
                end_time: item.end_time,
                priority: item.priority,
            };
            events.push(sessionRes);
        })


        data.clinicians.forEach(function (item) {
            var res = {
                id: item.id,
                text: item.userid,
            }
            priorities.push(res);
        });

        // Shows divided view incase of conflict schedule
        // Ex: https://i.imgur.com/aqSog1I.png
        $("#scheduler").dxScheduler({
            timeZone: "Asia/Dhaka",
            dataSource: events,
            views: ["timelineDay"],
            currentView: "timelineDay",
            editing: {
                allowAdding: false,
                allowDeleting: false,
                allowUpdating: false,
                allowResizing: false,
                allowDragging: false
            },
            currentDate: new Date(curr_date),
            firstDayOfWeek: 0,
            startDayHour: 9,
            endDayHour: 20,
            cellDuration: 60,
            groups: ["priority"],
            resources: [
                {
                    fieldExpr: "priority",
                    allowMultiple: false,
                    dataSource: priorities,
                    label: "Priority"
                }
            ],
            appointmentTooltipTemplate: function(model) {
                var rowInfo = getDataById(events, model.appointmentData.id) || {};

                var template = "";
                template += "<div class=''>" +
                    "<div class=''>" + rowInfo.session_type + "</div>";

                template += rowInfo.client ? "<div class=''>" + rowInfo.client + "</div>" : '';
                template += "<div class=''>" + rowInfo.palce + "</div>";
                template += rowInfo.room ? "<div class=''>" + rowInfo.room + "</div>" : '';
                template += "<div class=''></small>" + rowInfo.start_time + ' - ' + rowInfo.end_time + "</small></div>";
                template += "</div>";

                return $(template);
            },
            appointmentTemplate: function(model) {
                var rowInfo = getDataById(events, model.appointmentData.id) || {};

                var template = "";
                template += "<div class=''>" +
                    "<div class=''>" + rowInfo.session_type + "</div>";

                template += rowInfo.client ? "<div class=''>" + rowInfo.client + "</div>" : '';
                template += "<div class=''>" + rowInfo.palce + "</div>";
                template += rowInfo.room ? "<div class=''>" + rowInfo.room + "</div>" : '';
                template += "<div class=''></small>" + rowInfo.start_time + ' - ' + rowInfo.end_time + "</small></div>";
                template += "</div>";

                return $(template);
            },
            onAppointmentClick: function(e) {
                console.log("Appointemtnt clicked");
                return;
            },
            onAppointmentFormOpening: function(data) {
                form.option("items", [])
            },
            /* onOptionChanged: function(e){
                if(e.name == 'currentDate'){
                    //
                }
            }, */
            height: 650
        });
    }

    function getDataById(events, id) {
        return DevExpress.data.query(events)
                .filter("id", id)
                .toArray()[0];
    }


</script>

@endsection

<?php

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserTypeController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SubProjectController;
use App\Http\Controllers\ZoneController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\MasterCoaController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\OpeningBalanceController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\TrialBalanceReportController;
use App\Http\Controllers\BalanceSheetReportController;
use App\Http\Controllers\IncomeSheetController;
use App\Http\Controllers\ConsolidatedReportController;
use App\Http\Controllers\AcHeadWiseLedgerReportController;
use App\Http\Controllers\AdminActionController;
use App\Http\Controllers\CashAndBankBookReportController;
use App\Http\Controllers\DailyTransactionReportController;
use App\Http\Controllers\UnapprovedVoucherReportController;
use Illuminate\Support\Facades\Route;

Route::get('/debug-sentry', function () {
    throw new Exception('AMS | My first Sentry error!');
});

Route::redirect('/', 'dashboard');

Route::middleware([
    'auth',
    'role_permission_check'
    // 'cache.headers:no_cache,no_store,must_revalidate,max_age=10;etag'
])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::get('users/{user}/password-reset', [UserController::class, 'passwordReset'])->name('users.password-reset');
    Route::get('users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
    Route::get('users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
    Route::resource('users', UserController::class);
   

    Route::get('get-donor', [DonorController::class, 'getUsers'])->name('donor.get-users');
    Route::get('get-project', [ProjectController::class, 'getProjects'])->name('project.get-projects');
    Route::get('get-sub-project', [SubProjectController::class, 'getProjects'])->name('sub-project.get-projects');

    Route::get('/config/getRegions/{zone_id?}', [RegionController::class, 'getRegions'])->name('getRegions');
    Route::get('/config/getAreas/{zone_id?}', [RegionController::class, 'getAreas'])->name('getAreas');

    Route::get('/debit/getMcoa/{project_id?}', [MasterCoaController::class, 'projectDebitAccount'])->name('project.getMcoaDebit');
    Route::get('/credit/getMcoa/{project_id?}', [MasterCoaController::class, 'projectCreditAccount'])->name('project.getMcoaCredit');

    Route::get('/branch_wise_project/{branch_id}', [BranchController::class, 'branch_wise_project'])->name('branch.branch_wise_project');
    Route::post('/branch/{branch_id}/branch_project_assign', [BranchController::class, 'branch_wise_project_submit'])->name('branch.assign');
   
    Route::get('/master_chart_of_account/getDetail/{mcoa_id?}', [MasterCoaController::class, 'getMocaDetail'])->name('project.getMocaDetail');

    Route::get('/employee_wise_project/{user_id}', [UserController::class, 'employee_wise_project'])->name('employee.employeewiseproject');

    Route::post('/employee_wise_project/{employee_id}/employee_project_assign', [UserController::class, 'employee_wise_project_submit'])->name('employee.assign');
    Route::get('/config/getBranchProject/{user_id?}', [UserController::class, 'branch_wise_project'])->name('getBranchProject');
    Route::prefix('settings')->group(function () {

        Route::resource('company', CompanyController::class);
        Route::resource('donor', DonorController::class);
        Route::resource('theme',ThemeController::class);
        Route::resource('project',ProjectController::class);
        Route::resource('sub-project',SubProjectController::class);
        Route::resource('zone',ZoneController::class);
        Route::resource('region',RegionController::class);
        Route::resource('area',AreaController::class);
        Route::resource('branch',BranchController::class);
        Route::get('/master-chart-of-account',[MasterCoaController::class,'index'])->name('mastercoa.index');
        Route::post('/master-chart-of-account-save',[MasterCoaController::class,'store'])->name('mastercoa.store');
        Route::post('/master-chart-of-account-update/{id}',[MasterCoaController::class,'update'])->name('mastercoa.update');
        Route::get('/project-wise-chart-of-account',[MasterCoaController::class,'project_index'])->name('mastercoa.project_index');
        Route::get('/master-chart-of-account-delete/{id}',[MasterCoaController::class,'destroy'])->name('mastercoa.destroy');
        Route::post('/project-wise-master-chart-of-account-save',[MasterCoaController::class,'project_store'])->name('project_mcoa.store');
        Route::get('/project-wise-master-chart-of-account-list/{project_id?}',[MasterCoaController::class,'projectMoc'])->name('mastercoa.projectMoc');
        Route::get('/project-wise-selected-chart-of-account/{project_id?}',[MasterCoaController::class,'project_selected_coa'])->name('mastercoa.project_selected_coa');

        Route::get('/project-chart-of-account/{project_id?}',[MasterCoaController::class,'projectMoCDrop'])->name('mastercoa.projectMoCDrop');

    });

    Route::get('/users/set-user-type/{user_type}', [UserController::class, 'setUserType'])->name('set-user-type');

    Route::get('transactions/receipt-voucher', [VoucherController::class, 'ReceiptVoucher'])->name('transactions.receipt-voucher');
    Route::post('transactions/receipt-voucher-store', [VoucherController::class, 'ReceiptVoucherStore'])->name('transactions.receipt-voucher-store');

    Route::get('transactions/payment-voucher', [VoucherController::class, 'PaymentVoucher'])->name('transactions.payment-voucher');
    Route::post('transactions/payment-voucher-store', [VoucherController::class, 'PaymentVoucherStore'])->name('transactions.payment-voucher-store');

    Route::get('transactions/journal-voucher', [VoucherController::class, 'JournalVoucher'])->name('transactions.journal-voucher');
    Route::post('transactions/journal-voucher-store', [VoucherController::class, 'JournalVoucherStore'])->name('transactions.journal-voucher-store');

    Route::get('transactions/contra-voucher', [VoucherController::class, 'ContraVoucher'])->name('transactions.contra-voucher');
    Route::post('transactions/contra-voucher-store', [VoucherController::class, 'ContraVoucherStore'])->name('transactions.contra-voucher-store');

    Route::match(['get', 'post'],'transactions/voucher-list', [VoucherController::class, 'index'])->name('transactions.voucherList');

    Route::get('/delete_voucher/{voucher_id}', [VoucherController::class, 'delete_voucher'])->name('voucher.delete');
    Route::get('/voucher_detail/{voucher_id}', [VoucherController::class, 'voucher_detail'])->name('voucher.voucher_detail');
    Route::get('/voucher_download/{voucher_id}', [VoucherController::class, 'generate_pdf'])->name('voucher.voucher_download');

    Route::get('/approve_voucher/{voucher_id}', [VoucherController::class, 'approve_voucher'])->name('voucher.approve_voucher');


    Route::get('/ajax/users/get-users', [UserController::class, 'getUsers'])->name('users.get-users');

    Route::get('transactions/openingbalance', [OpeningBalanceController::class, 'index'])->name('transactions.openingbalance');
    Route::get('transactions/chart_of_account/{projectId?}', [OpeningBalanceController::class, 'opening_blance'])->name('transactions.chart_of_account');
    Route::post('transactions/opening_balance_store', [OpeningBalanceController::class, 'opening_balance_store'])->name('transactions.opening_balance_store');

    Route::get('transactions/project_budget', [BudgetController::class, 'index'])->name('transactions.project_budget_index');
    Route::get('transactions/project_budget_create', [BudgetController::class, 'create'])->name('transactions.project_budget_create');
    Route::post('transactions/project_budget_store', [BudgetController::class, 'project_budget_store'])->name('transactions.project_budget_store');
    Route::get('transactions/project_budget_get', [BudgetController::class, 'project_budget_get'])->name('transactions.project_budget_get');
    Route::get('transactions/project_budget_edit/{project_budget_id}', [BudgetController::class, 'edit'])->name('transactions.project_budget_edit');
    Route::put('/transactions/project_budget_update/{project_budget}/project_budget_id', [BudgetController::class, 'project_budget_update'])->name('transactions.project_budget_update');

    Route::get('transactions/voucher-edit/{voucher_id}', [VoucherController::class, 'edit_voucher'])->name('transactions.voucher_edit');
    Route::put('/transactions/voucher_update/{voucher_id}/voucher_id', [VoucherController::class, 'voucher_update'])->name('transactions.voucher-update');

    Route::prefix('admin-console')->group(function () {
        Route::resource('menus', MenuController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('permissions', PermissionController::class)->only(['index', 'store', 'update', 'destroy']);
                Route::get('sync-permissions', [PermissionController::class, 'syncPermissions'])->name('permissions.sync');

        Route::get('user-types/{user_type}/config', [UserTypeController::class, 'config'])->name('user-types.config');
        Route::put('user-types/{user_type}/update-menus', [UserTypeController::class, 'updateMenus'])
            ->name('user-types.update-menus');
        Route::put('user-types/{user_type}/update-permissions', [UserTypeController::class, 'updatePermissions'])
            ->name('user-types.update-permissions');
        Route::resource('user-types', UserTypeController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('admin-action', [AdminActionController::class, 'index'])->name('admin_action.index');
        Route::post('admin-action-delete', [AdminActionController::class, 'voucher_delete'])->name('admin_action.voucher_delete');
    });

    // Route::resource('user-bulk-upload', UserBulkUploadController::class)->only('index', 'store');
    // Route::resource('clinician-bulk-upload', ClinicianBulkUploadController::class)->only('index', 'store');
    Route::get('/config/getProjects/{donor_id?}', [ProjectController::class, 'getDonorProject'])->name('getProjects');
    Route::prefix('report')->group(function () {
        Route::get('/trial-balance',[TrialBalanceReportController::class,'index'])->name('report.trial-balance');
        Route::post('trial_balance_featch_report', [TrialBalanceReportController::class, 'fetch_report'])->name('report.trial_balance_featch_report');

        Route::get('/balance-sheet',[BalanceSheetReportController::class,'index'])->name('report.balance-sheet');
        Route::post('balance_sheet_featch_report', [BalanceSheetReportController::class, 'fetch_report'])->name('report.balance_sheet_featch_report');

        Route::get('/income-sheet',[IncomeSheetController::class,'index'])->name('report.income-sheet');
        Route::post('income_sheet_featch_report', [IncomeSheetController::class, 'fetch_report'])->name('report.income_sheet_featch_report');

        Route::get('/consolidated_report',[ConsolidatedReportController::class,'index'])->name('report.consolidated_report');
        Route::post('consolidated_report_featch_report', [ConsolidatedReportController::class, 'fetch_report'])->name('report.consolidated_report_featch_report');

        Route::get('/accheadledger_report',[AcHeadWiseLedgerReportController::class,'index'])->name('report.accheadledger');
        Route::post('accheadledger_featch_report', [AcHeadWiseLedgerReportController::class, 'fetch_report'])->name('report.accheadledger_featch_report'); 

        Route::get('/daily-transaction',[DailyTransactionReportController::class,'index'])->name('report.daily-transaction');
        Route::post('daily_transaction_featch_report', [DailyTransactionReportController::class, 'fetch_report'])->name('report.daily_transaction_featch_report');

        Route::get('/cash-bankbook-report',[CashAndBankBookReportController::class,'index'])->name('report.cash-bankbook-report');
        Route::post('cash-bankbook-featch-report', [CashAndBankBookReportController::class, 'fetch_report'])->name('report.cash-bankbook-featch-report');

        Route::get('/unapproved-voucher-report',[UnapprovedVoucherReportController::class,'index'])->name('report.unapproved-voucher');
        Route::post('unapproved-voucher-featch-report', [UnapprovedVoucherReportController::class, 'fetch_report'])->name('report.unapproved-voucher-featch');

    });
});


require __DIR__.'/auth.php';

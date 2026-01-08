<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherDetail extends Model
{
    use HasFactory;

   protected $fillable = [ "branch_id" ,
    "company_id",
    "created_by",
    "credit_chart_of_accounts_id" ,
    "debit_chart_of_accounts_id" ,
    "credit_amount" ,
    "debit_amount",
    "particulars",
    "recived_from",
    "project_id" ,
    "bank_branch_name",
    "bank_name",
    "cheque_date" ,
    "cheque_number" ,
    "cheque_type" ,
    "status_id",
    "updated_by",
    "voucher_master_id"];

    public function credit_chart_of_account()
    {
        return $this->belongsTo(MasterChartOfAccount::class, 'credit_chart_of_accounts_id');
    }

    public function debit_chart_of_account()
    {
        return $this->belongsTo(MasterChartOfAccount::class, 'debit_chart_of_accounts_id');
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucher_master_id');
    }

}

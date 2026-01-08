<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;
    protected $fillable = ['amount_in_words','voucher_approval_date','supporting_file','branch_id' ,'company_id','created_by','particulars','project_id' ,'ref_transaction_no','status_id','updated_by','voucher_amount' ,'voucher_date','voucher_no','voucher_status_id','voucher_type_id'];

    protected $casts = [
        'voucher_date' => 'date',
        'voucher_approval_date' => 'date',
    ];

    public function upload_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approve_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function voucher_type()
    {
        return $this->belongsTo(VoucherType::class, 'voucher_type_id');
    }

    public function voucher_detail()
    {
        return $this->hasMany(VoucherDetail::class, 'voucher_master_id');
    }

}

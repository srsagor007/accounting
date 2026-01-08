<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectWiseDonor extends Model
{
    use HasFactory;
    protected $fillable = [ 
        'project_id',
        'donor_id',
        'donor_share'
    ];
}

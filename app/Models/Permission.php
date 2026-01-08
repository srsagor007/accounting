<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'slug'];
    protected $appends = ['controller_name'];

    public function getControllerNameAttribute()
    {
        return \Str::of($this->name)->explode('@')[0];
    }
}

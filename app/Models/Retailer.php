<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Retailer extends Model
{
    use SoftDeletes;


    protected $fillable = [
        'agent_id','name','mobile','shop_name','type',
        'address','city','state','lat','lng','is_active'
    ];

    public function images()
    {
        return $this->hasMany(RetailerImage::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}


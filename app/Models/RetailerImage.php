<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailerImage extends Model
{
    protected $fillable = [
        'retailer_id',
        'image'
    ];

    public function retailer()
    {
        return $this->belongsTo(Retailer::class);
    }
}

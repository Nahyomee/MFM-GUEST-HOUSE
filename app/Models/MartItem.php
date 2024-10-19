<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MartItem extends Model
{
    /** @use HasFactory<\Database\Factories\MartItemFactory> */
    use HasFactory;

    protected $fillable = [ 'name', 'description', 'quantity', 'price', 'image'];

    public function orders()
    {
        return $this->hasMany(Order::class, 'item_id');
    }
}

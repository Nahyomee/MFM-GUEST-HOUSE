<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Financials extends Model
{
    /** @use HasFactory<\Database\Factories\FinancialsFactory> */
    use HasFactory;

    protected $fillable = ['type', 'category', 'description', 'amount', 'date'];

    
    public function scopeIncome(Builder $query)
    {
        return $query->where('type', 'income');
    }

    public function scopeExpense(Builder $query)
    {
        return $query->where('type', 'expense');
    }
}

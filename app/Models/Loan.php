<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = ['item_id', 'borrower_name', 'loan_date', 'return_date'];

    public function item()
{
    return $this->belongsTo(Item::class);
}
}

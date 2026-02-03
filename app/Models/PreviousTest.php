<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreviousTest extends Model
{
    use HasFactory;

    
    protected $guarded = [];
    
    protected $dates = ['test_date'];

   
    public function user()
    {
        if (\Schema::hasColumn($this->getTable(), 'user_id')) {
            return $this->belongsTo(User::class);
        }
        return null;
    }
}
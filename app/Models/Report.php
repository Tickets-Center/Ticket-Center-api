<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    /** @use HasFactory<\Database\Factories\ReportFactory> */
    use HasFactory;

    public function reporter(){
        return $this->belongsTo(User::class);
    }

    public function ticket(){
        return $this->belongsTo(ticket::class);
    }
}

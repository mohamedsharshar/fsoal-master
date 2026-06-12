<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
     protected $guarded=[];

      protected $translatable = ['answer','question'];

protected $casts = [
        'question' => 'array',
        'answer' => 'array',
        'status' => 'boolean',
        'ord' => 'integer',
    ];
}

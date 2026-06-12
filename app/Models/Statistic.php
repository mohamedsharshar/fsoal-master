<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statistic extends Model
{
    
    protected $guarded =[];
    

    protected $translatable = ['title','description'];

    protected $casts = [
            'title' => 'array',
            'description' => 'array',
            'status' => 'boolean',        
        ];

}

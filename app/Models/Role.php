<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role as ModelsRole;
use Spatie\Translatable\HasTranslations;

class Role extends ModelsRole
{
    use HasTranslations;

    protected $translatable = ['name'];
    protected $table = 'roles';
    protected $guarded = [];
}

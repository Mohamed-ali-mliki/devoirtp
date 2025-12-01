<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['username', 'password', 'titre_formation', 'contenu_formation'];

    protected $hidden = ['password'];
}

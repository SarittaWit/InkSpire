<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// app/Models/Admin.php

class Admin extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'password'];
}

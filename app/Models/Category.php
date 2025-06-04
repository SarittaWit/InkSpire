<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// app/Models/Category.php

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function stories()
    {
        return $this->hasMany(Story::class);
    }
}

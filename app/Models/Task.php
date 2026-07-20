<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    // Allows Laravel to fill the 'title' field when saving
    protected $fillable = ['title'];
}
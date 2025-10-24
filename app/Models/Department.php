<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'floor'];


    public function teams() //One-to-Many relationship between deparments-teams
    {
        return $this->hasMany(Team::class, 'department_id');
    }
}

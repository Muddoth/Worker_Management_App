<?php

namespace App\Models;


use App\Models\Project;
use App\Models\Scopes\TeamScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Team extends Model
{
    use HasFactory;

    // protected static function booted()
    // {
    //     static::addGlobalScope(
    //         //1. name
    //         'employmentStatus',
    //         //2. closure
    //         function (Builder $builder) {
    //             $builder->where('employment_status', 'fired');
    //         }
    //     );
    // }

    // public function scopeApproved(Builder $query)
    // {
    //     return  $query->where('employment_status', 'approved');
    // }

    protected $table = 'teams';
    protected $fillable = [
        'name',
        'superpower',
        'salary',
        'department_id',
        'image_path',
    ];


    public function profile() //one-to-one relationship teams-profile
    {
        return $this->hasOne(Profile::class, 'team_id');
    }


    public function department() //Many-to-One relationship teams+-department
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }
}

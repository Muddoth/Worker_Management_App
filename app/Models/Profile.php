<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $table = 'profiles';
    protected $fillable = ['team_id', 'bio', 'photo'];
    public function team()//one-to-one relationship profile-team
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voter extends Model
{
    protected $fillable = ['nim', 'name', 'token', 'has_voted', 'candidate_id'];
}

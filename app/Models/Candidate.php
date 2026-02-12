<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Candidate extends Model
{
  protected $fillable = ['name', 'nim', 'vision', 'mission', 'photo', 'votes_count'];

  public function votes(): \Illuminate\Database\Eloquent\Relations\HasMany
  {
      return $this->hasMany(Voter::class, 'candidate_id');
  }
}

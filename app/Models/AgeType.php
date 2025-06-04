<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AgeType extends Model
{
    use HasFactory;

    protected $table = 'age_types';
    protected $primaryKey = 'id';
    protected $fillable = ['name'];

    public function patients()
    {
        return $this->hasMany(Patient::class, 'age_type_id', 'id');
    }
}

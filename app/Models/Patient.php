<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Patient extends Model
{
    use HasFactory;
    const UPDATED_AT = null;

    protected $table = 'patients';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'name', 'last_name', 'age', 'age_type_id', 'created_by'];



    public function ageType()
    {
        return $this->belongsTo(AgeType::class, 'age_type_id', 'id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function tests()
    {
        return $this->hasMany(Test::class, 'patient_id', 'id');
    }
}

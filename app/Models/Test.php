<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Test extends Model
{
    use HasFactory;

    protected $table = 'tests';
    protected $primaryKey = 'id';
    //update
    protected $fillable = ['patient_id', 'test_type_id', 'evaluator_id', 'total_score', 'completed_at'];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'id');
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluator_id', 'id');
    }

    public function testType()
    {
        return $this->belongsTo(TestType::class, 'test_type_id', 'id');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class, 'test_id', 'id');
    }
}

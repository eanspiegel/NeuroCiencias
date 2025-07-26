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
    protected $fillable = ['patient_id', 'test_type_id', 'evaluator_id', 'puntaje1', 'puntaje2', 'puntaje3', 'puntaje4', 'puntaje5', 'puntaje6', 'resultado', 'completed_at'];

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

    public function respuestas()
    {
        return $this->hasMany(RespuestaTest::class, 'test_id', 'id');
    }

    public function respuesta()
    {
        return $this->hasOne(RespuestaTest::class, 'test_id', 'id');
    }

}

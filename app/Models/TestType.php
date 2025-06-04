<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TestType extends Model
{
    use HasFactory;

    protected $table = 'test_types';
    protected $primaryKey = 'id';
    protected $fillable = ['name', 'description'];

    public function questions()
    {
        return $this->hasMany(Question::class, 'test_type_id', 'id');
    }

    public function tests()
    {
        return $this->hasMany(Test::class, 'test_type_id', 'id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RespuestaTest extends Model
{
    use HasFactory;

    protected $table = 'respuestas_test';

    protected $fillable = [
        'test_id',
        'respuestas_json',
    ];

    protected $casts = [
        'respuestas_json' => 'array',
    ];

    /**
     * Relación con el test
     */
    public function test(): BelongsTo
    {
        return $this->belongsTo(Test::class);
    }
}

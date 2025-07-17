<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Tymon\JWTAuth\Contracts\JWTSubject;



class User extends Authenticatable implements JWTSubject
{

    use HasFactory;

    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = [
        'username', 'name', 'last_name', 'email', 'phone', 'user_password', 'role_id'
    ];

    protected $hidden = ['user_password'];
    protected $with = ['role']; // Cargar automáticamente la relación role
    public $timestamps = false;

    public function getAuthPasswordName()
    {
        return $this->user_password;
    }
    public function getAuthPassword()
    {
        return $this->user_password;
    }

    public function role()
    {
        return $this->belongsTo(UserRole::class, 'role_id', 'id');
    }

    public function patients()
    {
        return $this->hasMany(Patient::class, 'created_by', 'id');
    }

    public function tests()
    {
        return $this->hasMany(Test::class, 'evaluator_id', 'id');
    }




/**
     * Get the identifier that will be stored in the JWT claim.
     *
     * @return string
     */
    public function getJWTIdentifier(): string
    {
        return (string) $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array<string, string>
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'sub' => $this->getKey(),
            'name' => $this->name,
            'email' => $this->email,
        ];
    }

}

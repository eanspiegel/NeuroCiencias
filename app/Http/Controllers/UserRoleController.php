<?php

namespace App\Http\Controllers;

use App\Models\UserRole;
use App\Models\User;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    public function index()
    {
        return response()->json(UserRole::all());
    }

    //obtener todos los usuarios sin s
}

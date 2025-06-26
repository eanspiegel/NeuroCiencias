<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use App\Models\User;



class AuthController extends Controller implements HasMiddleware
{
     /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    protected $guard = 'api';

    public function __construct(){}

    public static function middleware(): array
    {
        return [
            new Middleware('auth:api', except: ['login', 'register']),
        ];
    }

    /**
     * Register a User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function register(Request $request)
    {
        $validator = \Validator::make(
            $request->all(),
            [
                'username'      => 'required|string|max:255|unique:users,username',
                'name'          => 'required|string|max:255',
                'last_name'     => 'required|string|max:255',
                'email'         => 'required|email|unique:users,email',
                'phone'         => 'nullable|integer|max:15',
                'user_password' => 'required|string|min:6',
                'role_id'       => 'required|integer|exists:user_roles,id',
            ],
            [
                'username.required'      => 'El nombre de usuario es obligatorio.',
                'username.unique'        => 'El nombre de usuario ya está en uso.',
                'name.required'          => 'El nombre es obligatorio.',
                'last_name.required'     => 'El apellido es obligatorio.',
                'email.required'         => 'El correo electrónico es obligatorio.',
                'email.email'            => 'El correo electrónico no es válido.',
                'email.unique'           => 'El correo electrónico ya está registrado.',
                'phone.integer'         => 'El número de teléfono debe ser un número entero.',
                'phone.max'             => 'El número de teléfono no puede tener más de 15 dígitos.',
                'user_password.required' => 'La contraseña es obligatoria.',
                'user_password.min'      => 'La contraseña debe tener al menos 6 caracteres.',
                'role_id.required'       => 'El rol es obligatorio.',
                'role_id.integer'        => 'El rol debe ser un número entero.',
                'role_id.exists'         => 'El rol seleccionado no es válido.',
            ]
        );

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = \App\Models\User::create([
            'username'      => $request->username,
            'name'          => $request->name,
            'last_name'     => $request->last_name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'user_password' => bcrypt($request->user_password),
            'role_id'       => $request->role_id,
        ])->load('role');

        return response()->json($user, 201);
    }


    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login()
    {
        $credentials = request(['username', 'user_password']);

        if (! $token = auth($this->guard)->attempt(['username' => $credentials['username'], 'password' => $credentials['user_password']])) {
            return response()->json(['error' => 'Usuario o Contraseña incorrectos'], 401);
        }

        return $this->respondWithToken($token);
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        return response()->json(auth($this->guard)->user());
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth($this->guard)->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        /** @var \Tymon\JWTAuth\JWTGuard $auth */
        $auth = auth($this->guard);
        $token = $auth->refresh();
        return $this->respondWithToken($token);
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        $auth = auth($this->guard);
        $user = $auth->user()->load('role'); // Asegúrate de traer también su rol, si lo necesitas

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $auth->factory()->getTTL() * 60,
            'user' => $user // ← ESTA línea es esencial
        ]);
    }

    public function getAllUsers()
    {
        // Trae todos los usuarios con su rol (si tienes la relación en el modelo User)
        $users = User::with('role')->get();
        return response()->json($users);
    }

    public function getEvaluadores()
    {
        $evaluadores = User::with('role')->where('role_id', 2)->get();
        return response()->json($evaluadores);
    }

    public function index()
    {
        // Trae todos los usuarios con su rol (si tienes la relación en el modelo User)
        $users = User::with('role')->get();
        return response()->json($users);
    }

}
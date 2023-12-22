<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * @tags Authentification
 */
class AuthController extends Controller
{
    /**
     * Create an account
     *
     * Creates a member account and returns a token, like `login`.
     *
     * @unauthenticated
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:255|alpha_dash|unique:users',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|digits:10|unique:users',
            'gender' => 'required|string|in:Homme,Femme',
        ]);

        $user = User::create($data);

        return response()->json([
            'message' => 'Votre compte a été créé avec succès.',
            'user' => $user,
            'token' => $user->createToken('authToken')->plainTextToken,
        ], 201);
    }

    /**
     * Sign in
     *
     * Sign in with a username or an email. Send the returned `token` as `Authorization: Bearer <token>`
     * on every protected request. Limited to 10 attempts per minute.
     *
     * @unauthenticated
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Members can sign in with their username or their email.
        $field = filter_var($data['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($field, $data['username'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Identifiants incorrects.'], 401);
        }

        return response()->json([
            'message' => 'Bienvenue ' . $user->username . ' !',
            'user' => $user,
            'token' => $user->createToken('authToken')->plainTextToken,
        ]);
    }

    /**
     * Current user
     */
    public function me(Request $request)
    {
        return response()->json(['user' => $request->user()]);
    }

    /**
     * Sign out
     *
     * Revokes the token used for this request.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Vous êtes déconnecté.']);
    }
}

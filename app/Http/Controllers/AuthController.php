<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {

            $request->validate([
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => 'required|string|min:6',
                'first_name' => 'required|string|min:3',
                'name' => 'required|string|max:255',
                'role' => 'required|in:candidate,recruiter',
                'phone' => 'required|string|max:20',

                // optionnels
                'bio' => 'nullable|string',
                'skills' => 'nullable|string',
                'experience_years' => 'nullable|integer|min:0',
                'cv_url' => 'nullable|string'
            ], [
                'email.required' => 'Le champ email est requis.',
                'email.email' => 'Email invalide.',
                'email.unique' => 'Email déjà utilisé.',

                'password.required' => 'Mot de passe requis.',
                'password.min' => 'Minimum :min caractères.',

                'first_name.required' => 'Prénom requis.',
                'first_name.min' => 'Minimum :min caractères.',

                'name.required' => 'Nom requis.',

                'role.required' => 'Le rôle est requis.',
                'role.in' => 'Le rôle doit être candidate ou recruiter.',

                'phone.required' => 'Téléphone requis.'
            ]);

            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'first_name' => $request->first_name,
                'name' => $request->name,
                'role' => $request->role,
                'phone' => $request->phone,

                // optionnels
                'bio' => $request->bio,
                'skills' => $request->skills,
                'experience_years' => $request->experience_years ?? 0,
                'cv_url' => $request->cv_url,
            ]);

            $token = Auth::login($user);

            return response()->json([
                'status' => 'success',
                'message' => 'Utilisateur créé avec succès',
                'user' => $user,
                'authorisation' => [
                    'token' => $token,
                    'type' => 'bearer',
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $exception) {

            $firstError = $exception->validator->getMessageBag()->first();

            return response()->json([
                'error' => $firstError
            ], 422);

        } catch (\Exception $e) {

            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function login(Request $request)
    {
        try {

            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string|min:6',
            ], [
                'email.required' => 'Email requis.',
                'email.email' => 'Email invalide.',
                'password.required' => 'Mot de passe requis.',
            ]);

            // Tentative de connexion
            if (!$token = Auth::attempt($credentials)) {
                return response()->json([
                    'error' => 'Email ou mot de passe incorrect'
                ], 401);
            }

            // Récupérer l'utilisateur connecté
            $user = Auth::user();

            return response()->json([
                'status' => 'success',
                'message' => 'Connexion réussie',
                'user' => $user,
                'authorisation' => [
                    'token' => $token,
                    'type' => 'bearer',
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $exception) {

            $firstError = $exception->validator->getMessageBag()->first();

            return response()->json([
                'error' => $firstError
            ], 422);

        } catch (\Exception $e) {

            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logout()
    {
        try{
            Auth::logout();
            return response()->json([
                'status' => 'success',
                'message' => 'Successfully logged out',
            ]);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

    }

    public function me()
    {
        return response()->json(auth()->user());
    }
}

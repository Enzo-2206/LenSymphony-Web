<?php

namespace App\Http\Controllers\Auth;


use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password as RulesPassword;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Validation\Rule;


class ProfilController {

    public function show(Request $request) {
        $user = $request->user();

        Log::info('Profile accessed', [
            'user_id' => $user->id,
            'ip' => $request->ip(),
            'timestamp' => now()->toISOString()
        ]);

        return view('profil.show', [
            'user' => $user,
//            'twoFactorEnabled' => $user->hasEnabledTwoFactorAuthentication(),
//            'recoveryCodesCount' => $this->getRecoveryCodesCount($user),
//            'sessions' => $this->getActiveSessions($request),
        ]);
    }

    public function edit(Request $request): View {
        return view('profil.edit', [
            'user' => $request->user(),
        ]);
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('users')->ignore($user->user_id, 'user_id')
            ],

            // 2. On valide 'email'
            'email' => [
                'required',
                'email',
                'max:255',
                \Illuminate\Validation\Rule::unique('users')->ignore($user->user_id, 'user_id')
            ],
        ], [
            // Messages personnalisés pour être clair
            'username.required' => 'Le nom d\'utilisateur est obligatoire.',
            'username.unique' => 'Ce nom d\'utilisateur est déjà pris.',
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.email' => 'Le format de l\'adresse email n\'est pas valide.',
            'email.unique' => 'Cet email est déjà utilisé par un autre compte.',
        ]);

        $user->update([
            'username' => $validated['username'], // On met à jour la colonne 'username'
            'email' => $validated['email'],
        ]);

        return redirect()->route('profil.show')->with('success', 'Profil mis à jour avec succès.');
    }

    public function updatePassword(Request $request) {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'current_password' => ['required', 'string'],
            'password' => [
                'required',
                'confirmed',
                RulesPassword::defaults(),
            ],
        ], [
            'current_password.required' => 'Le mot de passe actuel est obligatoire.',
            'password.required' => 'Le champ mot de passe est obligatoire.',
            '*.required' => 'Le champ :attribute est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
            'password.confirmed' => 'Le mot de passe et la confirmation doivent être identiques.',
            'password.mixed' => 'Le mot de passe doit contenir des majuscules et des minuscules.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $validated = $validator->validated();

        try {
            if (!Hash::check($validated['current_password'], $user->password)) {
                throw ValidationException::withMessages([
                    'current_password' => ['Le mot de passe actuel est incorrect.'],
                ]);
            }

            if (Hash::check($validated['password'], $user->password)) {
                throw ValidationException::withMessages([
                    'password' => ['Le nouveau mot de passe doit être différent du mot de passe actuel.'],
                ]);
            }

            $user->update([
                'password' => Hash::make($validated['password']),
            ]);

            Log::info('Password updated', [
                'user_id' => $user->id,
                'ip' => $request->ip(),
                'timestamp' => now()->toISOString()
            ]);


            return redirect()->route('profil.show', ['id' => $request->user()->id])
                ->with(['alert.type' => 'success', 'alert.message' => 'Mot de passe mis à jour avec succès.']);

        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Password update failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'ip' => $request->ip()
            ]);

            return back()
                ->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour du mot de passe.']);
        }
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ], [
            'password.required' => 'Veuillez confirmer votre mot de passe.',
            'password.current_password' => 'Le mot de passe est incorrect.',
        ]);

        $user = $request->user();

        try {
            Log::warning('Account deletion initiated', [
                'user_id' => $user->id,
                'email' => $user->email,
                'ip' => $request->ip(),
                'timestamp' => now()->toISOString()
            ]);


            Auth::logout();

            $user->delete();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/')->with(['alert.type'=>'success', 'alert.message'=>'Votre compte a été supprimé avec succès.']);

        } catch (\Exception $e) {
            Log::error('Account deletion failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'ip' => $request->ip()
            ]);

            return back()->withErrors(['error' => 'Une erreur est survenue lors de la suppression du compte.']);
        }
    }


}

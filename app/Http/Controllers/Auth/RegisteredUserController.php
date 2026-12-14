<?php

namespace App\Http\Controllers\Auth;

use App\Enums\AgencyStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Agency;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register', [
            'roles' => UserRole::registerable(),
        ]);
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $role = UserRole::from($validated['role']);

        $user = DB::transaction(function () use ($validated, $role): User {
            $user = User::create([
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password_hash' => $validated['password'],
                'role' => $role,
            ]);

            if ($role === UserRole::STUDENT) {
                StudentProfile::create(['user_id' => $user->user_id]);
            } elseif ($role === UserRole::WORKER) {
                WorkerProfile::create(['user_id' => $user->user_id]);
            } elseif ($role === UserRole::AGENCY) {
                Agency::create([
                    'user_id' => $user->user_id,
                    'agency_name' => $validated['agency_name'],
                    'whatsapp_no' => $validated['phone'],
                    'phone_no' => $validated['phone'],
                    'status' => AgencyStatus::PENDING,
                    'trust_score' => 0,
                ]);
            }

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        if ($role === UserRole::AGENCY) {
            return redirect()->route('agency.profile.edit')
                ->with('success', 'Agency account created! Complete your business info and upload verification documents for Admin review.');
        }

        return redirect()->route('client.profile.edit')
            ->with('success', 'Account created! Complete your profile to unlock 1-click consultation requests.');
    }
}

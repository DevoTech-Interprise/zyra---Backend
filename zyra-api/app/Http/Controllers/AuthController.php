<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Plan;
use Doctrine\Common\Lexer\Token;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $this->validate($request, [
            'company_name' => 'required',
            'email' => 'required|email|unique:companies,email',
            'password' => 'required|min:6'
        ]);

        $trialPlan = Plan::where('name', 'Trial')->first();

        // Criar a empresa com trial 7 dias
        $company = Company::create([
            'name' => $request->company_name,
            'email' => $request->email,
            'plan_id' => $trialPlan->id,
            'subscription_status' => 'trial',
            'trial_ends_at' => Carbon::now()->addDays(7)
        ]);

        // Criar o usuário admin para a empresa
        $user = User::create([
            'company_id' => $company->id,
            'name' => 'Admin',
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        $token = auth()->login($user);

        return response()->json([
            'token' => $token,
            'trial_ends_at' => $company->trial_ends_at
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->only(['email', 'password']);

        if (!$token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        return response()->json([
            'token' => $token
        ]);
    }

    public function me()
    {
        return response()->json(auth()->user());
    }
}

?>

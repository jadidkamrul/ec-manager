<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Affiliate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;


class AffiliateController extends Controller
{
    public function index(Request $request): Response
    {
        // refパラメータを取得
        $ref = $request->query('ref');
        return Inertia::render('AffiliateRegistration', [
            'ref' => $ref,
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        
        dd($request->all());
        print_r($request->all());
        die();
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|lowercase|email|max:255|unique:'.Affiliate::class,
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
                'phone' => ['nullable', 'string', 'regex:/^[0-9]{2,4}-[0-9]{2,4}-[0-9]{3,4}$/'],
                'prefecture' => 'nullable|string|max:255',
                'interests' => 'nullable|array',
                'interests.*' => 'string|max:255',
                'description' => 'nullable|string|max:500',
                'ref' => 'nullable|string|max:255',
            ]);
        } catch (ValidationException $e) {
            dd($e->errors());
        }

        $affiliate = Affiliate::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'nationality' => $request->nationality,
            'sex' => $request->sex,
            'phone' => $request->phone,
            'prefecture' => $request->prefecture,
            'interests' => $request->interests ? json_encode($request->interests) : null,
            'description' => $request->description,
            'ref' => $request->ref,
            // 'skill' => json_encode($request->skill),
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Affiliate registered: ' . $affiliate->email);
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {

        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        $message = "Profil Anda berhasil diperbarui!";
        if ($request->user()->wasChanged('email')) {
            $message = "Profil diperbarui! Silakan cek email Anda untuk verifikasi ulang.";
        }

        return Redirect::route('profile.edit')->with('status', $message);
    }
}

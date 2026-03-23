<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\Intl\Countries;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $profile = $user->profile ?? new \App\Models\Profile(); // ضمان عدم الـ null
        $countries = Countries::getNames();

        return view('dashboard.profile.edit', compact('user', 'profile', 'countries'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'birthday' => ['nullable', 'date', 'before:today'],
            'gender' => ['in:male,female'],
            'country' => ['required', 'string', 'size:2'],
        ]);

        // تحديث أو إنشاء البروفايل
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            $request->all()
        );

        return redirect()->back()->with('success', 'تم تحديث البيانات الشخصية بنجاح');
    }

    // الستاندرد: دالة منفصلة تماماً لتغيير الباسورد
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'تم تغيير كلمة المرور بنجax');
    }
}

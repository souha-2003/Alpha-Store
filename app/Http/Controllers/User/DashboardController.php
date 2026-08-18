<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    //
    public function index(){
    $user = Auth::user()->load('store');
        $stats = [
            'products_count' => 0,
            'teams_count' => 0,
            'store_status' => null,
        ];

        if ($user->hasStore()) {

            $store = $user->store;

            $stats['products_count'] = $store->products()->count();
            $stats['teams_count'] = $store->users()->count();
            $stats['store_status'] = $store->status;
        }

        return view('user.pages.index', compact('stats','user'));
    }

    // public function profile()
    // {
    //     $user = Auth::user();
    //     $profile = $user->profile ?? new \App\Models\Profile();

    //     return view('user.pages.profile', compact('user', 'profile'));
    // }

    // public function updateProfile(Request $request)
    // {
    //     $user = Auth::user();

    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
    //         'first_name' => 'nullable|string|max:255',
    //         'last_name' => 'nullable|string|max:255',
    //         'phone' => 'nullable|string|max:20',
    //         'address' => 'nullable|string|max:255',
    //         'city' => 'nullable|string|max:255',
    //         'country' => 'nullable|string|size:2',
    //         'birthday' => 'nullable|date',
    //         'gender' => 'nullable|in:male,female',
    //         'age' => 'nullable|integer|min:0|max:150',
    //         'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    //     ]);

    //     // Update name and email of user
    //     $user->update($request->only('name', 'email'));

    //     // Update profile
    //     $profileData = $request->only([
    //         'first_name',
    //         'last_name',
    //         'phone',
    //         'address',
    //         'city',
    //         'country',
    //         'birthday',
    //         'gender',
    //         'age',
    //     ]);

    //     if ($request->hasFile('image')) {
    //         // Delete old image if it exists
    //         if ($user->profile && $user->profile->image) {
    //             \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile->image);
    //         }
    //         $imagePath = $request->file('image')->store('profiles', 'public');
    //         $profileData['image'] = $imagePath;
    //     }

    //     $user->profile()->updateOrCreate(
    //         ['user_id' => $user->id],
    //         $profileData
    //     );

    //     return redirect()->back()->with('success', 'Profile updated successfully.');
    // }
}

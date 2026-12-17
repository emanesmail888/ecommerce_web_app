<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImageUploadRequest;
use App\Http\Requests\UpdateAddressRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Services\ProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(private ProfileService $profile)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user()->loadCount(['orders', 'wishlists', 'reviews']);

        return view('profile.index', compact('user'));
    }

    public function orders(Request $request): View
    {
        return view('profile.orders', ['orders' => $this->profile->orders($request->user())]);
    }

    public function address(Request $request): View
    {
        return view('profile.address', ['address' => $request->user()->address]);
    }

    public function updateAddress(UpdateAddressRequest $request): RedirectResponse
    {
        $this->profile->updateAddress($request->user(), $request->validated());

        return back()->with('success', __('Your address has been updated.'));
    }

    public function password(): View
    {
        return view('profile.updatePassword');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $this->profile->updatePassword($request->user(), $request->validated('newPassword'));

        return back()->with('success', __('Password has been updated.'));
    }

    public function imageProfileForm(Request $request): View
    {
        return view('profile.imageProfileForm', ['user' => $request->user()]);
    }

    /** Fixed: always updates the signed-in user (the old code trusted an id from the form). */
    public function updateProfileImage(ImageUploadRequest $request): RedirectResponse
    {
        $this->profile->updateAvatar($request->user(), $request->file('image'));

        return redirect()->route('profile')->with('success', __('Profile picture updated.'));
    }

    public function thankyou(): View
    {
        return view('profile.thankyou', ['orderId' => session('order_id')]);
    }
}

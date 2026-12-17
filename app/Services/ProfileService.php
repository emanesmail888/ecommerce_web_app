<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;

class ProfileService
{
    public function __construct(private ImageService $images)
    {
    }

    public function orders(User $user): LengthAwarePaginator
    {
        return $user->orders()
            ->with(['items.product:id,pro_name,pro_name_ar,image'])
            ->latest()
            ->paginate(10);
    }

    public function updateAddress(User $user, array $data): void
    {
        $user->address()->updateOrCreate(['user_id' => $user->id], $data);
    }

    public function passwordMatches(User $user, string $password): bool
    {
        return Hash::check($password, $user->password);
    }

    public function updatePassword(User $user, string $password): void
    {
        $user->update(['password' => $password]); // hashed by the model cast
    }

    public function updateAvatar(User $user, UploadedFile $image): void
    {
        $this->images->delete('uploads/avatars', $user->avatar);
        $user->update(['avatar' => $this->images->store($image, 'uploads/avatars')]);
    }
}

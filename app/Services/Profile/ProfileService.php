<?php

namespace App\Services\Profile;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    public function update(User $user, array $data): User
    {
        $user->fill($data)->save();
        return $user->refresh();
    }

    public function changePassword(User $user, string $password): void
    {
        // The User model's hashed cast hashes the plain password automatically.
        $user->forceFill(['password' => $password])->save();
    }

    public function changeLanguage(User $user, string $language): User
    {
        $user->forceFill(['preferred_language' => $language])->save();
        return $user->refresh();
    }

    public function uploadAvatar(User $user, UploadedFile $avatar): User
    {
        $newPath = $avatar->store('avatars', 'public');
        $oldPath = $user->avatar;

        $user->forceFill(['avatar' => $newPath])->save();

        if ($oldPath && $oldPath !== $newPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return $user->refresh();
    }
}

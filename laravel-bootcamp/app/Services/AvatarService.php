<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class AvatarService
{
    public function upload(UploadedFile $file, string $oldAvatar, int $size): string
    {
        $manager = new ImageManager(Driver::class);
        $image = $manager->read($file)->cover($size, $size)->toPng();
        $newName = 'avatars/'.uniqid().'.png';
        Storage::disk('public')->put($newName, $image);

        $this->delete($oldAvatar);

        return $newName;
    }

    protected function delete(string $oldAvatar)
    {
        if ($oldAvatar && Storage::disk('public')->exists($oldAvatar)) {
            Storage::disk('public')->delete($oldAvatar);
        }
    }
}

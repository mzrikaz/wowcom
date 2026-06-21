<?php

namespace App\Actions;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageUploadAction
{
    public function execute(UploadedFile $file, string $directory): string
    {
        $manager = new ImageManager(new Driver);

        $image = $manager->read($file->getRealPath())
            ->scaleDown(width: 1000)
            ->toWebp(quality: 85);

        $path = $directory.'/'.Str::uuid().'.webp';

        Storage::disk('public')->put($path, $image);

        return $path;
    }
}

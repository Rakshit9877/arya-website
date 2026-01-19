<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

if (!function_exists('upload_file')) {

    function upload_file($file, $folder)
    {
        $image = Storage::disk('public')->put($folder, $file);
        return "storage/" . $image;
    }
}
if (!function_exists('base64ToImage')) {

    function base64ToImage($base64String)
    {
        if (isset($base64String) && !empty($base64String)) {
            $imageData = explode('base64,', $base64String);
            if (count($imageData) == 2) {
                $imageData = end($imageData);
                $imageData = base64_decode($imageData);
                $imageName = uniqid() . '.png';
                $imagePath = public_path('website/users/profile') . '/' . $imageName;
                file_put_contents($imagePath, $imageData);
                $imageUrl = '/website/users/profile/' . $imageName;
                return $imageUrl;
            } else {
                return "Invalid base64 string";
            }
        } else {
            return "Base64 string not provided";
        }
    }
}



if (!function_exists('file_upload')) {

    function file_upload($file)
    {
        $destinationPath = 'uploads/images';
        $destination = public_path($destinationPath);
        if (!is_dir($destination)) {
            mkdir($destination, 0777, true);
        }
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move($destination, $filename);
        $path = $destinationPath . '/' . $filename;
       return $path;
    }
}

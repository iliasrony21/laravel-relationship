<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Image;
use Cloudinary\Cloudinary;
use Illuminate\Http\Request;

class CloudinaryImageController extends Controller
{
      public function index()
    {
        $images = Image::latest()->paginate(12);
        return view('admin.images.index', compact('images'));
    }

    public function showForm()
    {
        return view('admin.images.create');
    }

    public function upload(Request $request, Cloudinary $cloudinary)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'required|image|max:2048'
        ]);

        $file = $request->file('image');

        // Upload to Cloudinary
        // $result = $cloudinary->uploadApi()->upload(
        //     $file->getRealPath(),
        //     [
        //         'folder' => 'laravel_uploads',
        //     ]
        // );

        $result = $cloudinary->uploadApi()->upload(
        $file->getRealPath(),
            [
                'folder' => 'laravel_uploads',
                'cURL'   => [CURLOPT_SSL_VERIFYPEER => false]
            ]
        );

        // Save into DB
        $image = new Image();
        $image->name = $request->name;
        $image->image = $result['secure_url'];
        $image->save();

        return redirect()->route('upload.index')
                         ->with('success', 'Image uploaded & saved successfully!');
    }
}

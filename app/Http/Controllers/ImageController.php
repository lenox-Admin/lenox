<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function imageCrop(): View
    {
        return view('theme.modern.imageCrop');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function imageCropPost(Request $request): JsonResponse
    {
        $data = $request->image;

        [$type, $data] = explode(';', $data);
        [, $data] = explode(',', $data);

        $data = base64_decode($data);
        $image_name = time().'.png';
        $path = public_path().'/upload/'.$image_name;

        file_put_contents($path, $data);

        return response()->json(['success' => 'done']);
    }
}

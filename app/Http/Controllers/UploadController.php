<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Storage;

class UploadController extends Controller
{
    public function uploadForm(): View
    {
        return view('theme.modern.upload_form');
    }

    public function upload(Request $request)
    {
        $files = $request->file('file');

        if (! empty($files)) {

            foreach ($files as $file) {
                Storage::put($file->getClientOriginalName(), file_get_contents($file));
            }

        }

        return \Response::json(['success' => true]);
    }
}

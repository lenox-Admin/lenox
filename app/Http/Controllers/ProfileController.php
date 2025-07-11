<?php

namespace App\Http\Controllers;

use App\Media;
use App\User;
use Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Encoders\PngEncoder;
use Intervention\Image\ImageManager;

class ProfileController extends Controller
{
    public function setup(Request $request)
    {
        $user = Auth::user();
        if (! $user->is_basic()) {
            return redirect()->to('new-dashboard');
        }
        if ($request->ajax()) {
            $input = $request->except(['_token']);
            $input['user_temp'] = $input['user_type'];
            $user->update($input);
            Session::put('signupCompleted', true);

            return view('profile.setup-success')->render();
        }

        return view('profile.setup', compact('user'));
    }

    public function complete(Request $request, ImageManager $imageManager)
    {
        try {
            $user = Auth::user();
            if (is_null($user->user_temp)) {
                return redirect()->to('new-dashboard');
            }
            if ($request->ajax()) {
                $input = $request->only([
                    'video',
                    'video2',
                    'video2_title',
                    'video3',
                    'video3_title',
                    'video4',
                    'video4_title',
                    'visa',
                    'mastercard',
                    'zelle',
                    'paypal',
                    'venmo',
                    'cashapp',
                    'cash',
                    'checks',
                    'asp',
                    'asp2',
                    'asp3',
                    'tsa',
                    'tsa2',
                    'tsa3',
                    'tsa4',
                    'tsa5',
                    'tsa6',
                    'license_number',
                    'education',
                    'education2',
                    'education3',
                    'years_bus',
                ]);
                $input['user_temp'] = null;
                if ($request->has('property')) {
                    foreach ($request->property as $key => $property) {
                        $columnNumber = ($key) ? ($key + 1) : '';
                        $input += [
                            "agent_addy$columnNumber" => $property['address'] ?? null,
                            "agent_sold$columnNumber" => $property['selling_price'] ?? null,
                            "agent_rep$columnNumber" => $property['representation'] ?? null,
                        ];
                    }
                }

                if ($request->working_hours) {
                    $workingHours = [];
                    foreach ($request->working_hours as $key => $val) {
                        $workingHours[$key] = (! empty($val['from']) && ! empty($val['to']))
                            ? (date('g:i A', strtotime($val['from'])) . ' TO ' . date('g:i A', strtotime($val['to'])))
                            : null;
                    }
                    $input += $workingHours;
                }

                $user->update($input);
                $this->checkAndUploadMedia($request, $imageManager);
                // Save media (work photos)
                if ($request->hasFile('upto20photos')) {
                    foreach ($request->file('upto20photos') as $key => $photo) {
                        $name = $photo->getClientOriginalName();

                        // Save the file to public/files
                        $photo->move(public_path('files'), $name);

                        // Get the corresponding title (e.g., title_1, title_2, etc.)
                        $titleKey = 'title_' . ($key + 1);
                        $mediaTitle = $request->input($titleKey, '');

                        // Save to media table
                        Media::create([
                            'user_id' => $user->id,
                            'media_name' => $name,
                            'media_title' => $mediaTitle,
                            'type' => 'image',
                        ]);
                    }
                }

                Log::info('Complete request debug', [
                    'input' => $input,
                    'work_photos' => $request->file('work_photos'),
                    'titles' => $request->only(['title_1', 'title_2', 'title_3']),
                ]);

                Log::info('Uploaded photos', [
                    'photos' => $request->file('upto20photos'),
                ]);

                return view('profile.success', compact('user'))->render();
            }
            if ($user->is_landlord()) {
                return view('profile.landlord.complete', compact('user'));
            } elseif ($user->is_agent()) {
                return view('profile.realtor.complete', compact('user'));
            } elseif ($user->is_prof()) {
                return view('profile.prof.complete', compact('user'));
            } else {
                return redirect()->to('new-dashboard');
            }
        } catch (\Exception $e) {
            Log::error($e);
        }
    }

    // protected function checkAndUploadMedia($request)
    // {
    //     $user = Auth::user();
    //     if ($request->hasFile('profile_image')) {
    //         $rules = ['profile_image' => 'mimes:jpeg,jpg,png'];
    //         $request->validate($rules);

    //         $image = $request->file('profile_image');
    //         $extension = $image->getClientOriginalExtension();
    //         // If the extension is missing, use the MIME type as a fallback
    //         if (empty($extension)) {
    //             $mimeType = $image->getMimeType();
    //             $extension = explode('/', $mimeType)[1]; // Extract the extension from MIME type if possible
    //         }
    //         $file_base_name = str_replace('.'.$extension, '', $image->getClientOriginalName());
    //         $resized_thumb = Image::make($image)->/* resize(300, 300)-> */ stream();

    //         $image_name = strtolower(time().str_random(5).'-'.str_slug($file_base_name)).'.'.$extension;

    //         $imageFileName = 'uploads/avatar/'.$image_name;

    //         // Upload original image
    //         $is_uploaded = current_disk()->put($imageFileName, $resized_thumb->__toString(), 'public');

    //         if ($is_uploaded) {
    //             $previous_photo = $user->photo;
    //             $previous_photo_storage = $user->photo_storage;

    //             $user->photo = $image_name;
    //             $user->photo_storage = get_option('default_storage');

    //             if ($previous_photo) {
    //                 $previous_photo_path = 'uploads/avatar/'.$previous_photo;
    //                 $storage = \Storage::disk($previous_photo_storage);
    //                 if ($storage->has($previous_photo_path)) {
    //                     $storage->delete($previous_photo_path);
    //                 }
    //             }
    //         }
    //     }

    //     if ($request->hasFile('agent_logo')) {
    //         $rules = ['agent_logo' => 'mimes:jpeg,jpg,png'];
    //         $request->validate($rules);

    //         $image = $request->file('agent_logo');
    //         $file_base_name = str_replace('.'.$image->getClientOriginalExtension(), '', $image->getClientOriginalName());
    //         $resized_thumb = Image::make($image)->/* resize(300, 300)-> */ stream();

    //         $image_name = strtolower(time().str_random(5).'-'.str_slug($file_base_name)).'.'.$image->getClientOriginalExtension();

    //         $imageFileName = 'uploads/avatar/'.$image_name;

    //         // Upload original image
    //         $is_uploaded = current_disk()->put($imageFileName, $resized_thumb->__toString(), 'public');

    //         if ($is_uploaded) {
    //             $previous_photo = $user->agent_logo;
    //             $previous_photo_storage = $user->photo_storage;

    //             $user->agent_logo = $image_name;
    //             $user->photo_storage = get_option('default_storage');

    //             if ($previous_photo) {
    //                 $previous_photo_path = 'uploads/avatar/'.$previous_photo;
    //                 $storage = Storage::disk($previous_photo_storage);
    //                 if ($storage->has($previous_photo_path)) {
    //                     $storage->delete($previous_photo_path);
    //                 }
    //             }
    //         }
    //     }

    //     // Add the other photos here ...
    //     if ($request->has('property')) {
    //         foreach ($request->property as $key => $property) {
    //             if ($request->hasFile("property.$key.image")) {
    //                 $image = $property['image'];
    //                 $name = $image->getClientOriginalName();
    //                 $image->move(public_path().'/files/', $name);
    //                 $index = $key + 1;
    //                 $input = [
    //                     'user_id' => $user->id,
    //                     'media_name' => $name,
    //                     'type' => 'image',
    //                     'storage' => get_option('default_storage'),
    //                     'ref' => 'user',
    //                     'img'.$index => 1,
    //                 ];
    //                 Media::create($input);
    //             }
    //         }
    //     }

    //     if ($request->hasFile('photo6')) {
    //         foreach ($request->file('photo6') as $key => $livefile) {
    //             $name = $livefile->getClientOriginalName();
    //             $livefile->move(public_path().'/files/', $name);
    //             $titleKey = 'title_'.($key + 1);
    //             $mediaTitle = $request->input($titleKey, '');
    //             Media::create([
    //                 'user_id' => $user->id,
    //                 'media_name' => $name,
    //                 'media_title' => $mediaTitle,
    //                 'type' => 'image',
    //                 'storage' => get_option('default_storage'),
    //                 'ref' => 'user',
    //             ]);
    //         }
    //     }

    //     $user->save();

    //     return true;
    // }

    protected function checkAndUploadMedia(Request $request, ImageManager $imageManager)
    {
        $user = Auth::user();

        if ($request->hasFile('profile_image')) {
            $request->validate([
                'profile_image' => 'mimes:jpeg,jpg,png|max:5120',
            ]);

            try {
                $image = $request->file('profile_image');
                $extension = strtolower($image->getClientOriginalExtension());
                $file_base_name = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $image_name = time() . Str::random(5) . '-' . Str::slug($file_base_name) . '.' . $extension;

                $image->move(public_path('uploads/avatar'), $image_name);

                // Replace old image
                $prev = $user->photo;
                $prevDisk = $user->photo_storage ?? get_option('default_storage');

                $user->photo = $image_name;
                $user->photo_storage = 'public';
                $user->save();

                if ($prev && Storage::disk($prevDisk)->exists("uploads/avatar/$prev")) {
                    Storage::disk($prevDisk)->delete("uploads/avatar/$prev");
                }

                Log::info('✅ Profile image uploaded', ['image_name' => $image_name]);
            } catch (\Exception $e) {
                Log::error('❌ Error uploading profile image', ['error' => $e->getMessage()]);
            }
        }

        // Handle Agent Logo (via base64 blob or file)
        if ($request->hasFile('agent_logo')) {
            $request->validate([
                'agent_logo' => 'mimes:jpeg,jpg,png|max:5120',
            ]);

            try {
                $image = $request->file('agent_logo');
                $extension = strtolower($image->getClientOriginalExtension() ?: explode('/', $image->getMimeType())[1]);
                $file_base_name = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                $image_name = time() . Str::random(5) . '-' . Str::slug($file_base_name) . '.' . $extension;
                $imagePath = 'uploads/avatar/' . $image_name;

                $encodedImage = $imageManager->read($image)->encode(
                    $extension === 'png' ? new PngEncoder() : new JpegEncoder()
                );

                $uploaded = current_disk()->put($imagePath, (string) $encodedImage, 'public');

                if ($uploaded) {
                    $prev = $user->agent_logo;
                    $prevDisk = $user->photo_storage ?? get_option('default_storage');

                    $user->agent_logo = $image_name;
                    $user->photo_storage = get_option('default_storage');
                    $user->save();

                    if ($prev && Storage::disk($prevDisk)->exists("uploads/avatar/$prev")) {
                        Storage::disk($prevDisk)->delete("uploads/avatar/$prev");
                    }

                    Log::info('✅ Agent logo uploaded', ['image_name' => $image_name]);
                } else {
                    Log::warning('⚠️ Failed to upload agent logo');
                }
            } catch (\Exception $e) {
                Log::error('❌ Error uploading agent logo', ['error' => $e->getMessage()]);
            }
        }

        //Handle Property Images
        if ($request->has('property')) {
            foreach ($request->property as $key => $property) {
                if ($request->hasFile("property.$key.image")) {
                    try {
                        $image = $property['image'];
                        $name = time() . '-' . $image->getClientOriginalName();
                        $image->move(public_path('files'), $name);

                        Media::create([
                            'user_id' => $user->id,
                            'media_name' => $name,
                            'type' => 'image',
                            'storage' => get_option('default_storage'),
                            'ref' => 'user',
                            'img' . ($key + 1) => 1,
                        ]);

                        Log::info('✅ Property image uploaded', ['file' => $name]);
                    } catch (\Exception $e) {
                        Log::error('❌ Error uploading property image', ['error' => $e->getMessage()]);
                    }
                }
            }
        }

        // Handle photo6[] from JS Blob uploads
        if ($request->hasFile('photo6')) {
            foreach ($request->file('photo6') as $key => $file) {
                try {
                    $name = time() . '-' . $file->getClientOriginalName();
                    $file->move(public_path('files'), $name);
                    $title = $request->input("title_" . ($key + 1), '');

                    Media::create([
                        'user_id' => $user->id,
                        'media_name' => $name,
                        'media_title' => $title,
                        'type' => 'image',
                        'storage' => get_option('default_storage'),
                        'ref' => 'user',
                    ]);

                    Log::info('✅ Work photo uploaded', ['file' => $name, 'title' => $title]);
                } catch (\Exception $e) {
                    Log::error('❌ Error uploading work photo', ['error' => $e->getMessage()]);
                }
            }
        }

        return true;
    }

    public function showProfile(Request $request)
    {
        $userData = Auth::user();
        if (! $userData) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $userData = $userData->load('media');

        // $userData->video = $this->convertToEmbedUrl($userData->video);
        // $userData->video2 = $this->convertToEmbedUrl($userData->video2);
        // $userData->video3 = $this->convertToEmbedUrl($userData->video3);
        // $userData->video4 = $this->convertToEmbedUrl($userData->video4);

        if (! $userData) {
            return redirect()->route('login')->with('error', 'User not found.');
        }

        return view('dashboard.profile', compact('userData'));
    }

    public function updateOwnerProfile(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $profileType = $request->input('profile-type');

        if ($profileType === 'buyer') {
            $validatedData = $request->validate([
                'first_name' => 'required|string|max:50',
                'last_name' => 'required|string|max:50',
                'mobile' => 'required|string|max:20',
            ]);

            $user->update($validatedData);

        } elseif ($profileType === 'professional') {

            // Fetch existing hours from user (in case some days are not submitted)
            $existingHours = [
                'mh' => $user->mh,
                'th' => $user->th,
                'wh' => $user->wh,
                'rh' => $user->rh,
                'fh' => $user->fh,
                'sh' => $user->sh,
                'uh' => $user->uh,
            ];

            // Merge new working hours into request
            if ($request->has('working_hours')) {
                foreach ($existingHours as $key => $oldValue) {
                    if (isset($request->working_hours[$key])) {
                        $from = trim($request->working_hours[$key]['from'] ?? '');
                        $to = trim($request->working_hours[$key]['to'] ?? '');
                        $combined = ($from && $to) ? $from . '-' . $to : '';
                        $request->merge([$key => $combined]);
                    } else {
                        // If not submitted, preserve old value
                        $request->merge([$key => $oldValue]);
                    }
                }
            } else {
                // If no working_hours submitted, preserve all old values
                $request->merge($existingHours);
            }

            $checkboxFields = [
                'visa', 'mastercard', 'zelle', 'paypal', 'venmo',
                'cashapp', 'cash', 'checks',
            ];

            foreach ($checkboxFields as $field) {
                if (!$request->has($field)) {
                    $request->merge([$field => '0']);
                }
            }

            $validatedData = $request->validate([
                'first_name' => 'required|string|max:50',
                'last_name' => 'nullable|string|max:50',
                'category' => 'nullable|string|max:100',
                'subcat' => 'nullable|string',
                'company' => 'nullable|string|max:100',
                'title' => 'nullable|string|max:255',
                'street_number' => 'nullable|string|max:50',
                'street_name' => 'nullable|string|max:100',
                'street_type' => 'nullable|string|max:100',
                'unit_no' => 'nullable|string|max:50',
                'state' => 'nullable|string|max:50',
                'city' => 'nullable|string|max:50',
                'zip_code' => 'nullable|string|max:20',
                'mobile' => 'nullable|string|max:20',
                'office_phone' => 'nullable|string|max:20',
                'website' => 'nullable|string',
                'description' => 'nullable|string',
                'twitter' => 'nullable|max:255',
                'facebook' => 'nullable|max:255',
                'instagram' => 'nullable|max:255',
                'pintrest' => 'nullable|max:255',
                'linkedin' => 'nullable|max:255',
                'tiktok' => 'nullable|max:255',
                'video' => 'nullable|max:255',
                'video2' => 'nullable|max:255',
                'video3' => 'nullable|max:255',
                'video4' => 'nullable|max:255',
                'video2_title' => 'nullable|max:255',
                'video3_title' => 'nullable|max:255',
                'video4_title' => 'nullable|max:255',
                'asp' => 'nullable|max:255',
                'asp2' => 'nullable|max:255',
                'asp3' => 'nullable|max:255',
                'tsa' => 'nullable|max:255',
                'tsa2' => 'nullable|max:255',
                'tsa3' => 'nullable|max:255',
                'tsa4' => 'nullable|max:255',
                'tsa5' => 'nullable|max:255',
                'tsa6' => 'nullable|max:255',
                'years_bus' => 'nullable|max:255',
                'mh' => 'nullable|max:255',
                'th' => 'nullable|max:255',
                'wh' => 'nullable|max:255',
                'rh' => 'nullable|max:255',
                'fh' => 'nullable|max:255',
                'sh' => 'nullable|max:255',
                'uh' => 'nullable|max:255',
                'visa' => 'nullable|in:1,0',
                'mastercard' => 'nullable|in:1,0',
                'zelle' => 'nullable|in:1,0',
                'paypal' => 'nullable|in:1,0',
                'venmo' => 'nullable|in:1,0',
                'cashapp' => 'nullable|in:1,0',
                'cash' => 'nullable|in:1,0',
                'checks' => 'nullable|in:1,0',
            ]);

            $workingHours = $request->input('working_hours', []);

            foreach (['mh', 'th', 'wh', 'rh', 'fh', 'sh', 'uh'] as $key) {
                if (!empty($workingHours[$key]['from']) && !empty($workingHours[$key]['to'])) {
                    $from = date('g:i A', strtotime($workingHours[$key]['from']));
                    $to = date('g:i A', strtotime($workingHours[$key]['to']));
                    $validatedData[$key] = $from . ' TO ' . $to;
                } else {
                    $validatedData[$key] = null;
                }
            }

            $fieldMappings = [
                'street_number' => 'street_num',
                'zip_code' => 'zip',
                'office_phone' => 'office',
            ];

            $updateData = collect($validatedData)
                ->mapWithKeys(function ($value, $key) use ($fieldMappings) {
                    $dbField = $fieldMappings[$key] ?? $key;

                    return [$dbField => trim($value)];
                })->toArray();

            $user->update($updateData);

            if ($request->hasFile('work_photos')) {
                foreach ($request->file('work_photos') as $key => $photo) {
                    $name = $photo->getClientOriginalName();
                    $photo->move(public_path() . '/files/', $name);
                    $titleKey = 'title_' . ($key + 1);
                    $mediaTitle = $request->input($titleKey, '');
                    Media::create([
                        'user_id' => $id,
                        'media_name' => $name,
                        'media_title' => $mediaTitle,
                        'type' => 'image',
                    ]);
                }
            }

            foreach ($request->all() as $key => $value) {
                if (Str::startsWith($key, 'media_title_')) {
                    $mediaId = str_replace('media_title_', '', $key);
                    Media::where('id', $mediaId)->update(['media_title' => $value]);
                }
            }

        } else {
            $validatedData = $request->validate([
                'first_name' => 'required|string|max:50',
                'last_name' => 'nullable|string|max:50',
                'category' => 'nullable|string|max:100',
                'company' => 'nullable|string|max:100',
                'title' => 'nullable|string|max:255',
                'street_number' => 'nullable|string|max:50',
                'street_name' => 'nullable|string|max:100',
                'street_type' => 'nullable|string|max:100',
                'unit_no' => 'nullable|string|max:50',
                'state' => 'nullable|string|max:50',
                'city' => 'nullable|string|max:50',
                'zip_code' => 'nullable|string|max:20',
                'mobile' => 'nullable|string|max:20',
                'office_phone' => 'nullable|string|max:20',
                'website' => 'nullable|string',
                'description' => 'nullable|string',
                'twitter' => 'nullable|max:255',
                'facebook' => 'nullable|max:255',
                'instagram' => 'nullable|max:255',
                'pintrest' => 'nullable|max:255',
                'linkedin' => 'nullable|max:255',
                'tiktok' => 'nullable|max:255',
                'video' => 'nullable|max:255',
                'video2' => 'nullable|max:255',
                'video3' => 'nullable|max:255',
                'video4' => 'nullable|max:255',
                'video2_title' => 'nullable|max:255',
                'video3_title' => 'nullable|max:255',
                'video4_title' => 'nullable|max:255',
                'asp' => 'nullable|max:255',
                'asp2' => 'nullable|max:255',
                'asp3' => 'nullable|max:255',
                'education' => 'nullable|max:255',
                'education2' => 'nullable|max:255',
                'education3' => 'nullable|max:255',
                'tsa' => 'nullable|max:255',
                'tsa2' => 'nullable|max:255',
                'tsa3' => 'nullable|max:255',
                'tsa4' => 'nullable|max:255',
                'tsa5' => 'nullable|max:255',
                'tsa6' => 'nullable|max:255',
                'years_bus' => 'nullable|max:255',
                'license_number' => 'nullable|max:255',
            ]);

            $fieldMappings = [
                'street_number' => 'street_num',
                'zip_code' => 'zip',
                'office_phone' => 'office',
            ];

            // Prepare update data
            $updateData = collect($validatedData)
                ->mapWithKeys(function ($value, $key) use ($fieldMappings) {
                    $dbField = $fieldMappings[$key] ?? $key;

                    return [$dbField => trim($value)];
                })
                ->toArray();

            $user->update($updateData);
            $this->storeSoldProperties($request, $user);
        }

        Log::info('🔁 Flash being set for redirect to new-dashboard', [
            'success' => 'Profile updated successfully.'
        ]);

        return redirect()->route('new-dashboard', ['success' => 'Profile updated successfully.']);
    }


    protected function storeSoldProperties($request, $user)
    {
        $input = [];
        if ($request->has('property')) {
            // Preload all user's media once (1 query)
            $userMedia = Media::where('user_id', $user->id)
                ->where('ref', 'user')
                ->get()
                ->keyBy(function ($item) {
                    // Find which image slot (img1, img2, etc.)
                    foreach (range(1, 9) as $i) {
                        if ($item->{"img$i"} == 1) {
                            return "img$i";
                        }
                    }

                    return null;
                });

            foreach (range(0, 8) as $key) {
                $property = $request->input("property.$key", []);
                $columnNumber = ($key) ? ($key + 1) : '';
                $index = $key + 1;
                $input += [
                    "agent_addy$columnNumber" => isset($property['address']) ? trim($property['address']) : null,
                    "agent_sold$columnNumber" => isset($property['selling_price'])
                        ? str_replace(',', '', trim($property['selling_price']))
                        : null,
                    "agent_rep$columnNumber" => isset($property['representation']) ? trim($property['representation']) : null,
                ];

                $deleteFlag = $property['delete_image'] ?? 0;
                $fileInputName = "property.$key.image";
                $mediaKey = "img$index";
                $existingMedia = $userMedia->get($mediaKey);
                // Delete old media if flag set or new file uploaded
                if ($deleteFlag == 1 || $request->hasFile($fileInputName)) {
                    if ($existingMedia) {
                        $filePath = public_path('files/' . $existingMedia->media_name);
                        if (file_exists($filePath)) {
                            @unlink($filePath);
                        }
                        $existingMedia->delete();
                    }
                }

                // Upload new image if file uploaded
                if ($request->hasFile($fileInputName)) {
                    $image = $request->file($fileInputName);
                    $name = time() . '_' . $image->getClientOriginalName();
                    $image->move(public_path('files/'), $name);

                    Media::create([
                        'user_id' => $user->id,
                        'media_name' => $name,
                        'type' => 'image',
                        'storage' => get_option('default_storage'),
                        'ref' => 'user',
                        'img' . $index => 1,
                    ]);
                }
            }
        }
        $user->update($input);

        return $user;
    }

    public function uploadProfileImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'type' => 'required|in:company-logo,profile-photo',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/avatar'), $imageName);

            $user = Auth::user();
            if ($request->type === 'company-logo') {
                $user->agent_logo = $imageName;
            } else {
                $user->photo = $imageName;
            }
            $user->save();

            return response()->json([
                'success' => true,
                'image_url' => asset('uploads/avatar/' . $imageName),
            ]);
        }

        return response()->json(['success' => false], 400);
    }

    public function deleteMedia($id): JsonResponse
    {
        try {
            // Find the media record
            $media = Media::findOrFail($id);

            // Check if the authenticated user owns the media
            /*if ($media->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to delete this media.',
                ], 403);
            }*/

            // Construct the file path
            $filePath = 'public/files/' . $media->media_name;

            // Check if the file exists before deleting
            if (Storage::exists($filePath)) {
                Storage::delete($filePath);
            } else {
                Log::warning("File not found: $filePath");
            }

            // Delete the record from the database
            $media->delete();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Error deleting media: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the media.',
            ], 500);
        }
    }

    public function changePassword()
    {
        return view('dashboard.change-password');
    }

    public function changePasswordPost(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'new_password' => 'required|different:old_password',
            'new_password_confirmation' => 'required|same:new_password',
        ]);

        if ($validator->fails()) {
            // If AJAX, return JSON
            if ($request->expectsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = auth()->user();

        if (!Hash::check($request->old_password, $user->password)) {
            if ($request->expectsJson()) {
                return response()->json(['errors' => ['old_password' => ['Current password is incorrect']]], 422);
            }
            return back()->withErrors(['old_password' => 'Current password is incorrect']);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Password changed successfully!']);
        }

        return back()->with('success', 'Password changed successfully!');
    }


    // Function to convert YouTube, Dailymotion, Vimeo, TikTok, and Instagram URLs to embed links
    private function convertToEmbedUrl($url)
    {
        if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
            preg_match('/(?:youtube\.com\/(?:[^\/]+\/[^\/]+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);

            return isset($matches[1]) ? 'https://www.youtube.com/embed/' . $matches[1] : $url;
        }

        if (strpos($url, 'dailymotion.com') !== false) {
            preg_match('/video\/([a-zA-Z0-9]+)/', $url, $matches);

            return isset($matches[1]) ? 'https://www.dailymotion.com/embed/video/' . $matches[1] : $url;
        }

        if (strpos($url, 'vimeo.com') !== false) {
            preg_match('/vimeo\.com\/(\d+)/', $url, $matches);

            return isset($matches[1]) ? 'https://player.vimeo.com/video/' . $matches[1] : $url;
        }

        if (strpos($url, 'tiktok.com') !== false) {
            return str_replace('www.tiktok.com/', 'www.tiktok.com/', $url);
        }

        if (strpos($url, 'instagram.com') !== false) {
            return rtrim($url, '/') . '/embed/';
        }

        return $url; // Return the original URL if no match is found
    }
}

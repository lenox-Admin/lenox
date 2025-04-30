<?php

namespace App\Http\Controllers;

use App\Constants;
use Illuminate\Http\Request;
use Auth;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Media;
use App\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

class ProfileController extends Controller
{
    public function setup(Request $request) {
        $user = Auth::user();
        if(!$user->is_basic()) {
            return redirect()->to('dashboard');
        }
        if($request->ajax()) {
            $input = $request->except(['_token']);
            $input['user_temp'] = $input['user_type'];
            $user->update($input);
            Session::put('signupCompleted', true);
            return view('profile.setup-success')->render();
        }
        return view('profile.setup', compact('user'));
    }

    public function complete(Request $request) {
        try{
            $user = Auth::user();
            if(is_null($user->user_temp)) {
                return redirect()->to('dashboard');
            }
            if($request->ajax()) {
                $input = $request->only([
                    'video', 'video2', 'video2_title', 'video3', 'video3_title', 'video4', 'video4_title',
                    'visa', 'mastercard', 'zelle', 'paypal', 'venmo', 'cashapp', 'cash', 'checks', 'asp',
                    'asp2', 'asp3', 'tsa', 'tsa2', 'tsa3', 'tsa4', 'tsa5', 'tsa6', 'license_number', 'education',
                    'education2', 'education3', 'years_bus'
                ]);
                $input['user_temp'] =  null;
                if ($request->has('property')) {
                    foreach($request->property as $key => $property) {
                        $columnNumber = ($key) ? ($key+1) : '';
                        $input += [
                            "agent_addy$columnNumber" => $property['address'] ?? null,
                            "agent_sold$columnNumber" => $property['selling_price'] ?? null,
                            "agent_rep$columnNumber" => $property['representation'] ?? null
                        ];
                    }
                }

                if($request->working_hours) {
                    $workingHours = [];
                    foreach($request->working_hours as $key => $val) {
                        $workingHours[$key] = ($val['from'] && $val['to']) ? ($val['from'] ." TO ". $val['to']) : Null;
                    }
                    $input += $workingHours;
                }

                $user->update($input);
                $this->checkAndUploadMedia($request);
                return view('profile.success', compact('user'))->render();
            }
            if($user->is_landlord()) {
                return view('profile.landlord.complete', compact('user'));
            } else if($user->is_agent()) {
                return view('profile.realtor.complete', compact('user'));
            } else if($user->is_prof()) {
                return view('profile.prof.complete', compact('user'));
            } else {
                return redirect()->to('dashboard');
            }
        } catch(\Exception $e) {
            Log::error($e);
        }
    }

    protected function checkAndUploadMedia($request)
    {
        $user = Auth::user();
        if ($request->hasFile('profile_image')){
            $rules = ['profile_image'=>'mimes:jpeg,jpg,png'];
            $this->validate($request, $rules);

            $image = $request->file('profile_image');
            $extension = $image->getClientOriginalExtension();
            // If the extension is missing, use the MIME type as a fallback
            if (empty($extension)) {
                $mimeType = $image->getMimeType();
                $extension = explode('/', $mimeType)[1]; // Extract the extension from MIME type if possible
            }
            $file_base_name = str_replace('.'.$extension, '', $image->getClientOriginalName());
            $resized_thumb = Image::make($image)->/*resize(300, 300)->*/stream();

            $image_name = strtolower(time().str_random(5).'-'.str_slug($file_base_name)).'.' . $extension;

            $imageFileName = 'uploads/avatar/'.$image_name;

            //Upload original image
            $is_uploaded = current_disk()->put($imageFileName, $resized_thumb->__toString(), 'public');

            if ($is_uploaded){
                $previous_photo= $user->photo;
                $previous_photo_storage= $user->photo_storage;

                $user->photo = $image_name;
                $user->photo_storage = get_option('default_storage');

                if ($previous_photo){
                    $previous_photo_path = 'uploads/avatar/'.$previous_photo;
                    $storage = \Storage::disk($previous_photo_storage);
                    if ($storage->has($previous_photo_path)){
                        $storage->delete($previous_photo_path);
                    }
                }
            }
        }

        if ($request->hasFile('agent_logo')){
        	$rules = ['agent_logo'=>'mimes:jpeg,jpg,png'];
        	$this->validate($request, $rules);

        	$image = $request->file('agent_logo');
        	$file_base_name = str_replace('.'.$image->getClientOriginalExtension(), '', $image->getClientOriginalName());
        	$resized_thumb = Image::make($image)->/*resize(300, 300)->*/stream();

        	$image_name = strtolower(time().str_random(5).'-'.str_slug($file_base_name)).'.' . $image->getClientOriginalExtension();

        	$imageFileName = 'uploads/avatar/'.$image_name;

        	//Upload original image
        	$is_uploaded = current_disk()->put($imageFileName, $resized_thumb->__toString(), 'public');

        	if ($is_uploaded){
        		$previous_photo= $user->agent_logo;
        		$previous_photo_storage= $user->photo_storage;

        		$user->agent_logo = $image_name;
        		$user->photo_storage = get_option('default_storage');

        		if ($previous_photo){
        			$previous_photo_path = 'uploads/avatar/'.$previous_photo;
        			$storage = Storage::disk($previous_photo_storage);
        			if ($storage->has($previous_photo_path)){
        				$storage->delete($previous_photo_path);
        			}
        		}
        	}
        }

        // Add the other photos here ...
        if ($request->has('property')) {
            foreach($request->property as $key => $property) {
                if($request->hasFile("property.$key.image")) {
                    $image = $property['image'];
                    $name = $image->getClientOriginalName();
                    $image->move(public_path().'/files/', $name);
                    $index = $key+1;
                    $input = [
                        'user_id'    => $user->id,
                        'media_name' => $name,
                        'type'       => 'image',
                        'storage'    => get_option('default_storage'),
                        'ref'        => 'user',
                        'img'.$index => 1
                    ];
                    Media::create($input);
                }
            }
        }

        if ($request->hasFile('photo6')){
            foreach($request->file('photo6') as $key => $livefile) {
                $name=$livefile->getClientOriginalName();
                $livefile->move(public_path().'/files/', $name);
                $titleKey = 'title_' . ($key + 1);
                $mediaTitle = $request->input($titleKey, '');
                Media::create ( [
                    'user_id' => $user->id,
                    'media_name' => $name,
                    'media_title' => $mediaTitle,
                    'type' => 'image',
                    'storage' => get_option ( 'default_storage' ),
                    'ref' => 'user'
				] );
            }
        }

        $user->save();

        return true;
    }

    public function showProfile(Request $request)
    {
        $userData = Auth::user();
        if (!$userData) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $userData = $userData->load('media');

        $userData->video = $this->convertToEmbedUrl($userData->video);
        $userData->video2 = $this->convertToEmbedUrl($userData->video2);
        $userData->video3 = $this->convertToEmbedUrl($userData->video3);
        $userData->video4 = $this->convertToEmbedUrl($userData->video4);

        if (!$userData) {
            return redirect()->route('login')->with('error', 'User not found.');
        }

        return view('dashboard.profile', compact('userData'));
    }

    public function updateOwnerProfile(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($request->input('profile-type') === 'buyer') {
            $validatedData = $request->validate([
                'first_name' => 'required|string|max:50',
                'last_name' => 'required|string|max:50',
                'mobile' => 'required|string|max:20',
            ]);

            $user->update($validatedData);

        } elseif ($request->input('profile-type') === 'professional')
        {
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
                'description' => 'nullable|string|max:500',
                'twitter' => 'nullable|max:255',
                'facebook' => 'nullable|max:255',
                'instagram' => 'nullable|max:255',
                'pintrest' => 'nullable|max:255',
                'linkedin' => 'nullable|max:255',
                'tiktok' => 'nullable|max:255',
                'video' => 'nullable|url|max:255',
                'video2' => 'nullable|url|max:255',
                'video3' => 'nullable|url|max:255',
                'video4' => 'nullable|url|max:255',
                'video2_title' => 'nullable|max:255',
                'video3_title' => 'nullable|max:255',
                'video4_title' => 'nullable|max:255',
                'work_photos.*' => 'nullable|image|max:2048',
                'asp' => 'nullable|max:255',
                'asp2' => 'nullable|max:255',
                'asp3' => 'nullable|max:255',
                'asp4' => 'nullable|max:255',
                'asp5' => 'nullable|max:255',
                'mh' => 'nullable|max:255',
                'th' => 'nullable|max:255',
                'wh' => 'nullable|max:255',
                'rh' => 'nullable|max:255',
                'fh' => 'nullable|max:255',
                'sh' => 'nullable|max:255',
                'uh' => 'nullable|max:255',
                'visa' => 'nullable|in:1',
                'mastercard' => 'nullable|in:1',
                'zelle' => 'nullable|in:1',
                'paypal' => 'nullable|in:1',
                'venmo' => 'nullable|in:1',
                'cashapp' => 'nullable|in:1',
                'cash' => 'nullable|in:1',
                'checks' => 'nullable|in:1',
            ]);

            // Save user data
            $user = $user->update([
                'first_name' => $validatedData['first_name'],
                'last_name' => $validatedData['last_name'],
                'category' => $validatedData['category'] ?? null,
                'company' => $validatedData['company'] ?? null,
                'title' => $validatedData['title'] ?? null,
                'street_num' => $validatedData['street_number'] ?? null,
                'street_name' => $validatedData['street_name'] ?? null,
                'street_type' => $validatedData['street_type'] ?? null,
                'unit_no' => $validatedData['unit_no'] ?? null,
                'state' => $validatedData['state'] ?? null,
                'city' => $validatedData['city'] ?? null,
                'zip' => $validatedData['zip_code'] ?? null,
                'mobile' => $validatedData['mobile'] ?? null,
                'office' => $validatedData['office_phone'] ?? null,
                'description' => $validatedData['description'] ?? null,
                'twitter' => $validatedData['twitter'] ?? null,
                'facebook' => $validatedData['facebook'] ?? null,
                'instagram' => $validatedData['instagram'] ?? null,
                'pintrest' => $validatedData['pintrest'] ?? null,
                'linkedin' => $validatedData['linkedin'] ?? null,
                'tiktok' => $validatedData['tiktok'] ?? null,
                'video' => $validatedData['video'] ?? null,
                'video2' => $validatedData['video2'] ?? null,
                'video3' => $validatedData['video3'] ?? null,
                'video4' => $validatedData['video4'] ?? null,
                'video2_title' => $validatedData['video2_title'] ?? null,
                'video3_title' => $validatedData['video3_title'] ?? null,
                'video4_title' => $validatedData['video4_title'] ?? null,
                'asp' => $validatedData['asp'] ?? null,
                'asp2' => $validatedData['asp2'] ?? null,
                'asp3' => $validatedData['asp3'] ?? null,
                'asp4' => $validatedData['asp4'] ?? null,
                'asp5' => $validatedData['asp5'] ?? null,
                'mh' => $validatedData['mh'] ?? null,
                'th' => $validatedData['th'] ?? null,
                'wh' => $validatedData['wh'] ?? null,
                'rh' => $validatedData['rh'] ?? null,
                'fh' => $validatedData['fh'] ?? null,
                'sh' => $validatedData['sh'] ?? null,
                'uh' => $validatedData['uh'] ?? null,
                'visa' => $validatedData['visa'] ?? null,
                'mastercard' => $validatedData['mastercard'] ?? null,
                'zelle' => $validatedData['zelle'] ?? null,
                'paypal' => $validatedData['paypal'] ?? null,
                'venmo' => $validatedData['venmo'] ?? null,
                'cashapp' => $validatedData['cashapp'] ?? null,
                'cash' => $validatedData['cash'] ?? null,
                'checks' => $validatedData['checks'] ?? null,
            ]);

            // Save media (work photos)
            /*if ($request->hasFile('work_photos')) {
                foreach ($request->file('work_photos') as $key => $photo) {
                    //$path = $photo->store('files', 'public');
                    $name = $photo->getClientOriginalName();
                    $photo->move(public_path().'/files/', $name);
                    $titleKey = 'title_' . ($key + 1);
                    $mediaTitle = $request->input($titleKey, '');
                    Media::create([
                        'user_id' => $id,
                        'media_name' => $name,
                        'media_title' => $mediaTitle,
                        'type' => 'image',
                    ]);
                }
            }*/

            $base64Images = $request->input('work_photos_base64', []);

            foreach ($base64Images as $key => $base64Image) {
                if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
                    $imageData = substr($base64Image, strpos($base64Image, ',') + 1);
                    $imageData = base64_decode($imageData);

                    $extension = strtolower($type[1]); // e.g., jpg, png
                    $fileName = Str::random(10) . '.' . $extension;
                    $filePath = public_path('files/' . $fileName);

                    File::put($filePath, $imageData); // Save the decoded image to the filesystem

                    $titleKey = 'title_' . ($key + 1);
                    $mediaTitle = $request->input($titleKey, '');

                    Media::create([
                        'user_id' => $id,
                        'media_name' => $fileName,
                        'media_title' => $mediaTitle,
                        'type' => 'image',
                    ]);
                }
            }

            foreach ($request->all() as $key => $value) {
                if (Str::startsWith($key, 'media_title_')) {
                    $id = str_replace('media_title_', '', $key);
                    Media::where('id', $id)->update(['media_title' => $value]);
                }
            }

        }
        else {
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
                'description' => 'nullable|string|max:500',
                'twitter' => 'nullable|max:255',
                'facebook' => 'nullable|max:255',
                'instagram' => 'nullable|max:255',
                'pintrest' => 'nullable|max:255',
                'linkedin' => 'nullable|max:255',
                'tiktok' => 'nullable|max:255',
                'video' => 'nullable|url|max:255',
                'video2' => 'nullable|url|max:255',
                'video3' => 'nullable|url|max:255',
                'video4' => 'nullable|url|max:255',
                'video2_title' => 'nullable|max:255',
                'video3_title' => 'nullable|max:255',
                'video4_title' => 'nullable|max:255',
                'work_photos.*' => 'nullable|image|max:2048',
            ]);

            // Save user data
            $user->update([
                'first_name' => $validatedData['first_name'],
                'last_name' => $validatedData['last_name'],
                'category' => $validatedData['category'] ?? null,
                'company' => $validatedData['company'] ?? null,
                'title' => $validatedData['title'] ?? null,
                'street_num' => $validatedData['street_number'] ?? null,
                'street_name' => $validatedData['street_name'] ?? null,
                'street_type' => $validatedData['street_type'] ?? null,
                'unit_no' => $validatedData['unit_no'] ?? null,
                'state' => $validatedData['state'] ?? null,
                'city' => $validatedData['city'] ?? null,
                'zip' => $validatedData['zip_code'] ?? null,
                'mobile' => $validatedData['mobile'] ?? null,
                'office' => $validatedData['office_phone'] ?? null,
                'description' => $validatedData['description'] ?? null,
                'twitter' => $validatedData['twitter'] ?? null,
                'facebook' => $validatedData['facebook'] ?? null,
                'instagram' => $validatedData['instagram'] ?? null,
                'pintrest' => $validatedData['pintrest'] ?? null,
                'linkedin' => $validatedData['linkedin'] ?? null,
                'tiktok' => $validatedData['tiktok'] ?? null,
                'video' => $validatedData['video'] ?? null,
                'video2' => $validatedData['video2'] ?? null,
                'video3' => $validatedData['video3'] ?? null,
                'video4' => $validatedData['video4'] ?? null,
                'video2_title' => $validatedData['video2_title'] ?? null,
                'video3_title' => $validatedData['video3_title'] ?? null,
                'video4_title' => $validatedData['video4_title'] ?? null,
            ]);

            $this->storeSoldProperties($request, $user);
        }
        return redirect()->route('profile.main')->with('success', 'Profile updated successfully.');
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
                $index = $key+1;
                $input += [
                    "agent_addy$columnNumber" => isset($property['address']) ? trim($property['address']) : null,
                    "agent_sold$columnNumber" => isset($property['selling_price'])
                        ? str_replace(',', '', trim($property['selling_price']))
                        : null,
                    "agent_rep$columnNumber"  => isset($property['representation']) ? trim($property['representation']) : null,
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
                        'user_id'    => $user->id,
                        'media_name' => $name,
                        'type'       => 'image',
                        'storage'    => get_option('default_storage'),
                        'ref'        => 'user',
                        'img' . $index => 1
                    ]);
                }
            }
        }
        $user->update($input);

        return $user;
    }


    public function uploadProfileImage(Request $request)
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
                'image_url' => asset('uploads/avatar/' . $imageName)
            ]);
        }

        return response()->json(['success' => false], 400);
    }

    public function deleteMedia($id)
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

    public function changePassword(Request $request) {
        return view('dashboard.change-password');
    }

    public function changePasswordPost(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6',
            'new_password_confirmation' => 'required|same:new_password',
        ]);

        // Assuming you have a logged-in user
        $user = auth()->user();

        // Check if the old password matches the user's current password
        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'errors' => ['old_password' => ['The old password is incorrect.']],
            ], 422);
        }

        // Update the user's password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'message' => 'Password changed successfully!',
        ]);
    }

    // Function to convert YouTube, Dailymotion, Vimeo, TikTok, and Instagram URLs to embed links
    private function convertToEmbedUrl($url)
    {
        if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
            preg_match('/(?:youtube\.com\/(?:[^\/]+\/[^\/]+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);
            return isset($matches[1]) ? "https://www.youtube.com/embed/" . $matches[1] : $url;
        }

        if (strpos($url, 'dailymotion.com') !== false) {
            preg_match('/video\/([a-zA-Z0-9]+)/', $url, $matches);
            return isset($matches[1]) ? "https://www.dailymotion.com/embed/video/" . $matches[1] : $url;
        }

        if (strpos($url, 'vimeo.com') !== false) {
            preg_match('/vimeo\.com\/(\d+)/', $url, $matches);
            return isset($matches[1]) ? "https://player.vimeo.com/video/" . $matches[1] : $url;
        }

        if (strpos($url, 'tiktok.com') !== false) {
            return str_replace("www.tiktok.com/", "www.tiktok.com/embed/", $url);
        }

        if (strpos($url, 'instagram.com') !== false) {
            return rtrim($url, '/') . "/embed/";
        }

        return $url; // Return the original URL if no match is found
    }
}

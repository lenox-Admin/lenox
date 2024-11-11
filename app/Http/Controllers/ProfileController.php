<?php

namespace App\Http\Controllers;

use App\Constants;
use Illuminate\Http\Request;
use Auth;
use Intervention\Image\Facades\Image;
use Log;
use Illuminate\Support\Facades\Storage;
use App\Media;


class ProfileController extends Controller
{
    public function setup(Request $request) {
        $user = Auth::user();
        if(!$user->is_basic()) {
            return redirect()->to('dashboard');
        }
        if($request->ajax()) {
            $input = $request->except(['_token', 'pintrest', 'linkedin', 'tiktok']);
            $input['user_temp'] = $input['user_type'];
            $user->update($input);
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
                $input = $request->only(['visa', 'mastercard', 'zelle', 'paypal', 'venmo', 'cashapp', 'cash', 'checks']);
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

                $input += [
                    'video' => !empty($request->video) ? $request->video : null,
                    'video2' => !empty($request->video2) ? $request->video2 : null,
                    'video3' => !empty($request->video3) ? $request->video3 : null,
                    'video4' => !empty($request->video4) ? $request->video4 : null,
                    'user_temp' =>  null,
                ];

                $user->update($input);
                $this->checkAndUploadMedia($request);
                return view('profile.success')->render();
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
                    $columnName = ($key) ? ("photo" . ($key + 7)) : "photo7";
                    $file_base_name = str_replace('.'.$image->getClientOriginalExtension(), '', $image->getClientOriginalName());
                    $resized_thumb = Image::make($image)->/*resize(300, 300)->*/stream();
                
                    $image_name = strtolower(time().str_random(5).'-'.str_slug($file_base_name)).'.' . $image->getClientOriginalExtension();
                
                    $imageFileName = 'uploads/avatar/'.$image_name;
                
                    //Upload original image
                    $is_uploaded = current_disk()->put($imageFileName, $resized_thumb->__toString(), 'public');
                
                    if ($is_uploaded){
                        $previous_photo= $user->{$columnName};
                        $previous_photo_storage= $user->photo_storage;
                
                        $user->{$columnName} = $image_name;
                
                        if ($previous_photo){
                            $previous_photo_path = 'uploads/avatar/'.$previous_photo;
                            $storage = Storage::disk($previous_photo_storage);
                            if ($storage->has($previous_photo_path)){
                                $storage->delete($previous_photo_path);
                            }
                        }
                    }
                }
            }
        }

        if ($request->hasFile('photo6')){
        	foreach($request->file('photo6') as $livefile) {
                $name=$livefile->getClientOriginalName();
                $livefile->move(public_path().'/files/', $name);  
                $data[] = $name;
                
                Media::create ( [ 
                    'user_id' => $user->id,
                    'media_name' => $name,
                    'type' => 'image',
                    'storage' => get_option ( 'default_storage' ),
                    'ref' => 'user' 
				] );
            }
        }

        $user->save();

        return true;
    }
}

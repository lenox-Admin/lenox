<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Ad;
use DB;
use App\Media;
use App\Neighborhood;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Input;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Log;


class PropertyController extends Controller
{
    public function create(Request $request, $step, Ad $ad) {
        $newAd = !empty($ad->id) ? $ad : $request->session()->get('ad');
        if(empty($newAd) && $step != 'address') {
            return redirect()->route('new-dashboard.property.create', 'address');
        } else {
            if($step == 'success' && isset($newAd->id)) {
                $newAd->status = 1;
                $newAd->save();
                return redirect()->route('new-dashboard.property.success');
            }
            $data['ad'] = $newAd;
            $data['images']  = !empty($newAd->id) ? $newAd->load('media_img') : [];
            return view("admin.property.form.$step", $data);
        }
    }
    
    /**
     * store
     *
     * @param  mixed $request
     * @param  mixed $currentStep
     * @param  mixed $ad
     * @return void
     */
    public function store(Request $request, $currentStep, Ad $ad) {
    try{
        $data = $request->only(self::getOnlyArray($currentStep));
        $data = $this->setUnitDetailsData($currentStep, $request, $data);
        $newAdd = !empty($ad->id) ? $ad : $this->firstOrCreateAd($request, $data);

        if($request->has('pf1')) {
            foreach(range(1, 6) as $index) {
                $fieldName = "pf$index";
                $newAdd->$fieldName = !empty($request->$fieldName) ? $request->$fieldName : null;
            }
        }
        $newAdd->fill($data);
        $request->session()->put('ad', $newAdd);

        if(!empty($ad) || $currentStep == 'basic-info') {
            $newAdd->save();
        }

        if($currentStep == 'additional-information') {
            self::storeUploadedPDF($request, $newAdd);
        }
        return response()->json(['success' => true, 'data' => $newAdd], 200);
    } catch(\Exception $e) {
        Log::error($e);
    } 
    }
    
    /**
     * setUnitDetailsData
     *
     * @param  mixed $currentStep
     * @param  mixed $request
     * @param  mixed $data
     * @return mixed $data
     */
    public function setUnitDetailsData($currentStep, $request, $data) {
        if($currentStep == 'unit-details' && $request->has('unit_details')) {
            foreach(range(1, $request->total_units) as $unitNo) {
                $key = ($unitNo > 1) ? $unitNo : null;
                $detailsData = ($request->all_units_same) ? $request->unit_details[1] : $request->unit_details[$unitNo];
                $data += [
                    "multi_type$key"    => $detailsData['multi_type'] ?? null,
                    "multi_beds$key"    => $detailsData['multi_beds'] ?? null,
                    "multi_sqft$key"    => $detailsData['multi_sqft'] ?? null,
                    "multi_baths$key"   => $detailsData['multi_baths'] ?? null,
                    "multi_rent$key"    => $detailsData['multi_rent'] ?? null,
                    "multi_lease$key"   => $detailsData['multi_lease'] ?? null,
                ];
            }
        }

        return $data;
    }

    public function firstOrCreateAd(Request $request, &$data) {
        if(empty($request->session()->get('ad'))){
            $ad = new Ad();
            $data += [
                'start_date' => Carbon::now()->toDateTimeString(),              // Current datetime
                'end_date'   => Carbon::now()->addDays(30)->toDateTimeString(),  // 30 days from now
                'user_id'    => Auth::user()->id
            ];
            $ad->fill($data);
            $request->session()->put('ad', $ad);
        }else{
            $ad = $request->session()->get('ad');
        }
        
        return $ad; 
    }

    public function getOnlyArray($currentStep) {
        $only = [];
        switch ($currentStep) {
            case 'address':
                $only = [
                    'street_num',
                    'street_name',
                    'street_type',
                    'unit_no',
                    'neighborhood',
                    'zipcode',
                    'state_id',
                    'city_id',
                ];
                break;
            case 'property-type':
                $only = [
                    'category',
                    'sale_type'
                ];
                break;
            case 'basic-info':
                $only = [
                    'title',
                    'price',
                    'condo_style',
                    'style',
                    'type',
                    'comm_type',
                    'land_type',
                    'description'
                ];
                break;
            case 'property-details':
                $only = [
                    'beds',
                    'attached_bath',
                    'half_bath',
                    'square_unit_space',
                    'lot_size',
                    'lot_size_unit',
                    'leased_land',
                    'pandl',
                    'owner_exp',
                    'owner_inc',
                    "space_available",
                    "building_size",
                    "lease_type",
                    "total_units"
                ];
                break;
            case 'condo-details':
                $only = array_merge_recursive([
                    'beds',
                    'attached_bath',
                    'half_bath',
                    'square_unit_space',
                    'condo_fee',
                    'assoc_fee',
                    'complex_name',
                    'total_units',
                    'pool_type',
                    'reg_adult',
                    'timeshare',
                    'prop_mgmt'
                ], array_keys(\App\Constants::PETS));
                break;
            case 'land-details':
                $only = array_merge_recursive([
                    "lot_sqft",
                    "lot_acres",
                    "lot_frontage",
                ], array_keys(\App\Constants::LAND_UTILITIES));
                break;
            case 'unit-details':
                $only = [
                    'total_units',
                ];
                break;
            case 'residential-rental-details':
                $only = [
                    "beds",
                    "attached_bath",
                    "half_bath",
                    "utilities",
                    "square_unit_space",
                ];
                break;
            case 'supplementary-details':
                $only = [
                    "stories",
                    "comm_units",
                    "res_units",
                    "tenancy",
                    "opercentage",
                    "caprate",
                    "comm_use",
                    "building_class",
                    "location",
                    "land_status",
                    "approved_lots",
                    "prop_zoning",
                    "road",
                    "topography",
                ];
                break;
            case 'ameneties':
                $only = [
                    'heating_type',
                    'cooling',
                    'heating_fuel',
                    'hw_fuel',
                    'garage_type',
                    'num_garage',
                    'num_park',
                ];
                break;
            case 'interior-details':
                $only = array_merge_recursive([
                    'num_rooms',
                    'num_levels',
                    'above',
                    'below',
                    'basement_type',
                    'base_access',
                ], array_keys(\App\Constants::FINISHED_FLOOR), array_keys(\App\Constants::APPLIANCES));
                break;

            case 'media':
                $only = [
                    'property_video_url',
                    'neighborhood_video_url',
                ];
                break;

            case 'additional-information':
                $only = array_merge_recursive([
                    'condo_style',
                    'tax_year',
                    'taxes',
                    'assessment',
                    'county',
                    'water',
                    'sewer',
                    "heat",
                    "parking",
                    "cats",
                    "dogs",
                    "laundry",
                    "sqft_price",
                    "comm_use",
                    "location",
                    "building_class",
                    'year_built',
                ], array_keys(\App\Constants::AMENITIES));
                break;
        }

        return $only;
    }

    /**
     * Store property
     *
     * @return \Illuminate\Http\Response
     */
    public function storeUploadedPDF(Request $request, $ad)
    {        
        $uniqueFileName = "";
        $uniqueFileName2 = "";
        $uniqueFileName3 = "";
        
        if($request->company_pdf) {
            $uniqueFileName = uniqid() . $request->company_pdf->getClientOriginalName();
            $request->company_pdf->move(public_path().'/pdf/', $uniqueFileName);
        }
        
        if($request->company_pdf2) {
            $uniqueFileName2 = uniqid() . $request->company_pdf2->getClientOriginalName();
            $request->company_pdf2->move(public_path().'/pdf/', $uniqueFileName2);
        }
        
        if($request->company_pdf3) {
            $uniqueFileName3 = uniqid() . $request->company_pdf3->getClientOriginalName();
            $request->company_pdf3->move(public_path().'/pdf/', $uniqueFileName3);
        }
        
        $ad->company_pdf = $uniqueFileName;
        $ad->company_pdf2 = $uniqueFileName2;
        $ad->company_pdf3 = $uniqueFileName3;
        $ad->pdf_title = $request->pdf_title;
        $ad->pdf_title2 = $request->pdf_title2;
        $ad->pdf_title3 = $request->pdf_title3;
        
        $ad->save();

        return true;
    }

    public function success(Request $request) {
        $ad = $request->session()->get('ad');

        if(!empty($ad)) {
            session()->forget('ad');
            return view('admin.property.form.success', compact('ad'));
        }
        
        return redirect()->to('dashboard');
    }

	public function uploadMedia(Request $request) {
        try {
            $ad = $request->session()->get('ad');
            $uploadedImages = [];
            if(!empty($ad)) {
                $files = $request->file('images');
                $order = $request->input('order');
                foreach ($files as $index => $livefile) {
                    $name = Carbon::now()->valueOf() ."-". $livefile->getClientOriginalName();
                    $resized_thumb = Image::make($livefile)->resize(320, 213)->stream();
                    $imageThumbName = 'public/uploads/images/thumbs/' . $name;
                    $livefile->move(public_path().'/public/uploads/images/', $name);
                    current_disk()->put($imageThumbName, $resized_thumb->__toString (), 'public');
                    $media = Media::create([
                        'user_id' => Auth::user()->id,
                        'ad_id' => $ad->id,
                        'media_name' => $name,
                        'type' => 'image',
                        'storage' => get_option ( 'default_storage' ),
                        'ref' => 'ad',
                        'image_order' => $order[$index]
                    ]);
    
                    // Push the saved image details (id, image_url) into the response array
                    $uploadedImages[] = [
                        'id' => $media->id,
                        'image_url' => media_url($media, true)
                    ];
                }
            }
    
            return response()->json($uploadedImages);
        } catch(\Exception $e) {
            Log::error($e);
        } 
    }

    public function updateMediaOrder(Request $request)
    {
        $order = $request->input('order');

        foreach ($order as $index => $id) {
            $image = Media::find($id);
            $image->image_order = $index;
            $image->save();
        }

        return response()->json(['status' => 'success']);
    }
    /**
	 *
	 * @param Request $request        	
	 * @return array
	 */
	public function deleteMedia(Request $request) {
		$media_id = $request->media_id;
		$media = Media::find ( $media_id );
		$storage = Storage::disk ( $media->storage );
		if ($storage->has('uploads/images/'.$media->media_name)) {
			$storage->delete('uploads/images/'.$media->media_name);
		}
		
		if ($media->type=='image'){
			if ($storage->has('uploads/images/thumbs/'.$media->media_name)) {
				$storage->delete('uploads/images/thumbs/'.$media->media_name);
			}
		}
		
		$media->delete();
        return response()->json(['success' => true], 200);
	}
}

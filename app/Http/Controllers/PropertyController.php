<?php

namespace App\Http\Controllers;

use App\Ad;
use App\Media;
use App\Services\SearchService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
//use Intervention\Image\Facades\Image;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class PropertyController extends Controller
{

    public function create(Request $request, $step)
    {
        // Safely fetch from session and cast to object if needed
        $ad = $request->session()->get('ad');
        if (is_array($ad)) {
            $ad = (object) $ad;
        }

        if (empty($ad) && $step !== 'address') {
            return redirect()->route('new-dashboard.property.create', 'address');
        }

        if ($step === 'success' && isset($ad->id)) {
            $ad->status = 1;
            $ad->activated_at = now();
            $ad->save();
            SearchService::processNewProperty($ad->id);

            return redirect()->route('new-dashboard.property.success');
        }

        $data['ad'] = $ad;
        $data['images'] = ($step === 'media' && !empty($ad->id)) ? $ad->load('media_img') : [];
        $data['isEdit'] = false;

        return view("admin.property.form.$step", $data);
    }

    public function edit($step, Ad $ad)
    {
        if ($ad->user_id != Auth::user()->id) {
            return redirect()->route('new-dashboard.property.list')->with('error', 'You do not have permission!');
        }

        $data['ad'] = $ad;
        $data['images'] = ($step === 'media' && !empty($ad->id)) ? $ad->load('media_img') : [];

        if ($step === 'success') {
            $recentlyUpdated = $ad->updated_at && $ad->updated_at->gt(now()->subMinutes(5));

            if ($recentlyUpdated) {
                SearchService::processNewProperty($ad->id);
            }

            $ad->activated_at = now();
            $ad->status = 1;
            $ad->save();

            return redirect()->route('new-dashboard.property.list')
                ->with('success', 'Property has been updated!');
        }

        $data['isEdit'] = true;
        return view("admin.property.form.$step", $data);
    }

    /**
     * store
     *
     * @param  mixed  $currentStep
     */

    public function store(Request $request, $currentStep): JsonResponse
    {
        try {
            $data = $request->only(self::getOnlyArray($currentStep));
            $ad = $this->firstOrCreateAd($request, $data);
            $ad = $this->storeOrUpdate($request, $currentStep, $data, $ad);
            $request->session()->put('ad', $ad);

            return response()->json(['success' => true, 'data' => $ad], 200);
        } catch (\Exception $e) {
            Log::error('Property store error: ' . $e->getMessage(), [
                'userId' => auth()->id(),
                'step' => $currentStep,
                'trace' => $e->getTraceAsString()
            ]);

            // JsonResponse type requirement
            return response()->json([
                'success' => false,
                'message' => 'An unexpected error occurred while saving. Please try again.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * update
     *
     * @param  mixed  $currentStep
     */
    public function update(Request $request, $currentStep, Ad $ad): JsonResponse
    {
        try {
            $data = $request->only(self::getOnlyArray($currentStep));
            $ad = $this->storeOrUpdate($request, $currentStep, $data, $ad);

            return response()->json(['success' => true, 'data' => $ad], 200);
        } catch (\Exception $e) {
            Log::error($e);
        }
    }

    /**
     * storeOrUpdate
     *
     * @param  mixed  $ad
     * @return mixed $ad
     */
    protected function storeOrUpdate(Request $request, string $currentStep, array $data, $ad)
    {
        // dd(
        //     $request->hasFile('company_pdf'),
        //     $request->file('company_pdf'),
        //     $request->file('company_pdf2'),
        //     $request->file('company_pdf3')
        // );
        if ($currentStep == 'unit-details' && $request->has('unit_details')) {
            $data = $this->setUnitDetailsData($request, $data);
        }
        if ($request->has('pf1')) {
            foreach (range(1, 12) as $index) {
                $fieldName = "pf$index";
                $ad->$fieldName = !empty($request->$fieldName) ? $request->$fieldName : null;
            }
        }

        if ($currentStep == 'interior-details') {
            foreach (\App\Constants::APPLIANCES as $key => $value) {
                $data[$key] = !empty($request->{$key}) ? 1 : 0;
            }
        }

        if ($currentStep == 'land-details') {
            foreach (\App\Constants::LAND_UTILITIES as $key => $value) {
                $data[$key] = !empty($request->{$key}) ? 1 : 0;
            }
        }

        if ($currentStep == 'additional-information') {
            foreach (\App\Constants::AMENITIES as $key => $value) {
                $data[$key] = !empty($request->{$key}) ? 1 : 0;
            }
        }

        if ($currentStep == 'condo-details') {
            foreach (\App\Constants::PETS as $key => $value) {
                $data[$key] = !empty($request->{$key}) ? 1 : 0;
            }
        }

        $ad->fill($data);

        // Set end_date only during property-type step
        if ($currentStep === 'property-type') {
            $category = $data['category'] ?? null;

            $categoryDurations = [
                'residential_sale'   => 100,
                'residential_rental'   => 45,
                'commercial_sale'    => 180,
                'commercial_rental'    => 45,
                'land_sale' => 30,
            ];

            $duration = $categoryDurations[$category] ?? 30;

            // Only set these if not already set
            if (empty($ad->start_date)) {
                $ad->start_date = Carbon::now()->toDateTimeString();
            }
            if (empty($ad->end_date)) {
                $ad->end_date = Carbon::now()->addDays($duration)->toDateTimeString();
            }
        }

        if (!empty($ad->id) || $currentStep == 'basic-info') {
            $ad->save();
        }

        if ($currentStep == 'additional-information') {
            // Only process PDFs if we have an existing record
            if (!empty($ad->id)) {
                self::storeUploadedPDF($request, $ad);
            }
            
            // Store the titles in session even if files aren't uploaded yet
            $ad->pdf_title = $request->pdf_title ?? null;
            $ad->pdf_title2 = $request->pdf_title2 ?? null;
            $ad->pdf_title3 = $request->pdf_title3 ?? null;

            $ad->pdf_title = $request->pdf_title;
            $ad->pdf_title = $request->pdf_title;
            $ad->pdf_title = $request->pdf_title;
        }

        return $ad;
    }

    /**
     * setUnitDetailsData
     *
     * @param  mixed  $request
     * @param  mixed  $data
     * @return mixed $data
     */
    public function setUnitDetailsData($request, $data)
    {
        foreach (range(1, $request->total_units) as $unitNo) {
            $key = ($unitNo > 1) ? $unitNo : null;
            $detailsData = ($request->all_units_same) ? $request->unit_details[1] : $request->unit_details[$unitNo];
            $data += [
                "multi_type$key" => $detailsData['multi_type'] ?? null,
                "multi_beds$key" => $detailsData['multi_beds'] ?? null,
                "multi_sqft$key" => $detailsData['multi_sqft'] ?? null,
                "multi_baths$key" => $detailsData['multi_baths'] ?? null,
                "multi_rent$key" => $detailsData['multi_rent'] ?? null,
                "multi_lease$key" => $detailsData['multi_lease'] ?? null,
            ];
        }

        return $data;
    }

    public function firstOrCreateAd(Request $request, &$data)
    {
        if (empty($request->session()->get('ad'))) {
            $ad = new Ad;
            $data += [
                // 'start_date' => Carbon::now()->toDateTimeString(),              // Current datetime
                // 'end_date' => Carbon::now()->addDays(30)->toDateTimeString(),  // 30 days from now
                'user_id' => Auth::user()->id,
            ];
            $ad->fill($data);
            $request->session()->put('ad', $ad);
        } else {
            $ad = $request->session()->get('ad');
        }

        return $ad;
    }

    public function getOnlyArray($currentStep)
    {
        $only = [];
        switch ($currentStep) {
            case 'address':
                $only = [
                    'latitude',
                    'longitude',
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
                    'sale_type',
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
                    'comm_sub',
                    'land_type',
                    'description',
                    'condo_fee',
                    'assoc_fee',
                    'year_built',
                    'price_unit',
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
                    'space_available',
                    'building_size',
                    'lease_type',
                    'total_units',
                    'prop_zoning',
                ];
                break;
            case 'condo-details':
                $only = array_merge_recursive([
                    'beds',
                    'attached_bath',
                    'half_bath',
                    'square_unit_space',
                    'complex_name',
                    'total_units',
                    'pool_type',
                    'reg_adult',
                    'timeshare',
                    'prop_mgmt',
                ], array_keys(\App\Constants::PETS));
                break;
            case 'land-details':
                $only = array_merge_recursive([
                    'lot_sqft',
                    'lot_acres',
                    'lot_frontage',
                    'prop_zoning',
                    'approved_lots',
                    'lot_size',
                    'lot_size_unit',
                ], array_keys(\App\Constants::LAND_UTILITIES));
                break;
            case 'unit-details':
                $only = [
                    'total_units',
                ];
                break;
            case 'residential-rental-details':
                $only = [
                    'beds',
                    'attached_bath',
                    'half_bath',
                    'utilities',
                    'square_unit_space',
                ];
                break;
            case 'supplementary-details':
                $only = [
                    'stories',
                    'comm_units',
                    'res_units',
                    'tenancy',
                    'opercentage',
                    'caprate',
                    'comm_use',
                    'building_class',
                    'location',
                    'land_status',
                    'approved_lots',
                    'prop_zoning',
                    'road',
                    'topography',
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
                ], array_keys(\App\Constants::FINISHED_FLOOR));
                break;

            case 'media':
                $only = [
                    'property_video_url',
                    'neighborhood_video_url',
                    'matterport',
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
                    'heat',
                    'parking',
                    'cats',
                    'dogs',
                    'laundry',
                    'sqft_price',
                    'comm_use',
                    'location',
                    'building_class',
                    'year_built',
                    'heating_fuel',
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
        // Use current DB values as defaults
        $uniqueFileName = $ad->company_pdf;
        $uniqueFileName2 = $ad->company_pdf2;
        $uniqueFileName3 = $ad->company_pdf3;

        // Upload only if new file is provided
        if ($request->hasFile('company_pdf')) {
            $uniqueFileName = uniqid() . $request->file('company_pdf')->getClientOriginalName();
            $request->file('company_pdf')->move(public_path('pdf'), $uniqueFileName);
        }elseif ($request->filled('company_pdf_existing')) {
            $ad->company_pdf = $request->input('company_pdf_existing');
        }

        if ($request->hasFile('company_pdf2')) {
            $uniqueFileName2 = uniqid() . $request->file('company_pdf2')->getClientOriginalName();
            $request->file('company_pdf2')->move(public_path('pdf'), $uniqueFileName2);
        }elseif ($request->filled('company_pdf2_existing')) {
            $ad->company_pdf = $request->input('company_pdf2_existing');
        }

        if ($request->hasFile('company_pdf3')) {
            $uniqueFileName3 = uniqid() . $request->file('company_pdf3')->getClientOriginalName();
            $request->file('company_pdf3')->move(public_path('pdf'), $uniqueFileName3);
        }elseif ($request->filled('company_pdf3_existing')) {
            $ad->company_pdf = $request->input('company_pdf3_existing');
        }

        // Set only titles; PDFs are already preserved above
        $ad->company_pdf = $uniqueFileName;
        $ad->company_pdf2 = $uniqueFileName2;
        $ad->company_pdf3 = $uniqueFileName3;
        $ad->pdf_title = $request->pdf_title;
        $ad->pdf_title2 = $request->pdf_title2;
        $ad->pdf_title3 = $request->pdf_title3;

        $ad->save();

        return true;
    }


    /**
     * success
     *
     * @return void
     */
    public function success(Request $request)
    {
        $ad = $request->session()->get('ad');

        if (! empty($ad)) {
            session()->forget('ad');

            return view('admin.property.form.success', compact('ad'));
        }

        return redirect()->to('new-dashboard');
    }

    /**
     * uploadMedia
     */

    public function uploadMedia(Request $request, Ad $ad): JsonResponse
    {
        try {
            $request->validate([
                'images.*' => 'required|mimes:jpg,png|max:2048',
                'order.*' => 'integer',
            ]);

            $uploadedImages = [];

            if (!empty($ad)) {
                $files = $request->file('images');
                $order = $request->input('order');
                $width = 864; // 432 * 2
                $height = 576; // 288 * 2
                $quality = 90;

                $imageManager = new ImageManager(new Driver());

                foreach ($files as $index => $livefile) {
                    $name = Carbon::now()->valueOf() . '-' . $livefile->getClientOriginalName();

                    $mainDir = public_path('uploads/images');
                    $thumbDir = public_path('uploads/images/thumbs');

                    if (!file_exists($mainDir)) {
                        mkdir($mainDir, 0775, true);
                    }
                    if (!file_exists($thumbDir)) {
                        mkdir($thumbDir, 0775, true);
                    }

                    // ✅ Read the original file contents BEFORE moving it
                    $resized_thumb = $imageManager->read($livefile->getRealPath())
                        ->resize($width, $height, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        })
                        ->sharpen(8)
                        ->toJpeg(quality: $quality);

                    // ✅ Save thumbnail
                    file_put_contents($thumbDir . '/' . $name, $resized_thumb->toString());

                    // ✅ Move original image
                    $livefile->move($mainDir, $name);

                    $media = Media::create([
                        'user_id' => Auth::id(),
                        'ad_id' => $ad->id,
                        'media_name' => $name,
                        'type' => 'image',
                        'storage' => 'public',
                        'ref' => 'ad',
                        'image_order' => $order[$index] ?? 0,
                    ]);

                    $uploadedImages[] = [
                        'id' => $media->id,
                        'image_url' => media_url($media, true),
                    ];
                }
                // dd($uploadedImages);
            }

            return response()->json($uploadedImages);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error($e);
            return response()->json(['error' => 'Something went wrong. Please try again.'], 500);
        }
    }

    /**
     * updateMediaOrder
     */
    public function updateMediaOrder(Request $request): JsonResponse
    {
        $order = $request->input('order');

        foreach ($order as $index => $id) {
            $image = Media::find($id);
            $image->image_order = $index;
            $image->save();
        }

        return response()->json(['status' => 'success']);
    }

    public function deleteMedia(Request $request): JsonResponse
    {
        $media_id = $request->media_id;
        $media = Media::find($media_id);
        $storage = Storage::disk($media->storage);
        if ($storage->has('uploads/images/' . $media->media_name)) {
            $storage->delete('uploads/images/' . $media->media_name);
        }

        if ($media->type == 'image') {
            if ($storage->has('uploads/images/thumbs/' . $media->media_name)) {
                $storage->delete('uploads/images/thumbs/' . $media->media_name);
            }
        }

        $media->delete();

        return response()->json(['success' => true], 200);
    }

    public function detailPage(Request $request, Ad $ad): View
    {
        $data['ad'] = $ad;

        return view('inner-pages.property-detail', $data);
    }

    public function extendExpiryFromEmail(Request $request, Ad $ad, $token): RedirectResponse
    {
        if (! $ad || ! $ad->extend_token || $ad->extend_token !== $token) {
            if (Auth::check()) {
                return redirect()->route('new-dashboard.property.list')->with('error', 'This link is invalid or has already been used!');
            } else {
                return redirect()->route('login')->with('error', 'This link is invalid or has already been used!');
            }
        }

        // Extend end_date based on category
        switch ($ad->category) {
            case 'residential_sale':
                $ad->end_date = Carbon::parse($ad->end_date)->addDays(60);
                break;

            case 'residential_rental':
                $ad->end_date = Carbon::parse($ad->end_date)->addDays(60);
                break;

            case 'commercial_rental':
                $ad->end_date = Carbon::parse($ad->end_date)->addDays(30);
                break;

            case 'commercial_sale':
                $ad->end_date = Carbon::parse($ad->end_date)->addDays(60);
                break;

            default:
                $ad->end_date = Carbon::parse($ad->end_date)->addDays(50);
        }

        // Invalidate the token
        $ad->extend_token = null;
        $ad->save();

        if (Auth::check()) {
            return redirect()->route('new-dashboard.property.list')->with('success', 'Your ad has been successfully extended!');
        } else {
            return redirect()->route('login')->with(
                'success',
                'Your ad has been successfully extended! Please login to check your property.'
            );
        }
    }


    public function disablePropertyFromEmail(Request $request, ?Ad $ad, $token): RedirectResponse
    {
        if (! $ad || ! $ad->extend_token || $ad->extend_token !== $token) {
            if (Auth::check()) {
                return redirect()->route('new-dashboard.property.list')->with('error', 'This link is invalid or has already been used!');
            } else {
                return redirect()->route('login')->with('error', 'This link is invalid or has already been used!');
            }
        }
        $ad->end_date = Carbon::now();
        $ad->status = 3;
        $ad->extend_token = null;
        $ad->save();

        if (Auth::check()) {
            return redirect()->route('new-dashboard.property.list')->with('success', 'Your ad has been successfully disabled.');
        } else {
            return redirect()->route('login')->with(
                'success',
                'Your ad has been successfully disabled, Please login to check your property.'
            );
        }
    }
}

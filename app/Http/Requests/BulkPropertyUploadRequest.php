<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkPropertyUploadRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules($category = null)
    {

        $mapping = config('property_upload_mapping', []);

        $baseRules = [
            ($mapping['Property Title'] ?? 'title') => 'required|string|max:255',
            ($mapping['Category'] ?? 'category') => 'required|string',
            // ($mapping['Email'] ?? 'email') => 'required|email',
            'user_id' => 'required|exists:users,id',
            ($mapping['Description'] ?? 'description') => 'required|string',
            ($mapping['State'] ?? 'state_id') => 'nullable|exists:states,id',
            ($mapping['City'] ?? 'city_id') => 'nullable|exists:cities,id',
            // ($mapping['Zipcode'] ?? 'zipcode') => 'nullable|integer',
            ($mapping['Zipcode'] ?? 'zipcode') => 'nullable|regex:/^\d+$/',
            ($mapping['Street Number'] ?? 'street_num') => 'nullable',
            ($mapping['Street Name'] ?? 'street_name') => 'nullable',
            ($mapping['Street Type'] ?? 'street_type') => 'nullable',
            ($mapping['Neighborhood'] ?? 'neighborhood') => 'nullable',
            ($mapping['Price'] ?? 'price') => 'nullable|numeric|min:0',
        ];

        if ($category === 'residential_sale') {
            $rules = [
                $mapping['Property Type'] ?? 'sale_type' => 'nullable|in:Single-Family,Multi-Family,Condo',
                $mapping['Bedrooms'] ?? 'beds' => 'nullable|integer|min:0|max:10',
                $mapping['Full Baths'] ?? 'attached_bath' => 'nullable|integer|min:0|max:10',
                $mapping['Half Baths'] ?? 'half_bath' => 'nullable|integer|min:0|max:10',
                $mapping['Heating Type'] ?? 'heating_type' => 'nullable|in:Baseboard,Forced Air,Forced Water,Radiant,Steam',
                $mapping['Sq Footage'] ?? 'square_unit_space' => 'nullable|integer',
                $mapping['Lot Sq Footage'] ?? 'lot_size' => 'nullable|integer',
                $mapping['Year Built'] ?? 'year_built' => 'nullable|integer',
                $mapping['Taxes'] ?? 'taxes' => 'nullable|integer',
                $mapping['Assessment'] ?? 'assessment' => 'nullable|integer',
                $mapping['Basement Type'] ?? 'basement_type' => 'nullable|in:none,crawl,full,partially,finished',
                $mapping['Heating Fuel'] ?? 'heating_fuel' => 'nullable|in:none,coal,electric,gas,kerosene,oil,propane,pellet_stove,solar,wood,other',
            ];
            return array_merge($baseRules, $rules);
        }

        if ($category === 'residential_rental') {
            $rules = [
                $mapping['PropertyType'] ?? 'type' => 'nullable|in:apartment,condo,loft,single-family,townhouse',
                $mapping['Bedrooms'] ?? 'beds' => 'nullable|integer|min:0|max:10',
                $mapping['Full Baths'] ?? 'attached_bath' => 'nullable|integer|min:0|max:10',
                $mapping['Half Baths'] ?? 'half_bath' => 'nullable|integer|min:0|max:10',
                $mapping['Sq Footage'] ?? 'square_unit_space' => 'nullable|integer',
                $mapping['Basement Type'] ?? 'basement_type' => 'nullable|in:none,crawl,full,partially,finished',
                $mapping['Heating Type'] ?? 'heating_type' => 'nullable|in:Baseboard,Forced Air,Forced Water,Radiant,Steam',
                $mapping['Heating Fuel'] ?? 'heating_fuel' => 'nullable|in:none,coal,electric,gas,kerosene,oil,propane,pellet_stove,solar,wood,other',
            ];

            return array_merge($baseRules, $rules);
        }

        if ($category === 'commercial_rental') {
            $rules = [
                $mapping['PropertyType'] ?? 'type' => 'nullable|in:all,health,industrial,office,retail,other',
                $mapping['Lot Sq Footage'] ?? 'lot_size' => 'nullable|integer',
                $mapping['Space Available In Sq Ft'] ?? 'space_available' => 'nullable|integer',
                $mapping['Year Built'] ?? 'year_built' => 'nullable|integer',
            ];

            return array_merge($baseRules, $rules);
        }

        if ($category === 'commercial_sale') {
            $rules = [
                $mapping['Commercial Sale Type'] ?? 'comm_type' => 'nullable|in:multi-family,industrial,health,hotel,mixed use,all,office,other',
                $mapping['Year Built'] ?? 'year_built' => 'nullable|integer',
                $mapping['Taxes'] ?? 'taxes' => 'nullable|integer',
                $mapping['Assessment'] ?? 'assessment' => 'nullable|integer',
                $mapping['Lot Sq Footage'] ?? 'lot_size' => 'nullable|integer',
                $mapping['Building Size in Sq Ft'] ?? 'building_size' => 'nullable|integer',
            ];

            return array_merge($baseRules, $rules);
        }

        if ($category === 'land_sale') {
            $rules = [
                $mapping['Taxes'] ?? 'taxes' => 'nullable|integer',
                $mapping['Assessment'] ?? 'assessment' => 'nullable|integer',
                $mapping['Lot Sq Footage'] ?? 'lot_size' => 'nullable|integer',
            ];

            return array_merge($baseRules, $rules);
        }

        return $baseRules;
    }
}

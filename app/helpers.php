<?php
/**
 * @return mixed
 * Custom functions made by themeqx
 */

/**
 * Include Laravel default helpers
 */

require_once __DIR__.'/laravel_helpers.php';


if (!function_exists('media_url')) {
    /**
     * @param string $img (object)
     * @param bool $full_size
     * @return \Illuminate\Contracts\Routing\UrlGenerator|string
     */
    function media_url($img = '', $full_size = false) {
        $url_path = asset('uploads/placeholder.png'); // Default placeholder image

        if ($img && $img->type == 'image') {
            if ($img->storage == 'public') {
                $file_path = $full_size ? 'public/uploads/images/' . $img->media_name : 'public/uploads/images/thumbs/' . $img->media_name;

                // Check if file exists in local storage
                if (file_exists(public_path($file_path))) {
                    $url_path = asset($file_path);
                }
            } elseif ($img->storage == 's3') {
                $file_path = $full_size ? 'uploads/images/' . $img->media_name : 'uploads/images/thumbs/' . $img->media_name;

                // Check if file exists in S3 storage
                if (\Illuminate\Support\Facades\Storage::disk('s3')->exists($file_path)) {
                    $url_path = \Illuminate\Support\Facades\Storage::disk('s3')->url($file_path);
                }
            }
        }

        return $url_path;
    }

}

if (!function_exists('media_url_without_public')) {
    /**
     * @param string $img (object)
     * @param bool $full_size
     * @return \Illuminate\Contracts\Routing\UrlGenerator|string
     */
    function media_url_without_public($img = '', $full_size = false) {
        $url_path = asset('uploads/placeholder.png'); // Default placeholder image

        if ($img && $img->type == 'image') {
            if ($img->storage == 'public') {
                $file_path = $full_size ? 'uploads/images/' . $img->media_name : 'uploads/images/thumbs/' . $img->media_name;

                // Check if file exists in local storage
                if (file_exists(public_path($file_path))) {
                    $url_path = asset('public/' . $file_path);
                }
            } elseif ($img->storage == 's3') {
                $file_path = $full_size ? 'uploads/images/' . $img->media_name : 'uploads/images/thumbs/' . $img->media_name;

                // Check if file exists in S3 storage
                if (\Illuminate\Support\Facades\Storage::disk('s3')->exists($file_path)) {
                    $url_path = \Illuminate\Support\Facades\Storage::disk('s3')->url($file_path);
                }
            }
        }

        return $url_path;
    }

}

if (!function_exists('slider_url')) {
    function slider_url($img = ''){
        $url_path = '';
        if ($img){
            if ($img->storage == 'public'){
                $url_path = asset('uploads/sliders/'.$img->media_name);
            }elseif ($img->storage == 's3'){
                $url_path = \Illuminate\Support\Facades\Storage::disk('s3')->url('uploads/sliders/'.$img->media_name);
            }
        }
        return $url_path;
    }
}

if (!function_exists('avatar_img_url')) {
    function avatar_img_url($img = '', $source, $logo = false){
        $url_path = ($logo) ? asset('assets/img/lenox-round-logo.svg') : asset('assets/img/icon-profile.svg'); // Default placeholder image
        if ($img){
            if (empty($source) || $source == 'public'){
                $file_path = 'uploads/avatar/'.$img;
                // Check if file exists in local storage
                if (file_exists(public_path($file_path))) {
                    $url_path = asset($file_path);
                }
            }elseif ($source == 's3'){
                $url_path = \Illuminate\Support\Facades\Storage::disk('s3')->url('uploads/avatar/'.$img);
            }
        }
        return $url_path;
    }
}

if (!function_exists('logo_url')) {
    /**
     * @return string
     * 
     * @return logo url
     */
    function logo_url(){
        $url_path = '';
        $img = get_option('logo');
        $source = get_option('logo_storage');

        $exists = \Illuminate\Support\Facades\Storage::disk($source)->exists('uploads/logo/'.$img);
        if ( ! $exists)
            return false;

        if ($source == 'public'){
            $url_path = asset('uploads/logo/'.$img);
        }elseif ($source == 's3'){
            $url_path = \Illuminate\Support\Facades\Storage::disk('s3')->url('uploads/logo/'.$img);
        }

        return $url_path;
    }
}

if (!function_exists('current_disk')) {
    /**
     * @return mixed
     */
    function current_disk(){
        $current_disk = \Illuminate\Support\Facades\Storage::disk(get_option('default_storage'));
        return $current_disk;
    }
}

if (!function_exists('get_option')) {
    /**
     * @param string $option_key
     * @return string
     */
    function get_option($option_key = ''){
        $options = config('options');
        if(isset($options[$option_key])) {
            return $options[$option_key];
        }
        return $option_key;
    }
}

if (!function_exists('get_text_tpl')) {
    /**
     * @param string $text
     * @return mixed
     */
    function get_text_tpl($text = ''){
        $tpl = ['[year]', '[copyright_sign]', '[site_name]'];
        $variable = [date('Y'), '&copy;', get_option('site_name')];
        
        $tpl_option = str_replace($tpl,$variable,$text);
        return $tpl_option;
    }
}

if (!function_exists('unique_slug')) {
    /**
     * @param string $title
     * @param $model
     * @return string
     */
    function unique_slug($title = '', $model = 'Ad'){
        $slug = str_slug($title);
        if ($slug === ''){
            $string = mb_strtolower($title, "UTF-8");;
            $string = preg_replace("/[\/\.]/", " ", $string);
            $string = preg_replace("/[\s-]+/", " ", $string);
            $slug = preg_replace("/[\s_]/", '-', $string);
        }

        //get unique slug...
        $nSlug = $slug;
        $i = 0;

        $model = str_replace(' ','',"\App\ ".$model);
        while( ($model::whereSlug($nSlug)->count()) > 0){
            $i++;
            $nSlug = $slug.'-'.$i;
        }
        if($i > 0) {
            $newSlug = substr($nSlug, 0, strlen($slug)) . '-' . $i;
        } else {
            $newSlug = $slug;
        }
        return $newSlug;
    }
}

if (!function_exists('get_ads_price')) {
    /**
     * @param string $plan
     * @return int|string
     */
    function get_ads_price($plan = 'regular'){
        $price = 0;

        if ($plan == 'regular') {
            if (get_option('ads_price_plan') == 'all_ads_paid') {
                $price = get_option('regular_ads_price');
            }
        }elseif($plan == 'premium'){
            if (get_option('ads_price_plan') != 'all_ads_free') {
                $price = get_option('premium_ads_price');
            }
        }

        return $price;
    }
}

if (!function_exists('get_languages')) {
    function get_languages(){
        $languages = \App\Language::all();
        return $languages;
    }
}

if (!function_exists('get_stripe_key')) {
    /**
     * @param string $type
     * @return string
     *
     * @return stripe secret key or test key
     */
    function get_stripe_key($type = 'publishable'){
        $stripe_key = '';

        if ($type == 'publishable'){
            if (get_option('stripe_test_mode') == 1){
                $stripe_key = get_option('stripe_test_publishable_key');
            }else{
                $stripe_key = get_option('stripe_live_publishable_key');
            }
        }elseif ($type == 'secret'){
            if (get_option('stripe_test_mode') == 1){
                $stripe_key = get_option('stripe_test_secret_key');
            }else{
                $stripe_key = get_option('REDACTED_ojldRoMZ3j14I5pwpfCxidvT');
            }
        }

        return $stripe_key;
    }
}

if (!function_exists('ad_status_change')) {
    /**
     * @param int $ad_id
     * @param string $status
     */
    function ad_status_change($ad_id = 0, $status = 1){
        if ($ad_id > 0){
            $ad = \App\Ad::find($ad_id);
            
            if ($ad){
                $previous_status = $ad->status;
                //Publish ad
                $ad->status = $status;
                $ad->save();
            }
        }

        return false;
    }
}

if (!function_exists('fa_icons')) {
    /**
     * @return bool
     *
     * return all fa icon list
     */
    function fa_icons(){
        $pattern = '/\.(fa-(?:\w+(?:-)?)+):before\s+{\s*content:\s*"\\\\(.+)";\s+}/';
        $subject =  file_get_contents(public_path('assets/font-awesome-4.7.0/css/font-awesome.css'));
        preg_match_all($pattern, $subject, $matches, PREG_SET_ORDER);

        foreach($matches as $match) {
            $icons[$match[1]] = $match[2];
        }
        ksort($icons);
        return $icons;
    }
}

if (!function_exists('category_classes')) {
    function category_classes(){
        $classes = [
            'green'     => 'green',
            'gold'      => 'gold',
            'purple'    => 'purple',
            'orange'    => 'orange',
            'brick'     => 'brick',
            'blue'      => 'blue',
            'honey'     => 'honey',
        ];
        
        return $classes;
    }
}

if (!function_exists('themeqx_price')) {
    /**
     * @param int $price
     * @return string
     */
    function themeqx_price($price = 0){
        return get_option('currency_sign').' '.$price;
    }
}

if (!function_exists('themeqx_price_ng')) {
    /**
     * @param int $price
     * @param int $negotiable
     * @return string
     */
    function themeqx_price_ng($ad){
        $price = $ad->price;
        $negotiable = $ad->is_negotiable;
        $purpose = ($ad->purpose == 'rent') ? ' /month':'';
        $ng = $negotiable ? ' ('.trans('app.negotiable').') ' : '';
        $show_price = '';
        if ($price > 0){
            $show_price = get_option('currency_sign').' '.number_format($price,2);
        }
        return $show_price.$ng.$purpose;
    }
}

if (!function_exists('update_option')) {
    function update_option($key, $value){
        $option = \App\Option::firstOrCreate(['option_key' => $key]);
        $option -> option_value = $value;
        return $option->save();
    }
}

if (!function_exists('themeqx_distance_measure')) {

    function themeqx_distance_measure($meters = 0){
        if ($meters >= 1000){
            return number_format($meters / 1000, 2).' KM';
        }
        return $meters. ' M';
    }
}

if (!function_exists('themeqx_classifieds_currencies')) {
    function themeqx_classifieds_currencies(){
        return array(
            'AED' => 'United Arab Emirates dirham',
            'AFN' => 'Afghan afghani',
            'ALL' => 'Albanian lek',
            'AMD' => 'Armenian dram',
            'ANG' => 'Netherlands Antillean guilder',
            'AOA' => 'Angolan kwanza',
            'ARS' => 'Argentine peso',
            'AUD' => 'Australian dollar',
            'AWG' => 'Aruban florin',
            'AZN' => 'Azerbaijani manat',
            'BAM' => 'Bosnia and Herzegovina convertible mark',
            'BBD' => 'Barbadian dollar',
            'BDT' => 'Bangladeshi taka',
            'BGN' => 'Bulgarian lev',
            'BHD' => 'Bahraini dinar',
            'BIF' => 'Burundian franc',
            'BMD' => 'Bermudian dollar',
            'BND' => 'Brunei dollar',
            'BOB' => 'Bolivian boliviano',
            'BRL' => 'Brazilian real',
            'BSD' => 'Bahamian dollar',
            'BTC' => 'Bitcoin',
            'BTN' => 'Bhutanese ngultrum',
            'BWP' => 'Botswana pula',
            'BYR' => 'Belarusian ruble',
            'BZD' => 'Belize dollar',
            'CAD' => 'Canadian dollar',
            'CDF' => 'Congolese franc',
            'CHF' => 'Swiss franc',
            'CLP' => 'Chilean peso',
            'CNY' => 'Chinese yuan',
            'COP' => 'Colombian peso',
            'CRC' => 'Costa Rican col&oacute;n',
            'CUC' => 'Cuban convertible peso',
            'CUP' => 'Cuban peso',
            'CVE' => 'Cape Verdean escudo',
            'CZK' => 'Czech koruna',
            'DJF' => 'Djiboutian franc',
            'DKK' => 'Danish krone',
            'DOP' => 'Dominican peso',
            'DZD' => 'Algerian dinar',
            'EGP' => 'Egyptian pound',
            'ERN' => 'Eritrean nakfa',
            'ETB' => 'Ethiopian birr',
            'EUR' => 'Euro',
            'FJD' => 'Fijian dollar',
            'FKP' => 'Falkland Islands pound',
            'GBP' => 'Pound sterling',
            'GEL' => 'Georgian lari',
            'GGP' => 'Guernsey pound',
            'GHS' => 'Ghana cedi',
            'GIP' => 'Gibraltar pound',
            'GMD' => 'Gambian dalasi',
            'GNF' => 'Guinean franc',
            'GTQ' => 'Guatemalan quetzal',
            'GYD' => 'Guyanese dollar',
            'HKD' => 'Hong Kong dollar',
            'HNL' => 'Honduran lempira',
            'HRK' => 'Croatian kuna',
            'HTG' => 'Haitian gourde',
            'HUF' => 'Hungarian forint',
            'IDR' => 'Indonesian rupiah',
            'ILS' => 'Israeli new shekel',
            'IMP' => 'Manx pound',
            'INR' => 'Indian rupee',
            'IQD' => 'Iraqi dinar',
            'IRR' => 'Iranian rial',
            'ISK' => 'Icelandic kr&oacute;na',
            'JEP' => 'Jersey pound',
            'JMD' => 'Jamaican dollar',
            'JOD' => 'Jordanian dinar',
            'JPY' => 'Japanese yen',
            'KES' => 'Kenyan shilling',
            'KGS' => 'Kyrgyzstani som',
            'KHR' => 'Cambodian riel',
            'KMF' => 'Comorian franc',
            'KPW' => 'North Korean won',
            'KRW' => 'South Korean won',
            'KWD' => 'Kuwaiti dinar',
            'KYD' => 'Cayman Islands dollar',
            'KZT' => 'Kazakhstani tenge',
            'LAK' => 'Lao kip',
            'LBP' => 'Lebanese pound',
            'LKR' => 'Sri Lankan rupee',
            'LRD' => 'Liberian dollar',
            'LSL' => 'Lesotho loti',
            'LYD' => 'Libyan dinar',
            'MAD' => 'Moroccan dirham',
            'MDL' => 'Moldovan leu',
            'MGA' => 'Malagasy ariary',
            'MKD' => 'Macedonian denar',
            'MMK' => 'Burmese kyat',
            'MNT' => 'Mongolian t&ouml;gr&ouml;g',
            'MOP' => 'Macanese pataca',
            'MRO' => 'Mauritanian ouguiya',
            'MUR' => 'Mauritian rupee',
            'MVR' => 'Maldivian rufiyaa',
            'MWK' => 'Malawian kwacha',
            'MXN' => 'Mexican peso',
            'MYR' => 'Malaysian ringgit',
            'MZN' => 'Mozambican metical',
            'NAD' => 'Namibian dollar',
            'NGN' => 'Nigerian naira',
            'NIO' => 'Nicaraguan c&oacute;rdoba',
            'NOK' => 'Norwegian krone',
            'NPR' => 'Nepalese rupee',
            'NZD' => 'New Zealand dollar',
            'OMR' => 'Omani rial',
            'PAB' => 'Panamanian balboa',
            'PEN' => 'Peruvian nuevo sol',
            'PGK' => 'Papua New Guinean kina',
            'PHP' => 'Philippine peso',
            'PKR' => 'Pakistani rupee',
            'PLN' => 'Polish z&#x142;oty',
            'PRB' => 'Transnistrian ruble',
            'PYG' => 'Paraguayan guaran&iacute;',
            'QAR' => 'Qatari riyal',
            'RON' => 'Romanian leu',
            'RSD' => 'Serbian dinar',
            'RUB' => 'Russian ruble',
            'RWF' => 'Rwandan franc',
            'SAR' => 'Saudi riyal',
            'SBD' => 'Solomon Islands dollar',
            'SCR' => 'Seychellois rupee',
            'SDG' => 'Sudanese pound',
            'SEK' => 'Swedish krona',
            'SGD' => 'Singapore dollar',
            'SHP' => 'Saint Helena pound',
            'SLL' => 'Sierra Leonean leone',
            'SOS' => 'Somali shilling',
            'SRD' => 'Surinamese dollar',
            'SSP' => 'South Sudanese pound',
            'STD' => 'S&atilde;o Tom&eacute; and Pr&iacute;ncipe dobra',
            'SYP' => 'Syrian pound',
            'SZL' => 'Swazi lilangeni',
            'THB' => 'Thai baht',
            'TJS' => 'Tajikistani somoni',
            'TMT' => 'Turkmenistan manat',
            'TND' => 'Tunisian dinar',
            'TOP' => 'Tongan pa&#x2bb;anga',
            'TRY' => 'Turkish lira',
            'TTD' => 'Trinidad and Tobago dollar',
            'TWD' => 'New Taiwan dollar',
            'TZS' => 'Tanzanian shilling',
            'UAH' => 'Ukrainian hryvnia',
            'UGX' => 'Ugandan shilling',
            'USD' => 'United States dollar',
            'UYU' => 'Uruguayan peso',
            'UZS' => 'Uzbekistani som',
            'VEF' => 'Venezuelan bol&iacute;var',
            'VND' => 'Vietnamese &#x111;&#x1ed3;ng',
            'VUV' => 'Vanuatu vatu',
            'WST' => 'Samoan t&#x101;l&#x101;',
            'XAF' => 'Central African CFA franc',
            'XCD' => 'East Caribbean dollar',
            'XOF' => 'West African CFA franc',
            'XPF' => 'CFP franc',
            'YER' => 'Yemeni rial',
            'ZAR' => 'South African rand',
            'ZMW' => 'Zambian kwacha',
        );
        
    }
}


if (!function_exists('get_address')) {
    function get_address($user){
        $address = '';

        if ( ! empty($user->address))
            $address .= $user->address;

        if ($user->country){
            $address .= ', '.$user->country->country_name;
        }

        return $address;
    }
}

if (!function_exists('getAddPropertySteps')) {
    function getAddPropertySteps($ad = null) {
        $stepsArray = [
            'address'       => 'Address',
            'property-type' => 'Property Type',
            'basic-info'    => 'Basic info'
        ];
        $saleType = (!empty($ad) && $ad->sale_type) ? $ad->sale_type : 'Single-Family';
        switch ($saleType) {
            case 'Multi-Family':
                $stepsArray += [
                    'property-details'       => 'Property Details',
                    'unit-details'           => 'Unit Details',
                    'ameneties'              => 'Ameneties',
                    'interior-details'       => 'Interior details',
                    'ameneties'              => 'Ameneties',
                    'additional-information' => 'Additional Information',
                    'media'                  => 'Media',
                ];
                break;
            case 'Condo':
                $stepsArray += [
                    'condo-details'          => 'Condo Details',
                    'ameneties'              => 'Ameneties',
                    'interior-details'       => 'Interior details',
                    'ameneties'              => 'Ameneties',
                    'additional-information' => 'Additional Information',
                    'media'                  => 'Media',
                ];
                break;
            case 'Rental':
                $stepsArray += [
                    'residential-rental-details' => 'Residential Rental Details',
                    'additional-information'     => 'Additional Information',
                    'media'                      => 'Media',
                ];
                break;
            case 'Commercial_Rental':
                $stepsArray += [
                    'property-details'       => 'Property Details',
                    // 'additional-information' => 'Additional Information',
                    'media'                  => 'Media',
                ];
                break;
            case 'Commercial_Sale':
                $stepsArray += [
                    'property-details'       => 'Property Details',
                    'additional-information' => 'Additional Information',
                    'supplementary-details'  => 'Supplementary Details',
                    'media'                  => 'Media',
                ];
                break;
            case 'land_sale':
                $stepsArray += [
                    'land-details'           => 'Land Details',
                    // 'supplementary-details'  => 'Supplementary Details',
                    'additional-information' => 'Additional Information',
                    'media'                  => 'Media',
                ];
                break;
            
            default:
                $stepsArray += [
                    'property-details'       => 'Property Details',
                    'ameneties'              => 'Ameneties',
                    'interior-details'       => 'Interior details',
                    'ameneties'              => 'Ameneties',
                    'additional-information' => 'Additional Information',
                    'media'                  => 'Media',
                ];
                break;
        }
        return $stepsArray;
    }
}

if (!function_exists('convert24to12BusinessHours')) {
    function convert24to12BusinessHours($timeRange) {
        if(!empty($timeRange) && stripos($timeRange, 'to') !== false) {

            // Extract start and end times
            list($startTime, $endTime) = explode(" TO ", $timeRange);
            
            // Create DateTime objects
            $startDatetime = DateTime::createFromFormat('H:i', $startTime);
            $endDatetime = DateTime::createFromFormat('H:i', $endTime);
            
            // Format times to 12-hour format with AM/PM
            $formatted_startTime = $startDatetime->format('h:i A');
            $formatted_endTime = $endDatetime->format('h:i A');
            
            // Create the formatted time range string
            $formatted_timeRange = $formatted_startTime . " TO " . $formatted_endTime;
            
            echo $formatted_timeRange; // Output: 09:00 AM TO 06:00 PM
        }

        return false;
    }
}

if (!function_exists('getWebsiteUrl')) {
    function getWebsiteUrl($website) {
        if (empty($website)) {
            return null;
        }

        // Remove any existing http:// or https://
        $website = preg_replace('/^https?:\/\//i', '', $website);

        // Remove any trailing slashes
        $website = rtrim($website, '/');

        // Always return https://
        return "https://{$website}";
    }
}

if (!function_exists('formatTimeString')) {

    function formatTimeString($string) {
        // Check if the string contains a time pattern (HH:MM)
        if (preg_match('/\b([01]?\d|2[0-3]):([0-5]\d)\b/', $string, $matches)) {
            try {
                // Convert the matched time to DateTime and format it
                $time = DateTime::createFromFormat('H:i', $matches[0])->format('h:i A');
                return str_replace($matches[0], $time, $string); // Replace time with formatted time
            } catch (Exception $e) {
                return $string; // Return original string if conversion fails
            }
        }
        return $string; // Return original string if no time is found
    }
}
if (!function_exists('formatPhoneNumber')) {

    function formatPhoneNumber($number) {
        // Remove everything except digits and '+'
        $cleaned = preg_replace('/[^\d+]/', '', $number);
    
        // If number starts with '+1' followed by 10 digits
        if (preg_match('/^\+1(\d{10})$/', $cleaned, $matches)) {
            return substr($matches[1], 0, 3) . '-' . substr($matches[1], 3, 3) . '-' . substr($matches[1], 6);
        }
    
        // If number starts with '1' followed by 10 digits
        if (preg_match('/^1(\d{10})$/', $cleaned, $matches)) {
            return substr($matches[1], 0, 3) . '-' . substr($matches[1], 3, 3) . '-' . substr($matches[1], 6);
        }
    
        // If number is 10 digits with NO country code, treat it as US and format it
        if (preg_match('/^\d{10}$/', $cleaned)) {
            return substr($cleaned, 0, 3) . '-' . substr($cleaned, 3, 3) . '-' . substr($cleaned, 6);
        }
    
        // If not a US number, prepend +1 and return raw input
        if (!str_starts_with($cleaned, '+1')) {
            return '+1 ' . $number;
        }
    
        // fallback
        return $number;
    }    
}

if (!function_exists('getEmbeddedVideoHtml')) {
    function getEmbeddedVideoHtml($videoUrl, $thumbnail = null) {
        $html = '';
        $playIcon = asset('assets/img/play-button.svg');
    
        $defaultThumbs = [
            'facebook' => asset('assets/img/facebook-thumb.jpg'),
            'tiktok'   => asset('assets/img/tiktok-thumb.jpg'),
            'instagram'=> asset('assets/img/instagram-thumb.jpg'),
            'vimeo'    => asset('assets/img/vimeo-thumb.jpg'),
        ];
    
        // YouTube
        if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([^\?&"\'>]+)/', $videoUrl, $matches)) {
            $videoId = $matches[1];
            $thumb = $thumbnail ?: "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg";
            $embedUrl = "https://www.youtube.com/embed/{$videoId}?autoplay=1";
            $html = <<<HTML
    <div class="video-thumb" onclick="openVideoLightbox('{$embedUrl}')" style="position: relative; width: 100%; height:100%; cursor: pointer;">
        <img src="{$thumb}" alt="YouTube Video" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
        <div class="play-button-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
            <img src="{$playIcon}" alt="Play" style="width: 100px; height: 100px;">
        </div>
    </div>
    HTML;
        }
    
        // Vimeo
        elseif (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $videoUrl, $matches)) {
            $videoId = $matches[1];
            $thumb = $thumbnail ?: $defaultThumbs['vimeo'];
            $embedUrl = "https://player.vimeo.com/video/{$videoId}?autoplay=1";
            $html = <<<HTML
    <div class="video-thumb" onclick="openVideoLightbox('{$embedUrl}')" style="position: relative; width: 100%; height:100%; cursor: pointer;">
        <img src="{$thumb}" alt="Vimeo Video" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
        <div class="play-button-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
            <img src="{$playIcon}" alt="Play" style="width: 100px; height: 100px;">
        </div>
    </div>
    HTML;
        }
    
        // Instagram, TikTok, Facebook
        elseif (preg_match('/(instagram\.com|tiktok\.com|facebook\.com)/', $videoUrl, $matches)) {
            $platform = $matches[1];
            $key = strpos($platform, 'instagram') !== false ? 'instagram' :
                   (strpos($platform, 'tiktok') !== false ? 'tiktok' : 'facebook');
            $thumb = $thumbnail ?: $defaultThumbs[$key];
            $alt = ucfirst($key) . ' Video';
    
            $html = <<<HTML
    <div class="video-thumb" onclick="window.open('{$videoUrl}', '_blank')" style="position: relative; width: 100%; padding-top: 94.25%; background-color: #000; cursor: pointer;">
        <img src="{$thumb}" alt="{$alt}" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
        <div class="play-button-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
            <img src="{$playIcon}" alt="Play" style="width: 100px; height: 100px;">
        </div>
    </div>
    HTML;
        }
    
        return $html;
    }
}

if (!function_exists('getEmbeddedVideoUrl')) {

    function getEmbeddedVideoUrl($videoUrl, $autoplay = true) {
        $iframe = '';
        // $auto = $autoplay ? '1' : '0';
        $auto = 0;

        if (strpos($videoUrl, 'youtube') !== false || strpos($videoUrl, 'youtu.be') !== false) {
            preg_match("/^(?:http(?:s)?:\/\/)?(?:www\.)?(?:m\.)?(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([^\?&\"'>]+)/", $videoUrl, $matches);
            if (!empty($matches[1])) {
                $iframe = '<iframe class="embed-responsive-item" width="100%" src="https://www.youtube.com/embed/' . $matches[1] . '?autoplay=' . $auto . '" allow="autoplay" frameborder="0" allowfullscreen></iframe>';
            }
        } elseif (strpos($videoUrl, 'vimeo') !== false) {
            if (preg_match('%vimeo\.com/(?:video/)?(\d+)%', $videoUrl, $regs)) {
                if (!empty($regs[1])) {
                    $iframe = '<iframe class="embed-responsive-item" width="100%" src="https://player.vimeo.com/video/' . $regs[1] . '?autoplay=' . $auto . '" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>';
                }
            }
        } elseif (strpos($videoUrl, 'instagram.com') !== false) {
            $iframe = "<blockquote class='instagram-media' data-instgrm-permalink='$videoUrl' data-instgrm-version='14' style='width: 100%'></blockquote>";
        } elseif (strpos($videoUrl, 'facebook.com') !== false || strpos($videoUrl, 'tiktok.com') !== false) {
            $thumbnail = asset('assets/img/facebook-thumb.jpg');
            $playIcon = asset('assets/img/play-button.svg');
            if(strpos($videoUrl, 'tiktok.com') !== false) {
                $thumbnail = asset('assets/img/tiktok-thumb.jpg');
            }
            $iframe = '<div class="facebook-video" style="position: relative; width: 100%; padding-top: 94.25%; background-color: #000; cursor: pointer;" onclick="window.open(`' .$videoUrl .'`, `_blank`)">
                <img src="'.$thumbnail.'" alt="Facebook Video" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                <div class="play-button-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                    <img src="'.$playIcon.'" alt="Play" style="width: 150px; height: 150px;">
                </div>
            </div>';
        }
        

        return $iframe;
    }
}

if (!function_exists('abbreviateAddress')) {
    function abbreviateAddress($address, $type = '')
    {
        $states = [
            'Rhode Island' => 'RI',
            'Massachusetts' => 'MA',
            'Connecticut' => 'CT',
        ];

        $streetTypes = [
            'Avenue' => 'Ave',
            'Boulevard' => 'Blvd',
            'Circle' => 'Cir',
            'Court' => 'Ct',
            'Crossing' => 'Xing',
            'Drive' => 'Dr',
            'Highway' => 'Hwy',
            'Parkway' => 'Pkwy',
            'Lane' => 'Ln',
            'Place' => 'Pl',
            'Point' => 'Pt',
            'Green' => 'Grn',
            'Road' => 'Rd',
            'Square' => 'Sq',
            'Street' => 'St',
            'Terrace' => 'Terr',
            'Trail' => 'Tr',
            'Turnpike' => 'Tnpk',
        ];

        if (!$type || $type === 'state') {
            // Replace states
            $address = str_replace(array_keys($states), array_values($states), $address);
        }

        if (!$type || $type === 'street') {
            // Replace street types
            $address = str_replace(array_keys($streetTypes), array_values($streetTypes), $address);
        }
        return $address;
    }
}

if (!function_exists('formateOpenHouseTime')) {
    function formateOpenHouseTime($start, $end)
    {
        if (empty($start) || empty($end)) {
            return '';
        }
        if (!str_contains($start, ':')) {
            $start .= ':00';
        }
        if (!str_contains($end, ':')) {
            $end .= ':00';
        }

        if (!preg_match('/^\d{1,2}:\d{2}$/', $start) || !preg_match('/^\d{1,2}:\d{2}$/', $end)) {
            return 'Invalid time format';
        }

        $startTime = DateTime::createFromFormat('H:i', $start);
        $endTime = DateTime::createFromFormat('H:i', $end);

        if (!$startTime || !$endTime) {
            return 'Invalid time';
        }

        $startFormatted = $startTime->format($startTime->format('i') == '00' ? 'g' : 'g:i');
        $endFormatted = $endTime->format($endTime->format('i') == '00' ? 'g' : 'g:i');

        $startPeriod = $startTime->format('a');
        $endPeriod = $endTime->format('a');

        if ($startPeriod === $endPeriod) {
            return "{$startFormatted}-{$endFormatted} " . strtoupper($endPeriod);
        } else {
            return "{$startFormatted} " . strtoupper($startPeriod) . " - {$endFormatted} " . strtoupper($endPeriod);
        }
    }
}

if (!function_exists('getIframeOnVideoUrl')) {
    function getIframeOnVideoUrl($videoUrl, $autoplay = true) {
        $iframe = '';
        // $auto = $autoplay ? '1' : '0';
        $auto = 0;

        if (strpos($videoUrl, 'youtube') !== false || strpos($videoUrl, 'youtu.be') !== false) {
            preg_match("/^(?:http(?:s)?:\/\/)?(?:www\.)?(?:m\.)?(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|v\/))([^\?&\"'>]+)/", $videoUrl, $matches);
            if (!empty($matches[1])) {
                $iframe = '<iframe class="embed-responsive-item" width="100%" src="https://www.youtube.com/embed/' . $matches[1] . '?autoplay=' . $auto . '" allow="autoplay" frameborder="0" allowfullscreen></iframe>';
            }
        } elseif (strpos($videoUrl, 'vimeo') !== false) {
            if (preg_match('%vimeo\.com/(?:video/)?(\d+)%', $videoUrl, $regs)) {
                if (!empty($regs[1])) {
                    $iframe = '<iframe class="embed-responsive-item" width="100%" src="https://player.vimeo.com/video/' . $regs[1] . '?autoplay=' . $auto . '" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>';
                }
            }
        // } elseif (strpos($videoUrl, 'instagram.com') !== false) {
        //     $iframe = "<blockquote class='instagram-media' data-instgrm-permalink='$videoUrl' data-instgrm-version='14' style='width: 100%'></blockquote>";
        // } elseif (strpos($videoUrl, 'tiktok.com') !== false) {
        //     $iframe = "<blockquote class='tiktok-embed' cite='$videoUrl' style='width: 100%; height: 600px'><section></section></blockquote>";
        } elseif (strpos($videoUrl, 'instagram.com') !== false || strpos($videoUrl, 'facebook.com') !== false || strpos($videoUrl, 'tiktok.com') !== false) {
            $thumbnail = asset('assets/img/facebook-thumb.jpg');
            $playIcon = asset('assets/img/play-button.svg');
            if(strpos($videoUrl, 'tiktok.com') !== false) {
                $thumbnail = asset('assets/img/tiktok-thumb.jpg');
            } else if (strpos($videoUrl, 'instagram.com') !== false) {
                $thumbnail = asset('assets/img/instagram-thumb.jpg');
            }
            $iframe = '<div class="facebook-video" style="position: relative; width: 100%; padding-top: 56.25%; background-color: #000; cursor: pointer;" onclick="window.open(`' .$videoUrl .'`, `_blank`)">
                <img src="'.$thumbnail.'" alt="Facebook Video" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                <div class="play-button-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                    <img src="'.$playIcon.'" alt="Play" style="width: 150px; height: 150px;">
                </div>
            </div>';
        }
        

        return $iframe;
    }
}

if (!function_exists('isNotEmpty')) {
    // Helper function to check if a value is not empty
    function isNotEmpty($value): bool
    {
        return !empty($value);
    }
}
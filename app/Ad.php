<?php

namespace App;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Auth;

class Ad extends Model
{
    protected $guarded = [];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->slug = $model->generateSlug();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sub_category(): BelongsTo
    {
        return $this->belongsTo(Sub_Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    #[Scope]
    protected function activePremium($query)
    {
        return $query->whereStatus('1')->wherePricePlan('premium');
    }

    #[Scope]
    protected function activeRegular($query)
    {
        return $query->whereStatus('1')->wherePricePlan('regular');
    }

    #[Scope]
    protected function activeUrgent($query)
    {
        return $query->whereStatus('1')->whereMarkAdUrgent('1');
    }

    #[Scope]
    protected function active($query)
    {
        return $query->whereStatus('1');
    }

    #[Scope]
    protected function business($query)
    {
        return $query->whereType('business');
    }

    #[Scope]
    protected function personal($query)
    {
        return $query->whereType('personal');
    }

    public function feature_img(): HasOne
    {
        // $feature_img = $this->hasOne(Media::class)->whereIsFeature('1')->orderBy('image_order');

        // if ($feature_img->count() < 1){
        return $this->hasOne(Media::class)->orderBy('image_order');
        // }

        // return $feature_img;
    }

    public function media_img(): HasMany
    {
        return $this->hasMany(Media::class)->whereType('image');
    }

    public function is_published(): bool
    {
        if ($this->status == 1) {
            return true;
        }

        return false;
    }

    public function full_address()
    {
        $location = '';

        if ($this->address != '') {
            $location .= $this->address.', ';
        }
        if ($this->city != '') {
            $location .= "<a href='".route('listing', ['city' => $this->city->id])."'> {$this->city->city_name}</a>, ";
        }
        if ($this->state != '') {
            $location .= "<a href='".route('listing', ['state' => $this->state->id])."'> {$this->state->state_name}</a>, ";
        }
        if ($this->country != '') {
            $location .= "<a href='".route('listing', ['country' => $this->country->id])."'> {$this->country->country_name}</a>";
        }

        return $location;
    }

    public function posting_datetime()
    {
        $created_date_time = $this->created_at->timezone(get_option('default_timezone'))->format(get_option('date_format_custom').' '.get_option('time_format_custom'));

        return $created_date_time;
    }

    public function status_context()
    {
        $status = $this->status;
        $html = '';
        switch ($status) {
            case 0:
                $html = '<span class="text-muted">'.trans('app.pending').'</span>';
                break;
            case 1:
                $html = '<span class="text-success">'.trans('app.published').'</span>';
                break;
            case 2:
                $html = '<span class="text-warning">'.trans('app.blocked').'</span>';
                break;
        }

        return $html;
    }

    public function is_my_favorite()
    {
        if (! Auth::check()) {
            return false;
        }
        $user = Auth::user();

        $favorite = Favorite::whereUserId($user->id)->whereAdId($this->id)->first();
        if ($favorite) {
            return true;
        } else {
            return false;
        }
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report_ad::class);
    }

    public function increase_impression()
    {
        $this->max_impression = $this->max_impression + 1;
        $this->save();
    }

    public function is_openhouse()
    {
        if ($this->open_house == 1) {
            return true;
        }

        return false;
    }

    public function generateSlug()
    {
        $slugPrefix = $this->getSlugPrefix();

        return unique_slug($slugPrefix.$this->title);
    }

    protected function getSlugPrefix()
    {
        if ($this->category == 'residential_sale') {
            return 'residential-real-estate-';
        } elseif ($this->category == 'commercial_sale') {
            return 'commercial-real-estate-';
        } elseif ($this->category == 'land_sale') {
            return 'land-real-estate-';
        } elseif (in_array($this->type, ['Condo', 'Single-Family', 'Loft', 'Townhouse', 'PMC'])) {
            return 'residential-rental-';
        } elseif (in_array($this->type, [
            'Office', 'Flex', 'Medical', 'Restaurant', 'Storefront', 'Industrial', 'Warehouse', 'Other', 'Commercial',
        ])) {
            return 'commercial-lease-';
        }

        return ''; // Default or fallback prefix
    }

    public function getCategoryTextAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->category));
    }

    public function getSaleTypeTextAttribute()
    {
        $totalUnits = [
            1 => 'One',
            2 => 'Two',
            3 => 'Three',
            4 => 'Four',
        ];
        switch ($this->sale_type) {
            case 'Single-Family':
            case 'Condo':
                return ucwords(str_replace(['_', '-'], [' ', ' '], $this->sale_type)).'';
                break;
            case 'Commercial_Rental':
                return (isset(Constants::PROPERTY_TYPE['Commercial_Rental'][$this->type])
                    ? Constants::PROPERTY_TYPE['Commercial_Rental'][$this->type] : 'Commercial').'';
                break;
            case 'Commercial_Sale':
                return (isset(Constants::PROPERTY_TYPE['Commercial_Sale'][$this->comm_type])
                    ? Constants::PROPERTY_TYPE['Commercial_Sale'][$this->comm_type] : 'Commercial').'';
                break;
            case 'land_sale':
                return 'Land';
                break;
            case 'Rental':
                return isset(Constants::PROPERTY_TYPE['Rental'][$this->type]) ?
                    Constants::PROPERTY_TYPE['Rental'][$this->type] : 'Rental';
                break;
            case 'Multi-Family':
                return $totalUnits[$this->total_units ?? 1].'-Family';
                break;
        }
    }

    public function getPropertyTypeTextAttribute()
    {
        $type = '';
        if ($this->sale_type == 'Condo') {
            $type = Constants::PROPERTY_STYLE[$this->sale_type][$this->condo_style];
        } elseif (in_array($this->sale_type, ['Rental', 'Commercial_Rental'])) {
            $type = Constants::PROPERTY_TYPE[$this->sale_type][$this->type];
        } elseif ($this->sale_type == 'Commercial_Sale') {
            $type = Constants::PROPERTY_TYPE[$this->sale_type][$this->comm_type];
        } elseif ($this->sale_type == 'land_sale') {
            $type = Constants::PROPERTY_TYPE[$this->sale_type][$this->land_type];
        }

        return $type;
    }

    public function getLotSizeUnitTextAttribute()
    {
        return ($this->lot_size_unit == 'acre') ? 'Acre' : 'Sq Ft.';
    }

    /**
     * getAdStatusBadgeAttribute
     *
     * @return string $status
     */
    public function getAdStatusBadgeAttribute(): string
    {
        $status = \App\Constants::AD_STATUS[$this->status] ?? 'Pending';

        return $status;
    }

    public function getCityTextAttribute()
    {
        return ! empty($this->new_city) ? $this->new_city
            : (! empty($this->city->city_name) ? $this->city->city_name : '');
    }

    public function getStateTextAttribute()
    {
        return ! empty($this->new_state) ? $this->new_state
            : (! empty($this->state->state_name) ? $this->state->state_name : '');
    }

    // Accessor for Street Type Abbreviations
    public function getStreetTypeTextAttribute()
    {
        $abbreviations = [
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

        return $abbreviations[$this->street_type] ?? $this->street_type;
    }

    public function getRentOrSaleByTextAttribute()
    {
        $rentOrSaleText = in_array($this->category, ['residential_rental', 'commercial_rental'])
                ? 'Rent'
                : 'Sale';

        return "For $rentOrSaleText By ".(@$this->user->is_landlord() ? 'Owner' : 'Agent');
    }

    public function getWaterDetailTextAttribute()
    {
        if (! empty($this->water)) {
            return ($this->water == 'Included in Fee') ? 'Water included in fee' : "{$this->water} Water";
        }

        return 'No Water';
    }

    public function getSewerDetailTextAttribute()
    {
        if (! empty($this->sewer)) {
            return ($this->sewer == 'Included in Fee') ? 'Sewer included in fee' : "{$this->sewer} Sewer";
        }

        return 'No Sewer';
    }

    public function getCondoFeeDetailTextAttribute()
    {
        $assocFee = ($this->assoc_fee == 'Quarterly') ? 'qtr.'
            : (($this->assoc_fee == 'Annually') ? 'yr.' : 'mo.');

        return ($this->condo_fee) ? "HOA $$this->condo_fee per $assocFee" : null;
    }
}

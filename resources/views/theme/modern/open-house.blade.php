@extends('layout-new.main') 
@section('title') 
@if( ! empty($title)) {{ $title }} | @endif 
@parent 
@endsection 

@section('main')

<?php 
    $title = 'Open Houses';
?>

@section('title'){{trans($title)}}@stop
@section('description', 'View upcoming open houses in Rhode Island. Get open house times and dates for RI open house listings')
@section('keywords', 'Open, House, Rhode Island, time, date, listings, RI')
@section('robots', 'index, follow')
@section('revisit-after', 'content="3 days')

@section('page-css')
<link rel="stylesheet" href="http://bxslider.com/lib/jquery.bxslider.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #e74c3c;
        --accent-color: #3498db;
        --light-color: #ecf0f1;
        --dark-color: #2c3e50;
        --text-color: #333;
        --text-light: #7f8c8d;
    }
    
    body {
        font-family: 'Poppins', sans-serif;
        color: var(--text-color);
    }
    
    .open-house-header {
        background: linear-gradient(rgba(44, 62, 80, 0.9), rgba(44, 62, 80, 0.9)), url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 80px 0;
        text-align: center;
        margin-bottom: 40px;
    }
    
    .open-house-header h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .open-house-header p {
        font-size: 1.2rem;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .open-house-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }
    
    .open-house-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
        margin-bottom: 50px;
    }
    
    .open-house-card {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
    }
    
    .open-house-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    .property-image {
        height: 200px;
        width: 100%;
        position: relative;
        overflow: hidden;
    }
    
    .property-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .open-house-card:hover .property-image img {
        transform: scale(1.05);
    }
    
    .open-house-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background-color: var(--secondary-color);
        color: white;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 0.9rem;
        font-weight: 600;
        z-index: 2;
    }
    
    .favorite-button {
        position: absolute;
        top: 15px;
        right: 15px;
        z-index: 2;
        background: rgba(255,255,255,0.8);
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .favorite-button:hover {
        background: white;
        transform: scale(1.1);
    }
    
    .favorite-button i {
        color: var(--secondary-color);
        font-size: 1.2rem;
    }
    
    .property-details {
        padding: 20px;
    }
    
    .property-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--secondary-color);
        margin-bottom: 10px;
    }
    
    .property-address {
        font-size: 1.1rem;
        font-weight: 500;
        margin-bottom: 10px;
        color: var(--dark-color);
    }
    
    .property-city {
        color: var(--text-light);
        font-size: 0.9rem;
        margin-bottom: 15px;
    }
    
    .property-features {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }
    
    .feature {
        display: flex;
        align-items: center;
        font-size: 0.9rem;
        color: var(--text-light);
    }
    
    .feature i {
        margin-right: 5px;
        color: var(--accent-color);
    }
    
    .property-description {
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 15px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .property-agent {
        display: flex;
        align-items: center;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }
    
    .agent-logo {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 15px;
        border: 1px solid #eee;
    }
    
    .agent-info {
        flex: 1;
    }
    
    .agent-name {
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 2px;
    }
    
    .agent-company {
        font-size: 0.8rem;
        color: var(--text-light);
    }
    
    .sold-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background-color: var(--secondary-color);
        color: white;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 600;
        z-index: 2;
    }
    
    .no-results {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        max-width: 800px;
        margin: 40px auto;
    }
    
    .no-results i {
        font-size: 3rem;
        color: var(--text-light);
        margin-bottom: 20px;
    }
    
    .no-results h2 {
        font-weight: 500;
        color: var(--dark-color);
    }
    
    @media (max-width: 768px) {
        .open-house-header {
            padding: 60px 20px;
        }
        
        .open-house-header h1 {
            font-size: 2rem;
        }
        
        .open-house-grid {
            grid-template-columns: 1fr;
        }
    }
    
    /* Existing slider styles */
    @media screen and (max-width: 992px) {
      .s01 form legend {
        font-size: 50px;
        text-align: center;
        margin-bottom: 50px;
      }
      .s01 form .inner-form {
        padding: 30px 35px;
      }
      .s01 form .inner-form .input-field {
        height: 50px;
      }
    }
    
    @media screen and (max-width: 767px) {
      .s01 form legend {
        font-size: 30px;
        margin-bottom: 40px;
      }
      .s01 form .inner-form {
        -ms-flex-wrap: wrap;
            flex-wrap: wrap;
        padding: 20px;
        width: 100%;
      }
      .s01 form .inner-form .input-field {
        margin-right: 0;
      }
      .s01 form .inner-form .input-field input {
        padding: 5px 15px;
        font-size: 16px;
      }
      .s01 form .inner-form .input-field.first-wrap {
        width: 100%;
        margin-bottom: 20px;
      }
      .s01 form .inner-form .input-field.second-wrap {
        width: calc(50% - 10px);
        min-width: auto;
      }
      .s01 form .inner-form .input-field.third-wrap {
        width: calc(50% - 10px);
      }
      .s01 form .inner-form .input-field.third-wrap .btn-search {
        font-size: 16px;
      }
    }
</style>
@endsection

<div class="open-house-header mt-5">
    <div class="open-house-container ">
        <h1>Discover Open Houses</h1>
        <p>Explore upcoming open houses and find your perfect home</p>
    </div>
</div>

<div class="open-house-container">
    @if(count($ads) > 0)
        <div class="open-house-grid">
            @foreach($ads as $ad)
                <div class="open-house-card">
                    @if($ad->ad_status == 'Sold')
                        <div class="sold-badge">Sold</div>
                    @endif
                    
                    <div class="property-image">
                        <a href="{{ route('single_ad', $ad->slug) }}">
                            <ul class="bxslider" style="display:none">
                                @if($ad->media_img->count() != 0)
                                    @foreach($ad->media_img as $img)
                                        <li><img src="{{ media_url($img, true) }}" alt="{{ $ad->title }}" /></li>
                                    @endforeach
                                @else
                                    <img src="http://realtyri.com/assets/img/default-ri-property.png" alt="RI Property Rentals">
                                @endif
                            </ul>
                        </a>
                        
                        @if ($ad->openhouse_date)
                            <div class="open-house-badge">
                                Open House: {{ date("M j", strtotime($ad->openhouse_date)) }} • {{ formatTimeString($ad->openhouse_time) }}
                            </div>
                        @endif
                        
                        <div class="favorite-button">
                            <a href="javascript:;" data-slug="{{ $ad->slug }}">
                                @if( ! $ad->is_my_favorite()) 
                                    <i class="fa fa-star-o"></i> 
                                @else 
                                    <i class="fa fa-star"></i> 
                                @endif
                            </a>
                        </div>
                    </div>
                    
                    <div class="property-details">
                        <div class="property-price">${{ number_format($ad->price) }}</div>
                        <div class="property-address">
                            @if($ad->street_num) {{ $ad->street_num }} @endif
                            @if($ad->street_name) {{ $ad->street_name }} @endif
                            @if($ad->street_type) {{ $ad->street_type }} @endif
                        </div>
                        <div class="property-city">{{ $ad->new_city }}, {{ $ad->new_state }}</div>
                        
                        <div class="property-features">
                            @if($ad->type == "apartment" or $ad->type == "condo" or $ad->type == "loft" or $ad->type == "single-family" or $ad->type == "multi-family" or $ad->type == "pmc"
                                or $ad->sale_type == "Single-Family" or $ad->sale_type == "Multi-Family" or $ad->sale_type == "Condo")
                                @if($ad->beds)
                                    <div class="feature"><i class="fa fa-bed"></i> {{ $ad->beds }} bd</div>
                                @endif
                                @if($ad->attached_bath)
                                    <div class="feature"><i class="fa fa-bath"></i> {{ $ad->attached_bath }} ba</div>
                                @endif
                                @if($ad->square_unit_space)
                                    <div class="feature"><i class="fa fa-square"></i> {{ number_format($ad->square_unit_space) }} sqft</div>
                                @endif
                            @elseif($ad->type == "office" or $ad->type =="flex" or
                                $ad->type =="medical" or $ad->type =="restaurant" or $ad->type
                                =="retail" or $ad->type =="storefront" or $ad->type =="industrial"
                                or $ad->type =="warehouse" or $ad->type =="land" or $ad->type =="other" or $ad->type =="commercial")
                                @if($ad->type)
                                    <div class="feature"><i class="fa fa-home"></i> {{ ucwords($ad->type) }}</div>
                                @endif
                                @if($ad->building_size)
                                    <div class="feature"><i class="fa fa-building"></i> {{ number_format($ad->building_size) }} sqft</div>
                                @endif
                                @if($ad->square_unit_space)
                                    <div class="feature"><i class="fa fa-square"></i> {{ number_format($ad->square_unit_space) }} sqft</div>
                                @endif
                            @endif
                        </div>
                        
                        <div class="property-description">
                            {{ $ad->comment }}
                        </div>
                        
                        <div class="property-agent">
                            {{-- @if($ad->user->agent_logo) 
                                <img src="{{ $ad->user->get_agent_logo() }}" class="agent-logo" alt="Agent Logo">
                            @else
                                <img src="http://realtyri.com/uploads/logo/1493298353wsgtd-1489070237fcmar-logo.png" class="agent-logo" alt="Default Logo">
                            @endif --}}
                            <div class="agent-info">
                                <div class="agent-name">Presented by: {{ $ad->user->name }}</div>
                                @if($ad->user->company)
                                    <div class="agent-company">{{ $ad->user->company }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="no-results">
            <i class="fa fa-info-circle"></i>
            <h2>No results found matching your search criteria in Rhode Island. Please try again.</h2>
        </div>
    @endif
</div>

@endsection

@section('page-js')
<script src="{{ asset('assets/js/jquery.bxslider.js') }}"></script>
<script>
    $(document).ready(function(){
        $('.bxslider').show().bxSlider({
            minSlides: 1,
            maxSlides: 1,
            slideWidth: 300,
            slideMargin: 3,
            adaptiveHeight: true,
            responsive: true,
            pager: false,
            preloadImages: 'all'
        });
        
        // Add smooth hover effects
        $('.open-house-card').hover(
            function() {
                $(this).find('.property-image img').css('transform', 'scale(1.05)');
            },
            function() {
                $(this).find('.property-image img').css('transform', 'scale(1)');
            }
        );
    });
</script>
@endsection
@php
    use App\Helpers\ProfessionHelper;
    $professionName = ProfessionHelper::getProfessionName($pageSlug);
@endphp

@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/search-results.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
<style>
    .city-detail-content .landing-banner {
        padding-bottom: 30px;
    }
    .city-detail-content .landing-banner h1 {
        margin-bottom: 0;
        font-weight: 800;
    }
    .agent-list .agent-info .btn.btn-small.btn-primary-bordered {
        margin-top: auto;
    }
    .agent-list .agent-info {
        gap: 0;
    }
    .agent-list .agent-info p.contact {
        margin:3px 0 5px 0;
    }

    /* .agent-list .agent-name {
        margin-bottom: 8px;
        display: flex;
        flex-direction: row;
        gap: 10px;
        justify-content: center;
    } */
    .agent-list .agent-info { 
        justify-content: normal;
        box-sizing: border-box;
        max-height: 140px;
    }
    #read-more-text {
        line-height: 169%;
    }

    .user-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 30px;
    }

    .user-grid > div {
        background: #fff;
        /* border: 1px solid #eee; */
        /* padding: 10px; */
    }

</style>
@endsection

@section('main')
    <main class="innerpage innerpage-content city-detail-content">
        <div class="landing-banner">
            <div class="container text-center">
                @switch($pageSlug)
                    @case('brokerlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Mortgage Services</h1>
                        @break
                    @case('attorneylisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Attorney Services</h1>
                        @break
                    @case('inspectorlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Home Inspection Services</h1>
                        @break
                    @case('photographerlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Photographer Services</h1>
                        @break
                    @case('videographerlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Videographer Services</h1>
                        @break
                    @case('agentlisting')
                        <h1 style="margin-bottom: 0;"><span class="blue-text">{{ $cityName }}</span> Insurance Agents</h1>
                        @break
                    @case('propertymanagement')
                        <h1><span class="blue-text font-gendy">{{ $cityName }}</span> Property Managements</h1>
                        @break
                    @case('appraiserlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Appraisers</h1>
                        @break
                    @case('alarmlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Alarm Companies</h1>
                        @break
                    
                    @case('appliancelisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Appliance & Repair</h1>
                        @break
                    
                    @case('carpetlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Carpet Install/Cleaning</h1>
                        @break
                    
                    @case('drivewaylisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Driveway Paving/Sealing</h1>
                        @break
                    
                    @case('electricianlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Electrical Contractors</h1>
                        @break
                    
                    @case('fencelisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Fencing Companies</h1>
                        @break
                    
                    @case('garagelisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Garage Doors</h1>
                        @break
                    
                    @case('contractorlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> General Contractors</h1>
                        @break
                    
                    @case('gutterlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Gutter Install/Cleaning</h1>
                        @break
                    
                    @case('handymenlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Handymen</h1>
                        @break
                    
                    @case('theaterlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Home Theater</h1>
                        @break
                    
                    @case('hvaclisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> HVAC Specialists</h1>
                        @break
                    
                    @case('landscapinglisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Landscaping/Tree Service</h1>
                        @break
                    
                    @case('movinglisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Moving Companies</h1>
                        @break
                    
                    @case('paintinglisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Painting Companies</h1>
                        @break
                    
                    @case('pestlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Pest Control</h1>
                        @break
                    
                    @case('plumbinglisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Plumbing Companies</h1>
                        @break
                    
                    @case('poollisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Pool Companies</h1>
                        @break
                    
                    @case('roofinglisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Roofing Companies</h1>
                        @break
                    
                    @case('septiclisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Septic Services</h1>
                        @break
                    
                    @case('sidinglisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Siding Companies</h1>
                        @break
                    
                    @case('tilelisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Tile Contractors</h1>
                        @break
                    
                    @case('windowlisting')
                        <h1><span class="blue-text">{{ $cityName }}</span> Window Contractors</h1>
                        @break                    
                    @default
                        <h1>Real Estate Agents in <span class="blue-text">{{ $cityName }}</span></h1>
                @endswitch

            </div>
        </div>
        <section class="landing-section3 do-homework">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 col-sm-12 col-xs-12 text-center">
                        <h2 style="margin-bottom: 0;">DO YOUR HOMEWORK</h2>
                    </div>
                    <div style="padding-left: 10px;padding-right: 0" class="col-md-8 col-sm-12 col-xs-12 ">
                        <p>
                            Not all {{ $professionName }} are the same. The biggest mistake people make when selecting a {{ $professionName }} is not picking a good one. You want someone you can trust and who has experience
                            with both the neighborhoods and specific type of transaction you are looking to engage in.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="agent-list-container">
            <div class="container">
                <div class="row">
<<<<<<< Updated upstream
                    @foreach ($users as $user)
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12 equal-height">
                            <div class="agent-list">
                                <div class="agent-name">
                                    <p>{{ @$user->first_name }}</p>
                                    <p>{{ !empty($user->last_name) ? $user->last_name : null }}</p>
                                </div>
                                <div class="img-container">
                                    <a href="javascript:;" class="save_as_favorite modern-save-indicator" data-id="{{ $user->id }}">
                                        @if (!$user->is_my_favorite())
                                            <img src="{{ asset('assets/img/heart-outline-red.svg') }}" alt="heart icon">
                                        @else
                                            <img src="{{ asset('assets/img/heart-filled-red.svg') }}" alt="heart icon">
                                        @endif
                                    </a>
                                    <a href="{{ ($user->is_agent()) ? route('agent_ad', $user->id) : route('prof_ad', $user->id) }}" target="_blank">
                                        <div class="owner-image">
                                            <img src="{{ $user->get_photo() }}" alt="user image">
                                        </div>
                                        <div class="owner-company">
                                            <img src="{{ $user->get_agent_logo() }}" alt="logo">
                                        </div>
                                    </a>
                                </div>
                                <div class="agent-info">
                                    <h3>{{ ucwords($user->company) }}</h3>
                                    @if (!empty($user->years_bus))
                                        <p class="experience">{{ $user->years_bus }} 
                                            @if ($user->years_bus == 1)
                                                Year Experience
=======
                    {{-- <div id="user-list" class="row"> --}}
                    <div id="user-list" class="user-grid">
                        @foreach ($users as $user)
                            {{-- <div class="col-md-3 col-sm-6 col-12 equal-height"> --}}
                            <div class="user-card equal-height">

                                <div class="agent-list">
                                    <div class="agent-name">
                                        <p>{{ @$user->first_name }}</p>
                                        <p>{{ !empty($user->last_name) ? $user->last_name : null }}</p>
                                    </div>
                                    <div class="img-container">
                                        <a href="javascript:;" class="save_as_favorite modern-save-indicator" data-id="{{ $user->id }}">
                                            @if (!$user->is_my_favorite())
                                                <img src="{{ asset('assets/img/heart-outline-red.svg') }}" alt="heart icon">
>>>>>>> Stashed changes
                                            @else
                                                <img src="{{ asset('assets/img/heart-filled-red.svg') }}" alt="heart icon">
                                            @endif
                                        </a>
                                        <a href="{{ ($user->is_agent()) ? route('agent_ad', $user->id) : route('prof_ad', $user->id) }}" target="_blank">
                                            <div class="owner-image">
                                                <img src="{{ $user->get_photo() }}" alt="user image">
                                            </div>
                                            <div class="owner-company">
                                                <img src="{{ $user->get_agent_logo() }}" alt="logo">
                                            </div>
                                        </a>
                                    </div>
                                    <div class="agent-info">
                                        <h3>{{ ucwords($user->company) }}</h3>
                                        @if (!empty($user->years_bus))
                                            <p class="experience">{{ $user->years_bus }} 
                                                @if ($user->years_bus == 1)
                                                    Year Experience
                                                @else
                                                    Years Experience        
                                                @endif 
                                            </p>
                                        @endif
                                        <p class="contact">{{ formatPhoneNumber($user->mobile) }}</p>  
                                        <a href="{{ ($user->is_agent()) ? route('agent_ad', $user->id) : route('prof_ad', $user->id) }}" target="_blank" class="btn btn-small btn-primary-bordered">VIEW PROFILE</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div id="loading" style="display:none; text-align:center;">
                        <img src="{{ asset('assets/img/loader.gif') }}" alt="Loading..." />
                    </div>
                    
                </div>
            </div>
        </section>
    </main>
@endsection

@section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
    <script>
        $(function(){
            $(".save_as_favorite").click(function(){
                var selector = $(this);
                var id = selector.data('id');

                $.ajax({
                    type: 'POST',
                    url: '{{ route('save_user_as_favorite') }}',
                    data: {
                        id: id,
                        action: 'add',
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (data) {
                        if (data.status == 1) {
                            selector.html(data.msg);
                        } else {
                            if (data.redirect_url) {
                                location.href = data.redirect_url;
                            }
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 419) {
                            // CSRF token mismatch or session expired
                            window.location.href = '{{ route('login') }}';
                        }
                    }
                });
            });
        });
    </script>

    <script>
        let page = 1;
        let isLoading = false;
        let hasMorePages = true;

        function loadMoreUsers() {
            if (isLoading || !hasMorePages) return;
            isLoading = true;
            page++;

            $('#loading').show();

            $.ajax({
                url: `{{ request()->url() }}?page=${page}&{!! http_build_query(request()->except('page')) !!}`,
                type: 'GET',
                success: function (response) {
                    // If response is empty, stop further loading
                    if ($.trim(response) === '') {
                        hasMorePages = false;
                        $('#loading').html('<p>No more users</p>');
                    } else {
                        $('#user-list').append(response);
                        $('#loading').hide();
                        isLoading = false;
                    }
                },
                error: function () {
                    $('#loading').hide();
                    isLoading = false;
                }
            });
        }

        $(window).on('scroll', function () {
            if ($(window).scrollTop() + $(window).height() >= $(document).height() - 300) {
                loadMoreUsers();
            }
        });
    </script>

@endsection

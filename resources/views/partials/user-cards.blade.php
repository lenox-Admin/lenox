@foreach ($users as $user)
    {{-- <div class="col-md-3 col-sm-6 col-12 equal-height"> --}}
    <div class="user-card equal-height">
        <div class="agent-list">
            @if ($user->user_type == "prof")
                <div class="agent-name profUser">
                    <p>{{ !empty($user->company) ? $user->company : null }}</p>
                </div>
            @else
                <div class="agent-name profName">
                    <p>{{ @$user->first_name }}</p>
                    <p>{{ !empty($user->last_name) ? $user->last_name : null }}</p>
                </div>
            @endif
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
                @if ($user->user_type == "prof")
                    <h3 class="slogan">{{ ucwords($user->title) }}</h3>
                @else
                    <h3>{{ ucwords($user->company) }}</h3>
                @endif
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

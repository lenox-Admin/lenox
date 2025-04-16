<div class="tab-content3">
    <div class="container">
        <div class="row">
            <div class="col-md-7 equal-height">
                <div class="agent-specialties equal-height">
                    <div class="specialties-top">
                        <div class="specility-primary-details">
                            @if ($user->education)    
                                <div class="education">
                                    <h3 class="speciality-title">
                                        Education
                                    </h3>
                                    <p>{{ $user->education }}</p>
                                    <p>{{ $user->education2 }}</p>
                                    <p>{{ $user->education3 }}</p>
                                </div>
                            @endif
                            @if ($user->asp)     
                                <div class="speciality-basic-details">
                                    <h3 class="speciality-title">Specialties</h3>
                                    <div class="list-container">
                                        @foreach (range(1, 5) as $num)
                                            @php $aspField = 'asp' . ($num === 1 ? '' : $num); @endphp
                                            @if (!empty($user->$aspField))
                                                <div class="list-item w-100">{{ ucwords($user->$aspField) }}</div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="agent-image">
                            <img src="{{ $user->get_photo() }}" alt="user image">
                        </div>
                    </div>
                    @if ($user->asp)
                        <div class="speciality-bottom">
                            <div class="speciality-basic-details">
                                <h3 class="speciality-title">
                                    Primary Areas</h3>
                                <div class="list-container">
                                    @foreach (range(1, 10) as $num)
                                        @php $tsaField = 'tsa' . ($num === 1 ? '' : $num); @endphp
                                        @if (!empty($user->$tsaField))
                                            <div class="list-item">{{ ucwords($user->$tsaField) }}</div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @include('components.professional-detail-page.professional-top-widget')   
        </div>
    </div>
</div>
<div class="col-sm-12 pt-0 {{ (@$fullInfo) ? 'col-md-12' : 'col-md-6' }}">
    <div class="user-details {{ (@$fullInfo) ? 'bottom-user-details' : '' }}">
        <div class="img-container">
            <div class="owner-image">
            <a @if(@$ad->user->is_landlord())
                href="{{ route('owner_ad', $ad->user->id) }}"
                @else 
                href="{{ route('agent_ad', $ad->user->id) }}" 
                @endif target="_blank"><img src="{{ $ad->user->get_photo() }}"
                    alt="user image"></a>
            </div>
            <div class="owner-company">
                @if (!empty($ad->user->agent_logo))
                    <img src="{{ asset('uploads/avatar/' . $ad->user->agent_logo) }}" alt="logo">
                @else
                    <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                @endif
            </div>
        </div>
        @if (@$fullInfo)
            <div class="agent-section w-100">
                <div class="dflex">
                    <div class="left-item">
                        @php
                            $userType = (@$ad->user->is_landlord()) ? 'Owner' : 'Agent';
                        @endphp
                        @if (@$ad->user->is_landlord())
                        <a href="{{ route('owner_ad', $ad->user->id) }}" target="_blank"><h4>{{ ucwords(@$ad->user->full_name) }}</h4></a>
                        @else
                        <h4>{{ ucwords(@$ad->user->full_name) }}</h4>
                        @endif
                        <p>{{ ucwords(@$ad->user->company) }}</p>
                        <p>{{ formatPhoneNumber($ad->user->mobile) }}</p>
                        @if (!empty($ad->user->years_bus))
                            <p>{{ $ad->user->years_bus }} 
                                @if ($ad->user->years_bus == 1)
                                    Year Experience
                                @else
                                    Years Experience        
                                @endif 
                            </p>
                        @endif
                    </div>
                    @if (@$fullInfo)    
                    <div class="right-item">
                        @if(isset($ad->user) && method_exists($ad->user, 'is_landlord') && $ad->user->is_landlord())
                            <a href="{{ route('owner_ad', $ad->user->id) }}" target="_blank" class="btn btn-small btn-primary-bordered">
                                VIEW PROFILE
                            </a>
                        @elseif(isset($ad->user) && method_exists($ad->user, 'is_agent') && $ad->user->is_agent())
                            <a href="{{ route('agent_ad', $ad->user->id) }}" target="_blank" class="btn btn-small btn-primary-bordered">
                                VIEW PROFILE
                            </a>
                        @endif

                        <a href="#replyByEmail" data-toggle="modal" class="btn btn-small btn-primary-bordered">
                            Contact {{ $userType ?? 'Owner' }}
                        </a>
                    </div>
                    @endif
                </div>
                <div class="social-media">
                    @if (!empty($ad->user->facebook))
                        <a href="{{ $ad->user->facebook }}" target="_blank"><img src="{{ asset('assets/img/fb.svg') }}" /></a>
                    @endif
                    @if (!empty($ad->user->instagram))
                        <a href="{{ $ad->user->instagram }}" target="_blank"><img src="{{ asset('assets/img/instagram.svg') }}" /></a>
                    @endif
                    @if (!empty($ad->user->linkedin))
                        <a href="{{ $ad->user->linkedin }}" target="_blank"><img src="{{ asset('assets/img/linkedin.svg') }}" /></a>
                    @endif
                    @if (!empty($ad->user->twitter))
                        <a href="{{ $ad->user->twitter }}" target="_blank"><img src="{{ asset('assets/img/x-icon.svg') }}" /></a>
                    @endif
                    @if (!empty($ad->user->pintrest))
                        <a href="{{ $ad->user->pintrest }}" target="_blank"><img src="{{ asset('assets/img/pintrest-icon.svg') }}" /></a>
                    @endif
                    @if (!empty($ad->user->tiktok))
                        <a href="{{ $ad->user->tiktok }}" target="_blank"><img src="{{ asset('assets/img/tiktok-icon.svg') }}" /></a>
                    @endif
                </div>
            </div>
        @else
            <div class="agent-section">
                <div class="dflex">
                    <div class="left-item">
                        @php
                            $userType = (@$ad->user->is_landlord()) ? 'Owner' : 'Agent';
                            $listingTypeText = (@$ad->user->is_landlord()) ? $ad->rent_or_sale_by_text : 'Listing Agent';
                        @endphp
                        <p>{{ $listingTypeText }}</p>
                        @if(@$ad->user->is_landlord())
                            <a href="{{ route('owner_ad', $ad->user->id) }}" target="_blank"><h4>{{ ucwords(@$ad->user->full_name) }}</h4></a>
                        @else
                            <h4>{{ ucwords(@$ad->user->full_name) }}</h4>
                        @endif
                        <p style="font-size: 11px">{{ ucwords(@$ad->user->company) }}</p>
                        <p>{{ formatPhoneNumber($ad->user->mobile) }}</p>

                        <a href="#replyByEmail" data-toggle="modal" class="btn btn-small btn-primary-bordered">Contact {{ $userType }}</a>
                        <!-- @if(@$ad->user->is_landlord())
                        <br><a href="{{ route('owner_ad', $ad->user->id) }}" target="_blank" class="btn btn-small btn-primary-bordered">Website</a>
                        @else
                        @endif -->
                    </div>
                </div>
            </div>
        @endif
    </div>

@if (@$fullInfo)
    <p class="more-additional-details mt-5">1-800RealEstate.com (the "Website") functions solely as an advertising platform, providing a venue for third-party advertisers to post listings for real estate, related services, and other authorized categories. The Website does not engage in real estate transactions, nor does it own, rent, or sell any properties advertised herein.  While 1-800RealEstate.com endeavors to monitor content, it exercises no control over, and makes no representations or warranties regarding, the accuracy, legality, quality, authenticity, completeness, or truthfulness of information contained in user-generated advertisements. Users acknowledge and accept the risk of encountering deceptive or inaccurate information, and agree that 1-800RealEstate.com shall not be held liable for any such content.  Users are strongly advised to exercise caution, common sense, and sound judgment when utilizing the Website and engaging with other users. The Website and its content involve inherent risks, and users are solely responsible for evaluating all information within advertisements and for conducting due diligence in their interactions. 1-800RealEstate.com disclaims all liability for any fraudulent or illegal activity arising from or connected with the use of the Website.  All information contained within advertisements on 1-800RealEstate.com is provided "as is" and without any warranties of any kind, whether express, implied, or statutory. 1-800RealEstate.com specifically disclaims all warranties, including but not limited to, warranties of merchantability, fitness for a particular purpose, and non-infringement.</p>
@endif
</div>
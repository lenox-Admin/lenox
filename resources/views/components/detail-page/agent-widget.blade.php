
    <div class="user-details bottom-user-details">
        <div class="img-container">
            <div class="owner-image">
                <img src="{{ $ad->user->get_photo() }}"
                    alt="user image">
            </div>
            <div class="owner-company">
                @if (!empty($ad->user->agent_logo))
                    <img src="{{ asset('uploads/avatar/' . $ad->user->agent_logo) }}" alt="logo">
                @else
                    <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                @endif
            </div>
        </div>
        <div class="agent-section w-100">
            <div class="dflex">
                <div class="left-item">
                    @php
                        $userType = (@$ad->user->is_landlord()) ? 'Owner' : 'Agent';
                    @endphp
                    <h4>{{ ucwords(@$ad->user->name) }}</h4>
                    <p>{{ $ad->rent_or_sale_by_text }}</p>
                    <p>{{ ucwords(@$ad->user->company) }}</p>
                    <p>{{ formatPhoneNumber($ad->user->mobile) }}</p>
                </div>
                <div class="right-item">
                    <a href="#" class="btn btn-small btn-primary-bordered">VIEW PROFILE</a>
                    <a href="#replyByEmail" data-toggle="modal" class="btn btn-small btn-primary-bordered">Contact {{ $userType }}</a>
                </div>
            </div>
            <div class="social-media">
                <a href="#"><img src="{{ asset('assets/img/fb.svg') }}" /></a>
                <a href="#"><img src="{{ asset('assets/img/instagram.svg') }}" /></a>
                <a href="#"><img src="{{ asset('assets/img/linkedin.svg') }}" /></a>
                <a href="#"><img src="{{ asset('assets/img/fb.svg') }}" /></a>
                <a href="#"><img src="{{ asset('assets/img/instagram.svg') }}" /></a>
                <a href="#"><img src="{{ asset('assets/img/linkedin.svg') }}" /></a>
            </div>
        </div>
        
    </div>
    <p class="more-additional-details">1-800RealEstate.com (the "Website") functions solely as an advertising platform, providing a venue for third-party advertisers to post listings for real estate, related services, and other authorized categories. The Website does not engage in real estate transactions, nor does it own, rent, or sell any properties advertised herein.  While 1-800RealEstate.com endeavors to monitor content, it exercises no control over, and makes no representations or warranties regarding, the accuracy, legality, quality, authenticity, completeness, or truthfulness of information contained in user-generated advertisements. Users acknowledge and accept the risk of encountering deceptive or inaccurate information, and agree that 1-800RealEstate.com shall not be held liable for any such content.  Users are strongly advised to exercise caution, common sense, and sound judgment when utilizing the Website and engaging with other users. The Website and its content involve inherent risks, and users are solely responsible for evaluating all information within advertisements and for conducting due diligence in their interactions. 1-800RealEstate.com disclaims all liability for any fraudulent or illegal activity arising from or connected with the use of the Website.  All information contained within advertisements on 1-800RealEstate.com is provided "as is" and without any warranties of any kind, whether express, implied, or statutory. 1-800RealEstate.com specifically disclaims all warranties, including but not limited to, warranties of merchantability, fitness for a particular purpose, and non-infringement.</p>
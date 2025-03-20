@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection

@section('main')
    <main class="innerpage innerpage-content">
        <div class="innerpages-top-banner">
            <div class="container">
                <div class="row">
                    <div class="col-md-5 col-sm-12 col-xs-12 left">
                        <h1>Everything <span class="blue-text">a Tenant</span> Needs to Know</h1>
                        <p>Putting together a well thought out plan you will give you a much better chance of getting a
                            great place to live.</p>
                    </div>
                    <div class="col-md-7 col-sm-12 col-xs-12 right">
                        <img src="{{ asset('assets/img/tenant-information-banner.jpg') }}" alt="" class="w-100" />
                    </div>
                </div>
            </div>
        </div>

        <section class="sell-buy-prop-section4 landlord-section8">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <h2>When looking for an apartment there are many things to consider.</h2>
                        <p>The following are some of the most important things to think about before you start your search:
                        </p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-12 col-xs-12 img-text-box">
                        <img src="{{ asset('assets/img/icon-paint.svg') }}" alt="Icon">
                        <h3>Location</h3>
                        <p>The location that you want. Real Estate is all about the three L's: location, location, and
                            location.</p>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12 img-text-box">
                        <img src="{{ asset('assets/img/icon-blinds.svg') }}" alt="Icon">
                        <h3>Money</h3>
                        <p>The amount of money that you can afford. This includes rent as well as utilities, but also
                            consider deposits that are going to be required.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-12 col-xs-12 img-text-box">
                        <img src="{{ asset('assets/img/icon-lighting.svg') }}" alt="Icon">
                        <h3>Your Needs</h3>
                        <p>The number of bedrooms and bathrooms that you want for your own needs.
                        </p>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12 img-text-box">
                        <img src="{{ asset('assets/img/icon-bathroom.svg') }}" alt="Icon">
                        <h3>Type</h3>
                        <p>The type of rental that you would like. i.e. complex, single family house, duplex, etc.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-12 col-xs-12 img-text-box">
                        <img src="{{ asset('assets/img/icon-kitchen.svg') }}" alt="Icon">
                        <h3>Lease</h3>
                        <p>What type of lease you are looking for. Look for leases specific to your time periods.</p>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12 img-text-box">
                        <img src="{{ asset('assets/img/icon-heating-systems.svg') }}" alt="Icon">
                        <h3>Convenience</h3>
                        <p>Access to public transportation, stores, medical facilities, or anything else that may be of
                            importance during your stay.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-12 col-xs-12 img-text-box">
                        <img src="{{ asset('assets/img/icon-window.svg') }}" alt="Icon">
                        <h3>Condition</h3>
                        <p>The condition of the unit that you are going to rent.</p>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12 img-text-box">
                        <img src="{{ asset('assets/img/icon-window.svg') }}" alt="Icon">
                        <h3>Safety</h3>
                        <p>The safety and appearance of the neighborhood around.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-12 col-xs-12 img-text-box">
                        <img src="{{ asset('assets/img/icon-window.svg') }}" alt="Icon">
                        <h3>Others</h3>
                        <p>Any other special requirements that you or family members may have, such as handicap access.</p>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">

                    </div>
                </div>
            </div>
        </section>

        <section class="tenant-information-section3 pt-150">
            <div class="container">
                <div class="row m-b-100">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <h2 class="text-center">Helpful tips to secure exactly<br> what you are looking for</h2>
                    </div>
                </div>
                <div class="row m-b-100">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="info-container">
                            <div class="info-index">01</div>
                            <h2>Approach your rental search like you would a job search</h2>
                            <p>Be organized, serious, professional, to help ensure that you stand out as the most qualified
                                person for the unit that you want. It will help to prepare a renters resume to really stand
                                out, and be taken more seriously</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="info-container">
                            <div class="info-index">02</div>
                            <h2>Know exactly what you want!</h2>
                            <p>Be prepared to make a decision when you see what you want and to leave a deposit and/or
                                credit check fee.</p>
                        </div>
                    </div>
                </div>
                <div class="row m-b-100">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="info-container">
                            <div class="info-index">03</div>
                            <h2>Be more prepared then the other prospective tenants</h2>
                            <p>Check the latest listings first thing every day, and call perspective places early.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="info-container">
                            <div class="info-index">04</div>
                            <h2>When you call make sure that you speak clearly and slowly</h2>
                            <p>Make sure that if you leave a message that you repeat your name and number. Make yourself
                                stand out to help assure yourself a return phone call, and an appointment. If you have a
                                great job and excellent credit don't be afraid to share that on your message. Be available
                                to accept or return calls, or let them know when you will be available, and that you would
                                like to set up an appointment to view the property. When possible, give them your cell phone
                                number and have it on you while looking at other places.</p>
                        </div>
                    </div>
                </div>
                <div class="row m-b-100">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="info-container">
                            <div class="info-index">05</div>
                            <h2>Make sure that your credit is kept in good standing</h2>
                            <p>Before you start your search you may want to get a copy of your credit report and correct any
                                errors. Make sure that what you say on your application is consistent with what landlords
                                will see on your credit report.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="info-container">
                            <div class="info-index">06</div>
                            <h2>Be prepared with all of the information that you will need for your application</h2>
                            <p>These include information such as prior addresses, landlord references and credit
                                information. An incomplete application will only hurt your chances of securing a great
                                space. Also be prepared to show pay stubs, a copy of your drivers license or even a bank
                                statement.</p>
                        </div>
                    </div>
                </div>
                <div class="row m-b-100">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="info-container">
                            <div class="info-index">07</div>
                            <h2>Remember your references</h2>
                            <p>Always contact your references before you use them and let them know that you will be using
                                them as a reference.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="info-container">
                            <div class="info-index">08</div>
                            <h2>Be the best you can be</h2>
                            <p>Always try and make as good an impression as you can. Show that you will be a good keeper of
                                the landlord's property.</p>
                        </div>
                    </div>
                </div>
                <div class="row m-b-100">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="info-container">
                            <div class="info-index">09</div>
                            <h2>Prepare for it like you would prepare for any job</h2>
                            <p>If you can prepare a renters resume do so. It will make you stand out above other applicants
                                for that really great place.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="info-container">
                            <div class="info-index">10</div>
                            <h2>Make a few appointments in a particular area that you are interested in.</h2>
                            <p>You can map them out from our system and keep in mind the following questions when you
                                finally get out there.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="p-y-150 blue-bg tenant-information-section4">
            <div class="container">
                <div class="row first m-b-100">
                    <div class="col-md-12 col-sm-12">
                        <h2>How to interview your prospective landlord</h2>
                        <p><b>When you start looking at places you will have a chance to ask questions to the landlord
                                directly
                                or a leasing agent.</b> The following is a list of recommended questions for the prepared
                            tenant.
                        </p>
                    </div>
                </div>
                <div class="row m-b-100">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/tenant-information1.png') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <span class="number">One</span>
                        <h3>Lease and Money</h3>
                        <ul class="custom-listing1">
                            <li>What is the monthly rent?</li>
                            <li>What is the total amount that I will need to move in?</li>
                            <li>What is the deposit that I will have to leave to secure the place and is it refundable?</li>
                            <li>Can I sublet the place?</li>
                            <li>Can I have roommates or additional roommates?</li>
                            <li>Do you have a penalty for late rent and if so what is it?</li>
                            <li>If I need to move is there a penalty if I break my lease?</li>
                            <li>When is the rent due?</li>
                            <li>If I decide to stay what are the terms for renewing the lease?</li>
                            <li>Do you offer 1 year/ month to month leases?</li>
                        </ul>
                    </div>
                </div>
                <div class="row m-b-100">
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Two</span>
                        <h3>Unit availability</h3>
                        <ul class="custom-listing1">
                            <li>When is the apartment available?</li>
                            <li>When can I move in?</li>
                            <li>Is the unit currently occupied?</li>
                        </ul>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/tenant-information2.png') }}" class="w-100" alt="Image">
                    </div>
                </div>
                <div class="row m-b-100">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/tenant-information3.png') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Three</span>
                        <h3>Pets, Utilities, and Amenities</h3>
                        <ul class="custom-listing1">
                            <li>Do you allow pets?</li>
                            <li>Do your charge a pet deposit and if so is it refundable?</li>
                            <li>Are there limitations on my pet?</li>
                            <li>Are any utilities included?</li>
                            <li>Which of the utilities am I responsible for?</li>
                            <li>Am I going to be responsible for any maintenance?</li>
                            <li>Is there parking and is it included in the rent?</li>
                            <li>How many spaces will I get and are they assigned?</li>
                            <li>Is there anywhere for guests to park?</li>
                            <li>Is there laundry on the premises?</li>
                            <li>How is trash removal handled?</li>
                            <li>Are there any community rules regarding overnight guests, parties, or quiet hours?</li>
                        </ul>
                    </div>
                </div>
                <div class="row m-b-100">
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Four</span>
                        <h3>Additional questions you may want to ask</h3>
                        <ul class="custom-listing1">
                            <li>What modifications am I allowed to make to the apartment? (Painting, installing shelves,
                                hanging pictures, ect.)?</li>
                            <li>24 hour number for maintenance emergencies? How fast can I expect for someone to respond to
                                a maintenance problem?</li>
                            <li>What is the current tenant mix and can I speak with them?</li>
                        </ul>
                    </div>
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/tenant-information4.png') }}" class="w-100" alt="Image">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5 col-sm-12">
                        <img src="{{ asset('assets/img/tenant-information5.png') }}" class="w-100" alt="Image">
                    </div>
                    <div class="col-md-7 col-sm-12">
                        <span class="number">Five</span>
                        <h3>The following is a profile of someone that is a successful apartment hunter:</h3>
                        <ul class="custom-listing1">
                            <li>Has a realistic budget and expectations</li>
                            <li>Is gainfully employed or has a guarantor</li>
                            <li>Is dedicated to managing a serious apartment search which will take perseverance</li>
                            <li>Knows what they are looking for and what they don't want, so they don't waste their own time
                                or the time of others</li>
                            <li>Knows the neighborhood that they want to live in</li>
                            <li>Knows the terms of the lease that they need</li>
                            <li>Knows what they want in terms of bedrooms, closets, bathrooms, size of kitchen.</li>
                            <li>Know what they want in terms of flooring, heating type, oil/gas, appliances, fireplace, air
                                conditioning, washer/dryer, dishwasher, storage, deck, security system</li>
                            <li>Knows the proximity to public transport, schools, shopping, work/school, park and recreation
                                facilities</li>
                            <li>Has a copy of their credit report in hand ready to give it to a landlord if they see a place
                                they like.</li>
                            <li>Is prepared to give previous landlord references, references, or anything else that will
                                make them look great</li>
                            <li>Is dressed to impress (you don't need to wear a three piece suit, but try not to look like
                                an absolute slob either)</li>
                            <li>Is prepared to give either a check or cash for an initial deposit if they like a place</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="p-y-150 landlord-section10 tenant-information-section5">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <h2 class="w-50 text-center">Making sure that your place is up to snuff</h2>
                    </div>
                </div>
                <div class="row m-b-100">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <img src="{{ asset('assets/img/tenant-information6.png') }}" alt="Image" class="w-100">
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <p><b>Before you move in, be sure to do a walk-through of the apartment with your landlord or
                                property manager.</b> This is your chance to make sure everything is in good shape. We also
                            recommend using the Move-In Inspection Checklist that's included in your tenant information.
                            This will help you document the condition of the apartment.</p>
                        <p>You should make sure that before you take possession that both you and your landlord sign it so
                            that when you move out there won't be any discrepancies with regard to your security deposit or
                            any other issues.</p>
                    </div>
                </div>
                <div class="row m-b-100">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <p><b>When you perform your walk through, make sure that you look for the following problems.</b>
                        </p>
                        <p>You should make sure that before you take possession that both you and your landlord sign it so
                            that when you move out there won't be any discrepancies with regard to your security deposit or
                            any other issues.</p>
                        <ul class="custom-listing1">
                            <li>Make sure that the place is clean and free of debris</li>
                            <li>Signs of insects, vermin, or rodents</li>
                            <li>Signs of leaking or water damage in the floor, walls, or ceilings</li>
                            <li>Leaks in the bathroom or kitchen fixtures</li>
                            <li>Cracks or excessive holes in the walls, floors, or ceilings</li>
                            <li>Lack of hot water</li>
                            <li>Inadequate lighting or insufficient electrical outlets</li>
                            <li>Signs of rust in the water from the taps</li>
                            <li>Inadequate heating</li>
                            <li>Defects in the fixtures</li>
                            <li>Make sure that there aren't offensive odors and that there is adequate ventilation</li>
                            <li>Damaged flooring</li>
                            <li>Make sure that there are adequate trash and garbage receptacles</li>
                            <li>Make sure that there is not chipping paint (especially in older buildings). In the tenant
                                information there is a link to information on how to protect your family from lead. You can
                                also get additional information by calling 1-800-424-LEAD</li>
                            <li>Make sure that there isn't crumbling asbestos in the apartment. Asbestos particles can cause
                                serious problems if inhaled and are often used to insulate pipes, as siding, or flooring
                                tiles. Make sure that if it is used that it is in good condition.</li>
                        </ul>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <img src="{{ asset('assets/img/tenant-information7.png') }}" alt="Image" class="w-100">
                    </div>
                </div>
                <div class="row m-b-100">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <img src="{{ asset('assets/img/tenant-information8.png') }}" alt="Image" class="w-100">
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <p><b>The quality of rental units varies from unit to unit. Make sure that you look at everything when considering if the place is what you are looking for, including a reasonable rent.</b></p>
                        <p>Make sure that you look at the common areas, such as the hallways, laundry area, and yard. Is it clean? How does the exterior of the building look? If there is a yard, make sure that you find out who is responsible for taking care of it. If it will be you, make sure to ask if the landlord will supply the necessary equipment, such as a lawn mower, and a hose.</p>
                    </div>
                </div>
                <div class="row m-b-100">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <p><b>During this initial walk through, you will have the best opportunity to see how your potential landlord will react to your concerns</b></p>
                        <p>It is also important because it will show the landlord how you react to potential problems that may arise. How you get along on this walk through will be very important to help both of you decide whether or not you will become a tenant.</p>
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <img src="{{ asset('assets/img/tenant-information9.png') }}" alt="Image" class="w-100">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <img src="{{ asset('assets/img/tenant-information10.png') }}" alt="Image" class="w-100">
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <p><b>If you do find problems like the ones listed above, discuss them with the landlord. You can check which problems are required by law to be fixed by going to the tenant section and looking at the landlord tenant handbook</b></p>
                        <p>Make sure that you find out when the landlord intends to make the repairs that you discuss. If you do decide to rent the unit it is a good idea to get these promises in writing, including a date that these repairs will be fixed. It is also a good idea to take photographs or a video of the problems to accompany the signed move in inspection report.</p>
                        <p><b>Your signed, written description as well as the photos or video will document that the problems were there when you moved in, and can help avoid disagreement later about your responsibility for the problems.</b></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="p-y-150 light-blue-bg landlord-section7 tenant-information-section6">
            <div class="container">
                <div class="row m-b-100">
                    <div class="col-md-12 col-sm-12">
                        <h2>The Application Process</h2>
                        <p>Before renting to you, most landlords will ask you to fill out a written rental application. This is not a lease and is similar to a job or credit application. The landlord will use this application to help them decide whether or not to rent to you or not.</p>
                        <p>The landlord may also charge you a fee to cover the costs of them obtaining information about you such as checking your references or a credit report. Make sure that you ask whether or not the fee is refundable, or if the fee will be applied to your rent if you are accepted for the apartment.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <img class="question-circle" src="{{ asset('assets/img/question-circle.svg') }}" alt="Icon">
                        <p><b>If they do charge you an application screening fee, ask the landlord the following questions about it.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 col-sm-12">
                        <img src="{{ asset('assets/img/tenant-information11.png') }}" alt="Image" class="w-100">
                    </div>
                    <div class="col-md-9 col-sm-12 five-boxes">
                        <div class="row">
                            <div class="col-md-4 col-sm-12">
                                <h3>Refunds</h3>
                                <p>Is the fee refundable if you are not accepted for the unit</p>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <h3>Time</h3>
                                <p>How long will it take the landlord to get a copy of your credit report?</p>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <h3>How long will it take</h3>
                                <p>What are the criteria that the landlord uses to screen perspective tenants?</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 col-sm-12">
                                <h3>How long will it take</h3>
                                <p>For the landlord to review the credit report and decide whether or not to?</p>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <h3>Have your credit report?</h3>
                                <p>Will the landlord accept it and either reduce the fee or not charge it at all?</p>
                            </div>
                        </div>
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
@endsection

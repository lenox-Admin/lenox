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
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <img class="question-circle" src="{{ asset('assets/img/question-circle.svg') }}" alt="Icon">
                        <p class="mb-3"><b>When you are unsatisfied ...</b></p>
                        <p>If you don't like the landlord's application screening fee or the process you may want to look for another unit. If you do decide to pay the fee, make sure that any agreement regarding a refund be in writing.</p>
                        <img src="{{ asset('assets/img/tenant-information12.png') }}" alt="Image" class="w-100">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-12 five-boxes">
                        <h3>The rental application usually asks for the following information:</h3>
                        <p>The names, addresses, and phone numbers of your current and past employers</p>
                        <p>The names, addresses, and phone numbers of your current and past landlords</p>
                        <p>The names, addresses, and phone numbers of people whom you want to use as references</p>
                    </div>
                    <div class="col-md-6 col-sm-12 five-boxes">
                        <h3 class="mb-60">Your current address</h3>
                        <h3 class="mb-60">How much money you currently make</h3>
                        <h3 class="mb-60">Your social security number</h3>
                        <h3 class="mb-60">Your bank account numbers</h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <img class="question-circle" src="{{ asset('assets/img/question-circle.svg') }}" alt="Icon">
                        <p class="mb-3"><b>Credit-Related Information</b></p>
                        <p>The application will usually also contain an authorization for the landlord to obtain a copy of your credit report which will show them how you have handled your financial obligations in the past. Credit reporting agencies keep records of people's credit histories, called "credit reports." Credit reports state whether or not you have been reported being late in paying bills.</p>
                        </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <img class="question-circle" src="{{ asset('assets/img/question-circle.svg') }}" alt="Icon">
                        <p class="mb-3"><b>What the Landlord may ask</b></p>
                        <p>The application will usually also contain an authorization for the landlord to obtain a copy of your credit report which will show them how you have handled your financial obligations in the past. Credit reporting agencies keep records of people's credit histories, called "credit reports." Credit reports state whether or not you have been reported being late in paying bills.</p>
                        <p>It is illegal for them to ask questions about your race, color, national origin ancestry, religion, or sexual orientation. It is also illegal for them to ask whether or not you are married, or if you have a disability.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <img class="question-circle" src="{{ asset('assets/img/question-circle.svg') }}" alt="Icon">
                        <p class="mb-3"><b>What Landlords like</b></p>
                        <p>Landlords prefer to rent to people who have a history of paying their rent and other bills on time. They may also use tenant screening services to see whether or not you have been someone that pays their bills on time. These services collect and sell information on tenants, such as whether they pay their rent on time and whether they have been the subject of an eviction lawsuit.</p>
                        <p>A landlord usually doesn't have to give you a reason for refusing to rent to you. However, if the decision is based partially or entirely on negative information on your credit report, you should request to see that report. If there is erroneous information on your report you should contact those agencies and see if you can get it removed as it may also cause other landlords to refuse to rent to you.</p>
                        <p>Also, if you know what your credit report says, you may be able to explain any problems when you fill out the rental application. For example, if you know that you paid a bill and the credit report says that you didn't you can provide a copy of the canceled check to show that you did pay it.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <img class="question-circle" src="{{ asset('assets/img/question-circle.svg') }}" alt="Icon">
                        <p class="mb-3"><b>Securing your apartment with a deposit</b></p>
                        <p>Sometimes the tenant and the landlord will agree that the tenant will rent the unit, but the tenant cannot move in immediately. In this situation, the landlord may ask the tenant for a deposit to hold the place. This is a deposit to hold the rental unit for a stated period of time until the tenant pays the first month's rent and any security deposit. During this period, the landlord agrees not to rent the unit to anyone else. If the tenant changes his or her mind about moving in, the landlord may keep all, or at least some of the deposit.</p>
                        <div class="landlord-section-highlight">
                            <h4>Ask the following questions before you give a deposit to hold an apartment:</h4>
                            <p>Will the deposit be applied to the first month's rent? If so, ask the landlord for a deposit receipt stating this. Applying the deposit to the fires month's rent is a common practice.</p>
                            <p>Is any part of the holding deposit refundable if you change your mind about renting? As a general rule, if you change your mind, the landlord can keep some- and perhaps all- of your holding deposit.</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <img class="question-circle" src="{{ asset('assets/img/question-circle.svg') }}" alt="Icon">
                        <p class="mb-3"><b>About deposits</b></p>
                        <p>What a holding deposit does is guarantee that the landlord will not rent the unit to another person for a stated period of time. The deposit doesn't give the tenant the right to move in to the unit. The tenant must first sign their lease and pay the agreed upon rent, and all other required deposits within the holding period. If the tenant doesn't come up with the money within the agreed upon time, it gives the landlord the right to rent the unit to another person and keep all or part of the deposit.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <img class="question-circle" src="{{ asset('assets/img/question-circle.svg') }}" alt="Icon">
                        <p class="mb-3"><b>Issues with deposits</b></p>
                        <p>Conversely, if the landlord rents to someone else during the period for which you've paid a deposit, you have rights. If you are still willing and able to move in the landlord should, at a minimum, return the entire holding deposit to you. You may also want to talk with an attorney, legal aid organization, or housing authority about whether or not the landlord may also be responsible for other costs that you may incur because of the loss of the rental unit.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="p-y-150 landlord-section7 Signing-lease-section">
            <div class="container">
                <div class="row m-b-100">
                    <div class="col-md-12 col-sm-12">
                        <h2>Signing the lease</h2>
                        <p class="mb-0">Before you move in most landlords will require you to sign a lease. The lease is a document that states the terms of your tenancy as well as the length of time that you will occupy the unit. The most important part of signing the lease is to read it thoroughly.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <h3>The most important things to look for in a lease</h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="question-container">
                            <div class="question-block">
                                <h4>QUESTION 1</h4>
                                <p>Is the lease is month to month or for a specified period of time?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 2</h4>
                                <p>Is the lease is month to month or for a specified period of time?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 3</h4>
                                <p>Are the utilities included and if so which ones are?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 4</h4>
                                <p>Are pets allowed and if so how many and what types are allowed?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 5</h4>
                                <p>Can i sublet the apartment if I move?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 6</h4>
                                <p>How many people can occupy the property at the same time?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 7</h4>
                                <p>Can I paint or alter the apartment in any way?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 8</h4>
                                <p>Who is responsible for maintenance and rubbish removal?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 9</h4>
                                <p>Is there an early termination fee if you have to break the lease?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 10</h4>
                                <p>What are the landlord rights to enter your place?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 11</h4>
                                <p>Is there additional storage with the place?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 12</h4>
                                <p>Are there rules about moving in or out from the place?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 13</h4>
                                <p>How many parking spaces come with the apartment and are they assigned to each unit?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 14</h4>
                                <p>Are there specific rules for this apartment such as noise rules, or any other rule which is specific to this place?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 15</h4>
                                <p>Are there late fees with regard to the rent payments if they are not paid on time, and if so what are the resulting fees?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 16</h4>
                                <p>If you want to extend your tenancy, is there a specific time frame that you must notify the landlord beforehand?</p>
                            </div>
                            <div class="question-block">
                                <h4>QUESTION 17</h4>
                                <p>If you are not going to renew your lease, what kind of time frame must the landlord give you to show the place when you are there?</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="p-y-150 blue-bg reminder-section landlord-section7">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="reminder-counter">REMINDER ONE:</div>
                        <h2>The bottom line with regards to the lease is to make sure that you read every part of the document before you sign it.</h2>
                        <p>The lease is a contract between you and the landlord and not only protects their rights but yours as well. You need to understand that when you sign the contract that both you and the landlord agree to abide by what is on the lease, so you need to make sure that what you have agreed upon is in writing on that document.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="reminder-counter">REMINDER TWO:</div>
                        <h2>Also understand that if you are signing the lease with roommates that you are not signing a fractional piece of the lease.</h2>
                        <p>Every name that is on the document is fully responsible for all of the terms of the lease. If one of your roommates moves, your rent will not go down unless the landlord agrees to lower the rent, at which time you should have a new lease drawn up. If one of your roommates moves and you get another roommate, make sure that you get that roommate to sign a new lease with the landlord to alleviate confusion if there is a problem.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <div class="reminder-counter">REMINDER THREE:</div>
                        <h2>Make sure that you get a copy of the lease when signed</h2>
                        <p>And when you get that lease that it has been signed by either the landlord or a licensed agent of the landlord. The lease must be signed by both the tenants as well as the landlord before it is fully executed. Keep that lease in a safe place with your important documents in case you ever need to reference</p>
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

@extends('layout-new.main')
@section('page-css')
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="{{ asset('assets/css/inner-pages.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/search-results.css') }}">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
@endsection 

@section('main')
    <main class="innerpage innerpage-content">
        <div class="landing-banner">
            <div class="container text-center">
                    <h1>Real Estate Agents in <span class="blue-text font-gendy">Rhode Island</span></h1>
            </div>
        </div>
        <section class="landing-section3 do-homework">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 col-sm-12 col-xs-12 text-center"> 
                        <h2>DO YOUR HOMEWORK</h2> 
                    </div>
                    <div class="col-md-8 col-sm-12 col-xs-12 ">  
                        <p>Not all real estate agents are the same.  The biggest mistake people make when selecting a real estate agent is not picking a good one.  You want someone you can trust and who has experience with both the neighborhoods and specific type of transaction you are looking to engage in.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="agent-list-container">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 col-sm-12">
                        <div class="agent-list">
                            <div class="agent-name">Omar  Valerio</div>
                            <div class="img-container">
                            <a href="" class="modern-save-indicator">
                                                                                    <img src="http://localhost:8000/assets/img/heart-outline-red.svg" alt="heart icon">
</a>
                                <div class="owner-image">
                                    <img src="{{ asset('assets/images/profile-avatar.svg') }}"
                                        alt="user image">
                                        
                                </div>
                                <div class="owner-company">
                                    <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                                </div>
                            </div>
                            <div class="agent-info">
                                <h3>C21 PROVIDENCE</h3>
                                <p class="experience">15 Years Experience</p>
                                <p class="contact">781-974-4117</p>
                                <a href="#" class="btn btn-small btn-primary-bordered">VIEW PROFILE</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <div class="agent-list">
                            <div class="agent-name">Omar  Valerio</div>
                            <div class="img-container">
                            <a href="" class="modern-save-indicator">
                                                                                    <img src="http://localhost:8000/assets/img/heart-outline-red.svg" alt="heart icon">
</a>
                                <div class="owner-image">
                                    <img src="{{ asset('assets/images/profile-avatar.svg') }}"
                                        alt="user image">
                                        
                                </div>
                                <div class="owner-company">
                                    <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                                </div>
                            </div>
                            <div class="agent-info">
                                <h3>C21 PROVIDENCE</h3>
                                <p class="experience">15 Years Experience</p>
                                <p class="contact">781-974-4117</p>
                                <a href="#" class="btn btn-small btn-primary-bordered">VIEW PROFILE</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <div class="agent-list">
                            <div class="agent-name">Omar  Valerio</div>
                            <div class="img-container">
                            <a href="" class="modern-save-indicator">
                                                                                    <img src="http://localhost:8000/assets/img/heart-outline-red.svg" alt="heart icon">
</a>
                                <div class="owner-image">
                                    <img src="{{ asset('assets/images/profile-avatar.svg') }}"
                                        alt="user image">
                                        
                                </div>
                                <div class="owner-company">
                                    <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                                </div>
                            </div>
                            <div class="agent-info">
                                <h3>C21 PROVIDENCE</h3>
                                <p class="experience">15 Years Experience</p>
                                <p class="contact">781-974-4117</p>
                                <a href="#" class="btn btn-small btn-primary-bordered">VIEW PROFILE</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <div class="agent-list">
                            <div class="agent-name">Omar  Valerio</div>
                            <div class="img-container">
                            <a href="" class="modern-save-indicator">
                                                                                    <img src="http://localhost:8000/assets/img/heart-outline-red.svg" alt="heart icon">
</a>
                                <div class="owner-image">
                                    <img src="{{ asset('assets/images/profile-avatar.svg') }}"
                                        alt="user image">
                                        
                                </div>
                                <div class="owner-company">
                                    <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                                </div>
                            </div>
                            <div class="agent-info">
                                <h3>C21 PROVIDENCE</h3>
                                <p class="experience">15 Years Experience</p>
                                <p class="contact">781-974-4117</p>
                                <a href="#" class="btn btn-small btn-primary-bordered">VIEW PROFILE</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <div class="agent-list">
                            <div class="agent-name">Omar  Valerio</div>
                            <div class="img-container">
                            <a href="" class="modern-save-indicator">
                                                                                    <img src="http://localhost:8000/assets/img/heart-outline-red.svg" alt="heart icon">
</a>
                                <div class="owner-image">
                                    <img src="{{ asset('assets/images/profile-avatar.svg') }}"
                                        alt="user image">
                                        
                                </div>
                                <div class="owner-company">
                                    <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                                </div>
                            </div>
                            <div class="agent-info">
                                <h3>C21 PROVIDENCE</h3>
                                <p class="experience">15 Years Experience</p>
                                <p class="contact">781-974-4117</p>
                                <a href="#" class="btn btn-small btn-primary-bordered">VIEW PROFILE</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <div class="agent-list">
                            <div class="agent-name">Omar  Valerio</div>
                            <div class="img-container">
                            <a href="" class="modern-save-indicator">
                                                                                    <img src="http://localhost:8000/assets/img/heart-outline-red.svg" alt="heart icon">
</a>
                                <div class="owner-image">
                                    <img src="{{ asset('assets/images/profile-avatar.svg') }}"
                                        alt="user image">
                                        
                                </div>
                                <div class="owner-company">
                                    <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                                </div>
                            </div>
                            <div class="agent-info">
                                <h3>C21 PROVIDENCE</h3>
                                <p class="experience">15 Years Experience</p>
                                <p class="contact">781-974-4117</p>
                                <a href="#" class="btn btn-small btn-primary-bordered">VIEW PROFILE</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <div class="agent-list">
                            <div class="agent-name">Omar  Valerio</div>
                            <div class="img-container">
                            <a href="" class="modern-save-indicator">
                                                                                    <img src="http://localhost:8000/assets/img/heart-outline-red.svg" alt="heart icon">
</a>
                                <div class="owner-image">
                                    <img src="{{ asset('assets/images/profile-avatar.svg') }}"
                                        alt="user image">
                                        
                                </div>
                                <div class="owner-company">
                                    <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                                </div>
                            </div>
                            <div class="agent-info">
                                <h3>C21 PROVIDENCE</h3>
                                <p class="experience">15 Years Experience</p>
                                <p class="contact">781-974-4117</p>
                                <a href="#" class="btn btn-small btn-primary-bordered">VIEW PROFILE</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-12">
                        <div class="agent-list">
                            <div class="agent-name">Omar  Valerio</div>
                            <div class="img-container">
                            <a href="" class="modern-save-indicator">
                                                                                    <img src="http://localhost:8000/assets/img/heart-outline-red.svg" alt="heart icon">
</a>
                                <div class="owner-image">
                                    <img src="{{ asset('assets/images/profile-avatar.svg') }}"
                                        alt="user image">
                                        
                                </div>
                                <div class="owner-company">
                                    <img src="{{ asset('assets/img/lenox-round-logo.svg') }}" alt="logo">
                                </div>
                            </div>
                            <div class="agent-info">
                                <h3>C21 PROVIDENCE</h3>
                                <p class="experience">15 Years Experience</p>
                                <p class="contact">781-974-4117</p>
                                <a href="#" class="btn btn-small btn-primary-bordered">VIEW PROFILE</a>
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

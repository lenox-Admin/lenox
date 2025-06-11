<section class="landing-section7 sign-up-form">
    <div class="container">
        <div class="row">
            <div class="col-md-2 col-sm-12 col-xs-12 left"> 
                
            </div>
            <div class="col-md-8 col-sm-12 col-xs-12 center"> 
                <h2>We have an obsession with <span class="blue-text font-gendy">Real</span><span class="font-gendy">Estate</span> and invite you to <i>Join Us</i></h2> 
                <p>to help create what we believe is a better way to all things Real Estate</p>
                
                <form class="form-inline signup-form" method="get" action="{{ route('user.create') }}">
                    <div class="form-group">
                        <input type="email" class="form-control" name="email" value="{{ request('email') }}" placeholder="Email Address" required />
                        <input type="submit" class="submit-btn" value="Sign Up">
                    </div>
                </form>

                <p class="signup-text">Join thousands of <span class="red-text">Americans</span> taking control of their real estate future</p>
            </div>
            <div class="col-md-2 col-sm-12 col-xs-12 right">
                
            </div>
        </div>
    </div>
</section>

<div class="container text-center">
    <!-- Main Box -->
    <div class="success-custom-box">
        <div class="row">
            <img class="div-shadow" src="{{ asset('assets/images/green-check.png') }}" />
            <h4>
                Congratulations. <br> Your profile is complete</h4>
            <p>
                Display a message here that prompts <br>
                users to add all of their properties
            </p>
        </div>
        <div class="form-group btn-container">
            <div class="col-sm-4">
                <a href="{{ route('dashboard') }}" class="form-control later-btn">I'll do it later</a>
            </div>
            <div class="col-sm-8">
                <a href="{{ route('v1.property.create', 1) }}" class="form-control complete-btn">Add your first property</a>
            </div>
        </div>
    </div>
</div>
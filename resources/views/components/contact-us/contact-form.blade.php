{{-- {{ dd() }} --}}
<section class="contact-form-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="contact-form-container">
                    <h2>Enter your details</h2>
                    <form id="submitForm" role="form" type="POST" action="{{ route('contact_us') }}">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email<span>*</span></label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-group">
                            <label for="question">Briefly summarize your question<span>*</span></label>
                            <input type="text" class="form-control" name="question" id="question" placeholder="Enter a question here">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-group">
                            <label for="email">Message</label>
                            <textarea class="form-control" rows="3" name="message" placeholder="Writer message"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-group text-center">
                            <span id="captchaSpan">
                                <img src="{{ captcha_src('flat') }}" alt="captcha">
                            </span>
                            <a href="javascript:;" id="reload" class="refresh-captcha"><i class="fa fa-refresh"></i></a>
                            <input type="text" name="captcha" class="form-control mt-4" placeholder="Please Insert Captcha">
                                <div class="invalid-feedback"></div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-save btn-block">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

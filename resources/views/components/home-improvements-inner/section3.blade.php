<div class="highlighted-info p-y-150 light-blue-bg">
    <div class="container">
       {{-- {!! $section3Title !!} --}}
        <div class="row">
            <div class="col-md-4">
                <div class="info-container">
                    <div class="info-index">01</div>
                    @if(!empty($section3LeftText1))
                        <p class="font-large font-bold m-b-0 equal-height">{{ $section3LeftText1 }}</p>
                    @endif
                    <div class="devider"></div>
                    <p>{{ $section3LeftText2 }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-container">
                    <div class="info-index">02</div>
                    @if(!empty($section3MiddleText1))
                        <p class="font-large font-bold m-b-0 equal-height">{{ $section3MiddleText1 }}</p> 
                    @endif
                    <div class="devider"></div>
                    <p>{{ $section3MiddleText2 }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-container">
                    <div class="info-index">03</div>
                    @if(!empty($section3RightText1))
                        <p class="font-large font-bold m-b-0 equal-height">{{ $section3RightText1 }}</p> 
                    @endif
                    </p>
                    <div class="devider"></div>
                    <p>{{ $section3RightText2 }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
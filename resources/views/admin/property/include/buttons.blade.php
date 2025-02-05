<!-- Left Sidebar -->
@php
    $stepsArray =  array_keys(getAddPropertySteps(@$ad));
    $currentIndex = (in_array(request()->step, $stepsArray)) ? array_search(request()->step, $stepsArray) : 0;
@endphp
<div class="row">
    <div class="col-sm-12">
        <input type="hidden" name="currentStep" value="{{ request()->step }}">
        @if ($currentIndex > 0)                
            <div class="btn-container">
                <div class="form-group">
                    <button class="form-control next-btn" id="back-btn" data-redirect-url="{{ route('new-dashboard.property.create', ['step' => $stepsArray[$currentIndex-1], 'ad' => @$ad->id]) }}"><i class="fa fa-chevron-left" aria-hidden="true"></i> Back</button>
                </div>
        @else
            <div class="btn-container justify-content-end">
        @endif
        @if (count($stepsArray) == $currentIndex+1)
            <div class="form-group">
                <button class="form-control next-btn" id="submit-btn" data-redirect-url="{{ route('new-dashboard.property.create', 'success') }}">Submit <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
            </div>
        @else
            <div class="form-group">
                <button class="form-control next-btn" id="submit-btn" data-redirect-url="{{ route('new-dashboard.property.create', ['step' => $stepsArray[$currentIndex+1], 'ad' => @$ad->id]) }}">Next <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
            </div>
        @endif
        </div>
    </div>
</div>
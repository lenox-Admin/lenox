<!-- Left Sidebar -->
@php
    $stepsArray =  array_keys(getAddPropertySteps(@$ad));
    $currentIndex = (in_array(request()->step, $stepsArray)) ? array_search(request()->step, $stepsArray) : 0;
    $backBtnUrl = ($currentIndex) ? route('new-dashboard.property.create', ['step' => $stepsArray[$currentIndex-1]]) : null;
    $nextBtnUrl = (count($stepsArray) > $currentIndex+1) ? route('new-dashboard.property.create', ['step' => $stepsArray[$currentIndex+1]]) : null;
    $submitBtn = route('new-dashboard.property.create', 'success');
    if(request()->routeIs('new-dashboard.property.edit')) {
        $backBtnUrl = ($currentIndex) ? route('new-dashboard.property.edit', ['step' => $stepsArray[$currentIndex-1], 'ad' => $ad->id]) : null;
        $nextBtnUrl = (count($stepsArray) > $currentIndex+1) ? route('new-dashboard.property.edit', ['step' => $stepsArray[$currentIndex+1], 'ad' => $ad->id]) : null;
        $submitBtn = route('new-dashboard.property.edit', ['step' => 'success', 'ad' => $ad->id]);
    }
@endphp
<div class="row">
    <div class="col-sm-12">
        <input type="hidden" name="currentStep" value="{{ request()->step }}">
        @if ($backBtnUrl)                
            <div class="btn-container">
                <div class="form-group">
                    <button class="form-control next-btn" id="back-btn" 
                        data-redirect-url="{{ $backBtnUrl }}">
                        <i class="fa fa-chevron-left" aria-hidden="true"></i> Back</button>
                </div>
        @else
            <div class="btn-container justify-content-end">
        @endif
        @if ($nextBtnUrl)
            <div class="form-group">
                <button class="form-control next-btn" id="submit-btn" 
                    data-redirect-url="{{ $nextBtnUrl }}">
                    Next <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
            </div>
        @else
            <div class="form-group">
                <button class="form-control next-btn" id="submit-btn" 
                    data-redirect-url="{{ $submitBtn }}">
                    Submit <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
            </div>    
        @endif
        </div>
    </div>
</div>
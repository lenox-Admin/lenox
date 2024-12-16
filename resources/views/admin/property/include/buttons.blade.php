<!-- Left Sidebar -->
@php
    $stepsArray = [
        'address',
        'property-type',
        'basic-info'
    ];
    switch (@$ad->type) {
        case 'multi-family':
            $newArray = [
                'property-details',
                'unit-details',
                'ameneties',
                'interior-details',
                'media' ,
                'additional-information',
                'success'
            ];
            break;
        case 'condo':
            $newArray = [
                'condo-details',
                'ameneties',
                'interior-details',
                'media' ,
                'additional-information',
                'success'
            ];
            break;
        
        default:
            $newArray = [
                'property-details',
                'ameneties' ,
                'interior-details',
                'media' ,
                'additional-information',
                'success'
            ];
            break;
    }
    $stepsArray = array_merge($stepsArray, $newArray);
    $currentIndex = (in_array(request()->step, $stepsArray)) ? array_search(request()->step, $stepsArray) : 0;
@endphp
<div class="row">
    <div class="col-sm-12">
        <input type="hidden" name="currentStep" value="{{ request()->step }}">
        @if ($currentIndex > 0)                
            <div class="btn-container">
                <div class="form-group">
                    <button class="form-control next-btn" id="back-btn" data-redirect-url="{{ route('v1.property.create', $stepsArray[$currentIndex-1]) }}"><i class="fa fa-chevron-left" aria-hidden="true"></i> Back</button>
                </div>
        @else
            <div class="btn-container justify-content-end">
        @endif
            <div class="form-group">
                <button class="form-control next-btn" id="submit-btn" data-redirect-url="{{ route('v1.property.create', $stepsArray[$currentIndex+1]) }}">Next <i class="fa fa-chevron-right" aria-hidden="true"></i></button>
            </div>
        </div>
    </div>
</div>
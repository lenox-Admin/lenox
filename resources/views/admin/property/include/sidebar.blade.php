<!-- Left Sidebar -->
@php
    $stepsArray = [
        'address'       => 'Address',
        'property-type' => 'Property Type',
        'basic-info'    => 'Basic info'
    ];
    switch (@$ad->type) {
        case 'multi-family':
            $stepsArray += [
                'property-details'       => 'Property Details',
                'unit-details'           => 'Unit Details',
                'ameneties'              => 'Ameneties',
                'interior-details'       => 'Interior details',
                'ameneties'              => 'Ameneties',
                'media'                  => 'Media',
                'additional-information' => 'Additional Information',
            ];
            break;
        case 'condo':
            $stepsArray += [
                'condo-details'          => 'Condo Details',
                'ameneties'              => 'Ameneties',
                'interior-details'       => 'Interior details',
                'ameneties'              => 'Ameneties',
                'media'                  => 'Media',
                'additional-information' => 'Additional Information',
            ];
            break;
        
        default:
            $stepsArray += [
                'property-details'       => 'Property Details',
                'ameneties'              => 'Ameneties',
                'interior-details'       => 'Interior details',
                'ameneties'              => 'Ameneties',
                'media'                  => 'Media',
                'additional-information' => 'Additional Information',
            ];
            break;
    }
    // dd($stepsArray);
@endphp
@php
//     $stepsArray = [
//         'Address',
//         'Property Type',
//         'Basic Info',
//         'Property Details',
//         'Ameneties',
//         'Interior details',
//         'Media',
//         'Additional Information'
// ];
// if(@$ad->type == "condo"){
//     $stepsArray[3] = 'Condo Details';
// }
@endphp
<div class="col-lg-2 col-md-12 col-xs-12 bg-light property-sidebar">
    <ul class="steps list-unstyled">
        @php
            $class = 'completed'
        @endphp
        @foreach ($stepsArray as $key => $step)
            @php 
                $index = $loop->iteration;
                $class = (request()->step == $key) ? 'active' : $class;
            @endphp
            <li class="step {{ $class }}">
                {{-- <a href="{{ route('v1.property.create', $index) }}" style="color: inherit"> --}}
                    <div class="step-content">
                        <span class="step-number">{{ $index }}</span>
                        <span class="step-label">{{ $step }}</span>
                    </div>
                    @php
                        if(request()->step == $key) {
                            $class = '';
                        }
                    @endphp
                {{-- </a> --}}
            </li>
        @endforeach
    </ul>
</div>
<!-- Left Sidebar -->
@php
    $stepsArray = getAddPropertySteps(@$ad);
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
            @if(request()->routeIs('new-dashboard.property.edit'))
                <li class="step {{ $class }}">
                    <a href="{{ route('new-dashboard.property.edit',['ad' => $ad, 'step' => $key]) }}" style="color: inherit">
                        <div class="step-content">
                            <span class="step-number">{{ $index }}</span>
                            <span class="step-label">{{ $step }}</span>
                        </div>
                    </a>
                </li>
            @else 
                <li class="step {{ $class }}">
                    <div class="step-content">
                        <span class="step-number">{{ $index }}</span>
                        <span class="step-label">{{ $step }}</span>
                    </div>
                </li>
            @endif
            @php
                if(request()->step == $key) {
                    $class = '';
                }
            @endphp
        @endforeach
    </ul>
</div>
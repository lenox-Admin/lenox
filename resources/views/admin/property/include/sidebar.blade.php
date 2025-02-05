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
            <li class="step {{ $class }}">
                {{-- <a href="{{ route('new-dashboard.property.create', $index) }}" style="color: inherit"> --}}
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
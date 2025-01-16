@extends('layout-new.main')
@section('page-css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    @endsection @section('main')
    <main>
        @include('components.landing.landing-banner')

        @include('components.landing.landing-section2')

        @include('components.landing.landing-section3')

        @include('components.landing.landing-section4')

        @include('components.landing.landing-section5')

        @include('components.landing.landing-section6')

        @include('components.landing.sign-up-form')
    </main>
    @endsection 
    @section('page-js')
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <script>
        $("#searchTerms").autocomplete({
            source: ["providence",
                "cranston",
                "central falls",
                "newport",
                "barrington",
                "bristol",
                "burrillville",
                "charlestown",
                "coventry",
                "cumberland",
                "east greenwich",
                "east providence",
                "attleboro",
                "exeter",
                "hopkinton",
                "jamestown",
                "johnston",
                "lincoln",
                "little compton",
                "narragansett",
                "north kingstown",
                "pawtucket",
                "north providence",
                "north smithfield",
                "portsmouth",
                "Richmond",
                "scituate",
                "smithfield",
                "south kingstown",
                "tiverton",
                "warren",
                "warwick",
                "west warwick",
                "westerly",
                "woonsocket",
                "taunton",
                "abington",
                "webster",
                "whitinsville",
                "grafton",
                "fall river",
                "swansea",
                "westport",
                "dartmouth",
                "new bedford",
                "freetown",
                "seekonk",
                "Rehoboth",
                "Raynham",
                "lakeville",
                "middleborough",
                "norton",
                "plainville",
                "wrentham",
                "foxboro",
                "bridgewater",
                "east bridgewater",
                "west bridgewater",
                "brockton",
                "whitman",
                "easton",
                "hanson",
                "halifax",
                "oxford",
                "southbridge",
                "millbury",
                "medfield",
                "medway",
                "millis",
                "walpole",
                "canton",
                "stoughton",
                "Randolph",
                "holbrook",
                "avon",
                "Rockland",
                "hanover",
                "plympton",
                "plymouth",
                "carver",
                "Rochester",
                "fairhaven",
                "marion",
                "mattapoisett",
                "norwood",
                "bellingham",
                "milford",
                "hopedale",
                "mendon",
                "uxbridge",
                "upton",
                "hopkinton",
                "holliston",
                "dover",
                "north attleboro",
                "millville",
                "blackstone",
                "wakefield",
                "quincy",
                "braintree",
                "boston",
                "mansfield",
                "cambridge",
                "south boston",
                "somerville",
                "dorchester",
                "brookline",
                "jamaica plain",
                "newton",
                "chestnut hill",
                "waltham",
                "watertown",
                "belmont",
                "weymouth",
                "needham",
                "wellesley",
                "dedham",
                "somerset",
                "salem",
                "marblehead",
                "beverly",
                "swampscott",
                "franklin",
                "brimfield",
                "middletown",
                "lowell",
                "south dartmouth",
                "foster",
                "gloucester",
                "melrose"
            ]
        });
    </script>
    <!-- jQuery first, then Tether, then Bootstrap JS. -->
    <script src="{{ asset('assets/js/plugins/plugins.js') }}"></script>
@endsection

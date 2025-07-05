<div class="landing-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                <h1 class="top">The Future of <span class="blue-text font-gendy">Real</span><span class="font-gendy">Estate</span> is <span class="red-text">Here</span></h1>
                <h2>Advertise all types of Real Estate for FREE!</h2>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-sm-12 col-xs-12">
                {{-- <form class="form-inline" id="searchForm" action="javascript:void(0);" method="get"> --}}
                <form id="searchForm" class="form-inline" action="{{ route('search.results') }}" method="get">
                    <div class="select-option">
                        <select class="form-control" name="category" id="main-category" onmouseover="showTooltip()" onmouseout="hideTooltip()">
                            <option value="for_sale">For sale</option>
                            <option value="residential_sale">Residential for sale</option>
                            <option value="commercial_sale">Commercial for sale</option>
                            <option value="residential_rental">Residential for rent</option>
                            <option value="commercial_rental">Commercial for rent</option>
                            <option value="land_sale">Land for sale</option>
                        </select>
                        <div class="tooltip-text"></div>
                    </div>

                    <div class="divider"></div>

                    <div class="form-group">
                        <input type="text" id="searchTerms" name="searchTerms" class="form-control" placeholder="Address, City or Zip" />
                        <input type="image" id="searchIcon" class="search-icon" src="{{ asset('assets/img/search.svg') }}" alt="Search Icon" />
                    </div>

                    <input type="hidden" name="street_number" id="street_number">
                    <input type="hidden" name="street_name" id="street_name">
                    <input type="hidden" name="street_type" id="street_type">
                    <input type="hidden" name="city" id="city">
                    <input type="hidden" name="state" id="state">
                    <input type="hidden" name="zipcode" id="zipcode">
                </form>
            </div>
        </div>

        <div class="col-md-12 col-sm-12 col-xs-12">
            <img class="w-100" src="{{ asset('assets/img/landing-banner-right.png') }}" alt="The Future of RealEstate is Here" />
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>

<script>

$(document).ready(function () {
    const $form = $('#searchForm');
    const $searchInput = $('#searchTerms');
    const $searchIcon = $('#searchIcon');

    function isSearchValid() {
        return $searchInput.val().trim() !== '';
    }

    // Handle form submission (all methods: button, enter, manual)
    $form.on('submit', function (e) {
        if (!isSearchValid()) {
            e.preventDefault();
            alert('Please enter an address, city, or zip code.');
            return false;
        }
        return true;
    });

    // Handle search icon click manually
    $searchIcon.on('click', function (e) {
        e.preventDefault();  // Always prevent default first
        if (!isSearchValid()) {
            alert('Please enter an address, city, or zip code.');
        } else {
            $form.submit();  // Manually submit the form if valid
        }
    });

});

// Tooltip logic
const MIN_TOOLTIP_LENGTH = 10;

function showTooltip() {
    const selectElement = document.getElementById('main-category');
    const selectedOptionText = selectElement.selectedOptions[0].text;
    const tooltip = document.querySelector('.tooltip-text');

    if (selectedOptionText.length > MIN_TOOLTIP_LENGTH) {
        tooltip.textContent = selectedOptionText;
        tooltip.style.visibility = 'visible';
        tooltip.style.opacity = '1';
    } else {
        tooltip.style.visibility = 'hidden';
        tooltip.style.opacity = '0';
    }
}

function hideTooltip() {
    const tooltip = document.querySelector('.tooltip-text');
    tooltip.style.visibility = 'hidden';
    tooltip.style.opacity = '0';
}
</script>

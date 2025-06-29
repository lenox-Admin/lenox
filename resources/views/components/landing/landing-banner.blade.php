<div class="landing-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                <h1 class="top">The Future of <span class="blue-text font-gendy">Real</span><span
                        class="font-gendy">Estate</span> is <span class="red-text">Here</span></h1>
                <h2>Advertise all types of Real Estate for FREE!</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-md-offset-3 col-sm-12 col-xs-12">
                <form id="searchForm" class="form-inline" action="{{ route('search.results') }}" method="get" onsubmit="return validateSearch();">
                    <div class="select-option">
                        <select class="form-control" name="category" id="main-category"
                                onmouseover="showTooltip()" onmouseout="hideTooltip()">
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
                        <input class="search-icon" type="image" id="searchIcon" src="{{ asset('assets/img/search.svg') }}" alt="Search Icon" />
                        <input type="text" id="searchTerms" name="searchTerms" class="form-control"
                            placeholder="Enter address, city, state, or zip" />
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
            <img class="w-100" src="{{ asset('assets/img/landing-banner-right.png') }}"
                 alt="The Future of RealEstate is Here" />
        </div>
    </div>
</div>

<script>
    function validateSearch() {
        var searchValue = document.getElementById('searchTerms').value.trim();
        if (searchValue === '') {
            // alert('Please enter a search term.');
            return false; // Prevent form submission
        }
        return true; // Allow submission
    }

    // Tooltip functions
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


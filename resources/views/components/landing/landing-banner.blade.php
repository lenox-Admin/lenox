<div class="landing-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12 text-center">
                <h1 class="top">The Future of <span class="blue-text font-gendy">Real</span><span
                        class="font-gendy">Estate</span> is <span class="red-text">Here</span></h1>
                <h2>Advertise all types of Real Estate for FREE!</h2>
            </div>
        </div>
    </div>
        <div class="row">
            <div class="container">
            <div class="col-md-6 col-md-offset-3 col-sm-12 col-xs-12">
                <form class="form-inline" action="{{ route('search.results') }}" method="get">
                    <div class="select-option">
                        <select class="form-control" name="category" id="main-category" onmouseover="showTooltip()"
                            onmouseout="hideTooltip()">
                            <option value="for_sale">For sale</option>
                            <option name="residential_sale" id="category_residential_sale" value="residential_sale">
                                Residential for sale</option>
                            <option name="commercial_sale" id="category_commercial_sale" value="commercial_sale">
                                Commercial for sale</option>
                            <option name="residential_rental" id="category_residential" value="residential_rental">
                                Residential for rent</option>
                            <option name="commercial_rental" id="category_commercial" value="commercial_rental">
                                Commercial for rent</option>
                            <option name="land_sale" id="category_land_sale" value="land_sale">Land for sale</option>
                        </select>
                        <div class="tooltip-text"></div>
                    </div>
                    <div class="divider"></div>
                    <div class="form-group">
                        <input class="search-icon" type="image" src="{{ asset('assets/img/search.svg') }}"
                            alt="Search Icon" />
                        <input type="text" id="searchTerms" name="searchTerms" class="form-control"
                            placeholder="Address, City or Zip" />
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
                <div class="p-60-l-r"><img class="w-100" src="{{ asset('assets/img/landing-banner-right.png') }}"
                        alt="The Future of RealEstate is Here" /></div>
            </div>
        </div>
    </div>
</div>

<script>
    // Minimum length for which the tooltip will be shown
    const MIN_TOOLTIP_LENGTH = 10;

    function showTooltip() {
        const selectElement = document.getElementById('main-category');
        const selectedOptionText = selectElement.selectedOptions[0].text; // Get the selected option's text

        // Find the tooltip element
        const tooltip = document.querySelector('.tooltip-text');

        // If the selected option's text is longer than the minimum length, show the tooltip
        if (selectedOptionText.length > MIN_TOOLTIP_LENGTH) {
            tooltip.textContent = selectedOptionText; // Update the tooltip with the selected option's text
            tooltip.style.visibility = 'visible'; // Make sure tooltip is visible on hover
            tooltip.style.opacity = '1'; // Ensure opacity is 1 for smooth visibility
        } else {
            tooltip.style.visibility = 'hidden'; // Hide the tooltip if the text is too short
            tooltip.style.opacity = '0'; // Set the opacity to 0 to hide it
        }
    }

    function hideTooltip() {
        const tooltip = document.querySelector('.tooltip-text');
        tooltip.style.visibility = 'hidden'; // Hide the tooltip when mouse is out
        tooltip.style.opacity = '0'; // Set the opacity to 0 to hide it
    }
</script>

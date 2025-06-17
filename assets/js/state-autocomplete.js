$(document).ready(function () {
    console.log("State js is loaded");
    $('[data-city-state-link="true"]').each(function () {
        const $wrapper = $(this);
        const $citySelect = $wrapper.find('[data-city-select]');
        const $stateSelect = $wrapper.find('[data-state-select]');

        // Auto-select state based on selected city
        $citySelect.on('change', function () {
            const $selected = $(this).find(':selected');
            const stateId = $selected.data('state-id');
            const stateName = $selected.data('state');
            const cityName = $selected.data('city');

            // Update the visible text in the city select to show only the city name
            if (cityName) {
                $selected.text(cityName);
            }

            // Match state by ID
            if (stateId !== undefined) {
                $stateSelect.find('option').each(function () {
                    if ($(this).val() == stateId) {
                        $(this).prop('selected', true).trigger('change');
                        return false;
                    }
                });
            }
            // Fallback: Match state by name
            else if (stateName) {
                $stateSelect.find('option').each(function () {
                    if ($(this).val() == stateName) {
                        $(this).prop('selected', true).trigger('change');
                        return false;
                    }
                });
            }
        });

        // On page load: Fix selected city option display
        const $selectedCity = $citySelect.find('option:selected');
        const cityOnly = $selectedCity.data('city');
        if (cityOnly && $selectedCity.text() !== cityOnly) {
            $selectedCity.text(cityOnly);
        }
    });
});

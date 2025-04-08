window.onload = function() {
    async function initializeSliderAfterFilter() {
        await applyAndSubmitFilter(); // Wait for the filter to complete
    }

    initializeSliderAfterFilter(); // Call the async function

    function watchSearchBox() {
        const observer = new MutationObserver(() => {
            if ($(".navbar .search-box").length > 0) {
                $("body").addClass("has-searchbar");
            } else {
                $("body").removeClass("has-searchbar");
            }
        });

        observer.observe(document.body, { childList: true, subtree: true });
    }

    watchSearchBox();
};

function initBxSlider() {
    $('.bxslider').show().bxSlider({
        minSlides: 1,
        maxSlides: 1,
        slideWidth: 300,
        slideMargin: 3,
        adaptiveHeight: true,
        responsive: true,
        pager: false,
        preloadImages: 'all'
    });
}

async function applyAndSubmitFilter(page = false) {
    let form = $('#submitFilter');
    if (!form.length) {
        console.error("Form not found");
        return;
    }
    if(page) {
        $('#page').val(page);
    }
    // Serialize only enabled inputs
    let formData = form.find('input, select, textarea').filter(':enabled').serialize();
    let searchTerms = $('#searchTerms').val();
    formData += `&searchTerms=${encodeURIComponent(searchTerms)}`;

    try {
        let response = await $.ajax({
            url: form.attr('action'),
            type: "GET",
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        if (response.success) {
            if (response.redirectTo) {
                window.location.href = response.redirectTo;
            }
            $('#searchResults').html(response.html);
            $('.custom-dropdown').removeClass('open');
            initMap();
            initBxSlider();
            initListingSlider();
            $('html, body').animate({ scrollTop: $('#searchResults').offset().top - 200 }, 'fast');
        }
    } catch (error) {
        console.error("AJAX request failed:", error);
    }
}

$(document).on("submit", ".priceFilter, .bedsNBathFilter, .moreFilters, .sortBy, .propertyTypeFilter", async function (e) {
    e.preventDefault();

    await cloneInputToSubmitFilterForm($(this));
    applyAndSubmitFilter();
});

$(document).on("change", "#sortByDropdown", async function (e) {
    $('#sortBy').val($(this).val());
    applyAndSubmitFilter();
});

async function cloneInputToSubmitFilterForm($sourceForm) {
    let $targetForm = $("#submitFilter");
    $('#page').val(1);

    $sourceForm.find("input, select").each(function () {
        let $input = $(this);

        // Skip disabled inputs
        if ($input.prop("disabled")) return;

        let name = $input.attr("name");
        if (!name) return;

        let value = ($input.is(":checkbox") || $input.is(":radio")) ? 
                    ($input.is(":checked") ? $input.val() : null) : 
                    $input.val();

        let selector = name.endsWith("[]") ? `input[name='${name}'][value='${$input.val()}']` : `input[name='${name}']`;
        let $existing = $targetForm.find(selector);

        if ($input.is(":checkbox") || $input.is(":radio")) {
            if (name.endsWith("[]")) {
                // Handle checkboxes with [] (multiple values)
                if (value === null) {
                    $targetForm.find(`input[name='${name}'][value='${$input.val()}']`).remove();
                } else if (!$existing.length) {
                    $targetForm.append($("<input>", { type: "hidden", name, value }));
                }
            } else {
                // Handle checkboxes/radios without [] (single value)
                if ($input.is(":checked")) {
                    if (!$existing.length) {
                        $targetForm.append($("<input>", { type: 'hidden', name, value }));
                    } else {
                        $existing.val(value);
                    }
                } else {
                    // Remove only if no checkboxes/radios with the same name are checked
                    if (!$sourceForm.find(`input[name='${name}']:checked`).length) {
                        $targetForm.find(`input[name='${name}']`).remove();
                    }
                }
            }
        } else if ($existing.length) {
            $existing.val(value);
        } else if (value !== null) {
            $targetForm.append($("<input>", { type: "hidden", name, value }));
        }
    });
}

// Update the hidden input field on pagination link click
$(document).on('click', '#paginationLinks a', function (e) {
    e.preventDefault();
    let page = $(this).attr('href').split('page=')[1]; // Extract the page number from URL
    $('#page').val(page);

    applyAndSubmitFilter();
});

function initMap() {
    const map = new google.maps.Map(document.getElementById('map'), {
        center: { lat: 41.8333491, lng: -71.4409135 },
        zoom: 10
    });

    const geocoder = new google.maps.Geocoder();
    let ads = $('#adsJsonForMap').val();    
    if (ads) {
        ads = JSON.parse(ads); // Convert JSON string to an array
        ads.forEach(ad => {
            const address = `${ad.street_num} ${ad.street_name} ${ad.city?.city_name}, ${ad.state?.state_name}`;
            geocodeAddress(geocoder, map, ad, address);
        });
    }
}

let infoWindowIsHovered = false;
function geocodeAddress(geocoder, map, ad, address) {
    geocoder.geocode({ 'address': address }, function (results, status) {
        if (status === 'OK') {
            const marker = new google.maps.Marker({
                map,
                position: results[0].geometry.location,
                icon: icon1,
                animation: google.maps.Animation.DROP
            });

            // Info window
            const infowindow = new google.maps.InfoWindow({
                content: getInfoWindowContent(ad)
            });

            // Event Listeners
            marker.addListener('mouseover', () => {
                infowindow.open(map, marker);
                highlightListing(ad.id);
            });

            marker.addListener('mouseout', () => {
                setTimeout(() => {
                    if (!infoWindowIsHovered) {
                        infowindow.close();
                        removeHighlight(ad.id);
                    }
                }, 200); // delay to allow moving into the info window
            });

            marker.addListener('click', () => {
                map.setZoom(13);
                map.setCenter(marker.getPosition());
                infowindow.open(map, marker);
            });

            infowindow.addListener('domready', () => {
                const iwOuter = document.querySelector('.gm-style-iw');
                if (iwOuter) {
                    iwOuter.addEventListener('mouseenter', () => {
                        infoWindowIsHovered = true;
                    });
                    iwOuter.addEventListener('mouseleave', () => {
                        infoWindowIsHovered = false;
                        infowindow.close();
                        removeHighlight(ad.id);
                    });
                }
            });

            markers.push(marker);
        } else {
            console.error(`Geocode failed: ${status}`);
        }
    });
}

function getInfoWindowContent(ad) {
    return `
        <div style="float:left">
            <img src="${ad.media_img && ad.media_img.length > 0 ? `${imageUrl}/${ad.media_img[0].media_name}` : 'http://dev.lenoxproperty.com/uploads/placeholder.png'}" width="250" height="165">
        </div>
        <br />$${formatNumber(ad.price)}
        ${ad.beds || ad.attached_bath ? '<br />' : ''}
        ${ad.beds ? `${ad.beds}bd` : ''}${ad.attached_bath ? ` | ${ad.attached_bath}ba` : ''}
        <br />${ad.street_num} ${ad.street_name} ${ad.street_type}, ${ad.city?.city_name}, ${ad.state?.state_name}
        ${ad.square_unit_space ? `<br />${ad.square_unit_space} sqft` : ''}
        <br /><br />
        <a target="_blank" href="https://dev.lenoxproperty.com/real-estate/${ad.slug}">View Details</a>
    `;
}

function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

function highlightListing(id) {
    $("#listing_" + id).css({
        "border-color": "#1C3881",
        "border-width": "1px",
        "border-style": "solid"
    });
}

function removeHighlight(id) {
    $("#listing_" + id).css({
        "border-color": "",
        "border-width": "",
        "border-style": ""
    });
}

// function addHoverEffects() {
//     document.querySelectorAll(".js-click-store").forEach(el => {
//         el.addEventListener('mouseover', openMarker, false);
//     });
// }

// function openMarker() {
//     markers.forEach(marker => {
//         // console.log(marker);
//     });
// }

function toggleDropdown(clickedElement) {
    let dropdown = clickedElement.closest(".custom-dropdown");
    let isOpen = dropdown.classList.contains("open");

    // Close all dropdowns before opening the selected one
    document.querySelectorAll(".custom-dropdown").forEach(function (drop) {
        drop.classList.remove("open");
    });

    // Toggle this dropdown
    if (!isOpen) {
        dropdown.classList.add("open");
    }
}

// Close dropdown when clicking outside
document.addEventListener("click", function (event) {
    if (!event.target.closest(".custom-dropdown")) {
        document.querySelectorAll(".custom-dropdown").forEach(function (drop) {
            drop.classList.remove("open");
        });
    }
});

const allBtn = document.getElementById("allUser");
const byAgentBtn = document.getElementById("byAgent");
const byOwnerBtn = document.getElementById("byOwner");

const allLabel = document.getElementById("allBtn");
const byAgentLabel = document.getElementById("byAgentBtn");
const byOwnerLabel = document.getElementById("byOwnerBtn");

function updateSelection() {
    allLabel.classList.toggle("selected", allBtn.checked);
    byAgentLabel.classList.toggle("selected", byAgentBtn.checked);
    byOwnerLabel.classList.toggle("selected", byOwnerBtn.checked);
}

allLabel.addEventListener("click", () => {
    allBtn.checked = byAgentBtn.checked = byOwnerBtn.checked = true;
    updateSelection();
});

byAgentLabel.addEventListener("click", () => {
    byAgentBtn.checked = true;
    byOwnerBtn.checked = allBtn.checked = false;
    updateSelection();
});

byOwnerLabel.addEventListener("click", () => {
    byOwnerBtn.checked = true;
    byAgentBtn.checked = allBtn.checked = false;
    updateSelection();
});

updateSelection(); // Initialize selection state

/* listing page js */

function initListingSlider() {
        $(".slider-container").each(function() {
        let $container = $(this);
        let $slider = $container.find(".slider");
        let $slides = $container.find(".slide");
        let slideCount = $slides.length;
        let currentIndex = 0;
     
        // Hide navigation if only one slide exists
        if (slideCount <= 1) {
            $container.find(".slide-prev, .slide-next").hide();
            return; // Stop execution for this slider
        }
     
        // Function to update slider position
        function updateSlider() {
            $slider.css("transform", `translateX(-${currentIndex * 100}%)`);
     
            // Hide prev button on first slide, next button on last slide
            $container.find(".slide-prev").toggle(currentIndex > 0);
            $container.find(".slide-next").toggle(currentIndex < slideCount - 1);
        }
     
        // Next Button (Stops at last slide)
        $container.find(".slide-next").click(function() {
            if (currentIndex < slideCount - 1) {
                currentIndex++;
                updateSlider();
            }
        });
     
        // Prev Button (Stops at first slide)
        $container.find(".slide-prev").click(function() {
            if (currentIndex > 0) {
                currentIndex--;
                updateSlider();
            }
        });
     
        // Hide prev button initially
        $container.find(".slide-prev").hide();
    });

}

// Format number with commas while typing
$(document).on('input', "input[data-type='number']", function() {
    const value = $(this).val().replace(/,/g, ''); // Remove existing commas
    if (!isNaN(value)) {
        $(this).val(new Intl.NumberFormat('en-US').format(value)); // Add commas
    } else {
        $(this).val(0);
    }
});

function removeCommaInNum() {
    $("input[data-type='number']").each(function() {
        const value = $(this).val().replace(/,/g, ''); // Remove commas
        $(this).val(value); // Set the clean value
    });
}

function addCommaInNum() {
    $("input[data-type='number']").each(function() {
        const value = $(this).val().replace(/,/g, ''); // Remove existing commas
        if (value.length && !isNaN(value)) {
            $(this).val(new Intl.NumberFormat('en-US').format(value)); // Add commas
        }
    });
}

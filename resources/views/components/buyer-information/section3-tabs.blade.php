<section class="sell-buy-prop-info-section3">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="tabs-container">
                    <div class="tabs"></div> <!-- Tabs will be generated dynamically here -->
                    <div class="tab-content">
                        <div class="content">
                            <div>Content for Tab 1</div>
                        </div>
                        <div class="content">
                            <div>Content for Tab 2</div>
                        </div>
                        <div class="content">
                            <div>Content for Tab 3</div>
                        </div>
                        <div class="content">
                            <div>Content for Tab 3</div>
                        </div>
                        <div class="content">
                            <div>Content for Tab 3</div>
                        </div>
                        <div class="content">
                            <div>Content for Tab 3</div>
                        </div>
                        <div class="content">
                            <div>Content for Tab 3</div>
                        </div>
                        <div class="content">
                            <div>Content for Tab 3</div>
                        </div>
                        <div class="content">
                            <div>Content for Tab 3</div>
                        </div>
                        <div class="content">
                            <div>Content for Tab 3</div>
                        </div>
                        <div class="content">
                            <div>Content for Tab 3</div>
                        </div>
                        <div class="content">
                            <div>Content for Tab 3</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const tabContainer = document.querySelector(".tabs");
        const contentItems = document.querySelectorAll(".tab-content .content");

        let autoChangeInterval; // Variable for auto-change interval
        let tabChangeIntervalTime = 3000; // 3 seconds

        if (!tabContainer || contentItems.length === 0) return;

        // Clear previous tabs before adding new ones
        tabContainer.innerHTML = "";

        // Generate tabs dynamically based on .content items
        contentItems.forEach((content, index) => {
            const tabTitle = `${index + 1}`;

            // Create Tab Button (Desktop)
            const tab = document.createElement("button");
            tab.textContent = tabTitle;
            tab.setAttribute("data-index", index);

            // Tab click event
            tab.addEventListener("click", function () {
                activateTab(index);
                restartAutoChange();
            });

            tab.addEventListener("mouseenter", function () {
                stopAutoChange();
            });

            tab.addEventListener("mouseleave", function () {
                restartAutoChange();
            });

            tabContainer.appendChild(tab);

            // Create Accordion Title (Mobile)
            const accordionTitle = document.createElement("div");
            accordionTitle.classList.add("accordion-title");
            accordionTitle.textContent = tabTitle;
            accordionTitle.addEventListener("click", function () {
                toggleAccordion(content);
            });

            // Add Accordion Title to the content div (for mobile view)
            content.insertBefore(accordionTitle, content.firstChild);
        });

        function activateTab(index) {
            // Remove active class from all tabs and content
            document.querySelectorAll(".tabs button").forEach((tab, i) => {
                tab.classList.toggle("active", i === index);
            });

            contentItems.forEach((content, i) => {
                content.classList.toggle("active", i === index);
            });
        }

        function toggleAccordion(selectedContent) {
            if (window.innerWidth <= 768) {
                // Close all accordions
                contentItems.forEach((content) => {
                    if (content !== selectedContent) {
                        content.classList.remove("active");
                    }
                });

                // Toggle the clicked accordion
                selectedContent.classList.toggle("active");
            }
        }

        function startAutoChange() {
            autoChangeInterval = setInterval(() => {
                let activeTabIndex = [...document.querySelectorAll(".tabs button")].findIndex((tab) => tab.classList.contains("active"));
                const nextTabIndex = (activeTabIndex + 1) % contentItems.length; // Loop back to the first tab
                activateTab(nextTabIndex);
            }, tabChangeIntervalTime);
        }

        function stopAutoChange() {
            clearInterval(autoChangeInterval);
        }

        function restartAutoChange() {
            stopAutoChange(); // Stop current interval
            startAutoChange(); // Restart interval
        }

        // ✅ Activate the first tab on page load
        activateTab(0);
        startAutoChange(); // Start auto-change on page load

        // For mobile view, disable auto-switching and activate the first accordion by default
        if (window.innerWidth <= 768) {
            stopAutoChange(); // Stop auto-change for mobile view
            contentItems[0].classList.add("active"); // Activate first accordion by default
        }
    });

</script>

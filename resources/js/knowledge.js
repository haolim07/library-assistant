
document.addEventListener('DOMContentLoaded', function () {

    const knowledgePage = document.querySelector('.kb-page');

    // Only run on Knowledge Base pages
    if (!knowledgePage) {
        return;
    }

    /* =====================================
       1. Source Type Selection
    ===================================== */

    const sourceOptions = knowledgePage.querySelectorAll(
        'input[name="source_type"][type="radio"]'
    );

    const sourceUrlGroup = knowledgePage.querySelector(
        '#source-url-group'
    );

    const sourceUrl = knowledgePage.querySelector(
        '#source_url'
    );

    function updateSourceFields() {

        const selectedSource = knowledgePage.querySelector(
            'input[name="source_type"][type="radio"]:checked'
        );

        const isWebsite = selectedSource?.value === 'website';

        // Show or hide the Source URL field
        if (sourceUrlGroup && sourceUrl) {

            sourceUrlGroup.hidden = !isWebsite;
            sourceUrl.required = isWebsite;
            sourceUrl.disabled = !isWebsite;

        }

        // Highlight the selected source option
        sourceOptions.forEach(function (option) {

            const sourceCard = option.closest(
                '.kb-source-option'
            );

            if (sourceCard) {

                sourceCard.classList.toggle(
                    'is-selected',
                    option.checked
                );

            }

        });

    }

    sourceOptions.forEach(function (option) {

        option.addEventListener(
            'change',
            updateSourceFields
        );

    });

    updateSourceFields();


    /* =====================================
       2. AJAX Elements
    ===================================== */

    const filterForm = knowledgePage.querySelector(
        '#kb-filter-form'
    );

    const resultsContainer = knowledgePage.querySelector(
        '#kb-results'
    );

    const loadingIndicator = knowledgePage.querySelector(
        '#kb-loading'
    );

    const errorContainer = knowledgePage.querySelector(
        '#kb-ajax-error'
    );

    // Only run AJAX on the Knowledge Index page
    if (!filterForm || !resultsContainer) {
        return;
    }

    const searchInput = filterForm.querySelector(
        '#search'
    );

    const categoryFilter = filterForm.querySelector(
        '#category'
    );

    const statusFilter = filterForm.querySelector(
        '#status'
    );

    const sourceTypeFilter = filterForm.querySelector(
        '#source_type'
    );

    const dateFrom = filterForm.querySelector(
        '#date_from'
    );

    const dateTo = filterForm.querySelector(
        '#date_to'
    );

    const applyButton = filterForm.querySelector(
        '#kb-apply-filters'
    );

    let searchTimeout = null;
    let activeController = null;
    let requestId = 0;

    const debounceDelay = 400;


    /* =====================================
       3. Loading State
    ===================================== */

    function setLoading(isLoading) {

        if (loadingIndicator) {
            loadingIndicator.hidden = !isLoading;
        }

        resultsContainer.classList.toggle(
            'is-loading',
            isLoading
        );

        resultsContainer.setAttribute(
            'aria-busy',
            String(isLoading)
        );

        if (applyButton) {
            applyButton.disabled = isLoading;
        }

    }


    /* =====================================
       4. Error Handling
    ===================================== */

    function clearError() {

        if (errorContainer) {

            errorContainer.textContent = '';
            errorContainer.hidden = true;

        }

        // Remove previous server-side validation errors
        filterForm.querySelectorAll(
            '.kb-date-error'
        ).forEach(function (element) {
            element.remove();
        });

        knowledgePage.querySelectorAll(
            '.kb-alert-error:not(#kb-ajax-error)'
        ).forEach(function (element) {
            element.hidden = true;
        });

    }

    function showError(message) {

        if (errorContainer) {

            errorContainer.textContent = message;
            errorContainer.hidden = false;

        }

    }


    /* =====================================
       5. Date Range Validation
    ===================================== */

    function validateDateRange() {

        const from = dateFrom?.value || '';
        const to = dateTo?.value || '';

        if (from && to && from > to) {

            showError(
                'The To Date must be equal to or later than the From Date.'
            );

            return false;

        }

        return true;

    }


    /* =====================================
       6. Build Request URL
    ===================================== */

    function buildRequestUrl(page = 1) {

        const url = new URL(
            filterForm.action,
            window.location.origin
        );

        const formData = new FormData(filterForm);

        url.search = '';

        formData.forEach(function (value, key) {

            const cleanValue = String(value).trim();

            if (cleanValue !== '') {

                url.searchParams.set(
                    key,
                    cleanValue
                );

            }

        });

        if (page > 1) {

            url.searchParams.set(
                'page',
                String(page)
            );

        }

        return url;

    }


    /* =====================================
       7. Cancel Previous Request
    ===================================== */

    function cancelPendingRequest() {

        clearTimeout(searchTimeout);

        searchTimeout = null;

        // Invalidate any previous response
        requestId++;

        if (activeController) {

            activeController.abort();
            activeController = null;

        }

        setLoading(false);

    }


    /* =====================================
       8. Fetch Knowledge Entries
    ===================================== */

    async function fetchKnowledge(url, updateUrl = true) {

        cancelPendingRequest();

        clearError();

        if (!validateDateRange()) {
            return;
        }

        const currentRequestId = ++requestId;

        const controller = new AbortController();

        activeController = controller;

        setLoading(true);

        try {

            const response = await fetch(url.toString(), {

                method: 'GET',

                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },

                credentials: 'same-origin',

                signal: controller.signal

            });

            // Ignore outdated responses
            if (currentRequestId !== requestId) {
                return;
            }

            // Authentication or session error
            if (
                response.redirected ||
                response.status === 401 ||
                response.status === 419
            ) {

                throw new Error(
                    'Your session may have expired. Please refresh the page and log in again.'
                );

            }

            // Permission error
            if (response.status === 403) {

                throw new Error(
                    'You do not have permission to access this resource.'
                );

            }

            // Validation error
            if (response.status === 422) {

                const errorData = await response.json();

                const validationMessage = Object.values(
                    errorData.errors || {}
                ).flat()[0];

                throw new Error(
                    validationMessage ||
                    errorData.message ||
                    'Please check your filter values.'
                );

            }

            // Other server errors
            if (!response.ok) {

                throw new Error(
                    'Unable to load knowledge entries. Please try again.'
                );

            }

            const data = await response.json();

            // Ignore outdated responses
            if (currentRequestId !== requestId) {
                return;
            }

            if (
                data.success !== true ||
                typeof data.html !== 'string'
            ) {

                throw new Error(
                    'Invalid response received from the server.'
                );

            }

            // Update only the results area
            resultsContainer.innerHTML = data.html;

            // Synchronize browser URL
            if (updateUrl) {

                window.history.replaceState(
                    null,
                    '',
                    url.pathname + url.search
                );

            }

        } catch (error) {

            // Ignore cancelled or outdated requests
            if (
                error.name === 'AbortError' ||
                currentRequestId !== requestId
            ) {
                return;
            }

            console.error(
                'Knowledge AJAX Error:',
                error
            );

            showError(
                error.message ||
                'Something went wrong. Please try again.'
            );

        } finally {

            // Only the latest request can stop loading
            if (currentRequestId === requestId) {

                setLoading(false);

                activeController = null;

            }

        }

    }


    /* =====================================
       9. Apply Filters
    ===================================== */

    function applyFilters() {

        fetchKnowledge(
            buildRequestUrl(1)
        );

    }


    /* =====================================
       10. Live Search with Debounce
    ===================================== */

    if (searchInput) {

        searchInput.addEventListener(
            'input',
            function () {

                cancelPendingRequest();

                searchTimeout = setTimeout(
                    function () {

                        applyFilters();

                    },
                    debounceDelay
                );

            }
        );

    }


    /* =====================================
       11. Automatic Filters
    ===================================== */

    const autoFilters = [

        categoryFilter,
        statusFilter,
        sourceTypeFilter,
        dateFrom,
        dateTo

    ];

    autoFilters.forEach(function (filter) {

        if (filter) {

            filter.addEventListener(
                'change',
                function () {

                    applyFilters();

                }
            );

        }

    });


    /* =====================================
       12. Manual Form Submission
    ===================================== */

    filterForm.addEventListener(
        'submit',
        function (event) {

            event.preventDefault();

            applyFilters();

        }
    );


    /* =====================================
       13. Reset All Filters
    ===================================== */

    function resetFilters() {

        cancelPendingRequest();

        if (searchInput) {
            searchInput.value = '';
        }

        if (categoryFilter) {
            categoryFilter.value = '';
        }

        if (statusFilter) {
            statusFilter.value = '';
        }

        if (sourceTypeFilter) {
            sourceTypeFilter.value = '';
        }

        if (dateFrom) {
            dateFrom.value = '';
        }

        if (dateTo) {
            dateTo.value = '';
        }

        clearError();

        applyFilters();

    }


    /* =====================================
       14. AJAX Pagination & Reset
    ===================================== */

    knowledgePage.addEventListener(
        'click',
        function (event) {

            // Preserve Ctrl + Click and open in new tab
            if (
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey ||
                event.button !== 0
            ) {
                return;
            }

            // Reset and Clear Filters buttons
            const resetButton = event.target.closest(
                '[data-kb-reset]'
            );

            if (resetButton) {

                event.preventDefault();

                resetFilters();

                return;

            }

            // Pagination links
            const paginationLink = event.target.closest(
                '#kb-results .kb-pagination a'
            );

            if (paginationLink) {

                event.preventDefault();

                const paginationUrl = new URL(
                    paginationLink.href,
                    window.location.origin
                );

                const page = Number(
                    paginationUrl.searchParams.get('page') || 1
                );

                fetchKnowledge(
                    buildRequestUrl(page)
                );

            }

        }
    );


    /* =====================================
       15. Browser History Synchronization
    ===================================== */

    window.addEventListener(
        'popstate',
        function () {

            const url = new URL(
                window.location.href
            );

            const params = url.searchParams;

            const fields = [

                searchInput,
                categoryFilter,
                statusFilter,
                sourceTypeFilter,
                dateFrom,
                dateTo

            ];

            fields.forEach(function (field) {

                if (field) {

                    field.value = params.get(
                        field.name
                    ) || '';

                }

            });

            fetchKnowledge(url, false);

        }
    );

});


document.addEventListener('DOMContentLoaded', function () {

    console.log('Document Management JavaScript loaded.');

    // =========================================
    // AJAX Live Search, Filter and Pagination
    // =========================================

    const filterForm = document.getElementById('doc-filter-form');
    const resultsContainer = document.getElementById('doc-results');
    const loadingIndicator = document.getElementById('doc-loading');
    const errorContainer = document.getElementById('doc-ajax-error');

    // Only run on the Document Management listing page
    if (!filterForm || !resultsContainer) {
        return;
    }

    const searchInput = filterForm.querySelector('[name="search"]');
    const fileTypeSelect = filterForm.querySelector('[name="file_type"]');
    const statusSelect = filterForm.querySelector('[name="status"]');
    const dateFromInput = filterForm.querySelector('[name="date_from"]');
    const dateToInput = filterForm.querySelector('[name="date_to"]');

    let searchTimeout = null;
    let activeController = null;
    let requestSequence = 0;

    // =========================================
    // Loading State
    // =========================================

    function setLoading(isLoading) {

        resultsContainer.setAttribute(
            'aria-busy',
            String(isLoading)
        );

        if (loadingIndicator) {
            loadingIndicator.hidden = !isLoading;
        }
    }

    // =========================================
    // Error Handling
    // =========================================

    function showError(message) {

        if (errorContainer) {
            errorContainer.textContent = message;
            errorContainer.hidden = false;
        } else {
            console.error(message);
        }
    }

    function clearError() {

        if (errorContainer) {
            errorContainer.textContent = '';
            errorContainer.hidden = true;
        }
    }

    // =========================================
    // Date Range Validation
    // =========================================

    function validateDateRange() {

        const fromDate = dateFromInput?.value || '';
        const toDate = dateToInput?.value || '';

        if (fromDate && toDate && fromDate > toDate) {

            showError(
                'The To Date must be equal to or later than the From Date.'
            );

            return false;
        }

        return true;
    }

    // =========================================
    // Cancel Previous Request
    // =========================================

    function cancelPendingRequest() {

        clearTimeout(searchTimeout);

        requestSequence++;

        if (activeController) {
            activeController.abort();
            activeController = null;
        }

        setLoading(false);
    }

    // =========================================
    // Build Search URL
    // =========================================

    function buildSearchUrl() {

        const url = new URL(
            filterForm.action,
            window.location.origin
        );

        url.search = '';

        const formData = new FormData(filterForm);

        for (const [key, value] of formData.entries()) {

            const cleanValue = String(value).trim();

            if (cleanValue !== '' && key !== 'page') {
                url.searchParams.set(key, cleanValue);
            }
        }

        return url.toString();
    }

    // =========================================
    // Fetch Document Results
    // =========================================

    async function fetchDocuments(url = null) {

        cancelPendingRequest();
        clearError();

        if (!validateDateRange()) {
            return;
        }

        const currentRequest = ++requestSequence;

        const controller = new AbortController();

        activeController = controller;

        const requestUrl = url || buildSearchUrl();

        setLoading(true);

        try {

            const response = await fetch(requestUrl, {

                method: 'GET',

                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },

                signal: controller.signal

            });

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
                    'You do not have permission to access these documents.'
                );
            }

            // Validation error
            if (response.status === 422) {

                const errorData = await response.json();

                const messages = Object.values(
                    errorData.errors || {}
                ).flat();

                throw new Error(
                    messages[0] ||
                    errorData.message ||
                    'Invalid search or filter values.'
                );
            }

            // Other server errors
            if (!response.ok) {

                throw new Error(
                    'Unable to load documents. Please try again.'
                );
            }

            const data = await response.json();

            if (
                data.success !== true ||
                typeof data.html !== 'string'
            ) {
                throw new Error(
                    'Invalid response received from the server.'
                );
            }

            // Ignore outdated responses
            if (currentRequest !== requestSequence) {
                return;
            }

            // Replace only the document results
            resultsContainer.innerHTML = data.html;

            // Update browser URL without refreshing
            window.history.replaceState(
                null,
                '',
                requestUrl
            );

        } catch (error) {

            if (
                error.name === 'AbortError' ||
                currentRequest !== requestSequence
            ) {
                return;
            }

            showError(error.message);

            console.error(
                'Document AJAX Error:',
                error
            );

        } finally {

            if (currentRequest === requestSequence) {

                setLoading(false);

                activeController = null;
            }
        }
    }

    // =========================================
    // Live Search with 400ms Debounce
    // =========================================

    if (searchInput) {

        searchInput.addEventListener('input', function () {

            cancelPendingRequest();

            searchTimeout = setTimeout(function () {

                fetchDocuments();

            }, 400);
        });
    }

    // =========================================
    // Automatic Filters
    // =========================================

    [
        fileTypeSelect,
        statusSelect,
        dateFromInput,
        dateToInput

    ].forEach(function (element) {

        if (element) {

            element.addEventListener('change', function () {

                fetchDocuments();

            });
        }
    });

    // =========================================
    // Apply Filters Button
    // =========================================

    filterForm.addEventListener('submit', function (event) {

        event.preventDefault();

        fetchDocuments();

    });

    // =========================================
    // Reset Filters
    // =========================================

    function resetFilters() {

        [
            searchInput,
            fileTypeSelect,
            statusSelect,
            dateFromInput,
            dateToInput

        ].forEach(function (element) {

            if (element) {
                element.value = '';
            }
        });

        fetchDocuments();
    }

    // =========================================
    // AJAX Pagination and Clear Filters
    // =========================================

    document.addEventListener('click', function (event) {

        const resetButton = event.target.closest(
            '[data-doc-reset]'
        );

        if (
            resetButton &&
            (
                filterForm.contains(resetButton) ||
                resultsContainer.contains(resetButton)
            )
        ) {

            event.preventDefault();

            resetFilters();

            return;
        }

        const paginationLink = event.target.closest(
            '.doc-pagination a'
        );

        if (
            paginationLink &&
            resultsContainer.contains(paginationLink)
        ) {

            if (
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey ||
                event.button !== 0
            ) {
                return;
            }

            event.preventDefault();

            fetchDocuments(paginationLink.href);
        }
    });

    // =========================================
    // Browser Back and Forward Navigation
    // =========================================

    window.addEventListener('popstate', function () {

        const params = new URLSearchParams(
            window.location.search
        );

        [
            searchInput,
            fileTypeSelect,
            statusSelect,
            dateFromInput,
            dateToInput

        ].forEach(function (element) {

            if (element) {

                element.value =
                    params.get(element.name) || '';
            }
        });

        fetchDocuments(window.location.href);

    });



});

// =========================================
// Drag & Drop File Upload
// =========================================

document.addEventListener('DOMContentLoaded', function () {

    const uploadArea = document.getElementById('doc-upload-area');
    const fileInput = document.getElementById('document');

    // Only run on the Upload Document page
    if (!uploadArea || !fileInput) {
        return;
    }

    console.log('Drag & Drop initialized successfully.');

    let dragCounter = 0;

    // Prevent default browser behaviour
    function preventDefaults(event) {

        event.preventDefault();
        event.stopPropagation();

    }

    [
        'dragenter',
        'dragover',
        'dragleave',
        'drop'

    ].forEach(function (eventName) {

        uploadArea.addEventListener(
            eventName,
            preventDefaults
        );

    });

    // =========================================
    // Drag Enter
    // =========================================

    uploadArea.addEventListener('dragenter', function () {

        dragCounter++;

        uploadArea.classList.add('is-dragover');

    });

    // =========================================
    // Drag Over
    // =========================================

    uploadArea.addEventListener('dragover', function (event) {

        uploadArea.classList.add('is-dragover');

        if (event.dataTransfer) {
            event.dataTransfer.dropEffect = 'copy';
        }

    });

    // =========================================
    // Drag Leave
    // =========================================

    uploadArea.addEventListener('dragleave', function () {

        dragCounter = Math.max(0, dragCounter - 1);

        if (dragCounter === 0) {

            uploadArea.classList.remove('is-dragover');

        }

    });

    // =========================================
    // Drop File
    // =========================================

    uploadArea.addEventListener('drop', function (event) {

        dragCounter = 0;

        uploadArea.classList.remove('is-dragover');

        const files = event.dataTransfer?.files;

        if (!files || files.length === 0) {
            return;
        }

        // Only allow one document at a time
        if (files.length > 1) {

            alert('Please upload only one document at a time.');

            return;

        }

        const file = files[0];

        // Assign dropped file to the file input
        const dataTransfer = new DataTransfer();

        dataTransfer.items.add(file);

        fileInput.files = dataTransfer.files;

        // Trigger file input change event
        fileInput.dispatchEvent(
            new Event('change', {
                bubbles: true
            })
        );

        console.log('Document selected:', file.name);
        console.log('File size:', file.size, 'bytes');
        console.log('File type:', file.type);

    });

});


// =========================================
// Selected File Preview & Validation
// =========================================

document.addEventListener('DOMContentLoaded', function () {

    const fileInput = document.getElementById('document');

    const selectedFile = document.getElementById('doc-selected-file');

    const fileName = document.getElementById('doc-selected-file-name');

    const fileSize = document.getElementById('doc-selected-file-size');

    const removeButton = document.getElementById('doc-remove-file');

    const errorContainer = document.getElementById('doc-upload-error');

    const uploadForm = document.getElementById('doc-upload-form');

    const submitButton = document.getElementById('doc-upload-submit');

    // Only run on the Upload Document page
    if (!fileInput || !selectedFile || !uploadForm) {
        return;
    }

    const allowedTypes = ['pdf', 'docx', 'txt'];

    const maxFileSize =
        Number(fileInput.dataset.maxSize) || 10 * 1024 * 1024;

    console.log('File Preview initialized successfully.');

    // =========================================
    // Format File Size
    // =========================================

    function formatFileSize(bytes) {

        if (bytes < 1024) {
            return bytes + ' B';
        }

        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(2) + ' KB';
        }

        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';

    }

    // =========================================
    // Show Validation Error
    // =========================================

    function showError(message) {

        if (errorContainer) {

            errorContainer.textContent = message;
            errorContainer.hidden = false;

        }

    }

    // =========================================
    // Clear Validation Error
    // =========================================

    function clearError() {

        if (errorContainer) {

            errorContainer.textContent = '';
            errorContainer.hidden = true;

        }

    }

    // =========================================
    // Reset Selected File
    // =========================================

    function resetFile() {

        fileInput.value = '';

        selectedFile.hidden = true;

        if (fileName) {
            fileName.textContent = '';
        }

        if (fileSize) {
            fileSize.textContent = '';
        }

        if (submitButton) {
            submitButton.disabled = true;
        }

    }

    // =========================================
    // Validate Selected File
    // =========================================

    function validateFile(file) {

        const extension = file.name
            .split('.')
            .pop()
            .toLowerCase();

        // Check file format
        if (!allowedTypes.includes(extension)) {

            showError(
                'Unsupported file format. Please select a PDF, DOCX or TXT document.'
            );

            return false;

        }

        // Check file size
        if (file.size > maxFileSize) {

            showError(
                'The file size must not exceed ' +
                formatFileSize(maxFileSize) + '.'
            );

            return false;

        }

        // Check empty file
        if (file.size === 0) {

            showError(
                'The selected file is empty. Please select another document.'
            );

            return false;

        }

        return true;

    }

    // =========================================
    // Display Selected File Preview
    // =========================================

    function displayFilePreview() {

        clearError();

        const file = fileInput.files[0];

        if (!file) {

            resetFile();

            return;

        }

        if (!validateFile(file)) {

            resetFile();

            return;

        }

        const extension = file.name
            .split('.')
            .pop()
            .toUpperCase();

        if (fileName) {
            fileName.textContent = file.name;
        }

        if (fileSize) {

            fileSize.textContent =
                formatFileSize(file.size) + ' · ' + extension;

        }

        selectedFile.hidden = false;

        if (submitButton) {
            submitButton.disabled = false;
        }

    }

    // =========================================
    // Browse Files & Drag and Drop
    // =========================================

    fileInput.addEventListener('change', function () {

        displayFilePreview();

    });

    // =========================================
    // Remove Selected File
    // =========================================

    if (removeButton) {

        removeButton.addEventListener('click', function () {

            resetFile();

            clearError();

        });

    }

    // =========================================
    // Validate Before Upload
    // =========================================

    uploadForm.addEventListener('submit', function (event) {

        clearError();

        const file = fileInput.files[0];

        if (!file) {

            event.preventDefault();

            showError('Please select a document to upload.');

            return;

        }

        if (!validateFile(file)) {

            event.preventDefault();

            resetFile();

        }

    });

    // Initialize preview and button state
    displayFilePreview();

});


// =========================================
// Upload Loading Indicator
// =========================================

document.addEventListener('DOMContentLoaded', function () {

    const uploadForm = document.getElementById('doc-upload-form');

    const fileInput = document.getElementById('document');

    const uploadArea = document.getElementById('doc-upload-area');

    const submitButton = document.getElementById('doc-upload-submit');

    const buttonText = document.getElementById('doc-upload-button-text');

    const uploadProgress = document.getElementById('doc-upload-progress');

    const removeButton = document.getElementById('doc-remove-file');

    // Only run on the Upload Document page
    if (!uploadForm || !fileInput || !submitButton || !uploadProgress) {
        return;
    }

    let isUploading = false;

    console.log('Upload Loading Indicator initialized successfully.');

    // =========================================
    // Set Uploading State
    // =========================================

    function setUploadingState(uploading) {

        isUploading = uploading;

        uploadForm.setAttribute(
            'aria-busy',
            String(uploading)
        );

        // Disable upload button
        submitButton.disabled =
            uploading || fileInput.files.length === 0;

        // Update button text
        if (buttonText) {

            buttonText.textContent = uploading
                ? 'Processing...'
                : 'Upload & Process';

        }

        // Show or hide loading indicator
        uploadProgress.hidden = !uploading;

        // Disable remove button
        if (removeButton) {
            removeButton.disabled = uploading;
        }

        // Lock drag and drop area
        if (uploadArea) {

            uploadArea.classList.toggle(
                'is-uploading',
                uploading
            );

        }

    }

    // =========================================
    // Handle Form Submission
    // =========================================

    uploadForm.addEventListener('submit', function (event) {

        // Prevent duplicate submissions
        if (isUploading) {

            event.preventDefault();

            return;

        }

        // Respect previous frontend validation
        if (event.defaultPrevented) {
            return;
        }

        // Check whether a file is selected
        if (!fileInput.files.length) {

            event.preventDefault();

            return;

        }

        // Display loading state
        setUploadingState(true);

        console.log('Document upload and processing started.');

        // Allow normal Laravel form submission

    });

    // =========================================
    // Prevent File Changes During Upload
    // =========================================

    if (uploadArea) {

        ['click', 'dragenter', 'dragover', 'drop']
            .forEach(function (eventName) {

                uploadArea.addEventListener(
                    eventName,
                    function (event) {

                        if (isUploading) {

                            event.preventDefault();
                            event.stopImmediatePropagation();

                        }

                    },
                    true
                );

            });

    }

    fileInput.addEventListener('click', function (event) {

        if (isUploading) {
            event.preventDefault();
        }

    });

    // =========================================
    // Restore State When Returning to Page
    // =========================================

    window.addEventListener('pageshow', function () {

        setUploadingState(false);

    });

});


// =========================================
// Copy Extracted Text
// =========================================

document.addEventListener('DOMContentLoaded', function () {

    const copyButton = document.getElementById('doc-copy-text');

    const extractedText = document.getElementById('doc-extracted-text');

    // Only run on the Document Details page
    if (!copyButton || !extractedText) {
        return;
    }

    console.log('Copy Extracted Text initialized successfully.');

    const originalButtonContent = copyButton.innerHTML;

    let resetTimer;

    let isCopying = false;

    // =========================================
    // Copy Text
    // =========================================

    copyButton.addEventListener('click', async function (event) {

        event.preventDefault();

        if (isCopying) {
            return;
        }

        const text = extractedText.textContent.trim();

        // Check whether extracted text exists
        if (!text) {

            alert('No extracted text is available to copy.');

            return;

        }

        isCopying = true;

        try {

            // Copy text to clipboard
            await navigator.clipboard.writeText(text);

            // Clear previous timer
            clearTimeout(resetTimer);

            // Show success state
            copyButton.classList.add('is-copied');

            copyButton.innerHTML = `
                <svg width="18"
                     height="18"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="m20 6-11 11-5-5"/>

                </svg>

                <span>Copied!</span>
            `;

            console.log('Extracted text copied successfully.');

            // Restore original button after 2 seconds
            resetTimer = setTimeout(function () {

                copyButton.innerHTML = originalButtonContent;

                copyButton.classList.remove('is-copied');

            }, 2000);

        } catch (error) {

            console.error('Failed to copy extracted text:', error);

            alert(
                'Unable to copy text. Please select and copy the text manually.'
            );

        } finally {

            isCopying = false;

        }

    });

});


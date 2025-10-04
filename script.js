$(document).ready(function() {
    const form = $('#urlForm');
    const originalUrlInput = $('#originalUrl');
    const errorMessage = $('#errorMessage');
    const successMessage = $('#successMessage');
    const shortenBtn = $('#shortenBtn');
    const loadingSpinner = $('#loadingSpinner');
    const buttonText = $('#buttonText');
    const resultContainer = $('#resultContainer');
    const shortUrlText = $('#shortUrlText');
    const copyBtn = $('#copyBtn');
    const originalUrlDisplay = $('#originalUrlDisplay');
    const clickCount = $('#clickCount');
    const createdAt = $('#createdAt');

    function copyToClipboard(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);

        const originalText = copyBtn.html();
        copyBtn.html('<i class="fas fa-check me-1"></i> Copied!');
        setTimeout(() => copyBtn.html(originalText), 2000);
    }

    form.on('submit', function(e) {
        e.preventDefault();
        const originalUrl = originalUrlInput.val().trim();

        if (!originalUrl) {
            showError('Please enter a URL');
            return;
        }
        try { new URL(originalUrl); }
        catch { showError('Please enter a valid URL'); return; }

        errorMessage.hide(); successMessage.hide();
        loadingSpinner.show();
        buttonText.text('Shortening...');
        shortenBtn.prop('disabled', true);

        $.ajax({
            url: 'shortener.php',
            type: 'POST',
            data: { action: 'shorten_url', original_url: originalUrl },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showSuccess('URL shortened successfully!');
                    displayResult(response.data);
                } else {
                    showError(response.message || 'Error shortening URL');
                }
            },
            error: function() {
                showError('An error occurred. Please try again.');
            },
            complete: function() {
                loadingSpinner.hide();
                buttonText.text('Shorten URL');
                shortenBtn.prop('disabled', false);
            }
        });
    });

    copyBtn.on('click', function() {
        const shortUrl = shortUrlText.text();
        if (shortUrl) copyToClipboard(shortUrl);
    });

    function showError(message) {
        errorMessage.text(message).show();
        successMessage.hide();
    }
    function showSuccess(message) {
        successMessage.text(message).show();
        errorMessage.hide();
    }
   function displayResult(data) {
    const baseUrl = window.location.origin + '/shortener/';
    const shortUrl = baseUrl + data.short_code;  // cleaner URL

    shortUrlText.text(shortUrl);
    originalUrlDisplay.text(data.original_url);
    clickCount.text(data.clicks);
    createdAt.text(new Date(data.created_at).toLocaleDateString());

    resultContainer.show();
    $('html, body').animate({ scrollTop: resultContainer.offset().top - 100 }, 500);
}
});

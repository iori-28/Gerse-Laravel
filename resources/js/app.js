// Ask before submitting any form with data-confirm="...", e.g. delete buttons
document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;

    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

// Preview the chosen cover before uploading. The server still validates the file.
const coverInput = document.querySelector('#cover_image');

if (coverInput) {
    const preview = document.querySelector('#cover-preview');
    const current = document.querySelector('#cover-current');
    const clearButton = document.querySelector('#cover-clear');
    const error = document.querySelector('#cover_image-error');

    const showPreview = (visible) => {
        preview.hidden = !visible;
        current.hidden = visible;
    };

    const showError = (message) => {
        error.textContent = message;
        error.hidden = !message;
        coverInput.setAttribute('aria-invalid', String(Boolean(message)));
    };

    const updatePreview = () => {
        const file = coverInput.files[0];

        URL.revokeObjectURL(preview.src);
        showPreview(false);
        clearButton.hidden = !file;

        if (!file) {
            showError('');
        } else if (!coverInput.accept.split(',').includes(file.type)) {
            showError('This file is not a JPG, PNG or WebP image. Please choose another one.');
        } else if (file.size > 2 * 1024 * 1024) {
            showError('The cover image must be 2 MB or smaller.');
        } else {
            showError('');
            preview.src = URL.createObjectURL(file);
        }
    };

    // Swap only once the browser has decoded the image, so a damaged file never shows as a broken picture
    preview.addEventListener('load', () => showPreview(true));
    preview.addEventListener('error', () => showError('This image could not be read. Please choose another one.'));

    coverInput.addEventListener('change', updatePreview);
    clearButton.addEventListener('click', () => {
        coverInput.value = '';
        updatePreview();
        coverInput.focus();
    });

    // Browsers can restore the chosen file after going back to this page
    window.addEventListener('pageshow', () => coverInput.files.length && updatePreview());
}

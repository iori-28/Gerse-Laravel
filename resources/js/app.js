// Ask before submitting any form with data-confirm="...", e.g. delete buttons
document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;

    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});

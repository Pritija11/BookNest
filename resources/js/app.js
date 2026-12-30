document.querySelectorAll('[data-password-toggle]').forEach((toggleButton) => {
    const passwordInput = toggleButton.parentElement?.querySelector('input');

    if (!(passwordInput instanceof HTMLInputElement)) {
        throw new Error('Password visibility toggle must have a password input.');
    }

    const eyeIcon = toggleButton.querySelector('[data-eye-icon]');
    const eyeOffIcon = toggleButton.querySelector('[data-eye-off-icon]');

    if (!(eyeIcon instanceof SVGElement) || !(eyeOffIcon instanceof SVGElement)) {
        throw new Error('Password visibility toggle must have both eye icons.');
    }

    toggleButton.addEventListener('click', () => {
        const isVisible = passwordInput.type === 'password';

        passwordInput.type = isVisible ? 'text' : 'password';
        toggleButton.setAttribute('aria-label', `${isVisible ? 'Hide' : 'Show'} password`);
        toggleButton.setAttribute('aria-pressed', String(isVisible));
        eyeIcon.classList.toggle('hidden', isVisible);
        eyeOffIcon.classList.toggle('hidden', !isVisible);
    });
});

const successMessage = document.querySelector('[data-success-message]');

if (successMessage) {
    setTimeout(() => {
        successMessage.remove();
    }, 2000);
}

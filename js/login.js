document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('gimLoginForm');
    const userInput = document.getElementById('gimUserInput');
    const passInput = document.getElementById('gimPassInput');
    const togglePassBtn = document.getElementById('gimTogglePassBtn');
    const submitBtn = document.getElementById('gimLoginSubmitBtn');
    const jsAlert = document.getElementById('gimJsAlert');

    if (!loginForm) return;

    // Show / Hide Password Toggle
    if (togglePassBtn && passInput) {
        togglePassBtn.addEventListener('click', () => {
            const isPassword = passInput.type === 'password';
            passInput.type = isPassword ? 'text' : 'password';
            togglePassBtn.textContent = isPassword ? 'Hide' : 'Show';
            togglePassBtn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });
    }

    function showError(message) {
        if (!jsAlert) return;
        jsAlert.textContent = message;
        jsAlert.style.display = 'block';
    }

    function clearError() {
        if (!jsAlert) return;
        jsAlert.textContent = '';
        jsAlert.style.display = 'none';
    }

    [userInput, passInput].forEach((input) => {
        if (!input) return;
        input.addEventListener('input', () => {
            input.classList.remove('gim-input-invalid');
            clearError();
        });
    });

    // Form Submit Validation & Loading State
    loginForm.addEventListener('submit', (event) => {
        const usernameOrEmail = userInput ? userInput.value.trim() : '';
        const password = passInput ? passInput.value : '';

        if (!usernameOrEmail) {
            event.preventDefault();
            showError('Please enter your username or email.');
            userInput.classList.add('gim-input-invalid');
            userInput.focus();
            return;
        }

        if (!password) {
            event.preventDefault();
            showError('Please enter your password.');
            passInput.classList.add('gim-input-invalid');
            passInput.focus();
            return;
        }

        clearError();
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Logging in...';
        }
    });
});
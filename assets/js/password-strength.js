// password-strength.js

function checkPasswordStrength() {
    const password = document.getElementById('password').value;
    const container = document.getElementById('passwordStrengthContainer');
    const textContainer = document.getElementById('passwordStrengthText');
    const bar = document.getElementById('passwordStrengthBar');
    const valueText = document.getElementById('passwordStrengthValue');

    const entropyContainer = document.getElementById('passwordEntropyContainer');
    const entropyTextContainer = document.getElementById('passwordEntropyText');
    const entropyBar = document.getElementById('passwordEntropyBar');
    const entropyValueText = document.getElementById('passwordEntropyValue');

    const aiContainer = document.getElementById('passwordAIContainer');
    const aiTextContainer = document.getElementById('passwordAIText');
    const aiBar = document.getElementById('passwordAIBar');
    const aiValueText = document.getElementById('passwordAIValue');

    if (!container || !bar) return;

    if (password.length === 0) {
        container.style.display = 'none';
        if (textContainer) textContainer.style.display = 'none';
        if (entropyContainer) entropyContainer.style.display = 'none';
        if (entropyTextContainer) entropyTextContainer.style.display = 'none';
        if (aiContainer) aiContainer.style.display = 'none';
        if (aiTextContainer) aiTextContainer.style.display = 'none';
        return;
    }

    container.style.display = 'flex';
    if (textContainer) textContainer.style.display = 'block';
    if (entropyContainer) entropyContainer.style.display = 'flex';
    if (entropyTextContainer) entropyTextContainer.style.display = 'block';
    if (aiContainer) aiContainer.style.display = 'flex';
    if (aiTextContainer) aiTextContainer.style.display = 'block';

    let strength = 0;
    let poolSize = 0;

    // Evaluate Length (Max 20 points)
    if (password.length >= 8) {
        strength += 20;
    } else if (password.length > 0) {
        strength += Math.floor(password.length * 2.5);
    }

    // Evaluate Lowercase Letters (20 points)
    if (/[a-z]/.test(password)) {
        strength += 20;
        poolSize += 26;
    }

    // Evaluate Uppercase Letters (20 points)
    if (/[A-Z]/.test(password)) {
        strength += 20;
        poolSize += 26;
    }

    // Evaluate Numbers (20 points)
    if (/[0-9]/.test(password)) {
        strength += 20;
        poolSize += 10;
    }

    // Evaluate Special Characters (20 points)
    if (/[^a-zA-Z0-9]/.test(password)) {
        strength += 20;
        poolSize += 32;
    }

    // Cap at 100
    strength = Math.min(100, strength);

    // Calculate Entropy
    let entropy = 0;
    if (poolSize > 0) {
        entropy = Math.floor(password.length * Math.log2(poolSize));
    }
    const maxEntropy = 120; // 120 bits mapped to 100% width
    let entropyPercent = Math.min(100, Math.floor((entropy / maxEntropy) * 100));

    // Calculate AI Score
    let aiScore = strength;
    if (/(.)\1{2,}/.test(password)) aiScore -= 15;
    if (/(123|abc|qwerty|password|12345)/i.test(password)) aiScore -= 30;
    if (password.length >= 12 && poolSize >= 60) aiScore += 15;
    if (strength === 100 && !/(123|abc|qwerty|password)/i.test(password)) aiScore += 10;
    aiScore = Math.max(0, Math.min(100, aiScore));

    // Update UI Elements
    bar.style.width = strength + '%';
    bar.setAttribute('aria-valuenow', strength);
    if (valueText) {
        valueText.innerText = strength;
    }

    // Update Color based on strength score
    bar.classList.remove('bg-danger', 'bg-warning', 'bg-info', 'bg-success');
    if (strength <= 30) {
        bar.classList.add('bg-danger'); // Weak (Red)
    } else if (strength <= 50) {
        bar.classList.add('bg-warning'); // Fair (Orange/Yellow)
    } else if (strength <= 70) {
        bar.classList.add('bg-info'); // Good (Blue)
    } else {
        bar.classList.add('bg-success'); // Strong (Green)
    }

    // Update UI Elements - Entropy
    if (entropyBar && entropyValueText) {
        entropyBar.style.width = entropyPercent + '%';
        entropyBar.setAttribute('aria-valuenow', entropyPercent);
        entropyValueText.innerText = entropy;
        
        entropyBar.classList.remove('bg-info', 'bg-danger', 'bg-warning', 'bg-success');
        if (entropyPercent <= 30) entropyBar.classList.add('bg-danger');
        else if (entropyPercent <= 50) entropyBar.classList.add('bg-warning');
        else if (entropyPercent <= 70) entropyBar.classList.add('bg-info');
        else entropyBar.classList.add('bg-success');
    }

    // Update UI Elements - AI Score
    if (aiBar && aiValueText) {
        aiBar.style.width = aiScore + '%';
        aiBar.setAttribute('aria-valuenow', aiScore);
        aiValueText.innerText = aiScore;
        
        aiBar.classList.remove('bg-purple', 'bg-danger', 'bg-warning', 'bg-info', 'bg-success');
        if (aiScore <= 30) aiBar.classList.add('bg-danger');
        else if (aiScore <= 50) aiBar.classList.add('bg-warning');
        else if (aiScore <= 80) aiBar.classList.add('bg-info');
        else aiBar.classList.add('bg-success');
    }
}

// Bind password strength checker to the input event
document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('input', checkPasswordStrength);
    }
});

// Original functions from the previous implementation
window.chooseCustomPassword = function () {
    const passInput = document.getElementById('password');
    passInput.focus();
    passInput.value = '';
    checkPasswordStrength();
};

window.generateStrongPassword = function () {
    // Generate a secure 16-character password
    const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+~`|}{[]:;?><,./-=";
    let retVal = "";
    for (let i = 0, n = charset.length; i < 16; ++i) {
        retVal += charset.charAt(Math.floor(Math.random() * n));
    }

    const passInput = document.getElementById('password');
    passInput.value = retVal;
    passInput.type = 'text';
    checkPasswordStrength();

    const toggleIcon = document.getElementById('togglePasswordIcon');
    if (toggleIcon) {
        toggleIcon.classList.remove('bi-eye-slash');
        toggleIcon.classList.add('bi-eye');
    }

    // Hide password after 3 seconds
    setTimeout(() => {
        passInput.type = 'password';
        if (toggleIcon) {
            toggleIcon.classList.remove('bi-eye');
            toggleIcon.classList.add('bi-eye-slash');
        }
    }, 3000);
};

// Bind preview event on dropdown button
document.addEventListener('DOMContentLoaded', function () {
    const suggestBtn = document.getElementById('passwordSuggestBtn');
    if (suggestBtn) {
        suggestBtn.addEventListener('click', function () {
            const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+~`|}{[]:;?><,./-=";
            let preview = "";
            for (let i = 0, n = charset.length; i < 16; ++i) {
                preview += charset.charAt(Math.floor(Math.random() * n));
            }

            const previewEl = document.getElementById('strongPasswordPreview');
            if (previewEl) {
                previewEl.innerText = preview;
            }

            const useStrongBtn = document.querySelector('a[onclick="generateStrongPassword()"]');
            if (useStrongBtn) {
                useStrongBtn.onclick = function () {
                    const passInput = document.getElementById('password');
                    passInput.value = preview;
                    passInput.type = 'text';
                    checkPasswordStrength();
                    
                    // Reset visibility toggle icon if present
                    const toggleIcon = document.getElementById('togglePasswordIcon');
                    if (toggleIcon) {
                        toggleIcon.classList.remove('bi-eye-slash');
                        toggleIcon.classList.add('bi-eye');
                    }

                    setTimeout(() => { 
                        passInput.type = 'password'; 
                        if (toggleIcon) {
                            toggleIcon.classList.remove('bi-eye');
                            toggleIcon.classList.add('bi-eye-slash');
                        }
                    }, 3000);
                };
            }
        });
    }

    // Toggle password visibility
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const toggleIcon = document.getElementById('togglePasswordIcon');
    const passInput = document.getElementById('password');

    if (toggleBtn && toggleIcon && passInput) {
        toggleBtn.addEventListener('click', function () {
            if (passInput.type === 'password') {
                passInput.type = 'text';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            } else {
                passInput.type = 'password';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            }
        });
    }
});

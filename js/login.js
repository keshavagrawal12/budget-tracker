let isLogin = INIT_IS_LOGIN;

const formTitle = document.getElementById('form-title');
const formSubtitle = document.getElementById('form-subtitle');
const formAction = document.getElementById('form-action');
const nameGroup = document.getElementById('name-group');
const submitBtn = document.getElementById('submit-btn');
const switchText = document.getElementById('switch-text');
const switchLink = document.querySelector('.auth-switch a');
const nameInput = document.getElementById('name');

function updateUI() {
    if (isLogin) {
        formTitle.textContent = "Welcome Back";
        formSubtitle.textContent = "Enter your details to access your account.";
        formAction.value = "login";
        nameGroup.classList.add('hidden');
        nameInput.removeAttribute('required');
        submitBtn.textContent = "Login to Account";
        switchText.textContent = "Don't have an account?";
        switchLink.textContent = "Register instead";
    } else {
        formTitle.textContent = "Create Account";
        formSubtitle.textContent = "Start tracking your personal finances.";
        formAction.value = "register";
        nameGroup.classList.remove('hidden');
        nameInput.setAttribute('required', 'required');
        submitBtn.textContent = "Create Free Account";
        switchText.textContent = "Already have an account?";
        switchLink.textContent = "Login instead";
    }
}

function toggleForm() {
    isLogin = !isLogin;
    updateUI();
}

// Setup initial UI
if (!isLogin && INIT_SUCCESS_MSG !== "") {
    // Force revert to login if registration was successful
    isLogin = true;
}
updateUI();

// Basic client side validation
const authForm = document.getElementById('auth-form');
if (authForm) {
    authForm.addEventListener('submit', function(e) {
        const pwd = document.getElementById('password').value;
        if (!isLogin && pwd.length < 6) {
            e.preventDefault();
            alert('Password must be at least 6 characters long.');
        }
    });
}

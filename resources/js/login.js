import Alpine from 'alpinejs';

Alpine.data('loginPage', () => ({
    isSignIn: true,
    init() {
        if (window.location.hash === '#signUp') {
            this.isSignIn = false;
        }
    },
    toggleForm(showSignIn) {
        this.isSignIn = showSignIn;
        window.location.hash = showSignIn ? 'signIn' : 'signUp';
    },
}));

Alpine.data('loginForm', (initialEmail = '') => ({
    email: initialEmail,
    password: '',
    showPassword: false,
    get emailInvalid() {
        return this.email && !/^\S+@\S+\.\S+$/.test(this.email);
    },
    get passwordInvalid() {
        return this.password && this.password.length < 8;
    },
    togglePassword() {
        this.showPassword = !this.showPassword;
    },
}));

Alpine.data('registerForm', (initialUsername = '', initialEmail = '') => ({
    username: initialUsername,
    email: initialEmail,
    password: '',
    confirmPassword: '',
    showPassword: false,
    showPasswordConfirm: false,
    get usernameInvalid() {
        return this.username && (this.username.length < 3 || this.username.length > 20);
    },
    get emailInvalid() {
        return this.email && !/^\S+@\S+\.\S+$/.test(this.email);
    },
    get passwordInvalid() {
        return this.password && this.password.length < 8;
    },
    get confirmInvalid() {
        return this.confirmPassword && this.confirmPassword !== this.password;
    },
    togglePassword() {
        this.showPassword = !this.showPassword;
    },
    togglePasswordConfirm() {
        this.showPasswordConfirm = !this.showPasswordConfirm;
    },
}));

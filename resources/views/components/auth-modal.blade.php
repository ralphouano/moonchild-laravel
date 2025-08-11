<!-- Authentication Modal -->
<div class="modal fade" id="cartAuthModal" tabindex="-1" aria-labelledby="cartAuthModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content auth-card">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">×</button>
                <div class="auth-header">
                    <img src="{{ asset('assets/images/bl-moonchild-logo.png') }}" alt="Moonchild Logo" class="auth-logo">
                    <h1 id="modalTitle">Welcome Back</h1>
                    <p id="modalSubtitle">Sign in to your Moonchild account</p>
                </div>
            </div>
            <div class="modal-body">
                <!-- Login Form -->
                <div id="loginForm" class="auth-form-container active" style="display: block !important;">
                    <div id="authMessage" class="alert alert-danger d-none" role="alert">
                        <i class="fa-solid fa-exclamation-circle"></i>
                        <span id="authMessageText"></span>
                        <button id="resendVerificationBtn" type="button" class="btn btn-link p-0 d-none" style="font-size:0.9em;">Resend Verification Email</button>
                    </div>

                    <form id="cartLoginForm" method="POST" class="auth-form" autocomplete="off">
                        @csrf
                        <input type="hidden" name="action" value="login">

                        <div class="form-group">
                            <label for="cartLoginEmail">Email Address <span class="required">*</span></label>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-envelope"></i></span>
                                <input type="email" id="cartLoginEmail" name="email" class="form-control" required 
                                       placeholder="Enter your email address" 
                                       aria-describedby="cartLoginEmailError"
                                       autocomplete="email">
                            </div>
                            <span class="error-text d-none" id="cartLoginEmailError" role="alert"></span>
                        </div>

                        <div class="form-group">
                            <label for="cartLoginPassword">Password <span class="required">*</span></label>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" id="cartLoginPassword" name="password" class="form-control" required 
                                       placeholder="Enter your password" 
                                       aria-describedby="cartLoginPasswordError"
                                       autocomplete="current-password">
                                <button type="button" class="toggle-password" aria-label="Toggle password visibility">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                            <span class="error-text d-none" id="cartLoginPasswordError" role="alert"></span>
                        </div>

                        <div class="form-options d-flex justify-content-between align-items-center">
                            <label class="checkbox-container">
                                <input type="checkbox" name="remember" id="rememberMe">
                                <span class="checkmark"></span>
                                Remember me
                            </label>
                            <a href="#" class="forgot-password">Forgot Password?</a>
                        </div>

                        <button type="submit" class="auth-button w-100" id="loginSubmitBtn">
                            <span class="btn-text">Sign In</span>
                            <span class="btn-loading d-none">
                                <i class="fas fa-spinner fa-spin"></i> Signing In...
                            </span>
                        </button>

                        <div class="auth-links text-center mt-3">
                            <p>Don't have an account? <a href="#" class="switch-form" data-form="register">Create Account</a></p>
                        </div>
                    </form>
                </div>

                <!-- Register Form -->
                <div id="registerForm" class="auth-form-container" style="display: none !important;">
                    <div id="authMessageRegister" class="alert alert-danger d-none" role="alert">
                        <i class="fa-solid fa-exclamation-circle"></i>
                        <span id="authMessageTextRegister"></span>
                    </div>

                    <form id="cartRegisterForm" method="POST" class="auth-form two-column" autocomplete="off">
                        @csrf
                        <input type="hidden" name="action" value="register">

                        <div class="form-group">
                            <label for="cartRegisterFirstName">First Name</label>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-user"></i></span>
                                <input type="text" id="cartRegisterFirstName" name="first_name" class="form-control" required>
                            </div>
                            <span class="error-text d-none" id="cartRegisterFirstNameError"></span>
                        </div>
                        <div class="form-group">
                            <label for="cartRegisterLastName">Last Name</label>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-user"></i></span>
                                <input type="text" id="cartRegisterLastName" name="last_name" class="form-control" required>
                            </div>
                            <span class="error-text d-none" id="cartRegisterLastNameError"></span>
                        </div>
                        <div class="form-group">
                            <label for="cartRegisterCountry">Country</label>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-globe"></i></span>
                                <select id="cartRegisterCountry" name="country" class="form-control" required>
                                    <option value="">Select Country</option>
                                </select>
                            </div>
                            <span class="error-text d-none" id="cartRegisterCountryError"></span>
                        </div>
                        <div class="form-group">
                            <label for="cartRegisterState">State/Province</label>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-map"></i></span>
                                <select id="cartRegisterState" name="state" class="form-control" required>
                                    <option value="">Select State/Province</option>
                                </select>
                            </div>
                            <span class="error-text d-none" id="cartRegisterStateError"></span>
                        </div>
                        <div class="form-group">
                            <label for="cartRegisterCity">City</label>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-city"></i></span>
                                <select id="cartRegisterCity" name="city" class="form-control" required>
                                    <option value="">Select City</option>
                                </select>
                            </div>
                            <span class="error-text d-none" id="cartRegisterCityError"></span>
                        </div>
                        <div class="form-group">
                            <label for="cartRegisterPhoneNumber">Phone Number</label>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-phone"></i></span>
                                <input type="text" id="cartRegisterPhoneNumber" name="phone_number" class="form-control">
                            </div>
                            <span class="error-text d-none" id="cartRegisterPhoneNumberError"></span>
                        </div>
                        <div class="form-group">
                            <label for="cartRegisterPostalCode">Postal Code</label>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-location-crosshairs"></i></span>
                                <input type="text" id="cartRegisterPostalCode" name="postal_code" class="form-control" required>
                            </div>
                            <span class="error-text d-none" id="cartRegisterPostalCodeError"></span>
                        </div>
                        <div class="form-group full-width">
                            <label for="cartRegisterAddress">Address</label>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-location-dot"></i></span>
                                <input type="text" id="cartRegisterAddress" name="address" class="form-control" required>
                            </div>
                            <span class="error-text d-none" id="cartRegisterAddressError"></span>
                        </div>
                        <div class="form-group full-width">
                            <label for="cartRegisterEmail">Email Address</label>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-envelope"></i></span>
                                <input type="email" id="cartRegisterEmail" name="email" class="form-control" required>
                            </div>
                            <span class="error-text d-none" id="cartRegisterEmailError"></span>
                        </div>
                        <div class="form-group">
                            <label for="cartRegisterPassword">Password</label>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" id="cartRegisterPassword" name="password" class="form-control" required>
                                <button type="button" class="toggle-password" aria-label="Toggle password visibility">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength-meter mt-2">
                                <div class="strength-bar">
                                    <div class="strength-fill" id="strengthFill"></div>
                                </div>
                                <div class="strength-text" id="strengthText">Password strength</div>
                            </div>
                            <span class="error-text d-none" id="cartRegisterPasswordError"></span>
                        </div>
                        <div class="form-group">
                            <label for="cartRegisterConfirmPassword">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" id="cartRegisterConfirmPassword" name="confirm_password" class="form-control" required>
                                <button type="button" class="toggle-password" aria-label="Toggle password visibility">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength-meter mt-2">
                                <div class="strength-bar">
                                    <div class="strength-fill" id="confirmStrengthFill"></div>
                                </div>
                                <div class="strength-text" id="confirmStrengthText">Password strength</div>
                                <div class="strength-text text-danger" id="confirmPasswordMatchText" style="display:none;">Passwords do not match</div>
                            </div>
                            <span class="error-text d-none" id="cartRegisterConfirmPasswordError"></span>
                        </div>
                        <div class="form-group full-width">
                            <button type="submit" class="auth-button w-100" id="registerSubmitBtn">
                                <span class="btn-text">Create Account</span>
                                <span class="btn-loading d-none">
                                    <i class="fas fa-spinner fa-spin"></i> Creating Account...
                                </span>
                            </button>
                        <div class="auth-links text-center mt-3">
                            <p>Already have an account? <a href="#" class="switch-form" data-form="login">Sign In</a></p>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Email Verification Notice -->
                <div id="verifyEmailForm" class="auth-form-container" style="display: none !important;">
                    <div class="auth-header">
                        <h1>Email Verification Required</h1>
                        <p>We've sent a verification link to <span id="verifyEmailAddress"></span>.<br>
                        Please check your inbox and click the link to activate your account.</p>
                    </div>
                    <div class="form-group full-width text-center">
                        <button id="resendVerificationAfterRegisterBtn" class="auth-button w-100" type="button">Resend Verification Email</button>
                        <div id="verifyEmailMessage" class="alert d-none mt-2" role="alert"></div>
                    </div>
                    <div class="auth-links text-center mt-3">
                        <p>Already verified? <a href="#" class="switch-form" data-form="login">Sign In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@push('styles')
<style>
/* Import exact auth modal styles from homepage */
#cartAuthModal .modal-backdrop,
#authModal .modal-backdrop {
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    background-color: rgba(0, 0, 0, 0.6) !important;
    z-index: 9998 !important;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
}

#cartAuthModal,
#authModal {
    z-index: 9999 !important;
}

#cartAuthModal .modal-dialog,
#authModal .modal-dialog {
    z-index: 10000 !important;
}

#cartAuthModal .modal-content,
#authModal .modal-content {
    border: none;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 246, 253, 0.95) 100%);
    z-index: 10001 !important;
}

.auth-card {
    max-width: 480px;
    margin: 2rem auto;
    position: relative;
}

.modal-header {
    border: 0 !important;
    position: relative !important;
    z-index: 10003 !important;
    padding: 0 !important;
}

.auth-header {
    text-align: center;
    padding: 3rem 2rem 2rem;
    background: linear-gradient(135deg, #f4005e 0%, #b70d76 50%, #4b0082 100%) !important;
    color: white !important;
    position: relative;
    overflow: hidden;
    width: 100%;
    border-radius: 25px 25px 0 0;
    z-index: 10003 !important;
}

.auth-header::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    animation: shimmer 3s ease-in-out infinite;
}

.auth-logo {
    width: 60px;
    height: 60px;
    margin-bottom: 1.5rem;
    border-radius: 50%;
    padding: 10px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.auth-header h1 {
    font-size: 2.2rem;
    font-weight: 700;
    margin: 0 0 0.5rem 0;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    letter-spacing: 1px;
    color: white !important;
    background: none !important;
    -webkit-text-fill-color: white !important;
}

.auth-header p {
    font-size: 1rem;
    opacity: 0.9;
    margin: 0;
    font-weight: 300;
    color: white !important;
}

.btn-close {
    position: absolute !important;
    top: 1.5rem !important;
    right: 1.5rem !important;
    background: rgba(255, 255, 255, 0.9) !important;
    border: 2px solid rgba(255, 255, 255, 0.3) !important;
    color: #f4005e !important;
    width: 45px !important;
    height: 45px !important;
    border-radius: 50% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 1.4rem !important;
    font-weight: bold !important;
    transition: all 0.3s ease !important;
    z-index: 10004 !important;
    cursor: pointer !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2) !important;
}

.btn-close:hover {
    background: rgba(255, 255, 255, 1) !important;
    border-color: #f4005e !important;
    transform: rotate(90deg) scale(1.1) !important;
    box-shadow: 0 6px 20px rgba(244, 0, 94, 0.3) !important;
}



.modal-body {
    padding: 2.5rem;
    background: rgba(255, 255, 255, 0.95);
    position: relative !important;
    z-index: 10002 !important;
    pointer-events: auto !important;
}

.form-group {
    margin-bottom: 2rem;
    position: relative;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #4a4a6a;
    margin-bottom: 0.75rem;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.required {
    color: #f4005e;
    margin-left: 0.25rem;
}

.input-group {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 1.25rem;
    top: 50%;
    transform: translateY(-50%);
    color: #9b9bb7;
    font-size: 1.1rem;
    z-index: 10;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.form-control {
    width: 100%;
    padding: 1.25rem 1.25rem 1.25rem 3.5rem;
    border: 2px solid #e8e8f3;
    border-radius: 15px;
    font-size: 1rem;
    line-height: 1.5;
    background: rgba(248, 249, 250, 0.8);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    color: #2d3748;
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
}

.form-control:focus {
    outline: none;
    border-color: #f4005e;
    background: rgba(255, 255, 255, 0.95);
    box-shadow: 0 0 0 4px rgba(244, 0, 94, 0.1);
    transform: translateY(-2px);
}

.form-control:focus + .input-icon {
    color: #f4005e;
    transform: translateY(-50%) scale(1.1);
}

.toggle-password {
    position: absolute;
    right: 1.25rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #9b9bb7;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 10;
}

.toggle-password:hover {
    color: #f4005e;
    transform: translateY(-50%) scale(1.1);
}

.auth-button {
    background: linear-gradient(135deg, #f4005e 0%, #b70d76 50%, #8e0a64 100%);
    border: none;
    color: white;
    padding: 1.25rem 2rem;
    border-radius: 15px;
    font-size: 1.1rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(244, 0, 94, 0.3);
}

.auth-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(244, 0, 94, 0.4);
    background: linear-gradient(135deg, #b70d76 0%, #f4005e 50%, #ff1a75 100%);
}

.auth-button:active {
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(244, 0, 94, 0.3);
}

.verification-popup {
    border-radius: 20px !important;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15) !important;
}

.verification-confirm-btn {
    background: linear-gradient(135deg, #f4005e, #b70d76) !important;
    border: none !important;
    border-radius: 12px !important;
    padding: 12px 24px !important;
    font-weight: 600 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    transition: all 0.3s ease !important;
}

.verification-confirm-btn:hover {
    background: linear-gradient(135deg, #b70d76, #f4005e) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 25px rgba(244, 0, 94, 0.3) !important;
}

@keyframes shimmer {
    0%, 100% { transform: rotate(0deg); }
    50% { transform: rotate(180deg); }
}

/* Enhanced Form Container */
.auth-form-container {
    display: none !important;
    opacity: 0;
    transform: translateX(20px);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.auth-form-container.active {
    display: block !important;
    opacity: 1;
    transform: translateX(0);
    animation: formSlideIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
}

@keyframes formSlideIn {
    0% {
        opacity: 0;
        transform: translateX(30px) scale(0.95);
    }
    100% {
        opacity: 1;
        transform: translateX(0) scale(1);
    }
}

/* Form Styling */
.auth-form {
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
}

.auth-form.two-column {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.2rem 1.5rem;
}

.auth-form.two-column .form-group.full-width {
    grid-column: 1 / -1;
}

/* Better responsive grid */
@media (max-width: 768px) {
    .auth-form.two-column {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .auth-form.two-column .form-group.full-width {
        grid-column: 1;
    }
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.form-group label {
    color: #4b0082;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.1rem;
}

.required {
    color: #dc3545;
    font-weight: 700;
}

/* Enhanced Input Group */
.input-group {
    position: relative;
    display: flex;
    align-items: center;
    margin-bottom: 0.5rem;
}

.input-group .input-icon {
    position: absolute;
    left: 1.2rem;
    top: 50%;
    transform: translateY(-50%);
    color: #f4005e;
    font-size: 1.1rem;
    z-index: 10;
    transition: all 0.3s ease;
}

.input-group input.form-control,
.input-group select.form-control {
    width: 100%;
    padding: 1rem 2.5rem 1rem 3rem;
    border: 2px solid #e8e2f3;
    border-radius: 16px;
    font-size: 1rem;
    background: rgba(250, 248, 253, 0.7);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 2px 8px rgba(244, 0, 94, 0.05);
    backdrop-filter: blur(10px);
    font-weight: 500;
}

.input-group input.form-control:focus,
.input-group select.form-control:focus {
    border-color: #f4005e;
    background: rgba(255, 255, 255, 0.95);
    outline: none;
    box-shadow: 
        0 0 0 4px rgba(244, 0, 94, 0.15),
        0 8px 25px rgba(244, 0, 94, 0.1);
    transform: translateY(-2px);
}

.input-group input.form-control:focus + .input-icon,
.input-group select.form-control:focus + .input-icon {
    color: #b70d76;
    transform: translateY(-50%) scale(1.1);
}

.input-group input.form-control:hover,
.input-group select.form-control:hover {
    border-color: #d63384;
    background: rgba(255, 255, 255, 0.8);
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(244, 0, 94, 0.08);
}

/* Toggle Password */
.input-group .toggle-password {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    color: #684d9a;
    cursor: pointer;
    z-index: 2;
    font-size: 1.1rem;
    padding: 0.2rem;
    border-radius: 50%;
    transition: background 0.2s, color 0.2s;
}

.input-group .toggle-password:hover {
    color: #f4005e;
    background: rgba(244,0,94,0.08);
}

/* Checkbox */
.checkbox-container {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.95rem;
    color: #684d9a;
    cursor: pointer;
}

.checkbox-container input {
    display: none;
}

.checkbox-container .checkmark {
    width: 18px;
    height: 18px;
    border: 2px solid #beb3d5;
    border-radius: 5px;
    background: #fff;
    position: relative;
    transition: border 0.2s, background 0.2s;
}

.checkbox-container input:checked + .checkmark {
    background: #f4005e;
    border-color: #f4005e;
}

.checkbox-container input:checked + .checkmark:after {
    content: '\f00c';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    color: #fff;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 0.8rem;
}

/* Form Options */
.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: -0.2rem;
    font-size: 0.8rem;
}

.forgot-password {
    color: #f4005e;
    font-weight: 500;
    transition: all 0.3s ease;
}

.forgot-password:hover {
    color: #b70d76;
    text-decoration: underline;
}

/* Enhanced Submit Button */
.auth-button {
    background: linear-gradient(135deg, #f4005e 0%, #b70d76 50%, #8e44ad 100%);
    color: #fff;
    padding: 1.1rem 2rem;
    border-radius: 16px;
    font-weight: 700;
    font-size: 1.1rem;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 1px;
    border: none;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 
        0 8px 25px rgba(244, 0, 94, 0.25),
        0 4px 12px rgba(0, 0, 0, 0.1);
    margin-top: 1rem;
    position: relative;
    overflow: hidden;
    cursor: pointer;
}

/* Button shine effect */
.auth-button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.auth-button:hover::before {
    left: 100%;
}

.auth-button:hover {
    background: linear-gradient(135deg, #b70d76 0%, #f4005e 50%, #4b0082 100%);
    transform: translateY(-3px) scale(1.02);
    box-shadow: 
        0 15px 35px rgba(244, 0, 94, 0.35),
        0 8px 20px rgba(0, 0, 0, 0.15);
}

.auth-button:active {
    transform: translateY(-1px) scale(0.98);
    box-shadow: 
        0 5px 15px rgba(244, 0, 94, 0.25),
        0 2px 8px rgba(0, 0, 0, 0.1);
}

.auth-button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
    background: linear-gradient(135deg, #6c757d, #495057);
    box-shadow: 0 2px 8px rgba(108, 117, 125, 0.2);
}

.auth-button:disabled:hover {
    transform: none;
    box-shadow: 0 2px 8px rgba(108, 117, 125, 0.2);
}

/* Auth Links */
.auth-links {
    text-align: center;
    font-size: 0.95rem;
    color: #684d9a;
    margin-top: 0.7rem;
}

.auth-links a {
    color: #f4005e;
    font-weight: 600;
    transition: color 0.2s;
}

.auth-links a:hover {
    color: #b70d76;
    text-decoration: underline;
}

/* Alerts */
.alert {
    padding: 0.7rem 1.1rem;
    border-radius: 10px;
    margin-bottom: 1rem;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    gap: 0.7rem;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-success {
    background: rgba(40, 167, 69, 0.1);
    color: #155724;
    border: 1px solid #28a745;
}

/* Error States */
.input-error {
    border: 2px solid #dc3545 !important;
    background-color: #fff5f5 !important;
    animation: shake 0.5s ease-in-out;
}

.error-text {
    color: #dc3545;
    font-size: 0.9rem;
    margin-top: 4px;
    display: block;
    font-weight: 500;
    padding: 4px 8px;
    background: rgba(220, 53, 69, 0.1);
    border-radius: 4px;
    border-left: 3px solid #dc3545;
}

/* Success States */
.input-success {
    border: 2px solid #28a745 !important;
    background-color: #f8fff9 !important;
}

.success-text {
    color: #28a745;
    font-size: 0.9rem;
    margin-top: 4px;
    display: block;
    font-weight: 500;
    padding: 4px 8px;
    background: rgba(40, 167, 69, 0.1);
    border-radius: 4px;
    border-left: 3px solid #28a745;
}

/* Shake animation for errors */
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

/* Password Strength Meter */
.password-strength-meter {
    margin-top: 0.5rem;
}

.strength-bar {
    width: 100%;
    height: 4px;
    background-color: #e0e0e0;
    border-radius: 2px;
    overflow: hidden;
    margin-bottom: 0.25rem;
}

.strength-fill {
    height: 100%;
    width: 0%;
    transition: all 0.3s ease;
    border-radius: 2px;
}

.strength-fill.weak {
    width: 25%;
    background-color: #dc3545;
}

.strength-fill.fair {
    width: 50%;
    background-color: #ffc107;
}

.strength-fill.good {
    width: 75%;
    background-color: #17a2b8;
}

.strength-fill.strong {
    width: 100%;
    background-color: #28a745;
}

.strength-text {
    font-size: 0.75rem;
    color: #666;
    text-align: center;
}

/* Loading States */
.btn-loading {
    display: none;
}

.auth-button.loading .btn-text {
    display: none;
}

.auth-button.loading .btn-loading {
    display: inline-block;
}

.auth-button.loading {
    pointer-events: none;
    opacity: 0.8;
    background: linear-gradient(135deg, #6c757d, #495057) !important;
}

/* Loading spinner animation */
.btn-loading i {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Fix z-index layering issues - Complete overhaul */
.modal-backdrop {
    z-index: 1040 !important;
    background-color: rgba(0, 0, 0, 0.6) !important;
    backdrop-filter: blur(4px);
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
}

.modal {
    z-index: 1050 !important;
    pointer-events: none !important;
}

.modal.show {
    pointer-events: auto !important;
}

.modal-dialog {
    z-index: 1055 !important;
    pointer-events: auto !important;
    position: relative;
    margin: 2rem auto;
    transform: translateY(0);
    transition: transform 0.3s ease-out;
}

.modal-content {
    z-index: 1060 !important;
    pointer-events: auto !important;
    position: relative;
    border: none;
    border-radius: 24px;
    overflow: hidden;
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.98);
    box-shadow: 
        0 25px 50px rgba(0, 0, 0, 0.15),
        0 15px 35px rgba(244, 0, 94, 0.1),
        0 5px 15px rgba(0, 0, 0, 0.08);
}

/* Ensure modal shows above everything */
#cartAuthModal {
    z-index: 1055 !important;
    position: fixed !important;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
}

#cartAuthModal.show {
    pointer-events: auto !important;
}

#cartAuthModal .modal-dialog {
    z-index: 1055 !important;
    pointer-events: auto !important;
    margin: 2rem auto;
    max-width: 700px;
    width: calc(100% - 2rem);
}

/* Enhanced modal animations */
#cartAuthModal:not(.show) .modal-dialog {
    transform: translateY(-50px);
    opacity: 0;
}

#cartAuthModal.show .modal-dialog {
    transform: translateY(0);
    opacity: 1;
    animation: modalSlideIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

@keyframes modalSlideIn {
    0% {
        transform: translateY(-50px) scale(0.9);
        opacity: 0;
    }
    100% {
        transform: translateY(0) scale(1);
        opacity: 1;
    }
}

/* Ensure all interactive elements are clickable */
#cartAuthModal input,
#cartAuthModal button,
#cartAuthModal a,
#cartAuthModal select,
#cartAuthModal textarea,
#cartAuthModal .btn-close {
    z-index: 1065 !important;
    pointer-events: auto !important;
    position: relative;
}

/* Force modal content above backdrop */
#cartAuthModal .modal-content,
#cartAuthModal .modal-dialog,
#cartAuthModal .modal-body,
#cartAuthModal .auth-header {
    position: relative !important;
    z-index: 1060 !important;
    pointer-events: auto !important;
}

/* Override Bootstrap modal z-index completely */
#cartAuthModal {
    z-index: 9999 !important;
}

#cartAuthModal .modal-dialog {
    z-index: 10000 !important;
}

#cartAuthModal .modal-content {
    z-index: 10001 !important;
}

#cartAuthModal .modal-body {
    z-index: 10002 !important;
    pointer-events: auto !important;
}

#cartAuthModal .auth-header {
    z-index: 10003 !important;
}

#cartAuthModal .btn-close {
    z-index: 10004 !important;
}

/* Ensure backdrop is behind everything */
#cartAuthModal .modal-backdrop {
    z-index: 9998 !important;
}

/* Animations */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.auth-form-container {
    animation: slideIn 0.3s ease-out;
}

/* Enhanced micro-interactions and transitions */
* {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Floating label effect */
.input-group {
    position: relative;
}

.input-group label {
    position: absolute;
    top: 50%;
    left: 3rem;
    transform: translateY(-50%);
    font-size: 1rem;
    color: #684d9a;
    pointer-events: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 5;
    background: transparent;
    padding: 0 0.5rem;
    opacity: 0;
}

.input-group input:focus + .input-icon + label,
.input-group input:not(:placeholder-shown) + .input-icon + label,
.input-group select:focus + .input-icon + label,
.input-group select:not([value=""]) + .input-icon + label {
    top: 0;
    left: 2rem;
    font-size: 0.75rem;
    color: #f4005e;
    background: linear-gradient(135deg, #ffffff 0%, #faf8fd 100%);
    opacity: 1;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Enhanced loading animation */
.loading-pulse {
    animation: pulse 1.5s ease-in-out infinite alternate;
}

@keyframes pulse {
    0% { opacity: 0.6; }
    100% { opacity: 1; }
}

/* Success and error state animations */
.input-success {
    animation: successPulse 0.6s ease-out;
}

.input-error {
    animation: errorShake 0.6s ease-out;
}

@keyframes successPulse {
    0% { 
        border-color: #28a745;
        box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.4);
    }
    70% { 
        border-color: #28a745;
        box-shadow: 0 0 0 10px rgba(40, 167, 69, 0);
    }
    100% { 
        border-color: #28a745;
        box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
    }
}

@keyframes errorShake {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
    20%, 40%, 60%, 80% { transform: translateX(5px); }
}

/* Advanced button hover effects */
.auth-button {
    position: relative;
    overflow: hidden;
}

.auth-button::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    transition: all 0.6s ease;
    transform: translate(-50%, -50%);
}

.auth-button:active::after {
    width: 300px;
    height: 300px;
}

/* Smooth modal backdrop */
.modal-backdrop {
    transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

/* Enhanced form switching animation */
.auth-form-container {
    transform-origin: center;
}

.auth-form-container.switching-out {
    animation: formSlideOut 0.3s ease-in forwards;
}

.auth-form-container.switching-in {
    animation: formSlideIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) 0.1s forwards;
}

@keyframes formSlideOut {
    0% {
        opacity: 1;
        transform: translateX(0) scale(1);
    }
    100% {
        opacity: 0;
        transform: translateX(-30px) scale(0.95);
    }
}

/* Hover effects for interactive elements */
.switch-form:hover {
    text-decoration: underline;
    transform: translateY(-1px);
}

.forgot-password:hover {
    transform: translateY(-1px);
}

/* Enhanced Responsive Design */
@media (max-width: 767px) {
    .auth-card {
        max-width: 95vw;
        padding: 2rem 1.5rem;
        margin: 1rem;
        border-radius: 20px;
    }
    
    .auth-form.two-column {
        display: flex;
        flex-direction: column;
        gap: 1.2rem;
    }
    
    #cartAuthModal .modal-dialog {
        margin: 1rem;
        width: calc(100% - 2rem);
    }
    
    .auth-header h1 {
        font-size: 1.4rem;
    }
    
    .auth-header p {
        font-size: 0.85rem;
    }

    .auth-button {
        padding: 1rem 1.5rem;
        font-size: 1rem;
    }

    .input-group input.form-control,
    .input-group select.form-control {
        padding: 0.9rem 2.2rem 0.9rem 2.8rem;
        font-size: 0.95rem;
    }
}

@media (max-width: 480px) {
    .auth-card {
        padding: 1.5rem 1rem;
        margin: 0.5rem;
    }
    
    .form-options {
        flex-direction: column;
        gap: 0.8rem;
        align-items: flex-start;
    }

    .auth-header h1 {
        font-size: 1.2rem;
    }

    .btn-close {
        top: 15px;
        right: 15px;
        width: 30px;
        height: 30px;
    }
}

/* Enhanced Modal positioning */
#cartAuthModal .modal-dialog {
    max-width: 700px;
    min-width: 320px;
    width: calc(100% - 4rem);
    margin: 2rem auto;
    border-radius: 24px;
}

@media (max-width: 900px) {
    #cartAuthModal .modal-dialog {
        max-width: 95vw;
        min-width: 0;
        margin: 1rem auto;
        width: calc(100% - 2rem);
    }
    
    .auth-card {
        max-width: 100%;
        min-width: 0;
    }
}

/* Enhanced backdrop blur */
.modal-backdrop {
    backdrop-filter: blur(8px);
    background-color: rgba(0, 0, 0, 0.4) !important;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    z-index: 1040 !important;
}

/* Fallback for browsers that don't support backdrop-filter */
@media screen and (-webkit-min-device-pixel-ratio: 0) {
    .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.6) !important;
    }
}

/* Custom styling for verification popups */
.verification-popup {
    border-radius: 20px !important;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15) !important;
}

.verification-confirm-btn {
    background: linear-gradient(135deg, #f4005e, #b70d76) !important;
    border: none !important;
    border-radius: 12px !important;
    padding: 12px 24px !important;
    font-weight: 600 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    transition: all 0.3s ease !important;
}

.verification-confirm-btn:hover {
    background: linear-gradient(135deg, #b70d76, #f4005e) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 25px rgba(244, 0, 94, 0.3) !important;
}

.verification-cancel-btn {
    border-radius: 12px !important;
    padding: 12px 24px !important;
    font-weight: 600 !important;
    transition: all 0.3s ease !important;
}

.verification-cancel-btn:hover {
    transform: translateY(-1px) !important;
}

/* Loading spinner for verification */
.spinner-border {
    width: 2rem !important;
    height: 2rem !important;
    border-width: 0.25em !important;
}

/* Enhanced alert boxes in verification popups */
.swal2-html-container div[style*="background: linear-gradient"] {
    animation: fadeInUp 0.5s ease-out !important;
}

@keyframes fadeInUp {
    0% {
        opacity: 0;
        transform: translateY(20px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Force close button to be visible and properly positioned */
#cartAuthModal .modal-header {
    position: relative !important;
    z-index: 10003 !important;
}

#cartAuthModal .btn-close {
    position: absolute !important;
    top: 1.5rem !important;
    right: 1.5rem !important;
    z-index: 10004 !important;
    background: rgba(255, 255, 255, 0.95) !important;
    border: 2px solid rgba(244, 0, 94, 0.3) !important;
    color: #f4005e !important;
    width: 45px !important;
    height: 45px !important;
    border-radius: 50% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 2rem !important;
    font-weight: bold !important;
    cursor: pointer !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2) !important;
    opacity: 1 !important;
    visibility: visible !important;
    text-decoration: none !important;
    line-height: 1 !important;
}

#cartAuthModal .btn-close:hover {
    background: rgba(255, 255, 255, 1) !important;
    border-color: #f4005e !important;
    transform: rotate(90deg) scale(1.1) !important;
    box-shadow: 0 6px 20px rgba(244, 0, 94, 0.3) !important;
}

/* Ensure modal content is above backdrop */
#cartAuthModal .modal-content {
    position: relative !important;
    z-index: 10001 !important;
}

#cartAuthModal .modal-dialog {
    position: relative !important;
    z-index: 10000 !important;
}

/* Position close button relative to modal-content for better visibility */
#cartAuthModal .modal-content {
    position: relative !important;
}

#cartAuthModal .btn-close {
    position: absolute !important;
    top: 1.5rem !important;
    right: 1.5rem !important;
    z-index: 10004 !important;
}

/* Ensure SweetAlert appears above the modal */
.swal2-container {
    z-index: 99999 !important;
}
.swal2-popup {
    z-index: 100000 !important;
}
.swal2-backdrop-show {
    z-index: 99998 !important;
}
/* Force SweetAlert to be on top of everything */
body .swal2-container {
    z-index: 99999 !important;
}
body .swal2-popup {
    z-index: 100000 !important;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeAuthModal();
});

function initializeAuthModal() {
    console.log('Initializing auth modal...');
    
    // Location data for dropdowns
    const locationData = {
        'United States': {
            'California': ['Los Angeles', 'San Francisco', 'San Diego'],
            'New York': ['New York City', 'Buffalo', 'Rochester'],
            'Texas': ['Houston', 'Dallas', 'Austin']
        },
        'Canada': {
            'Ontario': ['Toronto', 'Ottawa', 'Hamilton'],
            'Quebec': ['Montreal', 'Quebec City', 'Laval'],
            'British Columbia': ['Vancouver', 'Victoria', 'Richmond']
        },
        'Philippines': {
            'Metro Manila': ['Quezon City', 'Manila', 'Makati'],
            'Cebu': ['Cebu City', 'Mandaue', 'Lapu-Lapu'],
            'Davao': ['Davao City', 'Tagum', 'Panabo']
        }
    };

    const modalElement = document.getElementById('cartAuthModal');
    if (!modalElement) {
        console.error('Modal element not found!');
        return;
    }
    
    console.log('Modal element found:', modalElement);

    // Initialize Bootstrap modal with enhanced settings
    let modal;
    try {
        // Ensure modal is in body and has proper structure
        if (modalElement.parentNode !== document.body) {
        document.body.appendChild(modalElement);
        }
        
        // Set explicit z-index and positioning
        modalElement.style.zIndex = '1055';
        modalElement.style.position = 'fixed';
        
        modal = new bootstrap.Modal(modalElement, {
            backdrop: 'static', // Prevent closing on backdrop click
            keyboard: true,
            focus: true,
            scroll: false
        });
        
        console.log('Modal initialized successfully:', modal);
        
        // Additional event handlers for better UX
        modalElement.addEventListener('show.bs.modal', function() {
            // Ensure proper z-index on show
            this.style.zIndex = '1055';
            document.body.style.paddingRight = '0px'; // Prevent layout shift
        });
        
        modalElement.addEventListener('shown.bs.modal', function() {
            // Focus first input
            const firstInput = this.querySelector('input:not([type="hidden"]):not(:disabled)');
            if (firstInput) {
                setTimeout(() => firstInput.focus(), 100);
            }
        });
        
        modalElement.addEventListener('hide.bs.modal', function() {
            // Clean up any form data
            resetForm();
        });
        
    } catch (error) {
        console.error('Failed to initialize modal:', error);
        return;
    }

    // Get form elements
    const loginForm = document.getElementById('cartLoginForm');
    const registerForm = document.getElementById('cartRegisterForm');
    const loginFormContainer = document.getElementById('loginForm');
    const registerFormContainer = document.getElementById('registerForm');
    const verifyEmailFormContainer = document.getElementById('verifyEmailForm');
    const switchButtons = document.querySelectorAll('.switch-form');

    // Form switching functionality
    switchButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            
            const formToShow = button.dataset.form;
            console.log('Switching to form:', formToShow);

            // Hide all forms first
            loginFormContainer.classList.remove('active');
            loginFormContainer.style.display = 'none';
            registerFormContainer.classList.remove('active');
            registerFormContainer.style.display = 'none';
            verifyEmailFormContainer.classList.remove('active');
            verifyEmailFormContainer.style.display = 'none';

            // Show and activate the target form
            if (formToShow === 'login') {
                loginFormContainer.classList.add('active');
                loginFormContainer.style.display = 'block';
                document.getElementById('modalTitle').textContent = 'Welcome Back';
                document.getElementById('modalSubtitle').textContent = 'Sign in to your Moonchild account';
            } else if (formToShow === 'register') {
                registerFormContainer.classList.add('active');
                registerFormContainer.style.display = 'block';
                document.getElementById('modalTitle').textContent = 'Create Account';
                document.getElementById('modalSubtitle').textContent = 'Join Moonchild today';
            }

            resetForm();
        });
    });

    // Password visibility toggle
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', () => {
            const inputGroup = button.closest('.input-group');
            const input = inputGroup.querySelector('input');
            const icon = button.querySelector('i');

            input.type = input.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    });

    // Handle login form submission
    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        e.stopPropagation();
        
        const submitBtn = document.getElementById('loginSubmitBtn');
        setLoadingState(submitBtn, true);
        clearErrors();

        const formData = new FormData(loginForm);

        try {
            const response = await fetch('{{ route("auth.login") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            const result = await response.json();

            if (result.status === 'success') {
                await Swal.fire({
                    icon: 'success',
                    title: 'Login Successful!',
                    text: 'Welcome back to Moonchild.',
                    timer: 1200,
                    showConfirmButton: false
                });
                
                modal.hide();
                window.location.href = result.redirect || '{{ route("home") }}';
            } else {
                if (result.fields) {
                    displayFieldErrors(result.fields);
                }
                
                if (result.requires_verification) {
                    // Show email verification prompt with enhanced styling
                    const verificationResult = await Swal.fire({
                        icon: 'warning',
                        title: 'Email Verification Required',
                        html: `
                            <div style="text-align: center; padding: 1rem;">
                                <div style="background: linear-gradient(135deg, #fff3cd, #ffeaa7); padding: 1.5rem; border-radius: 12px; margin-bottom: 1rem; border-left: 4px solid #f4005e;">
                                    <h4 style="color: #856404; margin: 0 0 0.5rem 0; font-weight: 600;">Account Not Verified</h4>
                                    <p style="color: #856404; margin: 0; font-size: 0.95rem;">Your email address <strong style="color: #f4005e;">${result.user_email || document.getElementById('cartLoginEmail').value}</strong> needs to be verified before you can sign in.</p>
                                </div>
                                <p style="color: #666; margin: 0.5rem 0;">Please check your inbox and spam folder for the verification email, or request a new one below.</p>
                            </div>
                        `,
                        showCancelButton: true,
                        confirmButtonText: '<i class="fa-solid fa-paper-plane"></i> Resend Verification Email',
                        cancelButtonText: '<i class="fa-solid fa-times"></i> Cancel',
                        confirmButtonColor: '#f4005e',
                        cancelButtonColor: '#6c757d',
                        width: '500px',
                        customClass: {
                            popup: 'verification-popup',
                            confirmButton: 'verification-confirm-btn',
                            cancelButton: 'verification-cancel-btn'
                        }
                    });
                    
                    if (verificationResult.isConfirmed) {
                        const email = result.user_email || document.getElementById('cartLoginEmail').value;
                        await resendVerificationEmail(email);
                    }
                } else {
                await Swal.fire({
                    icon: 'error',
                    title: 'Login Failed',
                    text: result.message || 'An unexpected error occurred. Please try again.'
                });
                }
            }
        } catch (error) {
            console.error('Login error:', error);
            await Swal.fire({
                icon: 'error',
                title: 'Login Error',
                text: 'An unexpected error occurred. Please try again.'
            });
        } finally {
            setLoadingState(submitBtn, false);
            // Re-enable modal interaction
            modalElement.style.pointerEvents = 'auto';
        }
    });

    // Handle registration form submission
    registerForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        e.stopPropagation();
        
        const submitBtn = document.getElementById('registerSubmitBtn');
        setLoadingState(submitBtn, true);
        clearErrors();

        const formData = new FormData(registerForm);

        try {
            const response = await fetch('{{ route("auth.register") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            const result = await response.json();

            if (result.status === 'success') {
                await Swal.fire({
                    icon: 'success',
                    title: 'Registration Successful!',
                    text: 'Please check your email to verify your account.'
                });
                
                showVerifyEmailForm(result.user_email);
            } else {
                if (result.fields) {
                    displayFieldErrors(result.fields);
                }
                
                await Swal.fire({
                    icon: 'error',
                    title: 'Registration Failed',
                    text: result.message || 'An unexpected error occurred. Please try again.'
                });
            }
        } catch (error) {
            console.error('Registration error:', error);
            await Swal.fire({
                icon: 'error',
                title: 'Registration Error',
                text: 'An unexpected error occurred. Please try again.'
            });
        } finally {
            setLoadingState(submitBtn, false);
            // Re-enable modal interaction
            modalElement.style.pointerEvents = 'auto';
        }
    });

    // Resend verification email handlers
    document.getElementById('resendVerificationBtn').addEventListener('click', () => {
        resendVerificationEmail(document.getElementById('cartLoginEmail').value);
    });

    document.getElementById('resendVerificationAfterRegisterBtn').addEventListener('click', () => {
        resendVerificationEmail(document.getElementById('verifyEmailAddress').textContent);
    });

    // Dynamic location dropdowns
    populateLocationDropdowns();

    // Real-time email validation
    const loginEmail = document.getElementById('cartLoginEmail');
    if (loginEmail) {
        loginEmail.addEventListener('blur', function() {
            validateEmail(this.value, 'cartLoginEmail');
        });
    }

    // Password strength monitoring
    const registerPassword = document.getElementById('cartRegisterPassword');
    if (registerPassword) {
        registerPassword.addEventListener('input', function() {
            checkPasswordStrength(this.value);
        });
    }

    // Global event listeners
    document.addEventListener('showCartAuthModal', () => {
        if (!isUserLoggedIn()) {
            showLoginForm();
        }
    });

    // Enhanced keyboard navigation and accessibility
    modalElement.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            modal.hide();
        }
        
        // Tab navigation within modal
        if (e.key === 'Tab') {
            const focusableElements = this.querySelectorAll(
                'input:not([type="hidden"]):not(:disabled), select:not(:disabled), button:not(:disabled), a[href]:not(:disabled)'
            );
            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];
            
            if (e.shiftKey && document.activeElement === firstElement) {
                e.preventDefault();
                lastElement.focus();
            } else if (!e.shiftKey && document.activeElement === lastElement) {
                e.preventDefault();
                firstElement.focus();
            }
        }
    });

    // Prevent modal from being affected by other z-index elements
    document.addEventListener('click', function(e) {
        if (modalElement.classList.contains('show')) {
            // Ensure modal stays on top
            modalElement.style.zIndex = '1055';
            const backdrop = document.querySelector('.modal-backdrop');
            if (backdrop) {
                backdrop.style.zIndex = '1050';
            }
        }
    });

    document.addEventListener('showLogoutModal', () => {
        showLogoutConfirmation();
    });

    // Functions
    function setLoadingState(button, isLoading) {
        if (isLoading) {
            button.classList.add('loading');
            button.disabled = true;
        } else {
            button.classList.remove('loading');
            button.disabled = false;
        }
    }

    function clearErrors() {
        document.querySelectorAll('.input-error').forEach(input => {
            input.classList.remove('input-error');
        });
        document.querySelectorAll('.input-success').forEach(input => {
            input.classList.remove('input-success');
        });
        document.querySelectorAll('.error-text').forEach(error => {
            error.classList.add('d-none');
            error.textContent = '';
        });
        document.querySelectorAll('.success-text').forEach(success => {
            success.classList.add('d-none');
            success.textContent = '';
        });
    }

    function displayFieldErrors(errors) {
        Object.keys(errors).forEach(field => {
            const errorElement = document.getElementById(field + 'Error');
            const inputElement = document.getElementById(field);
            
            if (inputElement) inputElement.classList.add('input-error');
            if (errorElement) {
                errorElement.textContent = errors[field];
                errorElement.classList.remove('d-none');
            }
        });
    }

    function resetForm() {
        clearErrors();
        loginForm.reset();
        registerForm.reset();
    }

    function showLoginForm() {
        // Hide all forms first with smooth transition
        const allForms = [loginFormContainer, registerFormContainer, verifyEmailFormContainer];
        allForms.forEach(form => {
            form.classList.remove('active');
            form.style.display = 'none';
        });
        
        // Show login form with enhanced animation
        setTimeout(() => {
        loginFormContainer.classList.add('active');
        loginFormContainer.style.display = 'block';
        document.getElementById('modalTitle').textContent = 'Welcome Back';
        document.getElementById('modalSubtitle').textContent = 'Sign in to your Moonchild account';
        }, 150);
        
        // Clear any previous form data and errors
        resetForm();
        
        // Ensure modal is properly positioned and interactive
        modalElement.style.pointerEvents = 'auto';
        modalElement.style.zIndex = '1055';
        
        // Show modal with proper backdrop handling
        if (!modalElement.classList.contains('show')) {
        modal.show();
        }
        
        // Focus first input after modal is fully shown
        setTimeout(() => {
            const firstInput = loginFormContainer.querySelector('input:not([type="hidden"]):not(:disabled)');
            if (firstInput) firstInput.focus();
        }, 300);
    }

    function showVerifyEmailForm(email) {
        document.getElementById('verifyEmailAddress').textContent = email;
        
        // Hide all forms first
        loginFormContainer.classList.remove('active');
        loginFormContainer.style.display = 'none';
        registerFormContainer.classList.remove('active');
        registerFormContainer.style.display = 'none';
        verifyEmailFormContainer.classList.remove('active');
        verifyEmailFormContainer.style.display = 'none';
        
        // Show verify email form
        verifyEmailFormContainer.classList.add('active');
        verifyEmailFormContainer.style.display = 'block';
    }

    async function resendVerificationEmail(email) {
        // Show loading state
        const loadingAlert = Swal.fire({
            title: 'Sending Verification Email...',
            html: `
                <div style="text-align: center; padding: 1rem;">
                    <div class="spinner-border text-primary" role="status" style="color: #f4005e !important;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p style="margin-top: 1rem; color: #666;">Please wait while we send your verification email...</p>
                </div>
            `,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try {
            const response = await fetch('{{ route("auth.resend-verification") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ email })
            });
            
            const result = await response.json();
            
            loadingAlert.close();
            
            if (result.status === 'success') {
                await Swal.fire({
                    icon: 'success',
                    title: 'Verification Email Sent!',
                    html: `
                        <div style="text-align: center; padding: 1rem;">
                            <div style="background: linear-gradient(135deg, #d4edda, #a3d977); padding: 1.5rem; border-radius: 12px; margin-bottom: 1rem; border-left: 4px solid #28a745;">
                                <h4 style="color: #155724; margin: 0 0 0.5rem 0; font-weight: 600;">Email Sent Successfully!</h4>
                                <p style="color: #155724; margin: 0; font-size: 0.95rem;">A new verification email has been sent to <strong>${email}</strong></p>
                            </div>
                            <p style="color: #666; margin: 0.5rem 0; font-size: 0.9rem;">Please check your inbox and spam folder. The verification link will expire in 24 hours.</p>
                        </div>
                    `,
                    confirmButtonColor: '#f4005e',
                    confirmButtonText: 'Got it!'
                });
            } else {
                await Swal.fire({
                    icon: 'error',
                    title: 'Resend Failed',
                    html: `
                        <div style="text-align: center; padding: 1rem;">
                            <p style="color: #666; margin-bottom: 1rem;">${result.message || 'Failed to resend verification email.'}</p>
                            ${result.link ? `<p style="font-size: 0.9rem; color: #666;">Development link: <a href="${result.link}" style="color: #f4005e;">${result.link}</a></p>` : ''}
                        </div>
                    `,
                    confirmButtonColor: '#f4005e'
                });
            }
        } catch (error) {
            loadingAlert.close();
            await Swal.fire({
                icon: 'error',
                title: 'Connection Error',
                text: 'Unable to connect to the server. Please check your internet connection and try again.',
                confirmButtonColor: '#f4005e'
            });
        }
    }

    async function showLogoutConfirmation() {
        const result = await Swal.fire({
            icon: 'warning',
            title: 'Are you sure you want to logout?',
            text: 'You will be logged out of your account.',
            showCancelButton: true,
            confirmButtonColor: '#f4005e',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, logout!',
            cancelButtonText: 'Cancel'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch('{{ route("auth.logout") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                const res = await response.json();
                
                if (res.status === 'success') {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Logout Successful!',
                        text: 'You have been logged out.',
                        timer: 1200,
                        showConfirmButton: false
                    });
                    window.location.href = '{{ route("home") }}';
                } else {
                    await Swal.fire({
                        icon: 'error',
                        title: 'Logout Failed',
                        text: res.message || 'Logout failed. Please try again.'
                    });
                }
            } catch (error) {
                await Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred during logout.'
                });
            }
        }
    }

    function populateLocationDropdowns() {
        const countrySelect = document.getElementById('cartRegisterCountry');
        const stateSelect = document.getElementById('cartRegisterState');
        const citySelect = document.getElementById('cartRegisterCity');

        // Populate countries
        Object.keys(locationData).forEach(country => {
            const option = document.createElement('option');
            option.value = country;
            option.textContent = country;
            countrySelect.appendChild(option);
        });

        // Country change handler
        countrySelect.addEventListener('change', function() {
            const country = this.value;
            stateSelect.innerHTML = '<option value="">Select State/Province</option>';
            citySelect.innerHTML = '<option value="">Select City</option>';
            
            if (country && locationData[country]) {
                Object.keys(locationData[country]).forEach(state => {
                    const option = document.createElement('option');
                    option.value = state;
                    option.textContent = state;
                    stateSelect.appendChild(option);
                });
            }
        });

        // State change handler
        stateSelect.addEventListener('change', function() {
            const country = countrySelect.value;
            const state = this.value;
            citySelect.innerHTML = '<option value="">Select City</option>';
            
            if (country && state && locationData[country] && locationData[country][state]) {
                locationData[country][state].forEach(city => {
                    const option = document.createElement('option');
                    option.value = city;
                    option.textContent = city;
                    citySelect.appendChild(option);
                });
            }
        });
    }

    function checkPasswordStrength(password) {
        let strength = 0;
        const strengthFill = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');
        
        if (!strengthFill || !strengthText) return;
        
        strengthFill.className = 'strength-fill';
        
        if (password.length === 0) {
            strengthFill.style.width = '0%';
            strengthText.textContent = 'Password strength';
            return;
        }
        
        if (password.length >= 8) strength += 1;
        if (/[a-z]/.test(password)) strength += 1;
        if (/[A-Z]/.test(password)) strength += 1;
        if (/[0-9]/.test(password)) strength += 1;
        if (/[^A-Za-z0-9]/.test(password)) strength += 1;
        
        if (strength <= 1) {
            strengthFill.classList.add('weak');
            strengthText.textContent = 'Weak';
        } else if (strength <= 2) {
            strengthFill.classList.add('fair');
            strengthText.textContent = 'Fair';
        } else if (strength <= 3) {
            strengthFill.classList.add('good');
            strengthText.textContent = 'Good';
        } else {
            strengthFill.classList.add('strong');
            strengthText.textContent = 'Strong';
        }
    }

    function validateEmail(email, fieldId) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const input = document.getElementById(fieldId);
        const errorElement = document.getElementById(fieldId + 'Error');
        
        if (!email) {
            showFieldError(fieldId, 'Email is required');
            return false;
        } else if (!emailRegex.test(email)) {
            showFieldError(fieldId, 'Please enter a valid email address');
            return false;
        } else {
            showFieldSuccess(fieldId);
            return true;
        }
    }

    function showFieldError(fieldId, message) {
        const input = document.getElementById(fieldId);
        const errorElement = document.getElementById(fieldId + 'Error');
        
        if (input) {
            input.classList.remove('input-success');
            input.classList.add('input-error');
        }
        
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.remove('d-none');
        }
    }

    function showFieldSuccess(fieldId) {
        const input = document.getElementById(fieldId);
        const errorElement = document.getElementById(fieldId + 'Error');
        
        if (input) {
            input.classList.remove('input-error');
            input.classList.add('input-success');
        }
        
        if (errorElement) {
            errorElement.classList.add('d-none');
        }
    }

    function isUserLoggedIn() {
        return {{ Auth::check() ? 'true' : 'false' }};
    }
}
</script>
@endpush

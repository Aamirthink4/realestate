@extends('frontend.layouts.master')

@section('title', 'Find Your Dream Home')

@section('content')

<section class="login_wrap" style="background-image: url('{{ asset('assets/img/login-bg.jpg') }}');">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-0">
            </div>
            <div class="col-lg-6 col-12">
                <div class="resp_log_wrap">

                    <div class="resp_log_caption" id="authBox">

                        <div class="edlio_152">
                            <ul class="nav nav-pills tabs_system center" id="pills-tab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active"
                                        data-bs-toggle="pill"
                                        href="#loginTab"
                                        role="tab">
                                        Login
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link"
                                        data-bs-toggle="pill"
                                        href="#registerTab"
                                        role="tab">
                                        Register
                                    </a>
                                </li>
                            </ul>

                        </div>

                        <!-- <div class="tab-content mt-4">
    <div class="tab-pane fade show active" id="loginTab">
        LOGIN FORM
    </div>

    <div class="tab-pane fade" id="registerTab">
        REGISTER FORM
    </div>
</div> -->
                        
                        <div class="tab-content" id="pills-tabContent">

                            <div class="tab-pane fade active show" id="loginTab" role="tabpanel">

                                <div class="login-form">
                                    <form id="loginForm">
                                       
                                        <div class="filter__component__row" id="usertypeContainer">
                                            <div class="filter__component__item">
                                                <input class="filter__component__item__input" type="radio"
                                                    name="usertype" id="loginTypeBuyer">
                                                <label class="filter__component__item__label"
                                                    for="loginTypeBuyer">Buyer/Owner</label>
                                            </div>

                                            <div class="filter__component__item">
                                                <input class="filter__component__item__input" type="radio"
                                                    name="usertype" id="loginTypeAgentBuilder">
                                                <label class="filter__component__item__label"
                                                    for="loginTypeAgentBuilder">Agent/Builder</label>
                                            </div>
                                        </div>
                                        




                                        <div class="form-group">
                                            <label>Enter Mobile No.</label>
                                            <div class="input-with-icon">
                                                <input type="text" class="form-control" id="loginMobile">
                                                <i class="fa-solid fa-phone"></i>
                                            </div>
                                        </div>


                                        <div class="form-group">


                                            <button type="button" class="btn btn-danger fw-medium full-width"
                                                onclick="redirectToOTP('login')">Login</button>

                                        </div>

                                    </form>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="registerTab" role="tabpanel"
                                aria-labelledby="pills-signup-tab">
                                <div class="login-form">
                                    <form id="registerForm">

                                        <div class="m-login__fieldset " style="padding-bottom:24px;">


                                            <div class="filter__component__row">
                                                <div class="m-login__remember m-login__radio pr-12 ">
                                                    <input type="radio" name="regUsertype"
                                                        id="regUsertype-owner" class="m-login__radio__input"
                                                        value="I" required="required">
                                                    <label class="m-login__radio__label"
                                                        for="regUsertype-owner">
                                                        Buyer/Owner/Tenant
                                                    </label>
                                                </div>

                                                <div class="m-login__remember m-login__radio pr-12">
                                                    <input type="radio" name="regUsertype"
                                                        id="regUsertype-agent" class="m-login__radio__input"
                                                        value="A" required="required">
                                                    <label class="m-login__radio__label"
                                                        for="regUsertype-agent">
                                                        Agent
                                                    </label>
                                                </div>

                                                <div class="m-login__remember m-login__radio">
                                                    <input type="radio" name="regUsertype"
                                                        id="regUsertype-builder" class="m-login__radio__input"
                                                        value="B" required="required">
                                                    <label class="m-login__radio__label"
                                                        for="regUsertype-builder">
                                                        Builder
                                                    </label>
                                                </div>
                                            </div>

                                        </div>


                                        <div class="form-group">
                                            <label>Full Name</label>
                                            <div class="input-with-icon">
                                                <input type="text" class="form-control" id="regName">
                                                <i class="fa-solid fa-user"></i>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label>Email ID</label>
                                            <div class="input-with-icon">
                                                <input type="email" class="form-control" id="regEmail">
                                                <i class="fa-solid fa-user"></i>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label>Password</label>
                                            <div class="input-with-icon">
                                                <input type="password" class="form-control" id="regPassword">
                                                <i class="fa-solid fa-unlock-keyhole"></i>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Mobile Number</label>
                                            <div class="input-with-icon">
                                                <input type="number" class="form-control" id="regMobile">
                                                <i class="fa-solid fa-phone"></i>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <div class="eltio_ol9">
                                                <div class="eltio_k1 form-check">
                                                    <input id="dds" class="form-check-input" name="dds"
                                                        type="checkbox">
                                                    <label for="dds" class="form-check-label">Accept the terms
                                                        and conditions</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">

                                            <button type="button" class="btn btn-danger fw-medium full-width"
                                                onclick="redirectToOTP('register')">Register</button>


                                        </div>
                                        <div class="login-block text-center">
                                            Already registered?
                                            <a href="login.html" style="color: red;">Login Now</a>
                                        </div>

                                    </form>
                                </div>
                            </div>


                        </div>
                    </div>


                    <div class="resp_log_caption" id="otpBox" style="display:none;">
                        <div class="container">
                            <h1>OTP Verification</h1>
                            <p>Enter the 4-digit code sent to your device</p>
                            <div id="timer">Time remaining: 3:00</div>
                            <div class="otp-input">
                                <input type="number" min="0" max="9" required>
                                <input type="number" min="0" max="9" required>
                                <input type="number" min="0" max="9" required>
                                <input type="number" min="0" max="9" required>

                            </div>
                            <button onclick="verifyOTP()">Verify</button>
                            <button id="resendButton" onclick="resendOTP()">Resend Code</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-0">
            </div>
        </div>

    </div>
</section>


<script>
    function redirectToOTP(type) {

        if (type === 'login') {
            let mobile = document.getElementById("loginMobile").value.trim();

            if (mobile === "") {
                alert("Please enter mobile number");
                return;
            }
            if (mobile.length != 10 || isNaN(mobile)) {
                alert("Enter valid 10 digit mobile number");
                return;
            }
        }

        if (type === 'register') {
            let name = document.getElementById("regName").value.trim();
            let email = document.getElementById("regEmail").value.trim();
            let pass = document.getElementById("regPassword").value.trim();
            let mobile = document.getElementById("regMobile").value.trim();

            if (name == "" || email == "" || pass == "" || mobile == "") {
                alert("Please fill all details");
                return;
            }

            if (mobile.length != 10 || isNaN(mobile)) {
                alert("Enter valid 10 digit mobile number");
                return;
            }
        }

        // All validations passed → show OTP
        document.getElementById("authBox").style.display = "none";
        document.getElementById("otpBox").style.display = "block";
    }


    const inputs = document.querySelectorAll('.otp-input input');
    const timerDisplay = document.getElementById('timer');
    const resendButton = document.getElementById('resendButton');
    let timeLeft = 180; // 3 minutes in seconds
    let timerId;

    function startTimer() {
        timerId = setInterval(() => {
            if (timeLeft <= 0) {
                clearInterval(timerId);
                timerDisplay.textContent = "Code expired";
                resendButton.disabled = false;
                inputs.forEach(input => input.disabled = true);
            } else {
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                timerDisplay.textContent = `Time remaining: ${minutes}:${seconds.toString().padStart(2, '0')}`;
                timeLeft--;
            }
        }, 1000);
    }

    function resendOTP() {
        // Here you would typically call your backend to resend the OTP
        alert("New OTP sent!");
        timeLeft = 180;
        inputs.forEach(input => {
            input.value = '';
            input.disabled = false;
        });
        resendButton.disabled = true;
        inputs[0].focus();
        clearInterval(timerId);
        startTimer();
    }

    inputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            if (e.target.value.length > 1) {
                e.target.value = e.target.value.slice(0, 1);
            }
            if (e.target.value.length === 1) {
                if (index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !e.target.value) {
                if (index > 0) {
                    inputs[index - 1].focus();
                }
            }
            if (e.key === 'e') {
                e.preventDefault();
            }
        });
    });

    function verifyOTP() {
        const otp = Array.from(inputs).map(input => input.value).join('');
        if (otp.length === 6) {
            if (timeLeft > 0) {
                alert(`Verifying OTP: ${otp}`);
                // Here you would typically send the OTP to your server for verification
            } else {
                alert('OTP has expired. Please request a new one.');
            }
        } else {
            alert('Please enter a 4-digit OTP');
        }
    }

    startTimer();
</script>

@endsection
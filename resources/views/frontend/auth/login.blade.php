@extends('frontend.layouts.master')

@section('title', 'Login / Register')

@section('content')
<style>
  .is-invalid {
    border-color: #dc3545;
  }

  .error-msg {
    font-size: 14px;
  }

  .resp_log_caption {
    min-height: 300px;
    background: #fff;
  }
</style>

<section class="login_wrap" style="background-image: url('{{ asset('assets/img/login-bg.jpg') }}')">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">

        <div class="resp_log_wrap">

          <!-- AUTH BOX -->
          <div class="resp_log_caption" id="authBox">

            <ul class="nav nav-pills justify-content-center mb-3" role="tablist">

              <li class="nav-item">
                <button class="nav-link active"
                  data-bs-toggle="pill"
                  data-bs-target="#loginTab"
                  type="button">Login</button>
              </li>

              <li class="nav-item">
                <button class="nav-link"
                  data-bs-toggle="pill"
                  data-bs-target="#registerTab"
                  type="button">Register</button>
              </li>

              <div id="formMessage"
                class="alert alert-danger text-center"
                style="display:none;">
              </div>

            </ul>

            <div class="tab-content">

              <!-- LOGIN -->
              <div class="tab-pane fade show active" id="loginTab">

                <form id="loginForm">
                  <div class="filter__component__row" id="usertypeContainer">
                    <div class="filter__component__item">
                      <input class="filter__component__item__input" type="radio" name="usertype" id="loginTypeBuyer" value="Buyer">
                      <label class="filter__component__item__label" for="loginTypeBuyer">Buyer/Owner</label>
                    </div>

                    <div class="filter__component__item">
                      <input class="filter__component__item__input" type="radio" name="usertype" id="loginTypeAgentBuilder" value="Agent">
                      <label class="filter__component__item__label" for="loginTypeAgentBuilder">Agent/Builder</label>
                    </div>
                  </div>
                  <div class="mb-3">
                    <label>Mobile No.</label>
                    <input type="text" id="loginMobile" class="form-control">

                  </div>

                  <button type="button" class="btn btn-danger w-100" onclick="redirectToOTP('login')">
                    Login
                  </button>
                  
                  <!-- <div class="text-center mt-2">
                    <a href="{{ route('forgot') }}" onclick="showForgotBox()" class="text-danger">
                      Forgot Password ?
                    </a>
                  </div> -->
                  
                </form>
              </div>

              <!-- REGISTER -->
              <div class="tab-pane fade" id="registerTab">

                <form id="registerForm">
                  <div class="m-login__fieldset " style="padding-bottom:24px;">


                    <div class="filter__component__row">
                      <div class="m-login__remember m-login__radio pr-12 ">
                        <input type="radio" name="regUsertype" id="regUsertype-owner" class="m-login__radio__input" value="Owner" required="required">
                        <label class="m-login__radio__label" for="regUsertype-owner">
                          Owner
                        </label>
                      </div>
                      <div class="m-login__remember m-login__radio pr-12 ">
                        <input type="radio" name="regUsertype" id="regUsertype-buyer" class="m-login__radio__input" value="Buyer" required="required">
                        <label class="m-login__radio__label" for="regUsertype-buyer">
                          Buyer
                        </label>
                      </div>

                      <div class="m-login__remember m-login__radio pr-12">
                        <input type="radio" name="regUsertype" id="regUsertype-agent" class="m-login__radio__input" value="Agent" required="required">
                        <label class="m-login__radio__label" for="regUsertype-agent">
                          Agent
                        </label>
                      </div>

                      <div class="m-login__remember m-login__radio">
                        <input type="radio" name="regUsertype" id="regUsertype-builder" class="m-login__radio__input" value="Builder" required="required">
                        <label class="m-login__radio__label" for="regUsertype-builder">
                          Builder
                        </label>
                      </div>
                    </div>

                  </div>
                  <div class="mb-2">
                    <label>Full Name</label>
                    <input type="text" id="user_name" name="user_name" class="form-control" placeholder="Enter your name">
                    <small class="text-danger error-msg" id="err_name"></small>
                  </div>

                  <div class="mb-2">
                    <label>Email</label>
                    <input type="email" id="user_email" name="user_email" class="form-control" placeholder="Enter your mail">
                    <small class="text-danger error-msg" id="err_email"></small>
                  </div>

                  <div class="mb-2">
                    <label>Password</label>
                    <input type="password" id="user_password" name="user_password" class="form-control" placeholder="Enter your password">
                    <small class="text-danger error-msg" id="err_password"></small>
                  </div>

                  <div class="mb-2">
                    <label>Mobile</label>
                    <input type="tel" id="user_mobile" name="user_mobile" class="form-control" inputmode="numeric" pattern="[0-9]{10}" placeholder="Enter 10 digit mobile number">
                    <small class="text-danger error-msg" id="err_mobile"></small>
                  </div>

                  <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="accept_terms">
                    <label class="form-check-label" for="accept_terms">Accept terms</label>
                    <small class="text-danger error-msg" id="err_terms"></small>
                  </div>

                  <button type="button" class="btn btn-danger w-100" onclick="redirectToOTP('register')">
                    Register
                  </button>

                </form>
              </div>

            </div>
          </div>

          <!-- OTP BOX -->
          <div class="resp_log_caption" id="otpBox" style="display:none;">
            <h4 class="text-center mb-2">OTP Verification</h4>
            <p class="text-center">Enter 4 digit OTP</p>

            <input type="text" id="otp" maxlength="4" placeholder="Enter OTP" class="form-control text-center" inputmode="numeric" pattern="\d{4}">

            <div id="timer" class="text-center mt-2"></div>

            <p id="otpMessage" style="color:red; display:none;"></p>
            <button id="resendOtpBtn" style="display:none;" onclick="resendOtp()">
              Resend OTP
            </button>

            <button class="btn btn-success w-100 mt-3" onclick="verifyOTP()">Verify</button>
          </div>

        </div>

      </div>
    </div>
  </div>
</section>

<script>
  const mobileInput = document.getElementById('user_mobile');

  mobileInput.addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '');

    if (this.value.length > 10) {
      this.value = this.value.slice(0, 10);
    }
  });


  const fields = ['user_name', 'user_email', 'user_password', 'user_mobile'];

  fields.forEach(id => {
    const el = document.getElementById(id);

    el.addEventListener('input', function() {
      el.classList.remove('is-invalid');
      document.getElementById('err_' + id.split('_')[1]).innerText = '';
    });
  });

  document.getElementById('accept_terms').addEventListener('change', function() {
    document.getElementById('err_terms').innerText = '';
  });
</script>


<script>
  let authType = '';
  let otpTimer = null;
  let timeLeft = 120;


  function redirectToOTP(type) {

    authType = type;

    document.querySelectorAll('.error-msg').forEach(el => el.innerText = '');
    document.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-invalid'));

    let mobile = '';

    if (type === 'login') {
      mobile = document.getElementById('loginMobile').value.trim();

      if (mobile === '' || mobile.length !== 10) {
        alert('Enter valid 10 digit mobile number');
        return;
      }
    }

    if (type === 'register') {

      let name = document.getElementById('user_name');
      let email = document.getElementById('user_email');
      let pass = document.getElementById('user_password');
      let mobileEl = document.getElementById('user_mobile');
      let terms = document.getElementById('accept_terms');

      let userType = document.querySelector('input[name="regUsertype"]:checked');

      let hasError = false;

      if (!userType) {
        alert('Select user type');
        return;
      }

      if (name.value.trim() === '') {
        name.classList.add('is-invalid');
        document.getElementById('err_name').innerText = 'Name required';
        hasError = true;
      }

      if (email.value.trim() === '') {
        email.classList.add('is-invalid');
        document.getElementById('err_email').innerText = 'Email required';
        hasError = true;
      }

      if (pass.value.trim() === '') {
        pass.classList.add('is-invalid');
        document.getElementById('err_password').innerText = 'Password required';
        hasError = true;
      }

      if (mobileEl.value.trim() === '' || mobileEl.value.length !== 10) {
        mobileEl.classList.add('is-invalid');
        document.getElementById('err_mobile').innerText = 'Valid 10 digit mobile required';
        hasError = true;
      }

      if (!terms.checked) {
        document.getElementById('err_terms').innerText = 'Accept terms';
        hasError = true;
      }

      if (hasError) return;

      mobile = mobileEl.value.trim();
    }

    fetch("{{ route('auth.sendOtp') }}", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
          type: authType,
          mobile: mobile,
          name: authType === 'register' ? document.getElementById('user_name').value : null,
          email: authType === 'register' ? document.getElementById('user_email').value : null,
          password: authType === 'register' ? document.getElementById('user_password').value : null,
          usertype: authType === 'register' ?
            document.querySelector('input[name="regUsertype"]:checked').value : null
        })
      })
      .then(res => res.json())
      .then(res => {
        if (!res.status) {
          showFormMessage(res.msg || 'OTP sending failed');
          return;
        }

        document.getElementById('authBox').style.display = 'none';
        document.getElementById('otpBox').style.display = 'block';

        startTimer();
      })
      .catch(() => alert('Server error'));
  }

  function startTimer() {
    timeLeft = 120;
    clearInterval(otpTimer);

    otpTimer = setInterval(() => {
      if (timeLeft <= 0) {
        clearInterval(otpTimer);

        showOtpMessage('OTP expired. Please resend OTP.');

        document.getElementById('resendOtpBtn').style.display = 'block';

        // ⏱ auto hide after 10 sec
        setTimeout(() => {
          const msgBox = document.getElementById('otpMessage');
          msgBox.innerText = '';
          msgBox.style.display = 'none';
        }, 10000);

        return;
      }

      let m = Math.floor(timeLeft / 60);
      let s = timeLeft % 60;

      document.getElementById('timer').innerText =
        `Time: ${m}:${s.toString().padStart(2, '0')}`;

      timeLeft--;
    }, 1000);
  }


  let otpMsgTimer = null;

  function showOtpMessage(message, autoHide = false) {
    const msgBox = document.getElementById('otpMessage');

    msgBox.innerText = message;
    msgBox.style.display = 'block';

    if (otpMsgTimer) clearTimeout(otpMsgTimer);

    if (autoHide) {
      otpMsgTimer = setTimeout(() => {
        msgBox.innerText = '';
        msgBox.style.display = 'none';
      }, 2500);
    }
  }

  function showFormMessage(message, type = 'danger') {
    const box = document.getElementById('formMessage');

    box.className = `alert alert-${type} text-center`;
    box.innerText = message;
    box.style.display = 'block';

    setTimeout(() => {
      box.style.display = 'none';
      box.innerText = '';
    }, 10000);
  }

  function verifyOTP() {

    let otp = document.getElementById('otp').value.trim();
    let mobile = '';

    if (otp === '' || otp.length !== 4) {
      showOtpMessage('Enter valid 4 digit OTP', true);
      return;
    }

    if (authType === 'login') {
      mobile = document.getElementById('loginMobile').value.trim();
    } else if (authType === 'register') {
      mobile = document.getElementById('user_mobile').value.trim();
    }

    fetch("{{ route('auth.verifyOtp') }}", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
          otp: otp,
          mobile: mobile,
          type: authType
        })
      })
      .then(res => res.json())
      .then(res => {
        const msgBox = document.getElementById('otpMessage');
        msgBox.style.display = 'block';
        msgBox.innerText = res.msg || '';

        if (!res.status) {
          if (res.msg === 'Invalid OTP') {
            showOtpMessage(res.msg, true); // auto hide
          } else {
            showOtpMessage(res.msg); // stay visible
          }

          if (res.msg && res.msg.toLowerCase().includes('expired')) {
            document.getElementById('resendOtpBtn').style.display = 'block';
            clearInterval(otpTimer);
            document.getElementById('timer').innerText = 'OTP Expired';
          }
          return;
        }

        window.location.href = res.redirect;
      })
      .catch(() => alert('OTP verification failed'));
  }

  function resendOtp() {

    let mobile = '';

    if (authType === 'login') {
      mobile = document.getElementById('loginMobile').value.trim();
    } else if (authType === 'register') {
      mobile = document.getElementById('user_mobile').value.trim();
    }

    if (mobile === '' || mobile.length !== 10) {
      showOtpMessage('Invalid mobile number');
      return;
    }

    // Disable button to prevent spam
    const btn = document.getElementById('resendOtpBtn');
    btn.disabled = true;
    btn.innerText = 'Sending...';

    fetch("{{ route('auth.sendOtp') }}", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
          mobile: mobile,
          type: authType
        })
      })
      .then(res => res.json())
      .then(res => {

        if (!res.status) {
          showOtpMessage(res.msg || 'Failed to resend OTP');
          btn.disabled = false;
          btn.innerText = 'Resend OTP';
          return;
        }

        // ✅ Success
        showOtpMessage('OTP resent successfully', true);

        document.getElementById('otp').value = '';
        document.getElementById('resendOtpBtn').style.display = 'none';

        // Restart timer
        startTimer();

        btn.disabled = false;
        btn.innerText = 'Resend OTP';
      })
      .catch(() => {
        showOtpMessage('Server error');
        btn.disabled = false;
        btn.innerText = 'Resend OTP';
      });
  }
</script>


<!-- <script>
  function redirectToOTP(type) {

    if (type === 'login') {
      let mobile = document.getElementById('loginMobile').value.trim();
      if (mobile == '' || mobile.length != 10) {
        alert('Enter valid 10 digit mobile');
        return;
      }
    }

   if (type === 'register') {

  // clear old errors
  document.querySelectorAll('.error-msg').forEach(el => el.innerText = '');
  document.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-invalid'));

  // 🔥 ELEMENTS lo, value nahi
  let name   = document.getElementById('user_name');
  let email  = document.getElementById('user_email');
  let pass   = document.getElementById('user_password');
  let mobile = document.getElementById('user_mobile');
  let terms  = document.getElementById('accept_terms');

  let hasError = false;

  if (name.value.trim() === '') {
    name.classList.add('is-invalid');
    document.getElementById('err_name').innerText = 'Name is required';
    hasError = true;
  }

  if (email.value.trim() === '') {
    email.classList.add('is-invalid');
    document.getElementById('err_email').innerText = 'Email is required';
    hasError = true;
  }

  if (pass.value.trim() === '') {
    pass.classList.add('is-invalid');
    document.getElementById('err_password').innerText = 'Password is required';
    hasError = true;
  }

  if (mobile.value.trim() === '') {
    mobile.classList.add('is-invalid');
    document.getElementById('err_mobile').innerText = 'Mobile is required';
    hasError = true;
  } else if (mobile.value.length !== 10) {
    mobile.classList.add('is-invalid');
    document.getElementById('err_mobile').innerText = 'Enter 10 digit mobile';
    hasError = true;
  }

  if (!terms.checked) {
    document.getElementById('err_terms').innerText = 'Please accept terms';
    hasError = true;
  }

  if (hasError) return;
}

    document.getElementById('authBox').style.display = 'none';
    document.getElementById('otpBox').style.display = 'block';

    startTimer();
  }

  let timeLeft = 180;
  let timerId;

  function startTimer() {
    timerId = setInterval(() => {
      if (timeLeft <= 0) {
        clearInterval(timerId);
        document.getElementById('timer').innerHTML = 'OTP Expired';
      } else {
        let m = Math.floor(timeLeft / 60);
        let s = timeLeft % 60;
        document.getElementById('timer').innerHTML = `Time: ${m}:${s.toString().padStart(2,'0')}`;
        timeLeft--;
      }
    }, 1000);
  }

  function verifyOTP() {
    alert('OTP verified successfully');
  }
</script> -->

@endsection
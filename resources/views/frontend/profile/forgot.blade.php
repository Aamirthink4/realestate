@extends('frontend.layouts.master')

@section('title', 'Forgot Password')

@section('content')
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --red:      #a70a29;
      --red-dark: #870820;
      --red-light:#c40e31;
      --white:    #ffffff;
      --light:    #f5f5f5;
      --border:   #e0e0e0;
      --text:     #333333;
      --muted:    #777777;
      --shadow:   0 4px 24px rgba(0,0,0,0.13);
    }

    .forgot-page-wrap {
      font-family: 'Open Sans', sans-serif;
      background: var(--light);
      width: 100%;
      min-height: 60vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px 16px;
      background-image: url('{{ asset('assets/img/login-bg.jpg') }}');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
    }

    .card {
      background: var(--white);
      border-radius: 4px;
      box-shadow: var(--shadow);
      width: 100%;
      max-width: 440px;
      overflow: hidden;
      animation: fadeUp .4s ease both;
      margin-top: 50px;
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .card-header {
      background: var(--red);
      padding: 28px 32px 24px;
      text-align: center;
      position: relative;
    }
    .card-header::after {
      content: '';
      position: absolute;
      bottom: -1px; left: 0; right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--red-dark), var(--red-light), var(--red-dark));
    }
    .lock-icon {
      width: 56px; height: 56px;
      background: rgba(255,255,255,0.15);
      border: 2px solid rgba(255,255,255,0.35);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 14px;
    }
    .lock-icon svg { width: 26px; height: 26px; fill: var(--white); }
    .card-header h2 {
      font-family: 'Roboto', sans-serif;
      font-weight: 700;
      font-size: 1.25rem;
      color: var(--white);
      letter-spacing: 0.3px;
    }
    .card-header p {
      color: rgba(255,255,255,0.82);
      font-size: 0.82rem;
      margin-top: 5px;
      line-height: 1.5;
    }

    .steps {
      display: flex;
      border-bottom: 1px solid var(--border);
      background: #fafafa;
    }
    .step {
      flex: 1;
      padding: 10px 4px;
      text-align: center;
      font-size: 0.7rem;
      font-weight: 600;
      color: var(--muted);
      border-right: 1px solid var(--border);
      display: flex; align-items: center; justify-content: center; gap: 5px;
      letter-spacing: 0.2px;
      text-transform: uppercase;
    }
    .step:last-child { border-right: none; }
    .step.active { color: var(--red); background: #fff5f7; border-bottom: 2px solid var(--red); }
    .step.done   { color: #27ae60; background: #f0faf4; }
    .step-num {
      width: 17px; height: 17px;
      border-radius: 50%;
      font-size: 0.65rem; font-weight: 700;
      display: inline-flex; align-items: center; justify-content: center;
      background: var(--border); color: var(--muted);
      flex-shrink: 0;
    }
    .step.active .step-num { background: var(--red); color: var(--white); }
    .step.done .step-num   { background: #27ae60; color: var(--white); }

    .card-body { padding: 28px 32px 32px; }

    .form-group { margin-bottom: 18px; }
    label {
      display: block;
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--text);
      margin-bottom: 6px;
      text-transform: uppercase;
      letter-spacing: 0.4px;
    }
    .input-wrap { position: relative; }
    .input-wrap .ico {
      position: absolute;
      left: 12px; top: 50%;
      transform: translateY(-50%);
      width: 16px; height: 16px;
      fill: #bbb;
      pointer-events: none;
    }
    input[type="email"],
    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 10px 12px 10px 38px;
      border: 1px solid var(--border);
      border-radius: 3px;
      font-size: 0.9rem;
      font-family: 'Open Sans', sans-serif;
      color: var(--text);
      background: #fafafa;
      outline: none;
      transition: border-color .2s, box-shadow .2s, background .2s;
    }
    input:focus {
      border-color: var(--red);
      background: var(--white);
      box-shadow: 0 0 0 3px rgba(167,10,41,0.1);
    }
    .hint { font-size: 0.75rem; color: var(--muted); margin-top: 5px; }

    /* ── OTP ── */
    .otp-row { display: flex; gap: 8px; justify-content: center; }
    .otp-row input {
      width: 50px; height: 52px;
      padding: 0;
      text-align: center;
      font-size: 1.3rem;
      font-weight: 700;
      border-radius: 3px;
      /* override the left-padding from generic input rule */
      padding-left: 0 !important;
    }

    .btn-main {
      width: 100%;
      padding: 11px;
      background: var(--red);
      color: var(--white);
      border: none;
      border-radius: 3px;
      font-size: 0.88rem;
      font-weight: 700;
      font-family: 'Open Sans', sans-serif;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      cursor: pointer;
      margin-top: 4px;
      transition: background .2s, transform .15s;
    }
    .btn-main:hover { background: var(--red-light); transform: translateY(-1px); }
    .btn-main:active { transform: translateY(0); background: var(--red-dark); }

    .divider {
      text-align: center;
      margin: 18px 0 14px;
      position: relative;
      color: var(--muted);
      font-size: 0.78rem;
    }
    .divider::before, .divider::after {
      content: ''; position: absolute;
      top: 50%; width: 40%; height: 1px;
      background: var(--border);
    }
    .divider::before { left: 0; }
    .divider::after  { right: 0; }

    .back-link {
      display: flex; align-items: center; justify-content: center;
      gap: 5px; color: var(--red);
      font-size: 0.82rem; font-weight: 600;
      text-decoration: none; cursor: pointer;
      transition: color .2s;
    }
    .back-link:hover { color: var(--red-dark); text-decoration: underline; }
    .back-link svg { width: 14px; height: 14px; fill: currentColor; }

    .resend-row {
      text-align: center; font-size: 0.8rem;
      color: var(--muted); margin-top: 14px;
    }
    .resend-row button {
      background: none; border: none;
      color: var(--red); font-weight: 600;
      cursor: pointer; font-family: inherit; font-size: inherit;
    }
    .resend-row button:disabled { color: var(--muted); cursor: default; }

    .str-wrap {
      margin-top: 7px; height: 4px;
      border-radius: 4px; background: var(--border); overflow: hidden;
    }
    #strengthBar { height: 100%; width: 0%; border-radius: 4px; transition: width .3s, background .3s; }

    .screen { display: none; }
    .screen.active { display: block; }

    .card-footer {
      background: #fafafa;
      border-top: 1px solid var(--border);
      padding: 12px 32px;
      text-align: center;
      font-size: 0.78rem;
      color: var(--muted);
    }
    .card-footer a { color: var(--red); font-weight: 600; text-decoration: none; }
    .card-footer a:hover { text-decoration: underline; }

    /* ── SUCCESS POPUP MODAL ── */
    .popup-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.55);
      z-index: 9999;
      align-items: center;
      justify-content: center;
      animation: fadeOverlay .3s ease both;
    }
    .popup-overlay.show { display: flex; }
    @keyframes fadeOverlay {
      from { opacity: 0; }
      to   { opacity: 1; }
    }
    .popup-box {
      background: var(--white);
      border-radius: 12px;
      padding: 44px 36px 36px;
      max-width: 380px;
      width: 90%;
      text-align: center;
      box-shadow: 0 20px 60px rgba(0,0,0,0.25);
      animation: popBox .4s cubic-bezier(.22,.68,0,1.2) both;
      position: relative;
    }
    @keyframes popBox {
      from { transform: scale(.7) translateY(30px); opacity: 0; }
      to   { transform: scale(1)  translateY(0);    opacity: 1; }
    }
    .popup-circle {
      width: 80px; height: 80px;
      background: var(--red);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 20px;
      box-shadow: 0 8px 24px rgba(167,10,41,0.35);
      animation: popIn .5s cubic-bezier(.22,.68,0,1.3) .1s both;
    }
    @keyframes popIn {
      from { transform: scale(.4); opacity: 0; }
      to   { transform: scale(1);  opacity: 1; }
    }
    .popup-circle svg { width: 40px; height: 40px; fill: var(--white); }

    /* Confetti dots */
    .popup-box::before {
      content: '🎉';
      position: absolute;
      top: -18px; left: 50%;
      transform: translateX(-50%);
      font-size: 2.2rem;
      animation: bounce 1s ease infinite alternate;
    }
    @keyframes bounce {
      from { transform: translateX(-50%) translateY(0); }
      to   { transform: translateX(-50%) translateY(-8px); }
    }

    .popup-title {
      font-family: 'Roboto', sans-serif;
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--red);
      margin-bottom: 8px;
    }
    .popup-sub {
      font-size: 0.88rem;
      color: var(--muted);
      line-height: 1.6;
      margin-bottom: 28px;
    }
    .popup-sub strong { color: var(--text); }
    .popup-btn {
      display: inline-block;
      padding: 12px 36px;
      background: var(--red);
      color: var(--white);
      border: none;
      border-radius: 4px;
      font-size: 0.9rem;
      font-weight: 700;
      font-family: 'Open Sans', sans-serif;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      cursor: pointer;
      transition: background .2s, transform .15s;
    }
    .popup-btn:hover { background: var(--red-light); transform: translateY(-1px); }
  </style>

{{-- SUCCESS POPUP MODAL --}}
<div class="popup-overlay" id="successPopup">
  <div class="popup-box">
    <div class="popup-circle">
      <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
    </div>
    <div class="popup-title">Congratulations! 🎊</div>
    <p class="popup-sub">
      Your password has been <strong>reset successfully.</strong><br>
      You can now login with your new password.
    </p>
    <button class="popup-btn" onclick="window.location.href='https://delicious4u.com/customer/login'">
      Login Now
    </button>
  </div>
</div>

<div class="forgot-page-wrap">
  <div class="card">

    <!-- RED HEADER -->
    <div class="card-header">
      <div class="lock-icon">
        <svg viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
      </div>
      <h2>FORGOT PASSWORD</h2>
      <p id="headerSub">Reset your account password securely</p>
    </div>

    <!-- STEP BAR -->
    <div class="steps">
      <div class="step active" id="s1"><span class="step-num">1</span> Email</div>
      <div class="step"        id="s2"><span class="step-num">2</span> OTP</div>
      <div class="step"        id="s3"><span class="step-num">3</span> Password</div>
    </div>

    <!-- SCREEN 1 – EMAIL -->
    <div class="screen active" id="screen1">
      <div class="card-body">
        <div class="form-group">
          <label>Registered Email Address</label>
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
            <input type="email" id="email" placeholder="Enter your email id" autocomplete="email"/>
          </div>
          <p class="hint">&#128274; A 6-digit OTP will be sent to this email address.</p>
        </div>
        <button class="btn-main" onclick="goStep2()">Send OTP</button>
        <div class="divider">or</div>
        <a class="back-link" href="https://delicious4u.com/customer/login">
          <svg viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
          Back to Login
        </a>
      </div>
    </div>

    <!-- SCREEN 2 – OTP -->
    <div class="screen" id="screen2">
      <div class="card-body">
        <p style="text-align:center;font-size:.84rem;color:var(--muted);margin-bottom:18px;">
          OTP sent to &nbsp;<strong id="emailDisplay" style="color:var(--red)"></strong>
        </p>
        <div class="form-group">
          <label style="text-align:center;display:block;">Enter 6-Digit OTP</label>
          <div class="otp-row" id="otpRow">
            <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]"/>
            <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]"/>
            <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]"/>
            <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]"/>
            <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]"/>
            <input type="text" maxlength="1" class="otp-digit" inputmode="numeric" pattern="[0-9]"/>
          </div>
        </div>
        <button class="btn-main" onclick="goStep3()">Verify OTP</button>
        <div class="resend-row">
          Didn't receive OTP?
          <button id="resendBtn" onclick="resendOTP()" disabled>Resend in <span id="timer">30</span>s</button>
        </div>
        <div class="divider">or</div>
        <a class="back-link" onclick="goStep1()">
          <svg viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
          Change Email Address
        </a>
      </div>
    </div>

    <!-- SCREEN 3 – NEW PASSWORD -->
    <div class="screen" id="screen3">
      <div class="card-body">
        <div class="form-group">
          <label>New Password</label>
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24"><path d="M12.65 10C11.83 7.67 9.61 6 7 6c-3.31 0-6 2.69-6 6s2.69 6 6 6c2.61 0 4.83-1.67 5.65-4H17v4h4v-4h2v-4H12.65zM7 14c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/></svg>
            <input type="password" id="np" placeholder="Min. 8 characters" oninput="checkStrength()"/>
          </div>
          <div class="str-wrap"><div id="strengthBar"></div></div>
          <p class="hint" id="strengthLabel">Password strength: —</p>
        </div>
        <div class="form-group">
          <label>Confirm New Password</label>
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24"><path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/></svg>
            <input type="password" id="cp" placeholder="Re-enter password"/>
          </div>
        </div>
        <button class="btn-main" onclick="goSuccess()">Reset Password</button>
      </div>
    </div>

    <!-- SCREEN 4 – SUCCESS (fallback, hidden behind popup) -->
    <div class="screen" id="screen4">
      <div class="card-body" style="padding-top:36px;padding-bottom:36px;text-align:center;">
        <p style="color:var(--muted);font-size:.9rem;">Redirecting you to login…</p>
      </div>
    </div>

    <!-- CARD FOOTER -->
    <div class="card-footer">
      Remember your password? &nbsp;<a href="https://delicious4u.com/customer/login">Login here</a>
      &nbsp;&nbsp;|&nbsp;&nbsp;
      New user? &nbsp;<a href="https://delicious4u.com/customer/login">Register</a>
    </div>

  </div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">

<script>
const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
let timerInterval;

/* ── SCREEN SWITCH ── */
function show(id) {
  document.querySelectorAll('.screen').forEach(s => s.classList.remove('active'));
  document.getElementById('screen' + id).classList.add('active');
}

function setStep(n) {
  const subs = [
    'Reset your account password securely',
    'Enter the OTP sent to your email',
    'Set your new password'
  ];
  document.getElementById('headerSub').textContent = subs[n - 1];
  [1,2,3].forEach(i => {
    const el = document.getElementById('s' + i);
    el.classList.remove('active','done');
    if(i < n)       el.classList.add('done');
    else if(i == n) el.classList.add('active');
  });
}

/* ── FIX 1: OTP AUTO-ADVANCE ── */
document.querySelectorAll('.otp-digit').forEach((input, index, inputs) => {

  input.addEventListener('input', function () {
    // Allow only digits
    this.value = this.value.replace(/[^0-9]/g, '');

    if (this.value.length === 1 && index < inputs.length - 1) {
      inputs[index + 1].focus();
    }
  });

  input.addEventListener('keydown', function (e) {
    // On Backspace, clear current and go back
    if (e.key === 'Backspace') {
      if (this.value === '' && index > 0) {
        inputs[index - 1].focus();
        inputs[index - 1].value = '';
      } else {
        this.value = '';
      }
      e.preventDefault();
    }
    // Arrow key navigation
    if (e.key === 'ArrowLeft' && index > 0)              { inputs[index - 1].focus(); e.preventDefault(); }
    if (e.key === 'ArrowRight' && index < inputs.length - 1) { inputs[index + 1].focus(); e.preventDefault(); }
  });

  // Handle paste on any box — fill all 6
  input.addEventListener('paste', function (e) {
    e.preventDefault();
    const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '');
    inputs.forEach((box, i) => { box.value = pasted[i] || ''; });
    const next = Math.min(pasted.length, inputs.length - 1);
    inputs[next].focus();
  });

});

/* ── FIX 2: SUCCESS POPUP ── */
function showSuccessPopup() {
  document.getElementById('successPopup').classList.add('show');
}

/* ── SEND OTP ── */
function goStep2() {
  const email = document.getElementById('email').value;
  fetch("{{ route('forgot.sendOtp') }}", {
    method: "POST",
    headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
    body: JSON.stringify({ email: email })
  })
  .then(res => res.json())
  .then(data => {
    if(data.success) {
      document.getElementById('emailDisplay').textContent = email;
      setStep(2); show(2); startTimer();
    } else { alert(data.message); }
  });
}

/* ── VERIFY OTP ── */
function goStep3() {
  const otp = [...document.querySelectorAll('.otp-digit')].map(i => i.value).join('');
  fetch("{{ route('forgot.verifyOtp') }}", {
    method: "POST",
    headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
    body: JSON.stringify({ otp: otp })
  })
  .then(res => res.json())
  .then(data => {
    if(data.success) { setStep(3); show(3); }
    else { alert(data.message); }
  });
}

/* ── RESET PASSWORD ── */
function goSuccess() {
  const password = document.getElementById('np').value;
  const confirm  = document.getElementById('cp').value;
  fetch("{{ route('forgot.reset') }}", {
    method: "POST",
    headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf },
    body: JSON.stringify({ password: password, password_confirmation: confirm })
  })
  .then(res => res.json())
  .then(data => {
    if(data.success) {
      showSuccessPopup(); // ✅ Show popup instead of switching screen
    } else { alert(data.message); }
  });
}

/* ── TIMER ── */
function startTimer() {
  let sec = 30;
  const btn = document.getElementById('resendBtn');
  btn.disabled = true;
  timerInterval = setInterval(() => {
    sec--;
    document.getElementById('timer').textContent = sec;
    if(sec <= 0) {
      clearInterval(timerInterval);
      btn.disabled = false;
      btn.innerHTML = "Resend OTP";
    }
  }, 1000);
}

/* ── STRENGTH CHECKER ── */
function checkStrength() {
  const val = document.getElementById('np').value;
  const bar = document.getElementById('strengthBar');
  const lbl = document.getElementById('strengthLabel');
  let score = 0;
  if(val.length >= 8)          score++;
  if(/[A-Z]/.test(val))        score++;
  if(/[0-9]/.test(val))        score++;
  if(/[^A-Za-z0-9]/.test(val)) score++;
  const levels = [
    { w:'0%',   bg:'#ccc',     t:'Password strength: —'  },
    { w:'33%',  bg:'#e74c3c',  t:'Strength: Weak'         },
    { w:'66%',  bg:'#f39c12',  t:'Strength: Medium'       },
    { w:'100%', bg:'#27ae60',  t:'Strength: Strong ✓'     },
    { w:'100%', bg:'#1e8449',  t:'Strength: Very Strong ✓' }
  ];
  const l = levels[score];
  bar.style.width = l.w; bar.style.background = l.bg;
  lbl.textContent = l.t;
}
</script>
@endsection
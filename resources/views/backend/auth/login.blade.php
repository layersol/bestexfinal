<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Bestex B2B : Login</title>

<style>

:root{
--accent:#1ba3e2;
--accent2:#4cc3ff;
--muted:#6b7280;
--card-bg: rgba(255,255,255,0.9);
font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial;
}

html,body{
height:100%;
margin:0;
background:linear-gradient(135deg,#e6f3ff,#f8f0ff);
overflow-x:hidden;
}

/* background glow */

body:before{
content:"";
position:fixed;
width:500px;
height:500px;
background:radial-gradient(circle,#4cc3ff40,transparent);
top:-150px;
left:-150px;
z-index:-1;
}

body:after{
content:"";
position:fixed;
width:500px;
height:500px;
background:radial-gradient(circle,#cfa9ff40,transparent);
bottom:-150px;
right:-150px;
z-index:-1;
}

/* layout */

.wrap{
min-height:100vh;
display:flex;
align-items:center;
justify-content:center;
padding:32px;
box-sizing:border-box;
}

/* card */

.card{
width:100%;
max-width:1100px;
background:var(--card-bg);
border-radius:20px;
box-shadow:0 20px 50px rgba(0,0,0,0.08);
display:flex;
overflow:hidden;
backdrop-filter:blur(12px);
}

/* left panel */

.left{
flex:1.05;
min-width:320px;
padding:42px 36px;
background:
url('https://img.freepik.com/free-vector/worldwide-connection-gray-background-illustration-vector_53876-76827.jpg'),
linear-gradient(180deg,#ffffffcc,#ffffffcc);
display:flex;
flex-direction:column;
justify-content:center;
gap:20px;
}

.left .welcome{
font-weight:700;
color:#0b6a96;
font-size:24px;
}

.biglogo{
width:84px;
height:84px;
border-radius:50%;
background:white;
display:flex;
align-items:center;
justify-content:center;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.left p{
margin:0;
color:var(--muted);
font-size:14px;
}

/* right panel */

.right{
width:420px;
padding-top:6%;
display:flex;
flex-direction:column;
gap:14px;
align-items:center;
}

.brand{
display:flex;
align-items:center;
gap:12px;
margin-bottom:6px;
}

.brand img{
height:70px;
width:auto;
display:block;
margin-left:auto;
margin-right:auto;
transition:.3s;
}

.brand img:hover{
transform:scale(1.05);
}

/* fields */

.field{
display:flex;
border-radius:8px;
align-items:center;
position:relative;
background:white;
border:1px solid #e5e7eb;
transition:.25s;
}

.field:hover{
box-shadow:0 5px 14px rgba(0,0,0,0.05);
}

.field:focus-within{
border-color:var(--accent);
box-shadow:0 0 0 3px #1ba3e21a;
}

.input{
border:0;
padding:13px 10px;
font-size:15px;
outline:none;
background:transparent;
width:100%;
}

.icon{
position:absolute;
left:10px;
font-size:16px;
color:#888;
}

.field .input{
padding-left:35px;
}

.form-row{
margin-bottom:12px;
}

.show-pass{
position:absolute;
right:8px;
top:50%;
transform:translateY(-50%);
border:0;
background:transparent;
cursor:pointer;
padding:6px;
font-size:20px;
color:var(--muted);
}

/* links */

.links{
display:flex;
justify-content:space-between;
align-items:center;
font-size:13px;
margin-top:4px;
}

.links a{
text-decoration:none;
color:var(--muted);
transition:.2s;
}

.links a:hover{
color:var(--accent);
}

/* button */

.btn{
margin-top:8px;
padding:13px 18px;
background:linear-gradient(135deg,var(--accent),var(--accent2));
color:white;
border:0;
width:100%;
border-radius:25px;
font-weight:600;
cursor:pointer;
letter-spacing:.5px;
transition:.25s;
box-shadow:0 10px 25px rgba(27,163,226,0.35);
}

.btn:hover{
transform:translateY(-2px);
box-shadow:0 14px 30px rgba(27,163,226,0.45);
}

.btn:active{
transform:scale(.97);
}

/* footer */

.small-muted{
color:#444;
font-size:13px;
text-align:center;
margin-top:15px;
font-weight:bold;
}

/* responsive */

@media (max-width:768px){

.left{
display:none;
}

.right{
width:100%!important;
max-width:350px;
margin:0 auto;
padding:25px;
}

.brand{
width:100%;
display:flex;
justify-content:center;
text-align:center;
}

.brand img{
display:block;
margin:0 auto;
}

.small-muted{
font-size:11px;
}

}

.logReg{
    background-color: red;
}

</style>
</head>

<body>

<div class="wrap">

<div class="card" role="main" aria-labelledby="login-title">

<!-- LEFT -->

<div class="left">

<div style="display:flex;align-items:center;justify-content:space-between;">

<div>
<div class="welcome">WELCOME TO BESTEX TRAVELS</div>
<p>Book Airline, Train, Bus & Hotels — All In One Place.</p>
</div>

<div class="biglogo">
<img src="{{asset('assets/img/login.png')}}" style="width:64px;height:64px;object-fit:contain;">
</div>

</div>

<img src="{{asset('assets/img/img-login.png')}}" />

<div style="margin-top:auto;color:var(--muted);font-size:13px;">
Secure login • Fast bookings • 24/7 support
</div>

</div>

<!-- RIGHT -->

<div class="right">

<div class="brand">
<a href="{{ url('/') }}">
<img src="{{asset('frontend/img/newlogo.jpg')}}" alt="bestex logo">
</a>
</div>

<form method="POST" action="{{route('login')}}">
@csrf

<div>

<label for="user" style="font-size:13px;color:var(--muted)">Email ID</label>

<div class="field form-row">

<span class="icon">👤</span>

<input id="user" name="email" class="input" placeholder="Enter Your Email ID" type="text"/>

</div>

</div>

<div>

<label for="password" style="font-size:13px;color:var(--muted)">Password</label>

<div class="field form-row">

<span class="icon">🔒</span>

<input id="password" name="password" class="input" placeholder="Enter Your Password" type="password"/>

<button class="show-pass" id="togglePass">👁</button>

</div>

</div>

<!--<div class="links">-->

<!--<a href="#" id="signup">Register</a>-->

<!--<a href="#" id="forgot">Forgot Password</a>-->

<!--</div>-->

<div class="links" style="margin-bottom: 8px;">
    <label class="remember-label">
        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
        <span>Remember Me</span>
    </label>

    <a href="#" id="forgot">Forgot Password</a>
</div>

<button class="btn" id="loginBtn">LOGIN</button>

<div class="small-muted">
About Us | Privacy Policy | Terms and Conditions
</div>

</form>

</div>

</div>

</div>

<script>

const pass = document.getElementById('password');
const toggle = document.getElementById('togglePass');

toggle.addEventListener('click', (e) => {

e.preventDefault();

if (pass.type === 'password') {
pass.type = 'text';
toggle.textContent = '🕶️';
} else {
pass.type = 'password';
toggle.textContent = '👁';
}

});

</script>

</body>
</html>
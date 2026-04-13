
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin - Sistem Informasi Sekolah</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
background:#052270;
min-height:100vh;
display:flex;
align-items:center;
justify-content:center;
font-family:'Segoe UI',sans-serif;
}

.login-card{
background:#ffffff;
border-radius:20px;
box-shadow:0 15px 35px rgba(0,0,0,0.12);
padding:40px;
transition:0.3s;
border:1px solid #f1f1f1;
}

.login-card:hover{
transform:translateY(-5px);
box-shadow:0 20px 45px rgba(0,0,0,0.18);
}

.login-header{
text-align:center;
margin-bottom:30px;
}

.logo-sekolah{
width:90px;
height:90px;
object-fit:contain;
margin-bottom:15px;
}

.form-control{
border-radius:10px;
padding:10px;
border:1px solid #e0e0e0;
}

.form-control:focus{
box-shadow:none;
border-color:#4e73df;
}

.btn-login{
background:#4e73df;
border:none;
padding:12px;
font-weight:600;
border-radius:10px;
transition:0.3s;
}

.btn-login:hover{
background:#2e59d9;
transform:translateY(-2px);
box-shadow:0 10px 20px rgba(78,115,223,0.4);
}

.back-link{
font-size:14px;
}

.footer-text{
font-size:12px;
color:#888;
margin-top:10px;
}

</style>
</head>

<body>

<div class="container">
<div class="row justify-content-center">

<div class="col-md-6 col-lg-4">

<div class="login-card">

<div class="login-header">

<img src="{{ asset('images/logo.png') }}" class="logo-sekolah">

<h3>Admin Login</h3>
<p class="text-muted">Sistem Informasi Sekolah</p>

</div>

@if ($errors->any())
<div class="alert alert-danger">
<i class="fas fa-exclamation-circle me-2"></i>
{{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('admin.login.submit') }}">
@csrf

<div class="mb-3">

<label class="form-label fw-bold">
<i class="fas fa-user me-2"></i>Username
</label>

<input type="text"
class="form-control @error('username') is-invalid @enderror"
name="username"
value="{{ old('username') }}"
placeholder="Masukkan Username"
required>

</div>

<div class="mb-4">

<label class="form-label fw-bold">
<i class="fas fa-lock me-2"></i>Password
</label>

<div class="input-group">

<input type="password"
class="form-control @error('password') is-invalid @enderror"
name="password"
id="password"
placeholder="Masukkan Password"
required>

<button class="btn btn-outline-secondary" type="button" id="togglePassword">
<i class="fas fa-eye"></i>
</button>

</div>

</div>

<button type="submit" class="btn btn-login w-100 text-white">
<i class="fas fa-sign-in-alt me-2"></i>
Masuk Admin
</button>

</form>

<div class="text-center mt-3">

<a href="{{ url('/') }}" class="text-decoration-none back-link">
<i class="fas fa-arrow-left"></i> Kembali ke Beranda
</a>

<div class="footer-text">
© {{ date('Y') }} Sistem Informasi Sekolah
</div>

</div>

</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.getElementById('togglePassword').addEventListener('click',function(){

const password=document.getElementById('password');
const icon=this.querySelector('i');

if(password.type==="password"){
password.type="text";
icon.classList.remove('fa-eye');
icon.classList.add('fa-eye-slash');
}else{
password.type="password";
icon.classList.remove('fa-eye-slash');
icon.classList.add('fa-eye');
}

});

</script>

</body>
</html>


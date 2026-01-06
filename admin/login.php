<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="dist/css/adminlte.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="dist/css/login.css">

<title>Login</title>

<style>
  .login-box{
      transition:.4s ease;
  }
  body.swal-active .login-box{
      filter:blur(6px);
      transform:scale(.97);
      opacity:.85;
      pointer-events:none;
  }

  /* ==== SWEETALERT GLOW ==== */
  .swal-glow-success{
      border-radius:24px!important;
      border:2px solid rgba(48,133,214,.7);
      box-shadow:0 0 20px rgba(48,133,214,.7),
                0 0 60px rgba(48,133,214,.45);
      animation:glowBlue 2s infinite alternate;
  }
  .swal-glow-error{
      border-radius:24px!important;
      border:2px solid rgba(220,53,69,.7);
      box-shadow:0 0 20px rgba(220,53,69,.7),
                0 0 60px rgba(220,53,69,.45);
      animation:glowRed 2s infinite alternate;
  }
  @keyframes glowBlue{
      from{box-shadow:0 0 15px rgba(48,133,214,.4)}
      to{box-shadow:0 0 60px rgba(48,133,214,.9)}
  }
  @keyframes glowRed{
      from{box-shadow:0 0 15px rgba(220,53,69,.4)}
      to{box-shadow:0 0 60px rgba(220,53,69,.9)}
  }
</style>
</head>

<body class="login-page">

<div class="login-box">
<div class="card">
<div class="card-body login-card-body">

<p class="login-box-msg"><b>Sign in to start your session</b></p>

<form id="formLogin">
  <div class="input-group mb-3">
    <input type="email" name="email" class="form-control" placeholder="Email" required>
    <div class="input-group-text"><i class="bi bi-envelope"></i></div>
  </div>

  <div class="input-group mb-3">
    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
    <div class="input-group-text" onclick="togglePassword()" style="cursor:pointer">
      <i class="bi bi-eye"></i>
    </div>
  </div>

  <button type="submit" class="btn btn-login w-100 mb-3">Log in</button>
</form>

<div class="signup-box text-center">
    <p>Belum punya akun?</p>
    <a href="register.php" class="btn btn-signup">Sign Up</a>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function togglePassword(){
    const pwd=document.getElementById('password');
    pwd.type=pwd.type==='password'?'text':'password';
}

document.getElementById('formLogin').addEventListener('submit',function(e){
    e.preventDefault();

    fetch('proses_login.php',{
        method:'POST',
        body:new FormData(this)
    })
    .then(res=>res.json())
    .then(data=>{

        document.body.classList.add('swal-active');

        if(data.status==='success'){
            Swal.fire({
                customClass:{popup:'swal-glow-success'},
                backdrop:'rgba(0,0,0,.45)',
                showConfirmButton:false,
                timer:2300,
                allowOutsideClick:false,

                html:`
                <div style="text-align:center">
                    <svg width="90" height="90" viewBox="0 0 70 70">
                        <defs>
                            <filter id="glow">
                                <feGaussianBlur stdDeviation="3"/>
                                <feMerge>
                                    <feMergeNode/>
                                    <feMergeNode in="SourceGraphic"/>
                                </feMerge>
                            </filter>
                        </defs>
                        <circle cx="35" cy="35" r="32"
                            fill="none" stroke="#3085d6" stroke-width="4"
                            filter="url(#glow)"
                            stroke-dasharray="200"
                            stroke-dashoffset="200"
                            style="animation:circle 1s forwards"/>
                        <polyline points="20,37 32,48 50,24"
                            fill="none" stroke="#3085d6" stroke-width="4"
                            filter="url(#glow)"
                            stroke-dasharray="60"
                            stroke-dashoffset="60"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            style="animation:check .6s forwards 1s"/>
                    </svg>
                    <h3 style="color:#3085d6;margin-top:10px">Login Berhasil</h3>
                    <p>Selamat datang <b>${data.nama}</b><br>Sebagai <small>${data.posisi}</small></p>
                </div>
                <style>
                @keyframes circle{to{stroke-dashoffset:0}}
                @keyframes check{to{stroke-dashoffset:0}}
                </style>
                `
            });

            setTimeout(()=>document.body.style.opacity='0',1800);
            setTimeout(()=>location.href='dashboard.php',2400);

        }else{
            Swal.fire({
                customClass:{popup:'swal-glow-error'},
                backdrop:'rgba(0,0,0,.45)',
                icon:'error',
                title:'Login Gagal',
                text:'Email atau password salah'
            }).then(()=>{
                document.body.classList.remove('swal-active');
            });
        }
    });
});
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Laboratorio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<style>
    body{
        min-height:100vh;
        background:linear-gradient(135deg,#0f172a,#1d4ed8,#7e22ce);
        display:flex;
        justify-content:center;
        align-items:center;
        font-family:'Segoe UI',sans-serif;
    }

    .login-box{
        width:100%;
        max-width:630px;
        background:rgba(255,255,255,.13);
        backdrop-filter:blur(15px);
        border-radius:35px;
        padding:55px;
        box-shadow:0 25px 50px rgba(0,0,0,.35);
        color:white;
        text-align:center;
    }

    .logo{
        width:95px;
        height:95px;
        margin:0 auto 20px;
        border-radius:50%;
        background:linear-gradient(135deg,#2563eb,#9333ea);
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:38px;
        font-weight:900;
        box-shadow:0 15px 30px rgba(0,0,0,.35);
        border:3px solid rgba(255,255,255,.35);
    }

    .nombre{
        font-size:44px;
        font-weight:800;
        margin-bottom:8px;
    }

    .subtitulo{
        font-size:22px;
        opacity:.85;
        margin-bottom:35px;
    }

    .form-control{
        height:65px;
        border:none;
        border-radius:18px;
        background:rgba(255,255,255,.17);
        color:white;
        font-size:22px;
        padding-left:25px;
    }

    .form-control::placeholder{
        color:rgba(255,255,255,.85);
    }

    .form-control:focus{
        background:rgba(255,255,255,.24);
        color:white;
        box-shadow:none;
    }

    .btn-login{
        width:100%;
        height:65px;
        border:none;
        border-radius:18px;
        background:linear-gradient(90deg,#2563eb,#9333ea);
        color:white;
        font-size:24px;
        font-weight:800;
        transition:.3s;
    }

    .btn-login:hover{
        transform:translateY(-2px);
        opacity:.92;
    }

    .footer-text{
        margin-top:30px;
        font-size:18px;
        opacity:.8;
    }
</style>

<div class="login-box">

    <div class="logo">
        DLP
    </div>

    <h1 class="nombre">
        David Limachi Poma
    </h1>

    <p class="subtitulo">
        Laboratorio Laravel y Sesiones
    </p>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <div class="mb-4">
            <input type="text" name="usuario" class="form-control" placeholder="Usuario" required>
        </div>

        <div class="mb-4">
            <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
        </div>

        <button type="submit" class="btn-login">
            Ingresar
        </button>
    </form>

    <div class="footer-text">
        Sistema de gestión de usuarios
    </div>

</div>

</body>
</html>
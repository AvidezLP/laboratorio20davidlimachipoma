<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            min-height:100vh;
            background:linear-gradient(135deg,#0f172a,#1d4ed8,#7e22ce);
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:'Segoe UI',sans-serif;
        }

        .perfil-box{
            width:100%;
            max-width:600px;
            background:rgba(255,255,255,.12);
            backdrop-filter:blur(14px);
            border-radius:25px;
            padding:40px;
            box-shadow:0 20px 40px rgba(0,0,0,.3);
            color:white;
        }

        .avatar{
            width:120px;
            height:120px;
            border-radius:50%;
            background:linear-gradient(135deg,#2563eb,#9333ea);
            display:flex;
            justify-content:center;
            align-items:center;
            font-size:45px;
            margin:auto;
            margin-bottom:20px;
            font-weight:bold;
        }

        .title{
            text-align:center;
            font-size:40px;
            font-weight:700;
            margin-bottom:10px;
        }

        .subtitle{
            text-align:center;
            opacity:.8;
            margin-bottom:35px;
        }

        .info-card{
            background:rgba(255,255,255,.12);
            border-radius:18px;
            padding:18px;
            margin-bottom:18px;
        }

        .label{
            font-size:14px;
            opacity:.7;
        }

        .value{
            font-size:22px;
            font-weight:600;
        }

        .btn-logout{
            width:100%;
            height:55px;
            border:none;
            border-radius:14px;
            background:linear-gradient(90deg,#dc2626,#ef4444);
            color:white;
            font-size:18px;
            font-weight:bold;
            margin-top:25px;
            text-decoration:none;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .btn-logout:hover{
            color:white;
            opacity:.9;
        }

    </style>

</head>
<body>

<div class="perfil-box">

    <div class="avatar">
        {{ strtoupper(substr(session('nombre_completo'),0,1)) }}
    </div>

    <h1 class="title">
        Mi Perfil
    </h1>

    <p class="subtitle">
        Panel de usuario
    </p>

    <div class="info-card">

        <div class="label">
            Nombre Completo
        </div>

        <div class="value">
            {{ session('nombre_completo') }}
        </div>

    </div>

    <div class="info-card">

        <div class="label">
            Usuario
        </div>

        <div class="value">
            {{ session('usuario') }}
        </div>

    </div>

    <div class="info-card">

        <div class="label">
            Rol
        </div>

        <div class="value">
            {{ session('rol') }}
        </div>

    </div>

    <a href="/logout" class="btn-logout">
        Cerrar sesión
    </a>

</div>

</body>
</html>
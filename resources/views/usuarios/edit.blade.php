<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<style>
    body{
        min-height:100vh;
        background:linear-gradient(135deg,#0f172a,#1d4ed8,#7e22ce);
        font-family:'Segoe UI',sans-serif;
        display:flex;
        align-items:center;
        justify-content:center;
        padding:30px;
    }

    .edit-card{
        width:100%;
        max-width:650px;
        background:rgba(255,255,255,.13);
        backdrop-filter:blur(15px);
        border-radius:25px;
        padding:40px;
        box-shadow:0 20px 40px rgba(0,0,0,.35);
        color:white;
    }

    .icon-box{
        width:80px;
        height:80px;
        border-radius:50%;
        background:linear-gradient(135deg,#2563eb,#9333ea);
        display:flex;
        justify-content:center;
        align-items:center;
        font-size:35px;
        margin:auto;
        margin-bottom:20px;
        box-shadow:0 10px 25px rgba(0,0,0,.3);
    }

    h1{
        text-align:center;
        font-size:38px;
        font-weight:800;
        margin-bottom:8px;
    }

    .subtitle{
        text-align:center;
        opacity:.8;
        margin-bottom:30px;
    }

    label{
        font-weight:600;
        margin-bottom:8px;
    }

    .form-control,
    .form-select{
        height:52px;
        border:none;
        border-radius:14px;
        background:rgba(255,255,255,.18);
        color:white;
        padding-left:15px;
    }

    .form-control:focus,
    .form-select:focus{
        background:rgba(255,255,255,.25);
        color:white;
        box-shadow:none;
    }

    .form-control::placeholder{
        color:#ddd;
    }

    .form-select option{
        color:#111827;
    }

    .btn-update{
        height:52px;
        border:none;
        border-radius:14px;
        background:linear-gradient(90deg,#16a34a,#22c55e);
        color:white;
        font-size:17px;
        font-weight:700;
        padding:0 30px;
    }

    .btn-update:hover{
        color:white;
        opacity:.9;
    }

    .btn-back{
        height:52px;
        border-radius:14px;
        padding:13px 30px;
        background:rgba(255,255,255,.18);
        color:white;
        text-decoration:none;
        font-weight:700;
    }

    .btn-back:hover{
        color:white;
        background:rgba(255,255,255,.25);
    }
</style>

<div class="edit-card">

    <div class="icon-box">
        ✏️
    </div>

    <h1>Editar Usuario</h1>

    <p class="subtitle">
        Actualiza los datos del usuario seleccionado
    </p>

    <form method="POST" action="/admin/usuarios/{{ $usuario->id }}">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nombre Completo:</label>
            <input
                type="text"
                name="nombre_completo"
                class="form-control"
                value="{{ $usuario->nombre_completo }}"
                required
            >
        </div>

        <div class="mb-3">
            <label>Usuario:</label>
            <input
                type="text"
                name="usuario"
                class="form-control"
                value="{{ $usuario->usuario }}"
                required
            >
        </div>

        <div class="mb-3">
            <label>Nueva Contraseña:</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Déjalo vacío para mantener la contraseña actual"
            >
        </div>

        <div class="mb-4">
            <label>Rol:</label>
            <select name="rol" class="form-select">
                <option value="admin" {{ $usuario->rol == 'admin' ? 'selected' : '' }}>
                    Administrador
                </option>

                <option value="usuario" {{ $usuario->rol == 'usuario' ? 'selected' : '' }}>
                    Usuario
                </option>
            </select>
        </div>

        <div class="d-flex justify-content-between gap-3">
            <a href="/admin/usuarios" class="btn-back w-50 text-center">
                Volver
            </a>

            <button type="submit" class="btn-update w-50">
                Actualizar
            </button>
        </div>

    </form>

</div>

</body>
</html>
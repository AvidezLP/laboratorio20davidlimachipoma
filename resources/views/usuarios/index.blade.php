<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            min-height:100vh;
            background:linear-gradient(135deg,#0f172a,#1d4ed8,#7e22ce);
            font-family:'Segoe UI',sans-serif;
            padding:40px;
        }

        .panel{
            background:rgba(255,255,255,.12);
            backdrop-filter:blur(14px);
            border-radius:25px;
            padding:35px;
            box-shadow:0 20px 40px rgba(0,0,0,.3);
            color:white;
        }

        .title{
            font-size:42px;
            font-weight:700;
        }

        .subtitle{
            opacity:.8;
        }

        .btn-gradient{
            background:linear-gradient(90deg,#2563eb,#9333ea);
            border:none;
            color:white;
            border-radius:12px;
            padding:12px 25px;
            text-decoration:none;
        }

        .btn-gradient:hover{
            color:white;
            opacity:.9;
        }

        .table{
            margin-top:30px;
            overflow:hidden;
            border-radius:20px;
        }

        .table thead{
            background:#111827;
            color:white;
        }

        .table tbody tr{
            background:rgba(255,255,255,.08);
            color:white;
        }

        .badge-admin{
            background:#9333ea;
            padding:8px 14px;
            border-radius:10px;
        }

        .badge-user{
            background:#2563eb;
            padding:8px 14px;
            border-radius:10px;
        }

    </style>

</head>
<body>

<div class="container">

    <div class="panel">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h1 class="title">
                    Panel Administrador
                </h1>

                <p class="subtitle">
                    Bienvenido {{ session('nombre_completo') }}
                </p>
            </div>

            <div>

                <a href="/admin/usuarios/create" class="btn-gradient">
                    + Nuevo Usuario
                </a>

                <a href="/logout" class="btn btn-danger rounded-pill ms-2 px-4">
                    Salir
                </a>

            </div>

        </div>

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Completo</th>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @foreach($usuarios as $usuario)

                <tr>

                    <td>{{ $usuario->id }}</td>

                    <td>{{ $usuario->nombre_completo }}</td>

                    <td>{{ $usuario->usuario }}</td>

                    <td>

                        @if($usuario->rol == 'admin')

                            <span class="badge-admin">
                                Administrador
                            </span>

                        @else

                            <span class="badge-user">
                                Usuario
                            </span>

                        @endif

                    </td>

                    <td>

                        <a
                            href="/admin/usuarios/{{ $usuario->id }}/edit"
                            class="btn btn-warning btn-sm"
                        >
                            Editar
                        </a>

                        <form
                            action="/admin/usuarios/{{ $usuario->id }}"
                            method="POST"
                            style="display:inline"
                        >

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
                                Eliminar
                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
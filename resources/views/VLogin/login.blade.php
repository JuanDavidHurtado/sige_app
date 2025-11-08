<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIGE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

    <div class="card shadow p-4" style="width: 350px;">
        <h4 class="text-center mb-4">Inicio de Sesión</h4>

        {{-- Mensaje de error si las credenciales son inválidas --}}
        @if ($errors->has('login_error'))
            <div class="alert alert-danger text-center p-2 mb-3">
                {{ $errors->first('login_error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-3">
                <label for="usuLogin" class="form-label">Usuario</label>
                <input 
                    type="text" 
                    class="form-control" 
                    id="usuLogin" 
                    name="usuLogin" 
                    required 
                    placeholder="Usuario"
                    autofocus>
            </div>

            <div class="mb-3">
                <label for="usuClave" class="form-label">Contraseña</label>
                <input 
                    type="password" 
                    class="form-control" 
                    id="usuClave" 
                    name="usuClave" 
                    required 
                    placeholder="Contraseña">
            </div>

            <button type="submit" class="btn btn-primary w-100">Ingresar</button>
        </form>
    </div>

</body>
</html>

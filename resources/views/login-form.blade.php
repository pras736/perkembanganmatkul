<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light d-flex align-items-center justify-content-center vh-100">

    <div class="card shadow-lg p-4" style="width: 400px;">
        <h3 class="text-center mb-4">Login Form</h3>

        @if (isset($info))
            @if ($info == 'success')
                <div class="alert alert-success text-center">
                    {{ $message }}
                </div>
            @elseif($info == 'error')
                <div class="alert alert-danger text-center">
                    {{ $message }}
                </div>
            @endif
        @endif

        <form action="/auth/login" method="POST">
            @csrf
            <div class="form-group mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username" class="form-control"
                    placeholder="Masukkan Username" required>
            </div>

            <div class="form-group mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control"
                    placeholder="Masukkan Password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold">
                Login
            </button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

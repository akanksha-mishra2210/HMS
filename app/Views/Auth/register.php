<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <h2>Register</h2>

    <form action="<?= site_url('registerUser') ?>" method="post">

        <input type="text"
               name="username"
               class="form-control mb-3"
               placeholder="Username">

        <input type="email"
               name="email"
               class="form-control mb-3"
               placeholder="Email">

        <input type="password"
               name="password"
               class="form-control mb-3"
               placeholder="Password">

        <button class="btn btn-primary">
            Register
        </button>

    </form>

    <a href="<?= base_url('/') ?>">
        Login
    </a>

</div>

</body>
</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="container py-5">
    <h3>Create an Account</h3>
    <form id="registerForm" method="POST" action="handleforms.php">
        <input type="hidden" name="action" value="register">

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" id="username" class="form-control" placeholder="Username">
        </div>

        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="firstname" id="firstname" class="form-control" placeholder="First Name">
        </div>

        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="lastname" id="lastname" class="form-control" placeholder="Last Name">
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" id="password" class="form-control"
                placeholder="Password (min 8 chars)">
        </div>

        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" id="confirm_password" class="form-control" placeholder="Confirm Password">
        </div>

        <button type="submit" class="btn btn-success">Register</button>
        <a href="login.php" class="btn btn-link">Back to Login</a>
    </form>

    <script>
    const form = document.getElementById('registerForm');
    const usernameInput = document.getElementById('username');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const username = usernameInput.value.trim();
        const firstname = document.getElementById('firstname').value.trim();
        const lastname = document.getElementById('lastname').value.trim();
        const password = document.getElementById('password').value.trim();
        const confirmPassword = document.getElementById('confirm_password').value.trim();

        if (!username || !firstname || !lastname || !password || !confirmPassword) {
            return Swal.fire({
                icon: 'warning',
                title: 'Missing fields',
                text: 'Please fill in all fields.',
            });
        }

        if (password.length < 8) {
            return Swal.fire({
                icon: 'error',
                title: 'Weak password',
                text: 'Password must be at least 8 characters long.',
            });
        }

        if (password !== confirmPassword) {
            return Swal.fire({
                icon: 'error',
                title: 'Password mismatch',
                text: 'Password and Confirm Password do not match.',
            });
        }

        const response = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'check_username',
                username
            })
        });
        const data = await response.json();

        if (data.exists) {
            return Swal.fire({
                icon: 'error',
                title: 'Username taken',
                text: 'That username is already in use. Please choose another one.',
            });
        }

        form.submit();
    });
    </script>
</body>

</html>
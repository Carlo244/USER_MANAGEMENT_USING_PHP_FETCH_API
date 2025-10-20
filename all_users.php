<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
if ($_SESSION['user']['is_admin'] == 0) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="p-4">
    <div class="container">
        <h3>All Users</h3>
        <div class="mb-3">
            <input type="text" id="search" class="form-control" placeholder="Search users...">
        </div>
        <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Add User</button>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Admin</th>
                    <th>Date Added</th>
                </tr>
            </thead>
            <tbody id="userTable"></tbody>
        </table>
        <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Add User</h5>
                </div>
                <div class="modal-body">
                    <form id="addForm">
                        <input class="form-control mb-2" name="username" placeholder="Username" required>
                        <input class="form-control mb-2" name="firstname" placeholder="First Name" required>
                        <input class="form-control mb-2" name="lastname" placeholder="Last Name" required>
                        <input class="form-control mb-2" name="password" type="password" placeholder="Password"
                            required>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_admin" id="isAdmin">
                            <label class="form-check-label" for="isAdmin">Admin?</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" id="saveUser">Save</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    const userTable = document.getElementById('userTable');
    const search = document.getElementById('search');

    // Load users
    function loadUsers(query = '') {
        fetch('api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'get_users',
                    search: query
                })
            })
            .then(r => r.json())
            .then(data => {
                userTable.innerHTML = '';
                if (data.success && Array.isArray(data.data)) {
                    data.data.forEach(u => {
                        userTable.innerHTML += `
                        <tr>
                            <td>${u.user_id}</td>
                            <td>${u.username}</td>
                            <td>${u.firstname}</td>
                            <td>${u.lastname}</td>
                            <td>${u.is_admin == 1 ? 'Yes' : 'No'}</td>
                            <td>${u.date_added}</td>
                        </tr>`;
                    });
                } else {
                    userTable.innerHTML = '<tr><td colspan="6" class="text-center">No users found</td></tr>';
                }
            });
    }

    search.addEventListener('keyup', () => loadUsers(search.value));

    document.getElementById('saveUser').onclick = async () => {
        const form = document.getElementById('addForm');
        const formData = Object.fromEntries(new FormData(form).entries());
        formData.is_admin = document.getElementById('isAdmin').checked ? 1 : 0;

        // Validation
        if (!formData.username || !formData.firstname || !formData.lastname || !formData.password) {
            return Swal.fire('Missing fields', 'Please fill out all fields.', 'warning');
        }
        if (formData.password.length < 8) {
            return Swal.fire('Weak password', 'Password must be at least 8 characters long.', 'error');
        }

        // Check if username already exists
        const checkRes = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'check_username',
                username: formData.username
            })
        });
        const checkData = await checkRes.json();

        if (checkData.exists) {
            return Swal.fire('Duplicate username', 'This username is already taken.', 'error');
        }

        // Add user
        const res = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'add_user',
                user: formData
            })
        });
        const data = await res.json();

        if (data.success) {
            Swal.fire('Success', 'User added successfully!', 'success');
            loadUsers();
            form.reset();
            bootstrap.Modal.getInstance(document.getElementById('addModal')).hide();
        } else {
            Swal.fire('Error', data.message || 'Failed to add user.', 'error');
        }
    };

    loadUsers();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
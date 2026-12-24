<?php
session_start();
include "../includes/header.php";
include "../includes/sidebar.php";
include "../includes/topbar.php";
?>

<div class="page-wrapper">
 <div class="page-header">
    <h2>Users Management</h2>

    <button class="primary-btn" onclick="openModal()">
        + Create User
    </button>
</div>

   <input id="search" class="search-input" placeholder="Search users...">

<div class="table-card">
            <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="text-align:left;border-bottom:1px solid #ddd;">
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Last Login</th>
                    <th>Total</th>
                    <th>Active</th>
                    <th>Pending</th>
                    <th>Closed</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="usersBody"></tbody>
        </table>
    </div>
</div>

<div id="userModal" class="modal-overlay">

<div class="modal-box">
            <h3 style="margin-bottom:15px;">Create User</h3>

        <input id="full_name" placeholder="Full Name"
            style="width:100%;padding:10px;margin-bottom:10px;border:1px solid #ccc;border-radius:5px;">

        <input id="password" type="password" placeholder="Password"
            style="width:100%;padding:10px;margin-bottom:10px;border:1px solid #ccc;border-radius:5px;">

        <select id="role"
            style="width:100%;padding:10px;margin-bottom:15px;border:1px solid #ccc;border-radius:5px;">
            <option value="user">User</option>
            <option value="admin">Admin</option>
            <option value="super_admin">Super Admin</option>
        </select>

<div class="modal-actions">
                <button onclick="createUser()"
                style="flex:1;background:#95298e;color:white;padding:10px;border:none;border-radius:5px;">
                Create
            </button>

            <button onclick="closeModal()"
                style="flex:1;background:#6b7280;color:white;padding:10px;border:none;border-radius:5px;">
                Close
            </button>
        </div>
    </div>
</div>

<script>
let users = [];

function loadUsers() {
    fetch("/projects/PC_STATUS/backend/api/users/activity.php")
        .then(res => res.json())
        .then(data => {
            if (!data.success) {
                alert(data.message || "Failed to load users");
                return;
            }

            users = data.data;
            render(users);
        })
        .catch(err => console.error(err));
}

function render(data) {
    let html = "";

    data.forEach(u => {
        const statusColor = u.status === "disabled" ? "#ef4444" : "#10b981";

        html += `
        <tr style="border-bottom:1px solid #eee;">
            <td>${u.id}</td>
            <td>${u.full_name}</td>

            <td>
                <select onchange="changeRole(${u.id}, this.value)"
                        style="padding:5px;">
                    <option value="user" ${u.role === 'user' ? 'selected' : ''}>User</option>
                    <option value="admin" ${u.role === 'admin' ? 'selected' : ''}>Admin</option>
                    <option value="super_admin" ${u.role === 'super_admin' ? 'selected' : ''}>Super Admin</option>
                </select>
            </td>

            <td>
              <span class="badge" style="background:${statusColor}">
    ${u.status || 'active'}
</span>
            </td>

            <td>${u.last_login || '-'}</td>
            <td>${u.total_tickets || 0}</td>
            <td>${u.active_tickets || 0}</td>
            <td>${u.pending_tickets || 0}</td>
            <td>${u.closed_tickets || 0}</td>
            <td>${u.created_at}</td>

            <td style="display:flex;gap:5px;flex-wrap:wrap;">
            
                <button onclick="toggleUser(${u.id})"
                    style="background:#f59e0b;color:white;border:none;padding:5px 8px;border-radius:4px;">
                    ${u.status === 'disabled' ? 'Activate' : 'Disable'}
                </button>

                <button onclick="deleteUser(${u.id})"
                    style="background:#ef4444;color:white;border:none;padding:5px 8px;border-radius:4px;">
                    Delete
                </button>

                <button onclick="resetPassword(${u.id})"
                    style="background:#3b82f6;color:white;border:none;padding:5px 8px;border-radius:4px;">
                    Reset
                </button>

            </td>
        </tr>
        `;
    });

    document.getElementById("usersBody").innerHTML = html;
}


document.getElementById("search").addEventListener("input", function() {
    const value = this.value.toLowerCase();

    const filtered = users.filter(u =>
        JSON.stringify(u).toLowerCase().includes(value)
    );

    render(filtered);
});

function openModal() {
    document.getElementById("userModal").style.display = "flex";
}

function closeModal() {
    document.getElementById("userModal").style.display = "none";
}


function createUser() {
    const full_name = document.getElementById("full_name").value.trim();
    const password = document.getElementById("password").value.trim();
    const role = document.getElementById("role").value;

    if (!full_name || !password) {
        alert("Please fill all fields.");
        return;
    }

    fetch("/projects/PC_STATUS/backend/api/users/create.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            full_name,
            password,
            role
        })
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert(data.message || "Failed to create user");
            return;
        }

        alert("User created successfully.");

        document.getElementById("full_name").value = "";
        document.getElementById("password").value = "";
        document.getElementById("role").value = "user";

        closeModal();
        loadUsers();
    })
    .catch(err => console.error(err));
}


function changeRole(id, role) {
    fetch("/projects/PC_STATUS/backend/api/users/update-role.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: new URLSearchParams({ id, role })
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert(data.message || "Failed to update role");
            return;
        }

        loadUsers();
    });
}


function toggleUser(id) {
    fetch("/projects/PC_STATUS/backend/api/users/toggle-status.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: new URLSearchParams({ id })
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert(data.message);
            return;
        }

        loadUsers();
    });
}


function deleteUser(id) {
    if (!confirm("Are you sure you want to delete this user?")) return;

    fetch("/projects/PC_STATUS/backend/api/users/delete.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: new URLSearchParams({ id })
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert(data.message || "Failed to delete user");
            return;
        }

        loadUsers();
    });
}


function resetPassword(id) {
    const newPass = prompt("Enter new password:");

    if (!newPass) return;

    fetch("/projects/PC_STATUS/backend/api/users/reset-password.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: new URLSearchParams({
            id: id,
            password: newPass
        })
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert(data.message || "Failed to reset password");
            return;
        }

        alert("Password reset successfully");
    })
    .catch(err => {
        console.error(err);
        alert("Error resetting password");
    });
}
loadUsers();
</script>
<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f4f7;
}


.page-wrapper {
    margin-left: 240px;
    margin-top:100px;
    padding: 20px;
    min-height: 100vh;
    transition: all 0.3s ease;
}


.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    flex-wrap: wrap;
    gap: 10px;
}

.page-header h2 {
    color: #95298e;
    font-size: 22px;
}


.primary-btn {
    background: #95298e;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s ease;
}

.primary-btn:hover {
    background: #7d2078;
    transform: translateY(-2px);
}


.search-input {
    padding: 10px;
    width: 260px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-bottom: 15px;
    outline: none;
    transition: 0.3s;
}

.search-input:focus {
    border-color: #95298e;
    box-shadow: 0 0 5px rgba(149, 41, 142, 0.3);
}


.table-card {
    background: white;
    padding: 15px;
    border-radius: 12px;
    overflow-x: auto;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}


table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}

thead th {
    text-align: left;
    padding: 12px;
    font-size: 13px;
    background: #fafafa;
    border-bottom: 1px solid #ddd;
}


tbody td {
    padding: 12px;
    font-size: 13px;
    border-bottom: 1px solid #eee;
}

tbody tr {
    transition: 0.2s;
}

tbody tr:hover {
    background: #f9f5ff;
}


.badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    color: white;
}


.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.6);
    
    justify-content: center;
    align-items: center;

    z-index: 99999 !important; 
}

.modal-box {
    background: white;
    padding: 25px;
    width: 420px;
    border-radius: 12px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);

    transform: translateY(-20px);
    opacity: 0;
    animation: fadeIn 0.25s ease forwards;

    position: relative;
    z-index: 100000;
}
#userModal {
    z-index: 9999 !important;
}

.modal-overlay {
    z-index: 9999 !important;
}

@keyframes fadeIn {
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.modal-box input,
.modal-box select {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    outline: none;
}

.modal-box input:focus,
.modal-box select:focus {
    border-color: #95298e;
}


.modal-actions {
    display: flex;
    gap: 10px;
}

.modal-actions button {
    flex: 1;
    padding: 10px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}


@media (max-width: 1024px) {
    .page-wrapper {
        margin-left: 0;
    }

    table {
        min-width: 800px;
    }
}

@media (max-width: 768px) {

    .page-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .search-input {
        width: 100%;
    }

    .modal-box {
        width: 90%;
    }

    table {
        min-width: 700px;
    }
}

@media (max-width: 480px) {

    .page-header h2 {
        font-size: 18px;
    }

    .primary-btn {
        width: 100%;
    }

    table {
        min-width: 600px;
    }
}
    </style>
<?php include "../includes/footer.php"; ?>
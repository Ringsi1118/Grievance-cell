<?php
session_start();
include("db/config.php");

$error = "";

if (isset($_POST['signup'])) {
    $admin_id = strtoupper(trim($_POST['admin_id']));
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = "admin";

    $stmt = mysqli_prepare($conn, "SELECT id FROM admins WHERE admin_id = ? OR email = ?");
    mysqli_stmt_bind_param($stmt, "ss", $admin_id, $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $error = "Admin ID or Email already exists.";
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO admins (admin_id, name, email, password, role) VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "sssss", $admin_id, $name, $email, $password, $role);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: admin_login.php");
            exit();
        } else {
            $error = "Signup failed. Please try again.";
        }
    }
}
?>
<?php include("header.php"); ?>

<div style="width:100%;max-width:420px;">
    <div class="glass-card">
        <div class="card-logo">🛡</div>
        <h3>Admin Sign Up</h3>
        <p class="subtitle">Create an administrator account</p>

        <?php if (!empty($error)) { ?>
            <div class="alert alert-danger mb-3"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Admin ID</label>
                <input type="text" name="admin_id" class="form-control" placeholder="e.g. ADMIN001" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Your full name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="admin@college.edu" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required>
            </div>
            <button type="submit" name="signup" class="btn btn-danger w-100">Create Admin Account</button>
        </form>

        <p class="text-center mt-4" style="font-size:13px;color:#6b7a99;">
            Already registered? <a href="admin_login.php">Login</a>
        </p>
    </div>
</div>

<?php include("footer.php"); ?>
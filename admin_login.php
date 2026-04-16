<?php
session_start();
include("db/config.php");

$error = "";

if (isset($_POST['login'])) {
    $admin_id = strtoupper(trim($_POST['admin_id']));
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM admins WHERE admin_id=?");
    mysqli_stmt_bind_param($stmt, "s", $admin_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($admin = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $admin['password'])) {
            unset($_SESSION['student_id']);
            $_SESSION['admin_id'] = $admin['id'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid Admin ID or Password.";
        }
    } else {
        $error = "Invalid Admin ID or Password.";
    }
}
?>
<?php include("header.php"); ?>

<div style="width:100%;max-width:420px;">
    <div class="glass-card">
        <div class="card-logo">🛡</div>
        <h3>Admin Login</h3>
        <p class="subtitle">Restricted access — admins only</p>

        <?php if (!empty($error)) { ?>
            <div class="alert alert-danger mb-3"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Admin ID</label>
                <input type="text" name="admin_id" class="form-control" placeholder="e.g. ADMIN001" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button name="login" class="btn btn-danger w-100">Login as Admin</button>
        </form>

        <p class="text-center mt-4" style="font-size:13px;color:#6b7a99;">
            Not an admin? <a href="student_signin.php">Student Login</a>
        </p>
    </div>
</div>

<?php include("footer.php"); ?>
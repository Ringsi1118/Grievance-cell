<?php
session_start();
include("db/config.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, email, password FROM students WHERE email=?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($student = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $student['password'])) {
            unset($_SESSION['admin_id']);
            $_SESSION['student_id']    = $student['id'];
            $_SESSION['student_email'] = $student['email'];
            header("Location: student_dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<?php include("header.php"); ?>

<div style="width:100%;max-width:420px;">
    <div class="glass-card">
        <div class="card-logo">🎓</div>
        <h3>Student Sign In</h3>
        <p class="subtitle">Access your grievance portal</p>

        <?php if (!empty($error)) { ?>
            <div class="alert alert-danger mb-3"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="you@college.edu" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Sign In</button>
        </form>

        <p class="text-center mt-4" style="font-size:13px;color:#6b7a99;">
            Don't have an account?
            <a href="student_signup.php">Create one</a>
        </p>
        <p class="text-center mt-2" style="font-size:13px;color:#6b7a99;">
            Admin? <a href="admin_login.php">Login here</a>
        </p>
    </div>
</div>

<?php include("footer.php"); ?>
<?php
session_start();
include("db/config.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reg_no = !empty($_POST['reg_no']) ? strtoupper(trim($_POST['reg_no'])) : NULL;
    $name   = !empty($_POST['name'])   ? trim($_POST['name'])               : NULL;
    $branch = !empty($_POST['branch']) ? trim($_POST['branch'])             : NULL;
    $email  = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Email and Password are required.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM students WHERE email=?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $error = "This email is already registered.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn,
                "INSERT INTO students (reg_no, name, email, branch, password) VALUES (?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "sssss", $reg_no, $name, $email, $branch, $hashed_password);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: student_signin.php");
                exit();
            } else {
                $error = "Signup failed. Please try again.";
            }
        }
    }
}
?>
<?php include("header.php"); ?>

<div style="width:100%;max-width:460px;">
    <div class="glass-card" style="max-width:460px;">
        <div class="card-logo">✏️</div>
        <h3>Create Account</h3>
        <p class="subtitle">Join the Grievance Portal</p>

        <?php if (!empty($error)) { ?>
            <div class="alert alert-danger mb-3"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Registration Number <span style="color:var(--muted)">(Optional)</span></label>
                <input type="text" name="reg_no" class="form-control" placeholder="e.g. 2021CSE001">
            </div>
            <div class="mb-3">
                <label class="form-label">Full Name <span style="color:var(--muted)">(Optional)</span></label>
                <input type="text" name="name" class="form-control" placeholder="Your full name">
            </div>
            <div class="mb-3">
                <label class="form-label">Email Address <span style="color:#f87171">*</span></label>
                <input type="email" name="email" class="form-control" placeholder="you@college.edu" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Branch <span style="color:var(--muted)">(Optional)</span></label>
                <select name="branch" class="form-select">
                    <option value="">Select your branch</option>
                    <option value="CSE">CSE – Computer Science &amp; Engineering</option>
                    <option value="ECE">ECE – Electronics &amp; Communication</option>
                    <option value="ME">ME – Mechanical Engineering</option>
                    <option value="CE">CE – Civil Engineering</option>
                    <option value="EE">EE – Electrical Engineering</option>
                    <option value="IT">IT – Information Technology</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label">Password <span style="color:#f87171">*</span></label>
                <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required>
            </div>
            <button type="submit" name="signup" class="btn btn-primary w-100">Create Account</button>
        </form>

        <p class="text-center mt-4" style="font-size:13px;color:#6b7a99;">
            Already have an account? <a href="student_signin.php">Sign In</a>
        </p>
    </div>
</div>

<?php include("footer.php"); ?>
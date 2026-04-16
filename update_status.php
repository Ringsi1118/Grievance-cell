<?php
session_start();
include("db/config.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$id     = (int) $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM grievances WHERE id=$id");

if (!$result || mysqli_num_rows($result) == 0) {
    die("Grievance not found.");
}

$data    = mysqli_fetch_assoc($result);
$message = "";

if (isset($_POST['update'])) {
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $update = mysqli_query($conn, "UPDATE grievances SET status='$new_status' WHERE id=$id");

    if ($update) {
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $message = "Update failed: " . mysqli_error($conn);
    }
}
?>
<?php include("header.php"); ?>

<div class="page-header d-flex align-items-center gap-3">
    <a href="admin_dashboard.php" class="btn btn-outline-light btn-sm">← Back</a>
    <div>
        <h4 style="margin:0;">Update Status</h4>
        <p style="margin:0;">Change the status of Grievance #<?php echo $id; ?></p>
    </div>
</div>

<div class="row justify-content-center">
<div class="col-md-6 col-lg-5">

    <?php if (!empty($message)) { ?>
        <div class="alert alert-danger mb-3"><?php echo htmlspecialchars($message); ?></div>
    <?php } ?>

    <div class="card p-4 mb-4">
        <div class="mb-1" style="color:var(--muted);font-size:12px;text-transform:uppercase;letter-spacing:0.6px;">Subject</div>
        <p style="font-weight:600;font-size:15px;margin-bottom:16px;"><?php echo htmlspecialchars($data['subject']); ?></p>

        <div class="mb-1" style="color:var(--muted);font-size:12px;text-transform:uppercase;letter-spacing:0.6px;">Current Status</div>
        <?php
        if ($data['status'] == 'Pending')
            echo '<span class="status-pill pending">Pending</span>';
        elseif ($data['status'] == 'In Progress')
            echo '<span class="status-pill progress">In Progress</span>';
        else
            echo '<span class="status-pill resolved">Resolved</span>';
        ?>
    </div>

    <div class="card p-4">
        <h6 style="font-family:'Syne',sans-serif;margin-bottom:18px;">Select New Status</h6>

        <form method="POST">
            <div class="mb-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Pending"     <?php if ($data['status'] == 'Pending')     echo 'selected'; ?>>⏳ Pending</option>
                    <option value="In Progress" <?php if ($data['status'] == 'In Progress') echo 'selected'; ?>>🔄 In Progress</option>
                    <option value="Resolved"    <?php if ($data['status'] == 'Resolved')    echo 'selected'; ?>>✅ Resolved</option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" name="update" class="btn btn-primary">Update Status</button>
                <a href="view_grievance.php?id=<?php echo $id; ?>" class="btn btn-outline-light">View Details</a>
            </div>
        </form>
    </div>

</div>
</div>

<?php include("footer.php"); ?>
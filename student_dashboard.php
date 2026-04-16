<?php
session_start();
include("db/config.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: student_signin.php");
    exit();
}

$student_id = (int) $_SESSION['student_id'];

$total    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE student_id=$student_id"))['count'];
$pending  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE student_id=$student_id AND status='Pending'"))['count'];
$progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE student_id=$student_id AND status='In Progress'"))['count'];
$resolved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE student_id=$student_id AND status='Resolved'"))['count'];

$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$student_id"));
?>
<?php include("header.php"); ?>

<div class="page-header">
    <h4>Welcome back<?php if (!empty($student['name'])) echo ', ' . htmlspecialchars($student['name']); ?>! </h4>
    <p>Here's an overview of your submitted grievances.</p>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="dashboard-card gradient-total shadow">
            <div class="card-icon">📋</div>
            <div class="card-body-text">
                <h6>Total</h6>
                <div class="counter" data-target="<?php echo $total; ?>">0</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="dashboard-card gradient-pending shadow">
            <div class="card-icon">⏳</div>
            <div class="card-body-text">
                <h6>Pending</h6>
                <div class="counter" data-target="<?php echo $pending; ?>">0</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="dashboard-card gradient-progress shadow">
            <div class="card-icon">🔄</div>
            <div class="card-body-text">
                <h6>In Progress</h6>
                <div class="counter" data-target="<?php echo $progress; ?>">0</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="dashboard-card gradient-resolved shadow">
            <div class="card-icon">✅</div>
            <div class="card-body-text">
                <h6>Resolved</h6>
                <div class="counter" data-target="<?php echo $resolved; ?>">0</div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3">
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="mb-2" style="font-size:30px;">📝 Submit a Grievance</h5>
            <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">Have an issue? Let the administration know.</p>
            <a href="submit_grievance.php" class="btn btn-primary">Submit Now</a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="mb-2" style="font-size:30px;">📋 View My Grievances</h5>
            <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">Track the status and replies for your complaints.</p>
            <a href="my_grievances.php" class="btn btn-outline-light">View All</a>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
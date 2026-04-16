<?php
session_start();
include("db/config.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$total    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances"))['count'];
$pending  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE status='Pending'"))['count'];
$progress = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE status='In Progress'"))['count'];
$resolved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM grievances WHERE status='Resolved'"))['count'];

$status_filter = "";
if (isset($_GET['status']) && $_GET['status'] != "") {
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $status_filter = "WHERE g.status='$status'";
}

$query = "
    SELECT g.*, s.name, s.reg_no, s.branch
    FROM grievances g
    JOIN students s ON g.student_id = s.id
    $status_filter
    ORDER BY g.created_at DESC
";

$result = mysqli_query($conn, $query);
?>
<?php include("header.php"); ?>

<div class="page-header">
    <h4>Admin Dashboard</h4>
    <p>Manage and respond to student grievances.</p>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="dashboard-card gradient-total shadow">
            <div class="card-icon">📋</div>
            <div class="card-body-text">
                <h6>Total Complaints</h6>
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

<!-- Filter -->
<div class="card p-3 mb-4">
    <form method="GET" class="d-flex flex-wrap gap-3 align-items-center">
        <label class="form-label mb-0" style="color:var(--muted);font-size:13px;">Filter by Status</label>
        <select name="status" class="form-select" style="width:auto;">
            <option value="">All Grievances</option>
            <option value="Pending"     <?php if (($_GET['status'] ?? '') == 'Pending')     echo 'selected'; ?>>Pending</option>
            <option value="In Progress" <?php if (($_GET['status'] ?? '') == 'In Progress') echo 'selected'; ?>>In Progress</option>
            <option value="Resolved"    <?php if (($_GET['status'] ?? '') == 'Resolved')    echo 'selected'; ?>>Resolved</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm" style="padding:8px 18px!important;">Apply Filter</button>
        <?php if (!empty($_GET['status'])) { ?>
            <a href="admin_dashboard.php" class="btn btn-outline-light btn-sm" style="padding:8px 18px!important;">Clear</a>
        <?php } ?>
    </form>
</div>

<!-- Table -->
<div class="card p-0" style="overflow:hidden;">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Student</th>
                    <th>Reg No</th>
                    <th>Branch</th>
                    <th>Category</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $count = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $count++;
            ?>
                <tr>
                    <td style="color:var(--muted);font-size:12px;">#<?php echo $row['id']; ?></td>
                    <td style="font-weight:500;"><?php echo htmlspecialchars($row['name']); ?></td>
                    <td style="font-size:13px;color:var(--muted);"><?php echo htmlspecialchars($row['reg_no']); ?></td>
                    <td><span style="background:var(--surface2);padding:3px 9px;border-radius:20px;font-size:11px;"><?php echo htmlspecialchars($row['branch']); ?></span></td>
                    <td style="font-size:13px;"><?php echo htmlspecialchars($row['category']); ?></td>
                    <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td>
                        <?php
                        if ($row['status'] == 'Pending')
                            echo '<span class="badge bg-warning">Pending</span>';
                        elseif ($row['status'] == 'In Progress')
                            echo '<span class="badge bg-info">In Progress</span>';
                        else
                            echo '<span class="badge bg-success">Resolved</span>';
                        ?>
                    </td>
                    <td style="font-size:12px;color:var(--muted);white-space:nowrap;">
                        <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="view_grievance.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-light">View</a>
                            <a href="update_status.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning">Update</a>
                        </div>
                    </td>
                </tr>
            <?php } ?>

            <?php if ($count === 0) { ?>
                <tr>
                    <td colspan="9" class="text-center py-5" style="color:var(--muted);">
                        No grievances found.
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("footer.php"); ?>
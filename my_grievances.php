<?php
session_start();
include("db/config.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: student_signin.php");
    exit();
}

$student_id = (int) $_SESSION['student_id'];

$result = mysqli_query($conn,
    "SELECT * FROM grievances WHERE student_id = $student_id ORDER BY created_at DESC"
);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
?>
<?php include("header.php"); ?>

<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h4>My Grievances</h4>
        <p>All your submitted complaints and their current status.</p>
    </div>
    <a href="submit_grievance.php" class="btn btn-primary">
        + New Grievance
    </a>
</div>

<?php
$rows = [];
while ($r = mysqli_fetch_assoc($result)) $rows[] = $r;

if (empty($rows)) {
?>
    <div class="card p-5 text-center">
        <div style="font-size:40px;margin-bottom:12px;">📭</div>
        <h5>No grievances yet</h5>
        <p style="color:var(--muted);font-size:13.5px;">You haven't submitted any complaints. Click "New Grievance" to get started.</p>
    </div>
<?php } else { ?>

<div class="row g-3">
<?php foreach ($rows as $row) { ?>

    <div class="col-md-6">
        <div class="ticket-card">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-start gap-2">
                <div>
                    <h5 class="ticket-title"><?php echo htmlspecialchars($row['subject']); ?></h5>
                    <span class="ticket-category"><?php echo htmlspecialchars($row['category']); ?></span>
                </div>
                <div style="flex-shrink:0;">
                    <?php
                    if ($row['status'] == 'Pending')
                        echo '<span class="status-pill pending">Pending</span>';
                    elseif ($row['status'] == 'In Progress')
                        echo '<span class="status-pill progress">In Progress</span>';
                    else
                        echo '<span class="status-pill resolved">Resolved</span>';
                    ?>
                </div>
            </div>

            <!-- Description -->
            <div class="ticket-description">
                <?php echo nl2br(htmlspecialchars($row['description'])); ?>
            </div>

            <!-- Replies -->
            <?php
            $gid     = $row['id'];
            $replies = mysqli_query($conn,
                "SELECT r.*, a.name FROM grievance_replies r
                 JOIN admins a ON r.admin_id = a.id
                 WHERE r.grievance_id = $gid ORDER BY r.replied_at DESC"
            );
            ?>
            <?php if ($replies && mysqli_num_rows($replies) > 0) { ?>
                <div class="reply-section mt-3">
                    <strong>Admin Reply</strong>
                    <?php while ($reply = mysqli_fetch_assoc($replies)) { ?>
                        <div class="reply-box mt-2">
                            <small><?php echo htmlspecialchars($reply['name']); ?> &bull; <?php echo $reply['replied_at']; ?></small>
                            <p class="mb-0 mt-2" style="font-size:13.5px;"><?php echo nl2br(htmlspecialchars($reply['reply'])); ?></p>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>

            <!-- Footer -->
            <div class="ticket-footer">
                Submitted on <?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?>
            </div>

        </div>
    </div>

<?php } ?>
</div>

<?php } ?>

<?php include("footer.php"); ?>
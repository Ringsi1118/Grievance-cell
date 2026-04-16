<?php
session_start();
include("db/config.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$id = (int) $_GET['id'];

$query = "
    SELECT g.*, s.name AS student_name, s.reg_no, s.branch, s.email
    FROM grievances g
    JOIN students s ON g.student_id = s.id
    WHERE g.id = $id
";
$result = mysqli_query($conn, $query);
$data   = mysqli_fetch_assoc($result);

if (!$data) {
    die("Grievance not found.");
}

$success = "";
$error   = "";

if (isset($_POST['reply_submit'])) {
    $reply    = trim($_POST['reply']);
    $admin_id = $_SESSION['admin_id'];

    if (!empty($reply)) {
        $reply_escaped = mysqli_real_escape_string($conn, $reply);
        $insert = mysqli_query($conn,
            "INSERT INTO grievance_replies (grievance_id, admin_id, reply)
             VALUES ($id, $admin_id, '$reply_escaped')"
        );
        if ($insert) {
            header("Location: view_grievance.php?id=$id&sent=1");
            exit();
        } else {
            $error = "Failed to send reply.";
        }
    } else {
        $error = "Reply cannot be empty.";
    }
}

$replies = mysqli_query($conn,
    "SELECT r.*, a.name FROM grievance_replies r
     JOIN admins a ON r.admin_id = a.id
     WHERE r.grievance_id = $id ORDER BY r.replied_at ASC"
);
?>
<?php include("header.php"); ?>

<div class="page-header d-flex align-items-center gap-3">
    <a href="admin_dashboard.php" class="btn btn-outline-light btn-sm">← Back</a>
    <div>
        <h4 style="margin:0;">Grievance #<?php echo $id; ?></h4>
        <p style="margin:0;">Full details and admin reply thread.</p>
    </div>
</div>

<div class="row g-4">

    <!-- Left: Grievance Details -->
    <div class="col-md-7">
        <div class="card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="ticket-category"><?php echo htmlspecialchars($data['category']); ?></span>
                    <h5 style="font-size:18px;font-weight:700;margin-top:8px;">
                        <?php echo htmlspecialchars($data['subject']); ?>
                    </h5>
                </div>
                <div>
                    <?php
                    if ($data['status'] == 'Pending')
                        echo '<span class="status-pill pending">Pending</span>';
                    elseif ($data['status'] == 'In Progress')
                        echo '<span class="status-pill progress">In Progress</span>';
                    else
                        echo '<span class="status-pill resolved">Resolved</span>';
                    ?>
                </div>
            </div>

            <p style="color:#8a9bbf;font-size:13.5px;line-height:1.7;">
                <?php echo nl2br(htmlspecialchars($data['description'])); ?>
            </p>

            <hr>

            <div class="d-flex flex-wrap gap-3" style="font-size:13px;">
                <div>
                    <span style="color:var(--muted);">Student</span><br>
                    <strong><?php echo htmlspecialchars($data['student_name']); ?></strong>
                </div>
                <div>
                    <span style="color:var(--muted);">Reg No</span><br>
                    <strong><?php echo htmlspecialchars($data['reg_no']); ?></strong>
                </div>
                <div>
                    <span style="color:var(--muted);">Branch</span><br>
                    <strong><?php echo htmlspecialchars($data['branch']); ?></strong>
                </div>
                <div>
                    <span style="color:var(--muted);">Email</span><br>
                    <strong><?php echo htmlspecialchars($data['email']); ?></strong>
                </div>
                <div>
                    <span style="color:var(--muted);">Submitted</span><br>
                    <strong><?php echo date('d M Y, h:i A', strtotime($data['created_at'])); ?></strong>
                </div>
            </div>
        </div>

        <!-- Reply Form -->
        <div class="card p-4">
            <h6 style="font-family:'Syne',sans-serif;margin-bottom:16px;">Add Reply</h6>

            <?php if (!empty($error)) { ?>
                <div class="alert alert-danger mb-3"><?php echo htmlspecialchars($error); ?></div>
            <?php } ?>
            <?php if (isset($_GET['sent'])) { ?>
                <div class="alert alert-success mb-3">Reply sent successfully.</div>
            <?php } ?>

            <form method="POST">
                <div class="mb-3">
                    <textarea name="reply" class="form-control" rows="4"
                        placeholder="Write your response to the student..." required></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" name="reply_submit" class="btn btn-primary">Send Reply</button>
                    <a href="update_status.php?id=<?php echo $id; ?>" class="btn btn-outline-warning">Update Status</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Right: Replies Thread -->
    <div class="col-md-5">
        <div class="card p-4" style="height:100%;">
            <h6 style="font-family:'Syne',sans-serif;margin-bottom:16px;">
                Reply Thread
                <span style="font-size:11px;font-weight:400;color:var(--muted);margin-left:6px;">
                    (<?php echo mysqli_num_rows($replies); ?> replies)
                </span>
            </h6>

            <?php if (mysqli_num_rows($replies) === 0) { ?>
                <p style="color:var(--muted);font-size:13.5px;text-align:center;padding:30px 0;">
                    No replies yet. Be the first to respond.
                </p>
            <?php } else { ?>
                <div style="display:flex;flex-direction:column;gap:12px;">
                    <?php while ($r = mysqli_fetch_assoc($replies)) { ?>
                        <div class="reply-box">
                            <small><?php echo htmlspecialchars($r['name']); ?> &bull; <?php echo date('d M Y, h:i A', strtotime($r['replied_at'])); ?></small>
                            <p style="margin:8px 0 0;font-size:13.5px;"><?php echo nl2br(htmlspecialchars($r['reply'])); ?></p>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>

</div>

<?php include("footer.php"); ?>
<?php
session_start();
include("db/config.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: student_signin.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$success = "";
$error   = "";

if (isset($_POST['submit'])) {
    $category    = $_POST['category'];
    $subject     = trim($_POST['subject']);
    $description = trim($_POST['description']);

    if (empty($subject) || empty($description)) {
        $error = "Subject and Description are required.";
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO grievances (student_id, category, subject, description, status) VALUES (?, ?, ?, ?, 'Pending')"
        );
        mysqli_stmt_bind_param($stmt, "isss", $student_id, $category, $subject, $description);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: my_grievances.php");
            exit();
        } else {
            $error = "Submission failed. Please try again.";
        }
    }
}
?>
<?php include("header.php"); ?>

<div class="page-header">
    <h4>Submit a Grievance</h4>
    <p>Describe your issue clearly so we can address it quickly.</p>
</div>

<div class="row justify-content-center">
<div class="col-md-8 col-lg-7">

<?php if (!empty($error)) { ?>
    <div class="alert alert-danger mb-3"><?php echo htmlspecialchars($error); ?></div>
<?php } ?>

<div class="card p-4">
    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-select" required>
                <option value="">Select a category</option>
                <option value="Infrastructure">Infrastructure</option>
                <option value="Hostel">Hostel</option>
                <option value="Academic">Academic</option>
                <option value="Library">Library</option>
                <option value="Transport">Transport</option>
                <option value="Canteen">Canteen</option>
                <option value="Sports">Sports & Facilities</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Subject</label>
            <input type="text" name="subject" class="form-control" placeholder="Brief title of your grievance" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="5"
                placeholder="Describe your grievance in detail — include dates, locations, or any relevant context." required></textarea>
        </div>

        <div class="d-flex gap-2">
            <button name="submit" class="btn btn-primary">Submit Grievance</button>
            <a href="my_grievances.php" class="btn btn-outline-light">Cancel</a>
        </div>

    </form>
</div>

</div>
</div>

<?php include("footer.php"); ?>
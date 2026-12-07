<?php
require "includes/auth.php"; require_login(); $page_title="Add Blood Request"; require "includes/header.php";
?>
<h1>Record a Blood Request</h1>
<form method="post" action="request_action.php" class="form-card">
<label>Hospital / Requester Name<input name="hospital_name" required></label>
<label>Contact Number<input name="contact_phone" required></label>
<label>City<input name="city" required></label>
<label>Blood Group Needed<select name="blood_group" required><option value="">Select</option><?php foreach(["A+","A-","B+","B-","AB+","AB-","O+","O-"] as $g): ?><option><?= $g ?></option><?php endforeach; ?></select></label>
<label>Units Required<input type="number" name="units" min="1" max="100" required></label>
<label>Urgency<select name="urgency"><option>Normal</option><option>Urgent</option><option>Critical</option></select></label>
<label>Additional Notes<textarea name="notes" rows="4"></textarea></label>
<button class="btn">Submit Request</button>
</form>
<?php require "includes/footer.php"; ?>

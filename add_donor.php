<?php
require "includes/auth.php"; require_login();
$page_title="Register Donor";
require "includes/header.php";
?>
<h1>Register a Blood Donor</h1>
<form action="donor_action.php" method="post" class="form-card">
<input type="hidden" name="action" value="add">
<label>Full Name<input name="full_name" required maxlength="100"></label>
<label>Father / Guardian Name<input name="father_name" maxlength="100"></label>
<label>Gender<select name="gender" required><option value="">Select</option><option>Male</option><option>Female</option><option>Other</option></select></label>
<label>Age<input type="number" name="age" min="18" max="65" required></label>
<label>Blood Group<select name="blood_group" required><option value="">Select Blood Group</option><?php foreach(["A+","A-","B+","B-","AB+","AB-","O+","O-"] as $g): ?><option><?= $g ?></option><?php endforeach; ?></select></label>
<label>Contact Number<input name="phone" required maxlength="20" placeholder="03XXXXXXXXX"></label>
<label>Email<input type="email" name="email" maxlength="120"></label>
<label>City<input name="city" required maxlength="80"></label>
<label>Address<textarea name="address" rows="3"></textarea></label>
<label>Last Donation Date<input type="date" name="last_donation_date"></label>
<label class="check"><input type="checkbox" name="available" value="1" checked> Currently available to donate</label>
<button class="btn">Save Donor</button>
</form>
<?php require "includes/footer.php"; ?>

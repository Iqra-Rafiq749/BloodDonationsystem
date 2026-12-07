<?php
require "includes/auth.php"; require_login(); require "includes/config.php";
$id=(int)($_GET["id"] ?? 0); $stmt=$conn->prepare("SELECT * FROM donors WHERE donor_id=?"); $stmt->bind_param("i",$id); $stmt->execute(); $d=$stmt->get_result()->fetch_assoc();
if(!$d){set_flash("Donor record not found.","error");header("Location: view_donors.php");exit;}
$page_title="Edit Donor"; require "includes/header.php";
?>
<h1>Edit Donor Record</h1>
<form action="donor_action.php" method="post" class="form-card">
<input type="hidden" name="action" value="edit"><input type="hidden" name="donor_id" value="<?= $id ?>">
<label>Full Name<input name="full_name" required value="<?= h($d["full_name"]) ?>"></label>
<label>Father / Guardian Name<input name="father_name" value="<?= h($d["father_name"]) ?>"></label>
<label>Gender<select name="gender" required><?php foreach(["Male","Female","Other"] as $v): ?><option <?= $d["gender"]===$v?"selected":"" ?>><?= $v ?></option><?php endforeach; ?></select></label>
<label>Age<input type="number" name="age" min="18" max="65" required value="<?= (int)$d["age"] ?>"></label>
<label>Blood Group<select name="blood_group" required><?php foreach(["A+","A-","B+","B-","AB+","AB-","O+","O-"] as $v): ?><option <?= $d["blood_group"]===$v?"selected":"" ?>><?= $v ?></option><?php endforeach; ?></select></label>
<label>Contact Number<input name="phone" required value="<?= h($d["phone"]) ?>"></label>
<label>Email<input type="email" name="email" value="<?= h($d["email"]) ?>"></label>
<label>City<input name="city" required value="<?= h($d["city"]) ?>"></label>
<label>Address<textarea name="address"><?= h($d["address"]) ?></textarea></label>
<label>Last Donation Date<input type="date" name="last_donation_date" value="<?= h($d["last_donation_date"]) ?>"></label>
<label class="check"><input type="checkbox" name="available" value="1" <?= $d["available"]?"checked":"" ?>> Currently available to donate</label>
<button class="btn">Update Donor</button>
</form>
<?php require "includes/footer.php"; ?>

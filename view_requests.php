<?php
require "includes/auth.php"; require_login(); require "includes/config.php";
if(isset($_POST["request_id"],$_POST["status"])){
 $id=(int)$_POST["request_id"]; $status=$_POST["status"];
 if(in_array($status,["Pending","Approved","Fulfilled","Rejected"],true)){
  $s=$conn->prepare("UPDATE blood_requests SET status=? WHERE request_id=?");$s->bind_param("si",$status,$id);$s->execute();set_flash("Request status updated.");
 }
 header("Location: view_requests.php");exit;
}
$page_title="Blood Requests";$result=$conn->query("SELECT * FROM blood_requests ORDER BY request_id DESC");require "includes/header.php";
?>
<h1>Blood Requests</h1><p><a class="btn" href="add_request.php">Add New Request</a></p>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Hospital / Requester</th><th>Blood Group</th><th>Units</th><th>City</th><th>Urgency</th><th>Status</th><th>Update Status</th></tr></thead><tbody>
<?php while($r=$result->fetch_assoc()): ?><tr><td><?= (int)$r["request_id"] ?></td><td><?= h($r["hospital_name"]) ?><br><small><?= h($r["contact_phone"]) ?></small></td><td><strong><?= h($r["blood_group"]) ?></strong></td><td><?= (int)$r["units"] ?></td><td><?= h($r["city"]) ?></td><td><?= h($r["urgency"]) ?></td><td><?= h($r["status"]) ?></td><td><form method="post" class="inline-form"><input type="hidden" name="request_id" value="<?= (int)$r["request_id"] ?>"><select name="status"><?php foreach(["Pending","Approved","Fulfilled","Rejected"] as $s): ?><option <?= $r["status"]===$s?"selected":"" ?>><?= $s ?></option><?php endforeach; ?></select><button class="btn small">Save</button></form></td></tr><?php endwhile; ?>
</tbody></table></div>
<?php require "includes/footer.php"; ?>

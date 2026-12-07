<?php
require "includes/auth.php"; require_login(); require "includes/config.php";
$page_title="Manage Donors";
$result=$conn->query("SELECT * FROM donors ORDER BY donor_id DESC");
require "includes/header.php";
?>
<h1>Registered Donors</h1><p><a class="btn" href="add_donor.php">Add Donor</a></p>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Blood Group</th><th>Age</th><th>Phone</th><th>City</th><th>Available</th><th>Actions</th></tr></thead><tbody>
<?php while($d=$result->fetch_assoc()): ?><tr><td><?= (int)$d["donor_id"] ?></td><td><?= h($d["full_name"]) ?></td><td><strong><?= h($d["blood_group"]) ?></strong></td><td><?= (int)$d["age"] ?></td><td><?= h($d["phone"]) ?></td><td><?= h($d["city"]) ?></td><td><?= $d["available"] ? "Yes":"No" ?></td><td><a href="edit_donor.php?id=<?= (int)$d["donor_id"] ?>">Edit</a> | <a class="danger" onclick="return confirm('Delete this donor record?')" href="delete_donor.php?id=<?= (int)$d["donor_id"] ?>">Delete</a></td></tr><?php endwhile; ?>
</tbody></table></div>
<?php require "includes/footer.php"; ?>

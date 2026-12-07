<?php
require "includes/config.php";
$page_title="Find a Donor";
$groups=["A+","A-","B+","B-","AB+","AB-","O+","O-"];
$blood=trim($_GET["blood_group"] ?? ""); $city=trim($_GET["city"] ?? "");
$sql="SELECT full_name,blood_group,city,phone FROM donors WHERE available=1";
$params=[]; $types="";
if(in_array($blood,$groups,true)){ $sql.=" AND blood_group=?"; $params[]=$blood; $types.="s"; }
if($city!==""){ $sql.=" AND city LIKE ?"; $params[]="%".$city."%"; $types.="s"; }
$sql.=" ORDER BY full_name";
$stmt=$conn->prepare($sql); if($params) $stmt->bind_param($types,...$params); $stmt->execute(); $result=$stmt->get_result();
require "includes/header.php";
?>
<h1>Find a Blood Donor</h1><p>Search currently available registered donors by blood group and city.</p>
<form method="get" class="form-card search-form">
<label>Blood Group<select name="blood_group"><option value="">All Groups</option><?php foreach($groups as $g): ?><option value="<?= h($g) ?>" <?= $blood===$g?"selected":"" ?>><?= h($g) ?></option><?php endforeach; ?></select></label>
<label>City<input name="city" value="<?= h($city) ?>" placeholder="Enter city"></label><button class="btn">Search</button> <a class="btn secondary" href="find-donor.php">Reset</a>
</form>
<h2>Search Results</h2><div class="table-wrap"><table><thead><tr><th>Donor Name</th><th>Blood Group</th><th>City</th><th>Contact</th></tr></thead><tbody>
<?php if($result->num_rows): while($d=$result->fetch_assoc()): ?><tr><td><?= h($d["full_name"]) ?></td><td><strong><?= h($d["blood_group"]) ?></strong></td><td><?= h($d["city"]) ?></td><td><?= h($d["phone"]) ?></td></tr><?php endwhile; else: ?><tr><td colspan="4">No matching donors found.</td></tr><?php endif; ?>
</tbody></table></div><p class="muted">Donor contact information should be used responsibly. Confirm availability before arranging donation.</p>
<?php require "includes/footer.php"; ?>

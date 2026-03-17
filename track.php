<?php

$data=json_decode(file_get_contents("grievances.json"),true);

$searchResult=null;

if(isset($_POST['search'])){

$searchId=$_POST['tracking_id'];

foreach($data as $g){
if($g['id']==$searchId){
$searchResult=$g;
}
}

}

?>

<link rel="stylesheet" href="style.css">

<div class="page-wrapper">

<div class="top-right">
<a href="student_dashboard.php">
<button>Back to Dashboard</button>
</a>
</div>

<div class="table-container">

<h2>Track Grievance</h2>

<form method="post" style="margin-bottom:25px;">

<input type="text" name="tracking_id" placeholder="Enter Tracking ID (Example: GR1234)" required>

<button name="search">Search</button>

</form>

<?php

if($searchResult){

echo "<div class='success-box'>";
echo "<h3>Grievance Found</h3>";
echo "<p><b>ID:</b> ".$searchResult['id']."</p>";
echo "<p><b>Subject:</b> ".$searchResult['subject']."</p>";
echo "<p><b>Status:</b> ".$searchResult['status']."</p>";
echo "</div>";

}

?>

<h3 style="margin-top:30px;">All Submitted Grievances</h3>

<table>

<tr>
<th>Tracking ID</th>
<th>Subject</th>
<th>Status</th>
<th>Download</th>
</tr>

<?php

foreach($data as $g){

echo "<tr>";

echo "<td style='font-weight:bold;color:#2b8ef9;'>".$g['id']."</td>";

echo "<td>".$g['subject']."</td>";

echo "<td>".$g['status']."</td>";

echo "<td><a href='download.php?id=".$g['id']."'>Download</a></td>";

echo "</tr>";

}

?>

</table>

</div>

</div>
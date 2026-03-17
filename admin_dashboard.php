<?php
$data=json_decode(file_get_contents("grievances.json"),true);
?>

<link rel="stylesheet" href="style.css">

<h2>Admin Dashboard</h2>

<table>

<tr>
<th>ID</th>
<th>Subject</th>
<th>Status</th>
<th>Update</th>
</tr>

<?php

foreach($data as $g)
{

echo "<tr>";

echo "<td>".$g['id']."</td>";
echo "<td>".$g['subject']."</td>";
echo "<td>".$g['status']."</td>";

echo "<td>

<form action='update_status.php' method='post'>

<input type='hidden' name='id' value='".$g['id']."'>

<select name='status'>
<option>Pending</option>
<option>In Progress</option>
<option>Resolved</option>
</select>

<button>Update</button>

</form>

</td>";

echo "</tr>";

}
?>

</table>
<br><br>

<a href="index.php">
<button class="back-btn">Logout</button>
</a>
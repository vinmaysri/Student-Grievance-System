<?php

if(isset($_POST['submit']))
{

$data=json_decode(file_get_contents("grievances.json"),true);

$id="GR".rand(1000,9999);

$new=[
"id"=>$id,
"name"=>$_POST['name'],
"subject"=>$_POST['subject'],
"description"=>$_POST['description'],
"status"=>"Pending"
];

$data[]=$new;

file_put_contents("grievances.json",json_encode($data,JSON_PRETTY_PRINT));

echo "<div class='success-box'>";
echo "<h3>Grievance Submitted Successfully</h3>";
echo "<p class='small-text'>Save your tracking ID to track your grievance</p>";
echo "<div class='tracking-id'>$id</div>";
echo "</div>";

}

?>

<link rel="stylesheet" href="style.css">
<div class="top-right">
<a href="student_dashboard.php">
<button>Back to Dashboard</button>
</a>
</div>

<div class="container">

<h2>Submit Grievance</h2>

<form method="post">

<input type="text" name="name" placeholder="Your Name">

<input type="text" name="subject" placeholder="Subject">

<textarea name="description" placeholder="Describe issue"></textarea>

<button name="submit">Submit</button>

</form>

</div>

</a>
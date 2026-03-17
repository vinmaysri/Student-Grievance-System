<?php

$data=json_decode(file_get_contents("grievances.json"),true);

foreach($data as &$g)
{
if($g['id']==$_POST['id'])
{
$g['status']=$_POST['status'];
}
}

file_put_contents("grievances.json",json_encode($data,JSON_PRETTY_PRINT));

header("Location: admin_dashboard.php");

?>
<?php

$data=json_decode(file_get_contents("grievances.json"),true);

foreach($data as $g)
{
if($g['id']==$_GET['id'])
{

header("Content-Type: text/plain");

echo "Tracking ID: ".$g['id']."\n";
echo "Name: ".$g['name']."\n";
echo "Subject: ".$g['subject']."\n";
echo "Description: ".$g['description']."\n";
echo "Status: ".$g['status']."\n";

}
}

?>
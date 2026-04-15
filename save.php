<?php

$price = $_POST['price'];
$type = $_POST['type'];
$details = $_POST['details'];

$file = "expenses.xml";

if (file_exists($file)) {
    $data = simplexml_load_file($file);
} else {
    $data = new SimpleXMLElement("<expenses></expenses>");
}

$new = $data->addChild("record");
$new->addChild("price", $price);
$new->addChild("type", $type);
$new->addChild("details", $details);
$new->addChild("time", date("d-m-Y H:i"));

$data->asXML($file);

echo "<h2>Record Added Successfully</h2>";
echo "<a href='index.html'>Add More</a><br>";
echo "<a href='view.php'>View Records</a>";

?>
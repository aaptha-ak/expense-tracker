<?php

$file = "expenses.xml";
$total = 0;

echo "<html><head><title>Records</title>";
echo "<link rel='stylesheet' href='style.css'>";
echo "</head><body>";

echo "<h1>All Expense Records</h1>";

if (file_exists($file)) {
    $data = simplexml_load_file($file);

    foreach ($data->record as $r) {
        $amt = (int)$r->price;
        $total += $amt;

        echo "<div class='card'>";
        echo "<h3>Amount: " . $r->price . "</h3>";
        echo "<p>Type: " . $r->type . "</p>";
        echo "<p>Note: " . $r->details . "</p>";
        echo "<small>" . $r->time . "</small>";
        echo "</div>";
    }

    echo "<h2>Total Expense: " . $total . "</h2>";
} else {
    echo "<p>No records found</p>";
}

echo "<br><a href='index.html'>Back</a>";
echo "</body></html>";

?>
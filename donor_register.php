<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $donor_name = $_POST['donor_name'];
    $age = $_POST['age'];
    $blood_group = $_POST['blood_group'];
    $location = $_POST['location'];

    // Select DB and collection
  //  $collection = $client->blood_donor->donors;

    // Insert and capture result
    $result = $collection->insertOne([
        'name' => $donor_name,
        'age' => $age,
        'blood_group' => $blood_group,
        'location' => $location
    ]);

    if ($result->getInsertedCount() > 0) {
        echo "<h2>✅ Donor Registered Successfully!</h2>";
        echo "<p>Inserted ID: " . $result->getInsertedId() . "</p>";
    } else {
        echo "<h2>❌ Donor Registration Failed.</h2>";
    }

    echo "<br><a href='donor_register.html'>Register Another Donor</a>";
}
?>

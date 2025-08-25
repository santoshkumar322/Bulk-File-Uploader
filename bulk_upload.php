<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "userdata";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_FILES['file']['name'])) {
    $filename = $_FILES['file']['tmp_name'];

    if ($_FILES['file']['size'] > 0) {
        $file = fopen($filename, "r");
        $data = [];

        // Skip header row
        fgetcsv($file);

        while (($row = fgetcsv($file, 10000, ",")) !== FALSE) {
            $name = $conn->real_escape_string($row[0]);
            $email = $conn->real_escape_string($row[1]);
            $age = (int)$row[2];
            $data[] = "('$name', '$email', $age)";
        }

        fclose($file);

        if (!empty($data)) {
            $sql = "INSERT INTO users (name, email, age) VALUES " . implode(",", $data);
            if ($conn->query($sql)) {
                echo "Bulk upload successful!";
            } else {
                echo "Error: " . $conn->error;
            }
        }
    }
}
?>

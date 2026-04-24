<?php

$folderPath = 'C:\xampp\htdocs\urgentrishta2\public\users\New_folder\users';


// 1. Get all files from folder
$folderFiles = array_diff(scandir($folderPath), ['.', '..']);

// 2. DB connection
$conn = new mysqli("localhost", "root", "", "u587479276_love1");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. Get all images from DB (WITH user_id)
$result = $conn->query("SELECT img_url, user_id FROM images");

$dbFiles = [];
$dbMap = []; // store user_id with image

while ($row = $result->fetch_assoc()) {

    $fileName = basename($row['img_url']);

    $dbFiles[] = $fileName;

    // map image => user_id
    $dbMap[$fileName] = $row['user_id'];
}

// 4. Convert folder files
$folderFiles = array_values($folderFiles);

// 5. Find differences
$common = array_intersect($folderFiles, $dbFiles);
$missingInFolder = array_diff($dbFiles, $folderFiles);
$extraInFolder = array_diff($folderFiles, $dbFiles);

// 6. Output results

echo "<h2>✅ موجود دونوں میں (Common)</h2>";
foreach ($common as $file) {
    echo $file . " | User ID: " . $dbMap[$file] . "<br>";
}


?>
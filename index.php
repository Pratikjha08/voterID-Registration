<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$servername = "localhost";
$username = "phpuser";
$password = "@pplestephcurry";
$db_name = "voter_db";

$conn = new mysqli($servername, $username, $password, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function uploadFile($fileInputName) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    if (isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] === UPLOAD_ERR_OK) {
        $fileName = basename($_FILES[$fileInputName]["name"]);
        $uniqueName = uniqid() . "_" . $fileName;
        $targetFilePath = $targetDir . $uniqueName;
        if (move_uploaded_file($_FILES[$fileInputName]["tmp_name"], $targetFilePath)) {
            return $targetFilePath;
        }
    }
    return null;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $dob = $_POST["date"];
    $state = $_POST["state"];
    $district = $_POST["district"];
    $municipality = $_POST["municipality"];
    $ward = $_POST["ward"];

    $photoPath = uploadFile("photo");
    $citizenshipPath = uploadFile("citizenship");
    $nidPath = uploadFile("nid");

    $sql = "INSERT INTO voters (name, dob, state, district, municipality, ward, photo_path, citizenship_path, nid_path) 
            VALUES ('$name', '$dob', '$state', '$district', '$municipality', '$ward', 
                    '$photoPath', '$citizenshipPath', '$nidPath')";

    if (mysqli_query($conn, $sql)) {
        echo "Records inserted successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$conn->close();
?>

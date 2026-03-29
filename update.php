<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $full_name = trim($_POST['full_name']);
    $gender = $_POST['gender'];
    $date_of_birth = $_POST['date_of_birth'];
    $religion = trim($_POST['religion']);
    $caste = isset($_POST['caste']) ? trim($_POST['caste']) : null;
    $marital_status = trim($_POST['marital_status']);
    $height = isset($_POST['height']) ? trim($_POST['height']) : null;
    $education = isset($_POST['education']) ? trim($_POST['education']) : null;
    $occupation = isset($_POST['occupation']) ? trim($_POST['occupation']) : null;
    $annual_income = isset($_POST['annual_income']) && $_POST['annual_income'] !== '' ? (float)$_POST['annual_income'] : null;
    $father_name = isset($_POST['father_name']) ? trim($_POST['father_name']) : null;
    $mother_name = isset($_POST['mother_name']) ? trim($_POST['mother_name']) : null;
    $address = isset($_POST['address']) ? trim($_POST['address']) : null;
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    // Check if a new photo is uploaded
    $photo_path = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        // Get old photo path to delete it
        $stmt_get = $conn->prepare("SELECT photo FROM biodata WHERE id = ?");
        $stmt_get->bind_param("i", $id);
        $stmt_get->execute();
        $result = $stmt_get->get_result();
        $old_data = $result->fetch_assoc();
        $stmt_get->close();

        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        $extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
        $file_name = time() . "_" . bin2hex(random_bytes(8)) . "." . $extension;
        $photo_path = $target_dir . $file_name;
        
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $photo_path)) {
            // Delete old photo file if it exists
            if ($old_data && $old_data['photo'] && file_exists($old_data['photo'])) {
                unlink($old_data['photo']);
            }
        } else {
            $photo_path = null;
        }
    }

    // Update the record
    if ($photo_path) {
        $stmt = $conn->prepare("UPDATE biodata SET full_name=?, gender=?, date_of_birth=?, religion=?, caste=?, marital_status=?, height=?, education=?, occupation=?, annual_income=?, father_name=?, mother_name=?, address=?, phone=?, email=?, photo=? WHERE id=?");
        $stmt->bind_param("sssssssssdssssssi", 
            $full_name, $gender, $date_of_birth, $religion, $caste, $marital_status, 
            $height, $education, $occupation, $annual_income, $father_name, 
            $mother_name, $address, $phone, $email, $photo_path, $id
        );
    } else {
        $stmt = $conn->prepare("UPDATE biodata SET full_name=?, gender=?, date_of_birth=?, religion=?, caste=?, marital_status=?, height=?, education=?, occupation=?, annual_income=?, father_name=?, mother_name=?, address=?, phone=?, email=? WHERE id=?");
        $stmt->bind_param("sssssssssdsssssi", 
            $full_name, $gender, $date_of_birth, $religion, $caste, $marital_status, 
            $height, $education, $occupation, $annual_income, $father_name, 
            $mother_name, $address, $phone, $email, $id
        );
    }

    if ($stmt->execute()) {
        header("Location: index.php?success=2");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>

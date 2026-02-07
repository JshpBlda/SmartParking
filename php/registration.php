<?php     
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // data
    $user_id = htmlspecialchars($_POST['user_id']);
    $fname = htmlspecialchars($_POST['fname']);
    $lname = htmlspecialchars($_POST['lname']);
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
    $plate_number = htmlspecialchars($_POST['plate_number']);

    // PWD fields
    $is_pwd = isset($_POST['is_pwd']) ? 2 : 0; // 2 = pending verification, 0 = not PWD
    $pwd_proof_path = NULL;

    // Handle file upload if PWD is checked
    if ($is_pwd == 2 && isset($_FILES['pwd_proof']) && $_FILES['pwd_proof']['error'] == UPLOAD_ERR_OK) {
        $target_dir = '../uploads/pwd_proofs/';
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_ext = pathinfo($_FILES['pwd_proof']['name'], PATHINFO_EXTENSION);
        $file_name = uniqid('pwd_', true) . '.' . $file_ext;
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES['pwd_proof']['tmp_name'], $target_file)) {
            $pwd_proof_path = $target_file;
        } else {
            $pwd_proof_path = NULL;
        }
      } else if ($is_pwd == 2) {
        // PWD checked but no file uploaded
        header("Location: ../registration.html?error=pwdproof");
        exit;
    }

    // Check if user_id is unique
    $check = $conn->prepare("SELECT user_id FROM registration WHERE user_id = ?");
    $check->bind_param("s", $user_id);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
      header("Location: ../registration.html?error=exists");
      exit;
    }

    // insert data to database
    $sql = "INSERT INTO registration(`user_id`,`fname`,`lname`,`username`,`email`,`password`,`plate_number`,`is_pwd`,`pwd_proof`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssis", $user_id, $fname, $lname, $username, $email, $password, $plate_number, $is_pwd, $pwd_proof_path);
    if ($stmt->execute()) {
      session_start();
      $_SESSION['user_id'] = $user_id;
      header("Location: ../registration_success.html");
    } else {
      echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
    $conn->close();
    ?>
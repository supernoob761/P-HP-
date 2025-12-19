<?php
session_start();
include "../includes/mydatabase.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];


    if (empty($email) || empty($password) || empty($role)) {
        echo json_encode([
            'success' => false,
            'message' => 'All fields are required'
        ]);
        exit();
    }


    if (!in_array($role, ['Student', 'Teacher'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid role selected'
        ]);
        exit();
    }

    $query = "SELECT id_user, user_Name, user_Email, user_PassWord, user_Role 
              FROM user_table 
              WHERE user_Email = ? AND user_Role = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
       
        if (password_verify($password, $user['user_PassWord'])) {
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['user_name'] = $user['user_Name'];
            $_SESSION['user_email'] = $user['user_Email'];
            $_SESSION['user_role'] = $user['user_Role'];
            $_SESSION['logged_in'] = true;

            echo json_encode([
                'success' => true,
                'message' => 'Login successful',
                'role' => $user['user_Role']
            ]);
        } else {

            echo json_encode([
                'success' => false,
                'message' => 'Invalid email or password'
            ]);
        }
    } else {
     
        echo json_encode([
            'success' => false,
            'message' => 'Invalid email or password'
        ]);
    }

    $stmt->close();
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}

$conn->close();
?>

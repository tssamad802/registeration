<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $token = $_POST['token'];

    require_once 'dbh.inc.php';
	require_once 'config.session.inc.php';
	require_once 'model.php';
	require_once 'control.php';

	$db = new database();
	$conn = $db->connection();
	$controller = new controller($conn);


    $name = $_SESSION['name'];
    $email = $_SESSION['email'];
    $password = $_SESSION['password'];

    try {
        $errors = [];

        if ($controller->is_empty_token($token)) {
           $errors[] = "Please enter the 6-digit OTP";
        }

        if ($errors) {
            $_SESSION['token_errors'] = $errors;
            header('Location: ../token.php');
            exit;
        }

        if ($controller->verify_token($token)) {
            $controller->insert_user($name, $email, $password);
            unset($_SESSION['name']);
            unset($_SESSION['email']);
            unset($_SESSION['password']);
            header('Location: ../login.php');
            exit;
        } else {
            $_SESSION['wrong_token_error'] = "OTP is not match";
            header('Location: ../token.php');
            exit;
        }
    } catch (PDOException $e) {
        die("Query Failed : " . $e->getMessage());
    }
} else {
    header('Location: ../token.php');
    exit;
}
?>
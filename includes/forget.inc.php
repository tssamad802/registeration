<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];

    require_once 'dbh.inc.php';
	require_once 'config.session.inc.php';
	require_once 'model.php';
	require_once 'control.php';

	$db = new database();
	$conn = $db->connection();
	$controller = new controller($conn);

    $token = rand(100000, 999999);

    try {
       $errors = [];

    if ($controller->is_empty_input_forget($email)) {
        $errors[] = "Please fill the input";
    }

    if ($errors) {
        $_SESSION['forget_errors'] = $errors;
        header("Location: ../forget.php?errors");
        exit;
    }

    if ($controller->is_email_exists_forget($email)) {
        $user = $controller->is_email_exists_forget($email);
        $controller->token($token);
        $_SESSION['forget_id'] = $user['id'];
        $_SESSION['forget_email'] = $user['email'];
        header('location: ../forget_token.php');
        exit;
    } else {
        $_SESSION['wrong_info_by_forget'] = 'Something Went Wrong';
        header("Location: ../forget.php");
        exit;
    }
    } catch (PDOException $e) {
        die("Query Failed : " . $e->getMessage());
    }
} else {
    header("Location: ../forget.php");
    exit;
}
?>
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

    try {
        $errors = [];
        if ($controller->is_empty_token($token)) {
            $errors[] = 'Please Fill the input';
        }

        if ($errors) {
            $_SESSION['forget_token'] = $errors;
            header('Location: ../forget_token.php');
            exit;
        }

        if ($controller->verify_token($token)) {
            header('Location: ../newPwd.php');
            exit;
        } else {
            $_SESSION['wrong_info_by_forget'] = 'Something Went Wrong';
            header("Location: ../forget_token.php");
            exit;
        }
    } catch (PDOException $e) {
      die("Query Failed : " . $e->getMessage());
    }
} else {
    header('Location: ../forget_token.php');
    exit;
}
?>
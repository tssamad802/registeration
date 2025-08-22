<?php

require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';
require_once 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


class model {
	public $conn;

	public function __construct($conn) {

		$this->conn = $conn;
	}

	public function is_taken_email(string $email) {
		$sql = "SELECT email FROM users WHERE email = :email";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(":email", $email);
		$stmt->execute();
		$result = $stmt->fetch(PDO::FETCH_ASSOC);
		return $result;
	}

	public function is_taken_password(string $password) {
		$sql = "SELECT password FROM users";
		$stmt = $this->conn->prepare($sql);
		$stmt->execute();
		$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
		foreach ($result as $row) {
			if (password_verify($password, $row['password'])) {
				return $result;
			}
		}
	}

	public function verify_email(string $email, $subject, $body) {
		try {
			$mail = new PHPMailer(true);
			$mail->isSMTP();
			$mail->Host = "smtp.gmail.com";
			$mail->SMTPAuth = true;
			$mail->Username = "iamsamad148@gmail.com";
			$mail->Password = "yepj qulf iivy uvvh";
			$mail->SMTPSecure = "tls";
			$mail->Port = 587;
			$mail->setFrom("iamsamad148@gmail.com", "task");
			$mail->addAddress($email);
			$mail->isHTML(true);
			$mail->Subject = $subject;
			$mail->Body = $body;
			return $mail->Send();
		} catch (Exception $e) {
			die("Error Sending email : " . $e->getMessage());
		}
	}

	public function token($token) {
		 $sqlDelete = "DELETE FROM token";
		 $stmtDelete = $this->conn->prepare($sqlDelete);
		 $stmtDelete->execute();
		 $sqlInsert = "INSERT INTO token (token) VALUES (:token)";
		 $stmtInsert = $this->conn->prepare($sqlInsert);
		 $stmtInsert->bindParam(':token', $token);
		 $stmtInsert->execute();
		 return true;
	}


	public function verify_token($token) {
		$sql = "SELECT token FROM token WHERE token = :token";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(':token', $token);
		$stmt->execute();
		$result = $stmt->fetch(PDO::FETCH_ASSOC);
		return $result;
	}

	public function insert_user($name, $email, $password) {
		$sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
		$stmt = $this->conn->prepare($sql);
		$hash = password_hash($password, PASSWORD_DEFAULT);
		$stmt->bindParam(':name', $name);
		$stmt->bindParam(':email', $email);
		$stmt->bindParam(':password', $hash);
		$stmt->execute();
		return true;
	}

	public function login($email, $password) {
		$sql = "SELECT * FROM users WHERE email = :email;";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(':email', $email);
		$stmt->execute();
		$result = $stmt->fetch(PDO::FETCH_ASSOC);
		if ($result && password_verify($password, $result['password'])) {
			return $result;
		}
	}

	public function is_email_exists_forget($email) {
		$sql = "SELECT * FROM users WHERE email = :email";
		$stmt = $this->conn->prepare($sql);
		$stmt->bindParam(':email', $email);
		$stmt->execute();
		$result = $stmt->fetch(PDO::FETCH_ASSOC);
		return $result;
	}

	public function update_password($forget_id, $confirm_password) {
		$sql = "UPDATE users SET `password` = :confirm_password WHERE id = :id";
		$stmt = $this->conn->prepare($sql);
		$hash = password_hash($confirm_password, PASSWORD_DEFAULT);
		$stmt->bindParam(':id', $forget_id);
		$stmt->bindParam(':confirm_password', $hash);
		return $stmt->execute();
	}
}
?>
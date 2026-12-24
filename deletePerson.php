<?php
// Validate positive numeric ID before deleting (Course 06 slides 102-106)
if (isset($_POST["valId"]) && is_numeric(trim($_POST["valId"]))) {
	$personId = (int) trim($_POST["valId"]);

	if ($personId > 0) {
		$host = "localhost";
		$port = 3306;
		$user = "root";
		$password = "";
		$dbname = "db_persons";

		try {
			// Open PDO connection with exception error mode (Course 06 slides 78-84)
			$dsn = "mysql:host=" . $host . ";port=" . $port . ";dbname=" . $dbname . ";charset=utf8mb4";
			$pdo = new PDO($dsn, $user, $password, [
				PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
			]);

			// Execute prepared DELETE statement (Course 06 slides 103-106)
			$sql = "DELETE FROM person WHERE id = :id";
			$stmt = $pdo->prepare($sql);
			$stmt->execute(["id" => $personId]);
		} catch (PDOException $exception) {
			http_response_code(500);
			exit("Database delete error: " . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8'));
		}
	}
}

header('Location: index.php');
exit;
?>

<?php
// Require valid ID and all updated fields before running UPDATE (Course 06 slides 98-101)
if (isset($_POST["valId"], $_POST["valNom"], $_POST["valPrenom"], $_POST["valPoints"])) {
	$rawId = trim($_POST["valId"]);
	$lastName = trim($_POST["valNom"]);
	$firstName = trim($_POST["valPrenom"]);
	$rawPoints = trim($_POST["valPoints"]);

	if (is_numeric($rawId) && (int) $rawId > 0 && $lastName !== "" && $firstName !== "" && is_numeric($rawPoints)) {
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

			// Execute prepared UPDATE query (Course 06 slides 99-101)
			$sql = "UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id";
			$stmt = $pdo->prepare($sql);
			$stmt->execute([
				"id" => (int) $rawId,
				"nom" => $lastName,
				"prenom" => $firstName,
				"points" => (int) $rawPoints
			]);
		} catch (PDOException $exception) {
			http_response_code(500);
			exit("Database update error: " . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8'));
		}
	}
}

header('Location: index.php');
exit;
?>

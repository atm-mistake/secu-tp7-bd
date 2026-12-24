<?php
// Validate incoming POST values before inserting (Course 06 slides 90-97)
if (isset($_POST["valNom"], $_POST["valPrenom"], $_POST["valPoints"])) {
	$lastName = trim($_POST["valNom"]);
	$firstName = trim($_POST["valPrenom"]);
	$rawPoints = trim($_POST["valPoints"]);

	if ($lastName !== "" && $firstName !== "" && is_numeric($rawPoints)) {
		$host = "localhost";
		$port = 3306;
		$user = "root";
		$password = "";
		$dbname = "db_persons";

		try {
			// Connect via PDO with exception handling (Course 06 slides 78-84)
			$dsn = "mysql:host=" . $host . ";port=" . $port . ";dbname=" . $dbname . ";charset=utf8mb4";
			$pdo = new PDO($dsn, $user, $password, [
				PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
			]);

			// Use a prepared INSERT statement to prevent SQL injection (Course 06 slides 92-97)
			$sql = "INSERT INTO person (nom, prenom, points) VALUES (:nom, :prenom, :points)";
			$stmt = $pdo->prepare($sql);
			$stmt->execute([
				"nom" => $lastName,
				"prenom" => $firstName,
				"points" => (int) $rawPoints
			]);
		} catch (PDOException $exception) {
			http_response_code(500);
			exit("Database insert error: " . htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8'));
		}
	}
}

// Redirect back to the main table view (Course 06 slide 93)
header('Location: index.php');
exit;
?>

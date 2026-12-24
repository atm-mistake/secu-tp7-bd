<?php
// Mandatory MySQL connection parameters (Course 06 slides 78-84)
$host = "localhost";
$port = 3306;
$user = "root";
$password = "";
$dbname = "db_persons";

$persons = [];
$lignes = 0;
$points = 0;
$dbError = null;

try {
	$dsn = "mysql:host=" . $host . ";port=" . $port . ";dbname=" . $dbname . ";charset=utf8mb4";
	$pdo = new PDO($dsn, $user, $password, [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
	]);

	// Retrieve all rows from person table (Course 06 slides 85-88)
	$stmt = $pdo->query("SELECT id, nom, prenom, points FROM person");
	while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
		$persons[] = $row;
		$lignes++;
		$points += (int) $row["points"];
	}
} catch (PDOException $exception) {
	$dbError = "Database query error: " . $exception->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="UTF-8">
		<title>Console Tableau</title>
		<link rel="stylesheet" href="style.css">
	</head>

	<body>
		<div id="json_container">
			<?php if ($dbError !== null): ?>
				<p><?php echo htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8'); ?></p>
			<?php else: ?>
				<pre><?php
					// Encode database rows and totals as formatted JSON (Course 05 slides 131-132)
					echo htmlspecialchars(
						json_encode(
							[
								"data" => $persons,
								"lignes" => $lignes,
								"points" => $points
							],
							JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
						),
						ENT_QUOTES,
						'UTF-8'
					);
				?></pre>
			<?php endif; ?>
			<form action="index.php" method="get">
				<button type="submit" class="btn-form">Retour</button>
			</form>
		</div>
	</body>
</html>

<?php
// Mandatory MySQL connection settings for TP7 (Course 06 slides 78-89)
$host = "localhost";
$port = 3306;
$user = "root";
$password = "";
$dbname = "db_persons";

$rows = [];
$lignes = 0;
$points = 0;
$dbError = null;

try {
	// Open a PDO connection with exception error mode (Course 06 slides 78-84)
	$dsn = "mysql:host=" . $host . ";port=" . $port . ";dbname=" . $dbname . ";charset=utf8mb4";
	$pdo = new PDO($dsn, $user, $password, [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
	]);

	// Fetch all records from the person table (Course 06 slides 30-60, 85-88)
	$stmt = $pdo->query("SELECT id, nom, prenom, points FROM person");
	while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
		$rows[] = $row;
		$lignes++;
		$points += (int) $row["points"];
	}
} catch (PDOException $exception) {
	$dbError = "Database connection error: " . $exception->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="UTF-8">
		<title>TP7 PHP MySQL</title>
		<link rel="stylesheet" href="style.css">
	</head>

	<body>
		<div id="table_container">
			<?php if ($dbError !== null): ?>
				<p><?php echo htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8'); ?></p>
			<?php endif; ?>
			<!-- HTML table populated from MySQL query results (Course 06 slides 85-89) -->
			<table>
				<tr>
					<th class="col_number">N°</th>
					<th class="col_text">Nom</th>
					<th class="col_text">Prénom</th>
					<th class="col_number">Points</th>
				</tr>
				<?php
				foreach ($rows as $row) {
					$safeId = htmlspecialchars((string) $row["id"], ENT_QUOTES, 'UTF-8');
					$safeNom = htmlspecialchars((string) $row["nom"], ENT_QUOTES, 'UTF-8');
					$safePrenom = htmlspecialchars((string) $row["prenom"], ENT_QUOTES, 'UTF-8');
					$safePoints = htmlspecialchars((string) $row["points"], ENT_QUOTES, 'UTF-8');

					echo "<tr class='row'>";
					echo "<td class='col_number'>" . $safeId . "</td>";
					echo "<td class='col_text'>" . $safeNom . "</td>";
					echo "<td class='col_text'>" . $safePrenom . "</td>";
					echo "<td class='col_number'>" . $safePoints . "</td>";
					echo "</tr>";
				}
				?>
			</table>
			<div id="container_summary">
				<p id="p1"><?php echo $lignes; ?> ligne(s)</p>
				<p id="p3">Total point(s)= <?php echo $points; ?></p>
			</div>
			<!-- CRUD navigation buttons matching Exercise 16 -->
			<div id="container_btn">
				<form action="dataJson.php" method="get">
					<button class="btn-consol">Console Tableau</button>
				</form>
				<form action="formDelete.php" method="get">
					<button class="btn-del">Supprimer</button>
				</form>
				<form action="formUpdate.php" method="get">
					<button class="btn-upd">Modifier</button>
				</form>
				<form action="formAdd.php" method="get">
					<button class="btn-add">Ajouter</button>
				</form>
			</div>
		</div>
	</body>
</html>

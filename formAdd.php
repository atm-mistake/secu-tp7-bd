<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="UTF-8">
		<title>Ajouter une personne</title>
		<link rel="stylesheet" href="style.css">
	</head>

	<body>
		<div id="form_container">
			<!-- Send new record values to addPerson.php via POST (Course 06 slides 90-97) -->
			<form action="addPerson.php" method="post">
				<p>
					<label for="form_nom">Nom:</label>
					<input type="text" name="valNom" id="form_nom" required>
				</p>
				<p>
					<label for="form_prenom">Prénom:</label>
					<input type="text" name="valPrenom" id="form_prenom" required>
				</p>
				<p>
					<label for="form_points">Points:</label>
					<input type="number" name="valPoints" id="form_points" required>
				</p>
				<button type="submit" class="btn-form">Ajouter</button>
			</form>
			<form action="index.php" method="get">
				<button type="submit" class="btn-form">Annuler</button>
			</form>
		</div>
	</body>
</html>

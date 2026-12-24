<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="UTF-8">
		<title>Modifier une personne</title>
		<link rel="stylesheet" href="style.css">
	</head>

	<body>
		<div id="form_container">
			<!-- Send target ID and updated fields to updatePerson.php via POST (Course 06 slides 98-101) -->
			<form action="updatePerson.php" method="post">
				<p>
					<label for="form_id">id:</label>
					<input type="number" name="valId" id="form_id" min="1" required>
				</p>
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
				<button type="submit" class="btn-form">Modifier</button>
			</form>
			<form action="index.php" method="get">
				<button type="submit" class="btn-form">Annuler</button>
			</form>
		</div>
	</body>
</html>

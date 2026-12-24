<!DOCTYPE html>
<html lang="fr">
	<head>
		<meta charset="UTF-8">
		<title>Supprimer une personne</title>
		<link rel="stylesheet" href="style.css">
	</head>

	<body>
		<div id="form_container">
			<!-- Send target record ID to deletePerson.php via POST (Course 06 slides 102-106) -->
			<form action="deletePerson.php" method="post">
				<p>
					<label for="form_id">id:</label>
					<input type="number" name="valId" id="form_id" min="1" required>
				</p>
				<button type="submit" class="btn-form">Supprimer</button>
			</form>
			<form action="index.php" method="get">
				<button type="submit" class="btn-form">Annuler</button>
			</form>
		</div>
	</body>
</html>

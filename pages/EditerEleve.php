<?php
	$id=$_GET['MATRICULEELEVE'];
	require_once('connexion.php');
	$requete="SELECT * FROM eleve WHERE MATRICULEELEVE='$id'";
	$resultat = $con->query($requete);
	$VBLETABLE=$resultat->fetch();
?>
<!DOCTYPE HTML>
<html>
	<head>
		<meta charset="utf-8" />
		<title>Editer Les Données d'Eleve</title>
		<link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
		<link rel="stylesheet" type="text/css" href="../css/monstyle.css">
	</head>
	<body>
		<div class="container"><br><br><br><br>
		<?php include('Menu.php');?>
			<div class="panel panel-primary">
				<div class="panel-heading">Editer Un Eleve - Modifier Les Informations Sur L'Eleve : 
					<?php echo $VBLETABLE['MATRICULEELEVE']; ?></div>
				<div class="panel-body">
					<form method="post" action="UpdateEleve.php" class="form" enctype="multipart/form-data">
					
						<div class="form-group">
							<label for="MATRICULEELEVE" class="control-label">ID de L'Eleve A Editer (MODIFIER) = <?php echo $VBLETABLE['MATRICULEELEVE']; ?></label>
							<input type="hidden" name="MATRICULEELEVE" id="MATRICULEELEVE" 
								value="<?php echo $VBLETABLE['MATRICULEELEVE']; ?>"/>
						</div>
						
						<div class="form-group">
							<label for="CODECLASSE" class="control-label">CODE CLASSE</label>
							<input type="text" name="CODECLASSE" id="CODECLASSE" 
								value="<?php echo $VBLETABLE['CODECLASSE']; ?>" class="form-control"/>
						</div>
						
						<div class="form-group">
							<label for="NOMPRENOMELEVE" class="control-label">NOM PRENOM ELEVE</label>
							<input type="text" name="NOMPRENOMELEVE" id="NOMPRENOMELEVE" 
								value="<?php echo $VBLETABLE['NOMPRENOMELEVE']; ?>" class="form-control"/>
						</div>
						
						<div class="form-group">
							<label for="DATENAISSELEVE" class="control-label">DATE NAISSANCE ELEVE</label>
							<input type="text" name="DATENAISSELEVE" id="DATENAISSELEVE" 
								value="<?php echo $VBLETABLE['DATENAISSELEVE']; ?>" class="form-control"/>
						</div>
						
						<div class="form-group">
							<label for="TELEPHONEELEVE" class="control-label">TELEPHONE ELEVE</label>
							<input type="text" name="TELEPHONEELEVE" id="TELEPHONEELEVE" 
								value="<?php echo $VBLETABLE['TELEPHONEELEVE']; ?>" class="form-control"/>
						</div>
						
						<div class="d-grid gap-2">
							<button type="submit" class="btn btn-primary btn-lg btn-block">
								Enregistrer Modifications</button><hr>
								
							<a class="btn btn-warning btn-lg btn-block" href="ListeEleve.php">
								ANNULER - RETOUR SUR LA LISTE</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</body>
</html>
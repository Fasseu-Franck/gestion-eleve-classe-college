<?php
	$id=$_GET['CODECLASSE'];
	require_once('connexion.php');
	$requete="SELECT * FROM classe WHERE CODECLASSE='$id'";
	$resultat = $con->query($requete);
	$VBLETABLE=$resultat->fetch();
?>
<!DOCTYPE HTML>
<html>
	<head>
		<meta charset="utf-8" />
		<title>Editer La Données de La Table</title>
		<link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
		<link rel="stylesheet" type="text/css" href="../css/monstyle.css">
	</head>
	<body>
		<div class="container"><br><br><br><br>
		<?php include('Menu.php');?>
			<div class="panel panel-primary">
				<div class="panel-heading">Editer Une Classe - Modifier Les Informations Sur La Classe : 
					<?php echo $VBLETABLE['CODECLASSE']; ?></div>
				<div class="panel-body">
					<form method="post" action="UpdateClasse.php" class="form" enctype="multipart/form-data">
						<div class="form-group">
							<label for="CODECLASSE" class="control-label">ID de La Classe A Editer (MODIFIER) = <?php echo $VBLETABLE['CODECLASSE']; ?></label>
							<input type="hidden" name="CODECLASSE" id="CODECLASSE" 
								value="<?php echo $VBLETABLE['CODECLASSE']; ?>"/>
						</div>
						
						<div class="form-group">
							<label for="LIBELLLECLASSE" class="control-label">LIBELLE CLASSE</label>
							<input type="text" name="LIBELLLECLASSE" id="LIBELLLECLASSE" 
								value="<?php echo $VBLETABLE['LIBELLLECLASSE']; ?>" class="form-control"/>
						</div>
						
						<div class="form-group">
							<label for="NBREPLACESCLASSE" class="control-label">NBRE PLACES CLASSE</label>
							<input type="text" name="NBREPLACESCLASSE" id="NBREPLACESCLASSE" 
								value="<?php echo $VBLETABLE['NBREPLACESCLASSE']; ?>" class="form-control"/>
						</div>
						
						<div class="form-group">
							<label for="NBREELEVESCLASSE" class="control-label">NBRE ELEVES CLASSE</label>
							<input type="text" name="NBREELEVESCLASSE" id="NBREELEVESCLASSE" 
								value="<?php echo $VBLETABLE['NBREELEVESCLASSE']; ?>" class="form-control"/>
						</div>
						
						<div class="d-grid gap-2">
							<button type="submit" class="btn btn-primary btn-lg btn-block">
								Enregistrer Modifications</button><hr>
								
							<a class="btn btn-warning btn-lg btn-block" href="ListeClasse.php">
								ANNULER - RETOUR SUR LA LISTE</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</body>
</html>
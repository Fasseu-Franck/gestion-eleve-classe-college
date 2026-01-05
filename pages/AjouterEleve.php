<?php
	require_once('connexion.php');
	
	$requeteclasse="SELECT * FROM classe";
	
	$resultatclasse = $con->query($requeteclasse);
	
	
?>
<!DOCTYPE HTML>
<html>
	<head>
		<meta charset="utf-8" />
		<title>Formulaire Ajouter - Eleve</title>
		<link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
		<link rel="stylesheet" type="text/css" href="../css/monstyle.css">
	</head>
	<body>		
		<div class="container"><br><br><br>
			<?php include('Menu.php');?>
			
			<br><div class="panel panel-primary">
				<div class="panel-heading">Formulaire Ajouter - Eleve</div>
				<div class="panel-body">
				
			<form method="post" action="InsertEleve.php" class="form" enctype="multipart/form-data">
			
			<div class="form-group">
				<label for="MATRICULEELEVE" class="control-label">MATRICULE ELEVE</label>
				<input type="text" placeholder="MATRICULE ELEVE" name="MATRICULEELEVE" 
					id="MATRICULEELEVE" class="form-control"/>
			</div>
			
      <div class="form-group">
				<label for="CODECLASSE" class="control-label">CODE CLASSE</label>
				<select name="CODECLASSE" id="CODECLASSE" class="form-control">
						<?php while($ListeClasse=$resultatclasse->fetch()){ ?>
							<option value="<?php echo $ListeClasse['CODECLASSE']?>">
							<?php echo $ListeClasse['LIBELLLECLASSE']?>
							</option>
						<?php } ?>
				</select>
			</div>
			
			<div class="form-group">
				<label for="NOMPRENOMELEVE" class="control-label">NOM PRENOM ELEVE</label>
				<input type="text" placeholder="NOM PRENOM ELEVE" name="NOMPRENOMELEVE" 
					id="NOMPRENOMELEVE" class="form-control"/>
			</div>
			
			<div class="form-group">
				<label for="DATENAISSELEVE" class="control-label">DATE NAISSANCE ELEVE</label>
				<input type="date" placeholder="DATE NAISS ELEVE" name="DATENAISSELEVE" 
					id="DATENAISSELEVE" class="form-control"/>
			</div>
			
			<div class="form-group">
				<label for="TELEPHONEELEVE" class="control-label">TELEPHONE ELEVE</label>
				<input type="text" placeholder="TELEPHONE ELEVE" name="TELEPHONEELEVE" 
					id="TELEPHONEELEVE" class="form-control"/>
			</div><hr>
						
						<button type="submit" class="btn btn-primary btn-lg btn-block">
							ENREGISTRER L'ELEVE</button><hr>
							
						<a class="btn btn-warning btn-lg btn-block" href="ListeClasse.php">
							ANNULER - RETOUR SUR LA LISTE</a>
            </form>
			</div>
			</div>			
		</div>
	</body>
</html>

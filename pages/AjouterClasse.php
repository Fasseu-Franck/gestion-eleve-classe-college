<?php
	require_once('connexion.php');
?>
<!DOCTYPE HTML>
<html>
	<head>
		<meta charset="utf-8" />
		<title>Ajouter classe</title>
		<link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
		<link rel="stylesheet" type="text/css" href="../css/monstyle.css">
	</head>
	<body>		
		<div class="container"><br><br><br><br>
		<?php include('Menu.php');?>
			<div class="panel panel-primary">
				<div class="panel-heading">Ajouter classe</div>
				<div class="panel-body">
					<form method="post" action="InsertClasse.php" class="form" enctype="multipart/form-data">
					
						<div class="form-group">
							<label for="CODECLASSE" class="control-label">CODE CLASSE</label>
							<input type="text" placeholder="CODECLASSE" name="CODECLASSE" 
								id="CODECLASSE" class="form-control"/>
						</div>
						
						<div class="form-group">
							<label for="LIBELLECLASSE" class="control-label">LIBELLE CLASSE</label>
							<input type="text" placeholder="LIBELLE CLASSE" name="LIBELLECLASSE" 
								id="LIBELLECLASSE" class="form-control"/>
						</div>
						
						<div class="form-group">
							<label for="NBREPLACESCLASSE" class="control-label">NOMBRE DE PLACES</label>
							<input type="text" placeholder="NOMBRE DE PLACES" name="NBREPLACESCLASSE" 
								id="NBREPLACESCLASSE" class="form-control"/>
						</div>
						
						<div class="form-group">
							<label for="NBREELEVESCLASSE" class="control-label">NOMBRE D'ELEVES</label>
							<input type="text" placeholder="NOMBRE D'ELEVES" name="NBREELEVESCLASSE" 
								id="NBREELEVESCLASSE" class="form-control"/>
						</div>
						
						<div class="d-grid gap-2">
							<button type="submit" class="btn btn-primary btn-lg btn-block">
								AJOUTER LA CLASSE</button><hr>
								
							<a class="btn btn-warning btn-lg btn-block" href="ListeClasse.php">
								ANNULER - RETOUR SUR LA LISTE</a>
						</div>
                    </form>
				</div>
			</div>	
		</div>
	</body>
</html>

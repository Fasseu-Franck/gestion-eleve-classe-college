<?php
	require_once('connexion.php');
	
	// Traiter la recherche
	if(isset($_GET['motCle']) && !empty($_GET['motCle'])){
		$motCle = htmlspecialchars($_GET['motCle']);
		$requete = "SELECT * FROM eleve WHERE MATRICULEELEVE LIKE '%$motCle%' 
			OR NOMPRENOMELEVE LIKE '%$motCle%'";
		$resultat = $con->query($requete);
	} else {
		$resultat = $con->query("SELECT * FROM eleve");
	}
?>
<!DOCTYPE HTML>
<html>
	<head>
		<meta charset="utf-8"/>
		<title>Gestion des Eleves</title>
		<link rel="stylesheet" type="text/css" href="../css/bootstrap.css">
		<link rel="stylesheet" type="text/css" href="../css/monstyle.css">
	</head>
	<body>
		 <div id="wrapper">
			<?php include('Menu.php');?>
			<div class="container">
				<div class="panel panel-success espace60">
					<div class="panel-heading">Rechercher des Informations Sur Les Eleves</div>
					<div class="panel-body">
				<form method="get" action="ListeEleve.php" class="form-inline">
						<div class="form-group">
							<input type="type" name="motCle" placeholder="Taper Un Mot Clé" id="motCle" class="form-control"/>
								<button type="submit" class="btn btn-success btn-lg">
									<i class="glyphicon glyphicon-search"></i> Lancer Recherche des Informations</button>

								<a class="btn btn-primary btn-lg" href="AjouterEleve.php"> 
									<span class="glyphicon glyphicon-plus"></span> Ajouter Eleve</a> 
								
							</div>
						</form>
					</div>
				</div>
				
				<div class="panel panel-primary">
					<div class="panel-heading">Liste des Eleves De La Base de Données</div>
					<div class="panel-body">
						<table class="table table-striped">
							<thead>
								<tr>
									<th>MATRICULEELEVE </th>
									<th>CODECLASSE</th>
									<th>NOMPRENOMELEVE</th>
									<th>DATENAISSELEVE</th>
									<th>TELEPHONEELEVE</th>
								    <th>ACTIONS</th>
								</tr>
							</thead>
							<tbody>
								<?php while($ListeDonnees=$resultat->fetch()){?>
									<tr>
										<td><?php echo $ListeDonnees['MATRICULEELEVE'] ?></td>
											<td><?php echo $ListeDonnees['CODECLASSE'] ?></td>
											<td><?php echo $ListeDonnees['NOMPRENOMELEVE'] ?></td>
											<td><?php echo $ListeDonnees['DATENAISSELEVE'] ?></td>
											<td><?php echo $ListeDonnees['TELEPHONEELEVE'] ?></td>
											<td>
												<a class="btn btn-warning btn-xm" href="EditerEleve.php?MATRICULEELEVE=
													<?php echo $ListeDonnees['MATRICULEELEVE'] ?>">
													<span class="glyphicon glyphicon-pencil"></span></a>
													&nbsp &nbsp
													
												<a Onclick="return confirm('Etes Vous Sur de Vouloir Supprimer Cette Classe ?')" 
													class="btn btn-danger btn-xm" href="SupprimerEleve.php?MATRICULEELEVE=
														<?php echo $ListeDonnees['MATRICULEELEVE'] ?>">
														<span class="glyphicon glyphicon-trash"></span></a>			
											</td>										
									</tr>
								<?php } ?>
							</tbody>
						</table>						
					</div>				
				</div>	
				
				<a class="btn btn-primary btn-lg btn-block" href="AjouterEleve.php">
					AJOUTER UN ELEVE</a>
				
			</div>
		</div>
	</body>
</html>

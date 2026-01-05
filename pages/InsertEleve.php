<?php
	require_once('connexion.php');
	
	$Lib1 = $_POST['MATRICULEELEVE'];
	$Lib2 = $_POST['CODECLASSE'];	
	$Lib3 = $_POST['NOMPRENOMELEVE'];	
	$Lib4 = $_POST['DATENAISSELEVE'];	
	$Lib5 = $_POST['TELEPHONEELEVE'];	
	
	$requete = "INSERT INTO eleve (MATRICULEELEVE,CODECLASSE,NOMPRENOMELEVE,DATENAISSELEVE,TELEPHONEELEVE) VALUES (?,?,?,?,?)";	
	
	$param = array($Lib1,$Lib2,$Lib3,$Lib4,$Lib5);	
	$resultat = $con->prepare($requete);	
	$resultat->execute($param);	
	
	header("location:ListeEleve.php");
?>
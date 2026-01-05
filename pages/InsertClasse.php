<?php
	require_once('connexion.php');
	
	$Lib1 = $_POST['CODECLASSE'];
	$Lib2 = $_POST['LIBELLLECLASSE'];	
	$Lib3 = $_POST['NBREPLACESCLASSE'];	
	$Lib4 = $_POST['NBREELEVESCLASSE'];	
	
	$requete = "INSERT INTO classe (CODECLASSE,LIBELLLECLASSE,NBREPLACESCLASSE,NBREELEVESCLASSE) VALUES (?,?,?,?)";	

	$param = array($Lib1,$Lib2,$Lib3,$Lib4);	
	$resultat = $con->prepare($requete);	
	$resultat->execute($param);	
	
	header("location:ListeClasse.php");
?>
<?php
	require_once('connexion.php');
	
	$LaClasse=$_GET['MATRICULEELEVE'];
	
	$requete="DELETE FROM eleve WHERE MATRICULEELEVE = ?";			
	
	$param=array($LaClasse);	
	
	$resultat = $con->prepare($requete);	
	
	$resultat->execute($param);	
	
	header("location:ListeEleve.php");
?>
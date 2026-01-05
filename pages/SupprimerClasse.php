<?php
	require_once('connexion.php');
	
	$LaClasse=$_GET['CODECLASSE'];
	
	$requete="DELETE FROM classe WHERE CODECLASSE = ?";			
	
	$param=array($LaClasse);	
	
	$resultat = $con->prepare($requete);	
	
	$resultat->execute($param);	
	
	header("location:ListeClasse.php");
?>
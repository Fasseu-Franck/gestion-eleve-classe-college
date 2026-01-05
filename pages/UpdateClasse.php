<?php
	require_once('connexion.php');	
	
	$Lib1=$_POST['CODECLASSE'];
	$Lib2=$_POST['LIBELLLECLASSE'];
	$Lib3=$_POST['NBREPLACESCLASSE'];
	$Lib4=$_POST['NBREELEVESCLASSE'];
	
	$requete="UPDATE classe SET LIBELLLECLASSE=?,NBREPLACESCLASSE=?,
		NBREELEVESCLASSE=? WHERE CODECLASSE=?";
		
	$param=array($Lib2,$Lib3,$Lib4,$Lib1);		
	$resultat = $con->prepare($requete);	
	$resultat->execute($param);
	
	header("location:ListeClasse.php");
?>
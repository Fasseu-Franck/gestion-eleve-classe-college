<?php		
	try {
	    $con = new PDO("mysql:host=localhost;dbname=sqlgestiondeseleves26", "root", "");

		// echo 'Connexion Réussie';
		
	}catch (Exception $e){
		die('Erreur : ' . $e->getMessage());	
	}	
?>
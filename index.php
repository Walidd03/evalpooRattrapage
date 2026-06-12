<?php

/**
 * CONSIGNES : Script d'exécution et de test
 * * 1. Incluez / requirez l'ensemble des fichiers nécessaires (Interface, Classes).
 * * 2. Instanciez un objet de la classe 'GestionnaireParc'.
 * * 3. Instanciez et ajoutez au gestionnaire au moins 3 véhicules :
 * - Une voiture de 3 portes (ex: prix de base 50€)
 * - Une voiture de 5 portes (ex: prix de base 60€)
 * - Un camion (ex: prix de base 100€, charge utile de 5.5 tonnes)
 * * 4. Simulez la location d'un véhicule de votre choix en changeant sa disponibilité à 'false'.
 * * 5. Affichez proprement (en texte brut ou HTML) :
 * - Le détail des véhicules actuellement disponibles dans le parc.
 * - Le revenu potentiel total généré par l'ensemble de la flotte sur une journée.
 */

// Votre script de test ci-dessous :
require_once 'VehiculeInterface.php';
require_once 'vehicule.php';
require_once 'gestionnaireParc.php';
require_once 'camion.php';
require_once 'voiture.php';

$vehicule = new Vehicule ('toyota',20.000, true );
$voiture = new Voiture ('toyota',20.000, true,5);
$camion = new Camion('scania',30.000,true, 2000);

?>
<?php
require_once('VehiculeInterface.php');

/**
 * CONSIGNES : Classe 'Camion'
 * * 1. Faites hériter cette classe de la classe abstraite 'Vehicule'.
 * * 2. Ajoutez un attribut SPÉCIFIQUE et PRIVÉ :
 * - chargeUtileMax (float) -> Exprimé en tonnes
 * * 3. Créez le constructeur :
 * - Il doit appeler le constructeur parent pour initialiser l'immatriculation, la marque et le prix de base.
 * - Il doit initialiser la charge utile maximale.
 * * 4. Implémentez / Surchargez la méthode 'calculerTarifJournalier()' :
 * - RÈGLE MÉTIER : Le tarif est égal au prix de base du véhicule auquel on ajoute une majoration fixe de 20.0 € par tonne de charge utile maximale.
 */

// Votre code POO ci-dessous :

require_once('VehiculeInterface.php');

class camion extends Vehicule
{
    private float $chargeUtileMax;

    public function __construct ($immatriculation,$marque,$prixDeBase){
        parent::__construct($immatriculation,$marque,$prixDeBase,$chargeUtileMax);
        $this->chargeUtileMax = $chargeUtileMax;
    }

    public function calculerTarifJournalier(): float;{
          $tarifJournalier = $this->prixDeBase + $chargeUtileMax;
                return $this->prixDeBase +20;
          
    }
}

?>
<?php
require_once('VehiculeInterface.php');

class voiture extends Vehicule
{
    private int $nombreDePortes;

    public function __construct ($immatriculation,$marque,$prixDeBase){
        parent::__construct($immatriculation,$marque,$prixDeBase,$nombreDePortes);
        $this->nombreDePortes = $nombreDePortes;
    }

    public function calculerTarifJournalier(): float;{
          $tarifJournalier = $this->prixDeBase;
          if(is_int($nombreDePortes) < 4){
            return $this->prixDeBase *0.9
          }
          }
}

?>
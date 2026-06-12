<?php
require_once('VehiculeInterface.php');
/**
 * CONSIGNES : Classe Abstraite 'Vehicule'
 * * 1. Déclarez la classe comme "abstract" et faites-y implémenter "VehiculeInterface".
 * * 2. Déclarez les attributs PROTECTED suivants avec leur typage :
 * - immatriculation (string)
 * - marque (string)
 * - prixDeBase (float)
 * - estDisponible (bool)
 * * 3. Créez le constructeur :
 * - Il doit accepter et initialiser : l'immatriculation, la marque et le prix de base.
 * - Par défaut, l'attribut 'estDisponible' doit être initialisé à 'true'.
 * * 4. Implémentez les méthodes requises par l'interface ainsi que les getters nécessaires.
 * Note : La méthode calculerTarifJournalier() peut être laissée abstraite ici.
 */

// Votre code POO ci-dessous :

abstract class Vehicule implements VehiculeInterface
{
    protected string $immatriculation;
    protected string $marque;
    protected float $prixDeBase;
    protected bool $estDisponible = true;
}

  protected function __construct($immatriculation,$marque,$prixDeBase){
    $this->immatriculation = $immatriculation;
    $this->marque = $marque;
    $this->prixDeBase = $prixDeBase;
  }

  public function getImmatriculation(): string;{
    return $this->immatriculation;
  }

   public function calculerTarifJournalier(): float;{
          $tarifJournalier = $this->prixDeBase;
          return $tarifJournalier;

   }

   public function estDisponible(): bool;{

   }

   public function setDisponibilite(bool $statut): void;{

   }


?>
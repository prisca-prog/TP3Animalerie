<?php

require_once __DIR__ . "/client.php";
require_once __DIR__ . "/../../dbClient/PDOAssistant.php";

class SiteClient{
    private  $pdoChargeur;
    public function __construct(){
        $this->pdoChargeur = new PDOAssistant();
    }

    function  creeClient(string $nom, float $totalAPaye):? array
    {
        return $this->pdoChargeur->executeRequete(
            "INSERT INTO client(nom,nombre_animaux,montantTotalPaye) VALUES(?,?,?)",[$nom,0,$totalAPaye]);

    }

    function retrouveToutClient(): array
    {
        $retVal= [];
        $reponse= $this->pdoChargeur->executeRequete("SELECT * FROM client");
        if (array_key_exists("resultat",$reponse)){
            foreach ($reponse["resultat"] as $clientFromBD){

                $retVal[] =new Client($clientFromBD["nom"],$clientFromBD["montanTotalAPaye"]);
            }
        }
        return $retVal;
    }

//    function retrouveToutClient()
//    {
//
//    }
}


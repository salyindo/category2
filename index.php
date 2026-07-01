*

<?php 
function initialisationEmployes() : array {
    $Employes = [
        0 => [
            "nom" => "saly", "mat" => "134",
            "departement" => ["code" => "124", "nom" => "Informatique"],
            "subordonnee" => [1]
        ],
        1 => [
            "nom" => "amy", "mat" => "0034",
            "departement" => ["code" => "2534", "nom" => "Gestion"],
            "subordonnee" => [2]
        ],
        2=> [
            "nom" => "mamy", "mat" => "10834",
            "departement" => ["code" => "184", "nom" => "Informatique"],
            "subordonnee" => []
        ],
    ];
    return $Employes;
}
initialisationEmployes();


function existeDepartement($departements, $code) {
    foreach($departements as $departement) {
        if($departement["code"] == $code) {
            return true; 
        }
    }
    return false; 



    function enregistrerDepartement(&$departements, $departement) {
    if(!existeDepartement($departements, $departement["code"])) {
        $departements[] = $departement;
    }
}
}
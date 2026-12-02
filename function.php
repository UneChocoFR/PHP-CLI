<?php
include_once "bd.inc.php"; // on importe une seule fois le fichier de connexion à la BDD
/**
 * Rechercher une fête grâce à son id
 * @param $idF
 * @return mixed
 */
function getFeteByidF($idF) {
    try {
        $cnx = connexionPDO();
        $req = $cnx->prepare("select * from fete where idF=:idF");
        $req->bindValue(':idF', $idF, PDO::PARAM_INT);
        $req->execute();
        $resultat = $req->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        print "Erreur !: " . $e->getMessage();
        die();
    }
    return $resultat;
}
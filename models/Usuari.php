
<?php

require_once __DIR__ . '/../php/connexio.php';

class Usuari
{
    private $connexio;

    public function __construct()
    {
        global $connexio;
        $this->connexio = $connexio;
    }

    // Comprovar si el nom d'usuari o el correu ja existeixen
    public function existeixUsuari($nomUsuari, $correu)
    {
        $consulta = "SELECT id
                     FROM usuaris
                     WHERE nom_usuari = :nom_usuari
                     OR correu = :correu";

        $stmt = $this->connexio->prepare($consulta);

        $stmt->execute([
            ':nom_usuari' => $nomUsuari,
            ':correu' => $correu
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    // Registrar un usuari nou
    public function registrar($nomUsuari, $correu, $contrasenya)
    {
        $contrasenyaHash = password_hash(
            $contrasenya,
            PASSWORD_DEFAULT
        );

        $consulta = "INSERT INTO usuaris
                     (nom_usuari, correu, contrasenya_hash)
                     VALUES
                     (:nom_usuari, :correu, :contrasenya_hash)";

        $stmt = $this->connexio->prepare($consulta);

        return $stmt->execute([
            ':nom_usuari' => $nomUsuari,
            ':correu' => $correu,
            ':contrasenya_hash' => $contrasenyaHash
        ]);
    }

    // Obtenir un usuari pel seu nom d'usuari
    public function obtenirPerNomUsuari($nomUsuari)
    {
        $consulta = "SELECT id, nom_usuari, contrasenya_hash
                     FROM usuaris
                     WHERE nom_usuari = :nom_usuari";

        $stmt = $this->connexio->prepare($consulta);

        $stmt->execute([
            ':nom_usuari' => $nomUsuari
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

?>

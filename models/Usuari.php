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

    // Guardar un token de recordatori
    public function guardarTokenRecordar($usuariId, $tokenHash, $dataExpiracio)
    {
        $consulta = "INSERT INTO tokens_recordar
                     (usuari_id, token_hash, data_expiracio)
                     VALUES
                     (:usuari_id, :token_hash, :data_expiracio)";

        $stmt = $this->connexio->prepare($consulta);

        return $stmt->execute([
            ':usuari_id' => $usuariId,
            ':token_hash' => $tokenHash,
            ':data_expiracio' => $dataExpiracio
        ]);
    }

    // Buscar un token vàlid
    public function obtenirTokenRecordar($tokenHash)
    {
        $consulta = "SELECT
                        tokens_recordar.id AS token_id,
                        tokens_recordar.usuari_id,
                        tokens_recordar.data_expiracio,
                        usuaris.nom_usuari
                     FROM tokens_recordar
                     INNER JOIN usuaris
                     ON tokens_recordar.usuari_id = usuaris.id
                     WHERE tokens_recordar.token_hash = :token_hash
                     AND tokens_recordar.data_expiracio > NOW()";

        $stmt = $this->connexio->prepare($consulta);

        $stmt->execute([
            ':token_hash' => $tokenHash
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Eliminar un token concret
    public function eliminarTokenRecordar($tokenHash)
    {
        $consulta = "DELETE FROM tokens_recordar
                     WHERE token_hash = :token_hash";

        $stmt = $this->connexio->prepare($consulta);

        return $stmt->execute([
            ':token_hash' => $tokenHash
        ]);
    }

    // Eliminar tots els tokens d'un usuari
    public function eliminarTokensUsuari($usuariId)
    {
        $consulta = "DELETE FROM tokens_recordar
                     WHERE usuari_id = :usuari_id";

        $stmt = $this->connexio->prepare($consulta);

        return $stmt->execute([
            ':usuari_id' => $usuariId
        ]);
    }
}

?>
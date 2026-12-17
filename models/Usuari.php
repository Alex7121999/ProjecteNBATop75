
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
        $consulta = "SELECT id, nom_usuari, contrasenya_hash, social_provider, rol
                     FROM usuaris
                     WHERE nom_usuari = :nom_usuari";

        $stmt = $this->connexio->prepare($consulta);

        $stmt->execute([
            ':nom_usuari' => $nomUsuari
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtenir un usuari pel seu correu electrònic
    public function obtenirPerCorreu($correu)
    {
        $consulta = "SELECT id, nom_usuari, correu, social_provider
                     FROM usuaris
                     WHERE correu = :correu";

        $stmt = $this->connexio->prepare($consulta);

        $stmt->execute([
            ':correu' => $correu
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

    // Buscar un token de recordatori vàlid
    public function obtenirTokenRecordar($tokenHash)
    {
        $consulta = "SELECT
                        tokens_recordar.id AS token_id,
                        tokens_recordar.usuari_id,
                        tokens_recordar.data_expiracio,
                        usuaris.nom_usuari,
                        usuaris.rol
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

    // Eliminar un token concret de recordatori
    public function eliminarTokenRecordar($tokenHash)
    {
        $consulta = "DELETE FROM tokens_recordar
                     WHERE token_hash = :token_hash";

        $stmt = $this->connexio->prepare($consulta);

        return $stmt->execute([
            ':token_hash' => $tokenHash
        ]);
    }

    // Eliminar tots els tokens de recordatori d'un usuari
    public function eliminarTokensUsuari($usuariId)
    {
        $consulta = "DELETE FROM tokens_recordar
                     WHERE usuari_id = :usuari_id";

        $stmt = $this->connexio->prepare($consulta);

        return $stmt->execute([
            ':usuari_id' => $usuariId
        ]);
    }

    // Guardar un token de recuperació de contrasenya
    public function guardarTokenRecuperacio($usuariId, $tokenHash, $dataExpiracio)
    {
        $consulta = "INSERT INTO tokens_recuperacio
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

    // Buscar un token de recuperació vàlid
    public function obtenirTokenRecuperacio($tokenHash)
    {
        $consulta = "SELECT
                        tokens_recuperacio.id AS token_id,
                        tokens_recuperacio.usuari_id,
                        tokens_recuperacio.data_expiracio,
                        usuaris.nom_usuari
                     FROM tokens_recuperacio
                     INNER JOIN usuaris
                     ON tokens_recuperacio.usuari_id = usuaris.id
                     WHERE tokens_recuperacio.token_hash = :token_hash
                     AND tokens_recuperacio.data_expiracio > NOW()";

        $stmt = $this->connexio->prepare($consulta);

        $stmt->execute([
            ':token_hash' => $tokenHash
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Eliminar un token de recuperació concret
    public function eliminarTokenRecuperacio($tokenHash)
    {
        $consulta = "DELETE FROM tokens_recuperacio
                     WHERE token_hash = :token_hash";

        $stmt = $this->connexio->prepare($consulta);

        return $stmt->execute([
            ':token_hash' => $tokenHash
        ]);
    }

    // Eliminar tots els tokens de recuperació d'un usuari
    public function eliminarTokensRecuperacioUsuari($usuariId)
    {
        $consulta = "DELETE FROM tokens_recuperacio
                     WHERE usuari_id = :usuari_id";

        $stmt = $this->connexio->prepare($consulta);

        return $stmt->execute([
            ':usuari_id' => $usuariId
        ]);
    }

    // Actualitzar la contrasenya d'un usuari
    public function actualitzarContrasenya($usuariId, $novaContrasenya)
    {
        $contrasenyaHash = password_hash(
            $novaContrasenya,
            PASSWORD_DEFAULT
        );

        $consulta = "UPDATE usuaris
                     SET contrasenya_hash = :contrasenya_hash
                     WHERE id = :usuari_id";

        $stmt = $this->connexio->prepare($consulta);

        return $stmt->execute([
            ':contrasenya_hash' => $contrasenyaHash,
            ':usuari_id' => $usuariId
        ]);
    }

    // ==========================================
    // AUTENTICACIÓ SOCIAL: GOOGLE I GITHUB
    // ==========================================

    // Obtenir un usuari mitjançant el seu compte social
    public function obtenirPerCompteSocial($proveidor, $idProveidor)
    {
        $consulta = "SELECT usuaris.id, usuaris.nom_usuari, usuaris.correu, usuaris.rol
                     FROM usuaris
                     INNER JOIN usuaris_socials
                     ON usuaris.id = usuaris_socials.usuari_id
                     WHERE usuaris_socials.proveidor = :proveidor
                     AND usuaris_socials.id_proveidor = :id_proveidor";

        $stmt = $this->connexio->prepare($consulta);

        $stmt->execute([
            ':proveidor' => $proveidor,
            ':id_proveidor' => $idProveidor
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Vincular un compte social a un usuari existent
    public function vincularCompteSocial($usuariId, $proveidor, $idProveidor)
    {
        $consulta = "INSERT INTO usuaris_socials
                     (usuari_id, proveidor, id_proveidor)
                     VALUES
                     (:usuari_id, :proveidor, :id_proveidor)";

        $stmt = $this->connexio->prepare($consulta);

        return $stmt->execute([
            ':usuari_id' => $usuariId,
            ':proveidor' => $proveidor,
            ':id_proveidor' => $idProveidor
        ]);
    }

    // Crear un usuari nou mitjançant autenticació social
    public function crearUsuariSocial($nomUsuari, $correu, $proveidor, $idProveidor)
    {
        try {
            $this->connexio->beginTransaction();

            $consulta = "INSERT INTO usuaris
                         (nom_usuari, correu, contrasenya_hash, social_provider)
                         VALUES
                         (:nom_usuari, :correu, NULL, :proveidor)";

            $stmt = $this->connexio->prepare($consulta);

            $stmt->execute([
                ':nom_usuari' => $nomUsuari,
                ':correu' => $correu,
                ':proveidor' => $proveidor
            ]);

            $usuariId = $this->connexio->lastInsertId();

            $this->vincularCompteSocial(
                $usuariId,
                $proveidor,
                $idProveidor
            );

            $this->connexio->commit();

            return $usuariId;
        } catch (PDOException $e) {

            if ($this->connexio->inTransaction()) {
                $this->connexio->rollBack();
            }

            throw $e;
        }
    }
}

?>

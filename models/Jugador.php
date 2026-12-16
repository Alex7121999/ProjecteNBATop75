<?php

require_once __DIR__ . '/../php/connexio.php';

class Jugador
{
    private $connexio;

    // Constructor: estableix la connexió amb la base de dades
    public function __construct()
    {
        global $connexio;
        $this->connexio = $connexio;
    }

    // Consultar tots els jugadors
    public function obtenirTots()
    {
        $consulta = "SELECT j.*,
                            GROUP_CONCAT(e.nom SEPARATOR ', ') AS equips
                     FROM jugadors j
                     LEFT JOIN jugadors_equips je
                        ON j.id = je.jugador_id
                     LEFT JOIN equips e
                        ON je.equip_id = e.id
                     GROUP BY j.id
                     ORDER BY j.ordre_alfabetic ASC";

        $stmt = $this->connexio->prepare($consulta);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Consultar el nombre total de jugadors
    public function obtenirTotalJugadors()
    {
        $consulta = "SELECT COUNT(*) AS total FROM jugadors";

        $stmt = $this->connexio->prepare($consulta);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    // Consultar els jugadors d'una pàgina concreta
    public function obtenirJugadorsPaginats($limit, $offset)
    {
        $consulta = "SELECT j.*,
                            GROUP_CONCAT(e.nom SEPARATOR ', ') AS equips
                     FROM jugadors j
                     LEFT JOIN jugadors_equips je
                        ON j.id = je.jugador_id
                     LEFT JOIN equips e
                        ON je.equip_id = e.id
                     GROUP BY j.id
                     ORDER BY j.ordre_alfabetic ASC
                     LIMIT :limit OFFSET :offset";

        $stmt = $this->connexio->prepare($consulta);

        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Consultar un jugador pel seu identificador
    public function obtenirPerId($id)
    {
        $consulta = "SELECT * FROM jugadors WHERE id = :id";

        $stmt = $this->connexio->prepare($consulta);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $jugador = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($jugador) {
            $jugador['equips'] = $this->obtenirEquips($id);
        }

        return $jugador;
    }

    // Consultar tots els equips
    public function obtenirTotsElsEquips()
    {
        $consulta = "SELECT * FROM equips ORDER BY nom ASC";

        $stmt = $this->connexio->prepare($consulta);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Consultar els equips d'un jugador
    public function obtenirEquips($jugadorId)
    {
        $consulta = "SELECT e.*
                     FROM equips e
                     INNER JOIN jugadors_equips je
                        ON e.id = je.equip_id
                     WHERE je.jugador_id = :jugador_id
                     ORDER BY e.nom ASC";

        $stmt = $this->connexio->prepare($consulta);
        $stmt->bindParam(':jugador_id', $jugadorId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Crear un jugador
    public function crear($dades, $equipsIds = [])
    {
        try {
            $this->connexio->beginTransaction();

            $consulta = "INSERT INTO jugadors (
                            nom, cognoms, posicio, any_naixement,
                            nacionalitat, biografia, imatge, video_url,
                            ordre_alfabetic, anells, mvps, all_stars,
                            salo_fama, partits_jugats, punts, rebots,
                            assistencies, robatoris, taps,
                            dobles_dobles, triples_dobles
                        ) VALUES (
                            :nom, :cognoms, :posicio, :any_naixement,
                            :nacionalitat, :biografia, :imatge, :video_url,
                            :ordre_alfabetic, :anells, :mvps, :all_stars,
                            :salo_fama, :partits_jugats, :punts, :rebots,
                            :assistencies, :robatoris, :taps,
                            :dobles_dobles, :triples_dobles
                        )";

            $stmt = $this->connexio->prepare($consulta);
            $stmt->execute($dades);

            $jugadorId = $this->connexio->lastInsertId();

            // Relacionar el jugador amb els seus equips
            $this->guardarEquips($jugadorId, $equipsIds);

            $this->connexio->commit();

            return true;

        } catch (PDOException $e) {
            if ($this->connexio->inTransaction()) {
                $this->connexio->rollBack();
            }

            throw $e;
        }
    }

    // Modificar un jugador
    public function modificar($id, $dades, $equipsIds = [])
    {
        try {
            $this->connexio->beginTransaction();

            $consulta = "UPDATE jugadors SET
                            nom = :nom,
                            cognoms = :cognoms,
                            posicio = :posicio,
                            any_naixement = :any_naixement,
                            nacionalitat = :nacionalitat,
                            biografia = :biografia,
                            imatge = :imatge,
                            video_url = :video_url,
                            ordre_alfabetic = :ordre_alfabetic,
                            anells = :anells,
                            mvps = :mvps,
                            all_stars = :all_stars,
                            salo_fama = :salo_fama,
                            partits_jugats = :partits_jugats,
                            punts = :punts,
                            rebots = :rebots,
                            assistencies = :assistencies,
                            robatoris = :robatoris,
                            taps = :taps,
                            dobles_dobles = :dobles_dobles,
                            triples_dobles = :triples_dobles
                         WHERE id = :id";

            $dades['id'] = $id;

            $stmt = $this->connexio->prepare($consulta);
            $stmt->execute($dades);

            // Actualitzar els equips del jugador
            $this->guardarEquips($id, $equipsIds);

            $this->connexio->commit();

            return true;

        } catch (PDOException $e) {
            if ($this->connexio->inTransaction()) {
                $this->connexio->rollBack();
            }

            throw $e;
        }
    }

    // Guardar les relacions entre jugador i equips
    private function guardarEquips($jugadorId, $equipsIds)
    {
        $consultaEliminar = "DELETE FROM jugadors_equips
                             WHERE jugador_id = :jugador_id";

        $stmt = $this->connexio->prepare($consultaEliminar);
        $stmt->execute(['jugador_id' => $jugadorId]);

        $consultaAfegir = "INSERT INTO jugadors_equips
                           (jugador_id, equip_id)
                           VALUES (:jugador_id, :equip_id)";

        $stmt = $this->connexio->prepare($consultaAfegir);

        foreach ($equipsIds as $equipId) {
            $stmt->execute([
                'jugador_id' => $jugadorId,
                'equip_id' => $equipId
            ]);
        }
    }

    // Eliminar un jugador
    public function eliminar($id)
    {
        $consulta = "DELETE FROM jugadors WHERE id = :id";

        $stmt = $this->connexio->prepare($consulta);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }
}

?>
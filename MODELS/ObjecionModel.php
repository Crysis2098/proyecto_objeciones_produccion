<?php

class ObjecionModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function listarObjeciones($busqueda = '', $tipoRegistro = null)
    {
        $sql = "
            SELECT
                id_objecion,
                nombre_servicio,
                motivo_objecion,
                script_objecion,
                tipo_de_registro,
                fecha_carga,
                fecha_actualizacion
            FROM dbo.tbl_objeciones_general
            WHERE eliminado = 0
        ";

        $params = [];

        if ($tipoRegistro !== null && in_array((int)$tipoRegistro, [1, 2], true)) {
            $sql .= " AND tipo_de_registro = ?";
            $params[] = (int)$tipoRegistro;
        }

        if ($busqueda !== '') {
            $like = '%' . $busqueda . '%';
            $sql .= "
                AND (
                    nombre_servicio LIKE ?
                    OR motivo_objecion LIKE ?
                    OR script_objecion LIKE ?
                )
            ";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $sql .= " ORDER BY fecha_carga DESC, nombre_servicio ASC, motivo_objecion ASC";

        $stmt = sqlsrv_query($this->conn, $sql, $params);

        if ($stmt === false) {
            return [];
        }

        $registros = [];

        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $registros[] = $row;
        }

        return $registros;
    }

    public function existeObjecion($tipoRegistro, $nombreServicio, $motivoObjecion)
    {
        $sql = "
            SELECT id_objecion
            FROM dbo.tbl_objeciones_general
            WHERE tipo_de_registro = ?
              AND nombre_servicio = ?
              AND motivo_objecion = ?
              AND eliminado = 0
        ";

        $params = [(int)$tipoRegistro, $nombreServicio, $motivoObjecion];
        $stmt = sqlsrv_query($this->conn, $sql, $params);

        if ($stmt === false) {
            return null;
        }

        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        return $row['id_objecion'] ?? null;
    }

    public function insertarObjecion($data, $idEmpleado)
    {
        $sql = "
            INSERT INTO dbo.tbl_objeciones_general
            (
                nombre_servicio,
                motivo_objecion,
                script_objecion,
                tipo_de_registro,
                eliminado,
                fecha_carga,
                creado_por
            )
            VALUES (?, ?, ?, ?, 0, GETDATE(), ?)
        ";

        $params = [
            $data['nombre_servicio'],
            $data['motivo_objecion'],
            $data['script_objecion'],
            (int)$data['tipo_de_registro'],
            $idEmpleado
        ];

        $stmt = sqlsrv_query($this->conn, $sql, $params);
        return $stmt !== false;
    }

    public function actualizarObjecion($idObjecion, $data, $idEmpleado)
    {
        $sql = "
            UPDATE dbo.tbl_objeciones_general
            SET
                nombre_servicio = ?,
                motivo_objecion = ?,
                script_objecion = ?,
                tipo_de_registro = ?,
                fecha_actualizacion = GETDATE(),
                actualizado_por = ?
            WHERE id_objecion = ?
              AND eliminado = 0
        ";

        $params = [
            $data['nombre_servicio'],
            $data['motivo_objecion'],
            $data['script_objecion'],
            (int)$data['tipo_de_registro'],
            $idEmpleado,
            $idObjecion
        ];

        $stmt = sqlsrv_query($this->conn, $sql, $params);
        return $stmt !== false;
    }

    public function obtenerObjecionPorId($idObjecion)
    {
        $sql = "
            SELECT *
            FROM dbo.tbl_objeciones_general
            WHERE id_objecion = ?
              AND eliminado = 0
        ";

        $stmt = sqlsrv_query($this->conn, $sql, [$idObjecion]);

        if ($stmt === false) {
            return null;
        }

        return sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    }

    public function eliminarObjeciones($ids, $idEmpleado)
    {
        if (empty($ids)) {
            return false;
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $sql = "
            UPDATE dbo.tbl_objeciones_general
            SET
                eliminado = 1,
                fecha_actualizacion = GETDATE(),
                actualizado_por = ?
            WHERE id_objecion IN ($placeholders)
        ";

        $params = array_merge([$idEmpleado], $ids);
        $stmt = sqlsrv_query($this->conn, $sql, $params);

        return $stmt !== false;
    }
}

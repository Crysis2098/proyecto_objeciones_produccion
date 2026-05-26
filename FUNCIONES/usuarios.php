<?php

function obtener_usuarios_admin_objeciones($conn)
{
    $usuarios = [];

    $sql = "
        SELECT id_empleado
        FROM dbo.tbl_empleados
        WHERE id_empleado IN (552, 553, 5274, 1602, 1971)
    ";

    $stmt = sqlsrv_query($conn, $sql);

    if ($stmt === false) {
        return $usuarios;
    }

    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $usuarios[] = (int)$row['id_empleado'];
    }

    return $usuarios;
}

<?php

function obtener_tipo_usuario_objeciones($id_empleado, $usuarios_admin)
{
    if (in_array((int)$id_empleado, $usuarios_admin, true)) {
        return 'administrador';
    }

    return 'ejecutivo';
}

function obtener_menu_objeciones_por_tipo($tipo_usuario)
{
    $base = '?check=6641311254&vista=';

    $menu = [
        [
            'label' => 'Consulta de Objeciones',
            'url' => $base . 'consulta_objeciones',
            'icono' => '<i class="fa-solid fa-table"></i>'
        ],
    ];

    if ($tipo_usuario === 'administrador') {
        $menu[] = [
            'label' => 'Carga Masiva - Objeciones',
            'url' => $base . 'carga_masiva',
            'icono' => '<i class="fa-solid fa-file-csv"></i>'
        ];

        $menu[] = [
            'label' => 'Administración - Objeciones',
            'url' => $base . 'administracion_objeciones',
            'icono' => '<i class="fa-solid fa-pen-to-square"></i>'
        ];
    }

    return $menu;
}

function usuario_puede_ver_vista_objeciones($tipo_usuario, $vista)
{
    $permisos = [
        'ejecutivo' => [
            'consulta_objeciones'
        ],
        'administrador' => [
            'consulta_objeciones',
            'carga_masiva',
            'administracion_objeciones'
        ],
    ];

    return in_array($vista, $permisos[$tipo_usuario] ?? [], true);
}

<?php

require_once __DIR__ . '/../MODELS/ObjecionModel.php';

class AdministracionObjecionesController
{
    private $model;

    public function __construct($conn)
    {
        $this->model = new ObjecionModel($conn);
    }

    public function handle($get, $post, $idEmpleado)
    {
        $mensajeAdmin = null;

        if (isset($_SESSION['mensajeAdmin'])) {
            $mensajeAdmin = $_SESSION['mensajeAdmin'];
            unset($_SESSION['mensajeAdmin']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $accion = $post['accion'] ?? '';

            if ($accion === 'actualizar_objecion') {
                $_SESSION['mensajeAdmin'] = $this->actualizarObjecion($post, $idEmpleado);
                echo "<script>window.location.href='?check=6641311254&vista=administracion_objeciones';</script>";
                exit;
            }

            if ($accion === 'eliminar_objeciones') {
                $ids = array_map('intval', $post['ids_objecion'] ?? []);

                if (empty($ids)) {
                    $_SESSION['mensajeAdmin'] = ['ok' => false, 'mensaje' => 'Selecciona al menos un registro para eliminar.'];
                } else {
                    $ok = $this->model->eliminarObjeciones($ids, $idEmpleado);
                    $_SESSION['mensajeAdmin'] = [
                        'ok' => $ok,
                        'mensaje' => $ok ? 'Registros eliminados correctamente.' : 'No se pudieron eliminar los registros.'
                    ];
                }

                echo "<script>window.location.href='?check=6641311254&vista=administracion_objeciones';</script>";
                exit;
            }
        }

        $busquedaAdmin = trim($get['buscar'] ?? '');
        $tipoRegistroAdmin = $this->normalizarTipo($get['tipo_de_registro'] ?? null);
        $objecionEditar = null;

        if (!empty($get['editar'])) {
            $objecionEditar = $this->model->obtenerObjecionPorId((int)$get['editar']);
        }

        $objecionesAdmin = $this->model->listarObjeciones($busquedaAdmin, $tipoRegistroAdmin);

        return [
            'mensajeAdmin' => $mensajeAdmin,
            'busquedaAdmin' => $busquedaAdmin,
            'tipoRegistroAdmin' => $tipoRegistroAdmin,
            'objecionEditar' => $objecionEditar,
            'objecionesAdmin' => $objecionesAdmin
        ];
    }

    private function actualizarObjecion($post, $idEmpleado)
    {
        $idObjecion = (int)($post['id_objecion'] ?? 0);

        $data = [
            'nombre_servicio' => trim($post['nombre_servicio'] ?? ''),
            'motivo_objecion' => trim($post['motivo_objecion'] ?? ''),
            'script_objecion' => trim($post['script_objecion'] ?? ''),
            'tipo_de_registro' => (int)($post['tipo_de_registro'] ?? 0)
        ];

        if ($idObjecion <= 0) {
            return ['ok' => false, 'mensaje' => 'Registro inválido.'];
        }

        if ($data['nombre_servicio'] === '' || $data['motivo_objecion'] === '' || $data['script_objecion'] === '') {
            return ['ok' => false, 'mensaje' => 'Completa todos los campos obligatorios.'];
        }

        if (!in_array($data['tipo_de_registro'], [1, 2], true)) {
            return ['ok' => false, 'mensaje' => 'Tipo de registro inválido.'];
        }

        $ok = $this->model->actualizarObjecion($idObjecion, $data, $idEmpleado);

        return [
            'ok' => $ok,
            'mensaje' => $ok ? 'Registro actualizado correctamente.' : 'No se pudo actualizar. Puede existir un duplicado activo con el mismo tipo, servicio y motivo.'
        ];
    }

    private function normalizarTipo($tipo)
    {
        if ($tipo === null || $tipo === '') {
            return null;
        }

        $tipo = (int)$tipo;
        return in_array($tipo, [1, 2], true) ? $tipo : null;
    }
}

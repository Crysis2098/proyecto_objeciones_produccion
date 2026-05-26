<?php

require_once __DIR__ . '/../MODELS/ObjecionModel.php';

class CargaMasivaController
{
    private $model;

    public function __construct($conn)
    {
        $this->model = new ObjecionModel($conn);
    }

    public function handle($post, $files, $idEmpleado)
    {
        $mensajeCarga = null;

        if (
            $_SERVER['REQUEST_METHOD'] === 'POST'
            && isset($post['accion'])
            && $post['accion'] === 'carga_masiva'
        ) {
            $mensajeCarga = $this->procesarCarga($files['archivo_csv'] ?? null, $idEmpleado);
        }

        return [
            'mensajeCarga' => $mensajeCarga
        ];
    }

    public function procesarCarga($archivo, $idEmpleado)
    {
        if (!isset($archivo) || $archivo['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'mensaje' => 'No se recibió un archivo válido.'];
        }

        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));

        if ($extension !== 'csv') {
            return ['ok' => false, 'mensaje' => 'Solo se permiten archivos CSV.'];
        }

        $carpetaDestino = __DIR__ . '/../public/uploads/csv/';

        if (!is_dir($carpetaDestino)) {
            mkdir($carpetaDestino, 0777, true);
        }

        $nombreArchivo = 'objeciones_' . date('Ymd_His') . '.csv';
        $rutaDestino = $carpetaDestino . $nombreArchivo;

        if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
            return ['ok' => false, 'mensaje' => 'No se pudo guardar el archivo CSV.'];
        }

        $resultado = $this->leerCsv($rutaDestino, $idEmpleado);

        return [
            'ok' => $resultado['errores'] === 0,
            'mensaje' => 'Carga masiva procesada.',
            'total' => $resultado['total'],
            'insertados' => $resultado['insertados'],
            'actualizados' => $resultado['actualizados'],
            'errores' => $resultado['errores'],
            'observaciones' => $resultado['observaciones']
        ];
    }

    private function leerCsv($rutaArchivo, $idEmpleado)
    {
        $total = 0;
        $insertados = 0;
        $actualizados = 0;
        $errores = 0;
        $observaciones = [];

        $handle = fopen($rutaArchivo, 'r');

        if ($handle === false) {
            return [
                'total' => 0,
                'insertados' => 0,
                'actualizados' => 0,
                'errores' => 1,
                'observaciones' => 'No se pudo abrir el archivo.'
            ];
        }

        $delimitador = $this->detectarDelimitador($rutaArchivo);
        $headers = fgetcsv($handle, 0, $delimitador);

        if ($headers === false) {
            fclose($handle);
            return [
                'total' => 0,
                'insertados' => 0,
                'actualizados' => 0,
                'errores' => 1,
                'observaciones' => 'El archivo está vacío o no tiene encabezados.'
            ];
        }

        $headers = array_map([$this, 'normalizarHeader'], $headers);

        while (($fila = fgetcsv($handle, 0, $delimitador)) !== false) {
            $total++;

            if ($this->filaVacia($fila)) {
                continue;
            }

            $registro = $this->mapearFila($headers, $fila);
            $validacion = $this->validarRegistro($registro);

            if ($validacion !== true) {
                $errores++;
                $observaciones[] = "Fila {$total}: {$validacion}";
                continue;
            }

            $idObjecion = $this->model->existeObjecion(
                $registro['tipo_de_registro'],
                $registro['nombre_servicio'],
                $registro['motivo_objecion']
            );

            if ($idObjecion) {
                $ok = $this->model->actualizarObjecion($idObjecion, $registro, $idEmpleado);
                $actualizados += $ok ? 1 : 0;
                if (!$ok) {
                    $errores++;
                    $observaciones[] = "Fila {$total}: error al actualizar.";
                }
            } else {
                $ok = $this->model->insertarObjecion($registro, $idEmpleado);
                $insertados += $ok ? 1 : 0;
                if (!$ok) {
                    $errores++;
                    $observaciones[] = "Fila {$total}: error al insertar. Revisa duplicados o datos inválidos.";
                }
            }
        }

        fclose($handle);

        return [
            'total' => $total,
            'insertados' => $insertados,
            'actualizados' => $actualizados,
            'errores' => $errores,
            'observaciones' => implode("\n", array_slice($observaciones, 0, 40))
        ];
    }

    private function detectarDelimitador($rutaArchivo)
    {
        $linea = '';
        $handle = fopen($rutaArchivo, 'r');

        if ($handle !== false) {
            $linea = fgets($handle);
            fclose($handle);
        }

        return substr_count($linea, ';') > substr_count($linea, ',') ? ';' : ',';
    }

    private function mapearFila($headers, $fila)
    {
        $data = [];

        foreach ($headers as $index => $header) {
            $data[$header] = trim($fila[$index] ?? '');
        }

        return [
            'nombre_servicio' => $data['nombre_servicio'] ?? '',
            'motivo_objecion' => $data['motivo_objecion'] ?? '',
            'script_objecion' => $data['script_objecion'] ?? '',
            'tipo_de_registro' => $this->normalizarTipoRegistro($data['tipo_de_registro'] ?? '')
        ];
    }

    private function validarRegistro($data)
    {
        if ($data['nombre_servicio'] === '') {
            return 'Nombre de servicio es obligatorio.';
        }

        if ($data['motivo_objecion'] === '') {
            return 'Motivo de objeción es obligatorio.';
        }

        if ($data['script_objecion'] === '') {
            return 'Script / respuesta es obligatorio.';
        }

        if (!in_array((int)$data['tipo_de_registro'], [1, 2], true)) {
            return 'Tipo de registro inválido. Usa 1 para Scripts o 2 para Objeciones.';
        }

        if (mb_strlen($data['nombre_servicio']) > 250) {
            return 'Nombre de servicio no puede tener más de 250 caracteres.';
        }

        if (mb_strlen($data['motivo_objecion']) > 250) {
            return 'Motivo de objeción no puede tener más de 250 caracteres.';
        }

        if (mb_strlen($data['script_objecion']) > 1000) {
            return 'Script / respuesta no puede tener más de 1000 caracteres.';
        }

        return true;
    }

    private function normalizarTipoRegistro($valor)
    {
        $valor = strtolower(trim((string)$valor));

        if ($valor === 'script' || $valor === 'scripts') {
            return 1;
        }

        if ($valor === 'objecion' || $valor === 'objeciones' || $valor === 'objeción') {
            return 2;
        }

        return is_numeric($valor) ? (int)$valor : 0;
    }

    private function normalizarHeader($texto)
    {
        $texto = preg_replace('/^\xEF\xBB\xBF/', '', $texto);
        $texto = trim(strtolower($texto));

        $buscar = ['á', 'é', 'í', 'ó', 'ú', 'ñ'];
        $reemplazar = ['a', 'e', 'i', 'o', 'u', 'n'];
        $texto = str_replace($buscar, $reemplazar, $texto);
        $texto = str_replace(['/', '-', '.', '  '], ' ', $texto);
        $texto = preg_replace('/\s+/', ' ', $texto);
        $texto = str_replace(' ', '_', $texto);

        return $texto;
    }

    private function filaVacia($fila)
    {
        foreach ($fila as $valor) {
            if (trim($valor) !== '') {
                return false;
            }
        }

        return true;
    }
}

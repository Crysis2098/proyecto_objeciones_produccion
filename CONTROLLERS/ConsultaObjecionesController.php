<?php

require_once __DIR__ . '/../MODELS/ObjecionModel.php';

class ConsultaObjecionesController
{
    private $model;

    public function __construct($conn)
    {
        $this->model = new ObjecionModel($conn);
    }

    public function handle($get)
    {
        $busquedaConsulta = trim($get['buscar'] ?? '');
        $tipoRegistroConsulta = $this->normalizarTipo($get['tipo_de_registro'] ?? null);
        $objecionesConsulta = $this->model->listarObjeciones($busquedaConsulta, $tipoRegistroConsulta);

        return [
            'busquedaConsulta' => $busquedaConsulta,
            'tipoRegistroConsulta' => $tipoRegistroConsulta,
            'objecionesConsulta' => $objecionesConsulta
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

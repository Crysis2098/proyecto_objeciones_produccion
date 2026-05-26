<div id="cam_titulo">
    <span>Consulta de Objeciones</span>
</div>

<div id="contenido_formulario">
    <p class="descripcion_modulo">
        Consulta general de scripts y objeciones registrados en la base de datos.
    </p>

    <form method="GET" class="barra_acciones">
        <input type="hidden" name="check" value="6641311254">
        <input type="hidden" name="vista" value="consulta_objeciones">

        <input
            type="text"
            name="buscar"
            class="input-busqueda"
            placeholder="Buscar por servicio, motivo o texto del script..."
            value="<?= htmlspecialchars($busquedaConsulta ?? '') ?>"
        >

        <div class="filtros_tipo">
            <label class="filtro_chip">
                <input type="radio" name="tipo_de_registro" value="" <?= empty($tipoRegistroConsulta) ? 'checked' : '' ?>>
                Todos
            </label>
            <label class="filtro_chip">
                <input type="radio" name="tipo_de_registro" value="1" <?= (int)($tipoRegistroConsulta ?? 0) === 1 ? 'checked' : '' ?>>
                Scripts
            </label>
            <label class="filtro_chip">
                <input type="radio" name="tipo_de_registro" value="2" <?= (int)($tipoRegistroConsulta ?? 0) === 2 ? 'checked' : '' ?>>
                Objeciones
            </label>
        </div>

        <button type="submit" class="btn_principal">
            <i class="fa-solid fa-magnifying-glass"></i> Buscar
        </button>
    </form>

    <div class="contenedor_tabla">
        <table class="tabla_ciudades tabla_objeciones">
            <thead>
                <tr>
                    <th>Servicio</th>
                    <th>Motivo</th>
                    <th>Script / Respuesta</th>
                    <th>Tipo</th>
                    <th>Fecha de carga</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($objecionesConsulta)): ?>
                    <?php foreach ($objecionesConsulta as $row): ?>
                        <?php
                            $texto = $row['script_objecion'] ?? '';
                            $tipo = (int)($row['tipo_de_registro'] ?? 0);
                            $fechaCarga = $row['fecha_carga'] ?? null;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nombre_servicio'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['motivo_objecion'] ?? '') ?></td>
                            <td class="texto_script celda_modal_objecion" onclick="abrirModalObjecion(this)" data-texto="<?= htmlspecialchars($texto, ENT_QUOTES) ?>">
                                <div class="texto_script_corto"><?= nl2br(htmlspecialchars($texto)) ?></div>
                                <span class="indicador_modal">Ver completo</span>
                            </td>
                            <td>
                                <span class="badge <?= $tipo === 1 ? 'badge-canjeado' : 'badge-aprobado' ?>">
                                    <?= $tipo === 1 ? 'Script' : 'Objeción' ?>
                                </span>
                            </td>
                            <td>
                                <?= ($fechaCarga instanceof DateTime) ? $fechaCarga->format('d/m/Y H:i') : htmlspecialchars((string)$fechaCarga) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty-row">No se encontraron registros.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/partials/modal_objecion.php'; ?>

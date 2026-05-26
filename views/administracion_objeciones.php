<div id="cam_titulo">
    <span>Administración - Objeciones</span>
</div>

<div id="contenido_formulario">
    <p class="descripcion_modulo">
        Edita o elimina registros activos de scripts y objeciones.
    </p>

    <?php if (!empty($mensajeAdmin)): ?>
        <div class="resultado_consulta">
            <i class="fa-solid <?= !empty($mensajeAdmin['ok']) ? 'fa-circle-check' : 'fa-triangle-exclamation' ?>"></i>
            <?= htmlspecialchars($mensajeAdmin['mensaje'] ?? '') ?>
        </div>
        <br>
    <?php endif; ?>

    <?php if (!empty($objecionEditar)): ?>
        <form method="POST" class="formulario_ciudades">
            <input type="hidden" name="accion" value="actualizar_objecion">
            <input type="hidden" name="id_objecion" value="<?= (int)$objecionEditar['id_objecion'] ?>">

            <div class="form-grid">
                <div class="form-group">
                    <label>Tipo de registro</label>
                    <select name="tipo_de_registro" class="caja-inputs" required>
                        <option value="1" <?= (int)$objecionEditar['tipo_de_registro'] === 1 ? 'selected' : '' ?>>Script</option>
                        <option value="2" <?= (int)$objecionEditar['tipo_de_registro'] === 2 ? 'selected' : '' ?>>Objeción</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nombre del servicio</label>
                    <input type="text" name="nombre_servicio" class="caja-inputs" maxlength="250" value="<?= htmlspecialchars($objecionEditar['nombre_servicio'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Motivo de objeción</label>
                    <input type="text" name="motivo_objecion" class="caja-inputs" maxlength="250" value="<?= htmlspecialchars($objecionEditar['motivo_objecion'] ?? '') ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Script / respuesta</label>
                <textarea name="script_objecion" class="caja-inputs textarea_objecion" maxlength="1000" required><?= htmlspecialchars($objecionEditar['script_objecion'] ?? '') ?></textarea>
            </div>

            <br>

            <button type="submit" class="btn_principal">
                <i class="fa-solid fa-floppy-disk"></i> Guardar cambios
            </button>
            <a class="btn_secundario enlace_boton" href="?check=6641311254&vista=administracion_objeciones">Cancelar</a>
        </form>
    <?php endif; ?>

    <form method="GET" class="barra_acciones">
        <input type="hidden" name="check" value="6641311254">
        <input type="hidden" name="vista" value="administracion_objeciones">

        <input
            type="text"
            name="buscar"
            class="input-busqueda"
            placeholder="Buscar por servicio, motivo o texto..."
            value="<?= htmlspecialchars($busquedaAdmin ?? '') ?>"
        >

        <div class="filtros_tipo">
            <label class="filtro_chip"><input type="radio" name="tipo_de_registro" value="" <?= empty($tipoRegistroAdmin) ? 'checked' : '' ?>> Todos</label>
            <label class="filtro_chip"><input type="radio" name="tipo_de_registro" value="1" <?= (int)($tipoRegistroAdmin ?? 0) === 1 ? 'checked' : '' ?>> Scripts</label>
            <label class="filtro_chip"><input type="radio" name="tipo_de_registro" value="2" <?= (int)($tipoRegistroAdmin ?? 0) === 2 ? 'checked' : '' ?>> Objeciones</label>
        </div>

        <button type="submit" class="btn_principal">
            <i class="fa-solid fa-magnifying-glass"></i> Buscar
        </button>
    </form>

    <form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar los registros seleccionados?');">
        <input type="hidden" name="accion" value="eliminar_objeciones">

        <div class="barra_acciones">
            <div></div>
            <button type="submit" class="btn_eliminar">
                <i class="fa-solid fa-trash"></i> Eliminar seleccionados
            </button>
        </div>

        <div class="contenedor_tabla">
            <table class="tabla_ciudades tabla_objeciones">
                <thead>
                    <tr>
                        <th></th>
                        <th>Servicio</th>
                        <th>Motivo</th>
                        <th>Script / Respuesta</th>
                        <th>Tipo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($objecionesAdmin)): ?>
                        <?php foreach ($objecionesAdmin as $row): ?>
                            <?php
                                $tipo = (int)($row['tipo_de_registro'] ?? 0);
                                $texto = $row['script_objecion'] ?? '';
                            ?>
                            <tr>
                                <td><input type="checkbox" name="ids_objecion[]" value="<?= (int)$row['id_objecion'] ?>"></td>
                                <td><?= htmlspecialchars($row['nombre_servicio'] ?? '') ?></td>
                                <td><?= htmlspecialchars($row['motivo_objecion'] ?? '') ?></td>
                                <td class="texto_script celda_modal_objecion" onclick="abrirModalObjecion(this)" data-texto="<?= htmlspecialchars($texto, ENT_QUOTES) ?>">
                                    <div class="texto_script_corto"><?= nl2br(htmlspecialchars($texto)) ?></div>
                                    <span class="indicador_modal">Ver completo</span>
                                </td>
                                <td><span class="badge <?= $tipo === 1 ? 'badge-canjeado' : 'badge-aprobado' ?>"><?= $tipo === 1 ? 'Script' : 'Objeción' ?></span></td>
                                <td>
                                    <a class="btn_icono editar" title="Editar" href="?check=6641311254&vista=administracion_objeciones&editar=<?= (int)$row['id_objecion'] ?>">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="empty-row">No se encontraron registros.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </form>
</div>

<?php require __DIR__ . '/partials/modal_objecion.php'; ?>

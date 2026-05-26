<div id="cam_titulo">
    <span>Carga Masiva - Objeciones</span>
</div>

<div id="contenido_formulario">
    <p class="descripcion_modulo">
        Sube un archivo CSV para insertar o actualizar scripts y objeciones.
    </p>

    <?php if (!empty($mensajeCarga)): ?>
        <div class="resultado_consulta">
            <i class="fa-solid <?= !empty($mensajeCarga['ok']) ? 'fa-circle-check' : 'fa-triangle-exclamation' ?>"></i>
            <strong><?= htmlspecialchars($mensajeCarga['mensaje'] ?? '') ?></strong><br>
            Total: <?= (int)($mensajeCarga['total'] ?? 0) ?> |
            Insertados: <?= (int)($mensajeCarga['insertados'] ?? 0) ?> |
            Actualizados: <?= (int)($mensajeCarga['actualizados'] ?? 0) ?> |
            Errores: <?= (int)($mensajeCarga['errores'] ?? 0) ?>
            <?php if (!empty($mensajeCarga['observaciones'])): ?>
                <pre><?= htmlspecialchars($mensajeCarga['observaciones']) ?></pre>
            <?php endif; ?>
        </div>
        <br>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="formulario_ciudades">
        <input type="hidden" name="accion" value="carga_masiva">

        <div class="form-group">
            <label>Archivo CSV</label>
            <input type="file" name="archivo_csv" accept=".csv" class="caja-inputs" required>
        </div>

        <br>

        <button type="submit" class="btn_principal">
            <i class="fa-solid fa-upload"></i> Procesar carga
        </button>
    </form>

    <div class="resultado_consulta">
        <strong>Encabezados esperados:</strong><br>
        nombre_servicio, motivo_objecion, script_objecion, tipo_de_registro<br><br>
        <strong>Tipo de registro:</strong> 1 = Scripts, 2 = Objeciones. También acepta “script” u “objecion”.
    </div>
</div>

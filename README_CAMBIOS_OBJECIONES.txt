Proyecto OBJECIONES actualizado.

Vistas disponibles:
1. Consulta de Objeciones
   - Ruta: ?check=6641311254&vista=consulta_objeciones
   - Es la vista por defecto.
   - Permite filtrar por Todos, Scripts u Objeciones.
   - La columna ID no se muestra.
   - La tercera columna visible es Script / Respuesta y abre modal al dar clic en la celda.

2. Carga Masiva - Objeciones
   - Ruta: ?check=6641311254&vista=carga_masiva
   - Procesa CSV con encabezados:
     nombre_servicio, motivo_objecion, script_objecion, tipo_de_registro
   - tipo_de_registro: 1 = Scripts, 2 = Objeciones.

3. Administración - Objeciones
   - Ruta: ?check=6641311254&vista=administracion_objeciones
   - Permite buscar, filtrar, editar y eliminar registros.
   - La columna ID no se muestra.
   - La columna Script / Respuesta también abre modal al dar clic en la celda.

Notas:
- Se eliminó la vista Reporte General del menú y del flujo principal.
- El id_objecion se conserva internamente para editar/eliminar, pero ya no aparece visible en la tabla.
- BASE_URL quedó como /TVTAS/OBJECIONES/. Ajusta si tu carpeta final tiene otro nombre.

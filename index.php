<?php
// session_start();
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

define('BASE_PATH', __DIR__);
define('BASE_URL', '/TVTAS/OBJECIONES/');

require_once __DIR__ . '/../CONEXION_CON_UTF8.php';
require_once BASE_PATH . '/FUNCIONES/usuarios.php';
require_once BASE_PATH . '/FUNCIONES/roles.php';

/*
if (!isset($_SESSION['id_empleado'])) {
    $_SESSION['id_empleado'] = 5274; // Temporal para pruebas locales
}
*/

$id_empleado = (int)($_SESSION['id_empleado'] ?? 0);

$usuarios_admin = obtener_usuarios_admin_objeciones($conn);
$tipo_usuario = obtener_tipo_usuario_objeciones($id_empleado, $usuarios_admin);

$vista = $_GET['vista'] ?? 'consulta_objeciones';

if (!usuario_puede_ver_vista_objeciones($tipo_usuario, $vista)) {
    $vista = 'sin_acceso';
}

$menu = obtener_menu_objeciones_por_tipo($tipo_usuario);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Objeciones</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="headeringo">
    <?php foreach ($menu as $item): ?>
        <button onclick="location.href='<?= $item['url'] ?>'">
            <?= $item['icono'] ?>
            <?= $item['label'] ?>
        </button>
    <?php endforeach; ?>
</header>

<?php
switch ($vista) {
    case 'consulta_objeciones':
        require_once BASE_PATH . '/CONTROLLERS/ConsultaObjecionesController.php';
        $controller = new ConsultaObjecionesController($conn);
        $data = $controller->handle($_GET);
        extract($data);
        require BASE_PATH . '/views/consulta_objeciones.php';
        break;

    case 'carga_masiva':
        require_once BASE_PATH . '/CONTROLLERS/CargaMasivaController.php';
        $controller = new CargaMasivaController($conn);
        $data = $controller->handle($_POST, $_FILES, $id_empleado);
        extract($data);
        require BASE_PATH . '/views/carga_masiva.php';
        break;

    case 'administracion_objeciones':
        require_once BASE_PATH . '/CONTROLLERS/AdministracionObjecionesController.php';
        $controller = new AdministracionObjecionesController($conn);
        $data = $controller->handle($_GET, $_POST, $id_empleado);
        extract($data);
        require BASE_PATH . '/views/administracion_objeciones.php';
        break;

    case 'sin_acceso':
        ?>
        <div id="cam_titulo">
            <span>Acceso denegado</span>
        </div>
        <div id="contenido_formulario">
            <p>No tienes permisos para visualizar esta sección.</p>
        </div>
        <?php
        break;

    default:
        require_once BASE_PATH . '/CONTROLLERS/ConsultaObjecionesController.php';
        $controller = new ConsultaObjecionesController($conn);
        $data = $controller->handle($_GET);
        extract($data);
        require BASE_PATH . '/views/consulta_objeciones.php';
        break;
}
?>

</body>
</html>

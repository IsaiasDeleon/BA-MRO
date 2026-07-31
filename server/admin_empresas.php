<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "./Conection.php";

date_default_timezone_set('America/Mexico_City');

/*
|--------------------------------------------------------------------------
| CLAVE DE ACCESO
|--------------------------------------------------------------------------
| Cambia esta clave por una segura.
| URL de acceso:
| https://badgercore.cloud/MRO/Server/admin_empresas.php?key=TU_CLAVE
*/
$CLAVE_ADMIN = 'Badger2015$';

if (!isset($_GET['key']) || $_GET['key'] !== $CLAVE_ADMIN) {
    http_response_code(403);
    echo "Acceso denegado";
    exit;
}

$con = conecta();

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function encriptarPasswordAdminEmpresa($password) {
    $secretKey = 'Badger2015$';
    $iv = random_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    $encrypted = openssl_encrypt($password, 'aes-256-cbc', $secretKey, 0, $iv);
    return base64_encode($encrypted . '::' . $iv);
}

function generarPasswordTemporal($length = 10) {
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789@$';
    $password = '';

    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }

    return $password;
}

$mensaje = '';
$tipoMensaje = '';

/*
|--------------------------------------------------------------------------
| CREAR EMPRESA + USUARIO ADMIN
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreEmpresa = trim($_POST['nombre_empresa'] ?? '');
    $razonSocial = trim($_POST['razon_social'] ?? '');
    $rfc = strtoupper(trim($_POST['rfc'] ?? ''));
    $correoEmpresa = trim($_POST['correo_empresa'] ?? '');
    $telefonoEmpresa = trim($_POST['telefono_empresa'] ?? '');
    $direccionEmpresa = trim($_POST['direccion_empresa'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');

    $nombreUsuario = trim($_POST['nombre_usuario'] ?? '');
    $correoUsuario = trim($_POST['correo_usuario'] ?? '');
    $passwordUsuario = trim($_POST['password_usuario'] ?? '');
    $telefonoUsuario = trim($_POST['telefono_usuario'] ?? '');

    if ($passwordUsuario === '') {
        $passwordUsuario = generarPasswordTemporal();
    }

    if ($nombreEmpresa === '' || $nombreUsuario === '' || $correoUsuario === '') {
        $mensaje = 'Completa los campos obligatorios: empresa, nombre usuario y correo usuario.';
        $tipoMensaje = 'danger';
    } else {
        mysqli_begin_transaction($con);

        try {
            /*
            |--------------------------------------------------------------------------
            | Validar usuario existente
            |--------------------------------------------------------------------------
            */
            $stmtExisteUsuario = mysqli_prepare($con, "
                SELECT id 
                FROM usuarios 
                WHERE Correo = ? 
                LIMIT 1
            ");

            if (!$stmtExisteUsuario) {
                throw new Exception("No se pudo validar el usuario: " . mysqli_error($con));
            }

            mysqli_stmt_bind_param($stmtExisteUsuario, "s", $correoUsuario);
            mysqli_stmt_execute($stmtExisteUsuario);
            $resExisteUsuario = mysqli_stmt_get_result($stmtExisteUsuario);

            if (mysqli_num_rows($resExisteUsuario) > 0) {
                throw new Exception("Ya existe un usuario registrado con ese correo.");
            }

            /*
            |--------------------------------------------------------------------------
            | Validar empresa existente por nombre
            |--------------------------------------------------------------------------
            */
            $stmtExisteEmpresa = mysqli_prepare($con, "
                SELECT id 
                FROM empresas 
                WHERE nombre = ? 
                LIMIT 1
            ");

            if (!$stmtExisteEmpresa) {
                throw new Exception("No se pudo validar la empresa: " . mysqli_error($con));
            }

            mysqli_stmt_bind_param($stmtExisteEmpresa, "s", $nombreEmpresa);
            mysqli_stmt_execute($stmtExisteEmpresa);
            $resExisteEmpresa = mysqli_stmt_get_result($stmtExisteEmpresa);

            if (mysqli_num_rows($resExisteEmpresa) > 0) {
                throw new Exception("Ya existe una empresa registrada con ese nombre.");
            }

            /*
            |--------------------------------------------------------------------------
            | Crear empresa
            |--------------------------------------------------------------------------
            | Estructura real de empresas:
            | id, nombre, razon_social, rfc, correo, telefono, direccion,
            | estatus, idUsuarioSolicitante, fechaSolicitud, fechaAprobacion,
            | aprobadoPor, comentarios, fecha_creacion, fecha_actualizacion
            */
            $stmtEmpresa = mysqli_prepare($con, "
                INSERT INTO empresas (
                    nombre,
                    razon_social,
                    rfc,
                    correo,
                    telefono,
                    direccion,
                    estatus,
                    idUsuarioSolicitante,
                    fechaSolicitud,
                    fechaAprobacion,
                    aprobadoPor,
                    comentarios,
                    fecha_creacion,
                    fecha_actualizacion
                ) VALUES (
                    ?, ?, ?, ?, ?, ?,
                    'aprobada',
                    NULL,
                    NOW(),
                    NOW(),
                    1,
                    ?,
                    NOW(),
                    NULL
                )
            ");

            if (!$stmtEmpresa) {
                throw new Exception("No se pudo preparar la creación de empresa: " . mysqli_error($con));
            }

            mysqli_stmt_bind_param(
                $stmtEmpresa,
                "sssssss",
                $nombreEmpresa,
                $razonSocial,
                $rfc,
                $correoEmpresa,
                $telefonoEmpresa,
                $direccionEmpresa,
                $descripcion
            );

            if (!mysqli_stmt_execute($stmtEmpresa)) {
                throw new Exception("No se pudo crear la empresa: " . mysqli_error($con));
            }

            $idEmpresaCreada = mysqli_insert_id($con);

            /*
            |--------------------------------------------------------------------------
            | Crear usuario tipoUser = 4
            |--------------------------------------------------------------------------
            */
            $passwordEncriptada = encriptarPasswordAdminEmpresa($passwordUsuario);
            $tipoUser = 4;
            $estatusUsuario = 1;
            $google = 0;
            $img = null;

            $stmtUsuario = mysqli_prepare($con, "
                INSERT INTO usuarios (
                    Nombre,
                    Correo,
                    Password,
                    img,
                    google,
                    tipoUser,
                    Empresa,
                    Estatus
                ) VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?
                )
            ");

            if (!$stmtUsuario) {
                throw new Exception("No se pudo preparar la creación de usuario: " . mysqli_error($con));
            }

            mysqli_stmt_bind_param(
                $stmtUsuario,
                "ssssiiii",
                $nombreUsuario,
                $correoUsuario,
                $passwordEncriptada,
                $img,
                $google,
                $tipoUser,
                $idEmpresaCreada,
                $estatusUsuario
            );

            if (!mysqli_stmt_execute($stmtUsuario)) {
                throw new Exception("No se pudo crear el usuario administrador: " . mysqli_error($con));
            }

            $idUsuarioCreado = mysqli_insert_id($con);

            /*
            |--------------------------------------------------------------------------
            | Crear datos generales del usuario
            |--------------------------------------------------------------------------
            | Estructura real:
            | id, idusuario, telefono, pais, estado, municipio, Direccion, CP,
            | latitude, longitude, Pais2, Estado2, Municipio2, Direccion2, CP2
            */
            $stmtDatos = mysqli_prepare($con, "
                INSERT INTO datosgenerales (
                    idusuario,
                    telefono,
                    pais,
                    estado,
                    municipio,
                    Direccion,
                    CP,
                    latitude,
                    longitude,
                    Pais2,
                    Estado2,
                    Municipio2,
                    Direccion2,
                    CP2
                ) VALUES (
                    ?, ?,
                    NULL, NULL, NULL, NULL, NULL,
                    NULL, NULL,
                    NULL, NULL, NULL, NULL, NULL
                )
            ");

            if (!$stmtDatos) {
                throw new Exception("No se pudo preparar datos generales: " . mysqli_error($con));
            }

            mysqli_stmt_bind_param($stmtDatos, "is", $idUsuarioCreado, $telefonoUsuario);

            if (!mysqli_stmt_execute($stmtDatos)) {
                throw new Exception("No se pudieron crear los datos generales del usuario: " . mysqli_error($con));
            }

            /*
            |--------------------------------------------------------------------------
            | Si existe columna idUsuarioAdmin, la actualizamos
            |--------------------------------------------------------------------------
            */
            $checkColumn = mysqli_query($con, "
                SHOW COLUMNS FROM empresas LIKE 'idUsuarioAdmin'
            ");

            if ($checkColumn && mysqli_num_rows($checkColumn) > 0) {
                $stmtAdminEmpresa = mysqli_prepare($con, "
                    UPDATE empresas
                    SET idUsuarioAdmin = ?
                    WHERE id = ?
                ");

                if ($stmtAdminEmpresa) {
                    mysqli_stmt_bind_param($stmtAdminEmpresa, "ii", $idUsuarioCreado, $idEmpresaCreada);
                    mysqli_stmt_execute($stmtAdminEmpresa);
                }
            }

            mysqli_commit($con);

            $mensaje = "Empresa creada correctamente. ID Empresa: {$idEmpresaCreada}. Usuario admin creado: {$correoUsuario}. Contraseña temporal: {$passwordUsuario}";
            $tipoMensaje = 'success';

            $_POST = [];
        } catch (Exception $e) {
            mysqli_rollback($con);

            $mensaje = $e->getMessage();
            $tipoMensaje = 'danger';
        }
    }
}

/*
|--------------------------------------------------------------------------
| LISTADO DE EMPRESAS
|--------------------------------------------------------------------------
*/
$empresas = [];

$queryEmpresas = mysqli_query($con, "
    SELECT 
        e.id,
        e.nombre,
        e.razon_social,
        e.rfc,
        e.correo,
        e.telefono,
        e.estatus,
        e.fecha_creacion,
        (
            SELECT COUNT(*) 
            FROM usuarios u 
            WHERE u.Empresa = e.id
        ) AS totalUsuarios,
        (
            SELECT u.Nombre
            FROM usuarios u
            WHERE u.Empresa = e.id
              AND u.tipoUser = 4
            ORDER BY u.id ASC
            LIMIT 1
        ) AS adminNombre,
        (
            SELECT u.Correo
            FROM usuarios u
            WHERE u.Empresa = e.id
              AND u.tipoUser = 4
            ORDER BY u.id ASC
            LIMIT 1
        ) AS adminCorreo
    FROM empresas e
    ORDER BY e.id DESC
");

if ($queryEmpresas) {
    while ($row = mysqli_fetch_assoc($queryEmpresas)) {
        $empresas[] = $row;
    }
}

$totalEmpresas = count($empresas);
$totalActivas = 0;

foreach ($empresas as $empresaItem) {
    if (($empresaItem['estatus'] ?? '') === 'aprobada') {
        $totalActivas++;
    }
}

$passwordSugerida = generarPasswordTemporal();

function badgeEstatusEmpresa($estatus) {
    switch ($estatus) {
        case 'aprobada':
            return '<span class="badge bg-success rounded-pill">Aprobada</span>';
        case 'pendiente':
            return '<span class="badge bg-warning text-dark rounded-pill">Pendiente</span>';
        case 'rechazada':
            return '<span class="badge bg-danger rounded-pill">Rechazada</span>';
        case 'inactiva':
            return '<span class="badge bg-secondary rounded-pill">Inactiva</span>';
        default:
            return '<span class="badge bg-light text-dark rounded-pill">Sin estatus</span>';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Empresas | BA-MRO</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >

    <link 
        rel="stylesheet" 
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    >

    <style>
        :root {
            --bg: #f4f7fb;
            --dark: #111827;
            --muted: #6b7280;
            --primary: #205c98;
            --warning: #fbbf24;
            --card: #ffffff;
            --border: #e5e7eb;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--dark);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .page-shell {
            max-width: 1360px;
            margin: 0 auto;
            padding: 32px 18px;
        }

        .hero {
            background: radial-gradient(circle at top right, rgba(251,191,36,.28), transparent 34%),
                        linear-gradient(135deg, #111827 0%, #253244 55%, #1d5f99 100%);
            border-radius: 30px;
            color: #fff;
            padding: 34px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, .18);
            margin-bottom: 24px;
            overflow: hidden;
            position: relative;
        }

        .hero h1 {
            font-weight: 900;
            margin: 0;
            letter-spacing: -0.04em;
        }

        .hero p {
            color: rgba(255,255,255,.76);
            margin: 10px 0 0;
            max-width: 760px;
        }

        .card-pro {
            border: 0;
            border-radius: 24px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, .08);
            overflow: hidden;
        }

        .card-pro .card-body {
            background: var(--card);
        }

        .section-title {
            font-weight: 850;
            color: var(--dark);
            margin-bottom: 4px;
            letter-spacing: -0.02em;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: .94rem;
        }

        .form-label {
            color: #374151;
        }

        .form-control,
        .form-select {
            border-radius: 14px;
            padding: 11px 14px;
            border-color: #dbe2ea;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 .2rem rgba(32, 92, 152, .12);
        }

        .required {
            color: #dc2626;
        }

        .badge-soft {
            background: #eef2ff;
            color: #3730a3;
            border-radius: 999px;
            padding: 6px 10px;
            font-weight: 750;
        }

        .table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            border-bottom: 1px solid var(--border);
        }

        .table td {
            vertical-align: middle;
        }

        .btn-main {
            border-radius: 999px;
            padding: 12px 22px;
            font-weight: 850;
        }

        .mini-stat {
            background: rgba(255,255,255,.11);
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 18px;
            padding: 14px 16px;
            backdrop-filter: blur(10px);
        }

        .mini-stat strong {
            display: block;
            font-size: 1.35rem;
            line-height: 1;
        }

        .mini-stat span {
            color: rgba(255,255,255,.72);
            font-size: .86rem;
        }

        .divider-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 850;
            color: #111827;
        }

        .divider-title::after {
            content: "";
            height: 1px;
            background: #e5e7eb;
            flex: 1;
        }

        .helper-box {
            border: 1px solid #e5e7eb;
            background: #f8fafc;
            border-radius: 18px;
            padding: 14px 16px;
            color: #475569;
            font-size: .92rem;
        }

        .sticky-side {
            position: sticky;
            top: 20px;
        }

        .form-focus-box {
            background: linear-gradient(135deg, #f8fafc, #ffffff);
            border: 1px solid #e5e7eb;
            border-radius: 22px;
            padding: 18px;
            margin-bottom: 22px;
        }

        .form-focus-box .icon {
            width: 44px;
            height: 44px;
            border-radius: 16px;
            background: linear-gradient(135deg, #111827, #205c98);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(15, 23, 42, .14);
            flex-shrink: 0;
        }

        .guide-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 16px;
            background: linear-gradient(135deg, #111827, #205c98);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(15, 23, 42, .16);
        }

        .guide-icon span {
            font-weight: 900;
            font-size: 1.05rem;
        }

        .capture-guide {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .capture-step {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            border-radius: 18px;
            padding: 14px;
            transition: all .18s ease;
        }

        .capture-step:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, .07);
            border-color: #d1d5db;
        }

        .capture-step-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
        }

        .capture-step strong {
            display: block;
            color: #111827;
            font-size: .95rem;
            margin-bottom: 2px;
        }

        .capture-step p {
            margin: 0;
            color: #6b7280;
            font-size: .86rem;
            line-height: 1.35;
        }

        .input-hint {
            font-size: .78rem;
            color: #6b7280;
            margin-top: 5px;
        }

        .premium-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .premium-label i {
            color: #205c98;
        }

        @media (max-width: 991px) {
            .sticky-side {
                position: static;
            }
        }
    </style>
</head>
<body>

<div class="page-shell">

    <div class="hero">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3">
                    Panel privado admin
                </span>

                <h1>Administrar empresas vendedoras</h1>

                <p>
                    Registra proveedores autorizados, crea su cuenta administradora y deja lista su operación para publicar productos en BA-MRO.
                </p>
            </div>

            <div class="col-lg-4">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="mini-stat">
                            <strong><?php echo h($totalEmpresas); ?></strong>
                            <span>Empresas</span>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="mini-stat">
                            <strong><?php echo h($totalActivas); ?></strong>
                            <span>Aprobadas</span>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mini-stat">
                            <strong>Tipo 4</strong>
                            <span>Administrador de empresa</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if ($mensaje !== ''): ?>
        <div class="alert alert-<?php echo h($tipoMensaje); ?> rounded-4 shadow-sm">
            <?php echo h($mensaje); ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card card-pro">
                <div class="card-body p-4 p-lg-5">
                    <div class="mb-4">
                        <h4 class="section-title">Alta de empresa vendedora</h4>
                        <div class="section-subtitle">
                            Captura la información comercial del proveedor y asigna el usuario principal que administrará su cuenta.
                        </div>
                    </div>

                    <div class="form-focus-box">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon">
                                <i class="bi bi-building-add"></i>
                            </div>

                            <div>
                                <strong>Registro controlado</strong>
                                <div class="text-muted small mt-1">
                                    Al guardar se creará la empresa como aprobada, se generará su usuario administrador tipo 4 y quedará ligado automáticamente a la nueva empresa.
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="POST" autocomplete="off">
                        <div class="mb-4">
                            <div class="divider-title mb-3">
                                Datos de empresa
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold premium-label">
                                        <i class="bi bi-buildings"></i>
                                        Nombre comercial <span class="required">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        name="nombre_empresa" 
                                        class="form-control"
                                        placeholder="Ej. Proveedor Industrial XYZ"
                                        value="<?php echo h($_POST['nombre_empresa'] ?? ''); ?>"
                                        required
                                    >
                                    <div class="input-hint">
                                        Nombre visible para identificar al proveedor dentro del sistema.
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold premium-label">
                                        <i class="bi bi-file-earmark-text"></i>
                                        Razón social
                                    </label>
                                    <input 
                                        type="text" 
                                        name="razon_social" 
                                        class="form-control"
                                        placeholder="Razón social"
                                        value="<?php echo h($_POST['razon_social'] ?? ''); ?>"
                                    >
                                    <div class="input-hint">
                                        Nombre fiscal o legal de la empresa.
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold premium-label">
                                        <i class="bi bi-card-text"></i>
                                        RFC
                                    </label>
                                    <input 
                                        type="text" 
                                        name="rfc" 
                                        class="form-control"
                                        placeholder="RFC"
                                        value="<?php echo h($_POST['rfc'] ?? ''); ?>"
                                    >
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold premium-label">
                                        <i class="bi bi-envelope"></i>
                                        Correo empresa
                                    </label>
                                    <input 
                                        type="email" 
                                        name="correo_empresa" 
                                        class="form-control"
                                        placeholder="contacto@empresa.com"
                                        value="<?php echo h($_POST['correo_empresa'] ?? ''); ?>"
                                    >
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold premium-label">
                                        <i class="bi bi-telephone"></i>
                                        Teléfono empresa
                                    </label>
                                    <input 
                                        type="text" 
                                        name="telefono_empresa" 
                                        class="form-control"
                                        placeholder="10 dígitos"
                                        value="<?php echo h($_POST['telefono_empresa'] ?? ''); ?>"
                                    >
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-semibold premium-label">
                                        <i class="bi bi-geo-alt"></i>
                                        Dirección
                                    </label>
                                    <input 
                                        type="text" 
                                        name="direccion_empresa" 
                                        class="form-control"
                                        placeholder="Calle, número, colonia, ciudad"
                                        value="<?php echo h($_POST['direccion_empresa'] ?? ''); ?>"
                                    >
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-semibold premium-label">
                                        <i class="bi bi-chat-square-text"></i>
                                        Descripción / notas internas
                                    </label>
                                    <textarea 
                                        name="descripcion" 
                                        class="form-control" 
                                        rows="3"
                                        placeholder="Giro, marcas que maneja, categorías, comentarios o notas internas..."
                                    ><?php echo h($_POST['descripcion'] ?? ''); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="divider-title mb-3">
                                Usuario administrador
                            </div>

                            <div class="helper-box mb-3">
                                El administrador será el contacto principal del proveedor. Se creará con permisos de empresa 
                                <strong>tipoUser = 4</strong> y podrá gestionar usuarios, productos e inventario de su organización.
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold premium-label">
                                        <i class="bi bi-person-badge"></i>
                                        Nombre usuario <span class="required">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        name="nombre_usuario" 
                                        class="form-control"
                                        placeholder="Nombre completo"
                                        value="<?php echo h($_POST['nombre_usuario'] ?? ''); ?>"
                                        required
                                    >
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold premium-label">
                                        <i class="bi bi-envelope-at"></i>
                                        Correo usuario <span class="required">*</span>
                                    </label>
                                    <input 
                                        type="email" 
                                        name="correo_usuario" 
                                        class="form-control"
                                        placeholder="usuario@empresa.com"
                                        value="<?php echo h($_POST['correo_usuario'] ?? ''); ?>"
                                        required
                                    >
                                    <div class="input-hint">
                                        Este correo será su acceso principal.
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold premium-label">
                                        <i class="bi bi-key"></i>
                                        Contraseña temporal
                                    </label>
                                    <input 
                                        type="text" 
                                        name="password_usuario" 
                                        class="form-control"
                                        value="<?php echo h($_POST['password_usuario'] ?? $passwordSugerida); ?>"
                                    >
                                    <div class="input-hint">
                                        Puedes usar la sugerida o escribir una propia.
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold premium-label">
                                        <i class="bi bi-phone"></i>
                                        Teléfono usuario
                                    </label>
                                    <input 
                                        type="text" 
                                        name="telefono_usuario" 
                                        class="form-control"
                                        placeholder="10 dígitos"
                                        value="<?php echo h($_POST['telefono_usuario'] ?? ''); ?>"
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 flex-wrap">
                            <button type="reset" class="btn btn-outline-secondary btn-main">
                                Limpiar
                            </button>

                            <button type="submit" class="btn btn-warning btn-main">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                Crear empresa y usuario admin
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="sticky-side">
                <div class="card card-pro">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <h4 class="section-title">Empresas registradas</h4>
                            <div class="section-subtitle">
                                Empresas dadas de alta en BA-MRO.
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Empresa</th>
                                        <th>Admin</th>
                                        <th>Usuarios</th>
                                        <th>Estatus</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php if (empty($empresas)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                No hay empresas registradas.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($empresas as $empresa): ?>
                                            <tr>
                                                <td class="fw-bold">
                                                    <?php echo h($empresa['id']); ?>
                                                </td>

                                                <td>
                                                    <div class="fw-bold">
                                                        <?php echo h($empresa['nombre']); ?>
                                                    </div>
                                                    <div class="text-muted small">
                                                        <?php echo h($empresa['correo'] ?: 'Sin correo'); ?>
                                                    </div>
                                                </td>

                                                <td>
                                                    <?php if (!empty($empresa['adminCorreo'])): ?>
                                                        <div class="small fw-bold">
                                                            <?php echo h($empresa['adminNombre']); ?>
                                                        </div>
                                                        <div class="text-muted small">
                                                            <?php echo h($empresa['adminCorreo']); ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <span class="badge bg-light text-dark rounded-pill">
                                                            Sin admin
                                                        </span>
                                                    <?php endif; ?>
                                                </td>

                                                <td>
                                                    <span class="badge-soft">
                                                        <?php echo h($empresa['totalUsuarios']); ?>
                                                    </span>
                                                </td>

                                                <td>
                                                    <?php echo badgeEstatusEmpresa($empresa['estatus']); ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="alert alert-warning rounded-4 mt-3 mb-0">
                            <strong>Importante:</strong>
                            verifica bien el correo del administrador antes de guardar, porque será el acceso principal de la empresa.
                        </div>
                    </div>
                </div>

                <div class="card card-pro mt-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <div class="guide-icon">
                                <span>1</span>
                            </div>

                            <div>
                                <h5 class="section-title mb-1">Guía rápida de captura</h5>
                                <p class="section-subtitle mb-0">
                                    Llena primero los datos de la empresa y después crea el usuario administrador principal.
                                </p>
                            </div>
                        </div>

                        <div class="capture-guide">
                            <div class="capture-step">
                                <div class="capture-step-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-buildings-fill"></i>
                                </div>

                                <div>
                                    <strong>Empresa</strong>
                                    <p>
                                        Usa el nombre comercial con el que identificarás al proveedor dentro del sistema.
                                    </p>
                                </div>
                            </div>

                            <div class="capture-step">
                                <div class="capture-step-icon bg-warning-subtle text-warning-emphasis">
                                    <i class="bi bi-file-earmark-text-fill"></i>
                                </div>

                                <div>
                                    <strong>Datos fiscales</strong>
                                    <p>
                                        RFC, razón social, correo y teléfono ayudan a tener mejor control del proveedor.
                                    </p>
                                </div>
                            </div>

                            <div class="capture-step">
                                <div class="capture-step-icon bg-success-subtle text-success">
                                    <i class="bi bi-person-badge-fill"></i>
                                </div>

                                <div>
                                    <strong>Usuario administrador</strong>
                                    <p>
                                        Este usuario será tipo 4 y podrá crear usuarios para su propia empresa.
                                    </p>
                                </div>
                            </div>

                            <div class="capture-step">
                                <div class="capture-step-icon bg-info-subtle text-info">
                                    <i class="bi bi-key-fill"></i>
                                </div>

                                <div>
                                    <strong>Contraseña temporal</strong>
                                    <p>
                                        Puedes usar la sugerida o escribir una propia. Después el proveedor podrá cambiarla.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-light border rounded-4 mt-3 mb-0">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-shield-check text-success fs-5"></i>
                                <div>
                                    <strong>Revisión final</strong>
                                    <div class="text-muted small">
                                        Confirma empresa, correo admin y contraseña temporal antes de crear el acceso.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>
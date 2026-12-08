<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/conexion.php';
    $usuario = trim($_POST['usuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    $consulta = $conexion->prepare('SELECT id_usuario, usuario, clave_hash FROM usuarios_sistema WHERE usuario = ? AND activo = 1 LIMIT 1');
    if ($consulta) {
        $consulta->bind_param('s', $usuario);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $cuenta = $resultado ? $resultado->fetch_assoc() : null;
        $consulta->close();

        if ($cuenta && password_verify($contrasena, $cuenta['clave_hash'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = (int)$cuenta['id_usuario'];
            $_SESSION['usuario'] = $cuenta['usuario'];
            header('Location: index.php');
            exit;
        }
    }
    $error = 'El usuario o la contraseña no son correctos.';
}
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Iniciar sesión | Papelería Karol</title>
<link href="bootstrap-5.2.3-dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--verde:#24784b;--verde-oscuro:#155536;--fondo:#f1f6f2}
*{box-sizing:border-box}body{min-height:100vh;margin:0;display:grid;place-items:center;padding:22px;background:radial-gradient(circle at top left,#e0f0e5 0,transparent 38%),var(--fondo);font-family:Inter,"Segoe UI",system-ui,sans-serif;color:#263b30}
.login-card{width:min(100%,420px);background:#fff;border:1px solid #e1ebe4;border-radius:22px;padding:36px;box-shadow:0 18px 55px rgba(25,75,45,.10)}
.logo{width:62px;height:62px;display:grid;place-items:center;margin:0 auto 18px;border-radius:18px;background:#e8f5ed;font-size:31px}
h1{font-size:1.55rem;font-weight:800;text-align:center;color:#244c35;margin-bottom:7px}.sub{text-align:center;color:#7b8b80;margin-bottom:27px;font-size:.92rem}
.form-label{font-size:.86rem;font-weight:700;color:#46594c}.form-control{min-height:47px;border-radius:10px;border-color:#dce8df}.form-control:focus{border-color:#76ae88;box-shadow:0 0 0 .2rem rgba(36,120,75,.12)}
.btn-login{width:100%;min-height:47px;border:0;border-radius:10px;background:var(--verde);color:#fff;font-weight:750}.btn-login:hover{background:var(--verde-oscuro);color:#fff}.small-note{text-align:center;color:#89968d;font-size:.78rem;margin:20px 0 0}
</style>
</head>
<body>
<div class="login-card">
 <div class="logo">📚</div>
 <h1>Papelería Karol</h1>
 <p class="sub">Inicia sesión para acceder al sistema</p>
 <?php if ($error !== ''): ?><div class="alert alert-danger py-2" role="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
 <form method="POST" autocomplete="on">
  <div class="mb-3"><label class="form-label" for="usuario">Usuario</label><input class="form-control" id="usuario" name="usuario" type="text" autocomplete="username" required autofocus></div>
  <div class="mb-4"><label class="form-label" for="contrasena">Contraseña</label><input class="form-control" id="contrasena" name="contrasena" type="password" autocomplete="current-password" required></div>
  <button class="btn btn-login" type="submit">Entrar al sistema</button>
 </form>
 <p class="small-note">Acceso privado · Papelería Karol</p>
</div>
</body>
</html>

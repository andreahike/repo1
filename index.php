<?php
$resultado = null;
$error = null;
$a = $_POST['a'] ?? '';
$b = $_POST['b'] ?? '';
$op = $_POST['op'] ?? '+';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_numeric($a) || !is_numeric($b)) {
        $error = 'Introduce dos números válidos.';
    } else {
        $x = (float) $a;
        $y = (float) $b;
        switch ($op) {
            case '+': $resultado = $x + $y; break;
            case '-': $resultado = $x - $y; break;
            case '*': $resultado = $x * $y; break;
            case '/':
                if ($y == 0) {
                    $error = 'No se puede dividir entre cero.';
                } else {
                    $resultado = $x / $y;
                }
                break;
            default: $error = 'Operación no válida.';
        }
    }
}

function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculadora</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f4f5; display: flex; justify-content: center; padding: 40px 16px; }
        .card { background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.08); width: 100%; max-width: 360px; }
        h1 { margin-top: 0; font-size: 1.4rem; }
        input, select, button { width: 100%; padding: 10px; margin-bottom: 12px; font-size: 1rem; box-sizing: border-box; border: 1px solid #ccc; border-radius: 8px; }
        button { background: #111; color: #fff; border: none; cursor: pointer; }
        .resultado { font-size: 1.2rem; font-weight: bold; }
        .error { color: #b91c1c; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Calculadora</h1>
        <form method="post">
            <input type="text" name="a" placeholder="Primer número" value="<?= e($a) ?>" required>
            <select name="op">
                <?php foreach (['+' => 'Sumar (+)', '-' => 'Restar (−)', '*' => 'Multiplicar (×)', '/' => 'Dividir (÷)'] as $k => $label): ?>
                    <option value="<?= e($k) ?>" <?= $op === $k ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="b" placeholder="Segundo número" value="<?= e($b) ?>" required>
            <button type="submit">Calcular</button>
        </form>
        <?php if ($error): ?>
            <p class="error"><?= e($error) ?></p>
        <?php elseif ($resultado !== null): ?>
            <p class="resultado">Resultado: <?= e($resultado) ?></p>
        <?php endif; ?>
    </div>
</body>
</html>

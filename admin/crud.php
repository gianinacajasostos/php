<?php
// Motor genérico de altas, bajas, ediciones y búsqueda. Lo usan clientes, productos y usuarios.
require_once __DIR__ . '/layout.php';

function celda($f, $v) {
    if ($f['t'] === 'checkbox') return $v ? '<span class="chip si">Activo</span>' : '<span class="chip no">Inactivo</span>';
    if (!empty($f['img'])) return $v ? '<img class="mini" src="../img/' . e($v) . '" alt="">' : '';
    if (!empty($f['money'])) return $v > 0 ? 'S/ ' . number_format($v, 2) : 'Consultar';
    if ($f['t'] === 'select' && isset($f['o'][$v])) return e($f['o'][$v]);
    return e($v);
}

function crud(array $c) {
    global $db;
    $t = $c['tabla']; $campos = $c['campos'];
    $a = $_GET['a'] ?? 'lista'; $id = (int)($_GET['id'] ?? 0);
    $err = ''; $ok = $_GET['ok'] ?? '';

    if (!empty($c['solo_admin']) && ($_SESSION['rol'] ?? '') !== 'admin') {
        cabecera($c['titulo']); echo '<div class="aviso err">No tienes permiso para ver esta sección.</div>'; pie(); exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        csrf_check();
        $pid = (int)($_POST['id'] ?? 0);
        if (($_POST['a'] ?? '') === 'borrar') {
            if (!empty($c['protegido']) && $pid == $c['protegido']) {
                $err = 'No puedes eliminar tu propio usuario.';
            } else {
                $st = $db->prepare("DELETE FROM `$t` WHERE id=?"); $st->bind_param('i', $pid);
                if ($st->execute()) { header("Location: $t.php?ok=" . urlencode('Eliminado')); exit; }
                $err = 'No se puede eliminar porque tiene datos relacionados (por ejemplo pedidos). Mejor desactívalo.';
            }
        } else {
            $cols = []; $vals = [];
            foreach ($campos as $n => $f) {
                if ($f['t'] === 'checkbox') { $v = isset($_POST[$n]) ? 1 : 0; }
                else {
                    $v = trim($_POST[$n] ?? '');
                    if ($f['t'] === 'password') {
                        if ($v === '' && $pid) continue;           // al editar, vacío = no cambiar
                        if ($v !== '') $v = password_hash($v, PASSWORD_DEFAULT);
                    }
                    if (!empty($f['r']) && $v === '') { $err = 'Completa el campo: ' . $f['l']; break; }
                }
                $cols[] = $n; $vals[] = $v;
            }
            if (!$err) {
                if ($pid) {
                    $sql = "UPDATE `$t` SET " . implode(',', array_map(function ($x) { return "`$x`=?"; }, $cols)) . " WHERE id=?";
                    $vals[] = $pid;
                } else {
                    $sql = "INSERT INTO `$t` (`" . implode('`,`', $cols) . "`) VALUES (" . implode(',', array_fill(0, count($cols), '?')) . ")";
                }
                $st = $db->prepare($sql);
                $st->bind_param(str_repeat('s', count($vals)), ...$vals);
                if ($st->execute()) { header("Location: $t.php?ok=" . urlencode('Guardado')); exit; }
                $err = $db->errno == 1062 ? 'Ya existe un registro con ese valor (usuario o teléfono repetido).' : 'Error al guardar: ' . $db->error;
            }
            $a = $pid ? 'editar' : 'nuevo'; $id = $pid;
        }
    }

    cabecera($c['titulo']);
    if ($ok) echo '<div class="aviso ok">' . e($ok) . '</div>';
    if ($err) echo '<div class="aviso err">' . e($err) . '</div>';

    if ($a === 'nuevo' || $a === 'editar') {
        $reg = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') $reg = $_POST;
        elseif ($id) {
            $st = $db->prepare("SELECT * FROM `$t` WHERE id=?"); $st->bind_param('i', $id); $st->execute();
            $reg = $st->get_result()->fetch_assoc() ?: [];
        } else foreach ($campos as $n => $f) if (isset($f['d'])) $reg[$n] = $f['d'];
        ?>
        <form class="form" method="post"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= $id ?>">
        <?php foreach ($campos as $n => $f): $v = $reg[$n] ?? ''; ?>
            <?php if ($f['t'] === 'checkbox'): ?>
                <label class="chk"><input type="checkbox" name="<?= $n ?>" <?= !empty($v) ? 'checked' : '' ?>> <?= e($f['l']) ?></label>
            <?php else: ?>
            <label><?= e($f['l']) ?>
            <?php if ($f['t'] === 'select'): ?>
                <select name="<?= $n ?>"><?php foreach ($f['o'] as $k => $lab): ?><option value="<?= e($k) ?>" <?= (string)$v === (string)$k ? 'selected' : '' ?>><?= e($lab) ?></option><?php endforeach; ?></select>
            <?php elseif ($f['t'] === 'textarea'): ?>
                <textarea name="<?= $n ?>" rows="3"><?= e($v) ?></textarea>
            <?php elseif ($f['t'] === 'password'): ?>
                <input type="password" name="<?= $n ?>" <?= (!empty($f['r']) && !$id) ? 'required' : '' ?> placeholder="<?= $id ? 'Dejar vacío para no cambiarla' : '' ?>">
            <?php else: ?>
                <input type="<?= $f['t'] ?>" name="<?= $n ?>" value="<?= e($v) ?>" <?= $f['t'] === 'number' ? 'step="0.01" min="0"' : '' ?> <?= !empty($f['r']) ? 'required' : '' ?>>
            <?php endif; ?>
            </label>
            <?php endif; ?>
        <?php endforeach; ?>
        <div class="acc"><button class="btn">Guardar</button><a class="btn sec" href="<?= $t ?>.php">Cancelar</a></div>
        </form>
        <?php
    } else {
        $q = trim($_GET['q'] ?? ''); $where = ''; $params = [];
        if ($q !== '' && !empty($c['buscar'])) {
            $w = [];
            foreach ($c['buscar'] as $b) { $w[] = "`$b` LIKE ?"; $params[] = "%$q%"; }
            $where = 'WHERE ' . implode(' OR ', $w);
        }
        $st = $db->prepare("SELECT * FROM `$t` $where ORDER BY id DESC LIMIT 300");
        if ($params) $st->bind_param(str_repeat('s', count($params)), ...$params);
        $st->execute(); $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
        ?>
        <div class="barra">
            <form method="get"><input name="q" value="<?= e($q) ?>" placeholder="Buscar..."> <button class="btn sec">Buscar</button></form>
            <a class="btn" href="<?= $t ?>.php?a=nuevo">+ Nuevo <?= e($c['singular']) ?></a>
        </div>
        <table><tr><th>ID</th><?php foreach ($campos as $f) if (!empty($f['v'])) echo '<th>' . e($f['l']) . '</th>'; ?><th>Acciones</th></tr>
        <?php foreach ($rows as $r): ?><tr><td><?= $r['id'] ?></td>
            <?php foreach ($campos as $n => $f) if (!empty($f['v'])) echo '<td>' . celda($f, $r[$n]) . '</td>'; ?>
            <td class="acc"><a class="btn chico sec" href="<?= $t ?>.php?a=editar&id=<?= $r['id'] ?>">Editar</a>
                <form method="post" onsubmit="return confirm('¿Eliminar este registro?')"><?= csrf_campo() ?>
                <input type="hidden" name="a" value="borrar"><input type="hidden" name="id" value="<?= $r['id'] ?>">
                <button class="btn chico peligro">Eliminar</button></form></td></tr>
        <?php endforeach; if (!$rows) echo '<tr><td colspan="9">Sin resultados.</td></tr>'; ?>
        </table>
        <?php
    }
    pie();
}

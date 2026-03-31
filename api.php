<?php
// ============================================================
// api.php — Endpoints REST para la aplicación
// ============================================================
require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';
$db     = getDB();

// ── Enrutador ────────────────────────────────────────────────
try {
    switch ($action) {

        // ── Dashboard stats ──────────────────────────────────
        case 'dashboard':
            $anio = (int)($_GET['anio'] ?? date('Y'));
            $ac   = $db->prepare("SELECT monto_anual FROM anios_config WHERE anio = ?");
            $ac->execute([$anio]);
            $cfg  = $ac->fetch();
            $monto = $cfg ? (float)$cfg['monto_anual'] : 180.0;

            $stmt = $db->prepare("
                SELECT
                    COUNT(*) FILTER (WHERE p.monto_recibido >= ac.monto_anual)          AS pagadas,
                    COUNT(*) FILTER (WHERE p.monto_recibido > 0
                                    AND p.monto_recibido < ac.monto_anual)               AS parciales,
                    COUNT(*) FILTER (WHERE p.monto_recibido = 0)                         AS sin_pago,
                    COUNT(*) FILTER (WHERE p.monto_recibido > ac.monto_anual)            AS saldo_favor,
                    COALESCE(SUM(p.monto_recibido), 0)                                   AS total_recibido,
                    COUNT(*)                                                              AS total_casas
                FROM pagos p
                JOIN casas c ON c.id = p.casa_id
                JOIN anios_config ac ON ac.anio = p.anio
                WHERE p.anio = ? AND c.activa = TRUE
            ");
            $stmt->execute([$anio]);
            $stats = $stmt->fetch();

            // Movimientos / caja
            $mv = $db->query("
                SELECT COALESCE(SUM(monto) FILTER (WHERE tipo='ingreso'),0) AS ingresos,
                       COALESCE(SUM(monto) FILTER (WHERE tipo='egreso'),0)  AS egresos
                FROM movimientos
            ")->fetch();

            jsonResponse([
                'anio'           => $anio,
                'monto_anual'    => $monto,
                'total_casas'    => (int)$stats['total_casas'],
                'pagadas'        => (int)$stats['pagadas'],
                'parciales'      => (int)$stats['parciales'],
                'sin_pago'       => (int)$stats['sin_pago'],
                'saldo_favor'    => (int)$stats['saldo_favor'],
                'total_recibido' => (float)$stats['total_recibido'],
                'saldo_caja'     => (float)$mv['ingresos'] - (float)$mv['egresos'],
                'ingresos_caja'  => (float)$mv['ingresos'],
                'egresos_caja'   => (float)$mv['egresos'],
            ]);
            break;

        // ── Pagos por año ────────────────────────────────────
        case 'pagos':
            $anio = (int)($_GET['anio'] ?? date('Y'));
            $stmt = $db->prepare("
                SELECT p.id, c.domicilio, p.anio, p.monto_recibido,
                       ac.monto_anual,
                       (ac.monto_anual - p.monto_recibido) AS falta_por_pagar,
                       p.observaciones, p.updated_at
                FROM pagos p
                JOIN casas c ON c.id = p.casa_id
                JOIN anios_config ac ON ac.anio = p.anio
                WHERE p.anio = ? AND c.activa = TRUE
                ORDER BY c.domicilio
            ");
            $stmt->execute([$anio]);
            jsonResponse($stmt->fetchAll());
            break;

        // ── Guardar / actualizar pago ────────────────────────
        case 'save_pago':
            if ($method !== 'POST') jsonResponse(['error' => 'Método inválido'], 405);
            $body = json_decode(file_get_contents('php://input'), true);
            $domicilio     = (int)($body['domicilio']     ?? 0);
            $anio          = (int)($body['anio']          ?? date('Y'));
            $monto         = (float)($body['monto_recibido'] ?? 0);
            $observaciones = trim($body['observaciones']  ?? '');

            if ($domicilio <= 0) jsonResponse(['error' => 'Domicilio inválido'], 400);

            // Obtener casa_id
            $cs = $db->prepare("SELECT id FROM casas WHERE domicilio = ?");
            $cs->execute([$domicilio]);
            $casa = $cs->fetch();
            if (!$casa) jsonResponse(['error' => 'Casa no encontrada'], 404);

            // Asegurar config año
            $db->prepare("INSERT INTO anios_config (anio, monto_anual) VALUES (?, 180) ON CONFLICT DO NOTHING")
               ->execute([$anio]);

            // Upsert pago
            $db->prepare("
                INSERT INTO pagos (casa_id, anio, monto_recibido, observaciones, updated_at)
                VALUES (?, ?, ?, ?, NOW())
                ON CONFLICT (casa_id, anio) DO UPDATE
                SET monto_recibido = EXCLUDED.monto_recibido,
                    observaciones  = EXCLUDED.observaciones,
                    updated_at     = NOW()
            ")->execute([$casa['id'], $anio, $monto, $observaciones ?: null]);

            jsonResponse(['success' => true, 'message' => 'Pago guardado correctamente']);
            break;

        // ── Movimientos contables ────────────────────────────
        case 'movimientos':
            $limit = (int)($_GET['limit'] ?? 50);
            $stmt = $db->prepare("
                SELECT id, fecha, monto, concepto, tipo, created_at
                FROM movimientos
                ORDER BY fecha DESC, id DESC
                LIMIT ?
            ");
            $stmt->execute([$limit]);
            jsonResponse($stmt->fetchAll());
            break;

        case 'save_movimiento':
            if ($method !== 'POST') jsonResponse(['error' => 'Método inválido'], 405);
            $body     = json_decode(file_get_contents('php://input'), true);
            $fecha    = $body['fecha']    ?? date('Y-m-d');
            $monto    = (float)($body['monto']    ?? 0);
            $concepto = trim($body['concepto'] ?? '');
            $tipo     = in_array($body['tipo'] ?? '', ['ingreso','egreso']) ? $body['tipo'] : 'ingreso';

            if (empty($concepto) || $monto <= 0)
                jsonResponse(['error' => 'Datos incompletos'], 400);

            $db->prepare("INSERT INTO movimientos (fecha, monto, concepto, tipo) VALUES (?,?,?,?)")
               ->execute([$fecha, $monto, $concepto, $tipo]);

            jsonResponse(['success' => true, 'message' => 'Movimiento registrado']);
            break;

        case 'delete_movimiento':
            if ($method !== 'DELETE' && $method !== 'POST') jsonResponse(['error' => 'Método inválido'], 405);
            $id = (int)($_GET['id'] ?? 0);
            if ($id <= 0) jsonResponse(['error' => 'ID inválido'], 400);
            $db->prepare("DELETE FROM movimientos WHERE id = ?")->execute([$id]);
            jsonResponse(['success' => true]);
            break;

        // ── Años disponibles ─────────────────────────────────
        case 'anios':
            $rows = $db->query("SELECT anio, monto_anual FROM anios_config ORDER BY anio DESC")->fetchAll();
            jsonResponse($rows);
            break;

        case 'save_anio':
            if ($method !== 'POST') jsonResponse(['error' => 'Método inválido'], 405);
            $body  = json_decode(file_get_contents('php://input'), true);
            $anio  = (int)($body['anio']  ?? 0);
            $monto = (float)($body['monto_anual'] ?? 180);
            if ($anio < 2000 || $anio > 2100) jsonResponse(['error' => 'Año inválido'], 400);

            $db->prepare("
                INSERT INTO anios_config (anio, monto_anual) VALUES (?, ?)
                ON CONFLICT (anio) DO UPDATE SET monto_anual = EXCLUDED.monto_anual
            ")->execute([$anio, $monto]);

            // Crear registros vacíos para todas las casas si no existen
            $db->prepare("
                INSERT INTO pagos (casa_id, anio, monto_recibido)
                SELECT id, ?, 0 FROM casas WHERE activa = TRUE
                ON CONFLICT DO NOTHING
            ")->execute([$anio]);

            jsonResponse(['success' => true, 'message' => "Año $anio configurado"]);
            break;

        // ── Casas ────────────────────────────────────────────
        case 'casas':
            $rows = $db->query("SELECT id, domicilio, activa FROM casas ORDER BY domicilio")->fetchAll();
            jsonResponse($rows);
            break;

        case 'save_casa':
            if ($method !== 'POST') jsonResponse(['error' => 'Método inválido'], 405);
            $body      = json_decode(file_get_contents('php://input'), true);
            $domicilio = (int)($body['domicilio'] ?? 0);
            if ($domicilio <= 0) jsonResponse(['error' => 'Domicilio inválido'], 400);

            $db->prepare("INSERT INTO casas (domicilio) VALUES (?) ON CONFLICT DO NOTHING")
               ->execute([$domicilio]);
            jsonResponse(['success' => true]);
            break;

        // ── Comparativa entre años (para gráfica) ───────────
        case 'comparativa':
            $stmt = $db->query("
                SELECT p.anio, SUM(p.monto_recibido) AS total_recibido,
                       ac.monto_anual * COUNT(*) AS total_esperado
                FROM pagos p
                JOIN anios_config ac ON ac.anio = p.anio
                JOIN casas c ON c.id = p.casa_id WHERE c.activa = TRUE
                GROUP BY p.anio, ac.monto_anual
                ORDER BY p.anio
            ");
            jsonResponse($stmt->fetchAll());
            break;

        // ── Distribución pagos por estado ───────────────────
        case 'distribucion':
            $anio = (int)($_GET['anio'] ?? date('Y'));
            $stmt = $db->prepare("
                SELECT
                    COUNT(*) FILTER (WHERE p.monto_recibido >= ac.monto_anual)  AS cubiertas,
                    COUNT(*) FILTER (WHERE p.monto_recibido > 0 AND p.monto_recibido < ac.monto_anual) AS parciales,
                    COUNT(*) FILTER (WHERE p.monto_recibido = 0)                AS pendientes,
                    COUNT(*) FILTER (WHERE p.monto_recibido > ac.monto_anual)   AS saldo_favor
                FROM pagos p
                JOIN casas c ON c.id = p.casa_id
                JOIN anios_config ac ON ac.anio = p.anio
                WHERE p.anio = ? AND c.activa = TRUE
            ");
            $stmt->execute([$anio]);
            jsonResponse($stmt->fetch());
            break;

        default:
            jsonResponse(['error' => 'Acción no encontrada'], 404);
    }
} catch (PDOException $e) {
    jsonResponse(['error' => 'Error de base de datos: ' . $e->getMessage()], 500);
} catch (Exception $e) {
    jsonResponse(['error' => $e->getMessage()], 500);
}

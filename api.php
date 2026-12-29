<?php
// Ensure consistent session configuration
$sessionPath = __DIR__ . '/sessions';
if (is_dir($sessionPath) && is_writable($sessionPath)) {
    session_save_path($sessionPath);
}
// Configure session for better persistence
ini_set('session.cookie_lifetime', 86400); // 24 hours
ini_set('session.gc_maxlifetime', 86400); // 24 hours
session_start();
require_once __DIR__ . '/db.php';

$action = $_GET['action'] ?? '';

header('Content-Type: application/json; charset=utf-8');

function json_input(): array {
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

if ($action === 'promote_comment_to_issue') {
    require_admin();
    $body = json_input();
    $projectId = (int)($body['project_id'] ?? 0);
    $commentId = (int)($body['comment_id'] ?? 0);
    if ($projectId <= 0 || $commentId <= 0) respond(['error' => 'Invalid payload'], 400);

    // load comment
    $stmt = $pdo->prepare('SELECT c.comment_text, c.created_at, u.name AS user_name FROM comments c JOIN users u ON u.id = c.user_id WHERE c.id = ? AND c.project_id = ?');
    $stmt->execute([$commentId, $projectId]);
    $row = $stmt->fetch();
    if (!$row) respond(['error' => 'Comment not found'], 404);

    // load existing sections
    $stmt2 = $pdo->prepare('SELECT sections_json FROM project_sections WHERE project_id=?');
    $stmt2->execute([$projectId]);
    $existing = $stmt2->fetch();
    $sections = $existing ? json_decode($existing['sections_json'], true) : [];
    if (!is_array($sections)) $sections = [];

    $review = $sections['review'] ?? [];
    $issues = is_array($review['issues'] ?? null) ? $review['issues'] : [];

    // create a simple issue object from comment
    $text = (string)$row['comment_text'];
    $title = trim(explode("\n", $text)[0]);
    if ($title === '') $title = 'Comment imported as issue';
    if (mb_strlen($title) > 120) $title = mb_substr($title, 0, 120) . '...';
    $issue = [
        'title' => $title,
        'severity' => 'Minor',
        'status' => 'Open',
        'description' => $text,
        'reported_by' => $row['user_name'],
        'reported_at' => $row['created_at'],
    ];

    $issues[] = $issue;
    $review['issues'] = $issues;
    $sections['review'] = $review;

    $json = json_encode($sections, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $stmt3 = $pdo->prepare('INSERT INTO project_sections (project_id, sections_json) VALUES (?, ?) ON DUPLICATE KEY UPDATE sections_json=VALUES(sections_json)');
    $stmt3->execute([$projectId, $json]);

    respond(['ok' => true]);
}
function respond($data, int $status = 200): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function require_login(): void {
    if (empty($_SESSION['user_id'])) respond(['error' => 'Not authenticated'], 401);
}

function require_admin(): void {
    require_login();
    if (($_SESSION['role'] ?? '') !== 'admin') respond(['error' => 'Forbidden'], 403);
}

if ($action === 'ping') {
    respond(['ok' => true, 'serverTime' => date('c'), 'session' => [
        'user_id' => $_SESSION['user_id'] ?? null,
        'role' => $_SESSION['role'] ?? null,
        'name' => $_SESSION['name'] ?? null
    ]]);
}

if ($action === 'upload_avatar') {
    require_admin();
    if (empty($_FILES['avatar']) || !is_uploaded_file($_FILES['avatar']['tmp_name'])) {
        respond(['error' => 'Missing file'], 400);
    }
    $file = $_FILES['avatar'];
    if ($file['size'] > 2 * 1024 * 1024) {
        respond(['error' => 'File too large (max 2MB)'], 400);
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $ext = '';
    if ($mime === 'image/jpeg') $ext = 'jpg';
    elseif ($mime === 'image/png') $ext = 'png';
    else respond(['error' => 'Unsupported image type'], 400);

    $uploadDir = __DIR__ . '/uploads/avatars';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    try {
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
    } catch (Exception $e) {
        $name = uniqid('av_', true) . '.' . $ext;
    }
    $dest = $uploadDir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        respond(['error' => 'Failed to save file'], 500);
    }
    $url = 'uploads/avatars/' . $name;
    respond(['ok' => true, 'url' => $url]);
}

if ($action === 'upload_preview') {
    require_admin();
    if (empty($_FILES['preview']) || !is_uploaded_file($_FILES['preview']['tmp_name'])) {
        respond(['error' => 'Missing file'], 400);
    }
    $file = $_FILES['preview'];
    if ($file['size'] > 10 * 1024 * 1024) {
        respond(['error' => 'File too large (max 10MB)'], 400);
    }
    
    // Verify the file was uploaded successfully
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds form MAX_FILE_SIZE',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'PHP extension blocked the upload',
        ];
        respond(['error' => ($errors[$file['error']] ?? 'Unknown upload error: ' . $file['error'])], 400);
    }
    
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $ext = '';
    if ($mime === 'image/jpeg') $ext = 'jpg';
    elseif ($mime === 'image/png') $ext = 'png';
    elseif ($mime === 'image/webp') $ext = 'webp';
    else respond(['error' => 'Unsupported image type: ' . $mime], 400);

    $uploadDir = __DIR__ . '/uploads/previews';
    if (!is_dir($uploadDir)) {
        if (!@mkdir($uploadDir, 0755, true)) {
            respond(['error' => 'Failed to create upload directory. Check permissions.'], 500);
        }
    }
    
    // Verify directory is writable
    if (!is_writable($uploadDir)) {
        respond(['error' => 'Upload directory is not writable. Check folder permissions.'], 500);
    }
    
    try {
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
    } catch (Exception $e) {
        $name = uniqid('prev_', true) . '.' . $ext;
    }
    $dest = $uploadDir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        respond(['error' => 'Failed to save file to disk'], 500);
    }
    $url = 'uploads/previews/' . $name;
    respond(['ok' => true, 'url' => $url]);
}

if ($action === 'projects_get') {
    require_login();
    
    // Attempt to add preview_image column if it doesn't exist (for existing installations)
    try {
        $pdo->exec('ALTER TABLE projects ADD COLUMN preview_image VARCHAR(255) NULL');
    } catch (Exception $e) {
        // Column might already exist, that's fine
    }
    
    $rows = $pdo->query('SELECT id, name, progress, model_src, walkthrough_src, preview_image, risks_json, milestones_json, stats_json FROM projects ORDER BY id ASC')->fetchAll();
    $projects = array_map(function($r) {
        return [
            'id' => (int)$r['id'],
            'name' => $r['name'],
            'progress' => (int)$r['progress'],
            'modelSrc' => $r['model_src'],
            'walkthroughSrc' => $r['walkthrough_src'],
            'previewImage' => $r['preview_image'],
            'risks' => $r['risks_json'] ? json_decode($r['risks_json'], true) : [],
            'milestones' => $r['milestones_json'] ? json_decode($r['milestones_json'], true) : [],
            'stats' => $r['stats_json'] ? json_decode($r['stats_json'], true) : (object)[],
        ];
    }, $rows);
    respond(['projects' => $projects]);
}

if ($action === 'db_check') {
    // Simple database connectivity test (no auth required for debugging)
    try {
        $stmt = $pdo->query('SELECT COUNT(*) as count FROM projects');
        $result = $stmt->fetch();
        respond(['status' => 'ok', 'projects_count' => (int)$result['count']]);
    } catch (Exception $e) {
        respond(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}

if ($action === 'db_status') {
    // Admin-only diagnostic endpoint to help debug DB connectivity and table state
    require_admin();
    try {
        $counts = [];
        $tables = ['projects','project_sections','comments','users'];
        foreach ($tables as $t) {
            try {
                $stmt = $pdo->query("SELECT COUNT(*) AS c FROM `$t`");
                $row = $stmt->fetch();
                $counts[$t] = isset($row['c']) ? (int)$row['c'] : null;
            } catch (Exception $e) {
                $counts[$t] = null;
            }
        }
        // basic variable info
        $server = [
            'php_version' => phpversion(),
            'pdo_driver' => isset($pdo) ? get_class($pdo) : null,
        ];
        respond(['ok' => true, 'counts' => $counts, 'server' => $server]);
    } catch (Exception $e) {
        respond(['error' => 'DB status failed', 'detail' => $e->getMessage()], 500);
    }
}

if ($action === 'projects_save') {
    require_admin();
    $body = json_input();
    $projects = $body['projects'] ?? null;
    if (!is_array($projects)) respond(['error' => 'Invalid payload'], 400);

    // Attempt to add preview_image column if it doesn't exist (for existing installations)
    try {
        $pdo->exec('ALTER TABLE projects ADD COLUMN preview_image VARCHAR(255) NULL');
    } catch (Exception $e) {
        // Column might already exist, that's fine
    }

    // Simple upsert loop. We assume ids are ints; new projects may have id null/0.
    foreach ($projects as $p) {
        $id = (int)($p['id'] ?? 0);
        $name = trim((string)($p['name'] ?? ''));
        if ($name === '') $name = 'Project';
        $progress = max(0, min(100, (int)($p['progress'] ?? 0)));
        $modelSrc = trim((string)($p['modelSrc'] ?? 'model.glb')) ?: 'model.glb';
        $walkSrc = trim((string)($p['walkthroughSrc'] ?? 'walkthrough.glb')) ?: 'walkthrough.glb';
        $previewImage = trim((string)($p['previewImage'] ?? '')) ?: null;
        $risksJson = json_encode($p['risks'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $milestonesJson = json_encode($p['milestones'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $statsJson = json_encode($p['stats'] ?? (object)[], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE projects SET name=?, progress=?, model_src=?, walkthrough_src=?, preview_image=?, risks_json=?, milestones_json=?, stats_json=? WHERE id=?');
            $stmt->execute([$name, $progress, $modelSrc, $walkSrc, $previewImage, $risksJson, $milestonesJson, $statsJson, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO projects (name, progress, model_src, walkthrough_src, preview_image, risks_json, milestones_json, stats_json) VALUES (?,?,?,?,?,?,?,?)');
            $stmt->execute([$name, $progress, $modelSrc, $walkSrc, $previewImage, $risksJson, $milestonesJson, $statsJson]);
        }
    }

    respond(['ok' => true]);
}

if ($action === 'project_delete') {
    require_admin();
    $body = json_input();
    $projectId = (int)($body['project_id'] ?? 0);
    if ($projectId <= 0) respond(['error' => 'Missing project_id'], 400);
    try {
        $pdo->beginTransaction();
        // remove comments, sections and project row
        $stmt = $pdo->prepare('DELETE FROM comments WHERE project_id = ?');
        $stmt->execute([$projectId]);
        $stmt2 = $pdo->prepare('DELETE FROM project_sections WHERE project_id = ?');
        $stmt2->execute([$projectId]);
        $stmt3 = $pdo->prepare('DELETE FROM projects WHERE id = ?');
        $stmt3->execute([$projectId]);
        $pdo->commit();
        respond(['ok' => true]);
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        respond(['error' => 'Delete failed', 'detail' => $e->getMessage()], 500);
    }
}

if ($action === 'project_clear_models') {
    require_admin();
    $body = json_input();
    $projectId = (int)($body['project_id'] ?? 0);
    if ($projectId <= 0) respond(['error' => 'Missing project_id'], 400);

    // base directory for model files (project root)
    $base = realpath(__DIR__);
    $stmt = $pdo->prepare('SELECT model_src, walkthrough_src FROM projects WHERE id = ?');
    $stmt->execute([$projectId]);
    $row = $stmt->fetch();
    if (!$row) respond(['error' => 'Project not found'], 404);

    $results = [];
    foreach (['model_src', 'walkthrough_src'] as $col) {
        $fn = trim((string)($row[$col] ?? ''));
        if ($fn === '') { $results[] = ['path' => $fn, 'status' => 'empty']; continue; }
        // simple path sanity checks
        if (strpos($fn, '..') !== false) { $results[] = ['path' => $fn, 'status' => 'skipped', 'reason' => 'invalid path']; continue; }
        if (preg_match('#^[A-Za-z]:\\#', $fn)) { $results[] = ['path' => $fn, 'status' => 'skipped', 'reason' => 'absolute path']; continue; }

        $candidate = __DIR__ . DIRECTORY_SEPARATOR . ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $fn), DIRECTORY_SEPARATOR);
        $dirReal = realpath(dirname($candidate));
        if ($dirReal === false) {
            // file not present — ensure the intended location would still be inside base
            $fullPath = $candidate;
            $fullPathNorm = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $fullPath);
            if (strpos($fullPathNorm, $base) !== 0) { $results[] = ['path' => $fn, 'status' => 'skipped', 'reason' => 'outside base']; continue; }
        } else {
            if (strpos($dirReal, $base) !== 0) { $results[] = ['path' => $fn, 'status' => 'skipped', 'reason' => 'outside base']; continue; }
            $fullPath = $dirReal . DIRECTORY_SEPARATOR . basename($candidate);
        }

        if (is_file($fullPath)) {
            if (@unlink($fullPath)) $results[] = ['path' => $fn, 'status' => 'deleted'];
            else $results[] = ['path' => $fn, 'status' => 'failed'];
        } else {
            $results[] = ['path' => $fn, 'status' => 'missing'];
        }
    }

    // clear references in DB
    $stmt2 = $pdo->prepare('UPDATE projects SET model_src = ?, walkthrough_src = ? WHERE id = ?');
    $stmt2->execute(['', '', $projectId]);

    respond(['ok' => true, 'files' => $results]);
}

if ($action === 'upload_model') {
    require_admin();
    // expects multipart/form-data with: project_id, type=(model|walkthrough), modelFile
    $projectId = (int)($_POST['project_id'] ?? 0);
    $type = ($_POST['type'] ?? '');
    if ($projectId <= 0) respond(['error' => 'Missing project_id'], 400);
    if (!in_array($type, ['model', 'walkthrough'], true)) respond(['error' => 'Invalid type'], 400);
    if (empty($_FILES['modelFile']) || !is_uploaded_file($_FILES['modelFile']['tmp_name'])) respond(['error' => 'Missing file'], 400);

    $file = $_FILES['modelFile'];
    // limit size to 50MB
    if ($file['size'] > 50 * 1024 * 1024) respond(['error' => 'File too large (max 50MB)'], 400);

    $origName = basename($file['name']);
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    
    // Only GLB and GLTF allowed - explicitly reject Navisworks and other unsupported formats
    $allowed = ['glb', 'gltf'];
    if (!in_array($ext, $allowed, true)) {
        if ($ext === 'nwd' || $ext === 'nwf') {
            respond(['error' => 'Navisworks files (.nwd/.nwf) are not supported. Please convert to GLB or GLTF format instead.'], 400);
        }
        respond(['error' => 'Unsupported file type: ' . strtoupper($ext) . '. Only GLB and GLTF formats are supported.'], 400);
    }

    // Generate a safe filename
    try {
        $random = bin2hex(random_bytes(8));
    } catch (Exception $e) {
        $random = uniqid('', true);
    }
    $safeBase = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', pathinfo($origName, PATHINFO_FILENAME));
    $filename = sprintf('proj_%d_%s_%s.%s', $projectId, $type, $random, $ext);
    $uploadDir = __DIR__ . DIRECTORY_SEPARATOR;
    $dest = $uploadDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        respond(['error' => 'Failed to save file'], 500);
    }

    // Update DB record
    try {
        if ($type === 'model') {
            $stmt = $pdo->prepare('UPDATE projects SET model_src = ? WHERE id = ?');
            $stmt->execute([$filename, $projectId]);
        } else {
            $stmt = $pdo->prepare('UPDATE projects SET walkthrough_src = ? WHERE id = ?');
            $stmt->execute([$filename, $projectId]);
        }
    } catch (Exception $e) {
        // attempt to remove uploaded file on DB failure
        @unlink($dest);
        respond(['error' => 'DB update failed', 'detail' => $e->getMessage()], 500);
    }

    respond(['ok' => true, 'filename' => $filename, 'project_id' => $projectId, 'type' => $type]);
}

if ($action === 'upload_qr') {
    require_admin();
    // expects multipart/form-data with file field 'qr'
    if (empty($_FILES['qr']) || !is_uploaded_file($_FILES['qr']['tmp_name'])) respond(['error' => 'Missing file'], 400);
    $file = $_FILES['qr'];
    // limit size to 2MB
    if ($file['size'] > 2 * 1024 * 1024) respond(['error' => 'File too large (max 2MB)'], 400);
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $ext = '';
    if ($mime === 'image/png') $ext = 'png';
    elseif ($mime === 'image/jpeg') $ext = 'jpg';
    elseif ($mime === 'image/webp') $ext = 'webp';
    else respond(['error' => 'Unsupported image type'], 400);

    $uploadDir = __DIR__ . '/uploads/qr';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    try {
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
    } catch (Exception $e) {
        $name = uniqid('qr_', true) . '.' . $ext;
    }
    $dest = $uploadDir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        respond(['error' => 'Failed to save file'], 500);
    }

    // Also create/overwrite a stable current file path for frontend convenience
    $current = $uploadDir . '/current.' . $ext;
    // remove any existing current.* files first
    foreach (glob($uploadDir . '/current.*') as $old) {@unlink($old);} 
    if (!@copy($dest, $current)) {
        // if copy fails, just proceed — frontend can use the returned url
    }

    $url = 'uploads/qr/' . basename($current);
    respond(['ok' => true, 'url' => $url]);
}

if ($action === 'qr_get') {
    // return the stable current QR path if present
    $uploadDir = __DIR__ . '/uploads/qr';
    if (!is_dir($uploadDir)) respond(['ok' => false, 'url' => null]);
    $files = glob($uploadDir . '/current.*');
    if (!$files || count($files) === 0) respond(['ok' => false, 'url' => null]);
    $file = basename($files[0]);
    respond(['ok' => true, 'url' => 'uploads/qr/' . $file]);
}

if ($action === 'sections_get') {
    require_login();
    $projectId = (int)($_GET['project_id'] ?? 0);
    if ($projectId <= 0) respond(['error' => 'Missing project_id'], 400);
    $stmt = $pdo->prepare('SELECT sections_json FROM project_sections WHERE project_id=?');
    $stmt->execute([$projectId]);
    $row = $stmt->fetch();
    $sections = $row ? json_decode($row['sections_json'], true) : null;
    respond(['sections' => $sections]);
}

if ($action === 'sections_save') {
    require_admin();
    $projectId = (int)($_GET['project_id'] ?? 0);
    if ($projectId <= 0) respond(['error' => 'Missing project_id'], 400);
    $body = json_input();
    $sections = $body['sections'] ?? null;
    if (!is_array($sections)) respond(['error' => 'Invalid sections'], 400);

    $json = json_encode($sections, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $stmt = $pdo->prepare('INSERT INTO project_sections (project_id, sections_json) VALUES (?, ?) ON DUPLICATE KEY UPDATE sections_json=VALUES(sections_json)');
    $stmt->execute([$projectId, $json]);
    respond(['ok' => true]);
}

if ($action === 'comments_list') {
    require_login();
    $projectId = (int)($_GET['project_id'] ?? 0);
    $section = trim((string)($_GET['section'] ?? ''));
    if ($projectId <= 0) respond(['error' => 'Missing project_id'], 400);
    if ($section === '') $section = 'general';
    $stmt = $pdo->prepare('
        SELECT c.id, c.section, c.comment_text, c.created_at, u.name AS user_name
        FROM comments c
        JOIN users u ON u.id = c.user_id
        WHERE c.project_id = ? AND c.section = ?
        ORDER BY c.created_at DESC
        LIMIT 50
    ');
    $stmt->execute([$projectId, $section]);
    respond(['comments' => $stmt->fetchAll()]);
}

if ($action === 'comment_add') {
    require_login();
    $body = json_input();
    $projectId = (int)($body['project_id'] ?? 0);
    $section = trim((string)($body['section'] ?? 'general')) ?: 'general';
    $text = trim((string)($body['comment_text'] ?? ''));
    if ($projectId <= 0 || $text === '') respond(['error' => 'Invalid payload'], 400);
    // disallow regular users from posting comments to sensitive sections
    $restricted = ['construction','security','access'];
    if (in_array(strtolower($section), $restricted, true) && (($_SESSION['role'] ?? '') !== 'admin')) {
        respond(['error' => 'Comments not allowed in this section'], 403);
    }
    $stmt = $pdo->prepare('INSERT INTO comments (project_id, section, user_id, comment_text) VALUES (?, ?, ?, ?)');
    $stmt->execute([$projectId, $section, (int)$_SESSION['user_id'], $text]);
    respond(['ok' => true]);
}

respond(['error' => 'Unknown action'], 404);


<?php
// Cleanup comments in restricted sections (construction, security, access)
// Usage: php cleanup_comments.php --yes
require_once __DIR__ . '/../db.php';

$restricted = ['construction','security','access'];
$options = getopt('', ['yes', 'project:']);
$projectId = isset($options['project']) ? (int)$options['project'] : null;
$confirm = isset($options['yes']);

if (!isset($pdo) || !$pdo) {
    fwrite(STDERR, "Database connection not available.\n");
    exit(1);
}

try {
    $quoted = [];
    foreach ($restricted as $s) { $quoted[] = $pdo->quote($s); }
    $in = '(' . implode(',', $quoted) . ')';
    if ($projectId) {
        $stmt = $pdo->prepare("SELECT section, COUNT(*) AS c FROM comments WHERE project_id = ? AND section IN $in GROUP BY section");
        $stmt->execute([$projectId]);
    } else {
        $stmt = $pdo->query("SELECT section, COUNT(*) AS c FROM comments WHERE section IN $in GROUP BY section");
    }
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (!$rows) {
        echo "No comments found for restricted sections.\n";
        exit(0);
    }
    echo "Found comments:\n";
    $total = 0;
    foreach ($rows as $r) { echo " - {$r['section']}: {$r['c']}\n"; $total += (int)$r['c']; }
    echo "Total: $total\n";

    if (!$confirm) {
        echo "Run with --yes to delete these comments.\n";
        exit(0);
    }

    if ($projectId) {
        $stmtDel = $pdo->prepare("DELETE FROM comments WHERE project_id = ? AND section IN $in");
        $stmtDel->execute([$projectId]);
    } else {
        $stmtDel = $pdo->prepare("DELETE FROM comments WHERE section IN $in");
        $stmtDel->execute();
    }
    echo "Deleted rows: " . $stmtDel->rowCount() . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}

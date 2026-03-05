<?php
/**
 * api.php — Backend Classroom
 * Esercizi organizzati in exercises/classe3|4|5/*.json
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

define('STATE_FILE',      __DIR__ . '/state.json');
define('EXERCISES_DIR',   __DIR__ . '/exercises');
define('TEACHER_PASS',    'prof2025');

const CLASSI     = ['classe3', 'classe4', 'classe5'];
const LINGUAGGI  = ['PHP', 'HTML/CSS', 'JavaScript', 'SQL', 'Java'];

// ══════════════════════════════════════════════════════════════════════════
//  AUTH
// ══════════════════════════════════════════════════════════════════════════
function checkAuth(): bool {
    $pass = $_POST['pass'] ?? $_GET['pass'] ?? '';
    return hash_equals(TEACHER_PASS, $pass);
}
function requireAuth(): void {
    if (!checkAuth()) {
        http_response_code(403);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
}

// ══════════════════════════════════════════════════════════════════════════
//  STATE (squadre + annunci)
// ══════════════════════════════════════════════════════════════════════════
function defaultState(): array {
    return [
        'teams' => [
            ['name' => '🐉 Team Drago',   'color' => '#ff3b5c', 'score' => 0],
            ['name' => '⚡ Team Fulmine', 'color' => '#00d4ff', 'score' => 0],
            ['name' => '🌿 Team Foresta', 'color' => '#39e85a', 'score' => 0],
            ['name' => '🔮 Team Arcano',  'color' => '#b06dff', 'score' => 0],
        ],
        'announcement' => '',
        'last_updated'  => time(),
    ];
}
function readState(): array {
    if (!file_exists(STATE_FILE)) { $s = defaultState(); writeState($s); return $s; }
    return json_decode(file_get_contents(STATE_FILE), true) ?? defaultState();
}
function writeState(array $s): void {
    $s['last_updated'] = time();
    file_put_contents(STATE_FILE, json_encode($s, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

// ══════════════════════════════════════════════════════════════════════════
//  EXERCISES — lettura/scrittura da exercises/classeX/*.json
// ══════════════════════════════════════════════════════════════════════════

/**
 * Legge tutti i JSON da tutte le sottocartelle di classe.
 * Restituisce un array piatto di esercizi con il campo 'source_file'
 * che indica il percorso relativo del file (es. "classe5/bibliotrack.json")
 */
function readAllExercises(): array {
    $all = [];
    foreach (CLASSI as $classe) {
        $dir = EXERCISES_DIR . '/' . $classe;
        if (!is_dir($dir)) { mkdir($dir, 0755, true); continue; }
        foreach (glob($dir . '/*.json') as $file) {
            $raw  = file_get_contents($file);
            $data = json_decode($raw, true);
            if ($data === null) continue;
            // Accetta array o singolo oggetto
            if (isset($data['id'])) $data = [$data];
            if (!is_array($data))   continue;
            $rel = $classe . '/' . basename($file);
            foreach ($data as $ex) {
                $ex['source_file'] = $rel;
                // Assicura che classe sia coerente con la cartella
                $ex['classe'] = $classe;
                $all[] = normalizeExercise($ex);
            }
        }
    }
    return $all;
}

/**
 * Salva un singolo esercizio nel suo file sorgente.
 * Se source_file non è definito, usa classe/exercises.json come default.
 */
function saveExercise(array $ex): void {
    $classe = $ex['classe'] ?? 'classe5';
    $rel    = $ex['source_file'] ?? ($classe . '/exercises.json');
    $file   = EXERCISES_DIR . '/' . $rel;
    $dir    = dirname($file);
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    // Leggi il file esistente, aggiorna o aggiungi l'esercizio
    $current = [];
    if (file_exists($file)) {
        $raw     = file_get_contents($file);
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $current = isset($decoded['id']) ? [$decoded] : $decoded;
        }
    }

    $found = false;
    foreach ($current as &$e) {
        if ($e['id'] === $ex['id']) { $e = $ex; $found = true; break; }
    }
    if (!$found) $current[] = $ex;

    file_put_contents($file, json_encode($current, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

/**
 * Elimina un esercizio dal suo file sorgente.
 */
function deleteExerciseFromFile(string $id): bool {
    foreach (CLASSI as $classe) {
        $dir = EXERCISES_DIR . '/' . $classe;
        if (!is_dir($dir)) continue;
        foreach (glob($dir . '/*.json') as $file) {
            $raw  = file_get_contents($file);
            $data = json_decode($raw, true);
            if ($data === null) continue;
            if (isset($data['id'])) $data = [$data];
            $filtered = array_values(array_filter($data, fn($e) => $e['id'] !== $id));
            if (count($filtered) !== count($data)) {
                file_put_contents($file, json_encode($filtered, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
                return true;
            }
        }
    }
    return false;
}

/**
 * Applica uno stato (unlock/timer/solution) a un esercizio nel suo file.
 */
function updateExerciseState(string $id, array $fields): void {
    foreach (CLASSI as $classe) {
        $dir = EXERCISES_DIR . '/' . $classe;
        if (!is_dir($dir)) continue;
        foreach (glob($dir . '/*.json') as $file) {
            $raw  = file_get_contents($file);
            $data = json_decode($raw, true);
            if ($data === null) continue;
            $single = isset($data['id']);
            if ($single) $data = [$data];
            $changed = false;
            foreach ($data as &$e) {
                if ($e['id'] === $id) {
                    foreach ($fields as $k => $v) $e[$k] = $v;
                    $changed = true; break;
                }
            }
            if ($changed) {
                file_put_contents($file, json_encode($single ? $data[0] : $data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
                return;
            }
        }
    }
}

/**
 * Normalizza un esercizio garantendo tutti i campi.
 */
function normalizeExercise(array $e): array {
    return [
        'id'               => (string)($e['id']            ?? uniqid('ex_')),
        'title'            => (string)($e['title']          ?? 'Senza titolo'),
        'classe'           => in_array($e['classe'] ?? '', CLASSI) ? $e['classe'] : 'classe5',
        'linguaggio'       => is_array($e['linguaggio'] ?? null) ? $e['linguaggio'] : (isset($e['linguaggio']) ? [$e['linguaggio']] : []),
        'points'           => (int)($e['points']            ?? 100),
        'duration'         => (int)($e['duration']          ?? 900),
        'difficulty'       => in_array($e['difficulty'] ?? '', ['easy','medium','hard','boss']) ? $e['difficulty'] : 'easy',
        'theory'           => (string)($e['theory']          ?? ''),
        'description'      => (string)($e['description']     ?? ''),
        'tasks'            => is_array($e['tasks']  ?? null)       ? $e['tasks']       : [],
        'code_blocks'      => is_array($e['code_blocks'] ?? null)  ? $e['code_blocks'] : [],
        'links'            => is_array($e['links']  ?? null)       ? $e['links']       : [],
        'solution_code'    => (string)($e['solution_code']   ?? ''),
        'solution_note'    => (string)($e['solution_note']   ?? ''),
        'unlocked'         => (bool)($e['unlocked']          ?? false),
        'timer_end'        => isset($e['timer_end']) && $e['timer_end'] !== null ? (int)$e['timer_end'] : null,
        'solution_visible' => (bool)($e['solution_visible']  ?? false),
        'source_file'      => (string)($e['source_file']     ?? ''),
    ];
}

function newId(): string {
    return 'ex_' . substr(md5(uniqid('', true)), 0, 8);
}

// ══════════════════════════════════════════════════════════════════════════
//  ROUTER
// ══════════════════════════════════════════════════════════════════════════
$action = $_POST['action'] ?? $_GET['action'] ?? 'get_all';

switch ($action) {

    // ── Login ─────────────────────────────────────────────────────────────
    case 'login':
        echo json_encode(checkAuth() ? ['ok' => true] : ['ok' => false, 'error' => 'Password errata']);
        break;

    // ── Dati pubblici (studenti) ──────────────────────────────────────────
    // Restituisce SOLO gli esercizi sbloccati e SENZA i campi soluzione.
    // Il teacher usa get_all_teacher (autenticato) per vedere tutto.
    case 'get_all':
        $all = readAllExercises();
        $public = [];
        foreach ($all as $ex) {
            // Se non sbloccato, manda solo un placeholder (titolo e stato)
            if (!$ex['unlocked']) {
                $public[] = [
                    'id'       => $ex['id'],
                    'unlocked' => false,
                ];
                continue;
            }
            // Sbloccato: rimuovi sempre i campi soluzione a meno che solution_visible = true
            unset($ex['source_file']); // path interno — non serve allo studente
            if (!$ex['solution_visible']) {
                $ex['solution_code'] = '';
                $ex['solution_note'] = '';
            }
            $public[] = $ex;
        }
        echo json_encode([
            'state'     => readState(),
            'exercises' => $public,
        ]);
        break;

    // ── Dati completi (solo teacher) ─────────────────────────────────────
    case 'get_all_teacher':
        requireAuth();
        echo json_encode([
            'state'     => readState(),
            'exercises' => readAllExercises(),
        ]);
        break;

    // ── Punteggi ─────────────────────────────────────────────────────────
    case 'update_score':
        requireAuth();
        $s   = readState(); $idx = (int)($_POST['team'] ?? 0); $d = (int)($_POST['delta'] ?? 0);
        if (isset($s['teams'][$idx])) $s['teams'][$idx]['score'] = max(0, $s['teams'][$idx]['score'] + $d);
        writeState($s); echo json_encode(['ok' => true]);
        break;

    case 'set_score':
        requireAuth();
        $s   = readState(); $idx = (int)($_POST['team'] ?? 0);
        if (isset($s['teams'][$idx])) $s['teams'][$idx]['score'] = max(0, (int)($_POST['score'] ?? 0));
        writeState($s); echo json_encode(['ok' => true]);
        break;

    case 'reset_scores':
        requireAuth();
        $s = readState(); foreach ($s['teams'] as &$t) $t['score'] = 0;
        writeState($s); echo json_encode(['ok' => true]);
        break;

    // ── Squadre ──────────────────────────────────────────────────────────
    case 'add_team':
        requireAuth();
        $s = readState();
        if (count($s['teams']) >= 8) { echo json_encode(['ok'=>false,'error'=>'Max 8']); break; }
        $name  = htmlspecialchars(trim($_POST['name'] ?? 'Squadra'));
        $color = preg_match('/^#[0-9a-fA-F]{6}$/', $_POST['color'] ?? '') ? $_POST['color'] : '#aaaaaa';
        $s['teams'][] = ['name' => $name, 'color' => $color, 'score' => 0];
        writeState($s); echo json_encode(['ok' => true]);
        break;

    case 'edit_team':
        requireAuth();
        $s = readState(); $idx = (int)($_POST['team'] ?? 0);
        if (isset($s['teams'][$idx])) {
            if (isset($_POST['name']))  $s['teams'][$idx]['name']  = htmlspecialchars(trim($_POST['name']));
            if (preg_match('/^#[0-9a-fA-F]{6}$/', $_POST['color'] ?? '')) $s['teams'][$idx]['color'] = $_POST['color'];
        }
        writeState($s); echo json_encode(['ok' => true]);
        break;

    case 'delete_team':
        requireAuth();
        $s = readState(); $idx = (int)($_POST['team'] ?? -1);
        if ($idx >= 0 && count($s['teams']) > 1) array_splice($s['teams'], $idx, 1);
        writeState($s); echo json_encode(['ok' => true]);
        break;

    // ── Annuncio ─────────────────────────────────────────────────────────
    case 'set_announcement':
        requireAuth();
        $s = readState(); $s['announcement'] = htmlspecialchars(trim($_POST['text'] ?? ''));
        writeState($s); echo json_encode(['ok' => true]);
        break;

    // ── Stato esercizi (unlock / timer / soluzione) ───────────────────────
    case 'toggle_unlock':
        requireAuth();
        $id  = $_POST['id'] ?? '';
        $all = readAllExercises();
        foreach ($all as $e) {
            if ($e['id'] === $id) { updateExerciseState($id, ['unlocked' => !$e['unlocked']]); break; }
        }
        echo json_encode(['ok' => true]);
        break;

    case 'start_timer':
        requireAuth();
        $id  = $_POST['id'] ?? '';
        $all = readAllExercises();
        foreach ($all as $e) {
            if ($e['id'] === $id) { updateExerciseState($id, ['timer_end' => time() + (int)$e['duration']]); break; }
        }
        echo json_encode(['ok' => true]);
        break;

    case 'stop_timer':
        requireAuth();
        updateExerciseState($_POST['id'] ?? '', ['timer_end' => null]);
        echo json_encode(['ok' => true]);
        break;

    case 'toggle_solution':
        requireAuth();
        $id  = $_POST['id'] ?? '';
        $all = readAllExercises();
        foreach ($all as $e) {
            if ($e['id'] === $id) { updateExerciseState($id, ['solution_visible' => !$e['solution_visible']]); break; }
        }
        echo json_encode(['ok' => true]);
        break;

    // ── CRUD esercizi ─────────────────────────────────────────────────────
    case 'add_exercise':
        requireAuth();
        $classe     = in_array($_POST['classe'] ?? '', CLASSI) ? $_POST['classe'] : 'classe5';
        $linguaggio = json_decode($_POST['linguaggio'] ?? '[]', true) ?: [];
        $tasks      = json_decode($_POST['tasks']      ?? '[]', true) ?: [];
        $links      = json_decode($_POST['links']      ?? '[]', true) ?: [];
        $blocks     = json_decode($_POST['blocks']     ?? '[]', true) ?: [];
        $new = normalizeExercise([
            'id'            => newId(),
            'title'         => htmlspecialchars(trim($_POST['title']       ?? 'Nuovo Esercizio')),
            'classe'        => $classe,
            'linguaggio'    => $linguaggio,
            'points'        => (int)($_POST['points']       ?? 100),
            'duration'      => max(60, (int)($_POST['duration'] ?? 900)),
            'difficulty'    => $_POST['difficulty']  ?? 'easy',
            'theory'        => trim($_POST['theory']         ?? ''),
            'description'   => trim($_POST['description']    ?? ''),
            'tasks'         => array_values(array_filter(array_map('trim', $tasks))),
            'code_blocks'   => $blocks,
            'links'         => $links,
            'solution_code' => trim($_POST['solution_code']  ?? ''),
            'solution_note' => trim($_POST['solution_note']  ?? ''),
            'source_file'   => $classe . '/exercises.json',
        ]);
        saveExercise($new);
        echo json_encode(['ok' => true, 'id' => $new['id']]);
        break;

    case 'edit_exercise':
        requireAuth();
        $id      = $_POST['id'] ?? '';
        $all     = readAllExercises();
        $existing = null;
        foreach ($all as $e) { if ($e['id'] === $id) { $existing = $e; break; } }
        if (!$existing) { echo json_encode(['ok' => false, 'error' => 'Not found']); break; }

        $linguaggio = json_decode($_POST['linguaggio'] ?? '[]', true) ?: [];
        $tasks      = json_decode($_POST['tasks']      ?? '[]', true) ?: [];
        $links      = json_decode($_POST['links']      ?? '[]', true) ?: [];
        $blocks     = json_decode($_POST['blocks']     ?? '[]', true) ?: [];
        $classe     = in_array($_POST['classe'] ?? '', CLASSI) ? $_POST['classe'] : $existing['classe'];

        // Se la classe cambia, elimina dal file vecchio e salva nel nuovo
        if ($classe !== $existing['classe']) {
            deleteExerciseFromFile($id);
            $existing['source_file'] = $classe . '/exercises.json';
        }

        $updated = array_merge($existing, [
            'title'         => htmlspecialchars(trim($_POST['title']       ?? $existing['title'])),
            'classe'        => $classe,
            'linguaggio'    => $linguaggio,
            'points'        => (int)($_POST['points']       ?? $existing['points']),
            'duration'      => max(60, (int)($_POST['duration'] ?? $existing['duration'])),
            'difficulty'    => $_POST['difficulty']   ?? $existing['difficulty'],
            'theory'        => trim($_POST['theory']         ?? $existing['theory']),
            'description'   => trim($_POST['description']    ?? $existing['description']),
            'tasks'         => array_values(array_filter(array_map('trim', $tasks))),
            'code_blocks'   => $blocks,
            'links'         => $links,
            'solution_code' => trim($_POST['solution_code']  ?? $existing['solution_code']),
            'solution_note' => trim($_POST['solution_note']  ?? $existing['solution_note']),
        ]);
        saveExercise($updated);
        echo json_encode(['ok' => true]);
        break;

    case 'delete_exercise':
        requireAuth();
        $ok = deleteExerciseFromFile($_POST['id'] ?? '');
        echo json_encode(['ok' => $ok]);
        break;

    case 'reorder_exercises':
        // Il riordino non ha senso su file multipli — ignoriamo silenziosamente
        echo json_encode(['ok' => true]);
        break;

    // ── Import JSON ───────────────────────────────────────────────────────
    case 'import_exercises':
        requireAuth();
        $raw       = $_POST['json'] ?? '';
        $mode      = $_POST['mode'] ?? 'append';
        $classe    = in_array($_POST['classe'] ?? '', CLASSI) ? $_POST['classe'] : 'classe5';

        $imported = json_decode($raw, true);
        if ($imported === null) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'JSON non valido: ' . json_last_error_msg()]);
            break;
        }
        if (isset($imported['id'])) $imported = [$imported];
        if (!is_array($imported)) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Il JSON deve essere un array di esercizi']);
            break;
        }

        // Valida campi obbligatori
        $errors = [];
        foreach ($imported as $i => $e) {
            foreach (['id', 'title', 'tasks'] as $field) {
                if (empty($e[$field])) $errors[] = "Esercizio #$i: '$field' mancante";
            }
        }
        if ($errors) { http_response_code(400); echo json_encode(['ok' => false, 'error' => implode('; ', $errors)]); break; }

        // Forza la classe a quella scelta nell'import e il source_file
        foreach ($imported as &$e) {
            $e['classe']      = $classe;
            $e['source_file'] = $classe . '/import_' . date('Ymd') . '.json';
        }

        if ($mode === 'replace') {
            // Svuota tutti i JSON della classe target
            $dir = EXERCISES_DIR . '/' . $classe;
            if (is_dir($dir)) foreach (glob($dir . '/*.json') as $f) unlink($f);
        }

        $existing    = readAllExercises();
        $existingIds = array_column($existing, 'id');
        $added = $skipped = 0;

        foreach ($imported as $e) {
            $norm = normalizeExercise($e);
            if ($mode === 'append' && in_array($norm['id'], $existingIds)) { $skipped++; continue; }
            saveExercise($norm);
            $added++;
        }

        $total = count(readAllExercises());
        echo json_encode(['ok' => true, 'imported' => $added, 'skipped' => $skipped, 'total' => $total]);
        break;

    // ── Reset ─────────────────────────────────────────────────────────────
    case 'reset_exercise_state':
        requireAuth();
        foreach (readAllExercises() as $e) {
            updateExerciseState($e['id'], ['unlocked' => false, 'timer_end' => null, 'solution_visible' => false]);
        }
        echo json_encode(['ok' => true]);
        break;

    case 'reset_all':
        requireAuth();
        writeState(defaultState());
        foreach (readAllExercises() as $e) {
            updateExerciseState($e['id'], ['unlocked' => false, 'timer_end' => null, 'solution_visible' => false]);
        }
        echo json_encode(['ok' => true]);
        break;


    // ── Diagnostica (solo teacher) ────────────────────────────────────────
    case 'debug':
        requireAuth();
        $info = [];

        // PHP info
        $info['php_version']   = PHP_VERSION;
        $info['server_software'] = $_SERVER['SERVER_SOFTWARE'] ?? 'unknown';

        // Percorsi
        $info['__DIR__']          = __DIR__;
        $info['EXERCISES_DIR']    = EXERCISES_DIR;
        $info['STATE_FILE']       = STATE_FILE;

        // Esistenza e permessi cartelle
        $info['exercises_dir_exists']   = is_dir(EXERCISES_DIR);
        $info['exercises_dir_readable'] = is_readable(EXERCISES_DIR);
        $info['exercises_dir_writable'] = is_writable(EXERCISES_DIR);

        foreach (CLASSI as $classe) {
            $dir = EXERCISES_DIR . '/' . $classe;
            $info['dir_' . $classe] = [
                'path'     => $dir,
                'exists'   => is_dir($dir),
                'readable' => is_readable($dir),
                'writable' => is_writable($dir),
                'files'    => is_dir($dir) ? glob($dir . '/*.json') : [],
            ];
        }

        // state.json
        $info['state_file_exists']   = file_exists(STATE_FILE);
        $info['state_file_readable'] = is_readable(STATE_FILE);
        $info['state_dir_writable']  = is_writable(dirname(STATE_FILE));

        // Prova scrittura concreta
        $test_file = EXERCISES_DIR . '/_write_test_' . time() . '.tmp';
        $write_ok  = @file_put_contents($test_file, 'test') !== false;
        if ($write_ok) @unlink($test_file);
        $info['write_test'] = $write_ok ? 'OK' : 'FAILED — PHP non può scrivere in exercises/';

        // Conta esercizi caricati
        $all = readAllExercises();
        $info['exercises_loaded'] = count($all);
        $info['exercises_list']   = array_map(fn($e) => [
            'id'          => $e['id'],
            'title'       => $e['title'],
            'classe'      => $e['classe'],
            'source_file' => $e['source_file'],
        ], $all);

        // JSON parse errors nei file
        $json_errors = [];
        foreach (CLASSI as $classe) {
            $dir = EXERCISES_DIR . '/' . $classe;
            if (!is_dir($dir)) continue;
            foreach (glob($dir . '/*.json') as $file) {
                $raw = @file_get_contents($file);
                if ($raw === false) { $json_errors[] = basename($file) . ': cannot read'; continue; }
                json_decode($raw, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $json_errors[] = $classe . '/' . basename($file) . ': ' . json_last_error_msg();
                }
            }
        }
        $info['json_errors'] = $json_errors ?: 'none';

        echo json_encode($info, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Unknown action: ' . htmlspecialchars($action)]);
}

<?php
/**
 * api.php — Backend classroom
 * Gestisce stato (squadre, timer, livelli) ed esercizi via JSON
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

define('STATE_FILE',     __DIR__ . '/state.json');
define('EXERCISES_FILE', __DIR__ . '/exercises.json');
define('TEACHER_PASS',   'prof2025'); // ← CAMBIA PRIMA DI USARE IN CLASSE

// ══════════════════════════════════════════════════════════════════════════
//  AUTH
// ══════════════════════════════════════════════════════════════════════════
function checkAuth(): bool {
    $pass = $_POST['pass'] ?? $_GET['pass'] ?? '';
    return hash_equals(TEACHER_PASS, $pass);   // timing-safe compare
}

function requireAuth(): void {
    if (!checkAuth()) {
        http_response_code(403);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
}

// Endpoint dedicato al login: risponde ok/error in base alla password
// NON usa skipAuth — così il teacher.php verifica davvero la password
function handleLogin(): void {
    if (checkAuth()) {
        echo json_encode(['ok' => true]);
    } else {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Password errata']);
    }
    exit;
}

// ══════════════════════════════════════════════════════════════════════════
//  STATE (squadre + livelli)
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
    if (!file_exists(STATE_FILE)) {
        $s = defaultState();
        writeState($s);
        return $s;
    }
    return json_decode(file_get_contents(STATE_FILE), true) ?? defaultState();
}

function writeState(array $s): void {
    $s['last_updated'] = time();
    file_put_contents(STATE_FILE, json_encode($s, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

// ══════════════════════════════════════════════════════════════════════════
//  EXERCISES
// ══════════════════════════════════════════════════════════════════════════

/*
 * Struttura esercizio:
 * {
 *   "id":       "ex_1234",          // univoco, generato server-side
 *   "title":    "Titolo esercizio",
 *   "points":   100,
 *   "duration": 900,                // secondi per il timer
 *   "difficulty": "easy|medium|hard|boss",
 *   "theory":   "HTML/testo teoria (opzionale)",
 *   "description": "Testo descrittivo del problema",
 *   "tasks":    ["task 1", "task 2", ...],
 *   "code_blocks": [                // opzionale
 *       {"filename": "foo.php", "language": "php", "code": "<?php ..."}
 *   ],
 *   "links": [                      // opzionale
 *       {"label": "Docs PHP", "url": "https://..."}
 *   ],
 *   "solution_code": "...",         // mostrata solo quando teacher sblocca
 *   "solution_note": "...",
 *   "unlocked":          false,
 *   "timer_end":         null,
 *   "solution_visible":  false
 * }
 */

function readExercises(): array {
    if (!file_exists(EXERCISES_FILE)) {
        $ex = defaultExercises();
        writeExercises($ex);
        return $ex;
    }
    return json_decode(file_get_contents(EXERCISES_FILE), true) ?? [];
}

function writeExercises(array $ex): void {
    file_put_contents(EXERCISES_FILE, json_encode($ex, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

function newId(): string {
    return 'ex_' . substr(md5(uniqid('', true)), 0, 8);
}

function defaultExercises(): array {
    return [
        [
            'id'          => 'ex_001',
            'title'       => 'Array e foreach',
            'points'      => 100,
            'duration'    => 900,
            'difficulty'  => 'easy',
            'theory'      => 'Un <b>array</b> in PHP è una lista ordinata di valori: <code>$lista = [\'a\', \'b\', \'c\']</code>. Si scorre con <code>foreach ($lista as $item)</code>.',
            'description' => 'Crea un file <code>ingredienti.php</code> con gli array per il generatore di storie.',
            'tasks'       => [
                'Crea un array <code>$eroi</code> con almeno 5 nomi fantasy',
                'Crea un array <code>$luoghi</code> con almeno 5 luoghi',
                'Stampa ogni array in una lista <code>&lt;ul&gt;</code> con <code>foreach</code>',
                '<strong>Bonus (+20pt):</strong> usa <code>count()</code> per mostrare quanti elementi ha ogni array',
            ],
            'code_blocks' => [],
            'links'       => [
                ['label' => 'PHP: array', 'url' => 'https://www.php.net/manual/it/language.types.array.php'],
                ['label' => 'PHP: foreach', 'url' => 'https://www.php.net/manual/it/control-structures.foreach.php'],
            ],
            'solution_code'      => "<?php\n\$eroi = ['Aldric', 'Lyra', 'Korg', 'Serafina', 'Theron'];\n\$luoghi = ['la foresta oscura', 'il castello', 'le caverne', 'la torre', 'il mercato'];\n\nforeach (['Eroi' => \$eroi, 'Luoghi' => \$luoghi] as \$nome => \$arr) {\n    echo \"<h3>\$nome (\" . count(\$arr) . \" elementi)</h3><ul>\";\n    foreach (\$arr as \$item) echo \"<li>\" . htmlspecialchars(\$item) . \"</li>\";\n    echo \"</ul>\";\n}",
            'solution_note'      => 'Il foreach esterno usa un array associativo come metadato: la chiave è il titolo, il valore è l\'array da stampare.',
            'unlocked'           => false,
            'timer_end'          => null,
            'solution_visible'   => false,
        ],
        [
            'id'          => 'ex_002',
            'title'       => 'Funzioni e valori di default',
            'points'      => 150,
            'duration'    => 1200,
            'difficulty'  => 'medium',
            'theory'      => 'Una <b>funzione</b> è un blocco riutilizzabile: <code>function nome($p = \'default\') { return $valore; }</code>. <code>array_rand($arr)</code> restituisce un indice casuale.',
            'description' => 'Crea <code>funzioni.php</code> con le funzioni core del generatore di storie.',
            'tasks'       => [
                'Funzione <code>elementoCasuale($array)</code> → elemento random',
                'Funzione <code>generaStoria($eroi, $luoghi, $oggetti, $stile = \'epico\')</code>',
                'Funzione <code>generaOroscopo($nome, $segno)</code>',
                'Testa stampando 3 storie in un ciclo <code>for</code>',
                '<strong>Bonus (+30pt):</strong> parametro <code>$stile</code> che cambia il tono (epico/comico/horror)',
            ],
            'code_blocks' => [
                [
                    'filename' => 'struttura suggerita',
                    'language' => 'php',
                    'code'     => "function elementoCasuale(array \$array): string {\n    // ...\n}\n\nfunction generaStoria(array \$eroi, array \$luoghi, array \$oggetti, string \$stile = 'epico'): string {\n    // ...\n}",
                ],
            ],
            'links'       => [
                ['label' => 'PHP: functions', 'url' => 'https://www.php.net/manual/it/functions.user-defined.php'],
                ['label' => 'PHP: array_rand', 'url' => 'https://www.php.net/manual/it/function.array-rand.php'],
            ],
            'solution_code'      => "<?php\nfunction elementoCasuale(array \$array): string {\n    return \$array[array_rand(\$array)];\n}\n\nfunction generaStoria(array \$eroi, array \$luoghi, array \$oggetti, string \$stile = 'epico'): string {\n    \$intro = ['epico' => 'Con coraggio, ', 'comico' => 'Per puro caso, ', 'horror' => 'Nelle tenebre, '];\n    return (\$intro[\$stile] ?? \$intro['epico']) . elementoCasuale(\$eroi) . ' trovò ' . elementoCasuale(\$oggetti) . ' ' . elementoCasuale(\$luoghi) . '.';\n}",
            'solution_note'      => 'Il parametro con valore di default evita di passarlo ogni volta. L\'operatore ?? è il fallback se arriva uno stile sconosciuto.',
            'unlocked'           => false,
            'timer_end'          => null,
            'solution_visible'   => false,
        ],
    ];
}

// ══════════════════════════════════════════════════════════════════════════
//  ROUTER
// ══════════════════════════════════════════════════════════════════════════
$action = $_POST['action'] ?? $_GET['action'] ?? 'get_all';

switch ($action) {

    // ── Pubblici (studenti) ──────────────────────────────────────────────

    case 'login':
        handleLogin();
        break;

    case 'get_all':
        echo json_encode([
            'state'     => readState(),
            'exercises' => readExercises(),
        ]);
        break;

    // ── Punteggi ─────────────────────────────────────────────────────────

    case 'update_score':
        requireAuth();
        $s   = readState();
        $idx = (int)($_POST['team'] ?? 0);
        $d   = (int)($_POST['delta'] ?? 0);
        if (isset($s['teams'][$idx]))
            $s['teams'][$idx]['score'] = max(0, $s['teams'][$idx]['score'] + $d);
        writeState($s);
        echo json_encode(['ok' => true]);
        break;

    case 'set_score':
        requireAuth();
        $s   = readState();
        $idx = (int)($_POST['team'] ?? 0);
        if (isset($s['teams'][$idx]))
            $s['teams'][$idx]['score'] = max(0, (int)($_POST['score'] ?? 0));
        writeState($s);
        echo json_encode(['ok' => true]);
        break;

    case 'reset_scores':
        requireAuth();
        $s = readState();
        foreach ($s['teams'] as &$t) $t['score'] = 0;
        writeState($s);
        echo json_encode(['ok' => true]);
        break;

    // ── Squadre ──────────────────────────────────────────────────────────

    case 'add_team':
        requireAuth();
        $s = readState();
        if (count($s['teams']) >= 8) { echo json_encode(['ok'=>false,'error'=>'Max 8']); break; }
        $name  = htmlspecialchars(trim($_POST['name'] ?? 'Squadra'));
        $color = preg_match('/^#[0-9a-fA-F]{6}$/', $_POST['color'] ?? '') ? $_POST['color'] : '#aaaaaa';
        $s['teams'][] = ['name' => $name, 'color' => $color, 'score' => 0];
        writeState($s);
        echo json_encode(['ok' => true]);
        break;

    case 'edit_team':
        requireAuth();
        $s   = readState();
        $idx = (int)($_POST['team'] ?? 0);
        if (isset($s['teams'][$idx])) {
            if (isset($_POST['name']))
                $s['teams'][$idx]['name'] = htmlspecialchars(trim($_POST['name']));
            if (preg_match('/^#[0-9a-fA-F]{6}$/', $_POST['color'] ?? ''))
                $s['teams'][$idx]['color'] = $_POST['color'];
        }
        writeState($s);
        echo json_encode(['ok' => true]);
        break;

    case 'delete_team':
        requireAuth();
        $s   = readState();
        $idx = (int)($_POST['team'] ?? -1);
        if ($idx >= 0 && count($s['teams']) > 1) array_splice($s['teams'], $idx, 1);
        writeState($s);
        echo json_encode(['ok' => true]);
        break;

    // ── Annuncio ─────────────────────────────────────────────────────────

    case 'set_announcement':
        requireAuth();
        $s = readState();
        $s['announcement'] = htmlspecialchars(trim($_POST['text'] ?? ''));
        writeState($s);
        echo json_encode(['ok' => true]);
        break;

    // ── Controllo esercizi (unlock/timer/soluzione) ───────────────────────

    case 'toggle_unlock':
        requireAuth();
        $ex  = readExercises();
        $id  = $_POST['id'] ?? '';
        foreach ($ex as &$e) {
            if ($e['id'] === $id) { $e['unlocked'] = !$e['unlocked']; break; }
        }
        writeExercises($ex);
        echo json_encode(['ok' => true]);
        break;

    case 'start_timer':
        requireAuth();
        $ex  = readExercises();
        $id  = $_POST['id'] ?? '';
        foreach ($ex as &$e) {
            if ($e['id'] === $id) { $e['timer_end'] = time() + (int)$e['duration']; break; }
        }
        writeExercises($ex);
        echo json_encode(['ok' => true]);
        break;

    case 'stop_timer':
        requireAuth();
        $ex  = readExercises();
        $id  = $_POST['id'] ?? '';
        foreach ($ex as &$e) {
            if ($e['id'] === $id) { $e['timer_end'] = null; break; }
        }
        writeExercises($ex);
        echo json_encode(['ok' => true]);
        break;

    case 'toggle_solution':
        requireAuth();
        $ex  = readExercises();
        $id  = $_POST['id'] ?? '';
        foreach ($ex as &$e) {
            if ($e['id'] === $id) { $e['solution_visible'] = !$e['solution_visible']; break; }
        }
        writeExercises($ex);
        echo json_encode(['ok' => true]);
        break;

    // ── CRUD esercizi ─────────────────────────────────────────────────────

    case 'add_exercise':
        requireAuth();
        $ex = readExercises();
        $tasks  = json_decode($_POST['tasks']  ?? '[]', true) ?: [];
        $links  = json_decode($_POST['links']  ?? '[]', true) ?: [];
        $blocks = json_decode($_POST['blocks'] ?? '[]', true) ?: [];
        $new = [
            'id'               => newId(),
            'title'            => htmlspecialchars(trim($_POST['title']       ?? 'Nuovo Esercizio')),
            'points'           => max(0, (int)($_POST['points']    ?? 100)),
            'duration'         => max(60, (int)($_POST['duration'] ?? 900)),
            'difficulty'       => in_array($_POST['difficulty']??'', ['easy','medium','hard','boss']) ? $_POST['difficulty'] : 'easy',
            'theory'           => trim($_POST['theory']            ?? ''),
            'description'      => trim($_POST['description']       ?? ''),
            'tasks'            => array_values(array_filter(array_map('trim', $tasks))),
            'code_blocks'      => $blocks,
            'links'            => $links,
            'solution_code'    => trim($_POST['solution_code']     ?? ''),
            'solution_note'    => trim($_POST['solution_note']     ?? ''),
            'unlocked'         => false,
            'timer_end'        => null,
            'solution_visible' => false,
        ];
        $ex[] = $new;
        writeExercises($ex);
        echo json_encode(['ok' => true, 'id' => $new['id']]);
        break;

    case 'edit_exercise':
        requireAuth();
        $ex  = readExercises();
        $id  = $_POST['id'] ?? '';
        $tasks  = json_decode($_POST['tasks']  ?? '[]', true) ?: [];
        $links  = json_decode($_POST['links']  ?? '[]', true) ?: [];
        $blocks = json_decode($_POST['blocks'] ?? '[]', true) ?: [];
        foreach ($ex as &$e) {
            if ($e['id'] !== $id) continue;
            $e['title']         = htmlspecialchars(trim($_POST['title']       ?? $e['title']));
            $e['points']        = max(0, (int)($_POST['points']    ?? $e['points']));
            $e['duration']      = max(60, (int)($_POST['duration'] ?? $e['duration']));
            $e['difficulty']    = in_array($_POST['difficulty']??'', ['easy','medium','hard','boss']) ? $_POST['difficulty'] : $e['difficulty'];
            $e['theory']        = trim($_POST['theory']       ?? $e['theory']);
            $e['description']   = trim($_POST['description']  ?? $e['description']);
            $e['tasks']         = array_values(array_filter(array_map('trim', $tasks)));
            $e['code_blocks']   = $blocks;
            $e['links']         = $links;
            $e['solution_code'] = trim($_POST['solution_code'] ?? $e['solution_code']);
            $e['solution_note'] = trim($_POST['solution_note'] ?? $e['solution_note']);
            break;
        }
        writeExercises($ex);
        echo json_encode(['ok' => true]);
        break;

    case 'delete_exercise':
        requireAuth();
        $ex  = readExercises();
        $id  = $_POST['id'] ?? '';
        $ex  = array_values(array_filter($ex, fn($e) => $e['id'] !== $id));
        writeExercises($ex);
        echo json_encode(['ok' => true]);
        break;

    case 'reorder_exercises':
        requireAuth();
        $ids    = json_decode($_POST['order'] ?? '[]', true) ?: [];
        $ex     = readExercises();
        $map    = array_column($ex, null, 'id');
        $sorted = array_values(array_filter(array_map(fn($id) => $map[$id] ?? null, $ids)));
        writeExercises($sorted);
        echo json_encode(['ok' => true]);
        break;

    // ── Reset ─────────────────────────────────────────────────────────────

    case 'reset_exercise_state':
        // Resetta solo unlock/timer/soluzione di tutti gli esercizi
        requireAuth();
        $ex = readExercises();
        foreach ($ex as &$e) {
            $e['unlocked'] = false; $e['timer_end'] = null; $e['solution_visible'] = false;
        }
        writeExercises($ex);
        echo json_encode(['ok' => true]);
        break;

    case 'reset_all':
        requireAuth();
        writeState(defaultState());
        $ex = readExercises();
        foreach ($ex as &$e) {
            $e['unlocked'] = false; $e['timer_end'] = null; $e['solution_visible'] = false;
        }
        writeExercises($ex);
        echo json_encode(['ok' => true]);
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Unknown action: ' . htmlspecialchars($action)]);
}

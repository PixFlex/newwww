<?php
// Enable error reporting for debugging
error_reporting(0);
// Ideally include 'database_connection.php'; if you have it, otherwise we use the fallback below.
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

$db_host = 'localhost';
$db_user = 'u968371147_KnzAlma3rifa';
$db_pass = 'Old@316349';
$db_name = 'u968371147_KnzAlma3rifa';

$connect = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// ==========================================
// ACTION: UPDATE/GET STATE (Viewer Sync)
// ==========================================
if (isset($_REQUEST['action']) && ($_REQUEST['action'] === 'update_state' || $_REQUEST['action'] === 'get_state')) {
    
    // Sanitize ID
    $gameId = isset($_REQUEST['id']) ? preg_replace('/[^a-zA-Z0-9]/', '', $_REQUEST['id']) : 'default';
    if(empty($gameId)) $gameId = 'default';
    
    $storageDir = 'sessions_store';
    if (!is_dir($storageDir)) {
        mkdir($storageDir, 0755, true);
    }
    
    $stateFile = "{$storageDir}/state_{$gameId}.json";

    if ($_REQUEST['action'] === 'update_state') {
        // Cleanup logic (1 in 20 chance)
        if (rand(1, 20) === 1) {
            $files = glob("{$storageDir}/state_*.json");
            $now = time();
            $retentionPeriod = 48 * 60 * 60;
            if ($files) {
                foreach ($files as $file) {
                    if (is_file($file) && ($now - filemtime($file) >= $retentionPeriod)) {
                        @unlink($file);
                    }
                }
            }
        }

        $data = $_POST['data'] ?? '';
        file_put_contents($stateFile, $data);
        echo json_encode(["status" => "success", "id" => $gameId]);
    } elseif ($_REQUEST['action'] === 'get_state') {
        if (file_exists($stateFile)) {
            echo file_get_contents($stateFile);
        } else {
            echo json_encode(["question" => "انتظار البث...", "answer" => "", "showAnswer" => false]);
        }
    }
    exit;
}

// ==========================================
// ACTION: FETCH QUESTION
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tablename'])) {

    if (!$connect) {
        echo json_encode(["error" => "Database connection failed"]);
        exit;
    }

    $searchkey = $_POST['searchkey'] ?? '';
    $rawTable = $_POST['tablename'] ?? '';

    $allowed_tables = [
        'AllQeations', 'alphabetQuiz', 'As2ilatHurof', 'BahrQ', 'bahrswar',
        'gool', 'KalmaMochtaraka', 'MilionOne', 'MinHarfin', 'moojam', 'Moradfat',
        'Motlazemat', 'wordsGoolBsLaTgool', 'QuikQuations', 'test',
        'bahrbar', 'bahrharb', 'bahrsahar', 'imtidad'
    ];

    if (!in_array($rawTable, $allowed_tables)) {
        echo json_encode(["error" => "Invalid table request"]);
        exit;
    }

    $realTable = $rawTable;
    $finalKey = $searchkey;

    // Mapping Logic
    if (in_array($rawTable, ['bahrbar', 'bahrharb', 'bahrsahar', 'imtidad'])) {
        $realTable = 'BahrQ';
        if ($rawTable === 'bahrbar') $finalKey = 'بحر بر';
        elseif ($rawTable === 'bahrharb') $finalKey = 'بحر حرب';
        elseif ($rawTable === 'bahrsahar') $finalKey = 'بحر سحر';
        elseif ($rawTable === 'imtidad') $finalKey = 'امتداد';
    }
    elseif ($rawTable === 'KalmaMochtaraka') {
        $finalKey = 'الكلمة المشتركة';
    }
    elseif ($rawTable === 'MinHarfin') {
        if (mb_strlen($searchkey, 'UTF-8') !== 1) {
            $finalKey = 'majal';
        }
    }

    // Query
    $query = "SELECT * FROM `$realTable` WHERE letter = '$finalKey' ORDER BY RAND() LIMIT 1";
    
    // Special handling if key is 'random' or empty for generic tables, though your code specifically uses letter keys.
    // If exact match fails, or for specific tables, you might want generic random, but we stick to your logic:
    // "SELECT * FROM `$realTable` WHERE letter = '$finalKey'..."
    
    $result = mysqli_query($connect, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode($row);
    } else {
        echo json_encode(["error" => "No data found", "key_used" => $finalKey, "table_used" => $realTable]);
    }
    exit;
}

// ==========================================
// ACTION: FETCH MILLION DATA
// ==========================================
if (isset($_GET['action']) && $_GET['action'] === 'get_million') {
    if (!$connect) {
        echo json_encode(["error" => "Database connection failed"]);
        exit;
    }
    $million_rows = [];
    $sql = "select * from MilionOne ORDER BY RAND() LIMIT 50";
    $result = mysqli_query($connect, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $million_rows[] = $row;
        }
    }
    echo json_encode($million_rows);
    exit;
}

?>
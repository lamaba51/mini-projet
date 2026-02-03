<?php

define('TASKS_FILE', __DIR__ . '/../data/taches.json');


function initDB() {
    if (!file_exists(TASKS_FILE)) {
        $dir = dirname(TASKS_FILE);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents(TASKS_FILE, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}


function getTaches() {
    initDB();
    $json = file_get_contents(TASKS_FILE);
    return json_decode($json, true) ?: [];
}


function saveTaches($taches) {
    $json = json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents(TASKS_FILE, $json) !== false;
}


function generateId() {
    return uniqid('task_', true);
}


function getTacheById($id) {
    $taches = getTaches();
    foreach ($taches as $tache) {
        if ($tache['id'] == $id) {
            return $tache;
        }
    }
    return null;
}


function isTaskLate($tache) {
    if ($tache['statut'] === 'terminee') {
        return false;
    }
    
    $dateLimite = strtotime($tache['date_limite']);
    $aujourdhui = strtotime(date('Y-m-d'));
    
    return $dateLimite < $aujourdhui;
}


date_default_timezone_set('Africa/Dakar');
?>
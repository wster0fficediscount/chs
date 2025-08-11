<?php
// includes/db.php

function readStorage() {
    $file = __DIR__ . '/../storage.json';
    if (!file_exists($file)) {
        return ['sessions' => []];
    }
    $json = file_get_contents($file);
    if ($json === false) {
        return ['sessions' => []];
    }
    $data = json_decode($json, true);
    if (!is_array($data)) {
        return ['sessions' => []];
    }
    if (!isset($data['sessions']) || !is_array($data['sessions'])) {
        $data['sessions'] = [];
    }
    return $data;
}

function writeStorage($data) {
    $file = __DIR__ . '/../storage.json';
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

function saveSession($sessionData) {
    $storage = readStorage();
    $sessions = $storage['sessions'];

    $found = false;
    for ($i = 0; $i < count($sessions); $i++) {
        if ($sessions[$i]['session_id'] === $sessionData['session_id']) {
            $sessions[$i] = $sessionData;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $sessions[] = $sessionData;
    }
    $storage['sessions'] = $sessions;
    writeStorage($storage);
}

function getSession($sessionId) {
    $storage = readStorage();
    foreach ($storage['sessions'] as $sess) {
        if ($sess['session_id'] === $sessionId) {
            return $sess;
        }
    }
    return null;
}

/**
 * Update only the 'status' (and last_update) for a given session, plus record the source.
 * @param string $sessionId
 * @param string $newStatus
 * @param string $source ("admin" or "user")
 */
function updateSessionStatus($sessionId, $newStatus, $source = 'admin') {
    $storage = readStorage();
    for ($i = 0; $i < count($storage['sessions']); $i++) {
        if ($storage['sessions'][$i]['session_id'] === $sessionId) {
            $storage['sessions'][$i]['status']        = $newStatus;
            $storage['sessions'][$i]['last_update']   = time();
            $storage['sessions'][$i]['update_source'] = $source;
            break;
        }
    }
    writeStorage($storage);
}

function updateSessionField($sessionId, $fieldName, $fieldValue) {
    $storage = readStorage();
    for ($i = 0; $i < count($storage['sessions']); $i++) {
        if ($storage['sessions'][$i]['session_id'] === $sessionId) {
            $storage['sessions'][$i][$fieldName]    = $fieldValue;
            $storage['sessions'][$i]['last_update'] = time();
            // We won't set update_source here, only in updateSessionStatus or a separate function
            break;
        }
    }
    writeStorage($storage);
}

function deleteSession($sessionId) {
    $storage = readStorage();
    $newSessions = [];
    foreach ($storage['sessions'] as $s) {
        if ($s['session_id'] !== $sessionId) {
            $newSessions[] = $s;
        }
    }
    $storage['sessions'] = $newSessions;
    writeStorage($storage);
}

function deleteAllSessions() {
    $storage = ['sessions' => []];
    writeStorage($storage);
}

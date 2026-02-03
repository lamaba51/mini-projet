<?php


require_once __DIR__ . '/db.php';


define('PRIORITIES', [
    'basse' => ['label' => 'Basse', 'class' => 'badge-success', 'color' => '#28a745'],
    'moyenne' => ['label' => 'Moyenne', 'class' => 'badge-warning', 'color' => '#ffc107'],
    'haute' => ['label' => 'Haute', 'class' => 'badge-danger', 'color' => '#dc3545']
]);


define('STATUSES', [
    'a_faire' => ['label' => 'À faire', 'class' => 'badge-secondary', 'icon' => '⏳'],
    'en_cours' => ['label' => 'En cours', 'class' => 'badge-primary', 'icon' => '🔄'],
    'terminee' => ['label' => 'Terminée', 'class' => 'badge-success', 'icon' => '✅']
]);


define('STATUS_TRANSITIONS', [
    'a_faire' => 'en_cours',
    'en_cours' => 'terminee'
]);


function getAllTaches() {
    return getTaches();
}


function ajouterTache($data) {
    $taches = getTaches();
    
    $tache = [
        'id' => generateId(),
        'titre' => htmlspecialchars(trim($data['titre'])),
        'description' => htmlspecialchars(trim($data['description'])),
        'priorite' => $data['priorite'],
        'statut' => 'a_faire',
        'date_creation' => date('Y-m-d H:i:s'),
        'date_limite' => $data['date_limite'],
        'responsable' => htmlspecialchars(trim($data['responsable']))
    ];
    
    $taches[] = $tache;
    return saveTaches($taches);
}


function modifierTache($id, $data) {
    $taches = getTaches();
    
    foreach ($taches as $key => $tache) {
        if ($tache['id'] == $id) {
           
            if ($tache['statut'] === 'terminee') {
                return false; 
            }
            
            $taches[$key]['titre'] = htmlspecialchars(trim($data['titre']));
            $taches[$key]['description'] = htmlspecialchars(trim($data['description']));
            $taches[$key]['priorite'] = $data['priorite'];
            $taches[$key]['date_limite'] = $data['date_limite'];
            $taches[$key]['responsable'] = htmlspecialchars(trim($data['responsable']));
            
            return saveTaches($taches);
        }
    }
    
    return false;
}


function changerStatut($id) {
    $taches = getTaches();
    
    foreach ($taches as $key => $tache) {
        if ($tache['id'] == $id) {
            $currentStatus = $tache['statut'];
            
            
            if (isset(STATUS_TRANSITIONS[$currentStatus])) {
                $taches[$key]['statut'] = STATUS_TRANSITIONS[$currentStatus];
                return saveTaches($taches);
            }
            
            return false;
        }
    }
    
    return false;
}


function supprimerTache($id) {
    $taches = getTaches();
    $taches = array_filter($taches, function($tache) use ($id) {
        return $tache['id'] != $id;
    });
    
    return saveTaches(array_values($taches));
}


function filtrerTaches($filters = []) {
    $taches = getTaches();
    

    if (!empty($filters['search'])) {
        $search = strtolower($filters['search']);
        $taches = array_filter($taches, function($tache) use ($search) {
            return strpos(strtolower($tache['titre']), $search) !== false ||
                   strpos(strtolower($tache['description']), $search) !== false;
        });
    }
    

    if (!empty($filters['statut']) && $filters['statut'] !== 'tous') {
        $taches = array_filter($taches, function($tache) use ($filters) {
            return $tache['statut'] === $filters['statut'];
        });
    }
    
 
    if (!empty($filters['priorite']) && $filters['priorite'] !== 'toutes') {
        $taches = array_filter($taches, function($tache) use ($filters) {
            return $tache['priorite'] === $filters['priorite'];
        });
    }
    
    return array_values($taches);
}


function getStatistiques() {
    $taches = getTaches();
    $total = count($taches);
    $terminee = 0;
    $enRetard = 0;
    
    foreach ($taches as $tache) {
        if ($tache['statut'] === 'terminee') {
            $terminee++;
        }
        
        if (isTaskLate($tache)) {
            $enRetard++;
        }
    }
    
    return [
        'total' => $total,
        'terminee' => $terminee,
        'pourcentage' => $total > 0 ? round(($terminee / $total) * 100, 2) : 0,
        'en_retard' => $enRetard,
        'a_faire' => count(array_filter($taches, fn($t) => $t['statut'] === 'a_faire')),
        'en_cours' => count(array_filter($taches, fn($t) => $t['statut'] === 'en_cours'))
    ];
}


function getPriorityLabel($priorite) {
    return PRIORITIES[$priorite]['label'] ?? $priorite;
}


function getPriorityClass($priorite) {
    return PRIORITIES[$priorite]['class'] ?? 'badge-secondary';
}


function getStatusLabel($statut) {
    return STATUSES[$statut]['label'] ?? $statut;
}


function getStatusClass($statut) {
    return STATUSES[$statut]['class'] ?? 'badge-secondary';
}


function getStatusIcon($statut) {
    return STATUSES[$statut]['icon'] ?? '📝';
}


function getusers() {
    
    return [];
}
?>
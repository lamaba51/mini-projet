<?php

require_once __DIR__ . '/requette.php';

session_start();


function redirect($page, $message = '', $type = 'success') {
    if ($message) {
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $type;
    }
    header("Location: ../index.php?page=$page");
    exit();
}


$action = $_GET['action'] ?? '';

switch ($action) {
    
    case 'ajouter':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'titre' => $_POST['titre'] ?? '',
                'description' => $_POST['description'] ?? '',
                'priorite' => $_POST['priorite'] ?? 'moyenne',
                'date_limite' => $_POST['date_limite'] ?? '',
                'responsable' => $_POST['responsable'] ?? ''
            ];
            
            // Validation
            if (empty($data['titre']) || empty($data['date_limite']) || empty($data['responsable'])) {
                redirect('indextache', 'Veuillez remplir tous les champs obligatoires', 'danger');
            }
            
            if (ajouterTache($data)) {
                redirect('accuielle', 'Tâche ajoutée avec succès !', 'success');
            } else {
                redirect('indextache', 'Erreur lors de l\'ajout de la tâche', 'danger');
            }
        }
        break;
    
    case 'modifier':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            $data = [
                'titre' => $_POST['titre'] ?? '',
                'description' => $_POST['description'] ?? '',
                'priorite' => $_POST['priorite'] ?? 'moyenne',
                'date_limite' => $_POST['date_limite'] ?? '',
                'responsable' => $_POST['responsable'] ?? ''
            ];
            
            // Validation
            if (empty($data['titre']) || empty($data['date_limite']) || empty($data['responsable'])) {
                redirect('indextache&edit=' . $id, 'Veuillez remplir tous les champs obligatoires', 'danger');
            }
            
            if (modifierTache($id, $data)) {
                redirect('accuielle', 'Tâche modifiée avec succès !', 'success');
            } else {
                redirect('indextache&edit=' . $id, 'Impossible de modifier cette tâche (terminée ?)', 'danger');
            }
        }
        break;
    
    case 'changer_statut':
        $id = $_GET['id'] ?? '';
        if ($id && changerStatut($id)) {
            redirect('accuielle', 'Statut changé avec succès !', 'success');
        } else {
            redirect('accuielle', 'Erreur lors du changement de statut', 'danger');
        }
        break;
    
    case 'supprimer':
        $id = $_GET['id'] ?? '';
        if ($id && supprimerTache($id)) {
            redirect('accuielle', 'Tâche supprimée avec succès !', 'success');
        } else {
            redirect('accuielle', 'Erreur lors de la suppression', 'danger');
        }
        break;
    
    default:
        redirect('accuielle', 'Action non reconnue', 'warning');
        break;
}
?>
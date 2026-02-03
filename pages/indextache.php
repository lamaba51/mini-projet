<?php

$editMode = isset($_GET['edit']);
$tache = null;

if ($editMode) {
    $tache = getTacheById($_GET['edit']);
    if (!$tache) {
        $_SESSION['message'] = 'Tâche introuvable';
        $_SESSION['message_type'] = 'danger';
        header('Location: index.php?page=accuielle');
        exit();
    }
    
    
    if ($tache['statut'] === 'terminee') {
        $_SESSION['message'] = 'Impossible de modifier une tâche terminée';
        $_SESSION['message_type'] = 'warning';
        header('Location: index.php?page=accuielle');
        exit();
    }
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-<?php echo $editMode ? 'edit' : 'plus-circle'; ?>"></i> 
        <?php echo $editMode ? 'Modifier la tâche' : 'Nouvelle tâche'; ?>
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="index.php?page=accuielle" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <?php echo $editMode ? 'Formulaire de modification' : 'Formulaire d\'ajout'; ?>
                </h5>
            </div>
            <div class="card-body">
                <form action="traitement/action.php?action=<?php echo $editMode ? 'modifier' : 'ajouter'; ?>" 
                      method="POST">
                    
                    <?php if ($editMode): ?>
                        <input type="hidden" name="id" value="<?php echo $tache['id']; ?>">
                    <?php endif; ?>
                    
                    <!-- Titre -->
                    <div class="mb-3">
                        <label for="titre" class="form-label">
                            Titre de la tâche <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="titre" 
                               name="titre" 
                               value="<?php echo $editMode ? htmlspecialchars($tache['titre']) : ''; ?>" 
                               required 
                               placeholder="Ex: Développer le module de connexion">
                    </div>
                    
                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">
                            Description
                        </label>
                        <textarea class="form-control" 
                                  id="description" 
                                  name="description" 
                                  rows="4" 
                                  placeholder="Décrivez la tâche en détail..."><?php echo $editMode ? htmlspecialchars($tache['description']) : ''; ?></textarea>
                    </div>
                    
                    <!-- Responsable -->
                    <div class="mb-3">
                        <label for="responsable" class="form-label">
                            Responsable (Nom et Prénom) <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="responsable" 
                               name="responsable" 
                               value="<?php echo $editMode ? htmlspecialchars($tache['responsable']) : ''; ?>" 
                               required 
                               placeholder="Ex: Aicha Diagne">
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> Indiquez le nom complet du responsable
                        </small>
                    </div>
                    
                    <div class="row">
                        <!-- Priorité -->
                        <div class="col-md-6 mb-3">
                            <label for="priorite" class="form-label">
                                Priorité <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="priorite" name="priorite" required>
                                <option value="basse" <?php echo ($editMode && $tache['priorite'] == 'basse') ? 'selected' : ''; ?>>
                                    🟢 Basse
                                </option>
                                <option value="moyenne" <?php echo ($editMode && $tache['priorite'] == 'moyenne') ? 'selected' : (!$editMode ? 'selected' : ''); ?>>
                                    🟡 Moyenne
                                </option>
                                <option value="haute" <?php echo ($editMode && $tache['priorite'] == 'haute') ? 'selected' : ''; ?>>
                                    🔴 Haute
                                </option>
                            </select>
                        </div>
                        
                        <!-- Date limite -->
                        <div class="col-md-6 mb-3">
                            <label for="date_limite" class="form-label">
                                Date limite <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   class="form-control" 
                                   id="date_limite" 
                                   name="date_limite" 
                                   value="<?php echo $editMode ? $tache['date_limite'] : ''; ?>" 
                                   min="<?php echo date('Y-m-d'); ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <?php if ($editMode): ?>
                        <!-- Informations supplémentaires en mode édition -->
                        <div class="alert alert-info">
                            <strong>Statut actuel :</strong> 
                            <span class="badge bg-<?php echo getStatusClass($tache['statut']); ?>">
                                <?php echo getStatusIcon($tache['statut']); ?> 
                                <?php echo getStatusLabel($tache['statut']); ?>
                            </span>
                            <br>
                            <strong>Créée le :</strong> 
                            <?php echo date('d/m/Y à H:i', strtotime($tache['date_creation'])); ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Boutons -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php?page=accuielle" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                        <button type="reset" class="btn btn-warning">
                            <i class="fas fa-redo"></i> Réinitialiser
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> 
                            <?php echo $editMode ? 'Modifier' : 'Enregistrer'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
     
        <div class="card mt-3">
            <div class="card-body">
                <h6><i class="fas fa-lightbulb text-warning"></i> Instructions</h6>
                <ul class="mb-0">
                    <li>Les champs marqués d'un <span class="text-danger">*</span> sont obligatoires</li>
                    <li>Le statut initial d'une nouvelle tâche est "À faire"</li>
                    <li>La date de création est générée automatiquement</li>
                    <?php if ($editMode): ?>
                        <li class="text-warning">Seules les tâches "À faire" et "En cours" peuvent être modifiées</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
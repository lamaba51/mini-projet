<?php

$filters = [
    'search' => $_GET['search'] ?? '',
    'statut' => $_GET['statut'] ?? 'tous',
    'priorite' => $_GET['priorite'] ?? 'toutes'
];


$taches = filtrerTaches($filters);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-tasks"></i> Liste des Tâches</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="index.php?page=indextache" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvelle tâche
        </a>
    </div>
</div>


<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-3">
            <input type="hidden" name="page" value="accuielle">
            
            <div class="col-md-4">
                <label class="form-label">Rechercher</label>
                <input type="text" class="form-control" name="search" 
                       placeholder="Titre ou description..." 
                       value="<?php echo htmlspecialchars($filters['search']); ?>">
            </div>
            
            <div class="col-md-3">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-select">
                    <option value="tous" <?php echo $filters['statut'] == 'tous' ? 'selected' : ''; ?>>Tous</option>
                    <option value="a_faire" <?php echo $filters['statut'] == 'a_faire' ? 'selected' : ''; ?>>À faire</option>
                    <option value="en_cours" <?php echo $filters['statut'] == 'en_cours' ? 'selected' : ''; ?>>En cours</option>
                    <option value="terminee" <?php echo $filters['statut'] == 'terminee' ? 'selected' : ''; ?>>Terminée</option>
                </select>
            </div>
            
            <div class="col-md-3">
                <label class="form-label">Priorité</label>
                <select name="priorite" class="form-select">
                    <option value="toutes" <?php echo $filters['priorite'] == 'toutes' ? 'selected' : ''; ?>>Toutes</option>
                    <option value="basse" <?php echo $filters['priorite'] == 'basse' ? 'selected' : ''; ?>>Basse</option>
                    <option value="moyenne" <?php echo $filters['priorite'] == 'moyenne' ? 'selected' : ''; ?>>Moyenne</option>
                    <option value="haute" <?php echo $filters['priorite'] == 'haute' ? 'selected' : ''; ?>>Haute</option>
                </select>
            </div>
            
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Filtrer
                </button>
            </div>
        </form>
    </div>
</div>


<div class="mb-3">
    <p class="text-muted">
        <i class="fas fa-info-circle"></i> 
        <?php echo count($taches); ?> tâche(s) trouvée(s)
    </p>
</div>


<?php if (empty($taches)): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Aucune tâche trouvée. 
        <a href="index.php?page=indextache">Créez-en une maintenant !</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Titre</th>
                    <th>Responsable</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Date limite</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($taches as $tache): ?>
                    <?php $isLate = isTaskLate($tache); ?>
                    <tr class="<?php echo $isLate ? 'table-danger' : ''; ?>">
                        <td>
                            <strong><?php echo $tache['titre']; ?></strong>
                            <?php if ($isLate): ?>
                                <span class="badge bg-danger ms-2">
                                    <i class="fas fa-exclamation-triangle"></i> EN RETARD
                                </span>
                            <?php endif; ?>
                            <br>
                            <small class="text-muted"><?php echo $tache['description']; ?></small>
                        </td>
                        <td>
                            <i class="fas fa-user"></i> 
                            <?php echo $tache['responsable']; ?>
                        </td>
                        <td>
                            <span class="badge bg-<?php echo getPriorityClass($tache['priorite']); ?>">
                                <?php echo getPriorityLabel($tache['priorite']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?php echo getStatusClass($tache['statut']); ?>">
                                <?php echo getStatusIcon($tache['statut']); ?> 
                                <?php echo getStatusLabel($tache['statut']); ?>
                            </span>
                        </td>
                        <td>
                            <i class="fas fa-calendar"></i> 
                            <?php echo date('d/m/Y', strtotime($tache['date_limite'])); ?>
                            <br>
                            <small class="text-muted">
                                Créée le <?php echo date('d/m/Y', strtotime($tache['date_creation'])); ?>
                            </small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                               
                                <?php if ($tache['statut'] !== 'terminee'): ?>
                                    <a href="traitement/action.php?action=changer_statut&id=<?php echo $tache['id']; ?>" 
                                       class="btn btn-success" 
                                       title="Passer au statut suivant"
                                       onclick="return confirm('Changer le statut ?');">
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                <?php endif; ?>
                                
                              
                                <?php if ($tache['statut'] !== 'terminee'): ?>
                                    <a href="index.php?page=indextache&edit=<?php echo $tache['id']; ?>" 
                                       class="btn btn-warning" 
                                       title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <!-- Bouton supprimer -->
                                <a href="traitement/action.php?action=supprimer&id=<?php echo $tache['id']; ?>" 
                                   class="btn btn-danger" 
                                   title="Supprimer"
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
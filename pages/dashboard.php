<?php



$stats = getStatistiques();
$taches = getAllTaches();
?>



<h1 class="mt-4">Tableau de Bord</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Statistiques</li>
</ol>

<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <h2><?php echo $stats['total']; ?></h2>
                <div>Total Tâches</div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="index.php?page=accuielle">Voir détails</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <h2><?php echo $stats['terminee']; ?></h2>
                <div>Tâches Terminées</div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="index.php?page=accuielle&statut=terminee">Voir détails</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-info text-white mb-4">
            <div class="card-body">
                <h2><?php echo $stats['pourcentage']; ?>%</h2>
                <div>Pourcentage Terminées</div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="index.php?page=accuielle">Voir détails</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body">
                <h2><?php echo $stats['en_retard']; ?></h2>
                <div>Tâches en Retard</div>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="index.php?page=accuielle">Voir détails</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-pie me-1"></i>
                Répartition par Statut
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-clock fa-3x text-secondary mb-2"></i>
                            <h3><?php echo $stats['a_faire']; ?></h3>
                            <p class="text-muted">À faire</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-spinner fa-3x text-primary mb-2"></i>
                            <h3><?php echo $stats['en_cours']; ?></h3>
                            <p class="text-muted">En cours</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-check-circle fa-3x text-success mb-2"></i>
                            <h3><?php echo $stats['terminee']; ?></h3>
                            <p class="text-muted">Terminées</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-chart-bar me-1"></i>
                Progression
            </div>
            <div class="card-body">
                <h4>Progression globale : <?php echo $stats['pourcentage']; ?>%</h4>
                <div class="progress mb-4" style="height: 25px;">
                    <div class="progress-bar bg-success" role="progressbar" 
                         style="width: <?php echo $stats['pourcentage']; ?>%;" 
                         aria-valuenow="<?php echo $stats['pourcentage']; ?>" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                        <?php echo $stats['pourcentage']; ?>%
                    </div>
                </div>
                <?php if ($stats['en_retard'] > 0): ?>
                    <div class="alert alert-danger">
                        <strong><i class="fas fa-exclamation-triangle"></i> Attention !</strong><br>
                        <?php echo $stats['en_retard']; ?> tâche(s) en retard
                    </div>
                <?php elseif ($stats['total'] > 0 && $stats['pourcentage'] == 100): ?>
                    <div class="alert alert-success">
                        <strong><i class="fas fa-trophy"></i> Félicitations !</strong><br>
                        Toutes vos tâches sont terminées !
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
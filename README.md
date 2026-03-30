<?php $pageTitle = 'Predmeti – Evidencija'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header mb-4 d-flex flex-wrap gap-3 align-items-center justify-content-between">
    <div>
        <h1 class="page-title"><i class="bi bi-journal-bookmark-fill me-2"></i>Predmeti</h1>
        <p class="page-subtitle">Upravljanje predmetima</p>
    </div>
    <a href="index.php?page=courses&action=create" class="btn btn-primary-custom">
        <i class="bi bi-journal-plus me-1"></i> Dodaj predmet
    </a>
</div>

<?php if (isset($_GET['success'])): ?>
<div class="alert alert-success-custom alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    <?= match($_GET['success']) {
        'added'   => 'Predmet je uspješno dodan.',
        'updated' => 'Predmet je uspješno izmijenjen.',
        'deleted' => 'Predmet je uspješno obrisan.',
        default   => 'Akcija izvršena.'
    } ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card-custom">
    <div class="card-custom-header">
        <h5 class="mb-0">Lista predmeta <span class="badge bg-primary ms-2"><?= count($courses) ?></span></h5>
    </div>
    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Naziv predmeta</th>
                    <th>Opis</th>
                    <th class="text-center">Br. učenika</th>
                    <th class="text-center">Akcije</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($courses)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                        Nema predmeta. <a href="index.php?page=courses&action=create">Dodaj prvi predmet.</a>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($courses as $i => $c): ?>
                <tr>
                    <td class="text-muted small"><?= $i + 1 ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($c['naziv']) ?></td>
                    <td class="text-muted"><?= htmlspecialchars($c['opis'] ?? '—') ?></td>
                    <td class="text-center">
                        <span class="badge bg-primary rounded-pill"><?= $c['broj_ucenika'] ?></span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <a href="index.php?page=courses&action=edit&id=<?= $c['id'] ?>"
                               class="btn btn-sm btn-outline-warning" title="Uredi">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="btn btn-sm btn-outline-danger btn-delete" title="Obriši"
                                    data-url="index.php?page=courses&action=delete&id=<?= $c['id'] ?>"
                                    data-name="<?= htmlspecialchars($c['naziv']) ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

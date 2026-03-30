<?php $pageTitle = 'Uredi predmet – Evidencija'; ?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header mb-4">
    <h1 class="page-title"><i class="bi bi-pencil-fill me-2"></i>Uredi predmet</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php?page=courses">Predmeti</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($course['naziv']) ?></li>
        </ol>
    </nav>
</div>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger-custom mb-4">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <ul class="mb-0">
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="card-custom" style="max-width: 600px;">
    <div class="card-custom-header">
        <h5 class="mb-0">Izmjena predmeta</h5>
    </div>
    <div class="p-4">
        <form method="POST" action="index.php?page=courses&action=edit&id=<?= $course['id'] ?>" id="courseForm" novalidate>
            <?php $d = $_POST ?: $course; ?>
            <div class="mb-3">
                <label class="form-label">Naziv predmeta <span class="text-danger">*</span></label>
                <input type="text" name="naziv" class="form-control form-control-custom"
                       value="<?= htmlspecialchars($d['naziv']) ?>" required minlength="2">
                <div class="invalid-feedback">Naziv predmeta je obavezan.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Opis</label>
                <textarea name="opis" class="form-control form-control-custom" rows="3"><?= htmlspecialchars($d['opis'] ?? '') ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="bi bi-floppy-fill me-1"></i> Sačuvaj izmjene
                </button>
                <a href="index.php?page=courses" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Nazad
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

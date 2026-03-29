<?php include __DIR__ . '/../partials/header.php'; ?>

<h2 class="mb-3"><?php echo $formTitle; ?></h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="<?php echo $formAction; ?>" onsubmit="return validateStudentForm()" class="card card-body bg-white">
    <div class="mb-3">
        <label class="form-label">Ime i prezime</label>
        <input type="text" name="name" id="name" class="form-control" value="<?php echo htmlspecialchars(isset($student['name']) ? $student['name'] : ''); ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="text" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars(isset($student['email']) ? $student['email'] : ''); ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Predmet</label>
        <select name="predmet_id" id="predmet_id" class="form-select">
            <option value="">Odaberi predmet</option>
            <?php foreach ($predmeti as $predmet): ?>
                <option value="<?php echo $predmet['id']; ?>" <?php echo (isset($student['predmet_id']) && $student['predmet_id'] == $predmet['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($predmet['naziv']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-success"><?php echo $submitText; ?></button>
        <a href="index.php?controller=student&action=index" class="btn btn-secondary">Nazad</a>
    </div>
</form>

<?php include __DIR__ . '/../partials/footer.php'; ?>

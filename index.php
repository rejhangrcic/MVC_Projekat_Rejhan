<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Učenici</h2>
    <a href="index.php?controller=student&action=create" class="btn btn-primary">Dodaj učenika</a>
</div>

<div class="mb-3">
    <input type="text" id="studentSearch" class="form-control" placeholder="Pretraži učenike..." onkeyup="filterTable('studentSearch', 'studentsTable')">
</div>

<table class="table table-bordered table-striped bg-white" id="studentsTable">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Ime i prezime</th>
            <th>Email</th>
            <th>Predmet</th>
            <th>Akcije</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($students)): ?>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?php echo htmlspecialchars($student['id']); ?></td>
                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                    <td><?php echo htmlspecialchars($student['predmet_naziv']); ?></td>
                    <td>
                        <a href="index.php?controller=student&action=edit&id=<?php echo $student['id']; ?>" class="btn btn-warning btn-sm">Uredi</a>
                        <a href="index.php?controller=student&action=delete&id=<?php echo $student['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirmDelete()">Obriši</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">Nema unesenih učenika.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../partials/footer.php'; ?>

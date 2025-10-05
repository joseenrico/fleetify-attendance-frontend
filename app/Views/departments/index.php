<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h1>Departments</h1>
    
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <a href="/departments/create" class="btn btn-primary mb-3">+ Add Department</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Max Clock In</th>
                <th>Max Clock Out</th>
                <th style="width: 200px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($departments)): ?>
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data department</td>
                </tr>
            <?php else: ?>
                <?php foreach ($departments as $d): ?>
                    <tr>
                        <td><?= esc($d['department_name'] ?? '') ?></td>
                        <td><?= esc($d['max_clock_in_time'] ?? '') ?></td>
                        <td><?= esc($d['max_clock_out_time'] ?? '') ?></td>
                        <td>
                            <a href="/departments/edit/<?= $d['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <button type="button" class="btn btn-sm btn-danger" 
                                    onclick="confirmDelete(<?= $d['id'] ?>, '<?= esc($d['department_name']) ?>')">
                                Delete
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function confirmDelete(id, name) {
    if (confirm('Apakah Anda yakin ingin menghapus department "' + name + '"?')) {
        window.location.href = '/departments/delete/' + id;
    }
}
</script>

<?= $this->endSection() ?>
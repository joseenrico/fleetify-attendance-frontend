<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h1>Employees</h1>
<a href="/employees/create" class="btn btn-primary mb-3">+ Add Employee</a>

<table class="table table-striped">
<thead><tr><th>ID</th><th>Name</th><th>Department</th><th>Address</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach ($employees as $emp): ?>
<tr>
  <td><?= esc($emp['employee_id']) ?></td>
  <td><?= esc($emp['name']) ?></td>
  <td><?= esc($emp['department_name'] ?? '-') ?></td>
  <td><?= esc($emp['address']) ?></td>
  <td>
    <a href="/employees/edit/<?= $emp['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
    <a href="/employees/delete/<?= $emp['id'] ?>" onclick="return confirm('Delete?')" class="btn btn-sm btn-danger">Delete</a>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<?= $this->endSection() ?>

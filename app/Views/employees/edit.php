<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h1>Edit Employee</h1>
<form method="post" class="card p-3">
  <div class="mb-3">
    <label>Employee ID</label>
    <input name="employee_id" value="<?= esc($employee['employee_id']) ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Name</label>
    <input name="name" value="<?= esc($employee['name']) ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Department</label>
    <select name="department_id" class="form-select">
      <?php foreach ($departments as $d): ?>
      <option value="<?= $d['id'] ?>" <?= $employee['department_id']==$d['id']?'selected':'' ?>>
        <?= esc($d['department_name']) ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label>Address</label>
    <textarea name="address" class="form-control"><?= esc($employee['address']) ?></textarea>
  </div>
  <button class="btn btn-success">Update</button>
  <a href="/employees" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>

<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h1>Create Employee</h1>
<form method="post" class="card p-3">
  <div class="mb-3">
    <label>Employee ID</label>
    <input name="employee_id" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Name</label>
    <input name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Department</label>
    <select name="department_id" class="form-select">
      <option value="">-- Choose --</option>
      <?php foreach ($departments as $d): ?>
      <option value="<?= $d['id'] ?>"><?= esc($d['department_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label>Address</label>
    <textarea name="address" class="form-control"></textarea>
  </div>
  <button type="submit" class="btn btn-success">Save</button>
  <a href="/employees" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>

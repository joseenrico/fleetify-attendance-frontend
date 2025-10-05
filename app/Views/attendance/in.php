<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h1>Clock In</h1>
<form method="post" action="/api/attendance/in" class="card p-3">
  <div class="mb-3">
    <label>Employee</label>
    <select name="employee_id" class="form-select" required>
      <option value="">-- Select Employee --</option>
      <?php foreach ($employees as $emp): ?>
      <option value="<?= $emp['employee_id'] ?>"><?= esc($emp['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button class="btn btn-success">Clock In</button>
</form>

<?= $this->endSection() ?>

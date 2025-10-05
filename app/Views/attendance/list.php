<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h1>Attendance List</h1>
<form method="get" class="row g-3 mb-3">
  <div class="col-auto">
    <label>Date:</label>
    <input name="date" type="date" value="<?= esc($_GET['date'] ?? '') ?>" class="form-control">
  </div>
  <div class="col-auto">
    <label>Department:</label>
    <select name="department_id" class="form-select">
      <option value="">All</option>
      <?php foreach ($departments as $dept): ?>
      <option value="<?= $dept['id'] ?>" <?= ($_GET['department_id'] ?? '') == $dept['id'] ? 'selected' : '' ?>>
        <?= esc($dept['department_name']) ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-auto align-self-end">
    <button class="btn btn-primary">Filter</button>
  </div>
</form>

<table class="table table-striped">
  <thead>
    <tr><th>Employee</th><th>Clock In</th><th>In Status</th><th>Clock Out</th><th>Out Status</th></tr>
  </thead>
  <tbody>
    <?php foreach ($attendances as $att): ?>
    <tr>
      <td><?= esc($att['employee_name'] ?? $att['employee_id']) ?></td>
      <td><?= esc($att['clock_in'] ?? 'N/A') ?></td>
      <td><?= esc($att['in_status'] ?? '-') ?></td>
      <td><?= esc($att['clock_out'] ?? 'N/A') ?></td>
      <td><?= esc($att['out_status'] ?? '-') ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?= $this->endSection() ?>

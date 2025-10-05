<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h1>Clock Out</h1>
<form method="post" action="/api/attendance/out" class="card p-3">
  <div class="mb-3">
    <label>Attendance ID</label>
    <input name="attendance_code" class="form-control" required>
  </div>
  <button class="btn btn-danger">Clock Out</button>
</form>

<?= $this->endSection() ?>

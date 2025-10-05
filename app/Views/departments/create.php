<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
  <h1>Create Department</h1>
  
  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
      <?= session()->getFlashdata('error') ?>
    </div>
  <?php endif; ?>
  
  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
      <?= session()->getFlashdata('success') ?>
    </div>
  <?php endif; ?>

  <form method="post" action="/departments/create" class="card p-3">
    
    <div class="mb-3">
      <label class="form-label">Department Name</label>
      <input name="department_name" class="form-control" required>
    </div>
    
    <div class="mb-3">
      <label class="form-label">Max Clock In</label>
      <input type="time" name="max_clock_in_time" class="form-control" required>
    </div>
    
    <div class="mb-3">
      <label class="form-label">Max Clock Out</label>
      <input type="time" name="max_clock_out_time" class="form-control" required>
    </div>
    
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-success">Save</button>
      <a href="/departments" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Class Master</h4>
  <a href="<?= site_url('class/add') ?>" class="btn btn-success btn-sm">+ Add Class</a>
</div>

<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Class Name</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($classes)): ?>
      <?php foreach ($classes as $c): ?>
        <tr>
          <td><?= $c['class_id'] ?></td>
          <td><?= $c['class_name'] ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="2" class="text-center">No classes found.</td></tr>
    <?php endif; ?>
  </tbody>
</table>

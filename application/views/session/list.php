<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Academic Sessions</h4>
  <a href="<?= site_url('session/add') ?>" class="btn btn-success btn-sm">+ Add Session</a>
</div>

<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<table class="table table-bordered">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Start Year</th>
      <th>End Year</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($sessions)): ?>
      <?php foreach ($sessions as $s): ?>
        <tr>
          <td><?= $s['session_id'] ?></td>
          <td><?= $s['start_year'] ?></td>
          <td><?= $s['end_year'] ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="3" class="text-center">No sessions found.</td></tr>
    <?php endif; ?>
  </tbody>
</table>

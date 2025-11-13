<h4 class="mb-3">Students</h4>

<?php
$q = $this->input->get('q') ? '&q=' . urlencode($this->input->get('q')) : '';
?>
<div class="d-flex justify-content-between mb-3">
  <a href="<?= site_url('students/add') ?>" class="btn btn-success">+ Add Student</a>

  <div>
    <a href="<?= site_url('students?view=table' . $q) ?>" class="btn btn-outline-primary btn-sm <?= $view_type != 'card' ? 'active' : '' ?>">Table View</a>
    <a href="<?= site_url('students?view=card' . $q) ?>" class="btn btn-outline-secondary btn-sm <?= $view_type == 'card' ? 'active' : '' ?>">Card View</a>
  </div>
</div>



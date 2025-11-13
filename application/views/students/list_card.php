<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <?= form_open('', ['method'=>'get', 'class'=>'d-flex']) ?>
      <input type="text" name="q" value="<?= html_escape($search) ?>" placeholder="Search by name or roll" class="form-control form-control-sm me-2">
      <button class="btn btn-sm btn-outline-primary" type="submit">Search</button>
    <?= form_close() ?>
  </div>

  <div>
    <?= $pagination ?>
  </div>
</div>

<div class="row">
  <?php if (!empty($students)): foreach($students as $s): ?>
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm">
        <?php if($s['image']): ?>
          <img src="<?= base_url('uploads/students/'.$s['image']) ?>" class="card-img-top" style="height:220px; object-fit:cover;">
        <?php else: ?>
          <img src="https://via.placeholder.com/300x220?text=No+Image" class="card-img-top">
        <?php endif; ?>

        <div class="card-body">
          <h5 class="card-title"><?= html_escape($s['student_name']) ?></h5>
          <p class="card-text small mb-2">
            <strong>Roll:</strong> <?= html_escape($s['roll_no']) ?><br>
            <strong>Class:</strong> <?= html_escape($s['class_name']) ?><br>
            <strong>Session:</strong> <?= html_escape($s['start_year'].'-'.$s['end_year']) ?>
          </p>

          <div class="d-flex gap-2">
            <a href="<?= site_url('students/profile/'.$s['student_id']) ?>" class="btn btn-sm btn-info">Profile</a>
            <a href="<?= site_url('students/edit/'.$s['student_id']) ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="<?= site_url('students/delete/'.$s['student_id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this student?')">Delete</a>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; else: ?>
    <div class="col-12 text-center">No students found.</div>
  <?php endif; ?>
</div>

<div class="d-flex justify-content-center">
  <?= $pagination ?>
</div>

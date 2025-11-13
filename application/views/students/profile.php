<div class="row">
  <div class="col-md-4">
    <div class="card">
      <?php if($student['image']): ?>
        <img src="<?= base_url('uploads/students/'.$student['image']) ?>" class="card-img-top" style="height:360px; object-fit:cover;">
      <?php else: ?>
        <img src="https://via.placeholder.com/400x360?text=No+Image" class="card-img-top">
      <?php endif; ?>
      <div class="card-body">
        <h4 class="card-title"><?= html_escape($student['student_name']) ?></h4>
        <p class="mb-1"><strong>Roll:</strong> <?= html_escape($student['roll_no']) ?></p>
        <p class="mb-1"><strong>Class:</strong> <?= html_escape($student['class_name']) ?></p>
        <p class="mb-1"><strong>Session:</strong> <?= html_escape($student['start_year'].'-'.$student['end_year']) ?></p>
        <p class="mb-1"><strong>DOB:</strong> <?= html_escape($student['dob']) ?></p>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <h4>Details</h4>
    <table class="table table-borderless">
      <tr><th>Contact</th><td><?= html_escape($student['contact_number']) ?></td></tr>
      <tr><th>Guardian</th><td><?= html_escape($student['guardian_name'] . ' / ' . $student['guardian_number']) ?></td></tr>
      <tr><th>Address</th><td><?= nl2br(html_escape($student['address'])) ?></td></tr>
      <tr><th>More</th><td><?= nl2br(html_escape($student['details'])) ?></td></tr>
    </table>

    <a href="<?= site_url('students/edit/'.$student['student_id']) ?>" class="btn btn-primary">Edit</a>
    <a href="<?= site_url('students') ?>" class="btn btn-secondary ms-2">Back to list</a>
  </div>
</div>

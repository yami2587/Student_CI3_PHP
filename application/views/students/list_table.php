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

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>Image</th>
      <th>Roll No</th>
      <th>Name</th>
      <th>Class</th>
      <th>Session</th>
      <th>Contact</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($students)): ?>
      <?php foreach($students as $s): ?>
      <tr>
        <td>
          <?php if($s['image']): ?>
             <img src="<?= base_url('uploads/students/'.$s['image']) ?>" width="60" height="60" class="rounded">
          <?php else: ?>
             <span class="text-muted">No Image</span>
          <?php endif; ?>
        </td>
        <td><?= html_escape($s['roll_no']) ?></td>
        <td><?= html_escape($s['student_name']) ?></td>
        <td><?= html_escape($s['class_name']) ?></td>
        <td><?= html_escape($s['start_year'].'-'.$s['end_year']) ?></td>
        <td><?= html_escape($s['contact_number']) ?></td>
        <td>
          <a href="<?= site_url('students/profile/'.$s['student_id']) ?>" class="btn btn-sm btn-info">Profile</a>
          <a href="<?= site_url('students/edit/'.$s['student_id']) ?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="<?= site_url('students/delete/'.$s['student_id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this student?')">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="7" class="text-center">No students found.</td></tr>
    <?php endif; ?>
  </tbody>
</table>

<div class="d-flex justify-content-center">
  <?= $pagination ?>
</div>

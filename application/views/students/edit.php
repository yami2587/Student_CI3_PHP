<h4>Edit Student</h4>

<?= form_open_multipart('students/update/'.$student['student_id']) ?>

<div class="row">
  <div class="col-md-6">
    <div class="mb-3">
      <label>Roll No</label>
      <input type="text" name="roll_no" class="form-control" value="<?= set_value('roll_no', $student['roll_no']) ?>" required>
    </div>

    <div class="mb-3">
      <label>Student Name</label>
      <input type="text" name="student_name" class="form-control" value="<?= set_value('student_name', $student['student_name']) ?>" required>
    </div>

    <div class="mb-3">
      <label>Class</label>
      <select name="class_id" class="form-control" required>
        <option value="">Select Class</option>
        <?php foreach($classes as $c): ?>
          <option value="<?= $c['class_id'] ?>" <?= $c['class_id'] == $student['class_id'] ? 'selected' : '' ?>><?= $c['class_name'] ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Session</label>
      <select name="session_id" class="form-control" required>
        <option value="">Select Session</option>
        <?php foreach($sessions as $s): ?>
          <option value="<?= $s['session_id'] ?>" <?= $s['session_id'] == $student['session_id'] ? 'selected' : '' ?>><?= $s['start_year'].'-'.$s['end_year'] ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Date of Birth</label>
      <input type="date" name="dob" class="form-control" value="<?= set_value('dob', $student['dob']) ?>">
    </div>
  </div>

  <div class="col-md-6">
    <div class="mb-3">
      <label>Contact Number</label>
      <input type="text" name="contact_number" class="form-control" value="<?= set_value('contact_number', $student['contact_number']) ?>">
    </div>

    <div class="mb-3">
      <label>Guardian Name</label>
      <input type="text" name="guardian_name" class="form-control" value="<?= set_value('guardian_name', $student['guardian_name']) ?>">
    </div>

    <div class="mb-3">
      <label>Guardian Number</label>
      <input type="text" name="guardian_number" class="form-control" value="<?= set_value('guardian_number', $student['guardian_number']) ?>">
    </div>

    <div class="mb-3">
      <label>Address</label>
      <textarea name="address" class="form-control"><?= set_value('address', $student['address']) ?></textarea>
    </div>

    <div class="mb-3">
      <label>Details</label>
      <textarea name="details" class="form-control"><?= set_value('details', $student['details']) ?></textarea>
    </div>

    <div class="mb-3">
      <label>Student Image</label>
      <?php if ($student['image']): ?>
        <div class="mb-2">
          <img src="<?= base_url('uploads/students/'.$student['image']) ?>" width="120" class="rounded">
        </div>
      <?php endif; ?>
      <input type="file" name="image" class="form-control">
      <small class="text-muted">Upload to replace existing image</small>
    </div>
  </div>
</div>

<button class="btn btn-primary">Update Student</button>
<a href="<?= site_url('students') ?>" class="btn btn-secondary ms-2">Back</a>

<?= form_close() ?>

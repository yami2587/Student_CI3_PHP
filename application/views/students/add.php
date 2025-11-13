<h4>Add Student</h4>

<?= form_open_multipart('students/create') ?>

<div class="row">
  <div class="col-md-6">
    <div class="mb-3">
      <label>Roll No</label>
      <input type="text" name="roll_no" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Student Name</label>
      <input type="text" name="student_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Class</label>
      <select name="class_id" class="form-control" required>
        <option value="">Select Class</option>
        <?php foreach($classes as $c): ?>
          <option value="<?= $c['class_id'] ?>"><?= $c['class_name'] ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Session</label>
      <select name="session_id" class="form-control" required>
        <option value="">Select Session</option>
        <?php foreach($sessions as $s): ?>
          <option value="<?= $s['session_id'] ?>"><?= $s['start_year'].'-'.$s['end_year'] ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Date of Birth</label>
      <input type="date" name="dob" class="form-control">
    </div>
  </div>

  <div class="col-md-6">
    <div class="mb-3">
      <label>Contact Number</label>
      <input type="text" name="contact_number" class="form-control">
    </div>

    <div class="mb-3">
      <label>Guardian Name</label>
      <input type="text" name="guardian_name" class="form-control">
    </div>

    <div class="mb-3">
      <label>Guardian Number</label>
      <input type="text" name="guardian_number" class="form-control">
    </div>

    <div class="mb-3">
      <label>Address</label>
      <textarea name="address" class="form-control"></textarea>
    </div>

    <div class="mb-3">
      <label>Details</label>
      <textarea name="details" class="form-control"></textarea>
    </div>

    <div class="mb-3">
      <label>Student Image</label>
      <input type="file" name="image" class="form-control">
    </div>
  </div>
</div>

<button class="btn btn-success">Add Student</button>
<a href="<?= site_url('students') ?>" class="btn btn-secondary ms-2">Back</a>

<?= form_close() ?>

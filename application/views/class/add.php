<h4>Add New Class</h4>

<?= form_open('class/create') ?>

  <div class="mb-3">
    <label class="form-label">Class Name</label>
    <?= form_input('class_name', set_value('class_name'), ['class'=>'form-control', 'required'=>'required']) ?>
    <?= form_error('class_name', '<small class="text-danger">', '</small>') ?>
  </div>

  <button class="btn btn-success">Add Class</button>
  <a href="<?= site_url('class') ?>" class="btn btn-secondary ms-2">Back</a>

<?= form_close() ?>

<div class="row">
  <div class="col-md-6">
    <h4>Add New Session</h4>

    <?= form_open('session/create') ?>

      <div class="mb-3">
        <label class="form-label">Start Year</label>
        <?= form_input('start_year', set_value('start_year'), ['class'=>'form-control', 'type'=>'number', 'placeholder'=>'e.g. 2024', 'required'=>'required']) ?>
        <?= form_error('start_year', '<small class="text-danger">', '</small>') ?>
      </div>

      <div class="mb-3">
        <label class="form-label">End Year</label>
        <?= form_input('end_year', set_value('end_year'), ['class'=>'form-control', 'type'=>'number', 'placeholder'=>'e.g. 2025', 'required'=>'required']) ?>
        <?= form_error('end_year', '<small class="text-danger">', '</small>') ?>
      </div>

      <button class="btn btn-success">Create Session</button>
      <a href="<?= site_url('session') ?>" class="btn btn-secondary ms-2">Back</a>

    <?= form_close() ?>
  </div>
</div>

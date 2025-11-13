<?php $this->load->view('layouts/header'); ?>

<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="card-title mb-3 text-center">Admin Login</h4>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?= form_open('', ['method' => 'post']) ?>

          <div class="mb-3">
            <label class="form-label">Username</label>
            <?= form_input('username', set_value('username'), ['class'=>'form-control', 'required'=>'required']) ?>
            <?= form_error('username', '<small class="text-danger">', '</small>') ?>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <?= form_password('password', '', ['class'=>'form-control', 'required'=>'required']) ?>
            <?= form_error('password', '<small class="text-danger">', '</small>') ?>
          </div>

          <div class="mb-3 form-check">
            <?= form_checkbox('remember', '1', FALSE, ['class'=>'form-check-input', 'id'=>'remember']) ?>
            <label class="form-check-label" for="remember">Remember me</label>
          </div>

          <button class="btn btn-primary w-100">Login</button>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('layouts/footer'); ?>

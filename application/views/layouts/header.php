<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>CL3 School - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="<?= site_url('dashboard') ?>">CL3 School</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <?php if ($this->session->userdata('admin_id')): ?>
            <li class="nav-item"><a class="nav-link" href="<?= site_url('students') ?>">Students</a></li>

            <li class="nav-item"><a class="nav-link" href="<?= site_url('class') ?>">Classes</a></li>

            <li class="nav-item"><a class="nav-link" href="<?= site_url('session') ?>">Sessions</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= site_url('logout') ?>">Logout</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
  <div class="container mt-4">
    <?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

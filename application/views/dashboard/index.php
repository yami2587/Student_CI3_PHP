<div class="row">
  <div class="col-12">
    <h3>Welcome, <?= html_escape($username) ?>!</h3>
    <p class="text-muted">This is your admin dashboard.</p>
  </div>
  <div class="col-md-4 mt-3">
    <div class="card">
      <div class="card-body">
        <h5>Sessions</h5>
        <p class="small text-muted">Manage academic years</p>
        <a href="<?= site_url('session') ?>" class="btn btn-sm btn-primary">View Sessions</a>
      </div>
    <div class="card">
      <div class="card-body">
        <h5>Class</h5>
        <p class="small text-muted">Manage academic years</p>
        <a href="<?= site_url('class') ?>" class="btn btn-sm btn-primary">View CLass</a>
      </div>
    </div>
  </div>
</div>
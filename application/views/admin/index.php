<section class="py-5">
  <div class="container">

    <!-- Header -->
    <header class="d-flex flex-wrap align-items-center gap-3 mb-5">
      <div>
        <h1 style="font-family:var(--font-display);font-size:var(--text-2xl);font-weight:300;" class="text-body m-0">Admin Dashboard</h1>
        <p class="text-body-secondary mb-0" style="font-size:var(--text-sm);">Management panel</p>
      </div>
      <div class="ms-auto d-flex gap-2">
        <a href="<?= base_url('admin/add_song') ?>" class="btn btn-primary">Add Song</a>
        <a href="<?= base_url('admin/songs') ?>" class="btn btn-outline-light">Manage Songs</a>
        <a href="<?= base_url('user') ?>" class="btn btn-outline-light">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:-2px;margin-right:4px;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Profile
        </a>
      </div>
    </header>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="card bg-body-tertiary border-secondary h-100">
          <div class="card-body d-flex flex-column gap-1">
            <span class="text-body-secondary text-uppercase small" style="letter-spacing:0.05em;">Total Users</span>
            <span style="font-family:var(--font-display);font-size:var(--text-3xl);font-weight:300;" class="text-primary"><?= (int) $total_users ?></span>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card bg-body-tertiary border-secondary h-100">
          <div class="card-body d-flex flex-column gap-1">
            <span class="text-body-secondary text-uppercase small" style="letter-spacing:0.05em;">Active Now</span>
            <span style="font-family:var(--font-display);font-size:var(--text-3xl);font-weight:300;" class="text-success"><?= (int) $active_users ?></span>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card bg-body-tertiary border-secondary h-100">
          <div class="card-body d-flex flex-column gap-1">
            <span class="text-body-secondary text-uppercase small" style="letter-spacing:0.05em;">Total Songs</span>
            <span style="font-family:var(--font-display);font-size:var(--text-3xl);font-weight:300;" class="text-body"><?= (int) $total_songs ?></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Users Table -->
    <div class="card bg-body-tertiary border-secondary">
      <div class="card-header bg-body-tertiary border-secondary">
        <h2 style="font-family:var(--font-display);font-size:var(--text-lg);font-weight:300;" class="text-body m-0">Registered Users</h2>
      </div>
      <div class="table-responsive">
        <table class="table table-dark table-striped table-hover align-middle mb-0">
          <thead>
            <tr>
              <th class="text-body-secondary fw-medium small">ID</th>
              <th class="text-body-secondary fw-medium small">Username</th>
              <th class="text-body-secondary fw-medium small">Email</th>
              <th class="text-body-secondary fw-medium small">Role</th>
              <th class="text-body-secondary fw-medium small">Status</th>
              <th class="text-body-secondary fw-medium small">Online</th>
              <th class="text-body-secondary fw-medium small">Joined</th>
              <th class="text-body-secondary fw-medium small">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
              <td class="text-body"><?= $u->id ?></td>
              <td class="text-body fw-medium"><?= html_escape($u->username) ?><?= $u->display_name && $u->display_name !== $u->username ? ' ('.html_escape($u->display_name).')' : '' ?></td>
              <td class="text-body-secondary"><?= html_escape($u->email) ?></td>
              <td>
                <span class="badge <?= $u->role === 'admin' ? 'bg-primary' : 'bg-secondary' ?>"><?= html_escape($u->role) ?></span>
              </td>
              <td>
                <span class="d-inline-block rounded-circle me-1" style="width:8px;height:8px;background:<?= $u->is_active ? '#4ade80' : 'var(--color-neutral)' ?>;"></span>
                <span class="text-body-secondary small"><?= $u->is_active ? 'Active' : 'Disabled' ?></span>
              </td>
              <td>
                <?php if (in_array($u->id, $active_ids)): ?>
                <span class="text-success fw-semibold">● Online</span>
                <?php else: ?>
                <span class="text-body-secondary">&mdash;</span>
                <?php endif; ?>
              </td>
              <td class="text-body-secondary small"><?= date('M j, Y', strtotime($u->created_at)) ?></td>
              <td>
                <a href="<?= base_url('admin/toggle_user/'.$u->id) ?>" class="btn btn-sm btn-outline-secondary"><?= $u->is_active ? 'Disable' : 'Enable' ?></a>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($users)): ?>
            <tr><td colspan="8" class="text-center text-body-secondary py-5">No users registered yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</section>

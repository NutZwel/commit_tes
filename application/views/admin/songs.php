<section class="py-4">
  <div class="container">

    <header class="d-flex align-items-baseline gap-3 mb-4">
      <h1 class="fw-light mb-0 text-light">Manage Songs</h1>
      <a href="<?= base_url('admin/add_song') ?>" class="btn btn-primary ms-auto">Add New</a>
      <a href="<?= base_url('admin') ?>" class="btn btn-outline-light">Back</a>
    </header>

    <div class="card bg-dark border-secondary">
      <div class="table-responsive">
        <table class="table table-dark table-striped table-hover align-middle mb-0 border-secondary">
          <thead>
            <tr class="border-secondary">
              <th class="text-secondary fw-medium">ID</th>
              <th class="text-secondary fw-medium">Title</th>
              <th class="text-secondary fw-medium">Artist</th>
              <th class="text-secondary fw-medium">Genre</th>
              <th class="text-secondary fw-medium">Duration</th>
              <th class="text-secondary fw-medium">Active</th>
              <th class="text-secondary fw-medium">Created</th>
              <th class="text-secondary fw-medium">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($songs as $s): ?>
            <tr class="border-secondary">
              <td class="text-light"><?= $s->id ?></td>
              <td class="fw-medium text-light"><?= html_escape($s->title) ?></td>
              <td class="text-secondary"><?= html_escape($s->artist) ?></td>
              <td class="text-secondary"><?= html_escape($s->genre_name ?: '—') ?></td>
              <td class="text-secondary"><?= $s->duration_seconds ? gmdate('i:s', $s->duration_seconds) : '—' ?></td>
              <td>
                <span class="d-inline-block rounded-circle <?= $s->is_active ? 'bg-success' : 'bg-secondary' ?>" style="width:8px;height:8px;"></span>
              </td>
              <td class="text-secondary small"><?= date('M j, Y', strtotime($s->created_at)) ?></td>
              <td>
                <div class="d-flex gap-1">
                  <a href="<?= base_url('admin/edit_song/'.$s->id) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                  <a href="<?= base_url('admin/delete_song/'.$s->id) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this song?')">Delete</a>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($songs)): ?>
            <tr><td colspan="8" class="text-center text-secondary py-5">No songs found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</section>

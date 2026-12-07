<?php
$pageTitle = 'Staff & Users — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex';
$users = $viewData['users'] ?? [];
$roleFilter = $viewData['role_filter'] ?? '';
?>
<!-- RCS:OWNER_SIDEBAR -->
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-8 py-4 flex flex-wrap items-center justify-between gap-4" style="height: var(--rcs-header-height);">
    <div>
      <h1 class="font-headline text-headline-lg text-on-surface">Staff &amp; Users</h1>
      <p class="font-body text-body-md text-on-surface-muted mt-0.5">Create staff and customer accounts, or manage existing access</p>
    </div>
  </header>
  <main class="p-8 flex flex-col gap-6 max-w-6xl w-full">
    <!-- RCS:NOTICE -->
    <section class="bg-surface border border-border rounded-xl p-6 rcs-glass">
      <div class="mb-5">
        <h2 class="font-headline text-title-lg text-on-surface">Create an account</h2>
        <p class="mt-1 text-body-md text-on-surface-muted">Set the role and sign-in details. Owners cannot create additional Owner accounts here.</p>
      </div>
      <form method="post" action="/owner/users/create" class="grid grid-cols-1 md:grid-cols-2 gap-4" data-backend-form>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Account type *</span>
          <select name="role" required class="min-h-[44px] px-3 rounded-xl border border-border bg-surface">
            <option value="staff">Staff</option>
            <option value="customer">Customer</option>
          </select>
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Full name *</span>
          <input name="full_name" required maxlength="120" autocomplete="name" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Username *</span>
          <input name="username" required minlength="3" maxlength="50" pattern="[a-zA-Z0-9._-]+" autocomplete="username" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
          <span class="text-label-sm text-on-surface-muted">3–50 letters, numbers, dots, underscores, or hyphens.</span>
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Email *</span>
          <input type="email" name="email" required maxlength="254" autocomplete="email" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Temporary password *</span>
          <input type="password" name="password" required minlength="8" maxlength="72" autocomplete="new-password" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Confirm password *</span>
          <input type="password" name="password_confirmation" required minlength="8" maxlength="72" autocomplete="new-password" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-3">
          <p class="text-label-sm text-on-surface-muted">Share the credentials securely with the new account holder.</p>
          <button type="submit" class="inline-flex items-center gap-2 min-h-[44px] px-5 rounded-xl bg-primary text-on-primary font-label">
            <span class="material-symbols-outlined text-lg" aria-hidden="true">person_add</span>
            Create account
          </button>
        </div>
      </form>
    </section>
    <form method="get" action="/owner/users" class="flex flex-wrap gap-3 items-end">
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-sm text-on-surface-muted">Role</span>
        <select name="role" class="min-h-[44px] px-3 rounded-xl border border-border bg-surface">
          <option value="" <?= $roleFilter === '' ? 'selected' : '' ?>>All roles</option>
          <option value="owner" <?= $roleFilter === 'owner' ? 'selected' : '' ?>>Owner</option>
          <option value="staff" <?= $roleFilter === 'staff' ? 'selected' : '' ?>>Staff</option>
          <option value="customer" <?= $roleFilter === 'customer' ? 'selected' : '' ?>>Customer</option>
        </select>
      </label>
      <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-primary text-on-primary font-label">Filter</button>
    </form>
    <p class="text-body-md text-on-surface-muted">Deactivating an account blocks sign-in; it does not delete sales or order history.</p>
    <section data-component-type="table" class="bg-surface border border-border rounded-xl overflow-x-auto rcs-glass">
      <table class="w-full text-left">
        <thead class="bg-surface-subtle border-b border-border">
          <tr>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Name</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Username</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Email</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Role</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Status</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Last login</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($users === []): ?>
            <tr><td colspan="7" class="px-5 py-8 text-center text-on-surface-muted">No users found.</td></tr>
          <?php else: foreach ($users as $u): ?>
            <tr class="border-b border-border">
              <td class="px-5 py-4 font-label"><?= h($u['full_name']) ?></td>
              <td class="px-5 py-4 font-mono text-sm"><?= h($u['username']) ?></td>
              <td class="px-5 py-4 text-on-surface-muted"><?= h($u['email']) ?></td>
              <td class="px-5 py-4"><span class="rcs-badge bg-primary-container text-on-primary-container"><?= h(ucfirst($u['role'])) ?></span></td>
              <td class="px-5 py-4"><?= ((int)$u['is_active'] === 1) ? 'Active' : 'Inactive' ?></td>
              <td class="px-5 py-4 text-on-surface-muted text-label-sm"><?= $u['last_login_at'] ? h(date('M j, Y g:ia', strtotime($u['last_login_at']))) : '—' ?></td>
              <td class="px-5 py-4">
                <form method="post" action="/owner/users/toggle" class="inline" data-backend-form>
                  <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                  <input type="hidden" name="active" value="<?= ((int)$u['is_active'] === 1) ? '0' : '1' ?>">
                  <button type="submit" class="min-h-[36px] px-3 rounded-xl border border-border text-sm font-label hover:bg-primary-tint">
                    <?= ((int)$u['is_active'] === 1) ? 'Deactivate' : 'Activate' ?>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </section>
  </main>
</div>

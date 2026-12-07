<?php
$pageTitle = 'Staff Profile — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex';
$u = current_user() ?? [];
?>
<!-- RCS:STAFF_SIDEBAR -->
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-8 py-4" style="height: var(--rcs-header-height);">
    <h1 class="font-headline text-headline-lg text-on-surface">Staff Profile</h1>
    <p class="font-body text-body-md text-on-surface-muted mt-0.5">Update your display name, email, or password</p>
  </header>
  <main class="p-8 max-w-xl w-full flex flex-col gap-6">
    <!-- RCS:NOTICE -->
    <section class="bg-surface border border-border rounded-xl p-6 rcs-glass flex flex-col gap-4">
      <div class="flex items-center gap-3">
        <span class="inline-flex w-12 h-12 rounded-full bg-primary text-on-primary items-center justify-center font-label text-title-md"><?= h(user_initials($u)) ?></span>
        <div>
          <p class="font-label text-title-md"><?= h($u['full_name'] ?? '') ?></p>
          <p class="text-label-sm text-on-surface-muted">@<?= h($u['username'] ?? '') ?> · Counter Staff</p>
        </div>
      </div>
      <form method="post" action="/staff/profile/save" class="flex flex-col gap-4" data-backend-form>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Full name</span>
          <input name="full_name" required maxlength="120" value="<?= h($u['full_name'] ?? '') ?>" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Email</span>
          <input type="email" name="email" required value="<?= h($u['email'] ?? '') ?>" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Username</span>
          <input value="<?= h($u['username'] ?? '') ?>" disabled class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface-subtle text-on-surface-muted">
        </label>
        <hr class="border-border">
        <p class="text-label-sm text-on-surface-muted">Leave password blank to keep your current password.</p>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">New password</span>
          <input type="password" name="new_password" minlength="8" autocomplete="new-password" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Confirm new password</span>
          <input type="password" name="new_password_confirm" minlength="8" autocomplete="new-password" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-primary text-on-primary font-label w-fit">Save profile</button>
      </form>
    </section>
  </main>
</div>

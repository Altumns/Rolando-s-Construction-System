<?php
$comingSoonPages = [
    'owner_units' => ['Units of Measure', 'Unit management is not available yet.'],
    'owner_deliveries' => ['Deliveries', 'Delivery management is not available yet.'],
    'owner_reports' => ['Reports', 'Operational reports are not available yet.'],
    'owner_users' => ['Staff & Users', 'Staff and user management is not available yet.'],
    'owner_settings' => ['Store Settings', 'Store settings are not available yet.'],
    'owner_profile' => ['Owner Profile', 'Profile management is not available yet.'],
    'staff_reports' => ['Shift Reports', 'Shift reports are not available yet.'],
    'staff_profile' => ['Staff Profile', 'Profile management is not available yet.'],
];
[$heading, $message] = $comingSoonPages[$screen] ?? ['Page unavailable', 'This page is not available yet.'];
$pageTitle = $heading . ' — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-[1024px] flex';
?>
<?php if (str_starts_with($screen, 'owner_')): ?>
<!-- RCS:OWNER_SIDEBAR -->
<?php else: ?>
<!-- RCS:STAFF_SIDEBAR -->
<?php endif; ?>
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-8 py-4" style="height: var(--rcs-header-height);">
    <h1 class="font-headline text-headline-lg text-on-surface"><?= h($heading) ?></h1>
  </header>
  <main class="p-8 flex flex-col gap-6 max-w-7xl w-full">
    <section class="bg-surface border border-border rounded-md p-6" role="status">
      <p class="font-body text-body-md text-on-surface-muted"><?= h($message) ?></p>
      <?php $home = str_starts_with($screen, 'owner_') ? '/owner/dashboard' : '/staff/dashboard'; ?>
      <a href="<?= h($home) ?>" class="inline-flex items-center min-h-[44px] mt-5 px-4 py-2 bg-primary text-on-primary rounded-md font-label">Return to dashboard</a>
    </section>
  </main>
</div>

<?php
$pageTitle = 'Store Settings — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex';
$s = $viewData['settings'] ?? [];
?>
<!-- RCS:OWNER_SIDEBAR -->
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-8 py-4" style="height: var(--rcs-header-height);">
    <h1 class="font-headline text-headline-lg text-on-surface">Store Settings</h1>
    <p class="font-body text-body-md text-on-surface-muted mt-0.5">Store identity shown on receipts and reports — safe upsert into settings table</p>
  </header>
  <main class="p-8 max-w-3xl w-full flex flex-col gap-6">
    <!-- RCS:NOTICE -->
    <section class="bg-surface border border-border rounded-xl p-6 rcs-glass">
      <form method="post" action="/owner/settings/save" class="flex flex-col gap-4" data-backend-form>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Store name</span>
          <input name="store_name" maxlength="180" value="<?= h($s['store_name'] ?? '') ?>" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Phone</span>
          <input name="store_phone" maxlength="40" value="<?= h($s['store_phone'] ?? '') ?>" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Address</span>
          <textarea name="store_address" rows="2" maxlength="300" class="px-3.5 py-2 rounded-xl border border-border bg-surface"><?= h($s['store_address'] ?? '') ?></textarea>
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Receipt footer</span>
          <textarea name="receipt_footer" rows="2" maxlength="300" class="px-3.5 py-2 rounded-xl border border-border bg-surface"><?= h($s['receipt_footer'] ?? '') ?></textarea>
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">VAT rate (%)</span>
          <input name="vat_rate" value="<?= h($s['vat_rate'] ?? '12') ?>" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface max-w-[140px]">
        </label>
        <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-primary text-on-primary font-label w-fit">Save settings</button>
      </form>
    </section>
  </main>
</div>

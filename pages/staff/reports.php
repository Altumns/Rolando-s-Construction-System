<?php
$pageTitle = 'Shift Reports — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex';
$r = $viewData['shift_report'] ?? [];
?>
<!-- RCS:STAFF_SIDEBAR -->
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-8 py-4 flex flex-wrap items-center justify-between gap-4" style="height: var(--rcs-header-height);">
    <div>
      <h1 class="font-headline text-headline-lg text-on-surface">Shift Reports</h1>
      <p class="font-body text-body-md text-on-surface-muted mt-0.5">Your POS activity for today compared with the store</p>
    </div>
    <a href="/staff/sales" class="inline-flex min-h-[44px] px-4 items-center rounded-xl border border-primary/40 text-primary font-label">Sales history</a>
  </header>
  <main class="p-8 flex flex-col gap-6 max-w-5xl w-full">
    <!-- RCS:NOTICE -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <article class="bg-surface border border-border rounded-xl p-5 rcs-glass">
        <p class="font-label text-label-md text-on-surface-muted">My sales today</p>
        <p class="font-headline text-headline-md mt-1"><?= h(portal_money((float)($r['mine_today_total'] ?? 0))) ?></p>
        <p class="text-label-sm text-on-surface-muted"><?= (int)($r['mine_today_count'] ?? 0) ?> receipts</p>
      </article>
      <article class="bg-surface border border-border rounded-xl p-5 rcs-glass">
        <p class="font-label text-label-md text-on-surface-muted">Store sales today</p>
        <p class="font-headline text-headline-md mt-1"><?= h(portal_money((float)($r['store_today_total'] ?? 0))) ?></p>
        <p class="text-label-sm text-on-surface-muted"><?= (int)($r['store_today_count'] ?? 0) ?> receipts</p>
      </article>
    </div>
    <section data-component-type="table" class="bg-surface border border-border rounded-xl overflow-x-auto rcs-glass">
      <div class="px-5 py-3 border-b border-border bg-surface-subtle"><h2 class="font-label text-label-lg">My recent receipts</h2></div>
      <table class="w-full text-left">
        <thead><tr class="border-b border-border text-on-surface-muted text-label-sm">
          <th class="px-5 py-3">Receipt</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">When</th>
        </tr></thead>
        <tbody>
          <?php if (empty($r['recent'])): ?>
            <tr><td colspan="3" class="px-5 py-8 text-center text-on-surface-muted">No POS sales under your account yet.</td></tr>
          <?php else: foreach ($r['recent'] as $row): ?>
            <tr class="border-b border-border">
              <td class="px-5 py-3 font-mono text-primary"><?= h($row['receipt_number']) ?></td>
              <td class="px-5 py-3 font-mono"><?= h(function_exists('sales_format_money') ? sales_format_money($row['total']) : $row['total']) ?></td>
              <td class="px-5 py-3 text-on-surface-muted"><?= h(date('M j, Y g:ia', strtotime((string)$row['created_at']))) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </section>
  </main>
</div>

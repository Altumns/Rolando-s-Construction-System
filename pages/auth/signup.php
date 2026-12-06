<?php
$pageTitle = 'Create Customer Account — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-[1024px] flex flex-col';
echo <<<'PAGE'
<!-- RCS:AUTH_TOPBAR -->
  <main class="flex-1 flex flex-col items-center justify-center px-6 py-12">
    <div class="w-full max-w-md flex flex-col gap-6">
      <section aria-labelledby="signup-heading" class="bg-surface border border-border rounded-2xl p-8 flex flex-col gap-6 rcs-glass">
        <header class="flex flex-col items-center text-center gap-3 pb-5 border-b border-border">
          <a href="/" class="flex items-center gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded">
            <img src="/assets/images/rcs-logo.jpg" alt="Rolando Construction Supply Logo" class="w-12 h-12 object-contain rounded border border-border bg-surface p-0.5">
            <div class="flex flex-col text-left">
              <span class="font-headline text-title-lg text-primary">ROLANDO</span>
              <span class="font-label text-label-sm text-on-surface-muted">CONSTRUCTION SUPPLY</span>
            </div>
          </a>
          <div class="flex flex-col gap-1 pt-2">
            <h1 id="signup-heading" class="font-headline text-headline-lg text-on-surface">Create a Customer Account</h1>
            <p class="font-body text-body-md text-on-surface-muted">Sign up to access the customer shop.</p>
          </div>
        </header>

        <!-- RCS:SIGNUP_ERROR -->
        <form action="/signup" method="post" class="flex flex-col gap-5" data-auth-form>
          <!-- RCS:SIGNUP_CSRF -->
          <label class="flex flex-col gap-1.5 w-full">
            <span class="font-label text-label-md text-on-surface">Full Name</span>
            <input type="text" name="full_name" autocomplete="name" maxlength="120" required class="min-h-[44px] w-full px-3.5 py-2.5 bg-surface border border-border-strong rounded-xl text-body-md text-on-surface focus:border-primary focus-visible:ring-2 focus-visible:ring-primary focus:outline-none">
          </label>

          <label class="flex flex-col gap-1.5 w-full">
            <span class="font-label text-label-md text-on-surface">Username</span>
            <input type="text" name="username" autocomplete="username" minlength="3" maxlength="50" pattern="[A-Za-z0-9._-]+" required class="min-h-[44px] w-full px-3.5 py-2.5 bg-surface border border-border-strong rounded-xl text-body-md text-on-surface focus:border-primary focus-visible:ring-2 focus-visible:ring-primary focus:outline-none">
            <span class="font-body text-label-sm text-on-surface-muted">Use 3–50 letters, numbers, dots, underscores, or hyphens.</span>
          </label>

          <label class="flex flex-col gap-1.5 w-full">
            <span class="font-label text-label-md text-on-surface">Email Address</span>
            <input type="email" name="email" autocomplete="email" maxlength="254" required class="min-h-[44px] w-full px-3.5 py-2.5 bg-surface border border-border-strong rounded-xl text-body-md text-on-surface focus:border-primary focus-visible:ring-2 focus-visible:ring-primary focus:outline-none">
          </label>

          <label class="flex flex-col gap-1.5 w-full">
            <span class="font-label text-label-md text-on-surface">Password</span>
            <input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" required class="min-h-[44px] w-full px-3.5 py-2.5 bg-surface border border-border-strong rounded-xl text-body-md text-on-surface focus:border-primary focus-visible:ring-2 focus-visible:ring-primary focus:outline-none">
            <span class="font-body text-label-sm text-on-surface-muted">Use 8–72 characters.</span>
          </label>

          <label class="flex flex-col gap-1.5 w-full">
            <span class="font-label text-label-md text-on-surface">Confirm Password</span>
            <input type="password" name="password_confirmation" autocomplete="new-password" minlength="8" maxlength="72" required class="min-h-[44px] w-full px-3.5 py-2.5 bg-surface border border-border-strong rounded-xl text-body-md text-on-surface focus:border-primary focus-visible:ring-2 focus-visible:ring-primary focus:outline-none">
          </label>

          <button type="submit" class="w-full inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 bg-primary hover:bg-primary-hover text-on-primary font-label text-label-lg rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">person_add</span>
            <span>Create Account</span>
          </button>
        </form>

        <p class="pt-5 border-t border-border text-center font-body text-body-md text-on-surface-muted">
          Already have an account? <a href="/login" class="font-label text-primary hover:underline">Sign in</a>
        </p>
      </section>
    </div>
  </main>
  <!-- RCS:AUTH_FOOTER -->
PAGE;

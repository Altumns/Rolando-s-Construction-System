(() => {
  const showPreviewMessage = (message) => {
    let toast = document.getElementById('rcs-preview-message');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'rcs-preview-message';
      toast.className = 'preview-toast';
      toast.setAttribute('role', 'status');
      toast.setAttribute('aria-live', 'polite');
      document.body.append(toast);
    }
    toast.textContent = message;
    toast.hidden = false;
    window.clearTimeout(toast.dismissTimer);
    toast.dismissTimer = window.setTimeout(() => { toast.hidden = true; }, 3200);
  };

  document.querySelectorAll('form').forEach((form) => {
    if (form.hasAttribute('data-auth-form') || form.hasAttribute('data-backend-form') || form.hasAttribute('data-filter-form')) return;
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      showPreviewMessage('Preview only. This action is not connected to a backend yet.');
    });
  });

  const updateShopCartCount = (value) => {
    const counter = document.querySelector('[data-shop-cart-count]');
    if (!counter) return;
    const count = Math.max(0, Math.trunc(Number(value)));
    if (!Number.isFinite(count)) return;
    counter.textContent = String(count);
    counter.closest('[data-shop-cart-link]')?.setAttribute('aria-label', `Cart (${count})`);
    counter.classList.remove('is-updating');
    void counter.offsetWidth;
    counter.classList.add('is-updating');
    window.setTimeout(() => counter.classList.remove('is-updating'), 450);
  };

  const showShopCartFeedback = (message, isError = false) => {
    let toast = document.getElementById('shop-cart-feedback');
    if (!toast) {
      toast = document.createElement('div');
      toast.id = 'shop-cart-feedback';
      toast.className = 'shop-cart-toast';
      toast.setAttribute('aria-live', 'polite');
      document.body.append(toast);
    }
    toast.classList.toggle('shop-cart-toast--error', isError);
    toast.setAttribute('role', isError ? 'alert' : 'status');
    toast.textContent = message;
    toast.hidden = false;
    window.clearTimeout(toast.dismissTimer);
    toast.dismissTimer = window.setTimeout(() => { toast.hidden = true; }, 3200);
  };

  document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.matches('form[data-cart-add]')) return;
    event.preventDefault();
    if (form.dataset.cartSubmitting === 'true') return;
    form.dataset.cartSubmitting = 'true';

    const button = form.querySelector('button[type="submit"]');
    const originalMarkup = button?.innerHTML;
    let added = false;
    if (button) {
      button.disabled = true;
      button.setAttribute('aria-busy', 'true');
      button.innerHTML = '<span class="material-symbols-outlined" aria-hidden="true">progress_activity</span><span>Adding…</span>';
    }

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        credentials: 'same-origin',
        headers: { Accept: 'application/json' },
      });
      const result = await response.json().catch(() => null);
      if (response.status === 401) {
        window.location.assign(result?.login_url || '/login');
        return;
      }
      if (!response.ok || !result || result.success !== true) {
        throw new Error(result?.message || 'The item could not be added. Please try again.');
      }
      updateShopCartCount(result.cart_count);
      showShopCartFeedback(result.message || 'Item added to your cart.');
      added = true;
      if (button) {
        button.innerHTML = '<span class="material-symbols-outlined" aria-hidden="true">check_circle</span><span>Added</span>';
      }
    } catch (error) {
      showShopCartFeedback(error instanceof Error ? error.message : 'The item could not be added. Please try again.', true);
    } finally {
      if (button) {
        button.removeAttribute('aria-busy');
        if (added && originalMarkup !== undefined) {
          window.setTimeout(() => {
            if (button.isConnected) {
              button.innerHTML = originalMarkup;
              button.disabled = false;
            }
            delete form.dataset.cartSubmitting;
          }, 1000);
        } else {
          button.innerHTML = originalMarkup || '';
          button.disabled = false;
          delete form.dataset.cartSubmitting;
        }
      } else {
        delete form.dataset.cartSubmitting;
      }
    }
  });

  document.querySelectorAll('form[data-filter-form] select').forEach((select) => {
    select.addEventListener('change', () => select.form?.requestSubmit());
  });

  const sidebarNavigation = document.querySelector('.rcs-sidebar-nav');
  if (sidebarNavigation) {
    const scrollKey = 'rcs-admin-sidebar-scroll';
    const targetKey = `${scrollKey}-target`;
    const restoreTarget = sessionStorage.getItem(targetKey);
    const savedScrollTop = sessionStorage.getItem(scrollKey);

    if (restoreTarget === window.location.pathname && savedScrollTop !== null) {
      const scrollTop = Number(savedScrollTop);
      if (Number.isFinite(scrollTop) && scrollTop >= 0) {
        requestAnimationFrame(() => { sidebarNavigation.scrollTop = scrollTop; });
      }
    }
    if (restoreTarget !== null) {
      sessionStorage.removeItem(scrollKey);
      sessionStorage.removeItem(targetKey);
    }

    sidebarNavigation.addEventListener('click', (event) => {
      if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
      const link = event.target.closest('a[href]');
      if (!link || (link.target && link.target !== '_self')) return;

      const destination = new URL(link.href, window.location.href);
      if (destination.origin !== window.location.origin) return;

      sessionStorage.setItem(scrollKey, String(sidebarNavigation.scrollTop));
      sessionStorage.setItem(targetKey, destination.pathname);
    });
  }

  document.querySelectorAll('.shop-header').forEach((header) => {
    const menuToggle = header.querySelector('[data-shop-menu-toggle]');
    const menuIcon = menuToggle?.querySelector('.material-symbols-outlined');
    const searchToggle = header.querySelector('[data-shop-search-toggle]');
    const searchForm = header.querySelector('#shop-header-search');
    const searchInput = searchForm?.querySelector('input[type="search"]');

    const closeMenu = () => {
      header.dataset.shopMenuOpen = 'false';
      menuToggle?.setAttribute('aria-expanded', 'false');
      menuToggle?.setAttribute('aria-label', 'Open shop navigation');
      if (menuIcon) menuIcon.textContent = 'menu';
    };
    const closeSearch = () => {
      header.dataset.shopSearchOpen = 'false';
      searchToggle?.setAttribute('aria-expanded', 'false');
      searchToggle?.setAttribute('aria-label', 'Open product search');
    };

    menuToggle?.addEventListener('click', () => {
      const isOpening = header.dataset.shopMenuOpen !== 'true';
      closeSearch();
      header.dataset.shopMenuOpen = String(isOpening);
      menuToggle.setAttribute('aria-expanded', String(isOpening));
      menuToggle.setAttribute('aria-label', isOpening ? 'Close shop navigation' : 'Open shop navigation');
      if (menuIcon) menuIcon.textContent = isOpening ? 'close' : 'menu';
    });

    searchToggle?.addEventListener('click', () => {
      const isOpening = header.dataset.shopSearchOpen !== 'true';
      closeMenu();
      header.dataset.shopSearchOpen = String(isOpening);
      searchToggle.setAttribute('aria-expanded', String(isOpening));
      searchToggle.setAttribute('aria-label', isOpening ? 'Close product search' : 'Open product search');
      if (isOpening) searchInput?.focus();
    });

    header.querySelectorAll('.shop-tab-navigation a').forEach((link) => {
      link.addEventListener('click', closeMenu);
    });

    header.addEventListener('keydown', (event) => {
      if (event.key !== 'Escape') return;
      if (header.dataset.shopSearchOpen === 'true') {
        closeSearch();
        searchToggle?.focus();
      } else if (header.dataset.shopMenuOpen === 'true') {
        closeMenu();
        menuToggle?.focus();
      }
    });
  });

  document.querySelectorAll('[data-auto-submit]').forEach((control) => {
    control.addEventListener('change', () => control.form?.requestSubmit());
  });

  document.querySelectorAll('[data-supplier-product-picker]').forEach((picker) => {
    const searchInput = picker.querySelector('[data-supplier-product-search]');
    const productOptions = Array.from(picker.querySelectorAll('[data-supplier-product-option]'));
    const noMatchMessage = picker.querySelector('[data-supplier-products-no-match]');
    if (!searchInput || !noMatchMessage) return;

    const filterProducts = () => {
      const query = searchInput.value.trim().toLocaleLowerCase();
      let visibleCount = 0;
      productOptions.forEach((option) => {
        const matches = (option.dataset.searchText || '').includes(query);
        option.hidden = !matches;
        if (matches) visibleCount++;
      });
      noMatchMessage.hidden = visibleCount > 0;
    };

    searchInput.addEventListener('input', filterProducts);
  });

  document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    const input = document.getElementById(button.getAttribute('data-toggle-password'));
    if (!input) return;
    button.addEventListener('click', () => {
      const visible = input.type === 'password';
      input.type = visible ? 'text' : 'password';
      button.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
      button.setAttribute('aria-pressed', String(visible));
    });
  });

  const stockInForm = document.querySelector('[data-stock-in-form]');
  if (stockInForm) {
    const productInput = stockInForm.querySelector('[name="product_picker"]');
    const productSelect = stockInForm.querySelector('[name="product_id"]');
    const productOptions = document.getElementById('stock-in-product-options');
    const quantityInput = stockInForm.querySelector('[name="quantity"]');
    const currentText = stockInForm.querySelector('[data-stock-current]');
    const projectedText = stockInForm.querySelector('[data-stock-projected]');
    const formatCount = (value) => new Intl.NumberFormat('en-PH').format(value);
    const updateStockPreview = () => {
      const selected = productSelect?.selectedOptions[0]?.value
        ? productSelect.selectedOptions[0]
        : Array.from(productOptions?.options || []).find((option) => option.value === productInput?.value);
      if (!selected) {
        currentText.textContent = 'Choose a product from the catalog suggestions to view its current stock.';
        projectedText.textContent = 'Enter a quantity to preview the new stock level.';
        return;
      }

      const stock = Number(selected.dataset.quantity);
      const unit = selected.dataset.unit;
      currentText.textContent = `Current stock: ${formatCount(stock)} ${unit}`;
      const rawQuantity = quantityInput.value.trim();
      const received = Number(rawQuantity);
      if (!/^\d+$/.test(rawQuantity) || received < 1) {
        projectedText.textContent = 'Enter a positive whole-number quantity to preview the new stock level.';
      } else if (stock + received > 2147483647) {
        projectedText.textContent = 'This receipt would exceed the maximum supported stock quantity.';
      } else {
        projectedText.textContent = `Stock after saving: ${formatCount(stock + received)} ${unit}`;
      }
    };

    productInput?.addEventListener('input', updateStockPreview);
    productInput?.addEventListener('change', updateStockPreview);
    productSelect?.addEventListener('change', updateStockPreview);
    quantityInput.addEventListener('input', updateStockPreview);
    updateStockPreview();
  }

  document.querySelectorAll('[data-inventory-stock-form]').forEach((form) => {
    const productSelect = form.querySelector('[data-inventory-product]');
    const supplierSelect = form.querySelector('[data-inventory-supplier]');
    if (!productSelect || !supplierSelect) return;

    const filterSuppliers = () => {
      const productId = productSelect.value;
      Array.from(supplierSelect.options).forEach((option) => {
        if (option.value === '0' || option.value === '') {
          option.hidden = false;
          option.disabled = false;
          return;
        }
        const productIds = (option.dataset.productIds || '').split(',').filter(Boolean);
        const available = !productId || option.dataset.hasProducts !== '1' || productIds.includes(productId);
        option.hidden = !available;
        option.disabled = !available;
      });
      if (supplierSelect.selectedOptions[0]?.disabled) {
        supplierSelect.value = '0';
      }
    };

    productSelect.addEventListener('change', filterSuppliers);
    filterSuppliers();
  });

  document.querySelectorAll('[data-purchase-order-form]').forEach((form) => {
    const supplierSelect = form.querySelector('[data-po-supplier]');
    const productSelect = form.querySelector('[data-po-product]');
    if (!supplierSelect || !productSelect) return;

    const filterProducts = () => {
      const supplierOption = supplierSelect.selectedOptions[0];
      const productIds = (supplierOption?.dataset.productIds || '').split(',').filter(Boolean);
      const hasProducts = supplierOption?.dataset.hasProducts === '1';
      Array.from(productSelect.options).forEach((option) => {
        if (option.value === '') {
          option.hidden = false;
          option.disabled = false;
          return;
        }
        const available = !hasProducts || productIds.includes(option.value);
        option.hidden = !available;
        option.disabled = !available;
      });
      if (productSelect.selectedOptions[0]?.disabled) {
        productSelect.value = '';
      }
    };

    supplierSelect.addEventListener('change', filterProducts);
    filterProducts();
  });

  document.querySelectorAll('[data-quantity]').forEach((control) => {
    const input = control.querySelector('input');
    control.querySelectorAll('[data-step]').forEach((button) => button.addEventListener('click', () => {
      if (!input) return;
      const minimum = Number(input.min || 1);
      const maximum = input.max === '' ? Number.POSITIVE_INFINITY : Number(input.max);
      const next = Math.min(maximum, Math.max(minimum, Number(input.value || 1) + Number(button.dataset.step)));
      input.value = String(next);
      input.dispatchEvent(new Event('change', { bubbles: true }));
    }));
  });

  document.querySelectorAll('[data-dismiss]').forEach((button) => button.addEventListener('click', () => {
    button.closest('[data-dismissible]')?.remove();
  }));

  document.addEventListener('click', (event) => {
    const button = event.target.closest('button');
    if (!button) return;
    if (button.closest('form[data-backend-form]')) return;
    const label = (button.getAttribute('aria-label') || button.textContent || '').trim();
    if (/^(decrease|increase)/i.test(label)) {
      const stepper = button.parentElement;
      const value = stepper?.querySelector('input[type="number"], span:not(.material-symbols-outlined)');
      if (value) {
        const current = Number(value.value || value.textContent || 1);
        const minimum = Number(value.min || 1);
        const next = Math.max(minimum, current + (/increase/i.test(label) ? 1 : -1));
        if (value instanceof HTMLInputElement) value.value = String(next);
        else value.textContent = String(next);
      }
      return;
    }
    if (/add .*to cart|place order|complete sale|mark packed|release order|restock|save .*count|save .*password/i.test(label)) {
      showPreviewMessage('Preview only. Changes are not saved.');
    }
  });

  const posForm = document.getElementById('pos-checkout');
  if (posForm) {
    const cart = posForm.querySelector('[data-pos-cart]');
    const cashInput = posForm.querySelector('[name="cash_received"]');
    const money = (cents) => `₱${Math.floor(cents / 100).toLocaleString('en-PH')}.${String(cents % 100).padStart(2, '0')}`;
    const toCents = (value) => {
      const match = String(value || '').trim().match(/^(\d{1,11})(?:\.(\d{1,2}))?$/);
      return match ? Number(match[1]) * 100 + Number((match[2] || '').padEnd(2, '0')) : 0;
    };
    const rows = () => Array.from(cart.querySelectorAll('[data-cart-row]'));
    const totals = () => {
      const subtotal = rows().reduce((sum, row) => sum + Number(row.dataset.priceCents) * Number(row.querySelector('[data-cart-quantity]').value), 0);
      const vat = Math.floor((subtotal * 12 + 50) / 100);
      return { subtotal, vat, total: subtotal + vat };
    };
    const renderTotals = () => {
      const value = totals();
      posForm.querySelector('[data-pos-subtotal]').textContent = money(value.subtotal);
      posForm.querySelector('[data-pos-vat]').textContent = money(value.vat);
      posForm.querySelector('[data-pos-total]').textContent = money(value.total);
      posForm.querySelector('[data-pos-change]').textContent = money(Math.max(0, toCents(cashInput.value) - value.total));
    };
    const emptyMessage = () => {
      if (rows().length === 0 && !cart.querySelector('[data-cart-empty]')) {
        const empty = document.createElement('p');
        empty.className = 'py-5 text-body-md text-on-surface-muted';
        empty.dataset.cartEmpty = '';
        empty.textContent = 'Your cart is empty. Select products to begin.';
        cart.append(empty);
      }
    };
    const createCartRow = (product) => {
      const row = document.createElement('div');
      row.className = 'pos-cart-row py-3 flex items-center justify-between gap-2';
      row.dataset.cartRow = '';
      row.dataset.id = product.id;
      row.dataset.priceCents = product.priceCents;
      row.dataset.stock = product.stock;
      const details = document.createElement('div');
      details.className = 'min-w-0 flex-1';
      const name = document.createElement('p');
      name.className = 'font-title text-title-md text-on-surface';
      name.textContent = product.name;
      const unitLine = document.createElement('p');
      unitLine.className = 'font-body text-label-md text-on-surface-muted';
      unitLine.append(document.createTextNode(`${money(product.priceCents)} × `));
      const quantityLabel = document.createElement('span');
      quantityLabel.dataset.quantityLabel = '';
      quantityLabel.textContent = '1';
      unitLine.append(quantityLabel, document.createTextNode(` ${product.unit}`));
      const hidden = document.createElement('input');
      hidden.type = 'hidden';
      hidden.name = `items[${product.id}]`;
      hidden.value = '1';
      hidden.dataset.cartQuantity = '';
      details.append(name, unitLine, hidden);
      const controls = document.createElement('div');
      controls.className = 'flex items-center gap-1.5 shrink-0';
      const step = (label, direction, text) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.dataset.cartStep = String(direction);
        button.setAttribute('aria-label', label);
        button.className = 'w-9 h-9 rounded border border-border-strong hover:bg-surface-subtle';
        button.textContent = text;
        return button;
      };
      const line = document.createElement('span');
      line.className = 'font-mono text-mono-md tabular-nums w-20 text-right';
      line.dataset.lineTotal = '';
      line.textContent = money(product.priceCents);
      const remove = document.createElement('button');
      remove.type = 'button';
      remove.dataset.cartRemove = '';
      remove.setAttribute('aria-label', `Remove ${product.name} from cart`);
      remove.className = 'w-9 h-9 rounded text-error hover:bg-error-container';
      remove.textContent = '×';
      controls.append(step(`Decrease ${product.name} quantity`, -1, '−'), line, step(`Increase ${product.name} quantity`, 1, '+'), remove);
      row.append(details, controls);
      return row;
    };
    const refreshRow = (row, quantity) => {
      row.querySelector('[data-cart-quantity]').value = String(quantity);
      row.querySelector('[data-quantity-label]').textContent = String(quantity);
      row.querySelector('[data-line-total]').textContent = money(Number(row.dataset.priceCents) * quantity);
    };
    document.querySelectorAll('[data-add-product]').forEach((button) => button.addEventListener('click', () => {
      const product = {
        id: button.dataset.id,
        name: button.dataset.name,
        unit: button.dataset.unit,
        priceCents: Number(button.dataset.priceCents),
        stock: Number(button.dataset.stock),
      };
      if (product.stock < 1) return showPreviewMessage('This product is out of stock.');
      cart.querySelector('[data-cart-empty]')?.remove();
      let row = cart.querySelector(`[data-cart-row][data-id="${CSS.escape(product.id)}"]`);
      if (!row) {
        row = createCartRow(product);
        cart.append(row);
      } else {
        const next = Number(row.querySelector('[data-cart-quantity]').value) + 1;
        if (next > product.stock) return showPreviewMessage(`Only ${product.stock} ${product.unit} available.`);
        refreshRow(row, next);
      }
      renderTotals();
    }));
    cart.addEventListener('click', (event) => {
      const button = event.target.closest('button');
      if (!button) return;
      const row = button.closest('[data-cart-row]');
      if (!row) return;
      if (button.hasAttribute('data-cart-remove')) row.remove();
      else if (button.hasAttribute('data-cart-step')) {
        const input = row.querySelector('[data-cart-quantity]');
        const next = Number(input.value) + Number(button.dataset.cartStep);
        if (next < 1) row.remove();
        else if (next > Number(row.dataset.stock)) showPreviewMessage(`Only ${row.dataset.stock} available.`);
        else refreshRow(row, next);
      }
      emptyMessage();
      renderTotals();
    });
    posForm.querySelector('[data-pos-clear]')?.addEventListener('click', () => {
      rows().forEach((row) => row.remove());
      emptyMessage();
      cashInput.value = '';
      renderTotals();
    });
    cashInput.addEventListener('input', renderTotals);
    posForm.addEventListener('submit', (event) => {
      const value = totals();
      if (rows().length === 0) {
        event.preventDefault();
        showPreviewMessage('Add at least one product before checkout.');
      } else if (toCents(cashInput.value) < value.total) {
        event.preventDefault();
        cashInput.setCustomValidity('Cash received must cover the total due.');
        cashInput.reportValidity();
        cashInput.addEventListener('input', () => cashInput.setCustomValidity(''), { once: true });
      } else {
        posForm.querySelector('[data-pos-submit]').disabled = true;
      }
    });
    renderTotals();
  }

  document.querySelectorAll('form[data-confirm]').forEach((form) => form.addEventListener('submit', (event) => {
    if (!window.confirm(form.dataset.confirm)) event.preventDefault();
  }));
})();

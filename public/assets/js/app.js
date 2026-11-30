/* ==========================================================================
   MobiStock — browser behaviour
   Vanilla JavaScript, no framework, no build step.
   Everything here is progressive enhancement: the application works with
   full page loads if this file fails to load.
   ========================================================================== */
(function () {
  'use strict';

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  const csrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
    document.querySelector('input[name="_token"]')?.value ||
    '';

  const money = (value) => {
    const n = Number(value) || 0;
    return '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  };

  /* ------------------------------------------------------------ toasts */
  function toast(message, type = 'success') {
    let stack = $('#toasts');
    if (!stack) {
      stack = document.createElement('div');
      stack.id = 'toasts';
      stack.className = 'toast-stack';
      document.body.appendChild(stack);
    }
    const el = document.createElement('div');
    el.className = 'toast ' + type;
    el.setAttribute('role', 'status');
    const icon =
      type === 'error'
        ? '<circle cx="12" cy="12" r="9"></circle><path d="M12 8v5M12 16h.01"></path>'
        : '<circle cx="12" cy="12" r="9"></circle><path d="M8 12.5l3 3 5-6"></path>';
    el.innerHTML =
      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" ' +
      'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + icon + '</svg>' +
      '<span></span>';
    el.querySelector('span').textContent = message;
    stack.appendChild(el);
    setTimeout(() => {
      el.style.transition = 'opacity .25s ease, transform .25s ease';
      el.style.opacity = '0';
      el.style.transform = 'translateY(-6px)';
      setTimeout(() => el.remove(), 260);
    }, 4200);
  }

  /* ------------------------------------------------- confirm dangerous */
  document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-confirm]');
    if (!trigger) return;
    const message = trigger.getAttribute('data-confirm') || 'Are you sure?';
    if (!window.confirm(message)) {
      event.preventDefault();
      event.stopPropagation();
    }
  });

  /* --------------------------------------------- auto-dismiss flashes */
  $$('#toasts .toast').forEach((el, i) => {
    setTimeout(() => {
      el.style.transition = 'opacity .3s ease';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 320);
    }, 5200 + i * 400);
  });

  /* -------------------------------------------------- table quick-filter */
  $$('[data-filter-table]').forEach((input) => {
    const table = document.getElementById(input.getAttribute('data-filter-table'));
    if (!table) return;
    input.addEventListener('input', () => {
      const term = input.value.trim().toLowerCase();
      $$('tbody tr', table).forEach((row) => {
        const haystack = row.textContent.toLowerCase();
        row.style.display = term === '' || haystack.includes(term) ? '' : 'none';
      });
    });
  });

  /* -------------------------------------------------------- POS engine */
  const posRoot = $('[data-pos]');
  if (posRoot) initPos(posRoot);

  function initPos(root) {
    const state = {
      cart: [],
      selectedUnit: {}, // productId -> chosen stock unit id
      customerId: '',
      mode: 'cash',
      isEmi: false,
    };

    const cartBody = $('[data-cart-lines]', root);
    const cartEmpty = $('[data-cart-empty]', root);
    const input = $('[data-pos-search]', root);
    const results = $('[data-pos-results]', root);
    const checkoutForm = $('[data-checkout-form]', root);
    const itemsInput = $('[data-cart-json]', root);

    const els = {
      subtotal: $('[data-total-subtotal]', root),
      discount: $('[data-total-discount]', root),
      gst: $('[data-total-gst]', root),
      grand: $('[data-total-grand]', root),
      count: $('[data-cart-count]', root),
      paid: $('[data-paid]', root),
      change: $('[data-change]', root),
      discountInput: $('[data-bill-discount]', root),
      submit: $('[data-checkout]', root),
      customer: $('[data-customer-select]', root),
      emiPanel: $('[data-emi-panel]', root),
    };

    let searchTimer = null;

    input?.addEventListener('input', () => {
      clearTimeout(searchTimer);
      const term = input.value.trim();
      if (term.length < 1) {
        results.innerHTML = '<div class="cart-empty">Start typing to search products…</div>';
        return;
      }
      searchTimer = setTimeout(() => search(term), 180);
    });

    async function search(term) {
      results.innerHTML = '<div class="cart-empty">Searching…</div>';
      try {
        // The base path is injected by the layout so the app works from a
        // sub-directory as well as a domain root.
        const base = window.MOBISTOCK_BASE || '';
        const res = await fetch(base + '/pos?ajax=1&q=' + encodeURIComponent(term), {
          headers: { Accept: 'application/json' },
        });
        const data = await res.json();
        renderResults(data.products || []);
      } catch (err) {
        results.innerHTML = '<div class="cart-empty">Could not search right now.</div>';
      }
    }

    function renderResults(products) {
      if (products.length === 0) {
        results.innerHTML = '<div class="cart-empty">No products match that search.</div>';
        return;
      }
      results.innerHTML = '';
      products.forEach((p) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'product-row';
        btn.disabled = p.stock <= 0;
        btn.innerHTML =
          '<span class="product-thumb"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">' +
          '<rect x="7" y="2" width="10" height="20" rx="2"></rect><path d="M11 18h2"></path></svg></span>' +
          '<span class="product-meta"><span class="name"></span><span class="sub"></span></span>' +
          '<span class="product-price"><span class="amt"></span><br><span class="stock"></span></span>';
        btn.querySelector('.name').textContent = p.name;
        btn.querySelector('.sub').textContent = p.sku + (p.brand ? ' · ' + p.brand : '');
        btn.querySelector('.amt').textContent = money(p.sale_price);
        btn.querySelector('.stock').textContent = p.stock > 0 ? p.stock + ' in stock' : 'out of stock';
        btn.addEventListener('click', () => addToCart(p));
        results.appendChild(btn);
      });
    }

    function addToCart(product) {
      const existing = state.cart.find((line) => line.product_id === product.id);
      if (existing) {
        if (existing.qty + 1 > product.stock) {
          toast(product.name + ' has only ' + product.stock + ' in stock', 'error');
          return;
        }
        existing.qty += 1;
      } else {
        state.cart.push({
          product_id: product.id,
          name: product.name,
          sku: product.sku,
          tracking: product.tracking,
          qty: 1,
          unit_price: Number(product.sale_price),
          discount: 0,
          gst_rate: Number(product.gst_rate),
          stock: product.stock,
          unit_id: '',
        });
      }
      renderCart();
      input.value = '';
      results.innerHTML = '<div class="cart-empty">Start typing to search products…</div>';
      input.focus();
    }

    function lineNet(line) {
      return Math.max(0, line.unit_price * line.qty - line.discount);
    }

    function renderCart() {
      if (!cartBody) return;
      cartBody.innerHTML = '';
      const empty = state.cart.length === 0;
      if (cartEmpty) cartEmpty.style.display = empty ? '' : 'none';

      state.cart.forEach((line, index) => {
        const row = document.createElement('div');
        row.className = 'cart-line';
        row.innerHTML =
          '<div><div class="name"></div><div class="unit"></div></div>' +
          '<div class="line-total"></div>' +
          '<div class="controls">' +
          '<button type="button" class="qty-btn" data-dec aria-label="Decrease">−</button>' +
          '<span class="qty-value"></span>' +
          '<button type="button" class="qty-btn" data-inc aria-label="Increase">+</button>' +
          '<button type="button" class="btn btn-ghost btn-sm" data-remove aria-label="Remove">Remove</button>' +
          '</div>' +
          '<input class="input" data-line-discount type="number" min="0" step="0.01" placeholder="Line discount" style="grid-column:1/-1">';
        row.querySelector('.name').textContent = line.name;
        row.querySelector('.unit').textContent =
          money(line.unit_price) + ' × ' + line.qty + (line.tracking === 'imei' ? ' · IMEI unit' : '');
        row.querySelector('.line-total').textContent = money(lineNet(line));
        row.querySelector('.qty-value').textContent = line.qty;
        const discountInput = row.querySelector('[data-line-discount]');
        discountInput.value = line.discount > 0 ? String(line.discount) : '';
        discountInput.addEventListener('input', () => {
          line.discount = Math.max(0, Number(discountInput.value) || 0);
          row.querySelector('.line-total').textContent = money(lineNet(line));
          updateTotals();
        });

        row.querySelector('[data-inc]').addEventListener('click', () => {
          if (line.qty + 1 > line.stock) {
            toast(line.name + ' has only ' + line.stock + ' in stock', 'error');
            return;
          }
          line.qty += 1;
          renderCart();
        });
        row.querySelector('[data-dec]').addEventListener('click', () => {
          line.qty = Math.max(1, line.qty - 1);
          renderCart();
        });
        row.querySelector('[data-remove]').addEventListener('click', () => {
          state.cart.splice(index, 1);
          renderCart();
        });
        cartBody.appendChild(row);
      });
      updateTotals();
    }

    function totals() {
      let subtotal = 0;
      let discount = 0;
      let gst = 0;
      state.cart.forEach((line) => {
        subtotal += line.unit_price * line.qty;
        discount += line.discount;
        const net = lineNet(line);
        if (line.gst_rate > 0) gst += net - net / (1 + line.gst_rate / 100);
      });
      const billDiscount = Math.max(0, Number(els.discountInput?.value) || 0);
      const grand = Math.max(0, subtotal - discount - billDiscount);
      return { subtotal, discount: discount + billDiscount, gst, grand };
    }

    function updateTotals() {
      const t = totals();
      if (els.subtotal) els.subtotal.textContent = money(t.subtotal);
      if (els.discount) els.discount.textContent = '-' + money(t.discount);
      if (els.gst) els.gst.textContent = money(t.gst);
      if (els.grand) els.grand.textContent = money(t.grand);
      if (els.count) {
        const n = state.cart.reduce((sum, l) => sum + l.qty, 0);
        els.count.textContent = n + (n === 1 ? ' item' : ' items');
      }
      if (els.paid && els.paid.value === '') {
        els.paid.value = t.grand.toFixed(2);
      }
      updateChange();
      if (itemsInput) {
        itemsInput.value = JSON.stringify(
          state.cart.map((l) => ({
            product_id: l.product_id,
            qty: l.qty,
            unit_price: l.unit_price,
            discount: l.discount,
            gst_rate: l.gst_rate,
            stock_unit_id: l.unit_id || null,
          }))
        );
      }
    }

    function updateChange() {
      if (!els.paid || !els.change) return;
      const t = totals();
      const paid = Number(els.paid.value) || 0;
      const diff = paid - t.grand;
      els.change.textContent = diff >= 0 ? money(diff) : '-' + money(Math.abs(diff));
      els.change.style.color = diff >= 0 ? 'var(--ok-600)' : 'var(--bad-600)';
    }

    els.discountInput?.addEventListener('input', updateTotals);
    els.paid?.addEventListener('input', updateChange);

    $$('.pay-mode', root).forEach((btn) => {
      btn.addEventListener('click', () => {
        $$('.pay-mode', root).forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');
        state.mode = btn.getAttribute('data-mode');
        state.isEmi = state.mode === 'emi';
        if (els.emiPanel) els.emiPanel.style.display = state.isEmi ? '' : 'none';
        updateTotals();
      });
    });

    checkoutForm?.addEventListener('submit', (event) => {
      if (state.cart.length === 0) {
        event.preventDefault();
        toast('Add at least one item to the bill.', 'error');
        return;
      }
      updateTotals();
      if (els.submit) {
        els.submit.disabled = true;
        els.submit.textContent = 'Saving…';
      }
    });

    renderCart();
  }

  /* ------------------------------------------------ product form helpers */
  const productForm = $('[data-product-form]');
  if (productForm) {
    const tracking = $('#tracking', productForm);
    const imeiHint = $('[data-imei-hint]', productForm);
    const sync = () => {
      if (!imeiHint) return;
      imeiHint.style.display = tracking && tracking.value === 'imei' ? '' : 'none';
    };
    tracking?.addEventListener('change', sync);
    sync();
  }

  /* --------------------------------------------- purchase IMEI textarea */
  const purchaseForm = $('[data-purchase-form]');
  if (purchaseForm) {
    const addLine = $('[data-add-line]', purchaseForm);
    const lineHost = $('[data-lines]', purchaseForm);
    let index = Number(lineHost?.getAttribute('data-next-index') || 0);

    if (addLine && lineHost) {
      addLine.addEventListener('click', () => {
        const template = document.getElementById('purchase-line-template');
        if (!template) return;
        const html = template.innerHTML.replace(/__INDEX__/g, String(index));
        const wrapper = document.createElement('div');
        wrapper.innerHTML = html;
        lineHost.appendChild(wrapper.firstElementChild);
        index += 1;
        lineHost.setAttribute('data-next-index', String(index));
      });
      lineHost.addEventListener('click', (event) => {
        const remove = event.target.closest('[data-remove-line]');
        if (!remove) return;
        const line = remove.closest('[data-purchase-line]');
        if (lineHost.querySelectorAll('[data-purchase-line]').length > 1) {
          line.remove();
        } else {
          toast('Keep at least one line.', 'error');
        }
      });
    }
  }

  /* --------------------------------------------------- print shortcut */
  $$('[data-print]').forEach((btn) => {
    btn.addEventListener('click', () => window.print());
  });

  // expose for inline handlers / debugging
  window.MobiStock = { toast, money, csrfToken };
})();

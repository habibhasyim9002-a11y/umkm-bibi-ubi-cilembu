/**
 * UMKM UBI CILEMBU - JavaScript Interaktif (Vanilla JS)
 */

document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initScrollReveal();
  initAdminSidebar();
  initOrderCalculator();
  initImagePreview();
  initDeleteConfirmations();
});

function initNavbar() {
  const navbar = document.querySelector('.navbar');
  const toggleBtn = document.querySelector('.nav-toggle');
  if (!navbar) return;

  window.addEventListener('scroll', () => {
    if (window.scrollY > 12) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });

  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      navbar.classList.toggle('menu-open');
    });
  }

  document.querySelectorAll('.nav-links a').forEach((link) => {
    link.addEventListener('click', () => {
      navbar.classList.remove('menu-open');
    });
  });
}

function initScrollReveal() {
  const elements = document.querySelectorAll('.reveal');
  if (!elements.length) return;

  if (!('IntersectionObserver' in window)) {
    elements.forEach((el) => el.classList.add('visible'));
    return;
  }

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12 }
  );

  elements.forEach((el) => observer.observe(el));
}

function initAdminSidebar() {
  const sidebar = document.querySelector('.admin-sidebar');
  const backdrop = document.querySelector('.sidebar-backdrop');
  const toggleBtn = document.querySelector('.sidebar-toggle');
  if (!sidebar || !toggleBtn) return;

  const closeSidebar = () => {
    sidebar.classList.remove('open');
    if (backdrop) backdrop.classList.remove('open');
  };

  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    if (backdrop) backdrop.classList.toggle('open');
  });

  if (backdrop) {
    backdrop.addEventListener('click', closeSidebar);
  }
}

function formatRupiah(angka) {
  return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
}

function initOrderCalculator() {
  const orderContainer = document.getElementById('order-items-container');
  const addItemBtn = document.getElementById('add-order-item');
  const summaryList = document.getElementById('summary-items-list');
  const summaryTotalEl = document.getElementById('summary-grand-total');
  const itemTemplate = document.getElementById('order-item-template');

  if (!orderContainer || !summaryList || !summaryTotalEl) return;

  const recalculate = () => {
    const rows = orderContainer.querySelectorAll('.order-item-row');
    let grandTotal = 0;
    let html = '';

    rows.forEach((row) => {
      const select = row.querySelector('.item-select');
      const qtyInput = row.querySelector('.item-qty');
      const removeBtn = row.querySelector('.remove-item-btn');
      const stockHint = row.querySelector('.item-stock-hint');

      if (removeBtn) {
        removeBtn.disabled = rows.length <= 1;
        removeBtn.style.opacity = rows.length <= 1 ? '0.45' : '1';
      }

      const selectedOpt = select.options[select.selectedIndex];
      if (!selectedOpt || !selectedOpt.value) {
        if (stockHint) stockHint.textContent = '';
        return;
      }

      const harga = parseFloat(selectedOpt.dataset.harga || '0');
      const stok = parseInt(selectedOpt.dataset.stok || '0', 10);
      const nama = selectedOpt.dataset.nama || selectedOpt.textContent;

      qtyInput.max = stok > 0 ? stok : 1;
      let qty = parseInt(qtyInput.value || '1', 10);
      if (isNaN(qty) || qty < 1) qty = 1;
      if (stok > 0 && qty > stok) {
        qty = stok;
        qtyInput.value = stok;
      }

      if (stockHint) {
        stockHint.textContent = `Stok tersedia: ${stok} | ${formatRupiah(harga)}/pcs`;
      }

      const subtotal = harga * qty;
      grandTotal += subtotal;

      html += `
        <div class="summary-row">
          <div>
            <strong>${escapeHtml(nama)}</strong><br>
            <small style="color: var(--brown-muted);">${qty} x ${formatRupiah(harga)}</small>
          </div>
          <strong>${formatRupiah(subtotal)}</strong>
        </div>
      `;
    });

    if (!html) {
      html = '<p style="color: var(--brown-muted); font-size: 0.9rem;">Pilih produk untuk melihat ringkasan pesanan.</p>';
    }

    summaryList.innerHTML = html;
    summaryTotalEl.textContent = formatRupiah(grandTotal);
  };

  orderContainer.addEventListener('change', (e) => {
    if (e.target.classList.contains('item-select') || e.target.classList.contains('item-qty')) {
      recalculate();
    }
  });

  orderContainer.addEventListener('input', (e) => {
    if (e.target.classList.contains('item-qty')) {
      recalculate();
    }
  });

  orderContainer.addEventListener('click', (e) => {
    const btn = e.target.closest('.remove-item-btn');
    if (btn && orderContainer.querySelectorAll('.order-item-row').length > 1) {
      btn.closest('.order-item-row').remove();
      recalculate();
    }
  });

  if (addItemBtn && itemTemplate) {
    addItemBtn.addEventListener('click', () => {
      const clone = itemTemplate.content.cloneNode(true);
      orderContainer.appendChild(clone);
      recalculate();
    });
  }

  recalculate();
}

function initImagePreview() {
  const input = document.getElementById('gambar-input');
  const preview = document.getElementById('gambar-preview');
  if (!input || !preview) return;

  input.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (ev) => {
      preview.src = ev.target.result;
      preview.style.display = 'block';
    };
    reader.readAsDataURL(file);
  });
}

function initDeleteConfirmations() {
  document.querySelectorAll('[data-confirm]').forEach((el) => {
    el.addEventListener('click', (e) => {
      const msg = el.getAttribute('data-confirm') || 'Apakah Anda yakin ingin menghapus data ini?';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  document.querySelectorAll('form[data-confirm-submit]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      const msg = form.getAttribute('data-confirm-submit') || 'Apakah Anda yakin?';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });
}

function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

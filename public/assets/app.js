const state = {
  menus: [],
  orders: [],
  kitchen: [],
};

const el = (id) => document.getElementById(id);

function formatRupiah(num) {
  return "Rp " + Number(num || 0).toLocaleString("id-ID");
}

function escapeHtml(str) {
  return String(str ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;");
}

function statusBadge(status) {
  const cls = "badge-" + String(status || "").toLowerCase();
  return `<span class="badge ${cls}">${escapeHtml(status)}</span>`;
}

function showToast(message, type = "ok") {
  const box = el("global-toast");
  if (!box) return;
  box.className = "alert toast-floating " + (type === "danger" ? "alert-danger" : type === "warn" ? "alert-warn" : "alert-ok");
  box.textContent = message;
  box.hidden = false;
  clearTimeout(showToast._timer);
  showToast._timer = setTimeout(() => {
    box.hidden = true;
  }, 4500);
}

window.fillDemoLogin = function (username) {
  if (!el("login-username")) return;
  el("login-username").value = username;
  el("login-password").value = "Katering2026!";
  el("login-username").focus();
};

window.fillAiPrompt = function (text) {
  if (!el("ai-cerita")) return;
  el("ai-cerita").value = text;
  el("ai-cerita").focus();
};

window.searchSampleHistory = function (hp) {
  if (!el("history-hp") || !el("history-form")) return;
  el("history-hp").value = hp;
  el("history-form").dispatchEvent(new Event("submit"));
};

function updateStats() {
  if (!el("stat-kitchen")) return;
  const activeMenus = state.menus.filter((m) => m.is_active).length;
  const baruCount = state.kitchen.filter((o) => o.status === "Baru").length;
  const dikirimCount = state.orders.filter((o) => o.status === "Dikirim").length;

  el("stat-kitchen").textContent = state.kitchen.length;
  el("tab-kitchen-count").textContent = state.kitchen.length;
  el("stat-baru").textContent = baruCount;
  el("stat-menus").textContent = activeMenus;
  el("stat-dikirim").textContent = dikirimCount;
}

async function apiFetch(url, options = {}) {
  const opts = {
    headers: {
      "Content-Type": "application/json",
      "Accept": "application/json",
      ...(options.headers || {}),
    },
    credentials: "same-origin",
    ...options,
  };
  const res = await fetch(url, opts);
  const data = await res.json().catch(() => ({ success: false, message: "Respons server tidak valid." }));
  if (res.status === 401 && document.body.dataset.page) {
    window.location.href = "/login";
  }
  return { ok: res.ok, status: res.status, data };
}

async function loadMenus() {
  const { ok, data } = await apiFetch("/api/menus");
  if (!ok || !data.success) return;
  state.menus = data.data || [];
  renderMenusTable();
  renderActiveMenuSelect();
  updateStats();
}

function renderActiveMenuSelect() {
  const select = el("order-menu");
  if (!select) return;
  const currentVal = select.value;
  const activeMenus = state.menus.filter((m) => m.is_active);
  select.innerHTML = activeMenus
    .map((m) => `<option value="${m.id}">${escapeHtml(m.nama)} (${escapeHtml(m.kategori)}) - ${formatRupiah(m.harga_per_porsi)}</option>`)
    .join("");

  if (currentVal && activeMenus.some((m) => String(m.id) === String(currentVal))) {
    select.value = currentVal;
  }
  updateOrderTotalPreview();
}

function updateOrderTotalPreview() {
  const menuEl = el("order-menu");
  if (!menuEl) return;
  const menuId = Number(menuEl.value);
  const porsi = Number(el("order-porsi").value || 0);
  const menu = state.menus.find((m) => m.id === menuId);
  if (menu) {
    el("order-total-preview").textContent = formatRupiah(menu.harga_per_porsi * porsi);
    el("order-menu-info").textContent = menu.alergen
      ? `⚠️ Perhatian alergen: ${menu.alergen}`
      : "✅ Tidak ada catatan alergen khusus.";
  } else {
    el("order-total-preview").textContent = "Rp 0";
    el("order-menu-info").textContent = "";
  }
}

function renderMenusTable() {
  const tbody = el("menus-tbody");
  if (!tbody) return;
  if (state.menus.length === 0) {
    tbody.innerHTML = `<tr><td colspan="6" class="muted">Belum ada menu.</td></tr>`;
    return;
  }
  tbody.innerHTML = state.menus
    .map((m) => {
      const statusHtml = m.is_active
        ? `<span class="badge badge-dikirim">Aktif</span>`
        : `<span class="badge badge-nonaktif">Nonaktif</span>`;
      const toggleLabel = m.is_active ? "Nonaktifkan" : "Aktifkan";
      return `
        <tr>
          <td>
            <strong>${escapeHtml(m.nama)}</strong>
            ${m.deskripsi ? `<div class="muted" style="margin:0;font-size:0.82rem">${escapeHtml(m.deskripsi)}</div>` : ""}
          </td>
          <td>${escapeHtml(m.kategori)}</td>
          <td><strong>${formatRupiah(m.harga_per_porsi)}</strong></td>
          <td>${m.alergen ? `<span class="badge badge-alergen">${escapeHtml(m.alergen)}</span>` : "-"}</td>
          <td>${statusHtml}</td>
          <td class="inline-controls">
            <button type="button" class="btn btn-outline btn-sm" onclick="editMenu(${m.id})">Edit</button>
            <button type="button" class="btn btn-outline btn-sm" onclick="toggleMenu(${m.id}, ${!m.is_active})">${toggleLabel}</button>
          </td>
        </tr>
      `;
    })
    .join("");
}

window.editMenu = function (id) {
  const m = state.menus.find((x) => x.id === id);
  if (!m || !el("menu-form")) return;
  el("menu-form-title").textContent = "Edit Menu";
  el("menu-id").value = m.id;
  el("menu-nama").value = m.nama;
  el("menu-kategori").value = m.kategori;
  el("menu-harga").value = m.harga_per_porsi;
  el("menu-alergen").value = m.alergen;
  el("menu-deskripsi").value = m.deskripsi;
  el("btn-menu-cancel").hidden = false;
  window.scrollTo({ top: 0, behavior: "smooth" });
};

window.toggleMenu = async function (id, isActive) {
  const { ok, data } = await apiFetch(`/api/menus/${id}/status`, {
    method: "PATCH",
    body: JSON.stringify({ is_active: isActive }),
  });
  if (ok && data.success) {
    showToast(data.message, "ok");
    await loadMenus();
  } else {
    showToast(data.message || "Gagal mengubah status menu.", "danger");
  }
};

function resetMenuForm() {
  if (!el("menu-form")) return;
  el("menu-form-title").textContent = "Tambah Menu Baru";
  el("menu-form").reset();
  el("menu-id").value = "";
  el("btn-menu-cancel").hidden = true;
}

async function loadKitchen() {
  const { ok, data } = await apiFetch("/api/kitchen");
  if (!ok || !data.success) return;
  state.kitchen = data.data || [];
  updateStats();
  const container = el("kitchen-list");
  if (!container) return;

  if (state.kitchen.length === 0) {
    container.innerHTML = `<div class="card muted">Tidak ada pesanan aktif yang perlu dimasak saat ini.</div>`;
    return;
  }

  container.innerHTML = state.kitchen
    .map((o) => {
      const nextBtn = o.status === "Baru"
        ? `<button type="button" class="btn btn-secondary btn-sm" onclick="updateOrderStatus(${o.id}, 'Dimasak')">🍳 Mulai Masak</button>`
        : `<button type="button" class="btn btn-primary btn-sm" onclick="updateOrderStatus(${o.id}, 'Dikirim')">🚚 Tandai Dikirim</button>`;
      return `
        <article class="kitchen-card status-${o.status.toLowerCase()}">
          <div class="section-head" style="margin:0">
            <span style="font-size:0.85rem;font-weight:700;color:var(--brand-dark)">📅 ${escapeHtml(o.tanggal_acara)}</span>
            ${statusBadge(o.status)}
          </div>
          <div style="font-size:1.02rem"><strong>${escapeHtml(o.menu_nama)}</strong> · ${o.jumlah_porsi} porsi</div>
          ${o.menu_alergen ? `<div><span class="badge badge-alergen">⚠️ Alergen: ${escapeHtml(o.menu_alergen)}</span></div>` : ""}
          <div class="muted" style="margin:0">👤 ${escapeHtml(o.nama_pemesan)} (${escapeHtml(o.no_hp)})</div>
          <div class="muted" style="margin:0">📍 ${escapeHtml(o.alamat_antar)}</div>
          ${o.catatan ? `<div class="muted" style="margin:0">📝 ${escapeHtml(o.catatan)}</div>` : ""}
          <div class="inline-controls" style="margin-top:0.4rem">
            ${nextBtn}
            <button type="button" class="btn btn-outline btn-sm" onclick="updateOrderStatus(${o.id}, 'Batal')">Batalkan</button>
          </div>
        </article>
      `;
    })
    .join("");
}

async function loadOrders() {
  const filterEl = el("filter-order-status");
  const status = filterEl ? filterEl.value : "";
  const url = status ? `/api/orders?status=${encodeURIComponent(status)}` : "/api/orders";
  const { ok, data } = await apiFetch(url);
  if (!ok || !data.success) return;
  state.orders = data.data || [];
  updateStats();
  const tbody = el("orders-tbody");
  if (!tbody) return;

  if (state.orders.length === 0) {
    tbody.innerHTML = `<tr><td colspan="6" class="muted">Belum ada pesanan.</td></tr>`;
    return;
  }

  tbody.innerHTML = state.orders
    .map((o) => {
      const options = ["Baru", "Dimasak", "Dikirim", "Batal"]
        .map((st) => `<option value="${st}" ${o.status === st ? "selected" : ""}>${st}</option>`)
        .join("");
      return `
        <tr>
          <td><strong>${escapeHtml(o.tanggal_acara)}</strong></td>
          <td>
            <strong>${escapeHtml(o.nama_pemesan)}</strong>
            <div class="muted" style="margin:0;font-size:0.82rem">${escapeHtml(o.no_hp)}</div>
          </td>
          <td>
            ${escapeHtml(o.menu_nama)} ${!o.menu_aktif ? '<span class="badge badge-nonaktif">Nonaktif</span>' : ""}
            <div class="muted" style="margin:0;font-size:0.82rem">${o.jumlah_porsi} porsi</div>
          </td>
          <td>${escapeHtml(o.alamat_antar)}</td>
          <td><strong>${formatRupiah(o.total_harga)}</strong></td>
          <td>
            <select aria-label="Ubah status pesanan" onchange="updateOrderStatus(${o.id}, this.value)">
              ${options}
            </select>
          </td>
        </tr>
      `;
    })
    .join("");
}

window.updateOrderStatus = async function (id, status) {
  const { ok, data } = await apiFetch(`/api/orders/${id}/status`, {
    method: "PATCH",
    body: JSON.stringify({ status }),
  });
  if (ok && data.success) {
    showToast(data.message, "ok");
    await Promise.all([loadKitchen(), loadOrders()]);
  } else {
    showToast(data.message || "Gagal memperbarui status.", "danger");
  }
};

window.pickRecommendedMenu = function (menuId) {
  if (!el("order-menu")) return;
  el("order-menu").value = String(menuId);
  updateOrderTotalPreview();
  showToast("Menu dari saran AI dipilih ke form pesanan. Periksa alergen sebelum menyimpan.", "ok");
};

// Login Page
if (el("login-form")) {
  el("login-form").addEventListener("submit", async (e) => {
    e.preventDefault();
    el("login-error").hidden = true;
    const username = el("login-username").value.trim();
    const password = el("login-password").value;

    const { ok, data } = await apiFetch("/api/login", {
      method: "POST",
      body: JSON.stringify({ username, password }),
    });

    if (ok && data.success) {
      window.location.href = "/dapur";
    } else {
      el("login-error").textContent = data.message || "Login gagal.";
      el("login-error").hidden = false;
    }
  });
}

// Authenticated Layout
if (el("btn-logout")) {
  el("btn-logout").addEventListener("click", async () => {
    await apiFetch("/api/logout", { method: "POST" });
    window.location.href = "/login";
  });
}

if (el("btn-refresh-kitchen")) {
  el("btn-refresh-kitchen").addEventListener("click", loadKitchen);
}

if (el("filter-order-status")) {
  el("filter-order-status").addEventListener("change", loadOrders);
}

if (el("order-menu")) {
  el("order-menu").addEventListener("change", updateOrderTotalPreview);
}

if (el("order-porsi")) {
  el("order-porsi").addEventListener("input", updateOrderTotalPreview);
}

if (el("order-tanggal")) {
  el("order-tanggal").value = new Date().toISOString().slice(0, 10);
}

if (el("order-form")) {
  el("order-form").addEventListener("submit", async (e) => {
    e.preventDefault();
    const payload = {
      nama_pemesan: el("order-nama").value.trim(),
      no_hp: el("order-hp").value.trim(),
      tanggal_acara: el("order-tanggal").value,
      menu_id: Number(el("order-menu").value),
      jumlah_porsi: Number(el("order-porsi").value),
      alamat_antar: el("order-alamat").value.trim(),
      catatan: el("order-catatan").value.trim(),
    };

    const { ok, data } = await apiFetch("/api/orders", {
      method: "POST",
      body: JSON.stringify(payload),
    });

    if (ok && data.success) {
      showToast("Pesanan berhasil disimpan!", "ok");
      el("order-form").reset();
      el("order-tanggal").value = new Date().toISOString().slice(0, 10);
      el("order-porsi").value = "20";
      updateOrderTotalPreview();
      await Promise.all([loadKitchen(), loadOrders()]);
    } else {
      showToast(data.message || "Gagal menyimpan pesanan.", "danger");
    }
  });
}

if (el("ai-form")) {
  el("ai-form").addEventListener("submit", async (e) => {
    e.preventDefault();
    const btn = el("btn-ai-submit");
    const statusBox = el("ai-status");
    const resultsBox = el("ai-results");

    btn.disabled = true;
    btn.textContent = "⏳ Meminta saran AI...";
    statusBox.hidden = true;
    resultsBox.innerHTML = "";

    const { ok, data } = await apiFetch("/api/ai/recommend", {
      method: "POST",
      body: JSON.stringify({ cerita_acara: el("ai-cerita").value.trim() }),
    });

    btn.disabled = false;
    btn.textContent = "✨ Minta Saran AI";

    if (!ok || !data.success) {
      statusBox.className = "alert alert-warn";
      statusBox.textContent = data.message || "AI gagal merespons. Silakan pilih menu secara manual di formulir pesanan.";
      statusBox.hidden = false;
      return;
    }

    const res = data.data;
    const alergenInfo = res.alergen_terdeteksi.length
      ? `Alergen dihindari: ${res.alergen_terdeteksi.join(", ")}. `
      : "Tidak ada alergen spesifik terdeteksi. ";
    statusBox.className = "alert alert-ok";
    statusBox.textContent = `${alergenInfo}${res.catatan_keamanan}`;
    statusBox.hidden = false;

    if (res.rekomendasi.length === 0) {
      resultsBox.innerHTML = `<div class="alert alert-warn">Tidak ada rekomendasi AI yang lolos filter keamanan alergen. Silakan pilih menu secara manual.</div>`;
      return;
    }

    resultsBox.innerHTML = res.rekomendasi
      .map((item) => `
        <div class="ai-rec-card">
          <div class="section-head" style="margin:0">
            <strong>${escapeHtml(item.nama)}</strong>
            <span style="font-weight:700;color:var(--brand-dark)">${formatRupiah(item.harga_per_porsi)}/porsi</span>
          </div>
          <div class="muted" style="margin:0;font-size:0.82rem">${escapeHtml(item.kategori)} · Alergen: ${escapeHtml(item.alergen || "tidak ada")}</div>
          <div style="font-size:0.88rem">${escapeHtml(item.alasan)}</div>
          <div>
            <button type="button" class="btn btn-ai btn-sm" onclick="pickRecommendedMenu(${item.menu_id})">Pilih Menu Ini</button>
          </div>
        </div>
      `)
      .join("");
  });
}

if (el("menu-form")) {
  el("menu-form").addEventListener("submit", async (e) => {
    e.preventDefault();
    const id = el("menu-id").value;
    const payload = {
      nama: el("menu-nama").value.trim(),
      kategori: el("menu-kategori").value,
      harga_per_porsi: Number(el("menu-harga").value),
      alergen: el("menu-alergen").value.trim(),
      deskripsi: el("menu-deskripsi").value.trim(),
    };

    const url = id ? `/api/menus/${id}` : "/api/menus";
    const { ok, data } = await apiFetch(url, {
      method: id ? "PUT" : "POST",
      body: JSON.stringify(payload),
    });

    if (ok && data.success) {
      showToast(data.message, "ok");
      resetMenuForm();
      await loadMenus();
    } else {
      showToast(data.message || "Gagal menyimpan menu.", "danger");
    }
  });
}

if (el("btn-menu-cancel")) {
  el("btn-menu-cancel").addEventListener("click", resetMenuForm);
}

if (el("history-form")) {
  el("history-form").addEventListener("submit", async (e) => {
    e.preventDefault();
    const hp = el("history-hp").value.trim();
    const { ok, data } = await apiFetch(`/api/history?no_hp=${encodeURIComponent(hp)}`);
    const tbody = el("history-tbody");

    if (!ok || !data.success) {
      showToast(data.message || "Gagal mencari riwayat.", "danger");
      return;
    }

    el("history-summary").textContent = `Ditemukan ${data.total} riwayat pesanan untuk nomor "${data.query}".`;
    if (data.data.length === 0) {
      tbody.innerHTML = `<tr><td colspan="6" class="muted">Tidak ada riwayat untuk nomor HP tersebut.</td></tr>`;
      return;
    }

    tbody.innerHTML = data.data
      .map((o) => `
        <tr>
          <td><strong>${escapeHtml(o.tanggal_acara)}</strong></td>
          <td>
            <strong>${escapeHtml(o.nama_pemesan)}</strong>
            <div class="muted" style="margin:0;font-size:0.82rem">${escapeHtml(o.no_hp)}</div>
          </td>
          <td>
            ${escapeHtml(o.menu_nama)}
            ${!o.menu_aktif ? '<span class="badge badge-nonaktif">Menu Nonaktif</span>' : ""}
          </td>
          <td>${o.jumlah_porsi}</td>
          <td><strong>${formatRupiah(o.total_harga)}</strong></td>
          <td>${statusBadge(o.status)}</td>
        </tr>
      `)
      .join("");
  });
}

// Muat data dashboard saat berada di halaman terproteksi
if (document.body.dataset.page) {
  Promise.all([loadMenus(), loadKitchen(), loadOrders()]);
}

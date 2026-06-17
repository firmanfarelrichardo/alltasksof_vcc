/**
 * Floating Chat Widget — Horizontal Layout
 * Left: consultation list | Right: chat area
 */
(function () {
  'use strict';

  const POLL_INTERVAL = 5000;

  /* ── DOM refs ── */
  const fab         = document.getElementById('cw-fab');
  const panel       = document.getElementById('cw-panel');
  const badge       = document.getElementById('cw-badge');
  const closeBtn    = document.getElementById('cw-close');
  const listView    = document.getElementById('cw-list-view');
  const placeholder = document.getElementById('cw-placeholder');
  const chatView    = document.getElementById('cw-chat-view');

  if (!fab || !panel) return;

  /* ── State ── */
  const apiBase    = fab.dataset.apiBase.replace(/\/$/, '');
  const csrfToken  = fab.dataset.csrf;
  const currentUid = Number(fab.dataset.uid || 0);

  let isOpen       = false;
  let activeId     = null;
  let lastMsgId    = 0;
  let pollingTimer = null;
  let canSend      = false;
  let activeItem   = null; // currently highlighted list item

  /* ── URL helpers ── */
  function consultationsUrl()  { return apiBase + '/chat/active-consultations'; }
  function messagesUrl(id)     { return apiBase + '/consultations/' + id + '/messages'; }

  /* ── DOM helpers ── */
  function el(tag, cls, text) {
    const e = document.createElement(tag);
    if (cls)  e.className   = cls;
    if (text) e.textContent = text;
    return e;
  }

  /* ── Panel open / close ── */
  function openPanel() {
    isOpen = true;
    panel.classList.add('is-open');
    fab.setAttribute('aria-expanded', 'true');
    loadConsultations();
  }

  function closePanel() {
    isOpen = false;
    panel.classList.remove('is-open');
    fab.setAttribute('aria-expanded', 'false');
    stopPolling();
    activeId   = null;
    activeItem = null;
  }

  fab.addEventListener('click', function () {
    isOpen ? closePanel() : openPanel();
  });

  closeBtn.addEventListener('click', closePanel);

  document.addEventListener('click', function (e) {
    if (isOpen && !panel.contains(e.target) && e.target !== fab && !fab.contains(e.target)) {
      closePanel();
    }
  });

  /* ── Load consultation list ── */
  async function loadConsultations() {
    listView.innerHTML = '<p class="cw-loading">Memuat...</p>';

    try {
      const res  = await fetch(consultationsUrl(), { headers: { Accept: 'application/json' } });
      const data = await res.json();

      if (!data.success || !data.data.length) {
        listView.innerHTML = '<p class="cw-empty">Tidak ada konsultasi aktif.</p>';
        badge.hidden = true;
        return;
      }

      renderList(data.data);
      badge.textContent = data.data.length;
      badge.hidden = false;

    } catch {
      listView.innerHTML = '<p class="cw-empty">Gagal memuat data.</p>';
    }
  }

  function renderList(items) {
    listView.innerHTML = '';

    items.forEach(function (item) {
      const btn = el('button', 'cw-item');
      btn.type  = 'button';

      const name = el('div', 'cw-item-name');
      name.textContent = item.user_name
        ? item.user_name + ' — ' + item.sub_service_name
        : item.sub_service_name;

      const sub = el('div', 'cw-item-sub', item.category_name);

      btn.appendChild(name);
      btn.appendChild(sub);

      btn.addEventListener('click', function () {
        // Highlight active item
        if (activeItem) activeItem.classList.remove('is-active');
        activeItem = btn;
        btn.classList.add('is-active');

        openChat(item);
      });

      listView.appendChild(btn);
    });
  }

  /* ── Show / hide right-column views ── */
  function showPlaceholder() {
    placeholder.hidden = false;
    chatView.hidden    = true;
    chatView.style.display = '';
  }

  function showChatView() {
    placeholder.hidden = true;
    chatView.hidden    = false;
    // Use flex column layout for chat contents
    chatView.style.display = 'contents';
  }

  /* ── Open chat for a consultation ── */
  function openChat(item) {
    stopPolling();
    activeId  = item.id;
    lastMsgId = 0;
    canSend   = false;

    showChatView();

    // Update header
    const titleEl  = document.getElementById('cw-chat-title');
    const statusEl = document.getElementById('cw-chat-status');
    if (titleEl) {
      titleEl.textContent = item.user_name
        ? item.user_name + ' — ' + item.sub_service_name
        : item.sub_service_name;
    }
    if (statusEl) {
      statusEl.textContent = item.status === 'active' ? 'Aktif' : 'Selesai';
      statusEl.className   = 'cw-chat-status ' + (item.status === 'active' ? 'active' : 'closed');
    }

    // Reset messages
    const msgsEl = document.getElementById('cw-messages');
    if (msgsEl) msgsEl.innerHTML = '<p class="cw-msg-empty">Memuat pesan...</p>';

    // Reset composer
    const textarea = document.getElementById('cw-textarea');
    const sendBtn  = document.getElementById('cw-send-btn');
    const notice   = document.getElementById('cw-chat-notice');
    if (textarea) { textarea.value = ''; textarea.disabled = true; }
    if (sendBtn)  sendBtn.disabled = true;
    if (notice)   notice.textContent = '';

    // Load and start polling
    fetchMessages().catch(function () {
      const msgsEl = document.getElementById('cw-messages');
      if (msgsEl) msgsEl.innerHTML = '<p class="cw-msg-empty">Gagal memuat pesan.</p>';
    });
    startPolling();
  }

  /* ── Fetch messages ── */
  async function fetchMessages() {
    if (!activeId) return;

    const url  = messagesUrl(activeId) + (lastMsgId > 0 ? '?after_id=' + lastMsgId : '');
    const res  = await fetch(url, { headers: { Accept: 'application/json' } });
    const data = await res.json();

    if (!data.success) { stopPolling(); return; }

    const { messages, last_message_id, can_send, consultation_status } = data.data;

    // Clear loading state on first load
    if (lastMsgId === 0) {
      const msgsEl = document.getElementById('cw-messages');
      if (msgsEl) msgsEl.innerHTML = '';
    }

    messages.forEach(appendMessage);
    lastMsgId = last_message_id || lastMsgId;
    canSend   = Boolean(can_send);

    updateComposer(canSend, consultation_status);

    if (!canSend && consultation_status !== 'active') stopPolling();
  }

  function appendMessage(msg) {
    const msgsEl = document.getElementById('cw-messages');
    if (!msgsEl) return;

    const empty = msgsEl.querySelector('.cw-msg-empty');
    if (empty) empty.remove();

    const isOwn = Number(msg.sender_id) === currentUid;
    const wrap  = el('div', 'cw-msg ' + (isOwn ? 'is-own' : 'is-other'));
    const meta  = el('div', 'cw-msg-meta', msg.sender_name);
    const bbl   = el('div', 'cw-msg-bubble', msg.message);

    wrap.appendChild(meta);
    wrap.appendChild(bbl);
    msgsEl.appendChild(wrap);
    msgsEl.scrollTop = msgsEl.scrollHeight;
  }

  function updateComposer(sendable, consultStatus) {
    const textarea = document.getElementById('cw-textarea');
    const sendBtn  = document.getElementById('cw-send-btn');
    const readonly = document.getElementById('cw-readonly-notice');

    if (textarea) textarea.disabled = !sendable;
    if (sendBtn)  sendBtn.disabled  = !sendable;

    if (!sendable && readonly) {
      readonly.hidden      = false;
      readonly.textContent = consultStatus === 'closed'
        ? 'Konsultasi selesai. Chat hanya dapat dibaca.'
        : 'Chat tersedia setelah pembayaran dikonfirmasi.';
    } else if (readonly) {
      readonly.hidden = true;
    }
  }

  /* ── Send message ── */
  const sendForm = document.getElementById('cw-send-form');
  if (sendForm) {
    sendForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      if (!activeId || !canSend) return;

      const textarea = document.getElementById('cw-textarea');
      const notice   = document.getElementById('cw-chat-notice');
      if (!textarea) return;

      const message = textarea.value.trim();
      if (!message) { if (notice) notice.textContent = 'Pesan wajib diisi.'; return; }
      if (message.length > 3000) { if (notice) notice.textContent = 'Pesan maksimal 3000 karakter.'; return; }

      const sendBtn = document.getElementById('cw-send-btn');
      if (sendBtn) sendBtn.disabled = true;

      try {
        const res = await fetch(messagesUrl(activeId), {
          method:  'POST',
          headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
          body:    JSON.stringify({ message }),
        });
        const data = await res.json();

        if (!data.success) { if (notice) notice.textContent = data.message || 'Gagal kirim pesan.'; return; }

        textarea.value = '';
        if (notice) notice.textContent = '';
        await fetchMessages();

      } catch {
        if (notice) notice.textContent = 'Gagal mengirim pesan.';
      } finally {
        if (sendBtn && canSend) sendBtn.disabled = false;
      }
    });
  }

  /* ── Polling ── */
  function startPolling() {
    stopPolling();
    pollingTimer = setInterval(function () {
      if (!activeId) return;
      fetchMessages().catch(function () {});
    }, POLL_INTERVAL);
  }

  function stopPolling() {
    if (pollingTimer) { clearInterval(pollingTimer); pollingTimer = null; }
  }

  window.addEventListener('beforeunload', stopPolling);

  /* ── Initial state: show placeholder ── */
  showPlaceholder();

})();

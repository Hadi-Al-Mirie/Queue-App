/* global Echo, axios */
(function () {
    // --- helpers ---------------------------------------------------------------
    const csrf =
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content") || "";
    const authId = Number(
        document
            .querySelector('meta[name="user-id"]')
            ?.getAttribute("content") || 0
    );

    const listEl = document.getElementById("message-list");
    const currentConversationId = listEl?.dataset?.conversationId
        ? Number(listEl.dataset.conversationId)
        : null;
    const markReadUrl = listEl?.dataset?.markReadUrl || null;
    const isGroup = (listEl?.dataset?.isGroup ?? "0") === "1";

    // Read receipts state: user_id => last_read_message_id
    const readMap = Object.assign({}, window.__readMap || {});

    function esc(s) {
        return (s ?? "")
            .toString()
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
    function isNearBottom(el, threshold = 100) {
        if (!el) return true;
        return el.scrollHeight - el.scrollTop - el.clientHeight < threshold;
    }
    function scrollToBottom(el) {
        if (!el) return;
        el.scrollTop = el.scrollHeight;
    }

    // ---------- READ TICKS (per-message) ----------
    function othersMaxReadId() {
        let max = 0;
        for (const [uid, last] of Object.entries(readMap)) {
            const u = Number(uid);
            const v = Number(last ?? 0);
            if (u !== authId && v > max) max = v;
        }
        return max; // 0 means "nobody has read anything yet"
    }

    function updateAllTickStates() {
        if (!listEl) return;
        const threshold = othersMaxReadId(); // mark ✓✓ for my messages with id <= threshold

        // Hide all second ticks by default
        listEl
            .querySelectorAll(".ticks .tick-2")
            .forEach((el) => el.classList.add("d-none"));

        if (threshold <= 0) return;

        // Show ✓✓ on all my messages read by any other participant
        listEl
            .querySelectorAll(`.msg-row[data-sender-id="${authId}"] .ticks`)
            .forEach((group) => {
                const msgId = Number(group.getAttribute("data-ticks-for") || 0);
                if (msgId && msgId <= threshold) {
                    const second = group.querySelector(".tick-2");
                    if (second) second.classList.remove("d-none");
                }
            });
    }

    // ---------- BUILD HTML FOR NEW MESSAGES ----------
    function messageHtml(m) {
        const isMe = Number(m?.sender?.id) === authId;
        const time = m?.created_at
            ? new Date(m.created_at).toLocaleTimeString([], {
                  hour: "2-digit",
                  minute: "2-digit",
              })
            : "";
        const body = esc(m?.body ?? "");

        const actions =
            isMe && m?.id
                ? `<div class="msg-actions">
           <button type="button" class="icon-btn js-edit-msg" data-id="${m.id}" title="Edit" aria-label="Edit">
             <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
               <path d="M12.146 2.146a.5.5 0 0 1 .708 0l1 1a.5.5 0 0 1 0 .708l-7.5 7.5L5 12l.646-1.354 7.5-7.5z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
               <path d="M11.5 3.5l1 1" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
               <path d="M4.5 12.5L3 13l.5-1.5L4.5 12.5z" stroke="currentColor" stroke-width="1"/>
             </svg>
           </button>
           <button type="button" class="icon-btn text-danger js-delete-msg" data-id="${m.id}" title="Delete" aria-label="Delete">
             <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
               <path d="M2.5 4.5h11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
               <path d="M6 4.5v-1A1.5 1.5 0 0 1 7.5 2h1A1.5 1.5 0 0 1 10 3.5v1" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
               <path d="M5.5 6.5v6M8 6.5v6m2.5-6v6" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
               <rect x="3.5" y="4.5" width="9" height="9" rx="1.2" stroke="currentColor" stroke-width="1.2"/>
             </svg>
           </button>
         </div>`
                : "";

        const ticks =
            isMe && m?.id
                ? `<span class="ticks" data-ticks-for="${m.id}">
           <svg class="tick tick-1" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8l3 3 7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
           <svg class="tick tick-2 d-none" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M1.8 8.5l3 3 6.2-6.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
         </span>`
                : "";

        return `
      <div class="msg-row d-flex mb-2 ${
          isMe ? "justify-content-end" : ""
      }" data-message-id="${m?.id ?? ""}" data-sender-id="${
            m?.sender?.id ?? ""
        }">
        <div class="msg ${isMe ? "me" : "other"}">
          ${isMe ? actions : ""}
          ${
              !isMe
                  ? `<div class="meta mb-1"><strong>${esc(
                        m?.sender?.name ?? "User"
                    )}</strong></div>`
                  : ""
          }
          <div class="content">${body.replaceAll("\n", "<br>")}</div>
          <div class="status-row small text-muted mt-1 d-flex align-items-center ${
              isMe ? "justify-content-between" : "justify-content-start gap-2"
          }">
            <span class="time" title="${esc(m?.created_at ?? "")}">${esc(
            time
        )}</span>
            ${ticks}
          </div>
        </div>
      </div>
    `;
    }

    // ---------- DOM mutators ----------
    function appendMessage(m) {
        if (!listEl) return;
        const atBottom = isNearBottom(listEl);
        const wrapper = document.createElement("div");
        wrapper.innerHTML = messageHtml(m);
        const node = wrapper.firstElementChild;
        listEl.appendChild(node);

        // Re-evaluate ticks (new message might now be <= threshold or not)
        updateAllTickStates();

        if (atBottom) scrollToBottom(listEl);
    }

    function updateMessage(m) {
        if (!listEl || !m?.id) return;
        const el = listEl.querySelector(`[data-message-id="${m.id}"] .content`);
        if (el) el.innerHTML = esc(m.body ?? "").replaceAll("\n", "<br>");
    }

    function removeMessage(id) {
        if (!listEl || !id) return;
        const row = listEl.querySelector(`[data-message-id="${id}"]`);
        if (row) row.remove();
        updateAllTickStates();
    }

    function markRead() {
        if (!markReadUrl) return;
        axios.post(markReadUrl).catch(() => {});
    }

    function toastFromEvent(e) {
        if (window.ToastManager) {
            window.ToastManager.push({
                sender_name: e?.sender_name ?? "New message",
                excerpt: e?.excerpt ?? "",
                conversation_id: e?.conversation_id ?? null,
                message_id: e?.message?.id ?? null,
            });
        }
    }

    // ---------- send / edit / delete ----------
    async function sendMessage(form) {
        const textarea = form.querySelector('textarea[name="body"]');
        const body = (textarea?.value ?? "").trim();
        if (!body) return;

        try {
            form.querySelector('button[type="submit"]').disabled = true;
            const url = form.getAttribute("action");
            const { data } = await axios.post(
                url,
                { body },
                {
                    headers: {
                        "X-CSRF-TOKEN": csrf,
                        Accept: "application/json",
                    },
                }
            );
            if (data?.message) {
                appendMessage(data.message);
                textarea.value = "";
                textarea.style.height = "auto";
                scrollToBottom(listEl);
                markRead();
            }
        } catch (err) {
            console.error(err);
            alert("Failed to send the message. Please try again.");
        } finally {
            form.querySelector('button[type="submit"]').disabled = false;
        }
    }

    function startEdit(id) {
        const row = listEl?.querySelector(`[data-message-id="${id}"]`);
        if (!row) return;
        const content = row.querySelector(".content");
        if (!content) return;

        const originalHtml = content.innerHTML;
        const originalText = content.textContent;

        const ta = document.createElement("textarea");
        ta.className = "form-control form-control-sm";
        ta.value = originalText;
        ta.rows = Math.min(6, Math.max(2, originalText.split("\n").length));

        const controls = document.createElement("div");
        controls.className = "d-flex gap-2 mt-2";
        const saveBtn = document.createElement("button");
        saveBtn.className = "btn btn-primary btn-sm";
        saveBtn.textContent = "Save";
        const cancelBtn = document.createElement("button");
        cancelBtn.className = "btn btn-outline-secondary btn-sm";
        cancelBtn.textContent = "Cancel";

        content.innerHTML = "";
        content.appendChild(ta);
        content.appendChild(controls);
        controls.appendChild(saveBtn);
        controls.appendChild(cancelBtn);
        ta.focus();

        cancelBtn.addEventListener("click", (e) => {
            e.preventDefault();
            content.innerHTML = originalHtml;
        });

        saveBtn.addEventListener("click", async (e) => {
            e.preventDefault();
            const body = ta.value.trim();
            if (!body) return;
            try {
                saveBtn.disabled = true;
                await axios.patch(
                    `/messages/${id}`,
                    { body },
                    {
                        headers: {
                            "X-CSRF-TOKEN": csrf,
                            Accept: "application/json",
                        },
                    }
                );
                content.innerHTML = body.replaceAll("\n", "<br>");
            } catch (err) {
                console.error(err);
                alert("Failed to update message.");
            } finally {
                saveBtn.disabled = false;
            }
        });
    }

    // wire composer & actions
    const composerForm = document.getElementById("composer-form");
    if (composerForm && currentConversationId) {
        composerForm.addEventListener("submit", (ev) => {
            ev.preventDefault();
            sendMessage(composerForm);
        });

        listEl?.addEventListener("click", async (e) => {
            const del = e.target.closest(".js-delete-msg");
            const edit = e.target.closest(".js-edit-msg");

            if (del) {
                const id = del.dataset.id;
                if (!id || !confirm("Delete this message?")) return;
                try {
                    await axios.delete(`/messages/${id}`, {
                        headers: {
                            "X-CSRF-TOKEN": csrf,
                            Accept: "application/json",
                        },
                    });
                    removeMessage(id);
                } catch (err) {
                    console.error(err);
                    alert("Failed to delete message.");
                }
            } else if (edit) {
                const id = edit.dataset.id;
                if (id) startEdit(id);
            }
        });
    }

    // ---------- Echo subscriptions ----------
    if (authId > 0 && window.Echo) {
        Echo.private(`user.${authId}`).listen(".message.created", (e) => {
            const sameThreadOpen =
                currentConversationId &&
                Number(e.conversation_id) === Number(currentConversationId) &&
                document.hasFocus();
            if (!sameThreadOpen) {
                toastFromEvent(e);
            }
        });
    }

    if (currentConversationId) {
        const channel = Echo.join(`conversation.${currentConversationId}`);

        channel
            .listen(".message.created", (e) => {
                appendMessage(e.message);
                if (document.hasFocus() && isNearBottom(listEl)) markRead();
            })
            .listen(".message.updated", (e) => updateMessage(e.message))
            .listen(".message.deleted", (e) => removeMessage(e.message_id))
            .listen(".message.read", (e) => {
                if (e?.user_id) {
                    readMap[String(e.user_id)] = e.last_read_message_id ?? null;
                    updateAllTickStates();
                }
            });

        document.addEventListener("DOMContentLoaded", () => {
            updateAllTickStates(); // initial render
        });
        window.addEventListener("focus", () => {
            if (isNearBottom(listEl)) markRead();
        });
    }
})();

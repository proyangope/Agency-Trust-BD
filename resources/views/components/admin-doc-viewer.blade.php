<div id="admin-doc-viewer-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/75 p-4 backdrop-blur-xs"
    role="dialog" aria-modal="true" aria-labelledby="admin-doc-viewer-title">
    <div id="admin-doc-viewer-panel"
        class="relative w-full max-w-4xl rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
        <div class="flex items-center justify-between gap-3 px-5 py-3.5 border-b border-slate-200 dark:border-slate-800">
            <h3 id="admin-doc-viewer-title" class="text-sm sm:text-base font-bold text-slate-900 dark:text-slate-100 truncate">
                Private Document Preview
            </h3>
            <div class="flex items-center gap-2 shrink-0">
                <a id="admin-doc-viewer-download" href="#" download
                    class="hidden px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-700">
                    Download Copy
                </a>
                <button id="admin-doc-viewer-close" type="button"
                    class="px-3 py-1.5 rounded-lg bg-slate-900 dark:bg-slate-700 text-white text-xs font-semibold hover:bg-slate-700 dark:hover:bg-slate-600">
                    Close
                </button>
            </div>
        </div>
        <div id="admin-doc-viewer-body" class="p-4 overflow-auto flex-1 bg-slate-50 dark:bg-slate-950 flex items-center justify-center min-h-[260px]">
            <p class="text-sm text-slate-500 dark:text-slate-400">Loading document...</p>
        </div>
    </div>
</div>

<script>
(function () {
    if (window.__adminDocViewerInit) return;
    window.__adminDocViewerInit = true;

    const modal = document.getElementById('admin-doc-viewer-modal');
    const titleEl = document.getElementById('admin-doc-viewer-title');
    const bodyEl = document.getElementById('admin-doc-viewer-body');
    const closeBtn = document.getElementById('admin-doc-viewer-close');
    const downloadLink = document.getElementById('admin-doc-viewer-download');
    let activeBlobUrl = null;

    if (!modal || !titleEl || !bodyEl || !closeBtn || !downloadLink) return;

    function revokeActiveBlob() {
        if (activeBlobUrl) {
            URL.revokeObjectURL(activeBlobUrl);
            activeBlobUrl = null;
        }
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        bodyEl.innerHTML = '';
        downloadLink.classList.add('hidden');
        downloadLink.removeAttribute('href');
        revokeActiveBlob();
    }

    function openModal(title) {
        revokeActiveBlob();
        titleEl.textContent = title || 'Private Document Preview';
        bodyEl.innerHTML = '<p class="text-sm text-slate-500 dark:text-slate-400">Loading document...</p>';
        downloadLink.classList.add('hidden');
        downloadLink.removeAttribute('href');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function filenameFromResponse(response, fallback) {
        const disposition = response.headers.get('Content-Disposition') || '';
        const match = disposition.match(/filename\*?=(?:UTF-8'')?"?([^";]+)"?/i);
        return match ? decodeURIComponent(match[1]) : fallback;
    }

    closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
    });

    document.addEventListener('click', async function (e) {
        const trigger = e.target.closest('a[data-admin-doc-preview]');
        if (!trigger) return;

        e.preventDefault();
        const rawUrl = trigger.getAttribute('href');
        const previewUrl = rawUrl + (rawUrl.includes('?') ? '&' : '?') + 'preview=json';
        const title = trigger.getAttribute('data-doc-title') || 'Private Document Preview';
        openModal(title);

        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 15000);

        try {
            const response = await fetch(previewUrl, {
                credentials: 'same-origin',
                signal: controller.signal,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (!response.ok) {
                bodyEl.innerHTML = '';
                const err = document.createElement('p');
                err.className = 'text-sm font-medium text-rose-600 dark:text-rose-400';
                err.textContent = 'Could not load document (HTTP ' + response.status + ').';
                bodyEl.appendChild(err);
                return;
            }

            const payload = await response.json();
            const binaryString = atob(payload.data_base64 || '');
            const bytes = new Uint8Array(binaryString.length);
            for (let i = 0; i < binaryString.length; i++) {
                bytes[i] = binaryString.charCodeAt(i);
            }

            const resolvedType = (payload.mime_type || 'application/octet-stream').toLowerCase();
            const downloadName = payload.filename || 'document';
            const blob = new Blob([bytes], { type: resolvedType });
            const blobUrl = URL.createObjectURL(blob);
            activeBlobUrl = blobUrl;

            downloadLink.href = blobUrl;
            downloadLink.download = downloadName;
            downloadLink.classList.remove('hidden');

            bodyEl.innerHTML = '';

            if (resolvedType.includes('pdf')) {
                const iframe = document.createElement('iframe');
                iframe.src = blobUrl + '#toolbar=0&navpanes=0&scrollbar=1';
                iframe.className = 'w-full h-[75vh] rounded-xl border border-slate-200 dark:border-slate-700 bg-white';
                iframe.title = title;
                bodyEl.appendChild(iframe);
            } else if (resolvedType.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = blobUrl;
                img.alt = title;
                img.className = 'max-h-[75vh] max-w-full mx-auto rounded-xl object-contain';
                bodyEl.appendChild(img);
            } else {
                const box = document.createElement('div');
                box.className = 'text-center space-y-3 p-6';
                const note = document.createElement('p');
                note.className = 'text-sm text-slate-600 dark:text-slate-300';
                note.textContent = 'Inline preview is unavailable for this file type.';
                const btn = document.createElement('a');
                btn.href = blobUrl;
                btn.download = downloadName;
                btn.className = 'inline-flex items-center px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold';
                btn.textContent = 'Download ' + downloadName;
                box.appendChild(note);
                box.appendChild(btn);
                bodyEl.appendChild(box);
            }
        } catch (err) {
            bodyEl.innerHTML = '';
            const msg = document.createElement('p');
            msg.className = 'text-sm font-medium text-rose-600 dark:text-rose-400';
            msg.textContent = err && err.name === 'AbortError'
                ? 'Loading document timed out. Please try again.'
                : 'Could not load document due to a network error. Please try again.';
            bodyEl.appendChild(msg);
        } finally {
            clearTimeout(timeoutId);
        }
    });
})();
</script>

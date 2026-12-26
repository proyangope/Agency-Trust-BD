<script>
    document.addEventListener('DOMContentLoaded', () => {
        const formatBytes = (bytes) => {
            if (!bytes || bytes < 1024) return (bytes || 0) + ' B';
            const kb = bytes / 1024;
            return kb < 1024 ? kb.toFixed(1) + ' KB' : (kb / 1024).toFixed(2) + ' MB';
        };

        const isImageFile = (file) => {
            if (file.type && file.type.startsWith('image/')) return true;
            return /\.(jpe?g|png|webp|gif)$/i.test(file.name || '');
        };

        const isPdfFile = (file) => {
            if (file.type === 'application/pdf') return true;
            return /\.pdf$/i.test(file.name || '');
        };

        // Shared centered lightbox modal for both images and PDFs
        let modalTrigger = null;
        const modal = document.createElement('div');
        modal.id = 'file-preview-lightbox';
        modal.setAttribute('role', 'dialog');
        modal.setAttribute('aria-modal', 'true');
        modal.setAttribute('aria-labelledby', 'file-preview-modal-title');
        modal.className = 'fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/75 backdrop-blur-sm p-4';

        const modalCard = document.createElement('div');
        modalCard.className = 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden';

        const modalHeader = document.createElement('div');
        modalHeader.className = 'flex items-center justify-between gap-4 px-5 py-3.5 border-b border-slate-200 dark:border-slate-800';

        const modalTitleWrap = document.createElement('div');
        modalTitleWrap.className = 'min-w-0';

        const modalTitle = document.createElement('h3');
        modalTitle.id = 'file-preview-modal-title';
        modalTitle.className = 'text-sm font-bold text-slate-900 dark:text-slate-100 truncate';

        const modalSubtitle = document.createElement('p');
        modalSubtitle.className = 'text-xs text-slate-500 dark:text-slate-400';

        modalTitleWrap.appendChild(modalTitle);
        modalTitleWrap.appendChild(modalSubtitle);

        const modalCloseBtn = document.createElement('button');
        modalCloseBtn.type = 'button';
        modalCloseBtn.setAttribute('aria-label', 'Close file preview');
        modalCloseBtn.className = 'shrink-0 inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors';
        modalCloseBtn.textContent = 'Close';

        modalHeader.appendChild(modalTitleWrap);
        modalHeader.appendChild(modalCloseBtn);

        const modalBody = document.createElement('div');
        modalBody.className = 'p-4 bg-slate-100 dark:bg-slate-950 flex items-center justify-center overflow-auto flex-1';

        const modalImg = document.createElement('img');
        modalImg.alt = 'Full-size file preview';
        modalImg.className = 'hidden max-h-[75vh] max-w-full w-auto h-auto rounded-xl object-contain shadow-sm';

        const modalFrame = document.createElement('iframe');
        modalFrame.title = 'PDF document preview';
        modalFrame.className = 'hidden w-full h-[75vh] rounded-xl border border-slate-200 dark:border-slate-800 bg-white';

        modalBody.appendChild(modalImg);
        modalBody.appendChild(modalFrame);
        modalCard.appendChild(modalHeader);
        modalCard.appendChild(modalBody);
        modal.appendChild(modalCard);
        document.body.appendChild(modal);

        const closeModal = () => {
            if (modal.classList.contains('hidden')) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modalImg.classList.add('hidden');
            modalImg.removeAttribute('src');
            modalFrame.classList.add('hidden');
            modalFrame.removeAttribute('src');
            if (modalTrigger && typeof modalTrigger.focus === 'function') {
                modalTrigger.focus();
            }
            modalTrigger = null;
        };

        const openModal = (kind, url, name, meta, triggerEl) => {
            modalTrigger = triggerEl || document.activeElement;
            modalTitle.textContent = name || 'File Preview';
            modalSubtitle.textContent = meta || '';

            if (kind === 'pdf') {
                modalImg.classList.add('hidden');
                modalImg.removeAttribute('src');
                modalFrame.src = `${url}#toolbar=0&navpanes=0&scrollbar=1`;
                modalFrame.classList.remove('hidden');
            } else {
                modalFrame.classList.add('hidden');
                modalFrame.removeAttribute('src');
                modalImg.src = url;
                modalImg.classList.remove('hidden');
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            modalCloseBtn.focus();
        };

        modalCloseBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        document.querySelectorAll('input[type="file"][data-file-preview]').forEach((input) => {
            if (input.dataset.previewInitialized === '1') return;
            input.dataset.previewInitialized = '1';

            let activeUrl = null;
            let activeKind = null;
            let activeName = '';
            let activeMeta = '';
            const slotSelector = input.dataset.previewSlot || '';
            const previewSlot = slotSelector ? document.querySelector(slotSelector) : null;

            const box = document.createElement('div');
            box.className = 'hidden mt-2 flex items-center justify-between gap-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 p-2.5 shadow-sm';
            input.insertAdjacentElement('afterend', box);

            const leftWrap = document.createElement('div');
            leftWrap.className = 'flex items-center gap-2.5 min-w-0';

            const thumbWrap = document.createElement('div');
            thumbWrap.className = 'shrink-0';

            const metaWrap = document.createElement('div');
            metaWrap.className = 'min-w-0';

            const nameEl = document.createElement('p');
            nameEl.className = 'text-xs font-semibold text-slate-800 dark:text-slate-200 truncate';

            const sizeEl = document.createElement('p');
            sizeEl.className = 'text-[11px] text-slate-500 dark:text-slate-400';

            metaWrap.appendChild(nameEl);
            metaWrap.appendChild(sizeEl);
            leftWrap.appendChild(thumbWrap);
            leftWrap.appendChild(metaWrap);

            const actionsWrap = document.createElement('div');
            actionsWrap.className = 'flex items-center gap-1.5 shrink-0';

            const previewBtn = document.createElement('button');
            previewBtn.type = 'button';
            previewBtn.textContent = 'Preview';
            previewBtn.setAttribute('aria-label', 'Preview selected file');
            previewBtn.className = 'px-2.5 py-1 rounded-lg border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-950/60 text-[11px] font-semibold text-emerald-700 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 transition-colors';

            const clearBtn = document.createElement('button');
            clearBtn.type = 'button';
            clearBtn.textContent = 'Clear';
            clearBtn.setAttribute('aria-label', 'Clear selected file');
            clearBtn.className = 'px-2.5 py-1 rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-[11px] font-semibold text-slate-700 dark:text-slate-300 hover:bg-rose-50 hover:text-rose-700 hover:border-rose-300 dark:hover:bg-rose-950/50 dark:hover:text-rose-300 transition-colors';

            actionsWrap.appendChild(previewBtn);
            actionsWrap.appendChild(clearBtn);
            box.appendChild(leftWrap);
            box.appendChild(actionsWrap);

            const triggerPreview = (triggerEl) => {
                if (!activeUrl || (activeKind !== 'image' && activeKind !== 'pdf')) return;
                openModal(activeKind, activeUrl, activeName, activeMeta, triggerEl);
            };

            previewBtn.addEventListener('click', () => triggerPreview(previewBtn));

            const resetSlot = () => {
                if (!previewSlot) return;
                const tempImg = previewSlot.querySelector('[data-temp-avatar-preview]');
                if (tempImg) tempImg.remove();

                const existingImg = previewSlot.querySelector('img');
                if (existingImg && existingImg.dataset.originalSrc !== undefined) {
                    existingImg.src = existingImg.dataset.originalSrc;
                }

                const initialsEl = previewSlot.querySelector('span[aria-hidden="true"]');
                if (initialsEl) {
                    initialsEl.classList.remove('hidden');
                }
            };

            const clearSelection = () => {
                if (activeUrl) {
                    URL.revokeObjectURL(activeUrl);
                    activeUrl = null;
                }
                activeKind = null;
                activeName = '';
                activeMeta = '';
                input.value = '';
                box.classList.add('hidden');
                thumbWrap.innerHTML = '';
                nameEl.textContent = '';
                sizeEl.textContent = '';
                resetSlot();
            };

            clearBtn.addEventListener('click', clearSelection);

            input.addEventListener('change', () => {
                if (activeUrl) {
                    URL.revokeObjectURL(activeUrl);
                    activeUrl = null;
                }

                const file = input.files && input.files[0];
                if (!file) {
                    clearSelection();
                    return;
                }

                thumbWrap.innerHTML = '';
                activeName = file.name;
                nameEl.textContent = file.name;

                if (isImageFile(file)) {
                    activeKind = 'image';
                    activeUrl = URL.createObjectURL(file);
                    activeMeta = formatBytes(file.size) + ' • Image ready';
                    sizeEl.textContent = activeMeta;
                    previewBtn.classList.remove('hidden');

                    const thumbBtn = document.createElement('button');
                    thumbBtn.type = 'button';
                    thumbBtn.title = 'Click to view full-size image';
                    thumbBtn.setAttribute('aria-label', 'Open full-size preview of ' + file.name);
                    thumbBtn.className = 'block rounded-lg overflow-hidden border border-slate-200 dark:border-slate-700 hover:ring-2 hover:ring-emerald-500 transition-shadow focus:outline-none focus:ring-2 focus:ring-emerald-500';
                    thumbBtn.addEventListener('click', () => triggerPreview(thumbBtn));

                    const thumb = document.createElement('img');
                    thumb.src = activeUrl;
                    thumb.alt = 'Selected preview';
                    thumb.className = 'h-12 w-12 object-cover bg-slate-100 dark:bg-slate-800';
                    thumbBtn.appendChild(thumb);
                    thumbWrap.appendChild(thumbBtn);

                    if (previewSlot) {
                        const existingImg = previewSlot.querySelector('img:not([data-temp-avatar-preview])');
                        if (existingImg) {
                            if (existingImg.dataset.originalSrc === undefined) {
                                existingImg.dataset.originalSrc = existingImg.getAttribute('src') || '';
                            }
                            existingImg.src = activeUrl;
                        } else {
                            const initialsEl = previewSlot.querySelector('span[aria-hidden="true"]');
                            const shape = input.dataset.previewShape === 'square' ? 'rounded-xl' : 'rounded-full';
                            const size = input.dataset.previewSize || 'h-12 w-12';
                            let tempImg = previewSlot.querySelector('[data-temp-avatar-preview]');
                            if (!tempImg) {
                                tempImg = document.createElement('img');
                                tempImg.setAttribute('data-temp-avatar-preview', '1');
                                tempImg.alt = 'Selected preview';
                                tempImg.className = `${size} ${shape} object-cover border border-slate-200 dark:border-slate-700 shrink-0 bg-white dark:bg-slate-900`;
                                previewSlot.prepend(tempImg);
                            }
                            tempImg.src = activeUrl;
                            if (initialsEl) initialsEl.classList.add('hidden');
                        }
                    }
                } else {
                    resetSlot();
                    const isPdf = isPdfFile(file);
                    activeKind = isPdf ? 'pdf' : 'other';
                    activeUrl = isPdf ? URL.createObjectURL(file) : null;
                    activeMeta = formatBytes(file.size) + (isPdf ? ' • PDF Document' : ' • Selected File');
                    sizeEl.textContent = activeMeta;
                    previewBtn.classList.toggle('hidden', !isPdf);

                    if (isPdf) {
                        const pdfBtn = document.createElement('button');
                        pdfBtn.type = 'button';
                        pdfBtn.title = 'Click to preview PDF';
                        pdfBtn.setAttribute('aria-label', 'Open PDF preview of ' + file.name);
                        pdfBtn.className = 'inline-flex h-10 w-10 items-center justify-center rounded-lg bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-[11px] font-extrabold text-rose-700 dark:text-rose-300 hover:ring-2 hover:ring-emerald-500 transition-shadow';
                        pdfBtn.textContent = 'PDF';
                        pdfBtn.addEventListener('click', () => triggerPreview(pdfBtn));
                        thumbWrap.appendChild(pdfBtn);
                    } else {
                        const badge = document.createElement('span');
                        badge.className = 'inline-flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-[11px] font-bold text-slate-600 dark:text-slate-300';
                        badge.textContent = 'FILE';
                        thumbWrap.appendChild(badge);
                    }
                }

                box.classList.remove('hidden');
            });
        });
    });
</script>

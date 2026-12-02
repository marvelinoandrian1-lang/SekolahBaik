document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('[data-login-tab]');
    const modeInput = document.querySelector('[data-login-mode]');
    const submitLabel = document.querySelector('[data-login-submit]');
    const helpText = document.querySelector('[data-login-help]');

    if (tabs.length > 0 && modeInput && submitLabel && helpText) {
        const copy = {
            student: {
                submit: 'Masuk sebagai siswa',
                help: 'Gunakan akun yang diberikan oleh sekolah.',
            },
            staff: {
                submit: 'Masuk',
                help: 'Gunakan akun guru atau petugas yang diberikan oleh sekolah.',
            },
        };

        const setMode = (mode) => {
            const selectedMode = copy[mode] ? mode : 'student';
            modeInput.value = selectedMode;
            submitLabel.textContent = copy[selectedMode].submit;
            helpText.textContent = copy[selectedMode].help;

            tabs.forEach((tab) => {
                const isActive = tab.dataset.loginTab === selectedMode;
                tab.classList.toggle('is-active', isActive);
                tab.setAttribute('aria-selected', String(isActive));
            });
        };

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => setMode(tab.dataset.loginTab));
        });

        setMode(modeInput.value);
    }

    document.querySelectorAll('[data-room-assignment]').forEach((group) => {
        const choices = group.querySelectorAll('[data-room-assignment-choice]');
        const panels = group.querySelectorAll('[data-room-assignment-panel]');

        const updateAssignmentPanels = () => {
            const selectedChoice = group.querySelector('[data-room-assignment-choice]:checked');
            const selectedMethod = selectedChoice ? selectedChoice.value : null;

            panels.forEach((panel) => {
                const isActive = panel.dataset.roomAssignmentPanel === selectedMethod;
                panel.hidden = !isActive;
                panel.querySelectorAll('select').forEach((select) => {
                    select.disabled = !isActive;
                });
            });
        };

        choices.forEach((choice) => {
            choice.addEventListener('change', updateAssignmentPanels);
        });

        updateAssignmentPanels();
    });

    if (window.jQuery && window.jQuery.fn.dataTable) {
        window.jQuery.extend(true, window.jQuery.fn.dataTable.defaults, {
            language: {
                url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/id.json',
            },
        });

        document.querySelectorAll('[data-datatable]').forEach((table) => {
            const dataTableOptions = {
                order: [],
                columnDefs: [
                    {
                        orderable: false,
                        searchable: false,
                        targets: -1,
                    },
                ],
            };

            if (document.body.dataset.userRole === 'Admin') {
                dataTableOptions.pagingType = 'simple_numbers';
                dataTableOptions.language = {
                    paginate: {
                        previous: '&lt;',
                        next: '&gt;',
                    },
                };
            }

            const dataTable = window.jQuery(table).DataTable(dataTableOptions);

            const card = table.closest('.sb-report-list-card');
            card?.querySelectorAll('[data-datatable-filter]').forEach((filter) => {
                filter.addEventListener('change', () => {
                    const column = Number(filter.dataset.datatableFilter);
                    const value = filter.value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                    dataTable.column(column).search(value ? `^${value}$` : '', true, false).draw();
                });
            });

            const dateFrom = card?.querySelector('[data-date-from]');
            const dateTo = card?.querySelector('[data-date-to]');

            if (dateFrom || dateTo) {
                window.jQuery.fn.dataTable.ext.search.push((settings, data, dataIndex) => {
                    if (settings.nTable !== table) {
                        return true;
                    }

                    const reportDate = settings.aoData[dataIndex].nTr.dataset.reportDate;

                    return (!dateFrom?.value || reportDate >= dateFrom.value)
                        && (!dateTo?.value || reportDate <= dateTo.value);
                });

                [dateFrom, dateTo].filter(Boolean).forEach((input) => {
                    input.addEventListener('change', () => dataTable.draw());
                });
            }
        });
    }

    document.querySelectorAll('[data-status-select]').forEach((select) => {
        const form = select.closest('form');
        const note = form?.querySelector('[data-status-note]');
        const photoField = form?.querySelector('[data-completion-photo-field]');
        const photoInput = photoField?.querySelector('input[type="file"]');

        if (!note) {
            return;
        }

        const syncStatusFields = () => {
            note.required = select.value === 'ditolak';

            if (photoField) {
                const canUploadCompletionPhoto = select.value === 'selesai';
                photoField.hidden = !canUploadCompletionPhoto;

                if (photoInput) {
                    photoInput.disabled = !canUploadCompletionPhoto;

                    if (!canUploadCompletionPhoto) {
                        photoInput.value = '';
                    }
                }
            }
        };

        select.addEventListener('change', syncStatusFields);
        syncStatusFields();
    });

    document.querySelectorAll('[data-room-items]').forEach((roomSelect) => {
        const form = roomSelect.closest('form');
        const itemSelect = form?.querySelector('[data-room-item-select]');
        const message = form?.querySelector('[data-room-items-message]');

        if (!itemSelect || !message) {
            return;
        }

        let latestRequest = 0;
        const loadItems = async (roomId, selectedItem = '') => {
            const requestId = ++latestRequest;
            itemSelect.replaceChildren(new Option('Memuat daftar barang...', ''));
            itemSelect.disabled = true;
            message.hidden = true;

            if (!roomId) {
                itemSelect.replaceChildren(new Option('Pilih ruangan terlebih dahulu', ''));
                message.textContent = 'Daftar barang akan muncul setelah ruangan dipilih.';
                message.hidden = false;
                return;
            }

            try {
                const url = roomSelect.dataset.itemsUrl.replace('__ROOM__', encodeURIComponent(roomId));
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });

                if (requestId !== latestRequest) {
                    return;
                }

                if (!response.ok) {
                    throw new Error('Daftar barang gagal dimuat.');
                }

                const items = await response.json();
                itemSelect.replaceChildren(new Option('Tidak memilih barang', ''));
                items.forEach((item) => {
                    itemSelect.add(new Option(`${item.name} · ${item.inventory_code}`, item.id));
                });
                itemSelect.disabled = false;
                itemSelect.value = selectedItem;
                message.textContent = items.length > 0
                    ? 'Pilih barang yang mengalami kerusakan, bila ada.'
                    : 'Belum ada barang terdaftar di ruangan ini.';
                message.hidden = false;
            } catch {
                if (requestId !== latestRequest) {
                    return;
                }

                itemSelect.replaceChildren(new Option('Daftar barang tidak tersedia', ''));
                message.textContent = 'Daftar barang gagal dimuat. Pilih kembali ruangan atau muat ulang halaman.';
                message.hidden = false;
            }
        };

        roomSelect.addEventListener('change', () => {
            delete itemSelect.dataset.oldItem;
            loadItems(roomSelect.value);
        });

        if (roomSelect.value) {
            loadItems(roomSelect.value, itemSelect.dataset.oldItem || '');
        }
    });

    document.querySelectorAll('[data-photo-input]').forEach((input) => {
        const form = input.closest('form');
        const preview = form?.querySelector('[data-photo-preview]');
        const image = form?.querySelector('[data-photo-preview-image]');
        const name = form?.querySelector('[data-photo-preview-name]');
        const size = form?.querySelector('[data-photo-preview-size]');
        const removeButton = form?.querySelector('[data-photo-remove]');
        const dropzone = input.closest('.sb-photo-dropzone');
        let previewUrl = null;

        if (!preview || !image || !name || !size || !removeButton) {
            return;
        }

        const clearPreview = () => {
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            input.value = '';
            preview.hidden = true;
        };

        input.addEventListener('change', () => {
            const file = input.files?.[0];

            if (!file) {
                clearPreview();
                return;
            }

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(file);
            image.src = previewUrl;
            name.textContent = file.name;
            size.textContent = `${(file.size / 1024).toFixed(0)} KB · Pratinjau sebelum dikirim`;
            preview.hidden = false;
        });

        removeButton.addEventListener('click', clearPreview);

        if (dropzone) {
            dropzone.addEventListener('dragover', (event) => {
                event.preventDefault();
                dropzone.classList.add('is-dragging');
            });

            dropzone.addEventListener('dragleave', () => dropzone.classList.remove('is-dragging'));
            dropzone.addEventListener('drop', (event) => {
                event.preventDefault();
                dropzone.classList.remove('is-dragging');

                const file = event.dataTransfer?.files?.[0];

                if (file) {
                    const transfer = new DataTransfer();
                    transfer.items.add(file);
                    input.files = transfer.files;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        }
    });
});

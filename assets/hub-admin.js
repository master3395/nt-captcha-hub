(function () {
    var list = document.getElementById('nt-hub-provider-list');
    var orderInput = document.getElementById('nt-provider-order');
    var form = document.getElementById('nt-captcha-hub-form');
    if (!list || !orderInput || !form) {
        return;
    }

    var dragRow = null;
    var activeModal = null;
    var activeInfo = null;
    var snapshot = null;

    function rows() {
        return Array.prototype.slice.call(list.querySelectorAll('.nt-hub-row'));
    }

    function syncOrder() {
        orderInput.value = rows().map(function (row) {
            return row.getAttribute('data-id') || '';
        }).filter(Boolean).join(',');
    }

    function moveRow(row, dir) {
        if (!row) {
            return;
        }
        if (dir < 0 && row.previousElementSibling) {
            list.insertBefore(row, row.previousElementSibling);
        } else if (dir > 0 && row.nextElementSibling) {
            list.insertBefore(row.nextElementSibling, row);
        }
        syncOrder();
    }

    list.addEventListener('dragstart', function (event) {
        var row = event.target.closest('.nt-hub-row');
        if (!row) {
            return;
        }
        dragRow = row;
        row.classList.add('is-dragging');
        if (event.dataTransfer) {
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', row.getAttribute('data-id') || '');
        }
    });

    list.addEventListener('dragend', function () {
        if (dragRow) {
            dragRow.classList.remove('is-dragging');
        }
        dragRow = null;
        syncOrder();
    });

    list.addEventListener('dragover', function (event) {
        event.preventDefault();
        var over = event.target.closest('.nt-hub-row');
        if (!dragRow || !over || over === dragRow) {
            return;
        }
        var rect = over.getBoundingClientRect();
        var before = (event.clientY - rect.top) < (rect.height / 2);
        list.insertBefore(dragRow, before ? over : over.nextElementSibling);
    });

    list.addEventListener('click', function (event) {
        var up = event.target.closest('.nt-hub-up');
        var down = event.target.closest('.nt-hub-down');
        var edit = event.target.closest('.nt-hub-edit');
        var info = event.target.closest('.nt-hub-info');
        if (up) {
            moveRow(up.closest('.nt-hub-row'), -1);
        } else if (down) {
            moveRow(down.closest('.nt-hub-row'), 1);
        } else if (edit) {
            openModal(edit.getAttribute('data-provider') || '');
        } else if (info) {
            openInfo(info.getAttribute('data-provider') || '');
        }
    });

    function modalFields(modal) {
        return Array.prototype.slice.call(modal.querySelectorAll('.nt-hub-modal-field, .nt-hub-modal-save, .nt-hub-modal-test'));
    }

    function fieldName(field) {
        var key = field.getAttribute('data-field') || '';
        if (key === 'site_key') {
            return 'provider_site_key';
        }
        if (key === 'secret') {
            return 'provider_secret';
        }
        return key;
    }

    function takeSnapshot(modal) {
        var data = {};
        modal.querySelectorAll('.nt-hub-modal-field').forEach(function (field) {
            data[field.getAttribute('data-field') || ''] = field.value;
        });
        return data;
    }

    function restoreSnapshot(modal) {
        if (!snapshot) {
            return;
        }
        modal.querySelectorAll('.nt-hub-modal-field').forEach(function (field) {
            var key = field.getAttribute('data-field') || '';
            if (Object.prototype.hasOwnProperty.call(snapshot, key)) {
                field.value = snapshot[key];
            }
        });
    }

    function setModalActive(modal, on) {
        modalFields(modal).forEach(function (field) {
            field.disabled = !on;
            if (field.classList.contains('nt-hub-modal-field')) {
                if (on) {
                    field.setAttribute('name', fieldName(field));
                } else {
                    field.removeAttribute('name');
                }
            }
        });
        var test = modal.querySelector('.nt-hub-modal-test');
        if (test) {
            if (on) {
                test.setAttribute('data-provider', modal.getAttribute('data-provider') || '');
            }
        }
    }

    function closeModal() {
        if (!activeModal) {
            return;
        }
        restoreSnapshot(activeModal);
        setModalActive(activeModal, false);
        activeModal.hidden = true;
        activeModal = null;
        snapshot = null;
        var hiddenTest = form.querySelector('input[name="test_provider"]');
        if (hiddenTest) {
            hiddenTest.parentNode.removeChild(hiddenTest);
        }
    }

    function closeInfo() {
        if (!activeInfo) {
            return;
        }
        activeInfo.hidden = true;
        activeInfo = null;
    }

    function openInfo(id) {
        closeModal();
        closeInfo();
        var modal = document.getElementById('nt-hub-info-' + id);
        if (!modal) {
            return;
        }
        modal.hidden = false;
        activeInfo = modal;
        var closeBtn = modal.querySelector('.nt-hub-info-close');
        if (closeBtn) {
            closeBtn.focus();
        }
    }

    function openModal(id) {
        closeInfo();
        closeModal();
        var modal = document.getElementById('nt-hub-modal-' + id);
        if (!modal) {
            return;
        }
        snapshot = takeSnapshot(modal);
        modal.hidden = false;
        setModalActive(modal, true);
        activeModal = modal;
        var first = modal.querySelector('.nt-hub-modal-field');
        if (first) {
            first.focus();
        }
    }

    form.addEventListener('click', function (event) {
        if (event.target.closest('[data-close="1"]')) {
            event.preventDefault();
            closeModal();
        }
        var test = event.target.closest('.nt-hub-modal-test');
        if (test && activeModal) {
            var hidden = form.querySelector('input[name="test_provider"]');
            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'test_provider';
                form.appendChild(hidden);
            }
            hidden.value = activeModal.getAttribute('data-provider') || '';
        }
    });

    document.addEventListener('click', function (event) {
        if (event.target.closest('[data-info-close="1"]')) {
            event.preventDefault();
            closeInfo();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') {
            return;
        }
        if (activeInfo) {
            event.preventDefault();
            closeInfo();
            return;
        }
        if (activeModal) {
            event.preventDefault();
            closeModal();
        }
    });

    form.addEventListener('submit', function () {
        syncOrder();
        if (activeModal) {
            setModalActive(activeModal, true);
        }
    });

    syncOrder();
})();

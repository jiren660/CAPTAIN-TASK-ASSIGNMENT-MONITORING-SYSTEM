@php $tplUrl = route('workspace.members.transferSpace', [$workspace, 'XUIDX']); @endphp
<script>
const CSRF_TOKEN = '{{ csrf_token() }}';
// Safe URL: replace placeholder, never rtrim
const TRANSFER_BASE = '{{ $tplUrl }}'.replace('/XUIDX/transfer-space', '');

let skipTransferWarning = false;
let pendingTransfer     = null;

document.addEventListener('DOMContentLoaded', initDragDrop);

function initDragDrop() {
    document.querySelectorAll('.member-card[draggable]').forEach(c => {
        c.addEventListener('dragstart', onDragStart);
        c.addEventListener('dragend',   onDragEnd);
    });
    document.querySelectorAll('.drop-zone[data-space-id]').forEach(z => {
        z.addEventListener('dragover',  onDragOver);
        z.addEventListener('dragleave', onDragLeave);
        z.addEventListener('drop',      onDrop);
    });
}

let dragging = null;

function onDragStart(e) {
    dragging = this;
    this.classList.add('dragging');
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', JSON.stringify({
        userId:       this.dataset.userId,
        userName:     this.dataset.userName || 'this member',
        currentSpace: this.dataset.spaceId,
        currentRole:  this.dataset.spaceRole,
    }));
}

function onDragEnd() {
    if (dragging) dragging.classList.remove('dragging');
    document.querySelectorAll('.drop-zone').forEach(z => z.classList.remove('drag-over'));
    dragging = null;
}

function onDragOver(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';
    e.currentTarget.classList.add('drag-over');
}

function onDragLeave(e) {
    if (!e.currentTarget.contains(e.relatedTarget))
        e.currentTarget.classList.remove('drag-over');
}

async function onDrop(e) {
    e.preventDefault();
    e.currentTarget.classList.remove('drag-over');

    let d;
    try { d = JSON.parse(e.dataTransfer.getData('text/plain')); } catch { return; }

    const rawSpaceId = e.currentTarget.dataset.spaceId;
    const tSpaceId   = (!rawSpaceId || rawSpaceId === 'null') ? null : rawSpaceId;
    const tRole      = e.currentTarget.dataset.dropRole || 'member';

    // Same slot — skip
    if (String(d.currentSpace) === String(tSpaceId ?? 'null') && d.currentRole === tRole) return;

    pendingTransfer = {
        userId:        d.userId,
        userName:      d.userName || 'this member',
        targetSpaceId: tSpaceId,
        targetRole:    tRole,
    };

    if (skipTransferWarning) {
        await executeTransfer();
        return;
    }

    // Populate and open the confirmation modal
    const roleLabel = tRole === 'space_admin' ? 'Space Admin' : 'Member';
    let spaceName = 'Unassigned (no space)';
    if (tSpaceId) {
        const el = document.querySelector('#space-drop-' + tSpaceId + ' .font-extrabold.text-sm');
        spaceName = el ? el.textContent.trim() : 'Selected Space';
    }

    document.getElementById('tm-member-name').textContent = d.userName || 'this member';
    document.getElementById('tm-destination').textContent  = roleLabel + ' \u2192 "' + spaceName + '"';
    document.getElementById('tm-skip-checkbox').checked    = false;

    window.dispatchEvent(new CustomEvent('open-transfer-modal'));
}

async function executeTransfer() {
    if (!pendingTransfer) return;
    const { userId, targetSpaceId, targetRole } = pendingTransfer;
    pendingTransfer = null;

    const url = TRANSFER_BASE + '/' + userId + '/transfer-space';

    try {
        const r = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type':  'application/json',
                'X-CSRF-TOKEN':  CSRF_TOKEN,
                'Accept':        'application/json',
            },
            body: JSON.stringify({ space_id: targetSpaceId, role: targetRole }),
        });

        if (r.ok) {
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { message: 'Member transferred successfully!', type: 'success' }
            }));
            setTimeout(() => location.reload(), 700);
        } else {
            const err = await r.json().catch(() => ({}));
            window.dispatchEvent(new CustomEvent('notify', {
                detail: { message: err.message || 'Transfer failed.', type: 'error' }
            }));
        }
    } catch {
        window.dispatchEvent(new CustomEvent('notify', {
            detail: { message: 'Network error. Please try again.', type: 'error' }
        }));
    }
}
</script>

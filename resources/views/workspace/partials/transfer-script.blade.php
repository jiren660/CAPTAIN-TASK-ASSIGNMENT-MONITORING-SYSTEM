@php $tplUrl = route('workspace.members.transferSpace', [$workspace, 'XUIDX']); @endphp
<script>
if (typeof CSRF_TOKEN === 'undefined') {
    var CSRF_TOKEN = '{{ csrf_token() }}';
}
if (typeof TRANSFER_BASE === 'undefined') {
    var TRANSFER_BASE = '{{ $tplUrl }}'.replace('/XUIDX/transfer-space', '');
}

var skipTransferWarning = false;
var pendingTransfer     = null;

document.addEventListener('DOMContentLoaded', initDragDrop);
initDragDrop();

function initDragDrop() {
    // Only bind to genuinely draggable cards (draggable="true")
    document.querySelectorAll('.member-card[draggable="true"]').forEach(c => {
        if (c.dataset.dragBound) return; // Avoid duplicate listeners on PJAX re-runs
        c.dataset.dragBound = '1';
        c.addEventListener('dragstart', onDragStart);
        c.addEventListener('dragend',   onDragEnd);
    });
    document.querySelectorAll('.drop-zone[data-space-id]').forEach(z => {
        if (z.dataset.dropBound) return; // Avoid duplicate listeners on PJAX re-runs
        z.dataset.dropBound = '1';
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
    e.stopPropagation();
    e.dataTransfer.dropEffect = 'move';
    e.currentTarget.classList.add('drag-over');
}

function onDragLeave(e) {
    e.stopPropagation();
    if (!e.currentTarget.contains(e.relatedTarget))
        e.currentTarget.classList.remove('drag-over');
}

async function onDrop(e) {
    e.preventDefault();
    e.stopPropagation();
    e.currentTarget.classList.remove('drag-over');

    let d;
    try { d = JSON.parse(e.dataTransfer.getData('text/plain')); } catch { return; }

    const rawSpaceId = e.currentTarget.dataset.spaceId;
    const tSpaceId   = (!rawSpaceId || rawSpaceId === 'null') ? null : rawSpaceId;
    const tRole      = e.currentTarget.dataset.dropRole || 'member';

    let currentSpaceNorm = d.currentSpace === 'null' ? null : d.currentSpace;
    let currentRoleNorm  = d.currentRole;
    
    // Normalize guest role from empty string
    if (currentSpaceNorm === null && (!currentRoleNorm || currentRoleNorm === '')) {
        currentRoleNorm = 'guest';
    }

    // Same slot — skip
    if (String(currentSpaceNorm) === String(tSpaceId) && currentRoleNorm === tRole) return;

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

@extends('layouts.admin')

@section('title', 'Roles')
@section('page-heading', 'Roles Management')

@section('content')

@php
    $actions = ['create', 'view', 'show', 'edit', 'delete'];
    $permissionRows = [];

    foreach ($permissions as $permission) {
        $parts = explode('.', $permission->name);
        if (count($parts) < 2) continue;

        $action = strtolower(array_pop($parts));
        $resource = implode('.', $parts);

        if (in_array($action, $actions, true)) {
            $permissionRows[$resource][$action] = $permission;
        }
    }
    ksort($permissionRows);

    $rolesData = $roles->map(fn ($role) => [
        'id' => $role->id,
        'name' => $role->name,
        'permissions' => $role->permissions->pluck('name')->values(),
    ])->values();

    $toggleUrlTemplate = route('admin.roles.permissions.toggle', ['role' => '__ROLE__']);
    $addRoleUrl = \Route::has('admin.roles.store') ? route('admin.roles.store') : null;

    // Reusable Tailwind class sets
    $goldBtn = 'bg-gradient-to-br from-[#efd39a] to-[#c49a55] text-[#17251e] font-extrabold text-[11px] rounded-[10px] shadow-[0_4px_12px_rgba(161,123,65,.2)] transition hover:-translate-y-px hover:shadow-[0_6px_15px_rgba(161,123,65,.28)] disabled:opacity-55 disabled:cursor-not-allowed disabled:transform-none';
    $field = 'w-full min-h-[40px] px-3 text-xs rounded-[11px] border border-[var(--border)] bg-[var(--surface)] text-[var(--text)] outline-none transition focus:border-[var(--gold)] focus:ring-[3px] focus:ring-[rgba(214,173,105,.16)]';

    $stats = [
        ['Total Roles', $roles->count(), 'from-[#efd39a] to-[#a17b41]', 'fa-user-shield', ''],
        ['Permissions', $permissions->count(), 'from-[#60a5fa] to-[#2563eb]', 'fa-key', ''],
        ['Modules', count($permissionRows), 'from-[#5fe0b0] to-[#17966e]', 'fa-layer-group', 'col-span-2 sm:col-span-1'],
    ];
@endphp

{{-- Header --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
    <div>
        <p class="text-[10px] gold font-bold uppercase tracking-widest">Management</p>
        <h1 class="text-xl sm:text-2xl font-extrabold mt-1" style="font-family:'Playfair Display',serif;"> Roles &amp; Permissions</h1>
        <p class="text-[11px] muted mt-1">Manage roles and control access to system features.</p>
    </div>

    <button type="button" id="openAddRole" class="min-h-[38px] px-4 inline-flex items-center justify-center gap-1.5 whitespace-nowrap {{ $goldBtn }}">
        <i class="fas fa-plus"></i> Add Role </button>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 mb-4">
    @foreach($stats as [$label, $value, $gradient, $icon, $span])
        <div class="{{ $span }} flex items-center justify-between gap-2.5 min-w-0 px-4 py-3 rounded-[14px] border border-[var(--border)] bg-[var(--surface)] shadow-[0_3px_12px_rgba(17,28,24,.04)]">
            <div class="min-w-0">
                <p class="text-[10px] muted font-bold uppercase">{{ $label }}</p>
                <h3 class="text-xl font-extrabold mt-1">{{ $value }}</h3>
            </div>
            <div class="w-9 h-9 shrink-0 grid place-items-center rounded-[11px] text-white text-[13px] bg-gradient-to-br {{ $gradient }}">
                <i class="fas {{ $icon }}"></i>
            </div>
        </div>
    @endforeach
</div>

{{-- Roles table --}}
<div class="mb-4 w-full">
    <div class="surface overflow-hidden rounded-2xl">
        <div class="flex items-center justify-between gap-3 border-b border-[var(--border)] px-3.5 py-3 sm:px-4">
            <div>
                <h3 class="font-bold text-sm">All Roles</h3>
                <p class="text-[10px] muted mt-0.5">View and manage configured roles.</p>
            </div>
            <span class="rounded-full bg-[rgba(214,173,105,.12)] px-2.5 py-1 text-[10px] font-bold text-[#9b7339]">
                {{ $roles->count() }} total
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[360px] table-fixed text-left">
                <colgroup>
                    <col class="w-10">
                    <col>
                    <col class="w-24">
                    <col class="w-24">
                </colgroup>
                <thead>
                    <tr class="bg-[var(--bg)] text-[9px] font-extrabold uppercase tracking-[.08em] text-[var(--muted)]">
                        <th class="px-3 py-2.5">#</th>
                        <th class="px-3 py-2.5">Role</th>
                        <th class="px-2 py-2.5 text-center">Permissions</th>
                        <th class="px-3 py-2.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr class="text-xs transition-colors hover:bg-[rgba(214,173,105,.055)]">
                            <td class="border-t border-[var(--border)] px-3 py-2.5 text-[10px] muted">{{ $loop->iteration }}</td>
                            <td class="border-t border-[var(--border)] px-3 py-2.5 font-bold">{{ $role->name }}</td>
                            <td class="border-t border-[var(--border)] px-2 py-2.5 text-center">
                                <span class="inline-flex min-w-7 items-center justify-center rounded-full bg-blue-500/10 px-2 py-1 text-[10px] font-bold text-blue-600">
                                    {{ $role->permissions->count() }}
                                </span>
                            </td>
                            <td class="border-t border-[var(--border)] px-3 py-2 text-right">
                                @if($role->name === 'Super Admin')
                                    <span class="text-[9px] font-bold muted">Protected</span>
                                @else
                                    <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="inline-flex">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                                class="inline-flex min-h-7 items-center gap-1 rounded-lg bg-gradient-to-br from-rose-400 to-red-600 px-2.5 text-[9px] font-extrabold text-white shadow-sm transition hover:-translate-y-px focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400"
                                                data-delete-role="{{ $role->name }}"
                                                aria-label="Delete {{ $role->name }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-7 text-center text-xs muted">No roles found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Delete role confirmation --}}
<div id="deleteRoleModal" data-show="false" aria-hidden="true"
     class="group fixed inset-0 z-[160] grid place-items-center bg-[rgba(10,16,13,.58)] p-4 opacity-0 invisible transition duration-200 data-[show=true]:visible data-[show=true]:opacity-100">
    <section role="dialog" aria-modal="true" aria-labelledby="deleteRoleTitle"
             class="w-[min(360px,100%)] translate-y-2 rounded-2xl border border-[var(--border)] bg-[var(--surface)] p-5 text-[var(--text)] shadow-[0_24px_70px_rgba(0,0,0,.3)] transition duration-200 group-data-[show=true]:translate-y-0">
        <div class="mb-3 grid h-10 w-10 place-items-center rounded-xl bg-red-500/10 text-sm text-red-500">
            <i class="fas fa-trash-alt"></i>
        </div>
        <h2 id="deleteRoleTitle" class="text-base font-extrabold">Delete role?</h2>
        <p class="mt-1.5 text-xs leading-5 muted">
            This will permanently delete <strong id="deleteRoleName" class="text-[var(--text)]"></strong>.
        </p>
        <div class="mt-5 flex justify-end gap-2">
            <button type="button" id="cancelDeleteRole"
                    class="min-h-9 rounded-[10px] border border-[var(--border)] bg-[var(--surface)] px-3.5 text-xs font-bold transition hover:bg-[var(--bg)]">
                Cancel
            </button>
            <button type="button" id="confirmDeleteRole"
                    class="min-h-9 rounded-[10px] bg-gradient-to-br from-rose-400 to-red-600 px-3.5 text-xs font-bold text-white shadow-md shadow-red-600/25 transition hover:-translate-y-px">
                <i class="fas fa-trash-alt mr-1"></i> Delete role
            </button>
        </div>
    </section>
</div>

{{-- Role select --}}
<div class="surface p-3 sm:p-4 mb-4 relative z-[5]">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h3 class="font-bold text-sm">Select Role</h3>
            <p class="text-[10px] muted mt-0.5">Choose a role to manage its permissions.</p>
        </div>

        <div class="w-full sm:w-64">
            <div class="group relative w-full" id="roleDropdown" data-open="false">

                {{-- Hidden native select: JS logic still reads this --}}
                <select id="roleSelect" tabindex="-1" aria-hidden="true" class="absolute w-px h-px opacity-0 pointer-events-none">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>

                <button type="button" id="roleDdBtn" aria-haspopup="listbox" aria-expanded="false" class="w-full min-h-[39px] px-3 flex items-center justify-between gap-2.5 text-left text-xs font-semibold cursor-pointer outline-none transition rounded-[11px] border border-[var(--border)] bg-[var(--surface)] text-[var(--text)] hover:border-[var(--gold)] hover:ring-[3px] hover:ring-[rgba(214,173,105,.16)] focus-visible:border-[var(--gold)] focus-visible:ring-[3px] focus-visible:ring-[rgba(214,173,105,.16)] group-data-[open=true]:border-[var(--gold)] group-data-[open=true]:ring-[3px] group-data-[open=true]:ring-[rgba(214,173,105,.16)]">
                    <span id="roleDdLabel" class="truncate"></span>
                    <i class="fas fa-chevron-down text-[10px] muted transition-transform group-data-[open=true]:rotate-180"></i>
                </button>

                <ul id="roleDdMenu" role="listbox"
                    class="absolute left-0 right-0 top-[calc(100%+6px)] z-[60] m-0 p-1.5 list-none max-h-[260px] overflow-y-auto rounded-xl border border-[var(--border)] bg-[var(--surface)] shadow-[0_14px_35px_rgba(0,0,0,.16)] transition duration-200 opacity-0 invisible -translate-y-1.5 group-data-[open=true]:opacity-100 group-data-[open=true]:visible group-data-[open=true]:translate-y-0">
                    @foreach($roles as $role)
                        <li role="option" data-value="{{ $role->id }}" class="role-dd-item flex items-center justify-between gap-2 px-2.5 py-[9px] rounded-lg text-xs text-[var(--text)] cursor-pointer transition-colors hover:bg-[rgba(214,173,105,.14)] data-[active=true]:bg-[rgba(214,173,105,.14)] data-[selected=true]:font-extrabold data-[selected=true]:[&>i]:opacity-100">
                            <span>{{ $role->name }}</span>
                            <i class="fas fa-check text-[10px] text-[#a17b41] opacity-0"></i>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- Permissions table --}}
<div class="surface overflow-hidden">
    <div class="p-3 sm:p-4 border-b border-[var(--border)] flex items-center justify-between gap-2">
        <div>
            <h3 class="font-bold text-sm">Permissions</h3>
            <p class="text-[10px] muted mt-0.5">Enable or disable each permission.</p>
        </div>
        <span class="text-[10px] gold font-bold">{{ count($permissionRows) }} Modules</span>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table w-full text-left min-w-[650px]">
            <thead>
                <tr class="text-[10px] font-extrabold uppercase tracking-[.05em] text-[var(--muted)] whitespace-nowrap">
                    <th class="px-4 py-3">Name</th>
                    @foreach($actions as $action)
                        <th class="px-2.5 py-3 text-center">{{ ucfirst($action) }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                @forelse($permissionRows as $resource => $row)
                    <tr class="text-xs hover:bg-[rgba(214,173,105,.055)]">
                        <td class="px-4 py-2.5 border-t border-[var(--border)]">
                            <span class="font-bold capitalize">{{ str_replace(['-', '_'], ' ', $resource) }}</span>
                        </td>

                        @foreach($actions as $action)
                            <td class="p-2.5 border-t border-[var(--border)] text-center">
                                @if(isset($row[$action]))
                                    <input type="checkbox" data-permission="{{ $row[$action]->name }}" aria-label="{{ $resource }} {{ $action }}" class="permission-toggle appearance-none relative align-middle w-[34px] h-[19px] rounded-full bg-[#aab2ad] cursor-pointer transition before:content-[''] before:absolute before:top-[3px] before:left-[3px] before:w-[13px] before:h-[13px] before:rounded-full before:bg-white before:transition checked:bg-gradient-to-br checked:from-[#e6c783] checked:to-[#a17b41] checked:before:translate-x-[15px] disabled:opacity-40 disabled:cursor-not-allowed">
                                @else
                                    <span class="muted">—</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 muted">
                            <i class="fas fa-key text-xl mb-2 block"></i>No permissions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3 sm:p-4 border-t border-[var(--border)] flex items-center justify-between gap-3">
        <p id="roleProtectionText" class="text-[10px] muted">Changes will be saved for the selected role.</p>
        <button type="button" id="savePermissions" class="min-h-[36px] px-[17px] {{ $goldBtn }}">
        <i class="fas fa-save mr-1"></i> Save changes</button>
    </div>
</div>

{{-- Add role modal --}}
<div id="addRoleModal" data-show="false" aria-hidden="true"
     class="group fixed inset-0 z-[150] grid place-items-center p-4 bg-[rgba(10,16,13,.5)] transition duration-200 opacity-0 invisible data-[show=true]:opacity-100 data-[show=true]:visible">
    <div role="dialog" aria-modal="true" aria-labelledby="addRoleTitle"
         class="w-[min(440px,100%)] p-[18px] rounded-2xl border border-[var(--border)] bg-[var(--surface)] text-[var(--text)] shadow-[0_24px_60px_rgba(0,0,0,.25)] transition duration-200 translate-y-2.5 group-data-[show=true]:translate-y-0">
        <h3 id="addRoleTitle" class="font-bold text-sm">Add Role</h3>
        <p class="text-[10px] muted mt-0.5 mb-3">Create a role and a login account for it.</p>

        <label for="newRoleName" class="text-[10px] muted font-bold uppercase block mb-1.5">Role name</label>
        <input type="text" id="newRoleName" maxlength="50" placeholder="e.g. Cashier" autocomplete="off" class="{{ $field }}">

        <label for="newUserName" class="mt-3 text-[10px] muted font-bold uppercase block mb-1.5">Name</label>
        <input type="text" id="newUserName" maxlength="255" placeholder="Full name" autocomplete="name" class="{{ $field }}">

        <label for="newUserEmail" class="mt-3 text-[10px] muted font-bold uppercase block mb-1.5">Email</label>
        <input type="email" id="newUserEmail" maxlength="255" placeholder="user@example.com" autocomplete="email" class="{{ $field }}">

        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label for="newUserPassword" class="text-[10px] muted font-bold uppercase block mb-1.5">Password</label>
                <input type="password" id="newUserPassword" placeholder="Password" autocomplete="new-password" class="{{ $field }}">
            </div>
            <div>
                <label for="newUserPasswordConfirmation" class="text-[10px] muted font-bold uppercase block mb-1.5">Confirm password</label>
                <input type="password" id="newUserPasswordConfirmation" placeholder="Confirm" autocomplete="new-password" class="{{ $field }}">
            </div>
        </div>
        <p id="newRoleError" class="mt-1.5 min-h-[14px] text-[10px] text-[#dc3545]"></p>

        <div class="flex items-center justify-end gap-2 mt-3">
            <button type="button" id="cancelAddRole" class="min-h-[36px] px-4 text-[11px] font-bold rounded-[10px] border border-[var(--border)] bg-transparent text-[var(--text)]"> Cancel</button>
            <button type="button" id="saveAddRole" class="min-h-[36px] px-[17px] {{ $goldBtn }}">
            <i class="fas fa-plus mr-1"></i> Add Role</button>
        </div>
    </div>
</div>

{{-- Notification --}}
<div id="roleNotification" role="status" aria-live="polite" data-show="false"
     class="fixed top-3 right-3 sm:top-5 sm:right-5 z-[200] w-[min(340px,calc(100%-32px))] px-[15px] py-[13px] flex items-center gap-[11px] rounded-[13px] border border-[var(--border)] bg-[var(--surface)] text-[var(--text)] shadow-[0_14px_35px_rgba(0,0,0,.17)] transition duration-200 opacity-0 invisible -translate-y-2 data-[show=true]:opacity-100 data-[show=true]:visible data-[show=true]:translate-y-0">
    <div id="roleNotificationIcon" class="w-8 h-8 shrink-0 grid place-items-center rounded-[10px]"></div>
    <div class="min-w-0">
        <p id="roleNotificationTitle" class="font-bold text-xs"></p>
        <p id="roleNotificationMessage" class="text-[10px] muted mt-0.5"></p>
    </div>
</div>

@endsection

@push('scripts')

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const $ = id => document.getElementById(id);

    const roles = @json($rolesData);
    const toggleUrlTemplate = @json($toggleUrlTemplate);
    const addRoleUrl = @json($addRoleUrl);
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    const roleSelect = $('roleSelect');
    const saveButton = $('savePermissions');
    const protectionText = $('roleProtectionText');
    const dropdown = $('roleDropdown');
    const ddBtn = $('roleDdBtn');
    const ddItems = [...document.querySelectorAll('#roleDdMenu .role-dd-item')];
    const deleteRoleModal = $('deleteRoleModal');
    let deleteRoleForm = null;
    let deleteRoleTrigger = null;

    let isSaving = false;
    let isAdding = false;
    let notificationTimer;

    /* ===== Delete role confirmation ===== */
    function closeDeleteRoleModal() {
        deleteRoleModal.dataset.show = 'false';
        deleteRoleModal.setAttribute('aria-hidden', 'true');
        deleteRoleForm = null;
        deleteRoleTrigger?.focus();
    }

    document.querySelectorAll('[data-delete-role]').forEach(button => {
        button.addEventListener('click', function () {
            deleteRoleForm = this.form;
            deleteRoleTrigger = this;
            $('deleteRoleName').textContent = this.dataset.deleteRole;
            deleteRoleModal.dataset.show = 'true';
            deleteRoleModal.setAttribute('aria-hidden', 'false');
            $('cancelDeleteRole').focus();
        });
    });

    $('cancelDeleteRole').addEventListener('click', closeDeleteRoleModal);
    $('confirmDeleteRole').addEventListener('click', function () {
        if (deleteRoleForm) deleteRoleForm.submit();
    });
    deleteRoleModal.addEventListener('click', event => {
        if (event.target === deleteRoleModal) closeDeleteRoleModal();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && deleteRoleModal.dataset.show === 'true') {
            closeDeleteRoleModal();
        }
    });

    /* ===== Helpers ===== */
    const getSelectedRole = () => roles.find(r => String(r.id) === String(roleSelect.value));
    const isSuperAdmin = role => role?.name?.toLowerCase() === 'super admin';

    async function request(url, method, body) {
        const response = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(body)
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            const fieldErrors = data.errors ? Object.values(data.errors).flat().join(' ') : '';
            throw new Error(fieldErrors || data.message || 'Request failed. HTTP ' + response.status);
        }

        return data;
    }

    function notify(message, type = 'success') {
        const box = $('roleNotification');
        const ok = type === 'success';

        $('roleNotificationIcon').className =
            'w-8 h-8 shrink-0 grid place-items-center rounded-[10px] ' +
            (ok ? 'text-green-600 bg-green-500/10' : 'text-red-600 bg-red-500/10');
        $('roleNotificationIcon').innerHTML =
            '<i class="fas ' + (ok ? 'fa-check' : 'fa-exclamation-triangle') + '"></i>';
        $('roleNotificationTitle').textContent = ok ? 'Success' : 'Error';
        $('roleNotificationMessage').textContent = message;

        box.dataset.show = 'true';
        clearTimeout(notificationTimer);
        notificationTimer = setTimeout(() => box.dataset.show = 'false', 5000);
    }

    /* ===== Custom dropdown ===== */
    function setDropdown(open) {
        dropdown.dataset.open = open;
        ddBtn.setAttribute('aria-expanded', open);
        if (!open) ddItems.forEach(i => i.dataset.active = 'false');
    }

    function syncDropdown() {
        const selected = roleSelect.options[roleSelect.selectedIndex];
        $('roleDdLabel').textContent = selected ? selected.text.trim() : 'Select role';

        ddItems.forEach(item => {
            const isSelected = item.dataset.value === String(roleSelect.value);
            item.dataset.selected = isSelected;
            item.setAttribute('aria-selected', isSelected);
        });
    }

    function chooseRole(value) {
        roleSelect.value = value;
        roleSelect.dispatchEvent(new Event('change'));
        syncDropdown();
        setDropdown(false);
        ddBtn.focus();
    }

    ddBtn.addEventListener('click', () => setDropdown(dropdown.dataset.open !== 'true'));
    ddItems.forEach(item => item.addEventListener('click', () => chooseRole(item.dataset.value)));
    document.addEventListener('click', e => { if (!dropdown.contains(e.target)) setDropdown(false); });

    ddBtn.addEventListener('keydown', function (e) {
        const isOpen = dropdown.dataset.open === 'true';
        const active = ddItems.find(i => i.dataset.active === 'true');

        if (e.key === 'Escape') return setDropdown(false);

        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            e.preventDefault();
            setDropdown(true);

            let index = ddItems.indexOf(active);
            if (index === -1) index = ddItems.findIndex(i => i.dataset.selected === 'true');
            index = Math.max(0, Math.min(ddItems.length - 1, index + (e.key === 'ArrowDown' ? 1 : -1)));

            ddItems.forEach(i => i.dataset.active = 'false');
            ddItems[index].dataset.active = 'true';
            ddItems[index].scrollIntoView({ block: 'nearest' });
        }

        if ((e.key === 'Enter' || e.key === ' ') && isOpen && active) {
            e.preventDefault();
            chooseRole(active.dataset.value);
        }
    });

    /* ===== Permissions ===== */
    function updateRolePermissions() {
        const role = getSelectedRole();
        const locked = isSuperAdmin(role);

        document.querySelectorAll('.permission-toggle').forEach(toggle => {
            toggle.checked = !!role && role.permissions.includes(toggle.dataset.permission);
            toggle.disabled = isSaving || !role || locked;
        });

        saveButton.disabled = isSaving || !role || locked;
        ddBtn.disabled = isSaving;

        protectionText.textContent = locked
            ? 'Super Admin permissions are protected.'
            : 'Changes will be saved for the selected role.';
    }

    roleSelect.addEventListener('change', updateRolePermissions);

    saveButton.addEventListener('click', async function () {
        if (isSaving) return;

        const role = getSelectedRole();

        if (!role || isSuperAdmin(role)) return notify('Super Admin permissions cannot be changed.', 'error');
        if (!csrf) return notify('CSRF token missing. Check your admin layout.', 'error');

        const changes = [...document.querySelectorAll('.permission-toggle')]
            .map(t => ({ permission: t.dataset.permission, enabled: t.checked }))
            .filter(c => c.enabled !== role.permissions.includes(c.permission));

        if (!changes.length) return notify('No permission changes to save.');

        isSaving = true;
        updateRolePermissions();

        const originalHtml = saveButton.innerHTML;
        saveButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Saving...';

        const url = toggleUrlTemplate.replace('__ROLE__', encodeURIComponent(role.id));
        let savedCount = 0;

        try {
            for (const item of changes) {
                let data;

                try {
                    data = await request(url, 'PATCH', item);
                } catch (e) {
                    throw new Error(item.permission + ': ' + e.message);
                }

                if (!data.success) {
                    throw new Error(data.message || 'Permission update failed: ' + item.permission);
                }

                role.permissions = item.enabled
                    ? [...new Set([...role.permissions, item.permission])]
                    : role.permissions.filter(p => p !== item.permission);

                savedCount++;
            }

            notify(savedCount + ' permission(s) updated successfully.');
        } catch (error) {
            console.error('Permission update error:', error);
            notify(error.message || 'Something went wrong.', 'error');
        } finally {
            isSaving = false;
            saveButton.innerHTML = originalHtml;
            updateRolePermissions();
        }
    });

    /* ===== Add role ===== */
    const addModal = $('addRoleModal');
    const newRoleName = $('newRoleName');
    const newUserName = $('newUserName');
    const newUserEmail = $('newUserEmail');
    const newUserPassword = $('newUserPassword');
    const newUserPasswordConfirmation = $('newUserPasswordConfirmation');
    const newRoleError = $('newRoleError');
    const saveAddRole = $('saveAddRole');

    function setModal(show) {
        if (!show && isAdding) return;
        addModal.dataset.show = show;
        addModal.setAttribute('aria-hidden', !show);

        if (show) {
            newRoleName.value = '';
            newUserName.value = '';
            newUserEmail.value = '';
            newUserPassword.value = '';
            newUserPasswordConfirmation.value = '';
            newRoleError.textContent = '';
            setTimeout(() => newRoleName.focus(), 60);
        }
    }

    $('openAddRole').addEventListener('click', () => setModal(true));
    $('cancelAddRole').addEventListener('click', () => setModal(false));
    addModal.addEventListener('click', e => { if (e.target === addModal) setModal(false); });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && addModal.dataset.show === 'true') setModal(false);
    });

    newRoleName.addEventListener('keydown', e => {
        if (e.key === 'Enter') {
            e.preventDefault();
            saveAddRole.click();
        }
    });

    saveAddRole.addEventListener('click', async function () {
        if (isAdding) return;

        const name = newRoleName.value.trim();
        const userName = newUserName.value.trim();
        const email = newUserEmail.value.trim().toLowerCase();
        const password = newUserPassword.value;
        const passwordConfirmation = newUserPasswordConfirmation.value;
        const emailIsValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        const error = !name ? 'Role name is required.'
            : roles.some(r => r.name.toLowerCase() === name.toLowerCase()) ? 'This role already exists.'
            : !userName ? 'Name is required.'
            : !email ? 'Email is required.'
            : !emailIsValid ? 'Enter a valid email address.'
            : !password ? 'Password is required.'
            : password.length < 8 ? 'Password must be at least 8 characters.'
            : password !== passwordConfirmation ? 'Passwords do not match.'
            : !addRoleUrl ? 'Route admin.roles.store is not defined.'
            : !csrf ? 'CSRF token missing. Check your admin layout.'
            : '';

        newRoleError.textContent = error;
        if (error) return;

        isAdding = true;
        saveAddRole.disabled = true;

        const originalHtml = saveAddRole.innerHTML;
        saveAddRole.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Adding...';

        try {
            const data = await request(addRoleUrl, 'POST', {
                name,
                user_name: userName,
                email,
                password,
                password_confirmation: passwordConfirmation,
            });

            isAdding = false;
            setModal(false);
            notify(data.message || 'Role "' + name + '" and login account added successfully.');

            // Reload so the new role appears in the dropdown and cards
            setTimeout(() => window.location.reload(), 900);
        } catch (e) {
            newRoleError.textContent = e.message || 'Something went wrong.';
            isAdding = false;
            saveAddRole.disabled = false;
            saveAddRole.innerHTML = originalHtml;
        }
    });

    syncDropdown();
    updateRolePermissions();
});
</script>
@endpush
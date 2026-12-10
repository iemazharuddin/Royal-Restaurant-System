@extends('layouts.admin')

@section('title', 'Add User')
@section('page-heading', 'Add User')

@section('content')
<div class="mx-auto w-full max-w-none space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest gold">Management</p>
            <h1 class="mt-1 text-lg font-extrabold sm:text-xl">Add New User</h1>
            <p class="mt-1 text-[11px] muted">Create a login account and assign a role.</p>
        </div>
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex min-h-9 items-center gap-2 rounded-xl border border-[var(--border)] px-3 text-xs font-semibold transition hover:bg-[var(--bg)]">
            <i class="fas fa-arrow-left"></i> Back to Users
        </a>
    </div>

    @if($errors->any())
        <div class="rounded-xl bg-red-500/10 p-3 text-xs text-red-600">
            <p class="mb-1 font-bold">Please fix the following errors:</p>
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section class="surface rounded-2xl border border-[var(--border)] p-3 shadow-[0_12px_35px_rgba(17,28,24,.07)] sm:p-4">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3">
            @csrf

            <div>
                <label for="userId" class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">User ID</label>
                <input id="userId" type="text" value="Assigned automatically after saving" disabled
                       class="min-h-9 w-full cursor-not-allowed rounded-xl border border-[var(--border)] bg-[var(--bg)] px-3 py-2 text-xs muted">
                <p class="mt-1 text-[10px] muted">Generated ID appears in the users list.</p>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="255"
                           autocomplete="name" class="min-h-9 w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-xs text-[var(--text)] outline-none transition focus:border-[var(--gold)] focus:ring-2 focus:ring-amber-400/20">
                    @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255"
                           autocomplete="email" class="min-h-9 w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-xs text-[var(--text)] outline-none transition focus:border-[var(--gold)] focus:ring-2 focus:ring-amber-400/20">
                    @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label id="roleFieldLabel" for="role_id" class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">Role</label>
                <div id="rolePicker" class="relative">
                    <select id="role_id" name="role_id" required
                            class="min-h-9 w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-xs text-[var(--text)] outline-none transition focus:border-[var(--gold)] focus:ring-2 focus:ring-amber-400/20">
                        <option value="">Select a role</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @selected((string) old('role_id') === (string) $role->id)>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    <button id="rolePickerTrigger" type="button" aria-labelledby="roleFieldLabel rolePickerLabel"
                            aria-controls="rolePickerMenu" aria-haspopup="listbox" aria-expanded="false"
                            class="hidden min-h-9 w-full items-center justify-between gap-2 rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-left text-xs text-[var(--text)] outline-none transition hover:border-[var(--gold)] focus:border-[var(--gold)] focus:ring-2 focus:ring-amber-400/20 flex">
                        <span id="rolePickerLabel" class="truncate">Select a role</span>
                        <i id="rolePickerIcon" class="fas fa-chevron-down text-[10px] muted transition-transform"></i>
                    </button>
                    <div id="rolePickerMenu" role="listbox" aria-labelledby="rolePickerLabel" hidden
                         class="absolute left-0 right-0 top-[calc(100%+5px)] z-20 max-h-48 overflow-y-auto rounded-xl border border-[var(--border)] bg-[var(--surface)] p-1.5 shadow-[0_14px_35px_rgba(0,0,0,.16)]">
                        @foreach($roles as $role)
                            <button type="button" role="option" aria-selected="false" data-value="{{ $role->id }}"
                                    class="flex w-full items-center justify-between gap-2 rounded-lg px-2.5 py-2 text-left text-xs text-[var(--text)] transition hover:bg-[rgba(214,173,105,.14)]">
                                <span>{{ $role->name }}</span>
                                <i class="fas fa-check text-[10px] text-[#a17b41] opacity-0"></i>
                            </button>
                        @endforeach
                    </div>
                </div>
                @if($roles->isEmpty())
                    <p class="mt-1 text-xs text-red-500">No roles are configured. Create a role before adding users.</p>
                @endif
                <p id="rolePickerError" class="mt-1 hidden text-xs text-red-500" aria-live="polite">Please select a role.</p>
                @error('role_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="min-h-9 w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-xs text-[var(--text)] outline-none transition focus:border-[var(--gold)] focus:ring-2 focus:ring-amber-400/20">
                    @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="min-h-9 w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-xs text-[var(--text)] outline-none transition focus:border-[var(--gold)] focus:ring-2 focus:ring-amber-400/20">
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[var(--border)] pt-3">
                <a href="{{ route('admin.users.index') }}"
                   class="inline-flex min-h-9 items-center rounded-xl border border-[var(--border)] px-3.5 text-xs font-semibold transition hover:bg-[var(--bg)]">
                    Cancel
                </a>
                <button type="submit" @disabled($roles->isEmpty())
                        class="admin-add-btn inline-flex min-h-9 items-center justify-center gap-2 rounded-xl px-3.5 text-xs disabled:cursor-not-allowed disabled:opacity-50">
                    <i class="fas fa-user-plus"></i> Create User
                </button>
            </div>
        </form>
    </section>
</div>
@endsection

@push('scripts')
    <script>
        const roleSelect = document.getElementById('role_id');
        const rolePicker = document.getElementById('rolePicker');
        const rolePickerTrigger = document.getElementById('rolePickerTrigger');
        const rolePickerLabel = document.getElementById('rolePickerLabel');
        const rolePickerMenu = document.getElementById('rolePickerMenu');
        const rolePickerIcon = document.getElementById('rolePickerIcon');
        const rolePickerError = document.getElementById('rolePickerError');
        const rolePickerOptions = [...rolePickerMenu.querySelectorAll('[role="option"]')];

        rolePickerLabel.textContent = roleSelect.selectedOptions[0]?.value
            ? roleSelect.selectedOptions[0].text.trim()
            : 'Select a role';
        roleSelect.hidden = true;
        roleSelect.required = false;
        roleSelect.setAttribute('aria-hidden', 'true');
        roleSelect.tabIndex = -1;
        rolePickerTrigger.classList.remove('hidden');

        rolePickerOptions.forEach(option => {
            const isSelected = option.dataset.value === roleSelect.value;
            option.setAttribute('aria-selected', String(isSelected));
            option.querySelector('i').classList.toggle('opacity-100', isSelected);
        });

        function setRolePickerOpen(isOpen) {
            rolePickerMenu.hidden = !isOpen;
            rolePickerTrigger.setAttribute('aria-expanded', String(isOpen));
            rolePickerIcon.classList.toggle('rotate-180', isOpen);
        }

        rolePickerTrigger.addEventListener('click', () => {
            setRolePickerOpen(rolePickerMenu.hidden);
        });

        rolePickerOptions.forEach(option => {
            option.addEventListener('click', () => {
                roleSelect.value = option.dataset.value;
                rolePickerLabel.textContent = option.querySelector('span').textContent.trim();
                rolePickerOptions.forEach(item => {
                    const isSelected = item === option;
                    item.setAttribute('aria-selected', String(isSelected));
                    item.querySelector('i').classList.toggle('opacity-100', isSelected);
                });
                rolePickerError.classList.add('hidden');
                rolePickerTrigger.removeAttribute('aria-invalid');
                setRolePickerOpen(false);
            });
        });

        document.addEventListener('click', event => {
            if (!rolePicker.contains(event.target)) {
                setRolePickerOpen(false);
            }
        });

        rolePicker.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !rolePickerMenu.hidden) {
                setRolePickerOpen(false);
                rolePickerTrigger.focus();
            }
        });

        roleSelect.form.addEventListener('submit', event => {
            if (roleSelect.value) {
                return;
            }

            event.preventDefault();
            rolePickerError.classList.remove('hidden');
            rolePickerTrigger.setAttribute('aria-invalid', 'true');
            rolePickerTrigger.focus();
        });
    </script>
@endpush

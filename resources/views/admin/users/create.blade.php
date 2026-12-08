@extends('layouts.admin')

@section('title', 'Add User')
@section('page-heading', 'Add User')

@section('content')
<div class="mx-auto w-full max-w-2xl space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest gold">Management</p>
            <h1 class="mt-1 text-xl font-extrabold sm:text-2xl">Add New User</h1>
            <p class="mt-1 text-xs muted">Create a login account and assign a role.</p>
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

    <section class="surface rounded-2xl border border-[var(--border)] p-4 shadow-sm sm:p-6">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="userId" class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">User ID</label>
                <input id="userId" type="text" value="Assigned automatically after saving" disabled
                       class="w-full cursor-not-allowed rounded-xl border border-[var(--border)] bg-[var(--bg)] px-3 py-2.5 text-xs muted">
                <p class="mt-1 text-[10px] muted">The generated ID will appear in the users list.</p>
            </div>

            <div>
                <label for="name" class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="255"
                       autocomplete="name" class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2.5 text-sm text-[var(--text)] outline-none focus:border-[var(--gold)] focus:ring-2 focus:ring-amber-400/20">
                @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255"
                       autocomplete="email" class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2.5 text-sm text-[var(--text)] outline-none focus:border-[var(--gold)] focus:ring-2 focus:ring-amber-400/20">
                @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="role_id" class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">Role</label>
                <select id="role_id" name="role_id" required
                        class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2.5 text-sm text-[var(--text)] outline-none focus:border-[var(--gold)] focus:ring-2 focus:ring-amber-400/20">
                    <option value="">Select a role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" @selected((string) old('role_id') === (string) $role->id)>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                @if($roles->isEmpty())
                    <p class="mt-1 text-xs text-red-500">No roles are configured. Create a role before adding users.</p>
                @endif
                @error('role_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2.5 text-sm text-[var(--text)] outline-none focus:border-[var(--gold)] focus:ring-2 focus:ring-amber-400/20">
                    @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2.5 text-sm text-[var(--text)] outline-none focus:border-[var(--gold)] focus:ring-2 focus:ring-amber-400/20">
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[var(--border)] pt-4">
                <a href="{{ route('admin.users.index') }}"
                   class="inline-flex min-h-10 items-center rounded-xl border border-[var(--border)] px-4 text-xs font-semibold">
                    Cancel
                </a>
                <button type="submit" @disabled($roles->isEmpty())
                        class="admin-add-btn inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 text-xs disabled:cursor-not-allowed disabled:opacity-50">
                    <i class="fas fa-user-plus"></i> Create User
                </button>
            </div>
        </form>
    </section>
</div>
@endsection

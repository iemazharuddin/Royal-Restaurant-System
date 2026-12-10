@extends('layouts.admin')

@section('title', 'Edit User')
@section('page-heading', 'Edit User')

@section('content')
<div class="mx-auto w-full max-w-none space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest gold">Management</p>
            <h1 class="mt-1 text-lg font-extrabold sm:text-xl">Edit User Role</h1>
            <p class="mt-1 text-[11px] muted">Change the role assigned to this account.</p>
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
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-3">
            @csrf
            @method('PUT')

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <span class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">Name</span>
                    <p class="rounded-xl border border-[var(--border)] bg-[var(--bg)] px-3 py-2 text-xs">{{ $user->name }}</p>
                </div>
                <div>
                    <span class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">Email</span>
                    <p class="rounded-xl border border-[var(--border)] bg-[var(--bg)] px-3 py-2 text-xs">{{ $user->email }}</p>
                </div>
            </div>

            <div>
                <label for="role_id" class="mb-1 block text-[10px] font-bold uppercase tracking-wide muted">Role</label>
                <select id="role_id" name="role_id" required
                        class="min-h-9 w-full rounded-xl border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-xs text-[var(--text)] outline-none transition focus:border-[var(--gold)] focus:ring-2 focus:ring-amber-400/20">
                    <option value="">Select a role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" @selected((string) old('role_id', $user->roles->first()?->id) === (string) $role->id)>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                @error('role_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                <p class="mt-1 text-[10px] muted">Saving replaces this account's current roles with the selected role.</p>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[var(--border)] pt-3">
                <a href="{{ route('admin.users.index') }}"
                   class="inline-flex min-h-9 items-center rounded-xl border border-[var(--border)] px-3.5 text-xs font-semibold transition hover:bg-[var(--bg)]">
                    Cancel
                </a>
                <button type="submit"
                        class="admin-add-btn inline-flex min-h-9 items-center justify-center gap-2 rounded-xl px-3.5 text-xs">
                    <i class="fas fa-save"></i> Save Role
                </button>
            </div>
        </form>
    </section>
</div>
@endsection

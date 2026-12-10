@extends('layouts.admin')

@section('title', 'Users')
@section('page-heading', 'User Management')

@section('content')
<div class="mx-auto w-full max-w-none space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest gold">Management</p>
            <h1 class="mt-1 text-xl font-extrabold sm:text-2xl">User Management</h1>
            <p class="mt-1 text-xs muted">Manage login accounts and their system roles.</p>
        </div>
        @can('users.create')
            <a href="{{ route('admin.users.create') }}"
               class="admin-add-btn inline-flex min-h-10 items-center justify-center gap-2 rounded-xl px-4 text-xs">
                <i class="fas fa-user-plus"></i> Add User
            </a>
        @endcan
    </div>

    @if(session('success'))
        <div class="rounded-xl bg-green-500/10 p-3 text-xs text-green-600">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
    @endif

    <section class="surface overflow-hidden rounded-2xl">
        <header class="flex items-center justify-between gap-3 border-b border-[var(--border)] px-4 py-3">
            <div>
                <h2 class="text-sm font-bold">All Users</h2>
                <p class="mt-0.5 text-[10px] muted">{{ $users->total() }} account(s)</p>
            </div>
        </header>

        <div class="overflow-x-auto">
            <table class="admin-table w-full min-w-[850px] text-left text-xs">
                <thead>
                    <tr>
                        <th class="px-4 py-3 font-bold muted">ID</th>
                        <th class="px-4 py-3 font-bold muted">Name</th>
                        <th class="px-4 py-3 font-bold muted">Email</th>
                        <th class="px-4 py-3 font-bold muted">Role</th>
                        <th class="px-4 py-3 font-bold muted">Date Added</th>
                        <th class="px-4 py-3 font-bold muted">Email Status</th>
                        @if(auth()->user()->can('users.edit') || auth()->user()->can('users.delete'))
                            <th class="sticky right-0 z-10 px-4 py-3 font-bold muted text-right">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="border-t border-[var(--border)] transition-colors hover:bg-[rgba(214,173,105,.055)]">
                            <td class="whitespace-nowrap px-4 py-3 font-mono text-[10px] muted">{{ $user->id }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                @forelse($user->roles as $role)
                                    <span class="mr-1 inline-flex rounded-full bg-blue-500/10 px-2 py-1 text-[10px] font-semibold text-blue-600">
                                        {{ $role->name }}
                                    </span>
                                @empty
                                    <span class="text-[10px] muted">No role</span>
                                @endforelse
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-[10px] muted">{{ $user->created_at?->format('d M Y') ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2 py-1 text-[10px] font-bold {{ $user->hasVerifiedEmail() ? 'bg-green-500/10 text-green-600' : 'bg-amber-500/10 text-amber-600' }}">
                                    {{ $user->hasVerifiedEmail() ? 'Verified' : 'Pending' }}
                                </span>
                            </td>
                            @if(auth()->user()->can('users.edit') || auth()->user()->can('users.delete'))
                                <td class="sticky right-0 z-10 bg-[var(--surface)] px-4 py-3 text-right">
                                    @if($user->is(auth()->user()) || ($user->hasRole('Super Admin') && !auth()->user()->hasRole('Super Admin')))
                                        <span class="text-[10px] muted">Protected</span>
                                    @else
                                        <div class="inline-flex items-center gap-2">
                                            @if(auth()->user()->can('users.edit') && (!$user->hasRole('Super Admin') || auth()->user()->hasRole('Super Admin')))
                                                <a href="{{ route('admin.users.edit', $user) }}"
                                                   class="inline-flex min-h-8 items-center gap-1 rounded-lg bg-gradient-to-br from-amber-400 to-orange-500 px-2.5 text-[10px] font-extrabold text-white shadow-sm transition hover:-translate-y-px"
                                                   aria-label="Edit {{ $user->name }}">
                                                    <i class="fas fa-pen"></i> Edit
                                                </a>
                                            @endif
                                            @can('users.delete')
                                                @if(!$user->hasRole('Super Admin'))
                                                    <form action="{{ route('admin.users.destroy', $user) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Delete this user? This action cannot be undone.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="inline-flex min-h-8 items-center gap-1 rounded-lg bg-gradient-to-br from-rose-400 to-red-600 px-2.5 text-[10px] font-extrabold text-white shadow-sm transition hover:-translate-y-px"
                                                                aria-label="Delete {{ $user->name }}">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                @endif
                                            @endcan
                                        </div>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ (auth()->user()->can('users.edit') || auth()->user()->can('users.delete')) ? 7 : 6 }}" class="py-10 text-center text-xs muted">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="border-t border-[var(--border)] p-4 text-xs">{{ $users->links() }}</div>
        @endif
    </section>
</div>
@endsection

@extends('layouts.admin')

@section('title', $title)
@section('page-heading', $title)

@section('content')

@php
    // Shared icon-button style (Tailwind only)
    $btn = 'inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs text-white shadow-sm ring-1 ring-inset ring-white/20 transition duration-200 hover:-translate-y-0.5 hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2';
    $btnView   = 'bg-gradient-to-br from-sky-400 to-blue-600 shadow-blue-500/30 focus-visible:ring-sky-400';
    $btnEdit   = 'bg-gradient-to-br from-amber-400 to-orange-500 shadow-orange-500/30 focus-visible:ring-amber-400';
    $btnDelete = 'bg-gradient-to-br from-rose-400 to-red-600 shadow-red-500/30 focus-visible:ring-red-400';
    $routeBase = 'admin.' . $resource;
    $has = fn (string $action) => \Illuminate\Support\Facades\Route::has($routeBase . '.' . $action);

    // Black-blue 3D card style (same as dashboard)
    $depth3d = 'shadow-[0_20px_30px_-12px_rgba(3,10,40,.85),inset_0_1px_0_rgba(255,255,255,.22),inset_0_-6px_10px_rgba(0,0,0,.45)] [transform:perspective(900px)_translateZ(0)] hover:[transform:perspective(900px)_rotateX(5deg)_rotateY(-5deg)_translateY(-6px)]';
    $statCards = [
        ['Total Records', $records->total(),                                      'fa-layer-group', 'from-[#2563eb] via-[#0c1d52] to-[#030614]', ''],
        ['On This Page',  $records->count(),                                      'fa-list',        'from-[#0ea5e9] via-[#0a2150] to-[#030614]', ''],
        ['Page',          $records->currentPage() . ' / ' . $records->lastPage(), 'fa-book-open',   'from-[#6366f1] via-[#14184d] to-[#030614]', 'hidden xl:block'],
    ];
    $btnApprove = 'bg-gradient-to-br from-emerald-400 to-emerald-600 shadow-emerald-500/30 focus-visible:ring-emerald-400';
    $btnReject  = 'bg-gradient-to-br from-slate-400 to-slate-600 shadow-slate-500/30 focus-visible:ring-slate-400';
@endphp

<!-- PAGE INTRO -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-5">
    <div>
        <p class="text-[10px] gold font-bold uppercase tracking-widest">Management</p>
        <h1 class="text-xl sm:text-2xl font-extrabold mt-1" style="font-family:'Playfair Display',serif;">
            {{ $title }}
        </h1>
        <p class="text-xs muted mt-1">{{ $description ?? 'Manage your records in one place.' }}</p>
    </div>

    @if($has('create'))
        <a href="{{ route($routeBase . '.create') }}"
           class="admin-add-btn px-4 py-2.5 rounded-xl text-xs inline-flex items-center justify-center gap-2 self-start md:self-auto">
            <i class="fas fa-plus"></i> Add New
        </a>
    @endif
</div>

<!-- FLASH MESSAGES -->
@if(session('success'))
    <div class="mb-4 p-3 rounded-xl bg-green-500/10 text-green-600 text-xs">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-4 p-3 rounded-xl bg-red-500/10 text-red-500 text-xs">{{ $errors->first() }}</div>
@endif

<!-- STAT CARDS (black-blue 3D) -->
<div class="grid grid-cols-2 gap-2.5 sm:gap-3 mb-5 xl:grid-cols-3">
    @foreach($statCards as [$label, $value, $icon, $gradient, $visibility])
        <div class="relative min-w-0 overflow-hidden rounded-2xl border border-white/10 bg-gradient-to-br {{ $gradient }} {{ $visibility }} p-3 text-white transition duration-300 {{ $depth3d }} sm:p-4">
            <span class="pointer-events-none absolute inset-x-0 top-0 h-1/2 rounded-t-2xl bg-gradient-to-b from-white/15 to-transparent"></span>
            <span class="pointer-events-none absolute -bottom-8 -right-6 h-24 w-24 rounded-full bg-blue-400/10 blur-sm"></span>

            <div class="relative flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-[10px] font-medium uppercase tracking-wide text-blue-100/70 sm:text-[11px]">{{ $label }}</p>
                    <h3 class="mt-1 text-lg font-extrabold sm:text-2xl">{{ $value }}</h3>
                </div>

                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-white/30 to-white/5 text-sm shadow-[0_6px_10px_rgba(0,0,0,.45),inset_0_1px_0_rgba(255,255,255,.4)] ring-1 ring-inset ring-white/20 sm:h-10 sm:w-10">
                    <i class="fas {{ $icon }}"></i>
                </span>
            </div>
        </div>
    @endforeach
</div>

<!-- TABLE CARD -->
<div class="surface min-w-0">

    <div class="p-4 border-b flex flex-col md:flex-row gap-3 md:items-center md:justify-between"
         style="border-color:var(--border)">
        <div>
            <h3 class="font-bold text-base">All {{ $title }}</h3>
            <p class="text-[11px] muted mt-0.5">View, search and manage your records.</p>
        </div>

        <div class="relative sm:w-64">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 muted text-[11px]"></i>
            <input type="text" id="searchInput" placeholder="Search {{ strtolower($title) }}..."
                   class="w-full min-h-10 rounded-xl border border-[var(--border)] bg-[var(--surface)] pl-8 pr-3 text-xs text-[var(--text)] shadow-sm outline-none transition focus:border-[var(--gold)] focus:ring-4 focus:ring-amber-400/20">
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="admin-table w-full text-left text-xs min-w-[720px]">
            <thead>
                <tr>
                    <th class="px-4 py-3 muted font-bold">#</th>
                    @foreach($columns as $column)
                        <th class="px-4 py-3 muted font-bold">{{ $column['label'] }}</th>
                    @endforeach
                    <th class="px-4 py-3 muted font-bold text-right">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($records as $record)
                    @php
                        $label = \Illuminate\Support\Str::limit(
                            (string) (data_get($record, $columns[0]['key'] ?? 'id') ?? 'Record #' . $record->id), 60);
                        $searchText = strtolower(collect($columns)->map(fn ($c) => (string) data_get($record, $c['key']))->implode(' '));
                    @endphp

                    <tr class="record-row border-b" style="border-color:var(--border)" data-search="{{ $searchText }}">
                        <td class="px-4 py-2.5 muted">{{ $records->firstItem() + $loop->index }}</td>

                        @foreach($columns as $column)
                            @php $value = data_get($record, $column['key']); @endphp
                            <td class="px-4 py-2.5">
                                @if(($column['type'] ?? null) === 'image' && $value)
                                    <img src="{{ asset('storage/' . $value) }}" alt="{{ $label }}" class="h-9 w-12 rounded-lg object-cover">
                                @elseif($column['key'] === 'rating')
                                    <span class="inline-flex items-center gap-1 text-amber-500 whitespace-nowrap">
                                        @for($star = 1; $star <= 5; $star++)
                                            <i class="fas fa-star {{ $star <= (int) $value ? '' : 'opacity-25' }}"></i>
                                        @endfor
                                        <span class="ml-1 font-bold" style="color:var(--text)">{{ $value }}/5</span>
                                    </span>
                                @elseif($column['key'] === 'is_approved')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold whitespace-nowrap {{ $value ? 'bg-green-500/10 text-green-600' : 'bg-red-500/10 text-red-500' }}">
                                        {{ $value ? 'Approved' : 'Rejected' }}
                                    </span>
                                @elseif(str_starts_with($column['key'], 'is_'))
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold whitespace-nowrap {{ $value ? 'bg-green-500/10 text-green-600' : 'bg-red-500/10 text-red-500' }}">
                                        {{ $value ? 'Yes' : 'No' }}
                                    </span>
                                @elseif($value instanceof \DateTimeInterface)
                                    <span class="muted whitespace-nowrap">{{ $value->format('d M Y H:i') }}</span>
                                @elseif(in_array($column['key'], ['price', 'amount', 'total'], true) && is_numeric($value))
                                    <span class="font-semibold whitespace-nowrap">Rs. {{ number_format((float) $value, 2) }}</span>
                                @else
                                    {{ \Illuminate\Support\Str::limit((string) ($value ?? '—'), 90) }}
                                @endif
                            </td>
                        @endforeach

                        <td class="px-4 py-2.5">
                            <div class="flex items-center justify-end gap-1.5">
                                {{-- Reviews: approve / reject --}}
                                @if($resource === 'reviews' && $has('approval'))
                                    <form action="{{ route($routeBase . '.approval', $record->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="{{ $btn }} {{ $record->is_approved ? $btnReject : $btnApprove }}"
                                                title="{{ $record->is_approved ? 'Reject' : 'Approve' }}">
                                            <i class="fas {{ $record->is_approved ? 'fa-ban' : 'fa-check' }}"></i>
                                        </button>
                                    </form>
                                @endif

                                @if($has('show'))
                                    <a href="{{ route($routeBase . '.show', $record->id) }}" class="{{ $btn }} {{ $btnView }}" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                @endif

                                @if($has('edit'))
                                    <a href="{{ route($routeBase . '.edit', $record->id) }}" class="{{ $btn }} {{ $btnEdit }}" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                @endif

                                @if($has('destroy'))
                                    <form action="{{ route($routeBase . '.destroy', $record->id) }}" method="POST"
                                          data-name="{{ $label }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="openDeleteDialog(this.form)"
                                                class="{{ $btn }} {{ $btnDelete }}" title="Delete" aria-label="Delete {{ $label }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) + 2 }}" class="text-center py-10">
                            <div class="text-3xl muted mb-3"><i class="fas fa-inbox"></i></div>
                            <h3 class="font-bold text-base">No {{ $title }} Found</h3>
                            <p class="text-xs muted mt-1.5">Records will appear here once you add them.</p>
                        </td>
                    </tr>
                @endforelse

                <tr id="noSearchResults" class="hidden">
                    <td colspan="{{ count($columns) + 2 }}" class="text-center py-8 text-xs muted">No matching records found.</td>
                </tr>
            </tbody>
        </table>
    </div>

    @if($records->hasPages())
        <div class="p-4 border-t text-xs" style="border-color:var(--border)">{{ $records->links() }}</div>
    @endif
</div>

<!-- DELETE DIALOG -->
<div id="deleteOverlay" class="fixed inset-0 z-[100] hidden place-items-center bg-[#09120e]/60 p-4 backdrop-blur-sm"
     aria-hidden="true" onclick="if (event.target === this) closeDeleteDialog()">
    <section class="w-full max-w-[320px] rounded-2xl border border-[var(--border)] bg-[var(--surface)] p-[18px] text-[var(--text)] shadow-2xl shadow-black/30"
             role="dialog" aria-modal="true" aria-labelledby="deleteTitle">
        <div class="mb-3 grid h-10 w-10 place-items-center rounded-xl bg-red-500/10 text-sm text-red-500">
            <i class="fas fa-trash-alt"></i>
        </div>
        <h2 id="deleteTitle" class="text-base font-extrabold">Delete record?</h2>
        <p class="muted mt-1.5 text-xs leading-5">
            This will permanently delete <strong id="deleteName" style="color:var(--text);"></strong>.
        </p>
        <div class="mt-5 flex justify-end gap-2">
            <button type="button" id="deleteBack" onclick="closeDeleteDialog()"
                    class="min-h-9 rounded-[10px] border border-[var(--border)] bg-[var(--surface)] px-3.5 text-xs font-bold transition hover:bg-[var(--bg)] focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
                Cancel
            </button>
            <button type="button" onclick="confirmDelete()"
                    class="min-h-9 rounded-[10px] bg-gradient-to-br from-rose-400 to-red-600 px-3.5 text-xs font-bold text-white shadow-md shadow-red-600/25 transition hover:-translate-y-px">
                <i class="fas fa-trash-alt mr-1"></i> Delete
            </button>
        </div>
    </section>
</div>

@endsection

@push('scripts')
<script>
    let deleteForm = null;
    let deleteTrigger = null;
    const overlay = document.getElementById('deleteOverlay');

    function openDeleteDialog(form) {
        deleteForm = form;
        deleteTrigger = document.activeElement;
        document.getElementById('deleteName').textContent = form.dataset.name;
        overlay.classList.replace('hidden', 'grid');
        overlay.setAttribute('aria-hidden', 'false');
        document.getElementById('deleteBack').focus();
    }

    function closeDeleteDialog() {
        overlay.classList.replace('grid', 'hidden');
        overlay.setAttribute('aria-hidden', 'true');
        deleteForm = null;
        deleteTrigger?.focus();
    }

    function confirmDelete() {
        if (!deleteForm) return;
        const form = deleteForm;
        deleteForm = null;
        form.submit();
    }

    // Live search
    document.getElementById('searchInput')?.addEventListener('input', e => {
        const q = e.target.value.toLowerCase().trim();
        const rows = document.querySelectorAll('.record-row');
        let visible = 0;

        rows.forEach(row => {
            const show = (row.dataset.search || '').includes(q);
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        document.getElementById('noSearchResults')
            ?.classList.toggle('hidden', visible !== 0 || rows.length === 0);
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && !overlay.classList.contains('hidden')) closeDeleteDialog();
    });
</script>
@endpush
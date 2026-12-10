@extends('layouts.admin')

@section('title', 'Contact Messages')
@section('page-heading', 'Contact Messages')

@section('content')

@php
    // Shared icon-button style (Tailwind only)
    $btn = 'inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs text-white shadow-sm ring-1 ring-inset ring-white/20 transition duration-200 hover:-translate-y-0.5 hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2';
    $btnView   = 'bg-gradient-to-br from-sky-400 to-blue-600 shadow-blue-500/30 hover:shadow-blue-500/40 focus-visible:ring-sky-400';
    $btnEdit   = 'bg-gradient-to-br from-amber-400 to-orange-500 shadow-orange-500/30 hover:shadow-orange-500/40 focus-visible:ring-amber-400';
    $btnDelete = 'bg-gradient-to-br from-rose-400 to-red-600 shadow-red-500/30 hover:shadow-red-500/40 focus-visible:ring-red-400';
@endphp

<!-- PAGE INTRO -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-5">

    <div>
        <p class="text-[10px] gold font-bold uppercase tracking-widest">Management</p>

        <h1 class="text-xl sm:text-2xl font-extrabold mt-1"
            style="font-family:'Playfair Display',serif;">
            Contact Messages
        </h1>

        <p class="text-xs muted mt-1">
            Manage messages received from website visitors.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5 self-start md:self-auto">

        <div class="surface flex h-9 items-center rounded-xl px-3">
            <span class="text-xs gold">
                Total Messages: <strong>{{ $messages->total() }}</strong>
            </span>
        </div>

        <a href="{{ route('admin.contacts.create') }}"
           class="admin-add-btn px-4 py-2.5 rounded-xl text-xs inline-flex items-center justify-center gap-2">
            <i class="fas fa-plus"></i>
            Add New Message
        </a>

    </div>

</div>

<!-- FLASH MESSAGES -->
@if(session('success'))
    <div class="mb-4 p-3 rounded-xl bg-green-500/10 text-green-600 text-xs">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-4 p-3 rounded-xl bg-red-500/10 text-red-500 text-xs">
        {{ $errors->first() }}
    </div>
@endif

<!-- MESSAGES TABLE -->
<div class="surface min-w-0 overflow-hidden">

    <div class="p-4 border-b flex flex-col md:flex-row gap-3 md:items-center md:justify-between"
         style="border-color:var(--border)">

        <div>
            <h3 class="font-bold text-base">All Messages</h3>
            <p class="text-[11px] muted mt-0.5">
                View, search and manage visitor messages.
            </p>
        </div>

        <div class="relative sm:w-60">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 muted text-[11px]"></i>

            <input type="text"
                   id="searchInput"
                   placeholder="Search messages..."
                   class="w-full min-h-10 rounded-xl border border-[var(--border)] bg-[var(--surface)] pl-8 pr-3 text-xs text-[var(--text)] shadow-sm outline-none transition focus:border-[var(--gold)] focus:ring-4 focus:ring-amber-400/20">
        </div>

    </div>

    <div class="overflow-x-auto">

        <table class="admin-table w-full text-left text-xs min-w-[820px]" id="contactTable">

            <thead>
                <tr>
                    <th class="px-4 py-3 muted font-bold">#</th>
                    <th class="px-4 py-3 muted font-bold">Sender</th>
                    <th class="px-4 py-3 muted font-bold">Subject</th>
                    <th class="px-4 py-3 muted font-bold">Message</th>
                    <th class="px-4 py-3 muted font-bold">Date</th>
                    <th class="px-4 py-3 muted font-bold text-right">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($messages as $message)

                    <tr class="contact-row border-b"
                        style="border-color:var(--border)"
                        data-search="{{ strtolower($message->name.' '.$message->email.' '.($message->subject ?? '').' '.$message->message) }}">

                        <!-- # -->
                        <td class="px-4 py-2.5 muted">
                            {{ $messages->firstItem() + $loop->index }}
                        </td>

                        <!-- SENDER -->
                        <td class="px-4 py-2.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center text-gold text-xs shrink-0 bg-gradient-to-br from-[#2c4236] to-[#111c18]">
                                    <i class="fas fa-envelope"></i>
                                </div>

                                <div class="min-w-0">
                                    <p class="font-bold text-[13px] leading-tight">{{ $message->name }}</p>
                                    <p class="text-[10px] muted mt-0.5">{{ $message->email }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- SUBJECT -->
                        <td class="px-4 py-2.5 max-w-[180px]">
                            <p class="truncate">{{ $message->subject ?: 'No Subject' }}</p>
                        </td>

                        <!-- MESSAGE -->
                        <td class="px-4 py-2.5 muted max-w-[240px]">
                            <p class="truncate">{{ $message->message }}</p>
                        </td>

                        <!-- DATE -->
                        <td class="px-4 py-2.5 muted whitespace-nowrap">
                            {{ $message->created_at?->format('d M Y') ?? '—' }}
                        </td>

                        <!-- ACTIONS -->
                        <td class="px-4 py-2.5">
                            <div class="flex flex-nowrap items-center justify-end gap-1.5">

                                {{-- VIEW --}}
                                <a href="{{ route('admin.contacts.show', $message->id) }}"
                                   class="{{ $btn }} {{ $btnView }}"
                                   title="View"
                                   aria-label="View message from {{ $message->name }}">
                                    <i class="fas fa-eye"></i>
                                </a>

                                {{-- EDIT --}}
                                <a href="{{ route('admin.contacts.edit', $message->id) }}"
                                   class="{{ $btn }} {{ $btnEdit }}"
                                   title="Edit"
                                   aria-label="Edit message from {{ $message->name }}">
                                    <i class="fas fa-pen"></i>
                                </a>

                                {{-- DELETE --}}
                                <form action="{{ route('admin.contacts.destroy', $message->id) }}"
                                      method="POST"
                                      data-contact-delete="{{ $message->name }}"
                                      data-contact-subject="{{ $message->subject ?: 'No Subject' }}">
                                    @csrf
                                    @method('DELETE')

                                    <button type="button"
                                            onclick="openContactDeleteDialog(this.form)"
                                            class="{{ $btn }} {{ $btnDelete }}"
                                            title="Delete"
                                            aria-label="Delete message from {{ $message->name }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center py-10">

                            <div class="text-3xl muted mb-3">
                                <i class="fas fa-envelope-open-text"></i>
                            </div>

                            <h3 class="font-bold text-base">No Messages Found</h3>

                            <p class="text-xs muted mt-1.5">
                                Contact messages will appear here.
                            </p>

                        </td>
                    </tr>

                @endforelse

                <tr id="noSearchResults" class="hidden">
                    <td colspan="6" class="text-center py-8 text-xs muted">
                        No matching messages found.
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    <!-- PAGINATION -->
    @if($messages->hasPages())
        <div class="p-4 border-t text-xs" style="border-color:var(--border)">
            {{ $messages->links() }}
        </div>
    @endif

</div>

<!-- DELETE DIALOG -->
<div id="contactDeleteOverlay"
     class="fixed inset-0 z-[100] hidden place-items-center bg-[#09120e]/60 p-4 backdrop-blur-sm"
     aria-hidden="true"
     onclick="if (event.target === this) closeContactDeleteDialog()">

    <section class="w-full max-w-[320px] rounded-2xl border border-[var(--border)] bg-[var(--surface)] p-[18px] text-[var(--text)] shadow-2xl shadow-black/30"
             role="dialog" aria-modal="true" aria-labelledby="contactDeleteTitle">

        <div class="mb-3 grid h-10 w-10 place-items-center rounded-xl bg-red-500/10 text-sm text-red-500">
            <i class="fas fa-trash-alt"></i>
        </div>

        <h2 id="contactDeleteTitle" class="text-base font-extrabold">Delete message?</h2>

        <p class="muted mt-1.5 text-xs leading-5">
            This will permanently remove the message. This action cannot be undone.
        </p>

        <div class="mt-3 flex items-center gap-2.5 rounded-xl border border-[var(--border)] bg-[var(--bg)] px-3 py-2.5">
            <div class="w-8 h-8 shrink-0 rounded-lg flex items-center justify-center text-gold text-xs bg-gradient-to-br from-[#2c4236] to-[#111c18]">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="min-w-0">
                <p id="contactDeleteName" class="font-bold text-[13px] leading-tight truncate"></p>
                <p id="contactDeleteSubject" class="text-[10px] muted mt-0.5 truncate"></p>
            </div>
        </div>

        <div class="mt-5 flex justify-end gap-2">
            <button type="button"
                    id="contactDeleteBack"
                    class="min-h-9 rounded-[10px] border border-[var(--border)] bg-[var(--surface)] px-3.5 text-xs font-bold text-[var(--text)] transition hover:bg-[var(--bg)] focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-400"
                    onclick="closeContactDeleteDialog()">
                Cancel
            </button>

            <button type="button"
                    class="min-h-9 rounded-[10px] bg-gradient-to-br from-rose-400 to-red-600 px-3.5 text-xs font-bold text-white shadow-md shadow-red-600/25 transition hover:-translate-y-px"
                    onclick="confirmContactDelete()">
                <i class="fas fa-trash-alt mr-1"></i> Delete
            </button>
        </div>

    </section>
</div>

@endsection

@push('scripts')
<script>
    let contactDeleteForm = null;
    let contactDeleteTrigger = null;

    const contactOverlay = document.getElementById('contactDeleteOverlay');

    function openContactDeleteDialog(form) {
        contactDeleteForm = form;
        contactDeleteTrigger = document.activeElement;

        document.getElementById('contactDeleteName').textContent = form.dataset.contactDelete;
        document.getElementById('contactDeleteSubject').textContent = form.dataset.contactSubject || 'No Subject';

        contactOverlay.classList.remove('hidden');
        contactOverlay.classList.add('grid');
        contactOverlay.setAttribute('aria-hidden', 'false');
        document.getElementById('contactDeleteBack').focus();
    }

    function closeContactDeleteDialog() {
        contactOverlay.classList.add('hidden');
        contactOverlay.classList.remove('grid');
        contactOverlay.setAttribute('aria-hidden', 'true');
        contactDeleteForm = null;
        contactDeleteTrigger?.focus();
    }

    function confirmContactDelete() {
        if (!contactDeleteForm) return;

        const form = contactDeleteForm;
        contactDeleteForm = null;
        form.submit();
    }

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !contactOverlay.classList.contains('hidden')) {
            closeContactDeleteDialog();
        }
    });

    // Message search
    const searchInput = document.getElementById('searchInput');

    function filterMessages() {
        const search = searchInput.value.toLowerCase().trim();
        const rows = document.querySelectorAll('.contact-row');

        let visibleCount = 0;

        rows.forEach(row => {
            const show = (row.dataset.search || '').includes(search);

            row.style.display = show ? '' : 'none';

            if (show) visibleCount++;
        });

        const noResults = document.getElementById('noSearchResults');

        if (noResults) {
            noResults.classList.toggle('hidden', visibleCount !== 0 || rows.length === 0);
        }
    }

    searchInput?.addEventListener('input', filterMessages);
</script>
@endpush
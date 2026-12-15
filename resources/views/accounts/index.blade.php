@extends('layouts.app')
@section('title', 'Account Management')
@section('group', 'File Maintenance')
@section('desc', 'Create, edit, deactivate and reset passwords for user accounts.')
@section('content')
@php($filters = $filters ?? [])

<div class="grid">
    <div class="card stat"><span>Total Accounts</span><b>{{ $stats['total'] }}</b></div>
    <div class="card stat"><span>Active</span><b class="ok">{{ $stats['active'] }}</b></div>
    <div class="card stat"><span>Inactive</span><b class="bad">{{ $stats['inactive'] }}</b></div>
</div>

<div class="card">
    <form method="GET" action="{{ route('accounts.index') }}" class="bar" role="search">
        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name or email…" aria-label="Search accounts">
        <select name="role" aria-label="Filter by role">
            <option value="">All roles</option>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}" @selected(($filters['role'] ?? '') == $role->id)>{{ $role->name }}</option>
            @endforeach
        </select>
        <select name="status" aria-label="Filter by status">
            <option value="">All statuses</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        <button type="submit" class="g">Filter</button>
        @if (array_filter($filters))
            <a href="{{ route('accounts.index') }}" class="acc-link">Clear</a>
        @endif
        <button type="button" data-acc-open="acc-create">+ Add New</button>
    </form>

    <div class="tw"><table>
        <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th><th></th></tr>
        @forelse ($items as $item)
            <tr>
                <td>
                    <span class="acc-user">
                        <span class="acc-av" aria-hidden="true">{{ strtoupper(mb_substr($item->name, 0, 1)) }}</span>
                        {{ $item->name }}
                        @if ($item->id === auth()->id())<span class="pill">You</span>@endif
                    </span>
                </td>
                <td>{{ $item->email }}</td>
                <td><span class="pill">{{ $item->role?->name ?? 'No role' }}</span></td>
                <td><span class="acc-st {{ $item->isActive() ? 'ok' : 'bad' }}">{{ $item->status }}</span></td>
                <td>{{ $item->created_at?->format('M d, Y') }}</td>
                <td class="acc-act">
                    <button type="button" class="g"
                        data-acc-edit
                        data-id="{{ $item->id }}"
                        data-name="{{ $item->name }}"
                        data-email="{{ $item->email }}"
                        data-role="{{ $item->role_id }}"
                        data-status="{{ $item->status }}">Edit</button>
                    <button type="button" class="g" data-acc-reset data-id="{{ $item->id }}" data-name="{{ $item->name }}">Reset Password</button>
                    @if ($item->id !== auth()->id())
                        <form method="POST" action="{{ route('accounts.status', $item->id) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="g">{{ $item->isActive() ? 'Deactivate' : 'Activate' }}</button>
                        </form>
                        <form method="POST" action="{{ route('accounts.destroy', $item->id) }}" data-acc-confirm="Delete the account of {{ $item->name }}? This cannot be undone.">
                            @csrf @method('DELETE')
                            <button type="submit" class="d">Delete</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="acc-empty">No accounts found{{ array_filter($filters) ? ' for the selected filters' : '' }}.</td></tr>
        @endforelse
    </table></div>

    @if ($items->total() > 0)
        <div class="acc-pager">
            <small>Showing {{ $items->firstItem() }}–{{ $items->lastItem() }} of {{ $items->total() }}</small>
            <span>
                @if ($items->onFirstPage())
                    <button type="button" class="g" disabled>Previous</button>
                @else
                    <a class="btn acc-g" href="{{ $items->previousPageUrl() }}">Previous</a>
                @endif
                <small class="acc-page">Page {{ $items->currentPage() }} of {{ $items->lastPage() }}</small>
                @if ($items->hasMorePages())
                    <a class="btn acc-g" href="{{ $items->nextPageUrl() }}">Next</a>
                @else
                    <button type="button" class="g" disabled>Next</button>
                @endif
            </span>
        </div>
    @endif
</div>

{{-- Add account --}}
<dialog id="acc-create" class="acc-dlg" @if ($errors->create->any()) data-acc-autoopen @endif>
    <form method="POST" action="{{ route('accounts.store') }}" class="acc-form">
        @csrf
        <h3>Add Account</h3>
        @if ($errors->create->any())
            <ul class="acc-err">@foreach ($errors->create->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        @endif
        <label>Full name<input name="name" value="{{ $errors->create->any() ? old('name') : '' }}" required maxlength="255"></label>
        <label>Email<input type="email" name="email" value="{{ $errors->create->any() ? old('email') : '' }}" required maxlength="255"></label>
        <div class="acc-row">
            <label>Role
                <select name="role_id">
                    <option value="">No role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected($errors->create->any() && old('role_id') == $role->id)>{{ $role->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Status
                <select name="status">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected($errors->create->any() && old('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <div class="acc-row">
            <label>Password<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
            <label>Confirm password<input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></label>
        </div>
        <div class="acc-foot">
            <button type="button" class="g" data-acc-close>Cancel</button>
            <button type="submit">Create Account</button>
        </div>
    </form>
</dialog>

{{-- Edit account --}}
<dialog id="acc-edit" class="acc-dlg" @if ($errors->edit->any()) data-acc-autoopen @endif>
    <form method="POST" action="" class="acc-form" data-acc-base="{{ url('accounts') }}">
        @csrf @method('PUT')
        <input type="hidden" name="edit_id" value="{{ $errors->edit->any() ? old('edit_id') : '' }}">
        <h3>Edit Account</h3>
        @if ($errors->edit->any())
            <ul class="acc-err">@foreach ($errors->edit->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        @endif
        <label>Full name<input name="name" value="{{ $errors->edit->any() ? old('name') : '' }}" required maxlength="255"></label>
        <label>Email<input type="email" name="email" value="{{ $errors->edit->any() ? old('email') : '' }}" required maxlength="255"></label>
        <div class="acc-row">
            <label>Role
                <select name="role_id">
                    <option value="">No role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected($errors->edit->any() && old('role_id') == $role->id)>{{ $role->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Status
                <select name="status">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected($errors->edit->any() && old('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <div class="acc-foot">
            <button type="button" class="g" data-acc-close>Cancel</button>
            <button type="submit">Save Changes</button>
        </div>
    </form>
</dialog>

{{-- Reset password --}}
<dialog id="acc-reset" class="acc-dlg" @if ($errors->reset->any()) data-acc-autoopen @endif>
    <form method="POST" action="" class="acc-form" data-acc-base="{{ url('accounts') }}">
        @csrf @method('PATCH')
        <input type="hidden" name="reset_id" value="{{ $errors->reset->any() ? old('reset_id') : '' }}">
        <input type="hidden" name="reset_name" value="{{ $errors->reset->any() ? old('reset_name') : '' }}">
        <h3>Reset Password</h3>
        <p class="sub" data-acc-reset-for></p>
        @if ($errors->reset->any())
            <ul class="acc-err">@foreach ($errors->reset->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        @endif
        <label>New password<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
        <label>Confirm new password<input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"></label>
        <div class="acc-foot">
            <button type="button" class="g" data-acc-close>Cancel</button>
            <button type="submit">Reset Password</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';
    var edit = document.getElementById('acc-edit');
    var reset = document.getElementById('acc-reset');

    function open(dlg) { if (dlg && !dlg.open) dlg.showModal(); }

    function fillEdit(id, name, email, role, status) {
        var f = edit.querySelector('form');
        var el = f.elements;
        f.action = f.dataset.accBase + '/' + id;
        el['edit_id'].value = id;
        if (name !== undefined) {
            el['name'].value = name;
            el['email'].value = email;
            el['role_id'].value = role || '';
            el['status'].value = status;
        }
    }

    function fillReset(id, name) {
        var f = reset.querySelector('form');
        f.action = f.dataset.accBase + '/' + id + '/password';
        f.elements['reset_id'].value = id;
        f.elements['reset_name'].value = name;
        reset.querySelector('[data-acc-reset-for]').textContent = 'Set a new password for ' + name + '.';
    }

    document.addEventListener('click', function (e) {
        var t = e.target.closest('[data-acc-open],[data-acc-edit],[data-acc-reset],[data-acc-close]');
        if (!t) return;
        if (t.hasAttribute('data-acc-open')) {
            var dlg = document.getElementById(t.getAttribute('data-acc-open'));
            dlg.querySelectorAll('.acc-err').forEach(function (el) { el.remove(); });
            open(dlg);
        } else if (t.hasAttribute('data-acc-edit')) {
            edit.querySelectorAll('.acc-err').forEach(function (el) { el.remove(); });
            fillEdit(t.dataset.id, t.dataset.name, t.dataset.email, t.dataset.role, t.dataset.status);
            open(edit);
        } else if (t.hasAttribute('data-acc-reset')) {
            reset.querySelector('form').reset();
            reset.querySelectorAll('.acc-err').forEach(function (el) { el.remove(); });
            fillReset(t.dataset.id, t.dataset.name);
            open(reset);
        } else {
            t.closest('dialog').close();
        }
    });

    // Close when clicking the backdrop.
    document.querySelectorAll('.acc-dlg').forEach(function (dlg) {
        dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });
    });

    document.querySelectorAll('[data-acc-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(form.getAttribute('data-acc-confirm'))) e.preventDefault();
        });
    });

    // Re-open the dialog that failed validation, keeping the user's input.
    var failed = document.querySelector('.acc-dlg[data-acc-autoopen]');
    if (failed) {
        var el = failed.querySelector('form').elements;
        if (failed === edit && el['edit_id'].value) fillEdit(el['edit_id'].value);
        if (failed === reset && el['reset_id'].value) fillReset(el['reset_id'].value, el['reset_name'].value);
        open(failed);
    }
})();
</script>
@endpush

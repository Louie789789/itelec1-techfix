<style>
  .admin-nav{display:flex;gap:8px;margin-bottom:18px;flex-wrap:wrap}
  .admin-nav a{padding:7px 14px;border-radius:8px;border:1px solid var(--border-subtle);background:var(--bg-elevated);color:var(--text-secondary);text-decoration:none;font-size:.88rem;font-weight:600}
  .admin-nav a:hover{border-color:var(--accent-primary);color:var(--text-primary)}
  main form.inline-form:not(.filter-form){background:none;border:0;padding:0;margin:0;max-width:none;box-shadow:none;display:flex;gap:8px;align-items:center}
  main form.inline-form:not(.filter-form) div{margin:0}
  main form.inline-form select{width:auto;padding:7px 10px}
  button.btn-danger[type="submit"]{background:var(--danger);border-color:var(--danger);color:#fff}
  form.inline-form button{padding:6px 12px;font-size:.85rem}
  .link-btn{color:var(--accent-secondary);text-decoration:none;font-weight:600;font-size:.9rem}
  .field-error{color:#f87171;font-size:.8rem;display:block;margin-top:4px}
</style>
<div class="admin-nav">
  <a href="{{ route('admin.catalog.index') }}">Manage Catalog</a>
  <a href="{{ route('admin.tickets.index') }}">Repair Ticket Statuses</a>
  <a href="{{ route('api.catalog') }}" target="_blank">JSON API</a>
</div>
@if (session('success'))
  <div role="alert">{{ session('success') }}</div>
@endif

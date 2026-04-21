import { useState } from 'react';
import Layout from '../Layouts/Layout';

const allMessages = [
  { id: 'MSG-1023', subject: 'Welcome flow update', sender: 'DialogHub', status: 'Sent', date: 'Apr 14, 2026', recipients: '4,200', opened: '3,276', openRate: '78%' },
  { id: 'MSG-1022', subject: 'Feature launch announcement', sender: 'DialogHub', status: 'Scheduled', date: 'Apr 16, 2026', recipients: '2,800', opened: '—', openRate: '—' },
  { id: 'MSG-1021', subject: 'Retention check-in nudge', sender: 'Support', status: 'Draft', date: 'Apr 11, 2026', recipients: '1,700', opened: '—', openRate: '—' },
  { id: 'MSG-1018', subject: 'Promo: 20% off this weekend', sender: 'Marketing', status: 'Sent', date: 'Apr 9, 2026', recipients: '8,100', opened: '6,399', openRate: '79%' },
  { id: 'MSG-1015', subject: 'Account security alert', sender: 'System', status: 'Sent', date: 'Apr 7, 2026', recipients: '12,400', opened: '10,292', openRate: '83%' },
  { id: 'MSG-1012', subject: 'Onboarding day 3 tip', sender: 'DialogHub', status: 'Failed', date: 'Apr 5, 2026', recipients: '940', opened: '0', openRate: '0%' },
  { id: 'MSG-1008', subject: 'Monthly digest — March', sender: 'DialogHub', status: 'Sent', date: 'Apr 1, 2026', recipients: '5,500', opened: '4,180', openRate: '76%' },
];

const statusBadge = {
  Sent: 'badge-sent',
  Scheduled: 'badge-scheduled',
  Draft: 'badge-draft',
  Failed: 'badge-failed',
};

const statusDot = {
  Sent: 'bg-emerald-400',
  Scheduled: 'bg-amber-400',
  Draft: 'bg-slate-500',
  Failed: 'bg-red-400',
};

const summaryStats = [
  { label: 'Total Sent', value: '30,940', icon: '📤', color: 'text-indigo-400' },
  { label: 'Avg. Open Rate', value: '79.2%', icon: '👁️', color: 'text-violet-400' },
  { label: 'Click Rate', value: '34.1%', icon: '🖱️', color: 'text-emerald-400' },
  { label: 'Conversions', value: '1,241', icon: '✅', color: 'text-amber-400' },
];

const STATUS_FILTERS = ['All', 'Sent', 'Scheduled', 'Draft', 'Failed'];

export default function MessageHistory() {
  const [activeFilter, setActiveFilter] = useState('All');
  const [search, setSearch] = useState('');
  const [sortAsc, setSortAsc] = useState(false);
  const [page, setPage] = useState(1);
  const PER_PAGE = 5;

  const filtered = allMessages
    .filter((m) => activeFilter === 'All' || m.status === activeFilter)
    .filter((m) =>
      search === '' ||
      m.subject.toLowerCase().includes(search.toLowerCase()) ||
      m.id.toLowerCase().includes(search.toLowerCase())
    )
    .sort((a, b) => sortAsc
      ? new Date(a.date) - new Date(b.date)
      : new Date(b.date) - new Date(a.date)
    );

  const totalPages = Math.ceil(filtered.length / PER_PAGE);
  const paginated = filtered.slice((page - 1) * PER_PAGE, page * PER_PAGE);

  return (
    <div className="space-y-6">
      {/* Summary stats */}
      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        {summaryStats.map((s) => (
          <div key={s.label} className="card flex items-center gap-4">
            <span className="text-2xl">{s.icon}</span>
            <div>
              <p className={`text-xl font-bold ${s.color}`}>{s.value}</p>
              <p className="text-xs text-slate-500">{s.label}</p>
            </div>
          </div>
        ))}
      </div>

      {/* Main table card */}
      <div className="card">
        {/* Top bar */}
        <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <p className="text-xs font-semibold uppercase tracking-widest text-slate-600">History</p>
            <h2 className="mt-1 text-xl font-bold text-slate-100">Message Activity</h2>
          </div>
          <div className="flex flex-wrap gap-2">
            <button id="filter-btn" className="btn-secondary text-xs px-3 py-1.5 gap-1.5">
              <svg viewBox="0 0 24 24" className="h-3.5 w-3.5" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
              </svg>
              Filter
            </button>
            <button id="export-csv-btn" className="btn-primary text-xs px-3 py-1.5 gap-1.5">
              <svg viewBox="0 0 24 24" className="h-3.5 w-3.5" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3" />
              </svg>
              Export CSV
            </button>
          </div>
        </div>

        {/* Filter pills + search */}
        <div className="mt-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div className="flex flex-wrap gap-2">
            {STATUS_FILTERS.map((f) => (
              <button
                key={f}
                id={`filter-${f.toLowerCase()}`}
                onClick={() => { setActiveFilter(f); setPage(1); }}
                className={`rounded-full px-4 py-1.5 text-xs font-semibold transition ${
                  activeFilter === f
                    ? 'bg-indigo-600 text-white shadow shadow-indigo-500/30'
                    : 'border border-slate-800 bg-slate-800/50 text-slate-500 hover:border-slate-700 hover:text-slate-300'
                }`}
              >
                {f}
              </button>
            ))}
          </div>
          <div className="relative">
            <span className="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-500">
              <svg viewBox="0 0 24 24" className="h-3.5 w-3.5" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <circle cx="11" cy="11" r="8" /><path d="M21 21l-4.35-4.35" />
              </svg>
            </span>
            <input
              id="history-search"
              type="search"
              placeholder="Search by subject or ID…"
              value={search}
              onChange={(e) => { setSearch(e.target.value); setPage(1); }}
              className="form-input py-2 pl-9 text-xs"
            />
          </div>
        </div>

        {/* Table */}
        <div className="mt-5 overflow-hidden rounded-xl border border-slate-800">
          {/* Header */}
          <div className="hidden grid-cols-[80px_1fr_100px_80px_90px_90px_60px] gap-4 bg-slate-800/60 px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500 md:grid">
            <div>ID</div>
            <div>Subject</div>
            <div>Sender</div>
            <div>Status</div>
            <div
              className="flex cursor-pointer items-center gap-1 transition hover:text-slate-300"
              onClick={() => setSortAsc((v) => !v)}
            >
              Date {sortAsc ? '↑' : '↓'}
            </div>
            <div className="text-right">Recipients</div>
            <div className="text-right">Rate</div>
          </div>

          {/* Rows */}
          <div className="divide-y divide-slate-800">
            {paginated.length === 0 ? (
              <div className="py-16 text-center text-sm text-slate-600">No messages found.</div>
            ) : (
              paginated.map((m) => (
                <div
                  key={m.id}
                  className="table-row-hover grid gap-4 px-5 py-4 text-sm md:grid-cols-[80px_1fr_100px_80px_90px_90px_60px] md:items-center"
                >
                  <div className="font-mono text-xs font-semibold text-slate-400">{m.id}</div>
                  <div className="font-medium text-slate-200 truncate pr-2">{m.subject}</div>
                  <div className="text-xs text-slate-500">{m.sender}</div>
                  <div>
                    <span className={statusBadge[m.status]}>
                      <span className={`h-1.5 w-1.5 rounded-full ${statusDot[m.status]}`} />
                      {m.status}
                    </span>
                  </div>
                  <div className="text-xs text-slate-500">{m.date}</div>
                  <div className="text-right text-sm font-medium text-slate-300">{m.recipients}</div>
                  <div className={`text-right text-xs font-semibold ${m.openRate === '—' || m.openRate === '0%' ? 'text-slate-600' : 'text-emerald-400'}`}>
                    {m.openRate}
                  </div>
                </div>
              ))
            )}
          </div>
        </div>

        {/* Pagination */}
        <div className="mt-4 flex items-center justify-between text-sm text-slate-500">
          <span>
            Showing {paginated.length} of {filtered.length} messages
          </span>
          <div className="flex gap-1">
            <button
              id="page-prev-btn"
              disabled={page === 1}
              onClick={() => setPage((p) => p - 1)}
              className="rounded-lg border border-slate-800 bg-slate-800/40 px-3 py-1.5 text-xs font-medium text-slate-400 transition hover:border-slate-700 hover:text-slate-200 disabled:cursor-not-allowed disabled:opacity-30"
            >
              ← Prev
            </button>
            {Array.from({ length: totalPages }, (_, i) => i + 1).map((p) => (
              <button
                key={p}
                id={`page-${p}-btn`}
                onClick={() => setPage(p)}
                className={`rounded-lg border px-3 py-1.5 text-xs font-semibold transition ${
                  page === p
                    ? 'border-indigo-500/50 bg-indigo-600 text-white'
                    : 'border-slate-800 bg-slate-800/40 text-slate-500 hover:border-slate-700 hover:text-slate-200'
                }`}
              >
                {p}
              </button>
            ))}
            <button
              id="page-next-btn"
              disabled={page === totalPages || totalPages === 0}
              onClick={() => setPage((p) => p + 1)}
              className="rounded-lg border border-slate-800 bg-slate-800/40 px-3 py-1.5 text-xs font-medium text-slate-400 transition hover:border-slate-700 hover:text-slate-200 disabled:cursor-not-allowed disabled:opacity-30"
            >
              Next →
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}

MessageHistory.layout = (page) => <Layout>{page}</Layout>;

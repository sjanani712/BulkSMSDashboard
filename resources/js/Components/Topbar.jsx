import { useState } from 'react';
import { usePage } from '@inertiajs/inertia-react';

const titleMap = {
  Dashboard:      { title: 'Dashboard',        subtitle: 'Overview of your message campaigns' },
  Campaigns:      { title: 'Campaigns',         subtitle: 'Manage and track your SMS campaigns' },
  Templates:      { title: 'Templates',         subtitle: 'Reusable message templates library' },
  AddressBook:    { title: 'Address Book',      subtitle: 'Manage your contacts and groups' },
  MessageHistory: { title: 'Reports',           subtitle: 'Browse and filter past campaigns' },
  SendMessage:    { title: 'Send Message',      subtitle: 'Compose and send SMS messages' },
};

export default function Topbar() {
  const { component } = usePage();
  const page = titleMap[component] || titleMap.Dashboard;
  const [notifOpen, setNotifOpen] = useState(false);
  const [userOpen, setUserOpen]   = useState(false);

  return (
    <header className="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-slate-200 bg-white/90 px-6 backdrop-blur-md shadow-sm">

      {/* ── Page title ─────────────────────────── */}
      <div className="hidden min-w-0 flex-1 lg:block">
        <h1 className="truncate text-base font-bold text-slate-800">{page.title}</h1>
        <p className="truncate text-xs text-slate-400">{page.subtitle}</p>
      </div>

      {/* ── Search ─────────────────────────────── */}
      <div className="relative flex-1 lg:max-w-xs">
        <span className="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
          <svg viewBox="0 0 24 24" className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
            <circle cx="11" cy="11" r="8" />
            <path d="M21 21l-4.35-4.35" />
          </svg>
        </span>
        <input
          id="topbar-search"
          type="search"
          placeholder="Search messages…"
          className="w-full rounded-xl border border-slate-200 bg-slate-50 py-2 pl-9 pr-4 text-sm text-slate-700 placeholder-slate-400 transition focus:border-blue-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/15"
        />
      </div>

      {/* ── Right actions ──────────────────────── */}
      <div className="flex items-center gap-2">

        {/* Quick send button */}
        <button
          className="hidden items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold text-white transition-all sm:flex"
          style={{ background: 'linear-gradient(135deg, #2563EB 0%, #1E40AF 100%)', boxShadow: '0 4px 12px rgba(37,99,235,0.3)' }}
        >
          <svg viewBox="0 0 24 24" className="h-3.5 w-3.5" fill="none" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round">
            <path d="M22 2L11 13M22 2L15 22l-4-9-9-4 20-7z" />
          </svg>
          New Campaign
        </button>

        <div className="h-6 w-px bg-slate-200" />

        {/* ── Notifications ──────────────────── */}
        <div className="relative">
          <button
            id="notif-btn"
            onClick={() => { setNotifOpen((v) => !v); setUserOpen(false); }}
            className="relative flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 shadow-sm transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600"
          >
            <svg viewBox="0 0 24 24" className="h-4.5 w-4.5" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
              <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0" />
            </svg>
            <span className="absolute right-2 top-2 h-2 w-2 rounded-full bg-blue-500 ring-2 ring-white pulse-dot" />
          </button>

          {notifOpen && (
            <div className="absolute right-0 top-11 z-50 w-76 rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-200/80">
              <div className="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                <p className="text-sm font-semibold text-slate-800">Notifications</p>
                <span className="rounded-full bg-blue-100 px-2 py-0.5 text-[10px] font-bold text-blue-600">3 new</span>
              </div>
              {[
                { text: 'Campaign "Welcome flow" delivered', time: '2 min ago',  dot: 'bg-emerald-400' },
                { text: 'New template approved by team',    time: '1 hr ago',   dot: 'bg-blue-400' },
                { text: 'Weekly report is ready',          time: 'Yesterday',  dot: 'bg-amber-400' },
              ].map((n, i) => (
                <div key={i} className="flex cursor-pointer items-start gap-3 px-4 py-3 transition hover:bg-slate-50">
                  <span className={`mt-1.5 h-2 w-2 flex-shrink-0 rounded-full ${n.dot}`} />
                  <div className="min-w-0 flex-1">
                    <p className="text-sm text-slate-700">{n.text}</p>
                    <p className="mt-0.5 text-xs text-slate-400">{n.time}</p>
                  </div>
                </div>
              ))}
              <div className="border-t border-slate-100 px-4 py-3">
                <button className="text-xs font-semibold text-blue-600 transition hover:text-blue-700">View all notifications →</button>
              </div>
            </div>
          )}
        </div>

        {/* ── User dropdown ──────────────────── */}
        <div className="relative">
          <button
            id="user-menu-btn"
            onClick={() => { setUserOpen((v) => !v); setNotifOpen(false); }}
            className="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-sm shadow-sm transition hover:border-blue-300 hover:bg-blue-50"
          >
            <div
              className="flex h-7 w-7 items-center justify-center rounded-lg text-xs font-bold text-white"
              style={{ background: 'linear-gradient(135deg, #2563EB 0%, #38BDF8 100%)' }}
            >
              AL
            </div>
            <span className="hidden font-medium text-slate-700 sm:block">Alex Lee</span>
            <svg viewBox="0 0 24 24" className="h-3.5 w-3.5 text-slate-400" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round">
              <path d="M6 9l6 6 6-6" />
            </svg>
          </button>

          {userOpen && (
            <div className="absolute right-0 top-11 z-50 w-52 rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-200/80">
              <div className="px-4 py-3 border-b border-slate-100">
                <p className="text-sm font-bold text-slate-800">Alex Lee</p>
                <p className="mt-0.5 text-xs text-slate-400">admin@company.com</p>
              </div>
              {['Profile', 'Account Settings', 'Billing'].map((item) => (
                <button key={item} className="flex w-full items-center rounded-xl px-4 py-2.5 text-sm text-slate-600 transition hover:bg-slate-50 hover:text-slate-800">
                  {item}
                </button>
              ))}
              <div className="border-t border-slate-100 mx-2" />
              <button className="flex w-full items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium text-red-500 transition hover:bg-red-50">
                <svg viewBox="0 0 24 24" className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                  <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" />
                </svg>
                Sign out
              </button>
            </div>
          )}
        </div>
      </div>
    </header>
  );
}

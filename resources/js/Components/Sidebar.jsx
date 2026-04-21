import { useState } from 'react';
import { Link, usePage } from '@inertiajs/inertia-react';

/* ─── Navigation Items ─────────────────────────── */
const navItems = [
  {
    route: '/dashboard',
    component: 'Dashboard',
    label: 'Dashboard',
    icon: (
      <svg viewBox="0 0 24 24" className="h-[18px] w-[18px]" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
        <rect x="3" y="3" width="7" height="7" rx="1.5" />
        <rect x="14" y="3" width="7" height="7" rx="1.5" />
        <rect x="3" y="14" width="7" height="7" rx="1.5" />
        <rect x="14" y="14" width="7" height="7" rx="1.5" />
      </svg>
    ),
  },
  {
    route: '/campaigns',
    component: 'Campaigns',
    label: 'Campaigns',
    icon: (
      <svg viewBox="0 0 24 24" className="h-[18px] w-[18px]" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
        <path d="M22 2L11 13M22 2L15 22l-4-9-9-4 20-7z" />
      </svg>
    ),
  },
  {
    route: '/templates',
    component: 'Templates',
    label: 'Templates',
    icon: (
      <svg viewBox="0 0 24 24" className="h-[18px] w-[18px]" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
        <rect x="3" y="3" width="18" height="18" rx="2" />
        <path d="M8 10h8M8 14h5" />
      </svg>
    ),
  },
  {
    route: '/address-book',
    component: 'AddressBook',
    label: 'Address Book',
    icon: (
      <svg viewBox="0 0 24 24" className="h-[18px] w-[18px]" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
        <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
      </svg>
    ),
  },
  {
    route: '/message-history',
    component: 'MessageHistory',
    label: 'Reports',
    icon: (
      <svg viewBox="0 0 24 24" className="h-[18px] w-[18px]" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
        <path d="M18 20V10M12 20V4M6 20v-6" />
      </svg>
    ),
  },
  {
    route: '/send-message',
    component: 'SendMessage',
    label: 'Send Message',
    icon: (
      <svg viewBox="0 0 24 24" className="h-[18px] w-[18px]" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
        <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" />
      </svg>
    ),
  },
];

const bottomItems = [
  {
    route: '#',
    label: 'Settings',
    icon: (
      <svg viewBox="0 0 24 24" className="h-[18px] w-[18px]" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
        <circle cx="12" cy="12" r="3" />
        <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z" />
      </svg>
    ),
  },
];

export default function Sidebar() {
  const { component } = usePage();
  const [mobileOpen, setMobileOpen] = useState(false);

  return (
    <>
      {/* ── Mobile toggle ───────────────────────── */}
      <button
        className="fixed left-4 top-4 z-50 flex h-10 w-10 items-center justify-center rounded-xl shadow-lg lg:hidden"
        style={{ background: 'linear-gradient(135deg, #2563EB 0%, #1E40AF 100%)' }}
        onClick={() => setMobileOpen((v) => !v)}
        aria-label="Toggle sidebar"
      >
        {mobileOpen ? (
          <svg viewBox="0 0 24 24" className="h-5 w-5 text-white" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
            <path d="M18 6L6 18M6 6l12 12" />
          </svg>
        ) : (
          <svg viewBox="0 0 24 24" className="h-5 w-5 text-white" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
            <path d="M3 12h18M3 6h18M3 18h18" />
          </svg>
        )}
      </button>

      {/* ── Overlay ─────────────────────────────── */}
      {mobileOpen && (
        <div
          className="fixed inset-0 z-30 bg-black/50 backdrop-blur-sm lg:hidden"
          onClick={() => setMobileOpen(false)}
        />
      )}

      {/* ── Sidebar ─────────────────────────────── */}
      <aside
        className={`fixed inset-y-0 left-0 z-40 flex w-64 flex-col lg:static lg:translate-x-0 ${
          mobileOpen ? 'translate-x-0' : '-translate-x-full'
        }`}
        style={{
          background: 'linear-gradient(160deg, #1E40AF 0%, #2563EB 45%, #1d4ed8 100%)',
        }}
      >
        {/* Decorative orbs */}
        <div className="pointer-events-none absolute inset-0 overflow-hidden">
          <div className="absolute -right-12 -top-12 h-40 w-40 rounded-full opacity-20"
            style={{ background: 'radial-gradient(circle, #38BDF8, transparent 70%)' }} />
          <div className="absolute -left-8 bottom-32 h-32 w-32 rounded-full opacity-15"
            style={{ background: 'radial-gradient(circle, #38BDF8, transparent 70%)' }} />
        </div>

        {/* ── Logo ──────────────────────────────── */}
        <div className="relative flex h-16 items-center gap-3 border-b border-white/10 px-5">
          <div
            className="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl text-xs font-bold text-blue-700 shadow-lg"
            style={{ background: 'linear-gradient(135deg, #fff 0%, #e0f2fe 100%)' }}
          >
            <svg viewBox="0 0 24 24" className="h-5 w-5" fill="none" stroke="currentColor" strokeWidth="2.2" strokeLinecap="round" strokeLinejoin="round">
              <path d="M22 2L11 13M22 2L15 22l-4-9-9-4 20-7z" />
            </svg>
          </div>
          <div>
            <p className="text-sm font-bold text-white tracking-wide">BulkSMS Pro</p>
            <p className="text-[11px] text-blue-200/70">Message Platform</p>
          </div>
        </div>

        {/* ── Main nav ──────────────────────────── */}
        <nav className="relative flex-1 overflow-y-auto px-3 py-5 scrollbar-hide">
          <p className="mb-3 px-3 text-[10px] font-semibold uppercase tracking-widest text-blue-200/50">
            Main Menu
          </p>
          <ul className="space-y-0.5">
            {navItems.map((item) => {
              const active = component === item.component;
              return (
                <li key={item.route} className="relative">
                  <Link
                    href={item.route}
                    onClick={() => setMobileOpen(false)}
                    className={`group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all duration-200 ${
                      active
                        ? 'bg-white/20 text-white shadow-sm'
                        : 'text-blue-100/75 hover:bg-white/10 hover:text-white'
                    }`}
                  >
                    {/* Icon container */}
                    <span
                      className={`flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg transition-all duration-200 ${
                        active
                          ? 'bg-white/25 text-white'
                          : 'bg-white/10 text-blue-200 group-hover:bg-white/20 group-hover:text-white'
                      }`}
                    >
                      {item.icon}
                    </span>
                    <span className="flex-1">{item.label}</span>
                    {active && (
                      <span className="flex h-5 w-5 items-center justify-center rounded-full bg-sky-400/30">
                        <span className="h-1.5 w-1.5 rounded-full bg-sky-300" />
                      </span>
                    )}
                  </Link>
                  {/* Active left border accent */}
                  {active && (
                    <span className="absolute right-0 top-1/2 h-6 w-[3px] -translate-y-1/2 rounded-l-full bg-sky-300" />
                  )}
                </li>
              );
            })}
          </ul>

          {/* ── General section ─────────────────── */}
          <div className="mt-6">
            <p className="mb-3 px-3 text-[10px] font-semibold uppercase tracking-widest text-blue-200/50">
              General
            </p>
            <ul className="space-y-0.5">
              {bottomItems.map((item) => (
                <li key={item.label} className="relative">
                  <a
                    href={item.route}
                    className="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-blue-100/75 transition-all duration-200 hover:bg-white/10 hover:text-white"
                  >
                    <span className="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-white/10 text-blue-200 transition-all duration-200 group-hover:bg-white/20 group-hover:text-white">
                      {item.icon}
                    </span>
                    {item.label}
                  </a>
                </li>
              ))}
            </ul>
          </div>
        </nav>

        {/* ── Pro upgrade card ───────────────────── */}
        <div className="relative px-3 pb-3">
          <div
            className="relative overflow-hidden rounded-2xl p-4"
            style={{ background: 'rgba(255,255,255,0.12)', border: '1px solid rgba(255,255,255,0.15)' }}
          >
            <div className="absolute -right-3 -top-3 h-14 w-14 rounded-full bg-sky-400/20" />
            <div className="absolute -bottom-2 -left-2 h-10 w-10 rounded-full bg-sky-400/15" />
            <div className="relative flex items-start gap-3">
              <div className="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-sky-400/20 text-sky-300">
                <svg viewBox="0 0 24 24" className="h-4.5 w-4.5" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                  <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                </svg>
              </div>
              <div className="min-w-0 flex-1">
                <p className="text-xs font-semibold text-white">Upgrade to Pro</p>
                <p className="mt-0.5 text-[11px] leading-relaxed text-blue-200/70">Unlock unlimited sends & analytics</p>
              </div>
            </div>
            <button className="relative mt-3 w-full rounded-xl py-2 text-xs font-semibold text-white transition hover:bg-white/10"
              style={{ background: 'rgba(255,255,255,0.15)', border: '1px solid rgba(255,255,255,0.2)' }}>
              Upgrade Now →
            </button>
          </div>
        </div>

        {/* ── User footer ─────────────────────── */}
        <div className="flex items-center gap-3 border-t border-white/10 px-4 py-3.5">
          <div
            className="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg text-xs font-bold text-white shadow-md"
            style={{ background: 'linear-gradient(135deg, #38BDF8 0%, #2563EB 100%)' }}
          >
            AL
          </div>
          <div className="min-w-0 flex-1">
            <p className="truncate text-sm font-semibold text-white">Alex Lee</p>
            <p className="truncate text-[11px] text-blue-200/60">admin@company.com</p>
          </div>
          <button className="flex-shrink-0 text-blue-200/60 transition hover:text-white">
            <svg viewBox="0 0 24 24" className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
              <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9" />
            </svg>
          </button>
        </div>
      </aside>
    </>
  );
}

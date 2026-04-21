const navItems = [
  { id: 'dashboard', label: 'Dashboard', icon: 'M3 12h18M3 6h18M3 18h18' },
  { id: 'send', label: 'Send Message', icon: 'M3 10.5l9 4.5 9-4.5M12 3v13.5' },
  { id: 'history', label: 'Message History', icon: 'M6 8h12M6 12h8m-8 4h12' },
];

export default function Sidebar({ activePage, onNavigate }) {
  return (
    <aside className="w-full md:w-72 xl:w-80 border-r border-slate-200 bg-white shadow-sm">
      <div className="px-6 py-5 border-b border-slate-200">
        <div className="flex items-center justify-between">
          <div>
            <h1 className="text-lg font-semibold tracking-tight">PulseSend</h1>
            <p className="text-sm text-slate-500">Message operations hub</p>
          </div>
        </div>
      </div>
      <div className="px-4 py-6 space-y-6">
        <div className="rounded-3xl bg-slate-50 p-4 shadow-sm">
          <div className="flex items-center gap-4">
            <div className="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-600 text-white">PS</div>
            <div>
              <p className="text-sm text-slate-500">Workspace</p>
              <h2 className="font-semibold">Growth Messaging</h2>
            </div>
          </div>
          <div className="mt-4 grid gap-3">
            <div className="rounded-2xl bg-white p-4 text-sm text-slate-700 shadow-sm">
              <p className="text-slate-500">Monthly Sends</p>
              <p className="mt-1 text-xl font-semibold">18.4K</p>
            </div>
            <div className="rounded-2xl bg-white p-4 text-sm text-slate-700 shadow-sm">
              <p className="text-slate-500">Open Rate</p>
              <p className="mt-1 text-xl font-semibold">78.3%</p>
            </div>
          </div>
        </div>
        <nav className="space-y-1">
          {navItems.map((item) => (
            <button
              key={item.id}
              onClick={() => onNavigate(item.id)}
              className={`flex w-full items-center gap-3 rounded-3xl px-4 py-3 text-left text-sm font-medium transition ${
                activePage === item.id
                  ? 'bg-slate-900 text-white shadow-lg'
                  : 'text-slate-700 hover:bg-slate-100'
              }`}
            >
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <path d={item.icon} />
              </svg>
              {item.label}
            </button>
          ))}
        </nav>
        <div className="rounded-3xl bg-gradient-to-br from-slate-900 to-slate-700 p-5 text-white shadow-lg">
          <p className="text-sm uppercase tracking-[0.2em] text-slate-300">Pro tip</p>
          <p className="mt-3 text-sm leading-6">Schedule high-value campaigns during peak hours to maximize engagement.</p>
          <button className="mt-4 inline-flex rounded-2xl bg-white px-4 py-2 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-100">
            Learn more
          </button>
        </div>
      </div>
    </aside>
  );
}

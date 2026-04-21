import Layout from '../Layouts/Layout';

const stats = [
  {
    label: 'Messages Sent',
    value: '12,847',
    change: '+18%',
    up: true,
    color: 'from-indigo-500/20 to-indigo-600/10',
    border: 'border-indigo-500/20',
    iconBg: 'bg-indigo-500/10 text-indigo-400',
    icon: (
      <svg viewBox="0 0 24 24" className="h-5 w-5" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round">
        <path d="M22 2L11 13M22 2L15 22l-4-9-9-4 20-7z" />
      </svg>
    ),
  },
  {
    label: 'Open Rate',
    value: '78.4%',
    change: '+4.1%',
    up: true,
    color: 'from-violet-500/20 to-violet-600/10',
    border: 'border-violet-500/20',
    iconBg: 'bg-violet-500/10 text-violet-400',
    icon: (
      <svg viewBox="0 0 24 24" className="h-5 w-5" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round">
        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
        <circle cx="12" cy="12" r="3" />
      </svg>
    ),
  },
  {
    label: 'Replies',
    value: '2,104',
    change: '+2.3%',
    up: true,
    color: 'from-emerald-500/20 to-emerald-600/10',
    border: 'border-emerald-500/20',
    iconBg: 'bg-emerald-500/10 text-emerald-400',
    icon: (
      <svg viewBox="0 0 24 24" className="h-5 w-5" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round">
        <path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z" />
      </svg>
    ),
  },
  {
    label: 'Failed Deliveries',
    value: '134',
    change: '-9%',
    up: false,
    color: 'from-red-500/20 to-red-600/10',
    border: 'border-red-500/20',
    iconBg: 'bg-red-500/10 text-red-400',
    icon: (
      <svg viewBox="0 0 24 24" className="h-5 w-5" fill="none" stroke="currentColor" strokeWidth="1.75" strokeLinecap="round" strokeLinejoin="round">
        <circle cx="12" cy="12" r="10" />
        <path d="M15 9l-6 6M9 9l6 6" />
      </svg>
    ),
  },
];

const campaigns = [
  { title: 'Welcome sequence', progress: 84, status: 'Live', recipients: '4.2K', sent: '3.5K' },
  { title: 'Re-engagement blast', progress: 62, status: 'Draft', recipients: '2.8K', sent: '1.7K' },
  { title: 'Feature launch alert', progress: 93, status: 'Paused', recipients: '6.1K', sent: '5.6K' },
  { title: 'Onboarding check-in', progress: 41, status: 'Live', recipients: '1.5K', sent: '0.6K' },
];

const statusStyle = {
  Live: 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
  Draft: 'bg-slate-500/20 text-slate-400 border-slate-600/20',
  Paused: 'bg-amber-500/10 text-amber-400 border-amber-500/20',
};

const activityFeed = [
  { action: 'Campaign "Welcome flow" delivered', time: '2m ago', color: 'bg-emerald-400' },
  { action: 'New template approved by team', time: '1h ago', color: 'bg-indigo-400' },
  { action: 'Re-engagement draft saved', time: '3h ago', color: 'bg-violet-400' },
  { action: 'Weekly report generated', time: 'Yesterday', color: 'bg-amber-400' },
  { action: '"Feature launch" paused by Admin', time: 'Yesterday', color: 'bg-red-400' },
];

const barData = [45, 70, 55, 90, 65, 80, 78];
const barDays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

export default function Dashboard() {
  return (
    <div className="space-y-6">
      {/* Header row */}
      <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h2 className="text-2xl font-bold text-slate-100">
            Good morning, Alex 👋
          </h2>
          <p className="mt-1 text-sm text-slate-500">Here's what's happening with your campaigns today.</p>
        </div>
        <button id="create-campaign-btn" className="btn-primary shrink-0">
          <svg viewBox="0 0 24 24" className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
            <path d="M12 5v14M5 12h14" />
          </svg>
          New Campaign
        </button>
      </div>

      {/* Stats grid */}
      <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        {stats.map((s) => (
          <div
            key={s.label}
            className={`stat-card bg-gradient-to-br ${s.color} border ${s.border} cursor-default`}
          >
            <div className="flex items-start justify-between">
              <div className={`flex h-10 w-10 items-center justify-center rounded-xl ${s.iconBg}`}>
                {s.icon}
              </div>
              <span className={`flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-semibold ${s.up ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400'}`}>
                {s.up ? '↑' : '↓'} {s.change}
              </span>
            </div>
            <p className="mt-4 text-2xl font-bold text-slate-100">{s.value}</p>
            <p className="mt-1 text-sm text-slate-500">{s.label}</p>
          </div>
        ))}
      </div>

      {/* Middle row */}
      <div className="grid gap-6 xl:grid-cols-[1fr_320px]">
        {/* Campaigns table */}
        <div className="card">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-xs font-semibold uppercase tracking-widest text-slate-600">Campaigns</p>
              <h3 className="mt-1 text-lg font-semibold text-slate-100">Active Campaigns</h3>
            </div>
            <button id="view-all-campaigns-btn" className="btn-secondary text-xs px-3 py-1.5">View all</button>
          </div>

          <div className="mt-5 space-y-3">
            {campaigns.map((c) => (
              <div key={c.title} className="group rounded-xl border border-slate-800 bg-slate-800/40 p-4 transition hover:border-slate-700 hover:bg-slate-800/60">
                <div className="flex items-center justify-between gap-4">
                  <div className="min-w-0 flex-1">
                    <div className="flex items-center gap-3">
                      <span className="truncate font-medium text-slate-200">{c.title}</span>
                      <span className={`shrink-0 rounded-full border px-2.5 py-0.5 text-xs font-semibold ${statusStyle[c.status]}`}>
                        {c.status}
                      </span>
                    </div>
                    <p className="mt-1 text-xs text-slate-500">{c.sent} of {c.recipients} sent</p>
                  </div>
                  <span className="shrink-0 text-sm font-bold text-slate-300">{c.progress}%</span>
                </div>
                <div className="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-700">
                  <div
                    className="h-full rounded-full bg-gradient-to-r from-indigo-500 to-violet-500 progress-bar"
                    style={{ '--target-width': `${c.progress}%`, width: `${c.progress}%` }}
                  />
                </div>
              </div>
            ))}
          </div>
        </div>

        {/* Activity feed */}
        <div className="card">
          <p className="text-xs font-semibold uppercase tracking-widest text-slate-600">Feed</p>
          <h3 className="mt-1 text-lg font-semibold text-slate-100">Recent Activity</h3>
          <div className="mt-5 space-y-1">
            {activityFeed.map((item, i) => (
              <div key={i} className="flex items-start gap-3 rounded-xl px-3 py-3 transition hover:bg-white/5">
                <div className="flex flex-col items-center pt-1.5">
                  <span className={`h-2 w-2 rounded-full ${item.color}`} />
                  {i < activityFeed.length - 1 && <span className="mt-1 h-full w-px flex-1 bg-slate-800" style={{ minHeight: '20px' }} />}
                </div>
                <div>
                  <p className="text-sm text-slate-300">{item.action}</p>
                  <p className="mt-0.5 text-xs text-slate-600">{item.time}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* Bottom row — weekly bar chart */}
      <div className="card">
        <div className="flex items-center justify-between">
          <div>
            <p className="text-xs font-semibold uppercase tracking-widest text-slate-600">Analytics</p>
            <h3 className="mt-1 text-lg font-semibold text-slate-100">Messages Sent — This Week</h3>
          </div>
          <span className="rounded-full bg-slate-800 px-3 py-1.5 text-xs font-medium text-slate-400">Apr 10 – 16, 2026</span>
        </div>
        <div className="mt-6 flex items-end gap-3">
          {barData.map((val, i) => (
            <div key={i} className="flex flex-1 flex-col items-center gap-2">
              <div className="group relative w-full">
                <div
                  className="w-full rounded-t-lg bg-gradient-to-t from-indigo-600 to-indigo-400 opacity-80 transition-all group-hover:opacity-100"
                  style={{ height: `${val * 1.4}px` }}
                />
              </div>
              <span className="text-[10px] font-medium text-slate-600">{barDays[i]}</span>
            </div>
          ))}
        </div>
        <div className="mt-1 flex justify-between text-[10px] text-slate-700">
          <span>0</span><span>25</span><span>50</span><span>75</span><span>100%</span>
        </div>
      </div>
    </div>
  );
}

Dashboard.layout = (page) => <Layout>{page}</Layout>;

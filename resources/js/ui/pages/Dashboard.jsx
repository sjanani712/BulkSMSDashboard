const stats = [
  { label: 'Sent messages', value: '12.4K', change: '+18%', icon: 'M4 7h16M4 12h8m-8 5h16' },
  { label: 'Open rate', value: '78.4%', change: '+4.1%', icon: 'M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2z' },
  { label: 'Clicks', value: '4.9K', change: '+12%', icon: 'M5 12h14' },
  { label: 'Responses', value: '2.1K', change: '+9%', icon: 'M12 20v-6' },
];

export default function Dashboard() {
  return (
    <div className="space-y-6">
      <section className="grid gap-6 xl:grid-cols-[1.4fr_0.6fr]">
        <div className="rounded-[2rem] bg-white p-6 shadow-sm">
          <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
              <p className="text-sm uppercase tracking-[0.2em] text-indigo-600">Overview</p>
              <h3 className="mt-2 text-2xl font-semibold text-slate-900">Campaign performance</h3>
            </div>
            <button className="inline-flex items-center rounded-3xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
              New message
            </button>
          </div>
          <div className="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-2">
            {stats.map((item) => (
              <article key={item.label} className="rounded-[1.75rem] border border-slate-200 bg-slate-50 p-5 shadow-sm">
                <div className="flex items-center justify-between gap-4">
                  <div className="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-600 text-white">
                    <svg viewBox="0 0 24 24" className="h-5 w-5" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                      <path d={item.icon} />
                    </svg>
                  </div>
                  <span className="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">{item.change}</span>
                </div>
                <div className="mt-5">
                  <p className="text-sm text-slate-500">{item.label}</p>
                  <p className="mt-2 text-3xl font-semibold text-slate-900">{item.value}</p>
                </div>
              </article>
            ))}
          </div>
          <div className="mt-6 rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
            <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
              <div>
                <p className="text-sm text-slate-500">Real-time activity</p>
                <h4 className="mt-2 text-xl font-semibold text-slate-900">Delivery insights</h4>
              </div>
              <div className="rounded-3xl bg-slate-100 px-3 py-2 text-sm text-slate-600">Last 24 hours</div>
            </div>
            <div className="mt-6 h-56 rounded-[1.75rem] bg-gradient-to-r from-indigo-600 to-slate-700 p-6 text-white shadow-inner">
              <div className="flex items-end justify-between gap-6">
                <div>
                  <p className="text-sm uppercase tracking-[0.2em] text-slate-200">Engagement</p>
                  <p className="mt-4 text-3xl font-semibold">84.2%</p>
                </div>
                <div className="rounded-3xl bg-white/10 px-4 py-3 text-sm">+6.3% vs yesterday</div>
              </div>
              <div className="mt-8 grid grid-cols-4 gap-4 text-center text-slate-200">
                {['Mon', 'Tue', 'Wed', 'Thu'].map((day) => (
                  <div key={day} className="space-y-2">
                    <div className="mx-auto h-14 w-14 rounded-3xl bg-white/15" />
                    <p>{day}</p>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
        <aside className="space-y-6">
          <div className="rounded-[2rem] bg-white p-6 shadow-sm">
            <p className="text-sm uppercase tracking-[0.2em] text-slate-500">Latest alerts</p>
            <h4 className="mt-3 text-xl font-semibold text-slate-900">Campaign health</h4>
            <div className="mt-6 space-y-4">
              {[
                { title: 'High open rate', detail: '7.3% above average', badge: 'Good' },
                { title: 'Undelivered messages', detail: '120 pending', badge: 'Attention' },
              ].map((item) => (
                <div key={item.title} className="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                  <div className="flex items-center justify-between gap-3">
                    <div>
                      <p className="font-semibold text-slate-900">{item.title}</p>
                      <p className="text-sm text-slate-500">{item.detail}</p>
                    </div>
                    <span className="rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white">{item.badge}</span>
                  </div>
                </div>
              ))}
            </div>
          </div>
          <div className="rounded-[2rem] bg-slate-900 p-6 text-white shadow-sm">
            <div className="flex items-center gap-4">
              <div className="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-400">!</div>
              <div>
                <p className="text-sm uppercase tracking-[0.2em] text-slate-200">Pro support</p>
                <p className="mt-1 text-lg font-semibold">Campaign support package</p>
              </div>
            </div>
            <p className="mt-4 text-sm leading-6 text-slate-300">Add a dedicated sender profile and remove newsletter footer branding for premium campaigns.</p>
            <button className="mt-5 inline-flex rounded-3xl bg-white px-4 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">
              Upgrade plan
            </button>
          </div>
        </aside>
      </section>
    </div>
  );
}

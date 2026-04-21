const conversations = [
  { id: 'MSG-1023', subject: 'Welcome flow update', status: 'Sent', date: 'Apr 14, 2026', recipients: '4.2K' },
  { id: 'MSG-1019', subject: 'Feature announcement', status: 'Scheduled', date: 'Apr 16, 2026', recipients: '2.8K' },
  { id: 'MSG-1007', subject: 'Retention check-in', status: 'Draft', date: 'Apr 11, 2026', recipients: '1.7K' },
];

export default function MessageHistory() {
  return (
    <div className="space-y-6">
      <div className="grid gap-6 xl:grid-cols-[1fr_0.75fr]">
        <section className="rounded-[2rem] bg-white p-6 shadow-sm">
          <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
              <p className="text-sm uppercase tracking-[0.2em] text-indigo-600">Message history</p>
              <h3 className="mt-2 text-2xl font-semibold text-slate-900">Recent campaigns</h3>
            </div>
            <div className="flex flex-col gap-3 sm:flex-row sm:items-center">
              <button className="inline-flex items-center rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
                Filter
              </button>
              <button className="inline-flex items-center rounded-3xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Export CSV
              </button>
            </div>
          </div>
          <div className="mt-6 flex flex-col gap-4 overflow-hidden rounded-[2rem] border border-slate-200">
            <div className="hidden grid-cols-5 bg-slate-100 px-6 py-4 text-sm font-semibold text-slate-500 md:grid">
              <div>ID</div>
              <div>Subject</div>
              <div>Status</div>
              <div>Date</div>
              <div className="text-right">Recipients</div>
            </div>
            {conversations.map((item) => (
              <div key={item.id} className="grid gap-4 border-t border-slate-200 px-6 py-5 text-sm text-slate-700 md:grid-cols-5 md:items-center">
                <div className="font-medium text-slate-900">{item.id}</div>
                <div>{item.subject}</div>
                <div>
                  <span className={`inline-flex rounded-full px-3 py-1 text-xs font-semibold ${
                    item.status === 'Sent'
                      ? 'bg-emerald-100 text-emerald-700'
                      : item.status === 'Scheduled'
                      ? 'bg-amber-100 text-amber-700'
                      : 'bg-slate-100 text-slate-700'
                  }`}>
                    {item.status}
                  </span>
                </div>
                <div className="text-slate-500">{item.date}</div>
                <div className="text-right font-medium">{item.recipients}</div>
              </div>
            ))}
          </div>
        </section>
        <aside className="space-y-6">
          <div className="rounded-[2rem] bg-white p-6 shadow-sm">
            <p className="text-sm uppercase tracking-[0.2em] text-slate-500">Activity summary</p>
            <div className="mt-5 grid gap-4">
              {[
                { label: 'Open rate', value: '78.4%' },
                { label: 'Click rate', value: '34.1%' },
                { label: 'Conversions', value: '1.2K' },
              ].map((metric) => (
                <div key={metric.label} className="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                  <p className="text-sm text-slate-500">{metric.label}</p>
                  <p className="mt-2 text-2xl font-semibold text-slate-900">{metric.value}</p>
                </div>
              ))}
            </div>
          </div>
          <div className="rounded-[2rem] bg-slate-900 p-6 text-white shadow-sm">
            <p className="text-sm uppercase tracking-[0.2em] text-slate-300">Timeline</p>
            <div className="mt-6 space-y-5">
              {[
                { title: 'Draft collected', time: '2 days ago' },
                { title: 'Campaign scheduled', time: 'Yesterday' },
                { title: 'Latest send completed', time: 'Today' },
              ].map((event) => (
                <div key={event.title} className="rounded-3xl bg-slate-800 p-4">
                  <p className="font-semibold">{event.title}</p>
                  <p className="mt-1 text-sm text-slate-400">{event.time}</p>
                </div>
              ))}
            </div>
          </div>
        </aside>
      </div>
    </div>
  );
}

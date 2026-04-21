export default function SendMessage() {
  return (
    <div className="space-y-6">
      <div className="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
        <section className="rounded-[2rem] bg-white p-6 shadow-sm">
          <div className="flex items-center justify-between gap-4">
            <div>
              <p className="text-sm uppercase tracking-[0.2em] text-indigo-600">Create message</p>
              <h3 className="mt-2 text-2xl font-semibold text-slate-900">Send a new campaign</h3>
            </div>
            <div className="rounded-3xl bg-slate-100 px-4 py-2 text-sm text-slate-700">Template: Growth</div>
          </div>
          <form className="mt-8 space-y-6">
            <div className="grid gap-4 md:grid-cols-2">
              <label className="space-y-2">
                <span className="text-sm font-medium text-slate-700">Recipients</span>
                <input className="w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100" placeholder="e.g. Sales Team, VIP Customers" />
              </label>
              <label className="space-y-2">
                <span className="text-sm font-medium text-slate-700">Subject line</span>
                <input className="w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100" placeholder="Launch update: New feature rollout" />
              </label>
            </div>
            <label className="space-y-2">
              <span className="text-sm font-medium text-slate-700">Message body</span>
              <textarea rows="7" className="w-full rounded-[1.75rem] border border-slate-200 bg-slate-50 px-4 py-4 text-sm text-slate-900 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100" placeholder="Write your message here..." />
            </label>
            <div className="grid gap-4 md:grid-cols-3">
              <label className="space-y-2">
                <span className="text-sm font-medium text-slate-700">Send type</span>
                <select className="w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100">
                  <option>Immediate</option>
                  <option>Schedule</option>
                </select>
              </label>
              <label className="space-y-2">
                <span className="text-sm font-medium text-slate-700">Tag</span>
                <input className="w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-indigo-400 focus:outline-none focus:ring-2 focus:ring-indigo-100" placeholder="Onboarding" />
              </label>
              <div className="space-y-2">
                <span className="text-sm font-medium text-slate-700">Priority</span>
                <div className="rounded-3xl border border-slate-200 bg-white p-3 shadow-sm">
                  <label className="flex items-center gap-3 text-sm text-slate-700">
                    <input type="radio" name="priority" className="h-4 w-4 accent-indigo-600" defaultChecked />
                    Normal
                  </label>
                  <label className="mt-3 flex items-center gap-3 text-sm text-slate-700">
                    <input type="radio" name="priority" className="h-4 w-4 accent-indigo-600" />
                    High
                  </label>
                </div>
              </div>
            </div>
            <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
              <div>
                <p className="text-sm text-slate-500">Preview</p>
                <p className="text-lg font-semibold text-slate-900">Mobile-friendly campaign copy</p>
              </div>
              <button type="button" className="inline-flex items-center justify-center rounded-3xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                Send campaign
              </button>
            </div>
          </form>
        </section>
        <aside className="space-y-6">
          <div className="rounded-[2rem] bg-white p-6 shadow-sm">
            <p className="text-sm uppercase tracking-[0.24em] text-slate-500">Quick actions</p>
            <div className="mt-5 grid gap-3">
              {[
                { icon: 'M12 5v14m7-7H5', label: 'Add contact list' },
                { icon: 'M5 12h14', label: 'Review drafts' },
                { icon: 'M4 6h16M4 12h16M4 18h16', label: 'Manage templates' },
              ].map((item) => (
                <button key={item.label} className="flex w-full items-center gap-3 rounded-3xl border border-slate-200 bg-slate-50 px-4 py-4 text-left text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-100">
                  <svg viewBox="0 0 24 24" className="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                    <path d={item.icon} />
                  </svg>
                  {item.label}
                </button>
              ))}
            </div>
          </div>
          <div className="rounded-[2rem] bg-gradient-to-br from-indigo-900 to-slate-900 p-6 text-white shadow-sm">
            <p className="text-sm uppercase tracking-[0.24em] text-slate-300">Message preview</p>
            <div className="mt-5 rounded-[1.75rem] bg-white/10 p-5 text-sm leading-6 text-slate-100 shadow-inner">
              <p className="font-semibold">Hi there,</p>
              <p className="mt-3">We just launched a premium experience for your account. Tap below to explore the new workflow and onboarding support.</p>
              <div className="mt-5 inline-flex rounded-full bg-white/15 px-4 py-2 text-xs uppercase tracking-[0.2em] text-white/90">View message</div>
            </div>
          </div>
        </aside>
      </div>
    </div>
  );
}

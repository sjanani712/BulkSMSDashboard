import { useState } from 'react';
import Layout from '../Layouts/Layout';

const MAX_CHARS = 160;

export default function SendMessage() {
  const [message, setMessage] = useState('');
  const [timing, setTiming] = useState('immediate');
  const [priority, setPriority] = useState('normal');
  const [step, setStep] = useState(1); // 1=compose, 2=review

  const charsLeft = MAX_CHARS - message.length;
  const msgOverLimit = message.length > MAX_CHARS;

  return (
    <div className="space-y-6">
      {/* Stepper header */}
      <div className="card flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <p className="text-xs font-semibold uppercase tracking-widest text-indigo-400">Compose</p>
          <h2 className="mt-1 text-xl font-bold text-slate-100">Send a Message</h2>
        </div>
        <div className="flex items-center gap-2">
          {[1, 2].map((s) => (
            <div key={s} className="flex items-center gap-2">
              <div className={`flex h-8 w-8 items-center justify-center rounded-full text-xs font-bold transition ${
                step === s ? 'bg-indigo-600 text-white shadow-md shadow-indigo-500/30' :
                step > s ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-800 text-slate-500'
              }`}>
                {step > s ? '✓' : s}
              </div>
              <span className={`text-xs font-medium ${step === s ? 'text-slate-200' : 'text-slate-600'}`}>
                {s === 1 ? 'Compose' : 'Review & Send'}
              </span>
              {s < 2 && <div className="mx-1 h-px w-8 bg-slate-800" />}
            </div>
          ))}
        </div>
      </div>

      <div className="grid gap-6 xl:grid-cols-[1fr_340px]">
        {/* Form */}
        <div className="card space-y-5">
          {/* Recipients */}
          <div>
            <label htmlFor="recipients" className="block text-sm font-medium text-slate-300">
              Recipients <span className="text-red-400">*</span>
            </label>
            <div className="relative mt-2">
              <span className="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-500">
                <svg viewBox="0 0 24 24" className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                  <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75" />
                </svg>
              </span>
              <input
                id="recipients"
                type="text"
                className="form-input pl-10"
                placeholder="e.g. Support team, VIP users, +1234567890"
              />
            </div>
            <p className="mt-1.5 text-xs text-slate-600">Separate multiple recipients with commas</p>
          </div>

          {/* From + Subject row */}
          <div className="grid gap-4 sm:grid-cols-2">
            <div>
              <label htmlFor="sender-id" className="block text-sm font-medium text-slate-300">Sender ID</label>
              <input id="sender-id" type="text" className="form-input mt-2" placeholder="DialogHub" />
            </div>
            <div>
              <label htmlFor="subject" className="block text-sm font-medium text-slate-300">Subject / Campaign</label>
              <input id="subject" type="text" className="form-input mt-2" placeholder="e.g. Feature Launch Alert" />
            </div>
          </div>

          {/* Message body */}
          <div>
            <div className="flex items-center justify-between">
              <label htmlFor="msg-body" className="block text-sm font-medium text-slate-300">
                Message Body <span className="text-red-400">*</span>
              </label>
              <span className={`text-xs font-medium tabular-nums ${msgOverLimit ? 'text-red-400' : charsLeft < 20 ? 'text-amber-400' : 'text-slate-500'}`}>
                {charsLeft} / {MAX_CHARS} chars
              </span>
            </div>
            <textarea
              id="msg-body"
              rows={6}
              value={message}
              onChange={(e) => setMessage(e.target.value)}
              className={`form-input mt-2 resize-none ${msgOverLimit ? 'border-red-500/60 focus:border-red-500/80 focus:ring-red-500/20' : ''}`}
              placeholder="Write your message here…"
            />
            {msgOverLimit && (
              <p className="mt-1.5 text-xs text-red-400">Message exceeds the 160-character SMS limit.</p>
            )}
          </div>

          {/* Timing + Tag row */}
          <div className="grid gap-4 sm:grid-cols-2">
            <div>
              <label htmlFor="timing" className="block text-sm font-medium text-slate-300">Send Timing</label>
              <select
                id="timing"
                value={timing}
                onChange={(e) => setTiming(e.target.value)}
                className="form-input mt-2 cursor-pointer"
              >
                <option value="immediate">Send immediately</option>
                <option value="scheduled">Schedule for later</option>
              </select>
            </div>
            {timing === 'scheduled' && (
              <div>
                <label htmlFor="schedule-dt" className="block text-sm font-medium text-slate-300">Schedule Date & Time</label>
                <input id="schedule-dt" type="datetime-local" className="form-input mt-2" />
              </div>
            )}
            {timing === 'immediate' && (
              <div>
                <label htmlFor="tag" className="block text-sm font-medium text-slate-300">Campaign Tag</label>
                <input id="tag" type="text" className="form-input mt-2" placeholder="e.g. Onboarding" />
              </div>
            )}
          </div>

          {/* Priority */}
          <div>
            <p className="text-sm font-medium text-slate-300">Priority</p>
            <div className="mt-3 flex gap-3">
              {['normal', 'high', 'urgent'].map((p) => (
                <button
                  key={p}
                  type="button"
                  id={`priority-${p}`}
                  onClick={() => setPriority(p)}
                  className={`flex-1 rounded-xl border py-2.5 text-sm font-medium capitalize transition ${
                    priority === p
                      ? p === 'urgent'
                        ? 'border-red-500/50 bg-red-500/10 text-red-400'
                        : p === 'high'
                        ? 'border-amber-500/50 bg-amber-500/10 text-amber-400'
                        : 'border-indigo-500/50 bg-indigo-500/10 text-indigo-400'
                      : 'border-slate-700 bg-slate-800/50 text-slate-500 hover:border-slate-600 hover:text-slate-300'
                  }`}
                >
                  {p === 'urgent' ? '🔴' : p === 'high' ? '🟡' : '🔵'} {p}
                </button>
              ))}
            </div>
          </div>

          {/* Actions */}
          <div className="flex flex-col gap-3 border-t border-slate-800 pt-5 sm:flex-row sm:justify-between">
            <button type="button" className="btn-secondary">
              <svg viewBox="0 0 24 24" className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v14a2 2 0 01-2 2z" />
                <polyline points="17 21 17 13 7 13 7 21" />
              </svg>
              Save Draft
            </button>
            <div className="flex gap-3">
              <button type="button" id="preview-btn" className="btn-secondary" onClick={() => setStep(2)}>
                Preview
              </button>
              <button type="button" id="send-message-btn" className="btn-primary">
                <svg viewBox="0 0 24 24" className="h-4 w-4" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                  <path d="M22 2L11 13M22 2L15 22l-4-9-9-4 20-7z" />
                </svg>
                Send Message
              </button>
            </div>
          </div>
        </div>

        {/* Right panel */}
        <div className="space-y-5">
          {/* Phone preview */}
          <div className="card">
            <p className="text-xs font-semibold uppercase tracking-widest text-slate-600">Preview</p>
            <h3 className="mt-1 text-base font-semibold text-slate-200">SMS Preview</h3>

            {/* Phone mockup */}
            <div className="mx-auto mt-4 w-52">
              <div className="rounded-3xl border-2 border-slate-700 bg-slate-800 p-3 shadow-2xl shadow-black/40">
                <div className="flex items-center justify-between rounded-t-2xl bg-slate-700 px-3 py-2">
                  <div className="h-1.5 w-8 rounded-full bg-slate-600" />
                  <div className="h-3 w-3 rounded-full border-2 border-slate-500" />
                </div>
                <div className="mt-2 rounded-2xl bg-slate-900 p-3">
                  <p className="text-[10px] font-semibold text-indigo-400">DialogHub</p>
                  <div className="mt-2 rounded-xl rounded-tl-none bg-slate-800 p-2.5 text-[11px] leading-relaxed text-slate-300">
                    {message || 'Your message preview will appear here…'}
                  </div>
                  <p className="mt-1.5 text-right text-[9px] text-slate-600">
                    {message.length}/{MAX_CHARS}
                  </p>

                  {/* Typing Indicator */}
                  <div className="mt-3 flex w-12 items-center justify-center gap-1 rounded-2xl rounded-bl-none bg-slate-800 p-2.5 ml-1">
                    <div className="h-1.5 w-1.5 animate-bounce rounded-full bg-slate-500 [animation-delay:-0.3s]"></div>
                    <div className="h-1.5 w-1.5 animate-bounce rounded-full bg-slate-500 [animation-delay:-0.15s]"></div>
                    <div className="h-1.5 w-1.5 animate-bounce rounded-full bg-slate-500"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {/* Quick actions */}
          <div className="card">
            <p className="text-xs font-semibold uppercase tracking-widest text-slate-600">Shortcuts</p>
            <div className="mt-3 space-y-2">
              {[
                { label: 'Load a template', icon: '📋' },
                { label: 'Import contact list', icon: '👥' },
                { label: 'Add opt-out footer', icon: '🚫' },
              ].map((item) => (
                <button
                  key={item.label}
                  className="flex w-full items-center gap-3 rounded-xl border border-slate-800 bg-slate-800/40 px-4 py-3 text-left text-sm font-medium text-slate-400 transition hover:border-slate-700 hover:bg-slate-800 hover:text-slate-200"
                >
                  <span>{item.icon}</span>
                  {item.label}
                </button>
              ))}
            </div>
          </div>

          {/* Tips */}
          <div className="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600/30 to-violet-700/30 border border-indigo-500/20 p-5">
            <div className="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-indigo-500/10" />
            <p className="text-xs font-semibold text-indigo-400 uppercase tracking-widest">💡 Tip</p>
            <p className="mt-2 text-sm font-medium text-slate-200">Keep SMS under 160 characters to avoid message splitting and extra costs.</p>
          </div>
        </div>
      </div>
    </div>
  );
}

SendMessage.layout = (page) => <Layout>{page}</Layout>;

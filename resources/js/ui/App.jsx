import { useState } from 'react';
import Sidebar from './components/Sidebar';
import Navbar from './components/Navbar';
import Dashboard from './pages/Dashboard';
import SendMessage from './pages/SendMessage';
import MessageHistory from './pages/MessageHistory';

const pages = {
  dashboard: { label: 'Dashboard', component: Dashboard },
  send: { label: 'Send Message', component: SendMessage },
  history: { label: 'Message History', component: MessageHistory },
};

export default function App() {
  const [activePage, setActivePage] = useState('dashboard');

  const PageComponent = pages[activePage].component;

  return (
    <div className="min-h-screen bg-slate-50 text-slate-900">
      <div className="md:flex">
        <Sidebar activePage={activePage} onNavigate={setActivePage} />
        <div className="flex-1">
          <Navbar activePage={activePage} />
          <main className="p-4 md:p-6 lg:p-8">
            <PageComponent />
          </main>
        </div>
      </div>
    </div>
  );
}

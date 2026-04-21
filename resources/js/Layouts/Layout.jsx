import Sidebar from '../Components/Sidebar';
import Topbar from '../Components/Topbar';

export default function Layout({ children }) {
  return (
    <div className="flex h-screen overflow-hidden bg-slate-950">
      {/* Sidebar */}
      <Sidebar />

      {/* Main content */}
      <div className="flex flex-1 flex-col overflow-hidden lg:pl-0">
        <Topbar />
        <main className="flex-1 overflow-y-auto px-4 py-6 sm:px-6 lg:px-8 scrollbar-hide">
          <div className="mx-auto max-w-7xl fade-in">
            {children}
          </div>
        </main>
      </div>
    </div>
  );
}

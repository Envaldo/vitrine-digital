import { AppContent } from '@/components/app-content';
import { AppShell } from '@/components/app-shell';

export default function MasterLayout({ children }) {
    return (
        <AppShell variant="header">
            <header className="border-b border-sidebar-border/80">
                <div className="mx-auto flex h-16 max-w-7xl items-center justify-between px-4">
                    <span className="font-semibold">Vitrine Digital</span>
                    <span className="rounded-md bg-primary/10 px-3 py-1 text-sm font-medium text-primary">
                        Master
                    </span>
                </div>
            </header>
            <AppContent variant="header">
                <div className="w-full px-4 py-8 md:px-0">{children}</div>
            </AppContent>
        </AppShell>
    );
}

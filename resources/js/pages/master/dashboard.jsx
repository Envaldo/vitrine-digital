import { Head } from '@inertiajs/react';

export default function MasterDashboard() {
    return (
        <>
            <Head title="Master Dashboard" />
            <section className="space-y-2">
                <h1 className="text-2xl font-semibold tracking-tight">
                    Master Dashboard
                </h1>
                <p className="text-muted-foreground">
                    Exclusive administration area for the Master account.
                </p>
            </section>
        </>
    );
}

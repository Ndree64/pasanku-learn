import React from 'react';
import { Head, router } from '@inertiajs/react';
import { LogOut } from 'lucide-react';
import TactileButton from '../../Components/UI/TactileButton';

export default function Dashboard() {
    const handleLogout = () => {
        router.post('/logout');
    };

    return (
        <div className="min-h-screen bg-canvas text-ink flex items-center justify-center p-6">
            <Head title="Admin Dashboard" />

            <div className="w-full max-w-md bg-surface border border-border-subtle rounded-[20px] shadow-focal p-6 sm:p-8 space-y-4 text-center">
                <h1 className="font-display text-2xl font-bold text-ink">
                    Admin Dashboard Placeholder
                </h1>
                <p className="text-sm text-ink-soft leading-relaxed">
                    Panel Admin sementara.
                </p>

                <div className="pt-2 flex justify-center">
                    <TactileButton variant="brand" onClick={handleLogout}>
                        <LogOut className="w-4 h-4" aria-hidden="true" />
                        <span>Keluar</span>
                    </TactileButton>
                </div>
            </div>
        </div>
    );
}

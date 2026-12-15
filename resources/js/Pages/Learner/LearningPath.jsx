import React from 'react';
import { Head } from '@inertiajs/react';
import { Star, Lock } from 'lucide-react';
import AppLayout from '../../Layouts/AppLayout';

export default function LearningPath({ /* terima prop units */ }) {
    return (
        <AppLayout>
            <Head title="Jalur Belajar Bahasa Pasan" />

            <div className="space-y-8">
                {/* 1. Header halaman: h1 judul & p subjudul */}
                <div>
                    <h1 className="font-display text-2xl font-bold text-ink">
                        Jalur Belajar Bahasa Pasan
                    </h1>
                    <p className="text-sm text-ink-soft mt-1">
                        Ikuti Pembelajaran Secara berurutan, lalu taklukan kuis bagian untuk membuaka bagian selanjutnya
                    </p>
                </div>

                {/* 2. Daftar banner Bagian */}
                <div className="space-y-6">
                    {units.map((unit) => (
                        <section
                            key={/* id unik unit */}
                            className="tactile-brand rounded-[20px] p-5 sm:p-6"
                        >
                            <div className="flex flex-wrap items-start justify-between gap-3">
                                <div className="space-y-1 max-w-xl">
                                    <p className="text-xs font-bold uppercase tracking-[0.08em] text-white/90">
                                        BAGIAN {/* nomor urut unit */}
                                    </p>
                                    <h2 className="font-display text-xl font-bold text-white">
                                        {/* judul unit */}
                                    </h2>
                                    {/* Tampilkan <p> deskripsi hanya jika unit.description ada (pakai &&) */}
                                </div>

                                <span className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[10px] bg-white/15 border border-white/25 text-xs font-bold text-white shrink-0">
                                    {/* Jika unit.is_unlocked true: tampilkan <Star ... /> + "Aktif"
                                        Jika false: tampilkan <Lock ... /> + "Terkunci"
                                        Tips: bungkus pasangan ikon + teks dengan Fragment <> ... </> */}
                                </span>
                            </div>
                        </section>
                    ))}
                </div>
            </div>
        </AppLayout>
    );
}
import { Link } from '@inertiajs/react';

export default function CrudNav() {
    return (
        <nav className="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-neutral-800 bg-neutral-900/90 px-5 py-3 text-neutral-100">
            <div className="font-semibold tracking-wide">
                Notebook CRUD Menü
            </div>

            <div className="flex flex-wrap items-center gap-2 text-sm">
                <Link
                    href="/gepek"
                    className="rounded-lg bg-neutral-800 px-3.5 py-2 hover:bg-neutral-700 transition"
                >
                    Lista (Read)
                </Link>
                <Link
                    href="/gepek/create"
                    className="rounded-lg bg-rose-600 px-3.5 py-2 font-medium text-white hover:bg-rose-500 transition"
                >
                    + Új gép (Create)
                </Link>
                <Link
                    href="/dashboard"
                    className="rounded-lg border border-neutral-700 px-3.5 py-2 text-neutral-300 hover:bg-neutral-800 transition"
                >
                    Vezérlőpult
                </Link>
            </div>
        </nav>
    );
}
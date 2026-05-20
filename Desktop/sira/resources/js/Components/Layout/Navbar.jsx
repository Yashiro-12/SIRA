import { Link } from '@inertiajs/react';
import { Building2, User, LogOut } from 'lucide-react';

export default function Navbar({ onMenuClick }) {
    return (
        <nav className="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200">
            <div className="flex items-center justify-between h-16 px-6">
                <div className="flex items-center gap-3">
                    <button onClick={onMenuClick} className="p-2 rounded-lg text-gray-500 hover:bg-gray-100">
                        <svg className="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div className="flex items-center gap-2">
                        <Building2 className="h-6 w-6 text-blue-800" />
                        <div>
                            <Link href="/dashboard" className="text-lg font-bold text-gray-800">SIRA</Link>
                            <p className="text-xs text-gray-500 -mt-1">Sistema Integral de Registro y Archivo</p>
                        </div>
                    </div>
                </div>
                <div className="flex items-center gap-4">
                    <div className="text-right">
                        <p className="text-sm font-medium text-gray-700">Administrador SIRA</p>
                        <p className="text-xs text-gray-400">admin@sira.gob.pe</p>
                    </div>
                    <Link href="/logout" method="post" className="p-2 rounded-lg text-gray-500 hover:bg-gray-100">
                        <LogOut className="h-5 w-5" />
                    </Link>
                </div>
            </div>
        </nav>
    );
}
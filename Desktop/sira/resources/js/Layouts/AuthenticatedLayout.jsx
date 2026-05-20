import { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import Sidebar from '@/Components/Layout/Sidebar';
import Navbar from '@/Components/Layout/Navbar';

export default function AuthenticatedLayout({ children, header }) {
    const [sidebarOpen, setSidebarOpen] = useState(true);
    const { auth } = usePage().props;
    const user = auth.user;

    const roles = user?.roles?.map(r => r.nombre) || [];
    const isAdmin = roles.includes('ADMIN');
    const isArchivero = roles.includes('ARCHIVERO');
    const isJefeArea = roles.includes('JEFE_AREA');

    return (
        <div className="min-h-screen bg-gray-50">
            <Navbar 
                user={user} 
                onMenuClick={() => setSidebarOpen(!sidebarOpen)} 
            />
            
            <div className="flex">
                <Sidebar 
                    isOpen={sidebarOpen} 
                    isAdmin={isAdmin}
                    isArchivero={isArchivero}
                    isJefeArea={isJefeArea}
                />
                
                <main className={`flex-1 transition-all duration-300 mt-16 ${sidebarOpen ? 'ml-64' : 'ml-20'}`}>
                    {header && (
                        <header className="bg-white border-b border-gray-200 sticky top-16 z-30">
                            <div className="px-6 py-4">
                                <h1 className="text-xl font-semibold text-gray-800">{header}</h1>
                            </div>
                        </header>
                    )}
                    <div className="p-6">{children}</div>
                </main>
            </div>
        </div>
    );
}
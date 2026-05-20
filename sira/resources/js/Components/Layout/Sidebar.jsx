import { Link, usePage } from '@inertiajs/react';
import { 
    FaTachometerAlt, FaFileAlt, FaUpload, FaFolderOpen, 
    FaBuilding, FaUsers, FaHistory, FaCog, FaTags,
    FaChartLine, FaSearch, FaTrashAlt, FaHandsHelping,
    FaBoxOpen, FaExchangeAlt, FaClipboardList
} from 'react-icons/fa';

export default function Sidebar({ isOpen, isAdmin, isArchivero, isJefeArea }) {
    const { url } = usePage();

    const menuItems = [
        // Principal
        { name: 'Dashboard', href: '/dashboard', icon: FaTachometerAlt, visible: true, category: 'Principal' },
        
        // Documentos (tabla: documentos)
        { name: 'Documentos', href: '/documentos', icon: FaFileAlt, visible: true, category: 'Documentos' },
        { name: 'Subir Documento', href: '/documentos/create', icon: FaUpload, visible: isArchivero || isAdmin || isJefeArea, category: 'Documentos' },
        { name: 'Búsqueda Avanzada', href: '/documentos/buscar', icon: FaSearch, visible: true, category: 'Documentos' },
        { name: 'Papelera', href: '/documentos/papelera', icon: FaTrashAlt, visible: isAdmin || isArchivero, category: 'Documentos' },
        
        // Expedientes (tabla: expedientes)
        { name: 'Expedientes', href: '/expedientes', icon: FaFolderOpen, visible: true, category: 'Expedientes' },
        
        // Etiquetas (tabla: etiquetas)
        { name: 'Etiquetas', href: '/etiquetas', icon: FaTags, visible: isAdmin, category: 'Clasificación' },
        
        // Préstamos (tabla: entregas_documentos)
        { name: 'Préstamos', href: '/prestamos', icon: FaHandsHelping, visible: isAdmin || isArchivero, category: 'Gestión' },
        
        // Movimientos (tabla: movimientos_documentos)
        { name: 'Trazabilidad', href: '/movimientos', icon: FaExchangeAlt, visible: isAdmin || isArchivero, category: 'Gestión' },
        
        // Áreas (tabla: areas)
        { name: 'Áreas', href: '/areas', icon: FaBuilding, visible: isAdmin, category: 'Administración' },
        
        // Usuarios (tabla: users)
        { name: 'Usuarios', href: '/usuarios', icon: FaUsers, visible: isAdmin, category: 'Administración' },
        
        // Roles y Permisos (tablas: roles, permisos)
        { name: 'Roles y Permisos', href: '/roles-permisos', icon: FaClipboardList, visible: isAdmin, category: 'Administración' },
        
        // Reportes
        { name: 'Reportes', href: '/reportes', icon: FaChartLine, visible: isAdmin || isArchivero, category: 'Reportes' },
        
        // Logs (tabla: logs_sistema)
        { name: 'Logs del Sistema', href: '/logs', icon: FaHistory, visible: isAdmin, category: 'Auditoría' },
        
        // Configuración
        { name: 'Configuración', href: '/configuracion', icon: FaCog, visible: isAdmin, category: 'Configuración' },
    ];

    // Agrupar por categoría
    const categorias = {};
    menuItems.filter(item => item.visible).forEach(item => {
        if (!categorias[item.category]) categorias[item.category] = [];
        categorias[item.category].push(item);
    });

    return (
        <aside className={`fixed left-0 top-16 h-full bg-white border-r border-gray-200 transition-all duration-300 z-40 shadow-sm overflow-y-auto ${isOpen ? 'w-64' : 'w-20'}`}>
            <nav className="py-4">
                {Object.entries(categorias).map(([categoria, items]) => (
                    <div key={categoria}>
                        {isOpen && (
                            <div className="px-4 py-2 text-xs font-semibold text-gray-400 uppercase tracking-wider border-t border-gray-100 first:border-t-0">
                                {categoria}
                            </div>
                        )}
                        {items.map((item, index) => {
                            const Icon = item.icon;
                            const isActive = url === item.href || url.startsWith(item.href + '/');
                            return (
                                <Link
                                    key={index}
                                    href={item.href}
                                    className={`flex items-center px-4 py-3 mx-2 rounded-lg transition-colors ${
                                        isActive 
                                            ? 'bg-blue-50 text-blue-700' 
                                            : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'
                                    }`}
                                >
                                    <Icon className={`h-5 w-5 ${isActive ? 'text-blue-600' : 'text-gray-400'}`} />
                                    {isOpen && <span className="ml-3 text-sm font-medium">{item.name}</span>}
                                </Link>
                            );
                        })}
                    </div>
                ))}
            </nav>
        </aside>
    );
}
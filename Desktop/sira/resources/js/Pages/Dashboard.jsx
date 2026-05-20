import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import axios from 'axios';
import { FileText, FolderOpen, Building2, Users, Eye, Download, Calendar, Activity } from 'lucide-react';

export default function Dashboard({ auth }) {
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [stats, setStats] = useState({
        total_documentos: 0,
        total_expedientes: 0,
        total_areas: 0,
        total_usuarios: 0,
        prestamos_activos: 0,
        documentos_por_tipo: [],
        documentos_por_mes: [],
        documentos_por_area: [],
        documentos_recientes: []
    });

    useEffect(() => {
        cargarDashboard();
    }, []);

    const cargarDashboard = async () => {
        try {
            console.log('Cargando dashboard...');
            const response = await axios.get('/api/dashboard');
            console.log('Respuesta:', response.data);
            setStats(response.data);
            setError(null);
        } catch (error) {
            console.error('Error detallado:', error);
            setError(error.response?.data?.message || error.message || 'Error al cargar el dashboard');
        } finally {
            setLoading(false);
        }
    };

    const KPICards = [
        { title: 'Total Documentos', value: stats.total_documentos, icon: FileText, color: 'bg-blue-50', iconColor: 'text-blue-700' },
        { title: 'Expedientes', value: stats.total_expedientes, icon: FolderOpen, color: 'bg-green-50', iconColor: 'text-green-700' },
        { title: 'Préstamos Activos', value: stats.prestamos_activos || 0, icon: Activity, color: 'bg-yellow-50', iconColor: 'text-yellow-700' },
        { title: 'Usuarios Activos', value: stats.total_usuarios, icon: Users, color: 'bg-purple-50', iconColor: 'text-purple-700' }
    ];

    if (loading) {
        return (
            <AuthenticatedLayout header="Dashboard">
                <div className="flex items-center justify-center h-96">
                    <div className="text-center">
                        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-700 mx-auto"></div>
                        <p className="mt-4 text-gray-500">Cargando dashboard...</p>
                    </div>
                </div>
            </AuthenticatedLayout>
        );
    }

    if (error) {
        return (
            <AuthenticatedLayout header="Dashboard">
                <div className="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
                    <p className="text-red-600 mb-4">⚠️ {error}</p>
                    <button 
                        onClick={cargarDashboard} 
                        className="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
                    >
                        Reintentar
                    </button>
                </div>
            </AuthenticatedLayout>
        );
    }

    return (
        <AuthenticatedLayout header="Dashboard">
            <Head title="Dashboard | SIRA" />

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                {KPICards.map((card, index) => {
                    const Icon = card.icon;
                    return (
                        <div key={index} className="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
                            <div className="flex justify-between items-start">
                                <div>
                                    <p className="text-sm text-gray-500 mb-1">{card.title}</p>
                                    <p className="text-3xl font-bold text-gray-900">{card.value.toLocaleString()}</p>
                                </div>
                                <div className={`p-3 rounded-lg ${card.color}`}>
                                    <Icon className={`h-6 w-6 ${card.iconColor}`} />
                                </div>
                            </div>
                        </div>
                    );
                })}
            </div>

            {/* Documentos recientes */}
            <div className="bg-white rounded-xl border border-gray-200 shadow-sm">
                <div className="p-6 border-b border-gray-200">
                    <h3 className="text-lg font-semibold text-gray-900 flex items-center gap-2">
                        <Calendar className="h-5 w-5 text-blue-700" />
                        Documentos Recientes
                    </h3>
                </div>
                <div className="overflow-x-auto">
                    <table className="w-full">
                        <thead className="bg-gray-50">
                            <tr>
                                <th className="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Código</th>
                                <th className="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Título</th>
                                <th className="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Área</th>
                                <th className="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                <th className="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase">Estadísticas</th>
                            </tr>
                        </thead>
                        <tbody>
                            {stats.documentos_recientes?.length > 0 ? (
                                stats.documentos_recientes.map((doc) => (
                                    <tr key={doc.id} className="border-t border-gray-100 hover:bg-gray-50">
                                        <td className="py-3 px-4 text-sm font-mono">{doc.codigo_unico}</td>
                                        <td className="py-3 px-4 text-sm font-medium text-gray-800">{doc.titulo}</td>
                                        <td className="py-3 px-4 text-sm text-gray-500">{doc.area?.nombre}</td>
                                        <td className="py-3 px-4 text-sm text-gray-500">{doc.fecha_documento}</td>
                                        <td className="py-3 px-4">
                                            <div className="flex items-center gap-3">
                                                <span className="flex items-center text-xs text-gray-400">
                                                    <Eye className="h-3 w-3 mr-1" /> {doc.visualizaciones || 0}
                                                </span>
                                                <span className="flex items-center text-xs text-gray-400">
                                                    <Download className="h-3 w-3 mr-1" /> {doc.descargas || 0}
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td colSpan={5} className="py-8 text-center text-gray-400">
                                        No hay documentos recientes
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>

            <div className="text-center py-6 mt-8 border-t border-gray-200">
                <p className="text-xs text-gray-400">
                    {new Date().getFullYear()} - SIRA | Sistema Integral de Registro y Archivo
                </p>
            </div>
        </AuthenticatedLayout>
    );
}
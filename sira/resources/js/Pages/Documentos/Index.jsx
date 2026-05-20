import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';
import { useState, useEffect } from 'react';
import axios from 'axios';
import { Plus, RefreshCw } from 'lucide-react';
import TablaDocumentos from '@/Components/Documentos/TablaDocumentos';
import FiltrosBusqueda from '@/Components/Documentos/FiltrosBusqueda';
import { toast } from 'react-hot-toast';

export default function DocumentosIndex({ auth }) {
    const [documentos, setDocumentos] = useState([]);
    const [loading, setLoading] = useState(true);
    const [filtros, setFiltros] = useState({
        titulo: '',
        tipo_documento: '',
        fecha_desde: '',
        fecha_hasta: ''
    });

    useEffect(() => {
        cargarDocumentos();
    }, []);

    const cargarDocumentos = async (filtrosActivos = filtros) => {
        setLoading(true);
        try {
            const params = new URLSearchParams();
            if (filtrosActivos.titulo) params.append('titulo', filtrosActivos.titulo);
            if (filtrosActivos.tipo_documento) params.append('tipo_documento', filtrosActivos.tipo_documento);
            if (filtrosActivos.fecha_desde) params.append('fecha_desde', filtrosActivos.fecha_desde);
            if (filtrosActivos.fecha_hasta) params.append('fecha_hasta', filtrosActivos.fecha_hasta);
            
            const response = await axios.get(`/api/documentos?${params.toString()}`);
            setDocumentos(response.data.data || []);
        } catch (error) {
            console.error('Error:', error);
            toast.error('Error al cargar documentos');
        } finally {
            setLoading(false);
        }
    };

    const handleFilter = (nuevosFiltros) => {
        cargarDocumentos(nuevosFiltros);
    };

    const roles = auth.user?.roles?.map(r => r.nombre) || [];
    const puedeSubir = roles.includes('ADMIN') || roles.includes('ARCHIVERO');

    return (
        <AuthenticatedLayout header="Documentos">
            <Head title="Documentos | SIRA" />

            <div className="mb-6 space-y-4">
                <FiltrosBusqueda
                    filtros={filtros}
                    setFiltros={setFiltros}
                    onFilter={handleFilter}
                />
                
                <div className="flex justify-end gap-3">
                    <button
                        onClick={() => cargarDocumentos(filtros)}
                        className="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                    >
                        <RefreshCw className="h-4 w-4" />
                        Actualizar
                    </button>
                    {puedeSubir && (
                        <Link
                            href="/documentos/create"
                            className="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 transition-colors"
                        >
                            <Plus className="h-4 w-4" />
                            Subir Documento
                        </Link>
                    )}
                </div>
            </div>

            {loading ? (
                <div className="flex items-center justify-center py-20">
                    <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-700"></div>
                    <span className="ml-3 text-gray-500">Cargando documentos...</span>
                </div>
            ) : (
                <TablaDocumentos documentos={documentos} />
            )}
        </AuthenticatedLayout>
    );
}
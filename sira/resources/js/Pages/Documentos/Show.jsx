import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, usePage, router } from '@inertiajs/react';
import { useState, useEffect } from 'react';
import axios from 'axios';
import { 
    ArrowLeft, Download, Eye, Calendar, Building2, 
    User, FileText, Tag, Clock, Lock, 
    FileCheck, Printer
} from 'lucide-react';
import { toast } from 'react-hot-toast';

export default function DocumentosShow() {
    const { props } = usePage();
    const { id } = props;
    const [documento, setDocumento] = useState(null);
    const [loading, setLoading] = useState(true);
    const [pdfUrl, setPdfUrl] = useState(null);

    useEffect(() => {
        cargarDocumento();
    }, [id]);

    const cargarDocumento = async () => {
        try {
            const response = await axios.get(`/api/documentos/${id}`);
            setDocumento(response.data);
            
            // Cargar el PDF si existe
            if (response.data.archivo_actual) {
                try {
                    const pdfResponse = await axios.get(`/api/documentos/${id}/descargar`, {
                        responseType: 'blob'
                    });
                    const url = URL.createObjectURL(pdfResponse.data);
                    setPdfUrl(url);
                } catch (pdfError) {
                    console.error('Error al cargar PDF:', pdfError);
                }
            }
        } catch (error) {
            console.error('Error:', error);
            toast.error('Error al cargar el documento');
            router.visit('/documentos');
        } finally {
            setLoading(false);
        }
    };

    const handleDownload = async () => {
        try {
            const response = await axios.get(`/api/documentos/${id}/descargar`, {
                responseType: 'blob'
            });
            
            const url = window.URL.createObjectURL(new Blob([response.data]));
            const link = document.createElement('a');
            link.href = url;
            link.setAttribute('download', `${documento.codigo_unico}.pdf`);
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(url);
            
            toast.success('Descarga iniciada');
        } catch (error) {
            console.error('Error:', error);
            toast.error('Error al descargar el documento');
        }
    };

    const getConfidencialidadColor = (nivel) => {
        const colores = {
            'PUBLICO': 'bg-green-100 text-green-800',
            'RESERVADO': 'bg-yellow-100 text-yellow-800',
            'CONFIDENCIAL': 'bg-orange-100 text-orange-800',
            'SECRETO': 'bg-red-100 text-red-800'
        };
        return colores[nivel] || 'bg-gray-100 text-gray-800';
    };

    const getEstadoColor = (estado) => {
        const colores = {
            'ACTIVO': 'bg-green-100 text-green-800',
            'ARCHIVADO': 'bg-gray-100 text-gray-800',
            'ELIMINADO': 'bg-red-100 text-red-800'
        };
        return colores[estado] || 'bg-gray-100 text-gray-800';
    };

    if (loading) {
        return (
            <AuthenticatedLayout header="Ver Documento">
                <div className="flex items-center justify-center h-96">
                    <div className="text-center">
                        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-700 mx-auto"></div>
                        <p className="mt-4 text-gray-500">Cargando documento...</p>
                    </div>
                </div>
            </AuthenticatedLayout>
        );
    }

    if (!documento) {
        return (
            <AuthenticatedLayout header="Ver Documento">
                <div className="text-center py-12">
                    <FileText className="h-16 w-16 text-gray-300 mx-auto mb-4" />
                    <p className="text-gray-500">Documento no encontrado</p>
                    <Link href="/documentos" className="mt-4 inline-flex items-center text-blue-600 hover:text-blue-800">
                        <ArrowLeft className="h-4 w-4 mr-1" /> Volver a documentos
                    </Link>
                </div>
            </AuthenticatedLayout>
        );
    }

    return (
        <AuthenticatedLayout header="Ver Documento">
            <Head title={`${documento.titulo} | SIRA`} />

            <div className="max-w-7xl mx-auto">
                {/* Botón volver */}
                <div className="mb-6">
                    <Link
                        href="/documentos"
                        className="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition-colors"
                    >
                        <ArrowLeft className="h-4 w-4" />
                        Volver a documentos
                    </Link>
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Columna izquierda - Información del documento */}
                    <div className="lg:col-span-1 space-y-6">
                        {/* Tarjeta principal */}
                        <div className="bg-white rounded-xl border border-gray-200 shadow-sm">
                            <div className="p-6 border-b border-gray-200">
                                <div className="flex items-start justify-between">
                                    <div>
                                        <h1 className="text-xl font-bold text-gray-900">{documento.titulo}</h1>
                                        <p className="text-sm text-gray-500 mt-1">Código: {documento.codigo_unico}</p>
                                    </div>
                                    <div className="flex gap-2">
                                        <button
                                            onClick={handleDownload}
                                            className="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                            title="Descargar"
                                        >
                                            <Download className="h-5 w-5" />
                                        </button>
                                        <button
                                            className="p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors"
                                            title="Imprimir"
                                            onClick={() => window.print()}
                                        >
                                            <Printer className="h-5 w-5" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div className="p-6 space-y-4">
                                <div className="flex items-start gap-3">
                                    <FileText className="h-5 w-5 text-gray-400 mt-0.5" />
                                    <div>
                                        <p className="text-xs text-gray-500">Descripción</p>
                                        <p className="text-sm text-gray-700">{documento.descripcion || 'Sin descripción'}</p>
                                    </div>
                                </div>
                                <div className="flex items-start gap-3">
                                    <Tag className="h-5 w-5 text-gray-400 mt-0.5" />
                                    <div>
                                        <p className="text-xs text-gray-500">Tipo de documento</p>
                                        <span className="inline-flex mt-1 px-2 py-1 text-xs font-medium rounded-md bg-blue-100 text-blue-800">
                                            {documento.tipo_documento}
                                        </span>
                                    </div>
                                </div>
                                <div className="flex items-start gap-3">
                                    <Lock className="h-5 w-5 text-gray-400 mt-0.5" />
                                    <div>
                                        <p className="text-xs text-gray-500">Nivel de confidencialidad</p>
                                        <span className={`inline-flex mt-1 px-2 py-1 text-xs font-medium rounded-md ${getConfidencialidadColor(documento.nivel_confidencialidad)}`}>
                                            {documento.nivel_confidencialidad}
                                        </span>
                                    </div>
                                </div>
                                <div className="flex items-start gap-3">
                                    <FileCheck className="h-5 w-5 text-gray-400 mt-0.5" />
                                    <div>
                                        <p className="text-xs text-gray-500">Estado</p>
                                        <span className={`inline-flex mt-1 px-2 py-1 text-xs font-medium rounded-md ${getEstadoColor(documento.estado)}`}>
                                            {documento.estado}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Información de área y usuario */}
                        <div className="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
                            <h3 className="font-semibold text-gray-900">Origen</h3>
                            <div className="flex items-start gap-3">
                                <Building2 className="h-5 w-5 text-gray-400" />
                                <div>
                                    <p className="text-xs text-gray-500">Área responsable</p>
                                    <p className="text-sm font-medium text-gray-900">{documento.area?.nombre}</p>
                                </div>
                            </div>
                            <div className="flex items-start gap-3">
                                <User className="h-5 w-5 text-gray-400" />
                                <div>
                                    <p className="text-xs text-gray-500">Usuario que registró</p>
                                    <p className="text-sm font-medium text-gray-900">{documento.user?.name}</p>
                                </div>
                            </div>
                            <div className="flex items-start gap-3">
                                <Calendar className="h-5 w-5 text-gray-400" />
                                <div>
                                    <p className="text-xs text-gray-500">Fecha del documento</p>
                                    <p className="text-sm font-medium text-gray-900">{documento.fecha_documento}</p>
                                </div>
                            </div>
                            {documento.fecha_vencimiento && (
                                <div className="flex items-start gap-3">
                                    <Clock className="h-5 w-5 text-gray-400" />
                                    <div>
                                        <p className="text-xs text-gray-500">Fecha de vencimiento</p>
                                        <p className="text-sm font-medium text-red-600">{documento.fecha_vencimiento}</p>
                                    </div>
                                </div>
                            )}
                        </div>

                        {/* Estadísticas */}
                        <div className="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                            <h3 className="font-semibold text-gray-900 mb-4">Estadísticas</h3>
                            <div className="grid grid-cols-2 gap-4">
                                <div className="text-center">
                                    <Eye className="h-6 w-6 text-blue-600 mx-auto mb-2" />
                                    <p className="text-2xl font-bold text-gray-900">{documento.visualizaciones || 0}</p>
                                    <p className="text-xs text-gray-500">Visualizaciones</p>
                                </div>
                                <div className="text-center">
                                    <Download className="h-6 w-6 text-green-600 mx-auto mb-2" />
                                    <p className="text-2xl font-bold text-gray-900">{documento.descargas || 0}</p>
                                    <p className="text-xs text-gray-500">Descargas</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Columna derecha - Visor PDF */}
                    <div className="lg:col-span-2">
                        <div className="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                            <div className="p-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
                                <div className="flex items-center gap-2">
                                    <FileText className="h-5 w-5 text-gray-500" />
                                    <span className="text-sm font-medium text-gray-700">Vista previa del documento</span>
                                </div>
                                <button
                                    onClick={handleDownload}
                                    className="inline-flex items-center gap-2 px-3 py-1.5 text-sm text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition-colors"
                                >
                                    <Download className="h-4 w-4" />
                                    Descargar PDF
                                </button>
                            </div>
                            <div className="p-4">
                                {pdfUrl ? (
                                    <iframe
                                        src={pdfUrl}
                                        className="w-full h-[600px] rounded-lg border border-gray-200"
                                        title="Visor de PDF"
                                    />
                                ) : (
                                    <div className="flex flex-col items-center justify-center h-[400px] text-center">
                                        <FileText className="h-16 w-16 text-gray-300 mb-4" />
                                        <p className="text-gray-500">No se pudo cargar la vista previa del PDF</p>
                                        <button
                                            onClick={handleDownload}
                                            className="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                                        >
                                            <Download className="h-4 w-4" />
                                            Descargar documento
                                        </button>
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
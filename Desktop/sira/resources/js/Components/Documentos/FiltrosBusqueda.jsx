import { Search, X, Filter } from 'lucide-react';

export default function FiltrosBusqueda({ filtros, setFiltros, onFilter }) {
    const tiposDocumento = [
        'OFICIO', 'MEMORANDUM', 'INFORME', 'RESOLUCION', 'DIRECTIVA', 'CERTIFICACION', 'OTRO'
    ];

    const handleChange = (e) => {
        const { name, value } = e.target;
        const nuevosFiltros = { ...filtros, [name]: value };
        setFiltros(nuevosFiltros);
        onFilter(nuevosFiltros);
    };

    const limpiarFiltros = () => {
        const filtrosVacios = { titulo: '', tipo_documento: '', fecha_desde: '', fecha_hasta: '' };
        setFiltros(filtrosVacios);
        onFilter(filtrosVacios);
    };

    const tieneFiltrosActivos = filtros.titulo || filtros.tipo_documento || filtros.fecha_desde || filtros.fecha_hasta;

    return (
        <div className="bg-white rounded-xl border border-gray-200 p-4 w-full">
            <div className="flex items-center gap-2 mb-4">
                <Filter className="h-4 w-4 text-gray-400" />
                <span className="text-sm font-medium text-gray-700">Filtros de búsqueda</span>
                {tieneFiltrosActivos && (
                    <button
                        onClick={limpiarFiltros}
                        className="ml-auto text-xs text-red-600 hover:text-red-800 flex items-center gap-1"
                    >
                        <X className="h-3 w-3" /> Limpiar
                    </button>
                )}
            </div>
            <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label className="block text-xs font-medium text-gray-500 mb-1">Título</label>
                    <div className="relative">
                        <Search className="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" />
                        <input
                            type="text"
                            name="titulo"
                            value={filtros.titulo || ''}
                            onChange={handleChange}
                            placeholder="Buscar por título..."
                            className="w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                        />
                    </div>
                </div>
                <div>
                    <label className="block text-xs font-medium text-gray-500 mb-1">Tipo de documento</label>
                    <select
                        name="tipo_documento"
                        value={filtros.tipo_documento || ''}
                        onChange={handleChange}
                        className="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                    >
                        <option value="">Todos</option>
                        {tiposDocumento.map(tipo => (
                            <option key={tipo} value={tipo}>{tipo}</option>
                        ))}
                    </select>
                </div>
                <div>
                    <label className="block text-xs font-medium text-gray-500 mb-1">Fecha desde</label>
                    <input
                        type="date"
                        name="fecha_desde"
                        value={filtros.fecha_desde || ''}
                        onChange={handleChange}
                        className="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                    />
                </div>
                <div>
                    <label className="block text-xs font-medium text-gray-500 mb-1">Fecha hasta</label>
                    <input
                        type="date"
                        name="fecha_hasta"
                        value={filtros.fecha_hasta || ''}
                        onChange={handleChange}
                        className="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500"
                    />
                </div>
            </div>
        </div>
    );
}
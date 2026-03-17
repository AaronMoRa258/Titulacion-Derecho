/**
 * Consulta la API para recuperar los procesos con los filtros seleccionados.
 * 
 * @param {*} modality Modalidad del proceso (all, AUTOMATICA, CENEVAL)
 * @param {*} status Estado del proceso (0: DESCONOCIDO, 1: PENDIENTES, 2: POR ELABORAR, 3: ELABORADOS, 4: EN FIRMA, 5: LISTOS, 6: NOTIFICADO, 7: ENTREGADOS)
 * @param {*} typeDate Tipo de fecha para filtrar (start_date, end_date)
 * @param {*} startDate Fecha de inicio
 * @param {*} endDate Fecha de conclusión
 * @param {*} page Número de página
 * @param {*} order Orden de resultados ('asc', 'desc')
 * @param {*} typeOrder Tipo de orden para filtrar ('name', 'start_date', 'end_date')
 * @returns 
 */
export async function filter(modality = "all", status = 'all', typeDate = 'start_date', startDate = '2015-01-01', endDate = '2015-01-01', page = 1, order = "asc", typeOrder = "name") {
    const res = await fetch(`/api/processes/${modality}/${status}/${typeDate}/${startDate}/${endDate}/${page}/${typeOrder}/${order}`);
    const data = await res.json();
    const noMore = !data || data.length < 30;

    return {
        items: data,
        hasMore: !noMore,
    };
}

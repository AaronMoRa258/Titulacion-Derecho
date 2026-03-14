/**
 * Consulta la API para recuperar los estudiantes con los filtros seleccionados.
 * 
 * @param {*} average Promedio de calificaciones para filtrar (0-10)
 * @param {*} career Licenciatura para filtrar (all, DERECHO, CRIMINOLOGIA, CONSUSLTORIA)
 * @param {*} order Orden de resultados ('asc', 'desc')
 * @param {*} page Número de página
 * @param {*} typeOrder Tipo de orden para filtrar ('name', 'average')
 * @returns 
 */
export async function filter(average = 0, career = "all", page = 1, order = "asc", typeOrder = "name") {
    const res = await fetch(`/api/students/${career}/${average}/${page}/${typeOrder}/${order}`);
    const data = await res.json();
    const noMore = !data || data.length < 30;

    return {
        items: data,
        hasMore: !noMore,
    };
}

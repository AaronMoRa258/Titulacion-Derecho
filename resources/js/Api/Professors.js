/**
 * Consulta la API para recuperar los profesores con los filtros seleccionados.
 * 
 * @param {*} likeName Cadena que debe contener los nombres de los estudiantes
 * @param {*} order Orden de resultados ('asc', 'desc')
 * @param {*} page Número de página
 * @returns 
 */
export async function filter(likeName = '', page = 1, order = "asc") {
    if (likeName === '') {
        likeName = 'a';
    }

    const res = await fetch(`/api/professors/${likeName}/${page}/${order}`);
    const data = await res.json();
    const noMore = !data || data.length < 30;

    return {
        items: data,
        hasMore: !noMore,
    };
}

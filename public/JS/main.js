// Consulta api para recuperar estudiantes
export async function apiQuery() {
    const res = await fetch(`/api/students`);
    const data = await res.json();
    const noMore = !data || data.length < 15;

    return {
        items: data,
        hasMore: !noMore,
    };
}
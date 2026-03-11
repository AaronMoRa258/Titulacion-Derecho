// Consulta api para recuperar estudiantes
export async function filter(accuracy = 0, degree = "all", order = "asc", page = 1, typeOrder = "name") {
    const res = await fetch(`/api/students/${degree}/${accuracy}/${typeOrder}/${order}/${page}`);
    const data = await res.json();
    const noMore = !data || data.length < 30;

    console.log(`/api/students/${degree}/${accuracy}/${typeOrder}/${order}/${page}`);
    return {
        items: data,
        hasMore: !noMore,
    };
}

export async function showInfoStudent(id) {
    const res = await fetch(`/api/students/${id}`);
    const data = await res.json();
    const noMore = !data || data.length < 30;

    console.log(`/api/students/${degree}/${accuracy}/${typeOrder}/${order}/${page}`);
    return {
        items: data,
        hasMore: !noMore,
    };
}
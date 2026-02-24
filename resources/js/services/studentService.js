import axios from 'axios';

function getAuthHeaders() {
    const token = localStorage.getItem('scan_up_token');
    return token ? { Authorization: `Bearer ${token}` } : {};
}

const base = '/api/teacher';
const apiBase = '/api';

export async function fetchStudents(params = {}) {
    const { data } = await axios.get(base + '/students', {
        params: { page: params.page, per_page: params.per_page, search: params.search },
        headers: { ...getAuthHeaders(), Accept: 'application/json' },
    });
    return data;
}

export async function createStudent(payload) {
    const { data } = await axios.post(base + '/students', payload, {
        headers: { ...getAuthHeaders(), 'Content-Type': 'application/json', Accept: 'application/json' },
    });
    return data;
}

export async function createStudentWithFormData(formData) {
    const { data } = await axios.post(base + '/students', formData, {
        headers: { ...getAuthHeaders(), Accept: 'application/json' },
    });
    return data;
}

export async function updateStudent(id, payload) {
    const { data } = await axios.put(base + '/students/' + id, payload, {
        headers: { ...getAuthHeaders(), 'Content-Type': 'application/json', Accept: 'application/json' },
    });
    return data;
}

export async function updateStudentWithFormData(id, formData) {
    const { data } = await axios.put(base + '/students/' + id, formData, {
        headers: { ...getAuthHeaders(), Accept: 'application/json' },
    });
    return data;
}

export async function uploadStudentPhoto(id, file) {
    const formData = new FormData();
    formData.append('photo', file);
    await axios.post(base + '/students/' + id + '/photo', formData, {
        headers: { ...getAuthHeaders(), Accept: 'application/json' },
    });
}

export function getIdPdfUrl(id) {
    const token = localStorage.getItem('scan_up_token');
    return `${apiBase}/students/${id}/generate-id?token=${encodeURIComponent(token || '')}`;
}

export async function openIdPdfInBrowser(id) {
    const res = await axios.get(apiBase + '/students/' + id + '/generate-id', {
        headers: { ...getAuthHeaders(), Accept: 'application/pdf' },
        responseType: 'blob',
    }).catch(async (err) => {
        const data = err.response?.data;
        if (data && typeof data.text === 'function') {
            const text = await data.text();
            let msg = 'Failed to generate ID.';
            try {
                const j = JSON.parse(text);
                if (j && j.message) msg = j.message;
            } catch (_) {
                if (text) msg = text;
            }
            throw new Error(msg);
        }
        throw err;
    });
    const contentType = (res.headers['content-type'] || '').toLowerCase();
    if (!contentType.includes('application/pdf')) {
        const text = await res.data.text();
        let msg = 'Server did not return a PDF.';
        try {
            const j = JSON.parse(text);
            if (j && j.message) msg = j.message;
        } catch (_) {
            if (text && text.length) msg += ' Check theme/, school/, and TCPDF-main folders and server logs.';
        }
        throw new Error(msg);
    }
    const blob = new Blob([res.data], { type: 'application/pdf' });
    const url = window.URL.createObjectURL(blob);
    window.open(url, '_blank', 'noopener');
    setTimeout(() => window.URL.revokeObjectURL(url), 60000);
}

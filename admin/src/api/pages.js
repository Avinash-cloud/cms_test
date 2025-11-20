import api from './axios';

export const fetchPagesApi = () => api.get('/pages');
export const fetchPageApi = (idOrSlug) => api.get(`/pages/${idOrSlug}`);
export const createPageApi = (data) => api.post('/pages', data);
export const updatePageApi = (id, data) => api.put(`/pages/${id}`, data);
export const deletePageApi = (id) => api.delete(`/pages/${id}`);

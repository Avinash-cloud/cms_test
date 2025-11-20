import api from "./axios";

// Fetch list of posts (paginated)
export const fetchPostsApi = (page = 1) => api.get(`/posts?page=${page}`);

// Fetch a single post by ID or slug
export const fetchPostApi = (idOrSlug) => api.get(`/posts/${idOrSlug}`);

// Create a new post (ensure CSRF cookie for session auth)
export const createPostApi = async (payload) => {
await api.get("/sanctum/csrf-cookie");
return api.post("/posts", payload);
};

// Update an existing post by ID
export const updatePostApi = async (id, payload) => {
await api.get("/sanctum/csrf-cookie");
return api.put(`/posts/${id}`, payload);
};

// Toggle publish status of a post
export const togglePublishApi = async (id) => {
await api.get("/sanctum/csrf-cookie");
return api.patch(`/posts/${id}/publish`);
};

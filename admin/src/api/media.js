import api from "./axios";

// Fetch all media (paginated optional)
export const fetchMediaApi = (page = 1) => api.get(`/media?page=${page}`);

// Upload a single media file
export const uploadMediaApi = async (file) => {
  const fd = new FormData();
  fd.append("file", file);

  await api.get("/sanctum/csrf-cookie");

  return api.post("/media/upload", fd, {
    headers: { "Content-Type": "multipart/form-data" },
  });
};

// Delete a media file by ID
export const deleteMediaApi = async (id) => {
  await api.get("/sanctum/csrf-cookie");
  return api.delete(`/media/${id}`);
};

// Fetch a single media file by ID (optional)
export const fetchSingleMediaApi = (id) => api.get(`/media/${id}`);

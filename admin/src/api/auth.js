import api from "./axios";

// Always call this before login or any POST request
export const csrf = () => api.get("/sanctum/csrf-cookie");

// Login for SESSION-based (SPA) authentication
export const loginApi = async (email, password) => {
    await api.get("/sanctum/csrf-cookie");
    return api.post("/login", { email, password });
  };
  

export const meApi = () => api.get("/me");

export const logoutApi = async () => {
  await csrf();
  return api.post("/logout");
};

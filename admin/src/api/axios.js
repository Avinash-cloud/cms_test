import axios from "axios";

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || "https://crm.avinashpurohit.com ",
  withCredentials: true,
  xsrfCookieName: "XSRF-TOKEN",
  xsrfHeaderName: "X-XSRF-TOKEN",
  headers: {
    "Accept": "application/json",
    "Content-Type": "application/json",
  },
});

// Force Axios to always attach CSRF header manually (backup fix)
api.interceptors.request.use((config) => {
  const token = getCookieValue("XSRF-TOKEN");
  if (token) {
    config.headers["X-XSRF-TOKEN"] = token;
  }
  return config;
});

function getCookieValue(name) {
  const match = document.cookie.match(new RegExp("(^| )" + name + "=([^;]+)"));
  return match ? decodeURIComponent(match[2]) : null;
}

export default api;

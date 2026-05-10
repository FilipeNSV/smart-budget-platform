import axios from "axios";
import { v4 as uuidv4 } from "uuid";
import { useAuthStore } from "@/stores/auth";

// Configuração da instância do Axios
const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL, // Use variáveis do Vite para configuração dinâmica
  crossdomain: true,
  headers: {
    Accept: "application/json",
    "Content-Type": "application/json",
  },
});

// Interceptor para adicionar token e transação em cada requisição
api.interceptors.request.use(
  (config) => {
    const authStore = useAuthStore();
    const token = authStore.getToken();
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    config.headers["X-Transaction"] = uuidv4();
    return config;
  },
  (error) => Promise.reject(error)
);

// Interceptor para lidar com erros
api.interceptors.response.use(
  (response) => response.data,
  (error) => {
    const authStore = useAuthStore();
    const status = error?.response?.status;
    const errorType = error?.response?.data?.error;

    if (status === 401 || (status === 403 && errorType === 'Disabled')) {
      authStore.clearAuthData();
      if (window.location.pathname !== "/login") {
        window.location.href = "/login";
      }
    }

    // if (status === 403 && errorType === 'Forbidden' && window.location.pathname !== "/home") {
    //   authStore.clearAuthData();
    //   authStore.fetchUserData();
    //   window.location.href = "/home";
    // }

    return Promise.reject(error);
  }
);

export default api;

import api from "./main";

const prefix = "auth";

export const login = (credentials) => api.post(`${prefix}/login`, credentials);
export const me = () => api.get(`${prefix}/me`);
export const logout = () => api.get(`${prefix}/logout`);

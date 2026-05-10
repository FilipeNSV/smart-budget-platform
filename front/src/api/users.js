import api from "./main";

const prefix = "users";

export const indexUsers = (query) => {
    const queryString = Object.keys(query || {}).map((key) => `${key}=${query[key]}`).join("&");
    return api.get(`${prefix}?${queryString}`);
};

export const profileUser = (uuid) => api.get(`${prefix}/profile/${uuid}`);
export const showUser = (uuid) => api.get(`${prefix}/${uuid}`);
export const createUser = () => api.get(`${prefix}/create`);
export const storeUser = (data) => api.post(prefix, data);
export const updateUser = (uuid, data) => api.put(`${prefix}/${uuid}`, data);
export const deleteUser = (uuid) => api.delete(`${prefix}/${uuid}`);

import api from "./main";

const prefix = "customers";

export const indexCustomers = (query) => {
    const queryString = Object.keys(query || {}).map((key) => `${key}=${query[key]}`).join("&");
    return api.get(`${prefix}?${queryString}`);
};

export const showCustomer = (uuid) => api.get(`${prefix}/${uuid}`);
export const createCustomer = () => api.get(`${prefix}/create`);
export const storeCustomer = (data) => api.post(prefix, data);
export const updateCustomer = (uuid, data) => api.put(`${prefix}/${uuid}`, data);
export const deleteCustomer = (uuid) => api.delete(`${prefix}/${uuid}`);
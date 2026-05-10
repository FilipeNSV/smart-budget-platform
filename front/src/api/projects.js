import api from "./main";

const prefix = "projects";

export const indexProjects = (query) => {
  const queryString = Object.keys(query || {})
    .map((key) => `${key}=${query[key]}`)
    .join("&");

  return api.get(`${prefix}?${queryString}`);
};

export const showProject = (uuid) => api.get(`${prefix}/${uuid}`);
export const createProject = () => api.get(`${prefix}/create`);
export const storeProject = (data) => api.post(prefix, data);
export const updateProject = (uuid, data) => api.put(`${prefix}/${uuid}`, data);
export const deleteProject = (uuid) => api.delete(`${prefix}/${uuid}`);

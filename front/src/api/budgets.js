import api from "./main";

const prefix = "budgets";

export const indexBudgets = (query) => {
  const queryString = Object.keys(query || {})
    .map((key) => `${key}=${query[key]}`)
    .join("&");

  return api.get(`${prefix}?${queryString}`);
};

export const showBudget = (uuid) => api.get(`${prefix}/${uuid}`);
export const createBudget = (projectUuid = "") =>
  api.get(
    `${prefix}/create${
      projectUuid ? `?project=${encodeURIComponent(projectUuid)}` : ""
    }`
  );
export const storeBudget = (data) => api.post(prefix, data);
export const updateBudget = (uuid, data) => api.put(`${prefix}/${uuid}`, data);
export const deleteBudget = (uuid) => api.delete(`${prefix}/${uuid}`);
export const logsBudget = (uuid) => api.get(`${prefix}/${uuid}/audit-logs`);

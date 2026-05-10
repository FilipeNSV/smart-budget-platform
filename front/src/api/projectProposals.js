import api from "./main";

const prefix = "project-proposals";

export const indexProjectProposals = (query) => {
  const queryString = Object.keys(query || {})
    .map((key) => `${key}=${query[key]}`)
    .join("&");

  return api.get(`${prefix}?${queryString}`);
};

export const showProjectProposal = (uuid) => api.get(`${prefix}/${uuid}`);
export const createProjectProposal = (projectUuid) =>
  api.get(`${prefix}/create?project=${encodeURIComponent(projectUuid)}`);
export const storeProjectProposal = (data) => api.post(prefix, data);
export const updateProjectProposal = (uuid, data) =>
  api.put(`${prefix}/${uuid}`, data);
export const deleteProjectProposal = (uuid) => api.delete(`${prefix}/${uuid}`);

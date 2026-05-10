import api from "./main";

const prefix = "logs";

export const indexLogs = (query) => {
    const queryString = Object.keys(query || {}).map((key) => `${key}=${query[key]}`).join("&");
    return api.get(`${prefix}?${queryString}`);
};

export const showLog = (model_type, model_uuid, query = {}) => {
    const queryString = Object.keys(query || {}).map((key) => `${key}=${query[key]}`).join("&");
    return api.get(`${prefix}/${model_type}/${model_uuid}?${queryString}`);
};

import api from "./main";

const prefix = "dashboard";

export const indexDashboard = (query) => {
    const queryString = Object.keys(query || {}).map((key) => `${key}=${query[key]}`).join("&");
    return api.get(`${prefix}?${queryString}`);
};
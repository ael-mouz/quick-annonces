import axios from "axios";

export const API_URL = (process.env.REACT_APP_API_URL || "http://127.0.0.1:8000").replace(/\/$/, "");

export const TOKEN_KEY = "qa_token";

const api = axios.create({
    baseURL: `${API_URL}/api`,
    headers: { Accept: "application/json" },
});

api.interceptors.request.use((config) => {
    const token = localStorage.getItem(TOKEN_KEY);
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

/** Returns a readable French message from an axios error. */
export const errorMessage = (error) => {
    if (!error.response) {
        return "Impossible de joindre le serveur. Vérifiez votre connexion.";
    }
    return error.response.data?.message || "Une erreur est survenue.";
};

/** Returns { field: "first message" } from a 422 response. */
export const fieldErrors = (error) => {
    const errors = error.response?.status === 422 ? error.response.data?.errors || {} : {};
    return Object.fromEntries(Object.entries(errors).map(([key, messages]) => [key, messages[0]]));
};

export default api;

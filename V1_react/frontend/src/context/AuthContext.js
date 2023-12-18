import React, { createContext, useCallback, useContext, useEffect, useMemo, useState } from "react";
import api, { TOKEN_KEY } from "../services/api";

const AuthContext = createContext(null);

export const AuthProvider = ({ children }) => {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(Boolean(localStorage.getItem(TOKEN_KEY)));

    // Restore the session after a page refresh.
    useEffect(() => {
        if (!localStorage.getItem(TOKEN_KEY)) return;
        api.get("/me")
            .then(({ data }) => setUser(data.user))
            .catch(() => localStorage.removeItem(TOKEN_KEY))
            .finally(() => setLoading(false));
    }, []);

    const saveSession = useCallback(({ token, user: account }) => {
        localStorage.setItem(TOKEN_KEY, token);
        setUser(account);
    }, []);

    const login = useCallback(
        async (username, password) => {
            const { data } = await api.post("/login", { username, password });
            saveSession(data);
            return data;
        },
        [saveSession]
    );

    const register = useCallback(
        async (form) => {
            const { data } = await api.post("/register", form);
            saveSession(data);
            return data;
        },
        [saveSession]
    );

    const logout = useCallback(async () => {
        try {
            await api.post("/logout");
        } catch (e) {
            // The token may already be invalid: the local session is cleared anyway.
        }
        localStorage.removeItem(TOKEN_KEY);
        setUser(null);
    }, []);

    const value = useMemo(
        () => ({ user, loading, isAdmin: user?.role === "admin", login, register, logout }),
        [user, loading, login, register, logout]
    );

    return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
};

export const useAuth = () => useContext(AuthContext);

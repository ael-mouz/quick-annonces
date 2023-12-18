import React, { createContext, useCallback, useContext, useState } from "react";

const ToastContext = createContext(() => {});

export const ToastProvider = ({ children }) => {
    const [toasts, setToasts] = useState([]);

    const notify = useCallback((message, type = "success") => {
        const id = Date.now() + Math.random();
        setToasts((list) => [...list, { id, message, type }]);
        setTimeout(() => setToasts((list) => list.filter((t) => t.id !== id)), 5000);
    }, []);

    return (
        <ToastContext.Provider value={notify}>
            {children}
            {toasts.length > 0 && (
                <div className="qa-toasts" role="status">
                    {toasts.map((t) => (
                        <div key={t.id} className={`alert alert-${t.type === "error" ? "danger" : "success"}`}>
                            {t.message}
                        </div>
                    ))}
                </div>
            )}
        </ToastContext.Provider>
    );
};

export const useToast = () => useContext(ToastContext);

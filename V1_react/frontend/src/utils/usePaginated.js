import { useCallback, useEffect, useState } from "react";
import api, { errorMessage } from "../services/api";
import { useToast } from "../context/ToastContext";

/** Loads a paginated API list and offers helpers for row actions. */
const usePaginated = (url, extraParams = {}) => {
    const notify = useToast();
    const [page, setPage] = useState(1);
    const [result, setResult] = useState(null);
    const paramsKey = JSON.stringify(extraParams);

    const load = useCallback(() => {
        api.get(url, { params: { ...JSON.parse(paramsKey), page } })
            .then(({ data }) => {
                // Going back one page when the last row of a page was removed.
                if (data.data.length === 0 && page > 1) setPage(page - 1);
                else setResult(data);
            })
            .catch((e) => notify(errorMessage(e), "error"));
    }, [url, paramsKey, page, notify]);

    useEffect(load, [load]);

    const run = async (method, actionUrl, confirmText) => {
        if (confirmText && !window.confirm(confirmText)) return;
        try {
            const { data } = await api[method](actionUrl);
            notify(data.message);
            load();
        } catch (e) {
            notify(errorMessage(e), "error");
        }
    };

    return {
        result,
        setPage: (p) => {
            setPage(p);
            window.scrollTo(0, 0);
        },
        remove: (actionUrl, confirmText) => run("delete", actionUrl, confirmText),
        put: (actionUrl) => run("put", actionUrl),
        reload: load,
    };
};

export default usePaginated;

import { useEffect, useMemo, useState } from "react";
import { Link, useSearchParams } from "react-router-dom";
import api, { errorMessage } from "../services/api";
import { GROUPS, capitalize, groupCategories } from "../utils/format";
import Layout from "../components/Layout";
import AnnouncementCard from "../components/AnnouncementCard";
import Empty from "../components/Empty";
import Loading from "../components/Loading";
import Pagination from "../components/Pagination";

const FILTER_KEYS = ["category", "city", "min_price", "max_price", "sort", "order"];
const SORTS = [
    ["created_at|desc", "Plus récentes"],
    ["created_at|asc", "Plus anciennes"],
    ["price|asc", "Prix croissant"],
    ["price|desc", "Prix décroissant"],
    ["title|asc", "Titre (A-Z)"],
];

const Listing = ({ group = null }) => {
    const [params, setParams] = useSearchParams();
    const [result, setResult] = useState(null);
    const [error, setError] = useState("");
    const [categories, setCategories] = useState([]);
    const [cities, setCities] = useState([]);
    const [filters, setFilters] = useState({});

    const groupInfo = GROUPS.find((g) => g.slug === group);
    const title = groupInfo ? groupInfo.label : "Toutes les annonces";
    const search = params.get("search") || "";

    useEffect(() => {
        api.get("/categories").then(({ data }) => setCategories(data.categories)).catch(() => {});
        api.get("/cities").then(({ data }) => setCities(data.cities)).catch(() => {});
    }, []);

    // Keep the filter form in sync with the URL.
    useEffect(() => {
        setFilters(Object.fromEntries(FILTER_KEYS.map((k) => [k, params.get(k) || ""])));
    }, [params]);

    useEffect(() => {
        setResult(null);
        setError("");
        const query = Object.fromEntries(params.entries());
        if (group) query.group = group;
        api.get("/announcements", { params: query })
            .then(({ data }) => setResult(data))
            .catch((e) => setError(errorMessage(e)));
    }, [params, group]);

    const visibleCategories = useMemo(
        () => (groupInfo ? categories.filter((c) => c.cat.toLowerCase() === groupInfo.value) : categories),
        [categories, groupInfo]
    );

    const apply = (e) => {
        e.preventDefault();
        const next = {};
        if (search) next.search = search;
        Object.entries(filters).forEach(([k, v]) => v && (next[k] = v));
        setParams(next);
    };

    const goToPage = (page) => {
        const next = Object.fromEntries(params.entries());
        next.page = page;
        setParams(next);
        window.scrollTo(0, 0);
    };

    const sortValue = `${filters.sort || "created_at"}|${filters.order || "desc"}`;
    const hasFilters = ["search", "category", "city", "min_price", "max_price"].some((k) => params.get(k));

    return (
        <Layout showSteps title={title}>
            <div className="mb-3">
                <h1 className="qa-page-title">{title}</h1>
                {result && (
                    <p className="text-muted mb-0">
                        {result.total} {result.total > 1 ? "annonces" : "annonce"}
                        {search && ` pour « ${search} »`}
                    </p>
                )}
            </div>

            <form onSubmit={apply} className="qa-card p-3 mb-4">
                <div className="row g-3 align-items-end">
                    <div className="col-md-4">
                        <label className="form-label" htmlFor="category">
                            Catégorie
                        </label>
                        <select
                            id="category"
                            className="form-select"
                            value={filters.category || ""}
                            onChange={(e) => setFilters({ ...filters, category: e.target.value })}
                        >
                            <option value="">Toutes</option>
                            {groupCategories(visibleCategories).map(([cat, subs]) => (
                                <optgroup key={cat} label={capitalize(cat)}>
                                    {subs.map((s) => (
                                        <option key={s.id} value={s.id}>
                                            {s.sub_cat}
                                        </option>
                                    ))}
                                </optgroup>
                            ))}
                        </select>
                    </div>
                    <div className="col-md-4">
                        <label className="form-label" htmlFor="city">
                            Ville
                        </label>
                        <select
                            id="city"
                            className="form-select"
                            value={filters.city || ""}
                            onChange={(e) => setFilters({ ...filters, city: e.target.value })}
                        >
                            <option value="">Toutes</option>
                            {cities.map((c) => (
                                <option key={c.id} value={c.id}>
                                    {c.name}
                                </option>
                            ))}
                        </select>
                    </div>
                    <div className="col-6 col-md-4 order-md-2">
                        <label className="form-label" htmlFor="min_price">
                            Prix min (DH)
                        </label>
                        <input
                            id="min_price"
                            type="number"
                            min="0"
                            className="form-control"
                            value={filters.min_price || ""}
                            onChange={(e) => setFilters({ ...filters, min_price: e.target.value })}
                        />
                    </div>
                    <div className="col-6 col-md-4 order-md-3">
                        <label className="form-label" htmlFor="max_price">
                            Prix max (DH)
                        </label>
                        <input
                            id="max_price"
                            type="number"
                            min="0"
                            className="form-control"
                            value={filters.max_price || ""}
                            onChange={(e) => setFilters({ ...filters, max_price: e.target.value })}
                        />
                    </div>
                    <div className="col-md-4 order-md-1">
                        <label className="form-label" htmlFor="sort">
                            Trier par
                        </label>
                        <select
                            id="sort"
                            className="form-select"
                            value={sortValue}
                            onChange={(e) => {
                                const [sort, order] = e.target.value.split("|");
                                setFilters({ ...filters, sort, order });
                            }}
                        >
                            {SORTS.map(([value, label]) => (
                                <option key={value} value={value}>
                                    {label}
                                </option>
                            ))}
                        </select>
                    </div>
                    <div className="col-md-4 order-md-4">
                        <button type="submit" className="btn btn-primary w-100">
                            Filtrer
                        </button>
                    </div>
                </div>
                {hasFilters && (
                    <div className="mt-2">
                        <Link to={group ? `/announcements/${group}` : "/announcements"} className="small">
                            Réinitialiser les filtres
                        </Link>
                    </div>
                )}
            </form>

            {error && <div className="alert alert-danger">{error}</div>}
            {!result && !error && <Loading />}
            {result && result.data.length === 0 && (
                <Empty title="Aucune annonce trouvée" text="Essayez une autre recherche ou retirez quelques filtres." />
            )}
            {result && result.data.length > 0 && (
                <>
                    <div className="row g-3 g-lg-4">
                        {result.data.map((ann) => (
                            <div className="col-sm-6 col-md-4 col-xxl-3" key={ann.id}>
                                <AnnouncementCard ann={ann} />
                            </div>
                        ))}
                    </div>
                    <Pagination meta={result} onPage={goToPage} />
                </>
            )}
        </Layout>
    );
};

export default Listing;

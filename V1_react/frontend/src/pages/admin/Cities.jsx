import { useCallback, useEffect, useState } from "react";
import { Link } from "react-router-dom";
import api, { errorMessage } from "../../services/api";
import { useToast } from "../../context/ToastContext";
import Layout from "../../components/Layout";
import Empty from "../../components/Empty";
import Loading from "../../components/Loading";

const Cities = () => {
    const notify = useToast();
    const [cities, setCities] = useState(null);

    const load = useCallback(() => {
        api.get("/cities").then(({ data }) => setCities(data.cities));
    }, []);
    useEffect(load, [load]);

    const remove = async (city) => {
        if (!window.confirm("Supprimer cette ville ?")) return;
        try {
            const { data } = await api.delete(`/admin/cities/${city.id}`);
            notify(data.message);
            load();
        } catch (e) {
            notify(errorMessage(e), "error");
        }
    };

    return (
        <Layout title="Gestion des villes">
            <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h1 className="qa-page-title">Gestion des villes</h1>
                <Link to="/city/create" className="btn btn-primary">
                    + Ajouter une ville
                </Link>
            </div>
            {!cities && <Loading />}
            {cities && cities.length === 0 && <Empty title="Aucune ville" />}
            {cities && cities.length > 0 && (
                <div className="qa-card overflow-hidden">
                    <div className="table-responsive">
                        <table className="table qa-table">
                            <thead>
                                <tr>
                                    <th>Ville</th>
                                    <th>Code postal</th>
                                    <th>Annonces</th>
                                    <th className="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {cities.map((c) => (
                                    <tr key={c.id}>
                                        <td className="fw-semibold">{c.name}</td>
                                        <td>{c.zip_code}</td>
                                        <td>{c.announcements_count}</td>
                                        <td className="text-end text-nowrap">
                                            <Link to={`/city/${c.id}/edit`} className="btn btn-sm btn-outline-primary me-1">
                                                Modifier
                                            </Link>
                                            <button className="btn btn-sm btn-outline-danger" onClick={() => remove(c)}>
                                                Supprimer
                                            </button>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            )}
        </Layout>
    );
};

export default Cities;

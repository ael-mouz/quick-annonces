import { useCallback, useEffect, useState } from "react";
import { Link } from "react-router-dom";
import api, { errorMessage } from "../../services/api";
import { useToast } from "../../context/ToastContext";
import { capitalize } from "../../utils/format";
import Layout from "../../components/Layout";
import Empty from "../../components/Empty";
import Loading from "../../components/Loading";

const Categories = () => {
    const notify = useToast();
    const [categories, setCategories] = useState(null);

    const load = useCallback(() => {
        api.get("/categories").then(({ data }) => setCategories(data.categories));
    }, []);
    useEffect(load, [load]);

    const remove = async (category) => {
        if (!window.confirm("Supprimer cette catégorie ?")) return;
        try {
            const { data } = await api.delete(`/admin/categories/${category.id}`);
            notify(data.message);
            load();
        } catch (e) {
            notify(errorMessage(e), "error");
        }
    };

    return (
        <Layout title="Gestion des catégories">
            <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h1 className="qa-page-title">Gestion des catégories</h1>
                <Link to="/category/create" className="btn btn-primary">
                    + Ajouter une catégorie
                </Link>
            </div>
            {!categories && <Loading />}
            {categories && categories.length === 0 && <Empty title="Aucune catégorie" />}
            {categories && categories.length > 0 && (
                <div className="qa-card overflow-hidden">
                    <div className="table-responsive">
                        <table className="table qa-table">
                            <thead>
                                <tr>
                                    <th>Catégorie</th>
                                    <th>Sous-catégorie</th>
                                    <th>Description</th>
                                    <th>Annonces</th>
                                    <th className="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {categories.map((c) => (
                                    <tr key={c.id}>
                                        <td>
                                            <span className="qa-badge">{capitalize(c.cat)}</span>
                                        </td>
                                        <td className="fw-semibold">{c.sub_cat}</td>
                                        <td className="text-muted">{c.description}</td>
                                        <td>{c.announcements_count}</td>
                                        <td className="text-end text-nowrap">
                                            <Link to={`/category/${c.id}/edit`} className="btn btn-sm btn-outline-primary me-1">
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

export default Categories;

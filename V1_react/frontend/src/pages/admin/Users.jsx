import Layout from "../../components/Layout";
import Empty from "../../components/Empty";
import Loading from "../../components/Loading";
import Pagination from "../../components/Pagination";
import { useAuth } from "../../context/AuthContext";
import usePaginated from "../../utils/usePaginated";

const Users = () => {
    const { user: me } = useAuth();
    const { result, setPage, remove } = usePaginated("/admin/users");

    return (
        <Layout title="Gestion des membres">
            <h1 className="qa-page-title mb-3">Gestion des membres</h1>
            {!result && <Loading />}
            {result && result.data.length === 0 && <Empty title="Aucun membre" />}
            {result && result.data.length > 0 && (
                <>
                    <div className="qa-card overflow-hidden">
                        <div className="table-responsive">
                            <table className="table qa-table">
                                <thead>
                                    <tr>
                                        <th>Utilisateur</th>
                                        <th>Nom complet</th>
                                        <th>Email</th>
                                        <th>Téléphone</th>
                                        <th>Sexe</th>
                                        <th>Rôle</th>
                                        <th className="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {result.data.map((u) => (
                                        <tr key={u.id}>
                                            <td className="fw-semibold">{u.username}</td>
                                            <td>
                                                {u.first_name} {u.last_name}
                                            </td>
                                            <td>{u.email}</td>
                                            <td className="text-nowrap">(+212) {String(u.phone).replace(/^0/, "")}</td>
                                            <td>{u.gender}</td>
                                            <td>
                                                <span className={`qa-badge ${u.role === "admin" ? "qa-badge-warning" : ""}`}>
                                                    {u.role === "admin" ? "Admin" : "Membre"}
                                                </span>
                                            </td>
                                            <td className="text-end">
                                                {u.id !== me.id && (
                                                    <button
                                                        className="btn btn-sm btn-outline-danger"
                                                        onClick={() => remove(`/admin/users/${u.id}`, "Supprimer ce membre et ses annonces ?")}
                                                    >
                                                        Supprimer
                                                    </button>
                                                )}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <Pagination meta={result} onPage={setPage} />
                </>
            )}
        </Layout>
    );
};

export default Users;

import { Link } from "react-router-dom";
import { formatDate, formatPrice } from "../utils/format";
import StatusBadge from "./StatusBadge";

/** Shared table for "my ads", moderation and admin ad management. */
const AnnouncementTable = ({ items, actions = [], showOwner = false, onValidate, onDelete }) => (
    <div className="qa-card overflow-hidden">
        <div className="table-responsive">
            <table className="table qa-table">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Titre</th>
                        <th>Prix</th>
                        <th>Ville</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th className="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {items.map((ann) => (
                        <tr key={ann.id}>
                            <td>
                                <img className="qa-thumb" src={ann.thumb_url || ann.cover_url} alt="" />
                            </td>
                            <td>
                                <Link to={`/announcements/${ann.id}`} className="fw-semibold">
                                    {ann.title}
                                </Link>
                                <div className="small text-muted">
                                    {ann.category_relation?.sub_cat}
                                    {showOwner && ` · ${ann.username}`}
                                </div>
                            </td>
                            <td className="text-nowrap fw-semibold">{formatPrice(ann.price)}</td>
                            <td>{ann.city_relation?.name}</td>
                            <td>
                                <StatusBadge validated={ann.is_validated} />
                            </td>
                            <td className="text-nowrap">{formatDate(ann.created_at)}</td>
                            <td className="text-end text-nowrap">
                                {actions.includes("validate") && (
                                    <button className="qa-action qa-action-validate" onClick={() => onValidate(ann)}>
                                        Valider
                                    </button>
                                )}
                                {actions.includes("edit") && (
                                    <Link to={`/announcements/${ann.id}/edit`} className="qa-action qa-action-edit">
                                        Modifier
                                    </Link>
                                )}
                                {actions.includes("delete") && (
                                    <button className="qa-action qa-action-delete" onClick={() => onDelete(ann)}>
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
);

export default AnnouncementTable;

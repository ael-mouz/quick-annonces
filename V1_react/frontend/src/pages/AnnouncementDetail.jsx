import { useEffect, useState } from "react";
import { Link, useNavigate, useParams } from "react-router-dom";
import api, { errorMessage } from "../services/api";
import { useToast } from "../context/ToastContext";
import { formatDate, formatPrice } from "../utils/format";
import Layout from "../components/Layout";
import Loading from "../components/Loading";
import AnnouncementCard from "../components/AnnouncementCard";
import StatusBadge from "../components/StatusBadge";
import NotFound from "./NotFound";

const AnnouncementDetail = () => {
    // Reached through /announcements/:slug (see App.js).
    const { slug: id } = useParams();
    const navigate = useNavigate();
    const notify = useToast();
    const [data, setData] = useState(null);
    const [missing, setMissing] = useState(false);
    const [active, setActive] = useState(0);

    useEffect(() => {
        setData(null);
        setMissing(false);
        setActive(0);
        api.get(`/announcements/${id}`)
            .then(({ data }) => setData(data))
            .catch(() => setMissing(true));
    }, [id]);

    if (missing) return <NotFound />;
    if (!data) {
        return (
            <Layout>
                <Loading />
            </Layout>
        );
    }

    const { announcement: ann, related, can_manage: canManage } = data;
    const pictures = ann.picture_urls.length ? ann.picture_urls : [ann.cover_url];

    const remove = async () => {
        if (!window.confirm("Supprimer cette annonce ?")) return;
        try {
            const { data: res } = await api.delete(`/announcements/${ann.id}`);
            notify(res.message);
            navigate("/announcements/myannouncement");
        } catch (e) {
            notify(errorMessage(e), "error");
        }
    };

    return (
        <Layout title={ann.title}>
            <nav aria-label="breadcrumb" className="mb-3">
                <ol className="breadcrumb mb-0">
                    <li className="breadcrumb-item">
                        <Link to="/announcements">Annonces</Link>
                    </li>
                    <li className="breadcrumb-item">{ann.category_relation?.sub_cat}</li>
                    <li className="breadcrumb-item active" aria-current="page">
                        {ann.title}
                    </li>
                </ol>
            </nav>

            <div className="row g-4">
                <div className="col-lg-7">
                    <div className="qa-card p-3">
                        <img className="qa-gallery-main" src={pictures[active]} alt={ann.title} />
                        {pictures.length > 1 && (
                            <div className="qa-gallery-thumbs">
                                {pictures.map((url, i) => (
                                    <button
                                        type="button"
                                        key={url + i}
                                        className={i === active ? "active" : ""}
                                        onClick={() => setActive(i)}
                                        aria-label={`Photo ${i + 1}`}
                                    >
                                        <img src={url} alt="" />
                                    </button>
                                ))}
                            </div>
                        )}
                    </div>
                    <div className="qa-card p-4 mt-4">
                        <h2 className="h5 mb-3">Description</h2>
                        <p className="mb-0" style={{ whiteSpace: "pre-line" }}>
                            {ann.description}
                        </p>
                    </div>
                </div>

                <div className="col-lg-5">
                    <div className="qa-card p-4">
                        <div className="d-flex flex-wrap gap-2 mb-2">
                            <span className="qa-badge">{ann.category_relation?.sub_cat}</span>
                            <StatusBadge validated={ann.is_validated} />
                        </div>
                        <h1 className="h3 mb-2">{ann.title}</h1>
                        <div className="listing-price fs-3 mb-3">{formatPrice(ann.price)}</div>
                        <dl className="qa-contact mb-0">
                            <dt>Ville</dt>
                            <dd>{ann.city_relation?.name}</dd>
                            <dt>Publiée le</dt>
                            <dd>{formatDate(ann.created_at)}</dd>
                            <dt>Vendeur</dt>
                            <dd>{ann.username}</dd>
                        </dl>
                        <div className="d-grid gap-2 mt-3">
                            <a
                                href={`mailto:${ann.email}?subject=${encodeURIComponent("Annonce : " + ann.title)}`}
                                className="btn btn-primary"
                            >
                                Contacter par email
                            </a>
                            {ann.phone && (
                                <a href={`tel:${ann.phone}`} className="btn btn-outline-primary">
                                    Appeler {ann.phone}
                                </a>
                            )}
                        </div>
                        {canManage && (
                            <>
                                <hr />
                                <div className="d-flex gap-2">
                                    <Link to={`/announcements/${ann.id}/edit`} className="qa-action qa-action-edit qa-action-lg flex-grow-1">
                                        Modifier
                                    </Link>
                                    <button className="qa-action qa-action-delete qa-action-lg flex-grow-1" onClick={remove}>
                                        Supprimer
                                    </button>
                                </div>
                            </>
                        )}
                    </div>
                </div>
            </div>

            {related.length > 0 && (
                <>
                    <h2 className="h5 mt-5 mb-3">Annonces similaires</h2>
                    <div className="row g-3">
                        {related.map((r) => (
                            <div className="col-sm-6 col-xl-3" key={r.id}>
                                <AnnouncementCard ann={r} />
                            </div>
                        ))}
                    </div>
                </>
            )}
        </Layout>
    );
};

export default AnnouncementDetail;

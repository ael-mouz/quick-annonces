import { Link } from "react-router-dom";
import Layout from "../components/Layout";
import AnnouncementTable from "../components/AnnouncementTable";
import Empty from "../components/Empty";
import Loading from "../components/Loading";
import Pagination from "../components/Pagination";
import usePaginated from "../utils/usePaginated";

const MyAnnouncements = () => {
    const { result, setPage, remove } = usePaginated("/my-announcements");

    return (
        <Layout title="Mes annonces">
            <div className="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <h1 className="qa-page-title">Mes annonces</h1>
                <Link to="/announcements/create" className="btn btn-primary">
                    + Déposer une annonce
                </Link>
            </div>
            {!result && <Loading />}
            {result && result.data.length === 0 && (
                <Empty title="Vous n'avez pas encore d'annonce" text="Déposez votre première annonce gratuitement." />
            )}
            {result && result.data.length > 0 && (
                <>
                    <AnnouncementTable
                        items={result.data}
                        actions={["edit", "delete"]}
                        onDelete={(ann) => remove(`/announcements/${ann.id}`, "Supprimer cette annonce ?")}
                    />
                    <Pagination meta={result} onPage={setPage} />
                </>
            )}
        </Layout>
    );
};

export default MyAnnouncements;

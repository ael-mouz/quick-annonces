import Layout from "../../components/Layout";
import AnnouncementTable from "../../components/AnnouncementTable";
import Empty from "../../components/Empty";
import Loading from "../../components/Loading";
import Pagination from "../../components/Pagination";
import usePaginated from "../../utils/usePaginated";

const ManageAnnouncements = () => {
    const { result, setPage, remove } = usePaginated("/admin/announcements");

    return (
        <Layout title="Gestion des annonces">
            <h1 className="qa-page-title mb-3">Gestion des annonces</h1>
            {!result && <Loading />}
            {result && result.data.length === 0 && <Empty title="Aucune annonce" />}
            {result && result.data.length > 0 && (
                <>
                    <AnnouncementTable
                        items={result.data}
                        actions={["edit", "delete"]}
                        showOwner
                        onDelete={(ann) => remove(`/announcements/${ann.id}`, "Supprimer cette annonce ?")}
                    />
                    <Pagination meta={result} onPage={setPage} />
                </>
            )}
        </Layout>
    );
};

export default ManageAnnouncements;

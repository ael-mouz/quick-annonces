import Layout from "../../components/Layout";
import AnnouncementTable from "../../components/AnnouncementTable";
import Empty from "../../components/Empty";
import Loading from "../../components/Loading";
import Pagination from "../../components/Pagination";
import usePaginated from "../../utils/usePaginated";

const Validation = () => {
    const { result, setPage, remove, put } = usePaginated("/admin/announcements", { status: "pending" });

    return (
        <Layout title="Validation des annonces">
            <h1 className="qa-page-title mb-3">Annonces en attente de validation</h1>
            {!result && <Loading />}
            {result && result.data.length === 0 && (
                <Empty title="Aucune annonce en attente" text="Toutes les annonces ont été traitées." />
            )}
            {result && result.data.length > 0 && (
                <>
                    <AnnouncementTable
                        items={result.data}
                        actions={["validate", "delete"]}
                        showOwner
                        onValidate={(ann) => put(`/admin/announcements/${ann.id}/validate`)}
                        onDelete={(ann) => remove(`/announcements/${ann.id}`, "Supprimer cette annonce ?")}
                    />
                    <Pagination meta={result} onPage={setPage} />
                </>
            )}
        </Layout>
    );
};

export default Validation;

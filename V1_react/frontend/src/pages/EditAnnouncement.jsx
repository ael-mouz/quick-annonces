import { useEffect, useState } from "react";
import { useParams } from "react-router-dom";
import api from "../services/api";
import Layout from "../components/Layout";
import Loading from "../components/Loading";
import AnnouncementForm from "../components/AnnouncementForm";
import NotFound from "./NotFound";

const EditAnnouncement = () => {
    const { id } = useParams();
    const [ann, setAnn] = useState(null);
    const [status, setStatus] = useState(null);

    useEffect(() => {
        api.get(`/announcements/${id}`)
            .then(({ data }) => (data.can_manage ? setAnn(data.announcement) : setStatus(403)))
            .catch(() => setStatus(404));
    }, [id]);

    if (status) return <NotFound code={status} />;

    return (
        <Layout title="Modifier l'annonce">{ann ? <AnnouncementForm announcement={ann} /> : <Loading />}</Layout>
    );
};

export default EditAnnouncement;

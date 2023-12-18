import { Link } from "react-router-dom";
import Layout from "../components/Layout";
import placeholder from "../images/placeholder.svg";

const NotFound = ({ code = 404 }) => {
    const forbidden = code === 403;
    return (
        <Layout title={forbidden ? "Accès refusé" : "Page introuvable"}>
            <div className="qa-card qa-empty">
                <img src={placeholder} alt="" />
                <h1 className="qa-page-title">
                    {code} · {forbidden ? "Accès refusé" : "Page introuvable"}
                </h1>
                <p className="mt-2">
                    {forbidden
                        ? "Vous n'avez pas l'autorisation d'accéder à cette page."
                        : "Cette page ou cette annonce n'existe pas ou n'est plus disponible."}
                </p>
                <Link to="/announcements" className="btn btn-primary">
                    Retour aux annonces
                </Link>
            </div>
        </Layout>
    );
};

export default NotFound;

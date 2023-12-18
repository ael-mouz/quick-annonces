import { Navigate, useLocation } from "react-router-dom";
import { useAuth } from "../context/AuthContext";
import Layout from "./Layout";
import Loading from "./Loading";

/** Guards member pages (and admin pages with `admin`). */
const RequireAuth = ({ children, admin = false }) => {
    const { user, loading, isAdmin } = useAuth();
    const location = useLocation();

    if (loading) {
        return (
            <Layout>
                <Loading />
            </Layout>
        );
    }
    if (!user) {
        return <Navigate to="/#login" replace state={{ from: location.pathname }} />;
    }
    if (admin && !isAdmin) {
        return <Navigate to="/forbidden" replace />;
    }
    return children;
};

export default RequireAuth;

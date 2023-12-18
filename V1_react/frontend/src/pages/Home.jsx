import { Navigate } from "react-router-dom";
import { useAuth } from "../context/AuthContext";
import Layout from "../components/Layout";
import RegisterForm from "../components/RegisterForm";

const Home = () => {
    const { user, loading } = useAuth();
    if (!loading && user) return <Navigate to="/announcements" replace />;

    return (
        <Layout showSteps title="Bienvenue">
            <RegisterForm />
        </Layout>
    );
};

export default Home;

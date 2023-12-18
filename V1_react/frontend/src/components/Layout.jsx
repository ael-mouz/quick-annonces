import { useEffect } from "react";
import { Link, useLocation } from "react-router-dom";
import { useAuth } from "../context/AuthContext";
import Header from "./Header";
import Sidebar from "./Sidebar";
import AboutUs from "./AboutUs";

const Layout = ({ children, showSteps = false, title }) => {
    const { user } = useAuth();
    const location = useLocation();

    useEffect(() => {
        document.title = title ? `${title} · Quick Annonces` : "Quick Annonces";
    }, [title]);

    // Scroll to #login / #register anchors, otherwise to the top on page change.
    useEffect(() => {
        const id = location.hash.replace("#", "");
        const target = id && document.getElementById(id);
        if (target) {
            target.scrollIntoView({ behavior: "smooth" });
            target.querySelector("input")?.focus();
        } else {
            window.scrollTo(0, 0);
        }
    }, [location.pathname, location.hash]);

    return (
        <>
            <Header />
            <main className="qa-main container-xxl px-3 px-lg-4 py-4">
                {!user && showSteps && <AboutUs />}
                <div className="row g-4">
                    <aside className="col-lg-3 order-2 order-lg-1">
                        <Sidebar />
                    </aside>
                    <div className="col-lg-9 order-1 order-lg-2" id="content">
                        {children}
                    </div>
                </div>
            </main>
            <footer className="qa-footer py-3 mt-4">
                <div className="container-xxl px-3 px-lg-4 d-flex flex-wrap justify-content-between gap-2">
                    <span>© {new Date().getFullYear()} Quick Annonces · Achetez - Vendez en un Click</span>
                    <Link to="/announcements" className="text-white">
                        Toutes les annonces
                    </Link>
                </div>
            </footer>
        </>
    );
};

export default Layout;

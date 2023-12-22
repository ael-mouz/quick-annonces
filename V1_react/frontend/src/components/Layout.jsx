import { useEffect } from "react";
import { Link, useLocation } from "react-router-dom";
import { useAuth } from "../context/AuthContext";
import Header from "./Header";
import Sidebar from "./Sidebar";
import AboutUs from "./AboutUs";
import { GROUPS } from "../utils/format";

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
            <footer className="qa-footer mt-5">
                <div className="container-xxl px-3 px-lg-4">
                    <div className="qa-footer-grid">
                        <div>
                            <div className="qa-footer-brand">Quick Annonces</div>
                            <p className="qa-footer-text">
                                Achetez et vendez en un click partout au Maroc : immobilier, multimédia, véhicules,
                                emploi et bien plus.
                            </p>
                        </div>
                        <div>
                            <div className="qa-footer-title">Catégories</div>
                            <ul className="qa-footer-links">
                                {GROUPS.map((g) => (
                                    <li key={g.slug}>
                                        <Link to={`/announcements/${g.slug}`}>{g.label}</Link>
                                    </li>
                                ))}
                            </ul>
                        </div>
                        <div>
                            <div className="qa-footer-title">Mon compte</div>
                            <ul className="qa-footer-links">
                                {user ? (
                                    <>
                                        <li><Link to="/announcements/myannouncement">Mes annonces</Link></li>
                                        <li><Link to="/announcements/create">Déposer une annonce</Link></li>
                                    </>
                                ) : (
                                    <>
                                        <li><Link to="/#register">Créer un compte</Link></li>
                                        <li><Link to="/#login">Se connecter</Link></li>
                                    </>
                                )}
                                <li><Link to="/announcements">Toutes les annonces</Link></li>
                            </ul>
                        </div>
                    </div>
                    <div className="qa-footer-bottom">
                        © {new Date().getFullYear()} Quick Annonces · Achetez - Vendez en un Click
                    </div>
                </div>
            </footer>
        </>
    );
};

export default Layout;

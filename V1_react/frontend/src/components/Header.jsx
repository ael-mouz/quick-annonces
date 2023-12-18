import { useState, useEffect } from "react";
import { Link, NavLink, useNavigate, useSearchParams, useLocation } from "react-router-dom";
import { useAuth } from "../context/AuthContext";
import { GROUPS } from "../utils/format";
import logo from "../images/logo.png";
import userIcon from "../images/user.svg";
import lockIcon from "../images/lock.svg";
import cartIcon from "../images/cart.svg";

const Header = () => {
    const { user, isAdmin, logout } = useAuth();
    const navigate = useNavigate();
    const location = useLocation();
    const [params] = useSearchParams();
    const [search, setSearch] = useState(params.get("search") || "");

    useEffect(() => setSearch(params.get("search") || ""), [params]);

    const submitSearch = (e) => {
        e.preventDefault();
        navigate(search.trim() ? `/announcements?search=${encodeURIComponent(search.trim())}` : "/announcements");
    };

    const handleLogout = async () => {
        await logout();
        navigate("/");
    };

    return (
        <header>
            <div className="qa-topbar py-2">
                <div className="container-xxl px-3 px-lg-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        {user ? (
                            <strong>{isAdmin ? "Panneau d'administration" : "Espace membre"}</strong>
                        ) : (
                            <>
                                <strong>Nouveau !</strong> Créez un compte aujourd'hui pour déposer votre annonce
                                gratuitement !
                            </>
                        )}
                    </div>
                    <div className="d-flex align-items-center gap-4">
                        {user ? (
                            <>
                                <span className="d-inline-flex align-items-center gap-2">
                                    <img src={userIcon} alt="" />
                                    Bienvenue <strong>{user.username}</strong>
                                </span>
                                <button type="button" onClick={handleLogout}>
                                    <img src={lockIcon} alt="" /> Se déconnecter
                                </button>
                            </>
                        ) : (
                            <>
                                <Link to="/#register">
                                    <img src={userIcon} alt="" /> Créer un compte
                                </Link>
                                <Link to={`${location.pathname}#login`}>
                                    <img src={lockIcon} alt="" /> Se connecter
                                </Link>
                            </>
                        )}
                    </div>
                </div>
            </div>

            <div className="qa-header">
                <div className="container-xxl px-3 px-lg-4 py-3">
                    <div className="row align-items-center g-3">
                        <div className="col-6 col-md-3">
                            <Link to="/announcements">
                                <img className="logo" src={logo} alt="Quick Annonces" />
                            </Link>
                        </div>
                        <div className="col-6 col-md-3 order-md-3 text-end">
                            <Link to="/announcements/create" className="qa-cta">
                                <span className="qa-cta-icon">
                                    <img src={cartIcon} alt="" />
                                </span>
                                <span className="qa-cta-label">
                                    DÉPOSER VOTRE <strong>ANNONCE</strong>
                                </span>
                            </Link>
                        </div>
                        <div className="col-12 col-md-6 order-md-2">
                            <form onSubmit={submitSearch} className="qa-search" role="search">
                                <div className="input-group">
                                    <input
                                        type="search"
                                        className="form-control"
                                        placeholder="Que recherchez-vous ?"
                                        value={search}
                                        onChange={(e) => setSearch(e.target.value)}
                                        aria-label="Rechercher"
                                    />
                                    <button type="submit" className="btn btn-primary">
                                        Chercher
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div className="container-xxl px-3 px-lg-4 pt-3">
                <nav className="qa-nav" aria-label="Catégories">
                    <NavLink to="/announcements" end>
                        Accueil
                    </NavLink>
                    {GROUPS.map((g) => (
                        <NavLink key={g.slug} to={`/announcements/${g.slug}`}>
                            {g.label}
                        </NavLink>
                    ))}
                </nav>
            </div>
        </header>
    );
};

export default Header;

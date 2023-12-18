import { NavLink } from "react-router-dom";
import { useAuth } from "../context/AuthContext";
import { GROUPS } from "../utils/format";
import LoginForm from "./LoginForm";
import MenuTitle from "./MenuTitle";

const ADMIN_ITEMS = [
    ["/announcements", "Accueil"],
    ["/announcements/myannouncement", "Mes annonces"],
    ["/announcements/create", "Déposer une annonce"],
    ["/announcement/validate", "Validation des annonces"],
    ["/city", "Gestion des villes"],
    ["/category", "Gestion des catégories"],
    ["/users", "Gestion des membres"],
    ["/announcements/delete", "Gestion des annonces"],
];

const Menu = ({ items }) => (
    <ul className="qa-menu">
        {items.map(([to, label]) => (
            <li key={to}>
                <NavLink to={to} end>
                    {label}
                </NavLink>
            </li>
        ))}
    </ul>
);

const Sidebar = () => {
    const { user, isAdmin } = useAuth();

    if (isAdmin) {
        return (
            <div className="side-bar">
                <div className="qa-panel">
                    <MenuTitle title="Menu" />
                    <Menu items={ADMIN_ITEMS} />
                </div>
            </div>
        );
    }

    return (
        <div className="side-bar">
            {user ? (
                <div className="qa-panel">
                    <MenuTitle title="Mon espace" />
                    <Menu
                        items={[
                            ["/announcements/myannouncement", "Mes annonces"],
                            ["/announcements/create", "Déposer une annonce"],
                        ]}
                    />
                </div>
            ) : (
                <div className="qa-panel" id="login">
                    <LoginForm />
                </div>
            )}
            <div className="qa-panel d-none d-lg-block">
                <MenuTitle title="Catégories" />
                <Menu items={[["/announcements", "Toutes les annonces"], ...GROUPS.map((g) => [`/announcements/${g.slug}`, g.label])]} />
            </div>
        </div>
    );
};

export default Sidebar;

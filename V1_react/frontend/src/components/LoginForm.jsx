import { useState } from "react";
import { Link, useLocation, useNavigate } from "react-router-dom";
import { useAuth } from "../context/AuthContext";
import { useToast } from "../context/ToastContext";
import { errorMessage } from "../services/api";
import MenuTitle from "./MenuTitle";

const LoginForm = () => {
    const { login } = useAuth();
    const notify = useToast();
    const navigate = useNavigate();
    const location = useLocation();
    const [form, setForm] = useState({ username: "", password: "" });
    const [submitting, setSubmitting] = useState(false);

    const submit = async (e) => {
        e.preventDefault();
        setSubmitting(true);
        try {
            const data = await login(form.username, form.password);
            notify(data.message);
            navigate(location.state?.from || (location.pathname === "/" ? "/announcements" : location.pathname));
        } catch (error) {
            notify(error.response?.status === 422 ? "Remplissez les deux champs." : errorMessage(error), "error");
        } finally {
            setSubmitting(false);
        }
    };

    return (
        <form onSubmit={submit}>
            <MenuTitle title="Se connecter" />
            <div className="mb-2">
                <label htmlFor="login-username" className="visually-hidden">
                    Nom d'utilisateur ou email
                </label>
                <input
                    id="login-username"
                    type="text"
                    className="form-control"
                    placeholder="Nom d'utilisateur ou email"
                    autoComplete="username"
                    value={form.username}
                    onChange={(e) => setForm({ ...form, username: e.target.value })}
                    required
                />
            </div>
            <div className="mb-2">
                <label htmlFor="login-password" className="visually-hidden">
                    Mot de passe
                </label>
                <input
                    id="login-password"
                    type="password"
                    className="form-control"
                    placeholder="Mot de passe"
                    autoComplete="current-password"
                    value={form.password}
                    onChange={(e) => setForm({ ...form, password: e.target.value })}
                    required
                />
            </div>
            <div className="d-flex justify-content-end">
                <button type="submit" className="btn btn-primary" disabled={submitting}>
                    {submitting ? "Connexion…" : "Connexion"}
                </button>
            </div>
            <p className="small text-muted mt-3 mb-0">
                Pas encore de compte ? <Link to="/#register">Inscrivez-vous</Link>
            </p>
        </form>
    );
};

export default LoginForm;

import { useState } from "react";
import { useNavigate } from "react-router-dom";
import { useAuth } from "../context/AuthContext";
import { useToast } from "../context/ToastContext";
import { errorMessage, fieldErrors } from "../services/api";
import MenuTitle from "./MenuTitle";

const EMPTY = {
    username: "",
    first_name: "",
    last_name: "",
    email: "",
    password: "",
    password_confirmation: "",
    phone: "",
    gender: "",
};

const RegisterForm = () => {
    const { register } = useAuth();
    const notify = useToast();
    const navigate = useNavigate();
    const [form, setForm] = useState(EMPTY);
    const [errors, setErrors] = useState({});
    const [submitting, setSubmitting] = useState(false);

    const change = (e) => setForm({ ...form, [e.target.name]: e.target.value });

    const submit = async (e) => {
        e.preventDefault();
        setSubmitting(true);
        setErrors({});
        try {
            const data = await register(form);
            notify(data.message);
            navigate("/announcements");
        } catch (error) {
            setErrors(fieldErrors(error));
            notify(errorMessage(error), "error");
        } finally {
            setSubmitting(false);
        }
    };

    const field = (name, label, props = {}, col = "col-12") => (
        <div className={col}>
            <label className="form-label" htmlFor={name}>
                {label}
            </label>
            <input
                id={name}
                name={name}
                className={`form-control ${errors[name] ? "is-invalid" : ""}`}
                value={form[name]}
                onChange={change}
                required
                {...props}
            />
            {errors[name] && <div className="invalid-feedback">{errors[name]}</div>}
        </div>
    );

    return (
        <div className="qa-card p-4" id="register">
            <form onSubmit={submit} noValidate>
                <MenuTitle title="Créer un compte" />
                <div className="row g-3">
                    {field("username", "Nom d'utilisateur", { autoComplete: "off" })}
                    {field("first_name", "Prénom", {}, "col-md-6")}
                    {field("last_name", "Nom", {}, "col-md-6")}
                    {field("email", "Email", { type: "email" })}
                    {field("password", "Mot de passe", { type: "password", autoComplete: "new-password" }, "col-md-6")}
                    {field("password_confirmation", "Confirmer le mot de passe", { type: "password", autoComplete: "new-password" }, "col-md-6")}
                    {field("phone", "Téléphone", { type: "tel", placeholder: "06XXXXXXXX" }, "col-md-6")}
                    <div className="col-md-6">
                        <label className="form-label" htmlFor="gender">
                            Sexe
                        </label>
                        <select
                            id="gender"
                            name="gender"
                            className={`form-select ${errors.gender ? "is-invalid" : ""}`}
                            value={form.gender}
                            onChange={change}
                            required
                        >
                            <option value="" disabled>
                                Choisir…
                            </option>
                            <option value="Homme">Homme</option>
                            <option value="Femme">Femme</option>
                        </select>
                        {errors.gender && <div className="invalid-feedback">{errors.gender}</div>}
                    </div>
                    <div className="col-12">
                        <button type="submit" className="btn btn-primary w-100" disabled={submitting}>
                            {submitting ? "Inscription…" : "S'inscrire"}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    );
};

export default RegisterForm;

import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";
import api, { errorMessage, fieldErrors } from "../services/api";
import { useAuth } from "../context/AuthContext";
import { useToast } from "../context/ToastContext";
import { capitalize, groupCategories } from "../utils/format";
import MenuTitle from "./MenuTitle";
import placeholder from "../images/placeholder.svg";

const PICTURES = ["picture_1", "picture_2", "picture_3", "picture_4", "picture_5"];
const FIELDS = ["title", "category", "city", "description", "price", "email", "phone"];

/** Create / edit form shared by both pages. `announcement` is set when editing. */
const AnnouncementForm = ({ announcement = null }) => {
    const { user, isAdmin } = useAuth();
    const notify = useToast();
    const navigate = useNavigate();
    const editing = Boolean(announcement);

    const [categories, setCategories] = useState([]);
    const [cities, setCities] = useState([]);
    const [form, setForm] = useState(() =>
        Object.fromEntries(
            FIELDS.map((f) => [f, announcement?.[f] ?? (f === "email" ? user.email : f === "phone" ? user.phone : "")])
        )
    );
    const [files, setFiles] = useState({});
    const [previews, setPreviews] = useState({});
    const [remove, setRemove] = useState([]);
    const [errors, setErrors] = useState({});
    const [submitting, setSubmitting] = useState(false);

    useEffect(() => {
        api.get("/categories").then(({ data }) => setCategories(data.categories));
        api.get("/cities").then(({ data }) => setCities(data.cities));
    }, []);

    const change = (e) => setForm({ ...form, [e.target.name]: e.target.value });

    const pickFile = (field, file) => {
        if (!file) return;
        setFiles({ ...files, [field]: file });
        setPreviews({ ...previews, [field]: URL.createObjectURL(file) });
    };

    const submit = async (e) => {
        e.preventDefault();
        setSubmitting(true);
        setErrors({});
        const body = new FormData();
        Object.entries(form).forEach(([k, v]) => body.append(k, v ?? ""));
        Object.entries(files).forEach(([k, file]) => body.append(k, file));
        remove.forEach((field) => body.append("remove_pictures[]", field));
        try {
            const url = editing ? `/announcements/${announcement.id}` : "/announcements";
            const { data } = await api.post(url, body);
            notify(data.message);
            navigate("/announcements/myannouncement");
        } catch (error) {
            setErrors(fieldErrors(error));
            notify(errorMessage(error), "error");
        } finally {
            setSubmitting(false);
        }
    };

    const invalid = (name) => (errors[name] ? "is-invalid" : "");
    const feedback = (name) => errors[name] && <div className="invalid-feedback">{errors[name]}</div>;

    return (
        <div className="qa-card p-4 qa-form" style={{ maxWidth: 820 }}>
            <form onSubmit={submit} noValidate>
                <MenuTitle title={editing ? "Modifier votre annonce" : "Déposer votre annonce"} />
                {editing && !isAdmin && (
                    <p className="small text-muted">
                        Après modification, l'annonce sera de nouveau vérifiée par un administrateur.
                    </p>
                )}
                <div className="row g-3">
                    <div className="col-12">
                        <label className="form-label" htmlFor="title">
                            Titre
                        </label>
                        <input id="title" name="title" className={`form-control ${invalid("title")}`} value={form.title} onChange={change} maxLength={255} required />
                        {feedback("title")}
                    </div>
                    <div className="col-md-6">
                        <label className="form-label" htmlFor="category">
                            Catégorie
                        </label>
                        <select id="category" name="category" className={`form-select ${invalid("category")}`} value={form.category} onChange={change} required>
                            <option value="" disabled>
                                Choisir…
                            </option>
                            {groupCategories(categories).map(([cat, subs]) => (
                                <optgroup key={cat} label={capitalize(cat)}>
                                    {subs.map((s) => (
                                        <option key={s.id} value={s.id}>
                                            {s.sub_cat}
                                        </option>
                                    ))}
                                </optgroup>
                            ))}
                        </select>
                        {feedback("category")}
                    </div>
                    <div className="col-md-6">
                        <label className="form-label" htmlFor="city">
                            Ville
                        </label>
                        <select id="city" name="city" className={`form-select ${invalid("city")}`} value={form.city} onChange={change} required>
                            <option value="" disabled>
                                Choisir…
                            </option>
                            {cities.map((c) => (
                                <option key={c.id} value={c.id}>
                                    {c.name}
                                </option>
                            ))}
                        </select>
                        {feedback("city")}
                    </div>
                    <div className="col-12">
                        <label className="form-label" htmlFor="description">
                            Description
                        </label>
                        <textarea id="description" name="description" rows={5} className={`form-control ${invalid("description")}`} value={form.description} onChange={change} required />
                        {feedback("description")}
                    </div>
                    <div className="col-md-4">
                        <label className="form-label" htmlFor="price">
                            Prix (DH)
                        </label>
                        <input id="price" name="price" type="number" min="0" step="0.01" className={`form-control ${invalid("price")}`} value={form.price} onChange={change} required />
                        {feedback("price")}
                    </div>
                    <div className="col-md-4">
                        <label className="form-label" htmlFor="email">
                            Email de contact
                        </label>
                        <input id="email" name="email" type="email" className={`form-control ${invalid("email")}`} value={form.email} onChange={change} required />
                        {feedback("email")}
                    </div>
                    <div className="col-md-4">
                        <label className="form-label" htmlFor="phone">
                            Téléphone
                        </label>
                        <input id="phone" name="phone" type="tel" className={`form-control ${invalid("phone")}`} value={form.phone || ""} onChange={change} />
                        {feedback("phone")}
                    </div>
                    <div className="col-12">
                        <label className="form-label">
                            Photos <span className="text-muted fw-normal">(1 à 5, la première est la photo principale)</span>
                        </label>
                        <div className="qa-file-grid">
                            {PICTURES.map((field, i) => {
                                const current = announcement?.[field] ? announcement.picture_urls_by_field?.[field] : null;
                                const src = previews[field] || current;
                                return (
                                    <div className={`qa-file ${errors[field] ? "is-invalid" : ""}`} key={field}>
                                        <label htmlFor={field} className="qa-file-drop">
                                            <img src={src || placeholder} alt="" className={src ? "has-image" : ""} />
                                            <span>{i === 0 ? `Photo principale${editing ? "" : " *"}` : `Photo ${i + 1}`}</span>
                                        </label>
                                        <input
                                            id={field}
                                            type="file"
                                            accept="image/*"
                                            className="visually-hidden"
                                            onChange={(e) => pickFile(field, e.target.files[0])}
                                        />
                                        {errors[field] && <div className="text-danger small mt-1">{errors[field]}</div>}
                                        {current && i > 0 && (
                                            <div className="form-check mt-1">
                                                <input
                                                    className="form-check-input"
                                                    type="checkbox"
                                                    id={`remove_${field}`}
                                                    checked={remove.includes(field)}
                                                    onChange={(e) =>
                                                        setRemove(e.target.checked ? [...remove, field] : remove.filter((f) => f !== field))
                                                    }
                                                />
                                                <label className="form-check-label small" htmlFor={`remove_${field}`}>
                                                    Retirer
                                                </label>
                                            </div>
                                        )}
                                    </div>
                                );
                            })}
                        </div>
                        <div className="form-text">JPG, PNG, GIF ou WEBP, 4 Mo maximum par photo.</div>
                    </div>
                </div>
                <div className="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" className="btn btn-light" onClick={() => navigate(-1)}>
                        Annuler
                    </button>
                    <button type="submit" className="btn btn-primary" disabled={submitting}>
                        {submitting ? "Envoi…" : editing ? "Enregistrer" : "Publier l'annonce"}
                    </button>
                </div>
            </form>
        </div>
    );
};

export default AnnouncementForm;

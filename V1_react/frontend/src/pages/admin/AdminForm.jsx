import { useEffect, useState } from "react";
import { useNavigate, useParams } from "react-router-dom";
import api, { errorMessage, fieldErrors } from "../../services/api";
import { useToast } from "../../context/ToastContext";
import { GROUPS } from "../../utils/format";
import Layout from "../../components/Layout";
import Loading from "../../components/Loading";
import MenuTitle from "../../components/MenuTitle";

const CONFIG = {
    city: {
        endpoint: "/admin/cities",
        key: "city",
        back: "/city",
        titles: ["Ajouter une ville", "Modifier la ville"],
        empty: { name: "", zip_code: "" },
    },
    category: {
        endpoint: "/admin/categories",
        key: "category",
        back: "/category",
        titles: ["Ajouter une catégorie", "Modifier la catégorie"],
        empty: { cat: GROUPS[0].value, sub_cat: "", description: "" },
    },
};

/** Create / edit form for cities and categories. */
const AdminForm = ({ type }) => {
    const config = CONFIG[type];
    const { id } = useParams();
    const navigate = useNavigate();
    const notify = useToast();
    const [form, setForm] = useState(id ? null : config.empty);
    const [errors, setErrors] = useState({});
    const title = config.titles[id ? 1 : 0];

    useEffect(() => {
        if (!id) return;
        api.get(`${config.endpoint}/${id}`)
            .then(({ data }) => {
                const item = data[config.key];
                setForm(Object.fromEntries(Object.keys(config.empty).map((k) => [k, k === "cat" ? item[k].toLowerCase() : item[k]])));
            })
            .catch((e) => {
                notify(errorMessage(e), "error");
                navigate(config.back);
            });
    }, [id, config, navigate, notify]);

    const change = (e) => setForm({ ...form, [e.target.name]: e.target.value });

    const submit = async (e) => {
        e.preventDefault();
        setErrors({});
        try {
            const { data } = id ? await api.put(`${config.endpoint}/${id}`, form) : await api.post(config.endpoint, form);
            notify(data.message);
            navigate(config.back);
        } catch (error) {
            setErrors(fieldErrors(error));
            notify(errorMessage(error), "error");
        }
    };

    const input = (name, label, props = {}) => (
        <div className="mb-3">
            <label className="form-label" htmlFor={name}>
                {label}
            </label>
            <input id={name} name={name} className={`form-control ${errors[name] ? "is-invalid" : ""}`} value={form[name]} onChange={change} required {...props} />
            {errors[name] && <div className="invalid-feedback">{errors[name]}</div>}
        </div>
    );

    return (
        <Layout title={title}>
            {!form ? (
                <Loading />
            ) : (
                <div className="qa-card p-4 qa-form">
                    <form onSubmit={submit} noValidate>
                        <MenuTitle title={title} />
                        {type === "city" ? (
                            <>
                                {input("name", "Nom de la ville")}
                                {input("zip_code", "Code postal", { type: "number", min: 0 })}
                            </>
                        ) : (
                            <>
                                <div className="mb-3">
                                    <label className="form-label" htmlFor="cat">
                                        Catégorie principale
                                    </label>
                                    <select id="cat" name="cat" className={`form-select ${errors.cat ? "is-invalid" : ""}`} value={form.cat} onChange={change}>
                                        {GROUPS.map((g) => (
                                            <option key={g.slug} value={g.value}>
                                                {g.label}
                                            </option>
                                        ))}
                                    </select>
                                    {errors.cat && <div className="invalid-feedback">{errors.cat}</div>}
                                </div>
                                {input("sub_cat", "Sous-catégorie")}
                                <div className="mb-3">
                                    <label className="form-label" htmlFor="description">
                                        Description
                                    </label>
                                    <textarea id="description" name="description" rows={3} className={`form-control ${errors.description ? "is-invalid" : ""}`} value={form.description} onChange={change} required />
                                    {errors.description && <div className="invalid-feedback">{errors.description}</div>}
                                </div>
                            </>
                        )}
                        <div className="d-flex justify-content-end gap-2">
                            <button type="button" className="btn btn-light" onClick={() => navigate(config.back)}>
                                Annuler
                            </button>
                            <button type="submit" className="btn btn-primary">
                                {id ? "Enregistrer" : "Ajouter"}
                            </button>
                        </div>
                    </form>
                </div>
            )}
        </Layout>
    );
};

export default AdminForm;

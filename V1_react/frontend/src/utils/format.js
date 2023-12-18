export const formatPrice = (value) => {
    const amount = Number(value) || 0;
    const decimals = Number.isInteger(amount) ? 0 : 2;
    return (
        amount
            .toLocaleString("fr-FR", { minimumFractionDigits: decimals, maximumFractionDigits: decimals })
            .replace(/\u202f|\u00a0/g, " ") + " DH"
    );
};

export const formatDate = (value) => (value ? new Date(value).toLocaleDateString("fr-FR") : "");

export const GROUPS = [
    { slug: "immobilier", label: "Immobilier", value: "immobilier" },
    { slug: "multimedia", label: "Multimédia", value: "multimedia" },
    { slug: "maison", label: "Maison", value: "maison" },
    { slug: "vehicules", label: "Véhicules", value: "vehicules" },
    { slug: "emploi", label: "Emploi & Services", value: "emploi & services" },
    { slug: "objects", label: "Objets personnels", value: "objects personnels" },
];

export const capitalize = (text = "") => text.charAt(0).toUpperCase() + text.slice(1);

/** Groups sub categories by their main category: [[cat, [sub...]], ...] */
export const groupCategories = (categories) => {
    const map = new Map();
    categories.forEach((c) => {
        const key = c.cat.toLowerCase();
        if (!map.has(key)) map.set(key, []);
        map.get(key).push(c);
    });
    return [...map.entries()];
};

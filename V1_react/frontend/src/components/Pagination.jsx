const Pagination = ({ meta, onPage }) => {
    if (!meta || meta.last_page <= 1) return null;
    const { current_page: current, last_page: last, from, to, total } = meta;
    const pages = [];
    for (let p = Math.max(1, current - 2); p <= Math.min(last, current + 2); p++) pages.push(p);

    return (
        <nav className="d-flex flex-wrap justify-content-center align-items-center gap-3 mt-4" aria-label="Pagination">
            <p className="small text-muted">
                Affichage de <strong>{from}</strong> à <strong>{to}</strong> sur <strong>{total}</strong> résultats
            </p>
            <ul className="pagination">
                <li className={`page-item ${current === 1 ? "disabled" : ""}`}>
                    <button className="page-link" onClick={() => onPage(current - 1)} aria-label="Précédent">
                        ‹
                    </button>
                </li>
                {pages.map((p) => (
                    <li key={p} className={`page-item ${p === current ? "active" : ""}`}>
                        <button className="page-link" onClick={() => onPage(p)}>
                            {p}
                        </button>
                    </li>
                ))}
                <li className={`page-item ${current === last ? "disabled" : ""}`}>
                    <button className="page-link" onClick={() => onPage(current + 1)} aria-label="Suivant">
                        ›
                    </button>
                </li>
            </ul>
        </nav>
    );
};

export default Pagination;

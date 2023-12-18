const StatusBadge = ({ validated }) =>
    validated ? (
        <span className="qa-badge qa-badge-success">Publiée</span>
    ) : (
        <span className="qa-badge qa-badge-warning">En attente</span>
    );

export default StatusBadge;

import placeholder from "../images/placeholder.svg";

const Empty = ({ title = "Aucune annonce", text }) => (
    <div className="qa-card qa-empty">
        <img src={placeholder} alt="" />
        <h2 className="h5 mb-1">{title}</h2>
        {text && <p className="mb-0">{text}</p>}
    </div>
);

export default Empty;

import { Link } from "react-router-dom";
import { formatDate, formatPrice } from "../utils/format";

const AnnouncementCard = ({ ann }) => (
    <Link to={`/announcements/${ann.id}`} className="listing-card">
        <img className="listing-card-img" src={ann.cover_url} alt={ann.title} loading="lazy" />
        <div className="listing-card-body">
            <span className="qa-badge align-self-start">{ann.category_relation?.sub_cat}</span>
            <h3 className="listing-card-title">{ann.title}</h3>
            <span className="listing-price">{formatPrice(ann.price)}</span>
            <div className="listing-meta">
                <span>{ann.city_relation?.name}</span>
                <span>{formatDate(ann.created_at)}</span>
            </div>
        </div>
    </Link>
);

export default AnnouncementCard;

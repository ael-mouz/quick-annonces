import { Link } from "react-router-dom";
import { formatDate, formatPrice } from "../utils/format";

const AnnouncementCard = ({ ann }) => (
    <Link to={`/announcements/${ann.id}`} className="listing-card">
        <div className="listing-card-media">
            <img className="listing-card-img" src={ann.thumb_url || ann.cover_url} alt={ann.title} loading="lazy" />
            <span className="qa-badge">{ann.category_relation?.sub_cat}</span>
        </div>
        <div className="listing-card-body">
            <h3 className="listing-card-title">{ann.title}</h3>
            <span className="listing-price">{formatPrice(ann.price)}</span>
            <div className="listing-meta">
                <span className="meta-city">{ann.city_relation?.name}</span>
                <span className="meta-date">{formatDate(ann.created_at)}</span>
            </div>
        </div>
    </Link>
);

export default AnnouncementCard;

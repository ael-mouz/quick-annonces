import lockIcon from "../images/lock.svg";

const MenuTitle = ({ title }) => (
    <div className="bar-banner">
        <span className="bar-banner-tab">
            <span className="bar-banner-title">
                <img src={lockIcon} alt="" />
                <span>{title}</span>
            </span>
        </span>
    </div>
);

export default MenuTitle;

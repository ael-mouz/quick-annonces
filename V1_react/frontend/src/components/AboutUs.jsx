import bar1 from "../images/bar1.png";
import bar2 from "../images/bar2.png";
import bar3 from "../images/bar3.png";

const STEPS = [
    [bar1, "Trouver la bonne affaire", "Pour voir les offres près de chez vous, sélectionnez votre ville ou la catégorie qui vous intéresse."],
    [bar2, "Contactez le vendeur", "Quand vous avez trouvé l'objet que vous recherchez, contactez le vendeur par email ou par téléphone."],
    [bar3, "Faites la bonne affaire", "Rencontrez le vendeur et faites la bonne affaire."],
];

const AboutUs = () => (
    <section className="qa-steps p-4 mb-4 d-none d-md-block">
        <div className="row g-4">
            {STEPS.map(([img, title, text], i) => (
                <div className="col-md-4 d-flex align-items-center gap-3" key={title}>
                    <img className="circular--landscape" src={img} alt="" />
                    <div>
                        <div className="d-flex align-items-center gap-2">
                            <span className="number-circle">{i + 1}</span>
                            <h2 className="about-us-title">{title}</h2>
                        </div>
                        <p className="about-us-text">{text}</p>
                    </div>
                </div>
            ))}
        </div>
    </section>
);

export default AboutUs;

<section class="qa-steps p-4 mb-4 d-none d-md-block">
    <div class="row g-4">
        @foreach ([
            ['bar1.png', 'Trouver la bonne affaire', 'Pour voir les offres près de chez vous, sélectionnez votre ville ou la catégorie qui vous intéresse.'],
            ['bar2.png', 'Contactez le vendeur', "Quand vous avez trouvé l'objet que vous recherchez, contactez le vendeur par email ou par téléphone."],
            ['bar3.png', 'Faites la bonne affaire', 'Rencontrez le vendeur et faites la bonne affaire.'],
        ] as $i => [$img, $title, $text])
            <div class="col-md-4 d-flex align-items-center gap-3">
                <img class="circular--landscape" src="{{ asset('img/' . $img) }}" alt="">
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="number-circle">{{ $i + 1 }}</span>
                        <h2 class="about-us-title">{{ $title }}</h2>
                    </div>
                    <p class="about-us-text">{{ $text }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

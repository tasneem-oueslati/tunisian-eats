<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tunisian Eats | L'art de la cuisine Tunisienne</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

    <div class="relative h-screen flex items-center justify-center bg-gray-900 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-40">
            <img src="https://images.unsplash.com/photo-1541518763669-27fef04b14ea?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
                 class="w-full h-full object-cover" alt="Tunisian Cuisine">
        </div>

        <div class="relative z-10 text-center px-4">
            <h1 class="text-6xl md:text-8xl font-black mb-4 tracking-tighter">
                TUNISIAN <span class="text-orange-500">EATS</span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 font-light max-w-2xl mx-auto text-gray-200">
                Découvrez les saveurs authentiques de la Tunisie. Du Couscous royal au Lablabi piquant, commandez le meilleur de notre terroir.
            </p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="{{ url('/catalogue') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-10 py-4 rounded-full font-bold text-lg transition transform hover:scale-105 shadow-xl">
                    Explorer le Menu 🍽️
                </a>
                <a href="#about" class="bg-white/10 backdrop-blur-md border border-white/20 hover:bg-white/20 text-white px-10 py-4 rounded-full font-bold text-lg transition">
                    Notre Histoire
                </a>
            </div>
        </div>
    </div>

    <div id="about" class="py-20 max-w-6xl mx-auto px-4 grid md:grid-cols-3 gap-12 text-center">
        <div>
            <div class="text-4xl mb-4">🌶️</div>
            <h3 class="text-xl font-bold mb-2">100% Authentique</h3>
            <p class="text-gray-600">Des recettes transmises de génération en génération, préparées avec passion.</p>
        </div>
        <div>
            <div class="text-4xl mb-4">🚀</div>
            <h3 class="text-xl font-bold mb-2">Livraison Rapide</h3>
            <p class="text-gray-600">Votre plat préféré, chaud et prêt à être dégusté, livré directement chez vous.</p>
        </div>
        <div>
            <div class="text-4xl mb-4">⭐</div>
            <h3 class="text-xl font-bold mb-2">Qualité Premium</h3>
            <p class="text-gray-600">Nous utilisons uniquement des produits frais et locaux pour une saveur inégalée.</p>
        </div>
    </div>

</body>
</html>
const BOUTIQUE = {
    "palette": "argile",
    "livraison": 9.99,
    "gratuiteDes": 75.0,
    "rayons": [
        {
            "id": "cuisine",
            "nom": "Cuisine"
        },
        {
            "id": "maison",
            "nom": "Maison"
        },
        {
            "id": "rangement",
            "nom": "Rangement"
        },
        {
            "id": "bain",
            "nom": "Salle de bain"
        },
        {
            "id": "menage",
            "nom": "Ménage"
        }
    ],
    "produits": [
        {
            "id": "casserole",
            "nom": "bwi",
            "info": "4 litres, avec couvercle",
            "prix": 34.99,
            "rayon": "cuisine",
            "image": "images/produits/casserole-1074103a.jpg",
            "photo": true,
            "details": [
                "Va sur la cuisinière et au four",
                "Convient à l’induction",
                "Lavage à la main conseillé"
            ],
            "visible": true,
            "vedette": true
        },
        {
            "id": "lampe",
            "nom": "Lampe de table",
            "info": "Base en céramique, 42 cm",
            "prix": 27.99,
            "rayon": "maison",
            "image": "images/lampe.svg",
            "photo": false,
            "details": [
                "Abat-jour en tissu",
                "Ampoule E26 non incluse",
                "Interrupteur sur le fil"
            ],
            "visible": true,
            "vedette": true
        },
        {
            "id": "bocaux",
            "nom": "Duo de bocaux",
            "info": "Verre, 1 L et 2 L",
            "prix": 13.99,
            "rayon": "rangement",
            "image": "images/bocaux.svg",
            "photo": false,
            "details": [
                "Couvercles en bambou",
                "Joints hermétiques",
                "Verre au lave-vaisselle"
            ],
            "visible": true,
            "vedette": false
        },
        {
            "id": "serviettes",
            "nom": "Trio de serviettes",
            "info": "Coton, 70 × 130 cm",
            "prix": 15.99,
            "rayon": "bain",
            "image": "images/serviettes.svg",
            "photo": false,
            "details": [
                "100 % coton",
                "Trois couleurs assorties",
                "Lavables à la machine"
            ],
            "visible": true,
            "vedette": true
        },
        {
            "id": "bouilloire",
            "nom": "Bouilloire",
            "info": "2 litres, pour cuisinière",
            "prix": 29.99,
            "rayon": "cuisine",
            "image": "images/bouilloire.svg",
            "photo": false,
            "details": [
                "Acier émaillé",
                "Poignée isolée",
                "Tous types de cuisinières"
            ],
            "visible": true,
            "vedette": false
        },
        {
            "id": "plante",
            "nom": "Cache-pot rayé",
            "info": "Céramique, 14 cm",
            "prix": 4.99,
            "rayon": "maison",
            "image": "images/plante.svg",
            "photo": false,
            "details": [
                "Pour pot de 12 cm",
                "Intérieur vernissé",
                "Plante non incluse"
            ],
            "visible": true,
            "vedette": false
        },
        {
            "id": "balai",
            "nom": "Balai et porte-poussière",
            "info": "Ensemble de 2",
            "prix": 8.99,
            "rayon": "menage",
            "image": "images/balai.svg",
            "photo": false,
            "details": [
                "Manche en bois",
                "Bord en caoutchouc",
                "Trous de suspension"
            ],
            "visible": true,
            "vedette": false
        },
        {
            "id": "bols",
            "nom": "Bols à mélanger",
            "info": "Ensemble de 3, empilables",
            "prix": 9.99,
            "rayon": "cuisine",
            "image": "images/bols.svg",
            "photo": false,
            "details": [
                "1 L, 2 L et 3,5 L",
                "S’emboîtent pour le rangement",
                "Vont au lave-vaisselle"
            ],
            "visible": true,
            "vedette": false
        },
        {
            "id": "panier",
            "nom": "Panier tressé",
            "info": "36 × 26 × 20 cm",
            "prix": 11.99,
            "rayon": "rangement",
            "image": "images/panier.svg",
            "photo": false,
            "details": [
                "Fibres naturelles",
                "Bord renforcé",
                "Pour tablettes et garde-robes"
            ],
            "visible": true,
            "vedette": true
        },
        {
            "id": "coussin",
            "nom": "Coussin rayé",
            "info": "45 × 45 cm",
            "prix": 14.99,
            "rayon": "maison",
            "image": "images/coussin.svg",
            "photo": false,
            "details": [
                "Housse amovible",
                "Lavable à l’eau froide",
                "Rembourrage inclus"
            ],
            "visible": true,
            "vedette": false
        },
        {
            "id": "savon",
            "nom": "Distributeur à savon",
            "info": "Céramique, 350 ml",
            "prix": 4.49,
            "rayon": "bain",
            "image": "images/savon.svg",
            "photo": false,
            "details": [
                "Pompe résistante à la rouille",
                "Se remplit facilement",
                "Base antidérapante"
            ],
            "visible": true,
            "vedette": false
        },
        {
            "id": "poele",
            "nom": "Poêle antiadhésive",
            "info": "28 cm de diamètre",
            "prix": 24.99,
            "rayon": "cuisine",
            "image": "images/poele.svg",
            "photo": false,
            "details": [
                "Manche en bois",
                "Convient à l’induction",
                "Lavage à la main"
            ],
            "visible": true,
            "vedette": false
        },
        {
            "id": "horloge",
            "nom": "Horloge murale",
            "info": "30 cm, silencieuse",
            "prix": 17.99,
            "rayon": "maison",
            "image": "images/horloge.svg",
            "photo": false,
            "details": [
                "Mécanisme sans tic-tac",
                "Une pile AA non incluse",
                "Crochet au dos"
            ],
            "visible": true,
            "vedette": false
        },
        {
            "id": "seau",
            "nom": "Seau avec anse",
            "info": "10 litres",
            "prix": 6.99,
            "rayon": "menage",
            "image": "images/seau.svg",
            "photo": false,
            "details": [
                "Plastique robuste",
                "Poignée confortable",
                "Bec verseur"
            ],
            "visible": true,
            "vedette": false
        },
        {
            "id": "planche",
            "nom": "Planche et couteau",
            "info": "Bois, 38 × 25 cm",
            "prix": 12.99,
            "rayon": "cuisine",
            "image": "images/planche.svg",
            "photo": false,
            "details": [
                "Couteau de chef inclus",
                "Trou de suspension",
                "Lavage à la main"
            ],
            "visible": true,
            "vedette": false
        },
        {
            "id": "chandelle",
            "nom": "Chandelle parfumée",
            "info": "Environ 30 heures",
            "prix": 3.99,
            "rayon": "maison",
            "image": "images/chandelle.svg",
            "photo": false,
            "details": [
                "Cire de soya",
                "Mèche de coton",
                "Contenant réutilisable"
            ],
            "visible": true,
            "vedette": false
        }
    ]
};

CREATE DATABASE IF NOT EXISTS mglsi_news;
USE mglsi_news;

DROP TABLE IF EXISTS Article, Categorie;

CREATE TABLE Article(
    id int primary key auto_increment,
    titre varchar(255),
    contenu text,
    dateCreation datetime DEFAULT NOW(),
    dateModification datetime DEFAULT NOW(),
    categorie int
);

CREATE TABLE Categorie(
    id int primary key auto_increment,
    libelle varchar(20)
);

INSERT INTO Categorie(libelle) VALUES ('Sport'), ('Santé'), ('Education'), ('Politique'), ('Economie'), ('Culture');

INSERT INTO Article (titre, contenu, categorie) VALUES 
(
    'Le Sénégal remporte la CAN 2022 face à l\'Égypte',
    'Le 6 février 2022, le Sénégal a marqué l\'histoire du football africain en remportant sa première Coupe d\'Afrique des Nations (CAN) face à l\'Égypte. Sous la direction du coach Aliou Cissé, les Lions de la Teranga ont triomphé aux tirs au but (4-2) après un match nul 0-0 au Stade d\'Olembé au Cameroun. Sadio Mané, le capitaine de l\'équipe, a inscrit le tir au but décisif, offrant ainsi au Sénégal son premier titre continental. Cette victoire historique a déclenché des célébrations dans tout le pays, de Dakar à Ziguinchor. Le président Macky Sall a déclaré un jour férié pour célébrer cette performance exceptionnelle qui a uni la nation sénégalaise dans une immense joie collective.',
    1
),
(
    'Le Sénégal qualifié pour la Coupe du Monde 2026',
    'L\'équipe nationale du Sénégal s\'est brillamment qualifiée pour la Coupe du Monde 2026 qui se déroulera aux États-Unis, au Canada et au Mexique. Les Lions de la Teranga ont terminé en tête de leur groupe de qualification avec 15 points sur 18 possibles, grâce à des victoires convaincantes contre le Togo, le Soudan du Sud et la Mauritanie. Aliou Cissé, le sélectionneur, a su construire une équipe solide mêlant expérience et jeunesse. Des joueurs comme Kalidou Koulibaly, Édouard Mendy et Sadio Mané devraient être les piliers de cette équipe qui vise à dépasser les quarts de finale, performance historique réalisée en 2002 lors de la Coupe du Monde au Japon et en Corée du Sud.',
    1
),
(
    'Le Sénégal lance un programme de santé numérique innovant',
    'Le ministère de la Santé du Sénégal a récemment lancé un programme de santé numérique ambitieux visant à moderniser le système de santé du pays. Ce programme, financé par la Banque Mondiale à hauteur de 50 millions de dollars, permettra la mise en place d\'un dossier médical électronique pour tous les citoyens sénégalais. Plus de 1000 centres de santé seront connectés à cette plateforme numérique d\'ici fin 2025. L\'initiative vise à améliorer la qualité des soins, à réduire les délais de traitement et à faciliter la recherche médicale. Le professeur Abdoulaye Bousso, directeur général de la santé, souligne que ce programme marque une étape cruciale dans la modernisation du système de santé sénégalais.',
    2
),
(
    'Le Sénégal élimine le paludisme dans la région de Fatick',
    'Le Sénégal a franchi une étape majeure dans la lutte contre le paludisme avec l\'élimination complète de la maladie dans la région de Fatick. Cette réussite est le fruit d\'une campagne intensive de distribution de moustiquaires imprégnées, de pulvérisations intradomiciliaires et d\'un accès amélioré aux traitements antipaludiques. Le taux d\'incidence du paludisme dans la région est passé de 45% en 2018 à 0,5% en 2026. Le docteur Marie Khemesse Ngom Ndiaye, coordonnatrice du Programme National de Lutte contre le Paludisme, se réjouit de cette avancée qui fait du Sénégal un modèle pour l\'Afrique de l\'Ouest dans la lutte contre cette maladie endémique.',
    2
),
(
    'L\'Université Cheikh Anta Diop de Dakar intègre le top 100 mondial',
    'L\'Université Cheikh Anta Diop de Dakar (UCAD) a réalisé une performance exceptionnelle en intégrant pour la première fois le top 100 mondial des universités dans le classement de Times Higher Education. Cette reconnaissance internationale récompense les efforts considérables déployés par l\'université ces dernières années en matière de recherche scientifique et d\'innovation pédagogique. L\'UCAD se distingue particulièrement dans les domaines de la biologie moléculaire, des mathématiques appliquées et des sciences environnementales. Le recteur, le professeur Ahmadou Aly Mbaye, attribue ce succès à la politique d\'investissement dans les infrastructures de recherche et à la collaboration avec des universités internationales de renom.',
    3
),
(
    'L\'éducation nationale sénégalaise se digitalise',
    'Le ministère de l\'Éducation nationale du Sénégal a lancé un vaste programme de digitalisation des écoles primaires et secondaires. Plus de 5000 tablettes numériques ont été distribuées dans 200 écoles pilotes à travers le pays, et 1500 enseignants ont été formés aux nouvelles technologies éducatives. Ce programme, soutenu par l\'UNESCO et l\'Agence Française de Développement, vise à réduire la fracture numérique et à préparer les élèves sénégalais aux défis du XXIe siècle. Le professeur Moustapha Guirassy, ministre de l\'Éducation, a souligné que cette initiative s\'inscrit dans la stratégie nationale de développement du capital humain à l\'horizon 2030.',
    3
),
(
    'Macky Sall annonce la construction de 10 nouvelles autoroutes',
    'Le Président Macky Sall a annoncé un programme d\'infrastructure colossal visant la construction de 10 nouvelles autoroutes sur 5 ans, reliant les principales régions économiques du Sénégal. Ce projet, évalué à 2,5 milliards d\'euros, bénéficie du financement de partenaires chinois et européens. Les nouvelles voies express désenclaveront des régions comme Kédougou, Matam et Kolda, facilitant ainsi le commerce et le transport des marchandises. Le directeur général de l\'Agence des Travaux et de Gestion des Routes (ATGER), Mamadou Sy, précise que ces infrastructures créeront plus de 100 000 emplois directs et indirects, stimulant considérablement l\'économie nationale.',
    4
),
(
    'Le Sénégal renforce sa présence diplomatique en Afrique',
    'Le Sénégal a récemment ouvert 8 nouvelles ambassades et consulats à travers l\'Afrique, portant son réseau diplomatique sur le continent à 35 représentations. Cette expansion diplomatique vise à renforcer les relations économiques et politiques avec les pays africains, conformément à la vision panafricaniste du Président Macky Sall. Le ministre des Affaires Étrangères, Aïssata Tall Sall, a souligné que ces nouvelles représentations faciliteront le commerce intra-africain et la coopération dans les domaines de l\'éducation, de la santé et de la sécurité. Dakar se positionne ainsi comme un hub diplomatique majeur en Afrique de l\'Ouest.',
    4
),
(
    'Découverte d\'un gisement de gaz off-shore record au Sénégal',
    'Le Sénégal a annoncé la découverte d\'un gisement de gaz naturel off-shore de 450 milliards de mètres cubes, le plus important jamais trouvé dans le pays. Ce gisement, situé à 120 km des côtes de Saint-Louis, a été identifié par le consortium British Petroleum (BP) et Kosmos Energy. Cette découverte fait du Sénégal un acteur majeur dans le secteur énergétique en Afrique de l\'Ouest. Le ministre du Pétrole et des Énergies, Sophie Gladima, a déclaré que cette ressource naturelle contribuera significativement à l\'économie sénégalaise, avec des revenus estimés à plusieurs milliards de dollars sur les 20 prochaines années. Le gouvernement prévoit d\'utiliser ces fonds pour financer les programmes de développement social et les infrastructures.',
    5
),
(
    'Le Sénégal devient le premier exportateur de produits agricoles transformés en Afrique',
    'Le Sénégal a enregistré en 2025 une performance économique record en devenant le premier exportateur de produits agricoles transformés en Afrique. Les exportations d\'arachide transformée, de fruits et légumes conditionnés, ainsi que de produits halieutiques ont dépassé les 3 milliards d\'euros. Cette réussite est le fruit des politiques d\'industrialisation du secteur agricole menées par le gouvernement à travers le Programme d\'Accélération de l\'Industrialisation Agricole (PAIA). Le ministre de l\'Agriculture, Aly Ngouille Ndiaye, attribue cette performance à la formation des agriculteurs, à la modernisation des équipements et à l\'établissement de partenariats avec des entreprises internationales.',
    5
),
(
    'Le Festival mondial des arts nègres de retour à Dakar',
    'Le prestigieux Festival mondial des arts nègres (FESMAN) fera son grand retour à Dakar en 2026, plus de 15 ans après la dernière édition. Cet événement culturel d\'envergure internationale réunira des artistes, des intellectuels et des créateurs du monde entier pour célébrer la richesse et la diversité des cultures africaines et de la diaspora. Le ministre de la Culture, de la Communication et du Tourisme, Aliou Sow, a annoncé un programme riche de concerts, d\'expositions, de pièces de théâtre et de conférences. Le thème de cette édition est "La Renaissance culturelle africaine : entre héritage et innovation", reflétant la dynamique culturelle actuelle du continent.',
    6
),
(
    'Dakar accueille la Biennale de l\'art africain contemporain',
    'Dakar s\'apprête à accueillir la 15ème édition de la Biennale de l\'art africain contemporain, également connue sous le nom de Dak\'Art. Cet événement majeur du calendrier culturel mondial réunira plus de 300 artistes venus de 50 pays, mettant en lumière la scène artistique africaine et ses multiples expressions. Le commissaire général de l\'événement, le professeur Iba Ndiaye Diadji, a souligné que cette édition sera placée sous le signe de la diversité et de l\'innovation artistique, avec des installations numériques, des performances et des œuvres interactives. La Biennale de Dakar, créée en 1989, est devenue une référence incontournable pour les amateurs d\'art contemporain du monde entier.',
    6
);

ALTER TABLE Article ADD CONSTRAINT fk_categorie_article FOREIGN KEY(categorie) REFERENCES Categorie(id);

GRANT ALL PRIVILEGES ON mglsi_news.* TO mglsi_user IDENTIFIED BY 'passer';

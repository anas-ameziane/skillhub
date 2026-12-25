SET NAMES utf8mb4;

INSERT INTO formations (
    intitule,
    description,
    categorie,
    nom_formateur,
    niveau,
    duree_heures,
    prix,
    date_debut,
    nombre_places,
    image,
    statut
)
 VALUES
('HTML et CSS', 'Apprendre les bases du web', 'Développement Web', 'Ahmed Benali', 'Débutant', 30, 500.00, '2027-01-15', 20, 'https://picsum.photos/seed/html/600/400', 'Disponible'),

('JavaScript', 'Maitriser JavaScript', 'Développement Web', 'Youssef Alaoui', 'Intermédiaire', 40, 800.00, '2027-01-20', 15, 'https://picsum.photos/seed/js/600/400', 'Disponible'),

('React JS', 'Developper avec React', 'Développement Web', 'Sara Amrani', 'Avancé', 50, 1200.00, '2027-02-01', 12, 'https://picsum.photos/seed/react/600/400', 'Disponible'),

('UI UX Design', 'Principes du design UI UX', 'Design', 'Salma Idrissi', 'Débutant', 25, 600.00, '2027-02-05', 18, 'https://picsum.photos/seed/uiux/600/400', 'Disponible'),

('Photoshop', 'Maitriser Photoshop', 'Design', 'Omar Fassi', 'Intermédiaire', 35, 750.00, '2027-02-10', 15, 'https://picsum.photos/seed/photoshop/600/400', 'Complet'),

('Marketing Digital', 'Strategie marketing digitale', 'Marketing Digital', 'Nadia Karim', 'Débutant', 30, 650.00, '2027-02-15', 20, 'https://picsum.photos/seed/marketing/600/400', 'Disponible'),

('SEO Avance', 'Optimisation du referencement', 'Marketing Digital', 'Mehdi Tazi', 'Avancé', 20, 900.00, '2027-03-01', 10, 'https://picsum.photos/seed/seo/600/400', 'Disponible'),

('Data Analysis avec Python', 'Analyser les donnees avec Python', 'Data', 'Khalid Mansouri', 'Intermédiaire', 45, 1100.00, '2027-03-05', 15, 'https://picsum.photos/seed/data/600/400', 'Disponible'),

('Power BI', 'Creer des tableaux de bord', 'Data', 'Imane Berrada', 'Débutant', 30, 850.00, '2027-03-10', 20, 'https://picsum.photos/seed/powerbi/600/400', 'Annulé'),

('Gestion de Projet', 'Techniques de management', 'Management', 'Hicham Naciri', 'Avancé', 40, 1000.00, '2027-03-15', 12, 'https://picsum.photos/seed/management/600/400', 'Disponible');

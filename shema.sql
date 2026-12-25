

CREATE TABLE IF NOT EXISTS formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intitule VARCHAR(150) NOT NULL,
    description TEXT,
    categorie VARCHAR(100) NOT NULL,
    nom_formateur VARCHAR(100) NOT NULL,
    niveau ENUM(
        'Débutant',
        'Intermédiaire',
        'Avancé'
    ) NOT NULL,
    duree_heures INT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    date_debut DATE NOT NULL,
    nombre_places INT NOT NULL,
    image VARCHAR(500),
    statut ENUM(
        'Disponible',
        'Complet',
        'Annulé'
    ) DEFAULT 'Disponible',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CHECK (duree_heures > 0),
    CHECK (prix >= 0),
    CHECK (nombre_places >= 0)
);

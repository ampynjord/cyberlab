-- ============================================================
-- Base de données CorpNet — données d'initialisation
-- ============================================================

USE labdb;

-- Table des utilisateurs (mots de passe en clair = mauvaise pratique volontaire)
CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL,
    password VARCHAR(255) NOT NULL,
    role     VARCHAR(20)  NOT NULL DEFAULT 'employee',
    email    VARCHAR(100)
);

-- Comptes par défaut (dont un compte admin)
INSERT INTO users (username, password, role, email) VALUES
    ('admin',   'admin123',     'admin',    'admin@corpnet.local'),
    ('jdupont', 'dupont2024',   'employee', 'j.dupont@corpnet.local'),
    ('mmartin', 'Password1!',   'employee', 'm.martin@corpnet.local'),
    ('test',    'test',         'guest',    'test@corpnet.local');

-- Table des documents (simulation de données sensibles)
CREATE TABLE IF NOT EXISTS documents (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(200),
    content     TEXT,
    owner       VARCHAR(50),
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO documents (title, content, owner) VALUES
    ('Rapport Q1 2024',     'Chiffre d''affaires : 2.4M€. Objectifs atteints.', 'jdupont'),
    ('Accès serveurs SSH',  'srv-prod-01: root / Str0ngP@ss2024\nsrv-backup: backup / backup123', 'admin'),
    ('Plan de migration',   'Migration cloud prévue T3 2024. Budget: 150k€.',   'mmartin'),
    ('Credentials VPN',     'VPN corp: user=vpnuser, pass=VpnC0rp!2024',        'admin');

-- Table de logs (pour la version Blue Team)
CREATE TABLE IF NOT EXISTS access_logs (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50),
    action     VARCHAR(100),
    ip_address VARCHAR(45),
    user_agent TEXT,
    timestamp  DATETIME DEFAULT CURRENT_TIMESTAMP
);

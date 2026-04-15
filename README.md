# Système de gestion des notes

Application web développée avec Laravel permettant la gestion des étudiants, des utilisateurs et des notes via importation de fichiers CSV.

---

## Description

Ce projet a été réalisé dans le cadre d’un examen.  
Il permet à une administration scolaire de :

- gérer les utilisateurs (admin, assistant, étudiant)
- importer des notes via des fichiers CSV
- permettre aux étudiants de consulter leurs notes en toute sécurité

---

## Types d'utilisateurs

### Administrateur
- Gestion complète des utilisateurs (Admin, Assistant, Étudiant)
- Recherche avancée des étudiants
- Gestion des notes
- Importation des notes via CSV
- Accès aux logs
- Suppression globale (avec confirmation)
- Modification du profil

### Assistant
- Gestion des étudiants et des notes
- Importation CSV
-  Pas d’accès aux logs
-  Pas de gestion des admins

### Étudiant
- Consultation des notes
- Modification du mot de passe
- Accès à son profil

---

##  Compte par défaut

- **Email :** test@test.com  
- **Mot de passe :** 123456789@

---

##  Importation des notes (CSV)

Le système accepte uniquement les fichiers CSV avec les colonnes suivantes :


###  Fonctionnement :
- Si l’étudiant n’existe pas → création automatique du compte
- Sinon → ajout des notes à son profil

### Génération automatique des comptes :
- Email : `code_etudiant@supmti.com`
- Mot de passe : `code_etudiant`

---

## Technologies utilisées

- Laravel
- PHP
- MySQL / SQLite
- Blade (templates)
- Bootstrap / CSS

---

##  Installation du projet

### 1. Cloner le projet
```bash
git clone https://github.com/fangamoum/Uninote.git
cd TON-REPO

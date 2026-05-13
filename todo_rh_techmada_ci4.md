# To-Do List — Système RH TechMada (CI4)

---

## 🕒 Phase 1 : Setup & BDD (20 min)

- [ ] **Initialisation CI4** — Installation et configuration de la base de données
- [ ] **Migrations** — Créer les tables dans cet ordre précis :
  - [ ] `departements`
  - [ ] `types_conge`
  - [ ] `employes` (incluant `departement_id`)
  - [ ] `soldes`
  - [ ] `conges`
- [ ] **Models** — Générer les modèles CI4 avec les règles de validation pour chaque table
- [ ] **Seeder** — Créer le script pour insérer 1 admin, 2 employés, les types de congé et initialiser les soldes
- [ ] **Squelette des routes** — Définir les groupes `/employe`, `/rh` et `/admin`

---

## 🕒 Phase 2 : Authentification (40 min)

- [ ] **Filtre de sécurité** — Implémenter `AuthFilter` pour protéger les routes
- [ ] **Login/Session** — Créer le contrôleur d'authentification (utilisation de `password_hash()`)
- [ ] **Gestion des rôles** — Vérification stricte du rôle dans chaque contrôleur (pas uniquement via le filtre)
- [ ] **Layout partagé** — Mettre en place `layout/app.php` avec une sidebar dynamique selon le rôle

---

## 🕒 Phase 3 : Espace Employé (60 min)

- [ ] **Formulaire de demande** — Page pour soumettre un congé (type, dates, motif)
- [ ] **Logique de calcul** — Intégrer le calcul de la durée (différence de dates)
- [ ] **Liste personnelle** — Affichage des demandes de l'utilisateur connecté et leurs statuts
- [ ] **Consultation solde** — Bloc visuel affichant le solde restant par type
- [ ] **Actions** — Annuler une demande `en_attente`
- [ ] **Profil** — Formulaire de modification (nom, mot de passe)

---

## 🕒 Phase 4 : Espace RH (50 min)

- [ ] **Vue d'ensemble** — Liste de toutes les demandes `en_attente` de l'équipe
- [ ] **Filtres** — Pouvoir filtrer par département ou par statut
- [ ] **Approbation / Refus** :
  - [ ] Action d'approbation avec mise à jour automatique du solde (`jours_pris + nb_jours`)
  - [ ] Action de refus avec commentaire optionnel
- [ ] **Vérification** — Bloquer l'approbation si le solde est insuffisant (Message Flash)

---

## 🕒 Phase 5 : Back-office Admin (30 min)

- [ ] **CRUD Employés** — Créer, éditer et désactiver les comptes
- [ ] **Configuration** — CRUD pour les départements et les types de congé
- [ ] **Dashboard** — Tableau de bord affichant les absences du mois en cours
- [ ] **Historique** — Vue globale de toutes les demandes du système

---

## 🕒 Phase 6 : Finitions & Livrables (20 min)

- [ ] **Flashdata** — Vérifier que tous les messages de succès/erreur s'affichent correctement
- [ ] **Sécurité** — Vérifier l'activation du CSRF sur tous les formulaires POST
- [ ] **README** — Rédiger les instructions et fournir les accès de test (admin/employé)
- [ ] **Nettoyage** — Supprimer les logs de debug et vérifier les commentaires

---

## 🛠 Rappels Techniques

| Point | Détail |
|---|---|
| Calcul des jours | Utiliser `date_diff()` ou Carbon. Si trop complexe, rester sur les jours calendaires. |
| Pattern PRG | Toujours faire un `redirect()` après une écriture en base pour éviter la double soumission. |
| Zéro JS | Toute la logique métier doit rester côté serveur. |
| Ordre des migrations | Respecter l'ordre strict à cause des clés étrangères. |
| Rôles | Ne pas se limiter au filtre — vérifier le rôle dans chaque contrôleur. |

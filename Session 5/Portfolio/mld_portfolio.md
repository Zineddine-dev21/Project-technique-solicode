# MLD – Portfolio

## 1. FORMATION

- **id_formation** (PK)
- date
- titre
- etablissement

## 2. COMPETENCE

- **id_competence** (PK)
- categorie
- description

## 3. EXPERIENCE

- **id_experience** (PK)
- date
- poste
- entreprise

## 4. TACHE

- **id_tache** (PK)
- description
- id_experience (FK)

## 5. PROJET

- **id_projet** (PK)
- titre
- type
- annee
- lien

## 6. LANGUE

- **id_langue** (PK)
- nom

## 7. PROFIL_LANGUE

- **id_profil_langue** (PK)
- id_langue (FK)
- niveau

---

## Relations entre les tables

- Une expérience peut contenir plusieurs tâches.
- Une tâche appartient à une seule expérience.
- Un profil peut posséder plusieurs langues.
- Une langue peut être associée à plusieurs profils.

## Associations

- EXPERIENCE (1,N) — TACHE
- PROFIL (1,N) — PROFIL_LANGUE
- LANGUE (1,N) — PROFIL_LANGUE
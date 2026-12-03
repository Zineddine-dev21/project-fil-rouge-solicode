# MLD – Projet TRIQ

## 1. ANNONCEUR
- **id_annonceur** (PK)

## 2. PROPRIETAIRE
- **id_proprietaire** (PK)

## 3. VEHICULE
- **id_vehicule** (PK)
- id_proprietaire (FK)

## 4. CAMPAGNE
- **id_campagne** (PK)
- id_annonceur (FK)

## 5. CANDIDATURE
- **id_candidature** (PK)
- id_campagne (FK)
- id_vehicule (FK)

## 6. ADMINISTRATEUR
- **id_admin** (PK)

## Relations (Cardinalités)

- ANNONCEUR (1,N) — crée — (1,1) CAMPAGNE
- PROPRIETAIRE (1,N) — possède — (1,1) VEHICULE
- CAMPAGNE (1,N) — reçoit — (1,1) CANDIDATURE
- VEHICULE (1,N) — propose — (1,1) CANDIDATURE
- ADMINISTRATEUR (0,N) — supervise — (0,N) CAMPAGNE
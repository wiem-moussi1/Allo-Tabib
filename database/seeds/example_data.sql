-- Données d'exemple pour Allo-Tabib
USE allo_tabib;

-- Insérer des utilisateurs
INSERT INTO users (id, firstName, lastName, email, password, role) VALUES
(1, 'Ahmed', 'Ben Ali', 'patient@test.com', '$2y$10$YIjlrDxPTQYWuYXCYvWO9O6rV0TK6tYzN9qZ0L0K0K0K0K0K0K0K0', 'Patient'),
(2, 'Fatima', 'Medjahed', 'doctor1@test.com', '$2y$10$YIjlrDxPTQYWuYXCYvWO9O6rV0TK6tYzN9qZ0L0K0K0K0K0K0K0K0', 'Doctor'),
(3, 'Mohammed', 'Slimani', 'doctor2@test.com', '$2y$10$YIjlrDxPTQYWuYXCYvWO9O6rV0TK6tYzN9qZ0L0K0K0K0K0K0K0K0', 'Doctor'),
(4, 'Leila', 'Kaddour', 'doctor3@test.com', '$2y$10$YIjlrDxPTQYWuYXCYvWO9O6rV0TK6tYzN9qZ0L0K0K0K0K0K0K0K0', 'Doctor'),
(5, 'Omar', 'Mansouri', 'admin@test.com', '$2y$10$YIjlrDxPTQYWuYXCYvWO9O6rV0TK6tYzN9qZ0L0K0K0K0K0K0K0K0', 'Admin');

-- Insérer des patients
INSERT INTO patients (user_id, phone, dateOfBirth) VALUES
(1, '21601234567', '1990-05-15');

-- Insérer des médecins
INSERT INTO doctors (user_id, speciality, phone, address) VALUES
(2, 'Cardiologue', '21620123456', '123 Avenue Habib Bourguiba, Tunis 1000'),
(3, 'Dermatologue', '21621234567', '456 Rue de la Paix, Sfax 3000'),
(4, 'Neurologue', '21622345678', '789 Boulevard 14 Janvier, Sousse 4000');

-- Insérer des disponibilités
INSERT INTO availabilities (doctor_id, date, startTime, endTime, isBooked) VALUES
(1, '2026-05-10', '09:00:00', '10:00:00', 0),
(1, '2026-05-10', '10:30:00', '11:30:00', 0),
(1, '2026-05-11', '14:00:00', '15:00:00', 0),
(2, '2026-05-10', '08:00:00', '09:00:00', 0),
(2, '2026-05-10', '11:00:00', '12:00:00', 1),
(3, '2026-05-11', '15:00:00', '16:00:00', 0);

-- Insérer des avis
INSERT INTO reviews (doctor_id, rating, comment, date) VALUES
(1, 5, 'Excellent médecin, très professionnel et à l\'écoute.', '2026-05-01'),
(1, 4, 'Bonne consultation, mais délai d\'attente un peu long.', '2026-04-28'),
(2, 5, 'Très compétente, j\'ai trouvé la solution à mon problème de peau.', '2026-04-20'),
(3, 4, 'Bien reçu, diagnostic clair et traitement efficace.', '2026-04-15');

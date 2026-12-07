USE blood_donation_db;

INSERT IGNORE INTO donors (donor_id, full_name, father_name, gender, age, blood_group, phone, email, city, address, last_donation_date, available) VALUES
(1, 'Ali Raza', 'Muhammad Akram', 'Male', 24, 'O+', '0300-1234567', 'ali.raza@example.com', 'Lahore', 'Model Town, Lahore', '2026-08-15', 1),
(2, 'Ayesha Khan', 'Tariq Mahmood', 'Female', 22, 'A+', '0321-7654321', 'ayesha.khan@example.com', 'Karachi', 'Gulshan-e-Iqbal, Karachi', '2026-07-10', 1),
(3, 'Hamza Siddiqui', 'Khalid Siddiqui', 'Male', 28, 'B+', '0333-9876543', 'hamza.s@example.com', 'Islamabad', 'Sector F-10, Islamabad', '2026-09-01', 1),
(4, 'Fatima Noor', 'Noor Ahmed', 'Female', 25, 'O-', '0345-1122334', 'fatima.noor@example.com', 'Lahore', 'Johar Town, Lahore', NULL, 1),
(5, 'Usman Farooq', 'Farooq Iqbal', 'Male', 31, 'AB+', '0312-4455667', 'usman.f@example.com', 'Rawalpindi', 'Saddar, Rawalpindi', '2026-06-20', 1),
(6, 'Zainab Malik', 'Aslam Malik', 'Female', 27, 'B-', '0301-5566778', 'zainab.m@example.com', 'Faisalabad', 'Peoples Colony, Faisalabad', '2026-05-12', 1);

INSERT IGNORE INTO blood_requests (request_id, hospital_name, contact_phone, city, blood_group, units, urgency, notes, status) VALUES
(1, 'Services Hospital Lahore', '042-99203402', 'Lahore', 'O-', 2, 'Critical', 'Emergency trauma ward requirement', 'Pending'),
(2, 'Jinnah Postgraduate Medical Centre', '021-99201300', 'Karachi', 'A+', 3, 'Urgent', 'Scheduled surgery patient', 'Approved'),
(3, 'PIMS Hospital Islamabad', '051-9261170', 'Islamabad', 'B+', 1, 'Normal', 'Thalassemia transfusion unit', 'Pending');

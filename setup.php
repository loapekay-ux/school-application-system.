<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'school_system');

try {
    // Create a new PDO instance
    $pdo = new PDO("mysql:host=" . DB_HOST, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "`");

    // Select the database
    $pdo->exec("USE `" . DB_NAME . "`");

    // Create tables
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
      id INT AUTO_INCREMENT PRIMARY KEY,
      username VARCHAR(50) NOT NULL UNIQUE,
      password VARCHAR(255) NOT NULL,
      user_type ENUM('learner', 'admin') NOT NULL,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS learners (
      id INT AUTO_INCREMENT PRIMARY KEY,
      user_id INT NOT NULL,
      first_name VARCHAR(50) NOT NULL,
      last_name VARCHAR(50) NOT NULL,
      id_number VARCHAR(13) NOT NULL UNIQUE,
      date_of_birth DATE NOT NULL,
      contact_number VARCHAR(15),
      email VARCHAR(100),
      address TEXT,
      FOREIGN KEY (user_id) REFERENCES users(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS districts (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(100) NOT NULL,
      province VARCHAR(50) NOT NULL
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS regions (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(100) NOT NULL,
      district_id INT NOT NULL,
      FOREIGN KEY (district_id) REFERENCES districts(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS schools (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(100) NOT NULL,
      type ENUM('primary', 'secondary', 'high') NOT NULL,
      region_id INT NOT NULL,
      address TEXT,
      contact_number VARCHAR(15),
      email VARCHAR(100),
      FOREIGN KEY (region_id) REFERENCES regions(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS grade_capacities (
      id INT AUTO_INCREMENT PRIMARY KEY,
      school_id INT NOT NULL,
      grade INT NOT NULL,
      max_capacity INT NOT NULL,
      FOREIGN KEY (school_id) REFERENCES schools(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS applications (
      id INT AUTO_INCREMENT PRIMARY KEY,
      learner_id INT NOT NULL,
      school_id INT NOT NULL,
      grade INT NOT NULL,
      application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      status ENUM('pending', 'approved', 'rejected', 'secured') DEFAULT 'pending',
      priority ENUM('high', 'medium', 'low') NOT NULL,
      reference_number VARCHAR(20) NOT NULL UNIQUE,
      FOREIGN KEY (learner_id) REFERENCES learners(id),
      FOREIGN KEY (school_id) REFERENCES schools(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS academic_results (
      id INT AUTO_INCREMENT PRIMARY KEY,
      application_id INT NOT NULL,
      subject VARCHAR(100) NOT NULL,
      level INT NOT NULL,
      FOREIGN KEY (application_id) REFERENCES applications(id)
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
      id INT AUTO_INCREMENT PRIMARY KEY,
      user_id INT NOT NULL,
      school_id INT NOT NULL,
      pin_code VARCHAR(5) NOT NULL UNIQUE,
      FOREIGN KEY (user_id) REFERENCES users(id),
      FOREIGN KEY (school_id) REFERENCES schools(id)
    )");

    // Insert sample data for South African districts
    $districts = [
        ['City of Johannesburg', 'Gauteng'],
        ['City of Tshwane', 'Gauteng'],
        ['Ekurhuleni', 'Gauteng'],
        ['West Rand', 'Gauteng'],
        ['Sedibeng', 'Gauteng'],
        ['City of Cape Town', 'Western Cape'],
        ['Garden Route', 'Western Cape'],
        ['Overberg', 'Western Cape'],
        ['West Coast', 'Western Cape'],
        ['Cape Winelands', 'Western Cape'],
        ['Central Karoo', 'Western Cape'],
        ['Eden', 'Western Cape'],
        ['eThekwini', 'KwaZulu-Natal'],
        ['uMgungundlovu', 'KwaZulu-Natal'],
        ['Ugu', 'KwaZulu-Natal'],
        ['King Cetshwayo', 'KwaZulu-Natal'],
        ['Amajuba', 'KwaZulu-Natal'],
        ['Zululand', 'KwaZulu-Natal'],
        ['Umkhanyakude', 'KwaZulu-Natal'],
        ['Uthukela', 'KwaZulu-Natal'],
        ['Uthungulu', 'KwaZulu-Natal'],
        ['iLembe', 'KwaZulu-Natal'],
        ['Harry Gwala', 'KwaZulu-Natal'],
        ['Buffalo City', 'Eastern Cape'],
        ['Nelson Mandela Bay', 'Eastern Cape'],
        ['Sarah Baartman', 'Eastern Cape'],
        ['Chris Hani', 'Eastern Cape'],
        ['Joe Gqabi', 'Eastern Cape'],
        ['Amathole', 'Eastern Cape'],
        ['Alfred Nzo', 'Eastern Cape'],
        ['OR Tambo', 'Eastern Cape'],
        ['City of Matlosana', 'North West'],
        ['Rustenburg', 'North West'],
        ['Madibeng', 'North West'],
        ['Dr Kenneth Kaunda', 'North West'],
        ['Ngaka Modiri Molema', 'North West'],
        ['Bojanala Platinum', 'North West'],
        ['City of Polokwane', 'Limpopo'],
        ['Capricorn', 'Limpopo'],
        ['Mopani', 'Limpopo'],
        ['Vhembe', 'Limpopo'],
        ['Waterberg', 'Limpopo'],
        ['Sekhukhune', 'Limpopo'],
        ['Fezile Dabi', 'Free State'],
        ['Lejweleputswa', 'Free State'],
        ['Mangaung', 'Free State'],
        ['Thabo Mofutsanyane', 'Free State'],
        ['Xhariep', 'Free State'],
        ['Gert Sibande', 'Mpumalanga'],
        ['Nkangala', 'Mpumalanga'],
        ['Ehlanzeni', 'Mpumalanga'],
        ['Frances Baard', 'Northern Cape'],
        ['John Taolo Gaetsewe', 'Northern Cape'],
        ['Namakwa', 'Northern Cape'],
        ['Pixley ka Seme', 'Northern Cape'],
        ['ZF Mgcawu', 'Northern Cape']
    ];

    $stmt = $pdo->prepare("INSERT INTO districts (name, province) VALUES (?, ?)");
    foreach ($districts as $district) {
        $stmt->execute($district);
    }

    // Insert sample regions for City of Johannesburg
    $regions = [
        ['Inner City', 1],
        ['Soweto', 1],
        ['Sandton', 1],
        ['Randburg', 1],
        ['Roodepoort', 1],
        ['Midrand', 1],
        ['Auckland Park', 1],
        ['Rosebank', 1]
    ];

    $stmt = $pdo->prepare("INSERT INTO regions (name, district_id) VALUES (?, ?)");
    foreach ($regions as $region) {
        $stmt->execute($region);
    }

    // Insert sample regions for City of Cape Town
    $regions = [
        ['Cape Town CBD', 6],
        ['Southern Suburbs', 6],
        ['Northern Suburbs', 6],
        ['Atlantic Seaboard', 6],
        ['West Coast', 6],
        ['Helderberg', 6],
        ['Strand', 6],
        ['Somerset West', 6]
    ];

    $stmt = $pdo->prepare("INSERT INTO regions (name, district_id) VALUES (?, ?)");
    foreach ($regions as $region) {
        $stmt->execute($region);
    }

    // Insert sample schools in City of Johannesburg, Soweto region
    $schools = [
        ['Soweto Primary School', 'primary', 2, '123 Vilakazi Street, Soweto', '0111234567'],
        ['Orlando High School', 'high', 2, '456 Mooki Street, Orlando', '0112345678'],
        ['Jabulani Secondary School', 'secondary', 2, '789 Nhliziyo Street, Jabulani', '0113456789'],
        ['Dobsonville Primary School', 'primary', 2, '321 Chris Hani Road, Dobsonville', '0114567890'],
        ['Mofolo High School', 'high', 2, '654 Mofolo Central, Soweto', '0115678901']
    ];

    $stmt = $pdo->prepare("INSERT INTO schools (name, type, region_id, address, contact_number) VALUES (?, ?, ?, ?, ?)");
    for...

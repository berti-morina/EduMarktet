<?php

class SeedData
{
    public function up($db)
    {
        $universities = [
            ["UP - Universiteti i Prishtinës", "Prishtinë", "Kosovë", "Rr. George Bush, p.n."],
            ["UBT - Universiteti për Biznes dhe Teknologji", "Prishtinë", "Kosovë", "Lagjja Kalabria"],
            ["AAB - Kolegji AAB", "Prishtinë", "Kosovë", "Rr. Elez Berisha, nr. 56"],
            ["Kolegji Riinvest", "Prishtinë", "Kosovë", "Rr. Lidhja e Prizrenit, nr. 56"],
            ["Kolegji Universum", "Prishtinë", "Kosovë", "Rr. Imzot Nikë Prela"]
        ];

        $stmt = $db->prepare("INSERT IGNORE INTO universities (name, city, country, address) VALUES (?, ?, ?, ?)");

        foreach ($universities as $university) {
            $stmt->execute($university);
        }

        $categories = [
            ["Shkenca Kompjuterike", "Programim, rrjeta, baza të të dhënave"],
            ["Ekonomi & Biznes", "Kontabilitet, menaxhim, financa"],
            ["Mjekësi", "Anatomi, biokimi, histologji"],
            ["Juridik", "E drejta civile, penale, kushtetuese"],
            ["Inxhinieri & Ndërtim", "Statikë, mekanikë, ndërtimtari"],
            ["Arkitekturë", "Projektim, histori e arkitekturës"],
            ["Gjuhë të Huaja", "Anglisht, gjermanisht etj."]
        ];

        $stmt = $db->prepare("INSERT IGNORE INTO categories (name, description) VALUES (?, ?)");

        foreach ($categories as $category) {
            $stmt->execute($category);
        }

        // Admin default (vetem nese nuk ekziston asnje admin)
        $admin = $db->query("SELECT user_id FROM users WHERE role = 'admin' LIMIT 1")->fetch();

        if (!$admin) {
            $stmt = $db->prepare("INSERT INTO users (name, surname, email, password, telephone_number, role)
                                  VALUES (?, ?, ?, ?, ?, 'admin')");
            $stmt->execute([
                "Admin",
                "EduMarket",
                "admin@edumarket.com",
                password_hash("Admin1234", PASSWORD_DEFAULT),
                "044000000"
            ]);
        }
    }

    public function down($db)
    {
        $db->exec("DELETE FROM categories");
        $db->exec("DELETE FROM universities");
    }
}

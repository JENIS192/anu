CREATE DATABASE election_analysis;
USE election_analysis;

CREATE TABLE parties (
  id INT AUTO_INCREMENT PRIMARY KEY,
  party_name VARCHAR(100),
  leader VARCHAR(100)
);

CREATE TABLE constituencies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100)
);

CREATE TABLE results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  constituency_id INT,
  party_id INT,
  votes INT,
  nota_votes INT
);

CREATE TABLE demographics (
  id INT AUTO_INCREMENT PRIMARY KEY,
  constituency_id INT,
  male_voters INT,
  female_voters INT,
  youth_voters INT
);

-- =====================================================================
-- FreshCoop Farms - Database Schema
-- Based on N Cele - Assignment 1 ERD (Farm, Chicken, EggProduction,
-- Customer, Sales). Customer is extended with Email/Password/Address
-- so it can support website Register/Login/Order, which Assignment 1
-- did not need but the website (Assignment 3) does.
-- Engine note: MySQL / MariaDB (works in XAMPP, WAMP, MAMP, phpMyAdmin)
-- =====================================================================

DROP DATABASE IF EXISTS freshcoop_farms;
CREATE DATABASE freshcoop_farms;
USE freshcoop_farms;

-- ---------------------------------------------------------------
-- FARM
-- ---------------------------------------------------------------
CREATE TABLE Farm (
    FarmID      INT AUTO_INCREMENT PRIMARY KEY,
    FarmName    VARCHAR(50) NOT NULL,
    Location    VARCHAR(50) NOT NULL
);

-- ---------------------------------------------------------------
-- CHICKEN (1:M with Farm)
-- ---------------------------------------------------------------
CREATE TABLE Chicken (
    ChickenID   INT AUTO_INCREMENT PRIMARY KEY,
    Breed       VARCHAR(50) NOT NULL,
    Age         INT NOT NULL,
    FarmID      INT NOT NULL,
    CONSTRAINT fk_chicken_farm FOREIGN KEY (FarmID) REFERENCES Farm(FarmID)
        ON UPDATE CASCADE ON DELETE CASCADE
);

-- ---------------------------------------------------------------
-- EGGPRODUCTION (1:M with Chicken)
-- ---------------------------------------------------------------
CREATE TABLE EggProduction (
    ProductionID    INT AUTO_INCREMENT PRIMARY KEY,
    ChickenID       INT NOT NULL,
    EggCount        INT NOT NULL,
    ProductionDate  DATE NOT NULL,
    CONSTRAINT fk_production_chicken FOREIGN KEY (ChickenID) REFERENCES Chicken(ChickenID)
        ON UPDATE CASCADE ON DELETE CASCADE
);

-- ---------------------------------------------------------------
-- CUSTOMER
-- Extended from the Assignment 1 ERD (CustomerName, Phone only) with
-- Email + PasswordHash + Address so Register/Login/Order can work.
-- ---------------------------------------------------------------
CREATE TABLE Customer (
    CustomerID      INT AUTO_INCREMENT PRIMARY KEY,
    CustomerName    VARCHAR(50) NOT NULL,
    Phone           VARCHAR(15) NOT NULL,
    Email           VARCHAR(100) NOT NULL UNIQUE,
    PasswordHash    VARCHAR(255) NOT NULL,
    DeliveryAddress VARCHAR(150) NULL,
    DateRegistered  DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------
-- SALES (1:M with Customer)
-- Extended with ProductName so the Order Form (subtask 3 mockup)
-- has somewhere to store what was ordered, alongside quantity.
-- ---------------------------------------------------------------
CREATE TABLE Sales (
    SaleID          INT AUTO_INCREMENT PRIMARY KEY,
    CustomerID      INT NOT NULL,
    ProductName     VARCHAR(100) NOT NULL DEFAULT 'Farm Fresh Eggs',
    EggQuantity     INT NOT NULL,
    SaleDate        DATE NOT NULL,
    CONSTRAINT fk_sales_customer FOREIGN KEY (CustomerID) REFERENCES Customer(CustomerID)
        ON UPDATE CASCADE ON DELETE CASCADE
);

-- ---------------------------------------------------------------
-- CONTACTMESSAGE (supports the Contact Us page)
-- ---------------------------------------------------------------
CREATE TABLE ContactMessage (
    MessageID   INT AUTO_INCREMENT PRIMARY KEY,
    FullName    VARCHAR(100) NOT NULL,
    Email       VARCHAR(100) NOT NULL,
    Message     TEXT NOT NULL,
    SentDate    DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================================
-- STORED PROCEDURES
-- =====================================================================
DELIMITER $$

-- Register a new customer (used by register.php)
CREATE PROCEDURE sp_RegisterCustomer (
    IN p_CustomerName    VARCHAR(50),
    IN p_Phone           VARCHAR(15),
    IN p_Email           VARCHAR(100),
    IN p_PasswordHash    VARCHAR(255)
)
BEGIN
    INSERT INTO Customer (CustomerName, Phone, Email, PasswordHash)
    VALUES (p_CustomerName, p_Phone, p_Email, p_PasswordHash);

    SELECT LAST_INSERT_ID() AS NewCustomerID;
END$$

-- Look up a customer by email (used by login.php)
CREATE PROCEDURE sp_GetCustomerByEmail (
    IN p_Email VARCHAR(100)
)
BEGIN
    SELECT CustomerID, CustomerName, Email, PasswordHash
    FROM Customer
    WHERE Email = p_Email;
END$$

-- Place an order (used by order.php)
CREATE PROCEDURE sp_PlaceOrder (
    IN p_CustomerID   INT,
    IN p_ProductName  VARCHAR(100),
    IN p_EggQuantity  INT
)
BEGIN
    INSERT INTO Sales (CustomerID, ProductName, EggQuantity, SaleDate)
    VALUES (p_CustomerID, p_ProductName, p_EggQuantity, CURDATE());

    SELECT LAST_INSERT_ID() AS NewSaleID;
END$$

-- Save a contact message (used by contact.php)
CREATE PROCEDURE sp_AddContactMessage (
    IN p_FullName VARCHAR(100),
    IN p_Email    VARCHAR(100),
    IN p_Message  TEXT
)
BEGIN
    INSERT INTO ContactMessage (FullName, Email, Message)
    VALUES (p_FullName, p_Email, p_Message);
END$$

DELIMITER ;

-- ---------------------------------------------------------------
-- Sample seed data (optional - lets Gallery/DB screenshots show data)
-- ---------------------------------------------------------------
INSERT INTO Farm (FarmName, Location) VALUES ('FreshCoop Main Farm', 'Greenfield, USA');
INSERT INTO Chicken (Breed, Age, FarmID) VALUES ('Rhode Island Red', 1, 1), ('Sussex', 2, 1);
INSERT INTO EggProduction (ChickenID, EggCount, ProductionDate) VALUES (1, 6, CURDATE()), (2, 5, CURDATE());

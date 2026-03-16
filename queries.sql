-- ============================================================
--   SMART SUBSCRIPTION MANAGEMENT & EXPENSE ANALYZER
--   Complete SQL Schema + Sample Data + All Queries
-- ============================================================

-- Drop tables if they exist (for clean setup)
DROP TABLE IF EXISTS Payments;
DROP TABLE IF EXISTS Subscriptions;
DROP TABLE IF EXISTS Categories;
DROP TABLE IF EXISTS Users;

-- ============================================================
-- TABLE 1: Users
-- ============================================================
CREATE TABLE Users (
    user_id     INT PRIMARY KEY AUTO_INCREMENT,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) UNIQUE NOT NULL,
    created_at  DATE DEFAULT (CURRENT_DATE)
);

-- ============================================================
-- TABLE 2: Categories
-- ============================================================
CREATE TABLE Categories (
    category_id   INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL
);

-- ============================================================
-- TABLE 3: Subscriptions
-- ============================================================
CREATE TABLE Subscriptions (
    subscription_id  INT PRIMARY KEY AUTO_INCREMENT,
    user_id          INT NOT NULL,
    service_name     VARCHAR(150) NOT NULL,
    category_id      INT NOT NULL,
    cost             DECIMAL(10, 2) NOT NULL,
    billing_cycle    ENUM('Monthly', 'Quarterly', 'Yearly') DEFAULT 'Monthly',
    start_date       DATE NOT NULL,
    renewal_date     DATE NOT NULL,
    status           ENUM('Active', 'Paused', 'Cancelled', 'Trial') DEFAULT 'Active',
    FOREIGN KEY (user_id) REFERENCES Users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES Categories(category_id)
);

-- ============================================================
-- TABLE 4: Payments
-- ============================================================
CREATE TABLE Payments (
    payment_id       INT PRIMARY KEY AUTO_INCREMENT,
    subscription_id  INT NOT NULL,
    payment_date     DATE NOT NULL,
    amount           DECIMAL(10, 2) NOT NULL,
    payment_method   ENUM('Credit Card', 'Debit Card', 'UPI', 'Net Banking', 'Wallet') NOT NULL,
    payment_status   ENUM('Paid', 'Failed', 'Pending') DEFAULT 'Paid',
    FOREIGN KEY (subscription_id) REFERENCES Subscriptions(subscription_id) ON DELETE CASCADE
);


-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- Insert Users
INSERT INTO Users (name, email) VALUES
('Arjun Sharma',   'arjun@example.com'),
('Priya Mehta',    'priya@example.com'),
('Rohan Verma',    'rohan@example.com');

-- Insert Categories
INSERT INTO Categories (category_name) VALUES
('Entertainment'),
('Music'),
('Education'),
('Fitness'),
('Cloud Storage'),
('Productivity'),
('Gaming');

-- Insert Subscriptions
INSERT INTO Subscriptions (user_id, service_name, category_id, cost, billing_cycle, start_date, renewal_date, status) VALUES
(1, 'Netflix',          1, 649.00,  'Monthly',  '2024-01-01', '2025-03-15', 'Active'),
(1, 'Spotify',          2, 119.00,  'Monthly',  '2024-02-01', '2025-03-18', 'Active'),
(1, 'Amazon Prime',     1, 1499.00, 'Yearly',   '2024-01-15', '2025-01-15', 'Active'),
(1, 'YouTube Premium',  1, 189.00,  'Monthly',  '2024-03-01', '2025-03-20', 'Active'),
(1, 'Google One',       5, 130.00,  'Monthly',  '2024-04-01', '2025-03-14', 'Active'),
(2, 'Coursera Plus',    3, 3999.00, 'Yearly',   '2024-06-01', '2025-06-01', 'Active'),
(2, 'Apple Music',      2, 99.00,   'Monthly',  '2024-01-01', '2025-03-16', 'Active'),
(2, 'Cult.fit',         4, 999.00,  'Monthly',  '2024-02-01', '2025-03-25', 'Active'),
(3, 'Xbox Game Pass',   7, 499.00,  'Monthly',  '2024-05-01', '2025-03-19', 'Active'),
(3, 'Notion Pro',       6, 320.00,  'Monthly',  '2024-03-01', '2025-03-12', 'Trial');

-- Insert Payments
INSERT INTO Payments (subscription_id, payment_date, amount, payment_method, payment_status) VALUES
(1, '2025-02-01', 649.00,  'Credit Card', 'Paid'),
(1, '2025-03-01', 649.00,  'Credit Card', 'Paid'),
(2, '2025-02-01', 119.00,  'UPI',         'Paid'),
(2, '2025-03-01', 119.00,  'UPI',         'Paid'),
(3, '2025-01-15', 1499.00, 'Net Banking', 'Paid'),
(4, '2025-03-01', 189.00,  'Credit Card', 'Paid'),
(5, '2025-03-01', 130.00,  'UPI',         'Paid'),
(6, '2024-06-01', 3999.00, 'Credit Card', 'Paid'),
(7, '2025-03-01', 99.00,   'Wallet',      'Paid'),
(8, '2025-03-01', 999.00,  'Debit Card',  'Paid'),
(9, '2025-03-01', 499.00,  'UPI',         'Paid'),
(10,'2025-03-01', 320.00,  'UPI',         'Pending');


-- ============================================================
-- CORE SQL QUERIES
-- ============================================================

-- Q1: Upcoming Renewal Alert (next 7 days)
SELECT service_name, cost, renewal_date,
       DATEDIFF(renewal_date, CURDATE()) AS days_remaining
FROM Subscriptions
WHERE renewal_date <= CURDATE() + INTERVAL 7 DAY
  AND status = 'Active'
ORDER BY renewal_date ASC;

-- Q2: Total Monthly Spending (for user 1)
SELECT SUM(cost) AS total_monthly_spending
FROM Subscriptions
WHERE user_id = 1 AND status = 'Active' AND billing_cycle = 'Monthly';

-- Q3: Overall Total Spending (all active)
SELECT SUM(cost) AS total_spending
FROM Subscriptions
WHERE status = 'Active';

-- Q4: Category-wise Spending (JOIN + GROUP BY)
SELECT c.category_name, SUM(s.cost) AS total_spent
FROM Subscriptions s
JOIN Categories c ON s.category_id = c.category_id
WHERE s.status = 'Active'
GROUP BY c.category_name
ORDER BY total_spent DESC;

-- Q5: Most Expensive Subscription
SELECT service_name, cost
FROM Subscriptions
ORDER BY cost DESC
LIMIT 1;

-- Q6: Payment History for a User
SELECT s.service_name, p.payment_date, p.amount, p.payment_method, p.payment_status
FROM Payments p
JOIN Subscriptions s ON p.subscription_id = s.subscription_id
WHERE s.user_id = 1
ORDER BY p.payment_date DESC;

-- Q7: Subscription Waste Detector
--     (Active subscriptions with no payment in last 60 days = possibly unused)
SELECT s.service_name, s.cost, MAX(p.payment_date) AS last_payment
FROM Subscriptions s
LEFT JOIN Payments p ON s.subscription_id = p.subscription_id
WHERE s.status = 'Active'
GROUP BY s.subscription_id, s.service_name, s.cost
HAVING last_payment < CURDATE() - INTERVAL 60 DAY OR last_payment IS NULL;

-- Q8: Count of Subscriptions per Category
SELECT c.category_name, COUNT(s.subscription_id) AS total_subscriptions
FROM Categories c
LEFT JOIN Subscriptions s ON c.category_id = s.category_id
GROUP BY c.category_name;

-- Q9: Failed Payments
SELECT s.service_name, p.payment_date, p.amount, p.payment_status
FROM Payments p
JOIN Subscriptions s ON p.subscription_id = s.subscription_id
WHERE p.payment_status = 'Failed';

-- Q10: Annual Spending Summary per User
SELECT u.name, SUM(
    CASE s.billing_cycle
        WHEN 'Monthly'   THEN s.cost * 12
        WHEN 'Quarterly' THEN s.cost * 4
        WHEN 'Yearly'    THEN s.cost
    END
) AS annual_cost
FROM Users u
JOIN Subscriptions s ON u.user_id = s.user_id
WHERE s.status = 'Active'
GROUP BY u.user_id, u.name;


-- ============================================================
-- ADVANCED: TRIGGER (Auto-flag renewals within 7 days)
-- ============================================================
DELIMITER $$
CREATE TRIGGER trg_renewal_alert
AFTER INSERT ON Subscriptions
FOR EACH ROW
BEGIN
    IF NEW.renewal_date <= CURDATE() + INTERVAL 7 DAY THEN
        INSERT INTO Payments (subscription_id, payment_date, amount, payment_method, payment_status)
        VALUES (NEW.subscription_id, CURDATE(), 0, 'UPI', 'Pending');
    END IF;
END$$
DELIMITER ;

-- ============================================================
-- ADVANCED: VIEW — Active Subscriptions Summary
-- ============================================================
CREATE VIEW active_subscriptions_view AS
SELECT s.subscription_id, u.name AS user_name, s.service_name,
       c.category_name, s.cost, s.billing_cycle, s.renewal_date, s.status
FROM Subscriptions s
JOIN Users u ON s.user_id = u.user_id
JOIN Categories c ON s.category_id = c.category_id
WHERE s.status = 'Active';

-- Use the view:
SELECT * FROM active_subscriptions_view;

-- ============================================================
-- ADVANCED: STORED PROCEDURE — Get user spending summary
-- ============================================================
DELIMITER $$
CREATE PROCEDURE GetUserSpendingSummary(IN p_user_id INT)
BEGIN
    SELECT
        u.name,
        COUNT(s.subscription_id)             AS total_subscriptions,
        SUM(s.cost)                          AS monthly_total,
        SUM(s.cost) * 12                     AS estimated_annual_total
    FROM Users u
    JOIN Subscriptions s ON u.user_id = s.user_id
    WHERE u.user_id = p_user_id AND s.status = 'Active';
END$$
DELIMITER ;

-- Call the procedure:
CALL GetUserSpendingSummary(1);
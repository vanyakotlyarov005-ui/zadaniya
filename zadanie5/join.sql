SELECT u.name, o.total
FROM users u
JOIN orders o ON u.id = o.user_id;
SELECT DISTINCT u.*
FROM users u
JOIN orders o ON u.id = o.user_id;
SELECT *
FROM users u
WHERE EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id);
SELECT u.name, o.total, o.created_at
FROM users u
JOIN orders o ON u.id = o.user_id;

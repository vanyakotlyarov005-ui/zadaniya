SELECT u.id, u.name
FROM users u
WHERE (
    SELECT COALESCE(SUM(o.total), 0)
    FROM orders o
    WHERE o.user_id = u.id
) > 1000;
SELECT u.id, u.name
FROM users u
JOIN orders o ON u.id = o.user_id
GROUP BY u.id, u.name
HAVING SUM(o.total) > 1000;
SELECT u.name, o.total, o.created_at
FROM orders o
JOIN users u ON u.id = o.user_id
WHERE o.total = (SELECT MAX(total) FROM orders);
SELECT u.name, o.total, o.created_at
FROM orders o
JOIN users u ON u.id = o.user_id
ORDER BY o.total DESC
LIMIT 1;
WITH user_order_counts AS (
    SELECT u.id, u.name, COUNT(o.id) AS cnt
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id
    GROUP BY u.id, u.name
),
avg_count AS (
    SELECT AVG(cnt) AS avg_cnt
    FROM user_order_counts
)
SELECT uoc.id, uoc.name, uoc.cnt
FROM user_order_counts uoc, avg_count ac
WHERE uoc.cnt > ac.avg_cnt;
SELECT u.id, u.name, COUNT(o.id) AS order_count
FROM users u
LEFT JOIN orders o ON u.id = o.user_id
GROUP BY u.id, u.name
HAVING COUNT(o.id) > (
    SELECT AVG(order_cnt)
    FROM (
        SELECT COUNT(id) AS order_cnt
        FROM orders
        GROUP BY user_id
    ) AS avg_orders
);
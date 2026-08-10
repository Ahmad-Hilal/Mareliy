USE mareliy2;
SELECT 'wp_options' AS table_name, COUNT(*) AS remaining FROM wp_options WHERE option_value LIKE '%localhost:8080%'
UNION ALL
SELECT 'wp_posts' AS table_name, COUNT(*) AS remaining FROM wp_posts WHERE post_content LIKE '%localhost:8080%' OR guid LIKE '%localhost:8080%'
UNION ALL
SELECT 'wp_postmeta' AS table_name, COUNT(*) AS remaining FROM wp_postmeta WHERE meta_value LIKE '%localhost:8080%'
UNION ALL
SELECT 'wp_usermeta' AS table_name, COUNT(*) AS remaining FROM wp_usermeta WHERE meta_value LIKE '%localhost:8080%'
UNION ALL
SELECT 'wp_comments' AS table_name, COUNT(*) AS remaining FROM wp_comments WHERE comment_content LIKE '%localhost:8080%'
UNION ALL
SELECT 'wp_links' AS table_name, COUNT(*) AS remaining FROM wp_links WHERE link_url LIKE '%localhost:8080%'
UNION ALL
SELECT 'wp_termmeta' AS table_name, COUNT(*) AS remaining FROM wp_termmeta WHERE meta_value LIKE '%localhost:8080%'
UNION ALL
SELECT 'wp_commentmeta' AS table_name, COUNT(*) AS remaining FROM wp_commentmeta WHERE meta_value LIKE '%localhost:8080%';

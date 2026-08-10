-- WordPress Database URL Update Script
-- Run this in phpMyAdmin to replace localhost:8080 with https://mareliy.com/
-- Database: mareliy2

-- Backup your database before running this script!

-- Update wp_options table
UPDATE wp_options SET option_value = REPLACE(option_value, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE option_value LIKE '%localhost:8080%';
UPDATE wp_options SET option_value = REPLACE(option_value, 'https://localhost:8080/mareliy', 'https://mareliy.com/') WHERE option_value LIKE '%localhost:8080%';
UPDATE wp_options SET option_value = REPLACE(option_value, 'localhost:8080/mareliy', 'https://mareliy.com/') WHERE option_value LIKE '%localhost:8080%';

-- Update wp_posts table
UPDATE wp_posts SET post_content = REPLACE(post_content, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE post_content LIKE '%localhost:8080%';
UPDATE wp_posts SET post_content = REPLACE(post_content, 'https://localhost:8080/mareliy', 'https://mareliy.com/') WHERE post_content LIKE '%localhost:8080%';
UPDATE wp_posts SET post_content = REPLACE(post_content, 'localhost:8080/mareliy', 'https://mareliy.com/') WHERE post_content LIKE '%localhost:8080%';
UPDATE wp_posts SET guid = REPLACE(guid, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE guid LIKE '%localhost:8080%';
UPDATE wp_posts SET guid = REPLACE(guid, 'https://localhost:8080/mareliy', 'https://mareliy.com/') WHERE guid LIKE '%localhost:8080%';

-- Update wp_postmeta table
UPDATE wp_postmeta SET meta_value = REPLACE(meta_value, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE meta_value LIKE '%localhost:8080%';
UPDATE wp_postmeta SET meta_value = REPLACE(meta_value, 'https://localhost:8080/mareliy', 'https://mareliy.com/') WHERE meta_value LIKE '%localhost:8080%';
UPDATE wp_postmeta SET meta_value = REPLACE(meta_value, 'localhost:8080/mareliy', 'https://mareliy.com/') WHERE meta_value LIKE '%localhost:8080%';

-- Update wp_usermeta table
UPDATE wp_usermeta SET meta_value = REPLACE(meta_value, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE meta_value LIKE '%localhost:8080%';
UPDATE wp_usermeta SET meta_value = REPLACE(meta_value, 'https://localhost:8080/mareliy', 'https://mareliy.com/') WHERE meta_value LIKE '%localhost:8080%';

-- Update wp_comments table
UPDATE wp_comments SET comment_content = REPLACE(comment_content, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE comment_content LIKE '%localhost:8080%';
UPDATE wp_comments SET comment_content = REPLACE(comment_content, 'https://localhost:8080/mareliy', 'https://mareliy.com/') WHERE comment_content LIKE '%localhost:8080%';

-- Update wp_links table
UPDATE wp_links SET link_url = REPLACE(link_url, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE link_url LIKE '%localhost:8080%';
UPDATE wp_links SET link_url = REPLACE(link_url, 'https://localhost:8080/mareliy', 'https://mareliy.com/') WHERE link_url LIKE '%localhost:8080%';

-- Update wp_wc_admin_notes table (WooCommerce)
UPDATE wp_wc_admin_notes SET content = REPLACE(content, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE content LIKE '%localhost:8080%';
UPDATE wp_wc_admin_notes SET content = REPLACE(content, 'https://localhost:8080/mareliy', 'https://mareliy.com/') WHERE content LIKE '%localhost:8080%';

-- Update wp_woocommerce_order_items table
UPDATE wp_woocommerce_order_items SET order_item_name = REPLACE(order_item_name, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE order_item_name LIKE '%localhost:8080%';

-- Update wp_elementor tables
UPDATE wp_elementor_document_log SET meta = REPLACE(meta, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE meta LIKE '%localhost:8080%';
UPDATE wp_elementor_document_log SET meta = REPLACE(meta, 'https://localhost:8080/mareliy', 'https://mareliy.com/') WHERE meta LIKE '%localhost:8080%';

-- Update wp_revslider tables
UPDATE wp_revslider_sliders SET params = REPLACE(params, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE params LIKE '%localhost:8080%';
UPDATE wp_revslider_sliders SET params = REPLACE(params, 'https://localhost:8080/mareliy', 'https://mareliy.com/') WHERE params LIKE '%localhost:8080%';
UPDATE wp_revslider_slides SET params = REPLACE(params, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE params LIKE '%localhost:8080%';
UPDATE wp_revslider_slides SET params = REPLACE(params, 'https://localhost:8080/mareliy', 'https://mareliy.com/') WHERE params LIKE '%localhost:8080%';

-- Update wp_smush_dir_images tables (Smush)
UPDATE wp_smush_dir_images SET path = REPLACE(path, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE path LIKE '%localhost:8080%';
UPDATE wp_smush_dir_images SET path = REPLACE(path, 'https://localhost:8080/mareliy', 'https://mareliy.com/') WHERE path LIKE '%localhost:8080%';

-- Update wp_wfblocks table (Wordfence)
UPDATE wp_wfblocks SET parameters = REPLACE(parameters, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE parameters LIKE '%localhost:8080%';

-- Update wp_actionscheduler_actions table
UPDATE wp_actionscheduler_actions SET hook = REPLACE(hook, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE hook LIKE '%localhost:8080%';
UPDATE wp_actionscheduler_actions SET args = REPLACE(args, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE args LIKE '%localhost:8080%';

-- Update wp_wc_order_addresses table
UPDATE wp_wc_order_addresses SET first_name = REPLACE(first_name, 'http://localhost:8080/mareliy', 'https://mareliy.com/') WHERE first_name LIKE '%localhost:8080%';

-- Generic update for any remaining tables
-- This will search all text columns in all tables for localhost:8080
SET @search = 'localhost:8080';
SET @replace = 'mareliy.com';

-- Update all remaining text columns
UPDATE wp_termmeta SET meta_value = REPLACE(meta_value, @search, @replace) WHERE meta_value LIKE CONCAT('%', @search, '%');
UPDATE wp_commentmeta SET meta_value = REPLACE(meta_value, @search, @replace) WHERE meta_value LIKE CONCAT('%', @search, '%');

-- Additional generic updates
UPDATE wp_options SET option_value = REPLACE(option_value, @search, @replace) WHERE option_value LIKE CONCAT('%', @search, '%');
UPDATE wp_posts SET post_content = REPLACE(post_content, @search, @replace) WHERE post_content LIKE CONCAT('%', @search, '%');
UPDATE wp_posts SET post_excerpt = REPLACE(post_excerpt, @search, @replace) WHERE post_excerpt LIKE CONCAT('%', @search, '%');
UPDATE wp_posts SET guid = REPLACE(guid, @search, @replace) WHERE guid LIKE CONCAT('%', @search, '%');
UPDATE wp_postmeta SET meta_value = REPLACE(meta_value, @search, @replace) WHERE meta_value LIKE CONCAT('%', @search, '%');
UPDATE wp_comments SET comment_content = REPLACE(comment_content, @search, @replace) WHERE comment_content LIKE CONCAT('%', @search, '%');

-- Migration 007: Fix possibleTender default on categories table
-- Without a DEFAULT, MySQL sets new rows to '0' (first ENUM value).
-- This migration sets the column default to '1' so all new categories
-- accept submissions by default, and updates existing categories that
-- still have the initial '0' value from a fresh install.

ALTER TABLE `{PREFIX}categories`
    MODIFY `possibleTender` ENUM('0','1') NOT NULL DEFAULT '1';

-- Update categories that have never had possibleTender explicitly set to '0'
-- by admin (i.e. root-level categories created at install or via import
-- without specifying this flag). Only run if you want to enable submissions
-- on ALL existing categories — comment out if you intentionally have '0' ones.
UPDATE `{PREFIX}categories` SET `possibleTender` = '1' WHERE `possibleTender` = '0';

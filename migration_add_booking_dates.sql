-- Migration: Add booking availability system
-- Date: 2025-11-23
-- Purpose: Add available_from column to support calendar-based booking

-- Add available_from column
ALTER TABLE properties 
ADD COLUMN available_from DATE DEFAULT NULL 
COMMENT 'Date when property becomes available for booking (NULL = immediately available)'
AFTER created_at;

-- Set some sample availability dates for testing
UPDATE properties SET available_from = CURRENT_DATE WHERE id = 1;
UPDATE properties SET available_from = DATE_ADD(CURRENT_DATE, INTERVAL 7 DAY) WHERE id = 2;

-- Verify the change
SELECT id, name, available_from, created_at FROM properties;

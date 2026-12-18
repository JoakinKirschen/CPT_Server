-- 1.14.0: the cone type, method and contractor of an upload, read from its
-- GEF header (#MEASUREMENTTEXT= 4 and #COMPANYID) when it is stored. NULL
-- when the text names none (and for every CSV upload). Uploads stored
-- before are read once after this migration (App, bin/reindex.php).

ALTER TABLE private_cpts
    ADD COLUMN cone_type VARCHAR(100) NULL AFTER test_date,
    ADD COLUMN cpt_method VARCHAR(10) CHARACTER SET ascii COLLATE ascii_bin NULL AFTER cone_type,
    ADD COLUMN contractor VARCHAR(200) NULL AFTER cpt_method;

INSERT IGNORE INTO schema_migrations (version, applied_at) VALUES ('009_upload_test_details', UTC_TIMESTAMP());

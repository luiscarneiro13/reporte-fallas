-- ============================================================================
-- Módulo: Prueba a Pozos (REG-PP-07) - Script de Producción (MySQL / MariaDB)
-- ============================================================================

-- 1. Tabla de tipos de prueba a pozos
CREATE TABLE IF NOT EXISTS `well_test_types` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(50) NOT NULL,
    `name` VARCHAR(120) NOT NULL,
    `fields_schema` JSON NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `well_test_types_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Catálogo oficial de los 5 tipos de prueba a pozos (REG-PP-07)
INSERT INTO `well_test_types` (`code`, `name`, `fields_schema`, `is_active`, `created_at`, `updated_at`) VALUES
(
    'gas_lift',
    'Gas lift',
    '{"operational_params":[],"lab_data":[{"key":"h2o_form","label":"% H2O (form.)","type":"number","mode":"calculated","formula":"bsw","precision":2}],"summary":[{"key":"bbpd","group":"Q.PET","label":"BBPD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"bsw","group":"% H2O","label":"BSW","type":"number","mode":"manual","required":true,"min":0,"max":100,"precision":2},{"key":"qh2o_bpd","group":"Q.H2O","label":"BPD","type":"number","mode":"calculated","formula":"bbpd * (bsw / 100)","precision":2},{"key":"bnpd","group":"Q.PET","label":"BNPD","type":"number","mode":"calculated","formula":"bbpd - qh2o_bpd","precision":2},{"key":"qgas_total","group":"Q.Gas/Total","label":"MPCPD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"qgas_iny","group":"Q.Gas/Iny.","label":"MPCPD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"qgas_form","group":"Q.Gas/Form.","label":"MPCGD","type":"number","mode":"calculated","formula":"qgas_total - qgas_iny","precision":2},{"key":"rgp","group":"RGP","label":"PC/BN","type":"number","mode":"calculated","formula":"bnpd > 0 ? (qgas_form * 1000) / bnpd : 0","precision":2},{"key":"temp_equip","group":"T.Equip.","label":"°F","type":"number","mode":"manual","required":false,"precision":2},{"key":"p_cab","group":"P.Cab.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2},{"key":"p_csg","group":"P.Csg.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2},{"key":"p_equip","group":"P.Equip.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2},{"key":"p_iny","group":"P. Iny.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2}]}',
    1,
    NOW(),
    NOW()
),
(
    'bombeo_mecanico',
    'Bombeo mecánico',
    '{"operational_params":[{"key":"speed","label":"VELOCIDAD (RPM,SPM)","type":"text","mode":"manual","required":false},{"key":"torque","label":"TORQUE (%, Lb/Ft)","type":"text","mode":"manual","required":false},{"key":"intensity","label":"INTENSIDAD (Amp.)","type":"text","mode":"manual","required":false}],"lab_data":[{"key":"api_form","label":"°API/60°F(form.)","type":"number","mode":"manual","required":false,"precision":2},{"key":"api_mix","label":"°API/60°F(mezc.)","type":"number","mode":"manual","required":false,"precision":2},{"key":"api_dil","label":"°API/60°F(dil.)","type":"number","mode":"manual","required":false,"precision":2},{"key":"h2o_form","label":"% H2O (form.)","type":"number","mode":"calculated","formula":"bsw","precision":2},{"key":"h2o_dil","label":"% H2O (diluente)","type":"number","mode":"manual","required":false,"min":0,"max":100,"precision":2}],"summary":[{"key":"bbpd","group":"Q.PET","label":"BBPD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"bsw","group":"% H2O","label":"BSW","type":"number","mode":"manual","required":true,"min":0,"max":100,"precision":2},{"key":"qh2o_bpd","group":"Q.H2O","label":"BPD","type":"number","mode":"calculated","formula":"bbpd * (bsw / 100)","precision":2},{"key":"diluente_bpd","group":"DILUENTE","label":"BPD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"btpd","group":"Q.PET","label":"BTPD","type":"number","mode":"calculated","formula":"bbpd + diluente_bpd","precision":2},{"key":"bnpd","group":"Q.PET","label":"BNPD","type":"number","mode":"calculated","formula":"bbpd - qh2o_bpd","precision":2},{"key":"qgas_form","group":"Q.Gas/Form.","label":"MPCGD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"rgp","group":"RGP","label":"PC/BN","type":"number","mode":"calculated","formula":"bnpd > 0 ? (qgas_form * 1000) / bnpd : 0","precision":2},{"key":"temp_equip","group":"T.Equip.","label":"°F","type":"number","mode":"manual","required":false,"precision":2},{"key":"p_cab","group":"P.Cab.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2},{"key":"p_csg","group":"P.Csg.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2},{"key":"p_equip","group":"P.Equip.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2}]}',
    1,
    NOW(),
    NOW()
),
(
    'bombeo_electro_sumergible',
    'Bombeo electro sumergible',
    '{"operational_params":[{"key":"speed","label":"VELOCIDAD (RPM,SPM)","type":"text","mode":"manual","required":false},{"key":"torque","label":"TORQUE (%, Lb/Ft)","type":"text","mode":"manual","required":false},{"key":"intensity","label":"INTENSIDAD (Amp.)","type":"text","mode":"manual","required":false}],"lab_data":[{"key":"api_form","label":"°API/60°F(form.)","type":"number","mode":"manual","required":false,"precision":2},{"key":"api_mix","label":"°API/60°F(mezc.)","type":"number","mode":"manual","required":false,"precision":2},{"key":"api_dil","label":"°API/60°F(dil.)","type":"number","mode":"manual","required":false,"precision":2},{"key":"h2o_form","label":"% H2O (form.)","type":"number","mode":"calculated","formula":"bsw","precision":2},{"key":"h2o_dil","label":"% H2O (diluente)","type":"number","mode":"manual","required":false,"min":0,"max":100,"precision":2}],"summary":[{"key":"bbpd","group":"Q.PET","label":"BBPD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"bsw","group":"% H2O","label":"BSW","type":"number","mode":"manual","required":true,"min":0,"max":100,"precision":2},{"key":"qh2o_bpd","group":"Q.H2O","label":"BPD","type":"number","mode":"calculated","formula":"bbpd * (bsw / 100)","precision":2},{"key":"diluente_bpd","group":"DILUENTE","label":"BPD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"btpd","group":"Q.PET","label":"BTPD","type":"number","mode":"calculated","formula":"bbpd + diluente_bpd","precision":2},{"key":"bnpd","group":"Q.PET","label":"BNPD","type":"number","mode":"calculated","formula":"bbpd - qh2o_bpd","precision":2},{"key":"qgas_form","group":"Q.Gas/Form.","label":"MPCGD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"rgp","group":"RGP","label":"PC/BN","type":"number","mode":"calculated","formula":"bnpd > 0 ? (qgas_form * 1000) / bnpd : 0","precision":2},{"key":"temp_equip","group":"T.Equip.","label":"°F","type":"number","mode":"manual","required":false,"precision":2},{"key":"p_cab","group":"P.Cab.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2},{"key":"p_csg","group":"P.Csg.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2},{"key":"p_equip","group":"P.Equip.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2}]}',
    1,
    NOW(),
    NOW()
),
(
    'bombeo_cavidad_progresiva',
    'Bombeo cavidad progresiva',
    '{"operational_params":[{"key":"speed","label":"VELOCIDAD (RPM,SPM)","type":"text","mode":"manual","required":false},{"key":"torque","label":"TORQUE (%, Lb/Ft)","type":"text","mode":"manual","required":false},{"key":"intensity","label":"INTENSIDAD (Amp.)","type":"text","mode":"manual","required":false}],"lab_data":[{"key":"api_form","label":"°API/60°F(form.)","type":"number","mode":"manual","required":false,"precision":2},{"key":"api_mix","label":"°API/60°F(mezc.)","type":"number","mode":"manual","required":false,"precision":2},{"key":"api_dil","label":"°API/60°F(dil.)","type":"number","mode":"manual","required":false,"precision":2},{"key":"h2o_form","label":"% H2O (form.)","type":"number","mode":"calculated","formula":"bsw","precision":2},{"key":"h2o_dil","label":"% H2O (diluente)","type":"number","mode":"manual","required":false,"min":0,"max":100,"precision":2}],"summary":[{"key":"bbpd","group":"Q.PET","label":"BBPD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"bsw","group":"% H2O","label":"BSW","type":"number","mode":"manual","required":true,"min":0,"max":100,"precision":2},{"key":"qh2o_bpd","group":"Q.H2O","label":"BPD","type":"number","mode":"calculated","formula":"bbpd * (bsw / 100)","precision":2},{"key":"diluente_bpd","group":"DILUENTE","label":"BPD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"btpd","group":"Q.PET","label":"BTPD","type":"number","mode":"calculated","formula":"bbpd + diluente_bpd","precision":2},{"key":"bnpd","group":"Q.PET","label":"BNPD","type":"number","mode":"calculated","formula":"bbpd - qh2o_bpd","precision":2},{"key":"qgas_form","group":"Q.Gas/Form.","label":"MPCGD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"rgp","group":"RGP","label":"PC/BN","type":"number","mode":"calculated","formula":"bnpd > 0 ? (qgas_form * 1000) / bnpd : 0","precision":2},{"key":"temp_equip","group":"T.Equip.","label":"°F","type":"number","mode":"manual","required":false,"precision":2},{"key":"p_cab","group":"P.Cab.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2},{"key":"p_csg","group":"P.Csg.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2},{"key":"p_equip","group":"P.Equip.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2}]}',
    1,
    NOW(),
    NOW()
),
(
    'flujo_natural',
    'Flujo natural',
    '{"operational_params":[],"lab_data":[{"key":"api_form","label":"°API/60°F(form.)","type":"number","mode":"manual","required":false,"precision":2},{"key":"h2o_form","label":"% H2O (form.)","type":"number","mode":"calculated","formula":"bsw","precision":2}],"summary":[{"key":"bbpd","group":"Q.PET","label":"BBPD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"bsw","group":"% H2O","label":"BSW","type":"number","mode":"manual","required":true,"min":0,"max":100,"precision":2},{"key":"qh2o_bpd","group":"Q.H2O","label":"BPD","type":"number","mode":"calculated","formula":"bbpd * (bsw / 100)","precision":2},{"key":"bnpd","group":"Q.PET","label":"BNPD","type":"number","mode":"calculated","formula":"bbpd - qh2o_bpd","precision":2},{"key":"qgas_form","group":"Q.Gas/Form.","label":"MPCGD","type":"number","mode":"manual","required":true,"min":0,"precision":2},{"key":"rgp","group":"RGP","label":"PC/BN","type":"number","mode":"calculated","formula":"bnpd > 0 ? (qgas_form * 1000) / bnpd : 0","precision":2},{"key":"temp_equip","group":"T.Equip.","label":"°F","type":"number","mode":"manual","required":false,"precision":2},{"key":"p_cab","group":"P.Cab.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2},{"key":"p_csg","group":"P.Csg.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2},{"key":"p_equip","group":"P.Equip.","label":"PSI","type":"number","mode":"manual","required":false,"min":0,"precision":2}]}',
    1,
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `fields_schema` = VALUES(`fields_schema`),
    `is_active` = VALUES(`is_active`),
    `updated_at` = NOW();

-- 3. Tabla principal de pruebas a pozos
CREATE TABLE IF NOT EXISTS `well_tests` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `branch_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `well_test_type_id` BIGINT UNSIGNED NOT NULL,
    `project_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `test_date` DATE NOT NULL,
    `report_number` VARCHAR(255) NOT NULL,
    `contract_name` VARCHAR(255) NOT NULL,
    `contract_number` VARCHAR(255) NOT NULL,
    `client_name` VARCHAR(255) NOT NULL,
    `field_name` VARCHAR(255) NOT NULL,
    `well_name` VARCHAR(255) NOT NULL,
    `reservoir` VARCHAR(255) NULL DEFAULT NULL,
    `sand` VARCHAR(255) NULL DEFAULT NULL,
    `destination_station` VARCHAR(255) NULL DEFAULT NULL,
    `method` VARCHAR(255) NULL DEFAULT NULL,
    `initial_conditions` JSON NULL DEFAULT NULL,
    `test_hours` JSON NULL DEFAULT NULL,
    `dynamic_values` JSON NULL DEFAULT NULL,
    `avg_qpet_bbpd` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    `avg_qpet_bnpd` DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    `avg_h2o_bsw` DECIMAL(8, 2) NOT NULL DEFAULT 0.00,
    `avg_qgas_form` DECIMAL(12, 2) NULL DEFAULT NULL,
    `avg_rgp` DECIMAL(14, 2) NULL DEFAULT NULL,
    `observations` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `well_tests_branch_id_index` (`branch_id`),
    KEY `well_tests_well_test_type_id_index` (`well_test_type_id`),
    KEY `well_tests_project_id_index` (`project_id`),
    KEY `well_tests_test_date_index` (`test_date`),
    KEY `well_tests_report_number_index` (`report_number`),
    KEY `well_tests_contract_number_index` (`contract_number`),
    KEY `well_tests_client_name_index` (`client_name`),
    KEY `well_tests_field_name_index` (`field_name`),
    KEY `well_tests_well_name_index` (`well_name`),
    CONSTRAINT `well_tests_well_test_type_id_foreign`
        FOREIGN KEY (`well_test_type_id`) REFERENCES `well_test_types` (`id`),
    CONSTRAINT `well_tests_project_id_foreign`
        FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Permisos Spatie (guard_name = 'sanctum') y asignación a roles [0, 1, 2, 4]
INSERT IGNORE INTO `permissions` (`name`, `guard_name`, `created_at`, `updated_at`) VALUES
    ('Prueba Pozos Ver', 'sanctum', NOW(), NOW()),
    ('Prueba Pozos Crear', 'sanctum', NOW(), NOW()),
    ('Prueba Pozos Editar', 'sanctum', NOW(), NOW()),
    ('Prueba Pozos Eliminar', 'sanctum', NOW(), NOW());

INSERT IGNORE INTO `role_has_permissions` (`permission_id`, `role_id`)
SELECT p.id, r.id
FROM `permissions` p
INNER JOIN `roles` r ON r.guard_name = p.guard_name
WHERE p.guard_name = 'sanctum'
  AND p.name IN (
      'Prueba Pozos Ver',
      'Prueba Pozos Crear',
      'Prueba Pozos Editar',
      'Prueba Pozos Eliminar'
  )
  AND r.name IN ('Super Admin', 'Admin', 'Supervisor', 'Coordinador');

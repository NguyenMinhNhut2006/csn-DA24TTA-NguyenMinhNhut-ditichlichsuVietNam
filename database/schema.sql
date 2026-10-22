-- =============================================================
-- Website giới thiệu di tích lịch sử và văn hóa Việt Nam
-- File tạo cơ sở dữ liệu. Chạy file này TRƯỚC seed.sql.
-- CẢNH BÁO: các lệnh DROP TABLE sẽ xóa dữ liệu cũ nếu chạy lại.
-- =============================================================

CREATE DATABASE IF NOT EXISTS heritage_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE heritage_db;

-- Xóa theo thứ tự ngược quan hệ (bảng con trước, bảng cha sau)
DROP TABLE IF EXISTS heritage_images;
DROP TABLE IF EXISTS heritage_sites;
DROP TABLE IF EXISTS heritage_types;
DROP TABLE IF EXISTS provinces;
DROP TABLE IF EXISTS users;

-- Tài khoản quản trị. Chỉ lưu mật khẩu đã băm bằng password_hash().
CREATE TABLE users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role          VARCHAR(20)  NOT NULL DEFAULT 'admin',
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

-- Tỉnh/thành phố
CREATE TABLE provinces (
    id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    UNIQUE KEY uq_provinces_name (name)
) ENGINE=InnoDB;

-- Loại di tích
CREATE TABLE heritage_types (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    description VARCHAR(500) NULL,
    UNIQUE KEY uq_heritage_types_name (name)
) ENGINE=InnoDB;

-- Di tích. Mỗi di tích thuộc đúng 1 tỉnh và 1 loại (quan hệ N-1).
CREATE TABLE heritage_sites (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    province_id  INT UNSIGNED  NOT NULL,
    type_id      INT UNSIGNED  NOT NULL,
    name         VARCHAR(255)  NOT NULL,
    address      VARCHAR(255)  NOT NULL,
    summary      VARCHAR(500)  NOT NULL,             -- mô tả ngắn hiển thị trên thẻ
    history      TEXT          NULL,                 -- lịch sử hình thành
    significance TEXT          NULL,                 -- giá trị lịch sử, văn hóa
    description  TEXT          NULL,                 -- mô tả chi tiết
    visit_info   TEXT          NULL,                 -- thông tin tham quan
    thumbnail    VARCHAR(100)  NULL,                 -- tên file ảnh đại diện trong public/uploads
    latitude     DECIMAL(9,6)  NULL,                 -- tọa độ để nhúng bản đồ (không bắt buộc)
    longitude    DECIMAL(9,6)  NULL,
    source_url   VARCHAR(500)  NULL,                 -- nguồn tham khảo của nội dung
    is_featured  TINYINT(1)    NOT NULL DEFAULT 0,   -- 1 = hiển thị ở mục "nổi bật"
    created_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_sites_name (name),
    KEY idx_sites_featured (is_featured),
    KEY idx_sites_created (created_at),
    -- RESTRICT: không cho xóa tỉnh/loại khi còn di tích tham chiếu tới
    CONSTRAINT fk_sites_province FOREIGN KEY (province_id) REFERENCES provinces (id)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_sites_type FOREIGN KEY (type_id) REFERENCES heritage_types (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Ảnh bổ sung (bộ sưu tập) của di tích. Quan hệ 1-N với heritage_sites.
CREATE TABLE heritage_images (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    site_id    INT UNSIGNED NOT NULL,
    filename   VARCHAR(100) NOT NULL,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    -- CASCADE: xóa di tích thì xóa luôn bản ghi ảnh (file ảnh do PHP xóa)
    CONSTRAINT fk_images_site FOREIGN KEY (site_id) REFERENCES heritage_sites (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE watch_histories (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  viewer_guard VARCHAR(20) NOT NULL,
  viewer_id BIGINT UNSIGNED NOT NULL,
  sample_id BIGINT UNSIGNED NOT NULL,
  watched_at TIMESTAMP NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_history (viewer_guard, viewer_id, sample_id)
);

CREATE TABLE watch_laters (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  viewer_guard VARCHAR(20) NOT NULL,
  viewer_id BIGINT UNSIGNED NOT NULL,
  sample_id BIGINT UNSIGNED NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY uq_later (viewer_guard, viewer_id, sample_id)
);

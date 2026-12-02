USE gyan_kendra;

ALTER TABLE payments
ADD COLUMN gateway VARCHAR(30) NULL AFTER payment_method,
ADD COLUMN gateway_transaction_id VARCHAR(150) NULL AFTER transaction_id,
ADD COLUMN gateway_reference VARCHAR(150) NULL AFTER gateway_transaction_id;

CREATE INDEX idx_payments_gateway
ON payments(gateway);

CREATE INDEX idx_payments_gateway_transaction
ON payments(gateway_transaction_id);
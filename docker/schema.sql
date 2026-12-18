CREATE TABLE "migrations" ("id" integer primary key autoincrement not null, "migration" varchar not null, "batch" integer not null);

CREATE TABLE "users" ("id" integer primary key autoincrement not null, "phone_number" varchar not null, "pin_code" varchar not null, "store_name" varchar not null, "owner_name" varchar, "firebase_uid" varchar, "created_at" datetime not null default CURRENT_TIMESTAMP, "role" varchar);

CREATE TABLE "debtors" ("id" integer primary key autoincrement not null, "user_id" integer, "full_name" varchar not null, "contact_number" varchar, "address" text, "notes" text, "credit_limit" numeric not null default '0', "profile_photo_uri" text, "id_photo_uri" text, "deleted_at" datetime, "created_at" datetime not null default CURRENT_TIMESTAMP, "password_fingerprint" varchar, "password" varchar, "id_number" varchar, foreign key("user_id") references "users"("id"));

CREATE TABLE "products" ("id" integer primary key autoincrement not null, "user_id" integer, "name" varchar not null, "category" varchar, "unit" varchar not null default 'piece', "measurement_value" numeric, "unit_price" numeric not null default '0', "item_price" numeric, "stock_quantity" integer not null default '0', "low_stock_threshold" integer not null default '5', "cloud_id" varchar, "created_at" datetime not null default CURRENT_TIMESTAMP, foreign key("user_id") references "users"("id"));

CREATE TABLE "transactions" ("id" integer primary key autoincrement not null, "user_id" integer, "debtor_id" integer not null, "type" varchar check ("type" in ('credit', 'payment')) not null, "amount" numeric not null, "description" text, "product_id" integer, "quantity" integer, "payment_method" varchar, "payment_provider" varchar, "payment_reference" varchar, "created_at" datetime not null default CURRENT_TIMESTAMP, foreign key("user_id") references "users"("id"), foreign key("debtor_id") references "debtors"("id") on delete cascade, foreign key("product_id") references "products"("id") on delete set null);

CREATE TABLE "sales" ("id" integer primary key autoincrement not null, "user_id" integer, "debtor_id" integer, "sale_type" varchar check ("sale_type" in ('cash', 'credit')) not null, "total_amount" numeric not null default '0', "customer_name" varchar, "payment_method" varchar not null default 'cash', "payment_provider" varchar, "payment_reference" varchar, "created_at" datetime not null default CURRENT_TIMESTAMP, foreign key("user_id") references "users"("id"), foreign key("debtor_id") references "debtors"("id") on delete set null);

CREATE TABLE "sale_items" ("id" integer primary key autoincrement not null, "sale_id" integer not null, "product_id" integer, "product_name" varchar not null, "unit_price" numeric not null default '0', "quantity" integer not null default '1', foreign key("sale_id") references "sales"("id") on delete cascade, foreign key("product_id") references "products"("id") on delete set null);

CREATE TABLE "cache" ("key" varchar not null, "value" text not null, "expiration" integer not null, primary key ("key"));

CREATE TABLE "cache_locks" ("key" varchar not null, "owner" varchar not null, "expiration" integer not null, primary key ("key"));

CREATE TABLE "jobs" ("id" integer primary key autoincrement not null, "queue" varchar not null, "payload" text not null, "attempts" integer not null, "reserved_at" integer, "available_at" integer not null, "created_at" integer not null);

CREATE TABLE "job_batches" ("id" varchar not null, "name" varchar not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text, "cancelled_at" integer, "created_at" integer not null, "finished_at" integer, primary key ("id"));

CREATE TABLE "failed_jobs" ("id" integer primary key autoincrement not null, "uuid" varchar not null, "connection" text not null, "queue" text not null, "payload" text not null, "exception" text not null, "failed_at" datetime not null default CURRENT_TIMESTAMP);

CREATE TABLE "stock_history" ("id" integer primary key autoincrement not null, "user_id" integer not null, "product_name" varchar not null, "quantity" numeric not null, "source" varchar not null, "created_at" datetime, "updated_at" datetime);

CREATE TABLE "stock_movements" ("id" integer primary key autoincrement not null, "product_id" integer not null, "user_id" integer, "type" varchar not null, "quantity" numeric not null default '0', "stock_before" numeric not null default '0', "stock_after" numeric not null default '0', "note" varchar, "created_at" datetime, "updated_at" datetime);

CREATE UNIQUE INDEX "users_phone_number_unique" on "users" ("phone_number");

CREATE INDEX "debtors_user_id_index" on "debtors" ("user_id");

CREATE INDEX "products_user_id_index" on "products" ("user_id");

CREATE INDEX "transactions_user_id_debtor_id_index" on "transactions" ("user_id", "debtor_id");

CREATE INDEX "sales_user_id_debtor_id_index" on "sales" ("user_id", "debtor_id");

CREATE INDEX "sale_items_product_id_index" on "sale_items" ("product_id");

CREATE INDEX "cache_expiration_index" on "cache" ("expiration");

CREATE INDEX "cache_locks_expiration_index" on "cache_locks" ("expiration");

CREATE INDEX "jobs_queue_index" on "jobs" ("queue");

CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs" ("uuid");

CREATE INDEX "stock_history_user_id_index" on "stock_history" ("user_id");

CREATE INDEX "stock_movements_product_id_index" on "stock_movements" ("product_id");

CREATE INDEX "stock_movements_user_id_index" on "stock_movements" ("user_id");

CREATE UNIQUE INDEX "debtors_user_password_fp_unique" on "debtors" ("user_id", "password_fingerprint");

-- ==============================================================
-- Browly: tambahan database untuk fitur KEUANGAN (bagi hasil, dompet, penarikan, setoran).
-- Jalankan di Neon SQL Editor SETELAH skema lama (browly_neon_skema.sql) sudah ada.
-- Jalankan sekali saja. Data lama tidak berubah (saldo awal 0, kolom komisi 0).
-- ==============================================================

-- 2026_11_26_000001_add_keuangan_columns
alter table "users" add column "saldo" bigint not null default '0';
alter table "bookings" add column "komisi_persen" decimal(5, 2) not null default '0';
alter table "bookings" add column "komisi_nominal" integer not null default '0';
alter table "bookings" add column "pendapatan_pemilik" integer not null default '0';
alter table "bookings" add column "dana_diselesaikan_at" timestamp(0) without time zone null;

-- 2026_11_26_000002_create_mutasi_saldos_table
create table "mutasi_saldos" ("id" bigserial not null primary key, "user_id" bigint not null, "booking_id" bigint null, "tipe" varchar(30) not null, "jumlah" bigint not null, "saldo_setelah" bigint not null, "keterangan" varchar(255) not null, "referensi" varchar(40) null, "created_at" timestamp(0) without time zone null, "updated_at" timestamp(0) without time zone null);
alter table "mutasi_saldos" add constraint "mutasi_saldos_user_id_foreign" foreign key ("user_id") references "users" ("id") on delete cascade;
alter table "mutasi_saldos" add constraint "mutasi_saldos_booking_id_foreign" foreign key ("booking_id") references "bookings" ("id") on delete set null;
create index "mutasi_saldos_user_id_created_at_index" on "mutasi_saldos" ("user_id", "created_at");

-- 2026_11_26_000003_create_penarikans_table
create table "penarikans" ("id" bigserial not null primary key, "kode" varchar(20) not null, "user_id" bigint not null, "jumlah" bigint not null, "tipe_tujuan" varchar(10) not null, "nama_tujuan" varchar(40) not null, "nomor_tujuan" varchar(40) not null, "atas_nama" varchar(80) not null, "status" varchar(15) not null default 'MENUNGGU', "no_referensi" varchar(60) null, "catatan_admin" text null, "diproses_oleh" bigint null, "diproses_at" timestamp(0) without time zone null, "created_at" timestamp(0) without time zone null, "updated_at" timestamp(0) without time zone null);
alter table "penarikans" add constraint "penarikans_user_id_foreign" foreign key ("user_id") references "users" ("id") on delete cascade;
alter table "penarikans" add constraint "penarikans_diproses_oleh_foreign" foreign key ("diproses_oleh") references "users" ("id") on delete set null;
create index "penarikans_status_created_at_index" on "penarikans" ("status", "created_at");
alter table "penarikans" add constraint "penarikans_kode_unique" unique ("kode");

-- 2026_11_26_000004_create_setorans_table
create table "setorans" ("id" bigserial not null primary key, "kode" varchar(20) not null, "user_id" bigint not null, "jumlah" bigint not null, "metode" varchar(10) not null, "status" varchar(20) not null default 'MENUNGGU_PEMBAYARAN', "bank_pengirim" varchar(40) null, "nama_pengirim" varchar(80) null, "no_referensi" varchar(60) null, "catatan" text null, "catatan_admin" text null, "diproses_oleh" bigint null, "diproses_at" timestamp(0) without time zone null, "created_at" timestamp(0) without time zone null, "updated_at" timestamp(0) without time zone null);
alter table "setorans" add constraint "setorans_user_id_foreign" foreign key ("user_id") references "users" ("id") on delete cascade;
alter table "setorans" add constraint "setorans_diproses_oleh_foreign" foreign key ("diproses_oleh") references "users" ("id") on delete set null;
create index "setorans_status_created_at_index" on "setorans" ("status", "created_at");
alter table "setorans" add constraint "setorans_kode_unique" unique ("kode");

-- Catatan migrasi Laravel (agar `php artisan migrate` tidak mengulang)
INSERT INTO migrations (migration, batch) VALUES ('2026_11_26_000001_add_keuangan_columns', (SELECT COALESCE(MAX(batch), 0) + 1 FROM migrations));
INSERT INTO migrations (migration, batch) VALUES ('2026_11_26_000002_create_mutasi_saldos_table', (SELECT COALESCE(MAX(batch), 0) + 1 FROM migrations));
INSERT INTO migrations (migration, batch) VALUES ('2026_11_26_000003_create_penarikans_table', (SELECT COALESCE(MAX(batch), 0) + 1 FROM migrations));
INSERT INTO migrations (migration, batch) VALUES ('2026_11_26_000004_create_setorans_table', (SELECT COALESCE(MAX(batch), 0) + 1 FROM migrations));

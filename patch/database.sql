-- NEW DATABASE
CREATE DATABASE podio_sync_update;

-- NEW SCHEMA
CREATE SCHEMA backbone;

-- TABLE USERS
CREATE TABLE users (
   id serial,
   name varchar(40),
   email varchar(100),
   password varchar(200),
   phone_number varchar(40),
   creation_date timestamp DEFAULT NOW(),
   permissions_role int
);

  -- Foreign Key for permssions_role

-- TABLE ROLE FOR USERS
CREATE TABLE role (
      id serial,
      name varchar(40),
      permissions jsonb
);
INSERT INTO backbone.role (name)  VALUES ('Administrator'), ('Basic'), ('Viewer');



-- Trigger for Listen/Notify New sensor
DROP TRIGGER new_sensor_config_trigger ON vigiedb.sensor_config;

CREATE OR REPLACE FUNCTION vigiedb.listener_new_sensor_config_trigger() RETURNS trigger AS $$
DECLARE
BEGIN
PERFORM ( with payload(sensor_id, sensor_enable) as
        ( select NEW.sensor_id::text AS sensor_id,  NEW.sensor_enable::text AS sensor_enable)
          select pg_notify('listener_new_sensor_config_trigger',row_to_json(payload)::text)
          from payload
        );
RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER new_sensor_config_trigger
    AFTER INSERT
    ON vigiedb.sensor_config
    FOR EACH ROW
 EXECUTE PROCEDURE vigiedb.listener_new_sensor_config_trigger('listener_new_sensor_config_trigger');


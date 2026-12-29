CREATE TABLE person (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

INSERT INTO person (name) VALUES
    ('Anna (PostgreSQL)'),
    ('Ivan (PostgreSQL)');

create table autor (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre varchar(50) not null,
    nacionalidad varchar(50) not null
);

create table libro (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titulo varchar(40) not null,
    anyo integer not null,
    autor_id INTEGER NOT NULL,
    FOREIGN KEY (autor_id) REFERENCES autor(id)
);
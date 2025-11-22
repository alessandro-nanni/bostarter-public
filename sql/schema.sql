drop database if exists bostarter;
create database bostarter;
use bostarter;

create table utente
(
    email        varchar(255) primary key,
    password     varchar(255) not null,
    nickname     varchar(100) not null,
    nome         varchar(100) not null,
    cognome      varchar(100) not null,
    annoNascita  int          not null,
    luogoNascita varchar(100) not null
);

create table creator
(
    email        varchar(255) primary key,
    affidabilita double,
    nrProgetti   int not null default 0,

    foreign key (email) references utente (email)
        on update cascade
        on delete cascade
);

create table amministratore
(
    email  varchar(255) primary key,
    codice int not null,

    foreign key (email) references utente (email)
        on update cascade
        on delete cascade
);

create table progetto
(
    nome            varchar(200) primary key,
    dataInserimento date                      default (current_date),
    dataLimite      date,
    descrizione     varchar(1023),
    budget          double,
    stato           enum ('aperto', 'chiuso') default 'aperto',
    emailCreator    varchar(255),
    tipo            enum ('hardware', 'software'),

    foreign key (emailCreator) references creator (email)
        on update cascade
        on delete cascade
);

create table foto
(
    id           int auto_increment primary key,
    url          longblob not null,
    nomeProgetto varchar(200),
    foreign key (nomeProgetto) references progetto (nome)
        on update cascade
        on delete cascade
);

create table finanziamento
(
    emailUtente  varchar(255),
    data         datetime,
    nomeProgetto varchar(200),
    importo      double,
    codiceReward int,
    primary key (emailUtente, data, nomeProgetto),

    foreign key (emailUtente) references utente (email),
    foreign key (nomeProgetto) references progetto (nome)
        on update cascade
        on delete cascade

);

create table reward
(
    descrizione  varchar(1023),
    codice       int auto_increment primary key,
    url          longblob not null,
    nomeProgetto varchar(200),

    foreign key (nomeProgetto) references progetto (nome)
        on update cascade
        on delete cascade
);


create table competenza
(
    nome       varchar(255) primary key,
    emailAdmin varchar(255),

    foreign key (emailAdmin) references amministratore (email)
);

create table skill
(
    id             int auto_increment primary key,
    livello        int check (livello between 0 and 5),
    nomeCompetenza varchar(255),

    foreign key (nomeCompetenza) references competenza (nome)
);


create table skillUtenti
(
    emailUtente varchar(255),
    idSkill     int,

    primary key (emailUtente, idSkill),

    foreign key (emailUtente) references utente (email),
    foreign key (idSkill) references skill (id)
);

create table componente
(
    nome         varchar(255),
    prezzo       double,
    descrizione  varchar(511),
    quantita     int check (quantita > 0),
    nomeProgetto varchar(200),

    primary key (nome, nomeProgetto),
    foreign key (nomeProgetto) references progetto (nome)
        on update cascade
        on delete cascade
);

create table commento
(
    id            int auto_increment primary key,
    dataCommento  datetime,
    testo         varchar(511),
    nomeProgetto  varchar(200),
    emailUtente   varchar(255),
    testoRisposta VARCHAR(511) DEFAULT NULL,

    foreign key (nomeProgetto) references progetto (nome)
        on update cascade
        on delete cascade,
    foreign key (emailUtente) references utente (email)

);

create table profilo
(
    id   int auto_increment primary key,
    nome varchar(255)
);

create table skillDomandate
(
    idProfilo int,
    idSkill   int,

    primary key (idProfilo, idSkill),

    foreign key (idProfilo) references profilo (id),
    foreign key (idSkill) references skill (id)
);

create table candidatura
(
    emailUtente varchar(255),
    idProfilo   int,
    stato enum ('accettata', 'rifiutata', 'in attesa') default 'in attesa',

    primary key (emailUtente, idProfilo),

    foreign key (emailUtente) references utente (email),
    foreign key (idProfilo) references profilo (id)
);

create table profiliRichiesti
(
    nomeProgettoSoftware varchar(200),
    idProfilo            int,

    primary key (nomeProgettoSoftware, idProfilo),

    foreign key (idProfilo) references profilo (id),
    foreign key (nomeProgettoSoftware) references progetto (nome)
        on update cascade
        on delete cascade

)
/*==============================================================*/
/* Nom de SGBD :  MySQL 5.0                                     */
/* Date de création :  02/01/2026 15:24:55                      */
/*==============================================================*/


drop table if exists CLASSE;

drop table if exists ELEVE;

/*==============================================================*/
/* Table : CLASSE                                               */
/*==============================================================*/
create table CLASSE
(
   CODECLASSE           varchar(25) not null,
   LIBELLLECLASSE       varchar(50),
   NBREPLACESCLASSE     int,
   NBREELEVESCLASSE     int,
   primary key (CODECLASSE)
);

/*==============================================================*/
/* Table : ELEVE                                                */
/*==============================================================*/
create table ELEVE
(
   MATRICULEELEVE       varchar(25) not null,
   CODECLASSE           varchar(25) not null,
   NOMPRENOMELEVE       varchar(50),
   DATENAISSELEVE       date,
   TELEPHONEELEVE       varchar(25),
   primary key (MATRICULEELEVE)
);

alter table ELEVE add constraint FK_APPARTENIR foreign key (CODECLASSE)
      references CLASSE (CODECLASSE) on delete restrict on update restrict;


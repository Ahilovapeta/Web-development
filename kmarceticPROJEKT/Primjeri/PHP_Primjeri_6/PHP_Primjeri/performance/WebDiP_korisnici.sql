CREATE TABLE POLAZNICI (
		maticni_broj CHAR(10) NOT NULL,
		prezime CHAR(25) NOT NULL,
		ime CHAR(25) NOT NULL,
		lozinka CHAR(20) NOT NULL,
		email_adresa CHAR(40) NOT NULL,
		datum_kreiranja datetime NOT NULL,
		datum_promjene datetime NOT NULL,
		PRIMARY KEY (maticni_broj),
		INDEX prezime_ime (prezime, ime)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO POLAZNICI (maticni_broj, ime, prezime, lozinka, email_adresa, datum_kreiranja, datum_promjene) VALUES ("00001/02-R", "James", "Dean", "123456", "jdean@foi.hr", now(), now());
INSERT INTO POLAZNICI (maticni_broj, ime, prezime, lozinka, email_adresa, datum_kreiranja, datum_promjene) VALUES ("00002/02-R", "Peter", "Green", "123456", "pgreen@foi.hr", now(), now());
INSERT INTO POLAZNICI (maticni_broj, ime, prezime, lozinka, email_adresa, datum_kreiranja, datum_promjene) VALUES ("00003/02-R", "Tom", "Jones", "123456", "tjones@foi.hr", now(), now());
INSERT INTO POLAZNICI (maticni_broj, ime, prezime, lozinka, email_adresa, datum_kreiranja, datum_promjene) VALUES ("00004/02-R", "Janica", "Kostelic", "123456", "janica@foi.hr", now(), now());
INSERT INTO POLAZNICI (maticni_broj, ime, prezime, lozinka, email_adresa, datum_kreiranja, datum_promjene) VALUES ("00005/02-R", "John", "Lennon", "123456", "john@foi.hr", now(), now());
INSERT INTO POLAZNICI (maticni_broj, ime, prezime, lozinka, email_adresa, datum_kreiranja, datum_promjene) VALUES ("00006/02-R", "Paul", "McCartney", "123456", "paul@foi.hr", now(), now());
INSERT INTO POLAZNICI (maticni_broj, ime, prezime, lozinka, email_adresa, datum_kreiranja, datum_promjene) VALUES ("00007/02-R", "George", "Harrison", "123456", "george@foi.hr", now(), now());
INSERT INTO POLAZNICI (maticni_broj, ime, prezime, lozinka, email_adresa, datum_kreiranja, datum_promjene) VALUES ("00008/02-R", "Ringo", "Star", "123456", "ringo@foi.hr", now(), now());
INSERT INTO POLAZNICI (maticni_broj, ime, prezime, lozinka, email_adresa, datum_kreiranja, datum_promjene) VALUES ("00009/02-R", "Janis", "Joplin", "123456", "janis@foi.hr", now(), now());
INSERT INTO POLAZNICI (maticni_broj, ime, prezime, lozinka, email_adresa, datum_kreiranja, datum_promjene) VALUES ("00010/02-R", "Jennifer", "Lopez", "123456", "jlo@foi.hr", now(), now());

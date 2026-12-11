<?php
class Oprema
{
    private PDO $db;
    private string $tabela = 'oprema';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // SELECT: vraća svu opremu, sortiranu po nazivu.
    public function dohvatiSvuOpremu(): array
    {
        $sql = "SELECT * FROM {$this->tabela} ORDER BY naziv ASC";
        $upit = $this->db->prepare($sql);
        $upit->execute();
        return $upit->fetchAll();
    }

    // SELECT: pronalazi jedan uređaj prema ID-u.
    public function dohvatiOpremu(int $id): ?array
    {
        $upit = $this->db->prepare("SELECT * FROM {$this->tabela} WHERE id = :id");
        $upit->execute(['id' => $id]);
        $rezultat = $upit->fetch();
        return $rezultat ?: null;
    }

    // INSERT: dodaje novi uređaj.
    public function dodajOpremu(array $podaci): bool
    {
        $sql = "INSERT INTO {$this->tabela}
                (naziv, kategorija, proizvodjac, model, serijski_broj, cena, kolicina)
                VALUES (:naziv, :kategorija, :proizvodjac, :model, :serijski_broj, :cena, :kolicina)";
        $upit = $this->db->prepare($sql);
        return $upit->execute($podaci);
    }

    // UPDATE: menja podatke postojećeg uređaja.
    public function izmeniOpremu(int $id, array $podaci): bool
    {
        $sql = "UPDATE {$this->tabela}
                SET naziv = :naziv, kategorija = :kategorija,
                    proizvodjac = :proizvodjac, model = :model,
                    serijski_broj = :serijski_broj, cena = :cena,
                    kolicina = :kolicina
                WHERE id = :id";
        $podaci['id'] = $id;
        $upit = $this->db->prepare($sql);
        return $upit->execute($podaci);
    }

    // DELETE: briše uređaj iz evidencije.
    public function obrisiOpremu(int $id): bool
    {
        $upit = $this->db->prepare("DELETE FROM {$this->tabela} WHERE id = :id");
        return $upit->execute(['id' => $id]);
    }

    // Transakcija: evidentira uređaj i upisuje događaj u istoriju.
    public function dodajSaIstorijom(array $podaci): bool
    {
        try {
            $this->db->beginTransaction();

            $this->dodajOpremu($podaci);
            $noviId = (int)$this->db->lastInsertId();

            $istorija = $this->db->prepare(
                "INSERT INTO istorija (oprema_id, opis) VALUES (:oprema_id, :opis)"
            );
            $istorija->execute([
                'oprema_id' => $noviId,
                'opis' => 'Dodata nova oprema: ' . $podaci['naziv']
            ]);

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    public function ukupnaVrednost(): float
    {
        $upit = $this->db->prepare(
            "SELECT COALESCE(SUM(cena * kolicina), 0) FROM {$this->tabela}"
        );
        $upit->execute();
        return (float)$upit->fetchColumn();
    }

    public function brojUredjaja(): int
    {
        $upit = $this->db->prepare("SELECT COALESCE(SUM(kolicina), 0) FROM {$this->tabela}");
        $upit->execute();
        return (int)$upit->fetchColumn();
    }
}

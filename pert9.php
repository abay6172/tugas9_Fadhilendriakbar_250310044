
<?php

interface DapatDipinjam {
    public function pinjam(): void;
    public function kembalikan(): void;
    public function getStatusPeminjaman(): string;
}

trait MencatatAktivitas {

    private array $riwayatAktivitas = [];

    public function catatAktivitas(string $aktivitas): void {
        $this->riwayatAktivitas[] = $aktivitas;
    }

    public function tampilkanRiwayatAktivitas(): void {
        echo "<h4>Riwayat Aktivitas</h4>";

        if (empty($this->riwayatAktivitas)) {
            echo "Belum ada aktivitas.";
        } else {
            echo "<ul>";

            foreach ($this->riwayatAktivitas as $aktivitas) {
                echo "<li>" . htmlspecialchars($aktivitas) . "</li>";
            }

            echo "</ul>";
        }
    }
}

abstract class KoleksiPerpustakaan {

    protected string $judul;
    protected int $tahunTerbit;

    public function __construct(string $judul, int $tahunTerbit) {
        $this->judul = $judul;
        $this->tahunTerbit = $tahunTerbit;
    }

    abstract public function tampilkanInformasi(): void;
}

class Buku extends KoleksiPerpustakaan implements DapatDipinjam {

    use MencatatAktivitas;

    private bool $sedangDipinjam = false;

    public function tampilkanInformasi(): void {
        echo "<h3>Informasi Buku</h3>";
        echo "Judul: $this->judul<br>";
        echo "Tahun Terbit: $this->tahunTerbit<br>";
    }

    public function pinjam(): void {
        if ($this->sedangDipinjam) {
            throw new LogicException("Buku sedang dipinjam.");
        }

        $this->sedangDipinjam = true;
        $this->catatAktivitas("Buku dipinjam");
    }

    public function kembalikan(): void {
        $this->sedangDipinjam = false;
        $this->catatAktivitas("Buku dikembalikan");
    }

    public function getStatusPeminjaman(): string {
        return $this->sedangDipinjam ? "Dipinjam" : "Tersedia";
    }
}

class Majalah extends KoleksiPerpustakaan {

    use MencatatAktivitas;

    public function tampilkanInformasi(): void {
        echo "<h3>Informasi Majalah</h3>";
        echo "Judul: $this->judul<br>";
        echo "Tahun Terbit: $this->tahunTerbit<br>";
    }

    public function baca(): void {
        $this->catatAktivitas("Majalah dibaca di tempat");
    }
}

$buku1 = new Buku("Laskar Pelangi", 2005);
$majalah1 = new Majalah("Teknologi Indonesia", 2025);

$buku1->pinjam();
$buku1->kembalikan();

$majalah1->baca();

echo "<h4>SISTEM INFORMASI PERPUSTAKAAN</h4>";

$buku1->tampilkanInformasi();
echo "Status: " . $buku1->getStatusPeminjaman();
$buku1->tampilkanRiwayatAktivitas();

$majalah1->tampilkanInformasi();
$majalah1->tampilkanRiwayatAktivitas();

?>

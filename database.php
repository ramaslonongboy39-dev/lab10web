
<?php
class Database
{
    private $koneksi;

    public function __construct()
    {
        $this->koneksi = new mysqli(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME
        );

        if ($this->koneksi->connect_error) {
            die("Koneksi database gagal: " . $this->koneksi->connect_error);
        }

        $this->koneksi->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->koneksi->query($sql);
    }

    public function getAllUsers()
    {
        return $this->query("SELECT * FROM users ORDER BY id DESC");
    }

    public function getUserById($id)
    {
        $stmt = $this->koneksi->prepare(
            "SELECT * FROM users WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->koneksi->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nama, $email);

        return $stmt->execute();
    }

    public function updateUser($id, $nama, $email)
    {
        $stmt = $this->koneksi->prepare(
            "UPDATE users SET nama = ?, email = ? WHERE id = ?"
        );
        $stmt->bind_param("ssi", $nama, $email, $id);

        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->koneksi->prepare(
            "DELETE FROM users WHERE id = ?"
        );
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    public function close()
    {
        $this->koneksi->close();
    }
}
?>


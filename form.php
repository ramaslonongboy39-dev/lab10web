
<?php
class Form
{
    private $fields = [];

    public function tambahField($nama, $label, $tipe = "text", $nilai = "")
    {
        $this->fields[] = [
            "nama" => $nama,
            "label" => $label,
            "tipe" => $tipe,
            "nilai" => $nilai
        ];
    }

    public function tampilkanForm()
    {
        foreach ($this->fields as $field) {
            $nama = htmlspecialchars($field["nama"]);
            $label = htmlspecialchars($field["label"]);
            $nilai = htmlspecialchars($field["nilai"]);

            echo '<div class="form-group">';
            echo '<label>' . $label . '</label>';

            if ($field["tipe"] == "textarea") {
                echo '<textarea name="' . $nama . '" required>' . $nilai . '</textarea>';
            } else {
                echo '<input type="' . htmlspecialchars($field["tipe"]) . '" name="' . $nama . '" value="' . $nilai . '" required>';
            }

            echo '</div>';
        }

        echo '<button type="submit" class="btn">Simpan Data</button>';
    }
}
?>

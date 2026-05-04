<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aplikasi XOR</title>

<style>
    body {
        font-family: system-ui, sans-serif;
        background: #f5f6f8;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .container {
        background: #fff;
        width: 420px;
        padding: 24px;
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
    }

    h2 {
        font-size: 18px;
        margin-bottom: 18px;
    }

    label {
        font-size: 13px;
        color: #555;
    }

    input, select {
        width: 100%;
        padding: 9px;
        margin: 6px 0 14px;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    input:focus, select:focus {
        outline: none;
        border-color: #4a90e2;
    }

    button {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 6px;
        background: #4a90e2;
        color: white;
        cursor: pointer;
    }

    button:hover {
        background: #3b7dc4;
    }

    .hasil {
        margin-top: 15px;
        background: #fafafa;
        padding: 12px;
        border-radius: 6px;
        font-family: monospace;
        border: 1px solid #eee;
        word-break: break-all;
    }
</style>
</head>

<body>

<div class="container">
    <h2>Aplikasi Enkripsi & Dekripsi XOR</h2>

    <form method="POST">

        <label>Pesan</label>
        <input type="text" name="pesan"
            value="<?php echo isset($_POST['pesan']) ? htmlspecialchars($_POST['pesan']) : ''; ?>"
            required>

        <label>Kata Kunci</label>
        <input type="text" name="key"
            value="<?php echo isset($_POST['key']) ? htmlspecialchars($_POST['key']) : ''; ?>"
            required>

        <label>Aksi</label>
        <select name="aksi">
            <option value="encrypt" <?php if(isset($_POST['aksi']) && $_POST['aksi']=='encrypt') echo 'selected'; ?>>
                Enkripsi (Plain ->Cipher)
            </option>
            <option value="decrypt" <?php if(isset($_POST['aksi']) && $_POST['aksi']=='decrypt') echo 'selected'; ?>>
                Dekripsi
            </option>
        </select>

        <button type="submit">Proses</button>
    </form>

    <div class="hasil">
    <?php
    function xorCipher($text, $key) {
        $out = '';
        for ($i = 0; $i < strlen($text); $i++) {
            $out .= chr(ord($text[$i]) ^ ord($key[$i % strlen($key)]));
        }
        return $out;
    }

    function toHex($str) {
        $hex = '';
        for ($i = 0; $i < strlen($str); $i++) {
            $hex .= str_pad(dechex(ord($str[$i])), 2, '0', STR_PAD_LEFT);
        }
        return $hex;
    }

    function fromHex($hex) {
        $str = '';
        for ($i = 0; $i < strlen($hex); $i += 2) {
            $str .= chr(hexdec(substr($hex, $i, 2)));
        }
        return $str;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $pesan = $_POST['pesan'];
        $key = $_POST['key'];
        $aksi = $_POST['aksi'];

        if ($aksi == "encrypt") {
            echo toHex(xorCipher($pesan, $key));
        } else {
            echo xorCipher(fromHex($pesan), $key);
        }
    } else {
        echo "Belum ada proses";
    }
    ?>
    </div>

</div>

</body>
</html>
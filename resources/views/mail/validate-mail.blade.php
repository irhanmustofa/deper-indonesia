<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
            color: black
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        /* .notification {
            text-align: center;
        } */

        .notification h2 {
            color: #333;
        }

        .notification p {
            color: #666;
            margin-bottom: 10px;
        }

        .notification p:last-child {
            margin-bottom: 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 10px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background-color: #0056b3;
            color: #fff;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        a {
            text-decoration: none;
            color: #fff;
        }

        .logo {
            float: right;
            margin-left: 20px;

            img {
                margin-left: auto;
            }

        }

        .clear {
            clear: both;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="notification">
            <div class="logo">
                <img src="https://deperindonesia.com/logonew.png" width="20%" alt="Logo"
                    style="display: block; margin-left: 0; margin-right: auto;">

            </div>
            <h2>Produk Sudah Divalidasi</h2>
            <div class="clear"></div>
            {{-- <h2>{{ $data['no_serial_controller'] }}</h2> --}}
            <p>Hi {{ $data['nama_pembeli'] }}</p>
            <p>
                Selamat produk anda sudah divalidasi, silahkan mengunduh sertifikat produk anda pada lampiran file.
            </p>
            <br><br>
            <p>
                Nomor Serial Controller : {{ $data['no_serial_controller'] }}
            </p>
            <p>
                Nomor Serial Motor : {{ $data['no_serial_motor'] }}
            </p>
        </div>
    </div>
</body>

</html>
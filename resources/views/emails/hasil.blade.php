<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Kelayakan Bantuan Sosial</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f3f4f6;
            font-family: Arial, Helvetica, sans-serif;
        }

        .email-wrapper {
            width: 100%;
            padding: 40px 15px;
        }

        .email-card {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
        }

        .email-header {
            background: #111;
            color: #ffffff;
            padding: 24px 30px;
            text-align: center;
        }

        .email-header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }

        .email-body {
            padding: 30px;
            color: #374151;
            font-size: 14px;
            line-height: 1.7;
        }

        .result-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 22px;
            text-align: center;
            margin: 20px 0;
        }

        .result-label {
            font-size: 12px;
            text-transform: uppercase;
            color: #6b7280;
            letter-spacing: .5px;
            margin-bottom: 8px;
        }

        .result-badge {
            display: inline-block;
            background: #111;
            color: #ffffff;
            padding: 10px 30px;
            border-radius: 999px;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .result-desc {
            font-size: 14px;
            color: #6b7280;
        }

        .bantuan-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 14px;
            padding: 18px;
            margin-top: 25px;
        }

        .bantuan-box strong {
            display: block;
            margin-bottom: 6px;
            color: #166534;
        }

        .bantuan-box span {
            font-size: 16px;
            font-weight: bold;
            color: #14532d;
        }

        .email-footer {
            padding: 22px 30px;
            font-size: 12px;
            color: #6b7280;
            background: #f9fafb;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="email-wrapper">

    <div class="email-card">

        <!-- HEADER -->
        <div class="email-header">
            <h2>📊 Hasil Kelayakan Bantuan Sosial</h2>
        </div>

        <!-- BODY -->
        <div class="email-body">
            <p>
                Berdasarkan hasil analisis menggunakan
                <strong>Sistem Pakar Metode Forward Chaining</strong>,
                diperoleh hasil sebagai berikut:
            </p>

            <!-- HASIL -->
            <div class="result-box">
                <div class="result-label">Status Kelayakan</div>

                <div class="result-badge">
                    {{ $kategori->kode }} - {{ $kategori->nama }}
                </div>

                <div class="result-desc">
                    {{ $kategori->deskripsi }}
                </div>
            </div>

            <!-- BANTUAN -->
            <div class="bantuan-box">
                <strong>Bantuan yang diterima:</strong>
                <span>{{ $kategori->bantuan }}</span>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="email-footer">
            Email ini dikirim secara otomatis oleh<br>
            <strong>Sistem Pakar Kelayakan Bantuan Sosial</strong>
        </div>

    </div>

</div>

</body>
</html>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Article</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">

    <style>
      .form-control {
        border: 2px solid #ff4a17;
        border-radius: 8px;
      }

      .form-control:focus {
        border-color: #e04314;
        box-shadow: 0 0 0 0.2rem rgba(255, 74, 23, 0.25);
      }

      .btn-custom {
        background-color: #ff4a17;
        border: none;
        color: white;
      }

      .btn-custom:hover {
        background-color: #e04314;
      }
    </style>

  </head>
  <body style="font-family: 'Poppins', sans-serif;">

    {{-- Judul Pages --}}
    <div class="container">
      <h1 style="
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        margin-top: 100px;
        text-align: center;
        color: #ff4a17;
      ">
        Bagikan Tulisan dan Pengalaman Bersama FoodShare
      </h1>
    </div>

    {{-- Container Form Input --}}
    <div class="container mt-5", style="max-width: 900px:">
        <form class="row g-4" action="{{ route ('article.store') }}" method="POST" enctype="multipart/form-data">
            @csrf 

            {{-- Input Title --}}
            <div class="col-12">
                <label for="title" class="form-label" style="font-weight: 700;">Judul Artikel</label>
                <input type="text" class="form-control" id="title" name="title" placeholder="Tulis judul artikel di sini...">
            </div>

            {{-- Input Content --}}
            <div class="col-12">
                <label for="content" class="form-label" style="font-weight: 700;">Isi Artikel</label>
                <textarea class="form-control" id="content" name="content" rows="20" placeholder="Tulis isi artikel di sini..." style="resize: vertical;"></textarea>
            </div>

            {{-- Input Youtube URL --}}
            <div class="col-12">
                <label for="video_url" class="form-label" style="font-weight: 700;">Url Youtube</label>
                <input type="text" class="form-control" id="video_url" name="video_url" placeholder="Masukkan URL Youtube di sini...">
            </div>

            {{-- Input Image --}}
            <div class="col-12">
                <label for="image" class="form-label" style="font-weight: 700;">Upload Gambar</label>
                <input class="form-control" type="file" id="image" name="image" accept="image/*">
            </div>
            
            {{-- Button Submit --}}
            <div class="col-12 d-flex justify-content-center mt-4">
                <button type="submit" class="btn btn-custom px-5 py-2">Submit</button>
            </div>

        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  </body>
</html>

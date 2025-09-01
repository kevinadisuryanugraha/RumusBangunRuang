<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumus Bangun Ruang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <div class="container mt-5">
        <div class="row justify-content-center">

            <h1 class="text-center">Belajar Membuat Rumus Menggunakan Laravel Controller</h1>
            <span class="text-center mb-3" style="font-style: italic">By KevinStudioCode</span>

            <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card shadow rounded h-100">
                    <div class="card-body">
                        <h5 class="card-title">Ini Rumus Kubus</h5>

                        <form class="row g-3" action="{{ route('rumus.kubus') }}" method="post">
                            @csrf
                            <div class="input-group mb-3">
                                <input type="number" name="angka1" class="form-control" placeholder="masukkan angka"
                                    aria-label="masukkan angka">
                            </div>
                            <div class="input-group mb-3">
                                <input type="number" name="angka2" class="form-control" placeholder="masukkan angka"
                                    aria-label="masukkan angka">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary mb-3">Submit</button>
                            </div>
                        </form>

                        @if (isset($hasilKubus))
                            <h4>Hasil Volume: {{ $hasilKubus['volume'] }}</h4>
                            <h4>Hasil Luas: {{ $hasilKubus['luas'] }}</h4>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card shadow rounded h-100">
                    <div class="card-body">
                        <h5 class="card-title">Ini Balok Kubus</h5>

                        <form class="row g-3" action="{{ route('rumus.balok') }}" method="post">
                            @csrf
                            <div class="input-group mb-3">
                                <input type="number" name="angka1" class="form-control" placeholder="masukkan angka"
                                    aria-label="masukkan angka">
                            </div>
                            <div class="input-group mb-3">
                                <input type="number" name="angka2" class="form-control" placeholder="masukkan angka"
                                    aria-label="masukkan angka">
                            </div>
                            <div class="input-group mb-3">
                                <input type="number" name="angka3" class="form-control" placeholder="masukkan angka"
                                    aria-label="masukkan angka">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary mb-3">Submit</button>
                            </div>
                        </form>

                        @if (isset($hasilBalok))
                            <h4>Hasil Volume: {{ $hasilBalok['volume'] }}</h4>
                            <h4>Hasil Luas: {{ $hasilBalok['luas'] }}</h4>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card shadow rounded h-100">
                    <div class="card-body">
                        <h5 class="card-title">Ini Limas Segi Empat</h5>

                        <form class="row g-3" action="{{ route('rumus.limassegiempat') }}" method="post">
                            @csrf
                            <div class="input-group mb-3">
                                <input type="number" name="angka1" class="form-control" placeholder="masukkan angka"
                                    aria-label="masukkan angka">
                            </div>
                            <div class="input-group mb-3">
                                <input type="number" name="angka2" class="form-control" placeholder="masukkan angka"
                                    aria-label="masukkan angka">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary mb-3">Submit</button>
                            </div>
                        </form>

                        @if (isset($hasilLimasSegiempat))
                            <h4>Hasil Volume: {{ $hasilLimasSegiempat['volume'] }}</h4>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card shadow rounded h-100">
                    <div class="card-body">
                        <h5 class="card-title">Ini Tabung</h5>

                        <form class="row g-3" action="{{ route('rumus.tabung') }}" method="post">
                            @csrf
                            <div class="input-group mb-3">
                                <input type="number" name="angka1" class="form-control" placeholder="masukkan angka"
                                    aria-label="masukkan angka">
                            </div>
                            <div class="input-group mb-3">
                                <input type="number" name="angka2" class="form-control"
                                    placeholder="masukkan angka" aria-label="masukkan angka">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary mb-3">Submit</button>
                            </div>
                        </form>

                        @if (isset($hasilTabung))
                            <h4>Hasil Volume: {{ $hasilTabung['volume'] }}</h4>
                            <h4>Hasil Luas: {{ $hasilTabung['luas'] }}</h4>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card shadow rounded h-100">
                    <div class="card-body">
                        <h5 class="card-title">Ini Bola</h5>

                        <form class="row g-3" action="{{ route('rumus.bola') }}" method="post">
                            @csrf
                            <div class="input-group mb-3">
                                <input type="number" name="angka1" class="form-control"
                                    placeholder="masukkan angka" aria-label="masukkan angka">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary mb-3">Submit</button>
                            </div>
                        </form>

                        @if (isset($hasilBola))
                            <h4>Hasil Volume: {{ $hasilBola['volume'] }}</h4>
                            <h4>Hasil Luas: {{ $hasilBola['luas'] }}</h4>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>

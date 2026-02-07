<?= $this->include('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-code"></i> <?= $title ?></h1>
</div>

<div class="alert alert-info">
    <i class="fas fa-info-circle"></i> 
    Halaman ini menampilkan hasil test fungsi algoritma PHP dan JavaScript sesuai dengan Technical Test.
    <strong>JavaScript test otomatis dijalankan di console browser (tekan F12)</strong>
</div>

<!-- PHP Algorithms -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5><i class="fab fa-php"></i> Test Algoritma PHP</h5>
    </div>
    <div class="card-body">
        
        <!-- Test 1: Patung -->
        <h5 class="mb-3">1. Menghitung Patung yang Dibutuhkan</h5>
        <p class="text-muted">
            Mengurutkan patung dari kecil ke besar dan menghitung berapa patung yang dibutuhkan untuk mengisi celah.
        </p>
        
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Test Case</th>
                        <th>Input</th>
                        <th>Expected</th>
                        <th>Result</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results['patung'] as $key => $test): ?>
                        <tr>
                            <td><?= ucfirst($key) ?></td>
                            <td><?= json_encode($test['input']) ?></td>
                            <td><span class="badge bg-secondary"><?= $test['expected'] ?></span></td>
                            <td><span class="badge bg-info"><?= $test['result'] ?></span></td>
                            <td>
                                <?php if ($test['status'] == 'PASS'): ?>
                                    <span class="badge bg-success"><i class="fas fa-check"></i> PASS</span>
                                <?php else: ?>
                                    <span class="badge bg-danger"><i class="fas fa-times"></i> FAIL</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <hr class="my-4">

        <!-- Test 2: Hasil Terbesar Pasangan -->
        <h5 class="mb-3">2. Hasil Terbesar dari Pasangan Elemen Berdekatan</h5>
        <p class="text-muted">
            Menghitung hasil perkalian semua pasangan elemen yang berdekatan dan mengembalikan hasil terbesar.
        </p>
        
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Test Case</th>
                        <th>Input</th>
                        <th>Expected</th>
                        <th>Result</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results['pasangan'] as $key => $test): ?>
                        <tr>
                            <td><?= ucfirst($key) ?></td>
                            <td><?= json_encode($test['input']) ?></td>
                            <td><span class="badge bg-secondary"><?= $test['expected'] ?></span></td>
                            <td><span class="badge bg-info"><?= $test['result'] ?></span></td>
                            <td>
                                <?php if ($test['status'] == 'PASS'): ?>
                                    <span class="badge bg-success"><i class="fas fa-check"></i> PASS</span>
                                <?php else: ?>
                                    <span class="badge bg-danger"><i class="fas fa-times"></i> FAIL</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- JavaScript Algorithms -->
<div class="card">
    <div class="card-header bg-warning">
        <h5><i class="fab fa-js"></i> Test Algoritma JavaScript</h5>
    </div>
    <div class="card-body">
        
        <!-- Test 1: Factorial -->
        <h5 class="mb-3">1. Factorial</h5>
        <p class="text-muted">Menghitung factorial dari suatu angka.</p>
        
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Input (N)</th>
                        <th>Expected</th>
                        <th>Result</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>3</td>
                        <td><span class="badge bg-secondary">6</span></td>
                        <td><span class="badge bg-info" id="factorial-3">-</span></td>
                        <td><span class="badge" id="factorial-3-status">-</span></td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td><span class="badge bg-secondary">120</span></td>
                        <td><span class="badge bg-info" id="factorial-5">-</span></td>
                        <td><span class="badge" id="factorial-5-status">-</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <hr class="my-4">

        <!-- Test 2: Konversi Tahun ke Abad -->
        <h5 class="mb-3">2. Konversi Tahun ke Abad</h5>
        <p class="text-muted">Mengkonversi tahun ke abad (Abad 1: tahun 1-100, Abad 2: tahun 101-200, dst).</p>
        
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Input (Tahun)</th>
                        <th>Expected (Abad)</th>
                        <th>Result</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1905</td>
                        <td><span class="badge bg-secondary">20</span></td>
                        <td><span class="badge bg-info" id="abad-1905">-</span></td>
                        <td><span class="badge" id="abad-1905-status">-</span></td>
                    </tr>
                    <tr>
                        <td>1700</td>
                        <td><span class="badge bg-secondary">17</span></td>
                        <td><span class="badge bg-info" id="abad-1700">-</span></td>
                        <td><span class="badge" id="abad-1700-status">-</span></td>
                    </tr>
                    <tr>
                        <td>100</td>
                        <td><span class="badge bg-secondary">1</span></td>
                        <td><span class="badge bg-info" id="abad-100">-</span></td>
                        <td><span class="badge" id="abad-100-status">-</span></td>
                    </tr>
                    <tr>
                        <td>101</td>
                        <td><span class="badge bg-secondary">2</span></td>
                        <td><span class="badge bg-info" id="abad-101">-</span></td>
                        <td><span class="badge" id="abad-101-status">-</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="alert alert-info mt-3">
            <i class="fas fa-terminal"></i> 
            Buka <strong>Console Browser (F12)</strong> untuk melihat detail hasil test JavaScript!
        </div>
    </div>
</div>

<script>
    // Update tampilan hasil test JavaScript
    document.addEventListener('DOMContentLoaded', function() {
        // Test Factorial
        const fact3 = factorial(3);
        const fact5 = factorial(5);
        
        document.getElementById('factorial-3').textContent = fact3;
        document.getElementById('factorial-3-status').textContent = fact3 === 6 ? 'PASS' : 'FAIL';
        document.getElementById('factorial-3-status').classList.add(fact3 === 6 ? 'bg-success' : 'bg-danger');
        
        document.getElementById('factorial-5').textContent = fact5;
        document.getElementById('factorial-5-status').textContent = fact5 === 120 ? 'PASS' : 'FAIL';
        document.getElementById('factorial-5-status').classList.add(fact5 === 120 ? 'bg-success' : 'bg-danger');
        
        // Test Konversi Abad
        const abad1905 = konversiTahunKeAbad(1905);
        const abad1700 = konversiTahunKeAbad(1700);
        const abad100 = konversiTahunKeAbad(100);
        const abad101 = konversiTahunKeAbad(101);
        
        document.getElementById('abad-1905').textContent = abad1905;
        document.getElementById('abad-1905-status').textContent = abad1905 === 20 ? 'PASS' : 'FAIL';
        document.getElementById('abad-1905-status').classList.add(abad1905 === 20 ? 'bg-success' : 'bg-danger');
        
        document.getElementById('abad-1700').textContent = abad1700;
        document.getElementById('abad-1700-status').textContent = abad1700 === 17 ? 'PASS' : 'FAIL';
        document.getElementById('abad-1700-status').classList.add(abad1700 === 17 ? 'bg-success' : 'bg-danger');
        
        document.getElementById('abad-100').textContent = abad100;
        document.getElementById('abad-100-status').textContent = abad100 === 1 ? 'PASS' : 'FAIL';
        document.getElementById('abad-100-status').classList.add(abad100 === 1 ? 'bg-success' : 'bg-danger');
        
        document.getElementById('abad-101').textContent = abad101;
        document.getElementById('abad-101-status').textContent = abad101 === 2 ? 'PASS' : 'FAIL';
        document.getElementById('abad-101-status').classList.add(abad101 === 2 ? 'bg-success' : 'bg-danger');
    });
</script>

<?= $this->include('layout/footer') ?>

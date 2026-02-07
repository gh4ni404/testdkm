            </main>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript Algorithms -->
    <script>
        /**
         * ========================================
         * FUNGSI ALGORITMA JAVASCRIPT - Technical Test
         * ========================================
         */

        /**
         * Algoritma 1: Factorial
         * Menghitung factorial dari suatu angka
         * 
         * @param {number} n - Angka yang akan dihitung factorialnya
         * @returns {number} Hasil factorial
         */
        function factorial(n) {
            if (n === 0 || n === 1) {
                return 1;
            }
            return n * factorial(n - 1);
        }

        /**
         * Algoritma 2: Konversi Tahun ke Abad
         * Mengkonversi tahun ke abad
         * Abad pertama: tahun 1-100
         * Abad kedua: tahun 101-200, dst
         * 
         * @param {number} tahun - Tahun yang akan dikonversi
         * @returns {number} Abad
         */
        function konversiTahunKeAbad(tahun) {
            return Math.ceil(tahun / 100);
        }

        /**
         * Test fungsi JavaScript
         */
        function testAlgoritmaJS() {
            console.log('=== TEST ALGORITMA JAVASCRIPT ===');
            
            // Test Factorial
            console.log('Test Factorial:');
            console.log('factorial(3) =', factorial(3), '(Expected: 6)');
            console.log('factorial(5) =', factorial(5), '(Expected: 120)');
            
            // Test Konversi Tahun ke Abad
            console.log('\nTest Konversi Tahun ke Abad:');
            console.log('konversiTahunKeAbad(1905) =', konversiTahunKeAbad(1905), '(Expected: 20)');
            console.log('konversiTahunKeAbad(1700) =', konversiTahunKeAbad(1700), '(Expected: 17)');
            console.log('konversiTahunKeAbad(100) =', konversiTahunKeAbad(100), '(Expected: 1)');
            console.log('konversiTahunKeAbad(101) =', konversiTahunKeAbad(101), '(Expected: 2)');
        }

        // Auto-run test saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            testAlgoritmaJS();
        });

        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>

    <footer class="text-center py-3 mt-4 border-top">
        <p class="text-muted mb-0">
            &copy; <?= date('Y') ?> Sistem Poliklinik - Technical Test DKM
        </p>
    </footer>
</body>
</html>
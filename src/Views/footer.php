<footer class="bg-[#030303] border-t border-white/[0.03] py-4 fade-in">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="md:flex md:items-center md:justify-between">
            <div class="mb-4 md:mb-0 flex items-center">
                <div
                    class="h-7 w-7 rounded-full bg-gradient-to-br from-[#6D28D9] to-[#8B5CF6] flex items-center justify-center shadow-md shadow-[#6D28D9]/10 mr-2 transition-transform duration-300 hover:rotate-12">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
                <span class="text-lg font-semibold tracking-tight text-white">CryptoPredict</span>
            </div>

            <!-- Liens minimaux -->
            <div class="flex space-x-6 text-sm text-white/50">
                <a href="/privacy-policy" class="hover:text-white transition-colors duration-300 hover:underline">Privacy Policy</a>
                <a href="/terms-of-condition" class="hover:text-white transition-colors duration-300 hover:underline">Terms of Condition</a>

            </div>
        </div>

        <div class="border-t border-white/[0.03] mt-4 pt-3 text-xs text-white/60 text-center">
            © <?= date('Y') ?> CryptoPredict
        </div>
    </div>
</footer>

<script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>
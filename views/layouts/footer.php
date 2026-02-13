<?php
?>
    <footer class="bg-gray-900 text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- Company Info -->
                <div class="col-span-1">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="bg-gradient-to-r from-blue-400 to-purple-500 text-white px-3 py-2 rounded-lg font-bold">
                            <i class="fas fa-piggy-bank mr-2"></i>SAVENBank
                        </div>
                    </div>
                    <p class="text-sm text-gray-400 mb-4">
                        Your trusted partner for secure and easy digital banking in the Philippines.
                    </p>
                    <!-- Social Media Links -->
                    <div class="flex space-x-4">
                        <a href="https://facebook.com" class="hover:text-blue-400 transition duration-200" title="Facebook">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="https://instagram.com" class="hover:text-pink-400 transition duration-200" title="Instagram">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="https://linkedin.com" class="hover:text-blue-400 transition duration-200" title="LinkedIn">
                            <i class="fab fa-linkedin-in text-xl"></i>
                        </a>
                    </div>
                </div>

            <!-- Newsletter Subscription -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg p-6 mb-8">
                <div class="max-w-2xl mx-auto">
                    <h3 class="text-white font-semibold text-lg mb-2">
                        <i class="fas fa-envelope mr-2"></i>Subscribe to Our Newsletter
                    </h3>
                    <p class="text-blue-100 text-sm mb-4">
                        Get the latest updates, tips, and exclusive offers delivered to your inbox.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input 
                            type="email" 
                            placeholder="Enter your email address" 
                            class="flex-1 px-4 py-3 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-300"
                            required
                        >
                        <button class="bg-white text-blue-600 font-semibold px-6 py-3 rounded-lg hover:bg-gray-100 transition duration-200">
                            <i class="fas fa-paper-plane mr-2"></i>Subscribe
                        </button>
                    </div>
                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="border-t border-gray-700 pt-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                    <!-- Copyright -->
                    <div class="text-center md:text-left text-sm text-gray-400">
                        <p>&copy; 2026 SAVEnBank PH. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </div>

    </footer>

    <!-- Back to Top Script -->
    <script>
        const backToTopBtn = document.getElementById('back-to-top');

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.remove('hidden');
                backToTopBtn.classList.add('flex');
            } else {
                backToTopBtn.classList.remove('flex');
                backToTopBtn.classList.add('hidden');
            }
        });
    </script>
</body>
</html>

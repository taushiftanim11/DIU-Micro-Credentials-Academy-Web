```html
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - DIU Micro-Credentials Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6366f1',
                        secondary: '#8b5cf6',
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="index.html" class="flex items-center">
                        <i class="fas fa-graduation-cap text-3xl text-primary mr-2"></i>
                        <span class="text-xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">DIU Micro-Credentials Academy</span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="index.html" class="text-gray-700 hover:text-primary transition">Home</a>
                    <a href="courses.html" class="text-primary font-semibold">Courses</a>
                    <a href="about.html" class="text-gray-700 hover:text-primary transition">About</a>
                    <a href="contact. html" class="text-gray-700 hover:text-primary transition">Contact</a>
                    <a href="#" class="bg-gradient-to-r from-primary to-secondary text-white px-6 py-2 rounded-full hover:shadow-lg transition">Sign In</a>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-gray-700">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="index.html" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded">Home</a>
                <a href="courses.html" class="block px-3 py-2 text-primary font-semibold bg-gray-100 rounded">Courses</a>
                <a href="about. html" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded">About</a>
                <a href="contact.html" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded">Contact</a>
                <a href="#" class="block px-3 py-2 text-primary font-semibold">Sign In</a>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="pt-24 pb-12 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-4">Explore Our Courses</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Discover the perfect course to advance your career and achieve your goals</p>
        </div>
    </section>

    <!-- Search and Filter Section -->
    <section class="py-8 bg-white shadow-md sticky top-16 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-4">
                <!-- Search Bar -->
                <div class="flex-1 relative">
                    <input type="text" placeholder="Search courses..." class="w-full px-6 py-3 pl-12 rounded-full border-2 border-gray-200 focus:border-primary focus:outline-none">
                    <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>
                </div>
                <!-- Sort Dropdown -->
                <select class="px-6 py-3 rounded-full border-2 border-gray-200 focus:border-primary focus:outline-none bg-white">
                    <option>Most Popular</option>
                    <option>Newest</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                    <option>Highest Rated</option>
                </select>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <!-- Sidebar Filters -->
                <div class="md:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-lg sticky top-40">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Filters</h3>
                        
                        <!-- Category Filter -->
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Category</h4>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" class="mr-2 rounded text-primary">
                                    <span class="text-gray-600">Development</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="mr-2 rounded text-primary">
                                    <span class="text-gray-600">Data Science</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="mr-2 rounded text-primary">
                                    <span class="text-gray-600">Design</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="mr-2 rounded text-primary">
                                    <span class="text-gray-600">Business</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="mr-2 rounded text-primary">
                                    <span class="text-gray-600">Marketing</span>
                                </label>
                            </div>
                        </div>

                        <!-- Price Filter -->
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Price</h4>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="radio" name="price" class="mr-2 text-primary">
                                    <span class="text-gray-600">All Prices</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="price" class="mr-2 text-primary">
                                    <span class="text-gray-600">Free</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="price" class="mr-2 text-primary">
                                    <span class="text-gray-600">Paid</span>
                                </label>
                            </div>
                        </div>

                        <!-- Rating Filter -->
                        <div class="mb-6">
                            <h4 class="font-semibold text-gray-700 mb-3">Rating</h4>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" class="mr-2 rounded text-primary">
                                    <span class="text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" class="mr-2 rounded text-primary">
                                    <span class="text-yellow-500">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                        & up
                                    </span>
                                </label>
                            </div>
                        </div>

                        <button class="w-full bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-full font-semibold hover:shadow-lg transition">
                            Apply Filters
                        </button>
                    </div>
                </div>

                <!-- Courses Grid -->
                <div class="md:col-span-3">
                    <div class="mb-6">
                        <p class="text-gray-600">Showing <span class="font-semibold">1-9</span> of <span class="font-semibold">127</span> courses</p>
                    </div>
                    
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Course Card 1 -->
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600" alt="Course" class="w-full h-48 object-cover">
                                <span class="absolute top-3 right-3 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">50% OFF</span>
                            </div>
                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold">Development</span>
                                    <span class="text-yellow-500 flex items-center text-sm">
                                        <i class="fas fa-star mr-1"></i> 4.9
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Complete Web Development Bootcamp</h3>
                                <p class="text-sm text-gray-600 mb-3">Dr. Sarah Johnson</p>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xl font-bold text-primary">$49.99</span>
                                        <span class="text-gray-400 line-through text-sm ml-1">$99.99</span>
                                    </div>
                                    <a href="course-detail.html" class="text-primary font-semibold hover:underline text-sm">View →</a>
                                </div>
                            </div>
                        </div>

                        <!-- Course Card 2 -->
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600" alt="Course" class="w-full h-48 object-cover">
                            </div>
                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">Data Science</span>
                                    <span class="text-yellow-500 flex items-center text-sm">
                                        <i class="fas fa-star mr-1"></i> 4.8
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Data Science & Machine Learning</h3>
                                <p class="text-sm text-gray-600 mb-3">Prof. Michael Chen</p>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xl font-bold text-primary">$59.99</span>
                                    </div>
                                    <a href="course-detail.html" class="text-primary font-semibold hover:underline text-sm">View →</a>
                                </div>
                            </div>
                        </div>

                        <!-- Course Card 3 -->
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                            <div class="relative">
                                <img src="https://images.unsplash. com/photo-1561070791-2526d30994b5?w=600" alt="Course" class="w-full h-48 object-cover">
                                <span class="absolute top-3 left-3 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Bestseller</span>
                            </div>
                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="bg-pink-100 text-pink-700 px-3 py-1 rounded-full text-xs font-semibold">Design</span>
                                    <span class="text-yellow-500 flex items-center text-sm">
                                        <i class="fas fa-star mr-1"></i> 5.0
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">UI/UX Design Masterclass</h3>
                                <p class="text-sm text-gray-600 mb-3">Emma Williams</p>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xl font-bold text-primary">$44.99</span>
                                    </div>
                                    <a href="course-detail. html" class="text-primary font-semibold hover:underline text-sm">View →</a>
                                </div>
                            </div>
                        </div>

                        <!-- Course Card 4 -->
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600" alt="Course" class="w-full h-48 object-cover">
                            </div>
                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-semibold">Marketing</span>
                                    <span class="text-yellow-500 flex items-center text-sm">
                                        <i class="fas fa-star mr-1"></i> 4.7
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Digital Marketing Complete Course</h3>
                                <p class="text-sm text-gray-600 mb-3">John Anderson</p>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xl font-bold text-primary">$39.99</span>
                                    </div>
                                    <a href="course-detail.html" class="text-primary font-semibold hover:underline text-sm">View →</a>
                                </div>
                            </div>
                        </div>

                        <!-- Course Card 5 -->
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600" alt="Course" class="w-full h-48 object-cover">
                            </div>
                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">Programming</span>
                                    <span class="text-yellow-500 flex items-center text-sm">
                                        <i class="fas fa-star mr-1"></i> 4. 9
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Python Programming Masterclass</h3>
                                <p class="text-sm text-gray-600 mb-3">Dr. Lisa Park</p>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xl font-bold text-primary">$54.99</span>
                                    </div>
                                    <a href="course-detail. html" class="text-primary font-semibold hover:underline text-sm">View →</a>
                                </div>
                            </div>
                        </div>

                        <!-- Course Card 6 -->
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=600" alt="Course" class="w-full h-48 object-cover">
                                <span class="absolute top-3 right-3 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">40% OFF</span>
                            </div>
                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Business</span>
                                    <span class="text-yellow-500 flex items-center text-sm">
                                        <i class="fas fa-star mr-1"></i> 4.6
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Business Strategy Essentials</h3>
                                <p class="text-sm text-gray-600 mb-3">Mark Thompson</p>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xl font-bold text-primary">$29.99</span>
                                        <span class="text-gray-400 line-through text-sm ml-1">$49.99</span>
                                    </div>
                                    <a href="course-detail. html" class="text-primary font-semibold hover:underline text-sm">View →</a>
                                </div>
                            </div>
                        </div>

                        <!-- Course Card 7 -->
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600" alt="Course" class="w-full h-48 object-cover">
                            </div>
                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">Photography</span>
                                    <span class="text-yellow-500 flex items-center text-sm">
                                        <i class="fas fa-star mr-1"></i> 4.8
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Professional Photography Course</h3>
                                <p class="text-sm text-gray-600 mb-3">Anna Rodriguez</p>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xl font-bold text-primary">$47.99</span>
                                    </div>
                                    <a href="course-detail. html" class="text-primary font-semibold hover:underline text-sm">View →</a>
                                </div>
                            </div>
                        </div>

                        <!-- Course Card 8 -->
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-1526628953301-3e589a6a8b74?w=600" alt="Course" class="w-full h-48 object-cover">
                                <span class="absolute top-3 left-3 bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">New</span>
                            </div>
                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="bg-cyan-100 text-cyan-700 px-3 py-1 rounded-full text-xs font-semibold">Security</span>
                                    <span class="text-yellow-500 flex items-center text-sm">
                                        <i class="fas fa-star mr-1"></i> 4.9
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">Cybersecurity Fundamentals</h3>
                                <p class="text-sm text-gray-600 mb-3">Dr. James Wilson</p>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xl font-bold text-primary">$64.99</span>
                                    </div>
                                    <a href="course-detail. html" class="text-primary font-semibold hover:underline text-sm">View →</a>
                                </div>
                            </div>
                        </div>

                        <!-- Course Card 9 -->
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                            <div class="relative">
                                <img src="https://images.unsplash.com/photo-1542744094-3a31f272c490?w=600" alt="Course" class="w-full h-48 object-cover">
                            </div>
                            <div class="p-5">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold">Mobile Dev</span>
                                    <span class="text-yellow-500 flex items-center text-sm">
                                        <i class="fas fa-star mr-1"></i> 4.7
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 mb-2">iOS App Development with Swift</h3>
                                <p class="text-sm text-gray-600 mb-3">Kevin Zhang</p>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-xl font-bold text-primary">$52.99</span>
                                    </div>
                                    <a href="course-detail. html" class="text-primary font-semibold hover:underline text-sm">View →</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="flex justify-center items-center gap-2 mt-12">
                        <button class="px-4 py-2 rounded-lg border-2 border-gray-200 hover:border-primary transition">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="px-4 py-2 rounded-lg bg-primary text-white">1</button>
                        <button class="px-4 py-2 rounded-lg border-2 border-gray-200 hover:border-primary transition">2</button>
                        <button class="px-4 py-2 rounded-lg border-2 border-gray-200 hover:border-primary transition">3</button>
                        <button class="px-4 py-2 rounded-lg border-2 border-gray-200 hover:border-primary transition">... </button>
                        <button class="px-4 py-2 rounded-lg border-2 border-gray-200 hover:border-primary transition">15</button>
                        <button class="px-4 py-2 rounded-lg border-2 border-gray-200 hover:border-primary transition">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-12">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-graduation-cap text-3xl text-primary mr-2"></i>
                        <span class="text-xl font-bold">DIU Academy</span>
                    </div>
                    <p class="text-gray-400 mb-4">Empowering learners worldwide with quality education and micro-credentials.</p>
                    <div class="flex gap-4">
                        <a href="#" class="bg-gray-800 p-3 rounded-full hover:bg-primary transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="bg-gray-800 p-3 rounded-full hover:bg-primary transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="bg-gray-800 p-3 rounded-full hover:bg-primary transition">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="bg-gray-800 p-3 rounded-full hover:bg-primary transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="about.html" class="text-gray-400 hover:text-primary transition">About Us</a></li>
                        <li><a href="courses.html" class="text-gray-400 hover:text-primary transition">Courses</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-primary transition">Become Instructor</a></li>
                        <li><a href="contact.html" class="text-gray-400 hover:text-primary transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Categories</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-primary transition">Web Development</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-primary transition">Data Science</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-primary transition">Design</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-primary transition">Business</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Contact Info</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Dhaka, Bangladesh</li>
                        <li><i class="fas fa-phone mr-2"></i> +880 1234-567890</li>
                        <li><i class="fas fa-envelope mr-2"></i> info@diuacademy.edu</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2025 DIU Micro-Credentials Academy. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>
```html
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - DIU Micro-Credentials Academy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare. com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                        <span class="text-xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">DIU Academy</span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="index.html" class="text-gray-700 hover:text-primary transition">Home</a>
                    <a href="courses.html" class="text-gray-700 hover:text-primary transition">Courses</a>
                    <a href="about.html" class="text-primary font-semibold">About</a>
                    <a href="contact.html" class="text-gray-700 hover:text-primary transition">Contact</a>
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
                <a href="courses.html" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded">Courses</a>
                <a href="about.html" class="block px-3 py-2 text-primary font-semibold bg-gray-100 rounded">About</a>
                <a href="contact.html" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded">Contact</a>
                <a href="#" class="block px-3 py-2 text-primary font-semibold">Sign In</a>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="pt-24 pb-12 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-4">About DIU Academy</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">We're on a mission to democratize education and empower learners worldwide with skills for the future.</p>
        </div>
    </section>

    <!-- Our Story -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">Our Story</h2>
                    <p class="text-lg text-gray-600 mb-4">
                        Founded in 2020, DIU Micro-Credentials Academy emerged from a simple yet powerful vision: to make quality education accessible to everyone, everywhere. 
                    </p>
                    <p class="text-lg text-gray-600 mb-4">
                        What started as a small initiative at Daffodil International University has grown into a thriving online learning platform serving over 50,000 students across 100+ countries.
                    </p>
                    <p class="text-lg text-gray-600">
                        We partner with industry experts and leading professionals to create courses that are not just educational, but transformational. Every course is designed to provide real-world skills that employers value.
                    </p>
                </div>
                <div class="relative">
                    <img src="https://images.unsplash. com/photo-1524178232363-1fb2b075b655?w=800" alt="Students" class="rounded-2xl shadow-2xl">
                    <div class="absolute -bottom-6 -left-6 bg-gradient-to-r from-primary to-secondary p-8 rounded-2xl shadow-xl text-white">
                        <p class="text-4xl font-bold mb-2">50K+</p>
                        <p class="text-lg">Active Students</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Mission -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-10 shadow-lg">
                    <div class="bg-primary w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-bullseye text-white text-3xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Mission</h2>
                    <p class="text-lg text-gray-600">
                        To empower individuals with practical skills and micro-credentials that drive career growth and economic opportunity.  We believe education should be accessible, affordable, and aligned with industry needs.
                    </p>
                </div>

                <!-- Vision -->
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-10 shadow-lg">
                    <div class="bg-secondary w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-eye text-white text-3xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Vision</h2>
                    <p class="text-lg text-gray-600">
                        To become the world's leading platform for micro-credentials, bridging the gap between education and employment, and creating a global community of lifelong learners.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="py-20 bg-gradient-to-r from-primary to-secondary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 text-center text-white">
                <div>
                    <div class="text-5xl font-bold mb-2">50,000+</div>
                    <p class="text-xl text-indigo-100">Active Students</p>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">500+</div>
                    <p class="text-xl text-indigo-100">Quality Courses</p>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">100+</div>
                    <p class="text-xl text-indigo-100">Expert Instructors</p>
                </div>
                <div>
                    <div class="text-5xl font-bold mb-2">95%</div>
                    <p class="text-xl text-indigo-100">Success Rate</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Team -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Meet Our Team</h2>
                <p class="text-xl text-gray-600">Passionate educators and innovators committed to your success</p>
            </div>
            <div class="grid md:grid-cols-4 gap-8">
                <!-- Team Member 1 -->
                <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-6 text-center hover:shadow-xl transition transform hover:-translate-y-2">
                    <img src="https://i.pravatar.cc/200?img=33" alt="Team" class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-white shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Dr. Rahman Ahmed</h3>
                    <p class="text-primary font-semibold mb-3">Founder & CEO</p>
                    <p class="text-gray-600 text-sm mb-4">Education visionary with 15+ years in academia</p>
                    <div class="flex justify-center gap-3">
                        <a href="#" class="text-gray-600 hover:text-primary transition">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="#" class="text-gray-600 hover:text-primary transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 text-center hover:shadow-xl transition transform hover:-translate-y-2">
                    <img src="https://i.pravatar.cc/200? img=10" alt="Team" class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-white shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Sarah Johnson</h3>
                    <p class="text-primary font-semibold mb-3">Chief Learning Officer</p>
                    <p class="text-gray-600 text-sm mb-4">Curriculum expert and instructional designer</p>
                    <div class="flex justify-center gap-3">
                        <a href="#" class="text-gray-600 hover:text-primary transition">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="#" class="text-gray-600 hover:text-primary transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>

                <!-- Team Member 3 -->
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-6 text-center hover:shadow-xl transition transform hover:-translate-y-2">
                    <img src="https://i.pravatar.cc/200?img=15" alt="Team" class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-white shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Michael Chen</h3>
                    <p class="text-primary font-semibold mb-3">Head of Technology</p>
                    <p class="text-gray-600 text-sm mb-4">Platform architect and tech innovator</p>
                    <div class="flex justify-center gap-3">
                        <a href="#" class="text-gray-600 hover:text-primary transition">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="#" class="text-gray-600 hover:text-primary transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>

                <!-- Team Member 4 -->
                <div class="bg-gradient-to-br from-pink-50 to-purple-50 rounded-2xl p-6 text-center hover:shadow-xl transition transform hover:-translate-y-2">
                    <img src="https://i.pravatar.cc/200?img=20" alt="Team" class="w-32 h-32 rounded-full mx-auto mb-4 border-4 border-white shadow-lg">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">Emma Williams</h3>
                    <p class="text-primary font-semibold mb-3">Head of Student Success</p>
                    <p class="text-gray-600 text-sm mb-4">Student advocate and support specialist</p>
                    <div class="flex justify-center gap-3">
                        <a href="#" class="text-gray-600 hover:text-primary transition">
                            <i class="fab fa-linkedin"></i>
                        </a>
                        <a href="#" class="text-gray-600 hover:text-primary transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Why Choose DIU Academy?</h2>
                <p class="text-xl text-gray-600">We're different from other learning platforms</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-award text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Industry-Recognized</h3>
                    <p class="text-gray-600">Our micro-credentials are valued by top employers worldwide, helping you stand out in the job market.</p>
                </div>
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-users-cog text-purple-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Expert Instructors</h3>
                    <p class="text-gray-600">Learn from practicing professionals who bring real-world experience to every lesson.</p>
                </div>
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="bg-pink-100 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-rocket text-pink-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Practical Learning</h3>
                    <p class="text-gray-600">Hands-on projects and real-world applications ensure you can apply what you learn immediately.</p>
                </div>
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-infinity text-green-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Lifetime Access</h3>
                    <p class="text-gray-600">Once enrolled, you have unlimited access to course materials, forever.  Learn at your own pace.</p>
                </div>
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-hands-helping text-indigo-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Community Support</h3>
                    <p class="text-gray-600">Join a vibrant community of learners, get help from peers, and network with professionals.</p>
                </div>
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="bg-yellow-100 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-dollar-sign text-yellow-600 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Affordable Pricing</h3>
                    <p class="text-gray-600">Quality education shouldn't break the bank. We offer competitive pricing and frequent discounts.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-primary to-secondary">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold text-white mb-6">Ready to Start Learning?</h2>
            <p class="text-xl text-indigo-100 mb-8">Join thousands of students already learning on DIU Academy</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="courses.html" class="bg-white text-primary px-8 py-4 rounded-full font-semibold hover:shadow-2xl transition transform hover:-translate-y-1">
                    Explore Courses
                </a>
                <a href="contact.html" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-full font-semibold hover:bg-white hover:text-primary transition">
                    Contact Us
                </a>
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
                        <li><a href="courses. html" class="text-gray-400 hover:text-primary transition">Courses</a></li>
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
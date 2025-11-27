```html
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIU Micro-Credentials Academy - Learn Skills for the Future</title>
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
<body class="font-sans antialiased">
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
                    <a href="courses.html" class="text-gray-700 hover:text-primary transition">Courses</a>
                    <a href="about.html" class="text-gray-700 hover:text-primary transition">About</a>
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
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="index.html" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded">Home</a>
                <a href="courses.html" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded">Courses</a>
                <a href="about.html" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded">About</a>
                <a href="contact.html" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded">Contact</a>
                <a href="#" class="block px-3 py-2 text-primary font-semibold">Sign In</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-24 pb-20 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-5xl md:text-6xl font-bold text-gray-900 leading-tight mb-6">
                        Learn Skills for the
                        <span class="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">Future</span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-8">
                        Access world-class courses from industry experts.  Build your career with micro-credentials that matter.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="courses.html" class="bg-gradient-to-r from-primary to-secondary text-white px-8 py-4 rounded-full font-semibold hover:shadow-xl transition transform hover:-translate-y-1 text-center">
                            Explore Courses
                        </a>
                        <a href="#features" class="bg-white text-gray-700 px-8 py-4 rounded-full font-semibold hover:shadow-lg transition border-2 border-gray-200 text-center">
                            Learn More
                        </a>
                    </div>
                    <div class="mt-12 flex gap-8">
                        <div>
                            <p class="text-3xl font-bold text-primary">500+</p>
                            <p class="text-gray-600">Courses</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-primary">50K+</p>
                            <p class="text-gray-600">Students</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-primary">100+</p>
                            <p class="text-gray-600">Instructors</p>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <img src="https://images.unsplash. com/photo-1522202176988-66273c2fd55f?w=800" alt="Students learning" class="rounded-2xl shadow-2xl">
                    <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-xl shadow-xl">
                        <div class="flex items-center gap-3">
                            <div class="bg-green-100 p-3 rounded-full">
                                <i class="fas fa-check text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">Certificate Ready</p>
                                <p class="text-sm text-gray-600">Get certified today</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Courses -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">Featured Courses</h2>
                    <p class="text-xl text-gray-600">Start learning with our most popular courses</p>
                </div>
                <a href="courses.html" class="hidden md:block text-primary font-semibold hover:underline">View All →</a>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Course Card 1 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600" alt="Web Development" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm font-semibold">Development</span>
                            <span class="text-yellow-500 flex items-center text-sm">
                                <i class="fas fa-star mr-1"></i> 4.9
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Complete Web Development Bootcamp</h3>
                        <p class="text-gray-600 mb-4">Master modern web development from basics to advanced concepts.</p>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <i class="fas fa-user"></i>
                                <span>Dr. Sarah Johnson</span>
                            </div>
                            <div class="text-sm text-gray-600">
                                <i class="fas fa-users mr-1"></i> 2,543
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-primary">$49.99</span>
                                <span class="text-gray-400 line-through ml-2">$99.99</span>
                            </div>
                            <a href="course-detail.html" class="bg-gradient-to-r from-primary to-secondary text-white px-4 py-2 rounded-full text-sm font-semibold hover:shadow-lg transition">
                                Enroll Now
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course Card 2 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600" alt="Data Science" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">Data Science</span>
                            <span class="text-yellow-500 flex items-center text-sm">
                                <i class="fas fa-star mr-1"></i> 4.8
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Data Science & Machine Learning</h3>
                        <p class="text-gray-600 mb-4">Learn Python, statistics, and machine learning algorithms.</p>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <i class="fas fa-user"></i>
                                <span>Prof. Michael Chen</span>
                            </div>
                            <div class="text-sm text-gray-600">
                                <i class="fas fa-users mr-1"></i> 1,892
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-primary">$59.99</span>
                                <span class="text-gray-400 line-through ml-2">$129.99</span>
                            </div>
                            <a href="course-detail.html" class="bg-gradient-to-r from-primary to-secondary text-white px-4 py-2 rounded-full text-sm font-semibold hover:shadow-lg transition">
                                Enroll Now
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course Card 3 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1561070791-2526d30994b5?w=600" alt="UI/UX Design" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-pink-100 text-pink-700 px-3 py-1 rounded-full text-sm font-semibold">Design</span>
                            <span class="text-yellow-500 flex items-center text-sm">
                                <i class="fas fa-star mr-1"></i> 5.0
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">UI/UX Design Masterclass</h3>
                        <p class="text-gray-600 mb-4">Create stunning user experiences with modern design principles.</p>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <i class="fas fa-user"></i>
                                <span>Emma Williams</span>
                            </div>
                            <div class="text-sm text-gray-600">
                                <i class="fas fa-users mr-1"></i> 3,201
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-primary">$44.99</span>
                                <span class="text-gray-400 line-through ml-2">$89.99</span>
                            </div>
                            <a href="course-detail.html" class="bg-gradient-to-r from-primary to-secondary text-white px-4 py-2 rounded-full text-sm font-semibold hover:shadow-lg transition">
                                Enroll Now
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course Card 4 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600" alt="Digital Marketing" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">Marketing</span>
                            <span class="text-yellow-500 flex items-center text-sm">
                                <i class="fas fa-star mr-1"></i> 4.7
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Digital Marketing Mastery</h3>
                        <p class="text-gray-600 mb-4">Learn SEO, social media, content marketing, and analytics.</p>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <i class="fas fa-user"></i>
                                <span>Lisa Anderson</span>
                            </div>
                            <div class="text-sm text-gray-600">
                                <i class="fas fa-users mr-1"></i> 4,127
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-primary">$39.99</span>
                                <span class="text-gray-400 line-through ml-2">$79.99</span>
                            </div>
                            <a href="course-detail.html" class="bg-gradient-to-r from-primary to-secondary text-white px-4 py-2 rounded-full text-sm font-semibold hover:shadow-lg transition">
                                Enroll Now
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course Card 5 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600" alt="Mobile Development" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm font-semibold">Mobile Dev</span>
                            <span class="text-yellow-500 flex items-center text-sm">
                                <i class="fas fa-star mr-1"></i> 4.9
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">iOS & Android App Development</h3>
                        <p class="text-gray-600 mb-4">Build native mobile apps with React Native and Flutter.</p>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <i class="fas fa-user"></i>
                                <span>David Park</span>
                            </div>
                            <div class="text-sm text-gray-600">
                                <i class="fas fa-users mr-1"></i> 2,089
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-primary">$54.99</span>
                                <span class="text-gray-400 line-through ml-2">$109.99</span>
                            </div>
                            <a href="course-detail.html" class="bg-gradient-to-r from-primary to-secondary text-white px-4 py-2 rounded-full text-sm font-semibold hover:shadow-lg transition">
                                Enroll Now
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Course Card 6 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2">
                    <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?w=600" alt="Cybersecurity" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">Security</span>
                            <span class="text-yellow-500 flex items-center text-sm">
                                <i class="fas fa-star mr-1"></i> 4.8
                            </span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Cybersecurity Fundamentals</h3>
                        <p class="text-gray-600 mb-4">Protect systems and networks from digital threats and attacks.</p>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2 text-sm text-gray-600">
                                <i class="fas fa-user"></i>
                                <span>James Mitchell</span>
                            </div>
                            <div class="text-sm text-gray-600">
                                <i class="fas fa-users mr-1"></i> 1,654
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-2xl font-bold text-primary">$64.99</span>
                                <span class="text-gray-400 line-through ml-2">$119.99</span>
                            </div>
                            <a href="course-detail.html" class="bg-gradient-to-r from-primary to-secondary text-white px-4 py-2 rounded-full text-sm font-semibold hover:shadow-lg transition">
                                Enroll Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-8 md:hidden">
                <a href="courses.html" class="text-primary font-semibold hover:underline">View All Courses →</a>
            </div>
        </div>
    </section>


    
    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Why Choose DIU Academy? </h2>
                <p class="text-xl text-gray-600">Everything you need to succeed in your learning journey</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-8 rounded-2xl hover:shadow-xl transition transform hover:-translate-y-2">
                    <div class="bg-primary p-4 rounded-full w-16 h-16 flex items-center justify-center mb-6">
                        <i class="fas fa-video text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">HD Video Lessons</h3>
                    <p class="text-gray-600">Learn with high-quality video content from experts in their fields. </p>
                </div>
                <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-8 rounded-2xl hover:shadow-xl transition transform hover:-translate-y-2">
                    <div class="bg-secondary p-4 rounded-full w-16 h-16 flex items-center justify-center mb-6">
                        <i class="fas fa-certificate text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Certificates</h3>
                    <p class="text-gray-600">Earn recognized micro-credentials to boost your career prospects.</p>
                </div>
                <div class="bg-gradient-to-br from-indigo-50 to-blue-50 p-8 rounded-2xl hover:shadow-xl transition transform hover:-translate-y-2">
                    <div class="bg-indigo-600 p-4 rounded-full w-16 h-16 flex items-center justify-center mb-6">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Expert Instructors</h3>
                    <p class="text-gray-600">Learn from industry professionals with years of experience.</p>
                </div>
                <div class="bg-gradient-to-br from-pink-50 to-purple-50 p-8 rounded-2xl hover:shadow-xl transition transform hover:-translate-y-2">
                    <div class="bg-pink-600 p-4 rounded-full w-16 h-16 flex items-center justify-center mb-6">
                        <i class="fas fa-clock text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Lifetime Access</h3>
                    <p class="text-gray-600">Access your courses anytime, anywhere, on any device.</p>
                </div>
                <div class="bg-gradient-to-br from-blue-50 to-purple-50 p-8 rounded-2xl hover:shadow-xl transition transform hover:-translate-y-2">
                    <div class="bg-blue-600 p-4 rounded-full w-16 h-16 flex items-center justify-center mb-6">
                        <i class="fas fa-comments text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Community Support</h3>
                    <p class="text-gray-600">Join a vibrant community of learners and get help when needed.</p>
                </div>
                <div class="bg-gradient-to-br from-purple-50 to-indigo-50 p-8 rounded-2xl hover:shadow-xl transition transform hover:-translate-y-2">
                    <div class="bg-purple-600 p-4 rounded-full w-16 h-16 flex items-center justify-center mb-6">
                        <i class="fas fa-mobile-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Mobile Learning</h3>
                    <p class="text-gray-600">Learn on-the-go with our mobile-optimized platform.</p>
                </div>
            </div>
        </div>
    </section>
    

    <!-- Testimonials -->
    <section class="py-20 bg-gradient-to-br from-primary to-secondary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">What Our Students Say</h2>
                <p class="text-xl text-indigo-100">Join thousands of satisfied learners</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-xl">
                    <div class="flex gap-1 text-yellow-500 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 mb-6">"The courses are incredibly well-structured. I landed my dream job as a web developer just 3 months after completing the bootcamp!"</p>
                    <div class="flex items-center gap-4">
                        <img src="https://i.pravatar.cc/150?img=1" alt="Student" class="w-12 h-12 rounded-full">
                        <div>
                            <p class="font-bold text-gray-900">Ahmed Rahman</p>
                            <p class="text-sm text-gray-600">Web Developer</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-xl">
                    <div class="flex gap-1 text-yellow-500 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 mb-6">"Best investment I've made in my career. The instructors are knowledgeable and the community support is amazing!"</p>
                    <div class="flex items-center gap-4">
                        <img src="https://i.pravatar. cc/150?img=5" alt="Student" class="w-12 h-12 rounded-full">
                        <div>
                            <p class="font-bold text-gray-900">Fatima Khan</p>
                            <p class="text-sm text-gray-600">Data Analyst</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-xl">
                    <div class="flex gap-1 text-yellow-500 mb-4">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-600 mb-6">"The flexibility to learn at my own pace while working full-time was perfect.  Highly recommend to everyone!"</p>
                    <div class="flex items-center gap-4">
                        <img src="https://i.pravatar.cc/150?img=8" alt="Student" class="w-12 h-12 rounded-full">
                        <div>
                            <p class="font-bold text-gray-900">Rahul Das</p>
                            <p class="text-sm text-gray-600">UX Designer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-gradient-to-br from-indigo-50 to-purple-50 p-12 rounded-3xl">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Stay Updated</h2>
                <p class="text-xl text-gray-600 mb-8">Subscribe to our newsletter for the latest courses and offers</p>
                <form class="flex flex-col sm:flex-row gap-4 max-w-xl mx-auto">
                    <input type="email" placeholder="Enter your email" class="flex-1 px-6 py-4 rounded-full border-2 border-gray-200 focus:border-primary focus:outline-none">
                    <button type="submit" class="bg-gradient-to-r from-primary to-secondary text-white px-8 py-4 rounded-full font-semibold hover:shadow-lg transition">
                        Subscribe
                    </button>
                </form>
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
                    <p class="text-gray-400 mb-4">Empowering learners worldwide with quality education and micro-credentials. </p>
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
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>
```html
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - DIU Micro-Credentials Academy</title>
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
                    <a href="about.html" class="text-gray-700 hover:text-primary transition">About</a>
                    <a href="contact. html" class="text-primary font-semibold">Contact</a>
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
                <a href="about.html" class="block px-3 py-2 text-gray-700 hover:bg-gray-100 rounded">About</a>
                <a href="contact.html" class="block px-3 py-2 text-primary font-semibold bg-gray-100 rounded">Contact</a>
                <a href="#" class="block px-3 py-2 text-primary font-semibold">Sign In</a>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="pt-24 pb-12 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-4">Get In Touch</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Have questions?  We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-3 gap-8 mb-16">
                <!-- Contact Info Card 1 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition text-center">
                    <div class="bg-gradient-to-br from-blue-100 to-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-map-marker-alt text-primary text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Visit Us</h3>
                    <p class="text-gray-600">Daffodil International University<br>Dhaka, Bangladesh</p>
                </div>

                <!-- Contact Info Card 2 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition text-center">
                    <div class="bg-gradient-to-br from-purple-100 to-pink-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-phone-alt text-secondary text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Call Us</h3>
                    <p class="text-gray-600">+880 1234-567890<br>Mon-Fri 9am-6pm</p>
                </div>

                <!-- Contact Info Card 3 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition text-center">
                    <div class="bg-gradient-to-br from-indigo-100 to-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Email Us</h3>
                    <p class="text-gray-600">info@diuacademy.edu<br>support@diuacademy.edu</p>
                </div>
            </div>

            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="bg-white rounded-2xl p-8 shadow-xl">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Send Us a Message</h2>
                    <form class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="firstName" class="block text-sm font-semibold text-gray-700 mb-2">First Name</label>
                                <input type="text" id="firstName" class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-primary focus:outline-none transition" placeholder="John" required>
                            </div>
                            <div>
                                <label for="lastName" class="block text-sm font-semibold text-gray-700 mb-2">Last Name</label>
                                <input type="text" id="lastName" class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-primary focus:outline-none transition" placeholder="Doe" required>
                            </div>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                            <input type="email" id="email" class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-primary focus:outline-none transition" placeholder="john.doe@example.com" required>
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                            <input type="tel" id="phone" class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-primary focus:outline-none transition" placeholder="+880 1234-567890">
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">Subject</label>
                            <input type="text" id="subject" class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-primary focus:outline-none transition" placeholder="How can we help you?" required>
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">Message</label>
                            <textarea id="message" rows="5" class="w-full px-4 py-3 rounded-lg border-2 border-gray-200 focus:border-primary focus:outline-none transition resize-none" placeholder="Tell us more about your inquiry..." required></textarea>
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-primary to-secondary text-white py-4 rounded-full font-semibold hover:shadow-xl transition transform hover:-translate-y-1">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Send Message
                        </button>
                    </form>
                </div>

                <!-- Map and Additional Info -->
                <div>
                    <!-- Map Placeholder -->
                    <div class="bg-gradient-to-br from-indigo-100 to-purple-100 rounded-2xl p-8 mb-8 h-80 flex items-center justify-center shadow-lg">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d912.0896773650564!2d90.31903266930013!3d23.87689561699657!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8ada2664e21%3A0x3c872fd17bc11ddb!2sDaffodil%20International%20University!5e0!3m2!1sen!2sbd!4v1764222286194!5m2!1sen!2sbd" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="w-full h-[100%] rounded-[16px]"></iframe>
                    </div>

                    <!-- Office Hours -->
                    <div class="bg-white rounded-2xl p-8 shadow-lg">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Office Hours</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                                <span class="text-gray-700 font-semibold">Saturday - Tuesday</span>
                                <span class="text-primary font-semibold">8:00 AM - 4:00 PM</span>
                            </div>
                            <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                                <span class="text-gray-700 font-semibold">Friday</span>
                                <span class="text-gray-500 font-semibold">Closed</span>
                            </div>
                        </div>
                        <div class="mt-8 pt-8 border-gray-200">
                            <h4 class="text-lg font-bold text-gray-900 mb-4">Follow Us</h4>
                            <div class="flex gap-4">
                                <a href="#" class="bg-blue-600 text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-blue-700 transition transform hover:-translate-y-1">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="bg-blue-400 text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-blue-500 transition transform hover:-translate-y-1">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="bg-blue-700 text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-blue-800 transition transform hover:-translate-y-1">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="#" class="bg-pink-600 text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-pink-700 transition transform hover:-translate-y-1">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="bg-red-600 text-white w-12 h-12 rounded-full flex items-center justify-center hover:bg-red-700 transition transform hover:-translate-y-1">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
                <p class="text-xl text-gray-600">Quick answers to common questions</p>
            </div>
            <div class="space-y-4">
                <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">
                        <i class="fas fa-question-circle text-primary mr-2"></i>
                        How do I enroll in a course?
                    </h3>
                    <p class="text-gray-600 ml-8">Simply browse our courses, select the one you're interested in, and click the "Enroll Now" button.  You'll need to create an account if you haven't already.</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">
                        <i class="fas fa-question-circle text-primary mr-2"></i>
                        Are the certificates recognized? 
                    </h3>
                    <p class="text-gray-600 ml-8">Yes! Our micro-credentials are recognized by leading employers and educational institutions worldwide. </p>
                </div>
                <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">
                        <i class="fas fa-question-circle text-primary mr-2"></i>
                        What is your refund policy?
                    </h3>
                    <p class="text-gray-600 ml-8">We offer a 30-day money-back guarantee.  If you're not satisfied with the course, you can request a full refund within 30 days of purchase.</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">
                        <i class="fas fa-question-circle text-primary mr-2"></i>
                        Can I access courses on mobile devices?
                    </h3>
                    <p class="text-gray-600 ml-8">Absolutely! Our platform is fully responsive and works seamlessly on smartphones, tablets, and desktop computers.</p>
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
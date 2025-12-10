<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nixel Jan S. Belisario | Web Developer</title>
    @vite(['resources/css/style.css','resources/js/script.js','resources/js/fixes.js','resources/js/contact.js','resources/js/certifications.js'])
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <meta name="description" content="Professional portfolio of Nixel Jan S. Belisario, Web Developer and Programmer">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <button class="theme-toggle" onclick="toggleTheme()" aria-label="Toggle theme">
        <svg class="theme-icon" id="theme-icon" viewBox="0 0 24 24">
            <path d="M12 18c-3.3 0-6-2.7-6-6s2.7-6 6-6 6 2.7 6 6-2.7 6-6 6zm0-10c-2.2 0-4 1.8-4 4s1.8 4 4 4 4-1.8 4-4-1.8-4-4-4z"/>
            <path d="M12 2v2m0 16v2m10-10h-2M4 12H2m15.5-6.5l-1.4 1.4M7.9 16.1l-1.4 1.4m11-2.8l-1.4-1.4M7.9 7.9L6.5 6.5"/>
        </svg>
    </button>

    <div class="container">
        <div class="profile">
            <div class="profile-header">
                <div class="profile-picture">
                    <img src="{{ url('/profile.jpg') }}" alt="Profile Picture">
                </div>
                <div class="profile-info">
                    <h2>Nixel Jan S. Belisario</h2>
                    <p>Web Developer</p>
                </div>
            </div>
            <nav class="profile-nav">
                <ul>
                    <li><a href="#about" class="nav-link active" data-tab="about">About</a></li>
                    <li><a href="#skills" class="nav-link" data-tab="skills">Skills</a></li>
                    <li><a href="#education" class="nav-link" data-tab="education">Education</a></li>
                    <li><a href="#personal" class="nav-link" data-tab="personal">Personal</a></li>
                    <li><a href="#contact" class="nav-link" data-tab="contact">Contact</a></li>
                    <li><a href="#certifications" class="nav-link" data-tab="certifications">Certifications</a></li>
                </ul>
            </nav>

            <div class="profile-content">
                <div id="about" class="tab-content active">
                    <h3>About Me</h3>
                    <div class="about-content">
                        <p>I am a passionate web developer currently in my 4th year of college at University of Mindanao Digos College. I specialize in creating responsive and user-friendly web applications with a focus on modern technologies and best practices.</p>
                        <p>With a strong foundation in both front-end and back-end development, I strive to build applications that not only look great but also provide exceptional user experiences. My goal is to continue growing as a developer and contribute to innovative projects that make a positive impact.</p>
                        <div class="about-quote">
                            <blockquote>"The best way to predict the future is to create it."</blockquote>
                            <cite>— Abraham Lincoln</cite>
                        </div>
                    </div>
                </div>

                <div id="skills" class="tab-content">
                    <h3>Skills & Expertise</h3>
                    <div class="skills-container">
                        <div class="skill-category">
                            <h4>🎨 Frontend Development</h4>
                            <div class="skill-items">
                                <div class="skill-item"><span class="skill-name">HTML5/CSS3</span><div class="skill-bar"><div class="skill-progress" style="width:95%"></div></div></div>
                                <div class="skill-item"><span class="skill-name">JavaScript</span><div class="skill-bar"><div class="skill-progress" style="width:85%"></div></div></div>
                                <div class="skill-item"><span class="skill-name">React</span><div class="skill-bar"><div class="skill-progress" style="width:80%"></div></div></div>
                                <div class="skill-item"><span class="skill-name">Bootstrap</span><div class="skill-bar"><div class="skill-progress" style="width:90%"></div></div></div>
                            </div>
                        </div>
                        <div class="skill-category">
                            <h4>⚙️ Backend Development</h4>
                            <div class="skill-items">
                                <div class="skill-item"><span class="skill-name">PHP</span><div class="skill-bar"><div class="skill-progress" style="width:85%"></div></div></div>
                                <div class="skill-item"><span class="skill-name">Node.js</span><div class="skill-bar"><div class="skill-progress" style="width:75%"></div></div></div>
                                <div class="skill-item"><span class="skill-name">MySQL</span><div class="skill-bar"><div class="skill-progress" style="width:80%"></div></div></div>
                                <div class="skill-item"><span class="skill-name">MongoDB</span><div class="skill-bar"><div class="skill-progress" style="width:70%"></div></div></div>
                            </div>
                        </div>
                        <div class="skill-category">
                            <h4>🛠️ Tools & Others</h4>
                            <div class="skill-items">
                                <div class="skill-item"><span class="skill-name">Git/GitHub</span><div class="skill-bar"><div class="skill-progress" style="width:85%"></div></div></div>
                                <div class="skill-item"><span class="skill-name">Responsive Design</span><div class="skill-bar"><div class="skill-progress" style="width:90%"></div></div></div>
                                <div class="skill-item"><span class="skill-name">UI/UX Principles</span><div class="skill-bar"><div class="skill-progress" style="width:80%"></div></div></div>
                                <div class="skill-item"><span class="skill-name">Problem Solving</span><div class="skill-bar"><div class="skill-progress" style="width:95%"></div></div></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="education" class="tab-content">
                    <h3>Education</h3>
                    <div class="education-item">
                        <h4>University of Mindanao Digos College</h4>
                        <p class="year">2022-2026 (1st Year College - 4th Year College)</p>
                    </div>
                    <div class="education-item">
                        <h4>Barayong National High School</h4>
                        <p class="year">2018-2022 (Grade 9 - Grade 12)</p>
                    </div>
                    <div class="education-item">
                        <h4>Holy Cross of Magsaysay</h4>
                        <p class="year">2010-2018 (Kinder 2 - Grade 8)</p>
                    </div>
                </div>

                <div id="personal" class="tab-content">
                    <h3>Personal Information</h3>
                    <div class="personal-info">
                        <p><strong>Age:</strong> 21 Years old</p>
                        <p><strong>Interests:</strong> Web Development, Programming, Technology</p>
                    </div>
                </div>

                <div id="contact" class="tab-content">
                    <h3>Contact Information</h3>
                    <div class="contact-container">
                        <div class="contact-item"><div class="contact-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg></div><div class="contact-details"><h4>Email</h4><p>n.belisario.59998.dc@umindanao.edu.ph</p><p>nixel011604@gmail.com</p></div></div>
                        <div class="contact-item"><div class="contact-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg></div><div class="contact-details"><h4>Phone</h4><p>+63 9518127179</p></div></div>
                        <div class="contact-item"><div class="contact-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg></div><div class="contact-details"><h4>GitHub</h4><p><a href="https://github.com/nixeljan" target="_blank">github.com/nixeljan</a></p></div></div>
                        <div class="contact-item"><div class="contact-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></div><div class="contact-details"><h4>LinkedIn</h4><p><a href="https://linkedin.com/in/nixeljan" target="_blank">linkedin.com/in/nixeljan</a></p></div></div>
                    </div>
                    <div class="contact-form">
                        <h4>Send Me a Message</h4>
                        <form id="contactForm" action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="form-group"><label for="name">Name</label><input type="text" id="name" name="name" required></div>
                            <div class="form-group"><label for="email">Email</label><input type="email" id="email" name="email" required></div>
                            <div class="form-group"><label for="message">Message</label><textarea id="message" name="message" rows="4" required></textarea></div>
                            <button type="submit" class="submit-btn">Send Message</button>
                        </form>
                    </div>
                </div>

                <div id="certifications" class="tab-content">
                    <h3>Certifications</h3>
                    <div class="certifications"></div>
                    <div style="margin-top:16px;text-align:center;">
                        <a href="{{ url('/certificates') }}" class="btn" style="text-decoration:none;">View All Certificates</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

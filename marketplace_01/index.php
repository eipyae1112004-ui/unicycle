<?php
session_start();
include('../login_register/config.php');
 
$sql = "SELECT product_name, product_description, quantity, price, category_name, product_image FROM product_table";
$result = $conn->query($sql);
 ?>

<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!--=============== FAVICON ===============-->
        <link rel="shortcut icon" href="images/favicon(1).png" type="image/x-icon">

        <!--=============== BOXICONS ===============-->
        <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

        <!--=============== SWIPER CSS ===============-->
        <link rel="stylesheet" href="">

        <!--=============== CSS ===============-->
        <link rel="stylesheet" href="styles.css">
        <style>
                .services__container {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 1.5rem;
                    padding-top: 1rem;
                }

                .services__card {
                    background-color: var(--container-color);
                    padding: 3rem 1.5rem 1.5rem;
                    border-radius: 1rem;
                }

                .services__title {
                    font-size: var(--h3-font-size);
                    margin-bottom: 2.5rem;
                }

                .services__button {
                    color: var(--first-color);
                    font-size: var(--small-font-size);
                    display: flex;
                    align-items: center;
                    column-gap: 0.25rem;
                    cursor: pointer;
                }
                .services__button:hover .services__icon {
                    transform: translateX(0.25rem);
                }
                .services__icon {
                    font-size: 1rem;
                    transition: 0.4s;
                }
                .services__modal {
                    position: fixed;
                    inset: 0;
                    background-color: hsla(var(--second-hue), 28%, 16%, 0.7);
                    padding: 2rem 1rem;
                    display: grid;
                    place-items: center;
                    visibility: hidden;
                    opacity: 0;
                    transition: 0.4s;
                    z-index: var(--z-modal);
                }
                .services__modal-content {
                    position: relative;
                    background-color: var(--body-color);
                    padding: 2rem 1.5rem 2rem;
                    border-radius: 1.5rem;
                }
                .services__modal-title,
                .services__modal-description {
                    text-align: center;
                }
                .services__modal-title {
                    font-size: var(--h3-font-size);
                    color: var(--first-color);
                    margin-bottom: 1rem;
                    margin-top: 2rem;
                }
                .services__modal-description {
                    font-size: var(--small-font-size);
                    margin-bottom: 2rem;
                }
                .services__modal-close {
                    position: absolute;
                    top: 1.5rem;
                    right: 1.5rem;
                    font-size: 1.5rem;
                    color: var(--first-color);
                    cursor: pointer;
                }
                .active-modal {
                    opacity: 1;
                    visibility: visible;
                }
                .testimonial__card {
                    background-color: var(--container-color);
                    padding: 1.25rem 1.5rem;
                    border-radius: 1.5rem;
                    margin-bottom: 3rem;
                }
                .contact__form-area {
                    height: 11rem;
                }
        </style>
        
        <title> UniCycle </title>
    </head>
    <body>
        <!--=============== HEADER ===============-->
        <header class="header" id="header">
            <nav class="nav container">
                <a href="#" class="nav__logo" style="font-size:25px;">UniCycle</a>
                
                <div class="nav__menu">
                    <ul class="nav__list">
                        <li class="nav__item">
                            <a href="#home" class="nav__link active-link">
                                <i class='bx bx-home-heart'></i>
                            </a>
                        </li>
                        <li class="nav__item">
                            <a href="#about" class="nav__link">
                                <i class='bx bx-user-circle' style="font-size: 25px;"></i>
                            </a>
                        </li>
                        <li class="nav__item">
                            <a href="#skills" class="nav__link">
                                <i class='bx bx-book-open' style="font-size: 25px;"></i>
                            </a>
                        </li>
                        <li class="nav__item">
                            <a href="#work" class="nav__link">
                                <i class='bx bx-briefcase-alt' style="font-size: 25px;"></i>
                            </a>
                        </li>
                        <li class="nav__item">
                            <a href="#contact" class="nav__link">
                                <i class='bx bx-message-rounded-dots' style="font-size: 25px;"></i>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="nav__icons">
                <a href="../post/post.php">
                <i class='bx bx-plus-circle' style="padding-top: 15px; font-size: 25px;" id="profile-theme"></i>
            </a>

                    <a href="../profile_01/profile_main.php">
                        <i class='bx bxs-user-circle change-theme' id="profile-theme" style="font-size: 25px; padding-top: 15px;"></i>
                    </a>
                    <!-- Theme change button -->
                    <i class='bx bx-moon change-theme' id="theme-button" style="font-size: 25px; padding-top: 10px"></i>
                </div>
                
            </nav>
        </header>

        <!--=============== MAIN ===============-->
        <main class="main">
            <!--=============== HOME ===============-->
            <section class="home section" id="home">
                <div class="home__container container grid">
                    <div class="home__data">
                        <h1 class="home__greeting">Hello, Student</h1>
                        <span class="home__name">Here, you can exchange valuable experiences and advice 
                            while recycling used textbooks, tool kits and other 
                            things you don’t need anymore.</span>
                        <h3 class="home__education">So, have fun in studying and enjoy your poly lives.</h3>
                        <!-- About Button -->
                        <div class="home__buttons">
                        <?php if (!isset($_SESSION['user_id'])){?>
                            <a href="../login_register/login_register.php" class="button">Sign Up</a>
                        <?php } else{ echo ""; } ?>
                         </div>
                    </div>
                    <!--=============== Home Image ===================-->
                    <div class="home__handle">
                        <img src="images/Picture1.png" alt="alt" class="home__img">
                    </div>
                    <!--=============== Contact Links and Logos============-->
                    <div class="home__social">
                        <a href="https://www.linkedin.com/in/ei-pyae-kyaw-653571280/?originalSubdomain=sg"target="_blank" class="home__social-link">
                            <i class='bx bxl-linkedin-square'></i>
                        </a>
                        <a href="" target="_blank" class="home__social-link">
                            <i class='bx bxl-instagram' ></i>
                        </a>
                        <a href="" target="_blank" class="home__social-link">
                           <i class='bx bxl-whatsapp' ></i> 
                        </a>
                    </div>
                    <!--=============== Scroll Down Icon ===================-->
                    <a href="#about" class="home__scroll">
                        <i class='bx bx-mouse' style="font-size: 20px"></i>
                        <p class="home__scroll-name">Scroll Down</p>
                    </a>
                </div>
            </section>
            
            <!--=============== ABOUT ===============-->
            <section class="about section" id="about">
                <div class="section__subtitle" >UniCycle</div>
                <h2 class="section__title">About</h2>
                
                <div class="about__container container grid">
                    <img src="images/Picture2.png" alt="alt" class="about__img">
                    
                    <div class="about__data">
                        <div class="about__info">
                            <div class="about__box">
                                <i class='bx bx-universal-access'></i>
                                <h3 class="about__title">Community</h3>
                                <span class="about__subtitle">Sharing Knowledge</span>
                            </div>
                            <div class="about__box">
                                <i class='bx bx-store'></i>
                                <h3 class="about__title">Market Place</h3>
                                <span class="about__subtitle">Recycling Materials</span>
                            </div>
                        </div>
                        
                        <p class="about__description">
                            “UniCycle” was developed to create a sustainable marketplace
                             within educational institutions, allowing students to buy, 
                             sell, and donate used academic materials, thus supporting 
                             environmental initiatives and reducing waste.
                        </p>
                    </div>
                </div>
            </section>

            <!--=============== SKILLS ===============-->
            <section class="skills section" id="skills">
                <div class="section__subtitle">What You Do</div>
                <h2 class="section__title">PERKS</h2>
                
                <div class="skills__container container grid">
                    <div class="skills__content">
                        <h3 class="skills__title">
                            At Market Place
                        </h3>
                        
                        <div class="skills__box">
                            <div class="skills__group">
                                <div class="skills__data">
                                    <i class='bx bxs-leaf'></i>
                                    <div>
                                        <h3 class="skills__name">Promote Sustainability</h3>
                                    </div>
                                </div>
                                
                                <div class="skills__data">
                                    <i class='bx bxs-purchase-tag' ></i>
                                    <div>
                                        <h3 class="skills__name">Increase cost efficiency</h3>
                                    </div>
                                </div>
                                
                                <div class="skills__data">
                                    <i class='bx bxl-go-lang'></i>
                                    <div>
                                        <h3 class="skills__name">Easy access to school related information and materials</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="skills__content">
                        <h3 class="skills__title">
                            At Community
                        </h3>
                        
                        <div class="skills__box">
                            <div class="skills__group">
                                <div class="skills__data">
                                    <i class='bx bxs-book-reader' ></i>
                                    <div>
                                        <h3 class="skills__name">Provide academic support</h3>
                                    </div>
                                </div>
                                
                                <div class="skills__data">
                                    <i class='bx bxl-redux'></i>
                                    <div>
                                        <h3 class="skills__name">Create collaborative community</h3>
                                    </div>
                                </div>
                                
                                <div class="skills__data">
                                    <i class='bx bxl-go-lang'></i>
                                    <div>
                                        <h3 class="skills__name">Enhance academic and social lives</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!--=============== SERVICES ===============-->
            <section class="services section">
                <div class="section__subtitle">Best Things</div>
                <h2 class="section__title">Market Place</h2>
                
                <div class="services__container container grid">
                    <div class="services__card">
                        <h3 class="services__title">Peer-To-Peer<br>Marketplace</h3>
                        <div class="services__button">
                            See more <i class='bx bx-right-arrow-alt services__icon' ></i>
                        </div>
                        <div class="services__modal">
                            <div class="services__modal-content">
                                <i class='bx bx-x services__modal-close'></i>
                                <h3 class="services__modal-title">Peer-To-Peer Marketplace</h3>
                                <p class="services__modal-description">
                                    UniCycle creates a student-specific 
                                    marketplace for academic resources, 
                                    making it easier and more efficient 
                                    for students to find and acquire necessary materials.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="services__card">
                        <h3 class="services__title">Financial<br>Relief</h3>
                        <div class="services__button">
                            See more <i class='bx bx-right-arrow-alt services__icon'></i>
                        </div>
                        <div class="services__modal">
                            <div class="services__modal-content">
                                <i class='bx bx-x services__modal-close'></i>
                                <h3 class="services__modal-title">Financial Relief</h3>
                                <p class="services__modal-description">
                                    UniCycle allows the students to sell 
                                    and purchase or donate the second-hand 
                                    materials, making more affordable.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="services__card">
                        <h3 class="services__title">Project<br>Support</h3>
                        <div class="services__button">
                            See more <i class='bx bx-right-arrow-alt services__icon'></i>
                        </div>
                        <div class="services__modal">
                            <div class="services__modal-content">
                                <i class='bx bx-x services__modal-close'></i>
                                <h3 class="services__modal-title">Project Support</h3>
                                <p class="services__modal-description">
                                    UniCycle allows students to get advice 
                                    and feedback on their school project 
                                    from more experienced peers and alumni, 
                                    enhancing the quality and success of their education.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            

            <!--=============== CONTACT ===============-->
            <section class="contact section" id="contact">
                <div class="section__subtitle">Free Feel To Ask</div>
                <h2 class="section__title">Contact Us</h2>
                
                <div class='contact__container container grid'>
                    <div class='contact__content'>
                        <h3 class="contact__title">
                            Ask for Us
                        </h3>
                        <div class="contact__info">
                            <div class="contact__card">
                                <i class='bx bx-envelope contact__card-icon'></i>
                                <h3 class="contact__card-title">Email</h3>
                                <div class="contact__card-data">UniCycle.23@ichat.sp.edu.sg</div>
                                
                                <a href="mailto:eipyae.23@ichat.sp.edu.sg" target="_blank" class="contact__button">
                                    Write Us<i class='bx bx-right-arrow-alt contact__button-icon' ></i>
                                </a>
                            </div>
                            
                            <div class="contact__card">
                                <i class='bx bxl-whatsapp contact__card-icon' ></i>
                                <h3 class="contact__card-title">Whatsapp</h3>
                                <div class="contact__card-data">80163661</div>
                                
                                <a href="" target="_blank" class="contact__button">
                                    Write Us<i class='bx bx-right-arrow-alt contact__button-icon' ></i>
                                </a>
                            </div>
                            
                            <div class="contact__card">
                                <i class='bx bxl-telegram contact__card-icon' ></i>
                                <h3 class="contact__card-title">Telegram</h3>
                                <div class="contact__card-data">@Kathryn_EI</div>
                                
                                <a href="https://t.me/Kathryn_EI" target="_blank" class="contact__button">
                                    Write Us<i class='bx bx-right-arrow-alt contact__button-icon' ></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class='contact__content'>
                        <h3 class="contact__title">
                            Write your question
                        </h3>
                        <form action='' class="contact__form">
                            <div class="contact__form-div">
                                <label for="" class="contact__form-tag">Name</label>
                                <input type="text" placeholder="Insert your name" class="contact__form-input">
                            </div>
                            
                            <div class="contact__form-div">
                                <label for="" class="contact__form-tag">Email</label>
                                <input type="email" placeholder="Insert your email" class="contact__form-input">
                            </div>
                            
                            <div class="contact__form-div contact__form-area">
                                <label for="" class="contact__form-tag">Your Question</label>
                                <textarea name="" id="" cols="30" rows="10" placeholder="Write your question..." class="contact__form-input"></textarea>
                            </div>
                            
                            <button class="button">Send Message</button>
                        </form>
                    </div>
                </div>
            </section>
        </main>

        <!--=============== FOOTER ===============-->
        <footer class="footer">
            <div class="footer__container container">
                <h1 class="footer__title">UniCycle</h1>
                
                <ul class="footer__list">
                    <li>
                        <a href="#about" class="footer__link">About</a>
                    </li>
                    <li>
                        <a href="#work" class="footer__link">Market Place</a>
                    </li>
                    <li>
                        <a href="#skills" class="footer__link">Perks</a>
                    </li>
                </ul>
                
                <ul class="footer__social">
                    <a href="" target="_blank" class="footer__social-link">
                        <i class='bx bxl-facebook-circle' ></i>
                    </a>
                    
                    <a href="" target="_blank" class="footer__social-link">
                        <i class='bx bxl-telegram' ></i>
                    </a>
                    
                    <a href="" target="_blank" class="footer__social-link">
                        <i class='bx bxl-instagram' ></i>
                    </a>
                </ul>
                
                <div class="footer__copy">&#169;UniCycle By 2023 SP students</div>
            </div>
        </footer>

        <!--=============== SCROLLREVEAL ===============-->
        <script src="scrollreveal.min.js"></script>

        <!--=============== SWIPER JS ===============-->
        <script src=""></script>

        <!--=============== MIXITUP FILTER ===============-->
        <script src="mixitup.min.js"></script>

        <!--=============== MAIN JS ===============-->
        <script src="script.js"></script>
    </body>
</html>
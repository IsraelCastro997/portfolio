<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Israel Castro soy Desarrollador web freelancer ubicado en guadalajara, México"/>
        <meta name="author" content="Israel Castro" />
        <title>Israel Castro</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v5.15.3/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Lato:400,700,400italic,700italic" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
        <link rel="stylesheet" href="css/portafolio.css">
        <script src="js/main.js" ></script>
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    </head>
    <body id="page-top">
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg bg-secondary text-uppercase fixed-top" id="mainNav">
            <div class="container">
                <a class="navbar-brand" href="#page-top">{{ __('messages.Development') }}</a>
                <button class="navbar-toggler text-uppercase font-weight-bold bg-primary text-white rounded" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    Menu
                    <i class="fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="#portfolio">Portfolio</a></li>
                        <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="#about">{{ __('messages.About') }}</a></li>
                        <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="#contact">{{ __('messages.Contact') }}</a></li>
                        <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="/gallery">{{ __('messages.Gallery') }}</a></li>
                        <li class="lenguage"><a lang="es-ES" href="lang/es" title="Español" alt="Español"><img src="img/Mexico.png" alt="" height="16px" width="24px"></a></li>
                        <li class="lenguage"><a lang="en-EN" href="lang/en" title="English" alt="English"><img src="img/EU.png" alt="" height="16px" width="24px"></a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- Masthead-->
        <header class="masthead bg-header text-white text-center">
            <div class="container  align-items-start flex-column animado" id="animado">
                <!-- Masthead Avatar Image-->
                <img class="masthead-avatar mb-5 img-fluid img-banner" src="assets/img/avataaars.svg"  alt="desarrollador web" />
                <!-- Masthead Heading-->
                <h1 class="masthead-heading text-uppercase mb-0">Israel Castro</h1>
                <!-- Masthead Subheading-->
                <p class="masthead-subheading font-weight-light mb-0">{{ __('messages.Office') }}</p>
            </div>
        </header>
        <!-- Portfolio Section-->
        <section class="page-section mt-5 portfolio" id="portfolio">
            <div class="container texts">
              
                <!-- Portfolio Section Heading-->
                <h2 class="page-section-heading text-center text-uppercase mb-0 name item">Portfolio</h2>
                <!-- Icon Divider-->
                <div class="divider-custom paragraph item">
                    <div class="divider-custom-line"></div>
                    <div class=""><i class="fas fa-star"></i></div>
                    <div class="divider-custom-line"></div>
                </div>
                <!-- Portfolio Grid Items-->
                <div class="row justify-content-center">
                    @yield('content')
                    <!-- Portfolio Item 1-->
                </div>
            </div>
        </section>
        
        <!-- About Section-->
        <section class="page-section   mb-0" id="about">
            <div class="container texts">
                <!-- About Section Heading-->
                <h2 class="page-section-heading text-center text-uppercase name item">{{ __('messages.About') }}</h2>
                <!-- Icon Divider-->
                <div class="divider-custom divider-dark paragraph item">
                    <div class="divider-custom-line"></div>
                    <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                    <div class="divider-custom-line"></div>
                </div>
                <!-- About Section Content-->
                <div class="row text-justify">
                    <div class="col-lg-4 ms-auto"><p class="lead">{{ __('messages.About1') }} </p></div>
                    <div class="col-lg-4 me-auto"><p class="lead">{{ __('messages.About2') }}</p></div>
                </div>
                <!-- About Section Button-->
                <div class="text-center mt-4">
                    <a class="btn btn-xl btn-outline-light" href="assets/CV.pdf" target="_blank">
                        <i class="fas fa-download me-2"></i>
                        CV
                    </a>
                </div>
            </div>
        </section>


        <div class="container-fluid mx-auto text-center " style="overflow: hidden">
            <div _ngcontent-von-c21="" class="div-general my-5">
                <div _ngcontent-von-c21="" class="div-general-imagenes">
                    <h2 _ngcontent-von-c21="" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="2000" class="aos-init aos-animate">{{ __('messages.Tecnologies') }}</h2>
                    <div _ngcontent-von-c21="" data-aos="fade-left" data-aos-easing="linear" data-aos-duration="2000" class="div-text aos-init aos-animate">
                        <p _ngcontent-von-c21="">{{ __('messages.TecnologiesDesc') }}</p>
                    </div>

                    <div _ngcontent-von-c21="" class="div-imagenes">
                        <div _ngcontent-von-c21="" class="row g-0">

                            <div _ngcontent-von-c21="" data-aos="fade-down" data-aos-duration="2000" class="col-4 col-sm-4 col-md-2 col-lg-2 col-xl-2 div-img aos-init aos-animate">
                                <img _ngcontent-von-c21="" src="assets/img/tecnologias/HTML.png" alt="HTML" srcset="">
                                <h3 _ngcontent-von-c21="">HTML</h3>
                            </div>

                            <div _ngcontent-von-c21="" data-aos="fade-up" data-aos-duration="2000" class="col-4 col-sm-4 col-md-2 col-lg-2 col-xl-2 div-img aos-init aos-animate"><img _ngcontent-von-c21="" src="assets/img/tecnologias/CSS.png" alt="CSS" srcset=""><h3 _ngcontent-von-c21="">CSS</h3>
                            </div>

                            <div _ngcontent-von-c21="" data-aos="fade-down" data-aos-duration="2000" class="col-4 col-sm-4 col-md-2 col-lg-2 col-xl-2 div-img aos-init aos-animate">
                                <img _ngcontent-von-c21="" src="assets/img/tecnologias/PHP.png" alt="PHP" class="img-php"><h3 _ngcontent-von-c21="">PHP</h3>
                            </div>

                            <div _ngcontent-von-c21="" data-aos="fade-up" data-aos-duration="2000" class="col-4 col-sm-4 col-md-2 col-lg-2 col-xl-2 div-img aos-init aos-animate">
                                <img _ngcontent-von-c21="" src="assets/img/tecnologias/Bootstrap.png" alt="Bootstrap" srcset=""><h3 _ngcontent-von-c21="">Bootstrap</h3>
                            </div>

                            <div _ngcontent-von-c21="" data-aos="fade-down" data-aos-duration="2000" class="col-4 col-sm-4 col-md-2 col-lg-2 col-xl-2 div-img aos-init aos-animate">
                                <img _ngcontent-von-c21="" src="assets/img/tecnologias/NodeJS.png" alt="Angular"><h3 _ngcontent-von-c21="">NodeJS</h3>
                            </div>

                            <div _ngcontent-von-c21="" data-aos="fade-up" data-aos-duration="2000" class="col-4 col-sm-4 col-md-2 col-lg-2 col-xl-2 div-img aos-init aos-animate">
                                <img _ngcontent-von-c21="" src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9Ii0xMS41IC0xMC4yMzE3NCAyMyAyMC40NjM0OCI+CiAgPHRpdGxlPlJlYWN0IExvZ288L3RpdGxlPgogIDxjaXJjbGUgY3g9IjAiIGN5PSIwIiByPSIyLjA1IiBmaWxsPSIjNjFkYWZiIi8+CiAgPGcgc3Ryb2tlPSIjNjFkYWZiIiBzdHJva2Utd2lkdGg9IjEiIGZpbGw9Im5vbmUiPgogICAgPGVsbGlwc2Ugcng9IjExIiByeT0iNC4yIi8+CiAgICA8ZWxsaXBzZSByeD0iMTEiIHJ5PSI0LjIiIHRyYW5zZm9ybT0icm90YXRlKDYwKSIvPgogICAgPGVsbGlwc2Ugcng9IjExIiByeT0iNC4yIiB0cmFuc2Zvcm09InJvdGF0ZSgxMjApIi8+CiAgPC9nPgo8L3N2Zz4K" alt="Java" width="64px"><h3 _ngcontent-von-c21="">React</h3>
                            </div>
                        </div>
                        
                        <div _ngcontent-von-c21="" class="row imgs2 g-0">
                           
                            <div _ngcontent-von-c21="" data-aos="fade-down" data-aos-duration="2000" class="col-4 col-sm-4 col-md-2 col-lg-2 col-xl-2 div-img aos-init aos-animate">
                                <img _ngcontent-von-c21="" src="assets/img/tecnologias/Laravel.png" alt="Java para android"><h3 _ngcontent-von-c21="">Laravel</h3>
                            </div>

                            <div _ngcontent-von-c21="" data-aos="fade-up" data-aos-duration="2000" class="col-4 col-sm-4 col-md-2 col-lg-2 col-xl-2 div-img aos-init aos-animate">
                                <img _ngcontent-von-c21="" src="assets/img/tecnologias/javascript.png" alt="Javascript" srcset=""><h3 _ngcontent-von-c21="">Javascript</h3>
                                
                            </div>

                            <div _ngcontent-von-c21="" data-aos="fade-down" data-aos-duration="2000" class="col-4 col-sm-4 col-md-2 col-lg-2 col-xl-2 div-img aos-init aos-animate">
                                <img _ngcontent-von-c21="" src="assets/img/tecnologias/MySQL.png" alt="MySQL" class="img-MySQL"><h3 _ngcontent-von-c21="">MySQL</h3>
                            </div>

                            <div _ngcontent-von-c21="" id="id-Wordpress" data-aos="fade-up" data-aos-duration="2000" class="col-4 col-sm-4 col-md-2 col-lg-2 col-xl-2 div-img aos-init aos-animate">
                                <img _ngcontent-von-c21="" src="assets/img/tecnologias/Wordpress.png" alt="Adobe XD" class="img-Wordpress"><h3 _ngcontent-von-c21="">Wordpress</h3>
                            </div>

                            <div _ngcontent-von-c21="" data-aos="fade-down" data-aos-duration="2000" class="col-4 col-sm-4 col-md-2 col-lg-2 col-xl-2 div-img aos-init aos-animate">
                                <img _ngcontent-von-c21="" src="assets/img/tecnologias/Github.png" alt="Github"><h3 _ngcontent-von-c21="">Github</h3>
                            </div>
                            <div _ngcontent-von-c21="" data-aos="fade-up" data-aos-duration="2000" class="col-4 col-sm-4 col-md-2 col-lg-2 col-xl-2 div-img aos-init aos-animate">
                                <img _ngcontent-von-c21="" src="assets/img/tecnologias/docker-logo-vector.svg" alt="Java"><h3 _ngcontent-von-c21="">Docker</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    
        </div>

        <!-- Contact Section-->
        <section class="page-section" id="contact">
            <div class="container texts">
                <!-- Contact Section Heading-->
                <h2 class="page-section-heading text-center text-uppercase name item mb-0">{{ __('messages.ContactMe') }}</h2>
                <!-- Icon Divider-->
                <div class="divider-custom paragraph item">
                    <div class="divider-custom-line"></div>
                    <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                    <div class="divider-custom-line"></div>
                </div>
                <!-- Contact Section Form-->
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-xl-7">
                        <form id="contactForm" data-sb-form-api-token="API_TOKEN">
                            <!-- Name input-->
                            <div class="form-floating mb-3">
                                <input class="form-control" id="name" type="text" placeholder="Enter your name..." data-sb-validations="required" />
                                <label for="name">{{ __('messages.Name') }}</label>
                                <div class="invalid-feedback" data-sb-feedback="name:required">A name is required.</div>
                            </div>
                            <!-- Email address input-->
                            <div class="form-floating mb-3">
                                <input class="form-control" id="email" type="email" placeholder="name@example.com" data-sb-validations="required,email" />
                                <label for="email">{{ __('messages.Email') }}</label>
                                <div class="invalid-feedback" data-sb-feedback="email:required">An email is required.</div>
                                <div class="invalid-feedback" data-sb-feedback="email:email">Email is not valid.</div>
                            </div>
                            <!-- Phone number input-->
                            <div class="form-floating mb-3">
                                <input class="form-control" id="phone" type="tel" placeholder="(123) 456-7890" data-sb-validations="required" />
                                <label for="phone">{{ __('messages.Phone') }}</label>
                                <div class="invalid-feedback" data-sb-feedback="phone:required">A phone number is required.</div>
                            </div>
                            <!-- Message input-->
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="message" type="text" placeholder="Enter your message here..." style="height: 10rem" data-sb-validations="required"></textarea>
                                <label for="message">{{ __('messages.Message') }}</label>
                                <div class="invalid-feedback" data-sb-feedback="message:required">A message is required.</div>
                            </div>
                            <!-- Submit success message-->
                            <!---->
                            <!-- This is what your users will see when the form-->
                            <!-- has successfully submitted-->
                            <div class="d-none" id="submitSuccessMessage">
                                <div class="text-center mb-3">
                                    <div class="fw-bolder">Form submission successful!</div>
                                    To activate this form, sign up at
                                    <br />
                                </div>
                            </div>
                            <!-- Submit error message-->
                            <div class="d-none" id="submitErrorMessage"><div class="text-center text-danger mb-3">Error sending message!</div></div>
                            <!-- Submit Button-->
                            <button class="btn btn-primary btn-xl disabled" id="submitButton" type="submit">Send</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <!-- Footer-->
        <footer class="footer text-center">
            <div class="container">
                <div class="row">
                    <!-- Footer Location-->
                    <div class="col-lg-4 mb-5 mb-lg-0">
                        <h4 class="text-uppercase mb-4">Location</h4>
                        <p class="lead mb-0">
                           Guadalajara, Jalisco.
                        </p>
                    </div>
                    <!-- Footer Social Icons-->
                    <div class="col-lg-4 mb-5 mb-lg-0">
                        <h4 class="text-uppercase mb-4">Around the Web</h4>
                        <div class="main center">
                            <ul class="social-icons">
                                <li class="text-center"><a href="https://www.facebook.com/demian.castro.5209/" target="_blank"><i class="fab fa-facebook"></i></a></li>
                                <li class="text-center"><a href="https://www.linkedin.com/in/israel-ramon-castro-becerra-3284a51b7/" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                                <li class="text-center"><a href="https://api.whatsapp.com/send/?phone=5213330096752&app_absent=0" target="_blank"><i class="fab fa-whatsapp"></i></a></li>
                                <li class="text-center"><a href="https://github.com/IsraelCastro997" target="_blank"><i class="fab fa-github"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <!-- Footer About Text-->
                    <div class="col-lg-4">
                        <h4 class="text-uppercase mb-4">About Freelancer</h4>
                        <p class="lead mb-0">
                        </p>
                    </div>
                </div>
            </div>
        </footer>
        <!-- Copyright Section-->
        <div class="copyright py-4 text-center text-white">
            <div class="container"><small>Copyright &copy; IsraelCastro.net 2021</small></div>
        </div>
        
        <script>
            AOS.init();
        </script>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        
      
    </body>
</html>

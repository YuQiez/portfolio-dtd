@extends('layouts.app')

@section('title')
    Home Page
@endsection

@section('content')
<div class="content">
                <!-- Header Start -->
                <div class="header" id="header">
                    <div class="content-inner">
                        <p>I'm</p>
                        <h1>Syauqi Amran</h1>
                        <h2></h2>
                        <div class="typed-text">Web Designer, Web Developer, Front End Developer, Back End Developer, Apps Developer</div>
                    </div>
                </div>
                <!-- Header End -->
                
                <!-- Large Button Start -->
                <div class="large-btn">
                    <div class="content-inner">
                        <a class="btn" href="#"><i class="fa fa-download"></i>Resume</a>
                        <a class="btn" href="#contact"><i class="fa fa-hands-helping"></i>Hire Me</a>
                    </div>
                </div>
                <!-- Large Button End -->
                
                <!-- About Start -->
                <div class="about" id="about">
                    <div class="content-inner">
                        <div class="content-header">
                            <h2>About Me</h2>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-md-6 col-lg-5">
                                <img src="{{ asset('images/about/'.$about->image) }}" alt="Image">
                            </div>
                            <div class="col-md-6 col-lg-7">
                                <p>
                                    {{ $about->description }}
                                </p>
                                <a class="btn" href="#contact">Hire Me</a>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="skills">
                                    <div class="skill-name">
                                        <p>HTML</p><p>{{ $about->skill1 }}%</p>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" aria-valuenow="{{ $about->skill1 }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="skill-name">
                                        <p>LARAVEL</p><p>{{ $about->skill2 }}%</p>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" aria-valuenow="{{ $about->skill2 }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="skills">
                                    <div class="skill-name">
                                        <p>JavaScript</p><p>{{ $about->skill3 }}%</p>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" aria-valuenow="{{ $about->skill3 }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="skill-name">
                                        <p>C++</p><p>{{ $about->skill4 }}%</p>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" aria-valuenow="{{ $about->skill4 }}" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- About End -->
                
                <!-- Education Start -->
                <div class="education" id="education">
                    <div class="content-inner">
                        <div class="content-header">
                            <h2>Education</h2>
                        </div>
                        <div class="row align-items-center">
                            @foreach ($educations as $education)
                            <div class="col-md-6">
                                <div class="edu-col">
                                    <span>{{ $education->date }}</span>
                                    <h3>{{ $education->name }}</h3>
                                    <p>{{ $education->description }}</p>
                                </div>
                            </div>
                            @endforeach

                            
                        </div>
                    </div>
                </div>
                <!-- Education Start -->
                
                <!-- Experience Start -->
                <div class="experience" id="experience">
                    <div class="content-inner">
                        <div class="content-header">
                            <h2>Experience</h2>
                        </div>
                        <div class="row align-items-center">
                           @foreach ($experiences as $item)
                           <div class="col-md-6">
                                <div class="exp-col">
                                    <span>{{ $item->date }}</span>
                                    <h3>{{ $item->company }}</h3>
                                    <h4>{{ $item->location }}</h4>
                                    <h5>{{ $item->position }}</h5>
                                    <p>{{ $item->description }}</p>
                                </div>
                            </div>
                           @endforeach

                        </div>
                    </div>
                </div>
                <!-- Experience Start -->
                
                <!-- Service Start -->
                <div class="service" id="service">
                    <div class="content-inner">
                        <div class="content-header">
                            <h2>Service</h2>
                        </div>
                        <div class="row align-items-center">
                            @foreach ($services as $service)
                         <div class="col-md-6">
                                <div class="srv-col">
                                    <i class="{{ $service->icon }}"></i>
                                    <h3>{{ $service->name }}</h3>
                                    <p>{{ $service->description }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <!-- Service Start -->
                
                <!-- Portfolio Start -->
                <div class="portfolio" id="portfolio">
                    <div class="content-inner">
                        <div class="content-header">
                            <h2>Portfolio</h2>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <ul id="portfolio-flters">
                                    <li data-filter="*" class="filter-active">All</li>
                                    <li data-filter=".web-des">Design</li>
                                    <li data-filter=".web-dev">Development</li>
                                    <li data-filter=".others">Others</li>
                                </ul>
                            </div>
                        </div>
                        <div class="row portfolio-container">
                          @foreach ($portfolios as $portfolio)
                           <div class="col-lg-4 col-md-6 portfolio-item {{ $portfolio->type }}">
                                <div class="portfolio-wrap">
                                    <figure>
                                        <img src="{{ asset('images/portfolio/'.$portfolio->image) }}" class="img-fluid" alt="">
                                        <a href="{{ asset('images/portfolio/'.$portfolio->image) }}" data-lightbox="portfolio" data-title="{{ $portfolio->name }}" class="link-preview" title="Preview"><i class="fa fa-eye"></i></a>
                                        <a href="#" class="link-details" title="More Details"><i class="fa fa-link"></i></a>
                                        <a class="portfolio-title" href="#">{{ $portfolio->name }} <span>{{ $portfolio->type }}</span></a>
                                    </figure>
                                </div>
                            </div>
                          
                          @endforeach


                        </div>
                    </div>
                </div>
                <!-- Portfolio Start -->
                
                
                <!-- Contact Start -->
                <div class="contact" id="contact">
                    <div class="content-inner">
                        <div class="content-header">
                            <h2>Contact</h2>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-md-12">
                                <div class="contact-info">
                                    <p><i class="fa fa-user"></i>Amirul Syauqi Amran</p>
                                    <p><i class="fa fa-tag"></i>Full Stack Developer</p>
                                    <p><i class="fa fa-envelope"></i><a href="mailto:d20231106381@siswa.upsi.edu.my">d20231106381@siswa.upsi.edu.my</a></p>
                                    <p><i class="fa fa-phone"></i><a href="tel:+601124234589">+601124234589</a></p>
                                    <p><i class="fa fa-map-marker"></i>Tanjong Malim,Perak, Malaysia</p>
                                    <div class="social">
                                        <a class="btn" href=""><i class="fab fa-twitter"></i></a>
                                        <a class="btn" href=""><i class="fab fa-facebook-f"></i></a>
                                        <a class="btn" href=""><i class="fab fa-youtube"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Contact End -->
                
                <!-- Footer Start -->
                <div class="footer">
                    <div class="content-inner">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <p>&copy; Copyright <a href="https://d20231106381.khoqiez.com">d20231106381.khoqiez.com</a>. All Rights Reserved</p>
                            </div>
                            <div class="col-md-6">
                                <p>Powered by <a href="https://htmlcodex.com">HTML Codex</a></p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Footer Start -->
            </div>

@endsection
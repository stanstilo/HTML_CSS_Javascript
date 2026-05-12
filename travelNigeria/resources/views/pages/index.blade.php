@extends('front.master')

@section('content')
      
  <div class="bg-default enquiry-form ">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 ">
                        <!-- form -->
                        <form>
                            <div class="row">
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-3 col-12">
                                    <div class="form-group">
                                        <label class="control-label sr-only" for="select"></label>
                                        <div class="select">
                                            <select id="select" name="city" class="form-control">
                                                <option value="">What is your area of interest?</option>
                                                <option value="">Managed Farm Land Ownership</option>
                                                <option value="">Managed Poultry Ownership</option>
                                                <option value="">Farming Best Practice Training Program</option>
                                                <option value="">Purchased Farm Products</option>
                                                <option value="">General Information</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-3 col-12">
                                    <div class="form-group">
                                        <label class="control-label sr-only" for="datepicker"></label>
                                        <div class="input-group">
                                            <input id="datepicker" name="datepicker" type="text" placeholder="Date" class="form-control" required>
                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-3 col-12">
                                        <div class="form-group">
                                            <label class="control-label sr-only" for="email"></label>
                                            <div class="email">
                                                <input id="email" name="email" type="text" placeholder="Email" class="form-control" required>
                                    
                                            </div>
                                        </div>
                                    </div>
                               
                                <div class="col-xl-3 col-lg-12 col-md-6 col-sm-3 col-12">
                                    <button type="submit" name="singlebutton" class="btn btn-primary btn-lg">Enquiry Now</button>
                                </div>
                            </div>
                        </form>
                        <!-- /.form -->
                    </div>
                </div>
            </div>
        </div>


        <div class="space-medium">
                <div class="container">
                    <!-- about-head -->
                    <div class="row">
                        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12 mb60">
                            <div class="">
                                <h2>ABEO Farms </h2>
                            </div>
                        </div>
                        <div class="col-xl-8 col-lg-8 offset-md-1 col-md-8 col-sm-12 col-12 mb60">
                            <div class="">
                                <p class="lead">ABEO Farms is an Agro Allied Services company engaged in Arable and Poultry operations in Nigeria.</p>
                            </div>
                        </div>
                    </div>
                    <!-- /.about-head -->
                    <div class="row">
                        <!-- feature-section -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 ">
                            <div class="well-block">
                                <!-- feature-left -->
                                <div class="feature-left">
                                    <div class="feature-icon"><img src="./images/calendar.png" alt=""></div>
                                    <div class="feature-content">
                                        <h4>Perfect Time To Invest In Agric</h4>
                                        
                                    </div>
                                </div>
                                <!-- /.feature-left -->
                                <!-- feature-left -->
                                <div class="feature-left">
                                    <div class="feature-icon"><img src="./images/adventure.png" alt=""></div>
                                    <div class="feature-content">
                                        <h4>Your Investment Is Professionally Managed By Experts</h4>
            
                                    </div>
                                </div>
                               
                                <div class="feature-left">
                                    <div class="feature-icon"><img src="./images/hotel.png" alt=""></div>
                                    <div class="feature-content">
                                        <h4>Grow Your Investment At Your Own Pace</h4>
                                        
                                    </div>
                                </div>
                               
                            </div>
                        </div>
                    </div>
                </div>
            </div>



        <!-- tour-service -->
        <div class="space-medium">
            <div class="container">
                <!-- tour-1 -->
                <div class="row ">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 ">
                                <div class="section-title">
                                    <h2>Poultry Ownership Program</h2>
                                </div>
                            </div>
                    <div class="col-xl-4 col-lg-4 offset-md-1 col-md-4 col-sm-12 col-12 mb40">
                        <div class="tour-img">
                            <a href="#" class="imghover"> <img src="./images/poultry.jpeg" alt="" class="img-fluid"></a>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-5 offset-md-1 col-md-5 col-sm-12 col-12 mb40">
                        <div class="tour-block">
                            <div class="tour-content">
                                <h2 class="mb30"><a href="#" class="title">Your Own Professionally Managed Poultry Pen</a></h2>
                                <p class="mb30">Your Own Professionally Managed Poultry Pen</p>
                                <a href="#" class="btn-link">Learn more<i class="fa fa-angle-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.tour-1 -->
                <!-- tour-2 -->
                <div class="row">
                    <div class="col-xl-5 col-lg-5 offset-md-1 col-md-5 col-sm-12 col-12 mb40">
                        <div class="tour-block">
                            <div class="tour-content">
                                <h2 class="mb30"><a href="#" class="title">Centralized Poultry Management & Quality Control</a></h2>
                                <p class="mb30">Centralized Poultry Management & Quality Control</p>
                                <a href="#" class="btn-link">Learn more<i class="fa fa-angle-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 offset-md-1 col-md-4 col-sm-12 col-12 mb40">
                        <div class="tour-img">
                            <a href="#" class="imghover"> <img src="./images/poultry.jpeg" alt="" class="img-fluid"></a>
                        </div>
                    </div>
                </div>
                <!-- /.tour-2 -->
                <!-- tour-3 -->
                <div class="row">
                    <div class="col-xl-4 col-lg-4 offset-md-1 col-md-4 col-sm-12 col-12 mb20">
                        <div class="tour-img">
                            <a href="#" class="imghover"> <img src="./images/poultry.jpeg" alt="" class="img-fluid"></a>
                        </div>
                    </div>
                    <div class="col-xl-5 col-lg-5 offset-md-1 col-md-5 col-sm-12 col-12 mb20">
                        <div class="tour-block">
                            <div class="tour-content">
                                <h2 class="mb30"><a href="#" class="title">Assigned Name Account Management Officer</a></h2>
                                <p class="mb30">Assigned Name Account Management Officer</p>
                                <a href="#" class="btn-link">Learn more<i class="fa fa-angle-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.tour-3 -->
            </div>
        </div>
        <!-- /.tour-service -->
        <!-- destination-section -->
        <div class="space-medium">
            <div class="container-fluid">
                <div class="row">
                    <!-- section-title -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 ">
                        <div class="section-title">
                            <h2>Multiple Options To Sell Your Products</h2>
                        </div>
                    </div>
                    <!-- /.section-title -->
                </div>
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 nopl nopr">
                        <!-- destination-section -->
                        <div class="destination-block">
                            <div class="desti-img">
                                <img src="./images/poultry.jpeg" alt="">
                                <a href="#" class="desti-title">Live Chickens</a>
                                <div class="overlay">
                                </div>
                               
                            </div>
                        </div>
                        <!-- /.destination-section -->
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 nopl nopr">
                        <!-- destination-section -->
                        <div class="destination-block">
                            <div class="desti-img">
                                <img src="./images/poultry.jpeg" alt="">
                                <a href="#" class="desti-title">Frozen Chickens</a>
                                <div class="overlay">
                                </div>
                               
                            </div>
                        </div>
                        <!-- /.destination-section -->
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 nopr nopl">
                        <!-- destination-section -->
                        <div class="destination-block">
                            <div class="desti-img">
                                <img src="./images/poultry.jpeg" alt="">
                                <a href="#" class="desti-title">Smoked Chickens</a>
                                <div class="overlay">
                                </div>
                                
                            </div>
                        </div>
                        <!-- /.destination-section -->
                    </div>
                    <!-- destination-section -->
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 nopr nopl">
                        <div class="destination-block">
                            <div class="desti-img">
                                <img src="./images/poultry.jpeg" alt="">
                                <a href="#" class="desti-title">Eggs</a>
                                <div class="overlay">
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <!-- /.destination-section -->
                </div>
            </div>
        </div>
        
        <!-- /.about-section -->
        <!-- service-section -->
        <div class="space-medium service-wrapper" style="">
            <div class="container">
                <!-- service-head -->
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12 mb60">
                        <div class="">
                            <h2>Poultry Sales</h2>
                        </div>
                    </div>
                    <div class="col-xl-8 col-lg-8 offset-md-1 col-md-8 col-sm-12 col-12 mb60">
                        <div class="">
                            <p class="lead">Arrange Direct Sale Of Your Poultry Products or Sell To Comapny Off taker </p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        <!-- /.service-section -->
        <!-- testimonial-section -->
        <div class="space-medium bg-light">
            <div class="container">
                <div class="row">
                    <!-- testimonial-head -->
                    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb60">
                        <div class="testimonial-head">
                            {{--  <div class="quote-icon">
                                <img src="./images/left_quote.png" alt="">
                            </div>  --}}
                            <h2 class="mb40">SOCIAL RESPONSIBILITY AND GIVING BACK</h2>
                            {{--  <a href="#" class="btn-link">Read All Reviews <i class="fa fa-angle-right"></i></a>  --}}
                        </div>
                    </div>
                    <!-- /.testimonial-head -->
                    <div class="col-xl-6 col-lg-6 offset-md-1 col-md-6 col-sm-12 col-12 mb60">
                        <div class="testimonial-carousel">
                            <div class="owl-carousel owl-theme testimonial-owl">
                                <!-- testimonial-item -->
                                <div class="item">
                                    <div class="testimonial-block">
                                        <div class="testimonial-content">
                                            <p class="testimonial-text">Founding member and major sponsor of United Ashipa OO Corporative MultiPurpose Society</p>
                                            {{-- <span class="testi-meta"><strong>- Azeez Akinsola</strong> (USA)</span> --}}
                                            <div class="testi-arrow"></div>
                                        </div>
                                        <div class="testi-img">
                                            <img src="./images/abeologo.jpg" alt="" class="rounded-circle" >
                                        </div>
                                    </div>
                                </div>
                                <!-- /.testimonial-item -->
                                <!-- testimonial-item -->
                                <div class="item">
                                    <div class="testimonial-block">
                                        <div class="testimonial-content">
                                            <p class="testimonial-text">Financial Literacy:Organizers of money management training classes to enable financial empowerment</p>
                                            {{-- <span class="testi-meta"><strong>- Tolu Akin-Olugbemi</strong> (USA)</span> --}}
                                            <div class="testi-arrow"></div>
                                        </div>
                                        <div class="testi-img">
                                            <img src="./images/abeologo.jpg" alt="" >
                                        </div>
                                    </div>
                                </div>
                                <!-- /.testimonial-item -->
                                <!-- testimonial-item -->
                                <div class="item">
                                    <div class="testimonial-block">
                                        <div class="testimonial-content">
                                            <p class="testimonial-text">Agric Vocational Training Program: Organizers of best practice Agricultural training program to improve local farming practices</p>
                                            {{-- <span class="testi-meta"><strong>- Lewu Emmanuel</strong> (France)</span> --}}
                                            <div class="testi-arrow"></div>
                                        </div>
                                        <div class="testi-img">
                                            <img src="./images/abeologo.jpg" alt="" >
                                        </div>
                                    </div>
                                </div>
                                <!-- /.testimonial-item -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    @endsection
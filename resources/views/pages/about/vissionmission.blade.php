@extends('layout.main')

@section('main-content')
    <section class="page-header section-notch">
        <div class="overlay">
            <div class="container">
                <h3>Vission & Mission</h3>
                <ul>
                    <li><a href="{{ url('/') }}">Home /</a></li>
                    <li>About / Vission & Mission</li>
                </ul>
            </div><!-- container -->
        </div><!-- overlay -->
    </section><!-- page header -->
    <!-- Page Header End here -->

    <!-- Blog Post Start here -->
    <section class="blog-post padding-120">
        <div class="container">
            <div class="row">

                <div class="col-lg-12">
                    <div class="single-post ">








                        <div class="post-content">
                            <h3>Vision</h3>
                            <p>
                            <p>"To nurture and empower students to become innovative, compassionate, and responsible global
                                citizens"</p>
                            </p>
                        </div>














                        <div class="post-content">
                            <h3>Mission</h3>
                            <p>
                                <style>
                                    .single-post .post-content {
                                        margin-bottom: 20px;
                                        border-top: 1px solid #f0f0f0;
                                    }
                                </style>
                            <p>" We are committed to delivering a high-quality education, promoting ethical values, and
                                equipping students with the skills necessary to succeed in a dynamic world."</p>
                            </p>
                        </div>










                    </div><!-- single post -->
                </div>

            </div>
        </div>
    </section>
    <!-- Blog Post End here -->
@endsection

@extends('layout')
@section('content')

 <style>
        :root {
            --primary-color: #8a6d3b;
            --primary-light: #f9f5eb;
            --secondary-color: #d5c7a8;
            --accent-color: #c19a6b;
            --text-dark: #333333;
            --text-light: #666666;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }



        .container-custom {
            max-width: 900px;
            margin: 0 auto;
        }

        .page-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-header h1 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: var(--text-light);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .options-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .option-card {
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            flex: 1;
            min-width: 300px;
            max-width: 400px;
            display: flex;
            flex-direction: column;
            border: none;
        }

        .option-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
        }

        .option-header {
            background-color: var(--primary-color);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }

        .option-header h3 {
            margin: 0;
            font-weight: 600;
            font-size: 1.5rem;
        }

        .option-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .option-body {
            padding: 2rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .option-body p {
            color: var(--text-light);
            margin-bottom: 1.5rem;
            line-height: 1.6;
            flex-grow: 1;
        }

        .option-features {
            margin-bottom: 1.5rem;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 0.75rem;
        }

        .feature-icon {
            color: var(--accent-color);
            margin-right: 10px;
            font-size: 0.9rem;
            margin-top: 3px;
        }

        .feature-text {
            font-size: 0.95rem;
            color: var(--text-dark);
        }

        .btn-option {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 0.9rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .btn-option:hover {
            background-color: #7a5d2b;
            color: white;
            transform: scale(1.03);
        }

        .btn-icon {
            margin-left: 8px;
            font-size: 1.1rem;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 2.5rem 0;
        }

        .divider-line {
            flex-grow: 1;
            height: 1px;
            background-color: #e0e0e0;
        }

        .divider-text {
            padding: 0 1.5rem;
            color: var(--text-light);
            font-weight: 600;
            font-size: 1rem;
        }

        .option-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: var(--accent-color);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .option-card-wrapper {
            position: relative;
        }

        @media (max-width: 768px) {
            .options-container {
                flex-direction: column;
                align-items: center;
            }

            .option-card {
                width: 100%;
                max-width: 100%;
            }
        }

        .help-section {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #eee;
        }

        .help-section p {
            color: var(--text-light);
            margin-bottom: 0.5rem;
        }

        .help-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .help-link:hover {
            text-decoration: underline;
        }
    </style>

<!-- Breadcrumb Section Start -->
<section class="breadcrumb-section text-white d-flex align-items-center">
  <div class="container text-center">
    <h1 class="display-5 mb-3">{{$title}}</h1>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-white-50 text-decoration-none">Home</a></li>
        <li class="breadcrumb-item active text-white" aria-current="page">{{$title}}</li>
      </ol>
    </nav>
  </div>
</section>
<!-- Breadcrumb Section End -->
<div class="container container-custom">
        <div class="page-header">
            <h1>List Your Handbag for Sale</h1>
            <p>Choose the method that works best for you to quickly list your pre-owned handbag on our marketplace.</p>
        </div>

        <div class="options-container">
            <!-- Option 1: Manual Form -->
            <div class="option-card-wrapper">
                <div class="option-card">
                    <div class="option-header">
                        <div class="option-icon">
                            <i class="fas fa-edit"></i>
                        </div>
                        <h3 class="text-light">Fill Form Manually</h3>
                    </div>
                    <div class="option-body">
                        <p>Complete our step-by-step form to provide all details about your handbag. Perfect for unique or custom items.</p>

                        <div class="option-features">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="feature-text">Best for unique or custom handbags</div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="feature-text">Control over every detail and description</div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="feature-text">Add custom photos and condition notes</div>
                            </div>
                        </div>

                        <a href="{{route('products.create')}}" id="manualFormBtn" class="btn btn-option">
                            Start Filling Form <i class="fas fa-arrow-right btn-icon"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Option 2: Search & Auto-fill -->
            <div class="option-card-wrapper">
                <div class="option-card">
                    <div class="option-header" style="background-color: #2c3e50;">
                        <div class="option-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="text-light">Search & Auto-Fill</h3>
                    </div>
                    <div class="option-body">
                        <p>Find a similar handbag already listed on our site and auto-fill the form with its details. Save time and ensure accuracy.</p>

                        <div class="option-features">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="feature-text">Quick listing for popular brands & models</div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="feature-text">Auto-fill brand, category, and specifications</div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="feature-text">Customize auto-filled details as needed</div>
                            </div>
                        </div>

                        <a href="{{route('product.select')}}" id="searchAutoFillBtn" class="btn btn-option" style="background-color: #2c3e50;">
                            Search Products <i class="fas fa-search btn-icon"></i>
                        </a>
                    </div>
                </div>
                {{--<div class="option-badge">Recommended</div>--}}
            </div>
        </div>

    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Handle button clicks
        document.getElementById('manualFormBtn').addEventListener('click', function() {
            // In a real application, this would redirect to the multi-step form
            alert('Redirecting to the multi-step form...');
            // window.location.href = '/create-listing/form';
        });

        document.getElementById('searchAutoFillBtn').addEventListener('click', function() {
            // In a real application, this would redirect to the search page
            alert('Redirecting to search products page...');
            // window.location.href = '/create-listing/search';
        });

        // Add some interactive effects
        const optionCards = document.querySelectorAll('.option-card');
        optionCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.zIndex = '10';
            });

            card.addEventListener('mouseleave', function() {
                this.style.zIndex = '1';
            });
        });
    </script>



@endsection

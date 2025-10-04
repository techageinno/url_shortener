<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>URL Shortener</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
  <style>
        :root {
            --dark-blue: #1a365d;
            --orange: #f66b0e;
            --white: #ffffff;
            --light-gray: #f8f9fa;
            --dark-blue-light: #2c5282;
            --gray-200: #e2e8f0;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--dark-blue) 0%, var(--dark-blue-light) 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
            color: var(--white);
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .logo-text {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--orange) 0%, #ff8c42 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
        }
        
        .logo-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-top: 0.5rem;
        }
        
        .url-form-container {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            padding: 2.5rem;
            margin-bottom: 2rem;
        }
        
        .form-title {
            color: var(--dark-blue);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .input-group {
            margin-bottom: 1.5rem;
        }
        
        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 1rem;
            height: 56px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 0.25rem rgba(246, 107, 14, 0.25);
            outline: none;
        }
        
        .btn-shorten {
            background: linear-gradient(135deg, var(--orange) 0%, #ff8c42 100%);
            border: none;
            padding: 12px 24px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
            width: 100%;
            height: 56px;
        }
        
        .btn-shorten:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(246, 107, 14, 0.4);
        }
        
        .btn-shorten:disabled {
            opacity: 0.7;
            transform: none;
            box-shadow: none;
        }
        
        .result-container {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            padding: 2.5rem;
            display: none;
        }
        
        .result-title {
            color: var(--dark-blue);
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .short-url-display {
            background: var(--light-gray);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .short-url-text {
            color: var(--dark-blue);
            font-size: 1.2rem;
            font-weight: 600;
            word-break: break-all;
            cursor: pointer;
        }
        
        .copy-btn {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--dark-blue);
            color: var(--white);
            border: none;
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .copy-btn:hover {
            background: var(--dark-blue-light);
            transform: translateY(-1px);
        }
        
        .original-url {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            word-break: break-all;
        }
        
        .stats {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 1rem;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-blue);
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #64748b;
        }
        
        /* Remita-like loading animation */
        .remita-loading {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(26, 54, 93, 0.95);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        
        .remita-spinner {
            width: 80px;
            height: 80px;
            position: relative;
        }
        
        .remita-spinner-circle {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 4px solid transparent;
            border-top-color: #f66b0e;
            animation: spin 1s linear infinite;
        }
        
        .remita-spinner-circle:nth-child(2) {
            animation-delay: 0.2s;
            border-top-color: #ff8c42;
        }
        
        .remita-spinner-circle:nth-child(3) {
            animation-delay: 0.4s;
            border-top-color: #1a365d;
        }
        
        .remita-loading-text {
            color: white;
            font-size: 1.2rem;
            margin-top: 20px;
            font-weight: 500;
            text-align: center;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .url-form-container,
            .result-container {
                padding: 1.5rem;
            }
            
            .logo-text {
                font-size: 2rem;
            }
            
            .form-title,
            .result-title {
                font-size: 1.5rem;
            }
            
            .stats {
                flex-direction: column;
                gap: 1rem;
            }
            
            .remita-spinner {
                width: 60px;
                height: 60px;
            }
        }
    </style>
</head>
<body>
  <div class="container">
    <div class="logo">
      <h1 class="logo-text">URL SHORTENER</h1>
      <p class="logo-subtitle">
  Shorten your URLs in seconds | <a href="dashboard.php" class="text-warning">My Dashboard</a>
</p>
    </div>
    <div class="url-form-container">
      <h2 class="form-title">Shorten Your URL</h2>
      <form id="urlForm">
        <div class="input-group">
          <input type="url" class="form-control" id="originalUrl" placeholder="Enter your long URL here..." required>
          <div class="error-message" id="errorMessage"></div>
          <div class="success-message" id="successMessage"></div>
        </div>
        <button type="submit" class="btn-shorten" id="shortenBtn">
          <span class="loading" id="loadingSpinner"></span>
          <span id="buttonText">Shorten URL</span>
        </button>
      </form>
    </div>
    <div class="result-container" id="resultContainer">
      <h2 class="result-title">Your Short URL</h2>
      <div class="short-url-display">
        <div class="short-url-text" id="shortUrlText"></div>
        <button class="copy-btn" id="copyBtn"><i class="fas fa-copy me-1"></i> Copy</button>
      </div>
      <div class="original-url">
        <strong>Original URL:</strong><br>
        <span id="originalUrlDisplay"></span>
      </div>
      <div class="stats">
        <div class="stat-item">
          <div class="stat-number" id="clickCount">0</div>
          <div class="stat-label">Clicks</div>
        </div>
        <div class="stat-item">
          <div class="stat-number" id="createdAt">-</div>
          <div class="stat-label">Created</div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Remita-like Loading Overlay -->
  <div class="remita-loading" id="remitaLoading">
    <div class="remita-spinner">
      <div class="remita-spinner-circle"></div>
      <div class="remita-spinner-circle"></div>
      <div class="remita-spinner-circle"></div>
    </div>
    <div class="remita-loading-text">Generating your short URL...</div>
  </div>
  
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
  
  <script>
    // Configure toastr
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": false,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
    
    $(document).ready(function() {
        const form = $('#urlForm');
        const originalUrlInput = $('#originalUrl');
        const errorMessage = $('#errorMessage');
        const successMessage = $('#successMessage');
        const shortenBtn = $('#shortenBtn');
        const loadingSpinner = $('#loadingSpinner');
        const buttonText = $('#buttonText');
        const resultContainer = $('#resultContainer');
        const shortUrlText = $('#shortUrlText');
        const copyBtn = $('#copyBtn');
        const originalUrlDisplay = $('#originalUrlDisplay');
        const clickCount = $('#clickCount');
        const createdAt = $('#createdAt');
        const remitaLoading = $('#remitaLoading');

        function copyToClipboard(text) {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);

            const originalText = copyBtn.html();
            copyBtn.html('<i class="fas fa-check me-1"></i> Copied!');
            setTimeout(() => copyBtn.html(originalText), 2000);
        }

        form.on('submit', function(e) {
            e.preventDefault();
            const originalUrl = originalUrlInput.val().trim();

            if (!originalUrl) {
                //showError('Please enter a URL');
                toastr.error('Please enter a URL', 'Error');
                return;
            }
            try { new URL(originalUrl); }
            catch {
                //  showError('Please enter a valid URL');
                 toastr.error('Please enter a valid URL', 'Error');
                 return; }

            errorMessage.hide(); successMessage.hide();
            // Show Remita-like loading instead of spinner
            remitaLoading.show();
            shortenBtn.prop('disabled', true);

            $.ajax({
                url: 'shortener.php',
                type: 'POST',
                data: { action: 'shorten_url', original_url: originalUrl },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        //showSuccess('URL shortened successfully!');
                        toastr.success('URL shortened successfully!', 'Success');
                        displayResult(response.data);
                    } else {
                        //showError(response.message || 'Error shortening URL');
                        toastr.error(response.message || 'Error shortening URL', 'Error');
                    }
                },
                error: function() {
                  //  showError('An error occurred. Please try again.');
                   toastr.error('An error occurred. Please try again.', 'Error');
                },
                complete: function() {
                    // Hide Remita-like loading
                    remitaLoading.hide();
                    shortenBtn.prop('disabled', false);
                }
            });
        });

        copyBtn.on('click', function() {
            const shortUrl = shortUrlText.text();
            if (shortUrl) copyToClipboard(shortUrl);
        });

        function showError(message) {
            errorMessage.text(message).show();
            successMessage.hide();
        }
        function showSuccess(message) {
            successMessage.text(message).show();
            errorMessage.hide();
        }
       function displayResult(data) {
        const baseUrl = window.location.origin + '/shortener/';
        const shortUrl = baseUrl + data.short_code;  // cleaner URL

        shortUrlText.text(shortUrl);
        originalUrlDisplay.text(data.original_url);
        clickCount.text(data.clicks);
        createdAt.text(new Date(data.created_at).toLocaleDateString());

        resultContainer.show();
        $('html, body').animate({ scrollTop: resultContainer.offset().top - 100 }, 500);
    }
    });
    
    // Handle URL redirection for short codes
    <?php
    if (isset($_GET['code']) && !empty($_GET['code'])) {
        $short_code = $_GET['code'];
        
        try {
            // Get the original URL
            $stmt = $pdo->prepare("SELECT * FROM urls WHERE short_code = ?");
            $stmt->execute([$short_code]);
            $record = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($record) {
                // Increment click count
                $stmt = $pdo->prepare("UPDATE urls SET clicks = clicks + 1 WHERE id = ?");
                $stmt->execute([$record['id']]);
                
                // Redirect to original URL
                header("Location: " . $record['original_url']);
                exit;
            }
        } catch (PDOException $e) {
            // Handle error silently
        }
    }
    ?>
  </script>
</body>
</html>
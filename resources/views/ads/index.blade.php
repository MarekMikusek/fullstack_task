<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $ad->title }}</title>
  <style>
    /* Reset and base styles */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
      color: #333;
    }

    /* Main content card */
    .ad-card {
      background-color: white;
      border-radius: 20px;
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.08);
      padding: 40px 30px;
      max-width: 550px;
      width: 100%;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .ad-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
    }

    /* Subtle background effect inside card */
    .ad-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 6px;
      background: linear-gradient(90deg, #3498db, #2ecc71);
    }

    /* Title styling */
    h2 {
      font-size: 1.8rem;
      font-weight: 600;
      color: #2c3e50;
      margin-bottom: 25px;
      line-height: 1.4;
      word-wrap: break-word;
    }

    /* Image styling with enhanced hover effect */
    img#adImage {
      max-width: 100%;
      max-height: 350px; /* Set a max height */
      height: auto;
      border-radius: 14px;
      cursor: pointer;
      border: 1px solid #eaeaea; /* Light border */
      transition: all 0.4s ease;
      margin-bottom: 25px;
      display: block;
      margin-left: auto;
      margin-right: auto;
      object-fit: cover; /* Ensures the image covers the area nicely if dimensions differ */
    }

    img#adImage:hover {
      transform: scale(1.03);
      box-shadow: 0 10px 25px rgba(52, 152, 219, 0.25);
      border-color: #3498db;
    }

    /* Footer or additional info */
    .ad-footer {
      margin-top: 20px;
      color: #7f8c8d;
      font-size: 0.85rem;
    }

    /* Simple fade-in animation for the card */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(25px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .ad-card {
      animation: fadeInUp 0.7s ease-out forwards;
    }

    /* Optional: Style for the ID script if needed */
    /* .ad-id-script {
      display: none; /* Hide if not used directly in HTML rendering
    } */

  </style>
</head>
<body>
  <div class="ad-card">
    <h2>{{ $ad->title }}</h2>
    <img src="{{ asset('storage/'.$ad->image_path) }}" id="adImage" alt="{{ $ad->title }}" />
    <div class="ad-footer">
      <!-- Optional: Add any additional info here, e.g., Ad ID -->
      <!-- <p>Ad ID: {{ $ad->id }}</p> -->
    </div>
  </div>

  <script src="{{ asset('ads/scripts.js') }}"></script>
  <script>
    window.AD_ID = {{ $ad->id }};
  </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $groom['nickname'] ?? '' }} & {{ $bride['nickname'] ?? '' }}'s Wedding</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fffaf7;
            color: #333;
            margin: 0;
            padding: 0;
        }

        header {
            text-align: center;
            padding: 60px 20px 20px;
        }

        header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        section {
            text-align: center;
            margin: 40px 0;
            padding: 0 20px;
        }

        h2 {
            color: #c45a3b;
            margin-bottom: 10px;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 20px;
            margin: 20px auto;
            max-width: 500px;
        }

        .media img,
        .media video {
            width: 100%;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .map-link a {
            text-decoration: none;
            color: #c45a3b;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 40px 0;
            font-size: 0.9em;
            color: #666;
        }
    </style>
</head>

<body>

    <header>
        <h1>{{ $groom['nickname'] ?? 'Groom' }} & {{ $bride['nickname'] ?? 'Bride' }}</h1>
        <p>With great joy, we invite you to celebrate our wedding.</p>
    </header>

    <section id="couple">
        <div class="card">
            <h2>The Groom</h2>
            <p><strong>{{ $groom['name'] }}</strong></p>
            <p>Son of Mr. {{ $groom['father_name'] }} & Mrs. {{ $groom['mother_name'] }}</p>
        </div>
        <div class="card">
            <h2>The Bride</h2>
            <p><strong>{{ $bride['name'] }}</strong></p>
            <p>Daughter of Mr. {{ $bride['father_name'] }} & Mrs. {{ $bride['mother_name'] }}</p>
        </div>
    </section>

    <section id="ceremony">
        <h2>Wedding Ceremony</h2>
        <div class="card">
            <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($wedding_ceremony['date'])->format('F j, Y') }}</p>
            <p><strong>Time:</strong> {{ $wedding_ceremony['start_time'] }} - {{ $wedding_ceremony['end_time'] }}</p>
            <p><strong>Venue:</strong> {{ $wedding_ceremony['venue'] }}</p>
            <p>{{ $wedding_ceremony['address'] }}</p>
            <p class="map-link"><a href="{{ $wedding_ceremony['map_link'] }}" target="_blank">📍 View Map</a></p>
        </div>
    </section>

    <section id="reception">
        <h2>Wedding Reception</h2>
        <div class="card">
            <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($wedding_reception['date'])->format('F j, Y') }}</p>
            <p><strong>Time:</strong> {{ $wedding_reception['start_time'] }} - {{ $wedding_reception['end_time'] }}
            </p>
            <p><strong>Venue:</strong> {{ $wedding_reception['venue'] }}</p>
            <p>{{ $wedding_reception['address'] }}</p>
            <p class="map-link"><a href="{{ $wedding_reception['map_link'] }}" target="_blank">📍 View Map</a></p>
        </div>
    </section>

    <section id="gallery">
        <h2>Our Memories</h2>
        <div class="media card">
            <img src="{{ $media['media1']['url'] }}" alt="Photo of couple">
            <p>{{ $media['media1']['description'] }}</p>

            <video controls>
                <source src="{{ $media['media2']['url'] }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <p>{{ $media['media2']['description'] }}</p>
        </div>
    </section>

    <section id="gift">
        <h2>Gift & Address</h2>
        <div class="card">
            <h4>Send your blessings through:</h4>
            @foreach ($gift_details['bank_account'] as $bank)
                <p><strong>{{ $bank['bank_name'] }}</strong><br>
                    Account No: {{ $bank['account_number'] }}<br>
                    Holder: {{ $bank['account_holder'] }}</p>
            @endforeach
            <hr>
            <p><strong>Gift Address:</strong><br>{{ $gift_details['address'] }}</p>
        </div>
    </section>

    <footer>
        <p>With love,<br>{{ $groom['nickname'] }} & {{ $bride['nickname'] }}</p>
    </footer>

</body>

</html>
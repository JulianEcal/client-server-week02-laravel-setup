<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Student Profile</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background:
                linear-gradient(135deg, rgba(5,20,40,0.95), rgba(0,180,255,0.35)),
                #07131f;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            color: white;
        }

        /* Wind-like background effects */
        body::before {
            content: "";
            position: absolute;
            width: 600px;
            height: 600px;
            background: rgba(0, 220, 255, 0.15);
            border-radius: 50%;
            filter: blur(80px);
            top: -150px;
            right: -150px;
        }

        body::after {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(0, 120, 255, 0.15);
            border-radius: 50%;
            filter: blur(80px);
            bottom: -150px;
            left: -150px;
        }

        .card {
            position: relative;
            z-index: 1;
            width: 520px;
            background: rgba(10, 25, 40, 0.9);
            border: 2px solid rgba(0, 220, 255, 0.5);
            border-radius: 20px;
            padding: 40px;
            box-shadow:
                0 0 25px rgba(0,220,255,0.5),
                inset 0 0 30px rgba(0,220,255,0.05);
        }

        .agent {
            text-align: center;
        }

        .avatar {
            width: 110px;
            height: 110px;
            margin: auto;
            border-radius: 50%;
            border: 3px solid #00d9ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
            font-weight: bold;
            color: #00d9ff;
            box-shadow: 0 0 25px #00d9ff;
        }

        h1 {
            margin-top: 20px;
            font-size: 35px;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .title {
            color: #00d9ff;
            letter-spacing: 2px;
            margin-top: 8px;
        }

        .line {
            height: 2px;
            background: linear-gradient(
                90deg,
                transparent,
                #00d9ff,
                transparent
            );
            margin: 30px 0;
        }

        .info-box {
            background: rgba(255,255,255,0.05);
            border-left: 4px solid #00d9ff;
            padding: 20px;
            border-radius: 10px;
        }

        .info {
            display: flex;
            justify-content: space-between;
            padding: 13px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .info:last-child {
            border-bottom: none;
        }

        .label {
            color: #00d9ff;
            font-weight: bold;
        }

        .value {
            color: white;
        }

        .badge {
            margin-top: 30px;
            text-align: center;
            padding: 12px;
            background: #00d9ff;
            color: #07131f;
            font-weight: bold;
            border-radius: 30px;
            letter-spacing: 1px;
        }

        footer {
            text-align: center;
            margin-top: 25px;
            color: #9bbdcc;
            font-size: 13px;
        }

    </style>
</head>


<body>

<div class="card">

    <div class="agent">

        <div class="avatar">
            J
        </div>

        <h1>Laravel Agent</h1>

        <p class="title">
            CLIENT-SERVER COMPUTING
        </p>

    </div>


    <div class="line"></div>


    <div class="info-box">

        <div class="info">
            <span class="label">Student Name</span>
            <span class="value">Your Name</span>
        </div>

        <div class="info">
            <span class="label">Student Number</span>
            <span class="value">Your Student Number</span>
        </div>

        <div class="info">
            <span class="label">Course</span>
            <span class="value">BS Information Technology</span>
        </div>

        <div class="info">
            <span class="label">Section</span>
            <span class="value">CCS-2036-034</span>
        </div>

        <div class="info">
            <span class="label">Subject</span>
            <span class="value">Client-Server Computing</span>
        </div>

        <div class="info">
            <span class="label">Date</span>
            <span class="value">
                {{ date('F d, Y') }}
            </span>
        </div>

    </div>


    <div class="badge">
        ⚡ LARAVEL INSTALLATION COMPLETE
    </div>


    <footer>
        "Stay sharp. Move fast." — Laravel Setup
    </footer>

</div>


</body>
</html>

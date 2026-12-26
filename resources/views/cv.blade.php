<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My CV</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #e8eaf0;
            padding: 40px 15px;
            color: #333;
        }

        .cv-container {
            max-width: 1000px;
            margin: auto;
            display: grid;
            grid-template-columns: 300px 1fr;
            background: white;
            box-shadow: 0 5px 25px rgba(0,0,0,0.15);
        }

        .sidebar {
            background: #202b40;
            color: white;
            padding: 35px 25px;
        }

        .profile {
            text-align: center;
            margin-bottom: 35px;
        }

        .profile img {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #4d91ff;
        }

        .profile h2 {
            margin-top: 15px;
            font-size: 23px;
        }

        .profile p {
            color: #bfc9dc;
            margin-top: 8px;
            font-size: 13px;
        }

        .sidebar h3 {
            font-size: 15px;
            margin: 25px 0 12px;
            border-bottom: 1px solid #68758a;
            padding-bottom: 8px;
        }

        .sidebar p, .sidebar li {
            font-size: 13px;
            line-height: 1.8;
            color: #d5dbea;
        }

        .sidebar ul {
            padding-left: 18px;
        }

        .main-content {
            padding: 40px 35px;
        }

        .main-content h1 {
            font-size: 32px;
            color: #202b40;
        }

        .main-content h3 {
            margin-top: 30px;
            margin-bottom: 12px;
            color: #202b40;
            border-bottom: 2px solid #202b40;
            padding-bottom: 8px;
        }

        .main-content p, .main-content li {
            font-size: 14px;
            line-height: 1.8;
        }

        .main-content ul {
            padding-left: 20px;
        }

        .skill {
            display: inline-block;
            background: #e8efff;
            color: #254d91;
            padding: 7px 12px;
            margin: 4px;
            border-radius: 15px;
            font-size: 12px;
        }

        @media (max-width: 700px) {
            .cv-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="cv-container">

    <div class="sidebar">

        <div class="profile">
            <img src="{{ asset('images/profile.jpg') }}" alt="Profile">
            <h2>Ry Dany</h2>
            <p>IT Student</p>
        </div>

        <h3>CONTACT</h3>
        <p>Phone: 088 809 0304</p>
        <p>Email: rydany442@gmail.com</p>
        <p>Location: Cambodia</p>

        <h3>TECHNICAL SKILLS</h3>
        <ul>
            <li>HTML</li>
            <li>PHP</li>
            <li>Python</li>
            <li>CSS</li>
        </ul>

        <h3>SOFT SKILLS</h3>
        <ul>
            <li>Teamwork</li>
            <li>Communication</li>
            <li>Problem Solving</li>
            <li>Time Management</li>
        </ul>

        <h3>LANGUAGES</h3>
        <p>Khmer - Native</p>
        <p>English - Basic</p>

    </div>

    <div class="main-content">

        <h1>Ry Dany</h1>
        <p>Information Technology Student</p>

        <h3>PROFILE SUMMARY</h3>
        <p>
            I am an IT student who is interested in technology
            and software development. I am eager to learn new
            skills and improve my knowledge to build a successful career.
        </p>

        <h3>EDUCATION</h3>
        <p><strong>University</strong></p>
        <p>Your Norton University</p>
        <p>2024 - Present</p>
        <p>Major: Information Technology</p>

        <h3>TECHNICAL KNOWLEDGE</h3>
        <span class="skill">HTML</span>
        <span class="skill">CSS</span>
        <span class="skill">PHP</span>
        <span class="skill">Laravel</span>

        <h3>PERSONAL INFORMATION</h3>
        <p><strong>Date of Birth:</strong> 21, September, 2006</p>
        <p><strong>Nationality:</strong> Cambodian</p>

        <h3>CAREER OBJECTIVE</h3>
        <p>
            To develop my technical skills, gain practical experience,
            and become a successful IT professional.
        </p>

    </div>

</div>

</body>
</html>
